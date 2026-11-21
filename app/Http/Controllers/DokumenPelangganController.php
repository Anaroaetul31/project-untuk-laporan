<?php

namespace App\Http\Controllers;

use App\Models\DokumenPelanggan;
use App\Models\PelangganCorporate;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class DokumenPelangganController extends Controller
{


    public function getDokumen($id)
    {
        try {
            $dokumen = DokumenPelanggan::findOrFail($id);
            return response()->json([
                'success' => true,
                'data' => $dokumen
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Dokumen tidak ditemukan'
            ], 404);
        }
    }

    public function store(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'pelanggan_id' => 'required|exists:pelanggan_corporates,id',
                'jenis_dokumen' => 'required|string|max:255',
                'nomor_dokumen' => 'nullable|string|max:255',
                'tanggal_dokumen' => 'nullable|date',
                'file' => 'required|array',
                'file.*' => 'required|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:5120',
                'keterangan' => 'nullable|string',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'errors' => $validator->errors()->toArray()
                ], 422);
            }

            DB::beginTransaction();

            $files = $request->file('file');
            $uploadedCount = 0;

            foreach ($files as $file) {
                $path = $file->store('dokumen_pelanggan', 'public');

                $dokumen = DokumenPelanggan::create([
                    'pelanggan_id' => $request->pelanggan_id,
                    'jenis_dokumen' => $request->jenis_dokumen,
                    'nomor_dokumen' => $request->nomor_dokumen,
                    'tanggal_dokumen' => $request->tanggal_dokumen,
                    'file' => $path,
                    'keterangan' => $request->keterangan,
                    'status' => 'draft',
                    'created_by' => auth()->id(),
                ]);

                activity('dokumen_pelanggan')
                    ->performedOn($dokumen)
                    ->causedBy(auth()->user())
                    ->log('Mengupload dokumen: ' . $dokumen->jenis_dokumen);

                $uploadedCount++;
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => $uploadedCount . ' dokumen berhasil diupload'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    public function updateStatus(Request $request, $id)
    {
        try {
            $validator = Validator::make($request->all(), [
                'status' => 'required|in:disetujui,revisi',
                'catatan_revisi' => 'nullable|string|max:1000',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'errors' => $validator->errors()->toArray()
                ], 422);
            }

            DB::beginTransaction();

            $dokumen = DokumenPelanggan::findOrFail($id);
            $data = [
                'status' => $request->status,
                'updated_by' => auth()->id(),
            ];
            if ($request->status === 'revisi') {
                $data['catatan_revisi'] = $request->catatan_revisi;
            }
            $dokumen->update($data);

            activity('dokumen_pelanggan')
                ->performedOn($dokumen)
                ->causedBy(auth()->user())
                ->log(($request->status == 'disetujui' ? 'Menyetujui' : 'Merevisi') . ' dokumen: ' . $dokumen->jenis_dokumen);

            $pelanggan = $dokumen->pelanggan;
            $message = 'Status dokumen berhasil diperbarui menjadi ' . $request->status;

            // Jika status disetujui, cek apakah semua dokumen wajib sudah disetujui
            if ($request->status === 'disetujui' && $pelanggan && $pelanggan->kode_pelanggan_corporate === null) {
                // Daftar jenis dokumen wajib (bisa disesuaikan)
                $dokumenWajib = ['PO', 'SPK', 'LOI', 'SOF', 'Komitmen'];
                
                // Cek apakah masih ada dokumen wajib yang belum disetujui
                $dokumenBelumDisetujui = $pelanggan->dokumen()
                    ->whereIn('jenis_dokumen', $dokumenWajib)
                    ->where('status', '!=', 'disetujui')
                    ->count();

                // Jika semua dokumen wajib sudah disetujui, generate kode pelanggan
                if ($dokumenBelumDisetujui === 0) {
                    $kodePelanggan = $this->generateKodePelanggan();
                    
                    $pelanggan->update([
                        'kode_pelanggan_corporate' => $kodePelanggan,
                        'status_progress' => 'kontrak',
                        'status_pelanggan' => 'aktif',
                        'tanggal_aktif' => now()
                    ]);

                    activity('pelanggan_corporate')
                        ->performedOn($pelanggan)
                        ->causedBy(auth()->user())
                        ->log("Pelanggan corporate diaktifkan dengan kode: {$kodePelanggan}");

                    $message = "Dokumen disetujui. Pelanggan berhasil diaktifkan dengan kode: {$kodePelanggan}";
                }
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => $message
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    public function destroy($id)
    {
        try {
            DB::beginTransaction();

            $dokumen = DokumenPelanggan::findOrFail($id);

            if ($dokumen->created_by !== auth()->id()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda tidak memiliki izin untuk menghapus dokumen ini'
                ], 403);
            }

            if ($dokumen->file) {
                Storage::disk('public')->delete($dokumen->file);
            }

            $nama = $dokumen->jenis_dokumen;
            $dokumen->delete();

            activity('dokumen_pelanggan')
                ->causedBy(auth()->user())
                ->log('Menghapus dokumen: ' . $nama);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Dokumen berhasil dihapus'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $dokumen = DokumenPelanggan::findOrFail($id);

            if ($dokumen->created_by !== auth()->id()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda tidak memiliki izin untuk mengedit dokumen ini'
                ], 403);
            }

            if (!in_array($dokumen->status, ['draft', 'revisi'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Dokumen dengan status disetujui tidak dapat diedit'
                ], 403);
            }

            $validator = Validator::make($request->all(), [
                'jenis_dokumen' => 'required|string|max:255',
                'nomor_dokumen' => 'nullable|string|max:255',
                'tanggal_dokumen' => 'nullable|date',
                'file' => 'nullable|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:5120',
                'keterangan' => 'nullable|string',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'errors' => $validator->errors()->toArray()
                ], 422);
            }

            DB::beginTransaction();

            $data = [
                'jenis_dokumen' => $request->jenis_dokumen,
                'nomor_dokumen' => $request->nomor_dokumen,
                'tanggal_dokumen' => $request->tanggal_dokumen,
                'keterangan' => $request->keterangan,
                'updated_by' => auth()->id(),
                'status' => $dokumen->status === 'revisi' ? 'draft' : $dokumen->status,
            ];

            if ($request->hasFile('file')) {
                if ($dokumen->file) {
                    Storage::disk('public')->delete($dokumen->file);
                }
                $data['file'] = $request->file('file')->store('dokumen_pelanggan', 'public');
            }

            $dokumen->update($data);

            activity('dokumen_pelanggan')
                ->performedOn($dokumen)
                ->causedBy(auth()->user())
                ->log('Mengedit dokumen: ' . $dokumen->jenis_dokumen);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Dokumen berhasil diperbarui'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Generate kode pelanggan corporate secara otomatis.
     * Format: FBT-{tahun}-{nomor_urut_3_digit}
     * Contoh: FBT-2026-001
     * Menggunakan lockForUpdate untuk mencegah race condition duplikat kode.
     */
    private function generateKodePelanggan(): string
    {
        $year = date('Y');
        $lastPelanggan = PelangganCorporate::whereNotNull('kode_pelanggan_corporate')
            ->where('kode_pelanggan_corporate', 'like', "FBT-{$year}-%")
            ->orderBy('kode_pelanggan_corporate', 'desc')
            ->lockForUpdate()
            ->first();

        if ($lastPelanggan) {
            preg_match('/(\d+)$/', $lastPelanggan->kode_pelanggan_corporate, $matches);
            $nextNum = intval($matches[1] ?? 0) + 1;
        } else {
            $nextNum = 1;
        }

        return 'FBT-' . $year . '-' . str_pad($nextNum, 3, '0', STR_PAD_LEFT);
    }

    private function badgeHtml(?string $value): string
    {
        $map = [
            'draft' => [
                'class' => 'bg-yellow-100 dark:bg-yellow-900/30 text-yellow-700 dark:text-yellow-300 ring-1 ring-yellow-300/30 dark:ring-yellow-600/30',
                'icon' => '<svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>',
                'label' => 'Draft',
            ],
            'disetujui' => [
                'class' => 'bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-300 ring-1 ring-green-300/30 dark:ring-green-600/30',
                'icon' => '<svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>',
                'label' => 'Disetujui',
            ],
            'revisi' => [
                'class' => 'bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-300 ring-1 ring-red-300/30 dark:ring-red-600/30',
                'icon' => '<svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>',
                'label' => 'Revisi',
            ],
        ];

        $item = $map[$value] ?? [
            'class' => 'bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300 ring-1 ring-gray-300/30 dark:ring-gray-600/30',
            'icon' => '',
            'label' => e($value),
        ];

        return '<span class="inline-flex items-center gap-1.5 px-2.5 py-1 text-[11px] font-semibold rounded-lg ' . $item['class'] . '">'
            . $item['icon']
            . '<span>' . $item['label'] . '</span>'
            . '</span>';
    }
}
