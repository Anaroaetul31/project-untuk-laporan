<?php

namespace App\Http\Controllers;

use App\Models\PermintaanBarang;
use App\Models\Gudang;
use App\Models\TransaksiGudang;
use App\Models\DetailTransaksiGudang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class PermintaanBarangController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        abort_unless(Auth::user()->hasRole('Super Admin') || Auth::user()->hasAnyPermission(['view_gudang', 'view_transaksi_gudang']), 403, 'Akses ditolak.');

        $query = PermintaanBarang::with(['details', 'wilayahPelayanan.gudang', 'gudang']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('kode_permintaan', 'like', "%{$search}%")
                  ->orWhere('referensi_pemasangan_id', 'like', "%{$search}%")
                  ->orWhere('zone_code', 'like', "%{$search}%")
                  ->orWhereHas('wilayahPelayanan', function ($w) use ($search) {
                      $w->where('nama_wilayah', 'like', "%{$search}%")
                        ->orWhere('kota_kab_nama', 'like', "%{$search}%");
                  })
                  ->orWhereHas('gudang', function ($g) use ($search) {
                      $g->where('nama_gudang', 'like', "%{$search}%")
                        ->orWhere('kode_gudang', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('wilayah_pelayanan_id')) {
            $query->where('wilayah_pelayanan_id', $request->wilayah_pelayanan_id);
        }

        if ($request->filled('gudang_id')) {
            $query->where('gudang_id', $request->gudang_id);
        }

        if ($request->filled('tanggal_mulai')) {
            $query->whereDate('tanggal_permintaan', '>=', $request->tanggal_mulai);
        }

        if ($request->filled('tanggal_akhir')) {
            $query->whereDate('tanggal_permintaan', '<=', $request->tanggal_akhir);
        }

        $permintaanBarangs = $query->orderBy('created_at', 'desc')->get(); // Just get it for total count later in view if needed, or pass empty. But actually, view doesn't need to load all of them. So we can just count total.
        $totalPermintaan = PermintaanBarang::count();

        $wilayahList = \App\Models\WilayahPelayanan::orderBy('nama_wilayah', 'asc')->get();
        $gudangList = \App\Models\Gudang::orderBy('nama_gudang', 'asc')->get();

        return view('permintaan_barang.index', compact('totalPermintaan', 'wilayahList', 'gudangList'));
    }

    /**
     * Get data for DataTables (Server-side)
     */
    public function getDataJson(Request $request)
    {
        abort_unless(Auth::user()->hasRole('Super Admin') || Auth::user()->hasAnyPermission(['view_gudang', 'view_transaksi_gudang']), 403, 'Akses ditolak.');

        $query = PermintaanBarang::with(['details', 'wilayahPelayanan.gudang', 'gudang']);

        if ($request->filled('search') && isset($request->search['value'])) {
            $search = trim($request->search['value']);
            $query->where(function ($q) use ($search) {
                $q->where('kode_permintaan', 'like', "%{$search}%")
                  ->orWhere('referensi_pemasangan_id', 'like', "%{$search}%")
                  ->orWhere('zone_code', 'like', "%{$search}%")
                  ->orWhereHas('wilayahPelayanan', function ($w) use ($search) {
                      $w->where('nama_wilayah', 'like', "%{$search}%")
                        ->orWhere('kota_kab_nama', 'like', "%{$search}%");
                  })
                  ->orWhereHas('gudang', function ($g) use ($search) {
                      $g->where('nama_gudang', 'like', "%{$search}%")
                        ->orWhere('kode_gudang', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $totalRecords = PermintaanBarang::count();
        $totalFiltered = $query->count();

        if ($request->has('order')) {
            $orderColumnIndex = $request->order[0]['column'];
            $orderDir = $request->order[0]['dir'];
            $columns = ['id', 'kode_permintaan', 'tanggal_permintaan', 'referensi_pemasangan_id', 'id', 'status', 'id'];

            if (isset($columns[$orderColumnIndex]) && $columns[$orderColumnIndex] != 'id') {
                $query->orderBy($columns[$orderColumnIndex], $orderDir);
            } else {
                $query->orderBy('created_at', 'desc');
            }
        } else {
            $query->orderBy('created_at', 'desc');
        }

        $start = $request->input('start', 0);
        $length = $request->input('length', 10);
        
        if ($length != -1) {
            $query->offset($start)->limit($length);
        }

        $permintaanBarangs = $query->get();
        $data = [];

        foreach ($permintaanBarangs as $pb) {
            // Gudang/Wilayah HTML
            $gudangHtml = '';
            if($pb->gudang) {
                $gudangHtml .= '<p class="font-bold text-slate-800">' . htmlspecialchars($pb->gudang->nama_gudang) . '</p>';
                $gudangHtml .= '<p class="text-xs text-slate-500 font-mono mt-0.5">' . htmlspecialchars($pb->gudang->kode_gudang) . '</p>';
            } elseif($pb->wilayahPelayanan?->gudang) {
                $gudangHtml .= '<p class="font-bold text-slate-800">' . htmlspecialchars($pb->wilayahPelayanan->gudang->nama_gudang) . '</p>';
                $gudangHtml .= '<p class="text-xs text-slate-500 font-mono mt-0.5">' . htmlspecialchars($pb->wilayahPelayanan->gudang->kode_gudang) . '</p>';
            } elseif($pb->wilayah_pelayanan_id) {
                $gudangHtml .= '<p class="text-xs font-medium text-amber-600">Wilayah belum punya gudang</p>';
            } else {
                $gudangHtml .= '<p class="text-xs font-medium text-slate-400 italic">Tanpa wilayah</p>';
            }

            if($pb->wilayahPelayanan) {
                $gudangHtml .= '<p class="text-xs text-slate-500 mt-1">' . htmlspecialchars($pb->wilayahPelayanan->nama_wilayah) . ' <span class="font-mono">(' . htmlspecialchars($pb->zone_code ?? '-') . ')</span></p>';
            } elseif($pb->zone_code) {
                $gudangHtml .= '<p class="text-xs text-slate-500 mt-1 font-mono">' . htmlspecialchars($pb->zone_code) . '</p>';
            } else {
                $gudangHtml .= '<p class="text-xs text-slate-400 mt-1">Tanpa wilayah</p>';
            }

            // Status HTML
            $statusHtml = '';
            if($pb->status == 'Menunggu') {
                $statusHtml = '<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-bold bg-amber-50 text-amber-600 border border-amber-200"><i class="fa-solid fa-clock opacity-70"></i> Menunggu</span>';
            } elseif($pb->status == 'Diproses PO') {
                $statusHtml = '<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-bold bg-blue-50 text-blue-600 border border-blue-200"><i class="fa-solid fa-cart-arrow-down opacity-70"></i> Diproses PO</span>';
            } elseif($pb->status == 'Dikirim') {
                $statusHtml = '<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-bold bg-emerald-50 text-emerald-600 border border-emerald-200"><i class="fa-solid fa-check-circle opacity-70"></i> Dikirim</span>';
            } elseif($pb->status == 'Ditolak') {
                $statusHtml = '<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-bold bg-rose-50 text-rose-600 border border-rose-200"><i class="fa-solid fa-xmark-circle opacity-70"></i> Ditolak</span>';
            }

            // Aksi HTML
            $aksiHtml = '<a href="' . route('permintaan_barang.show', $pb->id) . '" class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 hover:bg-emerald-100 hover:text-emerald-700 transition-colors tooltip-trigger" data-tooltip="Lihat Detail"><i class="fa-solid fa-eye text-sm"></i></a>';

            $data[] = [
                '',
                '<span class="text-sm font-semibold text-slate-700 whitespace-nowrap">' . htmlspecialchars($pb->kode_permintaan) . '</span>',
                '<span class="text-sm text-slate-600 whitespace-nowrap">' . \Carbon\Carbon::parse($pb->tanggal_permintaan)->format('d M Y') . '</span>',
                '<span class="px-2.5 py-1 bg-slate-100 text-slate-600 rounded-lg text-xs font-semibold font-mono border border-slate-200">' . htmlspecialchars($pb->referensi_pemasangan_id ?? '-') . '</span>',
                $gudangHtml,
                $statusHtml,
                $aksiHtml
            ];
        }

        return response()->json([
            "draw" => intval($request->input('draw')),
            "recordsTotal" => intval($totalRecords),
            "recordsFiltered" => intval($totalFiltered),
            "data" => $data
        ]);

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        abort_unless(Auth::user()->hasRole('Super Admin') || Auth::user()->hasAnyPermission(['view_gudang', 'view_transaksi_gudang']), 403, 'Akses ditolak.');

        $permintaan = PermintaanBarang::with(['details.barang', 'wilayahPelayanan', 'gudang'])->findOrFail($id);

        // Stok agregat se-wilayah (Opsi 1): satu query untuk semua barang di permintaan.
        // Bila tanpa wilayah -> fallback ke total stok global (legacy).
        $barangIds = $permintaan->details->pluck('barang_id')->unique()->values();
        $stokMap = [];
        if ($permintaan->wilayah_pelayanan_id && $barangIds->isNotEmpty()) {
            $rows = DB::table('gudang_barang')
                ->join('gudangs', 'gudangs.id', '=', 'gudang_barang.gudang_id')
                ->where('gudangs.wilayah_pelayanan_id', $permintaan->wilayah_pelayanan_id)
                ->whereIn('gudang_barang.barang_id', $barangIds)
                ->groupBy('gudang_barang.barang_id')
                ->select('gudang_barang.barang_id', DB::raw('SUM(gudang_barang.stok) as total'))
                ->get();
            foreach ($rows as $row) {
                $stokMap[(int) $row->barang_id] = (int) $row->total;
            }
            foreach ($barangIds as $bid) {
                $stokMap[(int) $bid] = $stokMap[(int) $bid] ?? 0;
            }
        } else {
            foreach ($permintaan->details as $detail) {
                $stokMap[(int) $detail->barang_id] = (int) ($detail->barang->total_stok ?? 0);
            }
        }

        // Total kebutuhan per barang (gabungkan baris duplikat barang yang sama).
        $kebutuhanMap = [];
        foreach ($permintaan->details as $detail) {
            $bid = (int) $detail->barang_id;
            $kebutuhanMap[$bid] = ($kebutuhanMap[$bid] ?? 0) + (int) $detail->qty_diminta;
        }

        // Baris tampilan: satu baris per barang dengan total qty + jumlah baris asal.
        $groupedDetails = [];
        foreach ($permintaan->details as $detail) {
            $bid = (int) $detail->barang_id;
            if (! isset($groupedDetails[$bid])) {
                $groupedDetails[$bid] = [
                    'barang' => $detail->barang,
                    'barang_id' => $bid,
                    'qty_total' => 0,
                    'baris' => 0,
                ];
            }
            $groupedDetails[$bid]['qty_total'] += (int) $detail->qty_diminta;
            $groupedDetails[$bid]['baris']++;
        }
        $groupedDetails = array_values($groupedDetails);

        // Check if all items are in stock berdasarkan total per barang.
        $canSend = true;
        foreach ($kebutuhanMap as $bid => $qtyTotal) {
            $stokTersedia = $stokMap[$bid] ?? 0;
            if ($stokTersedia < $qtyTotal) {
                $canSend = false;
                break;
            }
        }

        // Gudang se-wilayah + kandidat gudang asal (satu gudang yang cukup semua item).
        $gudangWilayah = $permintaan->wilayah_pelayanan_id
            ? Gudang::where('wilayah_pelayanan_id', $permintaan->wilayah_pelayanan_id)->orderBy('id')->get()
            : collect();
        $gudangKandidat = $permintaan->status !== 'Dikirim' ? $this->resolveGudangId($permintaan) : null;

        return view('permintaan_barang.show', compact('permintaan', 'canSend', 'stokMap', 'kebutuhanMap', 'groupedDetails', 'gudangWilayah', 'gudangKandidat'));
    }

    /**
     * Confirm / ACC the request.
     */
    public function confirm(Request $request, string $id)
    {
        abort_unless(Auth::user()->hasRole('Super Admin') || Auth::user()->hasPermissionTo('edit_gudang'), 403, 'Akses ditolak.');

        $permintaan = PermintaanBarang::with(['details.barang'])->findOrFail($id);

        if ($permintaan->status !== 'Menunggu' && $permintaan->status !== 'Diproses PO') {
            return redirect()->back()->with('error', 'Status permintaan ini tidak dapat diubah lagi.');
        }

        try {
            DB::beginTransaction();

            // 1. Validasi Stok Ulang per barang (total gabungan bila ada baris duplikat).
            $kebutuhan = [];
            $namaBarang = [];
            foreach ($permintaan->details as $detail) {
                $bid = (int) $detail->barang_id;
                $kebutuhan[$bid] = ($kebutuhan[$bid] ?? 0) + (int) $detail->qty_diminta;
                $namaBarang[$bid] = $detail->barang->nama_barang ?? ('Barang #' . $bid);
            }
            foreach ($kebutuhan as $bid => $qtyTotal) {
                $stokTersedia = $permintaan->wilayah_pelayanan_id
                    ? (int) DB::table('gudang_barang')
                        ->join('gudangs', 'gudangs.id', '=', 'gudang_barang.gudang_id')
                        ->where('gudang_barang.barang_id', $bid)
                        ->where('gudangs.wilayah_pelayanan_id', $permintaan->wilayah_pelayanan_id)
                        ->sum('gudang_barang.stok')
                    : (int) DB::table('gudang_barang')->where('barang_id', $bid)->sum('stok');
                if ($stokTersedia < $qtyTotal) {
                    throw new \Exception($permintaan->wilayah_pelayanan_id
                        ? "Stok untuk barang " . $namaBarang[$bid] . " tidak mencukupi di gudang wilayah " . ($permintaan->zone_code ?? '-') . " (butuh {$qtyTotal}, tersedia {$stokTersedia})."
                        : "Stok untuk barang " . $namaBarang[$bid] . " tidak mencukupi (butuh {$qtyTotal}, tersedia {$stokTersedia}).");
                }
            }

            // 2. Buat Transaksi Gudang (Barang Keluar) — gudang se-wilayah
            $gudangId = $this->resolveGudangId($permintaan);
            if (! $gudangId) {
                throw new \Exception($permintaan->wilayah_pelayanan_id
                    ? 'Gudang asal tidak ditemukan di wilayah ' . ($permintaan->zone_code ?? '-') . '.'
                    : 'Gudang asal tidak ditemukan.');
            }

            $transaksi = TransaksiGudang::create([
                'kode_transaksi' => 'OUT-' . now()->format('YmdHis') . '-' . $permintaan->id,
                'gudang_id' => $gudangId,
                'tanggal_transaksi' => now(),
                'jenis_transaksi' => 'KELUAR',
                'keterangan' => 'Pengiriman untuk permintaan pemasangan: ' . $permintaan->kode_permintaan . ' (' . $permintaan->referensi_pemasangan_id . ')',
                'user_id' => Auth::id(),
            ]);

            // 3. Masukkan Detail Transaksi & Update qty_dikirim (per baris asli),
            // lalu potong stok sekali per barang sebesar total gabungan (race-safe).
            foreach ($permintaan->details as $detail) {
                DetailTransaksiGudang::create([
                    'transaksi_gudang_id' => $transaksi->id,
                    'barang_id' => $detail->barang_id,
                    'jumlah' => $detail->qty_diminta,
                ]);

                // Update detail
                $detail->update(['qty_dikirim' => $detail->qty_diminta]);
            }

            foreach ($kebutuhan as $bid => $qtyTotal) {
                $pivot = DB::table('gudang_barang')
                    ->where('gudang_id', $gudangId)
                    ->where('barang_id', $bid)
                    ->lockForUpdate()
                    ->first();

                if (! $pivot || (int) $pivot->stok < $qtyTotal) {
                    throw new \Exception('Stok ' . ($namaBarang[$bid] ?? ('Barang #' . $bid)) . ' tidak mencukupi di gudang asal.');
                }

                DB::table('gudang_barang')
                    ->where('gudang_id', $gudangId)
                    ->where('barang_id', $bid)
                    ->decrement('stok', $qtyTotal);
            }

            // 4. Update status permintaan + kunci gudang asal
            $permintaan->update(['status' => 'Dikirim', 'gudang_id' => $gudangId]);

            DB::commit();

            return redirect()->route('transaksi_gudang.index')->with('success', 'Barang berhasil dikonfirmasi dan dikirim. Stok telah terpotong. Transaksi Gudang berhasil dibuat.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal memproses: ' . $e->getMessage());
        }
    }

    /**
     * Reject the request.
     */
    public function reject(Request $request, string $id)
    {
        abort_unless(Auth::user()->hasRole('Super Admin') || Auth::user()->hasPermissionTo('edit_gudang'), 403, 'Akses ditolak.');

        $permintaan = PermintaanBarang::findOrFail($id);

        if ($permintaan->status !== 'Menunggu') {
            return redirect()->back()->with('error', 'Hanya status Menunggu yang dapat ditolak.');
        }

        $permintaan->update(['status' => 'Ditolak']);

        return redirect()->route('permintaan_barang.show', $permintaan->id)->with('success', 'Permintaan barang berhasil ditolak.');
    }

    /**
     * Gudang asal otomatis 1:1 per wilayah (tanpa pilihan manual, tanpa
     * fallback diam-diam ke wilayah lain).
     * Legacy tanpa wilayah: perilaku lama (gudang pertama barang pertama).
     */
    private function resolveGudangId(PermintaanBarang $permintaan): ?int
    {
        if (! $permintaan->wilayah_pelayanan_id) {
            return $permintaan->details->first()?->barang?->gudangs()->first()?->id;
        }

        $gudang = Gudang::where('wilayah_pelayanan_id', $permintaan->wilayah_pelayanan_id)->first();
        if (! $gudang) {
            return null;
        }

        $kebutuhan = [];
        foreach ($permintaan->details as $detail) {
            $bid = (int) $detail->barang_id;
            $kebutuhan[$bid] = ($kebutuhan[$bid] ?? 0) + (int) $detail->qty_diminta;
        }

        foreach ($kebutuhan as $bid => $qtyTotal) {
            $stok = (int) DB::table('gudang_barang')
                ->where('gudang_id', $gudang->id)
                ->where('barang_id', $bid)
                ->value('stok');
            if ($stok < $qtyTotal) {
                return null;
            }
        }

        return $gudang->id;
    }
}
