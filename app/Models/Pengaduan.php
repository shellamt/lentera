<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class Pengaduan extends Model
{
    protected $guarded = [];

    protected $casts = [
        'tanggal_kejadian' => 'date',
        'tanggal_tiket'    => 'date',
        'diverifikasi_pada' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (Pengaduan $pengaduan): void {
            if (empty($pengaduan->titik_pju_id)) {
                $pengaduan->titik_pju_id = static::cariTitikPjuOtomatis(
                    $pengaduan->lokasi,
                    $pengaduan->kecamatan,
                    $pengaduan->kelurahan
                );
            }

            if (empty($pengaduan->prioritas)) {
                $pengaduan->prioritas = static::deteksiPrioritasOtomatis(
                    $pengaduan->judul,
                    $pengaduan->uraian_gangguan
                );
            }

            if (empty($pengaduan->tanggal_tiket)) {
                $pengaduan->tanggal_tiket = now()->toDateString();
            }

            if (empty($pengaduan->nomor_tiket)) {
                $tanggalStr = $pengaduan->tanggal_tiket instanceof \DateTimeInterface
                    ? $pengaduan->tanggal_tiket->format('Y-m-d')
                    : (string) $pengaduan->tanggal_tiket;

                $pengaduan->nomor_tiket = static::generateNomorTiket(
                    $pengaduan->prioritas,
                    $tanggalStr
                );
            }
        });
    }

    /**
     * Prefix kode tiket antrean berdasarkan tingkat severity/prioritas.
     */
    public static function severityPrefix(?string $prioritas): string
    {
        return match (strtolower((string) $prioritas)) {
            'high'  => 'H',
            'low'   => 'L',
            default => 'M',
        };
    }

    /**
     * Generate nomor tiket harian per severity (contoh: H-01, M-02, L-01).
     */
    public static function generateNomorTiket(?string $prioritas, ?string $tanggal = null): string
    {
        $tanggal = $tanggal ?: now()->toDateString();
        $prefix = static::severityPrefix($prioritas);

        return DB::transaction(function () use ($prefix, $tanggal) {
            $existing = static::whereDate('tanggal_tiket', $tanggal)
                ->where('nomor_tiket', 'like', "{$prefix}-%")
                ->lockForUpdate()
                ->pluck('nomor_tiket');

            $maxSeq = 0;
            foreach ($existing as $code) {
                if (preg_match('/^' . preg_quote($prefix, '/') . '-(\d+)$/i', (string) $code, $m)) {
                    $num = (int) $m[1];
                    if ($num > $maxSeq) {
                        $maxSeq = $num;
                    }
                }
            }

            $next = $maxSeq + 1;

            return $prefix . '-' . str_pad((string) $next, 2, '0', STR_PAD_LEFT);
        });
    }

    /**
     * Normalisasi input pencarian tiket warga (misal: "h01", "H 1", "h-01" -> "H-01").
     */
    public static function normalizeTicketInput(?string $input): ?string
    {
        $clean = strtoupper(trim((string) $input));
        if (preg_match('/^([HML])\s*-?\s*(\d{1,5})$/', $clean, $m)) {
            $num = str_pad((string) ((int) $m[2]), 2, '0', STR_PAD_LEFT);
            return $m[1] . '-' . $num;
        }

        return null;
    }

    /**
     * Label hari & tanggal ringkas ala nomor antrean (contoh: "Minggu, 06 Des 2026").
     */
    public function getTiketTanggalLabelAttribute(): string
    {
        $date = $this->tanggal_tiket ?? $this->created_at;
        if (!$date) {
            return '-';
        }

        return Carbon::parse($date)->translatedFormat('l, d M Y');
    }

    /**
     * Metadata tampilan tiket per severity (warna dan nama level).
     */
    public function getTiketBadgeMetaAttribute(): array
    {
        $code = $this->nomor_tiket ?: ('#' . $this->id);
        $prefix = strtoupper(substr($code, 0, 1));

        return match ($prefix) {
            'H' => ['bg' => '#fef2f2', 'border' => '#fecaca', 'text' => '#b91c1c', 'label' => 'Kritis / Darurat'],
            'L' => ['bg' => '#ecfdf5', 'border' => '#a7f3d0', 'text' => '#15803d', 'label' => 'Pemeliharaan Minor'],
            default => ['bg' => '#fffbeb', 'border' => '#fde68a', 'text' => '#b45309', 'label' => 'Gangguan Fungsional'],
        };
    }

    public const TOTAL_TITIK_PJU = 10265;
    public const ALAMAT_KANTOR = 'Jl. Dukuh Semar No.9, Drajat, Kec. Kesambi, Kota Cirebon';
    public const TELEPON_KANTOR = '(0231) 489717';
    public const WHATSAPP_KANTOR = '0878-8312-2358';

    /**
     * Klasifikasi Matriks Severity & Level Penanganan Kerusakan PJU
     */
    public const SEVERITY_LEVELS = [
        'high' => [
            'level' => 'Severity 1 (Kritis / Darurat)',
            'label' => 'Tinggi',
            'badge_class' => 'badge-priority-high',
            'sla' => 'Maksimal 2 Jam (Tindakan Cepat Darurat)',
            'target_jam' => 2,
            'warna' => '#dc2626',
            'deskripsi' => 'Kerusakan darurat yang mengancam keselamatan jiwa warga, berpotensi menimbulkan kebakaran/sengatan listrik, atau memutus arus lalu lintas utama Kota Cirebon.',
            'contoh_kasus' => [
                'Kabel putus / menjuntai ke jalan atau pemukiman warga',
                'Tiang PJU roboh / tertabrak kendaraan (menghalangi jalan)',
                'Tiang kesetrum / bertegangan liar (kabel terkelupas, gigitan tikus/hewan)',
                'Box panel korsleting / timbul percikan api',
                'Padam total satu ruas jalan arteri / protokol utama',
            ],
            'keywords' => [
                'putus', 'kabel putus', 'menjuntai', 'roboh', 'rubuh', 'tumbang', 'tabrak', 
                'tertabrak', 'ketabrak', 'kesetrum', 'nyetrum', 'setrum', 'melupas', 'terkelupas', 
                'digigit tikus', 'tikus', 'korslet', 'konslet', 'terbakar', 'kebakaran', 'percikan api',
                'bahaya', 'darurat', 'tegangan liar', 'bocor', 'hanyut', 'banjir'
            ]
        ],
        'medium' => [
            'level' => 'Severity 2 (Gangguan Fungsional)',
            'label' => 'Sedang',
            'badge_class' => 'badge-priority-medium',
            'sla' => 'Maksimal 6 Jam (Hari Kerja Berjalan)',
            'target_jam' => 6,
            'warna' => '#d97706',
            'deskripsi' => 'Gangguan fungsional penerangan pada titik tertentu yang mengganggu visibilitas malam hari namun tidak menimbulkan bahaya fisik/tegangan langsung.',
            'contoh_kasus' => [
                'Lampu PJU mati / padam (1-3 titik)',
                'Komponen lampu rusak (ballast, ignitor, driver LED mati)',
                'Photocell / timer otomatis rusak (lampu nyala siang hari atau mati malam)',
                'Kap lampu / armature pecah atau miring rawan jatuh',
                'MCB proteksi turun / sekring putus lokal',
            ],
            'keywords' => [
                'mati', 'padam', 'mati lampu', 'lampu mati', 'tidak nyala', 'gelap', 
                'driver', 'bohlam', 'led', 'photocell', 'sensor', 'timer', 'mcb', 'armature', 'kap pecah'
            ]
        ],
        'low' => [
            'level' => 'Severity 3 (Pemeliharaan & Minor)',
            'label' => 'Rendah',
            'badge_class' => 'badge-priority-low',
            'sla' => 'Maksimal 12 Jam (Pemeliharaan Terjadwal)',
            'target_jam' => 12,
            'warna' => '#16a34a',
            'deskripsi' => 'Penurunan performa minor, estetika, atau kebutuhan penyesuaian sudut lampu yang dapat ditangani melalui pemeliharaan berkala.',
            'contoh_kasus' => [
                'Lampu redup / berkedip-kedip (flickering)',
                'Arah sorot lampu miring / terhalang ranting dahan pohon',
                'Tiang berkarat / cat mengelupas / stiker liar',
                'Perapian instalasi kabel tanpa tegangan liar',
            ],
            'keywords' => [
                'redup', 'kedip', 'berkedip', 'klap kelip', 'miring', 'tertutup pohon', 
                'ranting', 'berkarat', 'karat', 'cat', 'pemeliharaan', 'kusam'
            ]
        ],
    ];

    public static function deteksiPrioritasOtomatis(?string $judul, ?string $uraian): string
    {
        $text = strtolower(($judul ?? '') . ' ' . ($uraian ?? ''));

        // Cek keywords prioritas tinggi terlebih dahulu
        foreach (self::SEVERITY_LEVELS['high']['keywords'] as $kw) {
            if (str_contains($text, $kw)) {
                return 'high';
            }
        }

        // Cek keywords prioritas rendah
        foreach (self::SEVERITY_LEVELS['low']['keywords'] as $kw) {
            if (str_contains($text, $kw)) {
                return 'low';
            }
        }

        return 'medium';
    }

    public const KECAMATAN_KELURAHAN = [

        'Harjamukti' => [
            'kelurahan' => ['Argasunya', 'Kalijaga', 'Kecapi', 'Larangan', 'Harjamukti'],
            'karakteristik' => 'Didominasi oleh PJU jalan raya utama (seperti Jl. Ciremai Raya) dan penerangan lingkungan pemukiman padat.',
        ],
        'Lemahwungkuk' => [
            'kelurahan' => ['Lemahwungkuk', 'Pegambiran', 'Kesepuhan', 'Panjunan', 'Jagasatru'],
            'karakteristik' => 'Berfokus pada kawasan cagar budaya/wisata religi (Keraton Kasepuhan) serta pembenahan area rawan (seperti Jl. Pronggol).',
        ],
        'Kesambi' => [
            'kelurahan' => ['Kesambi', 'Karyamulya', 'Sunyaragi', 'Drajat', 'Pekiringan'],
            'karakteristik' => 'Konsentrasi tinggi di pusat perkantoran, pendidikan, dan jalan arteri nasional (Jl. Dr. Cipto Mangunkusumo & Jl. Kesambi).',
        ],
        'Kejaksan' => [
            'kelurahan' => ['Kejaksan', 'Sukapura', 'Kebonbaru', 'Kesenden'],
            'karakteristik' => 'Area pusat pemerintahan kota, alun-alun, dan zona bisnis komersial dengan instalasi PJU estetik/dekoratif.',
        ],
        'Pekalipan' => [
            'kelurahan' => ['Pekalipan', 'Pulasaren', 'Pekalangan'],
            'karakteristik' => 'Jalur padat perdagangan dan pemukiman pertokoan tua di inti Kota Cirebon.',
        ],
    ];

    public static function getKecamatans(): array
    {
        return array_keys(self::KECAMATAN_KELURAHAN);
    }

    public static function getKelurahanByKecamatan(): array
    {
        $res = [];
        foreach (self::KECAMATAN_KELURAHAN as $k => $info) {
            $res[$k] = $info['kelurahan'];
        }
        return $res;
    }

    public function titikPju()
    {
        return $this->belongsTo(TitikPju::class, 'titik_pju_id');
    }

    public function suratTugas()
    {
        return $this->belongsToMany(SuratTugas::class, 'surat_tugas_pengaduan')->latest();
    }

    public function diverifikasiOleh()
    {
        return $this->belongsTo(User::class, 'diverifikasi_oleh');
    }

    public function laporanPengerjaans()
    {
        return $this->hasMany(LaporanPengerjaan::class);
    }

    /**
     * Scope query untuk filter tanggal kejadian atau tanggal masuk dibuat (real-time).
     */
    public function scopeWhereTanggal($query, $date)
    {
        return $query->where(function ($q) use ($date) {
            $q->whereDate('tanggal_kejadian', $date)
              ->orWhere(function ($sub) use ($date) {
                  $sub->whereNull('tanggal_kejadian')->whereDate('created_at', $date);
              });
        });
    }

    /**
     * Cari Titik PJU otomatis berdasarkan lokasi, kecamatan, dan kelurahan
     */
    public static function cariTitikPjuOtomatis(?string $lokasi, ?string $kecamatan = null, ?string $kelurahan = null): ?int
    {
        if (empty($lokasi)) {
            return null;
        }

        $cleanLok = strtoupper(trim(preg_replace('/^(JL\.|JL\s+|JALAN\s+|GG\.|GG\s+|GANG\s+)/i', '', $lokasi)));
        $mainStreet = trim(preg_replace('/\s+(depan|sebrang|seberang|samping|belakang|blok|rt|rw|no|dekat)\b.*$/i', '', $cleanLok));
        if (empty($mainStreet)) {
            $mainStreet = $cleanLok;
        }

        $pKec = strtolower(trim($kecamatan ?? ''));
        $pKel = strtolower(trim($kelurahan ?? ''));

        // 1. Prioritas utama: Kecamatan & Kelurahan sama, dan cocok dengan nama jalan
        if ($pKec && $pKel) {
            $match = TitikPju::whereRaw('LOWER(kecamatan) = ?', [$pKec])
                ->whereRaw('LOWER(kelurahan) = ?', [$pKel])
                ->where(function ($q) use ($mainStreet) {
                    $q->where('nama_jalan', 'like', "%{$mainStreet}%")
                      ->orWhereRaw("? LIKE CONCAT('%', nama_jalan, '%')", [$mainStreet]);
                })
                ->first();
            if ($match) return $match->id;
        }

        // 2. Cari pada kecamatan yang sama dengan kemiripan jalan
        if ($pKec) {
            $match = TitikPju::whereRaw('LOWER(kecamatan) = ?', [$pKec])
                ->where(function ($q) use ($mainStreet) {
                    $q->where('nama_jalan', 'like', "%{$mainStreet}%")
                      ->orWhereRaw("? LIKE CONCAT('%', nama_jalan, '%')", [$mainStreet]);
                })
                ->first();
            if ($match) return $match->id;

            // Cari per kata kunci utama jika jalan multi-kata
            $words = array_filter(explode(' ', $mainStreet), fn($w) => strlen($w) >= 4 && !in_array($w, ['RAYA', 'BARAT', 'TIMUR', 'UTARA', 'SELATAN', 'DALAM', 'KOTA']));
            foreach ($words as $w) {
                $match = TitikPju::whereRaw('LOWER(kecamatan) = ?', [$pKec])
                    ->where('nama_jalan', 'like', "%{$w}%")
                    ->first();
                if ($match) return $match->id;
            }
        }

        // 3. Cari lintas kecamatan jika nama jalan sangat spesifik (>= 4 karakter)
        if (strlen($mainStreet) >= 4) {
            $match = TitikPju::where('nama_jalan', 'like', "%{$mainStreet}%")
                ->orWhereRaw("? LIKE CONCAT('%', nama_jalan, '%')", [$mainStreet])
                ->first();
            if ($match) return $match->id;
        }

        // 4. Jika tidak ada kecocokan nama jalan yang valid, jangan tebak sembarang tiang
        return null;
    }
}
