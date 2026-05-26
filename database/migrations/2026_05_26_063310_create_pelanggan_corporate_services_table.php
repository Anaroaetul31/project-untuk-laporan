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
        Schema::create('pelanggan_corporate_services', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('pelanggan_id');
            $table->unsignedBigInteger('corporate_service_id');
            $table->text('deskripsi')->nullable();
            $table->string('vendor')->nullable();
            $table->decimal('harga', 15, 2)->nullable();
            $table->string('unit')->nullable(); // Contoh: 'bulan', 'tahun', 'unit'
            $table->boolean('ppn')->default(true);
            $table->decimal('total_harga', 15, 2)->nullable();
            $table->enum('pembayaran', ['C', 'O'])->default('C'); // C = Continue, O = One-time-payment
            $table->date('spk')->nullable();
            $table->enum('status', ['A', 'N', 'B'])->default('B'); // A = Aktif, N = Nonaktif, B = Pending
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pelanggan_corporate_services');
    }
};
