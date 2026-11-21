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
        Schema::create('proforma_invoices', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_proforma')->unique();
            $table->unsignedBigInteger('pelanggan_corporate_id');
            $table->string('kode_corporate')->nullable();
            $table->date('tgl');
            $table->date('proforma_tgl')->nullable();
            $table->integer('syarat_bayar')->default(14); // TOP in days
            $table->date('tempo');
            $table->decimal('subtotal', 15, 2)->default(0);
            $table->decimal('pajak', 15, 2)->default(0);
            $table->decimal('potongan', 15, 2)->default(0);
            $table->decimal('total', 15, 2)->default(0);
            $table->text('kolom_pembayaran')->nullable();
            $table->text('kolom_tagihan')->nullable();
            $table->enum('status', ['draft', 'dikirim', 'disetujui', 'ditolak', 'dikonversi'])->default('draft');
            $table->string('file')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();

            $table->foreign('pelanggan_corporate_id')->references('id')->on('pelanggan_corporates')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('proforma_invoices');
    }
};
