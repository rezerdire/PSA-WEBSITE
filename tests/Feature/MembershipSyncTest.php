<?php

use App\Models\Member;
use App\Models\MemberChangeRequest;
use App\Models\SyncBatch;
use App\Models\User;
use App\Services\MembershipSyncCsvService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

test('import validates sensitive columns and preserves leading-zero ids', function (): void {
    $service = app(MembershipSyncCsvService::class);
    $path = tempnam(sys_get_temp_dir(), 'membership-import-');
    file_put_contents($path, "member_id_no,first_name,last_name,tin\n00001234,Test,Member,123\n");

    $preview = $service->previewImport($path);
    unlink($path);

    expect($preview['errors'])->toContain("Sensitive column 'tin' is not permitted.")
        ->and($preview['rows'][0]['member_id_no'])->toBe('00001234');
});

test('inbound import protects members with pending website changes', function (): void {
    $actor = User::factory()->create();
    $member = Member::factory()->create(['member_id_no' => '00001234', 'first_name' => 'Approved']);
    $member->changeRequests()->create(['submitted_by' => $actor->id, 'status' => 'pending', 'original_profile_version' => $member->profile_version]);

    $batch = app(MembershipSyncCsvService::class)->applyImport([['member_id_no' => '00001234', 'first_name' => 'Source', 'last_name' => $member->last_name]], $actor, 'test.csv');

    expect($member->fresh()->first_name)->toBe('Approved')
        ->and($batch->items->first()->status)->toBe('conflict');
});

test('outbound export includes approved changes and waits for acknowledgment', function (): void {
    Storage::fake('local');
    $actor = User::factory()->create();
    $member = Member::factory()->create(['member_id_no' => '00001234']);
    $request = MemberChangeRequest::factory()->create(['member_id' => $member->id, 'submitted_by' => $actor->id, 'status' => 'approved', 'original_profile_version' => $member->profile_version]);
    $request->items()->create(['entity_type' => 'member', 'entity_id' => $member->id, 'field_name' => 'mobile', 'old_value' => 'old', 'new_value' => 'new', 'decision' => 'approved']);

    $path = app(MembershipSyncCsvService::class)->exportApprovedChanges($actor);
    expect(Storage::disk('local')->get($path))->toContain('00001234');

    $batch = SyncBatch::query()->latest('id')->firstOrFail();
    app(MembershipSyncCsvService::class)->acknowledgeExport($batch, [(string) $request->items()->first()->id => 'acknowledged'], $actor);

    expect($batch->fresh()->status)->toBe('synchronized')
        ->and($batch->items()->first()->status)->toBe('synchronized');
});
