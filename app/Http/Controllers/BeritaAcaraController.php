<?php

namespace App\Http\Controllers;

use App\Models\BeritaAcaraInstalasi;
use App\Models\Pegawai;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;
use Yajra\DataTables\Facades\DataTables;

class BeritaAcaraController extends Controller
{
    public function index()
    {
        $statistics = $this->getStatistics();
        return view('berita_acara.index', compact('statistics'));
    }

    private function getStatistics()
    {
        $total = BeritaAcaraInstalasi::count();
        $draft = BeritaAcaraInstalasi::where('status', 'draft')->count();
        $menungguTtdTeknisi = BeritaAcaraInstalasi::where('status', 'menunggu_ttd_teknisi')->count();
        $menungguTtdPelanggan = BeritaAcaraInstalasi::where('status', 'menunggu_ttd_pelanggan')->count();
        $selesai = BeritaAcaraInstalasi::whereIn('status', ['signed', 'selesai'])->count();

        return [
            'total' => $total,
            'draft' => $draft,
            'menunggu_ttd_teknisi' => $menungguTtdTeknisi,
            'menunggu_ttd_pelanggan' => $menungguTtdPelanggan,
            'selesai' => $selesai,
        ];
    }

    public function getData(Request $request)
    {
        $status = $request->get('status');

        $query = BeritaAcaraInstalasi::with([
            'workOrder.pelanggan',
            'workOrder.teknisi',
        ])->orderBy('created_at', 'desc');

        if ($status && $status !== 'all') {
            if ($status === 'selesai') {
                $query->whereIn('status', ['signed', 'selesai']);
            } else {
                $query->where('status', $status);
            }
        }

        return DataTables::of($query)
            ->addColumn('nomor_wo', fn($ba) => $ba->workOrder->nomor_wo ?? '-')
            ->addColumn('pelanggan', fn($ba) => $ba->workOrder->pelanggan->nama_corporate ?? '-')
            ->addColumn('teknisi', fn($ba) => $ba->workOrder->teknisi->nama ?? '-')
            ->addColumn('tanggal', fn($ba) => $ba->generated_at ? $ba->generated_at->format('d/m/Y') : ($ba->created_at ? $ba->created_at->format('d/m/Y') : '-'))
            ->addColumn('status_badge', function ($ba) {
                $map = [
                    'draft'                     => ['label' => 'Draft',                        'class' => 'bg-gray-100 text-gray-800 dark:bg-gray-800 dark:text-gray-300'],
                    'menunggu_ttd_teknisi'       => ['label' => 'Menunggu TTD Teknisi',         'class' => 'bg-orange-100 text-orange-800 dark:bg-orange-900 dark:text-orange-300'],
                    'menunggu_ttd_pelanggan'     => ['label' => 'Menunggu TTD Pelanggan',       'class' => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-300'],
                    'signed'                    => ['label' => 'Signed',                       'class' => 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300'],
                    'selesai'                   => ['label' => 'Selesai',                      'class' => 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300'],
                ];
                $s = $map[$ba->status] ?? ['label' => ucfirst($ba->status), 'class' => 'bg-gray-100 text-gray-800'];
                return '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold ' . $s['class'] . '">' . $s['label'] . '</span>';
            })
            ->addColumn('action', function ($ba) {
                $showUrl = route('berita_acara.show', $ba->id);
                $btn = '<div class="flex items-center justify-center gap-2">';
                $btn .= '<a href="' . $showUrl . '" class="text-white bg-cyan-500 hover:bg-cyan-600 font-medium rounded-lg text-sm p-2 inline-flex items-center transition-colors" title="Detail & Tanda Tangan">';
                $btn .= '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>';
                $btn .= '</a>';
                $btn .= '</div>';
                return $btn;
            })
            ->rawColumns(['status_badge', 'action'])
            ->make(true);
    }

    public function show($id)
    {
        $ba = BeritaAcaraInstalasi::with([
            'workOrder.pelanggan',
            'workOrder.teknisi',
            'workOrder.lampirans',
            'workOrder.workOrderProposal',
        ])->findOrFail($id);

        // Auto-fill Teknisi signature from Master Data if missing
        if (in_array($ba->status, ['draft', 'menunggu_ttd_teknisi']) && !$ba->ttd_teknisi && $ba->workOrder->teknisi && $ba->workOrder->teknisi->ttd) {
            $ba->update([
                'ttd_teknisi' => $ba->workOrder->teknisi->ttd,
                'ttd_teknisi_at' => now(),
                'status' => 'menunggu_ttd_pelanggan'
            ]);
            $this->generatePdfBa($ba->fresh());
            return redirect()->route('berita_acara.show', $id);
        }

        $wo = $ba->workOrder;

        // Check if signed (locked)
        $isLocked = in_array($ba->status, ['signed', 'selesai']);

        // Who can sign what
        $canSignTeknisi   = !$isLocked
            && in_array($ba->status, ['draft', 'menunggu_ttd_teknisi'])
            && !$ba->ttd_teknisi
            && auth()->user()->hasAnyRole(['Teknisi', 'Super Admin', 'Admin', 'Admin HO']);

        $canSignPelanggan = !$isLocked
            && $ba->ttd_teknisi
            && !$ba->ttd_pelanggan
            && auth()->user()->hasAnyRole(['Admin', 'Admin HO', 'Super Admin', 'Kepala Cabang', 'Marketing']);

        return view('berita_acara.show', compact('ba', 'wo', 'isLocked', 'canSignTeknisi', 'canSignPelanggan'));
    }

    public function signTeknisi(Request $request, $id)
    {
        if (!auth()->user()->hasAnyRole(['Teknisi', 'Super Admin', 'Admin', 'Admin HO'])) {
            return response()->json(['success' => false, 'message' => 'Hanya Teknisi yang dapat menandatangani bagian ini.'], 403);
        }

        $request->validate([
            'signature' => 'required|string',
        ]);

        try {
            DB::beginTransaction();

            $ba = BeritaAcaraInstalasi::with('workOrder')->findOrFail($id);

            if ($ba->ttd_teknisi) {
                return response()->json(['success' => false, 'message' => 'Teknisi sudah menandatangani.'], 400);
            }

            // Save signature as image
            $signatureData = $request->input('signature');
            $signaturePath = $this->saveSignatureImage($signatureData, 'ba_ttd_teknisi');

            $ba->update([
                'ttd_teknisi'      => $signaturePath,
                'ttd_teknisi_type' => 'pad',
                'ttd_teknisi_at'   => now(),
                'status'           => 'menunggu_ttd_pelanggan',
            ]);

            // Regenerate PDF with teknisi signature
            $pdfPath = $this->generatePdfBa($ba->fresh());
            $ba->update(['pdf_path' => $pdfPath, 'generated_at' => now()]);

            activity()
                ->performedOn($ba)
                ->causedBy(auth()->user())
                ->log('Teknisi menandatangani Berita Acara: ' . $ba->nomor_ba);

            DB::commit();

            return response()->json(['success' => true, 'message' => 'Tanda tangan Teknisi berhasil disimpan.']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Terjadi kesalahan: ' . $e->getMessage()], 500);
        }
    }

    public function signPelanggan(Request $request, $id)
    {
        if (!auth()->user()->hasAnyRole(['Admin', 'Admin HO', 'Super Admin', 'Kepala Cabang', 'Marketing'])) {
            return response()->json(['success' => false, 'message' => 'Anda tidak memiliki akses untuk menandatangani bagian Pelanggan.'], 403);
        }

        $request->validate([
            'signature' => 'required|string',
        ]);

        try {
            DB::beginTransaction();

            $ba = BeritaAcaraInstalasi::with('workOrder.pelanggan')->findOrFail($id);

            if (!$ba->ttd_teknisi) {
                return response()->json(['success' => false, 'message' => 'Teknisi harus menandatangani terlebih dahulu.'], 400);
            }

            if ($ba->ttd_pelanggan) {
                return response()->json(['success' => false, 'message' => 'Pelanggan sudah menandatangani.'], 400);
            }

            // Save signature as image
            $signatureData = $request->input('signature');
            $signaturePath = $this->saveSignatureImage($signatureData, 'ba_ttd_pelanggan');

            $ba->update([
                'ttd_pelanggan'      => $signaturePath,
                'ttd_pelanggan_type' => 'pad',
                'ttd_pelanggan_at'   => now(),
                'status'             => 'signed',
            ]);

            // Activate pelanggan (Aktif Produksi)
            $ba->workOrder->pelanggan->update([
                'status_pelanggan' => 'aktif',
                'status_internet'  => 'aktif',
            ]);

            // Regenerate final PDF with both signatures
            $pdfPath = $this->generatePdfBa($ba->fresh());
            $ba->update(['pdf_path' => $pdfPath, 'generated_at' => now()]);

            activity()
                ->performedOn($ba)
                ->causedBy(auth()->user())
                ->log('BAA ditandatangani oleh Pelanggan: ' . $ba->nomor_ba . '. Pelanggan diaktifkan.');

            DB::commit();

            // Proforma Invoice dibuat otomatis dari pelanggan_corporate_services
            // begitu BAA selesai (di luar transaksi BAA, supaya kegagalannya
            // tidak membatalkan tanda tangan yang sudah berhasil disimpan).
            $proforma = app(ProformaInvoiceController::class)->createFromPelangganCorporate($ba->workOrder->pelanggan);

            $message = 'Tanda tangan Pelanggan berhasil! BAA telah Signed dan Pelanggan diaktifkan.';
            if ($proforma) {
                $message .= ' Proforma Invoice ' . $proforma->nomor_proforma . ' otomatis dibuat.';
            }

            return response()->json(['success' => true, 'message' => $message]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Terjadi kesalahan: ' . $e->getMessage()], 500);
        }
    }

    public function downloadPdf($id)
    {
        try {
            $ba = BeritaAcaraInstalasi::with('workOrder.pelanggan', 'workOrder.lampirans', 'workOrder.teknisi')->findOrFail($id);

            if (!$ba->pdf_path || !Storage::disk('public')->exists($ba->pdf_path)) {
                $pdfPath = $this->generatePdfBa($ba);
                $ba->update(['pdf_path' => $pdfPath, 'generated_at' => now()]);
            }

            $safeFilename = 'BAA_' . str_replace(['/', '\\'], '_', $ba->nomor_ba) . '.pdf';
            return Storage::disk('public')->download($ba->pdf_path, $safeFilename);
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function viewPdf($id)
    {
        try {
            $ba = BeritaAcaraInstalasi::with('workOrder.pelanggan', 'workOrder.lampirans', 'workOrder.teknisi')->findOrFail($id);

            if (!$ba->pdf_path || !Storage::disk('public')->exists($ba->pdf_path)) {
                $pdfPath = $this->generatePdfBa($ba);
                $ba->update(['pdf_path' => $pdfPath, 'generated_at' => now()]);
            }

            $safeFilename = 'BAA_' . str_replace(['/', '\\'], '_', $ba->nomor_ba) . '.pdf';
            return response()->file(storage_path('app/public/' . $ba->pdf_path), [
                'Content-Type'        => 'application/pdf',
                'Content-Disposition' => 'inline; filename="' . $safeFilename . '"',
            ]);
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    private function generatePdfBa(BeritaAcaraInstalasi $ba): string
    {
        $wo = $ba->workOrder->load(['pelanggan', 'lampirans', 'teknisi']);

        $pdf = Pdf::loadView('wo_instalasi.pdf', compact('ba', 'wo'));
        $pdf->setPaper('A4', 'portrait');

        $safeNomor = str_replace(['/', '\\'], '_', $ba->nomor_ba);
        $fileName  = 'ba_instalasi/' . $safeNomor . '_' . time() . '.pdf';
        $filePath  = 'wo_instalasi/' . $fileName;

        Storage::disk('public')->put($filePath, $pdf->output());

        return $filePath;
    }

    private function saveSignatureImage(string $base64Data, string $prefix): string
    {
        // Strip base64 header
        $imageData = preg_replace('/^data:image\/\w+;base64,/', '', $base64Data);
        $imageData = base64_decode($imageData);

        $fileName = $prefix . '_' . time() . '_' . uniqid() . '.png';
        $path = 'signatures/' . $fileName;

        Storage::disk('public')->put($path, $imageData);

        return $path;
    }
}
