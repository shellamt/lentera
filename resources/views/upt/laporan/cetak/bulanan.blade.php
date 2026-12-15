<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Bulanan PJU - {{ $namaBulan }}</title>
    <style>
        @page { size: A4 landscape; margin: 15mm; }
        body { font-family: 'Times New Roman', Times, serif; font-size: 10pt; line-height: 1.3; color: #000; }
        
        
        .report-title { text-align: center; font-weight: bold; font-size: 12pt; text-decoration: underline; margin-bottom: 5px; text-transform: uppercase; }
        .report-subtitle { text-align: center; font-size: 11pt; margin-bottom: 25px; }

        .section-title { font-weight: bold; font-size: 10.5pt; margin-top: 15px; margin-bottom: 8px; text-transform: uppercase; }

        table { width: 100%; border-collapse: collapse; margin-bottom: 15px; font-size: 9pt; }
        th, td { border: 1px solid #000; padding: 5px 6px; }
        th { background-color: #f0f0f0; text-align: center; font-weight: bold; }
        
        .text-center { text-align: center; }
        
        .summary-table { width: 60%; border-collapse: collapse; margin-bottom: 15px; font-size: 9.5pt; }
        .summary-table th, .summary-table td { border: 1px solid #000; padding: 5px; }
        
        .signature { width: 100%; margin-top: 30px; page-break-inside: avoid; }
        .signature td { border: none; padding: 0; }
    </style>
</head>
<body>
    @include('partials.kop_surat')

    <div class="report-title">LAPORAN {{ str_starts_with($namaBulan, 'Triwulan') ? 'TRIWULAN' : 'BULANAN' }} KEGIATAN UPT PJU</div>
    <div class="report-subtitle">
        PERIODE : {{ strtoupper($namaBulan) }}
        @if(($formatDokumen ?? 'manual') === 'srikandi')
            <br><span style="font-size: 10pt;">Nomor : ${nomor_naskah}</span>
        @endif
    </div>

    <div class="section-title">A. REKAPITULASI PENGADUAN MASYARAKAT</div>
    <table class="summary-table">
        <thead>
            <tr>
                <th style="width: 10%;">No</th>
                <th>Status Pengaduan</th>
                <th style="width: 25%;">Jumlah</th>
            </tr>
        </thead>
        <tbody>
            @php
                $statuses = [
                    'baru' => 'Baru (Menunggu Verifikasi)', 
                    'diverifikasi' => 'Diverifikasi', 
                    'ditugaskan' => 'Ditugaskan ke Teknisi', 
                    'dikerjakan' => 'Sedang Dikerjakan', 
                    'selesai' => 'Selesai Penanganan', 
                    'ditolak' => 'Ditolak'
                ];
                $no = 1;
            @endphp
            @foreach($statuses as $key => $label)
                <tr>
                    <td class="text-center">{{ $no++ }}</td>
                    <td>{{ $label }}</td>
                    <td class="text-center"><strong>{{ $pengaduans->where('status', $key)->count() }}</strong></td>
                </tr>
            @endforeach
            <tr>
                <td colspan="2" style="text-align: right; font-weight: bold;">Total Pengaduan Masuk</td>
                <td class="text-center"><strong>{{ $pengaduans->count() }}</strong></td>
            </tr>
        </tbody>
    </table>

    <div class="section-title">B. REKAPITULASI PEKERJAAN LAPANGAN & PEMAKAIAN MATERIAL</div>
    <table>
        <thead>
            <tr>
                <th style="width: 4%;">No</th>
                <th style="width: 9%;">Tanggal</th>
                <th style="width: 16%;">Nama Barang</th>
                <th style="width: 6%;">Volume</th>
                <th style="width: 6%;">Satuan</th>
                <th style="width: 18%;">Uraian Pekerjaan</th>
                <th style="width: 14%;">Lokasi</th>
                <th style="width: 7%;">Realisasi</th>
                <th style="width: 9%;">Foto Bukti</th>
                <th style="width: 11%;">Teknisi</th>
            </tr>
        </thead>
        <tbody>
            @php $noPek = 1; @endphp
            @forelse($laporanPekerjaan as $lap)
                @if($lap->barangs->isNotEmpty())
                    @foreach($lap->barangs as $b)
                        <tr>
                            <td class="text-center">{{ $noPek++ }}</td>
                            <td class="text-center">{{ $lap->tanggal_kerja ? \Carbon\Carbon::parse($lap->tanggal_kerja)->format('d/m/Y') : '-' }}</td>
                            <td><strong>{{ $b->nama_barang ?? '-' }}</strong></td>
                            <td class="text-center"><strong>{{ number_format($b->pivot->jumlah_dipakai ?? 1, 0, ',', '.') }}</strong></td>
                            <td class="text-center">{{ $b->satuan ?? '-' }}</td>
                            <td>{{ $lap->uraian_perbaikan ?? $lap->uraian_pekerjaan ?? '-' }}</td>
                            <td>{{ $lap->pengaduan->lokasi ?? $lap->lokasi ?? '-' }}</td>
                            <td class="text-center">Selesai</td>
                            <td class="text-center">
                                @if($lap->foto_bukti && file_exists(public_path('storage/' . $lap->foto_bukti)))
                                    <img src="{{ public_path('storage/' . $lap->foto_bukti) }}" alt="Foto" style="max-height: 38px; max-width: 50px; object-fit: cover;">
                                @else
                                    <span style="color: #999;">-</span>
                                @endif
                            </td>
                            <td><small>{{ $lap->teknisi?->user?->name ?? '-' }}</small></td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td class="text-center">{{ $noPek++ }}</td>
                        <td class="text-center">{{ $lap->tanggal_kerja ? \Carbon\Carbon::parse($lap->tanggal_kerja)->format('d/m/Y') : '-' }}</td>
                        <td class="text-center" style="color: #999;">-</td>
                        <td class="text-center" style="color: #999;">-</td>
                        <td class="text-center" style="color: #999;">-</td>
                        <td>{{ $lap->uraian_perbaikan ?? $lap->uraian_pekerjaan ?? '-' }}</td>
                        <td>{{ $lap->pengaduan->lokasi ?? $lap->lokasi ?? '-' }}</td>
                        <td class="text-center">Selesai</td>
                        <td class="text-center">
                            @if($lap->foto_bukti && file_exists(public_path('storage/' . $lap->foto_bukti)))
                                <img src="{{ public_path('storage/' . $lap->foto_bukti) }}" alt="Foto" style="max-height: 38px; max-width: 50px; object-fit: cover;">
                            @else
                                <span style="color: #999;">-</span>
                            @endif
                        </td>
                        <td><small>{{ $lap->teknisi?->user?->name ?? '-' }}</small></td>
                    </tr>
                @endif
            @empty
                <tr>
                    <td colspan="10" class="text-center">Tidak ada laporan pekerjaan teknisi pada bulan ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="section-title">C. REKAPITULASI BARANG MASUK</div>
    <table>
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 15%;">Tanggal</th>
                <th style="width: 40%;">Nama Barang</th>
                <th style="width: 15%;">Volume</th>
                <th style="width: 25%;">Sumber</th>
            </tr>
        </thead>
        <tbody>
            @forelse($mutasiMasuk as $i => $m)
                <tr>
                    <td class="text-center">{{ $i + 1 }}</td>
                    <td class="text-center">{{ \Carbon\Carbon::parse($m->tanggal)->format('d/m/Y') }}</td>
                    <td>{{ $m->barang?->nama_barang ?? '-' }}</td>
                    <td class="text-center">{{ number_format($m->jumlah, 0, ',', '.') }} {{ $m->barang?->satuan ?? '' }}</td>
                    <td class="text-center">{{ strtoupper($m->sumber ?? 'APBD') }}{{ $m->supplier ? ' (' . $m->supplier . ')' : '' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">Tidak ada data mutasi barang masuk pada bulan ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="section-title">D. REKAPITULASI BARANG KELUAR</div>
    <table>
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 15%;">Tanggal</th>
                <th style="width: 40%;">Nama Barang</th>
                <th style="width: 15%;">Volume</th>
                <th style="width: 25%;">Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($mutasiKeluar as $i => $m)
                <tr>
                    <td class="text-center">{{ $i + 1 }}</td>
                    <td class="text-center">{{ \Carbon\Carbon::parse($m->tanggal)->format('d/m/Y') }}</td>
                    <td>{{ $m->barang?->nama_barang ?? '-' }}</td>
                    <td class="text-center">{{ number_format($m->jumlah, 0, ',', '.') }} {{ $m->barang?->satuan ?? '' }}</td>
                    <td>{{ $m->keterangan ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">Tidak ada data mutasi barang keluar pada bulan ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <table class="signature">
        <tr>
            <td style="width: 60%;"></td>
            <td style="width: 40%; text-align: center;">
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
