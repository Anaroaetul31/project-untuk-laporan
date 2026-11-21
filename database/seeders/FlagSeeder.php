<?php

namespace Database\Seeders;

use App\Models\Flag;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FlagSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $flags = [
            ['code' => 'FLG001', 'nama' => 'Bitsnet', 'logo' => null, 'warna' => null],
            ['code' => 'FLG002', 'nama' => 'Akses Digital', 'logo' => null, 'warna' => null],
            ['code' => 'FLG003', 'nama' => 'Fiberconnect', 'logo' => null, 'warna' => null],
        ];

        foreach ($flags as $item) {
            Flag::firstOrCreate(
                ['code' => $item['code']],
                $item
            );
        }
    }
}
