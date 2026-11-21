<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('berita_acara_instalasis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('work_order_id')->constrained('workorder_instalasis')->cascadeOnDelete();
            $table->string('nomor_ba', 50)->unique();
            $table->string('status', 50)->default('menunggu_ttd');
            $table->text('ttd_teknisi')->nullable();
            $table->string('ttd_teknisi_type', 20)->nullable();
            $table->timestamp('ttd_teknisi_at')->nullable();
            $table->text('ttd_pelanggan')->nullable();
            $table->string('ttd_pelanggan_type', 20)->nullable();
            $table->timestamp('ttd_pelanggan_at')->nullable();
            $table->string('pdf_path', 255)->nullable();
            $table->timestamp('generated_at')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('berita_acara_instalasis');
    }
};
