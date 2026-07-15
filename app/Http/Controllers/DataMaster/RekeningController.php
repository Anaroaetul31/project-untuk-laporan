<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Rekening;
use Yajra\DataTables\Facades\DataTables;

class RekeningController extends Controller
{
    public function index()
    {
        return view('rekening.index');
    }

    public function getData(Request $request)
    {
        if ($request->ajax()) {
            $data = Rekening::latest()->get();
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('is_active', function($row){
                    if($row->is_active) {
                        return '<span class="px-2 py-1 bg-green-100 text-green-700 dark:bg-green-900 dark:text-green-300 rounded-lg text-xs font-semibold">Aktif</span>';
                    } else {
                        return '<span class="px-2 py-1 bg-red-100 text-red-700 dark:bg-red-900 dark:text-red-300 rounded-lg text-xs font-semibold">Non-Aktif</span>';
                    }
                })
                ->addColumn('aksi', function($row){
                    $btn = '<div class="flex items-center justify-center gap-2">';
                    $btn .= '<button onclick="editRekening(' . $row->id . ', \'' . htmlspecialchars($row->nomor_rekening, ENT_QUOTES) . '\', \'' . htmlspecialchars($row->atas_nama, ENT_QUOTES) . '\', \'' . htmlspecialchars($row->nomor_va ?? '', ENT_QUOTES) . '\', \'' . htmlspecialchars($row->tipe, ENT_QUOTES) . '\', ' . $row->is_active . ')" class="text-white bg-amber-500 hover:bg-amber-600 focus:ring-4 focus:ring-amber-300 font-medium rounded-lg text-sm p-2 text-center inline-flex items-center dark:bg-amber-600 dark:hover:bg-amber-700 dark:focus:ring-amber-800 transition-colors tooltip" data-tip="Edit">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                            </button>';
                    $btn .= '<button type="button" onclick="deleteRekening(' . $row->id . ')" class="text-white bg-red-600 hover:bg-red-700 focus:ring-4 focus:ring-red-300 font-medium rounded-lg text-sm p-2 text-center inline-flex items-center dark:bg-red-600 dark:hover:bg-red-700 dark:focus:ring-red-900 transition-colors tooltip" data-tip="Hapus">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            </button>';
                    $btn .= '</div>';
                    return $btn;
                })
                ->rawColumns(['is_active', 'aksi'])
                ->make(true);
        }
    }

    public function store(Request $request)
    {
        $request->validate([
            'nomor_rekening' => 'required|string|max:255',
            'atas_nama' => 'required|string|max:255',
            'nomor_va' => 'nullable|string|max:255',
            'tipe' => 'required|string|max:255',
            'is_active' => 'required|boolean',
        ]);

        $rekening = Rekening::create($request->all());

        if (function_exists('activity')) {
            activity()
                ->performedOn($rekening)
                ->causedBy(auth()->user())
                ->log('Menambah data rekening: ' . $rekening->nomor_rekening);
        }

        return redirect()->route('data-master.rekening.index')->with('success', 'Rekening berhasil ditambahkan');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nomor_rekening' => 'required|string|max:255',
            'atas_nama' => 'required|string|max:255',
            'nomor_va' => 'nullable|string|max:255',
            'tipe' => 'required|string|max:255',
            'is_active' => 'required|boolean',
        ]);

        $rekening = Rekening::findOrFail($id);
        $rekening->update($request->all());

        if (function_exists('activity')) {
            activity()
                ->performedOn($rekening)
                ->causedBy(auth()->user())
                ->log('Memperbarui data rekening: ' . $rekening->nomor_rekening);
        }

        return redirect()->route('data-master.rekening.index')->with('success', 'Rekening berhasil diperbarui');
    }

    public function destroy($id)
    {
        try {
            $rekening = Rekening::findOrFail($id);
            $norek = $rekening->nomor_rekening;
            $rekening->delete();

            if (function_exists('activity')) {
                activity()
                    ->performedOn($rekening)
                    ->causedBy(auth()->user())
                    ->log('Menghapus data rekening: ' . $norek);
            }

            return response()->json(['success' => true, 'message' => 'Data rekening berhasil dihapus!']);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false, 
                'message' => 'Gagal menghapus data rekening: ' . $e->getMessage()
            ], 500);
        }
    }
}
