<?php

namespace App\Services;

use App\Models\SuratTugas;
use App\Models\Pengaduan;
use App\Models\LaporanPengerjaan;
use App\Models\MutasiBarang;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\SimpleType\Jc;
use PhpOffice\PhpWord\SimpleType\JcTable;
use Symfony\Component\HttpFoundation\StreamedResponse;

class WordExportService
{
    /**
     * Menghasilkan dokumen Word (.docx) resmi untuk Surat Tugas.
     */
    public function generateSuratTugas(SuratTugas $suratTugas, string $format = 'manual'): StreamedResponse
    {
        $isSrikandi = ($format === 'srikandi');
        $phpWord = new PhpWord();

        // Pengaturan Font Default
        $phpWord->setDefaultFontName('Times New Roman');
        $phpWord->setDefaultFontSize(11);

        // Pengaturan Halaman A4 dengan Margin Standar Dokumen Kedinasan
        $section = $phpWord->addSection([
            'paperSize'    => 'A4',
            'marginTop'    => 1134, // ~2.0 cm
            'marginBottom' => 1134, // ~2.0 cm
            'marginLeft'   => 1417, // ~2.5 cm
            'marginRight'  => 1134, // ~2.0 cm
        ]);

        // Style Paragraf & Teks
        $centerAlign = ['alignment' => Jc::CENTER, 'spaceAfter' => 0, 'spaceBefore' => 0];
        $justifyAlign = ['alignment' => Jc::BOTH, 'spaceAfter' => 120, 'lineHeight' => 1.3];

        /* =========================================================================
         * 1. KOP SURAT RESMI
         * ========================================================================= */
        $kopTable = $section->addTable([
            'alignment'   => JcTable::CENTER,
            'cellMargin'  => 0,
            'borderBottomSize' => 18,
            'borderBottomColor' => '000000',
        ]);

        $kopRow = $kopTable->addRow();

        // Kolom Logo (Kiri)
        $logoCell = $kopRow->addCell(1300, ['valign' => 'center']);
        $logoPath = \App\Support\PrintLogo::path();
        if ($logoPath && file_exists($logoPath)) {
            $logoCell->addImage($logoPath, [
                'width'            => 60,
                'height'           => 60,
                'alignment'        => Jc::CENTER,
                'wrappingStyle'    => 'inline',
            ]);
        }

        // Kolom Teks Instansi (Tengah)
        $textCell = $kopRow->addCell(8200, ['valign' => 'center']);
        $textCell->addText('PEMERINTAH KOTA CIREBON', ['bold' => true, 'size' => 13, 'name' => 'Times New Roman'], $centerAlign);
        $textCell->addText('DINAS PERHUBUNGAN', ['bold' => true, 'size' => 15, 'name' => 'Times New Roman'], $centerAlign);
        $textCell->addText('UPT PENERANGAN JALAN UMUM', ['bold' => true, 'size' => 12, 'name' => 'Times New Roman'], $centerAlign);
        $textCell->addText('Jl. Dukuh Semar No.9, Drajat, Kec. Kesambi, Kota Cirebon, Jawa Barat 45133', ['size' => 9, 'name' => 'Times New Roman'], $centerAlign);

        // Garis Pembatas Kop
        $section->addTextBreak(1);

        /* =========================================================================
         * 2. JUDUL SURAT
         * ========================================================================= */
        $section->addText('SURAT TUGAS', ['bold' => true, 'underline' => 'single', 'size' => 14, 'name' => 'Times New Roman'], $centerAlign);
        $nomorSuratText = $isSrikandi ? '${nomor_naskah}' : $suratTugas->nomor_surat;
        $section->addText('Nomor: ' . $nomorSuratText, ['size' => 11, 'name' => 'Times New Roman'], ['alignment' => Jc::CENTER, 'spaceAfter' => 240]);

        /* =========================================================================
         * 3. KALIMAT PEMBUKA
         * ========================================================================= */
        $section->addText(
            'Kepala UPT Penerangan Jalan Umum Dinas Perhubungan Kota Cirebon, dengan ini menugaskan kepada personel berikut:',
            ['size' => 11, 'name' => 'Times New Roman'],
            $justifyAlign
        );

        /* =========================================================================
         * 4. TABEL PERSONEL TEKNISI
         * ========================================================================= */
        $tableStyle = [
            'borderSize' => 6,
            'borderColor' => '000000',
            'cellMargin' => 80,
            'alignment' => JcTable::CENTER,
        ];
        $headerCellStyle = ['bgColor' => 'F1F5F9', 'valign' => 'center'];
        $headerTextStyle = ['bold' => true, 'size' => 10, 'name' => 'Times New Roman'];
        $bodyTextStyle   = ['size' => 10, 'name' => 'Times New Roman'];

        $teknisiTable = $section->addTable($tableStyle);
        $tRow = $teknisiTable->addRow(360);
        $tRow->addCell(800, $headerCellStyle)->addText('No', $headerTextStyle, ['alignment' => Jc::CENTER]);
        $tRow->addCell(5500, $headerCellStyle)->addText('Nama Teknisi', $headerTextStyle, ['alignment' => Jc::LEFT]);
        $tRow->addCell(2700, $headerCellStyle)->addText('Tim', $headerTextStyle, ['alignment' => Jc::CENTER]);

        $teknisis = $suratTugas->teknisis;
        if ($teknisis->count() > 0) {
            foreach ($teknisis as $index => $teknisi) {
                $bRow = $teknisiTable->addRow(320);
                $bRow->addCell(800)->addText($index + 1, $bodyTextStyle, ['alignment' => Jc::CENTER]);
                $bRow->addCell(5500)->addText($teknisi->nama ?? $teknisi->user?->name, $bodyTextStyle, ['alignment' => Jc::LEFT]);
                $bRow->addCell(2700)->addText('Tim ' . ucfirst($suratTugas->tim), $bodyTextStyle, ['alignment' => Jc::CENTER]);
            }
        } else {
            $bRow = $teknisiTable->addRow(320);
            $bRow->addCell(9000, ['gridSpan' => 3])->addText('Belum ada teknisi yang ditugaskan.', $bodyTextStyle, ['alignment' => Jc::CENTER]);
        }

        $section->addTextBreak(1);

        /* =========================================================================
         * 5. KALIMAT URAIAN TUGAS
         * ========================================================================= */
        $section->addText(
            'Untuk melaksanakan pemeriksaan, perbaikan, dan/atau pemeliharaan Penerangan Jalan Umum (PJU) berdasarkan laporan pengaduan berikut:',
            ['size' => 11, 'name' => 'Times New Roman'],
            $justifyAlign
        );

        /* =========================================================================
         * 6. TABEL PENGADUAN TERKAIT
         * ========================================================================= */
        $aduanTable = $section->addTable($tableStyle);
        $aRow = $aduanTable->addRow(360);
        $aRow->addCell(600, $headerCellStyle)->addText('No', $headerTextStyle, ['alignment' => Jc::CENTER]);
        $aRow->addCell(2400, $headerCellStyle)->addText('Pelapor / Kecamatan', $headerTextStyle, ['alignment' => Jc::LEFT]);
        $aRow->addCell(3000, $headerCellStyle)->addText('Lokasi', $headerTextStyle, ['alignment' => Jc::LEFT]);
        $aRow->addCell(3000, $headerCellStyle)->addText('Uraian Gangguan', $headerTextStyle, ['alignment' => Jc::LEFT]);

        $pengaduans = $suratTugas->pengaduans;
        if ($pengaduans->count() > 0) {
            foreach ($pengaduans as $index => $pengaduan) {
                $bRow = $aduanTable->addRow(320);
                $bRow->addCell(600)->addText($index + 1, $bodyTextStyle, ['alignment' => Jc::CENTER]);
                $cellPelapor = $bRow->addCell(2400);
                $cellPelapor->addText($pengaduan->nama_pelapor, $bodyTextStyle);
                $cellPelapor->addText('(' . $pengaduan->kecamatan . ')', ['size' => 9, 'italic' => true, 'name' => 'Times New Roman']);
                $bRow->addCell(3000)->addText($pengaduan->lokasi, $bodyTextStyle);
                $bRow->addCell(3000)->addText($pengaduan->uraian_gangguan, $bodyTextStyle);
            }
        } else {
            $bRow = $aduanTable->addRow(320);
            $bRow->addCell(9000, ['gridSpan' => 4])->addText('Tidak ada data aduan terlampir.', $bodyTextStyle, ['alignment' => Jc::CENTER]);
        }

        $section->addTextBreak(1);

        /* =========================================================================
         * 7. KALIMAT PENUTUP
         * ========================================================================= */
        $section->addText(
            'Agar melaksanakan tugas ini dengan penuh tanggung jawab, disiplin, dan melaporkan hasilnya kepada Kepala UPT PJU Dinas Perhubungan Kota Cirebon.',
            ['size' => 11, 'name' => 'Times New Roman'],
            $justifyAlign
        );

        $section->addTextBreak(1);

        /* =========================================================================
         * 8. BLOK TANDA TANGAN
         * ========================================================================= */
        $ttdTable = $section->addTable(['alignment' => JcTable::END, 'borderSize' => 0, 'cellMargin' => 0]);
        $ttdRow = $ttdTable->addRow();
        $ttdCell = $ttdRow->addCell(4200);

        if ($isSrikandi) {
            $ttdCell->addText('Cirebon, ${tanggal_naskah}', $bodyTextStyle, ['alignment' => Jc::CENTER]);
            $ttdCell->addText('${jabatan_pengirim}', ['bold' => true, 'size' => 10, 'name' => 'Times New Roman'], ['alignment' => Jc::CENTER]);
            $ttdCell->addTextBreak(1);
            $ttdCell->addText('${ttd}', $bodyTextStyle, ['alignment' => Jc::CENTER]);
            $ttdCell->addTextBreak(1);
            $ttdCell->addText('${nama_pengirim}', ['bold' => true, 'underline' => 'single', 'size' => 10, 'name' => 'Times New Roman'], ['alignment' => Jc::CENTER]);
            $ttdCell->addText('${pangkat_pengirim}', ['size' => 10, 'name' => 'Times New Roman'], ['alignment' => Jc::CENTER]);
            $ttdCell->addText('${nip_pengirim}', $bodyTextStyle, ['alignment' => Jc::CENTER]);
        } else {
            $tanggalFormat = Carbon::parse($suratTugas->tanggal)->translatedFormat('d F Y');
            $ttdCell->addText("Cirebon, {$tanggalFormat}", $bodyTextStyle, ['alignment' => Jc::CENTER]);
            $ttdCell->addText('Kepala UPT Penerangan Jalan Umum', ['bold' => true, 'size' => 10, 'name' => 'Times New Roman'], ['alignment' => Jc::CENTER]);
            $ttdCell->addText('Dinas Perhubungan Kota Cirebon,', ['bold' => true, 'size' => 10, 'name' => 'Times New Roman'], ['alignment' => Jc::CENTER]);
            $ttdCell->addTextBreak(3);
            $ttdCell->addText('SURYA AGUNG HERMAWAN, ST., MT', ['bold' => true, 'underline' => 'single', 'size' => 10, 'name' => 'Times New Roman'], ['alignment' => Jc::CENTER]);
            $ttdCell->addText('Pembina IV/a', ['size' => 10, 'name' => 'Times New Roman'], ['alignment' => Jc::CENTER]);
            $ttdCell->addText('NIP. 19770421 201001 1 004', $bodyTextStyle, ['alignment' => Jc::CENTER]);
        }

        // Output File
        $safeNomor = preg_replace('/[^A-Za-z0-9._-]+/', '-', $suratTugas->nomor_surat);
        $filename = $isSrikandi ? "surat-tugas-srikandi-{$safeNomor}.docx" : "surat-tugas-{$safeNomor}.docx";

        return response()->streamDownload(function () use ($phpWord) {
            $objWriter = IOFactory::createWriter($phpWord, 'Word2007');
            $objWriter->save('php://output');
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'Cache-Control' => 'max-age=0',
        ]);
    }

    /**
     * Menghasilkan dokumen Word (.docx) Nota Dinas resmi Laporan Bulanan / Triwulan (Format SRIKANDI).
     */
    public function generateNotaDinasBulananWord(string $tahun, string $periode, array $meta = []): StreamedResponse
    {
        $phpWord = new PhpWord();
        $phpWord->setDefaultFontName('Times New Roman');
        $phpWord->setDefaultFontSize(11);

        $isQuarter = in_array($periode, ['Q1', 'Q2', 'Q3', 'Q4']);
        if ($isQuarter) {
            $quarterMap = [
                'Q1' => [1, 2, 3],
                'Q2' => [4, 5, 6],
                'Q3' => [7, 8, 9],
                'Q4' => [10, 11, 12],
            ];
            $months = $quarterMap[$periode];
            $namaBulan = 'Triwulan ' . str_replace('Q', '', $periode) . ' ' . $tahun;
        } else {
            $months = [(int)$periode];
            $namaBulan = Carbon::createFromDate($tahun, (int)$periode, 1)->translatedFormat('F Y');
        }

        // Ambil Data yang Sinkron dengan Laporan Bulanan
        $pengaduans = Pengaduan::whereYear('created_at', $tahun)
            ->whereIn(DB::raw('MONTH(created_at)'), $months)
            ->get();

        $laporanPekerjaan = LaporanPengerjaan::with(['teknisi.user', 'suratTugas', 'barangs', 'pengaduan'])
            ->whereYear('tanggal_kerja', $tahun)
            ->whereIn(DB::raw('MONTH(tanggal_kerja)'), $months)
            ->latest('tanggal_kerja')
            ->get();

        $mutasiMasuk = MutasiBarang::with('barang')->where('jenis', 'masuk')
            ->whereYear('tanggal', $tahun)
            ->whereIn(DB::raw('MONTH(tanggal)'), $months)->get();

        $mutasiKeluar = MutasiBarang::with('barang')->where('jenis', 'keluar')
            ->whereYear('tanggal', $tahun)
            ->whereIn(DB::raw('MONTH(tanggal)'), $months)->get();

        $totalMaterialDipakai = $laporanPekerjaan->sum(function($lap) {
            return $lap->barangs->sum(function($b) {
                return (float) ($b->pivot->jumlah_dipakai ?? 1);
            });
        });

        $materialGrouped = collect();
        foreach ($laporanPekerjaan as $lap) {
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
        $rincianMaterialStr = $materialGrouped->map(fn($m) => "{$m['nama_barang']}: " . number_format($m['jumlah'], 0, ',', '.') . " {$m['satuan']}")->implode(', ');

        $isSrikandi  = ($meta['format_dokumen'] ?? 'manual') === 'srikandi';
        $nomorNota   = $meta['nomor_nota'] ?? ('000.1.2.3/' . date('d') . '/UPT-PJU/' . date('Y'));
        $tanggalNota = $meta['tanggal_nota'] ?? date('Y-m-d');
        $kepada      = $meta['kepada'] ?? 'Kepala Dinas Perhubungan Kota Cirebon';
        $sifat       = in_array($meta['sifat'] ?? 'Biasa', ['Biasa', 'Penting']) ? $meta['sifat'] : 'Biasa';
        $hal         = $meta['hal'] ?? ('Laporan ' . ($isQuarter ? 'Triwulan' : 'Bulanan') . ' Hasil Pemeliharaan dan Perbaikan PJU Periode ' . $namaBulan);
        $jabatanPengirim = $meta['jabatan_pengirim'] ?? 'Kepala UPT Penerangan Jalan Umum Dinas Perhubungan Kota Cirebon';
        $namaPengirim    = $meta['nama_pengirim'] ?? 'SURYA AGUNG HERMAWAN, ST., MT';
        $pangkatPengirim = $meta['pangkat_pengirim'] ?? 'Pembina IV/a';
        $nipPengirim     = $meta['nip_pengirim'] ?? '19770421 201001 1 004';

        // Section 1: Halaman Naskah Nota Dinas (Portrait)
        $section = $phpWord->addSection([
            'paperSize'    => 'A4',
            'marginTop'    => 1134,
            'marginBottom' => 1134,
            'marginLeft'   => 1417,
            'marginRight'  => 1134,
        ]);

        $centerAlign = ['alignment' => Jc::CENTER, 'spaceAfter' => 0, 'spaceBefore' => 0];
        $justifyAlign = ['alignment' => Jc::BOTH, 'spaceAfter' => 100, 'lineHeight' => 1.25];

        // 1. KOP SURAT RESMI
        $kopTable = $section->addTable([
            'alignment'   => JcTable::CENTER,
            'cellMargin'  => 0,
            'borderBottomSize' => 18,
            'borderBottomColor' => '000000',
        ]);
        $kopRow = $kopTable->addRow();
        $logoCell = $kopRow->addCell(1300, ['valign' => 'center']);
        $logoPath = \App\Support\PrintLogo::path();
        if ($logoPath && file_exists($logoPath)) {
            $logoCell->addImage($logoPath, ['width' => 60, 'height' => 60, 'alignment' => Jc::CENTER]);
        }
        $textCell = $kopRow->addCell(8200, ['valign' => 'center']);
        $textCell->addText('PEMERINTAH KOTA CIREBON', ['bold' => true, 'size' => 13, 'name' => 'Times New Roman'], $centerAlign);
        $textCell->addText('DINAS PERHUBUNGAN', ['bold' => true, 'size' => 15, 'name' => 'Times New Roman'], $centerAlign);
        $textCell->addText('UPT PENERANGAN JALAN UMUM', ['bold' => true, 'size' => 12, 'name' => 'Times New Roman'], $centerAlign);
        $textCell->addText('Jl. Dukuh Semar No.9, Drajat, Kec. Kesambi, Kota Cirebon, Jawa Barat 45133', ['size' => 9, 'name' => 'Times New Roman'], $centerAlign);

        $section->addTextBreak(1);

        // 2. JUDUL NOTA DINAS
        $section->addText('NOTA DINAS', ['bold' => true, 'underline' => 'single', 'size' => 14, 'name' => 'Times New Roman'], $centerAlign);
        $section->addText('Nomor : ' . ($isSrikandi ? '${nomor_naskah}' : $nomorNota), ['size' => 11, 'name' => 'Times New Roman'], ['alignment' => Jc::CENTER, 'spaceAfter' => 180]);

        // 3. TABEL METADATA NOTA DINAS
        $metaTable = $section->addTable(['alignment' => JcTable::CENTER, 'borderSize' => 0, 'cellMargin' => 30]);
        $metaRows = [
            ['Kepada Yth.', ': ' . $kepada],
            ['Dari', ': ' . ($isSrikandi ? '${nama_pengirim}' : ($meta['dari'] ?? 'Kepala UPT Penerangan Jalan Umum'))],
            ['Tanggal', ': ' . ($isSrikandi ? '${tanggal_naskah}' : Carbon::parse($tanggalNota)->translatedFormat('d F Y'))],
            ['Sifat', ': ' . $sifat],
            ['Lampiran', ': 1 (satu) Berkas'],
            ['Hal', ': ' . $hal],
        ];
        foreach ($metaRows as $row) {
            $r = $metaTable->addRow(280);
            $r->addCell(1800)->addText($row[0], ['bold' => ($row[0] === 'Hal' || $row[0] === 'Kepada Yth.'), 'size' => 11, 'name' => 'Times New Roman']);
            $r->addCell(7500)->addText($row[1], ['bold' => ($row[0] === 'Hal' || $row[0] === 'Kepada Yth.'), 'size' => 11, 'name' => 'Times New Roman']);
        }

        $section->addTextBreak(1);

        // 4. ISI NASKAH DINAS
        $section->addText(
            "Dalam rangka pelaksanaan kegiatan pengelolaan, operasional, serta penanganan gangguan Penerangan Jalan Umum (PJU) di wilayah Kota Cirebon, bersama ini kami sampaikan laporan realisasi kinerja UPT PJU periode {$namaBulan} sebagai berikut:",
            ['size' => 11, 'name' => 'Times New Roman'],
            $justifyAlign
        );

        $ringkasanTable = $section->addTable(['alignment' => JcTable::CENTER, 'borderSize' => 0, 'cellMargin' => 40]);
        $ringkasanItems = [
            ['1.', 'Total Pengaduan Masyarakat Diterima', ': ' . $pengaduans->count() . ' Pengaduan (' . $pengaduans->where('status', 'selesai')->count() . ' Selesai)'],
            ['2.', 'Realisasi Pekerjaan Perbaikan Teknis', ': ' . $laporanPekerjaan->count() . ' Kegiatan / Titik Lokasi'],
            ['3.', 'Total Volume Material / Komponen Terpakai', ': ' . number_format($totalMaterialDipakai, 0, ',', '.') . ' Item' . ($rincianMaterialStr ? ' (' . $rincianMaterialStr . ')' : '')],
            ['4.', 'Mutasi Logistik Barang Masuk', ': ' . $mutasiMasuk->count() . ' Transaksi (Total +' . number_format($mutasiMasuk->sum('jumlah'), 0, ',', '.') . ')'],
            ['5.', 'Mutasi Logistik Barang Keluar', ': ' . $mutasiKeluar->count() . ' Transaksi (Total -' . number_format($mutasiKeluar->sum('jumlah'), 0, ',', '.') . ')'],
        ];
        foreach ($ringkasanItems as $item) {
            $r = $ringkasanTable->addRow(280);
            $r->addCell(400)->addText($item[0], ['size' => 10.5, 'name' => 'Times New Roman']);
            $r->addCell(4000)->addText($item[1], ['bold' => true, 'size' => 10.5, 'name' => 'Times New Roman']);
            $r->addCell(4800)->addText($item[2], ['size' => 10.5, 'name' => 'Times New Roman']);
        }

        $section->addTextBreak(1);
        $section->addText(
            'Rincian rekapitulasi data teknis pelaksanaan pengerjaan, titik pengaduan, daftar pemakaian barang logistik, serta dokumentasi foto pengerjaan terlampir secara lengkap dalam naskah ini.',
            ['size' => 11, 'name' => 'Times New Roman'],
            $justifyAlign
        );
        $section->addText(
            'Demikian Nota Dinas ini disampaikan sebagai bahan pertanggungjawaban pelaksanaan tugas dinas dan bahan evaluasi pimpinan. Atas perhatian serta arahan Bapak, kami haturkan terima kasih.',
            ['size' => 11, 'name' => 'Times New Roman'],
            $justifyAlign
        );

        $section->addTextBreak(1);

        // 5. TANDA TANGAN KEPALA UPT
        $ttdTable = $section->addTable(['alignment' => JcTable::END, 'borderSize' => 0, 'cellMargin' => 0]);
        $ttdRow = $ttdTable->addRow();
        $ttdCell = $ttdRow->addCell(4500);
        if ($isSrikandi) {
            $ttdCell->addText('${jabatan_pengirim}', ['bold' => true, 'size' => 10.5, 'name' => 'Times New Roman'], ['alignment' => Jc::CENTER]);
            $ttdCell->addTextBreak(1);
            $ttdCell->addText('${ttd}', ['size' => 10.5, 'name' => 'Times New Roman'], ['alignment' => Jc::CENTER]);
            $ttdCell->addTextBreak(1);
            $ttdCell->addText('${nama_pengirim}', ['bold' => true, 'underline' => 'single', 'size' => 11, 'name' => 'Times New Roman'], ['alignment' => Jc::CENTER]);
            $ttdCell->addText('${pangkat_pengirim}', ['size' => 10, 'name' => 'Times New Roman'], ['alignment' => Jc::CENTER]);
            $ttdCell->addText('${nip_pengirim}', ['size' => 10, 'name' => 'Times New Roman'], ['alignment' => Jc::CENTER]);
        } else {
            $ttdCell->addText($jabatanPengirim, ['bold' => true, 'size' => 10.5, 'name' => 'Times New Roman'], ['alignment' => Jc::CENTER]);
            $ttdCell->addTextBreak(3);
            $ttdCell->addText($namaPengirim, ['bold' => true, 'underline' => 'single', 'size' => 11, 'name' => 'Times New Roman'], ['alignment' => Jc::CENTER]);
            if (!empty($pangkatPengirim)) {
                $ttdCell->addText($pangkatPengirim, ['size' => 10, 'name' => 'Times New Roman'], ['alignment' => Jc::CENTER]);
            }
            if (!empty($nipPengirim)) {
                $ttdCell->addText('NIP. ' . $nipPengirim, ['size' => 10, 'name' => 'Times New Roman'], ['alignment' => Jc::CENTER]);
            }
        }

        // TEMBUSAN
        $section->addTextBreak(1);
        $section->addText('Tembusan disampaikan kepada:', ['bold' => true, 'underline' => 'single', 'size' => 9.5, 'name' => 'Times New Roman']);
        $section->addText('1. Yth. Sekretaris Dinas Perhubungan Kota Cirebon;', ['size' => 9.5, 'name' => 'Times New Roman']);
        $section->addText('2. Pertinggal / Arsip.', ['size' => 9.5, 'name' => 'Times New Roman']);

        /* =========================================================================
         * HALAMAN 2: LAMPIRAN REKAPITULASI RESMI
         * ========================================================================= */
        $section->addPageBreak();

        // Header Lampiran
        $secTable = [
            'borderSize' => 6,
            'borderColor' => '000000',
            'cellMargin' => 60,
            'alignment' => JcTable::CENTER,
        ];
        $hCell = ['bgColor' => 'E2E8F0', 'valign' => 'center'];
        $hText = ['bold' => true, 'size' => 9, 'name' => 'Times New Roman'];
        $bText = ['size' => 8.5, 'name' => 'Times New Roman'];

        $section->addText("LAMPIRAN NOTA DINAS", ['bold' => true, 'size' => 11, 'name' => 'Times New Roman'], ['alignment' => Jc::RIGHT]);
        $section->addText("Nomor   : " . ($isSrikandi ? '${nomor_naskah}' : $nomorNota), ['size' => 9.5, 'name' => 'Times New Roman'], ['alignment' => Jc::RIGHT]);
        $section->addText("Tanggal : " . ($isSrikandi ? '${tanggal_naskah}' : Carbon::parse($tanggalNota)->translatedFormat('d F Y')), ['size' => 9.5, 'name' => 'Times New Roman'], ['alignment' => Jc::RIGHT]);
        $section->addText("Perihal : {$hal}", ['size' => 9.5, 'name' => 'Times New Roman'], ['alignment' => Jc::RIGHT]);
        $section->addTextBreak(1);

        // A. REKAPITULASI PENGADUAN
        $section->addText('A. REKAPITULASI PENGADUAN MASYARAKAT (' . strtoupper($namaBulan) . ')', ['bold' => true, 'size' => 11, 'name' => 'Times New Roman']);
        $aduanTab = $section->addTable($secTable);
        $rA = $aduanTab->addRow(300);
        $rA->addCell(800, $hCell)->addText('No', $hText, ['alignment' => Jc::CENTER]);
        $rA->addCell(5500, $hCell)->addText('Status Pengaduan', $hText);
        $rA->addCell(2700, $hCell)->addText('Volume / Jumlah', $hText, ['alignment' => Jc::CENTER]);

        $statusMap = [
            'baru' => 'Baru (Menunggu Verifikasi)',
            'diverifikasi' => 'Diverifikasi',
            'ditugaskan' => 'Ditugaskan ke Teknisi',
            'dikerjakan' => 'Sedang Dikerjakan',
            'selesai' => 'Selesai Penanganan',
            'ditolak' => 'Ditolak'
        ];
        $noA = 1;
        foreach ($statusMap as $k => $label) {
            $r = $aduanTab->addRow(280);
            $r->addCell(800)->addText($noA++, $bText, ['alignment' => Jc::CENTER]);
            $r->addCell(5500)->addText($label, $bText);
            $r->addCell(2700)->addText($pengaduans->where('status', $k)->count() . ' Laporan', $bText, ['alignment' => Jc::CENTER]);
        }
        $rTotalA = $aduanTab->addRow(300);
        $rTotalA->addCell(6300, ['gridSpan' => 2, 'bgColor' => 'F1F5F9'])->addText('Total Pengaduan Masuk Periode Ini', ['bold' => true, 'size' => 9.5, 'name' => 'Times New Roman'], ['alignment' => Jc::RIGHT]);
        $rTotalA->addCell(2700, ['bgColor' => 'F1F5F9'])->addText($pengaduans->count() . ' Laporan', ['bold' => true, 'size' => 9.5, 'name' => 'Times New Roman'], ['alignment' => Jc::CENTER]);

        $section->addTextBreak(1);

        // B. REKAPITULASI PEKERJAAN LAPANGAN & FOTO BUKTI
        $section->addText('B. REKAPITULASI PEKERJAAN LAPANGAN & DOKUMENTASI BUKTI', ['bold' => true, 'size' => 11, 'name' => 'Times New Roman']);
        $pekTab = $section->addTable($secTable);
        $rP = $pekTab->addRow(320);
        $rP->addCell(500, $hCell)->addText('No', $hText, ['alignment' => Jc::CENTER]);
        $rP->addCell(1200, $hCell)->addText('Tanggal', $hText, ['alignment' => Jc::CENTER]);
        $rP->addCell(1800, $hCell)->addText('Teknisi', $hText);
        $rP->addCell(2200, $hCell)->addText('Uraian Perbaikan', $hText);
        $rP->addCell(1500, $hCell)->addText('Lokasi', $hText);
        $rP->addCell(1400, $hCell)->addText('Material Terpakai', $hText);
        $rP->addCell(1000, $hCell)->addText('Foto Bukti', $hText, ['alignment' => Jc::CENTER]);
        $rP->addCell(900, $hCell)->addText('Status', $hText, ['alignment' => Jc::CENTER]);

        if ($laporanPekerjaan->count() > 0) {
            foreach ($laporanPekerjaan as $i => $lp) {
                $r = $pekTab->addRow(300);
                $r->addCell(500)->addText($i + 1, $bText, ['alignment' => Jc::CENTER]);
                $r->addCell(1200)->addText($lp->tanggal_kerja ? Carbon::parse($lp->tanggal_kerja)->format('d/m/Y') : '-', $bText, ['alignment' => Jc::CENTER]);
                $r->addCell(1800)->addText($lp->teknisi?->user?->name ?? '-', $bText);
                $r->addCell(2200)->addText(Str::limit($lp->uraian_perbaikan ?? $lp->keterangan ?? '-', 60), $bText);
                $r->addCell(1500)->addText(Str::limit($lp->pengaduan?->lokasi ?? $lp->lokasi ?? '-', 45), $bText);

                // Material
                $matText = $lp->barangs->map(fn($b) => "{$b->nama_barang} (" . (int)($b->pivot->jumlah_dipakai ?? 1) . " {$b->satuan})")->implode(', ');
                $r->addCell(1400)->addText($matText ?: '-', ['size' => 8, 'name' => 'Times New Roman']);

                // Foto Bukti
                $cellFoto = $r->addCell(1000);
                $fotoPath = $lp->foto_bukti ? public_path('storage/' . $lp->foto_bukti) : null;
                if ($fotoPath && file_exists($fotoPath)) {
                    try {
                        $cellFoto->addImage($fotoPath, ['width' => 40, 'height' => 40, 'alignment' => Jc::CENTER]);
                    } catch (\Exception $e) {
                        $cellFoto->addText('Foto Ada', ['size' => 7.5, 'name' => 'Times New Roman'], ['alignment' => Jc::CENTER]);
                    }
                } else {
                    $cellFoto->addText('-', $bText, ['alignment' => Jc::CENTER]);
                }

                $r->addCell(900)->addText('Selesai', ['bold' => true, 'size' => 8, 'color' => '16A34A', 'name' => 'Times New Roman'], ['alignment' => Jc::CENTER]);
            }
        } else {
            $r = $pekTab->addRow(300);
            $r->addCell(10500, ['gridSpan' => 8])->addText('Tidak ada data laporan pekerjaan pada periode ini.', $bText, ['alignment' => Jc::CENTER]);
        }

        $section->addTextBreak(1);

        // C. REKAPITULASI BARANG KELUAR / TERPAKAI
        $section->addText('C. REKAPITULASI BARANG KELUAR / PEMAKAIAN LAPANGAN (' . $mutasiKeluar->count() . ' Transaksi)', ['bold' => true, 'size' => 11, 'name' => 'Times New Roman']);
        $keluarTab = $section->addTable($secTable);
        $rK = $keluarTab->addRow(300);
        $rK->addCell(600, $hCell)->addText('No', $hText, ['alignment' => Jc::CENTER]);
        $rK->addCell(1500, $hCell)->addText('Tanggal', $hText, ['alignment' => Jc::CENTER]);
        $rK->addCell(4500, $hCell)->addText('Nama Barang', $hText);
        $rK->addCell(1600, $hCell)->addText('Volume', $hText, ['alignment' => Jc::CENTER]);
        $rK->addCell(2300, $hCell)->addText('Keterangan', $hText);

        if ($mutasiKeluar->count() > 0) {
            foreach ($mutasiKeluar as $i => $m) {
                $r = $keluarTab->addRow(280);
                $r->addCell(600)->addText($i + 1, $bText, ['alignment' => Jc::CENTER]);
                $r->addCell(1500)->addText(Carbon::parse($m->tanggal)->format('d/m/Y'), $bText, ['alignment' => Jc::CENTER]);
                $r->addCell(4500)->addText($m->barang?->nama_barang ?? '-', $bText);
                $r->addCell(1600)->addText(number_format($m->jumlah, 0, ',', '.') . ' ' . ($m->barang?->satuan ?? ''), ['bold' => true, 'size' => 8.5, 'name' => 'Times New Roman'], ['alignment' => Jc::CENTER]);
                $r->addCell(2300)->addText(Str::limit($m->keterangan ?? 'Pemakaian lapangan', 35), $bText);
            }
        } else {
            $r = $keluarTab->addRow(280);
            $r->addCell(10500, ['gridSpan' => 5])->addText('Tidak ada catatan mutasi barang keluar pada periode ini.', $bText, ['alignment' => Jc::CENTER]);
        }

        $section->addTextBreak(1);

        // D. REKAPITULASI BARANG MASUK
        $section->addText('D. REKAPITULASI BARANG MASUK (' . $mutasiMasuk->count() . ' Transaksi)', ['bold' => true, 'size' => 11, 'name' => 'Times New Roman']);
        $masukTab = $section->addTable($secTable);
        $rM = $masukTab->addRow(300);
        $rM->addCell(600, $hCell)->addText('No', $hText, ['alignment' => Jc::CENTER]);
        $rM->addCell(1500, $hCell)->addText('Tanggal', $hText, ['alignment' => Jc::CENTER]);
        $rM->addCell(4500, $hCell)->addText('Nama Barang', $hText);
        $rM->addCell(1600, $hCell)->addText('Volume', $hText, ['alignment' => Jc::CENTER]);
        $rM->addCell(2300, $hCell)->addText('Sumber', $hText);

        if ($mutasiMasuk->count() > 0) {
            foreach ($mutasiMasuk as $i => $m) {
                $r = $masukTab->addRow(280);
                $r->addCell(600)->addText($i + 1, $bText, ['alignment' => Jc::CENTER]);
                $r->addCell(1500)->addText(Carbon::parse($m->tanggal)->format('d/m/Y'), $bText, ['alignment' => Jc::CENTER]);
                $r->addCell(4500)->addText($m->barang?->nama_barang ?? '-', $bText);
                $r->addCell(1600)->addText(number_format($m->jumlah, 0, ',', '.') . ' ' . ($m->barang?->satuan ?? ''), ['bold' => true, 'size' => 8.5, 'name' => 'Times New Roman'], ['alignment' => Jc::CENTER]);
                $r->addCell(2300)->addText(strtoupper($m->sumber ?? 'APBD') . ($m->supplier ? ' (' . $m->supplier . ')' : ''), $bText);
            }
        } else {
            $r = $masukTab->addRow(280);
            $r->addCell(10500, ['gridSpan' => 5])->addText('Tidak ada catatan mutasi barang masuk pada periode ini.', $bText, ['alignment' => Jc::CENTER]);
        }

        // Tanda Tangan Lampiran
        $section->addTextBreak(1);
        $ttdSecTab = $section->addTable(['alignment' => JcTable::END, 'borderSize' => 0, 'cellMargin' => 0]);
        $ttdSecRow = $ttdSecTab->addRow();
        $ttdSecCell = $ttdSecRow->addCell(4500);
        if ($isSrikandi) {
            $ttdSecCell->addText('Cirebon, ${tanggal_naskah}', ['size' => 10, 'name' => 'Times New Roman'], ['alignment' => Jc::CENTER]);
            $ttdSecCell->addText('${jabatan_pengirim}', ['bold' => true, 'size' => 10, 'name' => 'Times New Roman'], ['alignment' => Jc::CENTER]);
            $ttdSecCell->addTextBreak(1);
            $ttdSecCell->addText('${ttd}', ['size' => 10, 'name' => 'Times New Roman'], ['alignment' => Jc::CENTER]);
            $ttdSecCell->addTextBreak(1);
            $ttdSecCell->addText('${nama_pengirim}', ['bold' => true, 'underline' => 'single', 'size' => 10.5, 'name' => 'Times New Roman'], ['alignment' => Jc::CENTER]);
            $ttdSecCell->addText('${pangkat_pengirim}', ['size' => 9.5, 'name' => 'Times New Roman'], ['alignment' => Jc::CENTER]);
            $ttdSecCell->addText('${nip_pengirim}', ['size' => 9.5, 'name' => 'Times New Roman'], ['alignment' => Jc::CENTER]);
        } else {
            $ttdSecCell->addText('Cirebon, ' . Carbon::parse($tanggalNota)->translatedFormat('d F Y'), ['size' => 10, 'name' => 'Times New Roman'], ['alignment' => Jc::CENTER]);
            $ttdSecCell->addText($jabatanPengirim, ['bold' => true, 'size' => 10, 'name' => 'Times New Roman'], ['alignment' => Jc::CENTER]);
            $ttdSecCell->addTextBreak(3);
            $ttdSecCell->addText($namaPengirim, ['bold' => true, 'underline' => 'single', 'size' => 10.5, 'name' => 'Times New Roman'], ['alignment' => Jc::CENTER]);
            if (!empty($pangkatPengirim)) {
                $ttdSecCell->addText($pangkatPengirim, ['size' => 9.5, 'name' => 'Times New Roman'], ['alignment' => Jc::CENTER]);
            }
            if (!empty($nipPengirim)) {
                $ttdSecCell->addText('NIP. ' . $nipPengirim, ['size' => 9.5, 'name' => 'Times New Roman'], ['alignment' => Jc::CENTER]);
            }
        }

        // Output File .docx
        $safeBulan = Str::slug($namaBulan);
        $filename = $isSrikandi ? "nota-dinas-srikandi-{$safeBulan}.docx" : "nota-dinas-manual-{$safeBulan}.docx";

        return response()->streamDownload(function () use ($phpWord) {
            $objWriter = IOFactory::createWriter($phpWord, 'Word2007');
            $objWriter->save('php://output');
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'Cache-Control' => 'max-age=0',
        ]);
    }

    /**
     * Menghasilkan dokumen Word (.docx) resmi untuk Nota Dinas Permintaan Barang ke Kantor Bima.
     */
    public function generateNotaDinasPermintaanBarangWord(array $meta, array $items): StreamedResponse
    {
        $phpWord = new PhpWord();
        $phpWord->setDefaultFontName('Times New Roman');
        $phpWord->setDefaultFontSize(11);

        $section = $phpWord->addSection([
            'paperSize'    => 'A4',
            'marginTop'    => 1134, // ~2.0 cm
            'marginBottom' => 1134, // ~2.0 cm
            'marginLeft'   => 1417, // ~2.5 cm
            'marginRight'  => 1134, // ~2.0 cm
        ]);

        $centerAlign = ['alignment' => Jc::CENTER, 'spaceAfter' => 0, 'spaceBefore' => 0];
        $justifyAlign = ['alignment' => Jc::BOTH, 'spaceAfter' => 120, 'lineHeight' => 1.3];

        /* =========================================================================
         * 1. KOP SURAT RESMI
         * ========================================================================= */
        $kopTable = $section->addTable([
            'alignment'   => JcTable::CENTER,
            'cellMargin'  => 0,
            'borderBottomSize' => 18,
            'borderBottomColor' => '000000',
        ]);

        $kopRow = $kopTable->addRow();

        $logoCell = $kopRow->addCell(1300, ['valign' => 'center']);
        $logoPath = \App\Support\PrintLogo::path();
        if ($logoPath && file_exists($logoPath)) {
            $logoCell->addImage($logoPath, [
                'width'        => 65,
                'height'       => 78,
                'alignment'    => Jc::CENTER,
                'marginTop'    => -1,
                'marginLeft'   => -1,
            ]);
        }

        $textCell = $kopRow->addCell(8200, ['valign' => 'center']);
        $textCell->addText('PEMERINTAH KOTA CIREBON', ['bold' => true, 'size' => 13, 'name' => 'Times New Roman'], $centerAlign);
        $textCell->addText('DINAS PERHUBUNGAN', ['bold' => true, 'size' => 15, 'name' => 'Times New Roman'], $centerAlign);
        $textCell->addText('UPT PENERANGAN JALAN UMUM', ['bold' => true, 'size' => 12, 'name' => 'Times New Roman'], $centerAlign);
        $textCell->addText('Jl. Dukuh Semar No.9, Drajat, Kec. Kesambi, Kota Cirebon, Jawa Barat 45133', ['size' => 8.5, 'name' => 'Times New Roman'], $centerAlign);

        $section->addTextBreak(1);

        /* =========================================================================
         * 2. JUDUL NOTA DINAS
         * ========================================================================= */
        $section->addText('NOTA DINAS', ['bold' => true, 'underline' => 'single', 'size' => 13, 'name' => 'Times New Roman'], $centerAlign);
        $section->addText('Nomor : ' . ($meta['nomor_nota'] ?? '-'), ['bold' => true, 'size' => 11, 'name' => 'Times New Roman'], $centerAlign);

        $section->addTextBreak(1);

        /* =========================================================================
         * 3. META NOTA DINAS
         * ========================================================================= */
        $metaTable = $section->addTable([
            'alignment'   => JcTable::CENTER,
            'borderSize'  => 0,
            'cellMargin'  => 40,
        ]);

        $metaFields = [
            ['Kepada', 'Yth. ' . ($meta['kepada'] ?? '-'), false],
            ['Dari', (($meta['format_dokumen'] ?? 'manual') === 'srikandi') ? '${nama_pengirim}' : ($meta['dari'] ?? 'Kepala UPT Penerangan Jalan Umum'), false],
            ['Tanggal', Carbon::parse($meta['tanggal_nota'] ?? now())->translatedFormat('d F Y'), false],
            ['Sifat', $meta['sifat'] ?? 'Biasa', false],
            ['Perihal', $meta['perihal'] ?? 'Permintaan Material / Suku Cadang Lampu PJU', true],
        ];

        foreach ($metaFields as [$label, $val, $isBold]) {
            $mRow = $metaTable->addRow(260);
            $mRow->addCell(1600)->addText($label, ['size' => 11, 'name' => 'Times New Roman']);
            $mRow->addCell(300)->addText(':', ['size' => 11, 'name' => 'Times New Roman']);
            $mRow->addCell(7600)->addText($val, ['size' => 11, 'bold' => $isBold, 'name' => 'Times New Roman']);
        }

        $section->addTextBreak(1);
        $section->addLine([
            'weight' => 1,
            'width'  => 480,
            'height' => 0,
            'color'  => '333333',
        ]);
        $section->addTextBreak(1);

        /* =========================================================================
         * 4. PENGANTAR
         * ========================================================================= */
        $pengantar = $meta['alasan'] ?? 'Sehubungan dengan tingginya intensitas perbaikan lampu penerangan jalan umum di Kota Cirebon dan persediaan di Gudang UPT menipis, bersama ini kami mengajukan permohonan material suku cadang PJU dari Kantor Bima sebagai berikut:';
        $section->addText($pengantar, ['size' => 11, 'name' => 'Times New Roman'], $justifyAlign);

        /* =========================================================================
         * 5. TABEL BARANG DIMINTA
         * ========================================================================= */
        $itemsTable = $section->addTable([
            'alignment'   => JcTable::CENTER,
            'borderSize'  => 6,
            'borderColor' => '000000',
            'cellMargin'  => 60,
        ]);

        $thStyle = ['bgColor' => 'F2F2F2', 'valign' => 'center'];
        $thFont  = ['bold' => true, 'size' => 10, 'name' => 'Times New Roman'];

        $hRow = $itemsTable->addRow(300);
        $hRow->addCell(600, $thStyle)->addText('No', $thFont, $centerAlign);
        $hRow->addCell(3600, $thStyle)->addText('Nama Barang', $thFont, $centerAlign);
        $hRow->addCell(1600, $thStyle)->addText('Kode Barang', $thFont, $centerAlign);
        $hRow->addCell(1100, $thStyle)->addText('Jumlah', $thFont, $centerAlign);
        $hRow->addCell(1000, $thStyle)->addText('Satuan', $thFont, $centerAlign);
        $hRow->addCell(2200, $thStyle)->addText('Keterangan', $thFont, $centerAlign);

        $tdFont = ['size' => 10, 'name' => 'Times New Roman'];
        $tdBold = ['bold' => true, 'size' => 10, 'name' => 'Times New Roman'];

        foreach ($items as $idx => $it) {
            $row = $itemsTable->addRow(280);
            $row->addCell(600)->addText($idx + 1, $tdFont, $centerAlign);
            $row->addCell(3600)->addText($it['barang']->nama_barang ?? '-', $tdBold);
            $row->addCell(1600)->addText($it['barang']->kode_barang ?? '-', $tdFont, $centerAlign);
            $row->addCell(1100)->addText(number_format($it['jumlah'], 0, ',', '.'), $tdBold, $centerAlign);
            $row->addCell(1000)->addText($it['satuan'] ?? '-', $tdFont, $centerAlign);
            $row->addCell(2200)->addText($it['keterangan'] ?? '-', $tdFont);
        }

        $section->addTextBreak(1);

        /* =========================================================================
         * 6. PENUTUP
         * ========================================================================= */
        $section->addText('Demikian Nota Dinas ini kami sampaikan, atas perhatian dan kerjasamanya kami ucapkan terima kasih.', ['size' => 11, 'name' => 'Times New Roman'], $justifyAlign);

        $section->addTextBreak(1);

        /* =========================================================================
         * 7. TANDA TANGAN KEPALA UPT PJU
         * ========================================================================= */
        $ttdTable = $section->addTable(['alignment' => JcTable::END, 'borderSize' => 0, 'cellMargin' => 0]);
        $ttdRow = $ttdTable->addRow();
        $ttdCell = $ttdRow->addCell(4500);

        $tglNota = Carbon::parse($meta['tanggal_nota'] ?? now())->translatedFormat('d F Y');
        $ttdCell->addText('Cirebon, ' . $tglNota, ['size' => 11, 'name' => 'Times New Roman'], $centerAlign);
        $ttdCell->addText('Kepala UPT Penerangan Jalan Umum', ['bold' => true, 'size' => 11, 'name' => 'Times New Roman'], $centerAlign);
        $ttdCell->addText('Dinas Perhubungan Kota Cirebon,', ['size' => 11, 'name' => 'Times New Roman'], $centerAlign);
        $ttdCell->addTextBreak(3);
        $ttdCell->addText($meta['nama_kepala_upt'] ?? 'SURYA AGUNG HERMAWAN, ST., MT', ['bold' => true, 'underline' => 'single', 'size' => 11, 'name' => 'Times New Roman'], $centerAlign);
        $ttdCell->addText('Pembina IV/a', ['size' => 10, 'name' => 'Times New Roman'], $centerAlign);
        $ttdCell->addText('NIP. ' . ($meta['nip_kepala_upt'] ?? '19770421 201001 1 004'), ['size' => 10, 'name' => 'Times New Roman'], $centerAlign);

        // Download Response
        $safeNomor = preg_replace('/[^A-Za-z0-9_-]/', '_', $meta['nomor_nota'] ?? 'nota_dinas');
        $filename = 'Nota_Dinas_Permintaan_Barang_' . $safeNomor . '.docx';

        return response()->streamDownload(function () use ($phpWord) {
            $objWriter = IOFactory::createWriter($phpWord, 'Word2007');
            $objWriter->save('php://output');
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'Cache-Control' => 'max-age=0',
        ]);
    }
}
