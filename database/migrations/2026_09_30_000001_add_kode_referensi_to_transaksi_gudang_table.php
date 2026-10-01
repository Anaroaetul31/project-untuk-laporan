<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Defensif: DB dev bisa dalam keadaan parsial (tabel di-drop manual
        // tanpa rollback). Lewati bila tabel induk belum ada.
        if (! Schema::hasTable('transaksi_gudang')) {
            return;
        }
        if (Schema::hasColumn('transaksi_gudang', 'kode_referensi')) {
            return;
        }
        Schema::table('transaksi_gudang', function (Blueprint $table) {
            $table->string('kode_referensi', 100)->nullable()->after('kode_transaksi');
        });

        // Backfill via PHP loop (bukan SQL SUBSTRING) karena kode lama
        // memakai sanitasi preg_replace sehingga tidak 1:1 dengan ref asli.
        // Format lama: RETUR-{kode_referensi tersanitasi}.
        DB::table('transaksi_gudang')
            ->where('kode_transaksi', 'like', 'RETUR-%')
            ->whereNull('kode_referensi')
            ->orderBy('id')
            ->chunkById(200, function ($rows) {
                foreach ($rows as $row) {
                    $ref = substr((string) $row->kode_transaksi, 6);
                    if ($ref === '') {
                        continue;
                    }
                    // Hindari pelanggaran unique bila ada duplikat ref lama.
                    $exists = DB::table('transaksi_gudang')
                        ->where('kode_referensi', $ref)
                        ->exists();
                    if ($exists) {
                        continue;
                    }
                    DB::table('transaksi_gudang')
                        ->where('id', $row->id)
                        ->update(['kode_referensi' => $ref]);
                }
            });

        Schema::table('transaksi_gudang', function (Blueprint $table) {
            $table->unique('kode_referensi', 'transaksi_gudang_kode_referensi_unique');
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('transaksi_gudang')
            || ! Schema::hasColumn('transaksi_gudang', 'kode_referensi')) {
            return;
        }
        Schema::table('transaksi_gudang', function (Blueprint $table) {
            $table->dropUnique('transaksi_gudang_kode_referensi_unique');
            $table->dropColumn('kode_referensi');
        });
    }
};
