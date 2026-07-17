<?php

namespace Database\Seeders;

use App\Models\KategoriBarang;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class KategoriBarangSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kategori = [
            ['nama_kategori' => 'Router'],
            ['nama_kategori' => 'Switch'],
            ['nama_kategori' => 'Access Point'],
            ['nama_kategori' => 'ONU/ONT'],
            ['nama_kategori' => 'OLT'],
            ['nama_kategori' => 'Modem'],
            ['nama_kategori' => 'Server'],
            ['nama_kategori' => 'Rack Server'],
            ['nama_kategori' => 'UPS'],
            ['nama_kategori' => 'Kabel Fiber Optik'],
            ['nama_kategori' => 'Kabel UTP'],
            ['nama_kategori' => 'Patch Cord'],
            ['nama_kategori' => 'Pigtail'],
            ['nama_kategori' => 'Splitter Optik'],
            ['nama_kategori' => 'ODP'],
            ['nama_kategori' => 'ODC'],
            ['nama_kategori' => 'Joint Closure'],
            ['nama_kategori' => 'Tiang'],
            ['nama_kategori' => 'Connector'],
            ['nama_kategori' => 'Peralatan Instalasi'],
            ['nama_kategori' => 'Peralatan Maintenance'],
            ['nama_kategori' => 'Perangkat Monitoring'],
            ['nama_kategori' => 'Perangkat Pelanggan'],
            ['nama_kategori' => 'Aksesoris Jaringan'],
            ['nama_kategori' => 'Lainnya'],
        ];

        foreach ($kategori as $item) {
            KategoriBarang::firstOrCreate(
                ['nama_kategori' => $item['nama_kategori']],
                $item
            );
        }
    }
}
