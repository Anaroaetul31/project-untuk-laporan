<?php

namespace Database\Seeders;

use App\Models\Barang;
use App\Models\Gudang;
use App\Models\GudangBarang;
use Illuminate\Database\Seeder;

/**
 * Data dummy kebutuhan barang untuk test integrasi push corp-fbt → Project B.
 *
 * Fokus: SWT-001 (kode non-BRG — didukung sejak input kode dilonggarkan).
 * Idempoten: aman dijalankan ulang (firstOrCreate, tidak menimpa stok existing).
 * Stok hanya dibuatkan bila pasangan gudang+barang belum ada.
 *
 * Jalankan terpisah (jangan via db:seed penuh bila tak perlu):
 *   php artisan db:seed --class=BarangKebutuhanTestSeeder
 */
class BarangKebutuhanTestSeeder extends Seeder
{
    /** [kode, nama, satuan, stok_per_gudang] */
    private array $items = [
        ['SWT-001', 'Switch Test Dummy', 'Pcs', 20],
    ];

    public function run(): void
    {
        $gudangs = Gudang::whereNotNull('wilayah_pelayanan_id')->orderBy('id')->get();

        if ($gudangs->isEmpty()) {
            $this->command->warn('Tidak ada gudang ber-wilayah. Barang dibuat tanpa stok gudang.');

            return;
        }

        foreach ($this->items as [$kode, $nama, $satuan, $stok]) {
            $barang = Barang::firstOrCreate(
                ['kode_barang' => $kode],
                [
                    'nama_barang' => $nama,
                    'satuan' => $satuan,
                    'tipe_item' => 'stok',
                    'harga_beli' => 0,
                    'harga_beli_terakhir' => 0,
                    'stok' => 0,
                    'stok_minimum' => 5,
                ]
            );

            foreach ($gudangs as $gudang) {
                GudangBarang::firstOrCreate(
                    ['gudang_id' => $gudang->id, 'barang_id' => $barang->id],
                    [
                        'stok_awal' => $stok,
                        'stok' => $stok,
                        'stok_minimum' => 5,
                        'harga_beli' => 0,
                        'harga_beli_terakhir' => 0,
                    ]
                );
            }

            $this->command->info("OK {$kode} (id {$barang->id}) + stok {$stok} di {$gudangs->count()} gudang.");
        }
    }
}
