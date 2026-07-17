<?php

namespace App\Http\Controllers\DataMaster;

use App\Http\Controllers\Controller;
use App\Models\Vendor;
use App\Models\VendorPic;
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

    public function getData(Request $request)
    {
        try {
            if ($request->ajax()) {
                $vendors = Vendor::withCount('vendor_pic')->select(['id', 'nama_vendor', 'email_vendor', 'kontak_vendor as no_telepon']);

                return DataTables::of($vendors)
                    ->addIndexColumn()
                    ->addColumn('pic_count', function ($row) {
                        return '<span class="px-2 py-1 bg-primary-100 text-primary-700 rounded-lg text-xs font-semibold">' . $row->vendor_pic_count . ' PIC</span>';
                    })
                    ->addColumn('action', function ($row) {
                        $btn = '<div class="flex items-center justify-center gap-2">';
                        $btn .= '<a href="' . route('data-master.vendor.edit', $row->id) . '" class="text-white bg-amber-500 hover:bg-amber-600 focus:ring-4 focus:ring-amber-300 font-medium rounded-lg text-sm p-2 text-center inline-flex items-center dark:bg-amber-600 dark:hover:bg-amber-700 dark:focus:ring-amber-800 transition-colors tooltip" data-tip="Edit">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    </a>';
                        $btn .= '<button type="button" onclick="deleteVendor(' . $row->id . ')" class="text-white bg-red-600 hover:bg-red-700 focus:ring-4 focus:ring-red-300 font-medium rounded-lg text-sm p-2 text-center inline-flex items-center dark:bg-red-600 dark:hover:bg-red-700 dark:focus:ring-red-900 transition-colors tooltip" data-tip="Hapus">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>';
                        $btn .= '</div>';
                        return $btn;
                    })
                    ->rawColumns(['pic_count', 'action'])
                    ->make(true);
            }
        } catch (\Exception $e) {
            return response()->json(['error' => 'Terjadi kesalahan: ' . $e->getMessage()], 500);
        }
    }

    public function getPicData(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data = VendorPic::with('vendor')->select('master_vendor_pic.*');

                return DataTables::of($data)
                    ->addIndexColumn()
                    ->make(true);
            }
        } catch (\Exception $e) {
            return response()->json(['error' => 'Terjadi kesalahan: ' . $e->getMessage()], 500);
        }
    }

    public function create()
    {
        try {
            return view('data_master.vendor.create');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_vendor' => 'required|string|max:255',
            'alamat_vendor' => 'nullable|string',
            'no_telepon' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'data_pic' => 'required|array|min:1',
            'data_pic.*.nama_pic' => 'required|string|max:255',
            'data_pic.*.bagian_pic' => 'required|string|max:255',
            'data_pic.*.email_pic' => 'required|email|max:255',
            'data_pic.*.kontak_pic' => 'required|string|max:50',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            DB::beginTransaction();

            $data = $request->only(['nama_vendor', 'alamat_vendor']);
            $data['kontak_vendor'] = $request->input('no_telepon');
            $data['email_vendor'] = $request->input('email');

            $vendor = Vendor::create($data);

            $vendor->vendor_pic()->createMany($request->input('data_pic'));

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
            $vendor = Vendor::with('vendor_pic')->findOrFail($id);
            return view('data_master.vendor.edit', compact('vendor'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        $vendor = Vendor::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'nama_vendor' => 'required|string|max:255',
            'alamat_vendor' => 'nullable|string',
            'no_telepon' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'data_pic' => 'required|array|min:1',
            'data_pic.*.nama_pic' => 'required|string|max:255',
            'data_pic.*.bagian_pic' => 'required|string|max:255',
            'data_pic.*.email_pic' => 'required|email|max:255',
            'data_pic.*.kontak_pic' => 'required|string|max:50',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            DB::beginTransaction();

            $data = $request->only(['nama_vendor', 'alamat_vendor']);
            $data['kontak_vendor'] = $request->input('no_telepon');
            $data['email_vendor'] = $request->input('email');
            $vendor->update($data);

            $vendor->vendor_pic()->delete();
            $vendor->vendor_pic()->createMany($request->input('data_pic'));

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
            $nama_vendor = $vendor->nama_vendor;

            $vendor->delete();

            if (function_exists('activity')) {
                activity()
                    ->performedOn($vendor)
                    ->causedBy(auth()->user())
                    ->log('Menghapus data vendor: ' . $nama_vendor);
            }

            DB::commit();
            return response()->json(['success' => true, 'message' => 'Data vendor berhasil dihapus!']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus data vendor: ' . $e->getMessage()
            ], 500);
        }
    }
}
