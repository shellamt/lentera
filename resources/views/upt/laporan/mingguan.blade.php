@extends('layouts.admin')

@section('title', 'Laporan Mingguan Teknisi')

@section('content')
@php $rp = (Auth::check() && Auth::user()->isKepalaUpt()) ? 'kepala.' : 'upt.'; @endphp
<div class="page-header-wrap">
    <div>
        <h1 class="page-title">Laporan Mingguan Teknisi</h1>
        <p class="page-desc">Rekapitulasi riwayat pekerjaan dan volume material/barang perbaikan PJU per minggu.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route($rp . 'data.laporan.mingguan.export', ['tanggal_awal' => $tanggalAwal, 'tanggal_akhir' => $tanggalAkhir]) }}" class="btn btn-outline-success">
            <i class="bi bi-file-earmark-excel me-1"></i> Export Excel
        </a>
        <div class="btn-group">
            <button type="button" class="btn btn-dishub-primary dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="bi bi-printer me-1"></i> Cetak PDF
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                <li>
                    <a class="dropdown-item" href="{{ route($rp . 'laporan.mingguan', ['tanggal_awal' => $tanggalAwal, 'tanggal_akhir' => $tanggalAkhir, 'print' => 1, 'format_dokumen' => 'manual']) }}" target="_blank">
                        <i class="bi bi-pencil-square text-primary me-2"></i> Format Manual
                    </a>
                </li>
                <li>
                    <a class="dropdown-item" href="{{ route($rp . 'laporan.mingguan', ['tanggal_awal' => $tanggalAwal, 'tanggal_akhir' => $tanggalAkhir, 'print' => 1, 'format_dokumen' => 'srikandi']) }}" target="_blank">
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
        <form id="formMingguan" action="{{ route($rp . 'laporan.mingguan') }}" method="GET">
            <div class="row g-2 align-items-end">
                <div class="col-6 col-md-3 col-lg-2">
                    <label for="tanggal_awal" class="form-label small fw-bold text-muted mb-1">Tanggal Awal (Senin)</label>
                    <input type="date" name="tanggal_awal" id="tanggal_awal" class="form-control form-control-sm" value="{{ $tanggalAwal }}">
                </div>
                <div class="col-6 col-md-3 col-lg-2">
                    <label for="tanggal_akhir" class="form-label small fw-bold text-muted mb-1">Tanggal Akhir (Minggu)</label>
                    <input type="date" name="tanggal_akhir" id="tanggal_akhir" class="form-control form-control-sm" value="{{ $tanggalAkhir }}">
                </div>
                <div class="col-12 col-md-auto d-flex gap-1 flex-wrap">
                    <button type="submit" class="btn btn-sm btn-dishub-primary fw-bold px-3">
                        <i class="bi bi-search me-1"></i> Tampilkan
                    </button>
                    <a href="{{ route($rp . 'laporan.mingguan', [
                        'tanggal_awal' => \Carbon\Carbon::now()->startOfWeek(\Carbon\Carbon::MONDAY)->toDateString(),
                        'tanggal_akhir' => \Carbon\Carbon::now()->endOfWeek(\Carbon\Carbon::SUNDAY)->toDateString()
                    ]) }}" class="btn btn-sm btn-light border px-2 text-nowrap" title="Reset ke Minggu Ini">
                        Minggu Ini
                    </a>
                    <a href="{{ route($rp . 'laporan.mingguan', [
                        'tanggal_awal' => \Carbon\Carbon::now()->subWeek()->startOfWeek(\Carbon\Carbon::MONDAY)->toDateString(),
                        'tanggal_akhir' => \Carbon\Carbon::now()->subWeek()->endOfWeek(\Carbon\Carbon::SUNDAY)->toDateString()
                    ]) }}" class="btn btn-sm btn-light border px-2 text-nowrap" title="Minggu Kemarin">
                        Minggu Lalu
                    </a>
                </div>
                <div class="col-12 col-md text-md-end ms-auto mt-2 mt-md-0">
                    <span class="badge bg-light text-muted border py-2 px-3 fw-normal">
                        <i class="bi bi-calendar2-range me-1 text-primary"></i>Rentang: <strong class="text-dark">{{ $periodeLabel }}</strong>
                    </span>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="row g-3 mb-4 d-print-none">
    <div class="col-6 col-md-4">
        <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100">
            <div class="d-flex align-items-center justify-content-between mb-1">
                <span class="text-muted small fw-semibold">Total Pekerjaan</span>
                <span class="badge bg-primary-subtle text-primary rounded-pill px-2 py-1"><i class="bi bi-tools"></i></span>
            </div>
            <h3 class="fw-bold mb-0 text-dark">{{ $laporans->count() }}</h3>
            <small class="text-muted" style="font-size: 12px;">Kegiatan teknisi di lapangan</small>
        </div>
    </div>
    <div class="col-6 col-md-4">
        <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100">
            <div class="d-flex align-items-center justify-content-between mb-1">
                <span class="text-muted small fw-semibold">Pengaduan Selesai</span>
                <span class="badge bg-success-subtle text-success rounded-pill px-2 py-1"><i class="bi bi-check-circle-fill"></i></span>
            </div>
            <h3 class="fw-bold mb-0 text-success">{{ $laporans->whereNotNull('pengaduan_id')->count() }}</h3>
            <small class="text-muted" style="font-size: 12px;">Laporan warga tertangani</small>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100">
            <div class="d-flex align-items-center justify-content-between mb-1">
                <span class="text-muted small fw-semibold">Total Volume Material</span>
                <span class="badge bg-warning-subtle text-warning-emphasis rounded-pill px-2 py-1"><i class="bi bi-box-seam"></i></span>
            </div>
            <h3 class="fw-bold mb-0 text-warning-emphasis">{{ number_format($totalMaterialDipakai, 0, ',', '.') }}</h3>
            <small class="text-muted" style="font-size: 12px;">Material/komponen terpasang</small>
        </div>
    </div>
</div>

<div class="card card-pju">
    <div class="card-pju-header">
        <h6 class="card-pju-title"><i class="bi bi-calendar-week me-1"></i> Rekapitulasi Kegiatan Mingguan ({{ $periodeLabel }})</h6>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0" style="font-size: 14px; min-width: 850px;">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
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
                                <td class="text-nowrap">{{ $lap->tanggal_kerja ? \Carbon\Carbon::parse($lap->tanggal_kerja)->translatedFormat('d M Y') : '-' }}</td>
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
                            <td class="text-nowrap">{{ $lap->tanggal_kerja ? \Carbon\Carbon::parse($lap->tanggal_kerja)->translatedFormat('d M Y') : '-' }}</td>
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
                        <td colspan="11" class="text-center py-4 text-muted">Tidak ada catatan kegiatan pekerjaan pada periode {{ $periodeLabel }}.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
