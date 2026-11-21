<?php

namespace Database\Seeders;

use App\Models\WilayahPelayanan;
use App\Models\Cluster;
use Illuminate\Database\Seeder;

class WilayahPelayananSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'zone_id' => 'WP-001',
                'zone_reference' => '31',
                'zone_code' => 'WP-JKT',
                'zone_name' => 'Wilayah Pelayanan Jakarta',
                'zone_server' => 'Server-JKT-01',
                'zone_alamat' => 'DKI Jakarta',
                'clusters' => ['Cluster Jakarta Pusat', 'Cluster Jakarta Selatan', 'Cluster Jakarta Barat']
            ],
            [
                'zone_id' => 'WP-002',
                'zone_reference' => '32',
                'zone_code' => 'WP-BDG',
                'zone_name' => 'Wilayah Pelayanan Bandung',
                'zone_server' => 'Server-BDG-01',
                'zone_alamat' => 'Bandung, Jawa Barat',
                'clusters' => ['Cluster Bandung Kota', 'Cluster Bandung Selatan']
            ],
            [
                'zone_id' => 'WP-003',
                'zone_reference' => '35',
                'zone_code' => 'WP-SBY',
                'zone_name' => 'Wilayah Pelayanan Surabaya',
                'zone_server' => 'Server-SBY-01',
                'zone_alamat' => 'Surabaya, Jawa Timur',
                'clusters' => ['Cluster Surabaya Barat', 'Cluster Surabaya Timur']
            ],
            [
                'zone_id' => 'WP-004',
                'zone_reference' => '31',
                'zone_code' => 'WP-BKS',
                'zone_name' => 'Wilayah Pelayanan Bekasi',
                'zone_server' => 'Server-BKS-01',
                'zone_alamat' => 'Bekasi, Jawa Barat',
                'clusters' => ['Cluster Bekasi Kota', 'Cluster Bekasi Barat']
            ],
            [
                'zone_id' => 'WP-005',
                'zone_reference' => '36',
                'zone_code' => 'WP-TNG',
                'zone_name' => 'Wilayah Pelayanan Tangerang',
                'zone_server' => 'Server-TNG-01',
                'zone_alamat' => 'Tangerang, Banten',
                'clusters' => ['Cluster Tangerang Kota', 'Cluster BSD City']
            ],
        ];

        foreach ($data as $item) {
            $clusters = $item['clusters'];
            unset($item['clusters']);

            $wilayah = WilayahPelayanan::firstOrCreate(
                ['zone_code' => $item['zone_code']],
                $item
            );

            foreach ($clusters as $cName) {
                Cluster::firstOrCreate(
                    [
                        'nama' => $cName,
                        'wilayah_pelayanan_id' => $wilayah->id,
                    ]
                );
            }
        }
    }
}
