<?php

namespace App\Http\Controllers;

use App\Models\DokumentasiPekerjaan;
use App\Models\Pengaduan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class SecureMediaController extends Controller
{
    public function pengaduan(Pengaduan $pengaduan)
    {
        return $this->download($pengaduan->foto_lampiran);
    }

    public function dokumentasiForUpt(DokumentasiPekerjaan $dokumentasi)
    {
        return $this->download($dokumentasi->path_foto);
    }

    public function dokumentasiForTeknisi(DokumentasiPekerjaan $dokumentasi)
    {
        abort_unless($dokumentasi->laporanPekerjaan?->user_id === Auth::id(), 403);

        return $this->download($dokumentasi->path_foto);
    }

    private function download(?string $path)
    {
        abort_unless($path, 404);

        $private = Storage::disk('local');
        if ($private->exists($path)) {
            return $private->download($path);
        }

        $legacyPublic = Storage::disk('public');
        abort_unless($legacyPublic->exists($path), 404);

        return $legacyPublic->download($path);
    }
}
