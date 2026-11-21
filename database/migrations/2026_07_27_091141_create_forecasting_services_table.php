<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('forecasting_services', function (Blueprint $table) {
            $table->id();

            $table->foreignId('forecasting_id')
                ->constrained('forecastings')
                ->cascadeOnDelete();

            $table->foreignId('service_id')
                ->constrained('master_services');

            $table->string('deskripsi')->nullable();

            $table->foreignId('vendor_id')
                ->nullable()
                ->constrained('master_vendors')
                ->nullOnDelete();

            $table->decimal('harga', 18, 2)->nullable();

            $table->string('unit')->nullable();

            $table->boolean('ppn')->default(false);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('forecasting_services');
    }
};