<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PelangganCorporate;
use App\Models\Service;
use App\Models\ProposalTeknis;
use App\Models\ProposalServiceCost;
use App\Models\ProposalItemCost;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ProposalTeknisSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Buat Service Dummy
        $service1 = Service::create([
            'nama_service' => 'Internet Dedicated 100 Mbps',
            'harga_dasar' => 2500000,
            'is_ppn' => true,
            'is_colocation' => false
        ]);

        $service2 = Service::create([
            'nama_service' => 'Router Mikrotik RB1100',
            'harga_dasar' => 500000,
            'is_ppn' => true,
            'is_colocation' => false
        ]);

        // 2. Buat Pelanggan Corporate Dummy (Ini akan muncul di dropdown Survey)
        $pelanggan1 = PelangganCorporate::create([
            'kode_pelanggan_corporate' => 'CORP-' . time(),
            'nama_corporate' => 'PT. Inovasi Teknologi Mandiri',
            'kontak_corporate' => '081234567890',
            'email_corporate' => 'info@inovasi.co.id',
            'status_pelanggan' => 'prospek',
            'status_progress' => 'survey'
        ]);

        $pelanggan2 = PelangganCorporate::create([
            'kode_pelanggan_corporate' => 'CORP-' . (time() + 1),
            'nama_corporate' => 'CV. Maju Jaya Selalu',
            'kontak_corporate' => '089876543210',
            'email_corporate' => 'admin@majujaya.com',
            'status_pelanggan' => 'prospek',
            'status_progress' => 'survey'
        ]);

        // 3. Buat Pelanggan Corporate Service Dummy (Data hasil survey)
        DB::table('pelanggan_corporate_services')->insert([
            [
                'pelanggan_id' => $pelanggan1->id,
                'corporate_service_id' => $service1->id,
                'deskripsi' => 'Koneksi Utama',
                'vendor' => 'Internal',
                'harga' => 2500000,
                'ppn' => true,
                'total_harga' => 2775000, // +11% PPN
                'pembayaran' => 'C',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'pelanggan_id' => $pelanggan1->id,
                'corporate_service_id' => $service2->id,
                'deskripsi' => 'Sewa Perangkat',
                'vendor' => 'Internal',
                'harga' => 500000,
                'ppn' => true,
                'total_harga' => 555000,
                'pembayaran' => 'C',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'pelanggan_id' => $pelanggan2->id,
                'corporate_service_id' => $service1->id,
                'deskripsi' => 'Internet 100M',
                'vendor' => 'External',
                'harga' => 2200000,
                'ppn' => false,
                'total_harga' => 2200000,
                'pembayaran' => 'C',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]
        ]);

        // 4. Buat Proposal Teknis Dummy yang sudah masuk tahap Review (sebagai contoh data di tabel index)
        $proposal = ProposalTeknis::create([
            'pelanggan_corporate_id' => $pelanggan1->id,
            'tanggal_dibuat' => Carbon::now()->subDays(2)->format('Y-m-d'),
            'masa_berlaku' => 30,
            'status' => 'Review'
        ]);

        // Copy service cost untuk proposal
        ProposalServiceCost::create([
            'proposal_teknis_id' => $proposal->id,
            'corporate_service_id' => $service1->id,
            'deskripsi' => 'Koneksi Utama',
            'harga' => 2500000,
            'ppn' => true,
            'total_harga' => 2775000,
            'pembayaran' => 'C'
        ]);

        // Tambahkan item costs (List Barang/BoQ Material)
        ProposalItemCost::insert([
            [
                'proposal_teknis_id' => $proposal->id,
                'nama_barang' => 'Kabel Fiber Optic Dropcore 2 Core',
                'harga' => 1500,
                'qty' => 150,
                'subtotal' => 225000,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'proposal_teknis_id' => $proposal->id,
                'nama_barang' => 'Konektor SOC',
                'harga' => 15000,
                'qty' => 2,
                'subtotal' => 30000,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]
        ]);
    }
}
