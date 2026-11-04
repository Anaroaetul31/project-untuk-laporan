<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Gudang;
use App\Models\GudangBarang;
use App\Models\FakturPemasok;
use App\Models\DetailFakturPemasok;
use App\Models\PurchaseOrder;
use App\Models\TransaksiGudang;
use App\Models\DetailTransaksiGudang;
use App\Services\LayananKodeOtomatis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FakturPemasokController extends Controller
{
    /**
     * Resolve gudang otomatis berdasarkan wilayah pelayanan faktur.
     * Prioritas wilayah: faktur.wilayah_pelayanan_id -> purchaseOrder.wilayah_pelayanan_id
     */
    private function resolveGudangByWilayah(FakturPemasok $faktur): ?int
    {
        $wilayahId = $faktur->wilayah_pelayanan_id ?? $faktur->purchaseOrder?->wilayah_pelayanan_id;

        if (! $wilayahId) {
            return $faktur->gudang_id;
        }

        $gudang = Gudang::where('wilayah_pelayanan_id', $wilayahId)->first();

        return $gudang?->id;
    }

    public function index()
    {
        // Sync legacy/existing faktur total_harga with PO calculation (Subtotal - Diskon + Ongkir + PPN)
        $allFakturs = FakturPemasok::with(['purchaseOrder', 'detailItems'])->get();
        foreach ($allFakturs as $f) {
            if ($f->purchaseOrder) {
                $po = $f->purchaseOrder;
                $subtotalFaktur = (float) $f->detailItems->sum('subtotal');
                
                if (abs($subtotalFaktur - (float) $po->subtotal) < 0.01) {
                    $calculatedTotal = (float) $po->total_harga;
                } else {
                    $diskon = (float) ($po->diskon ?? 0);
                    $ongkir = (float) ($po->ongkir ?? 0);
                    $nilaiPpn = 0;

                    if ($po->kena_ppn) {
                        $persenPpn = (float) ($po->persen_ppn ?? 11);
                        $tipePpn = $po->tipe_ppn ?? 'sesudah_diskon';
                        $dasarPpn = ($tipePpn === 'sebelum_diskon') ? $subtotalFaktur : max(0, $subtotalFaktur - $diskon);
                        $nilaiPpn = round(($dasarPpn * $persenPpn) / 100);
                    }

                    $calculatedTotal = max(0, $subtotalFaktur - $diskon) + $ongkir + $nilaiPpn;
                }

                if (abs($f->total_harga - $calculatedTotal) > 0.01) {
                    $f->update(['total_harga' => $calculatedTotal]);
                }
            }
        }

        $query = FakturPemasok::with(['purchaseOrder.pemasok', 'detailItems.barang', 'pembayaranTermins']);

        if (!auth()->user()->hasRole('Super Admin') && auth()->user()->wilayah_pelayanan_id) {
            $query->where('wilayah_pelayanan_id', auth()->user()->wilayah_pelayanan_id);
        }

        if (request()->filled('search')) {
            $search = request('search');
            $query->where(function($q) use ($search) {
                $q->where('kode_faktur', 'like', "%{$search}%")
                  ->orWhere('nomor_faktur_toko', 'like', "%{$search}%")
                  ->orWhereHas('purchaseOrder', function($qPo) use ($search) {
                      $qPo->where('kode_po', 'like', "%{$search}%")
                          ->orWhereHas('pemasok', function($qPemasok) use ($search) {
                              $qPemasok->where('nama_pemasok', 'like', "%{$search}%");
                          });
                  });
            });
        }

        if (request()->filled('status')) {
            $query->where('status_pembayaran', request('status'));
        }

        if (request()->filled('nomor_po')) {
            $kodePo = request('nomor_po');
            $query->whereHas('purchaseOrder', function($q) use ($kodePo) {
                $q->where('kode_po', 'like', "%{$kodePo}%");
            });
        }

        if (request()->filled('kode_faktur')) {
            $query->where('kode_faktur', 'like', "%" . request('kode_faktur') . "%");
        }

        $fakturPemasok = $query->latest('tanggal_faktur')->paginate(15)->withQueryString();


        // Calculate summary metrics
        $totalFakturCount = FakturPemasok::count();
        $belumDibayarCount = FakturPemasok::where('status_pembayaran', '!=', 'lunas')->count();
        $fakturLunasCount = FakturPemasok::where('status_pembayaran', 'lunas')->count();
        $totalTagihanNilai = FakturPemasok::where('status_pembayaran', '!=', 'lunas')->sum('total_harga');

        $fakturList = $fakturPemasok;
        $poList = PurchaseOrder::with('pemasok')->select('id', 'kode_po', 'pemasok_id')->latest()->get();

        $gudangQuery = \App\Models\Gudang::orderBy('nama_gudang', 'asc');
        if (!auth()->user()->hasRole('Super Admin') && auth()->user()->wilayah_pelayanan_id) {
            $gudangQuery->where('wilayah_pelayanan_id', auth()->user()->wilayah_pelayanan_id);
        }
        $gudangList = $gudangQuery->get();

        return view('faktur_pemasok.index', compact(
            'fakturPemasok',
            'fakturList',
            'poList',
            'totalFakturCount',
            'belumDibayarCount',
            'fakturLunasCount',
            'totalTagihanNilai',
            'gudangList'
        ));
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
            $nomorPoFilter = $request->input('nomor_po');
            $kodeFakturFilter = $request->input('kode_faktur');

            $query = FakturPemasok::with([
                'purchaseOrder.pemasok',
                'pembayaranTermins',
                'transaksiGudang'
            ]);

            if (!auth()->user()->hasRole('Super Admin') && auth()->user()->wilayah_pelayanan_id) {
                $query->where('wilayah_pelayanan_id', auth()->user()->wilayah_pelayanan_id);
            }

            if ($statusFilter) {
                $query->where('status_pembayaran', $statusFilter);
            }

            if ($nomorPoFilter) {
                $query->whereHas('purchaseOrder', function($q) use ($nomorPoFilter) {
                    $q->where('kode_po', 'like', "%{$nomorPoFilter}%");
                });
            }

            if ($kodeFakturFilter) {
                $query->where('kode_faktur', 'like', "%{$kodeFakturFilter}%");
            }

            if ($searchValue !== '') {
                $query->where(function($q) use ($searchValue) {
                    $q->where('kode_faktur', 'like', "%{$searchValue}%")
                      ->orWhere('nomor_faktur_toko', 'like', "%{$searchValue}%")
                      ->orWhereHas('purchaseOrder', function($qPo) use ($searchValue) {
                          $qPo->where('kode_po', 'like', "%{$searchValue}%")
                              ->orWhereHas('pemasok', function($qPemasok) use ($searchValue) {
                                  $qPemasok->where('nama_pemasok', 'like', "%{$searchValue}%");
                              });
                      });
                });
            }

            $totalRecords = FakturPemasok::count();
            $totalFiltered = $query->count();

            $orderParam = $request->input('order');
            $orderColIdx = null;
            $orderDir = 'desc';
            if (is_array($orderParam) && isset($orderParam[0])) {
                $orderColIdx = isset($orderParam[0]['column']) ? intval($orderParam[0]['column']) : null;
                $orderDir = (isset($orderParam[0]['dir']) && strtolower($orderParam[0]['dir']) === 'asc') ? 'asc' : 'desc';
            }

            $colMap = [
                0 => 'kode_faktur',
                1 => 'nomor_faktur_toko',
                2 => 'purchase_order_id',
                3 => 'total_harga',
                4 => 'status_pembayaran',
                5 => 'status_penerimaan',
            ];

            if ($orderColIdx !== null && isset($colMap[$orderColIdx])) {
                $query->orderBy($colMap[$orderColIdx], $orderDir);
            } else {
                $query->latest('tanggal_faktur')->latest('id');
            }

            $fakturs = $query->skip($start)->take($length)->get();

            $data = [];
            $metodeFormat = [
                'cash' => 'Cash / Tunai',
                'transfer' => 'Transfer Bank',
                'ewallet' => 'E-Wallet / QRIS',
            ];
            $csrfToken = csrf_token();

            foreach ($fakturs as $f) {
                // Col 0: Kode Faktur
                $col0 = '<span class="font-mono font-extrabold text-emerald-700">' . e($f->kode_faktur) . '</span>';

                // Col 1: No. Invoice Toko & Tanggal
                $nomorToko = $f->nomor_faktur_toko ? e($f->nomor_faktur_toko) : '-';
                $tglFaktur = $f->tanggal_faktur ? \Carbon\Carbon::parse($f->tanggal_faktur)->locale('id')->translatedFormat('d F Y') : '-';
                $col1 = '<div class="font-bold text-slate-900">' . $nomorToko . '</div>'
                      . '<div class="text-[11px] text-slate-400 font-medium mt-0.5">' . $tglFaktur . '</div>';

                // Col 2: Ref Purchase Order
                if ($f->purchaseOrder) {
                    $poShowUrl = route('purchase_order.show', $f->purchase_order_id);
                    $namaPemasok = $f->purchaseOrder->pemasok ? e($f->purchaseOrder->pemasok->nama_pemasok) : 'Pemasok';
                    $col2 = '<a href="' . $poShowUrl . '" class="inline-flex items-center gap-1.5 font-bold text-emerald-700 hover:text-emerald-900 hover:underline">'
                          . '<i class="fa-solid fa-file-invoice text-xs"></i> '
                          . e($f->purchaseOrder->kode_po)
                          . '</a>'
                          . '<div class="text-[11px] text-slate-500 font-semibold mt-0.5"><i class="fa-solid fa-shop text-[10px] text-slate-400 me-1"></i> ' . $namaPemasok . '</div>';
                } else {
                    $col2 = '<span class="text-slate-400">-</span>';
                }

                // Col 3: Total Harga
                $col3 = '<span class="font-mono font-extrabold text-slate-900">Rp ' . number_format($f->total_harga, 0, ',', '.') . '</span>';

                // Col 4: Status Pembayaran
                if ($f->status_pembayaran === 'lunas') {
                    $badgePembayaran = '<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-[11px] font-bold border shadow-2xs transition-all bg-emerald-50 text-emerald-700 border-emerald-200/80"><span class="relative flex h-2 w-2"><span class="w-2 h-2 rounded-full bg-emerald-500"></span></span>Lunas</span>';
                } else {
                    $badgePembayaran = '<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-[11px] font-bold border shadow-2xs transition-all bg-amber-50 text-amber-700 border-amber-200/80"><span class="relative flex h-2 w-2"><span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span></span>Menunggu Pembayaran</span>';
                }

                $tipeText = strtoupper($f->tipe_pembayaran ?? 'lunas');
                $tipeClass = $f->tipe_pembayaran === 'termin' ? 'text-indigo-600' : 'text-slate-400';
                $sisaText = ($f->tipe_pembayaran === 'termin' && ($f->sisa_pembayaran ?? 0) > 0)
                    ? ' (Sisa: Rp ' . number_format($f->sisa_pembayaran, 0, ',', '.') . ')'
                    : '';

                $terminExtra = '<span class="block mt-1 text-[10px] font-extrabold font-mono ' . $tipeClass . '">' . e($tipeText . $sisaText) . '</span>';

                if ($f->tipe_pembayaran === 'termin' && $f->status_pembayaran !== 'lunas') {
                    $sudahBayarCount = $f->pembayaranTermins ? $f->pembayaranTermins->count() : 0;
                    $nextTerminKe = $sudahBayarCount + 1;
                    $jadwalTerminPO = $f->purchaseOrder->jadwal_jatuh_tempo_termin ?? [];
                    $tglJatuhTempoTerdekat = null;
                    if (!empty($jadwalTerminPO) && isset($jadwalTerminPO[$nextTerminKe - 1]) && $jadwalTerminPO[$nextTerminKe - 1]) {
                        try {
                            $tglJatuhTempoTerdekat = \Carbon\Carbon::parse($jadwalTerminPO[$nextTerminKe - 1]);
                        } catch (\Exception $e) {}
                    } else {
                        $baseDateObj = $f->tanggal_faktur ? \Carbon\Carbon::parse($f->tanggal_faktur) : ($f->purchaseOrder && $f->purchaseOrder->tanggal_po ? \Carbon\Carbon::parse($f->purchaseOrder->tanggal_po) : \Carbon\Carbon::parse($f->created_at));
                        $tglJatuhTempoTerdekat = $baseDateObj->copy()->addDays(($nextTerminKe - 1) * 30);
                    }

                    if ($tglJatuhTempoTerdekat) {
                        $isOverdue = $tglJatuhTempoTerdekat->isPast();
                        $boxClass = $isOverdue ? 'text-red-700 bg-red-50 border-red-200/80' : 'text-amber-700 bg-amber-50 border-amber-200/80';
                        $iconClass = $isOverdue ? 'text-red-600' : 'text-amber-600';
                        $strongClass = $isOverdue ? 'text-red-900' : 'text-amber-900';
                        $terlambatText = $isOverdue ? ' ⚠ Terlambat' : '';
                        $terminExtra .= '<div class="mt-1.5 flex items-center gap-1.5 text-[10px] font-extrabold ' . $boxClass . ' px-2 py-0.5 rounded-lg border shadow-2xs whitespace-nowrap"><i class="fa-regular fa-clock ' . $iconClass . ' text-[10px]"></i><span>Jatuh Tempo: <strong class="font-mono ' . $strongClass . '">' . $tglJatuhTempoTerdekat->locale('id')->translatedFormat('d M Y') . '</strong>' . $terlambatText . '</span></div>';
                    }
                }
                $col4 = $badgePembayaran . $terminExtra;

                // Col 5: Status Barang
                if ($f->status_penerimaan === 'diterima') {
                    $col5 = '<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-[11px] font-bold border shadow-2xs transition-all bg-emerald-50 text-emerald-700 border-emerald-200/80"><span class="relative flex h-2 w-2"><span class="w-2 h-2 rounded-full bg-emerald-500"></span></span>Sudah Diterima</span>';
                    $trxMasuk = $f->transaksiGudang ? $f->transaksiGudang->where('jenis_transaksi', 'MASUK')->first() : null;
                    $tglTerima = $f->tanggal_terima ?? ($trxMasuk ? $trxMasuk->tanggal_transaksi : $f->updated_at);
                    if ($tglTerima) {
                        $col5 .= '<span class="block text-[10px] text-teal-700 font-bold mt-1 whitespace-nowrap"><i class="fa-regular fa-calendar-check text-[10px] me-0.5"></i> ' . \Carbon\Carbon::parse($tglTerima)->locale('id')->translatedFormat('d M Y') . '</span>';
                    }
                } else {
                    $col5 = '<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-[11px] font-bold border shadow-2xs transition-all bg-amber-50 text-amber-700 border-amber-200/80"><span class="relative flex h-2 w-2"><span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span></span>Menunggu Barang Diterima</span>';
                }

                // Col 6: Aksi
                $col6 = '<div class="flex items-center gap-1.5">';

                // Detail
                $showUrl = route('faktur_pemasok.show', $f->id);
                $col6 .= '<a href="' . $showUrl . '" class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-indigo-50 hover:bg-indigo-100 text-indigo-700 border border-indigo-200/80 text-[11px] font-bold transition-all shadow-2xs whitespace-nowrap cursor-pointer" title="Lihat Detail Supplier Invoice">'
                      . '<i class="fa-solid fa-eye text-xs"></i></a>';

                // Print
                $pdfUrl = route('faktur_pemasok.export_pdf', $f->id);
                $col6 .= '<a href="' . $pdfUrl . '" target="_blank" class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-amber-50 hover:bg-amber-100 text-amber-700 border border-amber-200/80 text-[11px] font-bold transition-all shadow-2xs whitespace-nowrap cursor-pointer" title="Cetak / Print Supplier Invoice">'
                      . '<i class="fa-solid fa-file-pdf text-xs"></i></a>';

                // Lunasi / Bayar Termin
                if ($f->status_pembayaran !== 'lunas' && auth()->user()->can('kelola_faktur')) {
                    $nominalPelunasan = $f->sisa_pembayaran ?? $f->total_harga;
                    if ($f->tipe_pembayaran === 'termin') {
                        $terminKe = $f->pembayaranTermins ? $f->pembayaranTermins->count() + 1 : 1;
                        $jTerminRencana = (int) ($f->jumlah_termin ?? ($f->purchaseOrder->jumlah_termin ?? 1));
                        
                        if ($jTerminRencana === 1) {
                            $terminKeInfo = 'Pembayaran Tempo (1x)';
                            $catatanAuto = 'Pelunasan Tagihan Tempo';
                            $rencanaText = '';
                        } else {
                            $isDP = ($terminKe == 1);
                            $terminKeInfo = $isDP ? 'DP / Uang Muka' : 'Cicilan ke-' . $terminKe;
                            $catatanAuto = $isDP ? 'DP / Uang Muka (Termin 1 dari ' . $jTerminRencana . ')' : 'Cicilan ke-' . $terminKe . ' dari ' . $jTerminRencana;
                            $rencanaText = ' dari ' . $jTerminRencana;
                        }

                        $nominalDpPo = (int) ($f->purchaseOrder->nominal_dp ?? 0);
                        $sisaTermin = max(1, $jTerminRencana - ($terminKe - 1));
                        if (($terminKe == 1) && $nominalDpPo > 0) {
                            $nominSaran = $nominalDpPo;
                        } else {
                            $nominSaran = round(($f->sisa_pembayaran ?? $f->total_harga) / $sisaTermin);
                        }
                        $actionTerminUrl = route('faktur_pemasok.catat_termin', $f->id);
                        $col6 .= '<button type="button" onclick="openModalTermin(\'' . addslashes($actionTerminUrl) . '\', \'' . addslashes($f->kode_faktur) . '\', \'' . number_format($nominalPelunasan, 0, ',', '.') . '\', \'' . number_format($nominSaran, 0, ',', '.') . '\', \'' . addslashes($terminKeInfo) . '\', \'' . addslashes($catatanAuto) . '\', \'' . addslashes($rencanaText) . '\')" class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-indigo-50 hover:bg-indigo-100 text-indigo-700 border border-indigo-200/80 text-[11px] font-bold transition-all shadow-2xs cursor-pointer whitespace-nowrap" title="Bayar Termin">'
                              . '<i class="fa-solid fa-credit-card text-xs"></i></button>';
                    } else {
                        $metodeText = $metodeFormat[$f->metode_pembayaran] ?? strtoupper($f->metode_pembayaran ?? 'Transfer Bank');
                        $actionLunasiUrl = route('faktur_pemasok.lunasi', $f->id);
                        $col6 .= '<button type="button" onclick="openModalLunasi(\'' . addslashes($actionLunasiUrl) . '\', \'' . addslashes($f->kode_faktur) . '\', \'Rp ' . number_format($nominalPelunasan, 0, ',', '.') . '\', \'' . addslashes($metodeText) . '\')" class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200/80 text-[11px] font-bold transition-all shadow-2xs cursor-pointer whitespace-nowrap" title="Lunasi Pembayaran Faktur">'
                              . '<i class="fa-solid fa-credit-card text-xs"></i></button>';
                    }
                }

                // Terima Barang
                $showTerimaBarang = true;
                if ($f->tipe_pembayaran === 'cbd' && $f->status_pembayaran !== 'lunas') {
                    $showTerimaBarang = false;
                }
                if ($f->status_penerimaan !== 'diterima' && $showTerimaBarang && auth()->user()->can('terima_barang')) {
                    $actionTerimaUrl = route('faktur_pemasok.terima_barang', $f->id);
                    $autoGudangId = $this->resolveGudangByWilayah($f);
                    $gudangIdAttr = $autoGudangId ?? ($f->gudang_id ?? '');
                    $col6 .= '<button type="button" onclick="openModalTerima(\'' . addslashes($actionTerimaUrl) . '\', \'' . addslashes((string) $gudangIdAttr) . '\')" class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-teal-50 hover:bg-teal-100 text-teal-700 border border-teal-200/80 text-[11px] font-bold transition-all shadow-2xs cursor-pointer whitespace-nowrap" title="Terima Barang ke Gudang (Upload Foto)">'
                          . '<i class="fa-solid fa-boxes-stacked text-xs"></i></button>';
                }

                // Hapus
                if (auth()->user()->can('kelola_faktur')) {
                    $destroyUrl = route('faktur_pemasok.destroy', $f->id);
                    $col6 .= '<form action="' . $destroyUrl . '" method="POST" class="inline-block" onsubmit="return confirm(\'Apakah Anda yakin ingin menghapus faktur ini?\')">'
                          . '<input type="hidden" name="_token" value="' . $csrfToken . '">'
                          . '<input type="hidden" name="_method" value="DELETE">'
                          . '<button type="submit" class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-slate-100/90 hover:bg-rose-50 text-slate-600 hover:text-rose-600 border border-slate-200/80 hover:border-rose-200 text-[11px] font-bold transition-all shadow-2xs whitespace-nowrap cursor-pointer" title="Hapus Supplier Invoice">'
                          . '<i class="fa-solid fa-trash-can text-xs"></i></button></form>';
                }

                $col6 .= '</div>';

                $data[] = [
                    $col0,
                    $col1,
                    $col2,
                    $col3,
                    $col4,
                    $col5,
                    $col6
                ];
            }

            return response()->json([
                'draw' => $draw,
                'recordsTotal' => $totalRecords,
                'recordsFiltered' => $totalFiltered,
                'data' => $data
            ]);

        } catch (\Throwable $e) {
            return response()->json([
                'draw' => intval($request->input('draw', 1)),
                'recordsTotal' => 0,
                'recordsFiltered' => 0,
                'data' => [],
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function create()
    {
        $purchaseOrderQuery = PurchaseOrder::where('status', '!=', 'selesai')
            ->doesntHave('fakturPemasok')
            ->with(['pemasok', 'detailItems.barang']);

        if (!auth()->user()->hasRole('Super Admin') && auth()->user()->wilayah_pelayanan_id) {
            $purchaseOrderQuery->where('wilayah_pelayanan_id', auth()->user()->wilayah_pelayanan_id);
        }

        $purchaseOrders = $purchaseOrderQuery->latest('tanggal_po')->get();

        $kodeFaktur = LayananKodeOtomatis::buatKodeFaktur();
        
        $gudangQuery = Gudang::orderBy('nama_gudang', 'asc');
        if (!auth()->user()->hasRole('Super Admin') && auth()->user()->wilayah_pelayanan_id) {
            $gudangQuery->where('wilayah_pelayanan_id', auth()->user()->wilayah_pelayanan_id);
        }
        $gudangList = $gudangQuery->get();

        return view('faktur_pemasok.create', compact('purchaseOrders', 'kodeFaktur', 'gudangList'));
    }

    public function show($id)
    {
        $query = FakturPemasok::with(['purchaseOrder.pemasok', 'detailItems.barang', 'wilayahPelayanan']);
        if (!auth()->user()->hasRole('Super Admin') && auth()->user()->wilayah_pelayanan_id) {
            $query->where('wilayah_pelayanan_id', auth()->user()->wilayah_pelayanan_id);
        }
        $faktur = $query->findOrFail($id);

        if ($faktur->purchaseOrder) {
            $po = $faktur->purchaseOrder;
            $subtotalFaktur = (float) $faktur->detailItems->sum('subtotal');
            
            if (abs($subtotalFaktur - (float) $po->subtotal) < 0.01) {
                $calculatedTotal = (float) $po->total_harga;
            } else {
                $diskon = (float) ($po->diskon ?? 0);
                $ongkir = (float) ($po->ongkir ?? 0);
                $nilaiPpn = 0;

                if ($po->kena_ppn) {
                    $persenPpn = (float) ($po->persen_ppn ?? 11);
                    $tipePpn = $po->tipe_ppn ?? 'sesudah_diskon';
                    $dasarPpn = ($tipePpn === 'sebelum_diskon') ? $subtotalFaktur : max(0, $subtotalFaktur - $diskon);
                    $nilaiPpn = round(($dasarPpn * $persenPpn) / 100);
                }

                $calculatedTotal = max(0, $subtotalFaktur - $diskon) + $ongkir + $nilaiPpn;
            }

            if (abs($faktur->total_harga - $calculatedTotal) > 0.01) {
                $faktur->update(['total_harga' => $calculatedTotal]);
                $faktur->refresh();
            }
        }

        $gudangQuery = \App\Models\Gudang::orderBy('nama_gudang', 'asc');
        if (!auth()->user()->hasRole('Super Admin') && auth()->user()->wilayah_pelayanan_id) {
            $gudangQuery->where('wilayah_pelayanan_id', auth()->user()->wilayah_pelayana_id);
        }
        $gudangList = $gudangQuery->get();

        $gudangOtomatisId = $this->resolveGudangByWilayah($faktur);
        $gudangOtomatis = $gudangOtomatisId ? $gudangList->firstWhere('id', $gudangOtomatisId) : null;

        return view('faktur_pemasok.show', compact('faktur', 'gudangList', 'gudangOtomatis', 'gudangOtomatisId'));
    }

    public function getDetailPo($id)
    {
        $po = PurchaseOrder::with(['pemasok', 'detailItems.barang'])->find($id);

        if (!$po) {
            return response()->json(['error' => 'PO tidak ditemukan'], 404);
        }

        return response()->json([
            'id' => $po->id,
            'kode_po' => $po->kode_po,
            'gudang_id' => $po->gudang_id,
            'metode_pembayaran' => $po->metode_pembayaran,
            'tipe_pembayaran' => $po->tipe_pembayaran ?? 'lunas',
            'jumlah_termin' => $po->jumlah_termin ?? 1,
            'file_perjanjian' => $po->file_perjanjian,
            'subtotal' => $po->subtotal,
            'diskon' => $po->diskon,
            'ongkir' => $po->ongkir,
            'kena_ppn' => $po->kena_ppn,
            'persen_ppn' => $po->persen_ppn,
            'nilai_ppn' => $po->nilai_ppn,
            'tipe_ppn' => $po->tipe_ppn,
            'total_harga' => $po->total_harga,
            'catatan' => $po->catatan,
            'pemasok' => $po->pemasok,
            'detail_items' => $po->detailItems,
        ]);
    }

    public function store(Request $request)
    {
        // Sanitize formatted rupiah prices before validation
        if ($request->has('harga_satuan') && is_array($request->harga_satuan)) {
            $cleanedPrices = array_map(function($val) {
                $clean = preg_replace('/[^\d]/', '', (string)$val);
                return $clean !== '' ? (float)$clean : 0;
            }, $request->harga_satuan);
            $request->merge(['harga_satuan' => $cleanedPrices]);
        }

        $request->validate([
            'purchase_order_id' => 'required|exists:purchase_orders,id',
            'nomor_faktur_toko' => 'nullable|string|max:255',
            'tanggal_faktur' => 'required|date',
            'file_faktur' => 'nullable|file|mimes:jpeg,png,jpg,pdf|max:10240',
            'barang_id' => 'required|array|min:1',
            'barang_id.*' => 'required|exists:barang,id',
            'jumlah' => 'required|array|min:1',
            'jumlah.*' => 'required|integer|min:1',
            'harga_satuan' => 'required|array|min:1',
            'harga_satuan.*' => 'required|numeric|min:0',
        ], [
            'purchase_order_id.required' => 'Silakan pilih Purchase Order (PO) terlebih dahulu.',
            'file_faktur.mimes' => 'File faktur harus berformat JPG, PNG, atau PDF.',
        ]);

        try {
            DB::beginTransaction();

            $kodeFaktur = LayananKodeOtomatis::buatKodeFaktur();
            
            // Get PO to retrieve its gudang_id
            $po = PurchaseOrder::find($request->purchase_order_id);
            $gudangId = $po ? $po->gudang_id : null;

            // Handle file upload
            $filePathFaktur = null;
            if ($request->hasFile('file_faktur')) {
                $filePathFaktur = $request->file('file_faktur')->store('faktur_pemasok', 'public');
            }

            $filePathPerjanjian = null;
            if ($po && $po->file_perjanjian) {
                $filePathPerjanjian = $po->file_perjanjian;
            }

            $tipePembayaran = $po ? ($po->tipe_pembayaran ?? 'lunas') : $request->input('tipe_pembayaran', 'lunas');
            $jumlahTermin = $po ? ($po->jumlah_termin ?? 1) : ($tipePembayaran === 'termin' ? max(1, (int) $request->input('jumlah_termin', 2)) : 1);
            $statusPembayaran = 'menunggu';

            $subtotalFaktur = 0;
            $itemsData = [];

            foreach ($request->barang_id as $index => $bId) {
                $qty = (int) $request->jumlah[$index];
                $harga = (float) $request->harga_satuan[$index];
                $totalItem = $qty * $harga;
                $subtotalFaktur += $totalItem;

                $barangObj = \App\Models\Barang::find($bId);
                $tipeItem = $barangObj?->tipe_item ?? 'stok';
                if ($po && (!$barangObj || !$barangObj->tipe_item)) {
                    $poDetail = $po->detailItems->where('barang_id', $bId)->first();
                    if ($poDetail && isset($poDetail->tipe_item)) {
                        $tipeItem = $poDetail->tipe_item;
                    }
                }
                if (isset($request->tipe_item[$index])) {
                    $tipeItem = $request->tipe_item[$index] === 'aset' ? 'aset' : 'stok';
                }

                $itemsData[] = [
                    'barang_id' => $bId,
                    'jumlah' => $qty,
                    'harga_satuan' => $harga,
                    'subtotal' => $totalItem,
                    'tipe_item' => $tipeItem,
                ];
            }

            // Calculate total_harga including Diskon, Ongkir, and PPN from PO if available
            $finalTotalHarga = $subtotalFaktur;
            if ($po) {
                if (abs($subtotalFaktur - (float) $po->subtotal) < 0.01) {
                    $finalTotalHarga = (float) $po->total_harga;
                } else {
                    $diskon = (float) ($po->diskon ?? 0);
                    $ongkir = (float) ($po->ongkir ?? 0);
                    $nilaiPpn = 0;

                    if ($po->kena_ppn) {
                        $persenPpn = (float) ($po->persen_ppn ?? 11);
                        $tipePpn = $po->tipe_ppn ?? 'sesudah_diskon';
                        $dasarPpn = ($tipePpn === 'sebelum_diskon') ? $subtotalFaktur : max(0, $subtotalFaktur - $diskon);
                        $nilaiPpn = round(($dasarPpn * $persenPpn) / 100);
                    }

                    $finalTotalHarga = max(0, $subtotalFaktur - $diskon) + $ongkir + $nilaiPpn;
                }
            }

            $sisaPembayaran = $finalTotalHarga;

            $wilayahId = auth()->user()->hasRole('Super Admin') ? $request->wilayah_pelayanan_id : auth()->user()->wilayah_pelayanan_id;

            $faktur = FakturPemasok::create([
                'kode_faktur' => $kodeFaktur,
                'nomor_faktur_toko' => $request->nomor_faktur_toko,
                'purchase_order_id' => $request->purchase_order_id,
                'gudang_id' => $gudangId,
                'tanggal_faktur' => $request->tanggal_faktur,
                'file_faktur' => $filePathFaktur,
                'file_perjanjian' => $filePathPerjanjian,
                'foto_barang' => null,
                'tipe_pembayaran' => $tipePembayaran,
                'jumlah_termin' => $jumlahTermin,
                'metode_pembayaran' => $request->metode_pembayaran ?? ($po ? $po->metode_pembayaran : 'transfer'),
                'status_pembayaran' => $statusPembayaran,
                'status_penerimaan' => 'belum',
                'total_harga' => $finalTotalHarga,
                'sisa_pembayaran' => $sisaPembayaran,
                'wilayah_pelayanan_id' => $wilayahId ?? ($po ? $po->wilayah_pelayanan_id : null),
            ]);

            // Save detail faktur
            foreach ($itemsData as $item) {
                DetailFakturPemasok::create([
                    'faktur_pemasok_id' => $faktur->id,
                    'barang_id' => $item['barang_id'],
                    'jumlah' => $item['jumlah'],
                    'harga_satuan' => $item['harga_satuan'],
                    'subtotal' => $item['subtotal'],
                    'tipe_item' => $item['tipe_item'],
                ]);
            }

            // Handle DP if nominal_dp is provided for Termin
            if ($tipePembayaran === 'termin' && $request->filled('nominal_dp')) {
                $dpRaw = str_replace(['Rp', '.', ' '], '', $request->nominal_dp);
                $dpVal = (float) $dpRaw;
                if ($dpVal > 0) {
                    $kodeBYR = LayananKodeOtomatis::buatKodePembayaranTermin();
                    \App\Models\PembayaranTermin::create([
                        'faktur_pemasok_id' => $faktur->id,
                        'kode_pembayaran' => $kodeBYR,
                        'tanggal_pembayaran' => $request->tanggal_faktur,
                        'jumlah_dibayar' => $dpVal,
                        'catatan' => 'Pembayaran Uang Muka (DP 1) Faktur ' . $faktur->kode_faktur,
                    ]);

                    $sisaBaru = max(0, $finalTotalHarga - $dpVal);
                    $statusBayarFinal = $sisaBaru <= 0.01 ? 'lunas' : 'menunggu';
                    $faktur->update([
                        'sisa_pembayaran' => $sisaBaru,
                        'status_pembayaran' => $statusBayarFinal,
                    ]);
                }
            }

            // Update status PO menjadi menunggu_pembayaran karena faktur sudah dibuat
            if ($po) {
                $po->update([
                    'status' => 'menunggu_pembayaran',
                ]);
            }

            DB::commit();
            return redirect()->route('faktur_pemasok.index')->with('success', 'Faktur Pemasok (' . strtoupper($tipePembayaran) . ') berhasil dibuat!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal menyimpan Faktur Pemasok: ' . $e->getMessage())->withInput();
        }
    }

    public function catatPembayaranTermin(Request $request, $id)
    {
        $request->validate([
            'jumlah_dibayar' => 'required',
            'tanggal_pembayaran' => 'required|date',
            'bukti_pembayaran' => 'nullable|file|mimes:jpeg,png,jpg,pdf|max:10240',
            'catatan' => 'nullable|string|max:500',
        ], [
            'jumlah_dibayar.required' => 'Jumlah nominal pembayaran wajib diisi.',
            'tanggal_pembayaran.required' => 'Tanggal pembayaran wajib diisi.',
        ]);

        try {
            DB::beginTransaction();

            $faktur = FakturPemasok::findOrFail($id);
            $jumlah = (float) preg_replace('/[^\d]/', '', (string)$request->jumlah_dibayar);

            if ($jumlah <= 0) {
                return redirect()->back()->with('error', 'Jumlah nominal pembayaran harus lebih besar dari 0.');
            }

            $sisaSaatIni = (float) ($faktur->sisa_pembayaran ?? $faktur->total_harga);
            if ($jumlah > $sisaSaatIni + 0.01) {
                return redirect()->back()->with('error', 'Nominal pembayaran (Rp ' . number_format($jumlah, 0, ',', '.') . ') tidak boleh melebihi sisa tagihan (Rp ' . number_format($sisaSaatIni, 0, ',', '.') . ').');
            }

            $filePathBukti = null;
            if ($request->hasFile('bukti_pembayaran')) {
                $filePathBukti = $request->file('bukti_pembayaran')->store('bukti_termin', 'public');
            }

            $kodeBYR = LayananKodeOtomatis::buatKodePembayaranTermin();

            \App\Models\PembayaranTermin::create([
                'faktur_pemasok_id' => $faktur->id,
                'kode_pembayaran' => $kodeBYR,
                'tanggal_pembayaran' => $request->tanggal_pembayaran,
                'jumlah_dibayar' => $jumlah,
                'bukti_pembayaran' => $filePathBukti,
                'catatan' => $request->catatan ?: ('Pembayaran Termin Faktur ' . $faktur->kode_faktur),
            ]);

            $totalTelahDibayar = (float) $faktur->pembayaranTermins()->sum('jumlah_dibayar');
            $sisaBaru = max(0, (float) $faktur->total_harga - $totalTelahDibayar);
            $statusBayar = $sisaBaru <= 0.01 ? 'lunas' : 'menunggu';

            $faktur->update([
                'sisa_pembayaran' => $sisaBaru,
                'status_pembayaran' => $statusBayar,
            ]);

            if ($statusBayar === 'lunas' && $faktur->purchaseOrder) {
                $newPoStatus = $faktur->status_penerimaan === 'diterima' ? 'selesai' : 'menunggu_supplier';
                $faktur->purchaseOrder->update(['status' => $newPoStatus]);
            }

            DB::commit();
            return redirect()->back()->with('success', 'Pembayaran Termin ' . $kodeBYR . ' sebesar Rp ' . number_format($jumlah, 0, ',', '.') . ' berhasil dicatat! Sisa tagihan: Rp ' . number_format($sisaBaru, 0, ',', '.'));
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal mencatat pembayaran termin: ' . $e->getMessage());
        }
    }

    public function lunasi($id)
    {
        try {
            DB::beginTransaction();

            $faktur = FakturPemasok::findOrFail($id);
            $sisaLama = (float) ($faktur->sisa_pembayaran ?? $faktur->total_harga);

            if ($faktur->tipe_pembayaran === 'termin' && $sisaLama > 0) {
                $kodeBYR = LayananKodeOtomatis::buatKodePembayaranTermin();
                \App\Models\PembayaranTermin::create([
                    'faktur_pemasok_id' => $faktur->id,
                    'kode_pembayaran' => $kodeBYR,
                    'tanggal_pembayaran' => now()->toDateString(),
                    'jumlah_dibayar' => $sisaLama,
                    'catatan' => 'Pelunasan Akhir Faktur ' . $faktur->kode_faktur,
                ]);
            }

            $faktur->update([
                'status_pembayaran' => 'lunas',
                'sisa_pembayaran' => 0,
            ]);

            if ($faktur->purchaseOrder) {
                $newPoStatus = $faktur->status_penerimaan === 'diterima' ? 'selesai' : 'menunggu_supplier';
                $faktur->purchaseOrder->update(['status' => $newPoStatus]);
            }

            DB::commit();
            return redirect()->back()->with('success', 'Status Faktur ' . $faktur->kode_faktur . ' berhasil diubah menjadi LUNAS!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal memperbarui status pembayaran: ' . $e->getMessage());
        }
    }

    public function terimaBarang(Request $request, $id)
    {
        $request->validate([
            'gudang_id' => 'nullable|exists:gudangs,id',
            'tanggal_terima' => 'nullable|date',
            'foto_barang' => 'nullable|array',
            'foto_barang.*' => 'nullable|file|mimes:jpeg,png,jpg,webp|max:10240',
            'lokasi_rak' => 'nullable|array',
            'lokasi_rak.*' => 'nullable|string|max:100',
        ]);

        try {
            DB::beginTransaction();

            $faktur = FakturPemasok::with(['detailItems.barang', 'purchaseOrder'])->findOrFail($id);

            if ($faktur->status_penerimaan === 'diterima') {
                return redirect()->back()->with('error', 'Barang untuk Faktur ini sudah diterima sebelumnya.');
            }

            // Gudang ditentukan otomatis oleh wilayah (1 wilayah = 1 gudang).
            // Bila request mengirim gudang yang tidak sesuai wilayah, tolak.
            $gudangOtomatisId = $this->resolveGudangByWilayah($faktur);

            if ($request->filled('gudang_id')) {
                $requestedGudang = Gudang::find($request->gudang_id);

                if (! $requestedGudang) {
                    return redirect()->back()->with('error', 'Gudang penerimaan tidak ditemukan.');
                }

                if ($gudangOtomatisId && $requestedGudang->id !== $gudangOtomatisId) {
                    return redirect()->back()->with('error', 'Gudang penerimaan harus sesuai dengan wilayah faktur. Gudang otomatis: ' . Gudang::find($gudangOtomatisId)->nama_gudang . '.');
                }

                $faktur->update(['gudang_id' => $requestedGudang->id]);
            } elseif ($gudangOtomatisId) {
                $faktur->update(['gudang_id' => $gudangOtomatisId]);
            }

            if (!$faktur->gudang_id) {
                return redirect()->back()->with('error', 'Gudang penerimaan belum ditentukan. Mohon lengkapi data gudang pada wilayah faktur terlebih dahulu.');
            }

            $tanggalTerimaInput = $request->input('tanggal_terima', date('Y-m-d'));

            // Handle optional file upload
            $filePathFotoBarang = null;
            if ($request->hasFile('foto_barang')) {
                $fotoFiles = $request->file('foto_barang');
                $paths = [];
                foreach ($fotoFiles as $file) {
                    $paths[] = $file->store('foto_barang_diterima', 'public');
                }
                $filePathFotoBarang = json_encode($paths);
            }

            $totalQtyFaktur = (int) $faktur->detailItems->sum('jumlah');
            $initialBarcodedQty = 0;

            $kodeWT = LayananKodeOtomatis::buatKodeWT();
            $trxGudang = TransaksiGudang::create([
                'kode_transaksi' => $kodeWT,
                'gudang_id' => $faktur->gudang_id,
                'purchase_order_id' => $faktur->purchase_order_id,
                'faktur_pemasok_id' => $faktur->id,
                'jenis_transaksi' => 'MASUK',
                'tanggal_transaksi' => $tanggalTerimaInput . ' ' . date('H:i:s'),
                'status_pelabelan' => 'pending',
                'total_qty' => $totalQtyFaktur,
                'barcoded_qty' => 0,
                'keterangan' => 'Penerimaan barang dari Faktur ' . $faktur->kode_faktur . ' (PO: ' . ($faktur->purchaseOrder ? $faktur->purchaseOrder->kode_po : '-') . ')',
            ]);

            $generatedQrIds = [];
            foreach ($faktur->detailItems as $item) {
                $barangObj = $item->barang;
                $tipeReal = $item->tipe_item ?: ($barangObj?->tipe_item ?: 'stok');
                $isAset = $tipeReal === 'aset';
                
                DetailTransaksiGudang::create([
                    'transaksi_gudang_id' => $trxGudang->id,
                    'barang_id' => $item->barang_id,
                    'jumlah' => $item->jumlah,
                    'keterangan_item' => 'Barang Diterima dari Faktur (' . strtoupper($tipeReal) . ')',
                ]);

                $rakInput = isset($request->lokasi_rak[$item->barang_id]) ? trim($request->lokasi_rak[$item->barang_id]) : null;

                if (!$isAset) {
                    // Non-asset items get stock added immediately to GudangBarang
                    $gb = GudangBarang::firstOrCreate(
                        ['gudang_id' => $faktur->gudang_id, 'barang_id' => $item->barang_id],
                        [
                            'stok_awal' => 0, 
                            'stok' => 0, 
                            'stok_minimum' => 5, 
                            'harga_beli' => $item->harga_satuan,
                            'harga_beli_terakhir' => $item->harga_satuan,
                            'lokasi_rak' => $rakInput ?: 'Utama'
                        ]
                    );
                    
                    $stokLamaGudang = (float) $gb->stok;
                    $hargaLamaGudang = (float) ($gb->harga_beli ?? $item->harga_satuan);
                    $stokMasuk = (float) $item->jumlah;
                    $hargaMasuk = (float) $item->harga_satuan;

                    if ($stokLamaGudang > 0 && ($stokLamaGudang + $stokMasuk) > 0) {
                        $hargaWACGudang = round((($stokLamaGudang * $hargaLamaGudang) + ($stokMasuk * $hargaMasuk)) / ($stokLamaGudang + $stokMasuk));
                    } else {
                        $hargaWACGudang = $hargaMasuk;
                    }

                    $gb->stok = $stokLamaGudang + $stokMasuk;
                    $gb->harga_beli = $hargaWACGudang;
                    $gb->harga_beli_terakhir = $hargaMasuk;
                    if ($rakInput !== null && $rakInput !== '') {
                        $gb->lokasi_rak = $rakInput;
                    }
                    $gb->save();

                    $barang = $item->barang;
                    if ($barang) {
                        $totalStok = GudangBarang::where('barang_id', $barang->id)->sum('stok');
                        $stokMasterLama = max(0, (float) $barang->stok);
                        $hargaMasterLama = (float) ($barang->harga_beli ?? $item->harga_satuan);

                        if ($stokMasterLama > 0 && ($stokMasterLama + $stokMasuk) > 0) {
                            $hargaWACMaster = round((($stokMasterLama * $hargaMasterLama) + ($stokMasuk * $hargaMasuk)) / ($stokMasterLama + $stokMasuk));
                        } else {
                            $hargaWACMaster = $hargaMasuk;
                        }

                        $barang->update([
                            'stok' => $totalStok,
                            'harga_beli' => $hargaWACMaster,
                            'harga_beli_terakhir' => $hargaMasuk
                        ]);
                    }

                    $initialBarcodedQty += (int) $item->jumlah;
                } else {
                    // Asset items: Generate Aset rows with is_qr_printed = false
                    // Stock is delayed until QR barcode label is printed!
                    if ($item->harga_satuan > 0) {
                        $gb = GudangBarang::firstOrCreate(
                            ['gudang_id' => $faktur->gudang_id, 'barang_id' => $item->barang_id],
                            [
                                'stok_awal' => 0, 
                                'stok' => 0, 
                                'stok_minimum' => 5, 
                                'harga_beli' => $item->harga_satuan,
                                'harga_beli_terakhir' => $item->harga_satuan,
                                'lokasi_rak' => $rakInput ?: 'Utama'
                            ]
                        );
                        if ((float)$gb->harga_beli == 0 || (float)$gb->harga_beli != (float)$item->harga_satuan) {
                            $gb->update([
                                'harga_beli' => $item->harga_satuan,
                                'harga_beli_terakhir' => $item->harga_satuan
                            ]);
                        }

                        $barang = $item->barang;
                        if ($barang && ((float)$barang->harga_beli == 0 || (float)$barang->harga_beli != (float)$item->harga_satuan)) {
                            $barang->update([
                                'harga_beli' => $item->harga_satuan,
                                'harga_beli_terakhir' => $item->harga_satuan
                            ]);
                        }
                    }

                    $existingCount = \App\Models\Aset::where('faktur_pemasok_id', $faktur->id)
                        ->where('barang_id', $item->barang_id)
                        ->count();

                    if ($existingCount < $item->jumlah) {
                        $defisit = $item->jumlah - $existingCount;
                        for ($i = 0; $i < $defisit; $i++) {
                            $lastAset = \App\Models\Aset::latest('id')->first();
                            $nextSeq = $lastAset ? ($lastAset->id + 1) : 1;
                            $kodeAset = 'AST-' . date('Ym') . '-' . sprintf('%04d', $nextSeq);
                            $qrCode = 'QR-' . $kodeAset;

                            $gudangFaktur = \App\Models\Gudang::find($faktur->gudang_id);
                            
                            $aset = \App\Models\Aset::create([
                                'kode_aset' => $kodeAset,
                                'qr_code' => $qrCode,
                                'is_qr_printed' => false,
                                'nama_aset' => $barangObj ? $barangObj->nama_barang : 'Aset Perangkat',
                                'barang_id' => $item->barang_id,
                                'purchase_order_id' => $faktur->purchase_order_id,
                                'faktur_pemasok_id' => $faktur->id,
                                'gudang_id' => $faktur->gudang_id,
                                'wilayah_pelayanan_id' => $gudangFaktur ? $gudangFaktur->wilayah_pelayanan_id : null,
                                'status' => 'pending',
                                'catatan' => 'Registrasi Otomatis dari Faktur ' . $faktur->kode_faktur,
                            ]);

                            \App\Models\RiwayatAset::create([
                                'aset_id' => $aset->id,
                                'aksi' => 'diterima_po',
                                'keterangan' => 'Penerimaan fisik barang dari Faktur ' . $faktur->kode_faktur,
                                'user_id' => auth()->id(),
                            ]);

                            $generatedQrIds[] = $aset->id;
                        }
                    }
                }
            }

            // Update TransaksiGudang initial barcoded_qty & status_pelabelan
            $statusPelabelanFinal = 'pending';
            if ($initialBarcodedQty >= $totalQtyFaktur && $totalQtyFaktur > 0) {
                $statusPelabelanFinal = 'selesai';
            } else {
                $statusPelabelanFinal = 'pending';
            }

            $trxGudang->update([
                'barcoded_qty' => $initialBarcodedQty,
                'status_pelabelan' => $statusPelabelanFinal,
            ]);

            $faktur->update([
                'status_penerimaan' => 'diterima',
                'tanggal_terima' => $tanggalTerimaInput,
                'foto_barang' => $filePathFotoBarang,
            ]);

            if ($faktur->purchaseOrder) {
                $faktur->purchaseOrder->update([
                    'status' => 'selesai',
                ]);
            }

            DB::commit();
            return redirect()->back()->with('success', 'Penerimaan fisik barang Faktur ' . $faktur->kode_faktur . ' dicatat! Status pelabelan barcode: ' . strtoupper($statusPelabelanFinal) . ' (' . $initialBarcodedQty . '/' . $totalQtyFaktur . ').');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal memproses penerimaan barang: ' . $e->getMessage());
        }
    }



    public function destroy($id)
    {
        try {
            DB::beginTransaction();

            $faktur = FakturPemasok::findOrFail($id);
            
            // Delete the PO associated with the Faktur if it exists
            if ($faktur->purchase_order_id) {
                $po = PurchaseOrder::find($faktur->purchase_order_id);
                if ($po) {
                    $po->delete(); // This will cascade delete the Faktur as well
                } else {
                    $faktur->delete();
                }
            } else {
                $faktur->delete();
            }

            DB::commit();
            return redirect()->route('faktur_pemasok.index')->with('success', 'Faktur Pemasok beserta Purchase Order terkait berhasil dihapus!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal menghapus Faktur Pemasok: ' . $e->getMessage());
        }
    }

    public function exportPdf(Request $request, $id)
    {
        $faktur = FakturPemasok::with([
            'purchaseOrder.pemasok',
            'purchaseOrder.gudang',
            'detailItems.barang',
            'gudang',
            'transaksiGudang'
        ])->findOrFail($id);

        if ($faktur->purchaseOrder) {
            $po = $faktur->purchaseOrder;
            $subtotalFaktur = (float) $faktur->detailItems->sum('subtotal');
            
            if (abs($subtotalFaktur - (float) $po->subtotal) < 0.01) {
                $calculatedTotal = (float) $po->total_harga;
            } else {
                $diskon = (float) ($po->diskon ?? 0);
                $ongkir = (float) ($po->ongkir ?? 0);
                $nilaiPpn = 0;

                if ($po->kena_ppn) {
                    $persenPpn = (float) ($po->persen_ppn ?? 11);
                    $tipePpn = $po->tipe_ppn ?? 'sesudah_diskon';
                    $dasarPpn = ($tipePpn === 'sebelum_diskon') ? $subtotalFaktur : max(0, $subtotalFaktur - $diskon);
                    $nilaiPpn = round(($dasarPpn * $persenPpn) / 100);
                }

                $calculatedTotal = max(0, $subtotalFaktur - $diskon) + $ongkir + $nilaiPpn;
            }

            if (abs($faktur->total_harga - $calculatedTotal) > 0.01) {
                $faktur->update(['total_harga' => $calculatedTotal]);
                $faktur->refresh();
            }
        }

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('reports.faktur_pdf', compact('faktur'))
            ->setPaper('a4', 'portrait');

        $fileName = 'Supplier_Invoice_' . str_replace('/', '_', $faktur->kode_faktur) . '.pdf';

        try {
            $folderPath = storage_path('app/public/faktur_pdf');
            if (!file_exists($folderPath)) {
                mkdir($folderPath, 0777, true);
            }
            file_put_contents($folderPath . '/' . $fileName, $pdf->output());
        } catch (\Exception $e) {
            // ignore physical save error if any
        }

        if ($request->query('action') === 'download' || $request->has('download')) {
            return $pdf->download($fileName);
        }

        return $pdf->stream($fileName);
    }
}
