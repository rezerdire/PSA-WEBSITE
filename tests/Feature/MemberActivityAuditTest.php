<?php

use App\Livewire\Member\AccountSettings;
use App\Models\ActivityLog;
use App\Models\Member;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use App\Services\ActivityLogService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

uses(RefreshDatabase::class);

function userWithRole(string $roleName, array $permissions = []): User
{
    $user = User::factory()->create();
    $role = Role::query()->create(['name' => $roleName, 'label' => str($roleName)->headline()]);
    $permissionIds = Permission::query()->whereIn('name', $permissions)->pluck('id');
    $role->permissions()->attach($permissionIds);
    $user->roles()->sync([$role->id]);

    return $user->fresh();
}

test('member authentication and logout actions are audited', function (): void {
    $member = Member::factory()->create();
    $user = User::factory()->create([
        'member_id' => $member->id,
        'email' => 'member@example.test',
        'password' => 'password',
        'email_verified_at' => now(),
        'account_status' => 'active',
    ]);

    $this->post('/member/login', ['email' => $user->email, 'password' => 'wrong-password'])
        ->assertSessionHasErrors('email');
    $this->post('/member/login', ['email' => $user->email, 'password' => 'password'])
        ->assertRedirect(route('member.dashboard'));
    $this->post('/member/logout')->assertRedirect(route('member.login'));

    expect(ActivityLog::query()->where('member_id', $member->id)->where('action', 'auth.login.failed')->where('outcome', 'failed')->exists())->toBeTrue()
        ->and(ActivityLog::query()->where('member_id', $member->id)->where('action', 'auth.login.succeeded')->exists())->toBeTrue()
        ->and(ActivityLog::query()->where('member_id', $member->id)->where('action', 'auth.logout')->exists())->toBeTrue();
});

test('audit values redact credentials and preserve permitted profile fields', function (): void {
    $member = Member::factory()->create();
    $user = User::factory()->create(['member_id' => $member->id]);

    app(ActivityLogService::class)->record(
        $user,
        'member.profile.updated',
        'Profile updated.',
        $member,
        $member,
        ['password' => 'secret', 'verification_code' => '123456', 'mobile' => '09170000000'],
        ['password' => 'new-secret', 'verification_code' => '654321', 'mobile' => '09171111111'],
    );

    $log = ActivityLog::query()->latest('id')->firstOrFail();
    expect($log->old_values)->toBe(['mobile' => '09170000000'])
        ->and($log->new_values)->toBe(['mobile' => '09171111111'])
        ->and(json_encode($log->toArray()))->not->toContain('secret')
        ->and(json_encode($log->toArray()))->not->toContain('123456');
});

test('settings sections are URL-addressable and contact saves independently', function (): void {
    $member = Member::factory()->create(['mobile' => '09170000000']);
    $user = User::factory()->create(['member_id' => $member->id]);

    $this->actingAs($user)
        ->get('/member/settings?section=membership')
        ->assertOk()
        ->assertSee('Membership Information')
        ->assertDontSee('Login email');

    Livewire::actingAs($user)->test(AccountSettings::class)
        ->set('section', 'contact')
        ->set('mobile', '09171111111')
        ->call('saveContactInformation')
        ->assertHasNoErrors();

    expect($member->changeRequests()->where('status', 'pending')->exists())->toBeTrue();
});

test('member account settings submits profile photos from personal settings', function (): void {
    Storage::fake('local');
    $member = Member::factory()->create();
    $user = User::factory()->create(['member_id' => $member->id]);

    Livewire::actingAs($user)->test(AccountSettings::class)
        ->set('section', 'personal')
        ->set('photo', UploadedFile::fake()->image('profile.jpg', 120, 120))
        ->set('photoCropPrepared', true)
        ->call('savePersonalInformation')
        ->assertHasNoErrors();

    $photo = $member->photos()->firstOrFail();

    expect($photo->path)->not->toBeEmpty()
        ->and($photo->width)->toBe(512)
        ->and($photo->height)->toBe(512)
        ->and(ActivityLog::query()->where('action', 'member.photo_change_requested')->where('member_id', $member->id)->exists())->toBeTrue();

    Storage::disk('local')->assertExists($photo->path);
});

test('member account settings audit email and password changes', function (): void {
    Notification::fake();
    $member = Member::factory()->create();
    $user = User::factory()->create(['member_id' => $member->id, 'email' => 'old@example.test', 'password' => 'password']);

    Livewire::actingAs($user)->test(AccountSettings::class)
        ->set('email', 'new@example.test')
        ->set('emailCurrentPassword', 'password')
        ->call('updateEmail')
        ->set('currentPassword', 'password')
        ->set('newPassword', 'new-password-long')
        ->set('newPassword_confirmation', 'new-password-long')
        ->call('updatePassword')
        ->assertHasNoErrors();

    expect($user->fresh()->email)->toBe('new@example.test')
        ->and(Hash::check('new-password-long', $user->fresh()->password))->toBeTrue()
        ->and(ActivityLog::query()->where('member_id', $member->id)->where('action', 'account.email.changed')->exists())->toBeTrue()
        ->and(ActivityLog::query()->where('member_id', $member->id)->where('action', 'account.password.changed')->exists())->toBeTrue();
});

test('only audit-authorized administrators can view member activity', function (): void {
    $member = Member::factory()->create();
    $authorized = userWithRole('audit-admin', ['admin.access', 'membership.view', 'membership.audit.view']);
    $manageOnly = userWithRole('manage-admin', ['admin.access', 'membership.manage']);
    $memberUser = User::factory()->create(['member_id' => $member->id]);
    $memberUser->roles()->sync([Role::query()->where('name', 'member')->value('id')]);
    expect($manageOnly->hasPermission('membership.audit.view'))->toBeFalse();

    $this->actingAs($authorized)->get("/admin/members/{$member->id}/activity")->assertOk();
    $this->actingAs($manageOnly)->get("/admin/members/{$member->id}/activity")->assertForbidden();
    $this->actingAs($memberUser)->get("/admin/members/{$member->id}/activity")->assertForbidden();
});
