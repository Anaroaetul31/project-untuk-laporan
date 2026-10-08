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
        Schema::create('pengajuan_cuti', function (Blueprint $table) {
            $table->id();
            $table->string('kode_pengajuan')->unique();
            $table->foreignId('employee_id')->constrained('employees')->cascadeOnDelete();
            $table->foreignId('diajukan_oleh')->nullable()->constrained('pengguna')->nullOnDelete();
            $table->string('jenis_cuti'); // tahunan, menikah, sakit, lainnya
            $table->string('keterangan_jenis')->nullable();
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');
            $table->unsignedSmallInteger('jumlah_hari');
            $table->text('alasan');
            $table->string('lampiran')->nullable();
            $table->string('status')->default('menunggu'); // menunggu, disetujui, ditolak
            $table->text('catatan_persetujuan')->nullable();
            $table->foreignId('diproses_oleh')->nullable()->constrained('pengguna')->nullOnDelete();
            $table->timestamp('diproses_pada')->nullable();
            $table->timestamps();

            $table->index(['status', 'tanggal_mulai']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengajuan_cuti');
    }
};
