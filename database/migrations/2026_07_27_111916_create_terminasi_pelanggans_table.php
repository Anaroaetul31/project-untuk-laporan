<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('workorder_terminate_lampirans');
        Schema::dropIfExists('workorder_terminates');
        Schema::dropIfExists('terminasi_pelanggans');

        Schema::create('terminasi_pelanggans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pelanggan_corporate_id')->constrained()->cascadeOnDelete();
            $table->string('nomor_terminasi', 50)->unique();
            $table->date('tanggal_terminasi');
            $table->enum('alasan', ['pindah_isp', 'tutup_usaha', 'kredit_macet', 'tidak_puas_layanan', 'lainnya']);
            $table->text('keterangan')->nullable();
            $table->string('status', 50)->default('menunggu_penunjukan_teknisi');
            $table->foreignId('teknisi_1')->nullable()->constrained('pegawais')->nullOnDelete();
            $table->json('teknisi_2')->nullable();
            $table->time('jam_mulai')->nullable();
            $table->time('jam_selesai')->nullable();
            $table->json('perangkat_ditarik')->nullable();
            $table->text('catatan')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('terminasi_lampirans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('terminasi_id')->constrained('terminasi_pelanggans')->cascadeOnDelete();
            $table->string('file');
            $table->text('keterangan')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('terminasi_lampirans');
        Schema::dropIfExists('terminasi_pelanggans');

        Schema::create('terminasi_pelanggans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pelanggan_corporate_id')->constrained()->cascadeOnDelete();
            $table->date('tanggal_terminasi');
            $table->enum('alasan', ['pindah_isp', 'tutup_usaha', 'kredit_macet', 'tidak_puas_layanan', 'lainnya']);
            $table->text('keterangan')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('workorder_terminates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pelanggan_corporate_id')->constrained()->cascadeOnDelete();
            $table->foreignId('terminasi_id')->nullable()->constrained('terminasi_pelanggans')->nullOnDelete();
            $table->string('nomor_wo', 50)->unique();
            $table->date('tanggal');
            $table->string('status', 50)->default('draft');
            $table->foreignId('teknisi_1')->nullable()->constrained('pegawais')->nullOnDelete();
            $table->json('teknisi_2')->nullable();
            $table->time('jam_mulai')->nullable();
            $table->time('jam_selesai')->nullable();
            $table->json('perangkat_ditarik')->nullable();
            $table->text('catatan')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('workorder_terminate_lampirans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('workorder_terminate_id')->constrained('workorder_terminates')->cascadeOnDelete();
            $table->string('file');
            $table->text('keterangan')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }
};
