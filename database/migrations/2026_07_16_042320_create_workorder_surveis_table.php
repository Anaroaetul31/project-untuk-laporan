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
        Schema::create('workorder_surveis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pelanggan_id')->constrained('pelanggan_corporates')->onDelete('restrict');
            $table->string('nomor_wo', 50)->unique();
            $table->date('tanggal');
            $table->foreignId('teknisi_1')->nullable()->constrained('pegawais')->onDelete('set null');
            $table->json('teknisi_2')->nullable();
            $table->time('jam_mulai')->nullable();
            $table->time('jam_selesai')->nullable();
            $table->string('file')->nullable();
            $table->text('catatan')->nullable();
            $table->string('status')->default('menunggu_penunjukan_teknisi');
            $table->string('progress')->nullable();
            $table->timestamps();

            $table->index('pelanggan_id');
            $table->index('nomor_wo');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('workorder_surveis');
    }
};
