<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionController extends Controller
{
    /**
     * Display a listing of the permissions.
     */
    public function index(Request $request)
    {
        $allPermissions = Permission::all();
        $moduls = [];
        $guards = [];
        foreach($allPermissions as $p) {
            $guards[$p->guard_name] = $p->guard_name;
            $parts = explode('_', str_replace('-', '_', $p->name));
            $modul = count($parts) > 1 ? ucfirst($parts[1]) : ucfirst($parts[0]);
            $moduls[$modul] = $modul;
        }
        
        $moduls = array_values(array_unique($moduls));
        $guards = array_values(array_unique($guards));
        sort($moduls);

        return view('permission.index', compact('moduls', 'guards'));
    }

    /**
     * Get data for DataTables (Server-side)
     */
    public function getDataJson(Request $request)
    {
        $query = Permission::query();

        if ($request->filled('search') && isset($request->search['value'])) {
            $search = trim($request->search['value']);
            $query->where('name', 'like', "%{$search}%");
        }

        if ($request->filled('guard')) {
            $query->where('guard_name', $request->guard);
        }

        if ($request->filled('modul')) {
            $modulReq = strtolower($request->modul);
            // We have to filter this locally or using SQL LIKE, but because modul is derived from name...
            // e.g. tambah_pegawai -> Pegawai. 
            // Better to fetch and filter if there's a modul filter, or use SQL LIKE '%_modul%'
            // Since this is just a generic filter, we can do a LIKE search
            $query->where(function($q) use ($modulReq) {
                $q->where('name', 'like', "%_{$modulReq}%")
                  ->orWhere('name', 'like', "{$modulReq}%");
            });
        }

        $totalRecords = Permission::count();
        $totalFiltered = $query->count();

        if ($request->has('order')) {
            $orderColumnIndex = $request->order[0]['column'];
            $orderDir = $request->order[0]['dir'];
            $columns = ['id', 'name', 'id', 'guard_name', 'id'];

            if (isset($columns[$orderColumnIndex]) && $columns[$orderColumnIndex] != 'id') {
                $query->orderBy($columns[$orderColumnIndex], $orderDir);
            } else {
                $query->orderBy('name', 'asc');
            }
        } else {
            $query->orderBy('name', 'asc');
        }

        $start = $request->input('start', 0);
        $length = $request->input('length', 10);
        
        if ($length != -1) {
            $query->offset($start)->limit($length);
        }

        $permissions = $query->get();
        $data = [];

        foreach ($permissions as $permission) {
            $parts = explode('_', str_replace('-', '_', $permission->name));
            $modul = count($parts) > 1 ? ucfirst($parts[1]) : ucfirst($parts[0]);

            $aksiHtml = '<div class="flex items-center justify-center gap-2.5">';
            $aksiHtml .= '<button type="button" onclick="document.getElementById(\'editModal-' . $permission->id . '\').classList.remove(\'hidden\')" class="w-9 h-9 rounded-[14px] bg-emerald-50 text-emerald-600 hover:bg-emerald-100 border border-emerald-200/60 flex items-center justify-center transition-colors shadow-sm cursor-pointer" title="Edit Permission"><i class="fa-solid fa-pen-to-square text-xs"></i></button>';
            $aksiHtml .= '<form action="' . route('permission.destroy', $permission->id) . '" method="POST" onsubmit="return confirm(\'Yakin ingin menghapus permission ' . htmlspecialchars(addslashes($permission->name)) . '?\');">';
            $aksiHtml .= csrf_field();
            $aksiHtml .= method_field('DELETE');
            $aksiHtml .= '<button type="submit" class="w-9 h-9 rounded-[14px] bg-rose-50 text-rose-600 hover:bg-rose-100 border border-rose-200/60 flex items-center justify-center transition-colors shadow-sm cursor-pointer" title="Hapus Permission"><i class="fa-solid fa-trash-can text-xs"></i></button>';
            $aksiHtml .= '</form>';
            $aksiHtml .= '</div>';

            // Edit Modal HTML (embedded to render correctly when button clicked)
            $modalHtml = '<div id="editModal-' . $permission->id . '" class="fixed inset-0 z-[100] bg-slate-900/60 backdrop-blur-sm hidden flex-col items-center justify-center p-4 transition-all duration-300 whitespace-normal text-left" style="display: none; align-items: center; justify-content: center;">
                <div class="bg-white rounded-3xl shadow-2xl w-full max-w-lg overflow-hidden transform scale-100 transition-all mx-auto mt-20">
                    <form action="' . route('permission.update', $permission->id) . '" method="POST">
                        ' . csrf_field() . '
                        ' . method_field('PUT') . '
                        <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between bg-white">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center"><i class="fa-solid fa-pen-to-square"></i></div>
                                <div>
                                    <h3 class="text-lg font-bold text-slate-800 leading-tight">Edit Permission</h3>
                                    <p class="text-[11px] text-slate-500 font-medium">Ubah nama hak akses</p>
                                </div>
                            </div>
                            <button type="button" onclick="document.getElementById(\'editModal-' . $permission->id . '\').classList.add(\'hidden\'); document.getElementById(\'editModal-' . $permission->id . '\').style.display=\'none\';" class="w-8 h-8 rounded-full bg-slate-50 hover:bg-slate-100 text-slate-400 hover:text-slate-600 flex items-center justify-center transition-colors cursor-pointer"><i class="fa-solid fa-xmark"></i></button>
                        </div>
                        <div class="p-6 sm:p-8">
                            <label class="block text-sm font-bold text-slate-700 mb-2">Nama Permission <span class="text-rose-500">*</span></label>
                            <input type="text" name="name" value="' . htmlspecialchars($permission->name) . '" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm font-mono focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all placeholder:text-slate-400">
                            <div class="mt-4 p-4 bg-sky-50 border border-sky-100 rounded-xl flex gap-3.5 items-start">
                                <i class="fa-solid fa-circle-info text-sky-500 mt-0.5 text-sm"></i>
                                <p class="text-xs text-sky-700 leading-relaxed font-medium">Pastikan nama permission ditulis menggunakan huruf kecil dan garis bawah (underscore) untuk pemisah kata.</p>
                            </div>
                        </div>
                        <div class="px-6 sm:px-8 py-5 border-t border-slate-100 bg-slate-50 flex items-center justify-end gap-3">
                            <button type="button" onclick="document.getElementById(\'editModal-' . $permission->id . '\').classList.add(\'hidden\'); document.getElementById(\'editModal-' . $permission->id . '\').style.display=\'none\';" class="px-5 py-2.5 text-sm font-bold text-slate-600 bg-white border border-slate-300 rounded-xl hover:bg-slate-50 hover:text-slate-800 transition-colors shadow-sm cursor-pointer">Batal</button>
                            <button type="submit" class="px-5 py-2.5 text-sm font-bold text-white bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 rounded-xl shadow-md shadow-emerald-500/20 transition-all cursor-pointer"><i class="fa-solid fa-check mr-2"></i> Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>';

            // We need a script to fix modal display toggle
            $modalToggleFix = '<script>
                document.querySelector("[onclick=\"document.getElementById(\'editModal-' . $permission->id . '\').classList.remove(\'hidden\')\"]").onclick = function() {
                    const m = document.getElementById(\'editModal-' . $permission->id . '\');
                    m.classList.remove(\'hidden\');
                    m.style.display = \'flex\';
                };
            </script>';

            $data[] = [
                '',
                '<span class="font-bold text-slate-800 text-sm">' . htmlspecialchars($permission->name) . '</span>',
                '<span class="text-sm font-bold text-slate-800">' . htmlspecialchars($modul) . '</span>',
                '<span class="text-sm font-bold text-slate-800">' . htmlspecialchars($permission->guard_name ?? 'web') . '</span>',
                $aksiHtml . $modalHtml . $modalToggleFix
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
     * Show the form for creating a new permission.
     */
    public function create()
    {
        return view('permission.create');
    }

    /**
     * Store a newly created permission in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:permissions,name',
        ]);

        $permission = Permission::create(['name' => strtolower(str_replace(' ', '_', $request->name))]);

        // Secara otomatis berikan permission ini ke Super Admin
        $superAdmin = Role::where('name', 'Super Admin')->first();
        if ($superAdmin) {
            $superAdmin->givePermissionTo($permission);
        }

        return redirect()->route('permission.index')->with('success', 'Permission baru berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified permission.
     */
    public function edit(Permission $permission)
    {
        return view('permission.edit', compact('permission'));
    }

    /**
     * Update the specified permission in storage.
     */
    public function update(Request $request, Permission $permission)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:permissions,name,' . $permission->id,
        ]);

        $permission->update(['name' => strtolower(str_replace(' ', '_', $request->name))]);

        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        return redirect()->route('permission.index')->with('success', 'Permission berhasil diperbarui.');
    }

    /**
     * Remove the specified permission from storage.
     */
    public function destroy(Permission $permission)
    {
        $permission->delete();
        
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        return redirect()->route('permission.index')->with('success', 'Permission berhasil dihapus.');
    }
}
