<?php

namespace App\Http\Controllers\Teknisi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SuratTugas;
use App\Models\LaporanPengerjaan;
use App\Models\Teknisi;
use App\Models\Barang;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class LaporanPekerjaanController extends Controller
{
    private function getTeknisi()
    {
        return Teknisi::where('user_id', Auth::id())->firstOrFail();
    }

    private function getTeknisiIds()
    {
        return Teknisi::where('user_id', Auth::id())->pluck('id')->toArray();
    }

    public function index(Request $request)
    {
        $teknisiIds = $this->getTeknisiIds();

        // Mode filter: harian, mingguan, bulanan, triwulan, all
        $mode = $request->get('mode', 'harian');

        $query = LaporanPengerjaan::whereIn('teknisi_id', $teknisiIds)
            ->with(['pengaduan', 'suratTugas', 'barangs']);

        // Nilai default filter
        $todayStr = Carbon::today()->toDateString();
        $tanggal = $request->get('tanggal', $todayStr);

        $startOfWeek = Carbon::now()->startOfWeek(Carbon::MONDAY)->toDateString();
        $endOfWeek = Carbon::now()->endOfWeek(Carbon::SUNDAY)->toDateString();
        $tanggalAwal = $request->get('tanggal_awal', $startOfWeek);
        $tanggalAkhir = $request->get('tanggal_akhir', $endOfWeek);

        $bulan = (int) $request->get('bulan', Carbon::now()->month);
        $tahun = (int) $request->get('tahun', Carbon::now()->year);

        $curQ = 'Q' . ceil(Carbon::now()->month / 3);
        $triwulan = $request->get('triwulan', $curQ);
        $tahunTriwulan = (int) $request->get('tahun_triwulan', Carbon::now()->year);

        if ($mode === 'harian') {
            $query->whereDate('tanggal_kerja', $tanggal);
            $periodeText = 'Per Hari: ' . Carbon::parse($tanggal)->translatedFormat('l, d F Y');
        } elseif ($mode === 'mingguan') {
            if ($tanggalAwal > $tanggalAkhir) {
                $temp = $tanggalAwal;
                $tanggalAwal = $tanggalAkhir;
                $tanggalAkhir = $temp;
            }
            $query->whereBetween('tanggal_kerja', [$tanggalAwal, $tanggalAkhir]);
            $periodeText = 'Per Minggu: ' . Carbon::parse($tanggalAwal)->translatedFormat('d M Y') . ' s/d ' . Carbon::parse($tanggalAkhir)->translatedFormat('d M Y');
        } elseif ($mode === 'bulanan') {
            $query->whereMonth('tanggal_kerja', $bulan)
                  ->whereYear('tanggal_kerja', $tahun);
            $periodeText = 'Per Bulan: ' . Carbon::createFromDate($tahun, $bulan, 1)->translatedFormat('F Y');
        } elseif ($mode === 'triwulan') {
            $quarterMap = [
                'Q1' => [1, 2, 3],
                'Q2' => [4, 5, 6],
                'Q3' => [7, 8, 9],
                'Q4' => [10, 11, 12],
            ];
            $months = $quarterMap[$triwulan] ?? [1, 2, 3];
            $query->whereYear('tanggal_kerja', $tahunTriwulan)
                  ->whereIn(DB::raw('MONTH(tanggal_kerja)'), $months);

            $quarterLabels = [
                'Q1' => 'Triwulan I (Januari - Maret)',
                'Q2' => 'Triwulan II (April - Juni)',
                'Q3' => 'Triwulan III (Juli - September)',
                'Q4' => 'Triwulan IV (Oktober - Desember)',
            ];
            $periodeText = ($quarterLabels[$triwulan] ?? $triwulan) . ' ' . $tahunTriwulan;
        } else {
            $periodeText = 'Semua Riwayat Laporan';
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->whereHas('pengaduan', function ($sub) use ($search) {
                    $sub->where('judul', 'like', "%{$search}%")
                        ->orWhere('lokasi', 'like', "%{$search}%")
                        ->orWhere('nama_pelapor', 'like', "%{$search}%");
                })->orWhereHas('suratTugas', function ($sub) use ($search) {
                    $sub->where('nomor_surat', 'like', "%{$search}%");
                })->orWhere('uraian_perbaikan', 'like', "%{$search}%");
            });
        }

        // Statistik ringkas periode aktif
        $baseQuery = clone $query;
        $totalLaporan = $baseQuery->count();
        $totalAdaTtd = (clone $baseQuery)->whereNotNull('ttd_warga')->count();

        $laporans = $query->latest('tanggal_kerja')->latest('id')->paginate(15)->withQueryString();

        $monthNames = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];

        $availableYears = LaporanPengerjaan::whereIn('teknisi_id', $teknisiIds)
            ->selectRaw('YEAR(tanggal_kerja) as year')
            ->distinct()
            ->orderByDesc('year')
            ->pluck('year')
            ->filter()
            ->values()
            ->toArray();

        if (empty($availableYears)) {
            $availableYears = [Carbon::now()->year, Carbon::now()->year - 1];
        }

        return view('teknisi.laporan.index', compact(
            'laporans', 'mode', 'tanggal', 'tanggalAwal', 'tanggalAkhir',
            'bulan', 'tahun', 'triwulan', 'tahunTriwulan', 'periodeText',
            'monthNames', 'availableYears', 'totalLaporan', 'totalAdaTtd'
        ));
    }

    public function create(Request $request)
    {
        $teknisiIds = $this->getTeknisiIds();
        $tugasList = SuratTugas::whereHas('teknisis', function ($q) use ($teknisiIds) {
                $q->whereIn('teknisis.id', $teknisiIds);
            })
            ->whereHas('pengaduans', function ($q) {
                $q->where('pengaduans.status', '!=', 'selesai');
            })
            ->with(['pengaduans' => function ($q) {
                $q->where('pengaduans.status', '!=', 'selesai');
            }])
            ->latest()
            ->get();

        $barangs = Barang::orderBy('nama_barang')->get();

        $selectedTugas = null;
        if ($request->filled('surat_tugas_id')) {
            $selectedTugas = $tugasList->find($request->surat_tugas_id);
        }

        return view('teknisi.laporan.create', compact('tugasList', 'barangs', 'selectedTugas'));
    }

    public function store(Request $request)
    {
        $teknisi = $this->getTeknisi();

        $validated = $request->validate([
            'surat_tugas_id'         => 'required|exists:surat_tugas,id',
            'pengaduan_id'           => 'required|exists:pengaduans,id',
            'tanggal_kerja'          => 'required|date',
            'jam_mulai'              => 'nullable|string|max:10',
            'jam_selesai'            => 'nullable|string|max:10',
            'uraian_perbaikan'       => 'required|string',
            'foto_bukti'             => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
            'nama_warga_penandatangan' => 'required|string|max:100',
            'ttd_warga'              => 'nullable|string',
            'barang_id'              => 'nullable|array',
            'barang_id.*'            => 'exists:barangs,id',
            'jumlah_barang'          => 'nullable|array',
        ]);

        $tugasValid = SuratTugas::whereHas('teknisis', function ($q) use ($teknisi) {
            $q->where('teknisis.id', $teknisi->id);
        })->where('id', $validated['surat_tugas_id'])->exists();

        if (!$tugasValid) {
            return back()->with('error', 'Akses ditolak. Surat tugas ini tidak ditugaskan kepada Anda.');
        }

        DB::beginTransaction();
        try {
            $pathFotoBukti = null;
            if ($request->hasFile('foto_bukti')) {
                $pathFotoBukti = $request->file('foto_bukti')->store('laporan/foto', 'public');
            }

            // Hitung timestamp waktu mulai dan selesai
            $waktuMulai = null;
            $waktuSelesai = null;
            if (!empty($validated['jam_mulai'])) {
                $waktuMulai = Carbon::parse($validated['tanggal_kerja'] . ' ' . $validated['jam_mulai']);
            }
            if (!empty($validated['jam_selesai'])) {
                $waktuSelesai = Carbon::parse($validated['tanggal_kerja'] . ' ' . $validated['jam_selesai']);
            }

            $laporan = LaporanPengerjaan::create([
                'surat_tugas_id'           => $validated['surat_tugas_id'],
                'pengaduan_id'             => $validated['pengaduan_id'],
                'teknisi_id'               => $teknisi->id,
                'tanggal_kerja'            => $validated['tanggal_kerja'],
                'waktu_mulai'              => $waktuMulai,
                'waktu_selesai'            => $waktuSelesai,
                'uraian_perbaikan'         => $validated['uraian_perbaikan'],
                'foto_bukti'               => $pathFotoBukti,
                'ttd_warga'                => $validated['ttd_warga'] ?? null,
                'nama_warga_penandatangan' => $validated['nama_warga_penandatangan'] ?? null,
            ]);

            // Proses pemakaian barang material
            if (!empty($validated['barang_id'])) {
                $syncData = [];
                foreach ($validated['barang_id'] as $index => $barangId) {
                    if (empty($barangId)) {
                        continue;
                    }
                    $jumlah = floatval($validated['jumlah_barang'][$index] ?? 1);
                    if ($jumlah > 0) {
                        $syncData[$barangId] = ['jumlah_dipakai' => $jumlah];

                        // Catat mutasi barang keluar (otomatis mengurangi stok barang)
                        \App\Models\MutasiBarang::create([
                            'barang_id'    => $barangId,
                            'jenis'        => 'keluar',
                            'jumlah'       => $jumlah,
                            'tanggal'      => $validated['tanggal_kerja'] ?? Carbon::now()->toDateString(),
                            'sumber'       => 'laporan_pengerjaan',
                            'referensi_id' => $laporan->id,
                            'keterangan'   => 'Pemakaian laporan pengerjaan #' . $laporan->id,
                        ]);
                    }
                }
                $laporan->barangs()->sync($syncData);
            }

            // Update status pengaduan menjadi selesai
            \App\Models\Pengaduan::where('id', $validated['pengaduan_id'])->update([
                'status' => 'selesai'
            ]);

            DB::commit();
            return redirect()->route('teknisi.laporan.index')
                ->with('success', 'Laporan pengerjaan berhasil disimpan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Gagal menyimpan laporan: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        $teknisi = $this->getTeknisi();

        $laporan = LaporanPengerjaan::where('teknisi_id', $teknisi->id)
            ->with(['pengaduan', 'suratTugas', 'barangs'])
            ->findOrFail($id);

        return view('teknisi.laporan.show', compact('laporan'));
    }
}
