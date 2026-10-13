<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Divisi extends Model
{
    use HasFactory;

    protected $table = 'divisi';

    protected $fillable = [
        'nama_divisi',
        'kode_divisi',
        'kepala_divisi',
        'status',
        'deskripsi',
    ];

    /**
     * Relasi ke pegawai dalam divisi ini
     */
    public function pegawai()
    {
        return $this->hasMany(Employee::class, 'department', 'nama_divisi');
    }
}
