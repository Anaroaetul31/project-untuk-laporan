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
            $table->foreignId('master_rekening_id')->nullable()->after('kode_agent')->constrained('master_rekenings')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pelanggan_corporates', function (Blueprint $table) {
            $table->dropConstrainedForeignId('master_rekening_id');
        });
    }
};
