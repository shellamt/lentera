<?php

namespace App\Http\Controllers\Upt;

use App\Http\Controllers\Controller;
use App\Models\TitikPju;
use App\Models\Pengaduan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class PemetaanController extends Controller
{
    /**
     * Tampilkan halaman utama GIS Pemetaan Titik PJU Kota Cirebon.
     */
    public function index(Request $request)
    {
        $kecamatans = ['Harjamukti', 'Kejaksan', 'Kesambi', 'Lemahwungkuk', 'Pekalipan'];

        // Ambil daftar kelurahan per kecamatan dari database aktual
        $kelurahansByKec = Cache::remember('gis_kelurahans_by_kec', 3600, function () {
            return TitikPju::select('kecamatan', 'kelurahan')
                ->whereNotNull('kecamatan')
                ->whereNotNull('kelurahan')
                ->where('kelurahan', '!=', '')
                ->distinct()
                ->orderBy('kelurahan')
                ->get()
                ->groupBy('kecamatan')
                ->map(fn($group) => $group->pluck('kelurahan')->unique()->values());
        });

        // Ambil distinct kondisi & atribut aktual dari DB
        $kondisiOptions = Cache::remember('gis_kondisi_options', 3600, function () {
            return TitikPju::whereNotNull('kondisi_lampu')
                ->where('kondisi_lampu', '!=', '')
                ->distinct()
                ->pluck('kondisi_lampu')
                ->sort()
                ->values();
        });

        $jenisLampuOptions = Cache::remember('gis_jenis_lampu_options', 3600, function () {
            return TitikPju::whereNotNull('jenis_lampu')
                ->where('jenis_lampu', '!=', '')
                ->distinct()
                ->pluck('jenis_lampu')
                ->sort()
                ->values();
        });

        $jenisTiangOptions = Cache::remember('gis_jenis_tiang_options', 3600, function () {
            return TitikPju::whereNotNull('jenis_tiang')
                ->where('jenis_tiang', '!=', '')
                ->distinct()
                ->pluck('jenis_tiang')
                ->sort()
                ->values();
        });

        // Default: Tiang PJU Murni Operasional (Non-APP & Ada Foto)
        $totalTitik = Cache::remember('gis_total_titik_pju', 1800, function () {
            return TitikPju::where(function ($sub) {
                    $sub->where('jenis_tiang', '!=', 'APP')->orWhereNull('jenis_tiang');
                })
                ->whereNotNull('foto_lampu')
                ->where('foto_lampu', '!=', '')
                ->whereNotNull('titik_koordinat')
                ->where('titik_koordinat', '!=', '')
                ->count();
        });

        $totalMasterSemua = Cache::remember('gis_total_master_semua', 1800, function () {
            return TitikPju::whereNotNull('titik_koordinat')
                ->where('titik_koordinat', '!=', '')
                ->count();
        });

        // Metrik Pengaduan Aktif per level prioritas (dinamis real-time)
        $activeStatuses = ['baru', 'diverifikasi', 'ditugaskan', 'dikerjakan'];
        $countHigh = Pengaduan::whereIn('status', $activeStatuses)
            ->where('prioritas', 'high')
            ->whereNotNull('titik_pju_id')
            ->count();
        $countMedium = Pengaduan::whereIn('status', $activeStatuses)
            ->where('prioritas', 'medium')
            ->whereNotNull('titik_pju_id')
            ->count();
        $countLow = Pengaduan::whereIn('status', $activeStatuses)
            ->where('prioritas', 'low')
            ->whereNotNull('titik_pju_id')
            ->count();
        $countBaru = Pengaduan::where('status', 'baru')
            ->whereNotNull('titik_pju_id')
            ->count();
        $totalPengaduanAktif = $countHigh + $countMedium + $countLow;
        $totalTitikBermasalah = Pengaduan::whereIn('status', $activeStatuses)
            ->whereNotNull('titik_pju_id')
            ->distinct('titik_pju_id')
            ->count('titik_pju_id');

        $focusId = $request->get('focus', $request->get('pju_id'));

        return view('upt.pemetaan.index', compact(
            'kecamatans',
            'kelurahansByKec',
            'kondisiOptions',
            'jenisLampuOptions',
            'jenisTiangOptions',
            'totalTitik',
            'totalMasterSemua',
            'countHigh',
            'countMedium',
            'countLow',
            'countBaru',
            'totalPengaduanAktif',
            'totalTitikBermasalah',
            'focusId'
        ));
    }

    /**
     * Ambil data titik PJU terkompresi & tervalidasi untuk render Leaflet.js
     * Dioptimalkan dengan Caching cerdas untuk kecepatan instan (<0.05s).
     */
    public function getDataAjax(Request $request)
    {
        $kategoriTiang = $request->get('kategori_tiang', 'pju');
        $statusFoto    = $request->get('status_foto');
        $prioritas     = $request->get('prioritas', $request->get('status_pengaduan')); // 'baru', 'ada', 'normal', 'high', 'medium', 'low'

        if ($kategoriTiang === 'pju' && $statusFoto === null) {
            $statusFoto = 'ada';
        }

        // 1. Ambil data pengaduan aktif secara dinamis (real-time tanpa stale cache)
        $activePengaduans = Pengaduan::whereIn('status', ['baru', 'diverifikasi', 'ditugaskan', 'dikerjakan'])
            ->whereNotNull('titik_pju_id')
            ->get(['id', 'titik_pju_id', 'prioritas', 'status', 'judul']);

        $priorityWeight = ['high' => 3, 'medium' => 2, 'low' => 1];
        $pengaduanByTitik = [];
        $titikIdsByPriority = [
            'high'   => [],
            'medium' => [],
            'low'    => [],
            'baru'   => [],
            'all'    => [],
        ];

        foreach ($activePengaduans as $p) {
            $pjuId = $p->titik_pju_id;
            $pr = strtolower($p->prioritas ?: 'medium');
            $pWeight = $priorityWeight[$pr] ?? 1;

            $titikIdsByPriority['all'][$pjuId] = true;
            if (isset($titikIdsByPriority[$pr])) {
                $titikIdsByPriority[$pr][$pjuId] = true;
            }
            if ($p->status === 'baru' || $p->status === 'menunggu pemeriksaan') {
                $titikIdsByPriority['baru'][$pjuId] = true;
            }

            if (!isset($pengaduanByTitik[$pjuId])) {
                $pengaduanByTitik[$pjuId] = [
                    'id'              => $p->id,
                    'nomor_pengaduan' => '#' . $p->id,
                    'prioritas'       => $pr,
                    'status'          => $p->status,
                    'judul'           => $p->judul,
                ];
            } else {
                $currentPr = $pengaduanByTitik[$pjuId]['prioritas'];
                $cWeight = $priorityWeight[$currentPr] ?? 1;
                if ($pWeight > $cWeight) {
                    $pengaduanByTitik[$pjuId] = [
                        'id'              => $p->id,
                        'nomor_pengaduan' => '#' . $p->id,
                        'prioritas'       => $pr,
                        'status'          => $p->status,
                        'judul'           => $p->judul,
                    ];
                }
            }
        }

        // Periksa apakah ada filter kustom kompleks
        $hasCustomFilters = $request->filled('kecamatan') ||
                            $request->filled('kelurahan') ||
                            $request->filled('kondisi_lampu') ||
                            $request->filled('jenis_lampu') ||
                            $request->filled('jenis_tiang') ||
                            $request->filled('q');

        // MODE CEPAT (DEFAULT): Gunakan cached base coordinates untuk performa super instan
        if (!$hasCustomFilters) {
            $cacheKey = "gis_base_points_{$kategoriTiang}_{$statusFoto}";
            $basePoints = Cache::remember($cacheKey, 1800, function () use ($kategoriTiang, $statusFoto) {
                $q = TitikPju::query()
                    ->whereNotNull('titik_koordinat')
                    ->where('titik_koordinat', '!=', '');

                if ($kategoriTiang === 'pju' || $kategoriTiang === 'non_app') {
                    $q->where(function ($sub) {
                        $sub->where('jenis_tiang', '!=', 'APP')->orWhereNull('jenis_tiang');
                    });
                } elseif ($kategoriTiang === 'khusus_pju') {
                    $q->where('jenis_tiang', 'like', 'PJU%');
                } elseif ($kategoriTiang === 'app') {
                    $q->where('jenis_tiang', 'APP');
                }

                if ($statusFoto && in_array($statusFoto, ['ada', 'tanpa'])) {
                    $q->filter(['status_foto' => $statusFoto]);
                }

                $items = $q->get([
                    'id',
                    'no_survey',
                    'nama_jalan',
                    'kecamatan',
                    'kelurahan',
                    'kondisi_lampu',
                    'jenis_lampu',
                    'jenis_tiang',
                    'titik_koordinat',
                    'foto_lampu',
                ]);

                $pts = [];
                foreach ($items as $item) {
                    $latLng = $item->lat_lng;
                    if (!$latLng) continue;

                    $lat = (float) $latLng['lat'];
                    $lng = (float) $latLng['lng'];
                    if ($lat < -90 || $lat > 90 || $lng < -180 || $lng > 180) continue;

                    $pts[] = [
                        'id'  => $item->id,
                        'no'  => $item->no_survey ?: '-',
                        'jl'  => $item->nama_jalan ?: 'Tanpa Nama Jalan',
                        'kc'  => $item->kecamatan,
                        'kl'  => $item->kelurahan,
                        'kd'  => strtoupper($item->kondisi_lampu ?: 'BAIK'),
                        'jp'  => $item->jenis_lampu ?: '-',
                        'jt'  => $item->jenis_tiang ?: '-',
                        'ft'  => !empty($item->foto_lampu) ? 1 : 0,
                        'lat' => $lat,
                        'lng' => $lng,
                    ];
                }
                return $pts;
            });

            // Pasangkan status pengaduan aktif secara dinamis ke tiap titik
            $features = [];
            foreach ($basePoints as $pt) {
                $pjuId = $pt['id'];

                if (!empty($prioritas)) {
                    if ($prioritas === 'high' && !isset($titikIdsByPriority['high'][$pjuId])) continue;
                    if ($prioritas === 'medium' && !isset($titikIdsByPriority['medium'][$pjuId])) continue;
                    if ($prioritas === 'low' && !isset($titikIdsByPriority['low'][$pjuId])) continue;
                    if ($prioritas === 'baru' && !isset($titikIdsByPriority['baru'][$pjuId])) continue;
                    if (($prioritas === 'ada' || $prioritas === 'has_pengaduan') && !isset($titikIdsByPriority['all'][$pjuId])) continue;
                    if ($prioritas === 'normal' && isset($titikIdsByPriority['all'][$pjuId])) continue;
                }

                $activeP = $pengaduanByTitik[$pjuId] ?? null;
                $pt['pr']  = $activeP ? $activeP['prioritas'] : null;
                $pt['ps']  = $activeP ? $activeP['status'] : null;
                $pt['pno'] = $activeP ? $activeP['nomor_pengaduan'] : null;
                $pt['pj']  = $activeP ? $activeP['judul'] : null;
                $pt['pid'] = $activeP ? $activeP['id'] : null;
                $features[] = $pt;
            }

            return response()->json([
                'status'         => 'success',
                'count'          => count($features),
                'kategori_tiang' => $kategoriTiang,
                'status_foto'    => $statusFoto,
                'prioritas'      => $prioritas,
                'data'           => $features,
            ]);
        }

        // MODE FILTER DINAMIS: Ketika user memfilter kecamatan, kelurahan, atau pencarian spesifik
        $query = TitikPju::query()
            ->whereNotNull('titik_koordinat')
            ->where('titik_koordinat', '!=', '');

        if ($kategoriTiang === 'pju' || $kategoriTiang === 'non_app') {
            $query->where(function ($sub) {
                $sub->where('jenis_tiang', '!=', 'APP')
                    ->orWhereNull('jenis_tiang');
            });
        } elseif ($kategoriTiang === 'khusus_pju') {
            $query->where('jenis_tiang', 'like', 'PJU%');
        } elseif ($kategoriTiang === 'app') {
            $query->where('jenis_tiang', 'APP');
        }

        if (!empty($prioritas)) {
            if ($prioritas === 'high') {
                $query->whereIn('id', array_keys($titikIdsByPriority['high']));
            } elseif ($prioritas === 'medium') {
                $query->whereIn('id', array_keys($titikIdsByPriority['medium']));
            } elseif ($prioritas === 'low') {
                $query->whereIn('id', array_keys($titikIdsByPriority['low']));
            } elseif ($prioritas === 'baru') {
                $query->whereIn('id', array_keys($titikIdsByPriority['baru']));
            } elseif ($prioritas === 'ada' || $prioritas === 'has_pengaduan') {
                $query->whereIn('id', array_keys($titikIdsByPriority['all']));
            } elseif ($prioritas === 'normal') {
                $query->whereNotIn('id', array_keys($titikIdsByPriority['all']));
            }
        }

        $filters = [
            'kecamatan'     => $request->get('kecamatan'),
            'kelurahan'     => $request->get('kelurahan'),
            'kondisi_lampu' => $request->get('kondisi_lampu'),
            'jenis_lampu'   => $request->get('jenis_lampu'),
            'jenis_tiang'   => $request->get('jenis_tiang'),
            'search'        => $request->get('q'),
        ];

        if ($statusFoto && in_array($statusFoto, ['ada', 'tanpa'])) {
            $filters['status_foto'] = $statusFoto;
        }

        $query->filter($filters);

        $items = $query->get([
            'id',
            'no_survey',
            'nama_jalan',
            'kecamatan',
            'kelurahan',
            'kondisi_lampu',
            'jenis_lampu',
            'jenis_tiang',
            'titik_koordinat',
            'foto_lampu',
        ]);

        $features = [];
        foreach ($items as $item) {
            $latLng = $item->lat_lng;
            if (!$latLng) continue;

            $lat = (float) $latLng['lat'];
            $lng = (float) $latLng['lng'];
            if ($lat < -90 || $lat > 90 || $lng < -180 || $lng > 180) continue;

            $activeP = $pengaduanByTitik[$item->id] ?? null;

            $features[] = [
                'id'  => $item->id,
                'no'  => $item->no_survey ?: '-',
                'jl'  => $item->nama_jalan ?: 'Tanpa Nama Jalan',
                'kc'  => $item->kecamatan,
                'kl'  => $item->kelurahan,
                'kd'  => strtoupper($item->kondisi_lampu ?: 'BAIK'),
                'jp'  => $item->jenis_lampu ?: '-',
                'jt'  => $item->jenis_tiang ?: '-',
                'ft'  => !empty($item->foto_lampu) ? 1 : 0,
                'lat' => $lat,
                'lng' => $lng,
                'pr'  => $activeP ? $activeP['prioritas'] : null,
                'ps'  => $activeP ? $activeP['status'] : null,
                'pno' => $activeP ? $activeP['nomor_pengaduan'] : null,
                'pj'  => $activeP ? $activeP['judul'] : null,
                'pid' => $activeP ? $activeP['id'] : null,
            ];
        }

        return response()->json([
            'status'         => 'success',
            'count'          => count($features),
            'kategori_tiang' => $kategoriTiang,
            'status_foto'    => $statusFoto,
            'prioritas'      => $prioritas,
            'data'           => $features,
        ]);
    }

    /**
     * Pencarian cepat titik PJU untuk Autocomplete Search.
     */
    public function searchAjax(Request $request)
    {
        $q = trim($request->get('q', ''));
        if (strlen($q) < 2) {
            return response()->json([]);
        }

        $kategoriTiang = $request->get('kategori_tiang', 'pju');
        $statusFoto    = $request->get('status_foto');
        if ($kategoriTiang === 'pju' && $statusFoto === null) {
            $statusFoto = 'ada';
        }

        $query = TitikPju::filter(['search' => $q])
            ->whereNotNull('titik_koordinat')
            ->where('titik_koordinat', '!=', '');

        if ($kategoriTiang === 'pju' || $kategoriTiang === 'non_app') {
            $query->where(function ($sub) {
                $sub->where('jenis_tiang', '!=', 'APP')
                    ->orWhereNull('jenis_tiang');
            });
        } elseif ($kategoriTiang === 'khusus_pju') {
            $query->where('jenis_tiang', 'like', 'PJU%');
        } elseif ($kategoriTiang === 'app') {
            $query->where('jenis_tiang', 'APP');
        }

        if ($statusFoto && in_array($statusFoto, ['ada', 'tanpa'])) {
            $query->filter(['status_foto' => $statusFoto]);
        }

        $activePengaduans = Pengaduan::whereIn('status', ['baru', 'diverifikasi', 'ditugaskan', 'dikerjakan'])
            ->whereNotNull('titik_pju_id')
            ->select('titik_pju_id', 'status', 'prioritas')
            ->get()
            ->keyBy('titik_pju_id');

        $results = $query->take(12)
            ->get([
                'id',
                'no_survey',
                'nama_jalan',
                'kecamatan',
                'kelurahan',
                'kondisi_lampu',
                'jenis_lampu',
                'jenis_tiang',
                'titik_koordinat',
            ])
            ->map(function ($item) use ($activePengaduans) {
                $latLng = $item->lat_lng;
                $p = $activePengaduans->get($item->id);
                return [
                    'id'               => $item->id,
                    'no_survey'        => $item->no_survey ?: '-',
                    'nama_jalan'       => $item->nama_jalan ?: 'Tanpa Nama Jalan',
                    'lokasi'           => trim(($item->kelurahan ? 'Kel. ' . $item->kelurahan . ', ' : '') . ($item->kecamatan ? 'Kec. ' . $item->kecamatan : '')),
                    'kondisi'          => strtoupper($item->kondisi_lampu ?: 'BAIK'),
                    'jenis_lampu'      => $item->jenis_lampu ?: '-',
                    'jenis_tiang'      => $item->jenis_tiang ?: '-',
                    'status_pengaduan' => $p ? strtolower($p->status) : null,
                    'prioritas'        => $p ? strtolower($p->prioritas) : null,
                    'lat'              => $latLng ? (float) $latLng['lat'] : null,
                    'lng'              => $latLng ? (float) $latLng['lng'] : null,
                ];
            })
            ->filter(fn($item) => !is_null($item['lat']) && !is_null($item['lng']))
            ->values();

        return response()->json($results);
    }

    /**
     * Detail lengkap titik PJU untuk Floating Detail Panel saat marker diklik.
     */
    public function showAjax($id)
    {
        $item = TitikPju::find($id);
        if (!$item) {
            return response()->json(['status' => 'error', 'message' => 'Data Titik PJU tidak ditemukan.'], 404);
        }

        $latLng = $item->lat_lng;

        // Siapkan link thumbnail Google Drive jika format URL file Google Drive
        $thumbnailUrl = null;
        if (!empty($item->foto_lampu)) {
            if (preg_match('/\/d\/([a-zA-Z0-9_-]+)/', $item->foto_lampu, $matches)) {
                $fileId = $matches[1];
                $thumbnailUrl = "https://lh3.googleusercontent.com/d/{$fileId}=s800";
            } elseif (filter_var($item->foto_lampu, FILTER_VALIDATE_URL)) {
                $thumbnailUrl = $item->foto_lampu;
            } else {
                $thumbnailUrl = asset('storage/' . $item->foto_lampu);
            }
        }

        // Cek pengaduan aktif pada titik ini
        $activePengaduan = $item->pengaduanAktifs()->first();
        $pengaduanData = null;
        if ($activePengaduan) {
            $sevInfo = Pengaduan::SEVERITY_LEVELS[$activePengaduan->prioritas] ?? null;
            $pengaduanData = [
                'id'              => $activePengaduan->id,
                'nomor_pengaduan' => '#' . $activePengaduan->id,
                'prioritas'       => strtolower($activePengaduan->prioritas),
                'prioritas_label' => $sevInfo['label'] ?? ucfirst($activePengaduan->prioritas),
                'level'           => $sevInfo['level'] ?? '-',
                'warna'           => $sevInfo['warna'] ?? '#d97706',
                'sla'             => $sevInfo['sla'] ?? '-',
                'status'          => $activePengaduan->status,
                'status_label'    => ucfirst($activePengaduan->status),
                'judul'           => $activePengaduan->judul,
                'uraian'          => $activePengaduan->uraian_gangguan,
                'nama_pelapor'    => $activePengaduan->nama_pelapor,
                'tanggal'         => $activePengaduan->tanggal_kejadian ? $activePengaduan->tanggal_kejadian->format('d/m/Y') : ($activePengaduan->created_at ? $activePengaduan->created_at->format('d/m/Y') : '-'),
                'url'             => route('upt.pengaduan.show', $activePengaduan->id),
            ];
        }

        return response()->json([
            'id'               => $item->id,
            'no_survey'        => $item->no_survey ?: '-',
            'nama_jalan'       => $item->nama_jalan ?: 'Tanpa Nama Ruas Jalan',
            'status_jalan'     => $item->status_jalan ?: 'Jalan Kota',
            'fungsi_jalan'     => $item->fungsi_jalan ?: '-',
            'lebar_jalan'      => $item->lebar_jalan ?: '-',
            'kelurahan'        => $item->kelurahan ?: '-',
            'kecamatan'        => $item->kecamatan ?: '-',
            'titik_koordinat'  => $item->titik_koordinat ?: '-',
            'lat'              => $latLng ? (float) $latLng['lat'] : null,
            'lng'              => $latLng ? (float) $latLng['lng'] : null,
            'lat_formatted'    => $latLng ? number_format($latLng['lat'], 6) : '-',
            'lng_formatted'    => $latLng ? number_format($latLng['lng'], 6) : '-',
            'jenis_tiang'      => $item->jenis_tiang ?: '-',
            'jenis_lampu'      => $item->jenis_lampu ?: '-',
            'jumlah_lampu'     => $item->jumlah_lampu ?: 1,
            'daya_lampu'       => $item->daya_lampu ?: ($item->kwh_total ? $item->kwh_total . ' W' : '-'),
            'kondisi_lampu'    => strtoupper($item->kondisi_lampu ?: 'BAIK'),
            'no_idpel'         => $item->no_idpel ?: '-',
            'kwh_total'        => $item->kwh_total ? number_format($item->kwh_total, 2) : '-',
            'tim_survey'       => $item->tim_survey ?: '-',
            'tanggal'          => $item->tanggal ?: '-',
            'foto_lampu'       => $item->foto_lampu,
            'foto_thumbnail'   => $thumbnailUrl,
            'detail_url'           => route('upt.titik-pju.show', $item->id),
            'edit_url'             => route('upt.titik-pju.edit', $item->id),
            'gmaps_url'            => $item->gmaps_url,
            'create_pengaduan_url' => route('upt.pengaduan.index', ['create' => 1, 'titik_pju_id' => $item->id]),
            'active_pengaduan'     => $pengaduanData,
        ]);
    }
}
