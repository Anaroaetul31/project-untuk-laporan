<?php

namespace App\Http\Controllers\DataMaster;

use App\Http\Controllers\Controller;

use App\Models\Pajak;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class PajakController extends Controller
{
    public function index()
    {
        try {
            return view('data_master.pajak.index');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function getData()
    {
        try {
            $pajaks = Pajak::select(['id', 'nama', 'rate', 'rate_pembagi']);
            
            return DataTables::of($pajaks)
            ->addIndexColumn()
            ->addColumn('action', function ($row) {
                $btn = '<div class="flex items-center justify-center gap-2">';
                $btn .= '<button onclick="editPajak(' . $row->id . ', \'' . htmlspecialchars($row->nama, ENT_QUOTES) . '\', ' . $row->rate . ', ' . $row->rate_pembagi . ')" class="text-white bg-amber-500 hover:bg-amber-600 focus:ring-4 focus:ring-amber-300 font-medium rounded-lg text-sm p-2 text-center inline-flex items-center dark:bg-amber-600 dark:hover:bg-amber-700 dark:focus:ring-amber-800 transition-colors tooltip" data-tip="Edit">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                        </button>';
                $btn .= '<button type="button" onclick="deletePajak(' . $row->id . ')" class="text-white bg-red-600 hover:bg-red-700 focus:ring-4 focus:ring-red-300 font-medium rounded-lg text-sm p-2 text-center inline-flex items-center dark:bg-red-600 dark:hover:bg-red-700 dark:focus:ring-red-900 transition-colors tooltip" data-tip="Hapus">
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
            return view('data_master.pajak.form');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama' => 'required|string|max:255',
            'rate' => 'required|integer|min:0',
            'rate_pembagi' => 'required|numeric|min:0'
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            DB::beginTransaction();

            $pajak = Pajak::create($request->only('nama', 'rate', 'rate_pembagi'));

            if (function_exists('activity')) {
                activity()
                    ->performedOn($pajak)
                    ->causedBy(auth()->user())
                    ->log('Menambah data pajak: ' . $pajak->nama);
            }

            DB::commit();
            return redirect()->route('data-master.pajak.index')->with('success', 'Data pajak berhasil ditambahkan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        try {
            $pajak = Pajak::findOrFail($id);
            return view('data_master.pajak.form', compact('pajak'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        $pajak = Pajak::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'nama' => 'required|string|max:255',
            'rate' => 'required|integer|min:0',
            'rate_pembagi' => 'required|numeric|min:0'
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            DB::beginTransaction();

            $pajak->update($request->only('nama', 'rate', 'rate_pembagi'));

            if (function_exists('activity')) {
                activity()
                    ->performedOn($pajak)
                    ->causedBy(auth()->user())
                    ->log('Memperbarui data pajak: ' . $pajak->nama);
            }

            DB::commit();
            return redirect()->route('data-master.pajak.index')->with('success', 'Data pajak berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            DB::beginTransaction();

            $pajak = Pajak::findOrFail($id);
            $nama = $pajak->nama;

            $pajak->delete();

            if (function_exists('activity')) {
                activity()
                    ->causedBy(auth()->user())
                    ->log('Menghapus data pajak: ' . $nama);
            }

            DB::commit();
            return response()->json(['success' => true, 'message' => 'Data pajak berhasil dihapus!']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false, 
                'message' => 'Data pajak tidak dapat dihapus karena sedang digunakan atau terjadi kesalahan.'
            ], 500);
        }
    }
}

