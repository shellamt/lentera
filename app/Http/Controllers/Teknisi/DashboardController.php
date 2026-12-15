<?php

namespace App\Http\Controllers\Teknisi;

use App\Http\Controllers\Controller;
use App\Models\SuratTugas;
use App\Models\LaporanPengerjaan;
use App\Models\Teknisi;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $teknisiIds = Teknisi::where('user_id', $user->id)->pluck('id')->toArray();
        $teknisi = Teknisi::where('user_id', $user->id)->first();

        $suratTugasList = collect();
        $totalTugas = 0;
        $tugasBaru = 0;
        $tugasDiproses = 0;
        $tugasSelesai = 0;
        $laporanTerbaru = collect();

        if (!empty($teknisiIds)) {
            // Tugas lapangan aktif yang belum selesai dikerjakan
            $suratTugasList = SuratTugas::whereHas('teknisis', function ($q) use ($teknisiIds) {
                    $q->whereIn('teknisis.id', $teknisiIds);
                })
                ->whereDoesntHave('laporanPengerjaans')
                ->whereHas('pengaduans', function ($q) {
                    $q->where('pengaduans.status', '!=', 'selesai');
                })
                ->with(['pengaduans', 'laporanPengerjaans'])
                ->latest()
                ->take(5)
                ->get();

            $totalTugas = SuratTugas::whereHas('teknisis', fn($q) => $q->whereIn('teknisis.id', $teknisiIds))->count();

            // Tugas yang sudah selesai dilaporkan ATAU semua pengaduannya sudah selesai
            $tugasSelesai = SuratTugas::whereHas('teknisis', fn($q) => $q->whereIn('teknisis.id', $teknisiIds))
                ->where(function ($q) {
                    $q->whereHas('laporanPengerjaans')
                      ->orWhereDoesntHave('pengaduans', fn($p) => $p->where('pengaduans.status', '!=', 'selesai'));
                })
                ->count();

            // Tugas baru / aktif yang belum selesai dikerjakan
            $tugasBaru = SuratTugas::whereHas('teknisis', fn($q) => $q->whereIn('teknisis.id', $teknisiIds))
                ->whereDoesntHave('laporanPengerjaans')
                ->whereHas('pengaduans', fn($q) => $q->where('pengaduans.status', '!=', 'selesai'))
                ->count();

            // Tugas yang sedang diproses
            $tugasDiproses = SuratTugas::whereHas('teknisis', fn($q) => $q->whereIn('teknisis.id', $teknisiIds))
                ->whereHas('pengaduans', fn($q) => $q->where('status', 'dikerjakan'))
                ->whereDoesntHave('laporanPengerjaans')
                ->count();

            $laporanTerbaru = LaporanPengerjaan::whereIn('teknisi_id', $teknisiIds)
                ->with(['pengaduan', 'suratTugas'])
                ->latest()
                ->take(5)
                ->get();
        }

        // Pengaduan terbaru - DIURUTKAN TERBARU DI ATAS
        $pengaduanTerbaru = \App\Models\Pengaduan::whereIn('status', ['ditugaskan', 'dikerjakan'])
            ->latest()
            ->take(10)
            ->get();

        return view('teknisi.dashboard', compact(
            'totalTugas', 'tugasBaru', 'tugasDiproses', 'tugasSelesai',
            'suratTugasList', 'laporanTerbaru', 'pengaduanTerbaru'
        ));
    }
}
