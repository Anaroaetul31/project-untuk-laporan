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
    public function index()
    {
        // Sort permissions by name
        $permissions = Permission::with('roles')->orderBy('name', 'asc')->get();
        return view('permission.index', compact('permissions'));
    }

    /**
     * Show the form for creating a new permission.
     */
    public function create()
    {
        $roles = Role::orderBy('name', 'asc')->get();
        return view('permission.create', compact('roles'));
    }

    /**
     * Store a newly created permission in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:permissions,name',
            'roles' => 'nullable|array',
        ]);

        $permission = Permission::create(['name' => strtolower(str_replace(' ', '_', $request->name))]);

        if ($request->has('roles') && is_array($request->roles)) {
            $permission->syncRoles($request->roles);
        }

        return redirect()->route('permission.index')->with('success', 'Permission baru berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified permission.
     */
    public function edit(Permission $permission)
    {
        $roles = Role::orderBy('name', 'asc')->get();
        return view('permission.edit', compact('permission', 'roles'));
    }

    /**
     * Update the specified permission in storage.
     */
    public function update(Request $request, Permission $permission)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:permissions,name,' . $permission->id,
            'roles' => 'nullable|array',
        ]);

        $permission->update(['name' => strtolower(str_replace(' ', '_', $request->name))]);
        
        // Ensure roles is an array even if empty (to detach all)
        $roles = $request->has('roles') && is_array($request->roles) ? $request->roles : [];
        $permission->syncRoles($roles);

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
