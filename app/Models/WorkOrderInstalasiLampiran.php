<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkOrderInstalasiLampiran extends Model
{
    protected $table = 'workorder_instalasi_lampirans';
    protected $guarded = [];

    public function workOrder()
    {
        return $this->belongsTo(WorkOrderInstalasi::class, 'workorder_instalasi_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
