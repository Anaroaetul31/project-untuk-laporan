<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('purchase_orders', function (Blueprint $table) {
            $table->id();
            $table->string('kode_po')->unique();
            $table->foreignId('pemasok_id')->constrained('supplier')->onDelete('cascade');
            $table->date('tanggal_po');
            $table->boolean('kena_ppn')->default(false);
            $table->decimal('subtotal', 15, 2)->default(0);
            $table->decimal('nilai_ppn', 15, 2)->default(0);
            $table->decimal('total_harga', 15, 2)->default(0);
            $table->text('catatan')->nullable();
            $table->enum('status', ['menunggu_proses', 'disiapkan_toko', 'selesai', 'dibatalkan'])->default('menunggu_proses');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('purchase_orders');
    }
};
