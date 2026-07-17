<?php

namespace App\Http\Controllers\DataMaster;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\Satuan;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class ServiceController extends Controller
{
    public function index()
    {
        try {
            $satuans = Satuan::orderBy('nama_satuan')->get();
            return view('data_master.service.index', compact('satuans'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function getData()
    {
        try {
            $services = Service::with('satuan')->select('master_services.*');
            
            return DataTables::of($services)
            ->addIndexColumn()
            ->addColumn('is_ppn', function ($row) {
            return $row->is_ppn ? '<span class="px-2 py-1 bg-green-100 text-green-700 rounded-lg text-xs font-medium">Ya</span>' : '<span class="px-2 py-1 bg-gray-100 text-gray-700 rounded-lg text-xs font-medium">Tidak</span>';
            })
            ->addColumn('is_colocation', function ($row) {
            return $row->is_colocation ? '<span class="px-2 py-1 bg-blue-100 text-blue-700 rounded-lg text-xs font-medium">Ya</span>' : '<span class="px-2 py-1 bg-gray-100 text-gray-700 rounded-lg text-xs font-medium">Tidak</span>';
            })
            ->addColumn('action', function ($row) {
                $btn = '<div class="flex items-center justify-center gap-2">';
                $btn .= '<button onclick="editService(' . $row->id . ', \'' . htmlspecialchars($row->nama_service, ENT_QUOTES) . '\', ' . $row->harga_dasar . ', ' . ($row->is_ppn ? '1' : '0') . ', ' . ($row->satuan_id ?? 'null') . ', ' . ($row->is_colocation ? '1' : '0') . ')" class="text-white bg-amber-500 hover:bg-amber-600 focus:ring-4 focus:ring-amber-300 font-medium rounded-lg text-sm p-2 text-center inline-flex items-center dark:bg-amber-600 dark:hover:bg-amber-700 dark:focus:ring-amber-800 transition-colors tooltip" data-tip="Edit">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                        </button>';
                $btn .= '<button type="button" onclick="deleteService(' . $row->id . ')" class="text-white bg-red-600 hover:bg-red-700 focus:ring-4 focus:ring-red-300 font-medium rounded-lg text-sm p-2 text-center inline-flex items-center dark:bg-red-600 dark:hover:bg-red-700 dark:focus:ring-red-900 transition-colors tooltip" data-tip="Hapus">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                        </button>';
                $btn .= '</div>';
                return $btn;
            })
            ->rawColumns(['is_ppn', 'is_colocation', 'action'])
            ->make(true);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Terjadi kesalahan: ' . $e->getMessage()], 500);
        }
    }

    public function create()
    {
        try {
            $satuans = Satuan::all();
            return view('data_master.service.form', compact('satuans'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_service' => 'required|string|max:255',
            'harga_dasar' => 'required|numeric|min:0',
            'satuan_id' => 'nullable|exists:master_satuans,id',
            'is_ppn' => 'nullable|boolean',
            'is_colocation' => 'nullable|boolean'
        ]);

        if ($validator->fails()) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'errors' => $validator->errors()
                ], 422);
            }
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            DB::beginTransaction();

            $service = Service::create([
                'nama_service' => $request->nama_service,
                'harga_dasar' => $request->harga_dasar,
                'satuan_id' => $request->satuan_id,
                'is_ppn' => $request->has('is_ppn') || $request->is_ppn == '1',
                'is_colocation' => $request->has('is_colocation') || $request->is_colocation == '1',
            ]);

            if (function_exists('activity')) {
                activity()
                    ->performedOn($service)
                    ->causedBy(auth()->user())
                    ->log('Menambah data service: ' . $service->nama_service);
            }

            DB::commit();
            
            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Data service berhasil ditambahkan.'
                ]);
            }
            
            return redirect()->route('data-master.service.index')->with('success', 'Data service berhasil ditambahkan.');
        } catch (\Exception $e) {
            DB::rollBack();
            
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Terjadi kesalahan: ' . $e->getMessage()
                ], 500);
            }
            
            return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        try {
            $service = Service::findOrFail($id);
            $satuans = Satuan::all();
            return view('data_master.service.form', compact('service', 'satuans'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        $service = Service::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'nama_service' => 'required|string|max:255',
            'harga_dasar' => 'required|numeric|min:0',
            'satuan_id' => 'nullable|exists:master_satuans,id',
            'is_ppn' => 'nullable|boolean',
            'is_colocation' => 'nullable|boolean'
        ]);

        if ($validator->fails()) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'errors' => $validator->errors()
                ], 422);
            }
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            DB::beginTransaction();

            $service->update([
                'nama_service' => $request->nama_service,
                'harga_dasar' => $request->harga_dasar,
                'satuan_id' => $request->satuan_id,
                'is_ppn' => $request->has('is_ppn') || $request->is_ppn == '1',
                'is_colocation' => $request->has('is_colocation') || $request->is_colocation == '1',
            ]);

            if (function_exists('activity')) {
                activity()
                    ->performedOn($service)
                    ->causedBy(auth()->user())
                    ->log('Memperbarui data service: ' . $service->nama_service);
            }

            DB::commit();
            
            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Data service berhasil diperbarui.'
                ]);
            }
            
            return redirect()->route('data-master.service.index')->with('success', 'Data service berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();
            
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Terjadi kesalahan: ' . $e->getMessage()
                ], 500);
            }
            
            return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            DB::beginTransaction();

            $service = Service::findOrFail($id);
            $nama = $service->nama_service;

            $service->delete();

            if (function_exists('activity')) {
                activity()
                    ->causedBy(auth()->user())
                    ->log('Menghapus data service: ' . $nama);
            }

            DB::commit();
            return response()->json(['success' => true, 'message' => 'Data service berhasil dihapus!']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false, 
                'message' => 'Data service tidak dapat dihapus karena sedang digunakan atau terjadi kesalahan.'
            ], 500);
        }
    }
}

