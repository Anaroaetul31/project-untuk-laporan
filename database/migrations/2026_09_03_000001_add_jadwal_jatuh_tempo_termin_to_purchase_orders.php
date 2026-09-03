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
            if (!Schema::hasColumn('purchase_orders', 'jadwal_jatuh_tempo_termin')) {
                $table->json('jadwal_jatuh_tempo_termin')->nullable()->after('jumlah_termin');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('purchase_orders', function (Blueprint $table) {
            if (Schema::hasColumn('purchase_orders', 'jadwal_jatuh_tempo_termin')) {
                $table->dropColumn('jadwal_jatuh_tempo_termin');
            }
        });
    }
};
