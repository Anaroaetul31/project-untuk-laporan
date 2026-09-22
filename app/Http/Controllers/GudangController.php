<?php

namespace App\Http\Controllers;

use App\Models\Gudang;
use App\Models\Barang;
use App\Models\GudangBarang;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class GudangController extends Controller
{
    /**
     * Display a listing of all warehouses.
     */
    public function index(Request $request)
    {
        // Sync physical warehouse stocks for printed assets
        $asetsInGudang = \App\Models\Aset::where('is_qr_printed', true)
            ->where('status', 'tersedia')
            ->select('gudang_id', 'barang_id')
            ->distinct()
            ->get();

        foreach ($asetsInGudang as $ag) {
            AsetController::syncStokGudang($ag->gudang_id, $ag->barang_id);
        }

        $query = Gudang::with('barangs');

        if (!auth()->user()->hasRole('Super Admin') && auth()->user()->wilayah_pelayanan_id) {
            $query->where('wilayah_pelayanan_id', auth()->user()->wilayah_pelayanan_id);
        }

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function($q) use ($search) {
                $q->where('nama_gudang', 'like', "%{$search}%")
                  ->orWhere('kode_gudang', 'like', "%{$search}%")
                  ->orWhere('alamat_lokasi', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            if ($request->status === 'ada_stok') {
                $query->has('barangs');
            } elseif ($request->status === 'kosong') {
                $query->doesntHave('barangs');
            }
        }

        $gudangs = $query->orderBy('created_at', 'desc')->get();
        $totalGudang = $gudangs->count();

        $gbQuery = GudangBarang::query();
        if (!auth()->user()->hasRole('Super Admin') && auth()->user()->wilayah_pelayanan_id) {
            $wilayahId = auth()->user()->wilayah_pelayanan_id;
            $gbQuery->whereHas('gudang', function ($q) use ($wilayahId) {
                $q->where('wilayah_pelayanan_id', $wilayahId);
            });
        }
        
        $totalItemTerkelola = (clone $gbQuery)->count();
        $totalStokFisikSemuaGudang = (clone $gbQuery)->sum('stok');

        $wilayahList = auth()->user()->hasRole('Super Admin') ? \App\Models\WilayahPelayanan::orderBy('nama_wilayah', 'asc')->get() : [];

        return view('gudang.index', compact(
            'gudangs',
            'totalGudang',
            'totalItemTerkelola',
            'totalStokFisikSemuaGudang',
            'wilayahList'
        ));
    }

    /**
     * Return warehouse cards data in JSON format for real-time AJAX.
     */
    public function getDataJson(Request $request)
    {
        $query = Gudang::with('barangs');

        if (!auth()->user()->hasRole('Super Admin') && auth()->user()->wilayah_pelayanan_id) {
            $query->where('wilayah_pelayanan_id', auth()->user()->wilayah_pelayanan_id);
        }

        $search = '';
        $searchParam = $request->input('search');
        if (is_array($searchParam) && isset($searchParam['value'])) {
            $search = trim((string)$searchParam['value']);
        } elseif (is_string($searchParam)) {
            $search = trim($searchParam);
        }
        if (!$search && $request->filled('q')) {
            $search = trim((string)$request->input('q'));
        }

        if ($search !== '') {
            $query->where(function($q) use ($search) {
                $q->where('nama_gudang', 'like', "%{$search}%")
                  ->orWhere('kode_gudang', 'like', "%{$search}%")
                  ->orWhere('alamat_lokasi', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            if ($request->status === 'ada_stok') {
                $query->has('barangs');
            } elseif ($request->status === 'kosong') {
                $query->doesntHave('barangs');
            }
        }

        $gudangs = $query->orderBy('created_at', 'desc')->get();

        $html = view('gudang.partials.cards', compact('gudangs'))->render();

        return response()->json([
            'status' => 'success',
            'count' => $gudangs->count(),
            'html' => $html,
        ]);
    }

    /**
     * Store a newly created warehouse in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_gudang' => 'required|string|max:255',
            'alamat_lokasi' => 'nullable|string|max:255',
            'keterangan' => 'nullable|string',
            'wilayah_pelayanan_id' => 'nullable|exists:wilayah_pelayanans,id|unique:gudangs,wilayah_pelayanan_id',
        ], [
            'wilayah_pelayanan_id.unique' => 'Wilayah ini sudah memiliki gudang (1 wilayah = 1 gudang).',
        ]);

        // Auto-generate Kode Gudang if empty (e.g., GDG-001)
        $nextId = (Gudang::max('id') ?? 0) + 1;
        $kodeGudang = 'GDG-' . str_pad($nextId, 3, '0', STR_PAD_LEFT);

        $wilayahId = auth()->user()->hasRole('Super Admin') ? $request->wilayah_pelayanan_id : auth()->user()->wilayah_pelayanan_id;

        Gudang::create([
            'kode_gudang' => $kodeGudang,
            'nama_gudang' => $request->nama_gudang,
            'alamat_lokasi' => $request->alamat_lokasi,
            'keterangan' => $request->keterangan,
            'wilayah_pelayanan_id' => $wilayahId,
        ]);

        return redirect()->route('gudang.index')->with('success', 'Gudang baru berhasil ditambahkan!');
    }

    /**
     * Display the specified warehouse details and its items.
     */
    public function show($id)
    {
        $asetsInGudang = \App\Models\Aset::where('gudang_id', $id)
            ->where('is_qr_printed', true)
            ->where('status', 'tersedia')
            ->select('gudang_id', 'barang_id')
            ->distinct()
            ->get();

        foreach ($asetsInGudang as $ag) {
            AsetController::syncStokGudang($ag->gudang_id, $ag->barang_id);
        }

        $query = Gudang::with([
            'barangs.asets' => function($q) use ($id) {
                $q->where('gudang_id', $id)->where('is_qr_printed', true)->with(['purchaseOrder', 'fakturPemasok'])->orderBy('id', 'asc');
            },
            'barangs.detailTransaksiGudangs' => function($q) use ($id) {
                $q->whereHas('transaksiGudang', function($tq) use ($id) {
                    $tq->where('gudang_id', $id)->orWhere('gudang_tujuan_id', $id);
                })->with(['transaksiGudang.gudang', 'transaksiGudang.gudangTujuan'])->latest('id');
            }
        ]);

        if (!auth()->user()->hasRole('Super Admin') && auth()->user()->wilayah_pelayanan_id) {
            $query->where('wilayah_pelayanan_id', auth()->user()->wilayah_pelayanan_id);
        }

        $gudang = $query->findOrFail($id);
        $allBarangs = Barang::orderBy('nama_barang', 'asc')->get();

        // Calculate summary for this specific warehouse
        $totalBarangInGudang = $gudang->barangs->count();
        $totalStokInGudang = $gudang->barangs->sum('pivot.stok');
        $stokMenipisCount = $gudang->barangs->filter(function($b) {
            return $b->pivot->stok <= $b->pivot->stok_minimum;
        })->count();
        $totalNilaiGudang = $gudang->barangs->sum(function($b) {
            return $b->pivot->stok * $b->pivot->harga_beli;
        });

        return view('gudang.show', compact(
            'gudang',
            'allBarangs',
            'totalBarangInGudang',
            'totalStokInGudang',
            'stokMenipisCount',
            'totalNilaiGudang'
        ));
    }

    /**
     * Attach / Allocate a item to a specific warehouse.
     */
    public function addBarang(Request $request, $gudang_id)
    {
        $request->validate([
            'barang_id'     => 'required|exists:barang,id',
            'stok_awal'     => 'required|integer|min:0',
            'stok_minimum'  => 'required|integer|min:0',
            'harga_beli'    => 'required|numeric|min:0',
            'lokasi_rak'    => 'nullable|string|max:100',
        ]);

        $gudang = Gudang::findOrFail($gudang_id);
        $barang = Barang::findOrFail($request->barang_id);

        // Check if barang already allocated to this gudang
        $existing = GudangBarang::where('gudang_id', $gudang_id)
                                ->where('barang_id', $request->barang_id)
                                ->first();

        if ($existing) {
            return redirect()->back()->with('error', "Barang '{$barang->nama_barang}' sudah terdaftar di gudang ini! Silakan edit data stok yang sudah ada.");
        }

        $stokAwal = (int) $request->stok_awal;

        // Validasi: stok_awal tidak boleh melebihi sisa stok yang belum dialokasikan
        $totalDiterima  = \App\Models\DetailFakturPemasok::where('barang_id', $barang->id)->sum('jumlah');
        $totalDiGudang  = GudangBarang::where('barang_id', $barang->id)->sum('stok');
        $sisaBelumMasuk = max(0, $totalDiterima - $totalDiGudang);

        if ($totalDiterima > 0 && $stokAwal > $sisaBelumMasuk) {
            $satuanErr = $barang->satuan ?: 'Unit';
            return redirect()->back()->with('error',
                "Gagal! Stok awal ({$stokAwal} {$satuanErr}) melebihi sisa stok yang belum dialokasikan. " .
                "Maksimal yang bisa dialokasikan: {$sisaBelumMasuk} {$satuanErr}."
            )->withInput();
        }

        $gb = GudangBarang::create([
            'gudang_id'     => $gudang_id,
            'barang_id'     => $request->barang_id,
            'stok_awal'     => $stokAwal,
            'stok'          => $stokAwal,
            'stok_minimum'  => (int) $request->stok_minimum,
            'harga_beli'    => (float) $request->harga_beli,
            'lokasi_rak'    => $request->lokasi_rak,
        ]);
        
        activity()
            ->performedOn($gb)
            ->event('created')
            ->withProperties(['attributes' => $gb->toArray()])
            ->log('created');

        // Sync main Barang total stock
        $totalStok = GudangBarang::where('barang_id', $barang->id)->sum('stok');
        $barang->stok = $totalStok;
        $barang->saveQuietly();

        $satuanText = $barang->satuan ? " {$barang->satuan}" : " Unit";

        return redirect()->route('gudang.show', $gudang_id)->with('success', "Barang '{$barang->nama_barang}' (Stok Awal: {$stokAwal}{$satuanText}) berhasil dialokasikan ke gudang ini!");
    }

    /**
     * Update item parameters in a specific warehouse.
     */
    public function updateBarang(Request $request, $gudang_id, $barang_id)
    {
        $gb = GudangBarang::where('gudang_id', $gudang_id)
                          ->where('barang_id', $barang_id)
                          ->firstOrFail();

        $stokSekarang = $gb->stok;
        $barang = Barang::findOrFail($barang_id);

        $request->validate([
            'stok' => [
                'required',
                'integer',
                'min:0',
                'max:' . $stokSekarang,
            ],
            'stok_minimum' => 'required|integer|min:0',
            'harga_beli' => 'required|numeric|min:0',
            'lokasi_rak' => 'nullable|string|max:100',
        ], [
            'stok.max' => "Stok tidak boleh melebihi stok saat ini ({$stokSekarang} {$barang->satuan}). Gunakan Transaksi MASUK untuk menambah stok.",
        ]);

        $oldGb = $gb->getOriginal();
        
        $gb->update([
            'stok' => (int) $request->stok,
            'stok_minimum' => (int) $request->stok_minimum,
            'harga_beli' => (float) $request->harga_beli,
            'lokasi_rak' => $request->lokasi_rak,
        ]);

        $changes = $gb->getChanges();
        if (!empty($changes)) {
            activity()
                ->performedOn($gb)
                ->event('updated')
                ->withProperties([
                    'attributes' => $changes,
                    'old' => array_intersect_key($oldGb, $changes)
                ])
                ->log('updated');
        }

        // Sync main Barang total stock
        $totalStok = GudangBarang::where('barang_id', $barang->id)->sum('stok');
        $barang->stok = $totalStok;
        $barang->saveQuietly();

        return redirect()->route('gudang.show', $gudang_id)->with('success', 'Data barang di gudang berhasil diperbarui!');
    }

    /**
     * Remove item from a specific warehouse.
     */
    public function removeBarang($gudang_id, $barang_id)
    {
        $gb = GudangBarang::where('gudang_id', $gudang_id)
                    ->where('barang_id', $barang_id)
                    ->first();
                    
        if ($gb) {
            $oldGb = $gb->toArray();
            $gb->delete();
            
            activity()
                ->performedOn($gb)
                ->event('deleted')
                ->withProperties(['attributes' => $oldGb])
                ->log('deleted');
        }

        // Sync main Barang total stock
        $barang = Barang::find($barang_id);
        if ($barang) {
            $totalStok = GudangBarang::where('barang_id', $barang->id)->sum('stok');
            $barang->stok = $totalStok;
            $barang->saveQuietly();
        }

        return redirect()->route('gudang.show', $gudang_id)->with('success', 'Barang berhasil dihapus dari gudang ini!');
    }



    /**
     * Update warehouse details.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_gudang' => 'required|string|max:255',
            'alamat_lokasi' => 'nullable|string|max:255',
            'keterangan' => 'nullable|string',
            'wilayah_pelayanan_id' => 'nullable|exists:wilayah_pelayanans,id|unique:gudangs,wilayah_pelayanan_id,' . $id,
        ], [
            'wilayah_pelayanan_id.unique' => 'Wilayah ini sudah memiliki gudang (1 wilayah = 1 gudang).',
        ]);

        $gudang = Gudang::findOrFail($id);
        $data = $request->only(['nama_gudang', 'alamat_lokasi', 'keterangan']);
        
        if (auth()->user()->hasRole('Super Admin') && $request->has('wilayah_pelayanan_id')) {
            $data['wilayah_pelayanan_id'] = $request->wilayah_pelayanan_id;
        }

        $gudang->update($data);

        return redirect()->route('gudang.index')->with('success', 'Data gudang berhasil diperbarui!');
    }

    /**
     * Remove the specified warehouse from storage.
     */
    public function destroy($id)
    {
        $gudang = Gudang::findOrFail($id);
        $gudang->delete();

        return redirect()->route('gudang.index')->with('success', 'Gudang berhasil dihapus!');
    }
}
