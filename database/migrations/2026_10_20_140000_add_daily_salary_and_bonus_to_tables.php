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
        // 1. Tambah pengaturan upah harian & bonus di tabel settings
        if (Schema::hasTable('settings')) {
            Schema::table('settings', function (Blueprint $table) {
                if (! Schema::hasColumn('settings', 'gaji_harian_default')) {
                    $table->decimal('gaji_harian_default', 15, 2)->default(150000)->after('jam_pulang');
                }
                if (! Schema::hasColumn('settings', 'bonus_kehadiran_penuh')) {
                    $table->decimal('bonus_kehadiran_penuh', 15, 2)->default(300000)->after('gaji_harian_default');
                }
                if (! Schema::hasColumn('settings', 'max_terlambat_bonus')) {
                    $table->integer('max_terlambat_bonus')->default(0)->after('bonus_kehadiran_penuh');
                }
            });
        }

        // 2. Tambah rincian upah harian, hari kerja, dan bonus di tabel penggajian
        $payrollTable = Schema::hasTable('penggajian') ? 'penggajian' : (Schema::hasTable('payrolls') ? 'payrolls' : null);
        if ($payrollTable) {
            Schema::table($payrollTable, function (Blueprint $table) use ($payrollTable) {
                if (! Schema::hasColumn($payrollTable, 'salary_type')) {
                    $table->string('salary_type')->default('harian')->after('status');
                }
                if (! Schema::hasColumn($payrollTable, 'daily_rate')) {
                    $table->decimal('daily_rate', 15, 2)->default(0)->after('salary_type');
                }
                if (! Schema::hasColumn($payrollTable, 'total_days_worked')) {
                    $table->integer('total_days_worked')->default(0)->after('daily_rate');
                }
                if (! Schema::hasColumn($payrollTable, 'late_days')) {
                    $table->integer('late_days')->default(0)->after('total_days_worked');
                }
                if (! Schema::hasColumn($payrollTable, 'bonus')) {
                    $table->decimal('bonus', 15, 2)->default(0)->after('late_days');
                }
                if (! Schema::hasColumn($payrollTable, 'bonus_notes')) {
                    $table->string('bonus_notes')->nullable()->after('bonus');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('settings')) {
            Schema::table('settings', function (Blueprint $table) {
                $cols = [];
                if (Schema::hasColumn('settings', 'gaji_harian_default')) {
                    $cols[] = 'gaji_harian_default';
                }
                if (Schema::hasColumn('settings', 'bonus_kehadiran_penuh')) {
                    $cols[] = 'bonus_kehadiran_penuh';
                }
                if (Schema::hasColumn('settings', 'max_terlambat_bonus')) {
                    $cols[] = 'max_terlambat_bonus';
                }
                if (! empty($cols)) {
                    $table->dropColumn($cols);
                }
            });
        }

        $payrollTable = Schema::hasTable('penggajian') ? 'penggajian' : (Schema::hasTable('payrolls') ? 'payrolls' : null);
        if ($payrollTable) {
            Schema::table($payrollTable, function (Blueprint $table) use ($payrollTable) {
                $cols = [];
                if (Schema::hasColumn($payrollTable, 'salary_type')) {
                    $cols[] = 'salary_type';
                }
                if (Schema::hasColumn($payrollTable, 'daily_rate')) {
                    $cols[] = 'daily_rate';
                }
                if (Schema::hasColumn($payrollTable, 'total_days_worked')) {
                    $cols[] = 'total_days_worked';
                }
                if (Schema::hasColumn($payrollTable, 'late_days')) {
                    $cols[] = 'late_days';
                }
                if (Schema::hasColumn($payrollTable, 'bonus')) {
                    $cols[] = 'bonus';
                }
                if (Schema::hasColumn($payrollTable, 'bonus_notes')) {
                    $cols[] = 'bonus_notes';
                }
                if (! empty($cols)) {
                    $table->dropColumn($cols);
                }
            });
        }
    }
};
