<?php

namespace App\Http\Controllers\Upt;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pengaduan;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PengaduanController extends Controller
{
    public function index(Request $request)
    {
        $query = Pengaduan::query();

        // Mode Tanggal: default selalu per hari ini, kecuali memilih tanggal lain atau 'all'
        $rawTanggal = $request->input('tanggal');
        $isAllDates = ($rawTanggal === 'all') || ($request->filled('bulan') && !$request->filled('tanggal'));
        $filterTanggal = $isAllDates ? null : ($rawTanggal ?: date('Y-m-d'));

        if (!$isAllDates && $filterTanggal) {
            $query->where(function ($q) use ($filterTanggal) {
                $q->whereDate('tanggal_tiket', $filterTanggal)
                  ->orWhere(function ($sub) use ($filterTanggal) {
                      $sub->whereNull('tanggal_tiket')->whereTanggal($filterTanggal);
                  });
            });
        } elseif ($request->filled('bulan')) {
            $query->whereMonth('tanggal_kejadian', $request->bulan);
            if ($request->filled('tahun')) {
                $query->whereYear('tanggal_kejadian', $request->tahun);
            }
        } elseif ($request->filled('tahun')) {
            $query->whereYear('tanggal_kejadian', $request->tahun);
        }

        if ($request->filled('status')) {
            $st = strtolower($request->status);
            if ($st === 'diproses') {
                $query->whereIn('status', ['diproses', 'diverifikasi', 'ditugaskan', 'dikerjakan']);
            } elseif ($st === 'baru') {
                $query->whereIn('status', ['baru', 'menunggu pemeriksaan']);
            } elseif ($st === 'selesai') {
                $query->where('status', 'selesai');
            } else {
                $query->where('status', $st);
            }
        }
        if ($request->filled('kecamatan')) {
            $query->where('kecamatan', $request->kecamatan);
        }
        if ($request->filled('prioritas')) {
            $query->where('prioritas', $request->prioritas);
        }
        if ($request->filled('search')) {
            $search = $request->search;
            $normalizedTicket = Pengaduan::normalizeTicketInput($search);
            $query->where(function ($q) use ($search, $normalizedTicket) {
                $q->where('nama_pelapor', 'like', "%{$search}%")
                  ->orWhere('nomor_telepon', 'like', "%{$search}%")
                  ->orWhere('judul', 'like', "%{$search}%")
                  ->orWhere('lokasi', 'like', "%{$search}%")
                  ->orWhere('nomor_tiket', 'like', "%{$search}%")
                  ->orWhere('id', $search);
                if ($normalizedTicket) {
                    $q->orWhere('nomor_tiket', $normalizedTicket);
                }
            });
        }

        // PENGADUAN TERBARU MASUK SELALU PALING ATAS
        $pengaduans = $query
            ->with('titikPju')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        $kecamatans    = Pengaduan::getKecamatans();
        $kelurahanData = Pengaduan::getKelurahanByKecamatan();
        $titikPjus     = \App\Models\TitikPju::orderBy('nama_jalan')->take(150)->get(['id', 'no_survey', 'nama_jalan', 'kecamatan', 'kelurahan', 'jenis_lampu', 'daya_lampu']);

        $availableYears = Pengaduan::selectRaw('YEAR(tanggal_kejadian) as year')
            ->whereNotNull('tanggal_kejadian')
            ->distinct()
            ->orderBy('year', 'desc')
            ->pluck('year');

        $monthNames = [
            '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April',
            '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus',
            '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
        ];
        $monthsInDb = Pengaduan::selectRaw('MONTH(tanggal_kejadian) as month')
            ->whereNotNull('tanggal_kejadian')
            ->distinct()
            ->pluck('month')
            ->map(fn($m) => str_pad($m, 2, '0', STR_PAD_LEFT))
            ->toArray();
        $availableMonths = array_intersect_key($monthNames, array_flip($monthsInDb));

        return view('upt.pengaduan.index', compact(
            'pengaduans',
            'kecamatans',
            'kelurahanData',
            'titikPjus',
            'availableYears',
            'availableMonths',
            'filterTanggal',
            'isAllDates'
        ));
    }

    public function store(Request $request)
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
            'prioritas'        => 'nullable|in:low,medium,high',
            'titik_pju_id'     => 'nullable|exists:titik_pjus,id',
            'foto_lampiran'    => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        if ($request->hasFile('foto_lampiran')) {
            $validated['foto_lampiran'] = $request->file('foto_lampiran')->store('pengaduan', 'public');
        }

        if (empty($validated['prioritas'])) {
            $validated['prioritas'] = Pengaduan::deteksiPrioritasOtomatis($validated['judul'], $validated['uraian_gangguan']);
        }

        $pengaduan = Pengaduan::create(array_merge($validated, [
            'status'    => 'diverifikasi', // Admin yang input langsung diverifikasi
            'diverifikasi_oleh' => Auth::id(),
            'diverifikasi_pada' => now(),
        ]));

        return redirect()->route('upt.pengaduan.index')->with('success', "Pengaduan baru berhasil disimpan (Tiket {$pengaduan->nomor_tiket} - {$pengaduan->tiket_tanggal_label}).");
    }

    public function show($id)
    {
        $pengaduan = Pengaduan::with([
            'titikPju',
            'suratTugas.teknisis',
            'suratTugas.laporanPengerjaans.barangs',
            'diverifikasiOleh',
        ])->findOrFail($id);

        $teknisis = User::where('role', 'teknisi')->where('status', 'aktif')->orderBy('name')->get();
        $severityLevels = Pengaduan::SEVERITY_LEVELS;
        $kecamatans = Pengaduan::getKecamatans();
        $kelurahanData = Pengaduan::getKelurahanByKecamatan();

        return view('upt.pengaduan.show', compact('pengaduan', 'teknisis', 'severityLevels', 'kecamatans', 'kelurahanData'));
    }


    public function verifikasi(Request $request, $id)
    {
        $pengaduan = Pengaduan::findOrFail($id);
        $request->validate([
            'prioritas' => 'required|in:low,medium,high',
        ]);

        $pengaduan->update([
            'status'            => 'diverifikasi',
            'prioritas'         => $request->prioritas,
            'terkait_pejabat_penting' => $request->boolean('terkait_pejabat_penting'),
            'diverifikasi_oleh' => Auth::id(),
            'diverifikasi_pada' => now(),
        ]);

        return back()->with('success', 'Pengaduan berhasil diverifikasi.');
    }

    public function tolak(Request $request, $id)
    {
        $pengaduan = Pengaduan::findOrFail($id);
        $request->validate([
            'alasan_tolak' => 'required|string|max:500',
        ]);

        $pengaduan->update([
            'status'       => 'ditolak',
            'alasan_tolak' => $request->alasan_tolak,
        ]);

        return back()->with('success', 'Pengaduan telah ditolak.');
    }

    public function linkTitikPju(Request $request, $id)
    {
        $pengaduan = Pengaduan::findOrFail($id);
        $request->validate([
            'titik_pju_id'   => 'required|exists:titik_pjus,id',
            'sinkron_lokasi' => 'nullable|boolean',
        ]);

        $titik = \App\Models\TitikPju::findOrFail($request->titik_pju_id);
        $payload = ['titik_pju_id' => $titik->id];

        if ($request->boolean('sinkron_lokasi')) {
            if ($titik->kecamatan) $payload['kecamatan'] = $titik->kecamatan;
            if ($titik->kelurahan) $payload['kelurahan'] = $titik->kelurahan;
            $payload['lokasi'] = $titik->nama_jalan;
        }

        $pengaduan->update($payload);

        return back()->with('success', "Pengaduan berhasil ditautkan ke Titik PJU: [{$titik->no_survey}] {$titik->nama_jalan}.");
    }

    public function updateFotoLampiran(Request $request, $id)
    {
        $pengaduan = Pengaduan::findOrFail($id);

        $request->validate([
            'foto_lampiran' => 'required|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        // Hapus foto lama jika ada di storage publik
        if ($pengaduan->foto_lampiran && Storage::disk('public')->exists($pengaduan->foto_lampiran)) {
            Storage::disk('public')->delete($pengaduan->foto_lampiran);
        }

        $path = $request->file('foto_lampiran')->store('pengaduan', 'public');
        $pengaduan->update(['foto_lampiran' => $path]);

        return back()->with('success', 'Foto kerusakan awal berhasil diperbarui.');
    }

    public function update(Request $request, $id)
    {
        $pengaduan = Pengaduan::findOrFail($id);

        $validated = $request->validate([
            'nama_pelapor'     => 'required|string|max:150',
            'nomor_telepon'    => 'required|string|max:20',
            'judul'            => 'required|string|max:255',
            'uraian_gangguan'  => 'required|string',
            'tanggal_kejadian' => 'required|date',
            'lokasi'           => 'required|string|max:255',
            'kecamatan'        => 'required|string|max:100',
            'kelurahan'        => 'required|string|max:100',
            'status'           => 'required|in:baru,diverifikasi,ditugaskan,dikerjakan,selesai,ditolak,diproses',
            'prioritas'        => 'nullable|in:low,medium,high',
            'titik_pju_id'     => 'nullable|exists:titik_pjus,id',
            'foto_lampiran'    => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        if (($validated['status'] ?? '') === 'diproses') {
            $validated['status'] = in_array($pengaduan->status, ['ditugaskan', 'dikerjakan']) ? $pengaduan->status : 'diverifikasi';
        }

        if ($request->hasFile('foto_lampiran')) {
            if ($pengaduan->foto_lampiran && Storage::disk('public')->exists($pengaduan->foto_lampiran)) {
                Storage::disk('public')->delete($pengaduan->foto_lampiran);
            }
            $validated['foto_lampiran'] = $request->file('foto_lampiran')->store('pengaduan', 'public');
        }

        $pengaduan->update($validated);

        return back()->with('success', "Data pengaduan #{$pengaduan->id} berhasil diperbarui.");
    }

    public function destroy($id)
    {
        $pengaduan = Pengaduan::findOrFail($id);
        if ($pengaduan->foto_lampiran && Storage::disk('public')->exists($pengaduan->foto_lampiran)) {
            Storage::disk('public')->delete($pengaduan->foto_lampiran);
        }
        $pengaduan->delete();

        return redirect()->route('upt.pengaduan.index')->with('success', "Data pengaduan #{$id} berhasil dihapus.");
    }

    public function histori(Request $request)
    {
        $query = Pengaduan::with(['titikPju', 'suratTugas.teknisis.user', 'diverifikasiOleh'])
            ->whereIn('status', ['selesai', 'ditolak']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('kecamatan')) {
            $query->where('kecamatan', $request->kecamatan);
        }
        if ($request->filled('search')) {
            $search = $request->search;
            $normalizedTicket = Pengaduan::normalizeTicketInput($search);
            $query->where(function ($q) use ($search, $normalizedTicket) {
                $q->where('nama_pelapor', 'like', "%{$search}%")
                  ->orWhere('judul', 'like', "%{$search}%")
                  ->orWhere('lokasi', 'like', "%{$search}%")
                  ->orWhere('nomor_tiket', 'like', "%{$search}%");
                if ($normalizedTicket) {
                    $q->orWhere('nomor_tiket', $normalizedTicket);
                }
            });
        }

        $historis  = $query->orderByDesc('id')->paginate(20)->withQueryString();
        $kecamatans = Pengaduan::getKecamatans();

        return view('upt.pengaduan.histori', compact('historis', 'kecamatans'));
    }
}
