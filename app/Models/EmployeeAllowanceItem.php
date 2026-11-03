<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeAllowanceItem extends Model
{
    use HasFactory;

    protected $table = 'employee_allowance_items';

    protected $fillable = [
        'employee_id',
        'component_id',
        'title',
        'type',
        'amount',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }

    public function component()
    {
        return $this->belongsTo(AllowanceComponent::class, 'component_id');
    }
}
