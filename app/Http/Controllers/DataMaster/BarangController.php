<?php

namespace App\Http\Controllers\DataMaster;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\KategoriBarang;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class BarangController extends Controller
{
    public function index()
    {
        try {
            $kategoris = KategoriBarang::orderBy('nama_kategori')->get();
            return view('data_master.barang.index', compact('kategoris'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function getData()
    {
        try {
            $barangs = Barang::with('kategoriBarang')->select('master_barangs.*');
            
            return DataTables::of($barangs)
                ->addIndexColumn()
                ->addColumn('kategori', function ($row) {
                    return $row->kategoriBarang ? $row->kategoriBarang->nama_kategori : '-';
                })
                ->addColumn('action', function ($row) {
                    $btn = '<div class="flex items-center justify-center gap-2">';
                    $btn .= '<button onclick="editBarang(' . $row->id . ', \'' . htmlspecialchars($row->kode_barang, ENT_QUOTES) . '\', \'' . htmlspecialchars($row->nama_barang, ENT_QUOTES) . '\', ' . ($row->kategori_barang_id ?? 'null') . ', ' . $row->stok_sekarang . ')" class="text-white bg-amber-500 hover:bg-amber-600 focus:ring-4 focus:ring-amber-300 font-medium rounded-lg text-sm p-2 text-center inline-flex items-center dark:bg-amber-600 dark:hover:bg-amber-700 dark:focus:ring-amber-800 transition-colors tooltip" data-tip="Edit">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                            </button>';
                    $btn .= '<button type="button" onclick="deleteBarang(' . $row->id . ')" class="text-white bg-red-600 hover:bg-red-700 focus:ring-4 focus:ring-red-300 font-medium rounded-lg text-sm p-2 text-center inline-flex items-center dark:bg-red-600 dark:hover:bg-red-700 dark:focus:ring-red-900 transition-colors tooltip" data-tip="Hapus">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            </button>';
                    $btn .= '</div>';
                    return $btn;
                })
                ->rawColumns(['action'])
                ->make(true);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Terjadi kesalahan: ' . $e->getMessage()], 500);
        }
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'kode_barang' => 'required|string|max:50|unique:master_barangs,kode_barang',
            'kategori_barang_id' => 'required|exists:master_kategori_barangs,id',
            'nama_barang' => 'required|string|max:255',
            'stok_sekarang' => 'required|integer|min:0'
        ]);

        if ($validator->fails()) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'errors' => $validator->errors()
                ], 422);
            }
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            DB::beginTransaction();

            $barang = Barang::create($request->only(['kode_barang', 'kategori_barang_id', 'nama_barang', 'stok_sekarang']));

            if (function_exists('activity')) {
                activity()
                    ->performedOn($barang)
                    ->causedBy(auth()->user())
                    ->log('Menambah barang: ' . $barang->nama_barang);
            }

            DB::commit();
            
            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Barang berhasil ditambahkan.'
                ]);
            }
            
            return redirect()->route('data-master.barang.index')->with('success', 'Barang berhasil ditambahkan.');
        } catch (\Exception $e) {
            DB::rollBack();
            
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Terjadi kesalahan: ' . $e->getMessage()
                ], 500);
            }
            
            return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        $barang = Barang::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'kode_barang' => 'required|string|max:50|unique:master_barangs,kode_barang,' . $id,
            'kategori_barang_id' => 'required|exists:master_kategori_barangs,id',
            'nama_barang' => 'required|string|max:255',
            'stok_sekarang' => 'required|integer|min:0'
        ]);

        if ($validator->fails()) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'errors' => $validator->errors()
                ], 422);
            }
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            DB::beginTransaction();

            $barang->update($request->only(['kode_barang', 'kategori_barang_id', 'nama_barang', 'stok_sekarang']));

            if (function_exists('activity')) {
                activity()
                    ->performedOn($barang)
                    ->causedBy(auth()->user())
                    ->log('Memperbarui barang: ' . $barang->nama_barang);
            }

            DB::commit();
            
            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Barang berhasil diperbarui.'
                ]);
            }
            
            return redirect()->route('data-master.barang.index')->with('success', 'Barang berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();
            
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Terjadi kesalahan: ' . $e->getMessage()
                ], 500);
            }
            
            return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            DB::beginTransaction();

            $barang = Barang::findOrFail($id);
            $nama = $barang->nama_barang;

            $barang->delete();

            if (function_exists('activity')) {
                activity()
                    ->causedBy(auth()->user())
                    ->log('Menghapus barang: ' . $nama);
            }

            DB::commit();
            return response()->json(['success' => true, 'message' => 'Barang berhasil dihapus!']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Barang tidak dapat dihapus atau terjadi kesalahan.'
            ], 500);
        }
    }
}
