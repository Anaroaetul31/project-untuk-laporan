<?php

namespace App\Http\Controllers;

use App\Models\KategoriBarang;
use Illuminate\Http\Request;

class KategoriBarangController extends Controller
{
    /**
     * Display listing of categories
     */
    public function index(Request $request)
    {
        $totalKategori = KategoriBarang::count();
        $totalBarangTerkategori = \App\Models\Barang::whereNotNull('kategori_barang_id')->count();
        return view('kategori_barang.index', compact('totalKategori', 'totalBarangTerkategori'));
    }

    /**
     * Get JSON data for DataTables
     */
    public function getDataJson(Request $request)
    {
        $query = KategoriBarang::withCount('barangs');

        if ($request->filled('search') && isset($request->search['value'])) {
            $search = trim($request->search['value']);
            $query->where(function ($q) use ($search) {
                $q->where('nama_kategori', 'like', "%{$search}%")
                  ->orWhere('kode_kategori', 'like', "%{$search}%")
                  ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        $totalRecords = KategoriBarang::count();
        $totalFiltered = $query->count();

        // Order logic
        if ($request->has('order')) {
            $orderColumnIndex = $request->order[0]['column'];
            $orderDir = $request->order[0]['dir'];
            $columns = ['id', 'kode_kategori', 'nama_kategori', 'barangs_count', 'deskripsi', 'id'];

            if (isset($columns[$orderColumnIndex]) && $columns[$orderColumnIndex] !== 'id') {
                $query->orderBy($columns[$orderColumnIndex], $orderDir);
            } else {
                $query->orderBy('id', 'desc');
            }
        } else {
            $query->orderBy('id', 'desc');
        }

        $start = $request->input('start', 0);
        $length = $request->input('length', 10);
        $data = $query->skip($start)->take($length)->get();

        $rows = [];
        $no = $start + 1;
        foreach ($data as $item) {
            $rows[] = [
                'no' => $no++,
                'id' => $item->id,
                'kode_kategori' => $item->kode_kategori ?? '-',
                'nama_kategori' => $item->nama_kategori,
                'deskripsi' => $item->deskripsi ?? '-',
                'total_barang' => $item->barangs_count,
            ];
        }

        return response()->json([
            'draw' => intval($request->input('draw')),
            'recordsTotal' => $totalRecords,
            'recordsFiltered' => $totalFiltered,
            'data' => $rows,
        ]);
    }

    /**
     * Store a newly created category
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kategori' => 'required|string|max:255',
            'kode_kategori' => 'nullable|string|max:50|unique:kategori_barangs,kode_kategori',
            'deskripsi'     => 'nullable|string',
        ], [
            'nama_kategori.required' => 'Nama kategori wajib diisi.',
            'kode_kategori.unique'   => 'Kode kategori sudah digunakan.',
        ]);

        KategoriBarang::create($validated);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Kategori barang berhasil ditambahkan.'
            ]);
        }

        return redirect()->route('kategori_barang.index')->with('success', 'Kategori barang berhasil ditambahkan.');
    }

    /**
     * Get single category for edit modal
     */
    public function show($id)
    {
        $kategori = KategoriBarang::findOrFail($id);
        return response()->json([
            'success' => true,
            'data'    => $kategori
        ]);
    }

    /**
     * Update existing category
     */
    public function update(Request $request, $id)
    {
        $kategori = KategoriBarang::findOrFail($id);

        $validated = $request->validate([
            'nama_kategori' => 'required|string|max:255',
            'kode_kategori' => 'nullable|string|max:50|unique:kategori_barangs,kode_kategori,' . $id,
            'deskripsi'     => 'nullable|string',
        ], [
            'nama_kategori.required' => 'Nama kategori wajib diisi.',
            'kode_kategori.unique'   => 'Kode kategori sudah digunakan.',
        ]);

        $kategori->update($validated);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Kategori barang berhasil diperbarui.'
            ]);
        }

        return redirect()->route('kategori_barang.index')->with('success', 'Kategori barang berhasil diperbarui.');
    }

    /**
     * Delete category
     */
    public function destroy(Request $request, $id)
    {
        $kategori = KategoriBarang::findOrFail($id);
        $kategori->delete();

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Kategori barang berhasil dihapus.'
            ]);
        }

        return redirect()->route('kategori_barang.index')->with('success', 'Kategori barang berhasil dihapus.');
    }
}
