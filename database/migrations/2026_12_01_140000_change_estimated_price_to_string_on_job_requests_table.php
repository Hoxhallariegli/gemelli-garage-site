<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void {
        try {
            DB::statement('ALTER TABLE job_requests MODIFY estimated_price VARCHAR(255) NULL');
        } catch (\Throwable $e) {}
    }

    public function down(): void {
    }
};
