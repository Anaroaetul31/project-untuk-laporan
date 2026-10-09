<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class PenggunaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'nama' => 'Dimas Prasetyo',
            'email' => 'dimas@gmail.com',
            'kata_sandi' => Hash::make('password123'),
        ]);
    }
}
