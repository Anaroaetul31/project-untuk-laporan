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
        Schema::create('pelanggan_corporates', function (Blueprint $table) {
            $table->id();
            $table->string('kode_corporate')->unique();
            $table->string('nama_corporate');
            $table->string('kontak_corporate')->nullable();
            $table->string('email_corporate')->nullable();
            $table->text('alamat_corporate')->nullable();
            $table->string('npwp_corporate')->nullable();
            $table->unsignedBigInteger('provinsi_id')->nullable();
            $table->unsignedBigInteger('kota_id')->nullable();
            $table->unsignedBigInteger('kecamatan_id')->nullable();
            $table->unsignedBigInteger('kelurahan_id')->nullable();
            $table->string('kode_agent')->nullable();
            $table->unsignedBigInteger('syarat_bayar')->nullable();
            $table->string('tipe_pelanggan')->default('U'); // U = umum , UNPPN = umum non PPN , D = dinas
            $table->unsignedBigInteger('user_id')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pelanggan_corporates');
    }
};
