<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Rekapitulasi Pengaduan PJU</title>
    <style>
        @page {
            size: A4 landscape;
            margin: 12mm 15mm 15mm 15mm;
        }
        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 9pt;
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

        /* Summary Stats Cards/Table */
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
            vertical-align: top;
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

        /* Priority and Status Badges (Standard styles for DomPDF) */
        .badge-priority {
            font-size: 8pt;
            font-weight: bold;
            text-transform: uppercase;
            padding: 2px 4px;
            display: inline-block;
        }
        .prio-high { color: #b91c1c; font-weight: bold; }
        .prio-medium { color: #b45309; font-weight: bold; }
        .prio-low { color: #15803d; font-weight: bold; }

        .status-tag {
            font-size: 8pt;
            font-weight: bold;
            padding: 2px 4px;
            border-radius: 2px;
            display: inline-block;
        }
        .st-baru { color: #854d0e; }
        .st-diverifikasi { color: #0369a1; }
        .st-ditugaskan { color: #1d4ed8; }
        .st-dikerjakan { color: #c2410c; }
        .st-selesai { color: #15803d; }
        .st-ditolak { color: #475569; }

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
        <h3>LAPORAN REKAPITULASI PENGADUAN PJU</h3>
        <p class="sub-title">PERIODE : {{ strtoupper($periodeText ?? 'SEMUA PERIODE') }}</p>
        @if(($formatDokumen ?? 'manual') === 'srikandi')
            <p class="sub-title" style="margin-top: 2px;">Nomor : ${nomor_naskah}</p>
        @endif
    </div>

    
    <table class="filter-info-box" style="border: none;">
        <tr>
            <td style="width: 50%; vertical-align: top; border: none; padding: 0;">
                <strong>Periode:</strong> {{ $periodeText ?? 'Semua Periode' }}
                <br>
                <strong>Kecamatan:</strong> {{ !empty($filters['kecamatan']) ? $filters['kecamatan'] : 'Semua Kecamatan (Kota Cirebon)' }}
            </td>
            <td style="width: 50%; vertical-align: top; text-align: right; border: none; padding: 0;">
                <strong>Status Laporan:</strong> Selesai Ditangani
                <br>
                <strong>Filter Prioritas:</strong>
                @if(!empty($filters['prioritas']))
                    {{ strtoupper($filters['prioritas']) }}
                @else
                    Semua Prioritas
                @endif
                <br>
                <small class="text-muted">Dicetak pada: {{ \Carbon\Carbon::now()->translatedFormat('d F Y, H:i') }} WIB</small>
            </td>
        </tr>
    </table>

    {{-- Tabel Data Pengaduan --}}
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 4%;">No</th>
                <th style="width: 10%;">Tanggal</th>
                <th style="width: 16%;">Pelapor</th>
                <th style="width: 21%;">Lokasi</th>
                <th style="width: 25%;">Uraian Pengaduan</th>
                <th style="width: 12%;">Prioritas</th>
                <th style="width: 12%;">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pengaduans as $index => $p)
                @php
                    $prio = strtolower($p->prioritas ?? 'medium');
                    $pLabel = match($prio) {
                        'high' => 'Tinggi',
                        'low'  => 'Rendah',
                        default => 'Sedang'
                    };
                    $pClass = match($prio) {
                        'high' => 'prio-high',
                        'low'  => 'prio-low',
                        default => 'prio-medium'
                    };
                @endphp
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="text-center">
                        <strong>{{ \Carbon\Carbon::parse($p->tanggal_kejadian)->format('d/m/Y') }}</strong>
                        @if($p->created_at)
                            <br><small class="text-muted">{{ $p->created_at->format('H:i') }} WIB</small>
                        @endif
                    </td>
                    <td>
                        <strong>{{ $p->nama_pelapor }}</strong>
                        @if(!empty($p->nomor_telepon))
                            <br><span style="font-size: 8pt; color: #444;">Telp: {{ $p->nomor_telepon }}</span>
                        @endif
                    </td>
                    <td>
                        <strong>{{ $p->lokasi ?? '-' }}</strong>
                        <br><span class="text-muted" style="font-size: 8pt;">Kec. {{ $p->kecamatan }}{{ $p->kelurahan ? ', Kel. ' . $p->kelurahan : '' }}</span>
                        
                    </td>
                    <td>
                        <strong>{{ $p->judul }}</strong>
                        @if(!empty($p->uraian_gangguan))
                            <br><span style="font-size: 8pt; color: #333;">{{ $p->uraian_gangguan }}</span>
                        @endif
                    </td>
                    <td class="text-center">
                        <span class="badge-priority {{ $pClass }}">{{ $pLabel }}</span>
                    </td>
                    <td class="text-center" style="font-size: 8.5pt;">
                        {{ ucfirst($p->status ?? 'Selesai') }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center" style="padding: 20px;">Tidak ada data laporan pengaduan yang sesuai dengan kriteria filter.</td>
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
