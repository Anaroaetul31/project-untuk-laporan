<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class JabatanController extends Controller
{
    /**
     * Display a listing of the roles.
     */
    public function index(Request $request)
    {
        $permissions = Permission::all();
        return view('jabatan.index', compact('permissions'));
    }

    /**
     * Get data for DataTables (Server-side)
     */
    public function getDataJson(Request $request)
    {
        $query = Role::with('permissions')->withCount('users');

        if ($request->filled('search') && isset($request->search['value'])) {
            $search = trim($request->search['value']);
            $query->where('name', 'like', "%{$search}%");
        }

        $totalRecords = Role::count();
        $totalFiltered = $query->count();

        // Order logic
        if ($request->has('order')) {
            $orderColumnIndex = $request->order[0]['column'];
            $orderDir = $request->order[0]['dir'];
            
            // columns: 0=NO, 1=NAME, 2=PERMISSIONS, 3=GUARD, 4=AKSI
            $columns = ['id', 'name', 'id', 'guard_name', 'id'];

            if (isset($columns[$orderColumnIndex]) && $columns[$orderColumnIndex] != 'id') {
                $query->orderBy($columns[$orderColumnIndex], $orderDir);
            } else {
                $query->orderBy('name', 'asc');
            }
        } else {
            $query->orderBy('name', 'asc');
        }

        // Pagination
        $start = $request->input('start', 0);
        $length = $request->input('length', 10);
        
        if ($length != -1) {
            $query->offset($start)->limit($length);
        }

        $roles = $query->get();
        $data = [];

        foreach ($roles as $role) {
            
            // Permission HTML
            $permissionHtml = '';
            if ($role->name === 'Super Admin') {
                $permissionHtml = '<span class="inline-flex items-center px-3 py-1 bg-emerald-50 text-emerald-700 rounded-lg text-xs font-bold">All Access</span>';
            } else {
                $permissionHtml = '<span class="inline-flex items-center px-3 py-1 bg-slate-100 text-slate-600 rounded-lg text-xs font-bold">' . $role->permissions->count() . ' Permission</span>';
            }

            // Aksi HTML
            $aksiHtml = '<div class="flex items-center justify-center gap-2.5">';
            $aksiHtml .= '<a href="' . route('jabatan.edit', $role->id) . '" class="w-9 h-9 rounded-[14px] bg-emerald-50 text-emerald-600 hover:bg-emerald-100 border border-emerald-200/60 flex items-center justify-center transition-colors shadow-sm" title="Edit Jabatan"><i class="fa-solid fa-pen-to-square text-xs"></i></a>';
            
            if ($role->name !== 'Super Admin') {
                if ($role->users_count > 0) {
                    $aksiHtml .= '<div class="w-9 h-9 rounded-[14px] bg-slate-50 text-slate-400 border border-slate-200/60 flex items-center justify-center cursor-not-allowed" title="Jabatan sedang digunakan oleh pegawai dan tidak dapat dihapus"><i class="fa-solid fa-trash-can text-xs"></i></div>';
                } else {
                    $aksiHtml .= '<form action="' . route('jabatan.destroy', $role->id) . '" method="POST" onsubmit="return confirm(\'Yakin ingin menghapus jabatan ' . htmlspecialchars(addslashes($role->name)) . '?\');">';
                    $aksiHtml .= csrf_field();
                    $aksiHtml .= method_field('DELETE');
                    $aksiHtml .= '<button type="submit" class="w-9 h-9 rounded-[14px] bg-rose-50 text-rose-600 hover:bg-rose-100 border border-rose-200/60 flex items-center justify-center transition-colors shadow-sm" title="Hapus Jabatan"><i class="fa-solid fa-trash-can text-xs"></i></button>';
                    $aksiHtml .= '</form>';
                }
            } else {
                $aksiHtml .= '<div class="w-9 h-9 rounded-[14px] bg-slate-50 text-slate-400 border border-slate-200/60 flex items-center justify-center cursor-not-allowed" title="Super Admin tidak dapat dihapus"><i class="fa-solid fa-trash-can text-xs"></i></div>';
            }
            $aksiHtml .= '</div>';

            $data[] = [
                '',
                '<span class="font-bold text-slate-800 text-sm">' . htmlspecialchars($role->name) . '</span>',
                $permissionHtml,
                '<span class="text-sm font-bold text-slate-800">' . htmlspecialchars($role->guard_name) . '</span>',
                $aksiHtml
            ];
        }

        return response()->json([
            "draw" => intval($request->input('draw')),
            "recordsTotal" => intval($totalRecords),
            "recordsFiltered" => intval($totalFiltered),
            "data" => $data
        ]);
    }


    /**
     * Show the form for creating a new role.
     */
    public function create()
    {
        $permissions = Permission::all();
        return view('jabatan.create', compact('permissions'));
    }

    /**
     * Store a newly created role in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:roles,name',
            'permissions' => 'nullable|array',
        ]);

        $role = Role::create(['name' => $request->name]);

        if ($request->has('permissions')) {
            $role->syncPermissions($request->permissions);
        }

        return redirect()->route('jabatan.index')->with('success', 'Jabatan baru berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified role.
     */
    public function edit(Role $jabatan)
    {
        $permissions = Permission::all();
        $rolePermissions = $jabatan->permissions->pluck('name')->toArray();

        return view('jabatan.edit', compact('jabatan', 'permissions', 'rolePermissions'));
    }

    /**
     * Update the specified role in storage.
     */
    public function update(Request $request, Role $jabatan)
    {
        // Prevent changing name of Super Admin
        if ($jabatan->name === 'Super Admin' && $request->name !== 'Super Admin') {
            return redirect()->route('jabatan.index')->with('error', 'Nama jabatan Super Admin tidak dapat diubah.');
        }

        $request->validate([
            'name' => 'required|string|max:255|unique:roles,name,' . $jabatan->id,
            'permissions' => 'nullable|array',
        ]);

        $jabatan->update(['name' => $request->name]);

        if ($request->has('permissions')) {
            $jabatan->syncPermissions($request->permissions);
        } else {
            $jabatan->syncPermissions([]);
        }

        return redirect()->route('jabatan.index')->with('success', 'Data jabatan berhasil diperbarui.');
    }

    /**
     * Remove the specified role from storage.
     */
    public function destroy(Role $jabatan)
    {
        if ($jabatan->name === 'Super Admin') {
            return redirect()->route('jabatan.index')->with('error', 'Jabatan Super Admin tidak dapat dihapus karena ini adalah role sistem inti.');
        }

        // Optional: Check if role is used by users
        if ($jabatan->users()->count() > 0) {
            return redirect()->route('jabatan.index')->with('error', 'Jabatan ini tidak dapat dihapus karena sedang digunakan oleh beberapa pegawai.');
        }

        $jabatan->delete();
        return redirect()->route('jabatan.index')->with('success', 'Jabatan berhasil dihapus.');
    }
}
