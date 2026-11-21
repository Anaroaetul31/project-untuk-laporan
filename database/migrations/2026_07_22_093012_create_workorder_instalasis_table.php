<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('workorder_instalasis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pelanggan_id')->constrained('pelanggan_corporates')->cascadeOnDelete();
            $table->string('nomor_wo', 50)->unique();
            $table->date('tanggal');
            $table->string('status', 50)->default('draft');
            $table->foreignId('teknisi_1')->nullable()->constrained('pegawais')->nullOnDelete();
            $table->json('teknisi_2')->nullable();
            $table->time('jam_mulai')->nullable();
            $table->time('jam_selesai')->nullable();
            $table->text('catatan_noc')->nullable();
            $table->text('catatan')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('workorder_instalasis');
    }
};