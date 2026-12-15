<?php

namespace App\Http\Controllers\Upt;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pengaduan;
use App\Models\User;
use App\Models\Teknisi;
use App\Models\SuratTugas;
use App\Models\Barang;
use App\Models\MutasiBarang;
use App\Models\LaporanPengerjaan;
use App\Models\TitikPju;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $query = Pengaduan::query();

        if ($request->filled('kecamatan')) {
            $query->where('kecamatan', $request->kecamatan);
        }

        $todayStr = Carbon::today()->toDateString();

        // Stats Pengaduan Hari Ini (Real-time Sinkron)
        $totalPengaduanHariIni     = Pengaduan::whereTanggal($todayStr)->count();
        $pengaduanBaruHariIni      = Pengaduan::where('status', 'baru')->whereTanggal($todayStr)->count();
        $prioritasHighHariIni      = Pengaduan::where('prioritas', 'high')->whereTanggal($todayStr)->count();
        $pengaduanDitanganiHariIni = Pengaduan::whereIn('status', ['diverifikasi', 'ditugaskan', 'dikerjakan'])->whereTanggal($todayStr)->count();
        $pengaduanSelesaiHariIni   = Pengaduan::where('status', 'selesai')->whereTanggal($todayStr)->count();

        // Akumulasi Keseluruhan
        $totalPengaduan = Pengaduan::count();
        $pengaduanBaru = Pengaduan::where('status', 'baru')->count();
        $pengaduanDiverifikasi = Pengaduan::where('status', 'diverifikasi')->count();
        $pengaduanDitugaskan = Pengaduan::where('status', 'ditugaskan')->count();
        $pengaduanDikerjakan = Pengaduan::where('status', 'dikerjakan')->count();
        $pengaduanSelesai = Pengaduan::where('status', 'selesai')->count();

        // 9. Prioritas Tertinggi (High Priority) Stats & Summary
        $totalPrioritasHigh = Pengaduan::where('prioritas', 'high')->count();
        $prioritasHighBelumSelesai = Pengaduan::where('prioritas', 'high')
            ->whereIn('status', ['baru', 'diverifikasi', 'ditugaskan', 'dikerjakan'])
            ->count();
        $prioritasHighSelesai = Pengaduan::where('prioritas', 'high')
            ->where('status', 'selesai')
            ->count();
        $totalPrioritasMedium = Pengaduan::where('prioritas', 'medium')->count();
        $totalPrioritasLow = Pengaduan::where('prioritas', 'low')->count();

        $totalTeknisi = User::where('role', 'teknisi')->where('status', 'aktif')->count();
        $tugasAktif = SuratTugas::count();

        // ─── 3 PILAR UTAMA DASHBOARD ADMIN LENTERA ───
        // 1. Pemetaan PJU
        $totalTitikPjuValid = Cache::remember('dash_titik_pju_valid', 600, function () {
            return TitikPju::whereNotNull('titik_koordinat')->where('titik_koordinat', '!=', '')->count();
        });
        $totalTitikPjuOperasional = Cache::remember('dash_titik_pju_op', 600, function () {
            return TitikPju::where(function ($sub) {
                    $sub->where('jenis_tiang', '!=', 'APP')->orWhereNull('jenis_tiang');
                })
                ->whereNotNull('foto_lampu')
                ->where('foto_lampu', '!=', '')
                ->whereNotNull('titik_koordinat')
                ->where('titik_koordinat', '!=', '')
                ->count();
        });
        $totalTitikPjuBerfoto = Cache::remember('dash_titik_pju_foto', 600, function () {
            return TitikPju::whereNotNull('foto_lampu')->where('foto_lampu', '!=', '')->count();
        });

        // 2. Logistik
        $totalJenisBarang = Barang::count();
        $stokPerBarang = MutasiBarang::select('barang_id',
                DB::raw("SUM(CASE WHEN jenis='masuk' THEN jumlah ELSE 0 END) - SUM(CASE WHEN jenis='keluar' THEN jumlah ELSE 0 END) as stok")
            )->groupBy('barang_id')->pluck('stok', 'barang_id');
        $totalStokTersedia = Barang::all()->sum(fn($b) => max(0, $stokPerBarang[$b->id] ?? 0));
        $stokMenipis = Barang::all()->filter(fn($b) => ($stokPerBarang[$b->id] ?? 0) <= ($b->stok_minimum ?? 0))->count();

        // 3. Pengaduan
        $pengaduanMasuk    = $pengaduanBaru;
        $pengaduanDiproses = $pengaduanDiverifikasi + $pengaduanDitugaskan + $pengaduanDikerjakan;

        // Table Filter: Default HARI INI sesuai kebutuhan monitoring operasional harian dashboard
        $filterTanggal = $request->input('tanggal');
        $isAllDates = ($filterTanggal === 'all');
        $isToday = empty($filterTanggal) || ($filterTanggal === $todayStr);
        $activeTanggal = $isAllDates ? null : ($filterTanggal ?: $todayStr);

        $tableQuery = Pengaduan::with('titikPju');

        if (!$isAllDates) {
            $tableQuery->whereTanggal($activeTanggal);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $tableQuery->where(function ($q) use ($search) {
                $q->where('nama_pelapor', 'like', "%{$search}%")
                  ->orWhere('nomor_telepon', 'like', "%{$search}%")
                  ->orWhere('judul', 'like', "%{$search}%")
                  ->orWhere('lokasi', 'like', "%{$search}%")
                  ->orWhere('id', $search);
            });
        }

        if ($request->filled('status')) {
            $st = $request->status;
            $map = [
                'Menunggu Pemeriksaan' => 'baru',
                'Diproses' => 'diverifikasi',
                'Dalam Pengerjaan' => 'dikerjakan',
            ];
            $tableQuery->where('status', $map[$st] ?? $st);
        }
        if ($request->filled('kecamatan')) {
            $tableQuery->where('kecamatan', $request->kecamatan);
        }
        if ($request->filled('kelurahan')) {
            $tableQuery->where('kelurahan', 'like', "%{$request->kelurahan}%");
        }
        if ($request->filled('prioritas')) {
            $tableQuery->where('prioritas', $request->prioritas);
        }

        // Pengaduan terkini - DIURUTKAN TERBARU DI ATAS
        $pengaduanTerbaru = $tableQuery->orderByDesc('id')->paginate(10)->withQueryString();

        // Ringkasan stok suku cadang dari Daftar Barang (kategori Pemeliharaan tahun anggaran aktif)
        $tahunAktif = date('Y');
        $barangTahunAktif = Barang::where('kategori', 'Pemeliharaan')
            ->where('tahun_anggaran', $tahunAktif)
            ->with('mutasiBarangs')
            ->get();

        if ($barangTahunAktif->isEmpty()) {
            $barangTahunAktif = Barang::where('kategori', 'Pemeliharaan')
                ->with('mutasiBarangs')
                ->get();
        }

        $ringkasanBarang = $barangTahunAktif->sortByDesc(function ($b) {
            return $b->stok_saat_ini;
        })->take(5);

        $chartStatusPie = [
            'Baru' => $pengaduanBaru,
            'Diverifikasi' => $pengaduanDiverifikasi,
            'Ditugaskan' => $pengaduanDitugaskan,
            'Dikerjakan' => $pengaduanDikerjakan,
            'Selesai' => $pengaduanSelesai,
        ];

        // Chart tren masuk vs selesai 6 bulan terakhir
        $chartBulanan = [];
        for ($i = 5; $i >= 0; $i--) {
            $d = Carbon::now()->subMonths($i);
            $chartBulanan[] = [
                'bulan' => $d->translatedFormat('M Y'),
                'masuk' => Pengaduan::whereYear('created_at', $d->year)->whereMonth('created_at', $d->month)->count(),
                'selesai' => Pengaduan::where('status', 'selesai')->whereYear('updated_at', $d->year)->whereMonth('updated_at', $d->month)->count(),
            ];
        }

        $kecamatans = Pengaduan::getKecamatans();

        // 9. Data per Kecamatan & Prioritas Tertinggi (Default HARI INI, dengan opsi Per Minggu / Bulanan / Semua)
        $periodeGrafik = $request->get('periode_grafik', 'hari_ini');
        
        $today = Carbon::today();
        $startOfWeek = Carbon::now()->startOfWeek();
        $endOfWeek = Carbon::now()->endOfWeek();
        $startOfMonth = Carbon::now()->startOfMonth();
        $endOfMonth = Carbon::now()->endOfMonth();

        $labelPeriodeGrafik = match($periodeGrafik) {
            'hari_ini'   => 'Hari Ini (' . $today->translatedFormat('d F Y') . ')',
            'minggu_ini' => 'Minggu Ini (' . $startOfWeek->translatedFormat('d M') . ' - ' . $endOfWeek->translatedFormat('d M Y') . ')',
            'bulan_ini'  => 'Bulan Ini (' . Carbon::now()->translatedFormat('F Y') . ')',
            default      => 'Semua Periode',
        };

        // Query filter sesuai periode grafik
        $applyPeriodeGrafik = function($q) use ($periodeGrafik, $todayStr, $startOfWeek, $endOfWeek, $startOfMonth, $endOfMonth) {
            if ($periodeGrafik === 'hari_ini') {
                $q->whereTanggal($todayStr);
            } elseif ($periodeGrafik === 'minggu_ini') {
                $q->where(function($sub) use ($startOfWeek, $endOfWeek) {
                    $sub->whereBetween('tanggal_kejadian', [$startOfWeek->toDateString(), $endOfWeek->toDateString()])
                        ->orWhere(function($or) use ($startOfWeek, $endOfWeek) {
                            $or->whereNull('tanggal_kejadian')->whereBetween('created_at', [$startOfWeek, $endOfWeek]);
                        });
                });
            } elseif ($periodeGrafik === 'bulan_ini') {
                $q->where(function($sub) use ($startOfMonth, $endOfMonth) {
                    $sub->whereBetween('tanggal_kejadian', [$startOfMonth->toDateString(), $endOfMonth->toDateString()])
                        ->orWhere(function($or) use ($startOfMonth, $endOfMonth) {
                            $or->whereNull('tanggal_kejadian')->whereBetween('created_at', [$startOfMonth, $endOfMonth]);
                        });
                });
            }
        };

        $totalPengaduanPeriode = Pengaduan::where(function($q) use ($applyPeriodeGrafik) {
            $applyPeriodeGrafik($q);
        })->count();

        $chartPerKecamatan = [];
        $chartKecamatanHigh = [];
        $chartKecamatanMedium = [];
        $chartKecamatanLow = [];
        $chartKecamatanPie = [];
        $kecamatanStats = [];

        foreach ($kecamatans as $k) {
            $queryKec = Pengaduan::where('kecamatan', $k);
            $applyPeriodeGrafik($queryKec);
            $countKec = (clone $queryKec)->count();
            $highKec = (clone $queryKec)->where('prioritas', 'high')->count();
            $medKec = (clone $queryKec)->where('prioritas', 'medium')->count();
            $lowKec = (clone $queryKec)->where('prioritas', 'low')->count();
            $selesaiKec = (clone $queryKec)->where('status', 'selesai')->count();

            $chartPerKecamatan[$k] = $countKec;
            $chartKecamatanHigh[$k] = $highKec;
            $chartKecamatanMedium[$k] = $medKec;
            $chartKecamatanLow[$k] = $lowKec;
            $chartKecamatanPie[$k] = $totalPengaduanPeriode > 0 ? round(($countKec / $totalPengaduanPeriode) * 100, 1) : 0;

            $kecamatanStats[$k] = [
                'nama' => $k,
                'total' => $countKec,
                'high' => $highKec,
                'medium' => $medKec,
                'low' => $lowKec,
                'selesai' => $selesaiKec,
                'persentase' => $totalPengaduanPeriode > 0 ? round(($countKec / $totalPengaduanPeriode) * 100, 1) : 0,
            ];
        }

        // Kecamatan dengan prioritas tertinggi terbanyak & total pengaduan terbanyak pada periode aktif
        $kecamatanTertinggiPrioritas = collect($kecamatanStats)->sortByDesc('high')->first();
        $kecamatanTerbanyakPengaduan = collect($kecamatanStats)->sortByDesc('total')->first();

        // 10. Tim yang paling banyak bekerja perbulan
        $selectedBulan = (int) $request->get('bulan_tim', $request->get('bulan_teknisi', Carbon::now()->month));
        $selectedTahun = (int) $request->get('tahun_tim', $request->get('tahun_teknisi', Carbon::now()->year));
        $namaBulanTim = Carbon::createFromDate($selectedTahun, $selectedBulan, 1)->translatedFormat('F Y');
        $namaBulanTeknisi = $namaBulanTim;

        $daftarTimKeys = ['putih', 'merah'];

        $timList = collect($daftarTimKeys)->map(function ($teamKey) use ($selectedBulan, $selectedTahun) {
            $namaTim = 'Tim ' . ucfirst($teamKey);
            $userTim = User::where('username', 'tim' . $teamKey)
                ->orWhere('name', 'like', '%' . $namaTim . '%')
                ->first();

            $personel = Teknisi::where('default_tim', $teamKey)
                ->where('status_aktif', true)
                ->get();

            // Pekerjaan selesai bulan ini via surat tugas
            $pekerjaanBulanIni = LaporanPengerjaan::whereHas('suratTugas', function ($q) use ($teamKey) {
                    $q->where('tim', $teamKey);
                })
                ->whereMonth('tanggal_kerja', $selectedBulan)
                ->whereYear('tanggal_kerja', $selectedTahun)
                ->count();

            // Total seluruh pekerjaan
            $totalPekerjaan = LaporanPengerjaan::whereHas('suratTugas', function ($q) use ($teamKey) {
                    $q->where('tim', $teamKey);
                })
                ->count();

            // Total surat tugas
            $totalSuratTugas = SuratTugas::where('tim', $teamKey)->count();
            $suratTugasBulanIni = SuratTugas::where('tim', $teamKey)
                ->whereMonth('tanggal', $selectedBulan)
                ->whereYear('tanggal', $selectedTahun)
                ->count();

            return (object) [
                'kode' => $teamKey,
                'nama' => $namaTim,
                'kontak' => $userTim->no_hp ?? ($personel->first()?->kontak ?? '0813-PJU-CRB'),
                'email' => $userTim->email ?? null,
                'personel' => $personel,
                'jumlah_personel' => $personel->count(),
                'pekerjaan_bulan_ini' => $pekerjaanBulanIni,
                'total_pekerjaan' => $totalPekerjaan,
                'surat_tugas_bulan_ini' => $suratTugasBulanIni,
                'total_surat_tugas' => $totalSuratTugas,
            ];
        })
        ->sortByDesc('pekerjaan_bulan_ini')
        ->values();

        $topTim = $timList->first();

        // Tetap sediakan teknisiList & topTeknisi untuk menjaga kompatibilitas
        $teknisiList = Teknisi::with('user')
            ->where('status_aktif', true)
            ->withCount([
                'laporanPengerjaans as pekerjaan_bulan_ini' => function ($q) use ($selectedBulan, $selectedTahun) {
                    $q->where(function($query) use ($selectedBulan, $selectedTahun) {
                        $query->whereMonth('tanggal_kerja', $selectedBulan)
                              ->whereYear('tanggal_kerja', $selectedTahun);
                    });
                },
                'laporanPengerjaans as total_pekerjaan',
                'suratTugas as total_surat_tugas'
            ])
            ->get()
            ->sortByDesc('pekerjaan_bulan_ini')
            ->values();

        $topTeknisi = $teknisiList->first();

        return view('upt.dashboard', compact(
            'totalTitikPjuValid', 'totalTitikPjuOperasional', 'totalTitikPjuBerfoto',
            'totalJenisBarang', 'totalStokTersedia', 'stokMenipis',
            'totalPengaduan', 'pengaduanMasuk', 'pengaduanDiproses', 'pengaduanSelesai',
            'pengaduanBaru', 'pengaduanDiverifikasi', 'pengaduanDitugaskan', 'pengaduanDikerjakan',
            'totalPengaduanHariIni', 'pengaduanBaruHariIni', 'prioritasHighHariIni',
            'pengaduanDitanganiHariIni', 'pengaduanSelesaiHariIni',
            'totalPrioritasHigh', 'prioritasHighBelumSelesai', 'prioritasHighSelesai',
            'totalPrioritasMedium', 'totalPrioritasLow',
            'totalTeknisi', 'tugasAktif', 'totalJenisBarang', 'stokMenipis',
            'pengaduanTerbaru', 'ringkasanBarang', 'chartStatusPie',
            'chartBulanan', 'timList', 'topTim', 'namaBulanTim', 'teknisiList', 'topTeknisi', 'selectedBulan', 'selectedTahun', 'namaBulanTeknisi',
            'chartPerKecamatan', 'chartKecamatanHigh', 'chartKecamatanMedium', 'chartKecamatanLow', 'chartKecamatanPie', 'kecamatans',
            'kecamatanStats', 'kecamatanTertinggiPrioritas', 'kecamatanTerbanyakPengaduan',
            'periodeGrafik', 'labelPeriodeGrafik', 'totalPengaduanPeriode',
            'filterTanggal', 'todayStr', 'isAllDates', 'isToday', 'activeTanggal'
        ));
    }
}

