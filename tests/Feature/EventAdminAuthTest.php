<?php

use App\Models\User;
use Filament\Auth\Pages\Login;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Livewire\Livewire;

uses(LazilyRefreshDatabase::class);

test('the Filament administration panel is available to authenticated users', function () {
    $this->get('/admin')->assertRedirect('/admin/login');
    $this->actingAs(User::factory()->create())->get('/admin')->assertOk();
});

test('Filament sign in accepts users created by the Filament command', function () {
    Filament::setCurrentPanel(Filament::getPanel('admin'));
    $user = User::factory()->create(['email' => 'editor@example.test', 'password' => 'correct-password']);

    Livewire::test(Login::class)
        ->set('data.email', $user->email)
        ->set('data.password', 'correct-password')
        ->call('authenticate')
        ->assertHasNoFormErrors();

    $this->assertAuthenticatedAs($user);
});
