<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkOrderSurvei extends Model
{
    protected $table = 'workorder_surveis';
    protected $guarded = [];

    protected $casts = [
        'teknisi_2' => 'array',
    ];

    public function pelanggan()
    {
        return $this->belongsTo(PelangganCorporate::class, 'pelanggan_id');
    }

    public function teknisi1()
    {
        return $this->belongsTo(Pegawai::class, 'teknisi_1');
    }

    public function lampirans()
    {
        return $this->hasMany(WorkOrderSurveiLampiran::class, 'workorder_survei_id');
    }

    public function barangs()
    {
        return $this->hasMany(WorkOrderSurveiBarang::class, 'workorder_survei_id');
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

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
