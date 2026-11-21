<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\InvoiceDetail;
use Carbon\Carbon;
use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class InvoiceController extends Controller
{
    private function logActivity($subject, string $description, array $properties = []): void
    {
        if (function_exists('activity')) {
            $activity = activity('invoice')->causedBy(auth()->user());
            if ($subject) {
                $activity->performedOn($subject);
            }
            if (!empty($properties)) {
                $activity->withProperties($properties);
            }
            $activity->log($description);
        }
    }

    private function syncMissingInvoices(): void
    {
        try {
            // Hapus invoice jika proforma asalnya belum berstatus selesai/disetujui/dikonversi
            $unfinishedInvoices = Invoice::whereHas('proformaInvoice', function ($q) {
                $q->whereNotIn('status', ['selesai', 'disetujui', 'dikonversi']);
            })->get();

            foreach ($unfinishedInvoices as $inv) {
                if ($inv->file_invoice && Storage::disk('public')->exists($inv->file_invoice)) {
                    Storage::disk('public')->delete($inv->file_invoice);
                }
                if ($inv->file_receipt && Storage::disk('public')->exists($inv->file_receipt)) {
                    Storage::disk('public')->delete($inv->file_receipt);
                }
                $inv->details()->delete();
                $inv->delete();
            }

            // Hanya proforma invoice yang berstatus selesai/disetujui/dikonversi yang otomatis dibuatkan invoice resmi
            $proformasWithoutInvoice = \App\Models\ProformaInvoice::with('details')
                ->whereIn('status', ['selesai', 'disetujui', 'dikonversi'])
                ->doesntHave('invoice')
                ->get();

            foreach ($proformasWithoutInvoice as $proforma) {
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
                    'created_by' => $proforma->created_by ?? auth()->id(),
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

                $this->generateAndSavePdf($invoice);
            }
        } catch (\Exception $e) {
            \Log::warning('Gagal sync missing invoices: ' . $e->getMessage());
        }
    }

    public function index()
    {
        try {
            $this->syncMissingInvoices();

            $totalInvoice = Invoice::count();
            $belumBayar = Invoice::where('status_pembayaran', 'belum_bayar')->count();
            $menungguKonfirmasi = Invoice::where('status_pembayaran', 'menunggu_konfirmasi')->count();
            $lunas = Invoice::where('status_pembayaran', 'lunas')->count();

            $this->logActivity(null, 'Membuka halaman daftar invoice');

            return view('invoice.index', compact(
                'totalInvoice',
                'belumBayar',
                'menungguKonfirmasi',
                'lunas'
            ));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function getData(Request $request)
    {
        try {
            if ($request->ajax()) {
                $this->syncMissingInvoices();
                $query = Invoice::with(['proformaInvoice.pelangganCorporate', 'details'])->select('invoices.*');

                if ($request->filled('status')) {
                    $query->where('invoices.status_pembayaran', $request->status);
                }

                return \Yajra\DataTables\Facades\DataTables::of($query)
                    ->addIndexColumn()
                    ->addColumn('nomor_invoice', function ($row) {
                        return '<span class="inline-flex items-center px-3 py-1 rounded-lg text-xs font-bold bg-primary-100 text-primary-800 dark:bg-primary-800 dark:text-primary-200 border border-primary-200 dark:border-primary-700">' . e($row->nomor_invoice) . '</span>';
                    })
                    ->addColumn('nomor_pajak', function ($row) {
                        return $row->nomor_pajak ? '<span class="text-xs font-mono bg-gray-100 dark:bg-primary-800/60 px-2 py-0.5 rounded text-gray-700 dark:text-gray-300 border border-gray-200 dark:border-primary-700">' . e($row->nomor_pajak) . '</span>' : '<span class="text-xs text-gray-400 font-italic">-</span>';
                    })
                    ->addColumn('nomor_proforma', function ($row) {
                        return $row->proformaInvoice ? e($row->proformaInvoice->nomor_proforma) : '-';
                    })
                    ->addColumn('pelanggan', function ($row) {
                        $nama = ($row->proformaInvoice && $row->proformaInvoice->pelangganCorporate) 
                            ? $row->proformaInvoice->pelangganCorporate->nama_corporate 
                            : '-';
                        return '<span class="font-bold text-primary-900 dark:text-white">' . e($nama) . '</span>';
                    })
                    ->addColumn('total', function ($row) {
                        $totalVal = $row->proformaInvoice ? $row->proformaInvoice->total : 0;
                        return '<span class="font-black text-accent">Rp ' . number_format($totalVal, 0, ',', '.') . '</span>';
                    })
                    ->addColumn('tempo', function ($row) {
                        return ($row->proformaInvoice && $row->proformaInvoice->tempo) 
                            ? Carbon::parse($row->proformaInvoice->tempo)->format('d M Y') 
                            : '-';
                    })
                    ->addColumn('status_pembayaran', function ($row) {
                        $badgeMap = [
                            'belum_bayar' => '<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl text-xs font-bold bg-rose-50 text-rose-700 dark:bg-rose-900/30 dark:text-rose-400 border border-rose-200 dark:border-rose-800"><span class="w-2 h-2 rounded-full bg-rose-500 animate-pulse"></span> Belum Bayar</span>',
                            'menunggu_konfirmasi' => '<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl text-xs font-bold bg-amber-50 text-amber-800 dark:bg-amber-900/40 dark:text-amber-300 border border-amber-300 dark:border-amber-700"><span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span> Menunggu Konfirmasi</span>',
                            'lunas' => '<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl text-xs font-bold bg-emerald-50 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-800"><span class="w-2 h-2 rounded-full bg-emerald-500"></span> Sudah Bayar</span>',
                            'dibatalkan' => '<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl text-xs font-bold bg-gray-50 text-gray-700 dark:bg-gray-800 dark:text-gray-300 border border-gray-200 dark:border-gray-700"><span class="w-2 h-2 rounded-full bg-gray-400"></span> Dibatalkan</span>',
                        ];
                        return $badgeMap[$row->status_pembayaran] ?? $row->status_pembayaran;
                    })
                    ->addColumn('aksi', function ($row) {
                        $showUrl = route('invoice.show', $row->id);
                        $pdfUrl = route('invoice.downloadPdf', $row->id);
                        $receiptUrl = route('invoice.downloadReceiptPdf', $row->id);

                        $btnConfirm = '';
                        if ($row->status_pembayaran !== 'lunas') {
                            $btnConfirm = '<button type="button" onclick="quickConfirmPayment(' . $row->id . ', \'' . e(addslashes($row->nomor_invoice)) . '\')" class="text-white bg-emerald-600 hover:bg-emerald-700 font-medium rounded-lg text-sm p-2 text-center inline-flex items-center transition-colors" title="Konfirmasi Pembayaran (Lunas)"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg></button>';
                        }

                        $btnReceipt = '';
                        if ($row->status_pembayaran === 'lunas') {
                            $btnReceipt = '<a href="' . $receiptUrl . '" target="_blank" class="text-white bg-emerald-600 hover:bg-emerald-700 font-medium rounded-lg text-sm p-2 text-center inline-flex items-center transition-colors" title="Download Kwitansi/Receipt PDF"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg></a>';
                        }

                        return '
                            <div class="flex items-center justify-center gap-2">
                                <a href="' . $showUrl . '" class="text-white bg-yellow-400 hover:bg-yellow-500 font-medium rounded-lg text-sm p-2 text-center inline-flex items-center transition-colors" title="Detail Invoice">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                </a>
                                ' . $btnConfirm . '
                                <a href="' . $pdfUrl . '" target="_blank" class="text-white bg-blue-500 hover:bg-blue-600 font-medium rounded-lg text-sm p-2 text-center inline-flex items-center transition-colors" title="Download PDF Invoice">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                                </a>
                                ' . $btnReceipt . '
                            </div>
                        ';
                    })
                    ->rawColumns(['nomor_invoice', 'nomor_pajak', 'pelanggan', 'total', 'status_pembayaran', 'aksi'])
                    ->make(true);
            }
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    public function show($id)
    {
        try {
            $invoice = Invoice::with(['proformaInvoice.pelangganCorporate', 'proformaInvoice.details', 'details', 'creator'])->findOrFail($id);

            $this->logActivity($invoice, 'Melihat detail Invoice ID: ' . $id);

            return view('invoice.show', compact('invoice'));
        } catch (\Exception $e) {
            return redirect()->route('invoice.index')->with('error', 'Invoice tidak ditemukan');
        }
    }

    public function processPayment(Request $request, $id)
    {
        try {
            $request->validate([
                'metode_pembayaran' => 'required|string|max:100',
                'tgl_bayar' => 'required|date',
                'bukti_pembayaran' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
            ]);
            $invoice = Invoice::findOrFail($id);

            $data = [
                'metode_pembayaran' => $request->metode_pembayaran,
                'tgl_bayar' => $request->tgl_bayar,
                'status_pembayaran' => 'menunggu_konfirmasi',
                'updated_by' => auth()->id(),
            ];

            if ($request->hasFile('bukti_pembayaran')) {
                if ($invoice->bukti_pembayaran && Storage::disk('public')->exists($invoice->bukti_pembayaran)) {
                    Storage::disk('public')->delete($invoice->bukti_pembayaran);
                }
                $data['bukti_pembayaran'] = $request->file('bukti_pembayaran')->store('invoices/bukti_bayar', 'public');
            }

            $invoice->update($data);

            $this->logActivity($invoice, 'Mengunggah bukti pembayaran untuk Invoice: ' . $invoice->nomor_invoice);

            return redirect()->back()->with('success', 'Bukti pembayaran berhasil diunggah. Menunggu konfirmasi admin.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal memproses pembayaran: ' . $e->getMessage());
        }
    }

    public function confirmPayment(Request $request, $id)
    {
        try {
            $request->validate([
                'status_pembayaran' => 'required|in:lunas,belum_bayar,dibatalkan',
            ]);
            $invoice = Invoice::findOrFail($id);
            $invoice->status_pembayaran = $request->status_pembayaran;
            if ($request->status_pembayaran === 'lunas' && !$invoice->tgl_bayar) {
                $invoice->tgl_bayar = now()->format('Y-m-d');
            }
            $invoice->updated_by = auth()->id();
            $invoice->save();

            if ($request->status_pembayaran === 'lunas') {
                $this->generateAndSaveReceiptPdf($invoice);
            }

            $this->logActivity($invoice, 'Mengonfirmasi status pembayaran Invoice ' . $invoice->nomor_invoice . ' menjadi: ' . $request->status_pembayaran);

            return redirect()->back()->with('success', 'Status pembayaran Invoice berhasil diperbarui menjadi ' . ucfirst(str_replace('_', ' ', $request->status_pembayaran)));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal mengonfirmasi status: ' . $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        try {
            if ($request->has('details') && is_array($request->details)) {
                $details = $request->details;
                foreach ($details as $k => $detail) {
                    if (isset($detail['harga'])) $details[$k]['harga'] = str_replace('.', '', $detail['harga']);
                    if (isset($detail['pajak'])) $details[$k]['pajak'] = str_replace('.', '', $detail['pajak']);
                    if (isset($detail['total'])) $details[$k]['total'] = str_replace('.', '', $detail['total']);
                }
                $request->merge(['details' => $details]);
            }

            $request->validate([
                'nomor_pajak' => 'nullable|string|max:100',
                'details' => 'required|array|min:1',
                'details.*.deskripsi_item' => 'required|string',
                'details.*.harga' => 'required|numeric|min:0',
                'details.*.pajak' => 'nullable|numeric|min:0',
                'details.*.total' => 'required|numeric|min:0',
            ]);
            DB::beginTransaction();

            $invoice = Invoice::findOrFail($id);
            $invoice->nomor_pajak = $request->nomor_pajak;
            $invoice->updated_by = auth()->id();
            $invoice->save();

            InvoiceDetail::where('invoice_id', $invoice->id)->delete();

            $newSubtotal = 0;
            $newPajak = 0;

            foreach ($request->details as $detail) {
                $rawH = (float) str_replace('.', '', $detail['harga'] ?? 0);
                $rawP = (float) str_replace('.', '', $detail['pajak'] ?? 0);
                $rawT = (float) str_replace('.', '', $detail['total'] ?? 0);
                $serviceId = $detail['pelanggan_corporate_service_id'] ?? null;
                if (empty($serviceId) || $serviceId === 'null' || $serviceId === 'undefined' || !is_numeric($serviceId)) {
                    $serviceId = null;
                } else {
                    $serviceId = (int) $serviceId;
                    $exists = \App\Models\PelangganCorporateService::where('id', $serviceId)->exists();
                    if (!$exists) {
                        $serviceId = null;
                    }
                }

                InvoiceDetail::create([
                    'invoice_id' => $invoice->id,
                    'pelanggan_corporate_service_id' => $serviceId,
                    'deskripsi_item' => $detail['deskripsi_item'],
                    'harga' => $rawH,
                    'pajak' => $rawP,
                    'total' => $rawT,
                ]);

                $newSubtotal += $rawH;
                $newPajak += $rawP;
            }

            if ($invoice->proformaInvoice) {
                $potongan = (float) ($invoice->proformaInvoice->potongan ?? 0);
                $newTotal = max(0, $newSubtotal + $newPajak - $potongan);
                $invoice->proformaInvoice->update([
                    'subtotal' => $newSubtotal,
                    'pajak' => $newPajak,
                    'total' => $newTotal,
                ]);
            }

            // Regenerate & save Invoice PDF to storage
            $this->generateAndSavePdf($invoice);

            DB::commit();

            $this->logActivity($invoice, 'Perbarui detail Invoice: ' . $invoice->nomor_invoice);

            return redirect()->back()->with('success', 'Detail Invoice berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal memperbarui Invoice: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            DB::beginTransaction();

            $invoice = Invoice::with('proformaInvoice')->findOrFail($id);
            if ($invoice->proformaInvoice) {
                $invoice->proformaInvoice->details()->delete();
                $invoice->proformaInvoice->delete();
            }
            $invoice->details()->delete();
            $invoice->delete();

            $this->logActivity(null, 'Menghapus Invoice ID: ' . $id);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Invoice berhasil dihapus.'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus Invoice: ' . $e->getMessage()
            ], 500);
        }
    }

    public function generateAndSavePdf(Invoice $invoice)
    {
        $invoice->loadMissing(['proformaInvoice.pelangganCorporate', 'details']);

        $logoBase64 = '';
        $logoPath = public_path('images/fbt.png');
        if (file_exists($logoPath)) {
            $logoBase64 = 'data:image/png;base64,' . base64_encode(file_get_contents($logoPath));
        }

        $pegawai = null;
        if (auth()->check()) {
            $pegawai = \App\Models\Pegawai::where('user_id', auth()->id())->first();
        }
        if (!$pegawai && $invoice->updated_by) {
            $pegawai = \App\Models\Pegawai::where('user_id', $invoice->updated_by)->first();
        }
        if (!$pegawai && $invoice->created_by) {
            $pegawai = \App\Models\Pegawai::where('user_id', $invoice->created_by)->first();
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
        $html = view('invoice.pdf', compact('invoice', 'logoBase64', 'pegawai', 'ttdPegawaiBase64'))->render();

        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        $pelangganId = optional($invoice->proformaInvoice)->pelanggan_corporate_id ?? '0';
        $safeNomor = str_replace('/', '_', $invoice->nomor_invoice);
        $filename = "Invoice #{$safeNomor}.pdf";
        $relativePath = "invoice/{$pelangganId}/{$filename}";

        Storage::disk('public')->put($relativePath, $dompdf->output());

        $invoice->update(['file_invoice' => $relativePath]);

        return $relativePath;
    }

    public function generateAndSaveReceiptPdf(Invoice $invoice)
    {
        $invoice->loadMissing(['proformaInvoice.pelangganCorporate', 'details']);

        $logoBase64 = '';
        $logoPath = public_path('images/fbt.png');
        if (file_exists($logoPath)) {
            $logoBase64 = 'data:image/png;base64,' . base64_encode(file_get_contents($logoPath));
        }

        $pegawai = null;
        if (auth()->check()) {
            $pegawai = \App\Models\Pegawai::where('user_id', auth()->id())->first();
        }
        if (!$pegawai && $invoice->updated_by) {
            $pegawai = \App\Models\Pegawai::where('user_id', $invoice->updated_by)->first();
        }
        if (!$pegawai && $invoice->created_by) {
            $pegawai = \App\Models\Pegawai::where('user_id', $invoice->created_by)->first();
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
        $html = view('invoice.receipt_pdf', compact('invoice', 'logoBase64', 'pegawai', 'ttdPegawaiBase64'))->render();

        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        $pelangganId = optional($invoice->proformaInvoice)->pelanggan_corporate_id ?? '0';
        $safeNomor = str_replace('/', '_', $invoice->nomor_invoice);
        $filename = "Receipt #{$safeNomor}.pdf";
        $relativePath = "invoice/{$pelangganId}/{$filename}";

        Storage::disk('public')->put($relativePath, $dompdf->output());

        $invoice->update(['file_receipt' => $relativePath]);

        return $relativePath;
    }

    public function downloadPdf($id)
    {
        try {
            $invoice = Invoice::with(['proformaInvoice.pelangganCorporate', 'details'])->findOrFail($id);

            if (empty($invoice->file_invoice) || !Storage::disk('public')->exists($invoice->file_invoice)) {
                $this->generateAndSavePdf($invoice);
                $invoice->refresh();
            }

            $fullPath = Storage::disk('public')->path($invoice->file_invoice);
            $fileName = basename($invoice->file_invoice);

            $this->logActivity($invoice, 'Mengunduh PDF Invoice: ' . $invoice->nomor_invoice);

            return response()->file($fullPath, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline; filename="' . $fileName . '"',
            ]);
        } catch (\Exception $e) {
            $this->logActivity(null, 'Gagal membuat PDF Invoice: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal membuat PDF Invoice: ' . $e->getMessage());
        }
    }

    public function downloadReceiptPdf($id)
    {
        try {
            $invoice = Invoice::with(['proformaInvoice.pelangganCorporate', 'details'])->findOrFail($id);

            if ($invoice->status_pembayaran !== 'lunas') {
                return redirect()->back()->with('error', 'Receipt / Kwitansi hanya dapat diunduh untuk Invoice yang sudah Lunas.');
            }

            if (empty($invoice->file_receipt) || !Storage::disk('public')->exists($invoice->file_receipt)) {
                $this->generateAndSaveReceiptPdf($invoice);
                $invoice->refresh();
            }

            $fullPath = Storage::disk('public')->path($invoice->file_receipt);
            $fileName = basename($invoice->file_receipt);

            $this->logActivity($invoice, 'Mengunduh PDF Receipt/Kwitansi Invoice: ' . $invoice->nomor_invoice);

            return response()->file($fullPath, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline; filename="' . $fileName . '"',
            ]);
        } catch (\Exception $e) {
            $this->logActivity(null, 'Gagal membuat PDF Receipt: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal membuat PDF Receipt: ' . $e->getMessage());
        }
    }
}
