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
        if (! Schema::hasTable('tukar_shift')) {
            Schema::create('tukar_shift', function (Blueprint $table) {
                $table->id();
                $table->string('kode_pengajuan', 50)->unique();
                $table->foreignId('pengaju_id')->constrained('pegawai')->cascadeOnDelete();
                $table->foreignId('pengaju_jadwal_id')->nullable()->constrained('jadwal_kerja')->nullOnDelete();
                $table->date('pengaju_tanggal');
                $table->foreignId('pengaju_shift_id')->nullable()->constrained('shifts')->nullOnDelete();

                $table->foreignId('rekan_id')->constrained('pegawai')->cascadeOnDelete();
                $table->foreignId('rekan_jadwal_id')->nullable()->constrained('jadwal_kerja')->nullOnDelete();
                $table->date('rekan_tanggal');
                $table->foreignId('rekan_shift_id')->nullable()->constrained('shifts')->nullOnDelete();

                $table->text('alasan');

                // Persetujuan Rekan Kerja
                $table->enum('status_rekan', ['menunggu', 'disetujui', 'ditolak'])->default('menunggu');
                $table->text('catatan_rekan')->nullable();
                $table->timestamp('respon_rekan_pada')->nullable();

                // Persetujuan HRD
                $table->enum('status_hrd', ['menunggu', 'disetujui', 'ditolak'])->default('menunggu');
                $table->text('catatan_hrd')->nullable();
                $table->timestamp('respon_hrd_pada')->nullable();

                // Status Keseluruhan
                $table->enum('status_akhir', ['menunggu_rekan', 'menunggu_hrd', 'disetujui', 'ditolak', 'dibatalkan'])->default('menunggu_rekan');
                $table->timestamp('disetujui_pada')->nullable();

                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tukar_shift');
    }
};
