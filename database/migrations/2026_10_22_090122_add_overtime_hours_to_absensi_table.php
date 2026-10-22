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
        $tableName = Schema::hasTable('absensi') ? 'absensi' : (Schema::hasTable('attendances') ? 'attendances' : null);
        if ($tableName) {
            Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                if (! Schema::hasColumn($tableName, 'overtime_hours')) {
                    $table->decimal('overtime_hours', 5, 2)->default(0.00)->after('clock_out_time');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $tableName = Schema::hasTable('absensi') ? 'absensi' : (Schema::hasTable('attendances') ? 'attendances' : null);
        if ($tableName) {
            Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                if (Schema::hasColumn($tableName, 'overtime_hours')) {
                    $table->dropColumn('overtime_hours');
                }
            });
        }
    }
};
