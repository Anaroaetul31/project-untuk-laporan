<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Fix GudangBarang with harga_beli = 0 from DetailFakturPemasok or DetailPurchaseOrder
        $gudangBarangs = DB::table('gudang_barang')->where('harga_beli', 0)->orWhereNull('harga_beli')->get();

        foreach ($gudangBarangs as $gb) {
            $harga = 0;
            
            // Check detail_faktur_pemasok
            if (Schema::hasTable('detail_faktur_pemasok')) {
                $detailFaktur = DB::table('detail_faktur_pemasok')
                    ->where('barang_id', $gb->barang_id)
                    ->where('harga_satuan', '>', 0)
                    ->latest('id')
                    ->first();
                if ($detailFaktur) {
                    $harga = (float) $detailFaktur->harga_satuan;
                }
            }

            // Check detail_purchase_orders
            if ($harga <= 0 && Schema::hasTable('detail_purchase_orders')) {
                $detailPo = DB::table('detail_purchase_orders')
                    ->where('barang_id', $gb->barang_id)
                    ->where('harga_satuan', '>', 0)
                    ->latest('id')
                    ->first();
                if ($detailPo) {
                    $harga = (float) $detailPo->harga_satuan;
                }
            }

            if ($harga > 0) {
                DB::table('gudang_barang')->where('id', $gb->id)->update([
                    'harga_beli' => $harga,
                    'harga_beli_terakhir' => $harga,
                ]);

                // Also update master Barang if it's 0
                DB::table('barang')->where('id', $gb->barang_id)->where(function($q) {
                    $q->where('harga_beli', 0)->orWhereNull('harga_beli');
                })->update([
                    'harga_beli' => $harga,
                    'harga_beli_terakhir' => $harga,
                ]);
            }
        }

        // Also fix any Master Barang with harga_beli = 0
        $barangs = DB::table('barang')->where('harga_beli', 0)->orWhereNull('harga_beli')->get();
        foreach ($barangs as $b) {
            $harga = 0;
            if (Schema::hasTable('detail_faktur_pemasok')) {
                $detailFaktur = DB::table('detail_faktur_pemasok')
                    ->where('barang_id', $b->id)
                    ->where('harga_satuan', '>', 0)
                    ->latest('id')
                    ->first();
                if ($detailFaktur) {
                    $harga = (float) $detailFaktur->harga_satuan;
                }
            }

            if ($harga <= 0 && Schema::hasTable('detail_purchase_orders')) {
                $detailPo = DB::table('detail_purchase_orders')
                    ->where('barang_id', $b->id)
                    ->where('harga_satuan', '>', 0)
                    ->latest('id')
                    ->first();
                if ($detailPo) {
                    $harga = (float) $detailPo->harga_satuan;
                }
            }

            if ($harga > 0) {
                DB::table('barang')->where('id', $b->id)->update([
                    'harga_beli' => $harga,
                    'harga_beli_terakhir' => $harga,
                ]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
    }
};
