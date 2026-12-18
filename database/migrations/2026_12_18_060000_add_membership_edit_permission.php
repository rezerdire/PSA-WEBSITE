<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $now = now();
        DB::table('permissions')->insertOrIgnore([
            [
                'name' => 'membership.edit',
                'label' => 'Edit member records',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'membership.account.edit',
                'label' => 'Edit member account records',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        $permissionIds = DB::table('permissions')
            ->whereIn('name', ['membership.edit', 'membership.account.edit'])
            ->pluck('id');
        $roleIds = DB::table('roles')->whereIn('name', ['super_admin', 'membership_admin'])->pluck('id');

        foreach ($roleIds as $roleId) {
            foreach ($permissionIds as $permissionId) {
                DB::table('permission_role')->insertOrIgnore([
                    'permission_id' => $permissionId,
                    'role_id' => $roleId,
                ]);
            }
        }
    }

    public function down(): void
    {
        $permissionIds = DB::table('permissions')->whereIn('name', ['membership.edit', 'membership.account.edit'])->pluck('id');
        if ($permissionIds->isEmpty()) {
            return;
        }

        DB::table('permission_role')->whereIn('permission_id', $permissionIds)->delete();
        DB::table('permissions')->whereIn('id', $permissionIds)->delete();
    }
};
