<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Grade extends Model
{
    protected $fillable = ['nama_grade', 'rincian'];

    public function marketings()
    {
        return $this->hasMany(Marketing::class, 'grade_id');
    }
}
