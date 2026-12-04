<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use App\Models\Role;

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

            // 1. Fix role_has_permissions and model_has_roles tables stale role IDs
            if ($managerRole) {
                DB::table('role_has_permissions')
                    ->where('role_id', '!=', $managerRole->id)
                    ->whereIn('role_id', ['7ae7241f-993a-4dfd-91f5-d03e245d4d1d', '7fd01811-9ace-4a19-80d5-74ba12ec7d3e'])
                    ->update(['role_id' => $managerRole->id]);

                DB::table('model_has_roles')
                    ->where('role_id', '!=', $managerRole->id)
                    ->whereIn('role_id', ['7ae7241f-993a-4dfd-91f5-d03e245d4d1d', '7fd01811-9ace-4a19-80d5-74ba12ec7d3e'])
                    ->update(['role_id' => $managerRole->id]);
            }

            if ($adminRole) {
                DB::table('role_has_permissions')
                    ->where('role_id', '!=', $adminRole->id)
                    ->whereIn('role_id', ['66a7d37d-5401-44d9-8bc8-2657a3dc2dda', 'c8463c13-581d-43af-8686-7c3701dcd25c'])
                    ->update(['role_id' => $adminRole->id]);

                DB::table('model_has_roles')
                    ->where('role_id', '!=', $adminRole->id)
                    ->whereIn('role_id', ['66a7d37d-5401-44d9-8bc8-2657a3dc2dda', 'c8463c13-581d-43af-8686-7c3701dcd25c'])
                    ->update(['role_id' => $adminRole->id]);
            }

            if ($staffRole) {
                DB::table('role_has_permissions')
                    ->where('role_id', '!=', $staffRole->id)
                    ->whereIn('role_id', ['be2b98ce-f35f-47f4-b63a-e0a5a1fd2011', 'c014bf47-30b0-4d2f-8296-032ca6a29791'])
                    ->update(['role_id' => $staffRole->id]);

                DB::table('model_has_roles')
                    ->where('role_id', '!=', $staffRole->id)
                    ->whereIn('role_id', ['be2b98ce-f35f-47f4-b63a-e0a5a1fd2011', 'c014bf47-30b0-4d2f-8296-032ca6a29791'])
                    ->update(['role_id' => $staffRole->id]);
            }

            if (function_exists('app')) {
                app(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();
            }
            \Illuminate\Support\Facades\Cache::flush();
        } catch (\Throwable $e) {
            // Silence if table or rows differ
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
    }
};
