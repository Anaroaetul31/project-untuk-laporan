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
        Schema::table('pelanggan_corporates', function (Blueprint $table) {
            $table->date('tanggal_aktif')->nullable()->after('flag');
            $table->string('wilayah_pelayanan_id')->nullable()->after('kelurahan_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pelanggan_corporates', function (Blueprint $table) {
            $table->dropColumn(['tanggal_aktif', 'wilayah_pelayanan_id']);
        });
    }
};
