<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionController extends Controller
{
    /**
     * Tampilkan Halaman Manajemen Role & Permission
     */
    public function index()
    {
        $roles = Role::with('permissions')->withCount('users')->get();
        $permissions = Permission::all();

        // Kelompokkan Permission berdasarkan modul agar tampilan rapi
        $groupedPermissions = [
            'Presensi & Biometrik' => $permissions->filter(fn ($p) => str_starts_with($p->name, 'presensi.')),
            'Rekap & Laporan Absensi' => $permissions->filter(fn ($p) => str_starts_with($p->name, 'rekap.')),
            'Manajemen Shift Kerja' => $permissions->filter(fn ($p) => str_starts_with($p->name, 'shift.')),
            'Cuti Karyawan' => $permissions->filter(fn ($p) => str_starts_with($p->name, 'cuti.')),
            'Lembur Karyawan' => $permissions->filter(fn ($p) => str_starts_with($p->name, 'lembur.')),
            'Penggajian (Payroll)' => $permissions->filter(fn ($p) => str_starts_with($p->name, 'payroll.')),
            'Master Data Organisasi' => $permissions->filter(fn ($p) => str_starts_with($p->name, 'pegawai.') || str_starts_with($p->name, 'jabatan.') || str_starts_with($p->name, 'divisi.')),
            'Pengaturan & Hak Akses' => $permissions->filter(fn ($p) => str_starts_with($p->name, 'pengaturan.') || str_starts_with($p->name, 'roles.')),
        ];

        // Label manusiawi untuk permission
        $permissionLabels = [
            'presensi.masuk-pulang' => 'Absen Masuk & Pulang Biometrik',
            'presensi.lihat-semua' => 'Lihat Status Presensi Seluruh Pegawai',
            'rekap.lihat' => 'Akses Menu Rekap Absensi',
            'rekap.export' => 'Download Rekap Excel & PDF',
            'shift.lihat' => 'Lihat Jadwal Shift & Kalender',
            'shift.kelola' => 'Tambah, Edit & Hapus Master Shift',
            'shift.plotting' => 'Plotting / Menugaskan Shift Karyawan',
            'shift.tukar' => 'Mengajukan Tukar Shift Antar Rekan',
            'shift.approval-tukar' => 'Approval (Setujui/Tolak) Tukar Shift',
            'cuti.ajukan' => 'Mengajukan Cuti Mandiri',
            'cuti.kelola' => 'Lihat Daftar Permohonan Cuti',
            'cuti.approve' => 'Approval (Setujui/Tolak) Cuti',
            'lembur.ajukan' => 'Mengajukan Lembur Mandiri',
            'lembur.kelola' => 'Lihat Daftar Pengajuan Lembur',
            'lembur.approve' => 'Approval (Setujui/Tolak) Lembur',
            'payroll.lihat-slip' => 'Lihat & Download Slip Gaji Pribadi',
            'payroll.kelola' => 'Akses Menu Penggajian Karyawan',
            'payroll.generate' => 'Generate Penggajian Bulanan',
            'payroll.cetak' => 'Cetak Slip & Laporan Gaji',
            'pegawai.lihat' => 'Lihat Master Data Pegawai',
            'pegawai.kelola' => 'Tambah, Edit & Hapus Pegawai',
            'jabatan.kelola' => 'Kelola Master Jabatan',
            'divisi.kelola' => 'Kelola Master Divisi',
            'pengaturan.kantor' => 'Kelola Lokasi, Radius & Jam Kantor',
            'roles.kelola' => 'Kelola Hak Akses & Matriks Role',
        ];

        // Daftar Pegawai/User untuk Tab Penetapan Role
        $users = User::with(['roles', 'employee'])->paginate(20);

        return view('hrd.roles.index', compact(
            'roles',
            'permissions',
            'groupedPermissions',
            'permissionLabels',
            'users'
        ));
    }

    /**
     * Tambah Permission Baru
     */
    public function storePermission(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100|unique:permissions,name',
            'guard_name' => 'nullable|string|max:50',
        ], [
            'name.required' => 'Nama permission wajib diisi.',
            'name.unique' => 'Nama permission sudah ada.',
        ]);

        $permission = Permission::create([
            'name' => trim($request->name),
            'guard_name' => $request->guard_name ?: 'web',
        ]);

        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        return redirect()->route('hrd.roles.index')->with('success', "Permission '{$permission->name}' berhasil ditambahkan!");
    }

    /**
     * Update Permission
     */
    public function updatePermission(Request $request, $id)
    {
        $permission = Permission::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:100|unique:permissions,name,'.$permission->id,
            'guard_name' => 'nullable|string|max:50',
        ], [
            'name.required' => 'Nama permission wajib diisi.',
            'name.unique' => 'Nama permission sudah ada.',
        ]);

        $permission->update([
            'name' => trim($request->name),
            'guard_name' => $request->guard_name ?: 'web',
        ]);

        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        return redirect()->route('hrd.roles.index')->with('success', "Permission '{$permission->name}' berhasil diperbarui!");
    }

    /**
     * Hapus Permission
     */
    public function destroyPermission($id)
    {
        $permission = Permission::findOrFail($id);
        $name = $permission->name;
        $permission->delete();

        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        return redirect()->route('hrd.roles.index')->with('success', "Permission '{$name}' berhasil dihapus!");
    }

    /**
     * Tampilkan Halaman Daftar Role (Halaman Penuh)
     */
    public function rolesList()
    {
        $roles = Role::with('permissions')->withCount('users')->get();

        return view('hrd.roles.list', compact('roles'));
    }

    /**
     * Tampilkan Halaman Edit Role & Hak Akses Permission (Sesuai Referensi Gambar)
     */
    public function editRole($id)
    {
        $role = Role::with('permissions')->findOrFail($id);
        $permissions = Permission::all();

        // Kelompokkan Permission berdasarkan modul
        $groupedPermissions = [
            'Presensi & Biometrik' => $permissions->filter(fn ($p) => str_starts_with($p->name, 'presensi.')),
            'Rekap & Laporan Absensi' => $permissions->filter(fn ($p) => str_starts_with($p->name, 'rekap.')),
            'Manajemen Shift Kerja' => $permissions->filter(fn ($p) => str_starts_with($p->name, 'shift.')),
            'Cuti Karyawan' => $permissions->filter(fn ($p) => str_starts_with($p->name, 'cuti.')),
            'Lembur Karyawan' => $permissions->filter(fn ($p) => str_starts_with($p->name, 'lembur.')),
            'Penggajian (Payroll)' => $permissions->filter(fn ($p) => str_starts_with($p->name, 'payroll.')),
            'Master Data Organisasi' => $permissions->filter(fn ($p) => str_starts_with($p->name, 'pegawai.') || str_starts_with($p->name, 'jabatan.') || str_starts_with($p->name, 'divisi.')),
            'Pengaturan & Hak Akses' => $permissions->filter(fn ($p) => str_starts_with($p->name, 'pengaturan.') || str_starts_with($p->name, 'roles.')),
        ];

        // Permission tambahan non-standar (misal Po, Aset, Barang, Faktur, dll jika ada)
        $standardKeys = ['presensi.', 'rekap.', 'shift.', 'cuti.', 'lembur.', 'payroll.', 'pegawai.', 'jabatan.', 'divisi.', 'pengaturan.', 'roles.'];
        $customPerms = $permissions->filter(function ($p) use ($standardKeys) {
            foreach ($standardKeys as $key) {
                if (str_starts_with($p->name, $key)) {
                    return false;
                }
            }

            return true;
        });

        if ($customPerms->isNotEmpty()) {
            $groupedPermissions['Permission Lainnya'] = $customPerms;
        }

        $rolePermissionNames = $role->permissions->pluck('name')->toArray();

        return view('hrd.roles.edit', compact('role', 'groupedPermissions', 'rolePermissionNames'));
    }

    /**
     * Update Nama Role dan Hak Akses Permission-nya
     */
    public function updateRole(Request $request, $id)
    {
        $role = Role::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:50|unique:roles,name,' . $role->id,
            'guard_name' => 'nullable|string|max:50',
            'permissions' => 'nullable|array',
        ]);

        $role->name = strtolower(trim($request->name));
        if ($request->filled('guard_name')) {
            $role->guard_name = trim($request->guard_name);
        }
        $role->save();

        // Sync permissions
        $permissions = $request->input('permissions', []);
        $role->syncPermissions($permissions);

        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        return redirect()->route('hrd.roles.list')->with('success', "Role '{$role->name}' dan hak akses permission berhasil diperbarui!");
    }

    /**
     * Tambah Role Baru
     */
    public function storeRole(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:50|unique:roles,name',
        ], [
            'name.required' => 'Nama role wajib diisi.',
            'name.unique' => 'Nama role sudah terdaftar.',
        ]);

        $role = Role::create([
            'name' => strtolower(trim($request->name)),
            'guard_name' => 'web',
        ]);

        return redirect()->route('hrd.roles.index')->with('success', "Role {$role->name} berhasil ditambahkan!");
    }

    /**
     * Update Permissions untuk Role Tertentu (Matriks Checkbox)
     */
    public function updateRolePermissions(Request $request, $id)
    {
        $role = Role::findOrFail($id);

        $permissions = $request->input('permissions', []);
        $role->syncPermissions($permissions);

        // Reset cache permission Spatie
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        return redirect()->route('hrd.roles.index', ['tab' => 'matriks', 'role_id' => $role->id])
            ->with('success', "Hak akses untuk role '{$role->name}' berhasil diperbarui!");
    }

    /**
     * Tetapkan Role ke Pengguna
     */
    public function assignUserRole(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:pengguna,id',
            'role_name' => 'required|exists:roles,name',
        ]);

        $user = User::findOrFail($request->user_id);
        $roleName = strtolower(trim($request->role_name));

        // Sinkronisasi Spatie role
        $user->syncRoles([$roleName]);

        // Sinkronisasi juga ke kolom role di Employee jika ada
        if ($user->employee) {
            $user->employee->update(['role' => $roleName]);
        }

        // Reset cache
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        return redirect()->back()->with('success', "Role pengguna {$user->nama} ({$user->email}) berhasil diubah menjadi {$roleName}!");
    }

    /**
     * Hapus Role Kustom
     */
    public function destroyRole($id)
    {
        $role = Role::findOrFail($id);

        if (in_array(strtolower($role->name), ['manager', 'admin', 'super_admin'], true)) {
            return redirect()->back()->with('error', "Role sistem utama ({$role->name}) tidak boleh dihapus!");
        }

        if ($role->users()->count() > 0) {
            return redirect()->back()->with('error', "Role {$role->name} masih digunakan oleh {$role->users()->count()} pengguna. Harap pindahkan role pengguna terlebih dahulu.");
        }

        $roleName = $role->name;
        $role->delete();

        // Reset cache
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        return redirect()->route('hrd.roles.index')->with('success', "Role {$roleName} berhasil dihapus.");
    }
}
