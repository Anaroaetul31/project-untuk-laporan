<?php

namespace App\Models;

use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Aset extends Model
{
    use LogsActivity;

    use HasFactory;

    protected $table = 'asets';

    protected $fillable = [
        'kode_aset',
        'qr_code',
        'is_qr_printed',
        'tanggal_cetak_qr',
        'nama_aset',
        'barang_id',
        'purchase_order_id',
        'faktur_pemasok_id',
        'gudang_id',
        'status',
        'nama_pelanggan',
        'telepon_pelanggan',
        'alamat_pemasangan',
        'latitude',
        'longitude',
        'tanggal_pemasangan',
        'catatan',
        'wilayah_pelayanan_id',
    ];

    protected $casts = [
        'is_qr_printed' => 'boolean',
        'tanggal_cetak_qr' => 'datetime',
        'tanggal_pemasangan' => 'datetime',
        'latitude' => 'float',
        'longitude' => 'float',
    ];

    public function scopeSiapKeluar($query)
    {
        return $query->where('status', 'tersedia')->where('is_qr_printed', true);
    }

    public function barang()
    {
        return $this->belongsTo(Barang::class, 'barang_id');
    }

    public function purchaseOrder()
    {
        return $this->belongsTo(PurchaseOrder::class, 'purchase_order_id');
    }

    public function fakturPemasok()
    {
        return $this->belongsTo(FakturPemasok::class, 'faktur_pemasok_id');
    }

    public function gudang()
    {
        return $this->belongsTo(Gudang::class, 'gudang_id');
    }

    public function wilayahPelayanan()
    {
        return $this->belongsTo(WilayahPelayanan::class, 'wilayah_pelayanan_id');
    }

    public function riwayat()
    {
        return $this->hasMany(RiwayatAset::class, 'aset_id')->latest();
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logAll()
            ->logOnlyDirty()
            ->dontLogEmptyChanges();
    }
}
