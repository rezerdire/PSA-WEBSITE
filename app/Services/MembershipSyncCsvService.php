<?php

namespace App\Services;

use App\Models\Chapter;
use App\Models\Member;
use App\Models\MemberChangeRequest;
use App\Models\MemberHospital;
use App\Models\MembershipType;
use App\Models\SyncBatch;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use InvalidArgumentException;
use RuntimeException;

class MembershipSyncCsvService
{
    public function __construct(private readonly ActivityLogService $activityLogs) {}

    /**
     * @return array{headers: list<string>, rows: list<array<string, string|null>>, errors: list<string>}
     */
    public function previewImport(string $path): array
    {
        $handle = fopen($path, 'rb');
        if ($handle === false) {
            throw new RuntimeException('The synchronization CSV could not be opened.');
        }

        $headers = array_map(fn (?string $header): string => trim((string) $header), fgetcsv($handle) ?: []);
        $allowed = config('membership.sync.import_headers');
        $sensitive = config('membership.sync.excluded_headers');
        $errors = [];
        foreach ($headers as $header) {
            if (in_array($header, $sensitive, true)) {
                $errors[] = "Sensitive column '{$header}' is not permitted.";
            } elseif (! in_array($header, $allowed, true)) {
                $errors[] = "Column '{$header}' is not in the approved import contract.";
            }
        }
        if (! in_array('member_id_no', $headers, true)) {
            $errors[] = 'The member_id_no column is required.';
        }

        $rows = [];
        while (($values = fgetcsv($handle)) !== false) {
            if ($values === [null] || count(array_filter($values, fn ($value): bool => $value !== null && $value !== '')) === 0) {
                continue;
            }
            $row = [];
            foreach ($headers as $index => $header) {
                $row[$header] = isset($values[$index]) && $values[$index] !== '' ? trim((string) $values[$index]) : null;
            }
            $rows[] = $row;
            if (count($rows) > 5000) {
                $errors[] = 'A synchronization import cannot exceed 5,000 rows.';
                break;
            }
        }
        fclose($handle);

        $ids = [];
        foreach ($rows as $index => $row) {
            $id = $row['member_id_no'] ?? null;
            if (! $id) {
                $errors[] = 'Row '.($index + 2).' is missing member_id_no.';
            } elseif (isset($ids[$id])) {
                $errors[] = "Duplicate member_id_no '{$id}' in the import.";
            }
            $ids[$id] = true;
        }

        return ['headers' => $headers, 'rows' => $rows, 'errors' => $errors];
    }

    /**
     * @param  list<array<string, string|null>>  $rows
     */
    public function applyImport(array $rows, User $actor, string $sourceReference): SyncBatch
    {
        abort_unless($actor->hasPermission('sync.manage'), 403);

        return DB::transaction(function () use ($rows, $actor, $sourceReference): SyncBatch {
            $batch = SyncBatch::query()->create(['direction' => 'inbound', 'status' => 'applying', 'initiated_by' => $actor->id, 'source_reference' => $sourceReference]);
            foreach ($rows as $row) {
                $member = Member::query()->where('member_id_no', (string) $row['member_id_no'])->lockForUpdate()->first();
                if (! $member) {
                    $member = Member::query()->create($this->memberAttributes($row));
                    $status = 'applied';
                    $message = 'Created member.';
                } elseif ($member->changeRequests()->where('status', 'pending')->exists()) {
                    $status = 'conflict';
                    $message = 'Protected because the member has a pending website change request.';
                } else {
                    $member->update($this->memberAttributes($row));
                    $status = 'applied';
                    $message = 'Updated member.';
                }
                $this->applyHospitalImport($member, $row);
                $batch->items()->create(['member_id' => $member->id, 'entity_type' => 'member', 'entity_id' => $member->id, 'stable_identity' => $member->member_id_no, 'status' => $status, 'result_message' => $message]);
            }
            $batch->update(['status' => 'applied', 'confirmed_at' => now()]);
            $this->activityLogs->record($actor, 'sync.import.applied', 'Membership CSV import applied.', $batch, metadata: ['batch_id' => $batch->id, 'item_count' => $batch->items()->count(), 'source_reference' => $sourceReference]);

            return $batch->fresh('items');
        });
    }

    public function exportApprovedChanges(User $actor): string
    {
        abort_unless($actor->hasPermission('sync.manage'), 403);
        $batch = DB::transaction(function () use ($actor): SyncBatch {
            $batch = SyncBatch::query()->create(['direction' => 'outbound', 'status' => 'exporting', 'initiated_by' => $actor->id]);
            $items = MemberChangeRequest::query()->where('status', 'approved')->with(['member', 'items.request.member'])->get()->flatMap->items->filter(function ($item): bool {
                if ($item->decision !== 'approved' || $item->syncBatchItems()->whereIn('status', ['exported', 'synchronized'])->exists()) {
                    return false;
                }
                if ($item->entity_type === 'member_hospital') {
                    return $item->entity_id && MemberHospital::query()->whereKey($item->entity_id)->whereNotNull('legacy_identity_verified_at')->exists();
                }
                if ($item->entity_type === 'member_photo') {
                    return false;
                }

                return true;
            });
            foreach ($items as $item) {
                $member = $item->request->member;
                $batch->items()->create(['member_change_request_item_id' => $item->id, 'member_id' => $member->id, 'entity_type' => $item->entity_type, 'entity_id' => $item->entity_id, 'stable_identity' => $member->member_id_no, 'field_name' => $item->field_name, 'old_value' => $item->old_value, 'new_value' => $item->new_value, 'status' => 'exported']);
            }

            return $batch->fresh('items');
        });

        $path = 'membership-sync/exports/'.$batch->id.'.csv';
        $disk = Storage::disk('local');
        $stream = fopen('php://temp', 'w+');
        fputcsv($stream, ['change_id', 'member_id_no', 'field_name', 'old_value', 'new_value', 'stable_identity']);
        foreach ($batch->items as $item) {
            fputcsv($stream, [$item->member_change_request_item_id, $item->member?->member_id_no, $item->field_name, $item->old_value, $item->new_value, $item->stable_identity]);
        }
        rewind($stream);
        $disk->put($path, stream_get_contents($stream));
        fclose($stream);
        $batch->update(['status' => 'exported', 'source_reference' => $path]);
        $this->activityLogs->record($actor, 'sync.export.created', 'Approved membership changes exported.', $batch, metadata: ['batch_id' => $batch->id, 'item_count' => $batch->items()->count(), 'source_reference' => $path]);

        return $path;
    }

    /**
     * @param  array<string, string>  $results  keyed by change_id with acknowledged or failed status
     */
    public function acknowledgeExport(SyncBatch $batch, array $results, User $actor): void
    {
        abort_unless($actor->hasPermission('sync.manage'), 403);
        abort_unless($batch->direction === 'outbound' && $batch->status === 'exported', 422);

        DB::transaction(function () use ($actor, $batch, $results): void {
            foreach ($batch->items as $item) {
                $result = $results[(string) $item->member_change_request_item_id] ?? null;
                if (! $result) {
                    continue;
                }
                if (! in_array($result, ['acknowledged', 'failed', 'conflict'], true)) {
                    throw new InvalidArgumentException('Unknown synchronization acknowledgment status.');
                }
                $item->update(['status' => $result === 'acknowledged' ? 'synchronized' : $result, 'acknowledged_at' => now()]);
            }
            $batch->update(['status' => $batch->items()->whereIn('status', ['failed', 'conflict'])->exists() ? 'failed' : 'synchronized', 'confirmed_at' => now()]);
            $this->activityLogs->record($actor, 'sync.export.acknowledged', 'Membership export acknowledgment recorded.', $batch, outcome: $batch->status === 'synchronized' ? 'success' : 'conflict', metadata: ['batch_id' => $batch->id, 'item_count' => $batch->items()->count()]);
        });

    }

    /** @return array<string, mixed> */
    private function memberAttributes(array $row): array
    {
        $fields = array_intersect_key($row, array_flip(config('membership.sync.member_fields')));
        $fields['member_id_no'] = (string) $row['member_id_no'];
        $fields['chapter_id'] = Chapter::query()->where('legacy_key', $row['chapter_legacy_key'] ?? null)->value('id');
        $fields['membership_type_id'] = MembershipType::query()->where('legacy_key', $row['membership_type_legacy_key'] ?? null)->value('id');
        $fields['source_synced_at'] = now();

        return $fields;
    }

    /** @param array<string, string|null> $row */
    private function applyHospitalImport(Member $member, array $row): void
    {
        if (! filled($row['hospital_name'] ?? null)) {
            return;
        }

        $identity = $row['hospital_legacy_identity_key'] ?? null;
        if (! $identity) {
            $identity = 'local:'.sha1(implode('|', [$member->member_id_no, $row['hospital_name'], $row['hospital_department'] ?? '', $row['hospital_position'] ?? '']));
        }
        $hospital = $member->hospitals()->firstOrNew(['legacy_identity_key' => $identity]);
        $hospital->fill([
            'hospital_name' => $row['hospital_name'],
            'department' => $row['hospital_department'] ?? null,
            'position' => $row['hospital_position'] ?? null,
            'address' => $row['hospital_address'] ?? null,
        ]);
        $hospital->save();
    }
}
