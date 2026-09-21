<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\DetailPurchaseOrder;
use App\Models\Pemasok;
use App\Models\Gudang;
use App\Models\PurchaseOrder;
use App\Services\LayananKodeOtomatis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PurchaseOrderController extends Controller
{
    public function index(Request $request)
    {
        $query = PurchaseOrder::with(['pemasok', 'gudang', 'detailItems.barang', 'fakturPemasok']);

        if (!auth()->user()->hasRole('Super Admin') && auth()->user()->wilayah_pelayanan_id) {
            $query->where('wilayah_pelayanan_id', auth()->user()->wilayah_pelayanan_id);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('kode_po', 'like', "%{$search}%")
                  ->orWhereHas('pemasok', function($qPemasok) use ($search) {
                      $qPemasok->where('nama_pemasok', 'like', "%{$search}%");
                  })
                  ->orWhereHas('gudang', function($qGudang) use ($search) {
                      $qGudang->where('nama_gudang', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('pemasok_id')) {
            $query->where('pemasok_id', $request->pemasok_id);
        }

        if ($request->filled('tanggal_mulai')) {
            $query->whereDate('tanggal_po', '>=', $request->tanggal_mulai);
        }

        if ($request->filled('tanggal_akhir')) {
            $query->whereDate('tanggal_po', '<=', $request->tanggal_akhir);
        }

        $purchaseOrders = $query->latest()->paginate(10)->withQueryString();

        // Sync status PO: Jika barang pada faktur sudah diterima, pastikan status PO = selesai
        foreach ($purchaseOrders as $po) {
            if ($po->fakturPemasok && $po->fakturPemasok->status_penerimaan === 'diterima' && $po->status !== 'selesai') {
                $po->update(['status' => 'selesai']);
            }
        }

        $pemasokList = Pemasok::all();

        return view('purchase_order.index', compact('purchaseOrders', 'pemasokList'));
    }

    public function getDataJson(Request $request)
    {
        try {
            $draw = intval($request->input('draw', 1));
            $start = max(0, intval($request->input('start', 0)));
            $length = intval($request->input('length', 10));
            if ($length <= 0) {
                $length = 10;
            }

            $searchParam = $request->input('search');
            $searchValue = '';
            if (is_array($searchParam) && isset($searchParam['value'])) {
                $searchValue = trim((string)$searchParam['value']);
            } elseif (is_string($searchParam)) {
                $searchValue = trim($searchParam);
            }

            if (!$searchValue && $request->filled('q') && is_string($request->input('q'))) {
                $searchValue = trim($request->input('q'));
            }

            $statusFilter = $request->input('status');

            $query = PurchaseOrder::with(['pemasok', 'gudang', 'fakturPemasok']);

            if (!auth()->user()->hasRole('Super Admin') && auth()->user()->wilayah_pelayanan_id) {
                $query->where('wilayah_pelayanan_id', auth()->user()->wilayah_pelayanan_id);
            }

            if ($statusFilter) {
                $query->where('status', $statusFilter);
            }

            if ($searchValue !== '') {
                $query->where(function($q) use ($searchValue) {
                    $q->where('kode_po', 'like', "%{$searchValue}%")
                      ->orWhereHas('pemasok', function($qp) use ($searchValue) {
                          $qp->where('nama_pemasok', 'like', "%{$searchValue}%");
                      })
                      ->orWhereHas('gudang', function($qg) use ($searchValue) {
                          $qg->where('nama_gudang', 'like', "%{$searchValue}%");
                      });
                });
            }

            $totalRecords = PurchaseOrder::count();
            $totalFiltered = $query->count();

            $orderParam = $request->input('order');
            $orderColIdx = null;
            $orderDir = 'desc';
            if (is_array($orderParam) && isset($orderParam[0])) {
                $orderColIdx = isset($orderParam[0]['column']) ? intval($orderParam[0]['column']) : null;
                $orderDir = (isset($orderParam[0]['dir']) && strtolower($orderParam[0]['dir']) === 'asc') ? 'asc' : 'desc';
            }

            $columnsMap = [
                0 => 'kode_po',
                1 => 'pemasok_id',
                2 => 'tanggal_po',
                3 => 'total_harga',
                4 => 'status',
            ];
            $orderColumn = $columnsMap[$orderColIdx] ?? 'id';
            $query->orderBy($orderColumn, $orderDir);

            $items = $query->offset($start)->limit($length)->get();

            foreach ($items as $po) {
                if ($po->fakturPemasok && $po->fakturPemasok->status_penerimaan === 'diterima' && $po->status !== 'selesai') {
                    $po->update(['status' => 'selesai']);
                    $po->status = 'selesai';
                }
            }

            $data = [];
            foreach ($items as $po) {
                $poLink = $po->status === 'selesai' ? route('faktur_pemasok.index') : route('faktur_pemasok.create', ['po_id' => $po->id]);
                $colKodePo = '<a href="' . $poLink . '" class="font-mono text-xs font-bold text-emerald-700 hover:text-emerald-800 bg-emerald-50 border border-emerald-200 px-2.5 py-1 rounded-lg inline-block">' . e($po->kode_po) . '</a>';

                $namaPemasok = $po->pemasok->nama_pemasok ?? '-';
                $gudangInfo = '';
                if ($po->gudang) {
                    $gudangInfo = '<div class="text-[10px] text-slate-400 font-medium mt-0.5 flex items-center gap-1">
                        <i class="fa-solid fa-warehouse text-emerald-600/70 text-[9px]"></i>
                        <span>' . e(ucwords(strtolower($po->gudang->nama_gudang))) . '</span>
                    </div>';
                }
                $colPemasok = '<div class="font-semibold text-slate-900 whitespace-nowrap text-sm">
                    <div>' . e($namaPemasok) . '</div>' . $gudangInfo . '
                </div>';

                $tglPo = $po->tanggal_po ? \Carbon\Carbon::parse($po->tanggal_po)->locale('id')->translatedFormat('d F Y') : '-';
                $colTanggal = '<span class="text-sm font-normal text-slate-500 whitespace-nowrap">' . e($tglPo) . '</span>';

                $colTotal = '<span class="font-semibold text-slate-900 whitespace-nowrap text-sm">Rp ' . number_format($po->total_harga, 0, ',', '.') . '</span>';

                if ($po->status === 'menunggu_proses') {
                    $badgeClass = 'bg-amber-50 text-amber-700 border-amber-200/80';
                    $badgeDot = 'bg-amber-500 animate-pulse';
                    $badgeLabel = 'Draft';
                } elseif (in_array($po->status, ['menunggu_pembayaran', 'menunggu_supplier', 'disiapkan_toko'])) {
                    $badgeClass = 'bg-amber-50 text-amber-700 border-amber-200/80';
                    $badgeDot = 'bg-amber-500 animate-pulse';
                    $badgeLabel = 'Menunggu Supplier';
                } elseif ($po->status === 'dibatalkan') {
                    $badgeClass = 'bg-rose-50 text-rose-700 border-rose-200/80';
                    $badgeDot = 'bg-rose-500 animate-pulse';
                    $badgeLabel = 'Dibatalkan';
                } else {
                    $badgeClass = 'bg-emerald-50 text-emerald-700 border-emerald-200/80';
                    $badgeDot = 'bg-emerald-500';
                    $badgeLabel = 'Selesai';
                }
                $colStatus = '<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-[11px] font-bold border shadow-2xs transition-all ' . $badgeClass . '">
                    <span class="relative flex h-2 w-2">
                        <span class="w-2 h-2 rounded-full ' . $badgeDot . '"></span>
                    </span>
                    ' . $badgeLabel . '
                </span>';

                $showUrl = route('purchase_order.show', $po->id);
                $pdfUrl = route('purchase_order.export_pdf', [$po->id, 'action' => 'print']);
                $fakturUrl = route('faktur_pemasok.create', ['po_id' => $po->id]);
                $deleteUrl = route('purchase_order.destroy', $po->id);
                $csrfToken = csrf_token();

                $colAksi = '<div class="flex items-center gap-1.5">
                    <a href="' . $showUrl . '" class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-indigo-50 hover:bg-indigo-100 text-indigo-700 border border-indigo-200/80 text-[11px] font-bold transition-all shadow-2xs whitespace-nowrap cursor-pointer" title="Lihat Detail PO">
                        <i class="fa-solid fa-eye text-xs"></i>
                    </a>
                    <a href="' . $pdfUrl . '" target="_blank" class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-amber-50 hover:bg-amber-100 text-amber-700 border border-amber-200/80 text-[11px] font-bold transition-all shadow-2xs whitespace-nowrap cursor-pointer" title="Cetak Dokumen PO">
                        <i class="fa-solid fa-print text-xs"></i>
                    </a>';

                if ($po->status !== 'selesai' && !$po->fakturPemasok && auth()->user()->can('kelola_faktur')) {
                    $colAksi .= '<a href="' . $fakturUrl . '" class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200/80 text-[11px] font-bold transition-all shadow-2xs whitespace-nowrap cursor-pointer" title="Lanjut ke Supplier Invoice">
                        <i class="fa-solid fa-file-invoice text-xs"></i>
                    </a>';
                }

                if (auth()->user()->can('hapus_po')) {
                    $colAksi .= '<form action="' . $deleteUrl . '" method="POST" class="inline-block" onsubmit="return confirm(\'Apakah Anda yakin ingin membatalkan/menghapus PO ' . e($po->kode_po) . '?\');">
                        <input type="hidden" name="_token" value="' . $csrfToken . '">
                        <input type="hidden" name="_method" value="DELETE">
                        <button type="submit" class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-slate-100/90 hover:bg-rose-50 text-slate-600 hover:text-rose-600 border border-slate-200/80 hover:border-rose-200 text-[11px] font-bold transition-all shadow-2xs whitespace-nowrap cursor-pointer" title="Hapus PO">
                            <i class="fa-solid fa-trash-can text-xs"></i>
                        </button>
                    </form>';
                }
                $colAksi .= '</div>';

                $data[] = [
                    'kode_po'     => $colKodePo,
                    'pemasok'     => $colPemasok,
                    'tanggal_po'  => $colTanggal,
                    'total_harga' => $colTotal,
                    'status'      => $colStatus,
                    'aksi'        => $colAksi,
                ];
            }

            return response()->json([
                'draw'            => $draw,
                'recordsTotal'    => $totalRecords,
                'recordsFiltered' => $totalFiltered,
                'data'            => $data,
            ]);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('DataTables PO Error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'draw'            => intval($request->input('draw', 1)),
                'recordsTotal'    => 0,
                'recordsFiltered' => 0,
                'data'            => [],
                'error'           => 'Terjadi kesalahan saat memproses data PO: ' . $e->getMessage(),
            ], 200);
        }
    }

    public function create()
    {
        $pemasok = Pemasok::all();
        $gudangQuery = Gudang::orderBy('nama_gudang', 'asc');
        if (!auth()->user()->hasRole('Super Admin') && auth()->user()->wilayah_pelayanan_id) {
            $gudangQuery->where('wilayah_pelayanan_id', auth()->user()->wilayah_pelayanan_id);
        }
        $gudangs = $gudangQuery->get();
        $barang = Barang::all();
        $kodePo = LayananKodeOtomatis::buatKodePO();
        $wilayahList = auth()->user()->hasRole('Super Admin') ? \App\Models\WilayahPelayanan::orderBy('nama_wilayah', 'asc')->get() : [];
        return view('purchase_order.create', compact('pemasok', 'gudangs', 'barang', 'kodePo', 'wilayahList'));
    }

    public function store(Request $request)
    {
        // Sanitize formatted rupiah discount before validation
        if ($request->has('diskon')) {
            $cleanDiskon = preg_replace('/[^\d]/', '', (string)$request->diskon);
            $request->merge(['diskon' => $cleanDiskon !== '' ? (float)$cleanDiskon : 0]);
        }

        $request->validate([
            'pemasok_id' => 'required|exists:supplier,id',
            'gudang_id' => 'required|exists:gudangs,id',
            'tanggal_po' => 'required|date',
            'barang_id' => 'required|array|min:1',
            'barang_id.*' => 'required|exists:barang,id',
            'jumlah' => 'required|array|min:1',
            'jumlah.*' => 'required|integer|min:1',
            'harga_satuan' => 'required|array|min:1',
            'harga_satuan.*' => 'required|numeric|min:0',
            'diskon' => 'nullable|numeric|min:0',
            'persen_ppn' => 'nullable|numeric|min:0|max:100',
            'metode_pembayaran' => 'nullable|string',
            'catatan' => 'nullable|string',
            'wilayah_pelayanan_id' => 'nullable|exists:wilayah_pelayanans,id',
        ]);

        try {
            DB::beginTransaction();

            $kodePo = LayananKodeOtomatis::buatKodePO();
            $kenaPpn = $request->has('kena_ppn') && $request->kena_ppn == '1';
            $diskon = (float) ($request->diskon ?? 0);
            $ongkir = (float) ($request->ongkir ?? 0);
            $persenPpn = (float) ($request->persen_ppn ?? 11);

            $subtotal = 0;
            $itemsData = [];

            foreach ($request->barang_id as $index => $bId) {
                $qty = (int) $request->jumlah[$index];
                $harga = (float) $request->harga_satuan[$index];
                $bObj = \App\Models\Barang::find($bId);
                $tipeItem = isset($request->tipe_item[$index]) && in_array($request->tipe_item[$index], ['stok', 'aset']) ? $request->tipe_item[$index] : ($bObj?->tipe_item ?? 'stok');
                $totalItem = $qty * $harga;
                $subtotal += $totalItem;

                $itemsData[] = [
                    'barang_id' => $bId,
                    'jumlah' => $qty,
                    'harga_satuan' => $harga,
                    'subtotal' => $totalItem,
                    'tipe_item' => $tipeItem,
                ];
            }

            $subtotalSetelahDiskon = max(0, $subtotal - $diskon);
            $tipePpn = $request->tipe_ppn ?? 'sesudah_diskon';

            // Check if user manually entered a PPN value
            $nilaiPpnManual = $request->filled('nilai_ppn_manual') ? (float) preg_replace('/[^\d]/', '', (string) $request->nilai_ppn_manual) : null;
            
            if ($kenaPpn) {
                if ($nilaiPpnManual !== null && $nilaiPpnManual > 0) {
                    $nilaiPpn = $nilaiPpnManual;
                } else {
                    $dasarPpn = ($tipePpn === 'sebelum_diskon') ? $subtotal : $subtotalSetelahDiskon;
                    $nilaiPpn = round($dasarPpn * ($persenPpn / 100));
                }
            } else {
                $nilaiPpn = 0;
            }
            
            $totalHarga = $subtotalSetelahDiskon + $nilaiPpn + $ongkir;

            $filePerjanjianPath = null;
            if ($request->hasFile('file_perjanjian')) {
                $filePerjanjianPath = $request->file('file_perjanjian')->store('perjanjian_po', 'public');
            }

            $wilayahId = auth()->user()->hasRole('Super Admin') ? $request->wilayah_pelayanan_id : auth()->user()->wilayah_pelayanan_id;

            $po = PurchaseOrder::create([
                'kode_po' => $kodePo,
                'pemasok_id' => $request->pemasok_id,
                'gudang_id' => $request->gudang_id,
                'tanggal_po' => $request->tanggal_po,
                'kena_ppn' => $kenaPpn,
                'subtotal' => $subtotal,
                'diskon' => $diskon,
                'ongkir' => $ongkir,
                'nilai_ppn' => $nilaiPpn,
                'persen_ppn' => $persenPpn,
                'tipe_ppn' => $tipePpn,
                'total_harga' => $totalHarga,
                'metode_pembayaran' => $request->metode_pembayaran ?? 'transfer',
                'tipe_pembayaran' => $request->tipe_pembayaran ?? 'lunas',
                'jumlah_termin' => ($request->tipe_pembayaran === 'termin') ? max(2, (int) ($request->jumlah_termin ?? 2)) : 1,
                'nominal_dp' => ($request->tipe_pembayaran === 'termin') ? (int) preg_replace('/[^\d]/', '', (string) ($request->nominal_dp ?? 0)) : 0,
                'jadwal_jatuh_tempo_termin' => ($request->tipe_pembayaran === 'termin' && $request->filled('tanggal_jatuh_tempo_termin')) ? array_values(array_filter($request->tanggal_jatuh_tempo_termin ?? [])) : null,
                'file_perjanjian' => $filePerjanjianPath,
                'catatan' => $request->catatan,
                'status' => 'menunggu_supplier',
                'wilayah_pelayanan_id' => $wilayahId,
            ]);

            foreach ($itemsData as $item) {
                DetailPurchaseOrder::create([
                    'purchase_order_id' => $po->id,
                    'barang_id' => $item['barang_id'],
                    'jumlah' => $item['jumlah'],
                    'harga_satuan' => $item['harga_satuan'],
                    'subtotal' => $item['subtotal'],
                    'tipe_item' => $item['tipe_item'],
                ]);
            }

            DB::commit();

            if ($request->has('permintaan_barang_id') && $request->permintaan_barang_id != '') {
                $permintaan = \App\Models\PermintaanBarang::find($request->permintaan_barang_id);
                if ($permintaan && $permintaan->status == 'Menunggu') {
                    $permintaan->update(['status' => 'Diproses PO']);
                }
            }

            return redirect()->route('purchase_order.index')->with('success', 'Purchase Order ' . $po->kode_po . ' berhasil dibuat!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal membuat Purchase Order: ' . $e->getMessage())->withInput();
        }
    }

    public function show($id)
    {
        $query = PurchaseOrder::with(['pemasok', 'gudang', 'detailItems.barang']);
        if (!auth()->user()->hasRole('Super Admin') && auth()->user()->wilayah_pelayanan_id) {
            $query->where('wilayah_pelayanan_id', auth()->user()->wilayah_pelayanan_id);
        }
        $po = $query->findOrFail($id);
        return view('purchase_order.show', compact('po'));
    }

    public function exportPdf(Request $request, $id)
    {
        $query = PurchaseOrder::with(['pemasok', 'gudang', 'detailItems.barang']);
        if (!auth()->user()->hasRole('Super Admin') && auth()->user()->wilayah_pelayanan_id) {
            $query->where('wilayah_pelayanan_id', auth()->user()->wilayah_pelayanan_id);
        }
        $po = $query->findOrFail($id);

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('reports.po_pdf', compact('po'))
            ->setPaper('a4', 'portrait');

        $fileName = 'Purchase_Order_' . str_replace('/', '_', $po->kode_po) . '.pdf';

        // Simpan salinan PDF secara fisik ke folder storage/app/public/po_pdf/
        try {
            $folderPath = storage_path('app/public/po_pdf');
            if (!file_exists($folderPath)) {
                mkdir($folderPath, 0777, true);
            }
            file_put_contents($folderPath . '/' . $fileName, $pdf->output());
        } catch (\Exception $e) {
            // Log::error('Gagal simpan PDF: ' . $e->getMessage());
        }

        if ($request->query('action') === 'download' || $request->has('download')) {
            return $pdf->download($fileName);
        }

        return $pdf->stream($fileName);
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:menunggu_proses,menunggu_pembayaran,menunggu_supplier,disiapkan_toko,selesai,dibatalkan',
        ]);

        try {
            DB::beginTransaction();

            $po = PurchaseOrder::findOrFail($id);
            $po->update(['status' => $request->status]);

            DB::commit();
            return redirect()->back()->with('success', 'Status Purchase Order berhasil diperbarui menjadi: ' . str_replace('_', ' ', strtoupper($request->status)));
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal mengupdate status PO: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            DB::beginTransaction();

            $po = PurchaseOrder::findOrFail($id);
            $po->delete();

            DB::commit();
            return redirect()->route('purchase_order.index')->with('success', 'Purchase Order berhasil dihapus!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal menghapus Purchase Order: ' . $e->getMessage());
        }
    }
}
