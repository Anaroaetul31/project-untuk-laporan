<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jabatan extends Model
{
    use HasFactory;

    protected $table = 'jabatan';

    protected $fillable = [
        'nama_jabatan',
        'kode_jabatan',
        'gaji_pokok',
        'status',
        'deskripsi',
    ];

    protected $casts = [
        'gaji_pokok' => 'decimal:2',
    ];

    /**
     * Relasi ke pegawai dengan jabatan ini
     */
    public function pegawai()
    {
        return $this->hasMany(Employee::class, 'position', 'nama_jabatan');
    }
}
