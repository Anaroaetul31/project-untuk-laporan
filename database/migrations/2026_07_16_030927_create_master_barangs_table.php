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
        Schema::create('master_barangs', function (Blueprint $table) {
            $table->id();
            $table->string('kode_barang', 50)->unique();
            $table->foreignId('kategori_barang_id')->constrained('master_kategori_barangs')->onDelete('restrict');
            $table->string('nama_barang', 255);
            $table->integer('stok_sekarang')->default(0);
            $table->timestamps();
            
            $table->index('kode_barang');
            $table->index('kategori_barang_id');
            $table->index('nama_barang');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('master_barangs');
    }
};
