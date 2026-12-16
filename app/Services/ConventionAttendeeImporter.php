<?php

namespace App\Services;

use App\Support\PsaId;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class ConventionAttendeeImporter
{
    /**
     * @return array{count: int, skipped: int, incomplete: int, missing_id: int}
     */
    public function import(string $path, string $type = 'auto', bool $skipIncomplete = false, string $conventionKey = 'annual-2026'): array
    {
        $type = strtolower($type);
        if (! in_array($type, ['auto', 'member', 'nonmember'], true)) {
            throw new RuntimeException('Type must be auto, member, or nonmember.');
        }

        if (! is_file($path) || ! is_readable($path)) {
            throw new RuntimeException('Unable to open the CSV file.');
        }

        $file = fopen($path, 'r');

        if ($file === false) {
            throw new RuntimeException('Unable to open the CSV file.');
        }

        try {
            $header = fgetcsv($file, escape: '');

            if ($header === false) {
                throw new RuntimeException('CSV is empty.');
            }

            $columns = array_flip(array_map(
                fn ($value): string => trim(preg_replace('/[^a-z0-9]+/', '_', strtolower(trim(preg_replace('/^\xEF\xBB\xBF/', '', $value)))), '_'),
                $header,
            ));
            $isMasterList = isset($columns['record_type'], $columns['first_name'], $columns['last_name'])
                && (isset($columns['member_id_no']) || isset($columns['psa_id']));

            if ($isMasterList) {
                $id = isset($columns['member_id_no']) ? 'member_id_no' : 'psa_id';
                $prefix = null;
            } else {
                if ($type === 'auto') {
                    $type = isset($columns['member_id_no'], $columns['mem_first_name'], $columns['mem_last_name'])
                        ? 'member'
                        : (isset($columns['nm_id_no'], $columns['nm_first_name'], $columns['nm_last_name']) ? 'nonmember' : '');
                }

                if ($type === '') {
                    throw new RuntimeException('Unable to detect the attendee CSV format. Found columns: '.implode(', ', array_keys($columns)));
                }

                $prefix = $type === 'member' ? 'mem' : 'nm';
                $id = $type === 'member' ? 'member_id_no' : 'nm_id_no';

                foreach ([$id, $prefix.'_first_name', $prefix.'_last_name'] as $column) {
                    if (! isset($columns[$column])) {
                        throw new RuntimeException('Missing required column: '.$column);
                    }
                }
            }

            $summary = DB::transaction(function () use ($file, $columns, $prefix, $id, $type, $isMasterList, $skipIncomplete, $conventionKey): array {
                $count = 0;
                $skipped = 0;
                $incomplete = 0;
                $missingId = 0;

                while (($row = fgetcsv($file, escape: '')) !== false) {
                    $value = function (string $key) use ($columns, $row): string {
                        $value = isset($columns[$key]) ? trim((string) ($row[$columns[$key]] ?? '')) : '';

                        return strtoupper($value) === 'NULL' ? '' : $value;
                    };
                    $psaId = PsaId::normalize($value($id));
                    $first = $value($isMasterList ? 'first_name' : $prefix.'_first_name');
                    $last = $value($isMasterList ? 'last_name' : $prefix.'_last_name');
                    $recordType = $isMasterList ? strtolower($value('record_type') ?: ($type === 'auto' ? 'member' : $type)) : $type;

                    if ($psaId === '') {
                        $missingId++;

                        continue;

                    }
                    if (! in_array($recordType, ['member', 'nonmember'], true)) {
                        throw new RuntimeException('Each row must have a member or nonmember record type.');
                    }

                    if ($first === '' || $last === '') {
                        if ($skipIncomplete) {
                            $skipped++;

                            continue;
                        }

                        $incomplete++;
                    }

                    DB::table('convention_attendees')->upsert([[
                        'convention_key' => $conventionKey,
                        'psa_id' => $psaId,
                        'record_type' => $recordType,
                        'first_name' => $first ?: null,
                        'middle_name' => $value($isMasterList ? 'middle_name' : $prefix.'_middle_name') ?: null,
                        'last_name' => $last ?: null,
                        'payment_ref_no' => $value('payment_ref_no') ?: null,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]], ['convention_key', 'psa_id'], ['record_type', 'first_name', 'middle_name', 'last_name', 'payment_ref_no', 'updated_at']);

                    $count++;
                }

                return ['count' => $count, 'skipped' => $skipped, 'incomplete' => $incomplete, 'missing_id' => $missingId];
            });

            return $summary;
        } finally {
            fclose($file);
        }
    }
}
