<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tiket extends Model
{
    use HasFactory;

    protected $table = 'tikets';
    protected $guarded = [];

    public function kategoriTiket()
    {
        return $this->belongsTo(KategoriTiket::class);
    }

    public function subKategoriTiket()
    {
        return $this->belongsTo(SubKategoriTiket::class);
    }

    public function prioritasTiket()
    {
        return $this->belongsTo(PrioritasTiket::class);
    }

    public function pelangganCorporate()
    {
        return $this->belongsTo(PelangganCorporate::class);
    }

    public function penugasan()
    {
        return $this->belongsTo(Pegawai::class, 'penugasan_id');
    }

    public function penugasans()
    {
        return $this->belongsToMany(Pegawai::class, 'tiket_penugasan', 'tiket_id', 'pegawai_id')->withTimestamps();
    }

    public function lampirans()
    {
        return $this->hasMany(TiketLampiran::class, 'tiket_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public static function generateKodeTiket()
    {
        $date = now()->format('Ymd');
        $lastTiket = self::where('kode_tiket', 'like', "TKT-{$date}-%")
            ->orderBy('kode_tiket', 'desc')
            ->first();

        if ($lastTiket) {
            $lastNumber = (int) substr($lastTiket->kode_tiket, -3);
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }

        return 'TKT-' . $date . '-' . str_pad($newNumber, 3, '0', STR_PAD_LEFT);
    }
}
