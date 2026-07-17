<?php

namespace Database\Seeders;

use App\Models\Barang;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BarangSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $barang = [
            // Router
            [
                'kode_barang' => 'RTR-001',
                'kategori_barang_id' => 1,
                'nama_barang' => 'MikroTik RB750Gr3 hEX',
                'stok_sekarang' => 15,
            ],
            [
                'kode_barang' => 'RTR-002',
                'kategori_barang_id' => 1,
                'nama_barang' => 'MikroTik RB4011',
                'stok_sekarang' => 5,
            ],

            // Switch
            [
                'kode_barang' => 'SWT-001',
                'kategori_barang_id' => 2,
                'nama_barang' => 'TP-Link TL-SG1024',
                'stok_sekarang' => 8,
            ],

            // Access Point
            [
                'kode_barang' => 'AP-001',
                'kategori_barang_id' => 3,
                'nama_barang' => 'Ubiquiti UniFi UAP AC Lite',
                'stok_sekarang' => 10,
            ],

            // ONU/ONT
            [
                'kode_barang' => 'ONT-001',
                'kategori_barang_id' => 4,
                'nama_barang' => 'Huawei HG8245H',
                'stok_sekarang' => 30,
            ],
            [
                'kode_barang' => 'ONT-002',
                'kategori_barang_id' => 4,
                'nama_barang' => 'ZTE F609',
                'stok_sekarang' => 25,
            ],

            // OLT
            [
                'kode_barang' => 'OLT-001',
                'kategori_barang_id' => 5,
                'nama_barang' => 'Huawei MA5800',
                'stok_sekarang' => 2,
            ],

            // Kabel Fiber
            [
                'kode_barang' => 'FO-001',
                'kategori_barang_id' => 10,
                'nama_barang' => 'Kabel Fiber Optik 12 Core',
                'stok_sekarang' => 20,
            ],
            [
                'kode_barang' => 'FO-002',
                'kategori_barang_id' => 10,
                'nama_barang' => 'Kabel Fiber Optik 24 Core',
                'stok_sekarang' => 15,
            ],

            // Kabel UTP
            [
                'kode_barang' => 'UTP-001',
                'kategori_barang_id' => 11,
                'nama_barang' => 'Kabel UTP Cat6',
                'stok_sekarang' => 40,
            ],

            // Patch Cord
            [
                'kode_barang' => 'PC-001',
                'kategori_barang_id' => 12,
                'nama_barang' => 'Patch Cord SC/UPC-SC/UPC 3 Meter',
                'stok_sekarang' => 100,
            ],

            // Pigtail
            [
                'kode_barang' => 'PG-001',
                'kategori_barang_id' => 13,
                'nama_barang' => 'Pigtail SC/UPC',
                'stok_sekarang' => 200,
            ],

            // Splitter
            [
                'kode_barang' => 'SPL-001',
                'kategori_barang_id' => 14,
                'nama_barang' => 'Splitter PLC 1:8',
                'stok_sekarang' => 50,
            ],

            // ODP
            [
                'kode_barang' => 'ODP-001',
                'kategori_barang_id' => 15,
                'nama_barang' => 'ODP 8 Core',
                'stok_sekarang' => 12,
            ],

            // Connector
            [
                'kode_barang' => 'CON-001',
                'kategori_barang_id' => 19,
                'nama_barang' => 'Fast Connector SC/UPC',
                'stok_sekarang' => 300,
            ],

            // Peralatan Instalasi
            [
                'kode_barang' => 'INS-001',
                'kategori_barang_id' => 20,
                'nama_barang' => 'Fusion Splicer',
                'stok_sekarang' => 4,
            ],
            [
                'kode_barang' => 'INS-002',
                'kategori_barang_id' => 20,
                'nama_barang' => 'Optical Power Meter',
                'stok_sekarang' => 6,
            ],

            // Perangkat Monitoring
            [
                'kode_barang' => 'MON-001',
                'kategori_barang_id' => 22,
                'nama_barang' => 'The Dude Monitoring Server',
                'stok_sekarang' => 1,
            ],
        ];

        foreach ($barang as $item) {
            Barang::firstOrCreate(
                ['kode_barang' => $item['kode_barang']],
                $item
            );
        }
    }
}
