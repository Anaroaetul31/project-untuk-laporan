<?php

namespace App\Http\Controllers;

use App\Models\Position;
use Illuminate\Http\Request;

class PositionController extends Controller
{
    public function index(Request $request)
    {
        $query = Position::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_jabatan', 'like', "%{$search}%")
                    ->orWhere('kode_jabatan', 'like', "%{$search}%")
                    ->orWhere('divisi', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', ucfirst($request->status));
        }

        $positions = $query->latest()->get();
        $totalAktif = Position::where('status', 'Aktif')->count();

        return view('hrd.jabatan', compact('positions', 'totalAktif'));
    }

    public function create()
    {
        return view('hrd.jabatan-create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_jabatan' => 'required|string|max:255',
            'kode_jabatan' => 'required|string|max:50|unique:jabatan,kode_jabatan',
            'divisi' => 'required|string|max:255',
            'status' => 'required|in:Aktif,Nonaktif',
            'deskripsi' => 'nullable|string',
            'gaji_pokok' => 'required|numeric|min:0',
            'tunjangan' => 'required|numeric|min:0',
        ], [
            'nama_jabatan.required' => 'Nama jabatan wajib diisi.',
            'kode_jabatan.required' => 'Kode jabatan wajib diisi.',
            'kode_jabatan.unique' => 'Kode jabatan sudah digunakan.',
            'divisi.required' => 'Divisi wajib dipilih.',
            'gaji_pokok.required' => 'Gaji pokok wajib diisi.',
            'tunjangan.required' => 'Tunjangan wajib diisi.',
        ]);

        Position::create($validated);

        return redirect()->route('hrd.jabatan')->with('success', 'Data jabatan berhasil ditambahkan.');
    }

    public function destroy($id)
    {
        $position = Position::findOrFail($id);
        $position->delete();

        return redirect()->route('hrd.jabatan')->with('success', 'Data jabatan berhasil dihapus.');
    }
}
