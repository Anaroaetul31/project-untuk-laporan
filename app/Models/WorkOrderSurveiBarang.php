<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkOrderSurveiBarang extends Model
{
    protected $table = 'workorder_survei_barangs';
    protected $guarded = [];

    public function workorderSurvei()
    {
        return $this->belongsTo(WorkOrderSurvei::class, 'workorder_survei_id');
    }

    public function barang()
    {
        return $this->belongsTo(\App\Models\Barang::class, 'barang_id');
    }
}
