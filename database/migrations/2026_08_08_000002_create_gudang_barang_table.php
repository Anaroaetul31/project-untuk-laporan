<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gudang_barang', function (Blueprint $table) {
            $table->id();
            $table->foreignId('gudang_id')->constrained('gudangs')->onDelete('cascade');
            $table->foreignId('barang_id')->constrained('barang')->onDelete('cascade');
            $table->integer('stok_awal')->default(0);
            $table->integer('stok')->default(0);
            $table->integer('stok_minimum')->default(5);
            $table->decimal('harga_beli', 15, 2)->default(0);
            $table->string('lokasi_rak')->nullable();
            $table->timestamps();

            $table->unique(['gudang_id', 'barang_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gudang_barang');
    }
};
