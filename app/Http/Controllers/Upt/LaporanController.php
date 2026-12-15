<?php

namespace App\Http\Controllers\Upt;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pengaduan;
use App\Models\LaporanPengerjaan;
use App\Models\Barang;
use App\Models\User;
use App\Models\MutasiBarang;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    public function pengaduan(Request $request)
    {
        $mode = $request->get('mode');
        if (!in_array($mode, ['harian', 'bulanan', 'triwulan'])) {
            if ($request->filled('tanggal')) {
                $mode = 'harian';
            } elseif ($request->filled('triwulan')) {
                $mode = 'triwulan';
            } else {
                $mode = 'bulanan';
            }
        }

        $query = Pengaduan::with(['titikPju', 'suratTugas.teknisis.user']);
        $periodeText = 'Semua Periode';

        if ($mode === 'harian') {
            $tanggal = $request->get('tanggal', date('Y-m-d'));
            if ($tanggal === 'today') $tanggal = date('Y-m-d');
            if ($tanggal === 'yesterday') $tanggal = date('Y-m-d', strtotime('-1 day'));
            
            $query->whereDate('tanggal_kejadian', $tanggal);
            $periodeText = 'Harian: ' . Carbon::parse($tanggal)->translatedFormat('l, d F Y');
        } elseif ($mode === 'bulanan') {
            $bulan = $request->get('bulan', date('m'));
            $tahun = $request->get('tahun', date('Y'));
            $query->whereMonth('tanggal_kejadian', $bulan)->whereYear('tanggal_kejadian', $tahun);
            $periodeText = 'Bulan: ' . Carbon::createFromDate($tahun, (int)$bulan, 1)->translatedFormat('F Y');
        } elseif ($mode === 'triwulan') {
            $triwulan = $request->get('triwulan', 'Q' . ceil(date('n') / 3));
            $tahun = $request->get('tahun', date('Y'));
            $quarterMap = [
                'Q1' => [1, 2, 3],
                'Q2' => [4, 5, 6],
                'Q3' => [7, 8, 9],
                'Q4' => [10, 11, 12],
            ];
            $months = $quarterMap[$triwulan] ?? [1, 2, 3];
            $query->whereYear('tanggal_kejadian', $tahun)
                  ->whereIn(\Illuminate\Support\Facades\DB::raw('MONTH(tanggal_kejadian)'), $months);
            $qLabel = [
                'Q1' => 'Triwulan I (Januari - Maret)',
                'Q2' => 'Triwulan II (April - Juni)',
                'Q3' => 'Triwulan III (Juli - September)',
                'Q4' => 'Triwulan IV (Oktober - Desember)',
            ];
            $periodeText = ($qLabel[$triwulan] ?? $triwulan) . ' ' . $tahun;
        } elseif ($mode === 'custom') {
            if ($request->filled('tanggal_awal') && $request->filled('tanggal_akhir')) {
                $query->whereBetween('tanggal_kejadian', [$request->tanggal_awal, $request->tanggal_akhir]);
                $periodeText = Carbon::parse($request->tanggal_awal)->translatedFormat('d M Y') . ' s/d ' . Carbon::parse($request->tanggal_akhir)->translatedFormat('d M Y');
            } elseif ($request->filled('tanggal_awal')) {
                $query->whereDate('tanggal_kejadian', '>=', $request->tanggal_awal);
                $periodeText = 'Mulai ' . Carbon::parse($request->tanggal_awal)->translatedFormat('d M Y');
            } elseif ($request->filled('tanggal_akhir')) {
                $query->whereDate('tanggal_kejadian', '<=', $request->tanggal_akhir);
                $periodeText = 'Sampai ' . Carbon::parse($request->tanggal_akhir)->translatedFormat('d M Y');
            }
        }

        if ($request->filled('prioritas')) {
            $query->where('prioritas', $request->prioritas);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('kecamatan')) {
            $query->where('kecamatan', $request->kecamatan);
        }
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_pelapor', 'like', "%{$search}%")
                  ->orWhere('nomor_telepon', 'like', "%{$search}%")
                  ->orWhere('judul', 'like', "%{$search}%")
                  ->orWhere('lokasi', 'like', "%{$search}%")
                  ->orWhere('id', $search);
            });
        }

        // Query dasar sebelum filter status untuk statistik keseluruhan periode
        $baseQuery = clone $query;

        // Statistik dihitung dari total populasi data periode tersebut
        $statistik = [
            'total'          => (clone $baseQuery)->count(),
            'selesai'        => (clone $baseQuery)->where('status', 'selesai')->count(),
            'proses'         => (clone $baseQuery)->whereIn('status', ['diverifikasi', 'ditugaskan', 'dikerjakan'])->count(),
            'baru'           => (clone $baseQuery)->where('status', 'baru')->count(),
            'ditolak'        => (clone $baseQuery)->where('status', 'ditolak')->count(),
            'prioritas_high' => (clone $baseQuery)->where('prioritas', 'high')->count(),
        ];

        // Laporan Rekapitulasi Pengaduan: Harus berstatus 'selesai' semua
        $query->where('status', 'selesai');

        if ($request->boolean('print')) {
            $pengaduans = $query->latest('tanggal_kejadian')->latest('id')->get();
            $filters = $request->all();
            $formatDokumen = in_array($request->get('format_dokumen'), ['manual', 'srikandi']) ? $request->get('format_dokumen') : 'manual';
            $pdfFilename = 'laporan-rekapitulasi-pengaduan-pju-' . ($formatDokumen === 'srikandi' ? 'srikandi-' : '') . date('Ymd-His') . '.pdf';

            return Pdf::loadView('upt.laporan.cetak.pengaduan', compact('pengaduans', 'filters', 'statistik', 'periodeText', 'formatDokumen'))
                ->setPaper('a4', 'landscape')
                ->stream($pdfFilename);
        }

        $pengaduans = $query->latest('tanggal_kejadian')->latest('id')->paginate(15)->withQueryString();
        $kecamatans = Pengaduan::getKecamatans();

        $availableYears = Pengaduan::selectRaw('YEAR(tanggal_kejadian) as year')
            ->whereNotNull('tanggal_kejadian')
            ->distinct()
            ->orderBy('year', 'desc')
            ->pluck('year');
        if ($availableYears->isEmpty()) {
            $availableYears = collect([date('Y')]);
        }

        $monthNames = [
            '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April',
            '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus',
            '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
        ];

        return view('upt.laporan.pengaduan', compact(
            'pengaduans',
            'kecamatans',
            'statistik',
            'mode',
            'periodeText',
            'availableYears',
            'monthNames'
        ));
    }

    public function pekerjaan(Request $request)
    {
        return redirect()->route('upt.laporan.harian');
    }

    public function mingguan(Request $request)
    {
        $startOfWeek = Carbon::now()->startOfWeek(Carbon::MONDAY)->toDateString();
        $endOfWeek = Carbon::now()->endOfWeek(Carbon::SUNDAY)->toDateString();

        $tanggalAwal = $request->get('tanggal_awal', $startOfWeek);
        $tanggalAkhir = $request->get('tanggal_akhir', $endOfWeek);

        if ($tanggalAwal > $tanggalAkhir) {
            $temp = $tanggalAwal;
            $tanggalAwal = $tanggalAkhir;
            $tanggalAkhir = $temp;
        }

        $laporans = LaporanPengerjaan::with([
                'teknisi.user',
                'barangs',
                'pengaduan',
                'suratTugas',
            ])
            ->whereBetween('tanggal_kerja', [$tanggalAwal, $tanggalAkhir])
            ->latest('tanggal_kerja')
            ->latest('id')
            ->get();

        $totalMaterialDipakai = $laporans->sum(function($lap) {
            return $lap->barangs->sum(function($b) {
                return (float) ($b->pivot->jumlah_dipakai ?? 1);
            });
        });

        $periodeLabel = Carbon::parse($tanggalAwal)->translatedFormat('d M Y') . ' s/d ' . Carbon::parse($tanggalAkhir)->translatedFormat('d M Y');

        if ($request->boolean('print')) {
            $formatDokumen = in_array($request->get('format_dokumen'), ['manual', 'srikandi']) ? $request->get('format_dokumen') : 'manual';
            return Pdf::loadView('upt.laporan.cetak.mingguan', compact('laporans', 'tanggalAwal', 'tanggalAkhir', 'periodeLabel', 'totalMaterialDipakai', 'formatDokumen'))
                ->setPaper('a4', 'landscape')
                ->stream('laporan-mingguan-pju-' . $tanggalAwal . '-sd-' . $tanggalAkhir . ($formatDokumen === 'srikandi' ? '-srikandi' : '') . '.pdf');
        }

        return view('upt.laporan.mingguan', compact('laporans', 'tanggalAwal', 'tanggalAkhir', 'periodeLabel', 'totalMaterialDipakai'));
    }

    public function harian(Request $request)
    {
        $tanggal = $request->get('tanggal', Carbon::today()->toDateString());

        // Tandai laporan teknisi telah dicek oleh admin
        if (!$request->boolean('print')) {
            LaporanPengerjaan::markAllAsReadForAdmin();
        }

        $laporans = LaporanPengerjaan::with([
                'teknisi.user',
                'barangs',
                'pengaduan',
                'suratTugas',
            ])
            ->whereDate('tanggal_kerja', $tanggal)
            ->latest()
            ->get();

        if ($request->boolean('print')) {
            $formatDokumen = in_array($request->get('format_dokumen'), ['manual', 'srikandi']) ? $request->get('format_dokumen') : 'manual';
            return Pdf::loadView('upt.laporan.cetak.harian', compact('laporans', 'tanggal', 'formatDokumen'))
                ->setPaper('a4', 'landscape')
                ->stream('laporan-harian-pju-' . $tanggal . ($formatDokumen === 'srikandi' ? '-srikandi' : '') . '.pdf');
        }

        return view('upt.laporan.harian', compact('laporans', 'tanggal'));
    }

    public function markRead(Request $request)
    {
        LaporanPengerjaan::markAllAsReadForAdmin();
        return response()->json(['status' => 'success', 'message' => 'Laporan ditandai sudah dibaca']);
    }

    public function bulanan(Request $request)
    {
        $tahun = $request->get('tahun', date('Y'));
        $periode = $request->get('periode', date('m'));

        $isQuarter = in_array($periode, ['Q1', 'Q2', 'Q3', 'Q4']);
        if ($isQuarter) {
            $quarterMap = [
                'Q1' => [1, 2, 3],
                'Q2' => [4, 5, 6],
                'Q3' => [7, 8, 9],
                'Q4' => [10, 11, 12],
            ];
            $months = $quarterMap[$periode];
        } else {
            $months = [(int)$periode];
        }

        // Pengaduan per status per bulan/triwulan
        $pengaduans = Pengaduan::whereYear('created_at', $tahun)
            ->whereIn(\Illuminate\Support\Facades\DB::raw('MONTH(created_at)'), $months)
            ->get();

        // Laporan pekerjaan per bulan/triwulan
        $laporanPekerjaan = LaporanPengerjaan::with(['teknisi.user', 'suratTugas', 'barangs', 'pengaduan'])
            ->whereYear('tanggal_kerja', $tahun)
            ->whereIn(\Illuminate\Support\Facades\DB::raw('MONTH(tanggal_kerja)'), $months)
            ->latest('tanggal_kerja')
            ->get();

        // Mutasi barang per bulan/triwulan
        $mutasiMasuk  = MutasiBarang::with('barang')->where('jenis', 'masuk')
            ->whereYear('tanggal', $tahun)
            ->whereIn(\Illuminate\Support\Facades\DB::raw('MONTH(tanggal)'), $months)->get();
        $mutasiKeluar = MutasiBarang::with('barang')->where('jenis', 'keluar')
            ->whereYear('tanggal', $tahun)
            ->whereIn(\Illuminate\Support\Facades\DB::raw('MONTH(tanggal)'), $months)->get();

        if ($isQuarter) {
            $namaBulan = 'Triwulan ' . str_replace('Q', '', $periode) . ' ' . $tahun;
        } else {
            $namaBulan = Carbon::createFromDate($tahun, $periode, 1)->translatedFormat('F Y');
        }

        if ($request->boolean('print')) {
            $formatDokumen = in_array($request->get('format_dokumen'), ['manual', 'srikandi']) ? $request->get('format_dokumen') : 'manual';
            return Pdf::loadView('upt.laporan.cetak.bulanan', compact(
                'pengaduans', 'laporanPekerjaan', 'mutasiMasuk', 'mutasiKeluar', 'namaBulan', 'periode', 'tahun', 'formatDokumen'
            ))->setPaper('a4', 'landscape')->stream('laporan-pju-' . str_replace(' ', '-', $namaBulan) . ($formatDokumen === 'srikandi' ? '-srikandi' : '') . '.pdf');
        }

        return view('upt.laporan.bulanan', compact(
            'pengaduans', 'laporanPekerjaan', 'mutasiMasuk', 'mutasiKeluar', 'namaBulan', 'periode', 'tahun'
        ));
    }

    public function notaDinas(Request $request)
    {
        $jenis = $request->get('jenis', 'harian');
        $query = LaporanPengerjaan::with(['teknisi.user', 'barangs', 'pengaduan', 'suratTugas']);

        $formatDokumen = in_array($request->get('format_dokumen'), ['manual', 'srikandi'])
            ? $request->get('format_dokumen')
            : 'manual';
        $tanggalNota = $request->get('tanggal_nota', date('Y-m-d'));
        $nomorNota = $request->get('nomor_nota', '000.1.2.3/' . date('d') . '/UPT-PJU/' . date('Y'));
        $kepada = $request->get('kepada', 'Kepala Dinas Perhubungan Kota Cirebon');
        $sifat = in_array($request->get('sifat'), ['Biasa', 'Penting']) ? $request->get('sifat') : 'Biasa';
        $jabatanPengirim = $request->get('jabatan_pengirim', 'Kepala UPT Penerangan Jalan Umum Dinas Perhubungan Kota Cirebon');
        $namaPengirim = $request->get('nama_pengirim', 'SURYA AGUNG HERMAWAN, ST., MT');
        $pangkatPengirim = $request->get('pangkat_pengirim', 'Pembina IV/a');
        $nipPengirim = $request->get('nip_pengirim', '19770421 201001 1 004');

        if ($jenis === 'harian') {
            $tanggal = $request->get('tanggal', Carbon::today()->toDateString());
            $query->whereDate('tanggal_kerja', $tanggal);
            $periodeLabel = Carbon::parse($tanggal)->translatedFormat('d F Y');
            $defaultHal = 'Laporan Hasil Pemeliharaan dan Perbaikan PJU Tanggal ' . $periodeLabel;
        } elseif ($jenis === 'mingguan') {
            $startOfWeek = Carbon::now()->startOfWeek(Carbon::MONDAY)->toDateString();
            $endOfWeek = Carbon::now()->endOfWeek(Carbon::SUNDAY)->toDateString();
            $tanggalAwal = $request->get('tanggal_awal', $startOfWeek);
            $tanggalAkhir = $request->get('tanggal_akhir', $endOfWeek);
            $query->whereBetween('tanggal_kerja', [$tanggalAwal, $tanggalAkhir]);
            $periodeLabel = Carbon::parse($tanggalAwal)->translatedFormat('d M Y') . ' s/d ' . Carbon::parse($tanggalAkhir)->translatedFormat('d M Y');
            $defaultHal = 'Laporan Mingguan Pemeliharaan PJU Periode ' . $periodeLabel;
        } elseif ($jenis === 'triwulan' || $request->filled('is_triwulan')) {
            $tahun = $request->get('tahun', date('Y'));
            $periode = $request->get('periode', 'Q' . ceil(date('n') / 3));
            $quarterMap = [
                'Q1' => [1, 2, 3],
                'Q2' => [4, 5, 6],
                'Q3' => [7, 8, 9],
                'Q4' => [10, 11, 12],
            ];
            $months = $quarterMap[$periode] ?? [1, 2, 3];
            $query->whereYear('tanggal_kerja', $tahun)
                  ->whereIn(\Illuminate\Support\Facades\DB::raw('MONTH(tanggal_kerja)'), $months);
            $periodeLabel = 'Triwulan ' . str_replace('Q', '', $periode) . ' ' . $tahun;
            $defaultHal = 'Laporan Triwulan Pemeliharaan PJU ' . $periodeLabel;
        } else {
            // bulanan
            $tahun = $request->get('tahun', date('Y'));
            $bulan = $request->get('periode', date('m'));
            $query->whereYear('tanggal_kerja', $tahun)
                  ->whereMonth('tanggal_kerja', $bulan);
            $periodeLabel = Carbon::createFromDate($tahun, (int)$bulan, 1)->translatedFormat('F Y');
            $defaultHal = 'Laporan Bulanan Pemeliharaan PJU Bulan ' . $periodeLabel;
        }

        $hal = $request->get('hal', $defaultHal);
        $laporans = $query->latest('tanggal_kerja')->latest('id')->get();

        $totalKegiatan = $laporans->count();
        $totalSelesai = $totalKegiatan;
        $totalPengaduan = $laporans->whereNotNull('pengaduan_id')->count();
        $totalMaterialDipakai = $laporans->sum(function($lap) {
            return $lap->barangs->sum(function($b) {
                return (float) ($b->pivot->jumlah_dipakai ?? 1);
            });
        });

        $materialGrouped = collect();
        foreach ($laporans as $lap) {
            foreach ($lap->barangs as $b) {
                $key = $b->id;
                if (!$materialGrouped->has($key)) {
                    $materialGrouped->put($key, [
                        'nama_barang' => $b->nama_barang,
                        'jumlah' => 0,
                        'satuan' => $b->satuan ?? 'Item',
                    ]);
                }
                $item = $materialGrouped->get($key);
                $item['jumlah'] += (float) ($b->pivot->jumlah_dipakai ?? 1);
                $materialGrouped->put($key, $item);
            }
        }
        $materialBreakdown = $materialGrouped->values();

        return Pdf::loadView('upt.laporan.cetak.nota_dinas', compact(
            'laporans', 'jenis', 'formatDokumen', 'tanggalNota', 'nomorNota', 'kepada', 'sifat', 'hal',
            'jabatanPengirim', 'namaPengirim', 'pangkatPengirim', 'nipPengirim',
            'periodeLabel', 'totalKegiatan', 'totalSelesai', 'totalPengaduan', 'totalMaterialDipakai', 'materialBreakdown'
        ))->setPaper('a4', 'portrait')->stream('nota-dinas-pju-' . date('Ymd-His') . '.pdf');
    }

    public function barang(Request $request)
    {
        $mode = $request->get('mode');
        if (!in_array($mode, ['harian', 'bulanan', 'triwulan'])) {
            if ($request->filled('tanggal')) {
                $mode = 'harian';
            } elseif ($request->filled('triwulan')) {
                $mode = 'triwulan';
            } else {
                $mode = 'bulanan';
            }
        }

        if ($mode === 'harian') {
            $tanggal = $request->get('tanggal', date('Y-m-d'));
            if ($tanggal === 'today') $tanggal = date('Y-m-d');
            if ($tanggal === 'yesterday') $tanggal = date('Y-m-d', strtotime('-1 day'));
            
            $startDate = $tanggal;
            $endDate = $tanggal;
            $periodeText = 'Harian: ' . Carbon::parse($tanggal)->translatedFormat('l, d F Y');
        } elseif ($mode === 'triwulan') {
            $triwulan = $request->get('triwulan', 'Q' . ceil(date('n') / 3));
            $tahun = $request->get('tahun_triwulan', $request->get('tahun', date('Y')));
            $quarterMap = [
                'Q1' => [1, 2, 3],
                'Q2' => [4, 5, 6],
                'Q3' => [7, 8, 9],
                'Q4' => [10, 11, 12],
            ];
            $months = $quarterMap[$triwulan] ?? [1, 2, 3];
            $startDate = Carbon::createFromDate($tahun, $months[0], 1)->toDateString();
            $endDate = Carbon::createFromDate($tahun, end($months), 1)->endOfMonth()->toDateString();
            $qLabel = [
                'Q1' => 'Triwulan I (Januari - Maret)',
                'Q2' => 'Triwulan II (April - Juni)',
                'Q3' => 'Triwulan III (Juli - September)',
                'Q4' => 'Triwulan IV (Oktober - Desember)',
            ];
            $periodeText = ($qLabel[$triwulan] ?? $triwulan) . ' ' . $tahun;
        } else {
            $mode = 'bulanan';
            $bulan = $request->get('bulan', date('m'));
            $tahun = $request->get('tahun', date('Y'));
            $startDate = Carbon::createFromDate($tahun, (int)$bulan, 1)->toDateString();
            $endDate = Carbon::createFromDate($tahun, (int)$bulan, 1)->endOfMonth()->toDateString();
            $periodeText = 'Bulan: ' . Carbon::createFromDate($tahun, (int)$bulan, 1)->translatedFormat('F Y');
        }

        $query = Barang::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama_barang', 'like', "%{$search}%")
                  ->orWhere('kode_barang', 'like', "%{$search}%")
                  ->orWhere('supplier', 'like', "%{$search}%");
            });
        }

        $filterSearch = $request->search;

        $applyBarangFilter = function($q) use ($filterSearch) {
            if (!empty($filterSearch)) {
                $q->where(function($sub) use ($filterSearch) {
                    $sub->where('nama_barang', 'like', "%{$filterSearch}%")
                        ->orWhere('kode_barang', 'like', "%{$filterSearch}%")
                        ->orWhere('supplier', 'like', "%{$filterSearch}%");
                });
            }
        };

        $totalBarang = (clone $query)->count();

        $totalMasuk = MutasiBarang::whereBetween('tanggal', [$startDate, $endDate])
            ->where('jenis', 'masuk')
            ->whereHas('barang', $applyBarangFilter)
            ->sum('jumlah');

        $totalKeluar = MutasiBarang::whereBetween('tanggal', [$startDate, $endDate])
            ->where('jenis', 'keluar')
            ->whereHas('barang', $applyBarangFilter)
            ->sum('jumlah');

        $totalSisaStok = MutasiBarang::whereDate('tanggal', '<=', $endDate)
            ->whereHas('barang', $applyBarangFilter)
            ->selectRaw("SUM(CASE WHEN jenis='masuk' THEN jumlah ELSE -jumlah END) as net_stok")
            ->value('net_stok') ?? 0;

        $statistik = [
            'total_barang'    => $totalBarang,
            'total_masuk'     => $totalMasuk,
            'total_keluar'    => $totalKeluar,
            'total_sisa_stok' => $totalSisaStok,
        ];

        if ($request->boolean('print')) {
            $barangs = $query->orderBy('nama_barang')->get();
            $this->calculateBarangStok($barangs, $startDate, $endDate);
            $filters = $request->all();
            $formatDokumen = in_array($request->get('format_dokumen'), ['manual', 'srikandi']) ? $request->get('format_dokumen') : 'manual';
            $pdfFilename = 'laporan-rekapitulasi-stok-barang-' . ($formatDokumen === 'srikandi' ? 'srikandi-' : '') . date('Ymd-His') . '.pdf';

            return Pdf::loadView('upt.laporan.cetak.barang', compact('barangs', 'filters', 'statistik', 'periodeText', 'formatDokumen'))
                ->setPaper('a4', 'landscape')
                ->stream($pdfFilename);
        }

        $barangs = $query->orderBy('nama_barang')->paginate(15)->withQueryString();
        $this->calculateBarangStok($barangs, $startDate, $endDate);

        $availableYears = MutasiBarang::selectRaw('YEAR(tanggal) as year')
            ->whereNotNull('tanggal')
            ->distinct()
            ->orderBy('year', 'desc')
            ->pluck('year');
        if ($availableYears->isEmpty()) {
            $availableYears = collect([date('Y')]);
        }

        $monthNames = [
            '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April',
            '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus',
            '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
        ];

        return view('upt.laporan.barang', compact(
            'barangs',
            'statistik',
            'mode',
            'periodeText',
            'availableYears',
            'monthNames'
        ));
    }

    protected function calculateBarangStok($items, $startDate, $endDate)
    {
        $barangIds = $items->pluck('id')->toArray();
        if (empty($barangIds)) {
            return $items;
        }

        $stokAwalMap = MutasiBarang::whereIn('barang_id', $barangIds)
            ->whereDate('tanggal', '<', $startDate)
            ->selectRaw("barang_id, SUM(CASE WHEN jenis='masuk' THEN jumlah ELSE -jumlah END) as total")
            ->groupBy('barang_id')
            ->pluck('total', 'barang_id');

        $masukMap = MutasiBarang::whereIn('barang_id', $barangIds)
            ->whereBetween('tanggal', [$startDate, $endDate])
            ->where('jenis', 'masuk')
            ->selectRaw("barang_id, SUM(jumlah) as total")
            ->groupBy('barang_id')
            ->pluck('total', 'barang_id');

        $keluarMap = MutasiBarang::whereIn('barang_id', $barangIds)
            ->whereBetween('tanggal', [$startDate, $endDate])
            ->where('jenis', 'keluar')
            ->selectRaw("barang_id, SUM(jumlah) as total")
            ->groupBy('barang_id')
            ->pluck('total', 'barang_id');

        foreach ($items as $b) {
            $b->stok_awal = (float) ($stokAwalMap[$b->id] ?? 0);
            $b->mutasi_masuk = (float) ($masukMap[$b->id] ?? 0);
            $b->mutasi_keluar = (float) ($keluarMap[$b->id] ?? 0);
            $b->stok_akhir = $b->stok_awal + $b->mutasi_masuk - $b->mutasi_keluar;
        }

        return $items;
    }

    public function pemakaian(Request $request)
    {
        $query = MutasiBarang::with([
            'barang',
            'laporanPengerjaan.teknisi.user',
            'laporanPengerjaan.suratTugas',
            'laporanPengerjaan.pengaduan',
        ])->where('jenis', 'keluar');

        if ($request->filled('barang_id')) {
            $query->where('barang_id', $request->barang_id);
        }
        if ($request->filled('tanggal_awal') && $request->filled('tanggal_akhir')) {
            $query->whereBetween('tanggal', [$request->tanggal_awal, $request->tanggal_akhir]);
        }

        $pemakaians = $query->latest('tanggal')->get();
        $barangs = Barang::orderBy('nama_barang')->get();

        if ($request->boolean('print')) {
            $formatDokumen = in_array($request->get('format_dokumen'), ['manual', 'srikandi']) ? $request->get('format_dokumen') : 'manual';
            return Pdf::loadView('upt.laporan.cetak.pemakaian', compact('pemakaians', 'formatDokumen'))
                ->setPaper('a4', 'landscape')
                ->stream('laporan-pemakaian-barang' . ($formatDokumen === 'srikandi' ? '-srikandi' : '') . '.pdf');
        }

        return view('upt.laporan.pemakaian', compact('pemakaians', 'barangs'));
    }
}
