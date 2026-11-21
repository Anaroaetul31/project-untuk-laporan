<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stok_mutations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('barang_id')->constrained('master_barangs')->cascadeOnDelete();
            $table->foreignId('pelanggan_id')->nullable()->constrained('pelanggan_corporates')->nullOnDelete();
            $table->foreignId('wo_survei_id')->nullable()->constrained('workorder_surveis')->nullOnDelete();
            $table->foreignId('pre_purchase_order_id')->nullable()->constrained('pre_purchase_orders')->nullOnDelete();
            $table->enum('tipe', ['masuk', 'keluar']);
            $table->integer('jumlah');
            $table->integer('stok_sebelum');
            $table->integer('stok_sesudah');
            $table->text('keterangan')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stok_mutations');
    }
};
