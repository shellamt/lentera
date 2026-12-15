<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Tugas — {{ $suratTugas->nomor_surat }}</title>
    <style>
        /* ── GLOBAL STYLE ── */
        @import url('https://fonts.googleapis.com/css2?family=Noto+Serif:ital@0;1&display=swap');

        * { box-sizing: border-box; }

        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 12pt;
            line-height: 1.5;
            color: #000;
            margin: 0;
            padding: 0;
        }

        @page {
            margin: 1.5cm 2cm;
        }

        .page {
            /* Let the block level element naturally fill the width without explicit 100% */
            padding: 0;
            margin: 0;
        }

        /* KOP SURAT */
        .kop {
            width: 100%;
            margin-bottom: 10px;
            border-collapse: collapse;
        }
        .kop td {
            vertical-align: middle;
        }
        .kop-logo img {
            width: 75px;
            height: auto;
        }
        .kop-text {
            text-align: center;
        }
        .kop-text .kop-instansi-1 { font-size: 13pt; font-weight: normal; }
        .kop-text .kop-instansi-2 { font-size: 16pt; font-weight: bold; letter-spacing: 1px; }
        .kop-text .kop-instansi-3 { font-size: 12pt; font-weight: normal; }
        .kop-text .kop-alamat { font-size: 9pt; color: #444; margin-top: 2px; }

        .kop-border-thick { border-top: 3px solid #000; margin-top: 8px; }
        .kop-border-thin  { border-top: 1px solid #000; margin-top: 2px; margin-bottom: 18px; }

        /* JUDUL SURAT */
        .surat-judul { text-align: center; margin-bottom: 16px; }
        .surat-judul h2 { font-size: 14pt; font-weight: bold; text-decoration: underline; letter-spacing: 2px; }
        .surat-judul p { font-size: 11pt; }

        /* ISI */
        .surat-isi p { margin-bottom: 8px; font-size: 11pt; text-align: justify; }

        /* TABLE SETUP FOR DOMPDF */
        table.tbl-bordered { width: 100%; border-collapse: collapse; table-layout: fixed; }
        table.tbl-bordered th, table.tbl-bordered td {
            border: 1px solid #000;
            padding: 6px 8px;
            font-size: 10pt;
            vertical-align: top;
            word-wrap: break-word;
        }
        table.tbl-bordered thead th {
            background: #f0f0f0;
            font-weight: bold;
            text-align: center;
        }
        .text-center { text-align: center; }

        /* TANDA TANGAN */
        .ttd-block { margin-top: 24px; page-break-inside: avoid; }
        .ttd-block table td { padding: 3px; font-size: 10pt; }
    </style>
</head>
<body>

<div class="page">
    
    @include('partials.kop_surat')

    
    <div class="surat-judul">
        <h2>SURAT TUGAS</h2>
        <p>Nomor: {{ $suratTugas->nomor_surat }}</p>
    </div>

    
    <div class="surat-isi">
        <p>Kepala UPT Penerangan Jalan Umum Dinas Perhubungan Kota Cirebon, dengan ini menugaskan kepada personel berikut:</p>
    </div>

    
    <div style="margin: 10px 0 14px 0;">
        <table class="tbl-bordered">
            <thead>
                <tr>
                    <th width="10%">No</th>
                    <th width="60%">Nama Teknisi</th>
                    <th width="30%">Tim</th>
                </tr>
            </thead>
            <tbody>
                @foreach($suratTugas->teknisis as $index => $teknisi)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $teknisi->nama ?? $teknisi->user?->name }}</td>
                    <td class="text-center">Tim {{ ucfirst($suratTugas->tim) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    
    <div class="surat-isi">
        <p>Untuk melaksanakan pemeriksaan, perbaikan, dan/atau pemeliharaan Penerangan Jalan Umum (PJU) berdasarkan laporan pengaduan berikut:</p>
    </div>

    
    <div style="margin: 10px 0 14px 0;">
        <table class="tbl-bordered">
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th width="25%">Pelapor / Kecamatan</th>
                    <th width="35%">Lokasi</th>
                    <th width="35%">Uraian Gangguan</th>
                </tr>
            </thead>
            <tbody>
                @foreach($suratTugas->pengaduans as $index => $pengaduan)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $pengaduan->nama_pelapor }}<br><small>({{ $pengaduan->kecamatan }})</small></td>
                    <td>{{ $pengaduan->lokasi }}</td>
                    <td>{{ \Illuminate\Support\Str::limit($pengaduan->uraian_gangguan, 120) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    
    <div class="surat-isi">
        <p>Agar melaksanakan tugas ini dengan penuh tanggung jawab, disiplin, dan melaporkan hasilnya kepada Kepala UPT PJU Dinas Perhubungan Kota Cirebon.</p>
    </div>

    
    <div class="ttd-block">
        <table style="width:100%;">
            <tr>
                <td style="width:55%;"></td>
                <td style="width:45%;text-align:center;font-size:10pt;">
                    Cirebon, {{ \Carbon\Carbon::parse($suratTugas->tanggal)->translatedFormat('d F Y') }}<br>
                    <strong>Kepala UPT Penerangan Jalan Umum</strong><br>
                    <strong>Dinas Perhubungan Kota Cirebon,</strong><br>
                    
                    <div style="height: 75px; line-height: 75px;">&nbsp;</div>
                    <strong><u style="text-decoration: underline;">SURYA AGUNG HERMAWAN, ST., MT</u></strong><br>
                    Pembina IV/a<br>
                    NIP. 19770421 201001 1 004
                </td>
            </tr>
        </table>
    </div>

</div>

</body>
</html>
