<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SuratTugas extends Model
{
    protected $table = 'surat_tugas';
    protected $guarded = [];

    public function teknisis()
    {
        return $this->belongsToMany(Teknisi::class, 'surat_tugas_teknisi');
    }

    public function pengaduans()
    {
        return $this->belongsToMany(Pengaduan::class, 'surat_tugas_pengaduan');
    }

    public function getPengaduanAttribute()
    {
        return $this->pengaduans->first();
    }

    public function dibuatOleh()
    {
        return $this->belongsTo(User::class, 'dibuat_oleh');
    }

    public function laporanPengerjaans()
    {
        return $this->hasMany(LaporanPengerjaan::class);
    }

    /**
     * Generate Nomor Surat Tugas dengan sistem register harian (mereset setiap hari).
     * Format: 500.11.7/{URUT_HARIAN}/UPT-PJU/{TANGGAL} (contoh: 500.11.7/001/UPT-PJU/24/09/2026)
     */
    public static function generateNomorSurat($tanggal = null): string
    {
        $date = $tanggal ? \Carbon\Carbon::parse($tanggal) : now();
        $dateStr = $date->format('Y-m-d');

        // Hitung register harian pada tanggal yang dipilih
        $countToday = self::whereDate('tanggal', $dateStr)
            ->orWhere(function ($q) use ($dateStr) {
                $q->whereNull('tanggal')->whereDate('created_at', $dateStr);
            })
            ->count() + 1;

        return sprintf('500.11.7/%03d/UPT-PJU/%s', $countToday, $date->format('d/m/Y'));
    }
}
