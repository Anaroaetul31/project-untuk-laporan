<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PenggunaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\User::create([
            'nama' => 'Dimas Prasetyo',
            'email' => 'dimas@gmail.com',
            'kata_sandi' => \Illuminate\Support\Facades\Hash::make('password123'),
        ]);
    }
}
