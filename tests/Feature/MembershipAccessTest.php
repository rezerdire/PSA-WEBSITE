<?php

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('member role cannot access membership administration permissions', function (): void {
    $user = User::factory()->create();
    $memberRole = Role::query()->create(['name' => 'member-only', 'label' => 'Member only']);
    $memberRole->permissions()->attach(Permission::query()->where('name', 'admin.access')->value('id'));
    $user->roles()->sync([$memberRole->id]);

    expect($user->fresh()->hasPermission('admin.access'))->toBeTrue()
        ->and($user->fresh()->hasPermission('membership.manage'))->toBeFalse()
        ->and($user->fresh()->hasPermission('sync.manage'))->toBeFalse();
});

test('membership administrator has review access but not role management', function (): void {
    $user = User::factory()->create();
    $role = Role::query()->where('name', 'membership_admin')->firstOrFail();
    $user->roles()->sync([$role->id]);

    expect($user->fresh()->hasPermission('membership.review'))->toBeTrue()
        ->and($user->fresh()->hasPermission('membership.manage'))->toBeTrue()
        ->and($user->fresh()->hasPermission('membership.edit'))->toBeTrue()
        ->and($user->fresh()->hasPermission('membership.account.edit'))->toBeTrue()
        ->and($user->fresh()->hasPermission('roles.manage'))->toBeFalse()
        ->and($user->fresh()->hasPermission('sync.manage'))->toBeFalse();
});
test('member edit permission grants record editing without synchronization access', function (): void {
    $user = User::factory()->create();
    $role = Role::query()->create(['name' => 'member-editor', 'label' => 'Member editor']);
    $role->permissions()->attach(Permission::query()->whereIn('name', ['admin.access', 'membership.edit'])->pluck('id'));
    $user->roles()->sync([$role->id]);

    expect($user->fresh()->hasPermission('membership.edit'))->toBeTrue()
        ->and($user->fresh()->hasPermission('sync.manage'))->toBeFalse();

    $this->actingAs($user)->get('/admin/members')->assertOk();
});

test('super administrator can open membership administration', function (): void {
    $this->actingAs(User::factory()->create())->get('/admin/members')->assertOk();
});

test('a member-only account cannot open membership administration', function (): void {
    $user = User::factory()->create();
    $role = Role::query()->create(['name' => 'member-only', 'label' => 'Member only']);
    $user->roles()->sync([$role->id]);

    $this->actingAs($user)->get('/admin/members')->assertForbidden();
});
