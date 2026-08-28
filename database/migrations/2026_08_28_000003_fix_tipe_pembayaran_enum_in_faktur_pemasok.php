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
        // Modify tipe_pembayaran in faktur_pemasok from ENUM('sekarang','nanti') to VARCHAR(255)
        DB::statement("ALTER TABLE faktur_pemasok MODIFY COLUMN tipe_pembayaran VARCHAR(255) NOT NULL DEFAULT 'lunas'");
        
        // Also check purchase_orders table just in case
        DB::statement("ALTER TABLE purchase_orders MODIFY COLUMN tipe_pembayaran VARCHAR(255) NOT NULL DEFAULT 'lunas'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("ALTER TABLE faktur_pemasok MODIFY COLUMN tipe_pembayaran ENUM('sekarang', 'nanti') NOT NULL DEFAULT 'sekarang'");
    }
};
