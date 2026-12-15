<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MutasiBarang extends Model
{
    protected $guarded = [];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function barang()
    {
        return $this->belongsTo(Barang::class);
    }

    public function laporanPengerjaan()
    {
        return $this->belongsTo(LaporanPengerjaan::class, 'referensi_id');
    }
}

