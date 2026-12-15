<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengaduan;
use App\Models\User;

class PublicController extends Controller
{
    public function index(Request $request)
    {
        $totalPengaduan    = Pengaduan::count();
        $pengaduanDiproses = Pengaduan::whereIn('status', ['diverifikasi', 'ditugaskan', 'dikerjakan'])->count();
        $pengaduanSelesai  = Pengaduan::where('status', 'selesai')->count();
        $totalTeknisi      = User::where('role', 'teknisi')->where('status', 'aktif')->count();
        $kecamatans        = Pengaduan::getKelurahanByKecamatan();
        $sebaranPju        = Pengaduan::KECAMATAN_KELURAHAN;
        $totalTitikPju     = \App\Models\TitikPju::count() ?: Pengaduan::TOTAL_TITIK_PJU;
        $alamatKantor      = Pengaduan::ALAMAT_KANTOR;
        $teleponKantor     = Pengaduan::TELEPON_KANTOR;
        $whatsappKantor    = Pengaduan::WHATSAPP_KANTOR;

        // Pencarian tiket / laporan publik jika ada parameter query
        $searchResult  = null;
        $searchQuery   = trim($request->get('q', ''));
        $searchTanggal = trim($request->get('tanggal', ''));
        if (!empty($searchQuery)) {
            $normalizedTicket = Pengaduan::normalizeTicketInput($searchQuery);

            $query = Pengaduan::with([
                'laporanPengerjaans.teknisi',
                'laporanPengerjaans.suratTugas.teknisis',
                'suratTugas.teknisis',
                'titikPju'
            ]);

            if ($normalizedTicket !== null) {
                $query->where('nomor_tiket', $normalizedTicket);
                if (!empty($searchTanggal)) {
                    $query->whereDate('tanggal_tiket', $searchTanggal);
                }
            } else {
                $query->where(function ($sub) use ($searchQuery) {
                    $sub->where('id', $searchQuery)
                        ->orWhere('nama_pelapor', 'like', "%{$searchQuery}%")
                        ->orWhere('judul', 'like', "%{$searchQuery}%")
                        ->orWhere('lokasi', 'like', "%{$searchQuery}%");
                });
                if (!empty($searchTanggal)) {
                    $query->whereDate('tanggal_tiket', $searchTanggal);
                }
            }

            $searchResult = $query->orderByDesc('id')
                ->take(10)
                ->get();
        }

        $titikPjus         = \App\Models\TitikPju::orderBy('nama_jalan')->take(100)->get(['id', 'no_survey', 'nama_jalan', 'kecamatan', 'kelurahan']);

        // Laporan terbaru masuk selalu di baris teratas
        $laporanTerbaru = Pengaduan::with('titikPju')->orderByDesc('id')->take(6)->get();

        return view('public.index', compact(
            'kecamatans', 'totalPengaduan', 'pengaduanDiproses', 'pengaduanSelesai', 
            'totalTeknisi', 'searchResult', 'searchQuery', 'searchTanggal', 'laporanTerbaru',
            'sebaranPju', 'totalTitikPju', 'alamatKantor', 'teleponKantor', 'whatsappKantor', 'titikPjus'
        ));
    }

    public function storePengaduan(Request $request)
    {
        $validated = $request->validate([
            'nama_pelapor'     => 'required|string|max:150',
            'nomor_telepon'    => 'required|string|max:20',
            'judul'            => 'required|string|max:255',
            'uraian_gangguan'  => 'required|string',
            'tanggal_kejadian' => 'required|date',
            'lokasi'           => 'required|string|max:255',
            'kecamatan'        => 'required|string|max:100',
            'kelurahan'        => 'required|string|max:100',
            'titik_pju_id'     => 'nullable|exists:titik_pjus,id',
            'foto_lampiran'    => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120', // maks 5 MB
        ]);

        // Simpan foto jika ada
        if ($request->hasFile('foto_lampiran')) {
            $validated['foto_lampiran'] = $request->file('foto_lampiran')
                ->store('pengaduan', 'public');
        }

        // Auto-deteksi prioritas berdasarkan jenis/uraian kerusakan (Poin Severity Level)
        $prioritasOtomatis = Pengaduan::deteksiPrioritasOtomatis($validated['judul'], $validated['uraian_gangguan']);

        $pengaduan = Pengaduan::create(array_merge($validated, [
            'status'    => 'baru',
            'prioritas' => $prioritasOtomatis,
        ]));

        $severityInfo = Pengaduan::SEVERITY_LEVELS[$pengaduan->prioritas] ?? Pengaduan::SEVERITY_LEVELS['medium'];

        return back()
            ->with('success', "Laporan berhasil dikirim dengan Nomor Tiket {$pengaduan->nomor_tiket} ({$pengaduan->tiket_tanggal_label}). Simpan nomor tiket ini untuk melacak status penanganan.")
            ->with('tiket_baru', [
                'nomor_tiket'    => $pengaduan->nomor_tiket,
                'tanggal_tiket'  => $pengaduan->tanggal_tiket ? $pengaduan->tanggal_tiket->format('Y-m-d') : date('Y-m-d'),
                'tanggal_label'  => $pengaduan->tiket_tanggal_label,
                'jam_lapor'      => now()->format('H:i') . ' WIB',
                'prioritas'      => $pengaduan->prioritas,
                'severity_label' => $severityInfo['level'] ?? 'Gangguan Fungsional',
                'sla'            => $severityInfo['sla'] ?? '',
                'badge'          => $pengaduan->tiket_badge_meta,
                'judul'          => $pengaduan->judul,
                'lokasi'         => "{$pengaduan->lokasi}, Kel. {$pengaduan->kelurahan}, Kec. {$pengaduan->kecamatan}",
            ]);
    }

    /**
     * AJAX: Ambil daftar Titik PJU berdasarkan Kelurahan & Kecamatan untuk dropdown form publik
     */
    public function ajaxTitikPju(Request $request)
    {
        $kecamatan = trim($request->get('kecamatan', ''));
        $kelurahan = trim($request->get('kelurahan', ''));
        $search    = trim($request->get('q', ''));

        if (empty($kecamatan) && empty($kelurahan) && empty($search)) {
            return response()->json([]);
        }

        $query = \App\Models\TitikPju::query();

        if (!empty($kecamatan)) {
            $query->where('kecamatan', $kecamatan);
        }
        if (!empty($kelurahan)) {
            $query->where('kelurahan', $kelurahan);
        }
        if (!empty($search)) {
            $query->where(function ($sub) use ($search) {
                $sub->where('nama_jalan', 'like', "%{$search}%")
                    ->orWhere('no_survey', 'like', "%{$search}%");
            });
        }

        $items = $query->orderBy('nama_jalan')
            ->orderBy('id')
            ->take(200)
            ->get(['id', 'no_survey', 'nama_jalan', 'kecamatan', 'kelurahan', 'jenis_lampu', 'daya_lampu', 'jenis_tiang']);

        $results = $items->map(function ($item) {
            $surveyLabel = !empty($item->no_survey) ? "Tiang #{$item->no_survey}" : "ID #{$item->id}";
            $lampuInfo = !empty($item->jenis_lampu) ? " • {$item->jenis_lampu} " . ($item->daya_lampu ? "({$item->daya_lampu})" : "") : "";
            return [
                'id'          => $item->id,
                'no_survey'   => $item->no_survey,
                'nama_jalan'  => $item->nama_jalan,
                'kecamatan'   => $item->kecamatan,
                'kelurahan'   => $item->kelurahan,
                'label'       => "{$item->nama_jalan} [{$surveyLabel}{$lampuInfo}]",
            ];
        });

        return response()->json($results);
    }

    /**
     * AJAX: Cari tiang PJU terdekat dari lokasi GPS pengguna
     */
    public function ajaxTitikPjuTerdekat(Request $request)
    {
        $lat = $request->get('lat');
        $lng = $request->get('lng');

        if (!is_numeric($lat) || !is_numeric($lng)) {
            return response()->json([
                'success' => false,
                'message' => 'Koordinat GPS tidak valid.'
            ], 422);
        }

        $titik = \App\Models\TitikPju::cariTerdekat((float) $lat, (float) $lng, 3000);

        if (!$titik) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak ditemukan tiang PJU dalam radius 3 KM dari posisi Anda.'
            ]);
        }

        return response()->json([
            'success'     => true,
            'id'          => $titik->id,
            'no_survey'   => $titik->no_survey,
            'nama_jalan'  => $titik->nama_jalan,
            'kecamatan'   => $titik->kecamatan,
            'kelurahan'   => $titik->kelurahan,
            'jarak_meter' => $titik->jarak_meter ?? 0,
            'jenis_lampu' => $titik->jenis_lampu,
            'daya_lampu'  => $titik->daya_lampu,
            'label'       => "{$titik->nama_jalan} (Tiang #" . ($titik->no_survey ?? $titik->id) . ")",
        ]);
    }
}

