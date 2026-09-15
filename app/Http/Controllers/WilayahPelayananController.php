<?php

namespace App\Http\Controllers;

use App\Models\WilayahPelayanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WilayahPelayananController extends Controller
{
    /**
     * Display a listing of the resource.
     * Super Admin: sees all wilayah.
     * Others: sees only their own assigned wilayah.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $isSuperAdmin = $user->hasRole('Super Admin');

        if ($isSuperAdmin) {
            $query = WilayahPelayanan::query();
            if ($request->filled('search')) {
                $search = trim($request->search);
                $query->where('nama_wilayah', 'like', "%{$search}%");
            }
            $wilayahs = $query->orderBy('created_at', 'desc')->get();
        } else {
            $wilayahId = $user->wilayah_pelayanan_id;
            $wilayahs = $wilayahId
                ? WilayahPelayanan::where('id', $wilayahId)->get()
                : collect();
        }

        return view('wilayah_pelayanan.index', compact('wilayahs', 'isSuperAdmin'));
    }

    /**
     * Store a newly created resource in storage.
     * Only Super Admin can create.
     */
    public function store(Request $request)
    {
        abort_unless(Auth::user()->hasRole('Super Admin'), 403, 'Akses ditolak.');

        $request->validate([
            'nama_wilayah' => 'required|string|max:255',
            'keterangan' => 'nullable|string',
        ]);

        WilayahPelayanan::create([
            'nama_wilayah' => $request->nama_wilayah,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->route('wilayah_pelayanan.index')->with('success', 'Wilayah pelayanan berhasil ditambahkan!');
    }

    /**
     * Update the specified resource in storage.
     * Only Super Admin can update.
     */
    public function update(Request $request, string $id)
    {
        abort_unless(Auth::user()->hasRole('Super Admin'), 403, 'Akses ditolak.');

        $request->validate([
            'nama_wilayah' => 'required|string|max:255',
            'keterangan' => 'nullable|string',
        ]);

        $wilayah = WilayahPelayanan::findOrFail($id);
        $wilayah->update([
            'nama_wilayah' => $request->nama_wilayah,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->route('wilayah_pelayanan.index')->with('success', 'Wilayah pelayanan berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     * Only Super Admin can delete.
     */
    public function destroy(string $id)
    {
        abort_unless(Auth::user()->hasRole('Super Admin'), 403, 'Akses ditolak.');

        $wilayah = WilayahPelayanan::findOrFail($id);
        $wilayah->delete();

        return redirect()->route('wilayah_pelayanan.index')->with('success', 'Wilayah pelayanan berhasil dihapus!');
    }
}