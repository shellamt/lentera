<?php

namespace App\Http\Controllers\Upt;

use App\Http\Controllers\Controller;
use App\Models\Pengaduan;
use App\Models\TitikPju;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class TitikPjuController extends Controller
{
    public function index(Request $request)
    {
        $hasTable = Schema::hasTable('titik_pjus');

        $totalTitikPju = 0;
        $totalBaik = 0;
        $totalRusak = 0;
        $totalPjuMurni = 0;
        $totalTanpaFoto = 0;
        $totalApp = 0;
        $totalMasterSemua = 0;
        $kecamatanList = [];
        $kelurahanList = [];
        $jenisLampuList = [];
        $jenisTiangList = [];
        $titikPjuList = new LengthAwarePaginator([], 0, 20);

        // Deteksi parameter request
        $reqTab = $request->input('tab');
        $reqKategori = $request->input('kategori_tiang');
        $reqStatusFoto = $request->input('status_foto');

        // Tentukan Active Tab secara konsisten
        if ($reqKategori === 'app') {
            $activeTab = 'app';
        } elseif ($reqStatusFoto === 'tanpa' && $reqKategori !== 'app') {
            $activeTab = 'tanpa_foto';
        } elseif ($reqKategori === 'all' && $reqStatusFoto === 'all') {
            $activeTab = 'master';
        } elseif ($request->filled('kategori_tiang') && $reqKategori === 'pju' && $reqStatusFoto === 'ada') {
            $activeTab = 'semua';
        } elseif ($reqTab === 'master') {
            $activeTab = 'master';
        } elseif ($reqTab === 'app') {
            $activeTab = 'app';
        } elseif ($reqTab === 'tanpa_foto') {
            $activeTab = 'tanpa_foto';
        } else {
            $activeTab = 'semua'; // Default tab: PJU Murni (Bukan APP & Ada Foto)
        }

        if ($hasTable) {
            $baseNonApp = function ($q) {
                $q->where(function ($sub) {
                    $sub->where('jenis_tiang', '!=', 'APP')->orWhereNull('jenis_tiang');
                });
            };
            $hasFoto = function ($q) {
                $q->whereNotNull('foto_lampu')->where('foto_lampu', '!=', '');
            };
            $noFoto = function ($q) {
                $q->where(function ($sub) {
                    $sub->whereNull('foto_lampu')->orWhere('foto_lampu', '');
                });
            };

            // 1. PJU Murni (Non-APP & Ada Foto) -> Menjadi metrik utama "Titik PJU Aktif"
            $pjuMurniQuery = TitikPju::where($baseNonApp)->where($hasFoto);
            $totalPjuMurni = (clone $pjuMurniQuery)->count();

            // Total metrik atas mengacu pada PJU Murni operasional (bukan 11rb data mentah)
            $totalTitikPju = $totalPjuMurni;
            $totalBaik = (clone $pjuMurniQuery)->where('kondisi_lampu', 'BAIK')->count();
            $totalRusak = (clone $pjuMurniQuery)->where('kondisi_lampu', 'RUSAK')->count();

            // 2. Tiang PJU Tanpa Foto (Non-APP & Tanpa Foto)
            $totalTanpaFoto = TitikPju::where($baseNonApp)->where($noFoto)->count();

            // 3. Khusus Tiang / Box APP
            $totalApp = TitikPju::where('jenis_tiang', 'APP')->count();

            // 4. Semua Master Database (termasuk APP & Tanpa Foto)
            $totalMasterSemua = TitikPju::count();

            // Kompatibilitas variabel lama
            $totalTiangPju = $totalPjuMurni;
            $totalAdaFoto = $totalPjuMurni;
            $totalAppTanpaFoto = TitikPju::where('jenis_tiang', 'APP')->where($noFoto)->count();

            $kecamatanList = TitikPju::whereNotNull('kecamatan')
                ->where('kecamatan', '!=', '')
                ->distinct()
                ->orderBy('kecamatan')
                ->pluck('kecamatan');

            $kelQuery = TitikPju::whereNotNull('kelurahan')->where('kelurahan', '!=', '');
            if ($request->filled('kecamatan')) {
                $kelQuery->where('kecamatan', $request->kecamatan);
            }
            $kelurahanList = $kelQuery->distinct()->orderBy('kelurahan')->pluck('kelurahan');

            $jenisLampuList = TitikPju::whereNotNull('jenis_lampu')
                ->where('jenis_lampu', '!=', '')
                ->distinct()
                ->orderBy('jenis_lampu')
                ->pluck('jenis_lampu');

            $jenisTiangList = TitikPju::whereNotNull('jenis_tiang')
                ->where('jenis_tiang', '!=', '')
                ->distinct()
                ->orderBy('jenis_tiang')
                ->pluck('jenis_tiang');

            $kecamatanOptions = [
                'Harjamukti' => ['Argasunya', 'Kalijaga', 'Kecapi', 'Larangan', 'Harjamukti'],
                'Kejaksan' => ['Kebonbaru', 'Kejaksan', 'Kesenden', 'Sukapura'],
                'Kesambi' => ['Drajat', 'Karyamulya', 'Kesambi', 'Pekiringan', 'Sunyaragi'],
                'Lemahwungkuk' => ['Kasepuhan', 'Lemahwungkuk', 'Panjunan', 'Pegambiran'],
                'Pekalipan' => ['Jagasatru', 'Pekalangan', 'Pekalipan', 'Pulasaren'],
            ];

            $perPage = (int) $request->input('per_page', 20);
            if (!in_array($perPage, [10, 20, 50, 100])) {
                $perPage = 20;
            }

            $sort = $request->input('sort', 'latest');

            // Tangani filter input
            $filterInput = $request->only([
                'search', 'kecamatan', 'kelurahan', 'jenis_lampu', 'jenis_tiang', 'kondisi_lampu', 'has_pengaduan'
            ]);

            // Terapkan aturan tab ke filter query
            if ($activeTab === 'semua') {
                // Tab Default: Murni PJU (Bukan APP dan Sudah Ada Fotonya)
                $filterInput['kategori_tiang'] = 'pju';
                $filterInput['status_foto'] = 'ada';
            } elseif ($activeTab === 'tanpa_foto') {
                // Tab Tanpa Foto: Hanya tiang PJU tanpa foto
                $filterInput['kategori_tiang'] = 'pju';
                $filterInput['status_foto'] = 'tanpa';
            } elseif ($activeTab === 'app') {
                // Tab Khusus APP: Hanya tiang/panel APP
                $filterInput['kategori_tiang'] = 'app';
                if ($reqStatusFoto && in_array($reqStatusFoto, ['ada', 'tanpa'])) {
                    $filterInput['status_foto'] = $reqStatusFoto;
                }
            } elseif ($activeTab === 'master') {
                // Tab Semua Master: Mengakses seluruh database mentah
                if ($reqKategori && in_array($reqKategori, ['pju', 'app'])) {
                    $filterInput['kategori_tiang'] = $reqKategori;
                }
                if ($reqStatusFoto && in_array($reqStatusFoto, ['ada', 'tanpa'])) {
                    $filterInput['status_foto'] = $reqStatusFoto;
                }
            }

            $query = TitikPju::filter($filterInput)->withCount('pengaduans');

            if ($sort === 'jalan_asc') {
                $query->orderBy('nama_jalan', 'asc');
            } elseif ($sort === 'survey_asc') {
                $query->orderBy('no_survey', 'asc');
            } elseif ($sort === 'pengaduan_desc') {
                $query->orderByDesc('pengaduans_count');
            } else {
                $query->orderByDesc('id');
            }

            $titikPjuList = $query->paginate($perPage)->withQueryString();
        }

        return view('upt.titik_pju.index', compact(
            'hasTable',
            'activeTab',
            'totalTitikPju',
            'totalBaik',
            'totalRusak',
            'totalPjuMurni',
            'totalTanpaFoto',
            'totalApp',
            'totalMasterSemua',
            'totalTiangPju',
            'totalAdaFoto',
            'totalAppTanpaFoto',
            'kecamatanList',
            'kelurahanList',
            'kecamatanOptions',
            'jenisLampuList',
            'jenisTiangList',
            'filterInput',
            'titikPjuList'
        ));
    }

    public function create()
    {
        $kecamatanOptions = [
            'Harjamukti' => ['Argasunya', 'Kalijaga', 'Kecapi', 'Larangan', 'Harjamukti'],
            'Kejaksan' => ['Kebonbaru', 'Kejaksan', 'Kesenden', 'Sukapura'],
            'Kesambi' => ['Drajat', 'Karyamulya', 'Kesambi', 'Pekiringan', 'Sunyaragi'],
            'Lemahwungkuk' => ['Kasepuhan', 'Lemahwungkuk', 'Panjunan', 'Pegambiran'],
            'Pekalipan' => ['Jagasatru', 'Pekalangan', 'Pekalipan', 'Pulasaren'],
        ];

        $jenisTiangOptions = ['BESI PLN', 'BETON PLN', 'PJU BULAT', 'PJU OKTAGONAL', 'TW BESI', 'TW BAMBU', 'POHON', 'APP', 'LAINNYA'];
        $jenisLampuOptions = ['LED', 'HPL', 'SL', 'SON-T', 'MERCURY', 'LAINNYA'];
        $fungsiJalanOptions = ['Arteri Primer', 'Arteri Sekunder', 'Kolektor Primer', 'Kolektor Sekunder', 'Lokal Primer', 'Lokal Sekunder', 'Lingkungan', 'Lainnya'];
        $statusJalanOptions = ['Jalan Nasional', 'Jalan Provinsi', 'Jalan Kota', 'Jalan Non-SK'];

        // Rekomendasi No Survey berikutnya
        $nextNoSurvey = (TitikPju::max('id') ?? 0) + 1;

        return view('upt.titik_pju.create', compact(
            'kecamatanOptions',
            'jenisTiangOptions',
            'jenisLampuOptions',
            'fungsiJalanOptions',
            'statusJalanOptions',
            'nextNoSurvey'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_jalan'      => 'required|string|max:255',
            'no_survey'       => 'nullable|string|max:50',
            'tim_survey'      => 'nullable|string|max:100',
            'tanggal'         => 'nullable|string|max:50',
            'titik_koordinat' => 'nullable|string|max:100',
            'fungsi_jalan'    => 'nullable|string|max:100',
            'status_jalan'    => 'nullable|string|max:100',
            'kecamatan'       => 'nullable|string|max:100',
            'kelurahan'       => 'nullable|string|max:100',
            'lebar_jalan'     => 'nullable|string|max:50',
            'jenis_tiang'     => 'nullable|string|max:100',
            'jumlah_lampu'    => 'nullable|integer|min:1',
            'jenis_lampu'     => 'nullable|string|max:100',
            'daya_lampu'      => 'nullable|string|max:50',
            'kondisi_lampu'   => 'nullable|string|in:BAIK,RUSAK',
            'no_idpel'        => 'nullable|string|max:50',
            'kwh_total'       => 'nullable|numeric',
            'foto_lampu_link' => 'nullable|url|max:500',
            'foto_lampu_file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        $fotoLampu = null;
        if ($request->hasFile('foto_lampu_file')) {
            $path = $request->file('foto_lampu_file')->store('titik_pju', 'public');
            $fotoLampu = asset('storage/' . $path);
        } elseif ($request->filled('foto_lampu_link')) {
            $fotoLampu = $request->foto_lampu_link;
        }

        $titikPju = TitikPju::create([
            'no_survey'       => $validated['no_survey'] ?? null,
            'tim_survey'      => $validated['tim_survey'] ?? null,
            'tanggal'         => $validated['tanggal'] ?? now()->format('d/m/Y H:i'),
            'titik_koordinat' => $validated['titik_koordinat'] ?? null,
            'nama_jalan'      => $validated['nama_jalan'],
            'fungsi_jalan'    => $validated['fungsi_jalan'] ?? null,
            'status_jalan'    => $validated['status_jalan'] ?? null,
            'kecamatan'       => $validated['kecamatan'] ?? null,
            'kelurahan'       => $validated['kelurahan'] ?? null,
            'lebar_jalan'     => $validated['lebar_jalan'] ?? null,
            'jenis_tiang'     => $validated['jenis_tiang'] ?? null,
            'jumlah_lampu'    => $validated['jumlah_lampu'] ?? 1,
            'jenis_lampu'     => $validated['jenis_lampu'] ?? null,
            'daya_lampu'      => $validated['daya_lampu'] ?? ($request->filled('kwh_total') ? $request->kwh_total . ' W' : null),
            'kondisi_lampu'   => $validated['kondisi_lampu'] ?? 'BAIK',
            'no_idpel'        => $validated['no_idpel'] ?? null,
            'kwh_total'       => $validated['kwh_total'] ?? null,
            'foto_lampu'      => $fotoLampu,
        ]);

        return redirect()->route('upt.titik-pju.show', $titikPju->id)
            ->with('success', "Data Titik PJU di ruas '{$titikPju->nama_jalan}' berhasil ditambahkan.");
    }

    public function show($id)
    {
        $item = TitikPju::with(['pengaduans' => function($q) {
            $q->orderByDesc('id');
        }])->findOrFail($id);

        return view('upt.titik_pju.show', compact('item'));
    }

    public function ajaxSearch(Request $request)
    {
        $q = trim($request->get('q', ''));
        $kecamatan = $request->get('kecamatan');
        $kelurahan = $request->get('kelurahan');

        $query = TitikPju::filter([
            'search' => $q,
            'kecamatan' => $kecamatan,
            'kelurahan' => $kelurahan,
        ]);

        $results = $query->orderBy('nama_jalan')->take(10)->get([
            'id', 'no_survey', 'nama_jalan', 'kecamatan', 'kelurahan', 'jenis_lampu', 'daya_lampu', 'kondisi_lampu', 'titik_koordinat'
        ])->map(function ($item) {
            return [
                'id' => $item->id,
                'no_survey' => $item->no_survey ?: '-',
                'nama_jalan' => $item->nama_jalan,
                'kecamatan' => $item->kecamatan,
                'kelurahan' => $item->kelurahan,
                'jenis_lampu' => $item->jenis_lampu,
                'daya_lampu' => $item->daya_lampu,
                'kondisi_lampu' => $item->kondisi_lampu,
                'titik_koordinat' => $item->titik_koordinat,
                'wilayah' => ($item->kelurahan ? $item->kelurahan . ', ' : '') . ($item->kecamatan ?? ''),
                'lampu' => ($item->jenis_lampu ?? '') . ($item->daya_lampu ? ' (' . $item->daya_lampu . ')' : ''),
                'kondisi' => strtoupper($item->kondisi_lampu ?? 'BAIK'),
                'url' => route('upt.titik-pju.show', $item->id),
            ];
        });

        return response()->json($results);
    }

    public function edit($id)
    {
        $item = TitikPju::findOrFail($id);

        $kecamatanOptions = [
            'Harjamukti' => ['Argasunya', 'Kalijaga', 'Kecapi', 'Larangan', 'Harjamukti'],
            'Kejaksan' => ['Kebonbaru', 'Kejaksan', 'Kesenden', 'Sukapura'],
            'Kesambi' => ['Drajat', 'Karyamulya', 'Kesambi', 'Pekiringan', 'Sunyaragi'],
            'Lemahwungkuk' => ['Kasepuhan', 'Lemahwungkuk', 'Panjunan', 'Pegambiran'],
            'Pekalipan' => ['Jagasatru', 'Pekalangan', 'Pekalipan', 'Pulasaren'],
        ];

        $jenisTiangOptions = ['BESI PLN', 'BETON PLN', 'PJU BULAT', 'PJU OKTAGONAL', 'TW BESI', 'TW BAMBU', 'POHON', 'APP', 'LAINNYA'];
        $jenisLampuOptions = ['LED', 'HPL', 'SL', 'SON-T', 'MERCURY', 'LAINNYA'];
        $fungsiJalanOptions = ['Arteri Primer', 'Arteri Sekunder', 'Kolektor Primer', 'Kolektor Sekunder', 'Lokal Primer', 'Lokal Sekunder', 'Lingkungan','Jalan Nasional', 'Lainnya'];
        $statusJalanOptions = [ 'Jalan Nasional', 'Jalan Provinsi', 'Jalan Kota', 'Jalan Non-SK'];

        return view('upt.titik_pju.edit', compact(
            'item',
            'kecamatanOptions',
            'jenisTiangOptions',
            'jenisLampuOptions',
            'fungsiJalanOptions',
            'statusJalanOptions'
        ));
    }

    public function update(Request $request, $id)
    {
        $titikPju = TitikPju::findOrFail($id);

        $validated = $request->validate([
            'nama_jalan'      => 'required|string|max:255',
            'no_survey'       => 'nullable|string|max:50',
            'tim_survey'      => 'nullable|string|max:100',
            'tanggal'         => 'nullable|string|max:50',
            'titik_koordinat' => 'nullable|string|max:100',
            'fungsi_jalan'    => 'nullable|string|max:100',
            'status_jalan'    => 'nullable|string|max:100',
            'kecamatan'       => 'nullable|string|max:100',
            'kelurahan'       => 'nullable|string|max:100',
            'lebar_jalan'     => 'nullable|string|max:50',
            'jenis_tiang'     => 'nullable|string|max:100',
            'jumlah_lampu'    => 'nullable|integer|min:1',
            'jenis_lampu'     => 'nullable|string|max:100',
            'daya_lampu'      => 'nullable|string|max:50',
            'kondisi_lampu'   => 'nullable|string|in:BAIK,RUSAK',
            'no_idpel'        => 'nullable|string|max:50',
            'kwh_total'       => 'nullable|numeric',
            'foto_lampu_link' => 'nullable|url|max:500',
            'foto_lampu_file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        $fotoLampu = $titikPju->foto_lampu;
        if ($request->hasFile('foto_lampu_file')) {
            $path = $request->file('foto_lampu_file')->store('titik_pju', 'public');
            $fotoLampu = asset('storage/' . $path);
        } elseif ($request->filled('foto_lampu_link')) {
            $fotoLampu = $request->foto_lampu_link;
        }

        $titikPju->update([
            'no_survey'       => $validated['no_survey'] ?? $titikPju->no_survey,
            'tim_survey'      => $validated['tim_survey'] ?? $titikPju->tim_survey,
            'tanggal'         => $validated['tanggal'] ?? $titikPju->tanggal,
            'titik_koordinat' => $validated['titik_koordinat'] ?? $titikPju->titik_koordinat,
            'nama_jalan'      => $validated['nama_jalan'],
            'fungsi_jalan'    => $validated['fungsi_jalan'] ?? $titikPju->fungsi_jalan,
            'status_jalan'    => $validated['status_jalan'] ?? $titikPju->status_jalan,
            'kecamatan'       => $validated['kecamatan'] ?? $titikPju->kecamatan,
            'kelurahan'       => $validated['kelurahan'] ?? $titikPju->kelurahan,
            'lebar_jalan'     => $validated['lebar_jalan'] ?? $titikPju->lebar_jalan,
            'jenis_tiang'     => $validated['jenis_tiang'] ?? $titikPju->jenis_tiang,
            'jumlah_lampu'    => $validated['jumlah_lampu'] ?? $titikPju->jumlah_lampu,
            'jenis_lampu'     => $validated['jenis_lampu'] ?? $titikPju->jenis_lampu,
            'daya_lampu'      => $validated['daya_lampu'] ?? $titikPju->daya_lampu,
            'kondisi_lampu'   => $validated['kondisi_lampu'] ?? $titikPju->kondisi_lampu,
            'no_idpel'        => $validated['no_idpel'] ?? $titikPju->no_idpel,
            'kwh_total'       => $validated['kwh_total'] ?? $titikPju->kwh_total,
            'foto_lampu'      => $fotoLampu,
        ]);

        return redirect()->route('upt.titik-pju.show', $titikPju->id)
            ->with('success', "Data Titik PJU #{$titikPju->id} berhasil diperbarui.");
    }

    public function destroy($id)
    {
        $titikPju = TitikPju::findOrFail($id);
        $nama = $titikPju->nama_jalan;
        $titikPju->delete();

        return redirect()->route('upt.titik-pju.index')
            ->with('success', "Data Titik PJU di ruas '{$nama}' berhasil dihapus.");
    }
}
