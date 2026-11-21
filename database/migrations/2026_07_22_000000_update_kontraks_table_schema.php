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
        Schema::dropIfExists('kontraks');

        Schema::create('kontraks', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_kontrak')->unique();
            $table->string('nama_kontrak');
            $table->date('tanggal');
            $table->string('status')->default('draft');
            $table->string('file_surat_kontrak')->nullable();
            $table->string('ttd_pegawai')->nullable();
            $table->string('ttd_pelanggan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kontraks');
    }
};
