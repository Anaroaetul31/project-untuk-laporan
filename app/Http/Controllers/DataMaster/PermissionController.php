<?php

namespace App\Http\Controllers\DataMaster;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class PermissionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('data_master.permission.index');
    }

    /**
     * Get data for DataTables server side
     */
    public function getData(Request $request)
    {
        try {
            if ($request->ajax()) {
                $permissions = Permission::select(['id', 'name', 'modul', 'guard_name']);

                return DataTables::of($permissions)
                    ->addIndexColumn()
                    ->addColumn('modul_badge', function ($row) {
                        if ($row->modul) {
                            return '<x-badge type="outline">' . $row->modul . '</x-badge>';
                        }
                        return '<span class="text-xs text-primary-400">-</span>';
                    })
                    ->addColumn('guard_badge', function ($row) {
                        $type = $row->guard_name === 'api' ? 'success' : 'primary';
                        return '<x-badge type="' . $type . '">' . $row->guard_name . '</x-badge>';
                    })
                    ->addColumn('aksi', function ($row) {
                        return '
                            <div class="flex items-center justify-center gap-2">
                                <button onclick="editPermission(' . $row->id . ')" class="p-1.5 text-primary-400 hover:text-primary-900 dark:hover:text-white cursor-pointer">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </button>
                                <button onclick="deletePermission(' . $row->id . ', \'' . $row->name . '\')" class="p-1.5 text-primary-400 hover:text-red-500 cursor-pointer">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-16v1a3 3 0 01-6 0V4m6 0h1.5m-9 0H5" />
                                    </svg>
                                </button>
                            </div>
                        ';
                    })
                    ->rawColumns(['modul_badge', 'guard_badge', 'aksi'])
                    ->make(true);
            }
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat mengambil data: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get list of moduls for select options
     */
    public function getModuls()
    {
        try {
            $moduls = Permission::whereNotNull('modul')
                ->distinct()
                ->pluck('modul')
                ->filter()
                ->values();

            return response()->json([
                'success' => true,
                'data' => $moduls
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat mengambil data modul: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255|unique:permissions,name',
                'modul' => 'nullable|string|max:255',
                'guard_name' => 'required|string|in:web,api'
            ], [
                'name.required' => 'Nama permission wajib diisi',
                'name.unique' => 'Nama permission sudah ada',
                'guard_name.required' => 'Guard name wajib diisi',
                'guard_name.in' => 'Guard name harus web atau api'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => $validator->errors()->first()
                ], 422);
            }

            $permission = Permission::create([
                'name' => $request->name,
                'modul' => $request->modul,
                'guard_name' => $request->guard_name
            ]);

            // Activity log
            activity()
                ->performedOn($permission)
                ->causedBy(auth()->user())
                ->withProperties(['attributes' => $permission->toArray()])
                ->log('Menambahkan permission baru: ' . $permission->name);

            return response()->json([
                'success' => true,
                'message' => 'Permission berhasil ditambahkan'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menyimpan data: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        try {
            $permission = Permission::findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => $permission
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Permission tidak ditemukan'
            ], 404);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        try {
            $permission = Permission::findOrFail($id);

            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255|unique:permissions,name,' . $id,
                'modul' => 'nullable|string|max:255',
                'guard_name' => 'required|string|in:web,api'
            ], [
                'name.required' => 'Nama permission wajib diisi',
                'name.unique' => 'Nama permission sudah ada',
                'guard_name.required' => 'Guard name wajib diisi',
                'guard_name.in' => 'Guard name harus web atau api'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => $validator->errors()->first()
                ], 422);
            }

            $old_data = $permission->toArray();

            $permission->update([
                'name' => $request->name,
                'modul' => $request->modul,
                'guard_name' => $request->guard_name
            ]);

            // Activity log
            activity()
                ->performedOn($permission)
                ->causedBy(auth()->user())
                ->withProperties([
                    'old' => $old_data,
                    'attributes' => $permission->toArray()
                ])
                ->log('Mengubah permission: ' . $permission->name);

            return response()->json([
                'success' => true,
                'message' => 'Permission berhasil diperbarui'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat memperbarui data: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            $permission = Permission::findOrFail($id);
            $permission_name = $permission->name;

            // Activity log before delete
            activity()
                ->performedOn($permission)
                ->causedBy(auth()->user())
                ->withProperties(['old' => $permission->toArray()])
                ->log('Menghapus permission: ' . $permission_name);

            $permission->delete();

            return response()->json([
                'success' => true,
                'message' => 'Permission berhasil dihapus'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menghapus data: ' . $e->getMessage()
            ], 500);
        }
    }
}
