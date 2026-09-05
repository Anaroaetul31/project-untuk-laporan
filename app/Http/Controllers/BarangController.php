<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Gudang;
use App\Models\GudangBarang;
use App\Models\DetailTransaksiGudang;
use App\Services\LayananKodeOtomatis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BarangController extends Controller
{
    public function index(Request $request)
    {
        $query = Barang::with('gudangs');

        if ($request->filled('tipe_item') && in_array($request->tipe_item, ['stok', 'aset'])) {
            $query->where('tipe_item', $request->tipe_item);
        }

        $search = $request->input('search', $request->input('q'));
        if (!empty($search)) {
            $q = trim($search);
            $query->where(function($builder) use ($q) {
                $builder->where('nama_barang', 'like', "%{$q}%")
                       ->orWhere('kode_barang', 'like', "%{$q}%");
            });
        }

        $barang = $query->latest()->paginate(10)->withQueryString();
        $kodeOtomatis = LayananKodeOtomatis::buatKodeBarang();
        $gudangList = Gudang::orderBy('nama_gudang', 'asc')->get();

        $countAsetTetap = Barang::where('tipe_item', 'aset')->count();
        $countAsetTidakTetap = Barang::where(function($q) {
            $q->where('tipe_item', 'stok')->orWhereNull('tipe_item');
        })->count();

        return view('barang.index', compact('barang', 'kodeOtomatis', 'gudangList', 'countAsetTetap', 'countAsetTidakTetap'));
    }

    public function stok(Request $request)
    {
        $query = Barang::with('gudangs')->orderBy('nama_barang', 'asc');

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function($q) use ($search) {
                $q->where('nama_barang', 'like', "%{$search}%")
                  ->orWhere('kode_barang', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            if ($request->status === 'kritis') {
                $query->where('stok', 0);
            } elseif ($request->status === 'menipis') {
                $query->where('stok', '>', 0)->whereColumn('stok', '<=', 'stok_minimum');
            } elseif ($request->status === 'optimal') {
                $query->whereColumn('stok', '>', 'stok_minimum');
            }
        }

        $barang = $query->paginate(15)->withQueryString();
        return view('barang.stok', compact('barang'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'satuan' => 'required|string|max:50',
            'tipe_item' => 'nullable|in:stok,aset',
            'gudang_id' => 'nullable|exists:gudangs,id',
            'stok_awal' => 'nullable|integer|min:0',
            'stok_minimum' => 'nullable|integer|min:0',
            'harga_beli' => 'nullable|numeric|min:0',
            'lokasi_rak' => 'nullable|string|max:100',
        ]);

        try {
            DB::beginTransaction();

            $kodeBarang = LayananKodeOtomatis::buatKodeBarang();

            $b = Barang::create([
                'kode_barang' => $kodeBarang,
                'nama_barang' => $request->nama_barang,
                'satuan' => $request->satuan,
                'tipe_item' => $request->tipe_item ?? 'stok',
                'harga_beli' => $request->harga_beli ?? 0,
                'stok' => $request->stok_awal ?? 0,
                'stok_minimum' => $request->stok_minimum ?? 5,
            ]);

            // If a warehouse was selected during creation, allocate to that gudang_barang immediately
            if ($request->filled('gudang_id')) {
                $stokAwal = (int) ($request->stok_awal ?? 0);
                GudangBarang::create([
                    'gudang_id' => $request->gudang_id,
                    'barang_id' => $b->id,
                    'stok_awal' => $stokAwal,
                    'stok' => $stokAwal,
                    'stok_minimum' => (int) ($request->stok_minimum ?? 5),
                    'harga_beli' => (float) ($request->harga_beli ?? 0),
                    'lokasi_rak' => $request->lokasi_rak,
                ]);
            }

            DB::commit();
            return redirect()->route('barang.index')->with('success', 'Master Barang berhasil disimpan dengan kode: ' . $kodeBarang);
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal menyimpan barang: ' . $e->getMessage())->withInput();
        }
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'satuan' => 'required|string|max:50',
            'tipe_item' => 'nullable|in:stok,aset',
        ]);

        try {
            DB::beginTransaction();

            $barang = Barang::findOrFail($id);
            $barang->update([
                'nama_barang' => $request->nama_barang,
                'satuan' => $request->satuan,
                'tipe_item' => $request->tipe_item ?? $barang->tipe_item ?? 'stok',
            ]);

            // Sync nama_aset across existing records
            \App\Models\Aset::where('barang_id', $barang->id)->update([
                'nama_aset' => $barang->nama_barang
            ]);

            DB::commit();
            return redirect()->route('barang.index')->with('success', 'Master Barang berhasil diperbarui!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal memperbarui barang: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        $barang = Barang::with('gudangs')->findOrFail($id);
        $riwayat = DetailTransaksiGudang::with(['transaksiGudang.gudang', 'transaksiGudang.purchaseOrder', 'transaksiGudang.fakturPemasok'])
            ->where('barang_id', $id)
            ->get()
            ->map(function ($detail) {
                $tg = $detail->transaksiGudang;
                return (object) [
                    'tanggal_transaksi' => $tg?->tanggal_transaksi ?? now(),
                    'jenis_transaksi' => $tg?->jenis_transaksi ?? 'MASUK',
                    'gudang' => $tg?->gudang,
                    'purchaseOrder' => $tg?->purchaseOrder,
                    'fakturPemasok' => $tg?->fakturPemasok,
                    'purchase_order_id' => $tg?->purchase_order_id,
                    'jumlah' => $detail->jumlah,
                    'keterangan' => $detail->keterangan_item ?: ($tg?->keterangan ?? '-'),
                ];
            });

        return view('barang.show', compact('barang', 'riwayat'));
    }

    public function destroy($id)
    {
        try {
            DB::beginTransaction();

            $barang = Barang::findOrFail($id);

            // Cek apakah barang memiliki unit aset yang sedang TERPASANG di pelanggan
            $terpasangCount = \App\Models\Aset::where(function($q) use ($barang) {
                $q->where('barang_id', $barang->id)
                  ->orWhere('nama_aset', $barang->nama_barang);
            })->where('status', 'terpasang')->count();

            if ($terpasangCount > 0) {
                DB::rollBack();
                return redirect()->back()->with('error', 'Barang "' . $barang->nama_barang . '" tidak dapat dihapus karena masih ada ' . $terpasangCount . ' unit aset yang sedang TERPASANG di pelanggan.');
            }

            // Hapus unit aset non-terpasang (tersedia/rusak/maintenance) agar Data Aset tetap bersih & sinkron
            \App\Models\Aset::where(function($q) use ($barang) {
                $q->where('barang_id', $barang->id)
                  ->orWhere('nama_aset', $barang->nama_barang);
            })->delete();

            $barang->delete();

            DB::commit();
            return redirect()->route('barang.index')->with('success', 'Barang "' . $barang->nama_barang . '" berhasil dihapus!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal menghapus barang: ' . $e->getMessage());
        }
    }
}
