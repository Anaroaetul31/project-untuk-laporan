<?php

namespace App\Http\Controllers\DataMaster;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Crypt;
use App\Models\Pegawai;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $roles = Role::orderBy('name')->pluck('name');
            return view('data_master.user.index', compact('roles'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Get data for DataTables.
     */
    public function getData(Request $request)
    {
        try {
            if ($request->ajax()) {
                $users = User::with('roles:id,name')->select('users.*');

                return DataTables::of($users)
                    ->addIndexColumn()
                    ->addColumn('nama', function ($user) {
                        $avatar_url = 'https://ui-avatars.com/api/?name=' . urlencode($user->name) . '&background=1e1e2d&color=fff';
                        return '
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full overflow-hidden bg-primary-100 shrink-0">
                                    <img src="' . $avatar_url . '" alt="Avatar">
                                </div>
                                <div>
                                    <div class="font-bold text-primary-900 dark:text-white">' . $user->name . '</div>
                                    <div class="text-xs text-primary-400">' . $user->email . '</div>
                                </div>
                            </div>
                        ';
                    })
                    ->addColumn('role', function ($user) {
                        $roles = $user->roles->pluck('name')->toArray();
                        if (empty($roles)) {
                            return '<x-badge type="gray">Tidak Ada Role</x-badge>';
                        }
                        return '<x-badge type="primary">' . implode(', ', $roles) . '</x-badge>';
                    })
                    ->addColumn('status_badge', function ($user) {
                        $type = $user->status === 'Aktif' ? 'success' : 'danger';
                        return '<x-badge type="' . $type . '">' . $user->status . '</x-badge>';
                    })
                    ->addColumn('aksi', function ($user) {

                        $detail_url = route('user.show', $user->id);
                        $edit_url   = route('user.edit', $user->id);

                        return '
                            <div class="flex items-center justify-center gap-2">

                                <a href="' . $detail_url . '" title="Detail User"
                                    class="p-1.5 text-primary-400 hover:text-blue-600 dark:hover:text-blue-400 transition-colors">

                                    <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24" stroke-width="2">
                                        <path stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8S1 12 1 12z"/>
                                        <circle cx="12" cy="12" r="3"/>
                                    </svg>

                                </a>

                                <a href="' . $edit_url . '" title="Edit User"
                                    class="p-1.5 text-primary-400 hover:text-primary-900 dark:hover:text-white transition-colors">

                                    <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24" stroke-width="2">
                                        <path stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586"/>
                                    </svg>

                                </a>

                            </div>
                        ';
                    })
                    ->rawColumns(['nama', 'role', 'status_badge', 'aksi'])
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
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        try {
            $user = User::with(['roles', 'permissions'])->findOrFail($id);
            $roles = Role::all();
            $permissions = Permission::all();
            $moduls = Permission::whereNotNull('modul')
                ->distinct()
                ->pluck('modul')
                ->filter()
                ->values();

            // Get all permission IDs that user has (both direct and from roles)
            $user_permission_ids = $user->getAllPermissions()->pluck('id')->toArray();

            return view('data_master.user.edit', compact('user', 'roles', 'permissions', 'moduls', 'user_permission_ids'));
        } catch (\Exception $e) {
            return redirect()->route('user.index')->with('error', 'User tidak ditemukan');
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        try {
            $user = User::findOrFail($id);

            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255',
                'username' => 'required|string|max:255|unique:users,username,' . $id,
                'email' => 'required|email|max:255|unique:users,email,' . $id,
                'status' => 'required|in:Aktif,Nonaktif',
                'role_id' => 'nullable|exists:roles,id',
                'permissions' => 'nullable|array',
                'permissions.*' => 'exists:permissions,id',
                'password' => 'nullable|confirmed|min:6',
            ], [
                'name.required' => 'Nama wajib diisi',
                'username.required' => 'Username wajib diisi',
                'username.unique' => 'Username sudah digunakan',
                'email.required' => 'Email wajib diisi',
                'email.email' => 'Format email tidak valid',
                'email.unique' => 'Email sudah digunakan',
                'status.required' => 'Status wajib diisi',
                'status.in' => 'Status harus Aktif atau Nonaktif',
                'role_id.exists' => 'Role tidak valid',
                'permissions.*.exists' => 'Permission tidak valid',
                'password.min' => 'Password minimal 6 karakter',
                'password.confirmed' => 'Konfirmasi password tidak sesuai',
            ]);

            if ($validator->fails()) {
                return redirect()->back()
                    ->withErrors($validator)
                    ->withInput();
            }

            DB::beginTransaction();

            $old_data = $user->toArray();

            // Update user basic data
            $data = [
                'name'     => $request->name,
                'username' => $request->username,
                'email'    => $request->email,
                'status'   => $request->status,
            ];

            if ($request->filled('password')) {
                $data['password'] = Crypt::encryptString($request->password);
            }

            $user->update($data);

            // Update role
            if ($request->has('role_id') && $request->role_id) {
                $role = Role::findOrFail($request->role_id);
                $user->syncRoles([$role->name]);
            } else {
                $user->syncRoles([]);
            }

            $pegawai = Pegawai::where('user_id', $user->id)->first();

            if ($pegawai) {

                $pegawai->nama = $request->name;

                $pegawai->is_active = $request->status === 'Aktif';

                $pegawai->jabatan = $request->role_id;

                $pegawai->save();
            }

            // Sync direct permissions - get permission objects by IDs
            if ($request->has('permissions') && !empty($request->permissions)) {
                $permissions = Permission::whereIn('id', $request->permissions)->get();
                $user->syncPermissions($permissions);
            } else {
                $user->syncPermissions([]);
            }

            // Activity log
            activity()
                ->performedOn($user)
                ->causedBy(auth()->user())
                ->withProperties([
                    'old' => $old_data,
                    'attributes' => $user->toArray()
                ])
                ->log('Mengubah data user: ' . $user->name);

            DB::commit();

            return redirect()->route('user.index')->with('success', 'Data user berhasil diperbarui');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat memperbarui data: ' . $e->getMessage());
        }
    }

    /**
     * Get role permissions for AJAX request.
     */
    public function getRolePermissions($role_id)
    {
        try {
            $role = Role::with('permissions:id')->findOrFail($role_id);
            $permission_ids = $role->permissions->pluck('id')->toArray();

            return response()->json([
                'success' => true,
                'permission_ids' => $permission_ids
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    public function show($id)
    {
        try {

            $user = User::with(['roles', 'permissions'])->findOrFail($id);

            $password = null;

            if (auth()->user()->hasRole('Super Admin')) {

                try {

                    $password = Crypt::decryptString($user->password);
                } catch (\Exception $e) {

                    $password = 'Password belum dimigrasikan';
                }
            }

            return view('user.detail', compact('user', 'password'));
        } catch (\Exception $e) {

            return redirect()
                ->route('user.index')
                ->with('error', 'User tidak ditemukan');
        }
    }
}
