<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use App\Models\Role;
use App\Models\Permission;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        try {
            $adminRole = Role::whereIn('name', ['admin', 'Admin', 'ADMIN'])->first();
            $managerRole = Role::whereIn('name', ['manager', 'Manager', 'MANAGER'])->first();
            $staffRole = Role::whereIn('name', ['staff', 'Staff', 'STAFF', 'Staff / Mechanist'])->first();

            // 1. Force sync permissions for Manager role
            if ($managerRole) {
                DB::table('role_has_permissions')
                    ->whereIn('role_id', ['7ae7241f-993a-4dfd-91f5-d03e245d4d1d', $managerRole->id])
                    ->delete();

                $managerPermIds = Permission::whereNotIn('name', [
                    'view_system_settings', 'edit_system_settings', 'view_roles', 'edit_roles', 'delete_roles', 'add_roles'
                ])->pluck('id')->toArray();

                foreach ($managerPermIds as $pId) {
                    DB::table('role_has_permissions')->insertOrIgnore([
                        'permission_id' => $pId,
                        'role_id' => $managerRole->id,
                    ]);
                }

                DB::table('model_has_roles')
                    ->whereIn('role_id', ['7ae7241f-993a-4dfd-91f5-d03e245d4d1d', $managerRole->id])
                    ->update(['role_id' => $managerRole->id]);
            }

            // 2. Force sync permissions for Admin role
            if ($adminRole) {
                DB::table('role_has_permissions')
                    ->whereIn('role_id', ['66a7d37d-5401-44d9-8bc8-2657a3dc2dda', $adminRole->id])
                    ->delete();

                $allPermIds = Permission::pluck('id')->toArray();
                foreach ($allPermIds as $pId) {
                    DB::table('role_has_permissions')->insertOrIgnore([
                        'permission_id' => $pId,
                        'role_id' => $adminRole->id,
                    ]);
                }

                DB::table('model_has_roles')
                    ->whereIn('role_id', ['66a7d37d-5401-44d9-8bc8-2657a3dc2dda', $adminRole->id])
                    ->update(['role_id' => $adminRole->id]);
            }

            if (function_exists('app')) {
                app(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();
            }
            \Illuminate\Support\Facades\Cache::flush();
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('Migration force_sync_role_permissions error: ' . $e->getMessage());
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
    }
};
