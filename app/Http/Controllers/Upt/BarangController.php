<?php

namespace App\Http\Controllers\Upt;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Barang;
use App\Models\MutasiBarang;
use App\Models\Pengadaan;
use App\Models\PengadaanItem;
use App\Services\NotaDinasDocumentService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BarangController extends Controller
{
    public function index(Request $request)
    {
        $query = Barang::query()->where('kategori', 'Pemeliharaan');

        if ($request->filled('search')) {
            $searchTerm = trim($request->search);
            $query->where(function($q) use ($searchTerm) {
                $q->where('nama_barang', 'like', '%' . $searchTerm . '%')
                  ->orWhere('kode_barang', 'like', '%' . $searchTerm . '%')
                  ->orWhere('satuan', 'like', '%' . $searchTerm . '%')
                  ->orWhere('supplier', 'like', '%' . $searchTerm . '%');
            });
        }

        $tahun = $request->input('tahun', date('Y'));
        $bulan = $request->input('bulan', date('m'));

        if ($request->input('tahun') !== 'all') {
            $query->where('tahun_anggaran', $tahun);
        }

        $barangs = $query->orderBy('nama_barang')->paginate(20)->withQueryString();

        foreach ($barangs as $barang) {
            if ($tahun === 'all') {
                $barang->stok_periode = \App\Models\MutasiBarang::where('barang_id', $barang->id)
                    ->select(\Illuminate\Support\Facades\DB::raw("SUM(CASE WHEN jenis='masuk' THEN jumlah ELSE 0 END) - SUM(CASE WHEN jenis='keluar' THEN jumlah ELSE 0 END) as stok_total"))
                    ->value('stok_total') ?? $barang->stok_saat_ini ?? 0;
            } else {
                $stokAwal = \App\Models\MutasiBarang::where('barang_id', $barang->id)
                    ->where(function ($q) use ($tahun, $bulan) {
                        $q->whereYear('tanggal', '<', $tahun)
                          ->orWhere(function ($q2) use ($tahun, $bulan) {
                              $q2->whereYear('tanggal', '=', $tahun)
                                 ->whereMonth('tanggal', '<', $bulan);
                          });
                    })
                    ->select(\Illuminate\Support\Facades\DB::raw("SUM(CASE WHEN jenis='masuk' THEN jumlah ELSE 0 END) - SUM(CASE WHEN jenis='keluar' THEN jumlah ELSE 0 END) as stok_awal"))
                    ->value('stok_awal') ?? 0;

                $masuk = \App\Models\MutasiBarang::where('barang_id', $barang->id)
                    ->whereYear('tanggal', $tahun)
                    ->whereMonth('tanggal', $bulan)
                    ->where('jenis', 'masuk')
                    ->sum('jumlah');

                $keluar = \App\Models\MutasiBarang::where('barang_id', $barang->id)
                    ->whereYear('tanggal', $tahun)
                    ->whereMonth('tanggal', $bulan)
                    ->where('jenis', 'keluar')
                    ->sum('jumlah');

                $barang->stok_periode = $stokAwal + $masuk - $keluar;
            }
        }

        return view('upt.barang.index', compact('barangs', 'tahun', 'bulan'));
    }

    public function store(Request $request)
    {
        $tahunAnggaran = $request->input('tahun_anggaran', '2026');

        $validated = $request->validate([
            'kode_barang'    => [
                'nullable', 'string', 'max:50',
                \Illuminate\Validation\Rule::unique('barangs')
                    ->where('tahun_anggaran', $tahunAnggaran),
            ],
            'nama_barang'    => 'required|string|max:255',
            'satuan'         => 'required|string|max:50',
            'sumber'         => 'nullable|string',
            'supplier'       => 'nullable|string|max:255',
            'tahun_anggaran' => 'nullable|string|max:10',
            'stok_bima'      => 'nullable|numeric|min:0',
            'stok_awal'      => 'nullable|numeric|min:0',
        ], [
            'kode_barang.unique' => 'Kode barang sudah digunakan untuk tahun anggaran ' . $tahunAnggaran . '.',
        ]);

        if (empty($validated['kode_barang'])) {
            $validated['kode_barang'] = Barang::generateKodeBarang($validated['nama_barang']);
        }

        $validated['tahun_anggaran'] = $tahunAnggaran;
        $validated['kategori'] = 'Pemeliharaan';
        $validated['sumber'] = !empty($validated['sumber']) ? strtoupper($validated['sumber']) : 'APBD';
        $validated['stok_bima'] = !empty($validated['stok_bima']) ? (float)$validated['stok_bima'] : 0;

        $stokAwal = !empty($validated['stok_awal']) ? (float)$validated['stok_awal'] : 0;
        unset($validated['stok_awal']);

        $barang = Barang::create($validated);

        if ($stokAwal > 0) {
            $tahunAwal = $barang->tahun_anggaran ?: '2026';
            $tanggalAwal = $tahunAwal . '-01-01';
            $barang->mutasiBarangs()->create([
                'jenis' => 'masuk',
                'jumlah' => $stokAwal,
                'tanggal' => $tanggalAwal,
                'sumber' => $validated['sumber'] ?? 'APBD',
                'supplier' => $validated['supplier'] ?? null,
                'keterangan' => 'Stok awal di Gudang UPT (Periode ' . $tahunAwal . ')',
            ]);
        }

        return back()->with('success', 'Barang berhasil ditambahkan dengan kode: ' . $validated['kode_barang'] . ' (Periode Tahun ' . $validated['tahun_anggaran'] . ').');
    }

    public function update(Request $request, $id)
    {
        $barang = Barang::findOrFail($id);
        $tahunAnggaran = $request->input('tahun_anggaran', $barang->tahun_anggaran ?: '2026');

        $validated = $request->validate([
            'kode_barang'    => [
                'nullable', 'string', 'max:50',
                \Illuminate\Validation\Rule::unique('barangs')
                    ->where('tahun_anggaran', $tahunAnggaran)
                    ->ignore($barang->id),
            ],
            'nama_barang'    => 'required|string|max:255',
            'satuan'         => 'required|string|max:50',
            'sumber'         => 'nullable|string',
            'supplier'       => 'nullable|string|max:255',
            'tahun_anggaran' => 'nullable|string|max:10',
            'stok_bima'      => 'nullable|numeric|min:0',
        ], [
            'kode_barang.unique' => 'Kode barang sudah digunakan untuk tahun anggaran ' . $tahunAnggaran . '.',
        ]);

        if (empty($validated['kode_barang'])) {
            $validated['kode_barang'] = $barang->kode_barang ?: Barang::generateKodeBarang($validated['nama_barang']);
        }

        $validated['sumber'] = !empty($validated['sumber']) ? strtoupper($validated['sumber']) : 'APBD';
        $validated['tahun_anggaran'] = $tahunAnggaran;
        $validated['stok_bima'] = !empty($validated['stok_bima']) ? (float)$validated['stok_bima'] : 0;

        $barang->update($validated);
        return back()->with('success', 'Barang berhasil diperbarui.');
    }

    public function destroy($id)
    {
        Barang::findOrFail($id)->delete();
        return back()->with('success', 'Barang berhasil dihapus.');
    }

    public function notaDinasPermintaan(Request $request)
    {
        $query = Barang::query()->where('kategori', 'Pemeliharaan');
        if ($request->filled('search')) {
            $query->where('nama_barang', 'like', '%' . $request->search . '%')
                  ->orWhere('kode_barang', 'like', '%' . $request->search . '%');
        }
        $barangs = $query->orderBy('nama_barang')->get();

        foreach ($barangs as $b) {
            $masuk = \App\Models\MutasiBarang::where('barang_id', $b->id)->where('jenis', 'masuk')->sum('jumlah');
            $keluar = \App\Models\MutasiBarang::where('barang_id', $b->id)->where('jenis', 'keluar')->sum('jumlah');
            $b->stok_upt = $masuk - $keluar;
        }

        // Konfigurasi penomoran otomatis:
        // Dapat diatur lewat config/env NOTA_DINAS_AUTO_NUMBER.
        // Jika false, nomor nota dinas dikosongkan karena nomor akan di-generate oleh aplikasi Srikandi.
        $autoNumber = (bool) config('app.nota_dinas_auto_number', env('NOTA_DINAS_AUTO_NUMBER', true));
        $nomorOtomatis = $autoNumber ? ('000.1.2.3/' . date('d') . '/UPT-PJU/' . date('Y')) : '';

        $pengajuans = Pengadaan::with(['items.barang', 'dibuatOleh', 'disetujuiOleh'])
            ->latest('id')
            ->paginate(10, ['*'], 'riwayat_page')
            ->withQueryString();

        $editingPengadaan = null;
        $selectedItemMap = [];
        if ($request->filled('edit_id')) {
            $candidate = Pengadaan::with('items')->find($request->edit_id);
            if ($candidate && $candidate->status !== 'disetujui') {
                $editingPengadaan = $candidate;
                foreach ($candidate->items as $it) {
                    $selectedItemMap[$it->barang_id] = [
                        'jumlah'     => $it->volume_diminta,
                        'keterangan' => $it->keterangan,
                    ];
                }
            }
        }

        return view('upt.barang.nota_dinas', compact(
            'barangs',
            'nomorOtomatis',
            'pengajuans',
            'editingPengadaan',
            'selectedItemMap'
        ));
    }

    /**
     * Mengumpulkan dan memvalidasi $meta dan $items untuk Nota Dinas,
     * memastikan data untuk preview, PDF, dan Word selalu sinkron.
     */
    private function prepareNotaDinasData(Request $request): array
    {
        $validated = $request->validate([
            'format_dokumen'     => 'nullable|in:manual,srikandi',
            'nomor_nota'         => 'nullable|string|max:100',
            'tanggal_nota'       => 'nullable|date',
            'perihal'            => 'required|string|max:255',
            'kepada'             => 'required|string|max:255',
            'dari'               => 'required|string|max:255',
            'sifat'              => 'nullable|in:Biasa,Penting',
            'alasan'             => 'nullable|string',
            'jabatan_kepala_upt' => 'nullable|string|max:200',
            'nama_kepala_upt'    => 'nullable|string|max:150',
            'pangkat_kepala_upt' => 'nullable|string|max:100',
            'nip_kepala_upt'     => 'nullable|string|max:50',
            'barang_ids'         => 'required|array',
            'barang_ids.*'       => 'exists:barangs,id',
            'jumlah'             => 'required|array',
            'keterangan'         => 'nullable|array',
        ]);

        $formatDokumen = $validated['format_dokumen'] ?? 'manual';

        $meta = [
            'format_dokumen'     => $formatDokumen,
            'nomor_nota'         => $validated['nomor_nota'] ?? '',
            'tanggal_nota'       => $validated['tanggal_nota'] ?? now()->toDateString(),
            'perihal'            => $validated['perihal'],
            'kepada'             => $validated['kepada'],
            'dari'               => $validated['dari'],
            'sifat'              => $validated['sifat'] ?? 'Biasa',
            'alasan'             => !empty($validated['alasan'])
                ? $validated['alasan']
                : 'Sehubungan dengan tingginya intensitas perbaikan lampu penerangan jalan umum di Kota Cirebon dan persediaan di Gudang UPT menipis, bersama ini kami mengajukan permohonan material suku cadang PJU dari Kantor Bima sebagai berikut:',
            'jabatan_kepala_upt' => $validated['jabatan_kepala_upt'] ?? 'Kepala UPT Penerangan Jalan Umum Dinas Perhubungan Kota Cirebon',
            'nama_kepala_upt'    => $validated['nama_kepala_upt'] ?? 'SURYA AGUNG HERMAWAN, ST., MT',
            'pangkat_kepala_upt' => $validated['pangkat_kepala_upt'] ?? 'Pembina IV/a',
            'nip_kepala_upt'     => $validated['nip_kepala_upt'] ?? '19770421 201001 1 004',
        ];

        $items = [];
        foreach ($validated['barang_ids'] as $id) {
            $barang = Barang::find($id);
            if ($barang) {
                $qty = (float)($validated['jumlah'][$id] ?? 0);
                if ($qty > 0) {
                    $items[] = [
                        'barang'     => $barang,
                        'jumlah'     => $qty,
                        'satuan'     => $barang->satuan,
                        'stok_bima'  => $barang->stok_bima,
                        'keterangan' => $validated['keterangan'][$id] ?? 'Kebutuhan pemeliharaan PJU',
                    ];
                }
            }
        }

        if (empty($items)) {
            throw ValidationException::withMessages([
                'barang_ids' => 'Pilih minimal satu barang dengan jumlah permintaan lebih dari 0.',
            ]);
        }

        return [$meta, $items];
    }

    /**
     * Simpan / ajukan Nota Dinas Permintaan Barang ke Kepala UPT (ACC workflow).
     */
    public function ajukanNotaDinas(Request $request)
    {
        [$meta, $items] = $this->prepareNotaDinasData($request);

        $pengadaanId = $request->input('pengadaan_id');
        if ($pengadaanId) {
            $existing = Pengadaan::findOrFail($pengadaanId);
            if ($existing->status === 'disetujui') {
                return back()->with('error', 'Nota Dinas yang sudah disetujui Kepala UPT tidak dapat diajukan ulang.');
            }
        }

        DB::transaction(function () use ($meta, $items, $pengadaanId) {
            $payload = [
                'nomor_surat'        => $meta['nomor_nota'] ?: ('ND-' . date('Ymd-His')),
                'format_dokumen'     => $meta['format_dokumen'] ?? 'manual',
                'sifat'              => $meta['sifat'] ?? 'Biasa',
                'kepada'             => $meta['kepada'],
                'dari'               => $meta['dari'],
                'perihal'            => $meta['perihal'],
                'jabatan_kepala_upt' => $meta['jabatan_kepala_upt'] ?? null,
                'nama_kepala_upt'    => $meta['nama_kepala_upt'] ?? null,
                'pangkat_kepala_upt' => $meta['pangkat_kepala_upt'] ?? null,
                'nip_kepala_upt'     => $meta['nip_kepala_upt'] ?? null,
                'tanggal'            => $meta['tanggal_nota'],
                'dibuat_oleh'        => Auth::id(),
                'keterangan'         => $meta['alasan'] ?? null,
                'status'             => 'menunggu',
                'catatan_kepala_upt' => null,
                'disetujui_oleh'     => null,
                'disetujui_pada'     => null,
            ];

            if ($pengadaanId) {
                $pengadaan = Pengadaan::findOrFail($pengadaanId);
                $pengadaan->update($payload);
                $pengadaan->items()->delete();
            } else {
                $pengadaan = Pengadaan::create($payload);
            }

            foreach ($items as $it) {
                PengadaanItem::create([
                    'pengadaan_id'   => $pengadaan->id,
                    'barang_id'      => $it['barang']->id,
                    'volume_diminta' => $it['jumlah'],
                    'lokasi_rencana' => null,
                    'keterangan'     => $it['keterangan'] ?? null,
                ]);
            }
        });

        $msg = $pengadaanId
            ? 'Revisi Nota Dinas berhasil dikirim ulang kepada Kepala UPT untuk ACC.'
            : 'Nota Dinas berhasil diajukan kepada Kepala UPT untuk mendapatkan ACC.';

        return redirect()->route('upt.barang.nota-dinas')->with('success', $msg);
    }

    /**
     * Cetak / preview / unduh Nota Dinas yang sudah tersimpan di database.
     */
    public function cetakSavedNotaDinas(Request $request, $id, NotaDinasDocumentService $docService)
    {
        $pengadaan = Pengadaan::with(['items.barang', 'dibuatOleh', 'disetujuiOleh'])->findOrFail($id);
        $overrideFormat = $request->get('format');
        [$meta, $items] = $docService->buildFromPengadaan($pengadaan, $overrideFormat);

        if ($items === []) {
            return back()->with('error', 'Item barang pada Nota Dinas ini kosong.');
        }

        $action = $request->get('action', 'preview');
        if ($action === 'word') {
            return $docService->renderWord($meta, $items);
        }
        if ($action === 'pdf') {
            return $docService->renderPdf($meta, $items, 'stream');
        }

        return $docService->renderPreview($meta, $items);
    }

    /**
     * Preview Nota Dinas langsung di browser (HTML).
     */
    public function previewNotaDinas(Request $request, NotaDinasDocumentService $docService)
    {
        [$meta, $items] = $this->prepareNotaDinasData($request);

        return $docService->renderPreview($meta, $items);
    }

    /**
     * Download dokumen Nota Dinas dalam format PDF (A4 portrait).
     */
    public function downloadPdfNotaDinas(Request $request, NotaDinasDocumentService $docService)
    {
        [$meta, $items] = $this->prepareNotaDinasData($request);

        return $docService->renderPdf($meta, $items, 'download');
    }

    /**
     * Download dokumen Nota Dinas dalam format Word (.docx) memakai TemplateProcessor
     * dari file storage/app/templates/nota-dinas.docx.
     */
    public function downloadWordNotaDinas(Request $request, NotaDinasDocumentService $docService)
    {
        [$meta, $items] = $this->prepareNotaDinasData($request);

        return $docService->renderWord($meta, $items);
    }

    /**
     * Dispatcher method untuk route legacy / cetak yang menerima action/format.
     */
    public function cetakNotaDinasPermintaan(Request $request, NotaDinasDocumentService $docService)
    {
        $action = $request->input('action', $request->input('format', 'preview'));
        if ($action === 'word') {
            return $docService->renderWord(...$this->prepareNotaDinasData($request));
        }
        if ($action === 'pdf') {
            return $docService->renderPdf(...array_merge($this->prepareNotaDinasData($request), ['download']));
        }
        return $docService->renderPreview(...$this->prepareNotaDinasData($request));
    }
}
