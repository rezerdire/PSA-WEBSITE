<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('roles', function (Blueprint $table): void {
            $table->id();
            $table->string('name')->unique();
            $table->string('label');
            $table->timestamps();
        });

        Schema::create('permissions', function (Blueprint $table): void {
            $table->id();
            $table->string('name')->unique();
            $table->string('label');
            $table->timestamps();
        });

        Schema::create('role_user', function (Blueprint $table): void {
            $table->foreignId('role_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->primary(['role_id', 'user_id']);
        });

        Schema::create('permission_role', function (Blueprint $table): void {
            $table->foreignId('permission_id')->constrained()->cascadeOnDelete();
            $table->foreignId('role_id')->constrained()->cascadeOnDelete();
            $table->primary(['permission_id', 'role_id']);
        });

        Schema::create('activity_logs', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('actor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('action', 64);
            $table->nullableMorphs('subject');
            $table->json('metadata')->nullable();
            $table->ipAddress('ip_address')->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamps();
            $table->index(['action', 'created_at']);
        });

        $permissions = [
            ['name' => 'admin.access', 'label' => 'Access administration'],
            ['name' => 'membership.view', 'label' => 'View members'],
            ['name' => 'membership.manage', 'label' => 'Manage members and accounts'],
            ['name' => 'membership.review', 'label' => 'Review member changes'],
            ['name' => 'membership.audit.view', 'label' => 'View membership audit logs'],
            ['name' => 'sync.view', 'label' => 'View synchronization'],
            ['name' => 'sync.manage', 'label' => 'Import, export and reconcile synchronization'],
            ['name' => 'roles.manage', 'label' => 'Manage roles and permissions'],
        ];
        DB::table('permissions')->insert(array_map(fn (array $permission): array => $permission + ['created_at' => now(), 'updated_at' => now()], $permissions));

        $roles = [
            'super_admin' => 'Super administrator',
            'membership_admin' => 'Membership administrator',
            'data_sync_admin' => 'Data synchronization administrator',
            'member' => 'Member',
        ];
        foreach ($roles as $name => $label) {
            DB::table('roles')->insert(['name' => $name, 'label' => $label, 'created_at' => now(), 'updated_at' => now()]);
        }

        $roleIds = DB::table('roles')->pluck('id', 'name');
        $permissionIds = DB::table('permissions')->pluck('id', 'name');
        $rolePermissions = [
            'super_admin' => array_column($permissions, 'name'),
            'membership_admin' => ['admin.access', 'membership.view', 'membership.manage', 'membership.review', 'membership.audit.view'],
            'data_sync_admin' => ['admin.access', 'membership.view', 'sync.view', 'sync.manage', 'membership.audit.view'],
        ];
        foreach ($rolePermissions as $role => $names) {
            DB::table('permission_role')->insert(array_map(fn (string $name): array => ['permission_id' => $permissionIds[$name], 'role_id' => $roleIds[$role]], $names));
        }

        DB::table('role_user')->insertUsing(
            ['role_id', 'user_id'],
            DB::table('users')->selectRaw('? as role_id, id as user_id', [$roleIds['super_admin']]),
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
        Schema::dropIfExists('permission_role');
        Schema::dropIfExists('role_user');
        Schema::dropIfExists('permissions');
        Schema::dropIfExists('roles');
    }
};
