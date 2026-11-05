<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Gudang;
use App\Models\GudangBarang;
use App\Models\PengajuanTransfer;
use App\Models\PengajuanTransferDetail;
use App\Models\TransaksiGudang;
use App\Models\DetailTransaksiGudang;
use App\Services\LayananKodeOtomatis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class PengajuanTransferController extends Controller
{
    /**
     * Display a listing of the transfer requests.
     */
    public function index(Request $request)
    {
        abort_unless(Auth::user()->hasRole('Super Admin') || Auth::user()->hasAnyPermission(['view_gudang', 'view_transaksi_gudang']), 403, 'Akses ditolak.');

        $user = Auth::user();
        $isSuperAdmin = $user->hasRole('Super Admin');
        $wilayahId = $user->wilayah_pelayanan_id;

        $query = PengajuanTransfer::with(['gudangPemohon', 'gudangPenyedia', 'userPemohon', 'details.barang']);

        // Jika bukan Super Admin dan memiliki wilayah pelayanan, filter data pengajuan berdasarkan wilayah pelayanan gudang pemohon/penyedia atau user pemohon
        if (!$isSuperAdmin && $wilayahId) {
            $query->where(function ($q) use ($wilayahId, $user) {
                $q->whereHas('gudangPemohon', function ($g) use ($wilayahId) {
                    $g->where('wilayah_pelayanan_id', $wilayahId);
                })->orWhereHas('gudangPenyedia', function ($g) use ($wilayahId) {
                    $g->where('wilayah_pelayanan_id', $wilayahId);
                })->orWhere('user_pemohon_id', $user->id);
            });
        }

        // Filter search
        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('kode_pengajuan', 'like', "%{$search}%")
                  ->orWhere('keterangan', 'like', "%{$search}%")
                  ->orWhereHas('gudangPemohon', function ($g) use ($search) {
                      $g->where('nama_gudang', 'like', "%{$search}%");
                  })
                  ->orWhereHas('gudangPenyedia', function ($g) use ($search) {
                      $g->where('nama_gudang', 'like', "%{$search}%");
                  })
                  ->orWhereHas('details.barang', function ($b) use ($search) {
                      $b->where('nama_barang', 'like', "%{$search}%")
                        ->orWhere('kode_barang', 'like', "%{$search}%");
                  });
            });
        }

        // Filter status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter gudang pemohon
        if ($request->filled('gudang_pemohon_id')) {
            $query->where('gudang_pemohon_id', $request->gudang_pemohon_id);
        }

        // Filter tanggal
        if ($request->filled('tanggal_mulai')) {
            $query->whereDate('tanggal_pengajuan', '>=', $request->tanggal_mulai);
        }
        if ($request->filled('tanggal_akhir')) {
            $query->whereDate('tanggal_pengajuan', '<=', $request->tanggal_akhir);
        }

        $baseCountQuery = clone $query;
        $totalPengajuan = (clone $baseCountQuery)->count();
        $menungguCount = (clone $baseCountQuery)->whereIn('status', ['MENUNGGU', 'DIALIHKAN'])->count();
        $dikirimCount = (clone $baseCountQuery)->whereIn('status', ['DIKIRIM', 'SELESAI'])->count();
        $eskalasiPoCount = (clone $baseCountQuery)->where('status', 'ESKALASI_PO')->count();

        $transfers = $query->orderByDesc('created_at')->paginate(15)->withQueryString();

        $gudangQuery = Gudang::orderBy('nama_gudang');
        if (!$isSuperAdmin && $wilayahId) {
            $gudangQuery->where('wilayah_pelayanan_id', $wilayahId);
        }
        $gudangList = $gudangQuery->get();

        return view('pengajuan_transfer.index', compact(
            'transfers',
            'totalPengajuan',
            'menungguCount',
            'dikirimCount',
            'eskalasiPoCount',
            'gudangList'
        ));
    }

    /**
     * Show form to create a new transfer request.
     */
    public function create()
    {
        abort_unless(Auth::user()->hasRole('Super Admin') || Auth::user()->hasAnyPermission(['kelola_transaksi_gudang', 'kelola_gudang']), 403, 'Akses ditolak.');

        $user = Auth::user();
        $isSuperAdmin = $user->hasRole('Super Admin');
        $wilayahId = $user->wilayah_pelayanan_id;

        $gudangQuery = Gudang::orderBy('nama_gudang');
        // Jika user bukan Super Admin dan terikat wilayah pelayanan, batasi opsi gudang pemohon ke gudang di wilayah pelayanannya
        if (!$isSuperAdmin && $wilayahId) {
            $gudangQuery->where('wilayah_pelayanan_id', $wilayahId);
        }
        $gudangList = $gudangQuery->get();

        // Cari default gudang pemohon sesuai wilayah pelayanan user
        $defaultGudangPemohonId = null;
        if ($wilayahId) {
            $gudangWilayah = Gudang::where('wilayah_pelayanan_id', $wilayahId)->first();
            $defaultGudangPemohonId = $gudangWilayah?->id;
        }

        $gudangUtama = Gudang::getGudangUtama();
        $barangList = Barang::orderBy('nama_barang')->get();
        $nextKode = LayananKodeOtomatis::buatKodePengajuanTransfer();

        return view('pengajuan_transfer.create', compact('gudangList', 'gudangUtama', 'barangList', 'nextKode', 'defaultGudangPemohonId'));
    }

    /**
     * Store a newly created transfer request in storage.
     */
    public function store(Request $request)
    {
        abort_unless(Auth::user()->hasRole('Super Admin') || Auth::user()->hasAnyPermission(['kelola_transaksi_gudang', 'kelola_gudang']), 403, 'Akses ditolak.');

        $validated = $request->validate([
            'gudang_pemohon_id' => 'required|exists:gudangs,id',
            'tanggal_pengajuan' => 'required|date',
            'keterangan' => 'nullable|string',
            'barang_id' => 'required|array|min:1',
            'barang_id.*' => 'required|exists:barang,id',
            'jumlah' => 'required|array|min:1',
            'jumlah.*' => 'required|integer|min:1',
            'catatan_item' => 'nullable|array',
        ]);

        $gudangUtama = Gudang::getGudangUtama();

        if ((int)$request->gudang_pemohon_id === (int)($gudangUtama?->id)) {
            // Jika yang mengajukan adalah Gudang Utama itu sendiri, boleh ditujukan ke gudang lain jika dipilih
            $gudangPenyediaId = $request->gudang_penyedia_id ?? Gudang::where('id', '!=', $request->gudang_pemohon_id)->first()?->id;
        } else {
            $gudangPenyediaId = $gudangUtama?->id;
        }

        try {
            DB::beginTransaction();

            $kodePengajuan = LayananKodeOtomatis::buatKodePengajuanTransfer();

            $pengajuan = PengajuanTransfer::create([
                'kode_pengajuan' => $kodePengajuan,
                'tanggal_pengajuan' => $request->tanggal_pengajuan,
                'gudang_pemohon_id' => $request->gudang_pemohon_id,
                'gudang_penyedia_id' => $gudangPenyediaId,
                'status' => 'MENUNGGU',
                'keterangan' => $request->keterangan,
                'user_pemohon_id' => Auth::id(),
            ]);

            // Gabungkan barang jika ada yang duplikat
            $mergedItems = [];
            foreach ($request->barang_id as $idx => $bId) {
                $qty = (int) $request->jumlah[$idx];
                $catatan = $request->catatan_item[$idx] ?? null;

                if (!isset($mergedItems[$bId])) {
                    $mergedItems[$bId] = [
                        'qty' => 0,
                        'catatan' => $catatan,
                    ];
                }
                $mergedItems[$bId]['qty'] += $qty;
                if ($catatan) {
                    $mergedItems[$bId]['catatan'] = $catatan;
                }
            }

            foreach ($mergedItems as $bId => $itemData) {
                PengajuanTransferDetail::create([
                    'pengajuan_transfer_id' => $pengajuan->id,
                    'barang_id' => $bId,
                    'qty_diminta' => $itemData['qty'],
                    'qty_disetujui' => 0,
                    'catatan' => $itemData['catatan'],
                ]);
            }

            DB::commit();

            return redirect()->route('pengajuan_transfer.show', $pengajuan->id)
                ->with('success', 'Surat Pengajuan Permintaan Transfer Antar-Gudang berhasil dibuat dengan nomor ' . $kodePengajuan . '. Sistem sedang mengecek ketersediaan stok di Gudang Utama.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal membuat pengajuan: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Display the specified transfer request and stock fulfillment analysis.
     */
    public function show($id)
    {
        abort_unless(Auth::user()->hasRole('Super Admin') || Auth::user()->hasAnyPermission(['view_gudang', 'view_transaksi_gudang']), 403, 'Akses ditolak.');

        $pengajuan = PengajuanTransfer::with([
            'gudangPemohon',
            'gudangPenyedia',
            'userPemohon',
            'userApprover',
            'transaksiGudang',
            'purchaseOrder',
            'details.barang'
        ])->findOrFail($id);

        $analisis = $pengajuan->analisisKetersediaanMultiGudang();
        $canApprove = $pengajuan->canUserApprove(Auth::user());

        return view('pengajuan_transfer.show', compact('pengajuan', 'analisis', 'canApprove'));
    }

    /**
     * Alihkan permintaan ke gudang cabang lain jika gudang utama tidak memiliki stok.
     */
    public function alihkanGudang(Request $request, $id)
    {
        abort_unless(Auth::user()->hasRole('Super Admin') || Auth::user()->hasAnyPermission(['kelola_transaksi_gudang', 'kelola_gudang']), 403, 'Akses ditolak.');

        $pengajuan = PengajuanTransfer::with(['gudangPemohon', 'gudangPenyedia'])->findOrFail($id);

        // Validasi otoritas: pemohon tidak boleh mengalihkan sendiri tanpa hak approval
        if (!$pengajuan->canUserApprove(Auth::user())) {
            return redirect()->back()->with('error', 'Akses ditolak. Anda adalah pihak pemohon dan tidak memiliki wewenang untuk menyetujui atau mengalihkan pengajuan ini.');
        }

        $request->validate([
            'gudang_baru_id' => 'required|exists:gudangs,id',
            'alasan_pengalihan' => 'nullable|string',
        ]);

        if (in_array($pengajuan->status, ['DIKIRIM', 'SELESAI', 'DITOLAK'])) {
            return redirect()->back()->with('error', 'Status pengajuan ini tidak dapat diubah lagi.');
        }

        if ((int)$request->gudang_baru_id === (int)$pengajuan->gudang_pemohon_id) {
            return redirect()->back()->with('error', 'Gudang penyedia tidak boleh sama dengan gudang pemohon.');
        }

        $gudangBaru = Gudang::findOrFail($request->gudang_baru_id);

        $catatanTambahan = $request->alasan_pengalihan 
            ? "\n[Dialihkan ke {$gudangBaru->nama_gudang}]: " . $request->alasan_pengalihan 
            : "\n[Dialihkan ke {$gudangBaru->nama_gudang}] karena Gudang Utama tidak mencukupi.";

        $pengajuan->update([
            'gudang_penyedia_id' => $gudangBaru->id,
            'status' => 'DIALIHKAN',
            'keterangan' => ($pengajuan->keterangan ?? '') . $catatanTambahan,
        ]);

        return redirect()->route('pengajuan_transfer.show', $pengajuan->id)
            ->with('success', 'Permintaan transfer berhasil dialihkan ke ' . $gudangBaru->nama_gudang . '. Silakan verifikasi dan lakukan persetujuan pengiriman.');
    }

    /**
     * Setujui dan kirim barang dari gudang penyedia ke gudang pemohon (Mutasi PINDAH).
     */
    public function approveAndSend(Request $request, $id)
    {
        abort_unless(Auth::user()->hasRole('Super Admin') || Auth::user()->hasAnyPermission(['kelola_transaksi_gudang', 'kelola_gudang']), 403, 'Akses ditolak.');

        $pengajuan = PengajuanTransfer::with(['details.barang', 'gudangPemohon', 'gudangPenyedia'])->findOrFail($id);

        // Validasi otoritas: pemohon tidak boleh meng-ACC sendiri
        if (!$pengajuan->canUserApprove(Auth::user())) {
            return redirect()->back()->with('error', 'Akses ditolak. Anda adalah pihak pemohon dan tidak memiliki wewenang untuk menyetujui (ACC) pengajuan ini.');
        }

        if (in_array($pengajuan->status, ['DIKIRIM', 'SELESAI', 'DITOLAK'])) {
            return redirect()->back()->with('error', 'Status pengajuan ini sudah ' . $pengajuan->status . ' dan tidak dapat diproses lagi.');
        }

        $gudangPenyediaId = $pengajuan->gudang_penyedia_id;
        $gudangPemohonId = $pengajuan->gudang_pemohon_id;

        if (!$gudangPenyediaId || !$gudangPemohonId) {
            return redirect()->back()->with('error', 'Gudang penyedia atau gudang pemohon tidak valid.');
        }

        try {
            DB::beginTransaction();

            $kodeWT = LayananKodeOtomatis::buatKodeWT();

            // 1. Validasi stok di gudang penyedia
            foreach ($pengajuan->details as $detail) {
                $stokPenyedia = (int) DB::table('gudang_barang')
                    ->where('gudang_id', $gudangPenyediaId)
                    ->where('barang_id', $detail->barang_id)
                    ->value('stok');

                if ($stokPenyedia < $detail->qty_diminta) {
                    $namaBarang = $detail->barang->nama_barang ?? ('Barang #' . $detail->barang_id);
                    $namaGudang = $pengajuan->gudangPenyedia->nama_gudang ?? 'Gudang Penyedia';
                    throw new \Exception("Stok {$namaBarang} di {$namaGudang} tidak mencukupi (Tersedia: {$stokPenyedia}, Diminta: {$detail->qty_diminta}).");
                }
            }

            // 2. Buat Transaksi Gudang jenis PINDAH
            $trxPindah = TransaksiGudang::create([
                'kode_transaksi' => $kodeWT,
                'kode_referensi' => $pengajuan->kode_pengajuan,
                'gudang_id' => $gudangPenyediaId,
                'gudang_tujuan_id' => $gudangPemohonId,
                'tanggal_transaksi' => now(),
                'jenis_transaksi' => 'PINDAH',
                'keterangan' => 'Transfer Antar-Gudang berdasarkan Surat Pengajuan ' . $pengajuan->kode_pengajuan . ($pengajuan->keterangan ? ' - ' . $pengajuan->keterangan : ''),
                'status_transaksi' => 'SELESAI',
                'user_id' => Auth::id(),
                'user_penerima_id' => $pengajuan->user_pemohon_id ?? Auth::id(),
            ]);

            // 3. Mutasi stok per barang
            foreach ($pengajuan->details as $detail) {
                $bId = $detail->barang_id;
                $qty = $detail->qty_diminta;

                // Catat Detail Transaksi
                DetailTransaksiGudang::create([
                    'transaksi_gudang_id' => $trxPindah->id,
                    'barang_id' => $bId,
                    'jumlah' => $qty,
                    'keterangan_item' => 'Transfer via Surat ' . $pengajuan->kode_pengajuan,
                ]);

                // Kurangi stok di gudang penyedia
                $gbPenyedia = GudangBarang::firstOrCreate(
                    ['gudang_id' => $gudangPenyediaId, 'barang_id' => $bId],
                    ['stok_awal' => 0, 'stok' => 0, 'stok_minimum' => 5, 'harga_beli' => 0]
                );
                $oldStokPenyedia = $gbPenyedia->stok;
                $gbPenyedia->decrement('stok', $qty);

                // Tambahkan stok di gudang pemohon
                $gbPemohon = GudangBarang::firstOrCreate(
                    ['gudang_id' => $gudangPemohonId, 'barang_id' => $bId],
                    ['stok_awal' => 0, 'stok' => 0, 'stok_minimum' => 5, 'harga_beli' => $gbPenyedia->harga_beli]
                );
                $oldStokPemohon = $gbPemohon->stok;
                $gbPemohon->increment('stok', $qty);

                // Update detail pengajuan
                $detail->update(['qty_disetujui' => $qty]);

                // Sync total stok barang master
                $barang = Barang::find($bId);
                if ($barang) {
                    $totalStok = GudangBarang::where('barang_id', $bId)->sum('stok');
                    $barang->update(['stok' => $totalStok]);

                    // Jika barang bertipe 'aset', mutasikan aset fisik sejumlah qty dari Gudang Penyedia ke Gudang Pemohon
                    if ($barang->tipe_item === 'aset') {
                        $wilayahPemohonId = $pengajuan->gudangPemohon?->wilayah_pelayanan_id;

                        // Cari aset yang tersedia di gudang penyedia
                        $assetsToMove = \App\Models\Aset::where('barang_id', $bId)
                            ->where('gudang_id', $gudangPenyediaId)
                            ->where('status', 'tersedia')
                            ->orderBy('id', 'asc')
                            ->limit($qty)
                            ->get();

                        foreach ($assetsToMove as $astItem) {
                            $astItem->update([
                                'gudang_id' => $gudangPemohonId,
                                'wilayah_pelayanan_id' => $wilayahPemohonId ?? $astItem->wilayah_pelayanan_id,
                                'catatan' => trim(($astItem->catatan ?? '') . ' | Mutasi Transfer ' . $kodeWT . ' (' . $pengajuan->kode_pengajuan . ')'),
                            ]);

                            \App\Models\RiwayatAset::create([
                                'aset_id' => $astItem->id,
                                'aksi' => 'ditarik',
                                'keterangan' => 'Mutasi transfer antar-gudang dari ' . ($pengajuan->gudangPenyedia->nama_gudang ?? 'Gudang Penyedia') . ' ke ' . ($pengajuan->gudangPemohon->nama_gudang ?? 'Gudang Pemohon') . ' via Transaksi ' . $kodeWT,
                                'user_id' => Auth::id(),
                            ]);
                        }
                    }
                }
            }

            // 4. Update status Pengajuan Transfer
            $pengajuan->update([
                'status' => 'DIKIRIM',
                'user_approver_id' => Auth::id(),
                'transaksi_gudang_id' => $trxPindah->id,
            ]);

            DB::commit();

            return redirect()->route('pengajuan_transfer.show', $pengajuan->id)
                ->with('success', 'Barang berhasil disetujui dan dikirim! Mutasi perpindahan stok (' . $kodeWT . ') telah tercatat otomatis.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal memproses pengiriman: ' . $e->getMessage());
        }
    }

    /**
     * Eskalasi pengajuan ke Purchase Order jika semua gudang tidak punya stok.
     */
    public function eskalasiPo($id)
    {
        abort_unless(Auth::user()->hasRole('Super Admin') || Auth::user()->hasAnyPermission(['buat_po', 'kelola_transaksi_gudang']), 403, 'Akses ditolak.');

        $pengajuan = PengajuanTransfer::with('details.barang')->findOrFail($id);

        if ($pengajuan->status === 'DIKIRIM' || $pengajuan->status === 'SELESAI') {
            return redirect()->back()->with('error', 'Permintaan ini sudah selesai dikirim dan tidak dapat dieskalasi ke PO.');
        }

        $pengajuan->update(['status' => 'ESKALASI_PO']);

        $poItems = [];
        foreach ($pengajuan->details as $d) {
            $poItems[] = [
                'barang_id' => $d->barang_id,
                'qty' => $d->qty_diminta,
            ];
        }

        $poParam = json_encode($poItems);
        $redirectUrl = route('purchase_order.create') . '?' . http_build_query([
            'req_id' => $pengajuan->id,
            'po_items' => $poParam,
            'gudang_id' => $pengajuan->gudang_pemohon_id,
            'catatan' => 'Pengadaan eksternal untuk Surat Pengajuan Transfer: ' . $pengajuan->kode_pengajuan,
        ]);

        return redirect($redirectUrl)->with('success', 'Permintaan berhasil dieskalasi ke Purchase Order (PO). Form PO telah otomatis terisi.');
    }

    /**
     * Tolak pengajuan transfer.
     */
    public function reject(Request $request, $id)
    {
        abort_unless(Auth::user()->hasRole('Super Admin') || Auth::user()->hasAnyPermission(['kelola_transaksi_gudang', 'kelola_gudang']), 403, 'Akses ditolak.');

        $pengajuan = PengajuanTransfer::with(['gudangPemohon', 'gudangPenyedia'])->findOrFail($id);

        // Validasi otoritas: hanya yang berwenang approve/manager/super admin yang boleh menolak
        if (!$pengajuan->canUserApprove(Auth::user())) {
            return redirect()->back()->with('error', 'Akses ditolak. Anda tidak memiliki wewenang untuk menolak surat pengajuan ini.');
        }

        if (in_array($pengajuan->status, ['DIKIRIM', 'SELESAI'])) {
            return redirect()->back()->with('error', 'Hanya pengajuan yang belum dikirim yang dapat ditolak.');
        }

        $pengajuan->update([
            'status' => 'DITOLAK',
            'user_approver_id' => Auth::id(),
            'keterangan' => ($pengajuan->keterangan ?? '') . ($request->alasan ? "\n[Ditolak]: " . $request->alasan : "\n[Ditolak oleh admin]"),
        ]);

        return redirect()->route('pengajuan_transfer.show', $pengajuan->id)->with('success', 'Surat pengajuan transfer telah ditolak.');
    }

    /**
     * Cetak dokumen fisik / Surat Pengajuan Resmi dalam format PDF.
     */
    public function cetak(Request $request, $id)
    {
        abort_unless(Auth::user()->hasRole('Super Admin') || Auth::user()->hasAnyPermission(['view_gudang', 'view_transaksi_gudang']), 403, 'Akses ditolak.');

        $pengajuan = PengajuanTransfer::with([
            'gudangPemohon',
            'gudangPenyedia',
            'userPemohon',
            'userApprover',
            'details.barang',
            'transaksiGudang'
        ])->findOrFail($id);

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('reports.pengajuan_transfer_pdf', compact('pengajuan'))
            ->setPaper('a4', 'portrait');

        $fileName = 'Surat_Pengajuan_Transfer_' . str_replace('/', '_', $pengajuan->kode_pengajuan) . '.pdf';

        // Simpan salinan ke storage (opsional)
        try {
            $folderPath = storage_path('app/public/transfer_pdf');
            if (!file_exists($folderPath)) {
                mkdir($folderPath, 0777, true);
            }
            file_put_contents($folderPath . '/' . $fileName, $pdf->output());
        } catch (\Exception $e) {
            // Ignore error jika folder tidak writable
        }

        if ($request->query('action') === 'download' || $request->has('download')) {
            return $pdf->download($fileName);
        }

        return $pdf->stream($fileName);
    }
}

