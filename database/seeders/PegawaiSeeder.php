<?php

namespace Database\Seeders;

use App\Models\Pegawai;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class PegawaiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user_1 = User::create([
            'name' => 'Budi Santoso',
            'username' => 'Budi',
            'email' => 'budi@gmail.com',
            'status' => 'Aktif',
            'password' => bcrypt('budi123')
        ]);
        $user_2 = User::create([
            'name' => 'Andi Wijaya',
            'username' => 'Andi',
            'email' => 'andi@gmail.com',
            'status' => 'Aktif',
            'password' => bcrypt('andi123')
        ]);
        
        $role_teknisi = Role::where('name', 'Teknisi')->first();
        
        $pegawai = Pegawai::create([
            'user_id' => $user_1->id,
            'nip' => 002123,
            'nama' => 'Budi Santoso',
            'jabatan_id' => $role_teknisi->id,
            'wilayah_pelayanan' => '',
            'no_hp' => 62812234900012,
            'alamat' => 'Jl.abcde',
            'foto'=> '',
            'ttd'=> '',
            'is_active' => true,
        ]);
        $user_1->assignRole($role_teknisi);

        $pegawai_2 = Pegawai::create([
            'user_id' => $user_2->id,
            'nip' => 002125,
            'nama' => 'Andi Wijjaya',
            'jabatan_id' => $role_teknisi->id,
            'wilayah_pelayanan' => '',
            'no_hp' => 62812234900234,
            'alamat' => 'Jl.qwerty',
            'foto'=> '',
            'ttd'=> '',
            'is_active' => true,
        ]);
        $user_2->assignRole($role_teknisi);
    }
}
