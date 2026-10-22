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
        // 1. Buat tabel pengajuan_lembur
        $empTable = Schema::hasTable('pegawai') ? 'pegawai' : 'employees';
        $userTable = Schema::hasTable('pengguna') ? 'pengguna' : 'users';

        if (! Schema::hasTable('pengajuan_lembur')) {
            Schema::create('pengajuan_lembur', function (Blueprint $table) use ($empTable, $userTable) {
                $table->id();
                $table->foreignId('employee_id')->constrained($empTable)->cascadeOnDelete();
                $table->date('tanggal');
                $table->time('jam_mulai');
                $table->time('jam_selesai');
                $table->decimal('durasi_jam', 5, 2)->default(1.00);
                $table->text('keterangan_pekerjaan');
                $table->enum('status', ['menunggu', 'disetujui', 'ditolak'])->default('menunggu');
                $table->text('catatan_hrd')->nullable();
                $table->foreignId('approved_by')->nullable()->constrained($userTable)->nullOnDelete();
                $table->timestamp('approved_at')->nullable();
                $table->timestamps();

                $table->index(['employee_id', 'tanggal']);
                $table->index(['status', 'tanggal']);
            });
        }

        // 2. Tambah tarif upah_lembur_per_jam di tabel settings
        if (Schema::hasTable('settings')) {
            Schema::table('settings', function (Blueprint $table) {
                if (! Schema::hasColumn('settings', 'upah_lembur_per_jam')) {
                    $table->decimal('upah_lembur_per_jam', 15, 2)->default(20000)->after('bonus_kehadiran_penuh');
                }
            });
        }

        // 3. Tambah kolom overtime di tabel penggajian / payrolls
        $payrollTable = Schema::hasTable('penggajian') ? 'penggajian' : (Schema::hasTable('payrolls') ? 'payrolls' : null);
        if ($payrollTable) {
            Schema::table($payrollTable, function (Blueprint $table) use ($payrollTable) {
                if (! Schema::hasColumn($payrollTable, 'overtime_hours')) {
                    $table->decimal('overtime_hours', 5, 2)->default(0)->after('bonus');
                }
                if (! Schema::hasColumn($payrollTable, 'overtime_pay')) {
                    $table->decimal('overtime_pay', 15, 2)->default(0)->after('overtime_hours');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengajuan_lembur');

        if (Schema::hasTable('settings') && Schema::hasColumn('settings', 'upah_lembur_per_jam')) {
            Schema::table('settings', function (Blueprint $table) {
                $table->dropColumn('upah_lembur_per_jam');
            });
        }

        $payrollTable = Schema::hasTable('penggajian') ? 'penggajian' : (Schema::hasTable('payrolls') ? 'payrolls' : null);
        if ($payrollTable) {
            Schema::table($payrollTable, function (Blueprint $table) use ($payrollTable) {
                $cols = [];
                if (Schema::hasColumn($payrollTable, 'overtime_hours')) {
                    $cols[] = 'overtime_hours';
                }
                if (Schema::hasColumn($payrollTable, 'overtime_pay')) {
                    $cols[] = 'overtime_pay';
                }
                if (! empty($cols)) {
                    $table->dropColumn($cols);
                }
            });
        }
    }
};
