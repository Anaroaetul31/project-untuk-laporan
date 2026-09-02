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
            if (!Schema::hasColumn('purchase_orders', 'jumlah_termin')) {
                $table->integer('jumlah_termin')->default(1)->after('tipe_pembayaran');
            }
        });

        Schema::table('faktur_pemasok', function (Blueprint $table) {
            if (!Schema::hasColumn('faktur_pemasok', 'jumlah_termin')) {
                $table->integer('jumlah_termin')->default(1)->after('tipe_pembayaran');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('purchase_orders', function (Blueprint $table) {
            if (Schema::hasColumn('purchase_orders', 'jumlah_termin')) {
                $table->dropColumn('jumlah_termin');
            }
        });

        Schema::table('faktur_pemasok', function (Blueprint $table) {
            if (Schema::hasColumn('faktur_pemasok', 'jumlah_termin')) {
                $table->dropColumn('jumlah_termin');
            }
        });
    }
};
