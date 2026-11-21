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
        Schema::table('dokumen_pelanggans', function (Blueprint $table) {
            if (Schema::hasColumn('dokumen_pelanggans', 'tanggal') && !Schema::hasColumn('dokumen_pelanggans', 'tanggal_dokumen')) {
                $table->renameColumn('tanggal', 'tanggal_dokumen');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('dokumen_pelanggans', function (Blueprint $table) {
            if (Schema::hasColumn('dokumen_pelanggans', 'tanggal_dokumen') && !Schema::hasColumn('dokumen_pelanggans', 'tanggal')) {
                $table->renameColumn('tanggal_dokumen', 'tanggal');
            }
        });
    }
};
