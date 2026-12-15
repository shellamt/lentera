@extends('layouts.admin')

@section('title', 'Laporan Harian Teknisi')

@section('content')
@php $rp = (Auth::check() && Auth::user()->isKepalaUpt()) ? 'kepala.' : 'upt.'; @endphp
<div class="page-header-wrap">
    <div>
        <h1 class="page-title">Laporan Pekerjaan Teknisi</h1>
        <p class="page-desc">Data seluruh riwayat pengerjaan laporan kerusakan oleh teknisi di lapangan.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route($rp . 'data.laporan.harian.export', ['tanggal' => $tanggal]) }}" class="btn btn-outline-success">
            <i class="bi bi-file-earmark-excel me-1"></i> Export Excel
        </a>
        <div class="btn-group">
            <button type="button" class="btn btn-dishub-primary dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="bi bi-printer me-1"></i> Cetak PDF
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                <li>
                    <a class="dropdown-item" href="{{ route($rp . 'laporan.harian', ['tanggal' => $tanggal, 'print' => 1, 'format_dokumen' => 'manual']) }}" target="_blank">
                        <i class="bi bi-pencil-square text-primary me-2"></i> Format Manual
                    </a>
                </li>
                <li>
                    <a class="dropdown-item" href="{{ route($rp . 'laporan.harian', ['tanggal' => $tanggal, 'print' => 1, 'format_dokumen' => 'srikandi']) }}" target="_blank">
                        <i class="bi bi-qr-code text-success me-2"></i> Format SRIKANDI
                    </a>
                </li>
            </ul>
        </div>
    </div>
</div>

@include('upt.laporan._tabs_pekerjaan')
<div class="card card-pju mb-4 d-print-none" style="border-top-left-radius: 0; border-top-right-radius: 0; border-top: none;">
    <div class="p-3">
        <form id="formHarian" action="{{ route($rp . 'laporan.harian') }}" method="GET">
            <div class="row g-2 align-items-end">
                <div class="col-12 col-sm-6 col-md-3">
                    <label for="uptLapHarPilihTanggalKegiatan" class="form-label small fw-bold text-muted mb-1">Pilih Tanggal Kegiatan</label>
                    <input id="uptLapHarPilihTanggalKegiatan" type="date" name="tanggal" class="form-control form-control-sm" value="{{ $tanggal }}" onchange="this.form.submit()">
                </div>
                <div class="col-12 col-sm-auto">
                    <button type="submit" class="btn btn-sm btn-dishub-primary fw-bold px-4">
                        <i class="bi bi-search me-1"></i> Tampilkan
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="card card-pju">
    <div class="card-pju-header">
        <h6 class="card-pju-title"><i class="bi bi-calendar-day me-1"></i> Rekapitulasi Kegiatan Harian (Tanggal: {{ \Carbon\Carbon::parse($tanggal)->translatedFormat('d M Y') }})</h6>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0" style="font-size: 14px; min-width: 820px;">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Nama Barang</th>
                    <th class="text-center">Volume</th>
                    <th>Satuan</th>
                    <th>Perbaikan / Penggantian</th>
                    <th>Lokasi</th>
                    <th>Realisasi</th>
                    <th class="text-center">Foto Bukti</th>
                    <th class="text-center">Tanda Tangan RT/RW / Warga</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                @php $no = 1; @endphp
                @forelse($laporans as $lap)
                    @if($lap->barangs->isNotEmpty())
                        @foreach($lap->barangs as $b)
                            <tr>
                                <td>{{ $no++ }}</td>
                                <td class="fw-bold text-dark">{{ $b->nama_barang ?? '-' }}</td>
                                <td class="text-center fw-bold text-danger">{{ number_format($b->pivot->jumlah_dipakai ?? 1, 0, ',', '.') }}</td>
                                <td>{{ $b->satuan ?? '-' }}</td>
                                <td>{{ $lap->uraian_perbaikan }}</td>
                                <td>{{ $lap->pengaduan->lokasi ?? '-' }}</td>
                                <td><span class="badge bg-success-subtle text-success">Selesai</span></td>
                                <td class="text-center">
                                    @if($lap->foto_bukti)
                                        <a href="{{ asset('storage/' . $lap->foto_bukti) }}" target="_blank" title="Klik untuk memperbesar foto">
                                            <img src="{{ asset('storage/' . $lap->foto_bukti) }}" alt="Foto Bukti" class="rounded border shadow-sm" style="width: 46px; height: 46px; object-fit: cover;">
                                        </a>
                                    @else
                                        <span class="text-muted small">-</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <small class="d-block fw-semibold">{{ $lap->nama_warga_penandatangan ?? '-' }}</small>
                                    @if($lap->ttd_warga)
                                        <img src="{{ $lap->ttd_warga }}" alt="TTD" style="max-height: 35px;" class="border rounded bg-white p-1">
                                    @endif
                                </td>
                                <td><small class="text-muted">{{ $lap->teknisi?->user?->name ?? '-' }}</small></td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td>{{ $no++ }}</td>
                            <td class="text-muted">-</td>
                            <td class="text-center text-muted">-</td>
                            <td class="text-muted">-</td>
                            <td>{{ $lap->uraian_perbaikan }}</td>
                            <td>{{ $lap->pengaduan->lokasi ?? '-' }}</td>
                            <td><span class="badge bg-success-subtle text-success">Selesai</span></td>
                            <td class="text-center">
                                @if($lap->foto_bukti)
                                    <a href="{{ asset('storage/' . $lap->foto_bukti) }}" target="_blank" title="Klik untuk memperbesar foto">
                                        <img src="{{ asset('storage/' . $lap->foto_bukti) }}" alt="Foto Bukti" class="rounded border shadow-sm" style="width: 46px; height: 46px; object-fit: cover;">
                                    </a>
                                @else
                                    <span class="text-muted small">-</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <small class="d-block fw-semibold">{{ $lap->nama_warga_penandatangan ?? '-' }}</small>
                                @if($lap->ttd_warga)
                                    <img src="{{ $lap->ttd_warga }}" alt="TTD" style="max-height: 35px;" class="border rounded bg-white p-1">
                                @endif
                            </td>
                            <td><small class="text-muted">{{ $lap->teknisi?->user?->name ?? '-' }}</small></td>
                        </tr>
                    @endif
                @empty
                    <tr>
                        <td colspan="10" class="text-center py-4 text-muted">Tidak ada catatan kegiatan pekerjaan pada tanggal {{ date('d/m/Y', strtotime($tanggal)) }}.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
