<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkOrderSurveiLampiran extends Model
{
    protected $table = 'workorder_survei_lampirans';
    protected $guarded = [];

    public function workorderSurvei()
    {
        return $this->belongsTo(WorkOrderSurvei::class, 'workorder_survei_id');
    }
}
