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
        Schema::create('permintaan_barangs', function (Blueprint $table) {
            $table->id();
            $table->string('kode_permintaan')->unique();
            $table->date('tanggal_permintaan');
            $table->string('referensi_pemasangan_id')->nullable();
            $table->string('nama_teknisi')->nullable();
            $table->text('keterangan')->nullable();
            $table->enum('status', ['Menunggu', 'Diproses PO', 'Dikirim', 'Ditolak'])->default('Menunggu');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('permintaan_barangs');
    }
};
