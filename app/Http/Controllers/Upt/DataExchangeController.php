<?php

namespace App\Http\Controllers\Upt;

use App\Http\Controllers\Controller;
use App\Models\SuratTugas;
use App\Services\ExcelExportService;
use App\Services\ExcelImportService;
use App\Services\WordExportService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DataExchangeController extends Controller
{
    protected ExcelExportService $excelExportService;
    protected ExcelImportService $excelImportService;
    protected WordExportService $wordExportService;

    public function __construct(
        ExcelExportService $excelExportService,
        ExcelImportService $excelImportService,
        WordExportService $wordExportService
    ) {
        $this->excelExportService = $excelExportService;
        $this->excelImportService = $excelImportService;
        $this->wordExportService = $wordExportService;
    }

    /* =========================================================================
     * 1. BARANG / LOGISTIK
     * ========================================================================= */

    public function exportBarang(): StreamedResponse
    {
        return $this->excelExportService->exportBarang();
    }

    public function templateBarang(): StreamedResponse
    {
        return $this->excelImportService->templateBarang();
    }

    public function importBarang(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv|max:10240',
        ], [
            'file.required' => 'Silakan pilih berkas Excel terlebih dahulu.',
            'file.mimes'    => 'Format berkas harus berupa Excel (.xlsx, .xls) atau CSV.',
            'file.max'      => 'Ukuran berkas maksimal 10 MB.',
        ]);

        $result = $this->excelImportService->importBarang($request->file('file'));

        if ($result['success']) {
            return back()->with('success', $result['message']);
        }

        return back()->withErrors(['file' => $result['message']]);
    }

    /* =========================================================================
     * 2. MUTASI BARANG
     * ========================================================================= */

    public function exportMutasiBarang(): StreamedResponse
    {
        return $this->excelExportService->exportMutasiBarang();
    }

    /* =========================================================================
     * 3. TITIK PJU
     * ========================================================================= */

    public function exportTitikPju(): StreamedResponse
    {
        return $this->excelExportService->exportTitikPju();
    }

    public function templateTitikPju(): StreamedResponse
    {
        return $this->excelImportService->templateTitikPju();
    }

    public function importTitikPju(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv|max:10240',
        ], [
            'file.required' => 'Silakan pilih berkas Excel terlebih dahulu.',
            'file.mimes'    => 'Format berkas harus berupa Excel (.xlsx, .xls) atau CSV.',
            'file.max'      => 'Ukuran berkas maksimal 10 MB.',
        ]);

        $result = $this->excelImportService->importTitikPju($request->file('file'));

        if ($result['success']) {
            return back()->with('success', $result['message']);
        }

        return back()->withErrors(['file' => $result['message']]);
    }

    /* =========================================================================
     * 4. PENGADUAN
     * ========================================================================= */

    public function exportPengaduan(Request $request): StreamedResponse
    {
        $filters = $request->only(['status', 'kecamatan', 'tanggal_awal', 'tanggal_akhir']);
        return $this->excelExportService->exportPengaduan($filters);
    }

    public function templatePengaduan(): StreamedResponse
    {
        return $this->excelImportService->templatePengaduan();
    }

    public function importPengaduan(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv|max:10240',
        ], [
            'file.required' => 'Silakan pilih berkas Excel terlebih dahulu.',
            'file.mimes'    => 'Format berkas harus berupa Excel (.xlsx, .xls) atau CSV.',
            'file.max'      => 'Ukuran berkas maksimal 10 MB.',
        ]);

        $result = $this->excelImportService->importPengaduan($request->file('file'));

        if ($result['success']) {
            return back()->with('success', $result['message']);
        }

        return back()->withErrors(['file' => $result['message']]);
    }

    /* =========================================================================
     * 5. TEKNISI
     * ========================================================================= */

    public function exportTeknisi(): StreamedResponse
    {
        return $this->excelExportService->exportTeknisi();
    }

    public function templateTeknisi(): StreamedResponse
    {
        return $this->excelImportService->templateTeknisi();
    }

    public function importTeknisi(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv|max:10240',
        ], [
            'file.required' => 'Silakan pilih berkas Excel terlebih dahulu.',
            'file.mimes'    => 'Format berkas harus berupa Excel (.xlsx, .xls) atau CSV.',
            'file.max'      => 'Ukuran berkas maksimal 10 MB.',
        ]);

        $result = $this->excelImportService->importTeknisi($request->file('file'));

        if ($result['success']) {
            return back()->with('success', $result['message']);
        }

        return back()->withErrors(['file' => $result['message']]);
    }

    /* =========================================================================
     * 6. SURAT TUGAS (EXCEL & WORD)
     * ========================================================================= */

    public function exportSuratTugas(): StreamedResponse
    {
        return $this->excelExportService->exportSuratTugas();
    }

    public function cetakWordSuratTugas(Request $request, $id): StreamedResponse
    {
        $format = in_array($request->get('format'), ['manual', 'srikandi'])
            ? $request->get('format')
            : 'manual';

        $suratTugas = SuratTugas::with(['teknisis.user', 'pengaduans', 'dibuatOleh'])->findOrFail($id);
        return $this->wordExportService->generateSuratTugas($suratTugas, $format);
    }

    /* =========================================================================
     * 7. LAPORAN-LAPORAN
     * ========================================================================= */

    public function exportLaporanPengaduan(Request $request): StreamedResponse
    {
        $filters = array_merge($request->all(), ['status' => 'selesai']);
        return $this->excelExportService->exportPengaduan($filters);
    }

    public function exportLaporanBarang(Request $request): StreamedResponse
    {
        return $this->excelExportService->exportLaporanBarang($request->all());
    }

    public function exportLaporanPekerjaan(Request $request): StreamedResponse
    {
        $filters = $request->only(['teknisi_id', 'tanggal_awal', 'tanggal_akhir']);
        return $this->excelExportService->exportLaporanPekerjaan($filters);
    }

    public function exportLaporanHarian(Request $request): StreamedResponse
    {
        $tanggal = $request->get('tanggal', date('Y-m-d'));
        return $this->excelExportService->exportLaporanHarian($tanggal);
    }

    public function exportLaporanMingguan(Request $request): StreamedResponse
    {
        $startOfWeek = \Carbon\Carbon::now()->startOfWeek(\Carbon\Carbon::MONDAY)->toDateString();
        $endOfWeek = \Carbon\Carbon::now()->endOfWeek(\Carbon\Carbon::SUNDAY)->toDateString();
        $tanggalAwal = $request->get('tanggal_awal', $startOfWeek);
        $tanggalAkhir = $request->get('tanggal_akhir', $endOfWeek);

        return $this->excelExportService->exportLaporanMingguan($tanggalAwal, $tanggalAkhir);
    }

    public function exportLaporanBulanan(Request $request): StreamedResponse
    {
        $tahun = $request->get('tahun', date('Y'));
        $periode = $request->get('periode', date('m'));
        return $this->excelExportService->exportLaporanBulanan($tahun, $periode);
    }

    public function exportNotaDinasWord(Request $request): StreamedResponse
    {
        $tahun = $request->get('tahun', date('Y'));
        $periode = $request->get('periode', date('m'));
        $formatDokumen = in_array($request->get('format_dokumen'), ['manual', 'srikandi'])
            ? $request->get('format_dokumen')
            : 'srikandi';
        $sifat = in_array($request->get('sifat'), ['Biasa', 'Penting'])
            ? $request->get('sifat')
            : 'Biasa';

        $meta = [
            'format_dokumen'   => $formatDokumen,
            'nomor_nota'       => $request->get('nomor_nota'),
            'tanggal_nota'     => $request->get('tanggal_nota', date('Y-m-d')),
            'kepada'           => $request->get('kepada', 'Kepala Dinas Perhubungan Kota Cirebon'),
            'sifat'            => $sifat,
            'hal'              => $request->get('hal'),
            'jabatan_pengirim' => $request->get('jabatan_pengirim', 'Kepala UPT Penerangan Jalan Umum Dinas Perhubungan Kota Cirebon'),
            'nama_pengirim'    => $request->get('nama_pengirim', 'SURYA AGUNG HERMAWAN, ST., MT'),
            'pangkat_pengirim' => $request->get('pangkat_pengirim', 'Pembina IV/a'),
            'nip_pengirim'     => $request->get('nip_pengirim', '19770421 201001 1 004'),
        ];

        return $this->wordExportService->generateNotaDinasBulananWord($tahun, $periode, $meta);
    }

    public function exportLaporanPemakaian(Request $request): StreamedResponse
    {
        $filters = $request->only(['barang_id', 'tanggal_awal', 'tanggal_akhir']);
        return $this->excelExportService->exportLaporanPemakaian($filters);
    }

    /**
     * Endpoint API JSON untuk pratinjau data ekspor Excel sebelum diunduh.
     */
    public function previewExport(Request $request)
    {
        $exportUrl = $request->get('url');
        $params = $request->all();

        // Deteksi jenis ekspor dari parameter 'type' atau analisis path 'url'
        $type = $request->get('type');
        if (!$type && $exportUrl) {
            $parsed = parse_url($exportUrl);
            $path = $parsed['path'] ?? '';
            if (isset($parsed['query'])) {
                parse_str($parsed['query'], $urlParams);
                $params = array_merge($urlParams, $params);
            }

            if (str_contains($path, '/barang/export')) $type = 'barang';
            elseif (str_contains($path, '/mutasi-barang/export')) $type = 'mutasi-barang';
            elseif (str_contains($path, '/titik-pju/export')) $type = 'titik-pju';
            elseif (str_contains($path, '/pengaduan/export')) $type = 'pengaduan';
            elseif (str_contains($path, '/teknisi/export')) $type = 'teknisi';
            elseif (str_contains($path, '/surat-tugas/export')) $type = 'surat-tugas';
            elseif (str_contains($path, '/laporan/pengaduan/export')) $type = 'laporan-pengaduan';
            elseif (str_contains($path, '/laporan/barang/export')) $type = 'laporan-barang';
            elseif (str_contains($path, '/laporan/pekerjaan/export')) $type = 'laporan-pekerjaan';
            elseif (str_contains($path, '/laporan/harian/export')) $type = 'laporan-harian';
            elseif (str_contains($path, '/laporan/mingguan/export')) $type = 'laporan-mingguan';
            elseif (str_contains($path, '/laporan/bulanan/export')) $type = 'laporan-bulanan';
            elseif (str_contains($path, '/laporan/pemakaian/export')) $type = 'laporan-pemakaian';
        }

        if (!$type) {
            $type = 'pengaduan';
        }

        $preview = $this->excelExportService->getExportPreview($type, $params);
        $preview['download_url'] = $exportUrl ?: url()->previous();

        return response()->json($preview);
    }
}
