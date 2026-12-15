<?php

namespace App\Services;

use App\Models\Pengadaan;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use PhpOffice\PhpWord\TemplateProcessor;

class NotaDinasDocumentService
{
    /**
     * Susun array $meta dan $items dari record Pengadaan tersimpan agar konsisten
     * dengan template HTML/PDF/Word Nota Dinas.
     */
    public function buildFromPengadaan(Pengadaan $pengadaan, ?string $overrideFormat = null): array
    {
        $pengadaan->loadMissing(['items.barang', 'dibuatOleh', 'disetujuiOleh']);

        $formatDokumen = in_array($overrideFormat, ['manual', 'srikandi'])
            ? $overrideFormat
            : (in_array($pengadaan->format_dokumen, ['manual', 'srikandi']) ? $pengadaan->format_dokumen : 'manual');

        $meta = [
            'format_dokumen'     => $formatDokumen,
            'nomor_nota'         => $pengadaan->nomor_surat ?? '',
            'tanggal_nota'       => $pengadaan->tanggal ? $pengadaan->tanggal->format('Y-m-d') : now()->toDateString(),
            'perihal'            => $pengadaan->perihal ?: 'Permohonan Pengambilan Material / Suku Cadang Lampu PJU',
            'kepada'             => $pengadaan->kepada ?: 'Kepala Dinas Perhubungan Kota Cirebon',
            'dari'               => $pengadaan->dari ?: 'Kepala UPT Penerangan Jalan Umum',
            'sifat'              => $pengadaan->sifat ?: 'Biasa',
            'alasan'             => $pengadaan->keterangan ?: 'Sehubungan dengan tingginya intensitas perbaikan lampu penerangan jalan umum di Kota Cirebon dan persediaan di Gudang UPT menipis, bersama ini kami mengajukan permohonan material suku cadang PJU dari Kantor Bima sebagai berikut:',
            'jabatan_kepala_upt' => $pengadaan->jabatan_kepala_upt ?: 'Kepala UPT Penerangan Jalan Umum Dinas Perhubungan Kota Cirebon',
            'nama_kepala_upt'    => $pengadaan->nama_kepala_upt ?: 'SURYA AGUNG HERMAWAN, ST., MT',
            'pangkat_kepala_upt' => $pengadaan->pangkat_kepala_upt ?: 'Pembina IV/a',
            'nip_kepala_upt'     => $pengadaan->nip_kepala_upt ?: '19770421 201001 1 004',
        ];

        $items = [];
        foreach ($pengadaan->items as $item) {
            if (!$item->barang) {
                continue;
            }
            $items[] = [
                'barang'     => $item->barang,
                'jumlah'     => (float) $item->volume_diminta,
                'satuan'     => $item->barang->satuan ?? '-',
                'stok_bima'  => $item->barang->stok_bima ?? 0,
                'keterangan' => $item->keterangan ?: 'Kebutuhan pemeliharaan PJU',
            ];
        }

        return [$meta, $items];
    }

    /**
     * Render preview HTML Nota Dinas di browser.
     */
    public function renderPreview(array $meta, array $items)
    {
        $isPdf = false;
        return view('upt.barang.nota_dinas_cetak', compact('meta', 'items', 'isPdf'));
    }

    /**
     * Render dokumen PDF Nota Dinas (download atau stream).
     */
    public function renderPdf(array $meta, array $items, string $mode = 'download')
    {
        $isPdf = true;
        $safeNomor = preg_replace('/[^A-Za-z0-9_-]/', '_', ($meta['nomor_nota'] ?? '') ?: 'nota_dinas');
        $suffix = ($meta['format_dokumen'] ?? 'manual') === 'srikandi' ? '_SRIKANDI' : '';
        $fileName = 'Nota_Dinas_Permintaan_Barang_' . $safeNomor . $suffix . '.pdf';

        $pdf = Pdf::loadView('upt.barang.nota_dinas_cetak', compact('meta', 'items', 'isPdf'))
            ->setPaper('a4', 'portrait');

        return $mode === 'stream' ? $pdf->stream($fileName) : $pdf->download($fileName);
    }

    /**
     * Render dokumen Word (.docx) Nota Dinas memakai TemplateProcessor.
     */
    public function renderWord(array $meta, array $items)
    {
        $templatePath = storage_path('app/templates/nota-dinas.docx');
        if (!file_exists($templatePath)) {
            return back()->with('error', 'File template nota-dinas.docx tidak ditemukan di storage/app/templates/.');
        }

        $templateProcessor = new TemplateProcessor($templatePath);

        $isSrikandi = ($meta['format_dokumen'] ?? 'manual') === 'srikandi';
        $tanggalFormat = Carbon::parse($meta['tanggal_nota'])->translatedFormat('d F Y');

        $templateProcessor->setValue('kepada', $meta['kepada']);
        $templateProcessor->setValue('dari', $isSrikandi ? '${nama_pengirim}' : $meta['dari']);
        $templateProcessor->setValue('sifat', $meta['sifat'] ?? 'Biasa');
        $templateProcessor->setValue('perihal', $meta['perihal']);
        $templateProcessor->setValue('alasan', $meta['alasan']);

        if (!$isSrikandi) {
            $templateProcessor->setValue('nomor_naskah', ($meta['nomor_nota'] ?? '') ?: '-');
            $templateProcessor->setValue('tanggal_naskah', $tanggalFormat);
            $templateProcessor->setValue('jabatan_pengirim', $meta['jabatan_kepala_upt'] ?: '');
            $templateProcessor->setValue('ttd', '');
            $templateProcessor->setValue('nama_pengirim', $meta['nama_kepala_upt'] ?: '');
            $templateProcessor->setValue('pangkat_pengirim', $meta['pangkat_kepala_upt'] ?: '');
            $templateProcessor->setValue('nip_pengirim', $meta['nip_kepala_upt'] ? ('NIP. ' . $meta['nip_kepala_upt']) : '');
        }

        $templateProcessor->cloneRow('no', count($items));
        foreach ($items as $idx => $it) {
            $rowNum = $idx + 1;
            $templateProcessor->setValue("no#{$rowNum}", $rowNum);
            $templateProcessor->setValue("nama_barang#{$rowNum}", $it['barang']->nama_barang ?? '-');
            $templateProcessor->setValue("kode_barang#{$rowNum}", $it['barang']->kode_barang ?? '-');
            $templateProcessor->setValue("jumlah#{$rowNum}", number_format($it['jumlah'], 0, ',', '.'));
            $templateProcessor->setValue("satuan#{$rowNum}", $it['satuan'] ?? '-');
            $templateProcessor->setValue("keterangan#{$rowNum}", $it['keterangan'] ?? '-');
        }

        $tmpDir = storage_path('app/tmp');
        if (!is_dir($tmpDir)) {
            mkdir($tmpDir, 0755, true);
        }

        $safeSuffix = $isSrikandi
            ? 'SRIKANDI_' . date('Ymd')
            : preg_replace('/[^A-Za-z0-9_-]/', '_', ($meta['nomor_nota'] ?? '') ?: 'nota_dinas');
        $fileName = 'Nota_Dinas_Permintaan_Barang_' . $safeSuffix . '.docx';
        $tempPath = $tmpDir . '/' . uniqid('nota_dinas_', true) . '.docx';

        $templateProcessor->saveAs($tempPath);

        return response()->download($tempPath, $fileName, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        ])->deleteFileAfterSend(true);
    }
}
