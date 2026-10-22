<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Buat tabel master shifts jika belum ada
        if (! Schema::hasTable('shifts')) {
            Schema::create('shifts', function (Blueprint $table) {
                $table->id();
                $table->string('nama_shift');
                $table->string('kode_shift', 20)->nullable();
                $table->time('jam_masuk');
                $table->time('jam_pulang');
                $table->unsignedSmallInteger('toleransi_menit')->default(15);
                $table->boolean('lintas_hari')->default(false);
                $table->string('warna', 20)->default('#10b981');
                $table->text('keterangan')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });

            // Seed default shifts
            DB::table('shifts')->insert([
                [
                    'nama_shift' => 'Shift Pagi',
                    'kode_shift' => 'PAGI',
                    'jam_masuk' => '07:00:00',
                    'jam_pulang' => '15:00:00',
                    'toleransi_menit' => 15,
                    'lintas_hari' => false,
                    'warna' => '#10b981',
                    'keterangan' => 'Shift operasional pagi',
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'nama_shift' => 'Shift Siang',
                    'kode_shift' => 'SIANG',
                    'jam_masuk' => '15:00:00',
                    'jam_pulang' => '23:00:00',
                    'toleransi_menit' => 15,
                    'lintas_hari' => false,
                    'warna' => '#f59e0b',
                    'keterangan' => 'Shift operasional siang/sore',
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'nama_shift' => 'Shift Malam',
                    'kode_shift' => 'MALAM',
                    'jam_masuk' => '23:00:00',
                    'jam_pulang' => '07:00:00',
                    'toleransi_menit' => 15,
                    'lintas_hari' => true,
                    'warna' => '#6366f1',
                    'keterangan' => 'Shift operasional malam lintas hari',
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'nama_shift' => 'Reguler / Non-Shift',
                    'kode_shift' => 'REG',
                    'jam_masuk' => '08:00:00',
                    'jam_pulang' => '16:00:00',
                    'toleransi_menit' => 15,
                    'lintas_hari' => false,
                    'warna' => '#0284c7',
                    'keterangan' => 'Jam kerja operasional kantor standar',
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ]);
        }

        // 2. Tambah kolom shift pada tabel jadwal_kerja
        Schema::table('jadwal_kerja', function (Blueprint $table) {
            if (! Schema::hasColumn('jadwal_kerja', 'shift_id')) {
                $table->foreignId('shift_id')->nullable()->after('employee_id')->constrained('shifts')->nullOnDelete();
            }
            if (! Schema::hasColumn('jadwal_kerja', 'toleransi_menit')) {
                $table->unsignedSmallInteger('toleransi_menit')->nullable()->after('end_time');
            }
            if (! Schema::hasColumn('jadwal_kerja', 'lintas_hari')) {
                $table->boolean('lintas_hari')->default(false)->after('toleransi_menit');
            }
        });

        // 3. Tambah kolom shift pada tabel absensi
        Schema::table('absensi', function (Blueprint $table) {
            if (! Schema::hasColumn('absensi', 'shift_id')) {
                $table->foreignId('shift_id')->nullable()->after('employee_id')->constrained('shifts')->nullOnDelete();
            }
            if (! Schema::hasColumn('absensi', 'shift_name')) {
                $table->string('shift_name', 100)->nullable()->after('shift_id');
            }
        });

        // 4. Tambah kolom default_shift_id pada tabel pegawai
        Schema::table('pegawai', function (Blueprint $table) {
            if (! Schema::hasColumn('pegawai', 'default_shift_id')) {
                $table->foreignId('default_shift_id')->nullable()->after('department')->constrained('shifts')->nullOnDelete();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pegawai', function (Blueprint $table) {
            if (Schema::hasColumn('pegawai', 'default_shift_id')) {
                $table->dropForeign(['default_shift_id']);
                $table->dropColumn('default_shift_id');
            }
        });

        Schema::table('absensi', function (Blueprint $table) {
            if (Schema::hasColumn('absensi', 'shift_id')) {
                $table->dropForeign(['shift_id']);
                $table->dropColumn(['shift_id', 'shift_name']);
            }
        });

        Schema::table('jadwal_kerja', function (Blueprint $table) {
            if (Schema::hasColumn('jadwal_kerja', 'shift_id')) {
                $table->dropForeign(['shift_id']);
                $table->dropColumn(['shift_id', 'toleransi_menit', 'lintas_hari']);
            }
        });

        Schema::dropIfExists('shifts');
    }
};
