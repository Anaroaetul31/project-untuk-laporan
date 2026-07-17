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
            $table->foreignId('cluster_id')->nullable()->after('titik_koordinat')->constrained('master_clusters')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pelanggan_corporates', function (Blueprint $table) {
            $table->dropConstrainedForeignId('cluster_id');
        });
    }
};
