<?php

namespace Database\Seeders;

use App\Models\Satuan;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SatuanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $satuan = [
            ['nama_satuan' => 'Unit'],
            ['nama_satuan' => 'Buah'],
            ['nama_satuan' => 'Roll'],
            ['nama_satuan' => 'Meter'],
            ['nama_satuan' => 'Km'],
            ['nama_satuan' => 'Box'],
            ['nama_satuan' => 'Pack'],
            ['nama_satuan' => 'Pcs'],
            ['nama_satuan' => 'Bulan'],
            ['nama_satuan' => 'Tahun'],
            ['nama_satuan' => 'Hari'],
            ['nama_satuan' => 'Kali'],
            ['nama_satuan' => 'Mbps'],
            ['nama_satuan' => 'Gbps'],
            ['nama_satuan' => 'Core'],
            ['nama_satuan' => 'Port'],
            ['nama_satuan' => 'U'],
            ['nama_satuan' => 'Rak'],
        ];

        foreach ($satuan as $item) {
            Satuan::firstOrCreate(
                ['nama_satuan' => $item['nama_satuan']],
                $item
            );
        }
    }
}
