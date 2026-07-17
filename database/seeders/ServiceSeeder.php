<?php

namespace Database\Seeders;

use App\Models\Satuan;
use App\Models\Service;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $bulan = Satuan::where('nama_satuan', 'Bulan')->value('id');
        $kali = Satuan::where('nama_satuan', 'Kali')->value('id');

        $services = [
            // Internet Dedicated
            [
                'nama_service' => 'Internet Dedicated 10 Mbps',
                'harga_dasar' => 2500000,
                'is_ppn' => true,
                'satuan_id' => $bulan,
                'is_colocation' => false,
            ],
            [
                'nama_service' => 'Internet Dedicated 20 Mbps',
                'harga_dasar' => 4500000,
                'is_ppn' => true,
                'satuan_id' => $bulan,
                'is_colocation' => false,
            ],
            [
                'nama_service' => 'Internet Dedicated 50 Mbps',
                'harga_dasar' => 8500000,
                'is_ppn' => true,
                'satuan_id' => $bulan,
                'is_colocation' => false,
            ],
            [
                'nama_service' => 'Internet Dedicated 100 Mbps',
                'harga_dasar' => 15000000,
                'is_ppn' => true,
                'satuan_id' => $bulan,
                'is_colocation' => false,
            ],

            // Broadband
            [
                'nama_service' => 'Internet Broadband Bisnis',
                'harga_dasar' => 750000,
                'is_ppn' => true,
                'satuan_id' => $bulan,
                'is_colocation' => false,
            ],

            // Instalasi
            [
                'nama_service' => 'Biaya Instalasi Internet',
                'harga_dasar' => 500000,
                'is_ppn' => true,
                'satuan_id' => $kali,
                'is_colocation' => false,
            ],

            // Sewa Perangkat
            [
                'nama_service' => 'Sewa ONT',
                'harga_dasar' => 50000,
                'is_ppn' => true,
                'satuan_id' => $bulan,
                'is_colocation' => false,
            ],
            [
                'nama_service' => 'Sewa Router',
                'harga_dasar' => 100000,
                'is_ppn' => true,
                'satuan_id' => $bulan,
                'is_colocation' => false,
            ],

            // Add-on
            [
                'nama_service' => 'Public IP',
                'harga_dasar' => 150000,
                'is_ppn' => true,
                'satuan_id' => $bulan,
                'is_colocation' => false,
            ],
            [
                'nama_service' => 'Managed Service',
                'harga_dasar' => 500000,
                'is_ppn' => true,
                'satuan_id' => $bulan,
                'is_colocation' => false,
            ],
            [
                'nama_service' => 'Maintenance Onsite',
                'harga_dasar' => 350000,
                'is_ppn' => true,
                'satuan_id' => $kali,
                'is_colocation' => false,
            ],

            // Colocation
            [
                'nama_service' => 'Colocation 1U',
                'harga_dasar' => 350000,
                'is_ppn' => true,
                'satuan_id' => $bulan,
                'is_colocation' => true,
            ],
            [
                'nama_service' => 'Colocation 2U',
                'harga_dasar' => 650000,
                'is_ppn' => true,
                'satuan_id' => $bulan,
                'is_colocation' => true,
            ],
            [
                'nama_service' => 'Colocation Quarter Rack',
                'harga_dasar' => 2500000,
                'is_ppn' => true,
                'satuan_id' => $bulan,
                'is_colocation' => true,
            ],
            [
                'nama_service' => 'Colocation Half Rack',
                'harga_dasar' => 4500000,
                'is_ppn' => true,
                'satuan_id' => $bulan,
                'is_colocation' => true,
            ],
            [
                'nama_service' => 'Colocation Full Rack',
                'harga_dasar' => 8000000,
                'is_ppn' => true,
                'satuan_id' => $bulan,
                'is_colocation' => true,
            ],
        ];

        foreach ($services as $service) {
            Service::firstOrCreate(
                ['nama_service' => $service['nama_service']],
                $service
            );
        }
    }
}
