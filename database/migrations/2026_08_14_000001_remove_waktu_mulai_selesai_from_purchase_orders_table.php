<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('purchase_orders', function (Blueprint $table) {
            if (Schema::hasColumn('purchase_orders', 'waktu_mulai')) {
                $table->dropColumn('waktu_mulai');
            }
            if (Schema::hasColumn('purchase_orders', 'waktu_selesai')) {
                $table->dropColumn('waktu_selesai');
            }
        });
    }

    public function down(): void
    {
        Schema::table('purchase_orders', function (Blueprint $table) {
            $table->dateTime('waktu_mulai')->nullable()->after('tanggal_po');
            $table->dateTime('waktu_selesai')->nullable()->after('waktu_mulai');
        });
    }
};
