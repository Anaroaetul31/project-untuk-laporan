<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transaksi_gudang', function (Blueprint $table) {
            if (!Schema::hasColumn('transaksi_gudang', 'gudang_tujuan_id')) {
                $table->foreignId('gudang_tujuan_id')->nullable()->after('gudang_id')->constrained('gudangs')->onDelete('cascade');
            }
        });

        // Modify column jenis_transaksi to allow 'PINDAH'
        try {
            DB::statement("ALTER TABLE transaksi_gudang MODIFY COLUMN jenis_transaksi ENUM('MASUK', 'KELUAR', 'PINDAH') NOT NULL");
        } catch (\Exception $e) {
            // Fallback if DB driver is SQLite or alter enum behaves differently
            Schema::table('transaksi_gudang', function (Blueprint $table) {
                $table->string('jenis_transaksi', 20)->change();
            });
        }

        // Migrate existing split transfer records (WT/...-OUT and WT/...-IN) into single PINDAH records
        $outTrxs = DB::table('transaksi_gudang')->where('kode_transaksi', 'LIKE', '%-OUT')->get();

        foreach ($outTrxs as $out) {
            $baseCode = str_replace('-OUT', '', $out->kode_transaksi);
            $inCode = $baseCode . '-IN';

            $inTrx = DB::table('transaksi_gudang')->where('kode_transaksi', $inCode)->first();

            if ($inTrx) {
                // Clean up user notes if they contain auto-generated prefixes
                $cleanKet = preg_replace('/^\[PINDAH\]\s*/i', '', $out->keterangan ?? '');
                $cleanKet = preg_replace('/\s*\(Pengeluaran\)$/i', '', $cleanKet);

                DB::table('transaksi_gudang')
                    ->where('id', $out->id)
                    ->update([
                        'kode_transaksi' => $baseCode,
                        'jenis_transaksi' => 'PINDAH',
                        'gudang_tujuan_id' => $inTrx->gudang_id,
                        'keterangan' => $cleanKet,
                    ]);

                // Delete details and parent record for -IN
                DB::table('detail_transaksi_gudang')->where('transaksi_gudang_id', $inTrx->id)->delete();
                DB::table('transaksi_gudang')->where('id', $inTrx->id)->delete();
            }
        }
    }

    public function down(): void
    {
        Schema::table('transaksi_gudang', function (Blueprint $table) {
            if (Schema::hasColumn('transaksi_gudang', 'gudang_tujuan_id')) {
                $table->dropForeign(['gudang_tujuan_id']);
                $table->dropColumn('gudang_tujuan_id');
            }
        });

        try {
            DB::statement("ALTER TABLE transaksi_gudang MODIFY COLUMN jenis_transaksi ENUM('MASUK', 'KELUAR') NOT NULL");
        } catch (\Exception $e) {
            // ignore fallback
        }
    }
};
