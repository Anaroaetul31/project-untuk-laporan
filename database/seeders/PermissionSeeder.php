<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            'pegawai', 'user', 'role', 'permission', 'layanan', 'pelanggan', 'workorder-survey', 'workorder-installation', 'laporan', 'pelanggan-followup', 'planning-area', 'penawaran-customer'
        ];

        foreach ($permissions as $permission) {
            \Spatie\Permission\Models\Permission::create(['name' => $permission]);
        }

        $superAdminRole = \Spatie\Permission\Models\Role::where('name', 'Super Admin')->first();
        $superAdminRole->syncPermissions($permissions);
    }
}
