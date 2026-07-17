<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Laravolt\Indonesia\Models\Province;
use Laravolt\Indonesia\Models\City;
use Laravolt\Indonesia\Models\District;
use Laravolt\Indonesia\Models\Village;

class PelangganCorporate extends Model
{
    protected $table = 'pelanggan_corporates';
    protected $fillable = [
        'kode_pelanggan_corporate',
        'nama_corporate',
        'kontak_corporate',
        'email_corporate',
        'npwp_corporate',
        'provinsi_id',
        'kota_id',
        'kecamatan_id',
        'kelurahan_id',
        'alamat_corporate',
        'titik_koordinat',
        'cluster_id',
        'kode_agent',
        'master_rekening_id',
        'syarat_bayar',
        'tipe_pelanggan',
        'flag',
        'tanggal_aktif',
        'wilayah_pelayanan_id',
        'main_pic_nama',
        'main_pic_bagian',
        'main_pic_jabatan',
        'main_pic_email',
        'main_pic_kontak',
        'finance_pic_nama',
        'finance_pic_bagian',
        'finance_pic_jabatan',
        'finance_pic_email',
        'finance_pic_kontak',
        'technical_pic_nama',
        'technical_pic_bagian',
        'technical_pic_jabatan',
        'technical_pic_email',
        'technical_pic_kontak',
        'status_pelanggan',
        'status_progress',
        'status_internet',
    ];

    public function provinsi()
    {
        return $this->belongsTo(Province::class, 'provinsi_id');
    }

    public function kota()
    {
        return $this->belongsTo(City::class, 'kota_id');
    }

    public function kecamatan()
    {
        return $this->belongsTo(District::class, 'kecamatan_id');
    }

    public function kelurahan()
    {
        return $this->belongsTo(Village::class, 'kelurahan_id');
    }

    public function pics()
    {
        return $this->hasMany(PelangganPIC::class, 'pelanggan_corporate_id');
    }

    public function wilayahPelayanan()
    {
        return $this->belongsTo(WilayahPelayanan::class, 'wilayah_pelayanan_id', 'zone_code');
    }

    public function cluster()
    {
        return $this->belongsTo(Cluster::class, 'cluster_id');
    }

    public function rekening()
    {
        return $this->belongsTo(Rekening::class, 'master_rekening_id');
    }

    public function lampiran()
    {
        return $this->hasMany(PelangganCorporateLampiran::class, 'pelanggan_corporate_id');
    }

    public function corporateServices()
    {
        return $this->hasMany(PelangganCorporateService::class, 'pelanggan_id');
    }
}
