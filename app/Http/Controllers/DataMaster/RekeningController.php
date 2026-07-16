<?php

namespace App\Http\Controllers\DataMaster;

use App\Http\Controllers\Controller;
use App\Models\Rekening;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class RekeningController extends Controller
{
    public function index()
    {
        try {
            return view('data_master.rekening.index');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function getData()
    {
        try {
            $rekenings = Rekening::select(['id', 'nomor_rekening', 'atas_nama', 'nomor_va', 'tipe', 'is_active']);

            return DataTables::of($rekenings)
                ->addIndexColumn()
                ->addColumn('action', function ($row) {
                    $btn = '<div class="flex items-center justify-center gap-2">';
                    $btn .= '<button onclick="editRekening(' . $row->id . ', \'' . htmlspecialchars($row->nomor_rekening, ENT_QUOTES) . '\', \'' . htmlspecialchars($row->atas_nama, ENT_QUOTES) . '\', \'' . htmlspecialchars($row->nomor_va ?? '', ENT_QUOTES) . '\', \'' . htmlspecialchars($row->tipe, ENT_QUOTES) . '\', ' . ($row->is_active ? '1' : '0') . ')" class="text-white bg-amber-500 hover:bg-amber-600 focus:ring-4 focus:ring-amber-300 font-medium rounded-lg text-sm p-2 text-center inline-flex items-center dark:bg-amber-600 dark:hover:bg-amber-700 dark:focus:ring-amber-800 transition-colors tooltip" data-tip="Edit">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                            </button>';
                    $btn .= '<button type="button" onclick="deleteRekening(' . $row->id . ')" class="text-white bg-red-600 hover:bg-red-700 focus:ring-4 focus:ring-red-300 font-medium rounded-lg text-sm p-2 text-center inline-flex items-center dark:bg-red-600 dark:hover:bg-red-700 dark:focus:ring-red-900 transition-colors tooltip" data-tip="Hapus">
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

    public function create()
    {
        try {
            return view('data_master.rekening.form');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nomor_rekening' => 'required|string|max:255',
            'atas_nama' => 'required|string|max:255',
            'nomor_va' => 'nullable|string|max:255',
            'tipe' => 'required|in:Dinas,Umum PPN,Umum Non PPN',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            DB::beginTransaction();

            $rekening = Rekening::create([
                'nomor_rekening' => $request->nomor_rekening,
                'atas_nama' => $request->atas_nama,
                'nomor_va' => $request->nomor_va,
                'tipe' => $request->tipe,
                'is_active' => $request->boolean('is_active', true),
            ]);

            if (function_exists('activity')) {
                activity()
                    ->performedOn($rekening)
                    ->causedBy(auth()->user())
                    ->log('Menambah data rekening: ' . $rekening->nomor_rekening);
            }

            DB::commit();
            return redirect()->route('data-master.rekening.index')->with('success', 'Data rekening berhasil ditambahkan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        try {
            $rekening = Rekening::findOrFail($id);
            return view('data_master.rekening.form', compact('rekening'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        $rekening = Rekening::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'nomor_rekening' => 'required|string|max:255',
            'atas_nama' => 'required|string|max:255',
            'nomor_va' => 'nullable|string|max:255',
            'tipe' => 'required|in:Dinas,Umum PPN,Umum Non PPN',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            DB::beginTransaction();

            $rekening->update([
                'nomor_rekening' => $request->nomor_rekening,
                'atas_nama' => $request->atas_nama,
                'nomor_va' => $request->nomor_va,
                'tipe' => $request->tipe,
                'is_active' => $request->boolean('is_active', true),
            ]);

            if (function_exists('activity')) {
                activity()
                    ->performedOn($rekening)
                    ->causedBy(auth()->user())
                    ->log('Memperbarui data rekening: ' . $rekening->nomor_rekening);
            }

            DB::commit();
            return redirect()->route('data-master.rekening.index')->with('success', 'Data rekening berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            DB::beginTransaction();

            $rekening = Rekening::findOrFail($id);
            $norek = $rekening->nomor_rekening;

            $rekening->delete();

            if (function_exists('activity')) {
                activity()
                    ->performedOn($rekening)
                    ->causedBy(auth()->user())
                    ->log('Menghapus data rekening: ' . $norek);
            }

            DB::commit();
            return response()->json(['success' => true, 'message' => 'Data rekening berhasil dihapus!']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus data rekening: ' . $e->getMessage()
            ], 500);
        }
    }
}
