<?php

namespace App\Http\Controllers;

use App\Models\Kontrak;
use App\Models\Pegawai;
use App\Models\PelangganCorporate;
use App\Models\ProposalTeknis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;

class KontrakController extends Controller
{
    private function logActivity($subject, string $description, array $properties = []): void
    {
        if (function_exists('activity')) {
            $activity = activity('kontrak')->causedBy(auth()->user());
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
            $totalKontrak = Kontrak::count();
            $menungguVerifikasi = Kontrak::where('status', 'menunggu_verifikasi_pelanggan')->count();
            $selesai = Kontrak::where('status', 'selesai')->count();

            $this->logActivity(null, 'Membuka halaman daftar kontrak');

            return view('kontrak.index', compact('totalKontrak', 'menungguVerifikasi', 'selesai'));
        } catch (\Exception $e) {
            $this->logActivity(null, 'Gagal membuka halaman daftar kontrak: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal memuat data kontrak: ' . $e->getMessage());
        }
    }

    public function getData(Request $request)
    {
        try {
            if ($request->ajax()) {
                $kontraks = Kontrak::select('kontraks.*');

                if ($request->filled('status')) {
                    $kontraks->where('status', $request->status);
                }

                $this->logActivity(null, 'Mengambil data kontrak untuk DataTable');

                return DataTables::of($kontraks)
                    ->addIndexColumn()
                    ->addColumn('nomor_kontrak', function ($row) {
                        return '<span class="inline-flex items-center px-3 py-1 rounded-lg text-xs font-bold bg-primary-100 text-primary-800 dark:bg-primary-800 dark:text-primary-200 border border-primary-200 dark:border-primary-700">' . e($row->nomor_kontrak) . '</span>';
                    })
                    ->addColumn('nama_kontrak', function ($row) {
                        return '<span class="font-bold text-primary-900 dark:text-white">' . e($row->nama_kontrak) . '</span>';
                    })
                    ->addColumn('tanggal', function ($row) {
                        return \Carbon\Carbon::parse($row->tanggal)->format('d M Y');
                    })
                    ->addColumn('status', function ($row) {
                        $nomorEscaped = e(addslashes($row->nomor_kontrak));
                        $pelanggan = $row->getPelangganCorporate();
                        $pelangganIdParam = $pelanggan ? $pelanggan->id : 'null';

                        $statusMap = [
                            'draft' => '<button type="button" onclick="clickStatusDraft(' . $row->id . ', \'' . $nomorEscaped . '\')" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold bg-amber-50 text-amber-800 dark:bg-amber-900/40 dark:text-amber-300 border border-amber-300 dark:border-amber-700 hover:bg-amber-100 dark:hover:bg-amber-900/70 transition-all cursor-pointer shadow-sm group" title="Klik untuk mengubah status / menyetujui draft kontrak"><span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse group-hover:scale-125 transition-transform"></span> Draft <svg class="w-3.5 h-3.5 text-amber-600 opacity-60 group-hover:opacity-100" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg></button>',

                            'disetujui' => '<button type="button" onclick="clickStatusDisetujui(' . $row->id . ', \'' . $nomorEscaped . '\')" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold bg-blue-50 text-blue-700 dark:bg-blue-900/30 dark:text-blue-400 border border-blue-200 dark:border-blue-800 hover:bg-blue-100 dark:hover:bg-blue-900/60 transition-all cursor-pointer shadow-sm group" title="Klik untuk verifikasi TTD pelanggan"><span class="w-2 h-2 rounded-full bg-blue-500 animate-pulse group-hover:scale-125 transition-transform"></span> Disetujui <svg class="w-3.5 h-3.5 text-blue-600 opacity-60 group-hover:opacity-100" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg></button>',

                            'menunggu_verifikasi_pelanggan' => '<button type="button" onclick="openModalUploadTtd(' . $row->id . ', \'' . $nomorEscaped . '\')" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold bg-amber-50 text-amber-800 dark:bg-amber-900/40 dark:text-amber-300 border border-amber-300 dark:border-amber-700 hover:bg-amber-100 dark:hover:bg-amber-900/70 transition-all cursor-pointer shadow-sm group" title="Klik untuk Upload / Draw TTD Pelanggan"><span class="w-2 h-2 rounded-full bg-amber-500 animate-ping group-hover:scale-125 transition-transform"></span> Menunggu Verifikasi <svg class="w-3.5 h-3.5 text-amber-600 ml-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg></button>',

                            'selesai' => '<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl text-xs font-bold bg-emerald-50 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-800"><span class="w-2 h-2 rounded-full bg-emerald-500"></span> Selesai</span>',

                            'ditolak' => '<button type="button" onclick="clickStatusDitolak(' . $row->id . ', \'' . $nomorEscaped . '\')" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold bg-rose-50 text-rose-700 dark:bg-rose-900/30 dark:text-rose-400 border border-rose-200 dark:border-rose-800 hover:bg-rose-100 dark:hover:bg-rose-900/60 transition-all cursor-pointer shadow-sm group" title="Klik untuk kembalikan ke Draft"><span class="w-2 h-2 rounded-full bg-rose-500"></span> Ditolak <svg class="w-3.5 h-3.5 text-rose-600 opacity-60 group-hover:opacity-100" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg></button>',
                        ];
                        return $statusMap[$row->status] ?? '<span class="text-gray-400">-</span>';
                    })
                    ->addColumn('file_surat_kontrak', function ($row) {
                        return '<a href="' . route('kontrak.downloadFile', $row->id) . '" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl text-xs font-bold bg-accent/10 text-accent hover:bg-accent hover:text-white transition-colors border border-accent/20" title="Download Surat Kontrak PDF"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg> Lihat Surat Kontrak</a>';
                    })
                    ->addColumn('aksi', function ($row) {
                        $html = '<div class="flex items-center justify-center gap-1.5">';
                        $html .= '<a href="' . route('kontrak.edit', $row->id) . '" style="background-color: #14b8a6; color: white;" class="hover:opacity-80 font-medium rounded-lg text-sm p-2 text-center inline-flex items-center transition-opacity shadow-sm" title="Edit Data"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg></a>';
                        $html .= '<a href="' . route('kontrak.show', $row->id) . '" class="text-white bg-yellow-400 hover:bg-yellow-500 font-medium rounded-lg text-sm p-2 text-center inline-flex items-center transition-colors shadow-sm" title="Detail Kontrak"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg></a>';
                        $html .= '<a href="' . route('kontrak.downloadFile', $row->id) . '" class="text-white bg-blue-500 hover:bg-blue-600 font-medium rounded-lg text-sm p-2 text-center inline-flex items-center transition-colors shadow-sm" title="Download Surat Kontrak PDF"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg></a>';
                        $html .= '<form action="' . route('kontrak.destroy', $row->id) . '" method="POST" class="inline" id="delete-form-' . $row->id . '">' . csrf_field() . method_field('DELETE') . '<button type="button" onclick="confirmDelete(' . $row->id . ')" class="text-white bg-red-600 hover:bg-red-700 font-medium rounded-lg text-sm p-2 text-center inline-flex items-center transition-colors shadow-sm" title="Hapus"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg></button></form>';
                        $html .= '</div>';
                        return $html;
                    })
                    ->rawColumns(['nomor_kontrak', 'nama_kontrak', 'status', 'file_surat_kontrak', 'aksi'])
                    ->make(true);
            }
        } catch (\Exception $e) {
            $this->logActivity(null, 'Gagal mengambil data kontrak: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat mengambil data: ' . $e->getMessage()
            ], 500);
        }
    }

    public function create()
    {
        try {
            $proposals = ProposalTeknis::with('pelangganCorporate')
                ->where(function ($q) {
                    $q->where('status', 'Diterima')
                      ->orWhere('status', 'diterima')
                      ->orWhere('status', 'LIKE', '%terima%');
                })
                ->latest()
                ->get();

            $this->logActivity(null, 'Membuka form tambah kontrak');

            return view('kontrak.create', compact('proposals'));
        } catch (\Exception $e) {
            $this->logActivity(null, 'Gagal membuka form tambah kontrak: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal memuat halaman tambah kontrak: ' . $e->getMessage());
        }
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'nomor_kontrak'      => 'required|string|max:255|unique:kontraks,nomor_kontrak',
                'nama_kontrak'       => 'required|string|max:255',
                'tanggal'            => 'required|date',
                'file_surat_kontrak' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:10240',
            ]);

            $validated['status'] = 'draft';

            if ($request->hasFile('file_surat_kontrak')) {
                $file = $request->file('file_surat_kontrak');
                $safeNomor = str_replace(['/', '\\', ' ', ':'], '_', $validated['nomor_kontrak']);
                $ext = $file->getClientOriginalExtension() ?: 'pdf';
                $fileName = "Surat_Kontrak_{$safeNomor}.{$ext}";
                $validated['file_surat_kontrak'] = $file->storeAs('kontrak/surat', $fileName, 'public');
            }

            $kontrak = Kontrak::create($validated);

            $this->logActivity($kontrak, 'Kontrak baru berhasil ditambahkan: ' . $kontrak->nomor_kontrak);

            return redirect()->route('kontrak.index')->with('success', 'Kontrak baru berstatus Draft berhasil ditambahkan.');
        } catch (\Exception $e) {
            $this->logActivity(null, 'Gagal menyimpan kontrak baru: ' . $e->getMessage());
            return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan saat menyimpan data: ' . $e->getMessage());
        }
    }

    public function show(Kontrak $kontrak)
    {
        try {
            $this->logActivity($kontrak, 'Melihat detail kontrak: ' . $kontrak->nomor_kontrak);

            return view('kontrak.show', compact('kontrak'));
        } catch (\Exception $e) {
            $this->logActivity(null, 'Gagal melihat detail kontrak: ' . $e->getMessage());
            return redirect()->route('kontrak.index')->with('error', 'Data kontrak tidak ditemukan: ' . $e->getMessage());
        }
    }

    public function edit(Kontrak $kontrak)
    {
        try {
            $this->logActivity($kontrak, 'Membuka form edit kontrak: ' . $kontrak->nomor_kontrak);

            return view('kontrak.edit', compact('kontrak'));
        } catch (\Exception $e) {
            $this->logActivity(null, 'Gagal membuka form edit kontrak: ' . $e->getMessage());
            return redirect()->route('kontrak.index')->with('error', 'Data kontrak tidak ditemukan: ' . $e->getMessage());
        }
    }

    public function update(Request $request, Kontrak $kontrak)
    {
        try {
            $old_data = $kontrak->toArray();

            $validated = $request->validate([
                'nomor_kontrak'      => 'required|string|max:255|unique:kontraks,nomor_kontrak,' . $kontrak->id,
                'nama_kontrak'       => 'required|string|max:255',
                'tanggal'            => 'required|date',
                'status'             => 'required|in:draft,disetujui,ditolak,menunggu_verifikasi_pelanggan,selesai',
                'file_surat_kontrak' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:10240',
            ]);

            if ($request->hasFile('file_surat_kontrak')) {
                if ($kontrak->file_surat_kontrak && Storage::disk('public')->exists($kontrak->file_surat_kontrak)) {
                    Storage::disk('public')->delete($kontrak->file_surat_kontrak);
                }
                $file = $request->file('file_surat_kontrak');
                $safeNomor = str_replace(['/', '\\', ' ', ':'], '_', $validated['nomor_kontrak']);
                $ext = $file->getClientOriginalExtension() ?: 'pdf';
                $fileName = "Surat_Kontrak_{$safeNomor}.{$ext}";
                $validated['file_surat_kontrak'] = $file->storeAs('kontrak/surat', $fileName, 'public');
            }

            // Jika status diubah ke disetujui
            if ($validated['status'] === 'disetujui') {
                if (!$kontrak->ttd_pegawai) {
                    $validated['ttd_pegawai'] = $this->getPegawaiSignature();
                }
                $validated['status'] = 'menunggu_verifikasi_pelanggan';
            }

            $kontrak->update($validated);

            $this->logActivity($kontrak, 'Kontrak berhasil diperbarui: ' . $kontrak->nomor_kontrak, [
                'old' => $old_data,
                'attributes' => $kontrak->fresh()->toArray(),
            ]);

            return redirect()->route('kontrak.index')->with('success', 'Kontrak berhasil diperbarui.');
        } catch (\Exception $e) {
            $this->logActivity($kontrak, 'Gagal memperbarui kontrak: ' . $e->getMessage());
            return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan saat memperbarui data: ' . $e->getMessage());
        }
    }

    public function destroy(Kontrak $kontrak)
    {
        try {
            $nomorKontrak = $kontrak->nomor_kontrak;

            if ($kontrak->file_surat_kontrak) {
                Storage::disk('public')->delete($kontrak->file_surat_kontrak);
            }
            if ($kontrak->ttd_pelanggan) {
                Storage::disk('public')->delete($kontrak->ttd_pelanggan);
            }

            $kontrak->delete();

            $this->logActivity(null, 'Kontrak berhasil dihapus: ' . $nomorKontrak);

            return redirect()->route('kontrak.index')->with('success', 'Kontrak berhasil dihapus.');
        } catch (\Exception $e) {
            $this->logActivity(null, 'Gagal menghapus kontrak: ' . $e->getMessage());
            return redirect()->route('kontrak.index')->with('error', 'Terjadi kesalahan saat menghapus data: ' . $e->getMessage());
        }
    }

    public function updateStatus(Request $request, Kontrak $kontrak)
    {
        try {
            $request->validate([
                'status' => 'required|in:draft,disetujui,ditolak,menunggu_verifikasi_pelanggan,selesai'
            ]);

            $oldStatus = $kontrak->status;
            $newStatus = $request->status;

            if ($newStatus === 'disetujui') {
                $ttd = $this->getPegawaiSignature();
                $kontrak->ttd_pegawai = $ttd ?: $kontrak->ttd_pegawai;
                $kontrak->status = 'menunggu_verifikasi_pelanggan';

                // Jika belum ada file surat kontrak yang di-upload user, buat file PDF resmi
                if (!$kontrak->file_surat_kontrak) {
                    $newPdfPath = $this->generateAndSavePdf($kontrak);
                    $kontrak->file_surat_kontrak = $newPdfPath;
                }

                $kontrak->save();

                $this->logActivity($kontrak, 'Kontrak disetujui dari status "' . $oldStatus . '" ke "' . $kontrak->status . '"', [
                    'old_status' => $oldStatus,
                    'new_status' => $kontrak->status,
                ]);

                return redirect()->route('kontrak.index')->with('success', 'Kontrak disetujui, tanda tangan & data pegawai berhasil diambil secara otomatis! Status beralih ke Menunggu Verifikasi Pelanggan.');
            }

            $kontrak->update(['status' => $newStatus]);

            $this->logActivity($kontrak, 'Status kontrak diubah dari "' . $oldStatus . '" ke "' . $newStatus . '"', [
                'old_status' => $oldStatus,
                'new_status' => $newStatus,
            ]);

            return redirect()->route('kontrak.index')->with('success', 'Status kontrak berhasil diperbarui.');
        } catch (\Exception $e) {
            $this->logActivity($kontrak, 'Gagal memperbarui status kontrak: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal memperbarui status: ' . $e->getMessage());
        }
    }

    public function uploadTtdPelanggan(Request $request, Kontrak $kontrak)
    {
        try {
            $request->validate([
                'ttd_pelanggan'        => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
                'ttd_pelanggan_base64' => 'nullable|string',
            ]);

            $path = null;

            if ($request->filled('ttd_pelanggan_base64')) {
                $base64Image = $request->ttd_pelanggan_base64;
                if (preg_match('/^data:image\/(\w+);base64,/', $base64Image, $type)) {
                    $base64Image = substr($base64Image, strpos($base64Image, ',') + 1);
                    $ext = strtolower($type[1]) === 'jpeg' ? 'jpg' : strtolower($type[1]);

                    $image = base64_decode($base64Image);
                    if ($image !== false) {
                        $fileName = 'kontrak/ttd_pelanggan/ttd_' . uniqid() . '.' . $ext;
                        Storage::disk('public')->put($fileName, $image);
                        $path = $fileName;
                    }
                }
            } elseif ($request->hasFile('ttd_pelanggan')) {
                $path = $request->file('ttd_pelanggan')->store('kontrak/ttd_pelanggan', 'public');
            }

            if (!$path) {
                return redirect()->back()->with('error', 'Silakan buat tanda tangan digital atau unggah berkas gambar TTD.');
            }

            if ($kontrak->ttd_pelanggan) {
                Storage::disk('public')->delete($kontrak->ttd_pelanggan);
            }

            $kontrak->ttd_pelanggan = $path;
            $kontrak->status = 'selesai';

            // Update file PDF fisik sistem jika belum ada file_surat_kontrak
            if (!$kontrak->file_surat_kontrak) {
                $newPdfPath = $this->generateAndSavePdf($kontrak);
                $kontrak->file_surat_kontrak = $newPdfPath;
            }

            $kontrak->save();

            // Kontrak sudah disetujui (ditandatangani) pelanggan: calon pelanggan
            // corporate jadi aktif dan lanjut ke tahap pengadaan barang.
            $pelangganCorporate = $this->getPelangganCorporateForKontrak($kontrak);
            if ($pelangganCorporate) {
                $updateData = [
                    'status_pelanggan' => 'aktif',
                    'status_progress' => 'pengadaan_barang',
                ];

                // Kalau kode_pelanggan_corporate sudah ada isinya (mis. data testing),
                // dipakai apa adanya, tidak perlu dibuat ulang.
                if (empty($pelangganCorporate->kode_pelanggan_corporate)) {
                    $updateData['kode_pelanggan_corporate'] = $this->generateKodePelangganCorporate();
                }

                $pelangganCorporate->update($updateData);

                // Sekalian daftarkan ke Kebutuhan/Pengadaan Barang, sama seperti alur
                // "Tambah" manual di modul Kebutuhan Barang. Kolom ini tidak ada di
                // $fillable model, jadi diisi langsung (bukan lewat update()).
                $pelangganCorporate->is_kebutuhan_barang_manual = true;
                $pelangganCorporate->is_kebutuhan_barang_hidden = false;
                $pelangganCorporate->save();
            }

            $this->logActivity($kontrak, 'TTD pelanggan berhasil diupload, kontrak SELESAI & status pelanggan AKTIF: ' . $kontrak->nomor_kontrak);

            return redirect()->route('kontrak.index')->with('success', 'Tanda tangan digital pelanggan berhasil disimpan dan kontrak telah SELESAI!');
        } catch (\Exception $e) {
            $this->logActivity($kontrak, 'Gagal mengupload TTD pelanggan: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal menyimpan tanda tangan pelanggan: ' . $e->getMessage());
        }
    }

    public function downloadFile($id)
    {
        return $this->downloadPdf($id);
    }

    public function downloadPdf($id)
    {
        try {
            $kontrak = Kontrak::findOrFail($id);
            $fileName = 'Surat_Kontrak_' . str_replace('/', '_', $kontrak->nomor_kontrak) . '.pdf';

            // 1. Generate Dokumen PDF dari Template Resmi (pdf.blade.php) -> Guaranteed 100% Perfect Layout & No Overlap
            $logo_base64 = '';
            $logo_path = public_path('images/fbt.png');
            if (file_exists($logo_path)) {
                $logo_base64 = 'data:image/png;base64,' . base64_encode(file_get_contents($logo_path));
            }

            $pegawai = $this->getPegawaiForKontrak();
            $pelanggan_corporate = $this->getPelangganCorporateForKontrak($kontrak);

            $ttd_pegawai_base64 = '';
            $ttd_pegawai_path = $kontrak->ttd_pegawai ?: ($pegawai ? $pegawai->ttd : null);
            if ($ttd_pegawai_path && Storage::disk('public')->exists($ttd_pegawai_path)) {
                $full_path = Storage::disk('public')->path($ttd_pegawai_path);
                $mime = mime_content_type($full_path);
                $ttd_pegawai_base64 = 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($full_path));
            }

            $ttd_pelanggan_base64 = '';
            if ($kontrak->ttd_pelanggan && Storage::disk('public')->exists($kontrak->ttd_pelanggan)) {
                $full_path = Storage::disk('public')->path($kontrak->ttd_pelanggan);
                $mime = mime_content_type($full_path);
                $ttd_pelanggan_base64 = 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($full_path));
            }

            $options = new \Dompdf\Options();
            $options->set('isRemoteEnabled', true);
            $options->set('isPhpEnabled', true);
            $options->set('defaultFont', 'Times-Roman');

            $dompdf = new \Dompdf\Dompdf($options);
            $html = view('kontrak.pdf', compact('kontrak', 'pegawai', 'pelanggan_corporate', 'logo_base64', 'ttd_pegawai_base64', 'ttd_pelanggan_base64'))->render();

            $dompdf->loadHtml($html);
            $dompdf->setPaper('A4', 'portrait');
            $dompdf->render();

            $canvas = $dompdf->getCanvas();
            $font = $dompdf->getFontMetrics()->getFont("Times-Roman", "normal");
            $canvas->page_text(57, 793, "Halaman {PAGE_NUM} dari {PAGE_COUNT} Halaman", $font, 9.5, array(0.07, 0.07, 0.07));

            $dompdfOutput = $dompdf->output();

            $this->logActivity($kontrak, 'Download PDF kontrak: ' . $kontrak->nomor_kontrak);

            return response($dompdfOutput, 200)
                ->header('Content-Type', 'application/pdf')
                ->header('Content-Disposition', 'attachment; filename="' . $fileName . '"');
        } catch (\Exception $e) {
            $this->logActivity(null, 'Gagal download PDF kontrak ID ' . $id . ': ' . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan saat mengunduh PDF: ' . $e->getMessage());
        }
    }

    private function getPelangganCorporateForKontrak(Kontrak $kontrak)
    {
        return $kontrak->getPelangganCorporate();
    }

    private function getPegawaiForKontrak()
    {
        $pegawai = Pegawai::with('jabatan')->whereHas('jabatan', function ($query) {
            $query->whereIn('name', ['Account Executive', 'Manajer Operasional', 'Direktur']);
        })->first();

        if (!$pegawai) {
            $pegawai = Pegawai::with('jabatan')->first();
        }

        return $pegawai;
    }

    private function getPegawaiSignature()
    {
        $pegawai = $this->getPegawaiForKontrak();
        return $pegawai ? $pegawai->ttd : null;
    }

    /**
     * Generate kode_pelanggan_corporate 11 digit: prefix 9821 (4 digit) + 7 digit
     * urutan berdasarkan kode terakhir yang ada di database.
     */
    private function generateKodePelangganCorporate(): string
    {
        $prefix = '9821';

        $last = PelangganCorporate::where('kode_pelanggan_corporate', 'like', $prefix . '%')
            ->orderBy('kode_pelanggan_corporate', 'desc')
            ->first();

        $nextNum = 1;

        if ($last) {
            $nextNum = ((int) substr($last->kode_pelanggan_corporate, 4)) + 1;
        }

        return $prefix . str_pad($nextNum, 7, '0', STR_PAD_LEFT);
    }

    /**
     * Helper privat untuk men-generate dan menyimpan berkas PDF fisik terisi otomatis ke storage
     */
    private function generateAndSavePdf(Kontrak $kontrak)
    {
        try {
            $logo_base64 = '';
            $logo_path = public_path('images/fbt.png');
            if (file_exists($logo_path)) {
                $logo_base64 = 'data:image/png;base64,' . base64_encode(file_get_contents($logo_path));
            }

            $pegawai = $this->getPegawaiForKontrak();
            $pelanggan_corporate = $this->getPelangganCorporateForKontrak($kontrak);

            $ttd_pegawai_base64 = '';
            $ttd_pegawai_path = $kontrak->ttd_pegawai ?: ($pegawai ? $pegawai->ttd : null);
            if ($ttd_pegawai_path && Storage::disk('public')->exists($ttd_pegawai_path)) {
                $full_path = Storage::disk('public')->path($ttd_pegawai_path);
                $mime = mime_content_type($full_path);
                $ttd_pegawai_base64 = 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($full_path));
            }

            $ttd_pelanggan_base64 = '';
            if ($kontrak->ttd_pelanggan && Storage::disk('public')->exists($kontrak->ttd_pelanggan)) {
                $full_path = Storage::disk('public')->path($kontrak->ttd_pelanggan);
                $mime = mime_content_type($full_path);
                $ttd_pelanggan_base64 = 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($full_path));
            }

            $options = new \Dompdf\Options();
            $options->set('isRemoteEnabled', true);
            $options->set('isPhpEnabled', true);
            $options->set('defaultFont', 'Times-Roman');

            $dompdf = new \Dompdf\Dompdf($options);
            $html = view('kontrak.pdf', compact('kontrak', 'pegawai', 'pelanggan_corporate', 'logo_base64', 'ttd_pegawai_base64', 'ttd_pelanggan_base64'))->render();

            $dompdf->loadHtml($html);
            $dompdf->setPaper('A4', 'portrait');
            $dompdf->render();

            // Inject Nomor Halaman Dinamis (Halaman X dari Y Halaman) di Canvas PDF
            $canvas = $dompdf->getCanvas();
            $font = $dompdf->getFontMetrics()->getFont("Times-Roman", "normal");
            $canvas->page_text(57, 793, "Halaman {PAGE_NUM} dari {PAGE_COUNT} Halaman", $font, 9.5, array(0.07, 0.07, 0.07));

            $pdfOutput = $dompdf->output();
            $safeNomor = str_replace(['/', '\\', ' ', ':'], '_', $kontrak->nomor_kontrak);
            $fileName = "kontrak/surat/Surat_Kontrak_{$safeNomor}.pdf";

            if ($kontrak->file_surat_kontrak && Storage::disk('public')->exists($kontrak->file_surat_kontrak) && $kontrak->file_surat_kontrak !== $fileName) {
                Storage::disk('public')->delete($kontrak->file_surat_kontrak);
            }

            Storage::disk('public')->put($fileName, $pdfOutput);

            return $fileName;
        } catch (\Exception $e) {
            \Log::error('Gagal generate PDF fisik kontrak: ' . $e->getMessage());
            return $kontrak->file_surat_kontrak;
        }
    }
}
