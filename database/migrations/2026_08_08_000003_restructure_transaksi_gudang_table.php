<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Drop existing single-item transaksi_gudang table if exists
        Schema::dropIfExists('transaksi_gudang');

        // Create new multi-item transaksi_gudang table
        Schema::create('transaksi_gudang', function (Blueprint $table) {
            $table->id();
            $table->string('kode_transaksi')->unique();
            $table->foreignId('gudang_id')->constrained('gudangs')->onDelete('cascade');
            $table->foreignId('purchase_order_id')->nullable()->constrained('purchase_orders')->onDelete('set null');
            $table->foreignId('faktur_pemasok_id')->nullable()->constrained('faktur_pemasok')->onDelete('set null');
            $table->enum('jenis_transaksi', ['MASUK', 'KELUAR']);
            $table->dateTime('tanggal_transaksi');
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });

        // Create detail_transaksi_gudang table for multi-item support
        Schema::create('detail_transaksi_gudang', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaksi_gudang_id')->constrained('transaksi_gudang')->onDelete('cascade');
            $table->foreignId('barang_id')->constrained('barang')->onDelete('cascade');
            $table->integer('jumlah');
            $table->string('keterangan_item')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_transaksi_gudang');
        Schema::dropIfExists('transaksi_gudang');
    }
};
