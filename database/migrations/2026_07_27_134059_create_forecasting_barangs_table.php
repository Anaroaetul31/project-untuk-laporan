<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('forecasting_barangs', function (Blueprint $table) {
            $table->id();

            $table->foreignId('forecasting_id')
                ->constrained('forecastings')
                ->cascadeOnDelete();

            $table->foreignId('barang_id')
                ->constrained('master_barangs')
                ->restrictOnDelete();

            $table->integer('jumlah')->default(1);
            $table->string('satuan')->nullable();
            $table->text('keterangan')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('forecasting_barangs');
    }
};