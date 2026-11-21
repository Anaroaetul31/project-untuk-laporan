<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TerminasiPelanggan extends Model
{
    protected $table = 'terminasi_pelanggans';

    protected $guarded = [];

    protected $casts = [
        'tanggal_terminasi' => 'date',
        'teknisi_2' => 'array',
        'jam_mulai' => 'datetime:H:i:s',
        'jam_selesai' => 'datetime:H:i:s',
        'perangkat_ditarik' => 'array',
    ];

    public function pelanggan()
    {
        return $this->belongsTo(PelangganCorporate::class, 'pelanggan_corporate_id');
    }

    public function teknisi()
    {
        return $this->belongsTo(Pegawai::class, 'teknisi_1');
    }

    public function lampirans()
    {
        return $this->hasMany(TerminasiLampiran::class, 'terminasi_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function getTeknisi2IdsAttribute()
    {
        return $this->teknisi_2 ?? [];
    }

    public function getTeknisi2NamesAttribute()
    {
        $ids = $this->getTeknisi2IdsAttribute();
        if (empty($ids)) return '-';
        return Pegawai::whereIn('id', $ids)->pluck('nama')->implode(', ');
    }

    public function getNomorUrutAttribute()
    {
        preg_match('/(\d+)$/', $this->nomor_terminasi, $matches);
        return $matches[1] ?? '000';
    }
}
