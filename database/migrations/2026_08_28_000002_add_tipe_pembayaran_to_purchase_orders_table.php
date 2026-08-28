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
        Schema::table('purchase_orders', function (Blueprint $table) {
            if (!Schema::hasColumn('purchase_orders', 'tipe_pembayaran')) {
                $table->string('tipe_pembayaran')->default('lunas')->after('metode_pembayaran');
            }
            if (!Schema::hasColumn('purchase_orders', 'file_perjanjian')) {
                $table->string('file_perjanjian')->nullable()->after('tipe_pembayaran');
            }
        });

        Schema::table('faktur_pemasok', function (Blueprint $table) {
            if (!Schema::hasColumn('faktur_pemasok', 'tipe_pembayaran')) {
                $table->string('tipe_pembayaran')->default('lunas')->after('status_pembayaran');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('purchase_orders', function (Blueprint $table) {
            if (Schema::hasColumn('purchase_orders', 'tipe_pembayaran')) {
                $table->dropColumn(['tipe_pembayaran', 'file_perjanjian']);
            }
        });

        Schema::table('faktur_pemasok', function (Blueprint $table) {
            if (Schema::hasColumn('faktur_pemasok', 'tipe_pembayaran')) {
                $table->dropColumn('tipe_pembayaran');
            }
        });
    }
};
