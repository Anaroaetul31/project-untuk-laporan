<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Define modules with their modul name
        $modules = [
            'User' => 'User',
            'Pegawai' => 'Pegawai',
            'Role' => 'Data Master',
            'Permission' => 'Data Master',
            'WilayahPelayanan' => 'Data Master',
            'PelangganCorporate' => 'Pelanggan Corporate',
        ];

        // Define CRUD actions
        $crud_actions = ['create', 'read', 'update', 'delete'];

        // Generate permissions
        foreach ($modules as $module_key => $modul_name) {
            foreach ($crud_actions as $action) {
                $permission_name = $action . '-' . strtolower($module_key);
                
                Permission::create([
                    'name' => $permission_name,
                    'modul' => $modul_name,
                    'guard_name' => 'web'
                ]);
            }
        }
    }
}
