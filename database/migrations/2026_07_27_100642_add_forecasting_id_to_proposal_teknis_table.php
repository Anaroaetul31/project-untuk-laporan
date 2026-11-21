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
        Schema::table('proposal_teknis', function (Blueprint $table) {
            $table->foreignId('forecasting_id')
                ->nullable()
                ->unique()
                ->after('pelanggan_corporate_id')
                ->constrained('forecastings')
                ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('proposal_teknis', function (Blueprint $table) {
            $table->dropForeign(['forecasting_id']);
            $table->dropColumn('forecasting_id');
        });
    }
};
