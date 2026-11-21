<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('forecastings', function (Blueprint $table) {
            // Hapus foreign key service_id
            $table->dropForeign(['service_id']);

            // Hapus kolom yang dipindahkan ke forecasting_services
            $table->dropColumn([
                'service_id',
                'harga_satuan',
            ]);
        });
    }

    public function down(): void
    {
        Schema::table('forecastings', function (Blueprint $table) {
            // Kembalikan service_id
            $table->foreignId('service_id')
                ->nullable()
                ->after('tanggal')
                ->constrained('master_services');

            // Kembalikan harga_satuan
            $table->decimal('harga_satuan', 18, 2)
                ->nullable()
                ->after('masa_kontrak_satuan_id');
        });
    }
};