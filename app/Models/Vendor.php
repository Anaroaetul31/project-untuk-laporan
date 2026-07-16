<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vendor extends Model
{
    use HasFactory;

    protected $table = 'master_vendors';
    protected $guarded = [];

    public function vendor_pic()
    {
        return $this->hasMany(VendorPic::class);
    }
}
