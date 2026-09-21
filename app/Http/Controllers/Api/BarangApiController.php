<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use Illuminate\Http\Request;

class BarangApiController extends Controller
{
    /**
     * Mengembalikan daftar semua barang untuk ditarik oleh Projek Lain.
     */
    public function index(Request $request)
    {
        $query = Barang::with(['satuanRel', 'tipeRel']);

        if ($request->filled('search')) {
            $query->where('nama_barang', 'like', '%' . $request->search . '%')
                  ->orWhere('kode_barang', 'like', '%' . $request->search . '%');
        }

        $perPage = $request->input('per_page', 15);
        $paginator = $query->paginate($perPage);

        $formattedData = $paginator->map(function ($barang) {
            return [
                'id' => $barang->id,
                'kode_barang' => $barang->kode_barang,
                'nama_barang' => $barang->nama_barang,
                'kategori_id' => $barang->tipe_barang_id, // Assuming tipe_barang is the category
                'kategori_nama' => $barang->tipeRel->nama_tipe ?? '-',
                'stok' => $barang->total_stok,
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $formattedData,
            'meta' => [
                'current_page' => $paginator->currentPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
                'last_page' => $paginator->lastPage(),
            ]
        ]);
    }

    /**
     * Mengembalikan detail satu barang.
     */
    public function show($id)
    {
        $barang = Barang::with(['satuanRel', 'tipeRel'])->find($id);

        if (!$barang) {
            return response()->json([
                'success' => false,
                'message' => 'Barang tidak ditemukan.'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $barang->id,
                'kode_barang' => $barang->kode_barang,
                'nama_barang' => $barang->nama_barang,
                'kategori_id' => $barang->tipe_barang_id,
                'kategori_nama' => $barang->tipeRel->nama_tipe ?? '-',
                'stok' => $barang->total_stok,
            ]
        ]);
    }
}
