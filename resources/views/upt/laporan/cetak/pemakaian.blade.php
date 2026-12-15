<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Pemakaian Bahan Material PJU</title>
    <style>
        @page { size: A4 landscape; margin: 15mm; }
        body { font-family: 'Times New Roman', serif; font-size: 11pt; line-height: 1.3; color: #000; background: #fff; margin: 0; padding: 0; }
        .no-print { padding: 10px; background: #f1f5f9; text-align: center; border-bottom: 1px solid #cbd5e1; font-family: Arial, sans-serif; }
        .btn-print { background: #b91c1c; color: #fff; border: none; padding: 8px 18px; font-weight: bold; border-radius: 4px; cursor: pointer; }
        .kop-table { width: 100%; border-collapse: collapse; border-bottom: 3px double #000; margin-bottom: 15px; }
        .kop-logo { width: 75px; text-align: center; }
        .kop-logo img { width: 65px; }
        .kop-text { text-align: center; }
        .kop-instansi { font-size: 14pt; font-weight: bold; }
        .kop-upt { font-size: 13pt; font-weight: bold; }
        .kop-kontak { font-size: 8pt; font-family: Arial, sans-serif; }
        .judul-laporan { text-align: center; font-size: 13pt; font-weight: bold; text-decoration: underline; text-transform: uppercase; margin-bottom: 15px; }
        table.data-table { width: 100%; border-collapse: collapse; font-size: 9.5pt; }
        table.data-table th, table.data-table td { border: 1px solid #000; padding: 5px 6px; }
        table.data-table th { background: #f1f5f9; text-align: center; font-weight: bold; }
        .ttd-table { width: 100%; border-collapse: collapse; margin-top: 25px; }
        .ttd-kanan { text-align: center; width: 35%; margin-left: auto; }
        @media print { .no-print { display: none !important; } }
    </style>
</head>
<body>
    <div style="padding: 10px 20px;">
        @include('partials.kop_surat')

        <div class="judul-laporan">
            REKAPITULASI PEMAKAIAN BAHAN DAN MATERIAL PEKERJAAN PJU
            @if(($formatDokumen ?? 'manual') === 'srikandi')
                <div style="font-size: 10pt; font-weight: normal; text-decoration: none; margin-top: 3px;">Nomor : ${nomor_naskah}</div>
            @endif
        </div>

        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 4%;">NO</th>
                    <th style="width: 10%;">TANGGAL</th>
                    <th style="width: 22%;">NAMA BARANG</th>
                    <th style="width: 10%;">VOLUME</th>
                    <th style="width: 14%;">TEKNISI</th>
                    <th style="width: 20%;">LOKASI & KM</th>
                    <th style="width: 20%;">KETERANGAN / KEPERLUAN</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pemakaians as $index => $pb)
                    @php
                        $laporan = $pb->laporanPengerjaan;
                        $teknisi = $laporan?->teknisi?->user;
                        $pengaduan = $laporan?->pengaduan;
                        $suratTugas = $laporan?->suratTugas;
                    @endphp
                    <tr>
                        <td style="text-align: center;">{{ $index + 1 }}</td>
                        <td style="text-align: center;">{{ $pb->tanggal ? \Carbon\Carbon::parse($pb->tanggal)->format('d/m/Y') : '-' }}</td>
                        <td><strong>{{ $pb->barang->nama_barang ?? '-' }}</strong></td>
                        <td style="text-align: center;"><strong>{{ number_format($pb->jumlah, 0, ',', '.') }} {{ $pb->barang->satuan ?? '' }}</strong></td>
                        <td>{{ $teknisi->name ?? '-' }}</td>
                        <td>{{ $pengaduan->lokasi ?? '-' }} {{ $pengaduan ? '(Kec. ' . $pengaduan->kecamatan . ')' : '' }}</td>
                        <td>{{ $pb->keterangan ?? $laporan->uraian_perbaikan ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 15px;">Tidak ada data pemakaian barang.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <table class="ttd-table">
            <tr>
                <td style="width: 65%;"></td>
                <td class="ttd-kanan">
                    @if(($formatDokumen ?? 'manual') === 'srikandi')
                        Cirebon, ${tanggal_naskah}<br>
                        ${jabatan_pengirim}<br><br>
                        ${ttd}<br><br>
                        <strong><u>${nama_pengirim}</u></strong><br>
                        ${pangkat_pengirim}<br>
                        ${nip_pengirim}
                    @else
                        Cirebon, {{ date('d F Y') }}<br>
                        Kepala UPT Penerangan Jalan Umum<br>
                        Dinas Perhubungan Kota Cirebon<br><br><br><br>
                        <strong><u>SURYA AGUNG HERMAWAN, ST., MT</u></strong><br>
                        Pembina IV/a<br>
                        NIP. 19770421 201001 1 004
                    @endif
                </td>
            </tr>
        </table>
    </div>
</body>
</html>
