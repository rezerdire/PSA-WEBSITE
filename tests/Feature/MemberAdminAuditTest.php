<?php

use App\Filament\Resources\MemberAccounts\Pages\EditMemberAccount;
use App\Filament\Resources\Members\Pages\EditMember;
use App\Models\ActivityLog;
use App\Models\Member;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    Filament::setCurrentPanel(Filament::getPanel('admin'));
});

test('administrator edits are recorded with before and after values', function (): void {
    $admin = User::factory()->create(['name' => 'Membership Administrator']);
    $member = Member::factory()->create(['mobile' => '09170000000']);

    $this->actingAs($admin);

    Livewire::test(EditMember::class, ['record' => $member->getKey()])
        ->set('data.mobile', '09171111111')
        ->call('save');

    $activity = ActivityLog::query()->where('action', 'admin.member.updated')->firstOrFail();

    expect($activity->actor_id)->toBe($admin->id)
        ->and($activity->actor_type)->toBe('administrator')
        ->and($activity->member_id)->toBe($member->id)
        ->and($activity->old_values['mobile'])->toBe('09170000000')
        ->and($activity->new_values['mobile'])->toBe('09171111111');
});

test('administrator account edits are recorded with the administrator actor', function (): void {
    $admin = User::factory()->create(['name' => 'Account Administrator']);
    $member = Member::factory()->create();
    $user = User::factory()->create(['member_id' => $member->id, 'account_status' => 'active']);

    $this->actingAs($admin);

    Livewire::test(EditMemberAccount::class, ['record' => $user->getKey()])
        ->set('data.account_status', 'suspended')
        ->call('save');

    $activity = ActivityLog::query()->where('action', 'admin.member_account.updated')->firstOrFail();

    expect($activity->actor_id)->toBe($admin->id)
        ->and($activity->actor_type)->toBe('administrator')
        ->and($activity->member_id)->toBe($member->id)
        ->and($activity->old_values['account_status'])->toBe('active')
        ->and($activity->new_values['account_status'])->toBe('suspended');
});
