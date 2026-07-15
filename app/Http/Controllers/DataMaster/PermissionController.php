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
        try {
            return view('data_master.permission.index');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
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
                            <div class="flex items-center justify-start gap-2">
                                <a href="' . route('data-master.permission.edit', $row->id) . '" class="p-1.5 text-primary-400 hover:text-primary-900 dark:hover:text-white cursor-pointer">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </a>
                                <button onclick="deletePermission(' . $row->id . ', \'' . $row->name . '\')" class="p-1.5 text-red-500 hover:text-red-600 cursor-pointer">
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
    
    public function create()
    {
        try {
            return view('data_master.permission.form');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        try {
            $permission = Permission::findOrFail($id);
            return view('data_master.permission.form', compact('permission'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

        public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:permissions,name',
            'modul' => 'nullable|string|max:255',
            'guard_name' => 'required|string|in:web,api'
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput()->with('error', 'Silakan periksa kembali form Anda.');
        }

        try {
            DB::beginTransaction();
            $permission = Permission::create([
                'name' => $request->name,
                'modul' => $request->modul,
                'guard_name' => $request->guard_name
            ]);

            activity()
                ->performedOn($permission)
                ->causedBy(auth()->user())
                ->log('Menambahkan permission baru: ' . $permission->name);

            DB::commit();
            return redirect()->route('data-master.permission.index')->with('success', 'Permission berhasil ditambahkan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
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
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:permissions,name,' . $id,
            'modul' => 'nullable|string|max:255',
            'guard_name' => 'required|string|in:web,api'
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput()->with('error', 'Silakan periksa kembali form Anda.');
        }

        try {
            DB::beginTransaction();
            $permission = Permission::findOrFail($id);
            $oldName = $permission->name;
            
            $permission->update([
                'name' => $request->name,
                'modul' => $request->modul,
                'guard_name' => $request->guard_name
            ]);

            activity()
                ->performedOn($permission)
                ->causedBy(auth()->user())
                ->log('Mengubah permission: ' . $oldName . ' menjadi ' . $permission->name);

            DB::commit();
            return redirect()->route('data-master.permission.index')->with('success', 'Permission berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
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
