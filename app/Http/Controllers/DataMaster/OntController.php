<?php

namespace App\Http\Controllers\DataMaster;

use App\Http\Controllers\Controller;
use App\Models\Ont;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class OntController extends Controller
{
    public function index()
    {
        return view('data_master.ont.index');
    }

    public function getData(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data = Ont::select(['id', 'nama']);

                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('aksi', function ($row) {
                        return '
                            <div class="flex items-center justify-center gap-2">
                                <button onclick="editOnt(' . $row->id . ')" class="p-1.5 text-primary-400 hover:text-primary-900 dark:hover:text-white cursor-pointer">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </button>
                                <button onclick="deleteOnt(' . $row->id . ', \'' . addslashes($row->nama) . '\')" class="p-1.5 text-primary-400 hover:text-red-500 cursor-pointer">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                            </div>
                        ';
                    })
                    ->rawColumns(['aksi'])
                    ->make(true);
            }
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat mengambil data: ' . $e->getMessage()
            ], 500);
        }
    }

    public function store(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'nama' => 'required|string|max:255',
            ], [
                'nama.required' => 'Nama ONT wajib diisi',
                'nama.max' => 'Nama ONT maksimal 255 karakter',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => $validator->errors()->first()
                ], 422);
            }

            DB::beginTransaction();

            $ont = Ont::create([
                'nama' => $request->nama
            ]);

            activity()
                ->performedOn($ont)
                ->causedBy(auth()->user())
                ->withProperties(['attributes' => $ont->toArray()])
                ->log('Menambahkan ONT baru: ' . $ont->nama);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'ONT berhasil ditambahkan'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menyimpan data: ' . $e->getMessage()
            ], 500);
        }
    }

    public function show($id)
    {
        try {
            $ont = Ont::findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => $ont
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'ONT tidak ditemukan'
            ], 404);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $ont = Ont::findOrFail($id);

            $validator = Validator::make($request->all(), [
                'nama' => 'required|string|max:255',
            ], [
                'nama.required' => 'Nama ONT wajib diisi',
                'nama.max' => 'Nama ONT maksimal 255 karakter',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => $validator->errors()->first()
                ], 422);
            }

            DB::beginTransaction();

            $old_data = $ont->toArray();

            $ont->update([
                'nama' => $request->nama
            ]);

            activity()
                ->performedOn($ont)
                ->causedBy(auth()->user())
                ->withProperties([
                    'old' => $old_data,
                    'attributes' => $ont->toArray()
                ])
                ->log('Mengubah ONT: ' . $ont->nama);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'ONT berhasil diperbarui'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat memperbarui data: ' . $e->getMessage()
            ], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $ont = Ont::findOrFail($id);
            $ont_nama = $ont->nama;

            DB::beginTransaction();

            activity()
                ->performedOn($ont)
                ->causedBy(auth()->user())
                ->withProperties(['old' => $ont->toArray()])
                ->log('Menghapus ONT: ' . $ont_nama);

            $ont->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'ONT berhasil dihapus'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menghapus data: ' . $e->getMessage()
            ], 500);
        }
    }
}
