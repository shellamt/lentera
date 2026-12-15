<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Teknisi extends Model
{
    protected $table = 'teknisis';
    protected $guarded = [];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function suratTugas()
    {
        return $this->belongsToMany(SuratTugas::class, 'surat_tugas_teknisi');
    }

    public function laporanPengerjaans()
    {
        return $this->hasMany(LaporanPengerjaan::class);
    }
}
