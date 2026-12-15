<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TitikPju extends Model
{
    protected $table = 'titik_pjus';

    protected $guarded = [];

    /**
     * Scope filter pencarian dan seleksi
     */
    public function scopeFilter($query, array $filters)
    {
        $query->when($filters['search'] ?? null, function ($q, $search) {
            $rawSearch = trim($search);
            if (empty($rawSearch)) return;

            $cleanNo = ltrim($rawSearch, '#');
            $strippedCoord = strtoupper(preg_replace('/[^0-9A-Za-z]/', '', $rawSearch));

            $q->where(function ($sub) use ($rawSearch, $cleanNo, $strippedCoord) {
                // 1. Pencarian koordinat UTM (misal: 49 M 230349 9254754 atau 49 M 2303499254754 atau 230349)
                if (preg_match('/\d{6}/', $strippedCoord) || str_starts_with($strippedCoord, '49M')) {
                    $sub->whereRaw("REPLACE(UPPER(titik_koordinat), ' ', '') LIKE ?", ["%{$strippedCoord}%"]);
                }

                // 2. Pencarian teks nama jalan, IDPEL, atau koordinat teks
                $sub->orWhere('nama_jalan', 'like', "%{$rawSearch}%")
                    ->orWhere('no_idpel', 'like', "%{$rawSearch}%")
                    ->orWhere('titik_koordinat', 'like', "%{$rawSearch}%");

                // 3. Pencarian nomor survey atau ID spesifik (misal: #284 atau 284)
                if (is_numeric($cleanNo)) {
                    $sub->orWhere('no_survey', $cleanNo)
                        ->orWhere('id', $cleanNo);
                } else {
                    $sub->orWhere('no_survey', 'like', "%{$cleanNo}%");
                }

                // 4. Pencarian per wilayah / atribut
                $sub->orWhere('kelurahan', 'like', "%{$rawSearch}%")
                    ->orWhere('kecamatan', 'like', "%{$rawSearch}%")
                    ->orWhere('jenis_lampu', 'like', "%{$rawSearch}%")
                    ->orWhere('jenis_tiang', 'like', "%{$rawSearch}%")
                    ->orWhere('fungsi_jalan', 'like', "%{$rawSearch}%")
                    ->orWhere('status_jalan', 'like', "%{$rawSearch}%");

                // 5. Multi-kata (SEMUA kata kunci harus cocok, misal: 'Pangeran Bali Drajat')
                $words = array_filter(explode(' ', $rawSearch));
                if (count($words) > 1 && !str_starts_with($strippedCoord, '49M')) {
                    $sub->orWhere(function ($allWordsQ) use ($words) {
                        foreach ($words as $w) {
                            $w = trim($w);
                            if (strlen($w) >= 2 && !in_array(strtolower($w), ['jl', 'jl.', 'jalan'])) {
                                $allWordsQ->where(function ($fieldQ) use ($w) {
                                    $fieldQ->where('nama_jalan', 'like', "%{$w}%")
                                           ->orWhere('kelurahan', 'like', "%{$w}%")
                                           ->orWhere('kecamatan', 'like', "%{$w}%")
                                           ->orWhere('no_survey', 'like', "%{$w}%")
                                           ->orWhere('titik_koordinat', 'like', "%{$w}%")
                                           ->orWhere('no_idpel', 'like', "%{$w}%");
                                });
                            }
                        }
                    });
                }
            });
        });

        $query->when($filters['kecamatan'] ?? null, function ($q, $kecamatan) {
            $q->where('kecamatan', $kecamatan);
        });

        $query->when($filters['kelurahan'] ?? null, function ($q, $kelurahan) {
            $q->where('kelurahan', $kelurahan);
        });

        $query->when($filters['jenis_lampu'] ?? null, function ($q, $jenisLampu) {
            $q->where('jenis_lampu', $jenisLampu);
        });

        $query->when($filters['jenis_tiang'] ?? null, function ($q, $jenisTiang) {
            $q->where('jenis_tiang', $jenisTiang);
        });

        // Filter Pemisahan Kategori Tiang: APP vs Tiang Lampu Standar vs Khusus Tiang PJU
        $query->when($filters['kategori_tiang'] ?? null, function ($q, $kategoriTiang) {
            if ($kategoriTiang === 'app') {
                $q->where('jenis_tiang', 'APP');
            } elseif ($kategoriTiang === 'khusus_pju') {
                $q->where('jenis_tiang', 'like', 'PJU%');
            } elseif ($kategoriTiang === 'pju' || $kategoriTiang === 'non_app') {
                $q->where(function ($sub) {
                    $sub->where('jenis_tiang', '!=', 'APP')
                        ->orWhereNull('jenis_tiang');
                });
            }
        });

        // Filter Pemisahan Status Foto Dokumentasi: Ada Foto vs Tanpa Foto
        $query->when($filters['status_foto'] ?? null, function ($q, $statusFoto) {
            if ($statusFoto === 'ada') {
                $q->whereNotNull('foto_lampu')->where('foto_lampu', '!=', '');
            } elseif ($statusFoto === 'tanpa') {
                $q->where(function ($sub) {
                    $sub->whereNull('foto_lampu')->orWhere('foto_lampu', '');
                });
            }
        });

        $query->when($filters['kondisi_lampu'] ?? null, function ($q, $kondisiLampu) {
            $q->where('kondisi_lampu', $kondisiLampu);
        });

        $query->when(isset($filters['has_pengaduan']) && $filters['has_pengaduan'] !== '', function ($q) use ($filters) {
            if ($filters['has_pengaduan'] == '1') {
                $q->has('pengaduans');
            } elseif ($filters['has_pengaduan'] == '0') {
                $q->doesntHave('pengaduans');
            }
        });
    }

    public function pengaduans()
    {
        return $this->hasMany(Pengaduan::class, 'titik_pju_id')->orderByDesc('id');
    }

    public function pengaduanAktifs()
    {
        return $this->hasMany(Pengaduan::class, 'titik_pju_id')
            ->whereIn('status', ['baru', 'diverifikasi', 'ditugaskan', 'dikerjakan'])
            ->orderByDesc('id');
    }

    public function getHasActivePengaduanAttribute(): bool
    {
        return $this->pengaduanAktifs()->exists();
    }

    /**
     * Konversi koordinat UTM (Zone 49 South / WGS84) ke Latitude & Longitude desimal
     */
    public static function utmToLatLng(float $easting, float $northing, int $zone = 49, bool $isSouth = true): array
    {
        $a = 6378137.0; // WGS84 semi-major axis
        $f = 1 / 298.257223563; // flattening
        $b = $a * (1 - $f);
        $e2 = 1 - ($b * $b) / ($a * $a);
        $ePrime2 = ($a * $a - $b * $b) / ($b * $b);
        $k0 = 0.9996;

        $x = $easting - 500000.0;
        $y = $isSouth ? ($northing - 10000000.0) : $northing;

        $m = $y / $k0;
        $mu = $m / ($a * (1 - $e2 / 4 - 3 * $e2 * $e2 / 64 - 5 * $e2 * $e2 * $e2 / 256));

        $e1 = (1 - sqrt(1 - $e2)) / (1 + sqrt(1 - $e2));
        $j1 = 3 * $e1 / 2 - 27 * pow($e1, 3) / 32;
        $j2 = 21 * pow($e1, 2) / 16 - 55 * pow($e1, 4) / 32;
        $j3 = 151 * pow($e1, 3) / 96;
        $j4 = 1097 * pow($e1, 4) / 512;

        $fp = $mu + $j1 * sin(2 * $mu) + $j2 * sin(4 * $mu) + $j3 * sin(6 * $mu) + $j4 * sin(8 * $mu);

        $c1 = $ePrime2 * pow(cos($fp), 2);
        $t1 = pow(tan($fp), 2);
        $r1 = $a * (1 - $e2) / pow(1 - $e2 * pow(sin($fp), 2), 1.5);
        $n1 = $a / sqrt(1 - $e2 * pow(sin($fp), 2));
        $d = $x / ($n1 * $k0);

        $latRad = $fp - ($n1 * tan($fp) / $r1) * (
            pow($d, 2) / 2 -
            (5 + 3 * $t1 + 10 * $c1 - 4 * pow($c1, 2) - 9 * $ePrime2) * pow($d, 4) / 24 +
            (61 + 90 * $t1 + 298 * $c1 + 45 * pow($t1, 2) - 252 * $ePrime2 - 3 * pow($c1, 2)) * pow($d, 6) / 720
        );

        $centralMeridian = deg2rad(($zone - 1) * 6 - 180 + 3);
        $lngRad = $centralMeridian + (
            $d -
            (1 + 2 * $t1 + $c1) * pow($d, 3) / 6 +
            (5 - 2 * $c1 + 28 * $t1 - 3 * pow($c1, 2) + 8 * $ePrime2 + 24 * pow($t1, 2)) * pow($d, 5) / 120
        ) / cos($fp);

        return [
            'lat' => round(rad2deg($latRad), 6),
            'lng' => round(rad2deg($lngRad), 6),
        ];
    }

    /**
     * Konversi koordinat Latitude & Longitude desimal (WGS84) ke UTM Zone 49 South
     */
    public static function latLngToUtm(float $lat, float $lng, int $zone = 49): array
    {
        $a = 6378137.0;
        $f = 1 / 298.257223563;
        $b = $a * (1 - $f);
        $e2 = 1 - ($b * $b) / ($a * $a);
        $ePrime2 = ($a * $a - $b * $b) / ($b * $b);
        $k0 = 0.9996;

        $latRad = deg2rad($lat);
        $lngRad = deg2rad($lng);
        $centralMeridian = deg2rad(($zone - 1) * 6 - 180 + 3);

        $n = $a / sqrt(1 - $e2 * pow(sin($latRad), 2));
        $t = pow(tan($latRad), 2);
        $c = $ePrime2 * pow(cos($latRad), 2);
        $aTerm = cos($latRad) * ($lngRad - $centralMeridian);

        $m = $a * (
            (1 - $e2 / 4 - 3 * pow($e2, 2) / 64 - 5 * pow($e2, 3) / 256) * $latRad
            - (3 * $e2 / 8 + 3 * pow($e2, 2) / 32 + 45 * pow($e2, 3) / 1024) * sin(2 * $latRad)
            + (15 * pow($e2, 2) / 256 + 45 * pow($e2, 3) / 1024) * sin(4 * $latRad)
            - (35 * pow($e2, 3) / 3072) * sin(6 * $latRad)
        );

        $easting = 500000.0 + $k0 * $n * (
            $aTerm
            + (1 - $t + $c) * pow($aTerm, 3) / 6
            + (5 - 18 * $t + pow($t, 2) + 72 * $c - 58 * $ePrime2) * pow($aTerm, 5) / 120
        );

        $northing = $k0 * (
            $m
            + $n * tan($latRad) * (
                pow($aTerm, 2) / 2
                + (5 - $t + 9 * $c + 4 * pow($c, 2)) * pow($aTerm, 4) / 24
                + (61 - 58 * $t + pow($t, 2) + 600 * $c - 330 * $ePrime2) * pow($aTerm, 6) / 720
            )
        );

        if ($lat < 0) {
            $northing += 10000000.0;
        }

        return [
            'easting' => (int) round($easting),
            'northing' => (int) round($northing),
            'zone' => $zone,
        ];
    }

    /**
     * Cari tiang PJU terdekat dari koordinat GPS (lat, lng)
     */
    public static function cariTerdekat(float $lat, float $lng, int $maxRadiusMeter = 2500): ?self
    {
        $utm = self::latLngToUtm($lat, $lng, 49);
        $e = $utm['easting'];
        $n = $utm['northing'];

        $sql = "SELECT id,
                    ROUND(SQRT(POW(CAST(SUBSTRING_INDEX(SUBSTRING_INDEX(titik_koordinat, ' ', 3), ' ', -1) AS SIGNED) - ?, 2) + POW(CAST(SUBSTRING_INDEX(titik_koordinat, ' ', -1) AS SIGNED) - ?, 2))) AS jarak_meter
                FROM titik_pjus
                WHERE CAST(SUBSTRING_INDEX(SUBSTRING_INDEX(titik_koordinat, ' ', 3), ' ', -1) AS UNSIGNED) BETWEEN ? AND ?
                  AND CAST(SUBSTRING_INDEX(titik_koordinat, ' ', -1) AS UNSIGNED) BETWEEN ? AND ?
                ORDER BY jarak_meter ASC
                LIMIT 1";

        $rows = \Illuminate\Support\Facades\DB::select($sql, [
            $e, $n,
            $e - $maxRadiusMeter, $e + $maxRadiusMeter,
            $n - $maxRadiusMeter, $n + $maxRadiusMeter
        ]);

        if (empty($rows)) {
            return null;
        }

        $item = self::find($rows[0]->id);
        if ($item) {
            $item->jarak_meter = (int) $rows[0]->jarak_meter;
        }

        return $item;
    }

    /**
     * Dapatkan pasangan [lat, lng] dari string titik_koordinat
     */
    public function getLatLngAttribute(): ?array
    {
        if (empty($this->titik_koordinat)) {
            return null;
        }

        $coordStr = trim($this->titik_koordinat);

        // Kasus 1: Format lat, lng desimal biasa (contoh: -6.725182, 108.548753 atau -6.725182 108.548753)
        if (preg_match('/^(-?\d+\.\d+)[\s,]+(-?\d+\.\d+)$/', $coordStr, $matches)) {
            $val1 = (float) $matches[1];
            $val2 = (float) $matches[2];
            // Biasanya Indonesia: Lat negatif (-6 s/d -8) dan Lng positif (105 s/d 115)
            if ($val1 < 0 && $val2 > 0) {
                return ['lat' => $val1, 'lng' => $val2];
            } elseif ($val2 < 0 && $val1 > 0) {
                return ['lat' => $val2, 'lng' => $val1];
            }
            return ['lat' => $val1, 'lng' => $val2];
        }

        // Kasus 2: Format UTM (contoh: "49 M 229021 9255952" atau "49M 229015 9249090" atau "229015 9249090")
        if (preg_match('/(?:(\d{1,2})\s*([C-X]))?\s*(\d{5,7}(?:\.\d+)?)\s+(\d{6,8}(?:\.\d+)?)/i', $coordStr, $matches)) {
            $zone = !empty($matches[1]) ? (int) $matches[1] : 49;
            $letter = !empty($matches[2]) ? strtoupper($matches[2]) : 'M';
            $easting = (float) $matches[3];
            $northing = (float) $matches[4];

            // Zona M/S di Jawa Barat berada di belahan bumi selatan (isSouth = true)
            $isSouth = in_array($letter, ['C', 'D', 'E', 'F', 'G', 'H', 'J', 'K', 'L', 'M']);
            if ($northing > 5000000) {
                $isSouth = true;
            }

            return self::utmToLatLng($easting, $northing, $zone, $isSouth);
        }

        return null;
    }

    /**
     * Dapatkan link Google Maps yang presisi
     */
    public function getGmapsUrlAttribute(): string
    {
        $latLng = $this->lat_lng;
        if ($latLng) {
            return "https://www.google.com/maps?q={$latLng['lat']},{$latLng['lng']}";
        }

        // Fallback pencarian alamat jalan di Google Maps jika format koordinat tidak valid
        $queryParts = array_filter([
            $this->nama_jalan,
            $this->kelurahan,
            $this->kecamatan,
            'Kota Cirebon'
        ]);

        $query = !empty($queryParts) ? implode(', ', $queryParts) : ($this->titik_koordinat ?? 'Kota Cirebon');
        return "https://www.google.com/maps?q=" . urlencode($query);
    }
}
