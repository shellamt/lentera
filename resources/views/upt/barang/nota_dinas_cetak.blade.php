<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Nota Dinas - {{ $meta['nomor_nota'] }}</title>
    <style>
        @page {
            size: A4 portrait;
            /* Margin bawah dibuat lebih lega untuk keterangan BSrE di footer */
            margin: 15mm 20mm 25mm 20mm;
        }
        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 11pt;
            line-height: 1.35;
            color: #000;
            background: #fff;
            margin: 0;
            padding: 0;
        }

        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .text-justify { text-align: justify; }
        .fw-bold { font-weight: bold; }

        /* KOP SURAT */
        .kop-header {
            text-align: center;
            margin-bottom: 12px;
            width: 100%;
        }
        .kop-table {
            width: 100%;
            border-collapse: collapse;
            border: none;
            margin: 0 auto;
        }
        .kop-table td {
            border: none;
            vertical-align: middle;
        }
        .kop-logo {
            width: 75px;
            text-align: center;
            padding-right: 12px;
        }
        .kop-logo img {
            width: 70px;
            height: auto;
        }
        .kop-text {
            text-align: center;
        }
        .kop-text .instansi-1 {
            font-size: 13pt;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            line-height: 1.2;
        }
        .kop-text .instansi-2 {
            font-size: 15pt;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-top: 2px;
            line-height: 1.2;
        }
        .kop-text .instansi-3 {
            font-size: 12pt;
            font-weight: bold;
            text-transform: uppercase;
            margin-top: 2px;
            line-height: 1.2;
        }
        .kop-text .alamat {
            font-size: 9pt;
            margin-top: 4px;
            line-height: 1.2;
        }
        .kop-line-thick {
            border-top: 3px solid #000;
            margin-top: 8px;
            width: 100%;
        }
        .kop-line-thin {
            border-top: 1px solid #000;
            margin-top: 2px;
            margin-bottom: 15px;
            width: 100%;
        }

        /* JUDUL NOTA DINAS */
        .judul-nota {
            text-align: center;
            margin-top: 8px;
            margin-bottom: 15px;
        }
        .judul-nota h3 {
            margin: 0;
            font-size: 14pt;
            letter-spacing: 1.5px;
            text-decoration: underline;
            text-transform: uppercase;
        }
        .judul-nota p {
            margin: 3px 0 0 0;
            font-size: 11pt;
        }

        /* META NOTA DINAS */
        .meta-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
            font-size: 11pt;
        }
        .meta-table td {
            vertical-align: top;
            padding: 3px 0;
            border: none;
        }
        .meta-table .label {
            width: 90px;
        }
        .meta-table .colon {
            width: 20px;
            text-align: center;
        }

        .meta-divider {
            border-top: 1px solid #000;
            margin: 8px 0 14px 0;
        }

        /* ISI SURAT */
        .isi-pengantar {
            text-align: justify;
            margin-bottom: 14px;
            text-indent: 30px;
            line-height: 1.4;
        }

        /* TABEL BARANG */
        .items-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            margin-bottom: 15px;
            font-size: 10pt;
        }
        .items-table th, .items-table td {
            border: 1px solid #000;
            padding: 5px 6px;
            vertical-align: middle;
            word-wrap: break-word;
        }
        .items-table th {
            background-color: #f2f2f2;
            text-align: center;
            font-weight: bold;
            text-transform: uppercase;
        }
        .items-table .text-center { text-align: center; }
        .items-table .text-nowrap { white-space: nowrap; }

        /* TANDA TANGAN (TTE SRIKANDI / BSrE) */
        .ttd-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
            page-break-inside: avoid;
        }
        .ttd-table td {
            vertical-align: top;
            border: none;
            padding: 0;
        }
        /* Ruang kosong untuk QR code + stempel TTE dari Srikandi/BSrE (±2,5 x 2,5 cm) */
        .ruang-tte {
            height: 85px;
            margin: 6px 0;
        }

        @if(empty($isPdf))
        @media screen {
            body {
                background: #f1f5f9;
                padding: 20px 10px;
            }
            .page-container {
                max-width: 210mm;
                min-height: 297mm;
                margin: 0 auto;
                background: #fff;
                padding: 15mm 20mm 25mm 20mm;
                box-shadow: 0 4px 15px rgba(0,0,0,0.1);
                box-sizing: border-box;
            }
            .no-print {
                max-width: 210mm;
                margin: 0 auto 15px auto;
                padding: 10px 16px;
                background: #ffffff;
                border: 1px solid #cbd5e1;
                border-radius: 8px;
                display: flex;
                justify-content: space-between;
                align-items: center;
                box-shadow: 0 2px 4px rgba(0,0,0,0.05);
                font-family: Arial, sans-serif;
                font-size: 13px;
            }
        }
        @else
        .page-container {
            width: 100%;
            margin: 0;
            padding: 0;
            background: #fff;
        }
        @endif
        @media print {
            .no-print { display: none !important; }
            body { background: #fff; padding: 0; }
            .page-container { padding: 0; margin: 0; box-shadow: none; }
        }
    </style>
</head>
<body>

    <div class="page-container">

    <div class="kop-header">
        <table class="kop-table">
            <tr>
                <td class="kop-logo">
                    @php
                        $logoSrc = \App\Support\PrintLogo::dataUri();
                    @endphp
                    @if($logoSrc)
                        <img src="{{ $logoSrc }}" alt="Logo Kota Cirebon">
                    @endif
                </td>
                <td class="kop-text">
                    <div class="instansi-1">PEMERINTAH KOTA CIREBON</div>
                    <div class="instansi-2">DINAS PERHUBUNGAN</div>
                    <div class="instansi-3">UPT PENERANGAN JALAN UMUM</div>
                    <div class="alamat">Jl. Dukuh Semar No.9, Drajat, Kec. Kesambi, Kota Cirebon, Jawa Barat 45133</div>
                </td>
                <td style="width: 75px;"></td>
            </tr>
        </table>
        <div class="kop-line-thick"></div>
        <div class="kop-line-thin"></div>
    </div>

    
    @php
        $isSrikandi = ($meta['format_dokumen'] ?? 'manual') === 'srikandi';
    @endphp

    <div class="judul-nota">
        <h3>NOTA DINAS</h3>
        <p>Nomor : {{ $isSrikandi ? '${nomor_naskah}' : ($meta['nomor_nota'] ?: '-') }}</p>
    </div>

    
    <table class="meta-table">
        <tr>
            <td class="label">Kepada</td>
            <td class="colon">:</td>
            <td>Yth. {{ $meta['kepada'] }}</td>
        </tr>
        <tr>
            <td class="label">Dari</td>
            <td class="colon">:</td>
            <td>{{ $isSrikandi ? '${nama_pengirim}' : $meta['dari'] }}</td>
        </tr>
        <tr>
            <td class="label">Tanggal</td>
            <td class="colon">:</td>
            <td>{{ $isSrikandi ? '${tanggal_naskah}' : \Carbon\Carbon::parse($meta['tanggal_nota'])->translatedFormat('d F Y') }}</td>
        </tr>
        <tr>
            <td class="label">Sifat</td>
            <td class="colon">:</td>
            <td>{{ $meta['sifat'] ?? 'Biasa' }}</td>
        </tr>
        <tr>
            <td class="label">Perihal</td>
            <td class="colon">:</td>
            <td><strong>{{ $meta['perihal'] }}</strong></td>
        </tr>
    </table>

    <div class="meta-divider"></div>

    
    <div class="isi-pengantar">
        {{ $meta['alasan'] ?? 'Sehubungan dengan tingginya intensitas perbaikan lampu penerangan jalan umum di Kota Cirebon dan persediaan di Gudang UPT menipis, bersama ini kami mengajukan permohonan material suku cadang PJU dari Kantor Bima sebagai berikut:' }}
    </div>

    
    <table class="items-table">
        <thead>
            <tr>
                <th class="text-nowrap" style="width: 7%;">No</th>
                <th style="width: 33%;">Nama Barang</th>
                <th style="width: 15%;">Kode Barang</th>
                <th class="text-nowrap" style="width: 10%;">Jumlah</th>
                <th class="text-nowrap" style="width: 10%;">Satuan</th>
                <th style="width: 25%;">Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($items as $idx => $it)
                <tr>
                    <td class="text-center text-nowrap">{{ $loop->iteration }}</td>
                    <td><strong>{{ $it['barang']->nama_barang }}</strong></td>
                    <td class="text-center">{{ $it['barang']->kode_barang }}</td>
                    <td class="text-center text-nowrap"><strong>{{ number_format($it['jumlah'], 0, ',', '.') }}</strong></td>
                    <td class="text-center text-nowrap">{{ $it['satuan'] }}</td>
                    <td>{{ $it['keterangan'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="isi-pengantar" style="margin-top: 10px;">
        Demikian Nota Dinas ini kami sampaikan, atas perhatian dan kerjasamanya kami ucapkan terima kasih.
    </div>

    <table class="ttd-table">
        <tr>
            <td style="width: 50%;"></td>
            <td style="width: 50%; text-align: center;">
                @if($isSrikandi)
                    <strong>${jabatan_pengirim}</strong><br><br>
                    ${ttd}<br><br>
                    <strong><u>${nama_pengirim}</u></strong><br>
                    ${pangkat_pengirim}<br>
                    ${nip_pengirim}
                @else
                    <strong>{{ $meta['jabatan_kepala_upt'] ?? 'Kepala UPT Penerangan Jalan Umum Dinas Perhubungan Kota Cirebon' }}</strong>

                    <div class="ruang-tte"></div>

                    @if(!empty($meta['nama_kepala_upt']))
                        <strong><u>{{ $meta['nama_kepala_upt'] }}</u></strong><br>
                    @endif
                    @if(!empty($meta['pangkat_kepala_upt']))
                        {{ $meta['pangkat_kepala_upt'] }}<br>
                    @endif
                    @if(!empty($meta['nip_kepala_upt']))
                        NIP. {{ $meta['nip_kepala_upt'] }}
                    @endif
                @endif
            </td>
        </tr>
    </table>

    </div>

</body>
</html>