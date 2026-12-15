<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Nota Dinas - {{ $hal }}</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 15mm 20mm 15mm 20mm;
        }
        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 11pt;
            line-height: 1.4;
            color: #000;
            background: #fff;
            margin: 0;
            padding: 0;
        }
        .page-break {
            page-break-before: always;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .text-justify { text-align: justify; }
        .fw-bold { font-weight: bold; }
        .text-uppercase { text-transform: uppercase; }

        /* Judul Nota Dinas */
        .judul-nota {
            text-align: center;
            margin-top: 10px;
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
 
        /* Meta Nota Dinas */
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

        .divider {
            border-top: 2px solid #000;
            border-bottom: 1px solid #000;
            height: 3px;
            margin: 10px 0 16px 0;
        }

        /* Isi Nota Dinas */
        .isi-surat p {
            margin: 0 0 10px 0;
            text-indent: 35px;
            text-align: justify;
        }
        .isi-surat ol {
            margin: 0 0 10px 20px;
            padding-left: 15px;
        }
        .isi-surat li {
            margin-bottom: 6px;
            text-align: justify;
        }

        .ringkasan-box {
            margin: 10px 0 15px 25px;
            border-collapse: collapse;
            font-size: 10.5pt;
        }
        .ringkasan-box td {
            padding: 3px 6px;
            border: none;
            vertical-align: top;
        }

        /* Tanda Tangan */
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

        .tembusan {
            margin-top: 25px;
            font-size: 9.5pt;
            page-break-inside: avoid;
        }
        .tembusan ol {
            margin: 3px 0 0 15px;
            padding-left: 10px;
        }

        /* Lampiran */
        .lampiran-header {
            text-align: right;
            font-size: 9.5pt;
            margin-bottom: 15px;
            border-bottom: 1px dashed #666;
            padding-bottom: 6px;
        }
        .lampiran-title {
            text-align: center;
            font-weight: bold;
            font-size: 12pt;
            text-transform: uppercase;
            margin-bottom: 15px;
        }

        table.data-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 8.5pt;
            margin-bottom: 15px;
        }
        table.data-table th, table.data-table td {
            border: 1px solid #000;
            padding: 4px 5px;
            vertical-align: middle;
        }
        table.data-table th {
            background-color: #f2f2f2;
            text-align: center;
            font-weight: bold;
            text-transform: uppercase;
        }
    </style>
</head>
<body>

    
    
    
    @include('partials.kop_surat')

    @php
        $isSrikandi = ($formatDokumen ?? 'manual') === 'srikandi';
    @endphp

    <div class="judul-nota">
        <h3>NOTA DINAS</h3>
        <p>Nomor : {{ $isSrikandi ? '${nomor_naskah}' : $nomorNota }}</p>
    </div>

    <table class="meta-table">
        <tr>
            <td style="width: 15%;">Kepada Yth.</td>
            <td style="width: 3%;">:</td>
            <td style="width: 82%;"><strong>{{ $kepada }}</strong></td>
        </tr>
        <tr>
            <td>Dari</td>
            <td>:</td>
            <td>{{ $isSrikandi ? '${nama_pengirim}' : 'Kepala UPT Penerangan Jalan Umum' }}</td>
        </tr>
        <tr>
            <td>Tanggal</td>
            <td>:</td>
            <td>{{ $isSrikandi ? '${tanggal_naskah}' : \Carbon\Carbon::parse($tanggalNota)->translatedFormat('d F Y') }}</td>
        </tr>
        <tr>
            <td>Sifat</td>
            <td>:</td>
            <td>{{ $sifat }}</td>
        </tr>
        <tr>
            <td>Lampiran</td>
            <td>:</td>
            <td>1 (satu) Berkas</td>
        </tr>
        <tr>
            <td>Hal</td>
            <td>:</td>
            <td><strong>{{ $hal }}</strong></td>
        </tr>
    </table>

    <div class="divider"></div>

    <div class="isi-surat">
        <p>
            Dalam rangka pelaksanaan tugas pemeliharaan dan penanganan gangguan Penerangan Jalan Umum (PJU) di wilayah Kota Cirebon, bersama ini kami sampaikan laporan realisasi kegiatan teknisi di lapangan periode <strong>{{ $periodeLabel }}</strong> dengan rincian capaian sebagai berikut:
        </p>

        <table class="ringkasan-box">
            <tr>
                <td style="width: 25px;">1.</td>
                <td style="width: 240px;">Total Titik / Kegiatan Penanganan</td>
                <td style="width: 15px;">:</td>
                <td><strong>{{ $totalKegiatan }} Kegiatan</strong></td>
            </tr>
            <tr>
                <td>2.</td>
                <td>Status Realisasi Pekerjaan</td>
                <td>:</td>
                <td><strong style="color: #15803d;">{{ $totalSelesai }} Selesai Ditangani</strong></td>
            </tr>
            <tr>
                <td style="vertical-align: top;">3.</td>
                <td style="vertical-align: top;">Total Volume Material Terpakai</td>
                <td style="vertical-align: top;">:</td>
                <td>
                    <strong>{{ number_format($totalMaterialDipakai, 0, ',', '.') }} Komponen/Item</strong>
                    @if(isset($materialBreakdown) && count($materialBreakdown) > 0)
                        <div style="margin-top: 3px; font-size: 9.5pt; color: #222;">
                            <em>Rincian Material:</em>
                            <ul style="margin: 2px 0 0 16px; padding: 0;">
                                @foreach($materialBreakdown as $mb)
                                    <li>{{ $mb['nama_barang'] }} : <strong>{{ number_format($mb['jumlah'], 0, ',', '.') }} {{ $mb['satuan'] }}</strong></li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </td>
            </tr>
            <tr>
                <td>4.</td>
                <td>Laporan Pengaduan Masyarakat Tertangani</td>
                <td>:</td>
                <td><strong>{{ $totalPengaduan }} Laporan</strong></td>
            </tr>
        </table>

        <p>
            Adapun daftar rincian pengerjaan teknisi, titik lokasi, volume komponen logistik terpasang, tanda tangan pengesahan warga/RT/RW, serta dokumentasi foto hasil perbaikan terlampir secara lengkap dalam naskah lampiran ini.
        </p>

        <p>
            Demikian Nota Dinas ini disampaikan sebagai laporan pelaksanaan tugas dinas dan bahan evaluasi pimpinan. Atas perhatian serta petunjuk Bapak, kami ucapkan terima kasih.
        </p>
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
                    {{ $jabatanPengirim ?? 'Kepala UPT Penerangan Jalan Umum Dinas Perhubungan Kota Cirebon' }}<br><br><br><br><br>
                    <strong><u>{{ $namaPengirim ?? 'SURYA AGUNG HERMAWAN, ST., MT' }}</u></strong><br>
                    {{ $pangkatPengirim ?? 'Pembina IV/a' }}<br>
                    NIP. {{ $nipPengirim ?? '19770421 201001 1 004' }}
                @endif
            </td>
        </tr>
    </table>

    <div class="tembusan">
        <strong><u>Tembusan disampaikan kepada:</u></strong>
        <ol>
            <li>Yth. Sekretaris Dinas Perhubungan Kota Cirebon;</li>
            <li>Pertinggal / Arsip.</li>
        </ol>
    </div>

    
    
    
    <div class="page-break"></div>

    <div class="lampiran-header">
        <table style="width: 100%; border: none;">
            <tr>
                <td style="text-align: left; border: none; font-size: 8.5pt;">
                    <strong>UPT PENERANGAN JALAN UMUM</strong><br>
                    DINAS PERHUBUNGAN KOTA CIREBON
                </td>
                <td style="text-align: right; border: none; font-size: 8.5pt;">
                    <strong>LAMPIRAN NOTA DINAS</strong><br>
                    Nomor : {{ $isSrikandi ? '${nomor_naskah}' : $nomorNota }}<br>
                    Tanggal : {{ $isSrikandi ? '${tanggal_naskah}' : \Carbon\Carbon::parse($tanggalNota)->translatedFormat('d F Y') }}
                </td>
            </tr>
        </table>
    </div>

    <div class="lampiran-title">
        REKAPITULASI KEGIATAN & PEMAKAIAN MATERIAL PJU<br>
        <span style="font-size: 10pt; font-weight: normal;">PERIODE: {{ strtoupper($periodeLabel) }}</span>
    </div>

    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 3%;">NO</th>
                <th style="width: 8%;">TANGGAL</th>
                <th style="width: 15%;">NAMA BARANG</th>
                <th style="width: 6%;">VOLUME</th>
                <th style="width: 6%;">SATUAN</th>
                <th style="width: 16%;">PERBAIKAN / TINDAKAN</th>
                <th style="width: 14%;">LOKASI</th>
                <th style="width: 7%;">REALISASI</th>
                <th style="width: 10%;">FOTO BUKTI</th>
                <th style="width: 9%;">TTD WARGA</th>
                <th style="width: 6%;">TEKNISI</th>
            </tr>
        </thead>
        <tbody>
            @php $no = 1; @endphp
            @forelse($laporans as $lap)
                @if($lap->barangs->isNotEmpty())
                    @foreach($lap->barangs as $b)
                        <tr>
                            <td class="text-center">{{ $no++ }}</td>
                            <td class="text-center">{{ $lap->tanggal_kerja ? \Carbon\Carbon::parse($lap->tanggal_kerja)->format('d/m/Y') : '-' }}</td>
                            <td><strong>{{ $b->nama_barang ?? '-' }}</strong></td>
                            <td class="text-center">{{ number_format($b->pivot->jumlah_dipakai ?? 1, 0, ',', '.') }}</td>
                            <td class="text-center">{{ $b->satuan ?? '-' }}</td>
                            <td>{{ $lap->uraian_perbaikan }}</td>
                            <td>{{ $lap->pengaduan->lokasi ?? '-' }}</td>
                            <td class="text-center">Selesai</td>
                            <td class="text-center">
                                @if($lap->foto_bukti && file_exists(public_path('storage/' . $lap->foto_bukti)))
                                    <img src="{{ public_path('storage/' . $lap->foto_bukti) }}" alt="Foto" style="max-height: 38px; max-width: 50px; object-fit: cover;">
                                @else
                                    <span style="color: #999;">-</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($lap->ttd_warga)
                                    <img src="{{ $lap->ttd_warga }}" alt="TTD" style="max-height: 28px;"><br>
                                @endif
                                <small style="font-size: 7pt;">{{ $lap->nama_warga_penandatangan ?? '-' }}</small>
                            </td>
                            <td class="text-center"><small style="font-size: 7pt;">{{ $lap->teknisi?->user?->name ?? '-' }}</small></td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td class="text-center">{{ $no++ }}</td>
                        <td class="text-center">{{ $lap->tanggal_kerja ? \Carbon\Carbon::parse($lap->tanggal_kerja)->format('d/m/Y') : '-' }}</td>
                        <td class="text-center" style="color: #888;">-</td>
                        <td class="text-center" style="color: #888;">-</td>
                        <td class="text-center" style="color: #888;">-</td>
                        <td>{{ $lap->uraian_perbaikan }}</td>
                        <td>{{ $lap->pengaduan->lokasi ?? '-' }}</td>
                        <td class="text-center">Selesai</td>
                        <td class="text-center">
                            @if($lap->foto_bukti && file_exists(public_path('storage/' . $lap->foto_bukti)))
                                <img src="{{ public_path('storage/' . $lap->foto_bukti) }}" alt="Foto" style="max-height: 38px; max-width: 50px; object-fit: cover;">
                            @else
                                <span style="color: #999;">-</span>
                            @endif
                        </td>
                        <td class="text-center">
                            @if($lap->ttd_warga)
                                <img src="{{ $lap->ttd_warga }}" alt="TTD" style="max-height: 28px;"><br>
                            @endif
                            <small style="font-size: 7pt;">{{ $lap->nama_warga_penandatangan ?? '-' }}</small>
                        </td>
                        <td class="text-center"><small style="font-size: 7pt;">{{ $lap->teknisi?->user?->name ?? '-' }}</small></td>
                    </tr>
                @endif
            @empty
                <tr>
                    <td colspan="11" class="text-center" style="padding: 20px;">Tidak ada data kegiatan pekerjaan teknisi pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    
    <table class="ttd-table" style="margin-top: 20px;">
        <tr>
            <td style="width: 50%;">
                Mengetahui,<br>
                @if($isSrikandi)
                    ${jabatan_pengirim}<br><br>
                    ${ttd}<br><br>
                    <strong><u>${nama_pengirim}</u></strong><br>
                    ${pangkat_pengirim}<br>
                    ${nip_pengirim}
                @else
                    {{ $jabatanPengirim ?? 'Kepala UPT Penerangan Jalan Umum Dinas Perhubungan Kota Cirebon' }}<br><br><br><br>
                    <strong><u>{{ $namaPengirim ?? 'SURYA AGUNG HERMAWAN, ST., MT' }}</u></strong><br>
                    {{ $pangkatPengirim ?? 'Pembina IV/a' }}<br>
                    NIP. {{ $nipPengirim ?? '19770421 201001 1 004' }}
                @endif
            </td>
            <td style="width: 50%; text-align: center;">
                Cirebon, {{ $isSrikandi ? '${tanggal_naskah}' : \Carbon\Carbon::parse($tanggalNota)->translatedFormat('d F Y') }}<br>
                Tim Pelaksana Teknis Lapangan<br>
                UPT PJU Kota Cirebon<br><br><br><br>
                <strong><u>TIM TEKNISI LAPANGAN</u></strong><br>
                Dinas Perhubungan Kota Cirebon
            </td>
        </tr>
    </table>

</body>
</html>
