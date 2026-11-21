<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkOrderInstalasi extends Model
{
    protected $table = 'workorder_instalasis';
    protected $guarded = [];

    protected $casts = [
        'teknisi_2' => 'array',
        'tanggal' => 'date',
        'jam_mulai' => 'datetime:H:i:s',
        'jam_selesai' => 'datetime:H:i:s',
    ];

    public function pelanggan()
    {
        return $this->belongsTo(PelangganCorporate::class, 'pelanggan_id');
    }

    public function teknisi()
    {
        return $this->belongsTo(Pegawai::class, 'teknisi_1');
    }

    public function teknisi1()
    {
        return $this->belongsTo(Pegawai::class, 'teknisi_1');
    }

    public function lampirans()
    {
        return $this->hasMany(WorkOrderInstalasiLampiran::class, 'workorder_instalasi_id');
    }

    public function beritaAcara()
    {
        return $this->hasOne(BeritaAcaraInstalasi::class, 'work_order_id');
    }

    public function workOrderProposal()
    {
        return $this->hasOne(WorkOrderProposal::class, 'work_order_id');
    }

    public function workOrderSurvei()
    {
        return $this->hasOne(WorkOrderSurvei::class, 'pelanggan_id', 'pelanggan_id')->latest();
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
        preg_match('/(\d+)$/', $this->nomor_wo, $matches);
        return $matches[1] ?? '000';
    }
}
