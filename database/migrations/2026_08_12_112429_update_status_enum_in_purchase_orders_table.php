<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::getConnection()->getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE purchase_orders MODIFY COLUMN status ENUM('menunggu_proses', 'menunggu_pembayaran', 'menunggu_supplier', 'disiapkan_toko', 'selesai', 'dibatalkan') DEFAULT 'menunggu_proses'");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::getConnection()->getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE purchase_orders MODIFY COLUMN status ENUM('menunggu_proses', 'disiapkan_toko', 'selesai', 'dibatalkan') DEFAULT 'menunggu_proses'");
        }
    }
};
