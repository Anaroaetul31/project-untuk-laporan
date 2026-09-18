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
        $query = Permission::with('roles')->orderBy('name', 'asc');

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('guard')) {
            $query->where('guard_name', $request->guard);
        }

        $permissions = $query->get();

        if ($request->filled('modul')) {
            $permissions = $permissions->filter(function($p) use ($request) {
                $parts = explode('_', str_replace('-', '_', $p->name));
                $modul = count($parts) > 1 ? ucfirst($parts[1]) : ucfirst($parts[0]);
                return strtolower($modul) === strtolower($request->modul);
            });
        }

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

        if ($request->ajax()) {
            return response()->json([
                'html' => view('permission.partials.table', compact('permissions'))->render()
            ]);
        }

        return view('permission.index', compact('permissions', 'moduls', 'guards'));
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
