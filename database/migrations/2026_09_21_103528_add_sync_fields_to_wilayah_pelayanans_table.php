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
        Schema::table('wilayah_pelayanans', function (Blueprint $table) {
            $table->string('provinsi_code')->nullable()->after('nama_wilayah');
            $table->string('provinsi_nama')->nullable()->after('provinsi_code');
            $table->string('kota_kab_code')->nullable()->after('provinsi_nama');
            $table->string('kota_kab_nama')->nullable()->after('kota_kab_code');
            $table->string('server_radius')->nullable()->after('kota_kab_nama');
            $table->text('kota_kab_alamat')->nullable()->after('server_radius');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('wilayah_pelayanans', function (Blueprint $table) {
            $table->dropColumn([
                'provinsi_code',
                'provinsi_nama',
                'kota_kab_code',
                'kota_kab_nama',
                'server_radius',
                'kota_kab_alamat'
            ]);
        });
    }
};
