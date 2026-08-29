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
        // Items Aset Tetap List (Empty)
        $asetTetapList = [];

        // Items Aset Tidak Tetap List (Empty)
        $asetTidakTetapList = [];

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
