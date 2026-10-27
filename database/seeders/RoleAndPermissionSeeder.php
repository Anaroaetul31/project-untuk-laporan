<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RoleAndPermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cache permission Spatie
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // 1. DAFTAR PERMISSION LENGKAP
        $permissions = [
            // Presensi & Biometrik
            'presensi.masuk-pulang' => 'Melakukan presensi masuk & pulang dengan kamera biometrik',
            'presensi.lihat-semua'  => 'Melihat status presensi seluruh pegawai di kantor',

            // Rekap & Laporan Absensi
            'rekap.lihat'           => 'Melihat menu rekapitulasi absensi',
            'rekap.export'          => 'Download rekap absensi format Excel & PDF',

            // Manajemen Shift Kerja
            'shift.lihat'           => 'Melihat daftar shift & kalender kerja',
            'shift.kelola'          => 'Membuat, mengedit, dan menghapus master shift kantor',
            'shift.plotting'        => 'Menetapkan/assign shift harian & default shift karyawan',
            'shift.tukar'           => 'Mengajukan tukar shift antar karyawan',
            'shift.approval-tukar'  => 'Menyetujui atau menolak permohonan tukar shift karyawan',

            // Cuti Karyawan
            'cuti.ajukan'           => 'Mengajukan cuti pribadi',
            'cuti.kelola'           => 'Melihat seluruh permohonan cuti kantor',
            'cuti.approve'          => 'Menyetujui atau menolak permohonan cuti',

            // Lembur Karyawan
            'lembur.ajukan'         => 'Mengajukan lembur kerja mandiri',
            'lembur.kelola'         => 'Melihat seluruh pengajuan lembur kantor',
            'lembur.approve'        => 'Menyetujui atau menolak pengajuan lembur',

            // Penggajian (Payroll)
            'payroll.lihat-slip'    => 'Melihat dan mengunduh slip gaji milik sendiri',
            'payroll.kelola'        => 'Melihat daftar penggajian seluruh karyawan',
            'payroll.generate'      => 'Membuat / generate gaji bulanan otomatis',
            'payroll.cetak'         => 'Mencetak laporan slip gaji dan rekap penggajian',

            // Master Data & Organisasi
            'pegawai.lihat'         => 'Melihat daftar master data pegawai',
            'pegawai.kelola'        => 'Tambah, edit, dan hapus data pegawai',
            'jabatan.kelola'        => 'Kelola master data jabatan kantor',
            'divisi.kelola'         => 'Kelola master data divisi kantor',

            // Pengaturan Kantor & Role
            'pengaturan.kantor'     => 'Mengatur lokasi kantor, geofence, dan jam kerja',
            'roles.kelola'          => 'Mengatur hak akses permission dan role pengguna',
        ];

        foreach ($permissions as $permissionName => $desc) {
            Permission::firstOrCreate(
                ['name' => $permissionName, 'guard_name' => 'web']
            );
        }

        // 2. DAFTAR ROLE
        $roleAdmin = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $roleHrd = Role::firstOrCreate(['name' => 'hrd', 'guard_name' => 'web']);
        $roleManager = Role::firstOrCreate(['name' => 'manager', 'guard_name' => 'web']);
        $rolePegawai = Role::firstOrCreate(['name' => 'pegawai', 'guard_name' => 'web']);

        // 3. ASSIGN PERMISSIONS KE MASING-MASING ROLE
        // Admin: Seluruh hak akses
        $roleAdmin->syncPermissions(Permission::all());

        // HRD: Operasional HRD lengkap
        $roleHrd->syncPermissions([
            'presensi.masuk-pulang',
            'presensi.lihat-semua',
            'rekap.lihat',
            'rekap.export',
            'shift.lihat',
            'shift.kelola',
            'shift.plotting',
            'shift.tukar',
            'shift.approval-tukar',
            'cuti.ajukan',
            'cuti.kelola',
            'cuti.approve',
            'lembur.ajukan',
            'lembur.kelola',
            'lembur.approve',
            'payroll.lihat-slip',
            'payroll.kelola',
            'payroll.generate',
            'payroll.cetak',
            'pegawai.lihat',
            'pegawai.kelola',
            'jabatan.kelola',
            'divisi.kelola',
            'pengaturan.kantor',
            'roles.kelola',
        ]);

        // Manager / Supervisor: Manajemen operasional tim
        $roleManager->syncPermissions([
            'presensi.masuk-pulang',
            'presensi.lihat-semua',
            'rekap.lihat',
            'rekap.export',
            'shift.lihat',
            'shift.plotting',
            'shift.tukar',
            'shift.approval-tukar',
            'cuti.ajukan',
            'cuti.kelola',
            'cuti.approve',
            'lembur.ajukan',
            'lembur.kelola',
            'lembur.approve',
            'payroll.lihat-slip',
            'pegawai.lihat',
        ]);

        // Pegawai: Akses dasar presensi mandiri
        $rolePegawai->syncPermissions([
            'presensi.masuk-pulang',
            'shift.lihat',
            'shift.tukar',
            'cuti.ajukan',
            'lembur.ajukan',
            'payroll.lihat-slip',
        ]);

        // 4. SINKRONISASI USER YANG SUDAH ADA KE ROLE SPATIE
        $users = User::with('employee')->get();
        foreach ($users as $user) {
            $empRole = strtolower($user->employee?->role ?? 'pegawai');
            if (in_array($empRole, ['admin', 'super_admin'], true)) {
                $user->syncRoles([$roleAdmin]);
            } elseif ($empRole === 'hrd') {
                $user->syncRoles([$roleHrd]);
            } elseif (in_array($empRole, ['manager', 'supervisor'], true)) {
                $user->syncRoles([$roleManager]);
            } else {
                $user->syncRoles([$rolePegawai]);
            }
        }
    }
}
