<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('forecasting_barangs', function (Blueprint $table) {
            $table->decimal('harga', 15, 2)->default(0)->after('jumlah');
        });

        Schema::table('pelanggan_corporate_barangs', function (Blueprint $table) {
            $table->decimal('harga', 15, 2)->default(0)->after('jumlah');
        });
    }

    public function down(): void
    {
        Schema::table('forecasting_barangs', function (Blueprint $table) {
            $table->dropColumn('harga');
        });

        Schema::table('pelanggan_corporate_barangs', function (Blueprint $table) {
            $table->dropColumn('harga');
        });
    }
};
