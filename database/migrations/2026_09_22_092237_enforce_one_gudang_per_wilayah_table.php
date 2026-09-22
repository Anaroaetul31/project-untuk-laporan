<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Satu wilayah maksimal satu gudang (aturan 1:1).
     * Kolom nullable: multi-NULL tetap diizinkan (gudang tanpa wilayah),
     * tapi satu wilayah tidak boleh dipakai dua gudang.
     */
    public function up(): void
    {
        Schema::table('gudangs', function (Blueprint $table) {
            $table->unique('wilayah_pelayanan_id', 'gudangs_wilayah_pelayanan_id_unique');
        });
    }

    public function down(): void
    {
        Schema::table('gudangs', function (Blueprint $table) {
            $table->dropUnique('gudangs_wilayah_pelayanan_id_unique');
        });
    }
};
