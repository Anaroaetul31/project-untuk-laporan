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
        Schema::create('proposals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('wo_survei_id')->unique()->constrained('workorder_surveis')->onDelete('restrict');
            $table->foreignId('pelanggan_id')->constrained('pelanggan_corporates')->onDelete('restrict');
            $table->date('tanggal_dibuat');
            $table->date('masa_berlaku');
            $table->string('status')->default('review');
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->index('wo_survei_id');
            $table->index('pelanggan_id');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('proposals');
    }
};
