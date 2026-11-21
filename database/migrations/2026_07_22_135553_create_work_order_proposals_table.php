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
         Schema::create('work_order_proposals', function (Blueprint $table) {
             $table->id();
             $table->unsignedBigInteger('work_order_id')->unique();
             $table->string('nomor_proposal', 50)->unique();
             $table->string('status', 50)->default('menunggu_ttd');
             
             $table->longText('ttd_teknisi')->nullable();
             $table->string('ttd_teknisi_type', 20)->nullable();
             $table->timestamp('ttd_teknisi_at')->nullable();
             
             $table->longText('ttd_pelanggan')->nullable();
             $table->string('ttd_pelanggan_type', 20)->nullable();
             $table->timestamp('ttd_pelanggan_at')->nullable();
             
             $table->string('pdf_path', 255)->nullable();
             $table->timestamp('generated_at')->nullable();
             
             $table->unsignedBigInteger('created_by')->nullable();
             $table->timestamps();
             
             $table->foreign('work_order_id')->references('id')->on('workorder_instalasis')->onDelete('cascade');
             $table->foreign('created_by')->references('id')->on('users')->onDelete('set null');
             $table->index('status');
         });
     }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('work_order_proposals');
    }
};
