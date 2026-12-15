<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Rekapitulasi Stok Barang PJU</title>
    <style>
        @page {
            size: A4 landscape;
            margin: 12mm 15mm 15mm 15mm;
        }
        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 9.5pt;
            line-height: 1.25;
            color: #000;
            background: #fff;
            margin: 0;
            padding: 0;
        }
        
        .header-title {
            text-align: center;
            margin-top: 5px;
            margin-bottom: 12px;
        }
        .header-title h3 {
            margin: 0 0 4px 0;
            font-size: 13pt;
            font-weight: bold;
            text-transform: uppercase;
            text-decoration: underline;
            letter-spacing: 0.5px;
        }
        .header-title .sub-title {
            font-size: 10pt;
            margin: 0;
            font-weight: normal;
        }

        .filter-info-box {
            width: 100%;
            margin-bottom: 10px;
            border-bottom: 1px dashed #666;
            padding-bottom: 5px;
            font-size: 8.5pt;
        }

        /* Summary Stats Table */
        .rekap-summary-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
            font-size: 8.5pt;
        }
        .rekap-summary-table td {
            border: 1px solid #444;
            padding: 4px 8px;
            background: #fbfbfb;
        }
        .rekap-summary-table .label {
            font-weight: bold;
            color: #333;
        }
        .rekap-summary-table .val {
            font-weight: bold;
            text-align: center;
            font-size: 9.5pt;
        }

        /* Data Table */
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 5px;
            font-size: 8.5pt;
        }
        table.data-table th, 
        table.data-table td {
            border: 1px solid #000;
            padding: 5px 6px;
            vertical-align: middle;
        }
        table.data-table th {
            background-color: #f0f0f0;
            font-weight: bold;
            text-align: center;
            text-transform: uppercase;
            font-size: 8.5pt;
        }
        table.data-table tr {
            page-break-inside: avoid;
        }

        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .fw-bold { font-weight: bold; }
        .text-muted { color: #555; }

        /* Signature block */
        .signature-table {
            width: 100%;
            margin-top: 25px;
            page-break-inside: avoid;
            font-size: 9.5pt;
            border-collapse: collapse;
        }
        .signature-table td {
            border: none;
            padding: 0;
            vertical-align: top;
        }
    </style>
</head>
<body>
    
    @include('partials.kop_surat')

    <div class="header-title">
        <h3>LAPORAN REKAPITULASI STOK & MUTASI BARANG PJU</h3>
        <p class="sub-title">PERIODE : {{ strtoupper($periodeText ?? 'SEMUA PERIODE') }}</p>
        @if(($formatDokumen ?? 'manual') === 'srikandi')
            <p class="sub-title" style="margin-top: 2px;">Nomor : ${nomor_naskah}</p>
        @endif
    </div>

    
    <table class="filter-info-box" style="border: none;">
        <tr>
            <td style="width: 50%; vertical-align: top; border: none; padding: 0;">
                <strong>Periode:</strong> {{ $periodeText ?? 'Semua Periode' }}
            </td>
            <td style="width: 50%; vertical-align: top; text-align: right; border: none; padding: 0;">
                <strong>Dicetak Pada:</strong> {{ \Carbon\Carbon::now()->translatedFormat('d F Y, H:i') }} WIB
                <br>
                <strong>Total Data:</strong> {{ number_format($barangs->count(), 0, ',', '.') }} Jenis Barang
            </td>
        </tr>
    </table>

    
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 4%;">No</th>
                <th style="width: 13%;">Kode Barang</th>
                <th style="width: 29%;">Nama Barang & Spesifikasi</th>
                <th style="width: 18%;">Penyedia</th>
                <th style="width: 10%;">Stok Awal</th>
                <th style="width: 8%;">Masuk</th>
                <th style="width: 8%;">Keluar</th>
                <th style="width: 10%;">Stok Akhir</th>
            </tr>
        </thead>
        <tbody>
            @forelse($barangs as $index => $b)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="text-center">{{ $b->kode_barang }}</td>
                    <td>
                        <strong>{{ $b->nama_barang }}</strong>
                    </td>
                    <td>{{ $b->supplier ?: '—' }}</td>
                    <td class="text-center">{{ number_format($b->stok_awal ?? 0, 0, ',', '.') }}</td>
                    <td class="text-center">
                        {{ number_format($b->mutasi_masuk ?? 0, 0, ',', '.') }}
                    </td>
                    <td class="text-center">
                        {{ number_format($b->mutasi_keluar ?? 0, 0, ',', '.') }}
                    </td>
                    <td class="text-center" style="font-weight: bold;">
                        {{ number_format($b->stok_akhir ?? 0, 0, ',', '.') }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center" style="padding: 20px;">Tidak ada data barang yang sesuai dengan filter.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    
    <table class="signature-table">
        <tr>
            <td style="width: 65%;"></td>
            <td style="width: 35%; text-align: center;">
                @if(($formatDokumen ?? 'manual') === 'srikandi')
                    Cirebon, ${tanggal_naskah}<br>
                    ${jabatan_pengirim}<br><br>
                    ${ttd}<br><br>
                    <strong><u>${nama_pengirim}</u></strong><br>
                    ${pangkat_pengirim}<br>
                    ${nip_pengirim}
                @else
                    Cirebon, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}<br>
                    Kepala UPT Penerangan Jalan Umum<br>
                    Dinas Perhubungan Kota Cirebon<br><br><br><br><br>
                    <strong><u>SURYA AGUNG HERMAWAN, ST., MT</u></strong><br>
                    Pembina IV/a<br>
                    NIP. 19770421 201001 1 004
                @endif
            </td>
        </tr>
    </table>
</body>
</html>
