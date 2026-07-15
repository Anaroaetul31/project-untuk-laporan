<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class GradeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Grade::insert([
            ['nama_grade' => 'Junior', 'rincian' => 'Grade untuk marketing pemula', 'created_at' => now(), 'updated_at' => now()],
            ['nama_grade' => 'Middle', 'rincian' => 'Grade untuk marketing menengah', 'created_at' => now(), 'updated_at' => now()],
            ['nama_grade' => 'Senior', 'rincian' => 'Grade untuk marketing berpengalaman', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
