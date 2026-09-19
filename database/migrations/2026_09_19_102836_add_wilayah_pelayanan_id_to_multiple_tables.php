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
        $tables = ['gudangs', 'purchase_orders', 'faktur_pemasok', 'asets'];

        foreach ($tables as $tableName) {
            if (!Schema::hasColumn($tableName, 'wilayah_pelayanan_id')) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->foreignId('wilayah_pelayanan_id')->nullable()->constrained('wilayah_pelayanans')->nullOnDelete();
                });
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $tables = ['gudangs', 'purchase_orders', 'faktur_pemasok', 'asets'];

        foreach ($tables as $tableName) {
            if (Schema::hasColumn($tableName, 'wilayah_pelayanan_id')) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->dropForeign(['wilayah_pelayanan_id']);
                    $table->dropColumn('wilayah_pelayanan_id');
                });
            }
        }
    }
};
