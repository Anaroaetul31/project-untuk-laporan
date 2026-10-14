<?php

namespace App\Http\Controllers;

use App\Models\Divisi;
use App\Models\Employee;
use App\Models\Jabatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class JabatanController extends Controller
{
    public function __construct()
    {
        $this->ensureTableExists();
    }

    /**
     * Memastikan tabel jabatan ada dan memiliki data awal
     */
    private function ensureTableExists()
    {
        if (! Schema::hasTable('jabatan')) {
            Schema::create('jabatan', function ($table) {
                $table->id();
                $table->string('nama_jabatan', 100);
                $table->string('kode_jabatan', 50)->unique();
                $table->decimal('gaji_pokok', 15, 2)->default(0);
                $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
                $table->text('deskripsi')->nullable();
                $table->timestamps();
            });

            Jabatan::insert([
                [
                    'nama_jabatan' => 'Direktur Utama',
                    'kode_jabatan' => 'DIR-01',
                    'gaji_pokok' => 25000000,
                    'status' => 'aktif',
                    'deskripsi' => 'Pimpinan tertinggi operasional perusahaan',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'nama_jabatan' => 'Manager HRD & Personalia',
                    'kode_jabatan' => 'MGR-HR',
                    'gaji_pokok' => 12000000,
                    'status' => 'aktif',
                    'deskripsi' => 'Pengelola manajemen talenta dan administrasi kepegawaian',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'nama_jabatan' => 'Software Engineer',
                    'kode_jabatan' => 'ENG-01',
                    'gaji_pokok' => 9500000,
                    'status' => 'aktif',
                    'deskripsi' => 'Pengembangan dan pemeliharaan sistem aplikasi perusahaan',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'nama_jabatan' => 'Staf Keuangan',
                    'kode_jabatan' => 'FIN-02',
                    'gaji_pokok' => 6500000,
                    'status' => 'aktif',
                    'deskripsi' => 'Pencatatan transaksi dan pelaporan pembukuan keuangan',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'nama_jabatan' => 'Staf Operasional',
                    'kode_jabatan' => 'OPS-01',
                    'gaji_pokok' => 5500000,
                    'status' => 'aktif',
                    'deskripsi' => 'Pelaksana operasional harian kantor',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ]);
        }
    }

    /**
     * Menampilkan daftar jabatan
     */
    public function index(Request $request)
    {
        $query = Jabatan::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_jabatan', 'like', "%{$search}%")
                    ->orWhere('kode_jabatan', 'like', "%{$search}%")
                    ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('divisi')) {
            $query->where('divisi', $request->divisi);
        }

        $jabatans = $query->orderBy('nama_jabatan', 'asc')->paginate(10)->appends($request->query());

        // Hitung jumlah pegawai per jabatan
        $employeeCounts = Employee::selectRaw('position, count(*) as count')
            ->groupBy('position')
            ->pluck('count', 'position')
            ->toArray();

        foreach ($jabatans as $j) {
            $j->total_pegawai = $employeeCounts[$j->nama_jabatan] ?? 0;
        }

        $totalJabatan = Jabatan::count();
        $totalAktif = Jabatan::where('status', 'aktif')->count();
        $totalPegawai = Employee::count();
        $divisis = Divisi::where('status', 'aktif')->orderBy('nama_divisi', 'asc')->get();

        return view('hrd.jabatan', compact('jabatans', 'totalJabatan', 'totalAktif', 'totalPegawai', 'divisis'));
    }

    /**
     * Menyimpan jabatan baru
     */
    public function store(Request $request)
    {
        if ($request->has('gaji_pokok')) {
            $cleaned = preg_replace('/[^0-9]/', '', (string) $request->gaji_pokok);
            $request->merge(['gaji_pokok' => $cleaned !== '' ? $cleaned : 0]);
        }

        $validated = $request->validate([
            'nama_jabatan' => 'required|string|max:100',
            'kode_jabatan' => 'required|string|max:50|unique:jabatan,kode_jabatan',
            'divisi' => 'required|string|max:100',
            'gaji_pokok' => 'nullable|numeric|min:0',
            'status' => 'required|in:aktif,nonaktif',
            'deskripsi' => 'nullable|string|max:500',
        ], [
            'nama_jabatan.required' => 'Nama jabatan wajib diisi.',
            'kode_jabatan.required' => 'Kode jabatan wajib diisi.',
            'kode_jabatan.unique' => 'Kode jabatan ini sudah terdaftar.',
            'divisi.required' => 'Divisi wajib dipilih.',
            'status.required' => 'Status jabatan wajib dipilih.',
        ]);

        $validated['gaji_pokok'] = $validated['gaji_pokok'] ?? 0;

        Jabatan::create($validated);

        return redirect()->route('hrd.jabatan')->with('success', 'Jabatan baru berhasil ditambahkan.');
    }

    /**
     * Memperbarui data jabatan
     */
    public function update(Request $request, $id)
    {
        $jabatan = Jabatan::findOrFail($id);

        if ($request->has('gaji_pokok')) {
            $cleaned = preg_replace('/[^0-9]/', '', (string) $request->gaji_pokok);
            $request->merge(['gaji_pokok' => $cleaned !== '' ? $cleaned : 0]);
        }

        $validated = $request->validate([
            'nama_jabatan' => 'required|string|max:100',
            'kode_jabatan' => 'required|string|max:50|unique:jabatan,kode_jabatan,'.$jabatan->id,
            'divisi' => 'required|string|max:100',
            'gaji_pokok' => 'nullable|numeric|min:0',
            'status' => 'required|in:aktif,nonaktif',
            'deskripsi' => 'nullable|string|max:500',
        ], [
            'nama_jabatan.required' => 'Nama jabatan wajib diisi.',
            'kode_jabatan.required' => 'Kode jabatan wajib diisi.',
            'kode_jabatan.unique' => 'Kode jabatan ini sudah digunakan jabatan lain.',
            'divisi.required' => 'Divisi wajib dipilih.',
            'status.required' => 'Status jabatan wajib dipilih.',
        ]);

        $oldName = $jabatan->nama_jabatan;
        $validated['gaji_pokok'] = $validated['gaji_pokok'] ?? 0;

        $jabatan->update($validated);

        // Jika nama jabatan diubah, perbarui juga pegawai terkait agar sinkron
        if ($oldName !== $validated['nama_jabatan']) {
            Employee::where('position', $oldName)->update(['position' => $validated['nama_jabatan']]);
        }

        return redirect()->route('hrd.jabatan')->with('success', 'Data jabatan berhasil diperbarui.');
    }

    /**
     * Menghapus jabatan
     */
    public function destroy($id)
    {
        $jabatan = Jabatan::findOrFail($id);

        $terkait = Employee::where('position', $jabatan->nama_jabatan)->count();
        if ($terkait > 0) {
            return redirect()->route('hrd.jabatan')->with('error', "Jabatan '{$jabatan->nama_jabatan}' masih digunakan oleh {$terkait} pegawai. Harap mutasi pegawai terlebih dahulu sebelum menghapus.");
        }

        $jabatan->delete();

        return redirect()->route('hrd.jabatan')->with('success', 'Jabatan berhasil dihapus.');
    }

    /**
     * Export data jabatan ke CSV / Excel
     */
    public function export()
    {
        $jabatans = Jabatan::orderBy('nama_jabatan', 'asc')->get();

        $employeeCounts = Employee::selectRaw('position, count(*) as count')
            ->groupBy('position')
            ->pluck('count', 'position')
            ->toArray();

        $filename = 'data_jabatan_'.date('Y-m-d_His').'.csv';
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $callback = function () use ($jabatans, $employeeCounts) {
            $file = fopen('php://output', 'w');

            // UTF-8 BOM untuk Microsoft Excel agar terbaca rapi
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));

            fputcsv($file, ['No', 'Nama Jabatan', 'Kode Jabatan', 'Divisi', 'Estimasi Gaji Pokok (Rp)', 'Status', 'Jumlah Pegawai', 'Deskripsi']);

            $no = 1;
            foreach ($jabatans as $item) {
                fputcsv($file, [
                    $no++,
                    $item->nama_jabatan,
                    $item->kode_jabatan,
                    $item->divisi ?? '-',
                    number_format($item->gaji_pokok, 0, ',', '.'),
                    ucfirst($item->status),
                    $employeeCounts[$item->nama_jabatan] ?? 0,
                    $item->deskripsi ?? '-',
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
