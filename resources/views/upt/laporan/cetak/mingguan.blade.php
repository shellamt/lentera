<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Kegiatan Mingguan Teknisi PJU - {{ $periodeLabel }}</title>
    <style>
        @page { size: A4 landscape; margin: 15mm; }
        body { font-family: 'Times New Roman', serif; font-size: 11pt; line-height: 1.25; color: #000; background: #fff; margin: 0; padding: 0; }
        .no-print { padding: 10px; background: #f1f5f9; text-align: center; border-bottom: 1px solid #cbd5e1; font-family: Arial, sans-serif; }
        .btn-print { background: #b91c1c; color: #fff; border: none; padding: 8px 18px; font-weight: bold; border-radius: 4px; cursor: pointer; }
        
        .header-title {
            text-align: center;
            font-size: 12pt;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 15px;
            line-height: 1.3;
        }

        table.data-table { width: 100%; border-collapse: collapse; font-size: 9.5pt; margin-bottom: 15px; }
        table.data-table th, table.data-table td { border: 1px solid #000; padding: 5px 6px; }
        table.data-table th { background: #f8fafc; text-align: center; font-weight: bold; text-transform: uppercase; }

        .ttd-table { width: 100%; border-collapse: collapse; margin-top: 20px; font-size: 10.5pt; }
        .ttd-table td { vertical-align: top; }
        .ttd-kiri { width: 50%; }
        .ttd-kanan { width: 50%; text-align: center; }

        @media print { .no-print { display: none !important; } }
    </style>
</head>
<body>
    <div style="padding: 5px 10px;">
        @include('partials.kop_surat')

        <div class="header-title" style="margin-top: 10px; margin-bottom: 15px;">
            LAPORAN KEGIATAN MINGGUAN TEKNISI UPT PENERANGAN JALAN UMUM<br>
            <span style="font-size: 11pt; font-weight: normal; text-decoration: none;">PERIODE: {{ strtoupper($periodeLabel) }}</span>
            @if(($formatDokumen ?? 'manual') === 'srikandi')
                <br><span style="font-size: 10pt; font-weight: normal;">Nomor : ${nomor_naskah}</span>
            @endif
        </div>

        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 4%;">NO</th>
                    <th style="width: 9%;">TANGGAL</th>
                    <th style="width: 14%;">NAMA BARANG</th>
                    <th style="width: 6%;">VOLUME</th>
                    <th style="width: 6%;">SATUAN</th>
                    <th style="width: 15%;">PERBAIKAN / PENGGANTIAN</th>
                    <th style="width: 13%;">LOKASI</th>
                    <th style="width: 8%;">REALISASI</th>
                    <th style="width: 11%;">FOTO BUKTI</th>
                    <th style="width: 11%;">TANDA TANGAN RT/RW</th>
                    <th style="width: 8%;">TEKNISI</th>
                </tr>
            </thead>
            <tbody>
                @php $no = 1; @endphp
                @forelse($laporans as $lap)
                    @if($lap->barangs->isNotEmpty())
                        @foreach($lap->barangs as $b)
                            <tr>
                                <td style="text-align: center;">{{ $no++ }}</td>
                                <td style="text-align: center;">{{ $lap->tanggal_kerja ? \Carbon\Carbon::parse($lap->tanggal_kerja)->format('d/m/Y') : '-' }}</td>
                                <td><strong>{{ $b->nama_barang ?? '-' }}</strong></td>
                                <td style="text-align: center;">{{ number_format($b->pivot->jumlah_dipakai ?? 1, 0, ',', '.') }}</td>
                                <td style="text-align: center;">{{ $b->satuan ?? '-' }}</td>
                                <td>{{ $lap->uraian_perbaikan }}</td>
                                <td>{{ $lap->pengaduan->lokasi ?? '-' }}</td>
                                <td>Selesai</td>
                                <td style="text-align: center;">
                                    @if($lap->foto_bukti && file_exists(public_path('storage/' . $lap->foto_bukti)))
                                        <img src="{{ public_path('storage/' . $lap->foto_bukti) }}" alt="Foto" style="max-height: 40px; max-width: 55px; object-fit: cover;">
                                    @else
                                        <span style="color: #999;">-</span>
                                    @endif
                                </td>
                                <td style="text-align: center;">
                                    @if($lap->ttd_warga)
                                        <img src="{{ $lap->ttd_warga }}" alt="TTD" style="max-height: 35px;"><br>
                                    @endif
                                    <small>{{ $lap->nama_warga_penandatangan ?? '-' }}</small>
                                </td>
                                <td><small>{{ $lap->teknisi?->user?->name ?? '-' }}</small></td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td style="text-align: center;">{{ $no++ }}</td>
                            <td style="text-align: center;">{{ $lap->tanggal_kerja ? \Carbon\Carbon::parse($lap->tanggal_kerja)->format('d/m/Y') : '-' }}</td>
                            <td style="text-align: center; color: #888;">-</td>
                            <td style="text-align: center; color: #888;">-</td>
                            <td style="text-align: center; color: #888;">-</td>
                            <td>{{ $lap->uraian_perbaikan }}</td>
                            <td>{{ $lap->pengaduan->lokasi ?? '-' }}</td>
                            <td>Selesai</td>
                            <td style="text-align: center;">
                                @if($lap->foto_bukti && file_exists(public_path('storage/' . $lap->foto_bukti)))
                                    <img src="{{ public_path('storage/' . $lap->foto_bukti) }}" alt="Foto" style="max-height: 40px; max-width: 55px; object-fit: cover;">
                                @else
                                    <span style="color: #999;">-</span>
                                @endif
                            </td>
                            <td style="text-align: center;">
                                @if($lap->ttd_warga)
                                    <img src="{{ $lap->ttd_warga }}" alt="TTD" style="max-height: 35px;"><br>
                                @endif
                                <small>{{ $lap->nama_warga_penandatangan ?? '-' }}</small>
                            </td>
                            <td><small>{{ $lap->teknisi?->user?->name ?? '-' }}</small></td>
                        </tr>
                    @endif
                @empty
                    <tr>
                        <td colspan="11" style="text-align: center; padding: 25px;">Tidak ada catatan kegiatan teknisi pada periode ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <table class="ttd-table">
            <tr>
                <td class="ttd-kiri">
                    @if(($formatDokumen ?? 'manual') === 'srikandi')
                        Mengetahui<br>
                        ${jabatan_pengirim}<br><br>
                        ${ttd}<br><br>
                        <strong><u>${nama_pengirim}</u></strong><br>
                        ${pangkat_pengirim}<br>
                        ${nip_pengirim}
                    @else
                        Mengetahui<br>
                        Kepala UPT Penerangan Jalan Umum<br>
                        Dinas Perhubungan Kota Cirebon<br><br><br><br>
                        <strong><u>SURYA AGUNG HERMAWAN, ST., MT</u></strong><br>
                        Pembina IV/a<br>
                        NIP. 19770421 201001 1 004
                    @endif
                </td>
                <td class="ttd-kanan">
                    @if(($formatDokumen ?? 'manual') === 'srikandi')
                        Cirebon, ${tanggal_naskah}<br>
                    @else
                        Cirebon, {{ \Carbon\Carbon::parse($tanggalAkhir)->translatedFormat('d F Y') }}<br>
                    @endif
                    Tim UPT Penerangan Jalan Umum<br>
                    Dinas Perhubungan Kota Cirebon<br><br><br><br>
                    <strong><u>TIM TEKNISI LAPANGAN</u></strong><br>
                    UPT PJU Dishub Kota Cirebon
                </td>
            </tr>
        </table>
    </div>
</body>
</html>
