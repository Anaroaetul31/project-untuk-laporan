<?php

namespace Database\Seeders;

use App\Models\Employee;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class PegawaiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            [
                'employee_code' => 'AD-2021-0891',
                'full_name' => 'Dimas Pratama',
                'email' => 'dimas@gmail.com',
                'phone_number' => '081234567890',
                'position' => 'Desainer Produk Senior',
                'department' => 'Teknologi',
                'office_id' => 1,
                'role' => 'admin',
                'status' => 'Pegawai Tetap',
                'join_date' => '2021-02-15',
                'annual_leave_quota' => 12,
            ],
            [
                'employee_code' => 'AD-2019-0114',
                'full_name' => 'Siti Rahmawati',
                'email' => 'siti.rahmawati@perusahaan.com',
                'phone_number' => '082198765432',
                'position' => 'Manajer HRD & Personalia',
                'department' => 'HRD & GA',
                'office_id' => 1,
                'role' => 'pegawai',
                'status' => 'Pegawai Tetap',
                'join_date' => '2019-05-10',
                'annual_leave_quota' => 12,
            ],
            [
                'employee_code' => 'AD-2018-0042',
                'full_name' => 'Budi Santoso',
                'email' => 'budi.santoso@perusahaan.com',
                'phone_number' => '085712349876',
                'position' => 'Lead Rekayasa Perangkat Lunak',
                'department' => 'Teknologi',
                'office_id' => 1,
                'role' => 'pegawai',
                'status' => 'Pegawai Tetap',
                'join_date' => '2018-03-01',
                'annual_leave_quota' => 12,
            ],
            [
                'employee_code' => 'AD-2022-1045',
                'full_name' => 'Annisa Larasati',
                'email' => 'annisa.larasati@perusahaan.com',
                'phone_number' => '081398765432',
                'position' => 'Spesialis Pemasaran Digital',
                'department' => 'Pemasaran',
                'office_id' => 3,
                'role' => 'pegawai',
                'status' => 'Kontrak Senior',
                'join_date' => '2022-07-20',
                'annual_leave_quota' => 12,
            ],
            [
                'employee_code' => 'AD-2020-0582',
                'full_name' => 'Reza Pratama',
                'email' => 'reza.pratama@perusahaan.com',
                'phone_number' => '087812345678',
                'position' => 'Analis Finansial Senior',
                'department' => 'Keuangan',
                'office_id' => 1,
                'role' => 'pegawai',
                'status' => 'Cuti',
                'join_date' => '2020-09-01',
                'annual_leave_quota' => 12,
            ],
            [
                'employee_code' => 'AD-2023-1422',
                'full_name' => 'Maya Indah',
                'email' => 'maya.indah@perusahaan.com',
                'phone_number' => '082212349876',
                'position' => 'Koordinator Operasional',
                'department' => 'Operasional',
                'office_id' => 1,
                'role' => 'pegawai',
                'status' => 'Pegawai Tetap',
                'join_date' => '2023-01-15',
                'annual_leave_quota' => 12,
            ],
        ];

        foreach ($data as $item) {
            Employee::updateOrCreate(
                ['email' => $item['email']],
                $item + ['password' => Hash::make('password123')]
            );
        }
    }
}
