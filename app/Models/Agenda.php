<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class Agenda extends Model
{
    use HasFactory;

    protected $table = 'agendas';

    protected $fillable = [
        'judul',
        'tanggal',
        'waktu_mulai',
        'waktu_selesai',
        'kategori',
        'deskripsi',
        'created_by',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    /**
     * Memastikan tabel agendas ada di database
     */
    public static function ensureTableExists()
    {
        if (! Schema::hasTable('agendas')) {
            Schema::create('agendas', function ($table) {
                $table->id();
                $table->string('judul', 150);
                $table->date('tanggal');
                $table->time('waktu_mulai')->nullable();
                $table->time('waktu_selesai')->nullable();
                $table->enum('kategori', ['rapat', 'kegiatan', 'libur', 'deadline', 'lainnya'])->default('kegiatan');
                $table->text('deskripsi')->nullable();
                $table->string('created_by')->nullable();
                $table->timestamps();
            });

            // Seed sample agendas
            $currentMonth = date('Y-m');
            self::insert([
                [
                    'judul' => 'Townhall Meeting & Evaluasi Bulanan',
                    'tanggal' => date('Y-m-d', strtotime(date('Y-m-05'))),
                    'waktu_mulai' => '09:00:00',
                    'waktu_selesai' => '11:30:00',
                    'kategori' => 'rapat',
                    'deskripsi' => 'Pertemuan seluruh divisi bersama jajaran manajemen dan direksi.',
                    'created_by' => 'Manager HRD',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'judul' => 'Audit & Review Sistem Presensi Digital',
                    'tanggal' => date('Y-m-d', strtotime(date('Y-m-15'))),
                    'waktu_mulai' => '13:30:00',
                    'waktu_selesai' => '15:00:00',
                    'kategori' => 'kegiatan',
                    'deskripsi' => 'Review kepatuhan geofence dan data presensi karyawan.',
                    'created_by' => 'Manager Operasional',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'judul' => 'Batas Akhir Pengumpulan Laporan Keuangan',
                    'tanggal' => date('Y-m-d', strtotime(date('Y-m-25'))),
                    'waktu_mulai' => '17:00:00',
                    'waktu_selesai' => '18:00:00',
                    'kategori' => 'deadline',
                    'deskripsi' => 'Cut-off penyerahan rekapitulasi data lembur dan penggajian.',
                    'created_by' => 'Manager Finance',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ]);
        }
    }
}
