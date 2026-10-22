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
        Schema::table('pengajuan_lembur', function (Blueprint $table) {
            if (! Schema::hasColumn('pengajuan_lembur', 'durasi_aktual')) {
                $table->decimal('durasi_aktual', 5, 2)->nullable()->after('durasi_jam');
            }
            if (! Schema::hasColumn('pengajuan_lembur', 'jam_pulang_aktual')) {
                $table->time('jam_pulang_aktual')->nullable()->after('durasi_aktual');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pengajuan_lembur', function (Blueprint $table) {
            $table->dropColumn(['durasi_aktual', 'jam_pulang_aktual']);
        });
    }
};
