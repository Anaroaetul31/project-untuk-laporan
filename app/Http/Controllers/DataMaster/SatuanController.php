<?php

namespace App\Http\Controllers\DataMaster;

use App\Http\Controllers\Controller;

use App\Models\Satuan;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class SatuanController extends Controller
{
    public function index()
    {
        try {
            return view('data_master.satuan.index');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function getData()
    {
        try {
            $satuans = Satuan::select(['id', 'nama_satuan']);
            
            return DataTables::of($satuans)
            ->addIndexColumn()
            ->addColumn('action', function ($row) {
            return '
            <div class="flex items-center justify-start gap-2">
            <a href="' . route('data-master.satuan.edit', $row->id) . '" class="p-1.5 text-primary-400 hover:text-primary-900 dark:hover:text-white cursor-pointer" title="Edit">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
            </svg>
            </a>
            <button onclick="deleteSatuan(' . $row->id . ')" class="p-1.5 text-red-500 hover:text-red-600 cursor-pointer" title="Hapus">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-16v1a3 3 0 01-6 0V4m6 0h1.5m-9 0H5" />
            </svg>
            </button>
            </div>
            ';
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
            return view('data_master.satuan.form');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_satuan' => 'required|string|max:255|unique:satuans,nama_satuan'
        ]);

        if ($validator->fails()) {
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
            return redirect()->route('data-master.satuan.index')->with('success', 'Data satuan berhasil ditambahkan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        try {
            $satuan = Satuan::findOrFail($id);
            return view('data_master.satuan.form', compact('satuan'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        $satuan = Satuan::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'nama_satuan' => 'required|string|max:255|unique:satuans,nama_satuan,' . $id
        ]);

        if ($validator->fails()) {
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
            return redirect()->route('data-master.satuan.index')->with('success', 'Data satuan berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function destroy($id)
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
            return redirect()->route('data-master.satuan.index')->with('success', 'Data satuan berhasil dihapus.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('data-master.satuan.index')->with('error', 'Data satuan tidak dapat dihapus karena sedang digunakan.');
        }
    }
}

