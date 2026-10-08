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
        Schema::rename('payrolls', 'penggajian');
        Schema::rename('attendances', 'absensi');
        Schema::rename('schedules', 'jadwal_kerja');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::rename('penggajian', 'payrolls');
        Schema::rename('absensi', 'attendances');
        Schema::rename('jadwal_kerja', 'schedules');
    }
};
