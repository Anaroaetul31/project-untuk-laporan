<?php

namespace Database\Seeders;

use App\Models\Vendor;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class VendorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $vendors = [
            'Fibertrust',
            'Goesar',
            'Bitek',
            'Telkom',
            'Fiberstar',
            'Voksel',
            'TIS',
        ];

        foreach ($vendors as $nama_vendor) {
            Vendor::firstOrCreate(
                ['nama_vendor' => $nama_vendor],
                [
                    'alamat_vendor' => null,
                    'no_telepon' => null,
                    'email' => null,
                    'email_vendor' => null,
                ]
            );
        }
    }
}
