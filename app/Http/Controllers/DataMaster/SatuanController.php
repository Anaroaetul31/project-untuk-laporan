<?php

namespace App\Http\Controllers\dataMaster;

use App\Models\Satuan;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;

class SatuanController extends Controller
{
    public function index()
    {
        return view('satuan.index');
    }

    public function getData()
    {
        $satuans = Satuan::select(['id', 'nama_satuan']);

        return DataTables::of($satuans)
            ->addIndexColumn()
            ->addColumn('aksi', function ($row) {
                return '
                            <div class="flex items-center justify-start gap-2">
                                <button onclick="editSatuan(' . $row->id . ')" class="p-1.5 text-primary-400 hover:text-primary-900 dark:hover:text-white cursor-pointer" title="Edit">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </button>
                                <button onclick="deleteSatuan(' . $row->id . ', \'' . addslashes($row->nama_satuan) . '\')" class="p-1.5 text-red-500 hover:text-red-600 cursor-pointer" title="Hapus">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-16v1a3 3 0 01-6 0V4m6 0h1.5m-9 0H5" />
                                    </svg>
                                </button>
                            </div>
                        ';
            })
            ->rawColumns(['aksi'])
            ->make(true);
    }

    public function create()
    {
        return view('satuan.form');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_satuan' => 'required|string|max:255|unique:satuans,nama_satuan'
        ]);

        if ($validator->fails()) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => $validator->errors()->first()
                ], 422);
            }
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            DB::beginTransaction();

            $satuan = Satuan::create([
                'nama_satuan' => $request->nama_satuan
            ]);

            if (function_exists('activity')) {
                activity()
                    ->performedOn($satuan)
                    ->causedBy(auth()->user())
                    ->log('Menambah data satuan: ' . $satuan->nama_satuan);
            }

            DB::commit();
            
            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Data satuan berhasil ditambahkan.'
                ]);
            }
            return redirect()->route('data-master.satuan.index')->with('success', 'Data satuan berhasil ditambahkan.');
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

    public function show($id)
    {
        try {
            $satuan = Satuan::findOrFail($id);
            return response()->json([
                'success' => true,
                'data' => $satuan
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Data satuan tidak ditemukan'
            ], 404);
        }
    }

    public function edit($id)
    {
        $satuan = Satuan::findOrFail($id);
        return view('satuan.form', compact('satuan'));
    }

    public function update(Request $request, $id)
    {
        $satuan = Satuan::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'nama_satuan' => 'required|string|max:255|unique:satuans,nama_satuan,' . $id
        ]);

        if ($validator->fails()) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => $validator->errors()->first()
                ], 422);
            }
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            DB::beginTransaction();

            $satuan->update([
                'nama_satuan' => $request->nama_satuan
            ]);

            if (function_exists('activity')) {
                activity()
                    ->performedOn($satuan)
                    ->causedBy(auth()->user())
                    ->log('Memperbarui data satuan: ' . $satuan->nama_satuan);
            }

            DB::commit();
            
            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Data satuan berhasil diperbarui.'
                ]);
            }
            return redirect()->route('data-master.satuan.index')->with('success', 'Data satuan berhasil diperbarui.');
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

    public function destroy(Request $request, $id)
    {
        try {
            DB::beginTransaction();
            
            $satuan = Satuan::findOrFail($id);
            $nama = $satuan->nama_satuan;
            
            $satuan->delete();

            if (function_exists('activity')) {
                activity()
                    ->causedBy(auth()->user())
                    ->log('Menghapus data satuan: ' . $nama);
            }

            DB::commit();
            
            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Data satuan berhasil dihapus.'
                ]);
            }
            return redirect()->route('data-master.satuan.index')->with('success', 'Data satuan berhasil dihapus.');
        } catch (\Exception $e) {
            DB::rollBack();
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data satuan tidak dapat dihapus karena sedang digunakan.'
                ], 500);
            }
            return redirect()->route('data-master.satuan.index')->with('error', 'Data satuan tidak dapat dihapus karena sedang digunakan.');
        }
    }
}
