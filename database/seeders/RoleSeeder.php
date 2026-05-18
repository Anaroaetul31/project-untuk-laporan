<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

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
            \Spatie\Permission\Models\Role::create(['name' => $role]);
        }
        
    }
}
