<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tikets', function (Blueprint $table) {
            $table->id();
            $table->string('kode_tiket')->unique();
            $table->string('judul');
            $table->text('deskripsi')->nullable();
            $table->foreignId('kategori_tiket_id')->constrained('master_kategori_tikets');
            $table->foreignId('sub_kategori_tiket_id')->nullable()->constrained('master_sub_kategori_tikets');
            $table->foreignId('prioritas_tiket_id')->constrained('master_prioritas_tikets');
            $table->enum('status', ['baru', 'diproses', 'ditunda', 'selesai', 'ditutup'])->default('baru');
            $table->foreignId('pelanggan_corporate_id')->constrained('pelanggan_corporates');
            $table->foreignId('penugasan_id')->nullable()->constrained('pegawais');
            $table->foreignId('created_by')->constrained('users');
            $table->foreignId('updated_by')->nullable()->constrained('users');
            $table->date('tanggal_jatuh_tempo')->nullable();
            $table->string('lampiran')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tikets');
    }
};
