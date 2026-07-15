<?php

namespace App\Http\Controllers\DataMaster;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class JabatanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $permissions = Permission::orderBy('modul')->orderBy('name')->get();
            $moduls = Permission::select('modul')->whereNotNull('modul')->distinct()->orderBy('modul')->pluck('modul');
            return view('data_master.jabatan.index', compact('permissions', 'moduls'));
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
                $roles = Role::withCount('permissions')->select(['id', 'name', 'guard_name']);

                return DataTables::of($roles)
                    ->addIndexColumn()
                    ->addColumn('jumlah_permission', function ($row) {
                        return '<span class="px-2 py-1 bg-primary-100 dark:bg-primary-800 text-primary-900 dark:text-white rounded-lg text-xs font-semibold">' . $row->permissions_count . ' Permission</span>';
                    })
                    ->addColumn('guard_badge', function ($row) {
                        $type = $row->guard_name === 'api' ? 'success' : 'primary';
                        return '<x-badge type="' . $type . '">' . $row->guard_name . '</x-badge>';
                    })
                    ->addColumn('aksi', function ($row) {
                        return '
                            <div class="flex items-center justify-start gap-2">
                                <a href="' . route('data-master.jabatan.edit', $row->id) . '" class="p-1.5 text-primary-400 hover:text-primary-900 dark:hover:text-white cursor-pointer">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </a>
                                <button onclick="deleteJabatan(' . $row->id . ', \'' . $row->name . '\')" class="p-1.5 text-red-500 hover:text-red-600 cursor-pointer">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-16v1a3 3 0 01-6 0V4m6 0h1.5m-9 0H5" />
                                    </svg>
                                </button>
                            </div>
                        ';
                    })
                    ->rawColumns(['jumlah_permission', 'guard_badge', 'aksi'])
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
     * Show the form for creating a new resource.
     */
    public function create()
    {
        try {
            $permissions = Permission::all();
            $moduls = Permission::whereNotNull('modul')
                ->distinct()
                ->pluck('modul')
                ->filter()
                ->values();

            return view('data_master.jabatan.create', compact('permissions', 'moduls'));
        } catch (\Exception $e) {
            return redirect()->route('data-master.jabatan.index')->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255|unique:roles,name',
                'guard_name' => 'required|string|in:web,api',
                'permissions' => 'nullable|array',
                'permissions.*' => 'exists:permissions,id'
            ], [
                'name.required' => 'Nama jabatan wajib diisi',
                'name.unique' => 'Nama jabatan sudah ada',
                'guard_name.required' => 'Guard name wajib diisi',
                'guard_name.in' => 'Guard name harus web atau api',
                'permissions.*.exists' => 'Permission tidak valid'
            ]);

            if ($validator->fails()) {
                return redirect()->back()
                    ->withErrors($validator)
                    ->withInput();
            }

            DB::beginTransaction();

            $role = Role::create([
                'name' => $request->name,
                'guard_name' => $request->guard_name
            ]);

            // Sync permissions - get permission objects by IDs
            if ($request->has('permissions') && !empty($request->permissions)) {
                $permissions = Permission::whereIn('id', $request->permissions)->get();
                $role->syncPermissions($permissions);
            }

            // Activity log
            activity()
                ->performedOn($role)
                ->causedBy(auth()->user())
                ->withProperties(['attributes' => $role->toArray()])
                ->log('Menambahkan jabatan baru: ' . $role->name);

            DB::commit();

            return redirect()->route('data-master.jabatan.index')->with('success', 'Jabatan berhasil ditambahkan');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat menyimpan data: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        try {
            $role = Role::with('permissions')->findOrFail($id);
            $permissions = Permission::all();
            $moduls = Permission::whereNotNull('modul')
                ->distinct()
                ->pluck('modul')
                ->filter()
                ->values();

            $role_permission_ids = $role->permissions->pluck('id')->toArray();

            return view('data_master.jabatan.edit', compact('role', 'permissions', 'moduls', 'role_permission_ids'));
        } catch (\Exception $e) {
            return redirect()->route('data-master.jabatan.index')->with('error', 'Jabatan tidak ditemukan');
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        try {
            $role = Role::findOrFail($id);

            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255|unique:roles,name,' . $id,
                'guard_name' => 'required|string|in:web,api',
                'permissions' => 'nullable|array',
                'permissions.*' => 'exists:permissions,id'
            ], [
                'name.required' => 'Nama jabatan wajib diisi',
                'name.unique' => 'Nama jabatan sudah ada',
                'guard_name.required' => 'Guard name wajib diisi',
                'guard_name.in' => 'Guard name harus web atau api',
                'permissions.*.exists' => 'Permission tidak valid'
            ]);

            if ($validator->fails()) {
                return redirect()->back()
                    ->withErrors($validator)
                    ->withInput();
            }

            DB::beginTransaction();

            $old_data = $role->toArray();

            $role->update([
                'name' => $request->name,
                'guard_name' => $request->guard_name
            ]);

            // Sync permissions - get permission objects by IDs
            if ($request->has('permissions') && !empty($request->permissions)) {
                $permissions = Permission::whereIn('id', $request->permissions)->get();
                $role->syncPermissions($permissions);
            } else {
                $role->syncPermissions([]);
            }

            // Activity log
            activity()
                ->performedOn($role)
                ->causedBy(auth()->user())
                ->withProperties([
                    'old' => $old_data,
                    'attributes' => $role->toArray()
                ])
                ->log('Mengubah jabatan: ' . $role->name);

            DB::commit();

            return redirect()->route('data-master.jabatan.index')->with('success', 'Jabatan berhasil diperbarui');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat memperbarui data: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            $role = Role::findOrFail($id);
            $role_name = $role->name;

            // Activity log before delete
            activity()
                ->performedOn($role)
                ->causedBy(auth()->user())
                ->withProperties(['old' => $role->toArray()])
                ->log('Menghapus jabatan: ' . $role_name);

            $role->delete();

            return response()->json([
                'success' => true,
                'message' => 'Jabatan berhasil dihapus'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menghapus data: ' . $e->getMessage()
            ], 500);
        }
    }
}
