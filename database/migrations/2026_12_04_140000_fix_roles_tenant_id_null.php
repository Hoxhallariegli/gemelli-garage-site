<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        try {
            DB::table('roles')->whereIn('tenant_id', [0, '0'])->update(['tenant_id' => null]);
            if (function_exists('app')) {
                app(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();
            }
            \Illuminate\Support\Facades\Cache::flush();
        } catch (\Throwable $e) {}
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
    }
};
