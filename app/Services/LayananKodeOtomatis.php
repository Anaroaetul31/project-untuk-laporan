<?php

namespace App\Services;

use App\Models\Barang;
use App\Models\FakturPemasok;
use App\Models\Pemasok;
use App\Models\PurchaseOrder;
use App\Models\TransaksiGudang;
use Illuminate\Support\Carbon;

class LayananKodeOtomatis
{
    public static function buatKodePemasok(): string
    {
        $last = Pemasok::latest('id')->first();
        $nextId = $last ? $last->id + 1 : 1;
        return 'SUP-' . str_pad($nextId, 3, '0', STR_PAD_LEFT);
    }

    public static function buatKodeBarang(): string
    {
        $last = Barang::latest('id')->first();
        $nextId = $last ? $last->id + 1 : 1;
        return 'BRG-' . str_pad($nextId, 4, '0', STR_PAD_LEFT);
    }

    public static function buatKodePO(): string
    {
        $prefix = 'PO-' . date('Ym') . '-';
        $last = PurchaseOrder::where('kode_po', 'LIKE', $prefix . '%')->latest('id')->first();
        if ($last) {
            $lastNum = (int) substr($last->kode_po, -4);
            $nextNum = $lastNum + 1;
        } else {
            $nextNum = 1;
        }
        return $prefix . str_pad($nextNum, 4, '0', STR_PAD_LEFT);
    }

    public static function buatKodeFaktur(): string
    {
        $prefix = 'INV-' . date('Ym') . '-';
        $last = FakturPemasok::where('kode_faktur', 'LIKE', $prefix . '%')->latest('id')->first();
        if ($last) {
            $lastNum = (int) substr($last->kode_faktur, -4);
            $nextNum = $lastNum + 1;
        } else {
            $nextNum = 1;
        }
        return $prefix . str_pad($nextNum, 4, '0', STR_PAD_LEFT);
    }

    public static function buatKodeTransaksiGudang(string $jenis = 'MASUK'): string
    {
        return self::buatKodeWT();
    }

    /**
     * Generate automatic Warehouse Transaction code in format: WT/YYYY/MM/001
     * Resets sequence back to 001 every new month.
     */
    public static function buatKodeWT(?Carbon $date = null): string
    {
        $targetDate = $date ?? now();
        $year = $targetDate->format('Y');
        $month = $targetDate->format('m');
        $prefix = 'WT/' . $year . '/' . $month . '/';

        $last = TransaksiGudang::where('kode_transaksi', 'LIKE', $prefix . '%')
            ->latest('id')
            ->first();

        if ($last) {
            $parts = explode('/', $last->kode_transaksi);
            $lastNum = (int) end($parts);
            $nextNum = $lastNum + 1;
        } else {
            $nextNum = 1;
        }

        return $prefix . str_pad($nextNum, 3, '0', STR_PAD_LEFT);
    }

    /**
     * Generate automatic Barang Masuk code in format: BM/YYYY/MM/001
     * Sekuens sendiri (tidak memakai WT) agar retur/inbound API tidak
     * mencampuri penomoran transaksi gudang manual. Reset tiap bulan.
     */
    public static function buatKodeBM(?Carbon $date = null): string
    {
        $targetDate = $date ?? now();
        $year = $targetDate->format('Y');
        $month = $targetDate->format('m');
        $prefix = 'BM/' . $year . '/' . $month . '/';

        $last = TransaksiGudang::where('kode_transaksi', 'LIKE', $prefix . '%')
            ->lockForUpdate()
            ->orderByDesc('id')
            ->first();

        if ($last) {
            $parts = explode('/', $last->kode_transaksi);
            $lastNum = (int) end($parts);
            $nextNum = $lastNum + 1;
        } else {
            $nextNum = 1;
        }

        return $prefix . str_pad($nextNum, 3, '0', STR_PAD_LEFT);
    }

    public static function buatKodePembayaranTermin(): string
    {
        $prefix = 'BYR-' . date('Ym') . '-';
        $last = \App\Models\PembayaranTermin::where('kode_pembayaran', 'LIKE', $prefix . '%')->latest('id')->first();
        if ($last) {
            $lastNum = (int) substr($last->kode_pembayaran, -4);
            $nextNum = $lastNum + 1;
        } else {
            $nextNum = 1;
        }
        return $prefix . str_pad($nextNum, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Generate automatic Transfer Request code in format: TR/YYYY/MM/001
     * Resets sequence back to 001 every new month.
     */
    public static function buatKodePengajuanTransfer(?Carbon $date = null): string
    {
        $targetDate = $date ?? now();
        $year = $targetDate->format('Y');
        $month = $targetDate->format('m');
        $prefix = 'TR/' . $year . '/' . $month . '/';

        $last = \App\Models\PengajuanTransfer::where('kode_pengajuan', 'LIKE', $prefix . '%')
            ->orderByDesc('id')
            ->first();

        if ($last) {
            $parts = explode('/', $last->kode_pengajuan);
            $lastNum = (int) end($parts);
            $nextNum = $lastNum + 1;
        } else {
            $nextNum = 1;
        }

        return $prefix . str_pad($nextNum, 3, '0', STR_PAD_LEFT);
    }
}
