<?php

namespace App\Http\Controllers\DataMaster;

use App\Http\Controllers\Controller;
use App\Models\KategoriBarang;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class KategoriBarangController extends Controller
{
    public function index()
    {
        try {
            return view('data_master.barang.kategori');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function getData()
    {
        try {
            $kategoris = KategoriBarang::select(['id', 'nama_kategori']);

            return DataTables::of($kategoris)
                ->addIndexColumn()
                ->addColumn('action', function ($row) {
                    $btn = '<div class="flex items-center justify-center gap-2">';
                    $btn .= '<button onclick="editKategori(' . $row->id . ', \'' . htmlspecialchars($row->nama_kategori, ENT_QUOTES) . '\')" class="text-white bg-amber-500 hover:bg-amber-600 focus:ring-4 focus:ring-amber-300 font-medium rounded-lg text-sm p-2 text-center inline-flex items-center dark:bg-amber-600 dark:hover:bg-amber-700 dark:focus:ring-amber-800 transition-colors tooltip" data-tip="Edit">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                            </button>';
                    $btn .= '<button type="button" onclick="deleteKategori(' . $row->id . ')" class="text-white bg-red-600 hover:bg-red-700 focus:ring-4 focus:ring-red-300 font-medium rounded-lg text-sm p-2 text-center inline-flex items-center dark:bg-red-600 dark:hover:bg-red-700 dark:focus:ring-red-900 transition-colors tooltip" data-tip="Hapus">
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
            'nama_kategori' => 'required|string|max:255|unique:master_kategori_barangs,nama_kategori'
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

            $kategori = KategoriBarang::create($request->only('nama_kategori'));

            if (function_exists('activity')) {
                activity()
                    ->performedOn($kategori)
                    ->causedBy(auth()->user())
                    ->log('Menambah kategori barang: ' . $kategori->nama_kategori);
            }

            DB::commit();
            
            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Kategori barang berhasil ditambahkan.'
                ]);
            }
            
            return redirect()->route('data-master.barang.kategori.index')->with('success', 'Kategori barang berhasil ditambahkan.');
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
        $kategori = KategoriBarang::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'nama_kategori' => 'required|string|max:255|unique:master_kategori_barangs,nama_kategori,' . $id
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

            $kategori->update($request->only('nama_kategori'));

            if (function_exists('activity')) {
                activity()
                    ->performedOn($kategori)
                    ->causedBy(auth()->user())
                    ->log('Memperbarui kategori barang: ' . $kategori->nama_kategori);
            }

            DB::commit();
            
            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Kategori barang berhasil diperbarui.'
                ]);
            }
            
            return redirect()->route('data-master.barang.kategori.index')->with('success', 'Kategori barang berhasil diperbarui.');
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

            $kategori = KategoriBarang::findOrFail($id);
            $nama = $kategori->nama_kategori;

            $kategori->delete();

            if (function_exists('activity')) {
                activity()
                    ->causedBy(auth()->user())
                    ->log('Menghapus kategori barang: ' . $nama);
            }

            DB::commit();
            return response()->json(['success' => true, 'message' => 'Kategori barang berhasil dihapus!']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Kategori tidak dapat dihapus karena masih memiliki barang terkait atau terjadi kesalahan.'
            ], 500);
        }
    }
}
