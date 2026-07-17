<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create admin user
        $admin_user = User::factory()->create([
            'name' => 'Admin User',
            'username' => 'admin',
            'email' => 'admin@gmail.com',
            'status' => 'Aktif',
            'password' => bcrypt('admin123')
        ]);

        // Assign Super Admin role
        $super_admin_role = Role::where('name', 'Super Admin')->first();
        if ($super_admin_role) {
            $admin_user->assignRole($super_admin_role);
        }

        // Assign all permissions to user
        $all_permissions = Permission::all();
        $admin_user->givePermissionTo($all_permissions);

        // Clear permission cache to ensure fresh data
        app()[PermissionRegistrar::class]->forgetCachedPermissions();
    }
}
