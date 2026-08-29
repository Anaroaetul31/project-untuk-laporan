<?php

namespace Database\Seeders;

use App\Models\Barang;
use App\Models\Gudang;
use App\Models\GudangBarang;
use App\Services\LayananKodeOtomatis;
use Illuminate\Database\Seeder;

class BarangSeeder extends Seeder
{
    public function run(): void
    {
        // 10 Items Aset Tetap (Serial / QR Tracked Units)
        $asetTetapList = [
            ['nama' => 'Tiang Galvanis 7 Meter', 'satuan' => 'Unit', 'harga' => 850000, 'stok' => 15],
            ['nama' => 'Router Fiber Optic GPON Dual Band', 'satuan' => 'Unit', 'harga' => 450000, 'stok' => 20],
            ['nama' => 'ODP Box 16 Core Outdoor', 'satuan' => 'Unit', 'harga' => 320000, 'stok' => 12],
            ['nama' => 'Switch Managed 24 Port Gigabit', 'satuan' => 'Unit', 'harga' => 2100000, 'stok' => 8],
            ['nama' => 'ONU/ONT Optical Network Unit ZTE', 'satuan' => 'Unit', 'harga' => 380000, 'stok' => 25],
            ['nama' => 'Server Mini PC Core i5 NVR', 'satuan' => 'Unit', 'harga' => 4500000, 'stok' => 5],
            ['nama' => 'UPS Server 1200VA Online', 'satuan' => 'Unit', 'harga' => 1850000, 'stok' => 6],
            ['nama' => 'HT Portable Transceiver Baofeng', 'satuan' => 'Unit', 'harga' => 350000, 'stok' => 10],
            ['nama' => 'Fusion Splicer Fiber Optic Machine', 'satuan' => 'Set', 'harga' => 12500000, 'stok' => 3],
            ['nama' => 'OTDR Optical Time Domain Reflectometer', 'satuan' => 'Unit', 'harga' => 8900000, 'stok' => 2],
        ];

        // 10 Items Aset Tidak Tetap (Bulk / Consumable Stock)
        $asetTidakTetapList = [
            ['nama' => 'Kabel Fiber Optic Dropcore 1 Core 1000m', 'satuan' => 'Roll', 'harga' => 650000, 'stok' => 30],
            ['nama' => 'Fast Connector SC/UPC Fiber', 'satuan' => 'Pcs', 'harga' => 4500, 'stok' => 500],
            ['nama' => 'Kabel UTP Cat6 Outdoor 305m', 'satuan' => 'Roll', 'harga' => 1250000, 'stok' => 15],
            ['nama' => 'Connector RJ45 Cat6 Gold Plated', 'satuan' => 'Dus', 'harga' => 85000, 'stok' => 40],
            ['nama' => 'Protection Sleeve FO 60mm', 'satuan' => 'Pack', 'harga' => 35000, 'stok' => 100],
            ['nama' => 'Klem Tiang Steel Strap 3/4 Inch', 'satuan' => 'Pcs', 'harga' => 12000, 'stok' => 200],
            ['nama' => 'Pigtail SC/UPC 0.9mm 1.5 Meter', 'satuan' => 'Pcs', 'harga' => 15000, 'stok' => 150],
            ['nama' => 'Isolasi Nitto Black Waterproof', 'satuan' => 'Roll', 'harga' => 18000, 'stok' => 80],
            ['nama' => 'Kabel Ties 30cm Heavy Duty', 'satuan' => 'Pack', 'harga' => 25000, 'stok' => 120],
            ['nama' => 'Ducting Kabel PVC 20x40mm 2m', 'satuan' => 'Batang', 'harga' => 22000, 'stok' => 90],
        ];

        $gudangUtama = Gudang::first();

        // Seed Aset Tetap
        foreach ($asetTetapList as $item) {
            $existing = Barang::where('nama_barang', $item['nama'])->first();
            if (!$existing) {
                $kode = LayananKodeOtomatis::buatKodeBarang();
                $b = Barang::create([
                    'kode_barang' => $kode,
                    'nama_barang' => $item['nama'],
                    'satuan' => $item['satuan'],
                    'tipe_item' => 'aset',
                    'harga_beli' => $item['harga'],
                    'harga_beli_terakhir' => $item['harga'],
                    'stok' => $item['stok'],
                    'stok_minimum' => 5,
                ]);

                if ($gudangUtama) {
                    GudangBarang::create([
                        'gudang_id' => $gudangUtama->id,
                        'barang_id' => $b->id,
                        'stok_awal' => $item['stok'],
                        'stok' => $item['stok'],
                        'stok_minimum' => 5,
                        'harga_beli' => $item['harga'],
                        'harga_beli_terakhir' => $item['harga'],
                        'lokasi_rak' => 'Rak A-' . rand(1, 9),
                    ]);
                }
            } else {
                $existing->update(['tipe_item' => 'aset']);
            }
        }

        // Seed Aset Tidak Tetap
        foreach ($asetTidakTetapList as $item) {
            $existing = Barang::where('nama_barang', $item['nama'])->first();
            if (!$existing) {
                $kode = LayananKodeOtomatis::buatKodeBarang();
                $b = Barang::create([
                    'kode_barang' => $kode,
                    'nama_barang' => $item['nama'],
                    'satuan' => $item['satuan'],
                    'tipe_item' => 'stok',
                    'harga_beli' => $item['harga'],
                    'harga_beli_terakhir' => $item['harga'],
                    'stok' => $item['stok'],
                    'stok_minimum' => 10,
                ]);

                if ($gudangUtama) {
                    GudangBarang::create([
                        'gudang_id' => $gudangUtama->id,
                        'barang_id' => $b->id,
                        'stok_awal' => $item['stok'],
                        'stok' => $item['stok'],
                        'stok_minimum' => 10,
                        'harga_beli' => $item['harga'],
                        'harga_beli_terakhir' => $item['harga'],
                        'lokasi_rak' => 'Rak B-' . rand(1, 9),
                    ]);
                }
            } else {
                $existing->update(['tipe_item' => 'stok']);
            }
        }
    }
}
