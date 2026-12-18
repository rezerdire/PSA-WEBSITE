<?php

use App\Exceptions\StaleMemberChangeRequest;
use App\Models\Member;
use App\Models\MemberChangeRequest;
use App\Models\User;
use App\Services\MemberChangeApprovalService;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function changeRequestFor(Member $member, User $user): MemberChangeRequest
{
    $request = $member->changeRequests()->create([
        'submitted_by' => $user->id,
        'status' => 'pending',
        'original_profile_version' => $member->profile_version,
    ]);
    $request->items()->createMany([
        ['entity_type' => 'member', 'entity_id' => $member->id, 'field_name' => 'mobile', 'old_value' => $member->mobile, 'new_value' => '09170000000'],
        ['entity_type' => 'member', 'entity_id' => $member->id, 'field_name' => 'city', 'old_value' => $member->city, 'new_value' => 'Quezon City'],
    ]);

    return $request->fresh('items');
}

test('reviewers can partially approve and reject a request atomically', function (): void {
    $member = Member::factory()->create(['mobile' => '09171111111']);
    $reviewer = User::factory()->create();
    $request = changeRequestFor($member, $reviewer);
    $service = app(MemberChangeApprovalService::class);

    $service->approveItem($request->items[0], $reviewer);
    $member->refresh();
    expect($member->mobile)->toBe('09170000000')
        ->and($member->profile_version)->toBe(1)
        ->and($request->fresh()->status)->toBe('pending');

    $service->rejectItem($request->fresh('items')->items[1], $reviewer, 'Address needs supporting documentation.');
    expect($request->fresh()->status)->toBe('approved')
        ->and($member->fresh()->profile_version)->toBe(2)
        ->and($request->fresh('items')->items[1]->decision)->toBe('rejected');
});

test('stale approvals are marked as conflicts instead of overwriting newer data', function (): void {
    $member = Member::factory()->create();
    $reviewer = User::factory()->create();
    $request = changeRequestFor($member, $reviewer);
    $member->update(['profile_version' => 2, 'mobile' => '09179999999']);

    expect(fn () => app(MemberChangeApprovalService::class)->approveItem($request->items[0], $reviewer))
        ->toThrow(StaleMemberChangeRequest::class);
    expect($request->fresh()->status)->toBe('conflict')
        ->and($member->fresh()->mobile)->toBe('09179999999');
});
