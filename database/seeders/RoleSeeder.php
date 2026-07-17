<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = ['Super Admin', 'Admin', 'Admin HO', 'Marketing', 'SPV Marketing',
            'Teknisi', 'SS Teknisi', 'Kepala Cabang', 'Finance HO', 'NOC', 'Direktur'
        ];

        foreach ($roles as $role) {
            Role::create(['name' => $role]);
        }

        // Assign all permissions to Super Admin role
        $superAdminRole = Role::where('name', 'Super Admin')->first();
        if ($superAdminRole) {
            $all_permissions = Permission::all();
            $superAdminRole->syncPermissions($all_permissions);
        }
    }
}
