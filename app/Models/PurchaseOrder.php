<?php

namespace App\Models;

use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PurchaseOrder extends Model
{
    use LogsActivity;

    use HasFactory;

    protected $table = 'purchase_orders';

    protected $fillable = [
        'kode_po',
        'pemasok_id',
        'gudang_id',
        'tanggal_po',
        'kena_ppn',
        'subtotal',
        'diskon',
        'ongkir',
        'nilai_ppn',
        'persen_ppn',
        'total_harga',
        'metode_pembayaran',
        'tipe_pembayaran',
        'jumlah_termin',
        'nominal_dp',
        'jadwal_jatuh_tempo_termin',
        'file_perjanjian',
        'catatan',
        'status',
        'wilayah_pelayanan_id',
    ];

    protected $casts = [
        'kena_ppn' => 'boolean',
        'tanggal_po' => 'date',
        'jadwal_jatuh_tempo_termin' => 'array',
    ];

    public function pemasok()
    {
        return $this->belongsTo(Pemasok::class, 'pemasok_id');
    }

    public function gudang()
    {
        return $this->belongsTo(Gudang::class, 'gudang_id');
    }

    public function wilayahPelayanan()
    {
        return $this->belongsTo(WilayahPelayanan::class, 'wilayah_pelayanan_id');
    }

    public function detailItems()
    {
        return $this->hasMany(DetailPurchaseOrder::class, 'purchase_order_id');
    }

    public function fakturPemasok()
    {
        return $this->hasOne(FakturPemasok::class, 'purchase_order_id');
    }

    public function transaksiGudang()
    {
        return $this->hasMany(TransaksiGudang::class, 'purchase_order_id');
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logAll()
            ->logOnlyDirty()
            ->dontLogEmptyChanges();
    }
}
