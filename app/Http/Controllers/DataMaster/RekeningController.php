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
            $rekenings = Rekening::select(['id', 'no_rekening', 'atas_nama', 'nomor_va', 'tipe_rekening']);
            
            return DataTables::of($rekenings)
            ->addIndexColumn()
            ->addColumn('tipe_rekening', function ($row) {
            if ($row->tipe_rekening === 'Dinas') {
            return '<span class="px-2 py-1 bg-blue-100 text-blue-700 rounded-lg text-xs font-medium">' . $row->tipe_rekening . '</span>';
            } elseif ($row->tipe_rekening === 'Umum PPN') {
            return '<span class="px-2 py-1 bg-green-100 text-green-700 rounded-lg text-xs font-medium">' . $row->tipe_rekening . '</span>';
            } else {
            return '<span class="px-2 py-1 bg-gray-100 text-gray-700 rounded-lg text-xs font-medium">' . $row->tipe_rekening . '</span>';
            }
            })
            ->addColumn('action', function ($row) {
            return '
            <div class="flex items-center justify-start gap-2">
            <a href="' . route('data-master.rekening.edit', $row->id) . '" class="p-1.5 text-primary-400 hover:text-primary-900 dark:hover:text-white cursor-pointer" title="Edit">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
            </svg>
            </a>
            <button onclick="deleteRekening(' . $row->id . ')" class="p-1.5 text-red-500 hover:text-red-600 cursor-pointer" title="Hapus">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-16v1a3 3 0 01-6 0V4m6 0h1.5m-9 0H5" />
            </svg>
            </button>
            </div>
            ';
            })
            ->rawColumns(['tipe_rekening', 'action'])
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
            'no_rekening' => 'required|string|max:255',
            'atas_nama' => 'required|string|max:255',
            'nomor_va' => 'nullable|string|max:255',
            'tipe_rekening' => 'required|in:Dinas,Umum PPN,Umum Non PPN'
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            DB::beginTransaction();

            $rekening = Rekening::create($request->only('no_rekening', 'atas_nama', 'nomor_va', 'tipe_rekening'));

            if (function_exists('activity')) {
                activity()
                    ->performedOn($rekening)
                    ->causedBy(auth()->user())
                    ->log('Menambah data rekening: ' . $rekening->no_rekening);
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
            'no_rekening' => 'required|string|max:255',
            'atas_nama' => 'required|string|max:255',
            'nomor_va' => 'nullable|string|max:255',
            'tipe_rekening' => 'required|in:Dinas,Umum PPN,Umum Non PPN'
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            DB::beginTransaction();

            $rekening->update($request->only('no_rekening', 'atas_nama', 'nomor_va', 'tipe_rekening'));

            if (function_exists('activity')) {
                activity()
                    ->performedOn($rekening)
                    ->causedBy(auth()->user())
                    ->log('Memperbarui data rekening: ' . $rekening->no_rekening);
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
            $norek = $rekening->no_rekening;

            $rekening->delete();

            if (function_exists('activity')) {
                activity()
                    ->causedBy(auth()->user())
                    ->log('Menghapus data rekening: ' . $norek);
            }

            DB::commit();
            return redirect()->route('data-master.rekening.index')->with('success', 'Data rekening berhasil dihapus.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('data-master.rekening.index')->with('error', 'Data rekening tidak dapat dihapus karena sedang digunakan.');
        }
    }
}

