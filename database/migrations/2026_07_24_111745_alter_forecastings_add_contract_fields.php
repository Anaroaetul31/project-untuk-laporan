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
        Schema::table('forecastings', function (Blueprint $table) {

            // Service yang dipilih pada Forecasting
            $table->foreignId('service_id')
                ->nullable()
                ->after('tanggal')
                ->constrained('master_services')
                ->cascadeOnUpdate()
                ->nullOnDelete();

            // Satuan masa kontrak (Bulan/Tahun)
            $table->foreignId('masa_kontrak_satuan_id')
                ->nullable()
                ->after('masa_kontrak')
                ->constrained('master_satuans')
                ->cascadeOnUpdate()
                ->nullOnDelete();

            // Harga per bulan
            $table->decimal('harga_satuan', 18, 2)
                ->nullable()
                ->after('masa_kontrak_satuan_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('forecastings', function (Blueprint $table) {

            $table->dropForeign(['service_id']);
            $table->dropForeign(['masa_kontrak_satuan_id']);

            $table->dropColumn([
                'service_id',
                'masa_kontrak_satuan_id',
                'harga_satuan',
            ]);
        });
    }
};
