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
        Schema::table('master_rekenings', function (Blueprint $table) {
            if (Schema::hasColumn('master_rekenings', 'no_rekening')) {
                $table->renameColumn('no_rekening', 'nomor_rekening');
            }
            if (Schema::hasColumn('master_rekenings', 'tipe_rekening')) {
                $table->renameColumn('tipe_rekening', 'tipe');
            }
        });
        
        Schema::table('master_rekenings', function (Blueprint $table) {
            if (!Schema::hasColumn('master_rekenings', 'is_active')) {
                // Determine which column to place it after
                $afterColumn = Schema::hasColumn('master_rekenings', 'tipe') ? 'tipe' : 'id';
                $table->boolean('is_active')->default(true)->after($afterColumn);
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('master_rekenings', function (Blueprint $table) {
            if (Schema::hasColumn('master_rekenings', 'nomor_rekening')) {
                $table->renameColumn('nomor_rekening', 'no_rekening');
            }
            if (Schema::hasColumn('master_rekenings', 'tipe')) {
                $table->renameColumn('tipe', 'tipe_rekening');
            }
            if (Schema::hasColumn('master_rekenings', 'is_active')) {
                $table->dropColumn('is_active');
            }
        });
    }
};
