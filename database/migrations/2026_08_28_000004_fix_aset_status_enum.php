<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement("ALTER TABLE asets MODIFY COLUMN status VARCHAR(255) NOT NULL DEFAULT 'pending'");
        
        // Update existing unprinted asets to 'pending'
        DB::table('asets')->where('is_qr_printed', false)->where('status', 'tersedia')->update(['status' => 'pending']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("ALTER TABLE asets MODIFY COLUMN status ENUM('tersedia', 'terpasang', 'rusak', 'maintenance') NOT NULL DEFAULT 'tersedia'");
    }
};
