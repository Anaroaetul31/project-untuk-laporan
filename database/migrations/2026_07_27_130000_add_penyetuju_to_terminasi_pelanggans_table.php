<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('terminasi_pelanggans', function (Blueprint $table) {
            $table->string('penyetuju_pelanggan', 200)->nullable()->after('keterangan');
            $table->string('penyetuju_jabatan', 200)->nullable()->after('penyetuju_pelanggan');
            $table->string('bukti_konfirmasi', 255)->nullable()->after('penyetuju_jabatan');
        });
    }

    public function down(): void
    {
        Schema::table('terminasi_pelanggans', function (Blueprint $table) {
            $table->dropColumn(['penyetuju_pelanggan', 'penyetuju_jabatan', 'bukti_konfirmasi']);
        });
    }
};
