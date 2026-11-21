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
        Schema::create('forecastings', function (Blueprint $table) {
            $table->id();

            // Relasi ke calon pelanggan
            $table->foreignId('pelanggan_corporate_id')
                ->constrained('pelanggan_corporates')
                ->cascadeOnDelete();

            // Nomor forecasting
            $table->string('kode_forecasting')->unique();

            // Tanggal dibuat forecasting
            $table->date('tanggal');

            // Input user
            $table->unsignedSmallInteger('masa_kontrak')->default(12);

            // Draft / Submitted / Approved / Rejected
            $table->string('status', 20)->default('draft');

            // Seluruh isi spreadsheet disimpan dalam JSON
            $table->longText('spreadsheet_json')->nullable();

            // Catatan tambahan
            $table->text('catatan')->nullable();

            // User pembuat
            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('forecastings');
    }
};