<?php

namespace App\Services;

use App\Models\Barang;
use App\Models\MutasiBarang;
use App\Models\TitikPju;
use App\Models\Pengaduan;
use App\Models\Teknisi;
use App\Models\SuratTugas;
use App\Models\LaporanPengerjaan;
use App\Models\User;
use Carbon\Carbon;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExcelExportService
{
    /**
     * Menerapkan gaya visual standar pada sheet dokumen Excel.
     */
    protected function applyStyles($sheet, int $highestRow, string $highestColumn, string $title = 'DATA'): void
    {
        // Judul Laporan
        $sheet->insertNewRowBefore(1, 2);
        $sheet->mergeCells("A1:{$highestColumn}1");
        $sheet->setCellValue('A1', strtoupper($title));
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14)->setName('Calibri');
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getRowDimension(1)->setRowHeight(28);

        $sheet->mergeCells("A2:{$highestColumn}2");
        $sheet->setCellValue('A2', 'Diekspor pada: ' . Carbon::now()->translatedFormat('d F Y, H:i') . ' WIB');
        $sheet->getStyle('A2')->getFont()->setItalic(true)->setSize(10)->setName('Calibri')->getColor()->setRGB('555555');
        $sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getRowDimension(2)->setRowHeight(18);

        // Header Tabel (Baris 3)
        $headerRange = "A3:{$highestColumn}3";
        $sheet->getStyle($headerRange)->getFont()->setBold(true)->setSize(11)->setName('Calibri')->getColor()->setRGB('FFFFFF');
        $sheet->getStyle($headerRange)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('1E3A8A');
        $sheet->getStyle($headerRange)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->getRowDimension(3)->setRowHeight(24);

        $totalRows = $highestRow + 2;

        // Border Seluruh Data
        $tableRange = "A3:{$highestColumn}{$totalRows}";
        $sheet->getStyle($tableRange)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN)->getColor()->setRGB('CBD5E1');

        // Zebra striping untuk baris genap
        for ($r = 4; $r <= $totalRows; $r++) {
            $sheet->getRowDimension($r)->setRowHeight(20);
            if ($r % 2 === 0) {
                $sheet->getStyle("A{$r}:{$highestColumn}{$r}")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('F8FAFC');
            }
        }

        // Auto-fit kolom
        foreach (range('A', $highestColumn) as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }
    }

    /**
     * Menghasilkan StreamedResponse unduhan file Excel.
     */
    protected function streamDownload(Spreadsheet $spreadsheet, string $filename): StreamedResponse
    {
        return response()->streamDownload(function () use ($spreadsheet) {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Cache-Control' => 'max-age=0',
        ]);
    }

    /**
     * Ekspor Data Master Barang dan Stok.
     */
    public function exportBarang(): StreamedResponse
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Data Barang');

        $headers = [
            'No',
            'Kode Barang',
            'Nama Barang',
            'Periode / TA',
            'Kategori',
            'Satuan',
            'Sumber',
            'Penyedia',
            'Stok Minimum',
            'Stok Saat Ini',
        ];
        $sheet->fromArray([$headers], null, 'A1');

        $barangs = Barang::with('mutasiBarangs')->orderBy('nama_barang')->get();
        $row = 2;

        foreach ($barangs as $index => $b) {
            $sheet->fromArray([[
                $index + 1,
                $b->kode_barang ?? '-',
                $b->nama_barang,
                $b->tahun_anggaran ?? '2024',
                $b->kategori ?? '-',
                $b->satuan,
                strtoupper($b->sumber ?? 'APBD'),
                $b->supplier ?? '-',
                (float) $b->stok_minimum,
                (float) $b->stok_saat_ini,
            ]], null, "A{$row}");
            $row++;
        }

        $this->applyStyles($sheet, max($row - 1, 2), 'J', 'Laporan Stok dan Master Barang UPT PJU');

        return $this->streamDownload($spreadsheet, 'data-barang-' . date('Ymd-His') . '.xlsx');
    }

    /**
     * Ekspor Riwayat Mutasi Barang.
     */
    public function exportMutasiBarang(): StreamedResponse
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Mutasi Barang');

        $headers = [
            'No',
            'Tanggal',
            'Kode Barang',
            'Nama Barang',
            'Jenis Mutasi',
            'Jumlah',
            'Satuan',
            'Sumber',
            'Supplier / Referensi',
            'Keterangan',
        ];
        $sheet->fromArray([$headers], null, 'A1');

        $mutasis = MutasiBarang::with('barang')->latest('tanggal')->get();
        $row = 2;

        foreach ($mutasis as $index => $m) {
            $sheet->fromArray([[
                $index + 1,
                $m->tanggal ? Carbon::parse($m->tanggal)->format('d/m/Y') : '-',
                $m->barang?->kode_barang ?? '-',
                $m->barang?->nama_barang ?? '-',
                ucfirst($m->jenis),
                (float) $m->jumlah,
                $m->barang?->satuan ?? '',
                ucfirst($m->sumber ?? '-'),
                $m->supplier ?? '-',
                $m->keterangan ?? '-',
            ]], null, "A{$row}");
            $row++;
        }

        $this->applyStyles($sheet, max($row - 1, 2), 'J', 'Riwayat Mutasi Logistik Barang UPT PJU');

        return $this->streamDownload($spreadsheet, 'data-mutasi-barang-' . date('Ymd-His') . '.xlsx');
    }

    /**
     * Ekspor Data Titik PJU.
     */
    public function exportTitikPju(): StreamedResponse
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Titik PJU');

        $headers = [
            'No',
            'No Survey',
            'Tim Survey',
            'Tanggal',
            'Koordinat',
            'Nama Jalan',
            'Fungsi Jalan',
            'Status Jalan',
            'Kelurahan',
            'Kecamatan',
            'Lebar Jalan',
            'Jenis Tiang',
            'Jumlah Lampu',
            'Jenis Lampu',
            'Daya Lampu',
            'Kondisi Lampu',
            'No IDPEL',
            'KWH Total',
        ];
        $sheet->fromArray([$headers], null, 'A1');

        $titiks = TitikPju::orderBy('nama_jalan')->get();
        $row = 2;

        foreach ($titiks as $index => $t) {
            $sheet->fromArray([[
                $index + 1,
                $t->no_survey ?? '-',
                $t->tim_survey ?? '-',
                $t->tanggal ?? '-',
                $t->titik_koordinat ?? '-',
                $t->nama_jalan ?? '-',
                $t->fungsi_jalan ?? '-',
                $t->status_jalan ?? '-',
                $t->kelurahan ?? '-',
                $t->kecamatan ?? '-',
                $t->lebar_jalan ?? '-',
                $t->jenis_tiang ?? '-',
                (int) ($t->jumlah_lampu ?? 1),
                $t->jenis_lampu ?? '-',
                $t->daya_lampu ?? '-',
                $t->kondisi_lampu ?? '-',
                $t->no_idpel ?? '-',
                $t->kwh_total ? (float) $t->kwh_total : '-',
            ]], null, "A{$row}");
            $row++;
        }

        $this->applyStyles($sheet, max($row - 1, 2), 'R', 'Data Titik Penerangan Jalan Umum (PJU)');

        return $this->streamDownload($spreadsheet, 'data-titik-pju-' . date('Ymd-His') . '.xlsx');
    }

    /**
     * Ekspor Data Pengaduan Masyarakat.
     */
    public function exportPengaduan(array $filters = []): StreamedResponse
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Data Pengaduan');

        $headers = [
            'No',
            'Tanggal Aduan',
            'Nama Pelapor',
            'Kontak',
            'Judul Aduan',
            'Lokasi',
            'Kecamatan',
            'Kelurahan',
            'Uraian Gangguan',
            'Status',
            'Prioritas',
            'Pejabat Penting',
            'Diverifikasi Oleh',
            'Alasan Tolak',
        ];
        $sheet->fromArray([$headers], null, 'A1');

        $query = Pengaduan::with('diverifikasiOleh');

        $mode = $filters['mode'] ?? null;
        if (!$mode) {
            if (!empty($filters['tanggal'])) {
                $mode = 'harian';
            } elseif (!empty($filters['triwulan'])) {
                $mode = 'triwulan';
            } elseif (!empty($filters['bulan'])) {
                $mode = 'bulanan';
            } elseif (!empty($filters['tanggal_awal']) || !empty($filters['tanggal_akhir'])) {
                $mode = 'custom';
            }
        }

        if ($mode === 'harian' && !empty($filters['tanggal'])) {
            $tanggal = $filters['tanggal'];
            if ($tanggal === 'today') $tanggal = date('Y-m-d');
            if ($tanggal === 'yesterday') $tanggal = date('Y-m-d', strtotime('-1 day'));
            $query->whereDate('tanggal_kejadian', $tanggal);
        } elseif ($mode === 'bulanan' && !empty($filters['bulan'])) {
            $tahun = $filters['tahun'] ?? date('Y');
            $query->whereMonth('tanggal_kejadian', $filters['bulan'])->whereYear('tanggal_kejadian', $tahun);
        } elseif ($mode === 'triwulan' && !empty($filters['triwulan'])) {
            $tahun = $filters['tahun'] ?? date('Y');
            $quarterMap = [
                'Q1' => [1, 2, 3],
                'Q2' => [4, 5, 6],
                'Q3' => [7, 8, 9],
                'Q4' => [10, 11, 12],
            ];
            $months = $quarterMap[$filters['triwulan']] ?? [1, 2, 3];
            $query->whereYear('tanggal_kejadian', $tahun)
                  ->whereIn(\Illuminate\Support\Facades\DB::raw('MONTH(tanggal_kejadian)'), $months);
        } elseif ($mode === 'custom' || (!empty($filters['tanggal_awal']) || !empty($filters['tanggal_akhir']))) {
            if (!empty($filters['tanggal_awal']) && !empty($filters['tanggal_akhir'])) {
                $query->whereBetween('tanggal_kejadian', [$filters['tanggal_awal'], $filters['tanggal_akhir']]);
            } elseif (!empty($filters['tanggal_awal'])) {
                $query->whereDate('tanggal_kejadian', '>=', $filters['tanggal_awal']);
            } elseif (!empty($filters['tanggal_akhir'])) {
                $query->whereDate('tanggal_kejadian', '<=', $filters['tanggal_akhir']);
            }
        }

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }
        if (!empty($filters['prioritas'])) {
            $query->where('prioritas', $filters['prioritas']);
        }
        if (!empty($filters['kecamatan'])) {
            $query->where('kecamatan', $filters['kecamatan']);
        }
        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('nama_pelapor', 'like', "%{$search}%")
                  ->orWhere('nomor_telepon', 'like', "%{$search}%")
                  ->orWhere('judul', 'like', "%{$search}%")
                  ->orWhere('lokasi', 'like', "%{$search}%")
                  ->orWhere('id', $search);
            });
        }

        $pengaduans = $query->latest('tanggal_kejadian')->get();
        $row = 2;

        foreach ($pengaduans as $index => $p) {
            $sheet->fromArray([[
                $index + 1,
                $p->tanggal_kejadian ? Carbon::parse($p->tanggal_kejadian)->format('d/m/Y') : '-',
                $p->nama_pelapor,
                $p->nomor_telepon,
                $p->judul,
                $p->lokasi,
                $p->kecamatan,
                $p->kelurahan,
                $p->uraian_gangguan,
                ucfirst($p->status),
                ucfirst($p->prioritas ?? '-'),
                $p->terkait_pejabat_penting ? 'Ya' : 'Tidak',
                $p->diverifikasiOleh?->name ?? '-',
                $p->alasan_tolak ?? '-',
            ]], null, "A{$row}");
            $row++;
        }

        $this->applyStyles($sheet, max($row - 1, 2), 'N', 'Rekapitulasi Pengaduan Masyarakat PJU');

        return $this->streamDownload($spreadsheet, 'data-pengaduan-' . date('Ymd-His') . '.xlsx');
    }

    /**
     * Ekspor Data Teknisi.
     */
    public function exportTeknisi(): StreamedResponse
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Data Teknisi');

        $headers = [
            'No',
            'Nama Lengkap',
            'Username',
            'NIP',
            'Nomor Telepon',
            'Jabatan',
            'Spesialisasi',
            'Status Akun',
            'Status Aktif Operasional',
        ];
        $sheet->fromArray([$headers], null, 'A1');

        $teknisis = Teknisi::with('user')->orderBy('default_tim')->orderBy('nama')->get();
        $row = 2;

        foreach ($teknisis as $index => $t) {
            $sheet->fromArray([[
                $index + 1,
                $t->nama,
                $t->user?->username ?? ('tim' . $t->default_tim),
                '-',
                $t->kontak ?? '-',
                'Teknisi PJU',
                $t->spesialisasi ?? '-',
                'Aktif',
                $t->status_aktif ? 'Aktif' : 'Nonaktif',
            ]], null, "A{$row}");
            $row++;
        }

        $this->applyStyles($sheet, max($row - 1, 2), 'I', 'Data Personel Teknisi UPT PJU');

        return $this->streamDownload($spreadsheet, 'data-teknisi-' . date('Ymd-His') . '.xlsx');
    }

    /**
     * Ekspor Rekap Daftar Surat Tugas.
     */
    public function exportSuratTugas(): StreamedResponse
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Surat Tugas');

        $headers = [
            'No',
            'Nomor Surat',
            'Tanggal Tugas',
            'Tim',
            'Dibuat Oleh',
            'Teknisi Bertugas',
            'Jumlah Pengaduan',
            'Rincian Lokasi Pengaduan',
        ];
        $sheet->fromArray([$headers], null, 'A1');

        $suratTugasList = SuratTugas::with(['dibuatOleh', 'teknisis.user', 'pengaduans'])->latest('tanggal')->get();
        $row = 2;

        foreach ($suratTugasList as $index => $st) {
            $namaTeknisis = $st->teknisis->map(fn($t) => $t->user?->name ?? '-')->implode(', ');
            $lokasiAduan = $st->pengaduans->map(fn($p) => "{$p->nama_pelapor} ({$p->lokasi})")->implode('; ');

            $sheet->fromArray([[
                $index + 1,
                $st->nomor_surat,
                $st->tanggal ? Carbon::parse($st->tanggal)->format('d/m/Y') : '-',
                'Tim ' . ucfirst($st->tim),
                $st->dibuatOleh?->name ?? '-',
                $namaTeknisis ?: '-',
                $st->pengaduans->count(),
                $lokasiAduan ?: '-',
            ]], null, "A{$row}");
            $row++;
        }

        $this->applyStyles($sheet, max($row - 1, 2), 'H', 'Rekap Surat Penugasan Teknisi UPT PJU');

        return $this->streamDownload($spreadsheet, 'data-surat-tugas-' . date('Ymd-His') . '.xlsx');
    }

    /**
     * Ekspor Laporan Pekerjaan Teknisi.
     */
    public function exportLaporanPekerjaan(array $filters = []): StreamedResponse
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Laporan Pekerjaan');

        $headers = [
            'No',
            'Tanggal Kerja',
            'Teknisi',
            'No Surat Tugas',
            'Judul Pengaduan',
            'Lokasi Pekerjaan',
            'Status Pengerjaan',
            'Deskripsi Hasil',
            'Barang yang Digunakan',
        ];
        $sheet->fromArray([$headers], null, 'A1');

        $query = LaporanPengerjaan::with(['teknisi.user', 'pengaduan', 'suratTugas', 'barangs']);

        if (!empty($filters['teknisi_id'])) {
            $query->where('teknisi_id', $filters['teknisi_id']);
        }
        if (!empty($filters['tanggal_awal']) && !empty($filters['tanggal_akhir'])) {
            $query->whereBetween('tanggal_kerja', [$filters['tanggal_awal'], $filters['tanggal_akhir']]);
        }

        $laporans = $query->latest('tanggal_kerja')->get();
        $row = 2;

        foreach ($laporans as $index => $lp) {
            $barangList = $lp->barangs->map(function ($b) {
                return "{$b->nama_barang} ({$b->pivot->jumlah_dipakai} {$b->satuan})";
            })->implode(', ');

            $sheet->fromArray([[
                $index + 1,
                $lp->tanggal_kerja ? Carbon::parse($lp->tanggal_kerja)->format('d/m/Y') : '-',
                $lp->teknisi?->user?->name ?? '-',
                $lp->suratTugas?->nomor_surat ?? '-',
                $lp->pengaduan?->judul ?? '-',
                $lp->pengaduan?->lokasi ?? '-',
                ucfirst($lp->status ?? 'selesai'),
                $lp->deskripsi_hasil ?? '-',
                $barangList ?: '-',
            ]], null, "A{$row}");
            $row++;
        }

        $this->applyStyles($sheet, max($row - 1, 2), 'I', 'Laporan Realisasi Pekerjaan Perbaikan PJU');

        return $this->streamDownload($spreadsheet, 'laporan-pekerjaan-' . date('Ymd-His') . '.xlsx');
    }

    /**
     * Ekspor Laporan Harian PJU.
     */
    public function exportLaporanHarian(string $tanggal): StreamedResponse
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Laporan Harian');

        $headers = [
            'No',
            'Teknisi',
            'No Surat Tugas',
            'Pelapor',
            'Lokasi Aduan',
            'Uraian Kerusakan',
            'Tindakan Perbaikan',
            'Material / Barang Terpakai',
            'Status',
        ];
        $sheet->fromArray([$headers], null, 'A1');

        $laporans = LaporanPengerjaan::with(['teknisi.user', 'barangs', 'pengaduan', 'suratTugas'])
            ->whereDate('tanggal_kerja', $tanggal)
            ->latest()
            ->get();

        $row = 2;
        foreach ($laporans as $index => $lp) {
            $barangList = $lp->barangs->map(fn($b) => "{$b->nama_barang} ({$b->pivot->jumlah_dipakai} {$b->satuan})")->implode(', ');

            $sheet->fromArray([[
                $index + 1,
                $lp->teknisi?->user?->name ?? '-',
                $lp->suratTugas?->nomor_surat ?? '-',
                $lp->pengaduan?->nama_pelapor ?? '-',
                $lp->pengaduan?->lokasi ?? '-',
                $lp->pengaduan?->uraian_gangguan ?? '-',
                $lp->deskripsi_hasil ?? '-',
                $barangList ?: '-',
                ucfirst($lp->status ?? 'selesai'),
            ]], null, "A{$row}");
            $row++;
        }

        $tglFormat = Carbon::parse($tanggal)->translatedFormat('d F Y');
        $this->applyStyles($sheet, max($row - 1, 2), 'I', "Laporan Harian Penanganan PJU ({$tglFormat})");

        return $this->streamDownload($spreadsheet, 'laporan-harian-' . $tanggal . '.xlsx');
    }

    /**
     * Ekspor Laporan Mingguan PJU.
     */
    public function exportLaporanMingguan(string $tanggalAwal, string $tanggalAkhir): StreamedResponse
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Laporan Mingguan');

        $headers = [
            'No',
            'Tanggal',
            'Teknisi',
            'No Surat Tugas',
            'Pelapor',
            'Lokasi Aduan',
            'Uraian Kerusakan',
            'Tindakan Perbaikan',
            'Volume & Material Terpakai',
            'Status',
        ];
        $sheet->fromArray([$headers], null, 'A1');

        $laporans = LaporanPengerjaan::with(['teknisi.user', 'barangs', 'pengaduan', 'suratTugas'])
            ->whereBetween('tanggal_kerja', [$tanggalAwal, $tanggalAkhir])
            ->latest('tanggal_kerja')
            ->latest('id')
            ->get();

        $row = 2;
        foreach ($laporans as $index => $lp) {
            $barangList = $lp->barangs->map(fn($b) => "{$b->nama_barang} (Vol: {$b->pivot->jumlah_dipakai} {$b->satuan})")->implode(', ');

            $sheet->fromArray([[
                $index + 1,
                $lp->tanggal_kerja ? Carbon::parse($lp->tanggal_kerja)->format('d/m/Y') : '-',
                $lp->teknisi?->user?->name ?? '-',
                $lp->suratTugas?->nomor_surat ?? '-',
                $lp->pengaduan?->nama_pelapor ?? '-',
                $lp->pengaduan?->lokasi ?? '-',
                $lp->pengaduan?->uraian_gangguan ?? '-',
                $lp->deskripsi_hasil ?? '-',
                $barangList ?: '-',
                ucfirst($lp->status ?? 'selesai'),
            ]], null, "A{$row}");
            $row++;
        }

        $tglFormat = Carbon::parse($tanggalAwal)->translatedFormat('d M Y') . ' s/d ' . Carbon::parse($tanggalAkhir)->translatedFormat('d M Y');
        $this->applyStyles($sheet, max($row - 1, 2), 'J', "Laporan Mingguan Penanganan PJU ({$tglFormat})");

        return $this->streamDownload($spreadsheet, 'laporan-mingguan-' . $tanggalAwal . '-sd-' . $tanggalAkhir . '.xlsx');
    }

    /**
     * Ekspor Laporan Pemakaian Barang.
     */
    public function exportLaporanPemakaian(array $filters = []): StreamedResponse
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Pemakaian Barang');

        $headers = [
            'No',
            'Tanggal Pemakaian',
            'Nama Barang',
            'Jumlah Keluar',
            'Satuan',
            'Teknisi',
            'No Surat Tugas',
            'Lokasi Pekerjaan',
            'Keterangan',
        ];
        $sheet->fromArray([$headers], null, 'A1');

        $query = MutasiBarang::with([
            'barang',
            'laporanPengerjaan.teknisi.user',
            'laporanPengerjaan.suratTugas',
            'laporanPengerjaan.pengaduan',
        ])->where('jenis', 'keluar');

        if (!empty($filters['barang_id'])) {
            $query->where('barang_id', $filters['barang_id']);
        }
        if (!empty($filters['tanggal_awal']) && !empty($filters['tanggal_akhir'])) {
            $query->whereBetween('tanggal', [$filters['tanggal_awal'], $filters['tanggal_akhir']]);
        }

        $pemakaians = $query->latest('tanggal')->get();
        $row = 2;

        foreach ($pemakaians as $index => $pm) {
            $sheet->fromArray([[
                $index + 1,
                $pm->tanggal ? Carbon::parse($pm->tanggal)->format('d/m/Y') : '-',
                $pm->barang?->nama_barang ?? '-',
                (float) $pm->jumlah,
                $pm->barang?->satuan ?? '',
                $pm->laporanPengerjaan?->teknisi?->user?->name ?? '-',
                $pm->laporanPengerjaan?->suratTugas?->nomor_surat ?? '-',
                $pm->laporanPengerjaan?->pengaduan?->lokasi ?? '-',
                $pm->keterangan ?? '-',
            ]], null, "A{$row}");
            $row++;
        }

        $this->applyStyles($sheet, max($row - 1, 2), 'I', 'Laporan Rekap Pemakaian Barang Logistik PJU');

        return $this->streamDownload($spreadsheet, 'laporan-pemakaian-barang-' . date('Ymd-His') . '.xlsx');
    }

    /**
     * Ekspor Laporan Bulanan / Triwulan Terpadu.
     */
    public function exportLaporanBulanan(string $tahun, string $periode): StreamedResponse
    {
        $isQuarter = in_array($periode, ['Q1', 'Q2', 'Q3', 'Q4']);
        $quarterMap = [
            'Q1' => [1, 2, 3],
            'Q2' => [4, 5, 6],
            'Q3' => [7, 8, 9],
            'Q4' => [10, 11, 12],
        ];
        $months = $isQuarter ? $quarterMap[$periode] : [(int)$periode];

        $namaPeriode = $isQuarter
            ? 'Triwulan ' . str_replace('Q', '', $periode) . ' ' . $tahun
            : Carbon::createFromDate($tahun, $periode, 1)->translatedFormat('F Y');

        $spreadsheet = new Spreadsheet();

        // Sheet 1: Pengaduan
        $sheetPengaduan = $spreadsheet->getActiveSheet();
        $sheetPengaduan->setTitle('Pengaduan');
        $sheetPengaduan->fromArray([[
            'No', 'Tanggal', 'Pelapor', 'Lokasi', 'Kecamatan', 'Kelurahan', 'Status', 'Prioritas'
        ]], null, 'A1');

        $pengaduans = Pengaduan::whereYear('created_at', $tahun)
            ->whereIn(\Illuminate\Support\Facades\DB::raw('MONTH(created_at)'), $months)
            ->latest()
            ->get();

        $r1 = 2;
        foreach ($pengaduans as $idx => $p) {
            $sheetPengaduan->fromArray([[
                $idx + 1,
                $p->created_at ? $p->created_at->format('d/m/Y') : '-',
                $p->nama_pelapor,
                $p->lokasi,
                $p->kecamatan,
                $p->kelurahan,
                ucfirst($p->status),
                ucfirst($p->prioritas ?? '-'),
            ]], null, "A{$r1}");
            $r1++;
        }
        $this->applyStyles($sheetPengaduan, max($r1 - 1, 2), 'H', "Rekap Pengaduan - {$namaPeriode}");

        // Sheet 2: Pekerjaan
        $sheetKerja = $spreadsheet->createSheet();
        $sheetKerja->setTitle('Pekerjaan');
        $sheetKerja->fromArray([[
            'No', 'Tanggal Kerja', 'Teknisi', 'No Surat Tugas', 'Pengaduan', 'Status', 'Hasil'
        ]], null, 'A1');

        $pekerjaan = LaporanPengerjaan::with(['teknisi.user', 'suratTugas', 'pengaduan'])
            ->whereYear('tanggal_kerja', $tahun)
            ->whereIn(\Illuminate\Support\Facades\DB::raw('MONTH(tanggal_kerja)'), $months)
            ->latest('tanggal_kerja')
            ->get();

        $r2 = 2;
        foreach ($pekerjaan as $idx => $lp) {
            $sheetKerja->fromArray([[
                $idx + 1,
                $lp->tanggal_kerja ? Carbon::parse($lp->tanggal_kerja)->format('d/m/Y') : '-',
                $lp->teknisi?->user?->name ?? '-',
                $lp->suratTugas?->nomor_surat ?? '-',
                $lp->pengaduan?->judul ?? '-',
                ucfirst($lp->status ?? 'selesai'),
                $lp->deskripsi_hasil ?? '-',
            ]], null, "A{$r2}");
            $r2++;
        }
        $this->applyStyles($sheetKerja, max($r2 - 1, 2), 'G', "Rekap Pekerjaan Teknisi - {$namaPeriode}");

        $spreadsheet->setActiveSheetIndex(0);

        return $this->streamDownload($spreadsheet, 'laporan-bulanan-' . str_replace(' ', '-', strtolower($namaPeriode)) . '.xlsx');
    }

    /**
     * Ekspor Laporan Rekapitulasi Stok & Mutasi Barang PJU.
     */
    public function exportLaporanBarang(array $filters = []): StreamedResponse
    {
        $mode = $filters['mode'] ?? 'bulanan';
        if (!in_array($mode, ['harian', 'bulanan', 'triwulan'])) {
            if (!empty($filters['tanggal'])) $mode = 'harian';
            elseif (!empty($filters['triwulan'])) $mode = 'triwulan';
            else $mode = 'bulanan';
        }

        if ($mode === 'harian') {
            $tanggal = $filters['tanggal'] ?? date('Y-m-d');
            if ($tanggal === 'today') $tanggal = date('Y-m-d');
            if ($tanggal === 'yesterday') $tanggal = date('Y-m-d', strtotime('-1 day'));
            $startDate = $tanggal;
            $endDate = $tanggal;
            $periodeText = 'Harian: ' . Carbon::parse($tanggal)->translatedFormat('d F Y');
        } elseif ($mode === 'triwulan') {
            $triwulan = $filters['triwulan'] ?? ('Q' . ceil(date('n') / 3));
            $tahun = $filters['tahun_triwulan'] ?? ($filters['tahun'] ?? date('Y'));
            $quarterMap = [
                'Q1' => [1, 2, 3],
                'Q2' => [4, 5, 6],
                'Q3' => [7, 8, 9],
                'Q4' => [10, 11, 12],
            ];
            $months = $quarterMap[$triwulan] ?? [1, 2, 3];
            $startDate = Carbon::createFromDate($tahun, $months[0], 1)->toDateString();
            $endDate = Carbon::createFromDate($tahun, end($months), 1)->endOfMonth()->toDateString();
            $periodeText = "Triwulan {$triwulan} {$tahun}";
        } else {
            $bulan = $filters['bulan'] ?? date('m');
            $tahun = $filters['tahun'] ?? date('Y');
            $startDate = Carbon::createFromDate($tahun, (int)$bulan, 1)->toDateString();
            $endDate = Carbon::createFromDate($tahun, (int)$bulan, 1)->endOfMonth()->toDateString();
            $periodeText = Carbon::createFromDate($tahun, (int)$bulan, 1)->translatedFormat('F Y');
        }

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Rekap Stok Barang');

        $headers = [
            'No',
            'Kode Barang',
            'Nama Barang',
            'Kategori',
            'Satuan',
            'Stok Awal',
            'Masuk (+)',
            'Keluar (-)',
            'Stok Akhir',
            'Sumber',
            'Penyedia',
        ];
        $sheet->fromArray([$headers], null, 'A1');

        $query = Barang::query();

        if (!empty($filters['kategori'])) {
            $query->where('kategori', $filters['kategori']);
        }
        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function($q) use ($search) {
                $q->where('nama_barang', 'like', "%{$search}%")
                  ->orWhere('kode_barang', 'like', "%{$search}%")
                  ->orWhere('supplier', 'like', "%{$search}%");
            });
        }

        $barangs = $query->orderBy('nama_barang')->get();
        $barangIds = $barangs->pluck('id')->toArray();

        $stokAwalMap = MutasiBarang::whereIn('barang_id', $barangIds)
            ->whereDate('tanggal', '<', $startDate)
            ->selectRaw("barang_id, SUM(CASE WHEN jenis='masuk' THEN jumlah ELSE -jumlah END) as total")
            ->groupBy('barang_id')
            ->pluck('total', 'barang_id');

        $masukMap = MutasiBarang::whereIn('barang_id', $barangIds)
            ->whereBetween('tanggal', [$startDate, $endDate])
            ->where('jenis', 'masuk')
            ->selectRaw("barang_id, SUM(jumlah) as total")
            ->groupBy('barang_id')
            ->pluck('total', 'barang_id');

        $keluarMap = MutasiBarang::whereIn('barang_id', $barangIds)
            ->whereBetween('tanggal', [$startDate, $endDate])
            ->where('jenis', 'keluar')
            ->selectRaw("barang_id, SUM(jumlah) as total")
            ->groupBy('barang_id')
            ->pluck('total', 'barang_id');

        $row = 2;
        foreach ($barangs as $idx => $b) {
            $stokAwal = (float) ($stokAwalMap[$b->id] ?? 0);
            $masuk = (float) ($masukMap[$b->id] ?? 0);
            $keluar = (float) ($keluarMap[$b->id] ?? 0);
            $stokAkhir = $stokAwal + $masuk - $keluar;

            $sheet->fromArray([[
                $idx + 1,
                $b->kode_barang,
                $b->nama_barang,
                $b->kategori ?? '-',
                $b->satuan,
                $stokAwal,
                $masuk,
                $keluar,
                $stokAkhir,
                strtoupper($b->sumber ?? 'APBD'),
                $b->supplier ?? '-',
            ]], null, "A{$row}");
            $row++;
        }

        $this->applyStyles($sheet, max($row - 1, 2), 'K', "Rekapitulasi Stok & Mutasi Barang PJU - {$periodeText}");

        return $this->streamDownload($spreadsheet, 'laporan-stok-barang-' . date('Ymd-His') . '.xlsx');
    }

    /**
     * Menghasilkan data pratinjau cepat (sample rows & metadata) untuk modal pratinjau sebelum ekspor.
     */
    public function getExportPreview(string $type, array $params = []): array
    {
        switch ($type) {
            case 'barang':
                $headers = [
                    'No', 'Kode Barang', 'Nama Barang', 'Periode / TA', 'Kategori',
                    'Satuan', 'Sumber', 'Penyedia', 'Stok Minimum', 'Stok Saat Ini'
                ];
                $total = Barang::count();
                $items = Barang::with('mutasiBarangs')->orderBy('nama_barang')->limit(6)->get();
                $rows = [];
                foreach ($items as $idx => $b) {
                    $rows[] = [
                        $idx + 1,
                        $b->kode_barang ?? '-',
                        $b->nama_barang,
                        $b->tahun_anggaran ?? '2024',
                        $b->kategori ?? '-',
                        $b->satuan,
                        strtoupper($b->sumber ?? 'APBD'),
                        $b->supplier ?? '-',
                        (float) $b->stok_minimum,
                        (float) $b->stok_saat_ini,
                    ];
                }
                return [
                    'success' => true,
                    'title' => 'Data Master Barang & Logistik UPT PJU',
                    'total_records' => $total,
                    'filter_info' => 'Seluruh master barang aktif',
                    'headers' => $headers,
                    'rows' => $rows,
                ];

            case 'mutasi-barang':
                $headers = [
                    'No', 'Tanggal', 'Kode Barang', 'Nama Barang', 'Jenis Mutasi',
                    'Jumlah', 'Satuan', 'Sumber', 'Penyedia / Referensi', 'Keterangan'
                ];
                $total = MutasiBarang::count();
                $items = MutasiBarang::with('barang')->latest('tanggal')->limit(6)->get();
                $rows = [];
                foreach ($items as $idx => $m) {
                    $rows[] = [
                        $idx + 1,
                        $m->tanggal ? Carbon::parse($m->tanggal)->format('d/m/Y') : '-',
                        $m->barang?->kode_barang ?? '-',
                        $m->barang?->nama_barang ?? '-',
                        ucfirst($m->jenis),
                        (float) $m->jumlah,
                        $m->barang?->satuan ?? '',
                        strtoupper($m->sumber ?? '-'),
                        $m->supplier ?? '-',
                        $m->keterangan ?? '-',
                    ];
                }
                return [
                    'success' => true,
                    'title' => 'Riwayat Mutasi Logistik Barang UPT PJU',
                    'total_records' => $total,
                    'filter_info' => 'Semua riwayat mutasi masuk & keluar',
                    'headers' => $headers,
                    'rows' => $rows,
                ];

            case 'titik-pju':
                $headers = [
                    'No', 'No Survey', 'Tim Survey', 'Tanggal', 'Koordinat', 'Nama Jalan',
                    'Fungsi Jalan', 'Status Jalan', 'Kelurahan', 'Kecamatan', 'Lebar Jalan',
                    'Jenis Tiang', 'Jumlah Lampu', 'Jenis Lampu', 'Daya Lampu', 'Kondisi Lampu', 'No IDPEL', 'KWH Total'
                ];
                $total = TitikPju::count();
                $items = TitikPju::orderBy('nama_jalan')->limit(6)->get();
                $rows = [];
                foreach ($items as $idx => $t) {
                    $rows[] = [
                        $idx + 1,
                        $t->no_survey ?? '-',
                        $t->tim_survey ?? '-',
                        $t->tanggal ?? '-',
                        $t->titik_koordinat ?? '-',
                        $t->nama_jalan ?? '-',
                        $t->fungsi_jalan ?? '-',
                        $t->status_jalan ?? '-',
                        $t->kelurahan ?? '-',
                        $t->kecamatan ?? '-',
                        $t->lebar_jalan ?? '-',
                        $t->jenis_tiang ?? '-',
                        (int) ($t->jumlah_lampu ?? 1),
                        $t->jenis_lampu ?? '-',
                        $t->daya_lampu ?? '-',
                        $t->kondisi_lampu ?? '-',
                        $t->no_idpel ?? '-',
                        $t->kwh_total ? (float) $t->kwh_total : '-',
                    ];
                }
                return [
                    'success' => true,
                    'title' => 'Data Titik Penerangan Jalan Umum (PJU)',
                    'total_records' => $total,
                    'filter_info' => 'Seluruh aset titik PJU terdata',
                    'headers' => $headers,
                    'rows' => $rows,
                ];

            case 'pengaduan':
            case 'laporan-pengaduan':
                $headers = [
                    'No', 'Tanggal Aduan', 'Nama Pelapor', 'Kontak', 'Judul Aduan', 'Lokasi',
                    'Kecamatan', 'Kelurahan', 'Uraian Gangguan', 'Status', 'Prioritas',
                    'Pejabat Penting', 'Diverifikasi Oleh', 'Alasan Tolak'
                ];

                $query = Pengaduan::with('diverifikasiOleh');
                $filterTexts = [];

                if (!empty($params['status'])) {
                    $query->where('status', $params['status']);
                    $filterTexts[] = 'Status: ' . ucfirst($params['status']);
                }
                if (!empty($params['prioritas'])) {
                    $query->where('prioritas', $params['prioritas']);
                    $filterTexts[] = 'Prioritas: ' . ucfirst($params['prioritas']);
                }
                if (!empty($params['kecamatan'])) {
                    $query->where('kecamatan', $params['kecamatan']);
                    $filterTexts[] = 'Kecamatan: ' . $params['kecamatan'];
                }
                if (!empty($params['search'])) {
                    $search = $params['search'];
                    $query->where(function ($q) use ($search) {
                        $q->where('nama_pelapor', 'like', "%{$search}%")
                          ->orWhere('nomor_telepon', 'like', "%{$search}%")
                          ->orWhere('judul', 'like', "%{$search}%")
                          ->orWhere('lokasi', 'like', "%{$search}%")
                          ->orWhere('id', $search);
                    });
                    $filterTexts[] = 'Kata Kunci: "' . $params['search'] . '"';
                }
                if (!empty($params['tanggal_awal']) && !empty($params['tanggal_akhir'])) {
                    $query->whereBetween('tanggal_kejadian', [$params['tanggal_awal'], $params['tanggal_akhir']]);
                    $filterTexts[] = 'Periode: ' . Carbon::parse($params['tanggal_awal'])->format('d/m/Y') . ' - ' . Carbon::parse($params['tanggal_akhir'])->format('d/m/Y');
                } elseif (!empty($params['bulan']) && !empty($params['tahun'])) {
                    $query->whereMonth('tanggal_kejadian', $params['bulan'])->whereYear('tanggal_kejadian', $params['tahun']);
                    $filterTexts[] = 'Bulan: ' . Carbon::createFromDate($params['tahun'], (int)$params['bulan'], 1)->translatedFormat('F Y');
                }

                $total = $query->count();
                $items = (clone $query)->latest('tanggal_kejadian')->limit(6)->get();

                $rows = [];
                foreach ($items as $idx => $p) {
                    $rows[] = [
                        $idx + 1,
                        $p->tanggal_kejadian ? Carbon::parse($p->tanggal_kejadian)->format('d/m/Y') : '-',
                        $p->nama_pelapor,
                        $p->nomor_telepon,
                        $p->judul,
                        $p->lokasi,
                        $p->kecamatan,
                        $p->kelurahan,
                        $p->uraian_gangguan,
                        ucfirst($p->status),
                        ucfirst($p->prioritas ?? '-'),
                        $p->terkait_pejabat_penting ? 'Ya' : 'Tidak',
                        $p->diverifikasiOleh?->name ?? '-',
                        $p->alasan_tolak ?? '-',
                    ];
                }

                return [
                    'success' => true,
                    'title' => 'Data Pengaduan Masyarakat UPT PJU',
                    'total_records' => $total,
                    'filter_info' => !empty($filterTexts) ? implode(' | ', $filterTexts) : 'Semua Data Pengaduan',
                    'headers' => $headers,
                    'rows' => $rows,
                ];

            case 'teknisi':
                $headers = ['No', 'Nama Lengkap', 'Username', 'NIP', 'Nomor Telepon', 'Jabatan', 'Spesialisasi', 'Status'];
                $total = User::where('role', 'teknisi')->count();
                $items = User::where('role', 'teknisi')->with('teknisi')->limit(6)->get();
                $rows = [];
                foreach ($items as $idx => $u) {
                    $rows[] = [
                        $idx + 1,
                        $u->name,
                        $u->username,
                        $u->nip ?? '-',
                        $u->no_hp ?? '-',
                        $u->jabatan ?? 'Teknisi PJU',
                        $u->teknisi?->spesialisasi ?? '-',
                        ucfirst($u->status ?? 'aktif'),
                    ];
                }
                return [
                    'success' => true,
                    'title' => 'Daftar Personel & Akun Teknisi PJU',
                    'total_records' => $total,
                    'filter_info' => 'Semua akun teknisi terdaftar',
                    'headers' => $headers,
                    'rows' => $rows,
                ];

            case 'surat-tugas':
                $headers = [
                    'No', 'Nomor Surat', 'Tanggal Tugas', 'Perihal', 'Wilayah / Lokasi',
                    'Status', 'Teknisi Ditugaskan', 'Jumlah Pengaduan', 'Dibuat Oleh'
                ];
                $total = SuratTugas::count();
                $items = SuratTugas::with(['teknisis.user', 'pengaduans', 'dibuatOleh'])->latest()->limit(6)->get();
                $rows = [];
                foreach ($items as $idx => $st) {
                    $teknisiNames = $st->teknisis->map(fn($t) => $t->user?->name ?? $t->nama)->implode(', ');
                    $rows[] = [
                        $idx + 1,
                        $st->nomor_surat ?? '-',
                        $st->tanggal_tugas ? Carbon::parse($st->tanggal_tugas)->format('d/m/Y') : '-',
                        $st->perihal ?? '-',
                        $st->wilayah ?? '-',
                        ucfirst($st->status ?? 'draf'),
                        $teknisiNames ?: '-',
                        $st->pengaduans->count(),
                        $st->dibuatOleh?->name ?? '-',
                    ];
                }
                return [
                    'success' => true,
                    'title' => 'Daftar Surat Perintah Tugas (SPT)',
                    'total_records' => $total,
                    'filter_info' => 'Semua arsip surat tugas',
                    'headers' => $headers,
                    'rows' => $rows,
                ];

            case 'laporan-pekerjaan':
                $headers = [
                    'No', 'Tanggal Kerja', 'Teknisi', 'No Surat Tugas', 'Pengaduan Terkait',
                    'Lokasi', 'Pekerjaan Dilakukan', 'Status', 'Material Digunakan'
                ];
                $query = LaporanPengerjaan::with(['teknisi.user', 'barangs', 'pengaduan', 'suratTugas']);
                if (!empty($params['teknisi_id'])) {
                    $query->where('teknisi_id', $params['teknisi_id']);
                }
                if (!empty($params['tanggal_awal']) && !empty($params['tanggal_akhir'])) {
                    $query->whereBetween('tanggal_kerja', [$params['tanggal_awal'], $params['tanggal_akhir']]);
                }
                $total = $query->count();
                $items = (clone $query)->latest('tanggal_kerja')->limit(6)->get();
                $rows = [];
                foreach ($items as $idx => $lp) {
                    $barangList = $lp->barangs->map(fn($b) => "{$b->nama_barang} ({$b->pivot->jumlah_dipakai} {$b->satuan})")->implode(', ');
                    $rows[] = [
                        $idx + 1,
                        $lp->tanggal_kerja ? Carbon::parse($lp->tanggal_kerja)->format('d/m/Y') : '-',
                        $lp->teknisi?->user?->name ?? '-',
                        $lp->suratTugas?->nomor_surat ?? '-',
                        $lp->pengaduan?->judul ?? '-',
                        $lp->pengaduan?->lokasi ?? '-',
                        $lp->deskripsi_hasil ?? '-',
                        ucfirst($lp->status ?? 'selesai'),
                        $barangList ?: '-',
                    ];
                }
                return [
                    'success' => true,
                    'title' => 'Laporan Realisasi Pengerjaan Teknisi',
                    'total_records' => $total,
                    'filter_info' => 'Laporan pekerjaan lapangan teknisi',
                    'headers' => $headers,
                    'rows' => $rows,
                ];

            case 'laporan-harian':
                $tanggal = $params['tanggal'] ?? date('Y-m-d');
                $headers = [
                    'No', 'Teknisi', 'No Surat Tugas', 'Pelapor', 'Lokasi Aduan',
                    'Uraian Kerusakan', 'Tindakan Perbaikan', 'Material / Barang Terpakai', 'Status'
                ];
                $query = LaporanPengerjaan::with(['teknisi.user', 'barangs', 'pengaduan', 'suratTugas'])
                    ->whereDate('tanggal_kerja', $tanggal);
                $total = $query->count();
                $items = (clone $query)->latest()->limit(6)->get();
                $rows = [];
                foreach ($items as $idx => $lp) {
                    $barangList = $lp->barangs->map(fn($b) => "{$b->nama_barang} ({$b->pivot->jumlah_dipakai} {$b->satuan})")->implode(', ');
                    $rows[] = [
                        $idx + 1,
                        $lp->teknisi?->user?->name ?? '-',
                        $lp->suratTugas?->nomor_surat ?? '-',
                        $lp->pengaduan?->nama_pelapor ?? '-',
                        $lp->pengaduan?->lokasi ?? '-',
                        $lp->pengaduan?->uraian_gangguan ?? '-',
                        $lp->deskripsi_hasil ?? '-',
                        $barangList ?: '-',
                        ucfirst($lp->status ?? 'selesai'),
                    ];
                }
                return [
                    'success' => true,
                    'title' => 'Laporan Harian Penanganan PJU',
                    'total_records' => $total,
                    'filter_info' => 'Tanggal: ' . Carbon::parse($tanggal)->translatedFormat('d F Y'),
                    'headers' => $headers,
                    'rows' => $rows,
                ];

            case 'laporan-mingguan':
                $startOfWeek = Carbon::now()->startOfWeek(Carbon::MONDAY)->toDateString();
                $endOfWeek = Carbon::now()->endOfWeek(Carbon::SUNDAY)->toDateString();
                $tglAwal = $params['tanggal_awal'] ?? $startOfWeek;
                $tglAkhir = $params['tanggal_akhir'] ?? $endOfWeek;
                $headers = [
                    'No', 'Tanggal', 'Teknisi', 'No Surat Tugas', 'Pelapor', 'Lokasi Aduan',
                    'Uraian Kerusakan', 'Tindakan Perbaikan', 'Volume & Material Terpakai', 'Status'
                ];
                $query = LaporanPengerjaan::with(['teknisi.user', 'barangs', 'pengaduan', 'suratTugas'])
                    ->whereBetween('tanggal_kerja', [$tglAwal, $tglAkhir]);
                $total = $query->count();
                $items = (clone $query)->latest('tanggal_kerja')->limit(6)->get();
                $rows = [];
                foreach ($items as $idx => $lp) {
                    $barangList = $lp->barangs->map(fn($b) => "{$b->nama_barang} ({$b->pivot->jumlah_dipakai} {$b->satuan})")->implode(', ');
                    $rows[] = [
                        $idx + 1,
                        $lp->tanggal_kerja ? Carbon::parse($lp->tanggal_kerja)->format('d/m/Y') : '-',
                        $lp->teknisi?->user?->name ?? '-',
                        $lp->suratTugas?->nomor_surat ?? '-',
                        $lp->pengaduan?->nama_pelapor ?? '-',
                        $lp->pengaduan?->lokasi ?? '-',
                        $lp->pengaduan?->uraian_gangguan ?? '-',
                        $lp->deskripsi_hasil ?? '-',
                        $barangList ?: '-',
                        ucfirst($lp->status ?? 'selesai'),
                    ];
                }
                return [
                    'success' => true,
                    'title' => 'Laporan Mingguan Penanganan PJU',
                    'total_records' => $total,
                    'filter_info' => 'Periode: ' . Carbon::parse($tglAwal)->format('d/m/Y') . ' s/d ' . Carbon::parse($tglAkhir)->format('d/m/Y'),
                    'headers' => $headers,
                    'rows' => $rows,
                ];

            case 'laporan-bulanan':
                $tahun = $params['tahun'] ?? date('Y');
                $periode = $params['periode'] ?? date('m');
                $isQuarter = in_array($periode, ['Q1', 'Q2', 'Q3', 'Q4']);
                $namaPeriode = $isQuarter ? "Triwulan " . str_replace('Q', '', $periode) . " {$tahun}" : Carbon::createFromDate($tahun, (int)$periode, 1)->translatedFormat('F Y');
                $headers = ['No', 'Tanggal', 'Pelapor', 'Lokasi', 'Kecamatan', 'Kelurahan', 'Status', 'Prioritas'];
                $months = $isQuarter ? match($periode) {
                    'Q1' => [1,2,3], 'Q2' => [4,5,6], 'Q3' => [7,8,9], 'Q4' => [10,11,12]
                } : [(int)$periode];
                $query = Pengaduan::whereYear('created_at', $tahun)->whereIn(\Illuminate\Support\Facades\DB::raw('MONTH(created_at)'), $months);
                $total = $query->count();
                $items = (clone $query)->latest()->limit(6)->get();
                $rows = [];
                foreach ($items as $idx => $p) {
                    $rows[] = [
                        $idx + 1,
                        $p->created_at ? $p->created_at->format('d/m/Y') : '-',
                        $p->nama_pelapor,
                        $p->lokasi,
                        $p->kecamatan,
                        $p->kelurahan,
                        ucfirst($p->status),
                        ucfirst($p->prioritas ?? '-'),
                    ];
                }
                return [
                    'success' => true,
                    'title' => 'Laporan Bulanan / Triwulan PJU - ' . $namaPeriode,
                    'total_records' => $total,
                    'filter_info' => 'Periode: ' . $namaPeriode,
                    'headers' => $headers,
                    'rows' => $rows,
                ];

            case 'laporan-pemakaian':
                $headers = [
                    'No', 'Tanggal Pemakaian', 'Nama Barang', 'Jumlah Keluar', 'Satuan',
                    'Teknisi', 'No Surat Tugas', 'Lokasi Pekerjaan', 'Keterangan'
                ];
                $query = MutasiBarang::with([
                    'barang',
                    'laporanPengerjaan.teknisi.user',
                    'laporanPengerjaan.suratTugas',
                    'laporanPengerjaan.pengaduan',
                ])->where('jenis', 'keluar');
                if (!empty($params['barang_id'])) {
                    $query->where('barang_id', $params['barang_id']);
                }
                if (!empty($params['tanggal_awal']) && !empty($params['tanggal_akhir'])) {
                    $query->whereBetween('tanggal', [$params['tanggal_awal'], $params['tanggal_akhir']]);
                }
                $total = $query->count();
                $items = (clone $query)->latest('tanggal')->limit(6)->get();
                $rows = [];
                foreach ($items as $idx => $pm) {
                    $rows[] = [
                        $idx + 1,
                        $pm->tanggal ? Carbon::parse($pm->tanggal)->format('d/m/Y') : '-',
                        $pm->barang?->nama_barang ?? '-',
                        (float) $pm->jumlah,
                        $pm->barang?->satuan ?? '',
                        $pm->laporanPengerjaan?->teknisi?->user?->name ?? '-',
                        $pm->laporanPengerjaan?->suratTugas?->nomor_surat ?? '-',
                        $pm->laporanPengerjaan?->pengaduan?->lokasi ?? '-',
                        $pm->keterangan ?? '-',
                    ];
                }
                return [
                    'success' => true,
                    'title' => 'Laporan Pemakaian Barang Logistik PJU',
                    'total_records' => $total,
                    'filter_info' => 'Rekap material dan barang keluar',
                    'headers' => $headers,
                    'rows' => $rows,
                ];

            case 'laporan-barang':
            default:
                $headers = [
                    'No', 'Kode Barang', 'Nama Barang', 'Periode / TA', 'Kategori', 'Satuan',
                    'Stok Minimum', 'Stok Saat Ini'
                ];
                $total = Barang::count();
                $items = Barang::with('mutasiBarangs')->orderBy('nama_barang')->limit(6)->get();
                $rows = [];
                foreach ($items as $idx => $b) {
                    $rows[] = [
                        $idx + 1,
                        $b->kode_barang ?? '-',
                        $b->nama_barang,
                        $b->tahun_anggaran ?? '2024',
                        $b->kategori ?? '-',
                        $b->satuan,
                        (float) $b->stok_minimum,
                        (float) $b->stok_saat_ini,
                    ];
                }
                return [
                    'success' => true,
                    'title' => 'Laporan Rekapitulasi Stok Barang UPT PJU',
                    'total_records' => $total,
                    'filter_info' => 'Rekap stok barang',
                    'headers' => $headers,
                    'rows' => $rows,
                ];
        }
    }
}
