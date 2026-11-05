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
        // $wilayahJakarta = WilayahPelayanan::firstOrCreate(['nama_wilayah' => 'Cabang Jakarta']);
        // $wilayahBandung = WilayahPelayanan::firstOrCreate(['nama_wilayah' => 'Cabang Bandung']);

        // ============================================================
        // 3. Buat SEMUA Permissions
        // ============================================================
        $permissions = [
            // Master Data
            'view_barang', 'kelola_barang', 
            'view_kategori_barang', 'kelola_kategori_barang',
            'view_pemasok', 'kelola_pemasok', 
            'view_gudang', 'kelola_gudang', 
            'kelola_wilayah',
            
            // Pengadaan
            'view_po', 'buat_po', 'edit_po', 'hapus_po', 'approve_po',
            'view_faktur', 'kelola_faktur',
            
            // Gudang & Aset
            'view_transaksi_gudang', 'kelola_transaksi_gudang', 'terima_barang',
            'view_pengajuan_transfer', 'kelola_pengajuan_transfer',
            'view_aset', 'kelola_aset',
            
            // Administrasi
            'lihat_laporan',
            'view_pegawai', 'kelola_pegawai',
            'kelola_jabatan',
            'kelola_permission',
            'lihat_log_aktivitas',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // ============================================================
        // 4. Buat Roles dan berikan Permission
        // ============================================================

        // Staff Purchasing: Entry data pengadaan
        $roleStaff = Role::firstOrCreate(['name' => 'Staff Purchasing']);
        $roleStaff->syncPermissions([
            'view_barang', 'view_pemasok',
            'view_po', 'buat_po', 'edit_po', 'hapus_po',
            'view_faktur', 'kelola_faktur'
        ]);

        // Staff Gudang: Kelola fisik barang dan aset
        $roleStaffGudang = Role::firstOrCreate(['name' => 'Staff Gudang']);
        $roleStaffGudang->syncPermissions([
            'view_barang', 'view_gudang',
            'view_transaksi_gudang', 'kelola_transaksi_gudang', 'terima_barang',
            'view_aset', 'kelola_aset'
        ]);

        // Manager Purchasing: Pengawasan & persetujuan
        $roleManager = Role::firstOrCreate(['name' => 'Manager Purchasing']);
        $roleManager->syncPermissions([
            'view_barang', 'view_pemasok', 'view_gudang',
            'view_po', 'approve_po',
            'view_faktur',
            'view_transaksi_gudang',
            'view_aset',
            'lihat_laporan'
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
            // 'wilayah_pelayanan_id' => $wilayahJakarta->id,
        ]);
        $staff->syncRoles([$roleStaff]);

        // Akun 2: Staff Gudang
        $gudang = User::create([
            'name'                 => 'Staff Gudang',
            'email'                => 'gudang@example.com',
            'username'             => 'staff_gudang',
            'password'             => bcrypt('password'),
            'status'               => true,
            // 'wilayah_pelayanan_id' => $wilayahJakarta->id,
        ]);
        $gudang->syncRoles([$roleStaffGudang]);

        // Akun 3: Manager Purchasing
        $manager = User::create([
            'name'                 => 'Manager Purchasing',
            'email'                => 'manager@example.com',
            'username'             => 'manager_purchasing',
            'password'             => bcrypt('password'),
            'status'               => true,
            // 'wilayah_pelayanan_id' => $wilayahBandung->id,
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
