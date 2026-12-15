<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PengadaanItem extends Model
{
    protected $guarded = [];

    public function pengadaan()
    {
        return $this->belongsTo(Pengadaan::class);
    }

    public function barang()
    {
        return $this->belongsTo(Barang::class);
    }
}
