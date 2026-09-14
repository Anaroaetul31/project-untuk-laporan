<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\WilayahPelayanan;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class PegawaiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pegawais = User::with(['wilayahPelayanan', 'roles'])->latest()->get();
        return view('pegawai.index', compact('pegawais'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $wilayahs = WilayahPelayanan::all();
        $roles = Role::all();
        $permissions = Permission::all();
        return view('pegawai.create', compact('wilayahs', 'roles', 'permissions'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'kontak' => 'nullable|string|max:50',
            'wilayah_pelayanan_id' => 'nullable|exists:wilayah_pelayanans,id',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'required|boolean',
            'roles' => 'nullable|array',
            'permissions' => 'nullable|array',
        ]);

        $data = $request->except(['password', 'foto', 'roles', 'permissions']);
        $data['password'] = Hash::make($request->password);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('foto_pegawai', 'public');
        }

        $user = User::create($data);

        if ($request->has('roles')) {
            $user->syncRoles($request->roles);
        }

        if ($request->has('permissions')) {
            $user->syncPermissions($request->permissions);
        }

        return redirect()->route('pegawai.index')->with('success', 'Data pegawai berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // Not used for now
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $pegawai)
    {
        $wilayahs = WilayahPelayanan::all();
        $roles = Role::all();
        $permissions = Permission::all();
        $userRoles = $pegawai->roles->pluck('name')->toArray();
        $userPermissions = $pegawai->permissions->pluck('name')->toArray();

        return view('pegawai.edit', compact('pegawai', 'wilayahs', 'roles', 'permissions', 'userRoles', 'userPermissions'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $pegawai)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username,' . $pegawai->id,
            'email' => 'required|string|email|max:255|unique:users,email,' . $pegawai->id,
            'password' => 'nullable|string|min:8|confirmed',
            'kontak' => 'nullable|string|max:50',
            'wilayah_pelayanan_id' => 'nullable|exists:wilayah_pelayanans,id',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'required|boolean',
            'roles' => 'nullable|array',
            'permissions' => 'nullable|array',
        ]);

        $data = $request->except(['password', 'foto', 'roles', 'permissions']);
        
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        if ($request->hasFile('foto')) {
            // Delete old photo if exists
            if ($pegawai->foto && Storage::disk('public')->exists($pegawai->foto)) {
                Storage::disk('public')->delete($pegawai->foto);
            }
            $data['foto'] = $request->file('foto')->store('foto_pegawai', 'public');
        }

        $pegawai->update($data);

        // Sync Roles
        if ($request->has('roles')) {
            $pegawai->syncRoles($request->roles);
        } else {
            $pegawai->syncRoles([]);
        }

        // Sync Direct Permissions
        if ($request->has('permissions')) {
            $pegawai->syncPermissions($request->permissions);
        } else {
            $pegawai->syncPermissions([]);
        }

        return redirect()->route('pegawai.index')->with('success', 'Data pegawai berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $pegawai)
    {
        // Prevent deleting oneself
        if (auth()->id() === $pegawai->id) {
            return redirect()->route('pegawai.index')->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        if ($pegawai->foto && Storage::disk('public')->exists($pegawai->foto)) {
            Storage::disk('public')->delete($pegawai->foto);
        }

        $pegawai->delete();
        return redirect()->route('pegawai.index')->with('success', 'Data pegawai berhasil dihapus.');
    }
}
