<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Forecasting extends Model
{
    use HasFactory;

    protected $fillable = [
        'pelanggan_corporate_id',
        'workorder_survei_id',
        'previous_forecasting_id',
        'kode_forecasting',
        'tanggal',
        'masa_kontrak',
        'masa_kontrak_satuan_id',
        'status',
        'spreadsheet_json',
        'catatan',
        'created_by',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'spreadsheet_json' => 'array',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function pelanggan()
    {
        return $this->belongsTo(PelangganCorporate::class, 'pelanggan_corporate_id');
    }

    public function masaKontrakSatuan()
    {
        return $this->belongsTo(Satuan::class, 'masa_kontrak_satuan_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function workOrderSurvei()
    {
        return $this->belongsTo(WorkOrderSurvei::class, 'workorder_survei_id');
    }

    /**
     * Forecasting sebelumnya dalam rantai (hasil negosiasi ulang berasal dari sini).
     */
    public function previousForecasting()
    {
        return $this->belongsTo(Forecasting::class, 'previous_forecasting_id');
    }

    /**
     * Forecasting berikutnya dalam rantai, kalau proposal dari forecasting ini
     * pernah dinegosiasi ulang.
     */
    public function nextForecasting()
    {
        return $this->hasOne(Forecasting::class, 'previous_forecasting_id');
    }

    public function proposalTeknis()
    {
        return $this->hasOne(ProposalTeknis::class, 'forecasting_id');
    }

    public function services()
    {
        return $this->hasMany(ForecastingService::class);
    }

    public function barangs()
    {
        return $this->hasMany(ForecastingBarang::class);
    }
}
