<?php

namespace App\Http\Controllers\Upt;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SuratTugas;
use App\Models\Pengaduan;
use App\Models\Teknisi;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class SuratTugasController extends Controller
{
    public function index(Request $request)
    {
        $query = SuratTugas::with(['teknisis.user', 'pengaduans', 'dibuatOleh']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nomor_surat', 'like', "%{$search}%")
                  ->orWhere('tim', 'like', "%{$search}%")
                  ->orWhereHas('teknisis', function ($sub) use ($search) {
                      $sub->where('nama', 'like', "%{$search}%")
                          ->orWhereHas('user', function ($u) use ($search) {
                              $u->where('name', 'like', "%{$search}%");
                          });
                  })
                  ->orWhereHas('pengaduans', function ($p) use ($search) {
                      $p->where('judul', 'like', "%{$search}%")
                        ->orWhere('lokasi', 'like', "%{$search}%")
                        ->orWhere('nama_pelapor', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('tim')) {
            $query->where('tim', $request->tim);
        }

        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal', $request->tanggal);
        }

        $suratTugasList = $query->orderByDesc('id')->paginate(15)->withQueryString();

        return view('upt.surat_tugas.index', compact('suratTugasList'));
    }

    public function create(Request $request)
    {
        $selectedTanggal = $request->input('tanggal', date('Y-m-d'));
        $filterHarian = $request->input('filter_harian', '1'); // 1 = Real-time per hari, 0 = Semua tanggal

        // Pengaduan yang baru masuk atau sudah diverifikasi
        $query = Pengaduan::whereIn('status', ['baru', 'diverifikasi']);

        // Filter real-time pengaduan masuk per hari
        if ($filterHarian === '1') {
            $query->whereTanggal($selectedTanggal);
        }

        if ($request->filled('search_pengaduan')) {
            $s = $request->search_pengaduan;
            $query->where(function ($q) use ($s) {
                $q->where('nama_pelapor', 'like', "%{$s}%")
                  ->orWhere('lokasi', 'like', "%{$s}%")
                  ->orWhere('kecamatan', 'like', "%{$s}%")
                  ->orWhere('uraian_gangguan', 'like', "%{$s}%");
            });
        }

        $pengaduans = $query->orderByDesc('id')->paginate(15, ['*'], 'pg_create')->withQueryString();

        $teknisis = Teknisi::where('status_aktif', true)
            ->with('user')
            ->get()
            ->sortBy(function ($t) {
                $name = strtolower($t->user?->name ?? $t->nama);
                $orderPutih = ['adsim' => 1, 'sugianto' => 2, 'bonar' => 3, 'jaerudin' => 4];
                $orderMerah = ['waskito' => 1, 'rizal' => 2, 'tarsono' => 3];

                if ($t->default_tim === 'putih') {
                    foreach ($orderPutih as $key => $pos) {
                        if (str_contains($name, $key)) return 10 + $pos;
                    }
                    return 19;
                } else {
                    foreach ($orderMerah as $key => $pos) {
                        if (str_contains($name, $key)) return 20 + $pos;
                    }
                    return 29;
                }
            })
            ->values();

        $nomorSuratOtomatis = SuratTugas::generateNomorSurat($selectedTanggal);

        $selectedPengaduan = null;
        if ($request->filled('pengaduan_id')) {
            $selectedPengaduan = Pengaduan::find($request->pengaduan_id);
        }

        return view('upt.surat_tugas.create', compact(
            'pengaduans', 'teknisis', 'nomorSuratOtomatis', 'selectedPengaduan', 'selectedTanggal', 'filterHarian'
        ));
    }

    public function generateNomorAjax(Request $request)
    {
        $tanggal = $request->input('tanggal', date('Y-m-d'));
        $nomorSurat = SuratTugas::generateNomorSurat($tanggal);

        return response()->json([
            'status' => 'success',
            'nomor_surat' => $nomorSurat,
            'tanggal' => $tanggal,
        ]);
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'nomor_surat'   => 'required|string|max:100|unique:surat_tugas,nomor_surat',
            'tanggal'       => 'required|date',
            'tim'           => 'required|in:merah,putih',
            'teknisi_ids'   => 'nullable|array',
            'teknisi_ids.*' => 'exists:teknisis,id',
            'pengaduan_ids' => 'required|array|min:1',
            'pengaduan_ids.*' => 'exists:pengaduans,id',
        ], [
            'nomor_surat.required' => 'Nomor surat wajib diisi.',
            'nomor_surat.unique'   => 'Nomor surat sudah digunakan.',
            'pengaduan_ids.required' => 'Pilih minimal satu pengaduan.',
        ]);

        $teknisiIds = $validated['teknisi_ids'] ?? [];
        if (empty($teknisiIds)) {
            $teknisiIds = Teknisi::where('default_tim', $validated['tim'])
                ->where('status_aktif', true)
                ->pluck('id')
                ->toArray();
        }

        if (empty($teknisiIds)) {
            $teknisiFallback = Teknisi::first();
            if ($teknisiFallback) {
                $teknisiIds = [$teknisiFallback->id];
            }
        }

        DB::beginTransaction();
        try {
            $suratTugas = SuratTugas::create([
                'nomor_surat' => $validated['nomor_surat'],
                'tanggal'     => $validated['tanggal'],
                'tim'         => $validated['tim'],
                'dibuat_oleh' => Auth::id(),
            ]);

            // Attach teknisi
            $suratTugas->teknisis()->sync($teknisiIds);

            // Attach pengaduan & update statusnya
            $suratTugas->pengaduans()->sync($validated['pengaduan_ids']);
            Pengaduan::whereIn('id', $validated['pengaduan_ids'])->update(['status' => 'ditugaskan']);

            DB::commit();
            return redirect()->route('upt.surat-tugas.show', $suratTugas->id)
                ->with('success', 'Surat Tugas berhasil dibuat.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Gagal membuat Surat Tugas: ' . $e->getMessage());
        }
    }

    public function show(Request $request, $id)
    {
        $suratTugas = SuratTugas::with([
            'teknisis.user',
            'laporanPengerjaans.teknisi.user',
            'laporanPengerjaans.barangs',
            'dibuatOleh',
        ])->findOrFail($id);

        // Paginate pengaduan terkait (8 per halaman, query langsung ke pivot)
        $pengaduansPaginated = $suratTugas->pengaduans()
            ->orderByDesc('pengaduans.id')
            ->paginate(8, ['*'], 'pg_aduan')
            ->withQueryString();

        return view('upt.surat_tugas.show', compact('suratTugas', 'pengaduansPaginated'));
    }

    public function cetak($id)
    {
        $suratTugas = SuratTugas::with([
            'teknisis.user',
            'pengaduans',
            'dibuatOleh',
        ])->findOrFail($id);

        $filename = 'surat-tugas-' . preg_replace('/[^A-Za-z0-9._-]+/', '-', $suratTugas->nomor_surat) . '.pdf';

        return Pdf::loadView('upt.surat_tugas.cetak', compact('suratTugas'))
            ->setPaper('a4', 'portrait')
            ->stream($filename);
    }

    public function destroy($id)
    {
        $suratTugas = SuratTugas::findOrFail($id);
        $suratTugas->delete();
        return redirect()->route('upt.surat-tugas.index')->with('success', 'Surat tugas berhasil dihapus.');
    }
}
