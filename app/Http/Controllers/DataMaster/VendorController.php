<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vendor;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Validator;

class VendorController extends Controller
{
    public function index()
    {
        return view('vendor.index');
    }

    public function getData(Request $request)
    {
        if ($request->ajax()) {
            $data = Vendor::with('vendor_pic');
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function($row){
                    $btn = '<div class="flex items-center justify-center gap-2">';
                    $btn .= '<a href="'.route('data-master.vendor.edit', $row->id).'" class="text-white bg-amber-500 hover:bg-amber-600 focus:ring-4 focus:ring-amber-300 font-medium rounded-lg text-sm p-2 text-center inline-flex items-center dark:bg-amber-600 dark:hover:bg-amber-700 dark:focus:ring-amber-800 transition-colors tooltip" data-tip="Edit">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                            </a>';
                    $btn .= '<button type="button" onclick="deleteData('.$row->id.')" class="text-white bg-red-600 hover:bg-red-700 focus:ring-4 focus:ring-red-300 font-medium rounded-lg text-sm p-2 text-center inline-flex items-center dark:bg-red-600 dark:hover:bg-red-700 dark:focus:ring-red-900 transition-colors tooltip" data-tip="Hapus">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            </button>';
                    $btn .= '</div>';
                    return $btn;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
    }

    public function getPicData(Request $request)
    {
        if ($request->ajax()) {
            $data = \App\Models\VendorPic::with('vendor')->select('vendor_pic.*');
            return DataTables::of($data)
                ->addIndexColumn()
                ->make(true);
        }
    }

    public function create()
    {
        return view('vendor.create');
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

        $data = $request->only(['nama_vendor', 'alamat_vendor', 'no_telepon', 'email']);
        $data['email_vendor'] = $request->input('email');

        $vendor = Vendor::create($data);

        if ($request->has('data_pic')) {
            $vendor->vendor_pic()->createMany($request->input('data_pic'));
        }

        return redirect()->route('data-master.vendor.index')->with('success', 'Data vendor berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $vendor = Vendor::with('vendor_pic')->findOrFail($id);
        return view('vendor.edit', compact('vendor'));
    }

    public function update(Request $request, $id)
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

        $vendor = Vendor::findOrFail($id);
        $data = $request->only(['nama_vendor', 'alamat_vendor', 'no_telepon', 'email']);
        $data['email_vendor'] = $request->input('email');
        $vendor->update($data);

        $vendor->vendor_pic()->delete();
        if ($request->has('data_pic')) {
            $vendor->vendor_pic()->createMany($request->input('data_pic'));
        }

        return redirect()->route('data-master.vendor.index')->with('success', 'Data vendor berhasil diperbarui!');
    }

    public function destroy($id)
    {
        try {
            $vendor = Vendor::findOrFail($id);
            $nama_vendor = $vendor->nama_vendor;
            
            $vendor->delete();

            if (function_exists('activity')) {
                activity()
                    ->performedOn($vendor)
                    ->causedBy(auth()->user())
                    ->log('Menghapus data vendor: ' . $nama_vendor);
            }

            return response()->json(['success' => true, 'message' => 'Data vendor berhasil dihapus!']);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false, 
                'message' => 'Gagal menghapus data vendor: ' . $e->getMessage()
            ], 500);
        }
    }
}
