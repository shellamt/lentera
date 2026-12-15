<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LaporanPengerjaan extends Model
{
    protected $table = 'laporan_pengerjaans';
    protected $guarded = [];

    protected $casts = [
        'tanggal_kerja' => 'datetime',
    ];

    public function teknisi()
    {
        return $this->belongsTo(Teknisi::class);
    }

    public function pengaduan()
    {
        return $this->belongsTo(Pengaduan::class);
    }

    public function suratTugas()
    {
        return $this->belongsTo(SuratTugas::class);
    }

    public function barangs()
    {
        return $this->belongsToMany(Barang::class, 'laporan_pengerjaan_barang')->withPivot('jumlah_dipakai');
    }

    /**
     * Hitung laporan hari ini yang belum dicek/dibaca oleh admin (tanpa mengubah tabel database)
     */
    public static function countUnreadForAdmin(?int $userId = null): int
    {
        $userId = $userId ?? auth()->id();
        if (!$userId) {
            return 0;
        }

        $lastReadId = (int) \Illuminate\Support\Facades\Cache::get('admin_last_read_laporan_id_' . $userId, 0);

        return static::whereDate('created_at', \Carbon\Carbon::today())
            ->where('id', '>', $lastReadId)
            ->count();
    }

    /**
     * Tandai semua laporan yang ada saat ini sebagai sudah dicek/dibaca
     */
    public static function markAllAsReadForAdmin(?int $userId = null): void
    {
        $userId = $userId ?? auth()->id();
        if (!$userId) {
            return;
        }

        $latestId = (int) (static::max('id') ?? 0);
        \Illuminate\Support\Facades\Cache::forever('admin_last_read_laporan_id_' . $userId, $latestId);
    }
}
