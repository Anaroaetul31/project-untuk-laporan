<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Tambah kolom is_utama pada gudangs
        if (!Schema::hasColumn('gudangs', 'is_utama')) {
            Schema::table('gudangs', function (Blueprint $table) {
                $table->boolean('is_utama')->default(false)->after('nama_gudang');
            });

            // Set Gudang ID 1 atau nama yang ada "Utama" sebagai gudang utama
            DB::table('gudangs')
                ->where('id', 1)
                ->orWhere('kode_gudang', 'GDG-001')
                ->update(['is_utama' => true]);
        }

        // 2. Buat tabel pengajuan_transfers
        if (!Schema::hasTable('pengajuan_transfers')) {
            Schema::create('pengajuan_transfers', function (Blueprint $table) {
                $table->id();
                $table->string('kode_pengajuan', 50)->unique();
                $table->date('tanggal_pengajuan');
                $table->foreignId('gudang_pemohon_id')->constrained('gudangs')->onDelete('cascade');
                $table->foreignId('gudang_penyedia_id')->nullable()->constrained('gudangs')->nullOnDelete();
                $table->enum('status', [
                    'MENUNGGU',             // Baru diajukan, menunggu respon Gudang Utama
                    'DIALIHKAN',            // Gudang Utama tidak cukup, dialihkan ke gudang cabang lain
                    'DISETUJUI',            // Disetujui oleh gudang penyedia
                    'DIKIRIM',              // Barang dalam proses kirim (mutasi PINDAH dibuat)
                    'SELESAI',              // Selesai & diterima
                    'ESKALASI_PO',          // Semua gudang kosong, dieskalasi ke PO
                    'DITOLAK'               // Ditolak
                ])->default('MENUNGGU');
                $table->text('keterangan')->nullable();
                $table->foreignId('user_pemohon_id')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('user_approver_id')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('transaksi_gudang_id')->nullable()->constrained('transaksi_gudang')->nullOnDelete();
                $table->foreignId('purchase_order_id')->nullable()->constrained('purchase_orders')->nullOnDelete();
                $table->timestamps();
            });
        }

        // 3. Buat tabel pengajuan_transfer_details
        if (!Schema::hasTable('pengajuan_transfer_details')) {
            Schema::create('pengajuan_transfer_details', function (Blueprint $table) {
                $table->id();
                $table->foreignId('pengajuan_transfer_id')->constrained('pengajuan_transfers')->onDelete('cascade');
                $table->foreignId('barang_id')->constrained('barang')->onDelete('cascade');
                $table->integer('qty_diminta');
                $table->integer('qty_disetujui')->default(0);
                $table->string('catatan')->nullable();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengajuan_transfer_details');
        Schema::dropIfExists('pengajuan_transfers');

        if (Schema::hasColumn('gudangs', 'is_utama')) {
            Schema::table('gudangs', function (Blueprint $table) {
                $table->dropColumn('is_utama');
            });
        }
    }
};

