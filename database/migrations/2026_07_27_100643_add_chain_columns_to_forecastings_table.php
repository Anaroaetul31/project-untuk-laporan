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
            // Diisi hanya untuk forecasting pertama dalam satu rantai (sumber data dari WO Survei).
            $table->foreignId('workorder_survei_id')
                ->nullable()
                ->after('pelanggan_corporate_id')
                ->constrained('workorder_surveis')
                ->nullOnDelete();

            // Diisi untuk forecasting ke-2 dan seterusnya (hasil negosiasi ulang),
            // mengarah ke forecasting sebelumnya sebagai sumber data.
            $table->foreignId('previous_forecasting_id')
                ->nullable()
                ->after('workorder_survei_id')
                ->constrained('forecastings')
                ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('forecastings', function (Blueprint $table) {
            $table->dropForeign(['workorder_survei_id']);
            $table->dropForeign(['previous_forecasting_id']);
            $table->dropColumn(['workorder_survei_id', 'previous_forecasting_id']);
        });
    }
};
