<?php

namespace App\Http\Controllers\DataMaster;

use App\Http\Controllers\Controller;

use App\Models\Flag;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class FlagController extends Controller
{
    public function index()
    {
        try {
            return view('data_master.flag.index');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function getData()
    {
        try {
            $flags = Flag::select(['id', 'nama', 'logo', 'warna']);
            
            return DataTables::of($flags)
            ->addIndexColumn()
            ->addColumn('logo', function ($row) {
            if ($row->logo) {
            return '<img src="' . asset('storage/' . $row->logo) . '" alt="Logo" class="h-8 w-8 object-cover rounded-md mx-auto border border-primary-200">';
            }
            return '<span class="text-xs text-primary-400 italic">Tidak ada</span>';
            })
            ->addColumn('warna', function ($row) {
            if ($row->warna) {
            return '<div class="flex items-center justify-start gap-2"><div class="w-4 h-4 rounded-full border border-primary-300" style="background-color: ' . $row->warna . '"></div><span class="text-xs uppercase">' . $row->warna . '</span></div>';
            }
            return '-';
            })
            ->addColumn('action', function ($row) {
            return '
            <div class="flex items-center justify-start gap-2">
            <a href="' . route('data-master.flag.edit', $row->id) . '" class="p-1.5 text-primary-400 hover:text-primary-900 dark:hover:text-white cursor-pointer" title="Edit">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
            </svg>
            </a>
            <button onclick="deleteFlag(' . $row->id . ')" class="p-1.5 text-red-500 hover:text-red-600 cursor-pointer" title="Hapus">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-16v1a3 3 0 01-6 0V4m6 0h1.5m-9 0H5" />
            </svg>
            </button>
            </div>
            ';
            })
            ->rawColumns(['logo', 'warna', 'action'])
            ->make(true);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Terjadi kesalahan: ' . $e->getMessage()], 500);
        }
    }

    public function create()
    {
        try {
            return view('data_master.flag.form');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama' => 'required|string|max:255',
            'warna' => 'nullable|string|max:50',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            DB::beginTransaction();

            $data = $request->only('nama', 'warna');

            if ($request->hasFile('logo')) {
                $data['logo'] = $request->file('logo')->store('flags', 'public');
            }

            $flag = Flag::create($data);

            if (function_exists('activity')) {
                activity()
                    ->performedOn($flag)
                    ->causedBy(auth()->user())
                    ->log('Menambah data flag: ' . $flag->nama);
            }

            DB::commit();
            return redirect()->route('data-master.flag.index')->with('success', 'Data flag berhasil ditambahkan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        try {
            $flag = Flag::findOrFail($id);
            return view('data_master.flag.form', compact('flag'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        $flag = Flag::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'nama' => 'required|string|max:255',
            'warna' => 'nullable|string|max:50',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            DB::beginTransaction();

            $data = $request->only('nama', 'warna');

            if ($request->hasFile('logo')) {
                if ($flag->logo) {
                    Storage::disk('public')->delete($flag->logo);
                }
                $data['logo'] = $request->file('logo')->store('flags', 'public');
            }

            $flag->update($data);

            if (function_exists('activity')) {
                activity()
                    ->performedOn($flag)
                    ->causedBy(auth()->user())
                    ->log('Memperbarui data flag: ' . $flag->nama);
            }

            DB::commit();
            return redirect()->route('data-master.flag.index')->with('success', 'Data flag berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            DB::beginTransaction();

            $flag = Flag::findOrFail($id);
            $nama = $flag->nama;

            if ($flag->logo) {
                Storage::disk('public')->delete($flag->logo);
            }

            $flag->delete();

            if (function_exists('activity')) {
                activity()
                    ->causedBy(auth()->user())
                    ->log('Menghapus data flag: ' . $nama);
            }

            DB::commit();
            return redirect()->route('data-master.flag.index')->with('success', 'Data flag berhasil dihapus.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('data-master.flag.index')->with('error', 'Data flag tidak dapat dihapus karena sedang digunakan.');
        }
    }
}

