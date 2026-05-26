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
            $table->string('npwp_corporate')->nullable();
            $table->unsignedBigInteger('provinsi_id')->nullable();
            $table->unsignedBigInteger('kota_id')->nullable();
            $table->unsignedBigInteger('kecamatan_id')->nullable();
            $table->unsignedBigInteger('kelurahan_id')->nullable();
            $table->text('alamat_corporate')->nullable();
            $table->string('titik_koordinat')->nullable();
            $table->string('kode_agent')->nullable();
            $table->unsignedBigInteger('syarat_bayar')->nullable();
            $table->enum('tipe_pelanggan', ['U', 'N', 'D'])->default('U'); // U = umum , N = umum non PPN , D = dinas
            $table->string('flag')->default('FLG002'); // FLG001 = Bisnet , FLG002 = Fibertrust, FLG003 = Fiberconnect
            $table->string('main_pic_nama')->nullable();
            $table->string('main_pic_bagian')->nullable();
            $table->string('main_pic_jabatan')->nullable();
            $table->string('main_pic_email')->nullable();
            $table->string('main_pic_kontak')->nullable();
            $table->string('finance_pic_nama')->nullable();
            $table->string('finance_pic_bagian')->nullable();
            $table->string('finance_pic_jabatan')->nullable();
            $table->string('finance_pic_email')->nullable();
            $table->string('finance_pic_kontak')->nullable();
            $table->string('technical_pic_nama')->nullable();
            $table->string('technical_pic_bagian')->nullable();
            $table->string('technical_pic_jabatan')->nullable();
            $table->string('technical_pic_email')->nullable();
            $table->string('technical_pic_kontak')->nullable();
            $table->string('status_pelanggan')->default('prospek'); // prospek, aktif, nonaktif, suspend, terminate
            $table->string('status_progress')->default('pendaftaran'); // pendaftaran, planning, survey, review, penawaran, 
            $table->string('status_internet')->default('aktif'); // aktif, isolir, nonaktif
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
