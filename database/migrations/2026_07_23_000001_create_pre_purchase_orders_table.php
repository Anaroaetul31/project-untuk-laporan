<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pre_purchase_orders', function (Blueprint $table) {
            $table->id();
            $table->string('kode_po', 50)->unique();
            $table->foreignId('pelanggan_id')->constrained('pelanggan_corporates')->cascadeOnDelete();
            $table->foreignId('wo_survei_id')->nullable()->constrained('workorder_surveis')->nullOnDelete();
            $table->string('nama_toko');
            $table->text('alamat')->nullable();
            $table->string('nomor_telepon')->nullable();
            $table->enum('jenis_pembayaran', ['tunai', 'credit'])->default('tunai');
            $table->text('deskripsi')->nullable();
            $table->decimal('subtotal', 15, 2)->default(0);
            $table->boolean('ppn')->default(false);
            $table->decimal('biaya_pengiriman', 15, 2)->default(0);
            $table->decimal('total', 15, 2)->default(0);
            $table->enum('status', ['proses', 'selesai'])->default('proses');
            $table->string('bukti_terima')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('pre_purchase_order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pre_purchase_order_id')->constrained('pre_purchase_orders')->cascadeOnDelete();
            $table->foreignId('barang_id')->constrained('master_barangs')->restrictOnDelete();
            $table->string('nama_barang');
            $table->integer('jumlah');
            $table->decimal('harga', 15, 2)->default(0);
            $table->decimal('subtotal', 15, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pre_purchase_order_items');
        Schema::dropIfExists('pre_purchase_orders');
    }
};
