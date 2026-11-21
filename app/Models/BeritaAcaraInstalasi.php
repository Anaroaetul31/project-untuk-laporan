<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BeritaAcaraInstalasi extends Model
{
    protected $table = 'berita_acara_instalasis';
    protected $guarded = [];

    protected $casts = [
        'ttd_teknisi_at' => 'datetime',
        'ttd_pelanggan_at' => 'datetime',
        'generated_at' => 'datetime',
    ];

    public function workOrder()
    {
        return $this->belongsTo(WorkOrderInstalasi::class, 'work_order_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function getNomorUrutAttribute()
    {
        preg_match('/(\d+)$/', $this->nomor_ba, $matches);
        return $matches[1] ?? '000';
    }
}
