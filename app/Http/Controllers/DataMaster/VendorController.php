<?php

namespace App\Http\Controllers\DataMaster;

use App\Http\Controllers\Controller;

use App\Models\Vendor;
use App\Models\PicVendor;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class VendorController extends Controller
{
    public function index()
    {
        try {
            return view('data_master.vendor.index');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function getData()
    {
        try {
            $vendors = Vendor::withCount('pic_vendors')->select(['id', 'nama_vendor', 'email_vendor', 'kontak_vendor']);
            
            return DataTables::of($vendors)
            ->addIndexColumn()
            ->addColumn('pic_count', function ($row) {
            return '<span class="px-2 py-1 bg-primary-100 text-primary-700 rounded-lg text-xs font-semibold">' . $row->pic_vendors_count . ' PIC</span>';
            })
            ->addColumn('action', function ($row) {
            return '
            <div class="flex items-center justify-start gap-2">
            <a href="' . route('data-master.vendor.edit', $row->id) . '" class="p-1.5 text-primary-400 hover:text-primary-900 dark:hover:text-white cursor-pointer" title="Edit">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
            </svg>
            </a>
            <button onclick="deleteVendor(' . $row->id . ')" class="p-1.5 text-red-500 hover:text-red-600 cursor-pointer" title="Hapus">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-16v1a3 3 0 01-6 0V4m6 0h1.5m-9 0H5" />
            </svg>
            </button>
            </div>
            ';
            })
            ->rawColumns(['pic_count', 'action'])
            ->make(true);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Terjadi kesalahan: ' . $e->getMessage()], 500);
        }
    }

    public function create()
    {
        try {
            return view('data_master.vendor.form');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_vendor' => 'required|string|max:255',
            'email_vendor' => 'required|email|max:255',
            'kontak_vendor' => 'required|string|max:255',
            'alamat_vendor' => 'nullable|string',
            'pic_nama' => 'required|array|min:1',
            'pic_nama.*' => 'required|string|max:255',
            'pic_bagian.*' => 'required|string|max:255',
            'pic_email.*' => 'required|email|max:255',
            'pic_kontak.*' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            DB::beginTransaction();

            $vendor = Vendor::create($request->only('nama_vendor', 'email_vendor', 'kontak_vendor', 'alamat_vendor'));

            // Insert PICs
            $pics = [];
            foreach ($request->pic_nama as $index => $nama) {
                $pics[] = [
                    'vendor_id' => $vendor->id,
                    'nama_pic' => $nama,
                    'bagian_pic' => $request->pic_bagian[$index],
                    'email_pic' => $request->pic_email[$index],
                    'kontak_pic' => $request->pic_kontak[$index],
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
            PicVendor::insert($pics);

            if (function_exists('activity')) {
                activity()
                    ->performedOn($vendor)
                    ->causedBy(auth()->user())
                    ->log('Menambah data vendor & PIC: ' . $vendor->nama_vendor);
            }

            DB::commit();
            return redirect()->route('data-master.vendor.index')->with('success', 'Data vendor berhasil ditambahkan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        try {
            $vendor = Vendor::with('pic_vendors')->findOrFail($id);
            return view('data_master.vendor.form', compact('vendor'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        $vendor = Vendor::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'nama_vendor' => 'required|string|max:255',
            'email_vendor' => 'required|email|max:255',
            'kontak_vendor' => 'required|string|max:255',
            'alamat_vendor' => 'nullable|string',
            'pic_nama' => 'required|array|min:1',
            'pic_nama.*' => 'required|string|max:255',
            'pic_bagian.*' => 'required|string|max:255',
            'pic_email.*' => 'required|email|max:255',
            'pic_kontak.*' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            DB::beginTransaction();

            $vendor->update($request->only('nama_vendor', 'email_vendor', 'kontak_vendor', 'alamat_vendor'));

            // Delete old PICs and insert new ones
            $vendor->pic_vendors()->delete();

            $pics = [];
            foreach ($request->pic_nama as $index => $nama) {
                $pics[] = [
                    'vendor_id' => $vendor->id,
                    'nama_pic' => $nama,
                    'bagian_pic' => $request->pic_bagian[$index],
                    'email_pic' => $request->pic_email[$index],
                    'kontak_pic' => $request->pic_kontak[$index],
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
            PicVendor::insert($pics);

            if (function_exists('activity')) {
                activity()
                    ->performedOn($vendor)
                    ->causedBy(auth()->user())
                    ->log('Memperbarui data vendor & PIC: ' . $vendor->nama_vendor);
            }

            DB::commit();
            return redirect()->route('data-master.vendor.index')->with('success', 'Data vendor berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            DB::beginTransaction();

            $vendor = Vendor::findOrFail($id);
            $nama = $vendor->nama_vendor;

            $vendor->delete(); // automatically deletes pic_vendors if cascade is on

            if (function_exists('activity')) {
                activity()
                    ->causedBy(auth()->user())
                    ->log('Menghapus data vendor: ' . $nama);
            }

            DB::commit();
            return redirect()->route('data-master.vendor.index')->with('success', 'Data vendor berhasil dihapus.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('data-master.vendor.index')->with('error', 'Data vendor tidak dapat dihapus karena sedang digunakan.');
        }
    }
}

