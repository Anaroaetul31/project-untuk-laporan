<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AllowanceComponent extends Model
{
    use HasFactory;

    protected $table = 'allowance_components';

    protected $fillable = [
        'name',
        'type',
        'default_amount',
        'description',
        'is_active',
    ];

    protected $casts = [
        'default_amount' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function employeeItems()
    {
        return $this->hasMany(EmployeeAllowanceItem::class, 'component_id');
    }
}
