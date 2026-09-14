<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;
use App\Models\WilayahPelayanan;

class RoleAndPermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cache permissions Spatie
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // ============================================================
        // 1. Hapus semua user lama beserta relasinya
        // ============================================================
        \DB::table('model_has_roles')->delete();
        \DB::table('model_has_permissions')->delete();
        User::query()->delete();

        // ============================================================
        // 2. Buat Wilayah Pelayanan
        // ============================================================
        $wilayahJakarta = WilayahPelayanan::firstOrCreate(['nama_wilayah' => 'Cabang Jakarta']);
        $wilayahBandung = WilayahPelayanan::firstOrCreate(['nama_wilayah' => 'Cabang Bandung']);

        // ============================================================
        // 3. Buat SEMUA Permissions
        // ============================================================
        Permission::firstOrCreate(['name' => 'buat_po']);                 // Membuat PO baru
        Permission::firstOrCreate(['name' => 'edit_po']);                 // Mengedit PO
        Permission::firstOrCreate(['name' => 'hapus_po']);                // Menghapus PO
        Permission::firstOrCreate(['name' => 'approve_po']);              // Menyetujui PO
        Permission::firstOrCreate(['name' => 'lihat_laporan']);           // Melihat halaman Laporan
        Permission::firstOrCreate(['name' => 'kelola_transaksi_gudang']); // Input keluar/masuk barang
        Permission::firstOrCreate(['name' => 'kelola_aset']);             // Mencatat & mengelola aset

        // ============================================================
        // 4. Buat Roles dan berikan Permission
        // ============================================================

        // Staff Purchasing: Entry data pengadaan
        $roleStaff = Role::firstOrCreate(['name' => 'Staff Purchasing']);
        $roleStaff->syncPermissions(['buat_po', 'edit_po']);

        // Staff Gudang: Kelola fisik barang dan aset
        $roleStaffGudang = Role::firstOrCreate(['name' => 'Staff Gudang']);
        $roleStaffGudang->syncPermissions(['kelola_transaksi_gudang', 'kelola_aset']);

        // Manager Purchasing: Pengawasan & persetujuan
        $roleManager = Role::firstOrCreate(['name' => 'Manager Purchasing']);
        $roleManager->syncPermissions([
            'buat_po', 'edit_po', 'approve_po',
            'lihat_laporan', 'kelola_transaksi_gudang', 'kelola_aset',
        ]);

        // Super Admin: Semua akses tanpa batasan
        $roleSuperAdmin = Role::firstOrCreate(['name' => 'Super Admin']);
        $roleSuperAdmin->syncPermissions(Permission::all());

        // ============================================================
        // 5. Buat 4 Akun Baru (@example.com | password: password)
        // ============================================================

        // Akun 1: Staff Purchasing
        $staff = User::create([
            'name'                 => 'Staff Purchasing',
            'email'                => 'staff@example.com',
            'username'             => 'staff_purchasing',
            'password'             => bcrypt('password'),
            'status'               => true,
            'wilayah_pelayanan_id' => $wilayahJakarta->id,
        ]);
        $staff->syncRoles([$roleStaff]);

        // Akun 2: Staff Gudang
        $gudang = User::create([
            'name'                 => 'Staff Gudang',
            'email'                => 'gudang@example.com',
            'username'             => 'staff_gudang',
            'password'             => bcrypt('password'),
            'status'               => true,
            'wilayah_pelayanan_id' => $wilayahJakarta->id,
        ]);
        $gudang->syncRoles([$roleStaffGudang]);

        // Akun 3: Manager Purchasing
        $manager = User::create([
            'name'                 => 'Manager Purchasing',
            'email'                => 'manager@example.com',
            'username'             => 'manager_purchasing',
            'password'             => bcrypt('password'),
            'status'               => true,
            'wilayah_pelayanan_id' => $wilayahBandung->id,
        ]);
        $manager->syncRoles([$roleManager]);

        // Akun 4: Super Admin
        $superAdmin = User::create([
            'name'                 => 'Super Admin',
            'email'                => 'admin@example.com',
            'username'             => 'super_admin',
            'password'             => bcrypt('password'),
            'status'               => true,
            'wilayah_pelayanan_id' => null,
        ]);
        $superAdmin->syncRoles([$roleSuperAdmin]);
    }
}
