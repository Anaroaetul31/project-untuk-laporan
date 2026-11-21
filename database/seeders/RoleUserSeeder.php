<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RoleUserSeeder extends Seeder
{
    /**
     * Buat satu user contoh untuk tiap role selain Super Admin (Super Admin sudah
     * dibuat di UserSeeder). Password default: <username>123.
     */
    public function run(): void
    {
        $roleUsers = [
            'Admin' => ['name' => 'Admin User', 'username' => 'admin_user', 'email' => 'admin.user@example.com'],
            'Admin HO' => ['name' => 'Admin HO User', 'username' => 'admin_ho', 'email' => 'admin.ho@example.com'],
            'Marketing' => ['name' => 'Marketing User', 'username' => 'marketing', 'email' => 'marketing@example.com'],
            'SPV Marketing' => ['name' => 'SPV Marketing User', 'username' => 'spv_marketing', 'email' => 'spv.marketing@example.com'],
            'Teknisi' => ['name' => 'Teknisi User', 'username' => 'teknisi', 'email' => 'teknisi@example.com'],
            'SS Teknisi' => ['name' => 'SS Teknisi User', 'username' => 'ss_teknisi', 'email' => 'ss.teknisi@example.com'],
            'Kepala Cabang' => ['name' => 'Kepala Cabang User', 'username' => 'kepala_cabang', 'email' => 'kepala.cabang@example.com'],
            'Finance HO' => ['name' => 'Finance HO User', 'username' => 'finance_ho', 'email' => 'finance.ho@example.com'],
            'NOC' => ['name' => 'NOC User', 'username' => 'noc', 'email' => 'noc@example.com'],
            'Direktur' => ['name' => 'Direktur User', 'username' => 'direktur', 'email' => 'direktur@example.com'],
        ];

        foreach ($roleUsers as $roleName => $data) {
            $role = Role::where('name', $roleName)->first();

            if (!$role) {
                continue;
            }

            $user = User::firstOrCreate(
                ['username' => $data['username']],
                [
                    'name' => $data['name'],
                    'email' => $data['email'],
                    'status' => 'Aktif',
                    'password' => bcrypt($data['username'] . '123'),
                ]
            );

            $user->syncRoles([$role]);
        }

        app()[PermissionRegistrar::class]->forgetCachedPermissions();
    }
}
