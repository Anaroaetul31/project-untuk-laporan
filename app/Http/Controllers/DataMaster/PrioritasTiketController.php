<?php

namespace App\Http\Controllers\DataMaster;

use App\Http\Controllers\Controller;

use App\Models\PrioritasTiket;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class PrioritasTiketController extends Controller
{
    public function index()
    {
        try {
            return view('data_master.prioritas-tiket.index');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function getData()
    {
        try {
            $prioritas = PrioritasTiket::select(['id', 'nama', 'warna', 'lama_tiket', 'satuan_tiket']);
            
            return DataTables::of($prioritas)
            ->addIndexColumn()
            ->addColumn('warna', function ($row) {
            if ($row->warna) {
            return '<div class="flex items-center justify-start gap-2"><div class="w-4 h-4 rounded-full shadow-sm" style="background-color: ' . $row->warna . '"></div><span class="text-xs uppercase">' . $row->warna . '</span></div>';
            }
            return '-';
            })
            ->addColumn('lama_tiket_display', function ($row) {
            if ($row->lama_tiket && $row->satuan_tiket) {
            return $row->lama_tiket . ' ' . $row->satuan_tiket;
            }
            return '-';
            })
            ->addColumn('action', function ($row) {
            return '
            <div class="flex items-center justify-start gap-2">
            <a href="' . route('data-master.prioritas-tiket.edit', $row->id) . '" class="p-1.5 text-primary-400 hover:text-primary-900 dark:hover:text-white cursor-pointer" title="Edit">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
            </svg>
            </a>
            <button onclick="deletePrioritas(' . $row->id . ')" class="p-1.5 text-red-500 hover:text-red-600 cursor-pointer" title="Hapus">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-16v1a3 3 0 01-6 0V4m6 0h1.5m-9 0H5" />
            </svg>
            </button>
            </div>
            ';
            })
            ->rawColumns(['warna', 'lama_tiket_display', 'action'])
            ->make(true);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Terjadi kesalahan: ' . $e->getMessage()], 500);
        }
    }

    public function create()
    {
        try {
            return view('data_master.prioritas-tiket.form');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama' => 'required|string|max:255',
            'warna' => 'nullable|string|max:50',
            'lama_tiket' => 'nullable|integer|min:1',
            'satuan_tiket' => 'nullable|in:Hari,Jam,Menit'
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            DB::beginTransaction();

            $prioritas = PrioritasTiket::create($request->only('nama', 'warna', 'lama_tiket', 'satuan_tiket'));

            if (function_exists('activity')) {
                activity()
                    ->performedOn($prioritas)
                    ->causedBy(auth()->user())
                    ->log('Menambah data prioritas tiket: ' . $prioritas->nama);
            }

            DB::commit();
            return redirect()->route('data-master.prioritas-tiket.index')->with('success', 'Data prioritas tiket berhasil ditambahkan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        try {
            $prioritas = PrioritasTiket::findOrFail($id);
            return view('data_master.prioritas-tiket.form', compact('prioritas'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        $prioritas = PrioritasTiket::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'nama' => 'required|string|max:255',
            'warna' => 'nullable|string|max:50',
            'lama_tiket' => 'nullable|integer|min:1',
            'satuan_tiket' => 'nullable|in:Hari,Jam,Menit'
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            DB::beginTransaction();

            $prioritas->update($request->only('nama', 'warna', 'lama_tiket', 'satuan_tiket'));

            if (function_exists('activity')) {
                activity()
                    ->performedOn($prioritas)
                    ->causedBy(auth()->user())
                    ->log('Memperbarui data prioritas tiket: ' . $prioritas->nama);
            }

            DB::commit();
            return redirect()->route('data-master.prioritas-tiket.index')->with('success', 'Data prioritas tiket berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            DB::beginTransaction();

            $prioritas = PrioritasTiket::findOrFail($id);
            $nama = $prioritas->nama;

            $prioritas->delete();

            if (function_exists('activity')) {
                activity()
                    ->causedBy(auth()->user())
                    ->log('Menghapus data prioritas tiket: ' . $nama);
            }

            DB::commit();
            return redirect()->route('data-master.prioritas-tiket.index')->with('success', 'Data prioritas tiket berhasil dihapus.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('data-master.prioritas-tiket.index')->with('error', 'Data prioritas tiket tidak dapat dihapus karena sedang digunakan.');
        }
    }
}

