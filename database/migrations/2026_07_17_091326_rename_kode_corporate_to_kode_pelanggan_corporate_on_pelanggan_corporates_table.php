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
        Schema::table('pelanggan_corporates', function (Blueprint $table) {
            $table->renameColumn('kode_corporate', 'kode_pelanggan_corporate');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pelanggan_corporates', function (Blueprint $table) {
            $table->renameColumn('kode_pelanggan_corporate', 'kode_corporate');
        });
    }
};
