<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\InvoiceDetail;
use App\Models\PelangganCorporate;
use App\Models\PelangganCorporateService;
use App\Models\ProformaInvoice;
use App\Models\ProformaInvoiceDetail;
use App\Models\Rekening;
use Carbon\Carbon;
use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class ProformaInvoiceController extends Controller
{
    private function logActivity($subject, string $description, array $properties = []): void
    {
        if (function_exists('activity')) {
            $activity = activity('proforma_invoice')->causedBy(auth()->user());
            if ($subject) {
                $activity->performedOn($subject);
            }
            if (!empty($properties)) {
                $activity->withProperties($properties);
            }
            $activity->log($description);
        }
    }

    public function index()
    {
        try {
            $totalProforma = ProformaInvoice::count();
            $draftProforma = ProformaInvoice::where('status', 'draft')->count();
            $dikirimProforma = ProformaInvoice::where('status', 'dikirim')->count();
            $selesaiProforma = ProformaInvoice::whereIn('status', ['selesai', 'disetujui', 'dikonversi'])->count();

            $this->logActivity(null, 'Membuka halaman daftar proforma invoice');

            return view('proforma_invoice.index', compact(
                'totalProforma',
                'draftProforma',
                'dikirimProforma',
                'selesaiProforma'
            ));
        } catch (\Exception $e) {
            $this->logActivity(null, 'Gagal membuka halaman proforma: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal memuat halaman: ' . $e->getMessage());
        }
    }

    public function getData(Request $request)
    {
        try {
            if ($request->ajax()) {
                $query = ProformaInvoice::with('pelangganCorporate')->select('proforma_invoices.*');

                if ($request->filled('status')) {
                    if ($request->status === 'selesai') {
                        $query->whereIn('proforma_invoices.status', ['selesai', 'disetujui', 'dikonversi']);
                    } else {
                        $query->where('proforma_invoices.status', $request->status);
                    }
                }

                return \Yajra\DataTables\Facades\DataTables::of($query)
                    ->addIndexColumn()
                    ->addColumn('nomor_proforma', function ($row) {
                        return '<span class="inline-flex items-center px-3 py-1 rounded-lg text-xs font-bold bg-primary-100 text-primary-800 dark:bg-primary-800 dark:text-primary-200 border border-primary-200 dark:border-primary-700">' . e($row->nomor_proforma) . '</span>';
                    })
                    ->addColumn('pelanggan', function ($row) {
                        $nama = $row->pelangganCorporate ? $row->pelangganCorporate->nama_corporate : '-';
                        return '<span class="font-bold text-primary-900 dark:text-white">' . e($nama) . '</span>';
                    })
                    ->addColumn('tgl', function ($row) {
                        return Carbon::parse($row->tgl)->format('d M Y');
                    })
                    ->addColumn('tempo', function ($row) {
                        return Carbon::parse($row->tempo)->format('d M Y');
                    })
                    ->addColumn('total', function ($row) {
                        return '<span class="font-black text-accent">Rp ' . number_format($row->total, 0, ',', '.') . '</span>';
                    })
                    ->addColumn('status', function ($row) {
                        $badgeMap = [
                            'draft' => '<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl text-xs font-bold bg-amber-50 text-amber-800 dark:bg-amber-900/40 dark:text-amber-300 border border-amber-300 dark:border-amber-700"><span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span> Draft</span>',
                            'dikirim' => '<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl text-xs font-bold bg-blue-50 text-blue-700 dark:bg-blue-900/30 dark:text-blue-400 border border-blue-200 dark:border-blue-800"><span class="w-2 h-2 rounded-full bg-blue-500"></span> Dikirim</span>',
                            'selesai' => '<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl text-xs font-bold bg-emerald-50 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-800"><span class="w-2 h-2 rounded-full bg-emerald-500"></span> Selesai</span>',
                            'disetujui' => '<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl text-xs font-bold bg-emerald-50 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-800"><span class="w-2 h-2 rounded-full bg-emerald-500"></span> Disetujui</span>',
                            'ditolak' => '<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl text-xs font-bold bg-rose-50 text-rose-700 dark:bg-rose-900/30 dark:text-rose-400 border border-rose-200 dark:border-rose-800"><span class="w-2 h-2 rounded-full bg-rose-500"></span> Ditolak</span>',
                            'dikonversi' => '<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl text-xs font-bold bg-purple-50 text-purple-700 dark:bg-purple-900/30 dark:text-purple-400 border border-purple-200 dark:border-purple-800"><span class="w-2 h-2 rounded-full bg-purple-500"></span> Dikonversi</span>',
                        ];
                        return $badgeMap[$row->status] ?? $row->status;
                    })
                    ->addColumn('aksi', function ($row) {
                        $showUrl = route('proforma-invoice.show', $row->id);
                        $editUrl = route('proforma-invoice.edit', $row->id);
                        $pdfUrl = route('proforma-invoice.downloadPdf', $row->id);

                        $btnEdit = '';
                        if ($row->status === 'draft') {
                            $btnEdit = '<a href="' . $editUrl . '" style="background-color: #14b8a6; color: white;" class="hover:opacity-80 font-medium rounded-lg text-sm p-2 text-center inline-flex items-center transition-opacity" title="Edit Proforma"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg></a>';
                        }

                        $btnDelete = '<button type="button" onclick="confirmDelete(' . $row->id . ')" class="text-white bg-red-600 hover:bg-red-700 font-medium rounded-lg text-sm p-2 text-center inline-flex items-center transition-colors" title="Hapus"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg></button>';

                        return '
                            <div class="flex items-center justify-center gap-2">
                                <a href="' . $showUrl . '" class="text-white bg-yellow-400 hover:bg-yellow-500 font-medium rounded-lg text-sm p-2 text-center inline-flex items-center transition-colors" title="Detail Proforma">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                </a>
                                ' . $btnEdit . '
                                <a href="' . $pdfUrl . '" target="_blank" class="text-white bg-blue-500 hover:bg-blue-600 font-medium rounded-lg text-sm p-2 text-center inline-flex items-center transition-colors" title="Download PDF Proforma">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                                </a>
                                ' . $btnDelete . '
                            </div>
                        ';
                    })
                    ->rawColumns(['nomor_proforma', 'pelanggan', 'total', 'status', 'aksi'])
                    ->make(true);
            }
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    public function create()
    {
        try {
            $pelanggans = PelangganCorporate::orderBy('nama_corporate')->get();
            $rekenings = Rekening::all();

            $pajakMaster = \App\Models\Pajak::first();
            $pajakRate = $pajakMaster ? (float) $pajakMaster->rate : 11;

            // Default auto-generated number: PRF/YYYY/MM/XXXX
            $countMonth = ProformaInvoice::whereYear('tgl', date('Y'))
                ->whereMonth('tgl', date('m'))
                ->count() + 1;
            $autoNomor = 'PRF/' . date('Y') . '/' . date('m') . '/' . str_pad($countMonth, 4, '0', STR_PAD_LEFT);

            $this->logActivity(null, 'Membuka form tambah proforma invoice');

            return view('proforma_invoice.create', compact('pelanggans', 'rekenings', 'autoNomor', 'pajakRate'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function getCorporateServices($id)
    {
        try {
            $items = [];
            $syaratBayar = 14;
            $catatanTagihan = null;

            $pajakMaster = \App\Models\Pajak::first();
            $pajakRate = $pajakMaster ? (float) $pajakMaster->rate : 11;

            $totalOTC = 0;
            $totalContinue = 0;

            $pelanggan = PelangganCorporate::with(['corporateServices.service', 'rekening'])->find($id);

            if ($pelanggan && !empty($pelanggan->syarat_bayar)) {
                $syaratBayar = (int) $pelanggan->syarat_bayar;
            } else {
                // Cari proposal jika ada untuk mengambil syarat bayar (masa berlaku)
                $proposal = \App\Models\ProposalTeknis::where('pelanggan_corporate_id', $id)
                    ->orderByRaw("CASE WHEN status = 'Diterima' THEN 1 ELSE 2 END")
                    ->latest()
                    ->first();

                if ($proposal && $proposal->masa_berlaku) {
                    $syaratBayar = (int) $proposal->masa_berlaku;
                }
            }

            // Ambil rincian Layanan HANYA dari Calon Pelanggan Corporate (Tab Service)
            if ($pelanggan && $pelanggan->corporateServices) {
                foreach ($pelanggan->corporateServices as $pcs) {
                    $serviceName = $pcs->service ? $pcs->service->nama_service : 'Layanan';
                    $desc = $serviceName;
                    if (!empty($pcs->deskripsi)) {
                        $desc .= ' - ' . $pcs->deskripsi;
                    }
                    $harga = (float) ($pcs->harga ?? 0);
                    
                    $ppnVal = (float) ($pcs->ppn ?? 0);
                    $isPajak = ($ppnVal > 0);
                    if ($isPajak) {
                        $pajak = $harga * ($pajakRate / 100);
                    } else {
                        $pajak = 0;
                    }

                    $tot = $harga + $pajak;

                    if ($pcs->pembayaran === 'O') {
                        $totalOTC += $tot;
                    } else {
                        $totalContinue += $tot;
                    }

                    $items[] = [
                        'deskripsi' => $desc,
                        'harga' => $harga,
                        'pajak' => $pajak,
                        'is_pajak' => $isPajak,
                        'pajak_rate' => $pajakRate,
                        'total' => $tot,
                        'service_id' => $pcs->id,
                    ];
                }
            }

            $otcStr = 'Rp ' . number_format($totalOTC, 0, ',', '.');
            $contStr = 'Rp ' . number_format($totalContinue, 0, ',', '.');

            $catatanTagihan = "Syarat & Ketentuan Pembayaran Sesuai Master Data Calon Pelanggan Corporate:\n";
            if ($totalOTC > 0) {
                $catatanTagihan .= "- Biaya One Time (OTC / Perangkat & Instalasi): {$otcStr}\n";
            }
            if ($totalContinue > 0) {
                $catatanTagihan .= "- Biaya Berlangganan (Continue): {$contStr} / bulan\n";
            }
            $catatanTagihan .= "- Masa Berlaku Tagihan: {$syaratBayar} Hari\n";
            $catatanTagihan .= "- Harap cantumkan no. proforma invoice pada keterangan transfer. Bukti bayar email ke finance@fibertrust.co.id";

            $kolomPembayaran = null;

            if ($pelanggan && $pelanggan->rekening) {
                $rek = $pelanggan->rekening;
                $owner = $rek->atas_nama ?: ($rek->nama_pemilik ?? '');
                $lines = [
                    "Pembayaran dapat ditransfer ke:",
                    "No. Rek: {$rek->nomor_rekening} a.n {$owner}"
                ];
                if (!empty($rek->nomor_va)) {
                    $lines[] = "No. VA: {$rek->nomor_va}";
                }
                $kolomPembayaran = implode("\n", $lines);
            } else {
                $reks = Rekening::where('is_active', true)->get();
                if ($reks->count() > 0) {
                    $lines = ["Pembayaran dapat ditransfer ke:"];
                    foreach ($reks as $rk) {
                        $line = "{$rk->tipe} | No. Rek: {$rk->nomor_rekening} a.n {$rk->atas_nama}";
                        if (!empty($rk->nomor_va)) {
                            $line .= " | No. VA: {$rk->nomor_va}";
                        }
                        $lines[] = $line;
                    }
                    $kolomPembayaran = implode("\n", $lines);
                }
            }

            return response()->json([
                'success' => true,
                'data' => $items,
                'pajak_rate' => $pajakRate,
                'syarat_bayar' => $syaratBayar,
                'kolom_tagihan' => $catatanTagihan,
                'kolom_pembayaran' => $kolomPembayaran
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function store(Request $request)
    {
        if ($request->has('details') && is_array($request->details)) {
            $details = $request->details;
            foreach ($details as $k => $detail) {
                if (isset($detail['harga'])) $details[$k]['harga'] = str_replace('.', '', $detail['harga']);
                if (isset($detail['pajak'])) $details[$k]['pajak'] = str_replace('.', '', $detail['pajak']);
                if (isset($detail['total'])) $details[$k]['total'] = str_replace('.', '', $detail['total']);
            }
            $request->merge(['details' => $details]);
        }
        if ($request->has('potongan')) {
            $request->merge(['potongan' => str_replace('.', '', $request->potongan)]);
        }

        $request->validate([
            'pelanggan_corporate_id' => 'required|exists:pelanggan_corporates,id',
            'nomor_proforma' => 'required|string|unique:proforma_invoices,nomor_proforma',
            'tgl' => 'required|date',
            'proforma_tgl' => 'nullable|date',
            'syarat_bayar' => 'required|integer|min:0',
            'details' => 'required|array|min:1',
            'details.*.deskripsi_item' => 'required|string',
            'details.*.harga' => 'required|numeric|min:0',
            'details.*.pajak' => 'nullable|numeric|min:0',
            'details.*.total' => 'required|numeric|min:0',
            'potongan' => 'nullable|numeric|min:0',
        ]);

        try {
            DB::beginTransaction();

            $pelanggan = PelangganCorporate::findOrFail($request->pelanggan_corporate_id);
            $syaratBayar = (int) $request->syarat_bayar;
            $tglIssue = Carbon::parse($request->tgl);
            $tempo = $tglIssue->copy()->addDays($syaratBayar);

            $subtotal = 0;
            $totalPajak = 0;

            foreach ($request->details as $detailData) {
                $rawHarga = str_replace('.', '', $detailData['harga'] ?? 0);
                $rawPajak = str_replace('.', '', $detailData['pajak'] ?? 0);
                $harga = (float) $rawHarga;
                $pajak = (float) $rawPajak;

                $subtotal += $harga;
                $totalPajak += $pajak;
            }

            $rawPotongan = str_replace('.', '', $request->potongan ?? 0);
            $potongan = (float) $rawPotongan;
            $grandTotal = ($subtotal + $totalPajak) - $potongan;

            $proforma = ProformaInvoice::create([
                'nomor_proforma' => $request->nomor_proforma,
                'pelanggan_corporate_id' => $pelanggan->id,
                'kode_corporate' => $pelanggan->kode_pelanggan_corporate,
                'tgl' => $request->tgl,
                'proforma_tgl' => $request->proforma_tgl ?: $request->tgl,
                'syarat_bayar' => $syaratBayar,
                'tempo' => $tempo->format('Y-m-d'),
                'subtotal' => $subtotal,
                'pajak' => $totalPajak,
                'potongan' => $potongan,
                'total' => $grandTotal,
                'kolom_pembayaran' => $request->kolom_pembayaran,
                'kolom_tagihan' => $request->kolom_tagihan,
                'status' => 'draft',
                'created_by' => auth()->id(),
            ]);

            foreach ($request->details as $detailData) {
                $rawH = (float) str_replace('.', '', $detailData['harga'] ?? 0);
                $rawP = (float) str_replace('.', '', $detailData['pajak'] ?? 0);
                $rawT = (float) str_replace('.', '', $detailData['total'] ?? 0);
                $serviceId = $detailData['pelanggan_corporate_service_id'] ?? null;
                if (empty($serviceId) || $serviceId === 'null' || $serviceId === 'undefined' || !is_numeric($serviceId)) {
                    $serviceId = null;
                } else {
                    $serviceId = (int) $serviceId;
                    $exists = \App\Models\PelangganCorporateService::where('id', $serviceId)->exists();
                    if (!$exists) {
                        $serviceId = null;
                    }
                }

                ProformaInvoiceDetail::create([
                    'proforma_id' => $proforma->id,
                    'pelanggan_corporate_service_id' => $serviceId,
                    'deskripsi_item' => $detailData['deskripsi_item'],
                    'harga' => $rawH,
                    'pajak' => $rawP,
                    'total' => $rawT,
                ]);
            }

            $this->logActivity($proforma, 'Membuat Draft Proforma Invoice: ' . $proforma->nomor_proforma);

            // Commit transaksi database terlebih dahulu agar data pasti tersimpan aman
            DB::commit();

            // Generate PDF di luar transaksi DB secara defensif
            try {
                $this->generateAndSavePdf($proforma);
            } catch (\Exception $e) {
                \Log::warning('Proforma tersimpan, namun gagal menggenerate PDF fisik: ' . $e->getMessage());
            }

            return redirect()->route('proforma-invoice.show', $proforma->id)
                ->with('success', 'Proforma Invoice berhasil dibuat dengan status Draft.');
        } catch (\Exception $e) {
            DB::rollBack();
            $this->logActivity(null, 'Gagal membuat Proforma Invoice: ' . $e->getMessage());
            return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        try {
            $proforma = ProformaInvoice::with(['pelangganCorporate', 'details', 'invoice', 'creator'])->findOrFail($id);

            $this->logActivity($proforma, 'Melihat detail Proforma Invoice ID: ' . $id);

            return view('proforma_invoice.show', compact('proforma'));
        } catch (\Exception $e) {
            return redirect()->route('proforma-invoice.index')->with('error', 'Proforma Invoice tidak ditemukan');
        }
    }

    public function edit($id)
    {
        try {
            $proforma = ProformaInvoice::with(['pelangganCorporate', 'details'])->findOrFail($id);

            if ($proforma->status !== 'draft') {
                return redirect()->route('proforma-invoice.show', $id)
                    ->with('error', 'Hanya Proforma Invoice berstatus Draft yang dapat diubah.');
            }

            $pelanggans = PelangganCorporate::orderBy('nama_corporate')->get();
            $rekenings = Rekening::all();

            $this->logActivity($proforma, 'Membuka form edit Proforma Invoice: ' . $proforma->nomor_proforma);

            return view('proforma_invoice.edit', compact('proforma', 'pelanggans', 'rekenings'));
        } catch (\Exception $e) {
            $this->logActivity(null, 'Gagal membuka form edit Proforma Invoice ID ' . $id . ': ' . $e->getMessage());
            return redirect()->route('proforma-invoice.index')->with('error', 'Data tidak ditemukan');
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $proforma = ProformaInvoice::findOrFail($id);

            if ($proforma->status !== 'draft') {
                return redirect()->route('proforma-invoice.show', $id)
                    ->with('error', 'Hanya Proforma Invoice berstatus Draft yang dapat diubah.');
            }

            if ($request->has('details') && is_array($request->details)) {
                $details = $request->details;
                foreach ($details as $k => $detail) {
                    if (isset($detail['harga'])) $details[$k]['harga'] = str_replace('.', '', $detail['harga']);
                    if (isset($detail['pajak'])) $details[$k]['pajak'] = str_replace('.', '', $detail['pajak']);
                    if (isset($detail['total'])) $details[$k]['total'] = str_replace('.', '', $detail['total']);
                }
                $request->merge(['details' => $details]);
            }
            if ($request->has('potongan')) {
                $request->merge(['potongan' => str_replace('.', '', $request->potongan)]);
            }

            $request->validate([
                'pelanggan_corporate_id' => 'required|exists:pelanggan_corporates,id',
                'nomor_proforma' => 'required|string|unique:proforma_invoices,nomor_proforma,' . $id,
                'tgl' => 'required|date',
                'proforma_tgl' => 'nullable|date',
                'syarat_bayar' => 'required|integer|min:0',
                'details' => 'required|array|min:1',
                'details.*.deskripsi_item' => 'required|string',
                'details.*.harga' => 'required|numeric|min:0',
                'details.*.pajak' => 'nullable|numeric|min:0',
                'details.*.total' => 'required|numeric|min:0',
                'potongan' => 'nullable|numeric|min:0',
            ]);
            DB::beginTransaction();

            $pelanggan = PelangganCorporate::findOrFail($request->pelanggan_corporate_id);
            $syaratBayar = (int) $request->syarat_bayar;
            $tglIssue = Carbon::parse($request->tgl);
            $tempo = $tglIssue->copy()->addDays($syaratBayar);

            $subtotal = 0;
            $totalPajak = 0;

            foreach ($request->details as $detailData) {
                $rawHarga = str_replace('.', '', $detailData['harga'] ?? 0);
                $rawPajak = str_replace('.', '', $detailData['pajak'] ?? 0);
                $harga = (float) $rawHarga;
                $pajak = (float) $rawPajak;

                $subtotal += $harga;
                $totalPajak += $pajak;
            }

            $rawPotongan = str_replace('.', '', $request->potongan ?? 0);
            $potongan = (float) $rawPotongan;
            $grandTotal = ($subtotal + $totalPajak) - $potongan;

            $proforma->update([
                'nomor_proforma' => $request->nomor_proforma,
                'pelanggan_corporate_id' => $pelanggan->id,
                'kode_corporate' => $pelanggan->kode_pelanggan_corporate,
                'tgl' => $request->tgl,
                'proforma_tgl' => $request->proforma_tgl ?: $request->tgl,
                'syarat_bayar' => $syaratBayar,
                'tempo' => $tempo->format('Y-m-d'),
                'subtotal' => $subtotal,
                'pajak' => $totalPajak,
                'potongan' => $potongan,
                'total' => $grandTotal,
                'kolom_pembayaran' => $request->kolom_pembayaran,
                'kolom_tagihan' => $request->kolom_tagihan,
                'updated_by' => auth()->id(),
            ]);

            $proforma->details()->delete();

            foreach ($request->details as $detailData) {
                $rawH = (float) str_replace('.', '', $detailData['harga'] ?? 0);
                $rawP = (float) str_replace('.', '', $detailData['pajak'] ?? 0);
                $rawT = (float) str_replace('.', '', $detailData['total'] ?? 0);
                $serviceId = $detailData['pelanggan_corporate_service_id'] ?? null;
                if (empty($serviceId) || $serviceId === 'null' || $serviceId === 'undefined' || !is_numeric($serviceId)) {
                    $serviceId = null;
                } else {
                    $serviceId = (int) $serviceId;
                    $exists = \App\Models\PelangganCorporateService::where('id', $serviceId)->exists();
                    if (!$exists) {
                        $serviceId = null;
                    }
                }

                ProformaInvoiceDetail::create([
                    'proforma_id' => $proforma->id,
                    'pelanggan_corporate_service_id' => $serviceId,
                    'deskripsi_item' => $detailData['deskripsi_item'],
                    'harga' => $rawH,
                    'pajak' => $rawP,
                    'total' => $rawT,
                ]);
            }

            // Sync ke invoice details jika invoice terkait sudah ada
            if ($proforma->invoice) {
                $proforma->invoice->details()->delete();
                foreach ($proforma->fresh()->details as $pDetail) {
                    InvoiceDetail::create([
                        'invoice_id' => $proforma->invoice->id,
                        'pelanggan_corporate_service_id' => $pDetail->pelanggan_corporate_service_id,
                        'deskripsi_item' => $pDetail->deskripsi_item,
                        'harga' => $pDetail->harga,
                        'pajak' => $pDetail->pajak,
                        'total' => $pDetail->total,
                    ]);
                }
            }

            $this->logActivity($proforma, 'Mengubah Proforma Invoice: ' . $proforma->nomor_proforma);

            // Commit transaksi database terlebih dahulu agar data pasti tersimpan aman
            DB::commit();

            // Generate PDF di luar transaksi DB secara defensif
            try {
                if ($proforma->invoice) {
                    (new InvoiceController)->generateAndSavePdf($proforma->invoice);
                }
                $this->generateAndSavePdf($proforma);
            } catch (\Exception $e) {
                \Log::warning('Proforma tersimpan, namun gagal menggenerate PDF fisik: ' . $e->getMessage());
            }

            return redirect()->route('proforma-invoice.show', $proforma->id)
                ->with('success', 'Proforma Invoice berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            DB::beginTransaction();

            $proforma = ProformaInvoice::with(['invoice.details', 'details'])->findOrFail($id);

            if ($proforma->invoice) {
                $proforma->invoice->details()->delete();
                $proforma->invoice->delete();
            }

            $proforma->details()->delete();
            $proforma->delete();

            $this->logActivity(null, 'Menghapus Proforma Invoice ID: ' . $id);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Proforma Invoice berhasil dihapus.'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus: ' . $e->getMessage()
            ], 500);
        }
    }

    public function updateStatus(Request $request, $id)
    {
        try {
            $request->validate([
                'status' => 'required|in:draft,dikirim,selesai,disetujui,ditolak',
            ]);
            DB::beginTransaction();

            $proforma = ProformaInvoice::with(['details', 'invoice'])->findOrFail($id);
            $proforma->status = $request->status;
            $proforma->updated_by = auth()->id();
            $proforma->save();

            // Regenerate Proforma PDF to storage to reflect updated status
            $this->generateAndSavePdf($proforma);

            // Jika status menjadi selesai/disetujui, buat/sync Invoice resmi jika belum ada
            if (in_array($request->status, ['selesai', 'disetujui'])) {
                $invoice = $proforma->invoice;
                if (!$invoice) {
                    $countMonth = Invoice::whereYear('created_at', date('Y'))
                        ->whereMonth('created_at', date('m'))
                        ->count() + 1;
                    $nomorInvoice = 'INV/' . date('Y') . '/' . date('m') . '/' . str_pad($countMonth, 4, '0', STR_PAD_LEFT);

                    $invoice = Invoice::create([
                        'nomor_invoice' => $nomorInvoice,
                        'nomor_pajak' => null,
                        'proforma_id' => $proforma->id,
                        'status_pembayaran' => 'lunas',
                        'tgl_bayar' => now(),
                        'created_by' => auth()->id(),
                    ]);

                    foreach ($proforma->details as $pDetail) {
                        InvoiceDetail::create([
                            'invoice_id' => $invoice->id,
                            'pelanggan_corporate_service_id' => $pDetail->pelanggan_corporate_service_id,
                            'deskripsi_item' => $pDetail->deskripsi_item,
                            'harga' => $pDetail->harga,
                            'pajak' => $pDetail->pajak,
                            'total' => $pDetail->total,
                        ]);
                    }
                }
                (new InvoiceController)->generateAndSavePdf($invoice);
            }

            DB::commit();

            $this->logActivity($proforma, 'Mengubah status Proforma Invoice ID ' . $id . ' menjadi: ' . $request->status);

            return redirect()->back()->with('success', 'Status Proforma Invoice berhasil diperbarui menjadi ' . ucfirst($request->status));
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal mengubah status: ' . $e->getMessage());
        }
    }

    public function convertToInvoice(Request $request, $id)
    {
        try {
            $request->validate([
                'nomor_pajak' => 'nullable|string|max:100',
            ]);
            DB::beginTransaction();

            $proforma = ProformaInvoice::with(['details', 'invoice'])->findOrFail($id);

            $invoice = $proforma->invoice;

            if (!$invoice) {
                // Generate Invoice Number: INV/YYYY/MM/XXXX
                $countMonth = Invoice::whereYear('created_at', date('Y'))
                    ->whereMonth('created_at', date('m'))
                    ->count() + 1;
                $nomorInvoice = 'INV/' . date('Y') . '/' . date('m') . '/' . str_pad($countMonth, 4, '0', STR_PAD_LEFT);

                $invoice = Invoice::create([
                    'nomor_invoice' => $nomorInvoice,
                    'nomor_pajak' => $request->nomor_pajak,
                    'proforma_id' => $proforma->id,
                    'status_pembayaran' => 'lunas',
                    'tgl_bayar' => now(),
                    'created_by' => auth()->id(),
                ]);

                foreach ($proforma->details as $pDetail) {
                    InvoiceDetail::create([
                        'invoice_id' => $invoice->id,
                        'pelanggan_corporate_service_id' => $pDetail->pelanggan_corporate_service_id,
                        'deskripsi_item' => $pDetail->deskripsi_item,
                        'harga' => $pDetail->harga,
                        'pajak' => $pDetail->pajak,
                        'total' => $pDetail->total,
                    ]);
                }
            } else {
                $invoiceData = ['status_pembayaran' => 'lunas'];
                if (!$invoice->tgl_bayar) $invoiceData['tgl_bayar'] = now();
                if ($request->filled('nomor_pajak')) $invoiceData['nomor_pajak'] = $request->nomor_pajak;
                $invoice->update($invoiceData);
            }

            $proforma->status = 'selesai';
            $proforma->save();

            $this->logActivity($proforma, 'Mengonversi Proforma ' . $proforma->nomor_proforma . ' menjadi Invoice ' . $invoice->nomor_invoice);

            DB::commit();

            return redirect()->route('invoice.show', $invoice->id)
                ->with('success', 'Proforma Invoice berhasil dikonversi ke Invoice resmi (' . $invoice->nomor_invoice . ').');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal mengonversi ke Invoice: ' . $e->getMessage());
        }
    }

    /**
     * Buat Proforma Invoice otomatis dari pelanggan_corporate_services, dipanggil
     * saat Berita Acara Instalasi selesai ditandatangani pelanggan. Logikanya
     * sama dengan getCorporateServices()+store() di form manual, hanya tanpa
     * request HTTP.
     */
    public function createFromPelangganCorporate(PelangganCorporate $pelanggan): ?ProformaInvoice
    {
        $pelanggan->loadMissing(['corporateServices.service', 'rekening']);

        if ($pelanggan->corporateServices->isEmpty()) {
            return null;
        }

        DB::beginTransaction();

        try {
            $pajakMaster = \App\Models\Pajak::first();
            $pajakRate = $pajakMaster ? (float) $pajakMaster->rate : 11;

            $syaratBayar = 14;
            if (!empty($pelanggan->syarat_bayar)) {
                $syaratBayar = (int) $pelanggan->syarat_bayar;
            } else {
                $proposal = \App\Models\ProposalTeknis::where('pelanggan_corporate_id', $pelanggan->id)
                    ->orderByRaw("CASE WHEN status = 'Diterima' THEN 1 ELSE 2 END")
                    ->latest()
                    ->first();

                if ($proposal && $proposal->masa_berlaku) {
                    $syaratBayar = (int) $proposal->masa_berlaku;
                }
            }

            $items = [];
            $subtotal = 0;
            $totalPajak = 0;
            $totalOTC = 0;
            $totalContinue = 0;

            foreach ($pelanggan->corporateServices as $pcs) {
                $serviceName = $pcs->service ? $pcs->service->nama_service : 'Layanan';
                $desc = $serviceName;
                if (!empty($pcs->deskripsi)) {
                    $desc .= ' - ' . $pcs->deskripsi;
                }

                $harga = (float) ($pcs->harga ?? 0);
                $ppnVal = (float) ($pcs->ppn ?? 0);
                $isPajak = $ppnVal > 0;
                $pajak = $isPajak ? $harga * ($pajakRate / 100) : 0;
                $total = $harga + $pajak;

                if ($pcs->pembayaran === 'O') {
                    $totalOTC += $total;
                } else {
                    $totalContinue += $total;
                }

                $subtotal += $harga;
                $totalPajak += $pajak;

                $items[] = [
                    'pelanggan_corporate_service_id' => $pcs->id,
                    'deskripsi_item' => $desc,
                    'harga' => $harga,
                    'pajak' => $pajak,
                    'total' => $total,
                ];
            }

            $tglIssue = now();
            $tempo = $tglIssue->copy()->addDays($syaratBayar);

            $otcStr = 'Rp ' . number_format($totalOTC, 0, ',', '.');
            $contStr = 'Rp ' . number_format($totalContinue, 0, ',', '.');

            $kolomTagihan = "Syarat & Ketentuan Pembayaran Sesuai Master Data Calon Pelanggan Corporate:\n";
            if ($totalOTC > 0) {
                $kolomTagihan .= "- Biaya One Time (OTC / Perangkat & Instalasi): {$otcStr}\n";
            }
            if ($totalContinue > 0) {
                $kolomTagihan .= "- Biaya Berlangganan (Continue): {$contStr} / bulan\n";
            }
            $kolomTagihan .= "- Masa Berlaku Tagihan: {$syaratBayar} Hari\n";
            $kolomTagihan .= "- Harap cantumkan no. proforma invoice pada keterangan transfer. Bukti bayar email ke finance@fibertrust.co.id";

            $kolomPembayaran = null;
            if ($pelanggan->rekening) {
                $rek = $pelanggan->rekening;
                $owner = $rek->atas_nama ?: ($rek->nama_pemilik ?? '');
                $lines = [
                    "Pembayaran dapat ditransfer ke:",
                    "No. Rek: {$rek->nomor_rekening} a.n {$owner}",
                ];
                if (!empty($rek->nomor_va)) {
                    $lines[] = "No. VA: {$rek->nomor_va}";
                }
                $kolomPembayaran = implode("\n", $lines);
            } else {
                $reks = Rekening::where('is_active', true)->get();
                if ($reks->count() > 0) {
                    $lines = ["Pembayaran dapat ditransfer ke:"];
                    foreach ($reks as $rk) {
                        $line = "{$rk->tipe} | No. Rek: {$rk->nomor_rekening} a.n {$rk->atas_nama}";
                        if (!empty($rk->nomor_va)) {
                            $line .= " | No. VA: {$rk->nomor_va}";
                        }
                        $lines[] = $line;
                    }
                    $kolomPembayaran = implode("\n", $lines);
                }
            }

            $grandTotal = $subtotal + $totalPajak;

            $proforma = ProformaInvoice::create([
                'nomor_proforma' => $this->generateNomorProforma(),
                'pelanggan_corporate_id' => $pelanggan->id,
                'kode_corporate' => $pelanggan->kode_pelanggan_corporate,
                'tgl' => $tglIssue->format('Y-m-d'),
                'proforma_tgl' => $tglIssue->format('Y-m-d'),
                'syarat_bayar' => $syaratBayar,
                'tempo' => $tempo->format('Y-m-d'),
                'subtotal' => $subtotal,
                'pajak' => $totalPajak,
                'potongan' => 0,
                'total' => $grandTotal,
                'kolom_pembayaran' => $kolomPembayaran,
                'kolom_tagihan' => $kolomTagihan,
                'status' => 'draft',
                'created_by' => auth()->id(),
            ]);

            foreach ($items as $item) {
                ProformaInvoiceDetail::create([
                    'proforma_id' => $proforma->id,
                    'pelanggan_corporate_service_id' => $item['pelanggan_corporate_service_id'],
                    'deskripsi_item' => $item['deskripsi_item'],
                    'harga' => $item['harga'],
                    'pajak' => $item['pajak'],
                    'total' => $item['total'],
                ]);
            }

            $this->logActivity($proforma, 'Membuat Proforma Invoice otomatis dari Berita Acara Instalasi: ' . $proforma->nomor_proforma);

            DB::commit();

            try {
                $this->generateAndSavePdf($proforma);
            } catch (\Exception $e) {
                Log::warning('Proforma otomatis tersimpan, namun gagal menggenerate PDF: ' . $e->getMessage());
            }

            return $proforma;
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Gagal membuat Proforma Invoice otomatis dari Berita Acara: ' . $e->getMessage());
            $this->logActivity(null, 'Gagal membuat Proforma Invoice otomatis dari Berita Acara: ' . $e->getMessage());

            return null;
        }
    }

    private function generateNomorProforma(): string
    {
        $countMonth = ProformaInvoice::whereYear('tgl', date('Y'))
            ->whereMonth('tgl', date('m'))
            ->count() + 1;

        return 'PRF/' . date('Y') . '/' . date('m') . '/' . str_pad($countMonth, 4, '0', STR_PAD_LEFT);
    }

    public function generateAndSavePdf(ProformaInvoice $proforma)
    {
        $proforma->loadMissing(['pelangganCorporate', 'details']);

        $logoBase64 = '';
        $logoPath = public_path('images/fbt.png');
        if (file_exists($logoPath)) {
            $logoBase64 = 'data:image/png;base64,' . base64_encode(file_get_contents($logoPath));
        }

        $pegawai = null;
        if (auth()->check()) {
            $pegawai = \App\Models\Pegawai::where('user_id', auth()->id())->first();
        }
        if (!$pegawai && $proforma->updated_by) {
            $pegawai = \App\Models\Pegawai::where('user_id', $proforma->updated_by)->first();
        }
        if (!$pegawai && $proforma->created_by) {
            $pegawai = \App\Models\Pegawai::where('user_id', $proforma->created_by)->first();
        }
        if (!$pegawai) {
            $pegawai = \App\Models\Pegawai::where('is_active', true)->first();
        }

        $ttdPegawaiBase64 = '';
        if ($pegawai && $pegawai->ttd) {
            $ttdPath = storage_path('app/public/' . $pegawai->ttd);
            if (!file_exists($ttdPath)) {
                $ttdPath = public_path('storage/' . $pegawai->ttd);
            }
            if (!file_exists($ttdPath)) {
                $ttdPath = public_path($pegawai->ttd);
            }
            if (file_exists($ttdPath)) {
                $mime = pathinfo($ttdPath, PATHINFO_EXTENSION) === 'svg' ? 'image/svg+xml' : 'image/png';
                $ttdPegawaiBase64 = 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($ttdPath));
            }
        }

        $options = new Options();
        $options->set('isRemoteEnabled', true);
        $options->set('isPhpEnabled', true);
        $options->set('defaultFont', 'Helvetica');

        $dompdf = new Dompdf($options);
        $html = view('proforma_invoice.pdf', compact('proforma', 'logoBase64', 'pegawai', 'ttdPegawaiBase64'))->render();

        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        $pelangganId = $proforma->pelanggan_corporate_id ?? '0';
        $safeNomor = str_replace('/', '_', $proforma->nomor_proforma);
        $filename = "Proforma Invoice #{$safeNomor}.pdf";
        $relativePath = "proforma/{$pelangganId}/{$filename}";

        Storage::disk('public')->put($relativePath, $dompdf->output());

        $proforma->update(['file' => $relativePath]);

        return $relativePath;
    }

    public function downloadPdf($id)
    {
        try {
            $proforma = ProformaInvoice::with(['pelangganCorporate', 'details'])->findOrFail($id);

            if (empty($proforma->file) || !Storage::disk('public')->exists($proforma->file)) {
                $this->generateAndSavePdf($proforma);
                $proforma->refresh();
            }

            $fullPath = Storage::disk('public')->path($proforma->file);
            $fileName = basename($proforma->file);

            $this->logActivity($proforma, 'Mengunduh PDF Proforma Invoice: ' . $proforma->nomor_proforma);

            return response()->file($fullPath, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline; filename="' . $fileName . '"',
            ]);
        } catch (\Exception $e) {
            $this->logActivity(null, 'Gagal membuat PDF Proforma Invoice: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal membuat PDF Proforma Invoice: ' . $e->getMessage());
        }
    }
}
