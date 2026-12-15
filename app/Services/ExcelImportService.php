<?php

namespace App\Services;

use App\Models\Barang;
use App\Models\TitikPju;
use App\Models\User;
use App\Models\Teknisi;
use App\Models\Pengaduan;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExcelImportService
{
    /**
     * Menerapkan gaya visual pada template Excel.
     */
    protected function applyTemplateStyles($sheet, string $highestColumn, int $highestRow, string $title): void
    {
        // Baris Judul Template
        $sheet->insertNewRowBefore(1, 2);
        $sheet->mergeCells("A1:{$highestColumn}1");
        $sheet->setCellValue('A1', strtoupper($title));
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(13)->setName('Calibri');
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $sheet->mergeCells("A2:{$highestColumn}2");
        $sheet->setCellValue('A2', 'PETUNJUK: Isi data mulai baris ke-4. Jangan mengubah susunan nama kolom header pada baris ke-3.');
        $sheet->getStyle('A2')->getFont()->setItalic(true)->setSize(10)->setName('Calibri')->getColor()->setRGB('475569');
        $sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Header Tabel
        $headerRange = "A3:{$highestColumn}3";
        $sheet->getStyle($headerRange)->getFont()->setBold(true)->setSize(11)->setName('Calibri')->getColor()->setRGB('FFFFFF');
        $sheet->getStyle($headerRange)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('1E3A8A');
        $sheet->getStyle($headerRange)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->getRowDimension(3)->setRowHeight(24);

        $totalRows = $highestRow + 2;

        // Border Seluruh Baris Template
        $tableRange = "A3:{$highestColumn}{$totalRows}";
        $sheet->getStyle($tableRange)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN)->getColor()->setRGB('CBD5E1');

        foreach (range('A', $highestColumn) as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }
    }

    /**
     * Download Response Template Excel.
     */
    protected function streamTemplate(Spreadsheet $spreadsheet, string $filename): StreamedResponse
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
     * Parse nilai tanggal dari format sel Excel (serial number Excel, d/m/Y, Y-m-d, d/m/Y H:i, dll).
     */
    public function parseExcelDate(mixed $value, string $defaultFormat = 'Y-m-d'): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        $trimmed = trim((string)$value);
        if ($trimmed === '' || $trimmed === '-') {
            return null;
        }

        // 1. Jika berupa serial date number khas Excel (misal: 45300 atau 46057.48)
        if (is_numeric($trimmed) && (float)$trimmed > 1000 && (float)$trimmed < 100000) {
            try {
                $dt = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject((float)$trimmed);
                return $dt->format($defaultFormat);
            } catch (\Throwable $e) {
                // Abaikan dan lanjutkan
            }
        }

        // 2. Cek apakah ada bagian jam (misal: "04/02/2026 11:26" atau "2026-02-04 11:26:00")
        $parts = explode(' ', $trimmed);
        $dateOnly = $parts[0];
        $timeOnly = isset($parts[1]) ? trim($parts[1]) : '';

        // Format d/m/Y atau d-m-Y atau d.m.Y
        if (preg_match('/^(\d{1,2})[\/\-\.](\d{1,2})[\/\-](\d{4})$/', $dateOnly, $m)) {
            $day = str_pad($m[1], 2, '0', STR_PAD_LEFT);
            $month = str_pad($m[2], 2, '0', STR_PAD_LEFT);
            $year = $m[3];
            if (checkdate((int)$month, (int)$day, (int)$year)) {
                if ($defaultFormat === 'Y-m-d') {
                    return "{$year}-{$month}-{$day}";
                }
                return $timeOnly ? "{$day}/{$month}/{$year} {$timeOnly}" : "{$day}/{$month}/{$year}";
            }
        }

        // Format Y-m-d
        if (preg_match('/^(\d{4})[\/\-](\d{1,2})[\/\-](\d{1,2})$/', $dateOnly, $m)) {
            $year = $m[1];
            $month = str_pad($m[2], 2, '0', STR_PAD_LEFT);
            $day = str_pad($m[3], 2, '0', STR_PAD_LEFT);
            if (checkdate((int)$month, (int)$day, (int)$year)) {
                if ($defaultFormat === 'Y-m-d') {
                    return "{$year}-{$month}-{$day}";
                }
                return $timeOnly ? "{$day}/{$month}/{$year} {$timeOnly}" : "{$day}/{$month}/{$year}";
            }
        }

        // 3. Fallback coba parse via Carbon
        try {
            return \Carbon\Carbon::parse($trimmed)->format($defaultFormat);
        } catch (\Throwable $e) {
            return $trimmed; // Fallback ke teks asli jika tidak dapat diparsing
        }
    }

    /* =========================================================================
     * 1. BARANG / LOGISTIK
     * ========================================================================= */

    public function templateBarang(): StreamedResponse
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Template Barang');

        $headers = [
            'Kode Barang',
            'Nama Barang',
            'Tahun Anggaran',
            'Kategori',
            'Satuan',
            'Sumber',
            'Penyedia',
            'Stok Minimum',
            'Stok Awal',
            'Tanggal Stok Awal',
        ];
        $sheet->fromArray([$headers], null, 'A1');

        // Contoh Data Baris 1 & 2
        $samples = [
            ['BRG-001', 'Lampu LED 100 Watt', '2026', 'Pemeliharaan', 'Unit', 'APBD', 'PT Sinar Terang', 5, 20, '2026-01-01'],
            ['BRG-002', 'Kabel Twisted 2x16 mm', '2026', 'Modal', 'Meter', 'POKIR', 'CV Sumber Listrik', 50, 200, '2026-01-01'],
        ];
        $sheet->fromArray($samples, null, 'A2');

        $this->applyTemplateStyles($sheet, 'J', 3, 'Template Import Data Barang');

        return $this->streamTemplate($spreadsheet, 'template-import-barang.xlsx');
    }

    public function importBarang(UploadedFile $file): array
    {
        $spreadsheet = IOFactory::load($file->getRealPath());
        $sheet = $spreadsheet->getActiveSheet();
        $rows = $sheet->toArray(null, true, true, true);

        // Cari baris header (mencari kolom Nama Barang)
        $headerRowIndex = null;
        foreach ($rows as $rowIndex => $row) {
            $normalized = array_map(fn($val) => strtolower(trim((string)$val)), $row);
            if (in_array('nama barang', $normalized) || in_array('nama_barang', $normalized)) {
                $headerRowIndex = $rowIndex;
                break;
            }
        }

        if (!$headerRowIndex) {
            return [
                'success' => false,
                'message' => 'Format file tidak sesuai. Kolom "Nama Barang" tidak ditemukan.',
                'imported' => 0,
                'updated' => 0,
            ];
        }

        $headerCols = array_map(fn($v) => strtolower(trim((string)$v)), $rows[$headerRowIndex]);
        $colMap = array_flip($headerCols);

        $getVal = function ($row, $possibleNames, $default = null) use ($colMap) {
            foreach ($possibleNames as $name) {
                if (isset($colMap[$name]) && isset($row[$colMap[$name]])) {
                    $v = trim((string)$row[$colMap[$name]]);
                    if ($v !== '') return $v;
                }
            }
            return $default;
        };

        $imported = 0;
        $updated = 0;

        DB::beginTransaction();
        try {
            foreach ($rows as $rowIndex => $row) {
                if ($rowIndex <= $headerRowIndex) continue;

                $namaBarang = $getVal($row, ['nama barang', 'nama_barang']);
                if (!$namaBarang) continue;

                $kodeBarang = $getVal($row, ['kode barang', 'kode_barang']);
                $rawKategori = $getVal($row, ['kategori'], 'Pemeliharaan');
                $kategori = in_array(strtolower($rawKategori), ['modal', 'asset', 'aset']) ? 'Modal' : 'Pemeliharaan';
                $satuan = $getVal($row, ['satuan'], 'Unit');
                $rawSumber = $getVal($row, ['sumber', 'sumber_dana', 'sumber dana'], 'APBD');
                $sumber = strtoupper(trim($rawSumber));
                if (!in_array($sumber, ['APBD', 'POKIR'])) {
                    $sumber = 'APBD';
                }
                $supplier = $getVal($row, ['penyedia', 'supplier', 'rekanan', 'pemasok']);
                $stokMin = (float) $getVal($row, ['stok minimum', 'stok_minimum'], 0);
                $stokAwal = (float) $getVal($row, ['stok awal', 'stok_awal', 'stok saat ini', 'stok'], 0);

                // Mapping Tahun Anggaran & Tanggal Stok Awal
                $tahunAnggaran = $getVal($row, [
                    'tahun anggaran', 'tahun_anggaran', 'periode / ta', 'periode / tahun anggaran', 'periode/ta', 'tahun', 'ta'
                ]);
                $tanggalStokAwalRaw = $getVal($row, [
                    'tanggal stok awal', 'tanggal_stok_awal', 'tgl stok awal', 'tanggal', 'tgl'
                ]);

                $tanggalStokAwal = $this->parseExcelDate($tanggalStokAwalRaw, 'Y-m-d');

                // Jika tahun anggaran belum diisi namun ada tanggal stok awal, ekstrak tahunnya
                if (!$tahunAnggaran && $tanggalStokAwal) {
                    $tahunAnggaran = substr($tanggalStokAwal, 0, 4);
                }
                if (!$tahunAnggaran) {
                    $tahunAnggaran = date('Y');
                }

                // Jika tanggal stok awal tidak diisi secara spesifik, otomatis gunakan 1 Januari pada tahun anggaran tersebut
                if (!$tanggalStokAwal && $tahunAnggaran) {
                    $tanggalStokAwal = "{$tahunAnggaran}-01-01";
                }

                // Cek apakah barang sudah ada berdasarkan kode_barang atau nama_barang pada tahun anggaran tersebut
                $existing = null;
                if ($kodeBarang) {
                    $existing = Barang::where('kode_barang', $kodeBarang)
                        ->where('tahun_anggaran', $tahunAnggaran)
                        ->first();
                }
                if (!$existing) {
                    $existing = Barang::where('nama_barang', $namaBarang)
                        ->where('tahun_anggaran', $tahunAnggaran)
                        ->first();
                }

                if ($existing) {
                    $existing->update([
                        'kode_barang' => $kodeBarang ?: $existing->kode_barang,
                        'kategori' => $kategori,
                        'satuan' => $satuan,
                        'sumber' => $sumber,
                        'supplier' => $supplier ?: $existing->supplier,
                        'tahun_anggaran' => $tahunAnggaran ?: $existing->tahun_anggaran,
                        'stok_minimum' => $stokMin,
                    ]);

                    // Jika existing belum memiliki mutasi stok awal dan di berkas import tertera stok awal > 0
                    if ($stokAwal > 0 && !$existing->mutasiBarangs()->where('keterangan', 'Stok awal')->exists()) {
                        $existing->mutasiBarangs()->create([
                            'jenis' => 'masuk',
                            'jumlah' => $stokAwal,
                            'tanggal' => $tanggalStokAwal ?: now()->toDateString(),
                            'sumber' => 'manual',
                            'keterangan' => 'Stok awal',
                        ]);
                    }

                    $updated++;
                } else {
                    Barang::create([
                        'kode_barang' => $kodeBarang,
                        'nama_barang' => $namaBarang,
                        'tahun_anggaran' => $tahunAnggaran,
                        'kategori' => $kategori,
                        'satuan' => $satuan,
                        'sumber' => $sumber,
                        'supplier' => $supplier,
                        'stok_minimum' => $stokMin,
                        'stok_saat_ini' => $stokAwal,
                        'tanggal_stok_awal' => $tanggalStokAwal,
                    ]);
                    $imported++;
                }
            }
            DB::commit();

            return [
                'success' => true,
                'message' => "Proses import selesai. Berhasil menambahkan {$imported} data baru dan memperbarui {$updated} data sesuai periode/tahun anggaran.",
                'imported' => $imported,
                'updated' => $updated,
            ];
        } catch (\Throwable $e) {
            DB::rollBack();
            return [
                'success' => false,
                'message' => 'Terjadi kesalahan saat memproses data: ' . $e->getMessage(),
                'imported' => 0,
                'updated' => 0,
            ];
        }
    }

    /* =========================================================================
     * 2. TITIK PJU
     * ========================================================================= */

    public function templateTitikPju(): StreamedResponse
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Template Titik PJU');

        $headers = [
            'No Survey',
            'Tim Survey',
            'Tanggal',
            'Titik Koordinat',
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

        $samples = [
            [
                'SRV-001', 'Tim A', '2026-01-15', '-6.72312, 108.55432', 'Jl. Siliwangi', 'Arteri Sekunder',
                'Kota', 'Kejaksan', 'Kejaksan', '8 Meter', 'Bulat', 1, 'LED', '120 Watt', 'Baik', '534210001234', 150.5
            ],
            [
                'SRV-002', 'Tim B', '2026-01-16', '-6.73512, 108.56123', 'Jl. Kartini', 'Kolektor Sekunder',
                'Kota', 'Sukapura', 'Kejaksan', '6 Meter', 'Oktagonal', 2, 'LED', '90 Watt', 'Mati Sebagian', '534210001235', 180.0
            ],
        ];
        $sheet->fromArray($samples, null, 'A2');

        $this->applyTemplateStyles($sheet, 'Q', 3, 'Template Import Data Titik PJU');

        return $this->streamTemplate($spreadsheet, 'template-import-titik-pju.xlsx');
    }

    public function importTitikPju(UploadedFile $file): array
    {
        $spreadsheet = IOFactory::load($file->getRealPath());
        $sheet = $spreadsheet->getActiveSheet();
        $rows = $sheet->toArray(null, true, true, true);

        $headerRowIndex = null;
        foreach ($rows as $rowIndex => $row) {
            $normalized = array_map(fn($val) => strtolower(trim((string)$val)), $row);
            if (in_array('nama jalan', $normalized) || in_array('nama_jalan', $normalized) || in_array('no survey', $normalized)) {
                $headerRowIndex = $rowIndex;
                break;
            }
        }

        if (!$headerRowIndex) {
            return [
                'success' => false,
                'message' => 'Format file tidak sesuai. Kolom "Nama Jalan" atau "No Survey" tidak ditemukan.',
                'imported' => 0,
                'updated' => 0,
            ];
        }

        $headerCols = array_map(fn($v) => strtolower(trim((string)$v)), $rows[$headerRowIndex]);
        $colMap = array_flip($headerCols);

        $getVal = function ($row, $possibleNames, $default = null) use ($colMap) {
            foreach ($possibleNames as $name) {
                if (isset($colMap[$name]) && isset($row[$colMap[$name]])) {
                    $v = trim((string)$row[$colMap[$name]]);
                    if ($v !== '') return $v;
                }
            }
            return $default;
        };

        $imported = 0;
        $updated = 0;

        DB::beginTransaction();
        try {
            foreach ($rows as $rowIndex => $row) {
                if ($rowIndex <= $headerRowIndex) continue;

                $namaJalan = $getVal($row, ['nama jalan', 'nama_jalan', 'jalan']);
                $noSurvey = $getVal($row, ['no survey', 'no_survey', 'nomor survey']);
                if (!$namaJalan && !$noSurvey) continue;

                $tglRaw = $getVal($row, ['tanggal', 'tgl']);
                $tglParsed = $this->parseExcelDate($tglRaw, 'd/m/Y H:i');

                $data = [
                    'no_survey' => $noSurvey,
                    'tim_survey' => $getVal($row, ['tim survey', 'tim_survey']),
                    'tanggal' => $tglParsed ?: $tglRaw,
                    'titik_koordinat' => $getVal($row, ['titik koordinat', 'titik_koordinat', 'koordinat']),
                    'nama_jalan' => $namaJalan,
                    'fungsi_jalan' => $getVal($row, ['fungsi jalan', 'fungsi_jalan']),
                    'status_jalan' => $getVal($row, ['status jalan', 'status_jalan']),
                    'kelurahan' => $getVal($row, ['kelurahan']),
                    'kecamatan' => $getVal($row, ['kecamatan']),
                    'lebar_jalan' => $getVal($row, ['lebar jalan', 'lebar_jalan']),
                    'jenis_tiang' => $getVal($row, ['jenis tiang', 'jenis_tiang']),
                    'jumlah_lampu' => (int) $getVal($row, ['jumlah lampu', 'jumlah_lampu'], 1),
                    'jenis_lampu' => $getVal($row, ['jenis lampu', 'jenis_lampu']),
                    'daya_lampu' => $getVal($row, ['daya lampu', 'daya_lampu']),
                    'kondisi_lampu' => $getVal($row, ['kondisi lampu', 'kondisi_lampu', 'kondisi'], 'Baik'),
                    'no_idpel' => $getVal($row, ['no idpel', 'no_idpel', 'idpel']),
                    'kwh_total' => $getVal($row, ['kwh total', 'kwh_total']) ? (float)$getVal($row, ['kwh total', 'kwh_total']) : null,
                ];

                $existing = null;
                if ($noSurvey) {
                    $existing = TitikPju::where('no_survey', $noSurvey)->first();
                }

                if ($existing) {
                    $existing->update($data);
                    $updated++;
                } else {
                    TitikPju::create($data);
                    $imported++;
                }
            }
            DB::commit();

            return [
                'success' => true,
                'message' => "Import Titik PJU berhasil. {$imported} data baru disimpan, {$updated} data diperbarui.",
                'imported' => $imported,
                'updated' => $updated,
            ];
        } catch (\Throwable $e) {
            DB::rollBack();
            return [
                'success' => false,
                'message' => 'Gagal mengimpor Titik PJU: ' . $e->getMessage(),
                'imported' => 0,
                'updated' => 0,
            ];
        }
    }

    /* =========================================================================
     * 3. DATA TEKNISI
     * ========================================================================= */

    public function templateTeknisi(): StreamedResponse
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Template Teknisi');

        $headers = [
            'Nama Lengkap',
            'Username',
            'Password',
            'NIP',
            'Nomor Telepon',
            'Jabatan',
            'Spesialisasi',
            'Status',
        ];
        $sheet->fromArray([$headers], null, 'A1');

        $samples = [
            ['Ahmad Fauzi', 'ahmad.fauzi', 'password123', '198501012010011001', '081234567890', 'Teknisi Jaringan PJU', 'Instalasi Jaringan & Trafo', 'aktif'],
            ['Budi Santoso', 'budi.santoso', 'password123', '198802022012011002', '081234567891', 'Teknisi Lapangan', 'Perbaikan Lampu LED', 'aktif'],
        ];
        $sheet->fromArray($samples, null, 'A2');

        $this->applyTemplateStyles($sheet, 'H', 3, 'Template Import Data Teknisi');

        return $this->streamTemplate($spreadsheet, 'template-import-teknisi.xlsx');
    }

    public function importTeknisi(UploadedFile $file): array
    {
        $spreadsheet = IOFactory::load($file->getRealPath());
        $sheet = $spreadsheet->getActiveSheet();
        $rows = $sheet->toArray(null, true, true, true);

        $headerRowIndex = null;
        foreach ($rows as $rowIndex => $row) {
            $normalized = array_map(fn($val) => strtolower(trim((string)$val)), $row);
            if (in_array('nama lengkap', $normalized) || in_array('nama', $normalized) || in_array('username', $normalized)) {
                $headerRowIndex = $rowIndex;
                break;
            }
        }

        if (!$headerRowIndex) {
            return [
                'success' => false,
                'message' => 'Format file tidak sesuai. Kolom "Nama Lengkap" atau "Username" tidak ditemukan.',
                'imported' => 0,
                'updated' => 0,
            ];
        }

        $headerCols = array_map(fn($v) => strtolower(trim((string)$v)), $rows[$headerRowIndex]);
        $colMap = array_flip($headerCols);

        $getVal = function ($row, $possibleNames, $default = null) use ($colMap) {
            foreach ($possibleNames as $name) {
                if (isset($colMap[$name]) && isset($row[$colMap[$name]])) {
                    $v = trim((string)$row[$colMap[$name]]);
                    if ($v !== '') return $v;
                }
            }
            return $default;
        };

        $imported = 0;
        $updated = 0;

        DB::beginTransaction();
        try {
            foreach ($rows as $rowIndex => $row) {
                if ($rowIndex <= $headerRowIndex) continue;

                $nama = $getVal($row, ['nama lengkap', 'nama', 'name']);
                $username = $getVal($row, ['username']);
                if (!$nama) continue;

                if (!$username) {
                    $username = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $nama)) . rand(10, 99);
                }

                $password = $getVal($row, ['password'], 'password123');
                $nip = $getVal($row, ['nip']);
                $noHp = $getVal($row, ['nomor telepon', 'no hp', 'kontak', 'no_hp']);
                $jabatan = $getVal($row, ['jabatan'], 'Teknisi PJU');
                $spesialisasi = $getVal($row, ['spesialisasi']);
                $status = strtolower($getVal($row, ['status'], 'aktif')) === 'nonaktif' ? 'nonaktif' : 'aktif';

                // Cek user berdasarkan username
                $user = User::where('username', $username)->first();

                if ($user) {
                    $user->update([
                        'name' => $nama,
                        'nip' => $nip ?: $user->nip,
                        'no_hp' => $noHp ?: $user->no_hp,
                        'jabatan' => $jabatan,
                        'status' => $status,
                    ]);

                    if ($user->teknisi) {
                        $user->teknisi->update([
                            'nama' => $nama,
                            'kontak' => $noHp ?: $user->teknisi->kontak,
                            'spesialisasi' => $spesialisasi ?: $user->teknisi->spesialisasi,
                            'status_aktif' => ($status === 'aktif'),
                        ]);
                    }
                    $updated++;
                } else {
                    $newUser = User::create([
                        'name' => $nama,
                        'username' => $username,
                        'password' => Hash::make($password),
                        'nip' => $nip,
                        'no_hp' => $noHp,
                        'jabatan' => $jabatan,
                        'role' => 'teknisi',
                        'status' => $status,
                    ]);

                    Teknisi::create([
                        'user_id' => $newUser->id,
                        'nama' => $nama,
                        'kontak' => $noHp,
                        'spesialisasi' => $spesialisasi,
                        'status_aktif' => ($status === 'aktif'),
                    ]);
                    $imported++;
                }
            }
            DB::commit();

            return [
                'success' => true,
                'message' => "Import Teknisi selesai. Berhasil membuat {$imported} akun teknisi baru dan memperbarui {$updated} data.",
                'imported' => $imported,
                'updated' => $updated,
            ];
        } catch (\Throwable $e) {
            DB::rollBack();
            return [
                'success' => false,
                'message' => 'Gagal mengimpor teknisi: ' . $e->getMessage(),
                'imported' => 0,
                'updated' => 0,
            ];
        }
    }

    /* =========================================================================
     * 4. DATA PENGADUAN
     * ========================================================================= */

    public function templatePengaduan(): StreamedResponse
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Template Pengaduan');

        $headers = [
            'Tanggal Aduan',
            'Nama Pelapor',
            'Kontak Pelapor',
            'Judul Aduan',
            'Lokasi / Alamat',
            'Kecamatan',
            'Kelurahan',
            'Uraian Gangguan',
            'Prioritas',
            'Status',
            'Terkait Pejabat Penting',
            'No Survey PJU',
        ];
        $sheet->fromArray([$headers], null, 'A1');

        $samples = [
            [
                '2026-02-15',
                'Bpk. Hendra Gunawan',
                '081234567890',
                'Lampu PJU Padam di Jl. Siliwangi',
                'Jl. Siliwangi No. 45 depan Bank BCA',
                'Kejaksan',
                'Kejaksan',
                'Lampu jalan mati total sejak kemarin malam, ruas jalan menjadi gelap dan rawan kecelakaan.',
                'Sedang',
                'Diverifikasi',
                'Tidak',
                'SRV-001',
            ],
            [
                '2026-02-16',
                'Ibu Siti Rahmawati',
                '085678901234',
                'Kabel PJU Menjuntai ke Jalan Raya',
                'Jl. Dr. Cipto Mangunkusumo No. 12',
                'Kesambi',
                'Kesambi',
                'Kabel listrik PJU putus dan menjuntai ke aspal jalan raya, sangat membahayakan pengendara motor.',
                'Tinggi',
                'Diverifikasi',
                'Tidak',
                '',
            ],
        ];
        $sheet->fromArray($samples, null, 'A2');

        $this->applyTemplateStyles($sheet, 'L', 3, 'Template Import Data Pengaduan PJU');

        return $this->streamTemplate($spreadsheet, 'template-import-pengaduan.xlsx');
    }

    public function importPengaduan(UploadedFile $file): array
    {
        $spreadsheet = IOFactory::load($file->getRealPath());

        // Cari sheet yang memiliki data pengaduan (bisa active sheet atau sheet lain jika multi-sheet)
        $sheet = $spreadsheet->getActiveSheet();
        $rows = $sheet->toArray(null, true, true, true);

        $findHeaderRow = function ($sheetRows) {
            foreach ($sheetRows as $rowIndex => $row) {
                $normalized = array_map(fn($val) => strtolower(trim((string)$val)), $row);
                if (
                    in_array('nama pelapor', $normalized) ||
                    in_array('nama_pelapor', $normalized) ||
                    in_array('judul aduan', $normalized) ||
                    in_array('judul_aduan', $normalized) ||
                    in_array('judul', $normalized) ||
                    in_array('pengaduan', $normalized) ||
                    in_array('lokasi', $normalized) ||
                    in_array('tanggal aduan', $normalized) ||
                    in_array('tanggal kejadian', $normalized)
                ) {
                    return $rowIndex;
                }
            }
            return null;
        };

        $headerRowIndex = $findHeaderRow($rows);

        // Jika active sheet bukan data, cari di sheet lainnya
        if (!$headerRowIndex) {
            foreach ($spreadsheet->getAllSheets() as $ws) {
                $candidateRows = $ws->toArray(null, true, true, true);
                $candidateHeader = $findHeaderRow($candidateRows);
                if ($candidateHeader) {
                    $sheet = $ws;
                    $rows = $candidateRows;
                    $headerRowIndex = $candidateHeader;
                    break;
                }
            }
        }

        if (!$headerRowIndex) {
            return [
                'success' => false,
                'message' => 'Format file tidak sesuai. Kolom header "Nama Pelapor", "Judul Aduan", "Pengaduan", atau "Lokasi" tidak ditemukan.',
                'imported' => 0,
                'updated' => 0,
            ];
        }

        // Deteksi bulan & tahun dari judul sheet / nama sheet jika ada
        $detectedMonth = null;
        $detectedYear = (int) date('Y');

        $monthMap = [
            'januari' => 1, 'jan' => 1,
            'februari' => 2, 'feb' => 2,
            'maret' => 3, 'mar' => 3,
            'april' => 4, 'apr' => 4,
            'mei' => 5, 'may' => 5,
            'juni' => 6, 'jun' => 6,
            'juli' => 7, 'jul' => 7,
            'agustus' => 8, 'ags' => 8, 'agu' => 8,
            'september' => 9, 'sep' => 9,
            'oktober' => 10, 'okt' => 10,
            'november' => 11, 'nov' => 11,
            'desember' => 12, 'des' => 12,
        ];

        // Periksa 5 baris pertama atau nama worksheet
        $headerContext = strtolower($sheet->getTitle() . ' ');
        for ($i = 1; $i <= min(5, count($rows)); $i++) {
            $headerContext .= ' ' . strtolower(implode(' ', array_filter($rows[$i] ?? [])));
        }

        foreach ($monthMap as $mName => $mNum) {
            if (preg_match('/\b' . preg_quote($mName, '/') . '\b/i', $headerContext)) {
                $detectedMonth = $mNum;
                break;
            }
        }
        if (preg_match('/\b(202[0-9])\b/', $headerContext, $ym)) {
            $detectedYear = (int) $ym[1];
        }

        $headerCols = array_map(fn($v) => strtolower(trim((string)$v)), $rows[$headerRowIndex]);
        $colMap = array_flip($headerCols);

        $getVal = function ($row, $possibleNames, $default = null) use ($colMap) {
            foreach ($possibleNames as $name) {
                if (isset($colMap[$name]) && isset($row[$colMap[$name]])) {
                    $v = trim((string)$row[$colMap[$name]]);
                    if ($v !== '') return $v;
                }
            }
            return $default;
        };

        // Hitung total baris yang berisi data untuk distribusi tanggal
        $validDataRows = 0;
        foreach ($rows as $rIdx => $r) {
            if ($rIdx <= $headerRowIndex) continue;
            $checkJ = $getVal($r, ['judul aduan', 'judul_aduan', 'judul', 'pengaduan', 'keluhan', 'pokok aduan', 'masalah']);
            $checkU = $getVal($r, ['uraian gangguan', 'uraian_gangguan', 'uraian', 'deskripsi', 'rincian', 'keterangan']);
            $checkL = $getVal($r, ['lokasi / alamat', 'lokasi', 'alamat', 'nama jalan', 'nama_jalan', 'jalan']);
            $checkN = $getVal($r, ['nama pelapor', 'nama_pelapor', 'nama', 'pelapor']);
            if (!$checkJ && !$checkU && !$checkL && !$checkN) continue;
            if (is_numeric($checkN) && is_numeric($checkL) && (int)$checkN <= 10) continue;
            $validDataRows++;
        }

        $imported = 0;
        $updated = 0;
        $currentRowNum = 0;

        $validKecamatans = Pengaduan::getKecamatans();
        $kelurahanMap = Pengaduan::getKelurahanByKecamatan();

        DB::beginTransaction();
        try {
            foreach ($rows as $rowIndex => $row) {
                if ($rowIndex <= $headerRowIndex) continue;

                $namaPelapor  = $getVal($row, ['nama pelapor', 'nama_pelapor', 'nama', 'pelapor']);
                $nomorTelepon = $getVal($row, ['kontak pelapor', 'kontak', 'alamat no. telp/hp', 'no. telp/hp', 'telp/hp', 'nomor telepon', 'nomor_telepon', 'no telepon', 'no. telepon', 'no hp', 'no. hp', 'no whatsapp', 'no wa', 'telepon', 'hp']);
                $judul        = $getVal($row, ['judul aduan', 'judul_aduan', 'judul', 'pengaduan', 'keluhan', 'pokok aduan', 'masalah']);
                $uraian       = $getVal($row, ['uraian gangguan', 'uraian_gangguan', 'uraian', 'deskripsi', 'rincian', 'keterangan']);
                $lokasi       = $getVal($row, ['lokasi / alamat', 'lokasi', 'alamat', 'nama jalan', 'nama_jalan', 'jalan']);
                $kecamatan    = $getVal($row, ['kecamatan', 'kec']);
                $kelurahan    = $getVal($row, ['kelurahan', 'kel', 'desa']);
                $tglRaw       = $getVal($row, ['tanggal aduan', 'tanggal kejadian', 'tanggal_kejadian', 'tanggal', 'tgl', 'tgl aduan', 'tgl kejadian', 'waktu', 'date']);
                $prioritasRaw = $getVal($row, ['prioritas', 'priority', 'tingkat prioritas', 'severity']);
                $statusRaw    = $getVal($row, ['status', 'status aduan', 'realisasi']);
                $pejabatRaw   = $getVal($row, ['terkait pejabat penting', 'terkait_pejabat_penting', 'pejabat penting', 'pejabat', 'vip']);
                $noSurvey     = $getVal($row, ['no survey pju', 'no survey', 'no_survey', 'nomor survey', 'idpel', 'titik pju', 'titik_pju']);

                // Abaikan jika baris kosong
                if (!$judul && !$uraian && !$lokasi && !$namaPelapor) {
                    continue;
                }

                // Abaikan jika merupakan baris nomor kolom header (misal: 1, 2, 3, 4, 5, 6)
                if (is_numeric($namaPelapor) && is_numeric($lokasi) && (int)$namaPelapor <= 10 && (int)$lokasi <= 10) {
                    continue;
                }

                $currentRowNum++;

                $namaPelapor  = $namaPelapor ?: 'Warga / Masyarakat';
                $nomorTelepon = $nomorTelepon ?: '-';

                if (!$judul) {
                    $judul = $uraian ? mb_substr($uraian, 0, 100) : 'Laporan Pengaduan PJU';
                }
                if (!$uraian) {
                    $uraian = $judul;
                }

                $tglParsed = $this->parseExcelDate($tglRaw, 'Y-m-d');
                if ($tglParsed) {
                    $tanggalKejadian = $tglParsed;
                } elseif ($detectedMonth) {
                    // Jika tidak ada kolom tanggal, gunakan bulan yang terdeteksi dari judul sheet
                    $daysInMonth = cal_days_in_month(CAL_GREGORIAN, $detectedMonth, $detectedYear);
                    $calculatedDay = 1 + (int) floor((($currentRowNum - 1) / max(1, $validDataRows)) * $daysInMonth);
                    if ($calculatedDay > $daysInMonth) $calculatedDay = $daysInMonth;
                    $tanggalKejadian = sprintf('%04d-%02d-%02d', $detectedYear, $detectedMonth, $calculatedDay);
                } else {
                    $tanggalKejadian = date('Y-m-d');
                }

                // Normalisasi Kecamatan
                $matchedKec = null;
                if ($kecamatan) {
                    foreach ($validKecamatans as $vk) {
                        if (strcasecmp($vk, $kecamatan) === 0 || str_contains(strtolower($kecamatan), strtolower($vk))) {
                            $matchedKec = $vk;
                            break;
                        }
                    }
                }
                $kecamatan = $matchedKec ?: ($kecamatan ?: 'Kejaksan');

                // Normalisasi Kelurahan
                $validKel = $kelurahanMap[$kecamatan] ?? [];
                $matchedKel = null;
                if ($kelurahan && !empty($validKel)) {
                    foreach ($validKel as $vkel) {
                        if (strcasecmp($vkel, $kelurahan) === 0 || str_contains(strtolower($kelurahan), strtolower($vkel))) {
                            $matchedKel = $vkel;
                            break;
                        }
                    }
                }
                $kelurahan = $matchedKel ?: ($kelurahan ?: ($validKel[0] ?? 'Kejaksan'));

                $lokasi = $lokasi ?: ($kelurahan . ', Kec. ' . $kecamatan);

                // Normalisasi Prioritas
                $prioLower = strtolower($prioritasRaw ?? '');
                if (str_contains($prioLower, 'tinggi') || str_contains($prioLower, 'high') || str_contains($prioLower, 'darurat') || str_contains($prioLower, 'kritis')) {
                    $prioritas = 'high';
                } elseif (str_contains($prioLower, 'rendah') || str_contains($prioLower, 'low')) {
                    $prioritas = 'low';
                } elseif (str_contains($prioLower, 'sedang') || str_contains($prioLower, 'medium')) {
                    $prioritas = 'medium';
                } else {
                    $prioritas = Pengaduan::deteksiPrioritasOtomatis($judul, $uraian);
                }

                // Normalisasi Status
                $stLower = strtolower($statusRaw ?? '');
                if (str_contains($stLower, 'selesai') || str_contains($stLower, 'nyala') || str_contains($stLower, 'sudah')) {
                    $status = 'selesai';
                } elseif (str_contains($stLower, 'tolak') || str_contains($stLower, 'ditolak')) {
                    $status = 'ditolak';
                } elseif (str_contains($stLower, 'kerja') || str_contains($stLower, 'dikerjakan')) {
                    $status = 'dikerjakan';
                } elseif (str_contains($stLower, 'tugas') || str_contains($stLower, 'ditugaskan')) {
                    $status = 'ditugaskan';
                } elseif (str_contains($stLower, 'baru')) {
                    $status = 'baru';
                } else {
                    $status = 'diverifikasi';
                }

                // Normalisasi Pejabat Penting
                $pejLower = strtolower($pejabatRaw ?? '');
                $terkaitPejabat = in_array($pejLower, ['ya', '1', 'true', 'yes', 'y']);

                // Tautkan Titik PJU
                $titikPjuId = null;
                if ($noSurvey) {
                    $titikPjuId = TitikPju::where('no_survey', $noSurvey)->value('id');
                }
                if (!$titikPjuId) {
                    $titikPjuId = Pengaduan::cariTitikPjuOtomatis($lokasi, $kecamatan, $kelurahan);
                }

                $data = [
                    'nama_pelapor'            => $namaPelapor,
                    'nomor_telepon'           => $nomorTelepon,
                    'judul'                   => $judul,
                    'uraian_gangguan'         => $uraian,
                    'tanggal_kejadian'        => $tanggalKejadian,
                    'lokasi'                  => $lokasi,
                    'kecamatan'               => $kecamatan,
                    'kelurahan'               => $kelurahan,
                    'prioritas'               => $prioritas,
                    'status'                  => $status,
                    'terkait_pejabat_penting' => $terkaitPejabat,
                    'titik_pju_id'            => $titikPjuId,
                ];

                if ($status !== 'baru' && $status !== 'ditolak') {
                    $data['diverifikasi_oleh'] = Auth::id() ?: 1;
                    $data['diverifikasi_pada'] = now();
                }

                // Deteksi update bila ada ID (misal dari berkas ekspor) atau kecocokan tepat
                $existing = null;
                $rawId = $getVal($row, ['id', 'no aduan', 'no. aduan', 'nomor aduan']);
                if ($rawId && is_numeric($rawId)) {
                    $existing = Pengaduan::find((int)$rawId);
                }
                if (!$existing) {
                    $existing = Pengaduan::where('nama_pelapor', $namaPelapor)
                        ->whereDate('tanggal_kejadian', $tanggalKejadian)
                        ->where('lokasi', $lokasi)
                        ->where('judul', $judul)
                        ->first();
                }

                if ($existing) {
                    $existing->update($data);
                    $updated++;
                } else {
                    Pengaduan::create($data);
                    $imported++;
                }
            }
            DB::commit();

            return [
                'success' => true,
                'message' => "Import Pengaduan selesai. Berhasil menambahkan {$imported} data aduan baru dan memperbarui {$updated} data.",
                'imported' => $imported,
                'updated' => $updated,
            ];
        } catch (\Throwable $e) {
            DB::rollBack();
            return [
                'success' => false,
                'message' => 'Gagal mengimpor data pengaduan: ' . $e->getMessage(),
                'imported' => 0,
                'updated' => 0,
            ];
        }
    }
}
