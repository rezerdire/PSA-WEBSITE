<?php

use App\Livewire\Member\AccountSettings;
use App\Models\Member;
use App\Models\MemberChangeRequest;
use App\Models\User;
use App\Notifications\MemberVerificationCodeNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Livewire;

uses(RefreshDatabase::class);

test('guest is redirected to member sign in', function (): void {
    $this->get('/member')->assertRedirect('/member/login');
});

test('activation throttling returns a form error instead of a raw 429 response', function (): void {
    $email = 'retry@example.test';
    RateLimiter::clear('member-activation-ip:127.0.0.1');
    RateLimiter::clear('member-activation-email:127.0.0.1|'.hash('sha256', $email));

    $payload = [
        'email' => $email,
        'password' => 'Correct-Horse-Battery-Staple',
        'password_confirmation' => 'Correct-Horse-Battery-Staple',
    ];

    foreach (range(1, 5) as $attempt) {
        $this->post(route('member.activate.store'), $payload)->assertRedirect();
    }

    $response = $this->post(route('member.activate.store'), $payload);

    $response->assertStatus(302)->assertSessionHasErrors('email');
    expect(session('errors')->first('email'))->toContain('Too many activation attempts');
});

test('member can activate an account only through a matching official email', function (): void {
    Notification::fake();
    $member = Member::factory()->create(['official_email' => 'member@example.test']);

    $this->post('/member/activate', [
        'email' => 'wrong@example.test',
        'password' => 'Correct-Horse-Battery-Staple',
        'password_confirmation' => 'Correct-Horse-Battery-Staple',
    ])->assertSessionHasErrors('email');
    expect(User::query()->count())->toBe(0);

    $this->post('/member/activate', [
        'email' => $member->official_email,
        'password' => 'Correct-Horse-Battery-Staple',
        'password_confirmation' => 'Correct-Horse-Battery-Staple',
    ])->assertRedirect(route('verification.notice'));

    expect(User::query()->where('member_id', $member->id)->exists())->toBeTrue();
    Notification::assertSentTo(User::query()->where('member_id', $member->id)->firstOrFail(), MemberVerificationCodeNotification::class);
});

test('pending member can retry activation without a 403', function (): void {
    Notification::fake();
    $member = Member::factory()->create(['official_email' => 'pending@example.test']);
    $user = User::factory()->create([
        'member_id' => $member->id,
        'email' => $member->official_email,
        'account_status' => 'pending_activation',
        'email_verified_at' => null,
    ]);

    $this->actingAs($user)->post('/member/activate', [
        'email' => $member->official_email,
        'password' => 'Correct-Horse-Battery-Staple',
        'password_confirmation' => 'Correct-Horse-Battery-Staple',
    ])->assertRedirect(route('verification.notice'));

    Notification::assertSentTo($user->fresh(), MemberVerificationCodeNotification::class);
});

test('member can verify with the emailed code', function (): void {
    Notification::fake();
    $member = Member::factory()->create(['official_email' => 'code@example.test']);

    $this->post('/member/activate', [
        'email' => $member->official_email,
        'password' => 'Correct-Horse-Battery-Staple',
        'password_confirmation' => 'Correct-Horse-Battery-Staple',
    ])->assertRedirect(route('verification.notice'));

    $user = User::query()->where('member_id', $member->id)->firstOrFail();
    $notification = Notification::sent($user, MemberVerificationCodeNotification::class)->first();

    $this->post('/member/email/verification-code', ['code' => $notification->code])
        ->assertRedirect(route('member.dashboard'));

    expect($user->fresh()->hasVerifiedEmail())->toBeTrue()
        ->and($user->fresh()->account_status)->toBe('active');
});

test('member sees only their own approved profile and can submit pending changes', function (): void {
    $first = Member::factory()->create(['first_name' => 'First', 'official_email' => 'first@example.test']);
    $second = Member::factory()->create(['first_name' => 'Second', 'official_email' => 'second@example.test']);
    $user = User::factory()->create(['member_id' => $first->id, 'email' => 'first@example.test', 'email_verified_at' => now()]);
    $otherUser = User::factory()->create(['member_id' => $second->id, 'email' => 'second@example.test', 'email_verified_at' => now()]);

    $this->actingAs($user)->get('/member')->assertOk()->assertSee('First')->assertDontSee('Second');

    Livewire::actingAs($user)->test(AccountSettings::class)
        ->set('section', 'contact')
        ->set('mobile', '09171234567')
        ->call('saveContactInformation')
        ->assertHasNoErrors();

    expect(MemberChangeRequest::query()->where('member_id', $first->id)->where('status', 'pending')->exists())->toBeTrue()
        ->and(MemberChangeRequest::query()->where('member_id', $second->id)->exists())->toBeFalse()
        ->and($otherUser->fresh()->member_id)->toBe($second->id);
});
