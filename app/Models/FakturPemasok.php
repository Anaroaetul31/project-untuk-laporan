<?php

namespace App\Models;

use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FakturPemasok extends Model
{
    use LogsActivity;

    use HasFactory;

    protected $table = 'faktur_pemasok';

    protected $fillable = [
        'kode_faktur',
        'nomor_faktur_toko',
        'purchase_order_id',
        'gudang_id',
        'tanggal_faktur',
        'file_faktur',
        'foto_barang',
        'tipe_pembayaran',
        'jumlah_termin',
        'metode_pembayaran',
        'status_pembayaran',
        'status_penerimaan',
        'total_harga',
        'file_perjanjian',
        'sisa_pembayaran',
        'tanggal_terima',
        'wilayah_pelayanan_id',
    ];

    protected $casts = [
        'tanggal_faktur' => 'date',
        'tanggal_terima' => 'date',
    ];

    public function purchaseOrder()
    {
        return $this->belongsTo(PurchaseOrder::class, 'purchase_order_id');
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
        return $this->hasMany(DetailFakturPemasok::class, 'faktur_pemasok_id');
    }

    public function transaksiGudang()
    {
        return $this->hasMany(TransaksiGudang::class, 'faktur_pemasok_id');
    }

    public function pembayaranTermins()
    {
        return $this->hasMany(PembayaranTermin::class, 'faktur_pemasok_id');
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logAll()
            ->logOnlyDirty()
            ->dontLogEmptyChanges();
    }
}
