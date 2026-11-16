<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use Illuminate\Http\Request;

class BarangApiController extends Controller
{
    /**
     * Mengembalikan daftar semua barang untuk ditarik oleh Projek Lain.
     * Catatan: respons memakai kolom asli (satuan string, tipe_item enum).
     * Kategori diambil dari relasi kategori_barangs — konsumen (corp-fbt)
     * memakai kategori_nama untuk memetakan master kategorinya.
     */
    public function index(Request $request)
    {
        $query = Barang::with('kategori');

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
                'satuan' => $barang->satuan,
                'tipe_item' => $barang->tipe_item,
                'kategori_id' => $barang->kategori_barang_id,
                'kategori_nama' => $barang->kategori?->nama_kategori,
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
        $barang = Barang::with('kategori')->find($id);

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
                'satuan' => $barang->satuan,
                'tipe_item' => $barang->tipe_item,
                'kategori_id' => $barang->kategori_barang_id,
                'kategori_nama' => $barang->kategori?->nama_kategori,
                'stok' => $barang->total_stok,
            ]
        ]);
    }
}
