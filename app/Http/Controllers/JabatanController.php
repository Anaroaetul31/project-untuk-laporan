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
    public function index()
    {
        $roles = Role::with('permissions')->withCount('users')->get();
        return view('jabatan.index', compact('roles'));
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
