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
        Schema::create('service_corporates', function (Blueprint $table) {
            $table->id();
            $table->string('kode')->unique();
            $table->text('nama');
            $table->decimal('harga', 15, 2);
            $table->boolean('ppn')->default(true);
            $table->string('unit'); // Contoh: 'bulan', 'tahun', 'unit'
            $table->boolean('colo')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('service_corporates');
    }
};
