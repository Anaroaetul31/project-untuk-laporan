<?php

namespace App\Http\Controllers;

use App\Models\Divisi;
use App\Models\Employee;
use Illuminate\Http\Request;

class DivisiController extends Controller
{
    /**
     * Menampilkan daftar divisi
     */
    public function index(Request $request)
    {
        $query = Divisi::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_divisi', 'like', "%{$search}%")
                    ->orWhere('kode_divisi', 'like', "%{$search}%")
                    ->orWhere('kepala_divisi', 'like', "%{$search}%")
                    ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $divisis = $query->orderBy('nama_divisi', 'asc')->paginate(10)->appends($request->query());

        // Hitung jumlah pegawai per divisi
        $employeeCounts = Employee::selectRaw('department, count(*) as count')
            ->whereNotNull('department')
            ->groupBy('department')
            ->pluck('count', 'department')
            ->toArray();

        foreach ($divisis->items() as $divisi) {
            $divisi->total_pegawai = $employeeCounts[$divisi->nama_divisi] ?? 0;
        }

        $totalDivisi = Divisi::count();
        $totalAktif = Divisi::where('status', 'aktif')->count();
        $totalPegawai = Employee::count();

        return view('hrd.divisi', compact('divisis', 'totalDivisi', 'totalAktif', 'totalPegawai'));
    }

    /**
     * Menyimpan divisi baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_divisi' => 'required|string|max:100',
            'kode_divisi' => 'required|string|max:50|unique:divisi,kode_divisi',
            'kepala_divisi' => 'nullable|string|max:100',
            'status' => 'required|in:aktif,nonaktif',
            'deskripsi' => 'nullable|string|max:500',
        ], [
            'nama_divisi.required' => 'Nama divisi wajib diisi.',
            'kode_divisi.required' => 'Kode divisi wajib diisi.',
            'kode_divisi.unique' => 'Kode divisi ini sudah terdaftar.',
            'status.required' => 'Status divisi wajib dipilih.',
        ]);

        Divisi::create($validated);

        return redirect()->route('hrd.divisi')->with('success', 'Divisi baru berhasil ditambahkan.');
    }

    /**
     * Memperbarui data divisi
     */
    public function update(Request $request, $id)
    {
        $divisi = Divisi::findOrFail($id);

        $validated = $request->validate([
            'nama_divisi' => 'required|string|max:100',
            'kode_divisi' => 'required|string|max:50|unique:divisi,kode_divisi,'.$divisi->id,
            'kepala_divisi' => 'nullable|string|max:100',
            'status' => 'required|in:aktif,nonaktif',
            'deskripsi' => 'nullable|string|max:500',
        ], [
            'nama_divisi.required' => 'Nama divisi wajib diisi.',
            'kode_divisi.required' => 'Kode divisi wajib diisi.',
            'kode_divisi.unique' => 'Kode divisi ini sudah digunakan divisi lain.',
            'status.required' => 'Status divisi wajib dipilih.',
        ]);

        $oldName = $divisi->nama_divisi;

        $divisi->update($validated);

        // Jika nama divisi diubah, perbarui juga pegawai terkait agar sinkron
        if ($oldName !== $validated['nama_divisi']) {
            Employee::where('department', $oldName)->update(['department' => $validated['nama_divisi']]);
        }

        return redirect()->route('hrd.divisi')->with('success', 'Data divisi berhasil diperbarui.');
    }

    /**
     * Menghapus divisi
     */
    public function destroy($id)
    {
        $divisi = Divisi::findOrFail($id);

        $terkait = Employee::where('department', $divisi->nama_divisi)->count();
        if ($terkait > 0) {
            return redirect()->route('hrd.divisi')->with('error', "Divisi '{$divisi->nama_divisi}' masih memiliki {$terkait} pegawai. Harap pindahkan pegawai terlebih dahulu sebelum menghapus divisi.");
        }

        $divisi->delete();

        return redirect()->route('hrd.divisi')->with('success', 'Divisi berhasil dihapus.');
    }

    /**
     * Export data divisi ke CSV / Excel
     */
    public function export()
    {
        $divisis = Divisi::orderBy('nama_divisi', 'asc')->get();

        $employeeCounts = Employee::selectRaw('department, count(*) as count')
            ->whereNotNull('department')
            ->groupBy('department')
            ->pluck('count', 'department')
            ->toArray();

        $filename = 'data_divisi_'.date('Y-m-d_His').'.csv';
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $callback = function () use ($divisis, $employeeCounts) {
            $file = fopen('php://output', 'w');

            // UTF-8 BOM untuk Microsoft Excel agar terbaca rapi
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));

            fputcsv($file, ['No', 'Nama Divisi', 'Kode Divisi', 'Kepala Divisi', 'Status', 'Jumlah Pegawai', 'Deskripsi']);

            $no = 1;
            foreach ($divisis as $item) {
                fputcsv($file, [
                    $no++,
                    $item->nama_divisi,
                    $item->kode_divisi,
                    $item->kepala_divisi ?? '-',
                    ucfirst($item->status),
                    $employeeCounts[$item->nama_divisi] ?? 0,
                    $item->deskripsi ?? '-',
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
