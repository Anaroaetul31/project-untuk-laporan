<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ForecastingService extends Model
{
    use HasFactory;

    protected $fillable = [
        'forecasting_id',
        'service_id',
        'deskripsi',
        'vendor_id',
        'harga',
        'unit',
        'ppn',
        'colocation',
        'pembayaran',
    ];

    protected $casts = [
        'harga' => 'decimal:2',
        'ppn' => 'boolean',
        'colocation' => 'boolean',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function forecasting()
    {
        return $this->belongsTo(Forecasting::class, 'forecasting_id');
    }

    public function service()
    {
        return $this->belongsTo(Service::class, 'service_id');
    }

    public function vendor()
    {
        return $this->belongsTo(Vendor::class, 'vendor_id');
    }
}