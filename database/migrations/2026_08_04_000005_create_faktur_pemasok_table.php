<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('faktur_pemasok', function (Blueprint $table) {
            $table->id();
            $table->string('kode_faktur')->unique();
            $table->string('nomor_faktur_toko')->nullable();
            $table->foreignId('purchase_order_id')->constrained('purchase_orders')->onDelete('cascade');
            $table->date('tanggal_faktur');
            $table->string('file_faktur')->nullable();
            $table->string('foto_barang')->nullable();
            $table->enum('tipe_pembayaran', ['sekarang', 'nanti'])->default('sekarang');
            $table->enum('status_pembayaran', ['menunggu', 'lunas'])->default('menunggu');
            $table->decimal('total_harga', 15, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('faktur_pemasok');
    }
};
