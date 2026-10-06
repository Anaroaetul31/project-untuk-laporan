<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OfficeLocation extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'latitude',
        'longitude',
        'radius_allowed',
    ];

    /**
     * Get all employees for this office.
     */
    public function employees()
    {
        return $this->hasMany(Employee::class, 'office_id');
    }
}
