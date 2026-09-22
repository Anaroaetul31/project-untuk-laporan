<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('permintaan_barangs', function (Blueprint $table) {
            $table->string('zone_code', 50)->nullable()->after('referensi_pemasangan_id');
            $table->foreignId('wilayah_pelayanan_id')->nullable()->after('zone_code')->constrained('wilayah_pelayanans')->nullOnDelete();
            $table->foreignId('gudang_id')->nullable()->after('wilayah_pelayanan_id')->constrained('gudangs')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('permintaan_barangs', function (Blueprint $table) {
            $table->dropForeign(['gudang_id']);
            $table->dropForeign(['wilayah_pelayanan_id']);
            $table->dropColumn(['gudang_id', 'wilayah_pelayanan_id', 'zone_code']);
        });
    }
};
