<?php

namespace Database\Seeders;

use App\Models\Rekening;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RekeningSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $rekenings = [
            ['nomor_rekening' => '1234567890', 'atas_nama' => 'PT Akses Digital Dinas', 'nomor_va' => '889081234567890', 'tipe' => 'Dinas', 'is_active' => true],
            ['nomor_rekening' => '2345678901', 'atas_nama' => 'PT Akses Digital Umum PPN', 'nomor_va' => '889082345678901', 'tipe' => 'Umum PPN', 'is_active' => true],
            ['nomor_rekening' => '3456789012', 'atas_nama' => 'PT Akses Digital Umum Non PPN', 'nomor_va' => '889083456789012', 'tipe' => 'Umum Non PPN', 'is_active' => true],
        ];

        foreach ($rekenings as $item) {
            Rekening::firstOrCreate(
                ['nomor_rekening' => $item['nomor_rekening']],
                $item
            );
        }
    }
}
