<?php

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;

uses(LazilyRefreshDatabase::class);

test('event administration requires an authorized administrator', function () {
    $this->get(route('admin.events.index'))->assertRedirect(route('admin.login'));
    $this->actingAs(User::factory()->create())->get(route('admin.events.index'))->assertForbidden();
    $admin = User::factory()->create();
    $admin->forceFill(['is_admin' => true])->save();
    $this->actingAs($admin)->get(route('admin.events.index'))->assertOk()->assertSee('Create event');
});

test('the dashboard is restricted to administrators', function () {
    $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
    $this->actingAs(User::factory()->create())->get(route('admin.dashboard'))->assertForbidden();
    $admin = User::factory()->create();
    $admin->forceFill(['is_admin' => true])->save();
    $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk()->assertSee('Dashboard')->assertSee('Manage events');
});

test('only administrators may sign in and sign out', function () {
    $user = User::factory()->create(['email' => 'editor@example.test', 'password' => Hash::make('correct-password')]);
    $this->withSession(['_token' => 'test-token']);
    $this->post(route('admin.login.store'), ['email' => $user->email, 'password' => 'correct-password', '_token' => session()->token()])->assertSessionHasErrors('email');
    $this->assertGuest();
    $user->forceFill(['is_admin' => true])->save();
    $this->post(route('admin.login.store'), ['email' => $user->email, 'password' => 'correct-password', '_token' => session()->token()])->assertRedirect(route('admin.dashboard'));
    $this->assertAuthenticatedAs($user);
    $this->post(route('admin.logout'), ['_token' => session()->token()])->assertRedirect(route('admin.login'));
    $this->assertGuest();
});

test('failed administrator logins are rate limited', function () {
    $email = 'missing@example.test';
    RateLimiter::clear('admin-login:'.$email.'|127.0.0.1');
    $this->withSession(['_token' => 'test-token']);
    for ($i = 0; $i < 5; $i++) {
        $this->post(route('admin.login.store'), ['email' => $email, 'password' => 'wrong', '_token' => session()->token()]);
    }
    $this->post(route('admin.login.store'), ['email' => $email, 'password' => 'wrong', '_token' => session()->token()])->assertSessionHasErrors('email');
    expect(session('errors')->first('email'))->toContain('Too many attempts');
    RateLimiter::clear('admin-login:'.$email.'|127.0.0.1');
});
