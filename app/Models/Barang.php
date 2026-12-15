<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $guarded = [];

    protected ?float $initialStockForMutation = null;
    protected ?string $initialDateForMutation = null;

    protected static function booted(): void
    {
        static::creating(function (Barang $barang): void {
            $attributes = $barang->getAttributes();
            if (array_key_exists('stok_saat_ini', $attributes)) {
                $barang->initialStockForMutation = (float) $attributes['stok_saat_ini'];
                $barang->offsetUnset('stok_saat_ini');
            }
            if (array_key_exists('tanggal_stok_awal', $attributes)) {
                $barang->initialDateForMutation = (string) $attributes['tanggal_stok_awal'];
                $barang->offsetUnset('tanggal_stok_awal');
            }

            if (empty($barang->kode_barang)) {
                $barang->kode_barang = static::generateKodeBarang($barang->nama_barang, $barang->kategori);
            }
        });

        static::created(function (Barang $barang): void {
            if ($barang->initialStockForMutation > 0) {
                $tgl = $barang->initialDateForMutation
                    ?: ($barang->tahun_anggaran ? $barang->tahun_anggaran . '-01-01' : now()->toDateString());

                $barang->mutasiBarangs()->create([
                    'jenis' => 'masuk',
                    'jumlah' => $barang->initialStockForMutation,
                    'tanggal' => $tgl,
                    'sumber' => $barang->sumber ?: 'APBD',
                    'supplier' => $barang->supplier ?? null,
                    'keterangan' => 'Stok awal',
                ]);
            }
        });
    }


    public function mutasiBarangs()
    {
        return $this->hasMany(MutasiBarang::class);
    }

    public function laporanPengerjaans()
    {
        return $this->belongsToMany(LaporanPengerjaan::class, 'laporan_pengerjaan_barang')->withPivot('jumlah_dipakai');
    }

    /**
     * Hitung stok saat ini dari agregat mutasi (masuk - keluar)
     */
    public function getStokSaatIniAttribute(): float
    {
        return (float) $this->mutasiBarangs()->where('jenis', 'masuk')->sum('jumlah')
             - (float) $this->mutasiBarangs()->where('jenis', 'keluar')->sum('jumlah');
    }

    /**
     * Generate Kode Barang Otomatis
     */
    public static function generateKodeBarang(?string $namaBarang = null, ?string $kategori = null): string
    {
        if ($namaBarang) {
            $cleanName = strtoupper(trim($namaBarang));
            if (preg_match('/(LED|SON-T|HPL-N|HPL|ML|SL|HANNOCHS|PROVI|SAFELIGHT|XL)\s*(\d+)\s*(W|WATT)?/i', $cleanName, $m)) {
                $prefix = match(strtoupper($m[1])) {
                    'HANNOCHS' => 'HN',
                    'PROVI' => 'LP',
                    'SAFELIGHT' => 'SF',
                    default => strtoupper($m[1])
                };
                $candidate = $prefix . '-' . $m[2] . 'W';
                if (!static::where('kode_barang', $candidate)->exists()) {
                    return $candidate;
                }
            } elseif (preg_match('/MCB\s*(\d+)\s*A/i', $cleanName, $m)) {
                $candidate = 'MCB-' . $m[1] . 'A';
                if (!static::where('kode_barang', $candidate)->exists()) {
                    return $candidate;
                }
            } elseif (preg_match('/BALLAST\s*(BHL|BSN)\s*(\d+)\s*W?/i', $cleanName, $m)) {
                $candidate = strtoupper($m[1]) . '-' . $m[2] . 'W';
                if (!static::where('kode_barang', $candidate)->exists()) {
                    return $candidate;
                }
            } elseif (preg_match('/FITTING\s*(GANTUNG|DUDUK)\s*E\s*(\d+)/i', $cleanName, $m)) {
                $type = strtoupper($m[1]) === 'GANTUNG' ? 'FG' : 'FD';
                $candidate = $type . '-E' . $m[2];
                if (!static::where('kode_barang', $candidate)->exists()) {
                    return $candidate;
                }
            }
        }

        $lastId = static::max('id') ?? 0;
        $num = $lastId + 1;
        do {
            $candidate = 'BRG-' . str_pad($num, 3, '0', STR_PAD_LEFT);
            $num++;
        } while (static::where('kode_barang', $candidate)->exists());

        return $candidate;
    }
}
