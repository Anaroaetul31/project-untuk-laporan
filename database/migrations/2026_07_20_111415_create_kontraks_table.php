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
        Schema::create('kontraks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('proposal_id')->constrained('proposal_teknis')->onDelete('cascade');
            $table->string('nomor_kontrak')->unique();
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');
            $table->integer('minimal_jangka_kontrak')->comment('Dalam bulan/tahun');
            $table->string('uptime')->nullable();
            $table->string('response_time')->nullable();
            $table->string('resolution_time')->nullable();
            $table->decimal('denda', 15, 2)->nullable();
            $table->string('lama_isolir')->nullable();
            $table->string('lama_terminate')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kontraks');
    }
};
