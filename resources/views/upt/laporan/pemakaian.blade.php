@extends('layouts.admin')

@section('title', 'Laporan Pemakaian Barang')
@section('page-header', 'Rekapitulasi Pemakaian Bahan & Material PJU')

@section('content')
@php $rp = (Auth::check() && Auth::user()->isKepalaUpt()) ? 'kepala.' : 'upt.'; @endphp
<div class="card card-pju mb-4 d-print-none">
    <div class="p-3">
        <form action="{{ route($rp . 'laporan.pemakaian') }}" method="GET">
            <div class="row g-2 align-items-end">
                <div class="col-12 col-md-4">
                    <label for="uptLapPmkPilihBarang" class="form-label small fw-bold text-muted mb-1">Pilih Barang</label>
                    <select id="uptLapPmkPilihBarang" name="barang_id" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">Semua Barang</option>
                        @foreach($barangs as $b)
                            <option value="{{ $b->id }}" {{ request('barang_id') == $b->id ? 'selected' : '' }}>{{ $b->nama_barang }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-2">
                    <label for="uptLapPmkTanggalAwal" class="form-label small fw-bold text-muted mb-1">Tanggal Awal</label>
                    <input id="uptLapPmkTanggalAwal" type="date" name="tanggal_awal" class="form-control form-control-sm" value="{{ request('tanggal_awal') }}" onchange="this.form.submit()">
                </div>
                <div class="col-6 col-md-2">
                    <label for="uptLapPmkTanggalAkhir" class="form-label small fw-bold text-muted mb-1">Tanggal Akhir</label>
                    <input id="uptLapPmkTanggalAkhir" type="date" name="tanggal_akhir" class="form-control form-control-sm" value="{{ request('tanggal_akhir') }}" onchange="this.form.submit()">
                </div>
                <div class="col-12 col-md-auto d-flex gap-1 flex-wrap ms-auto">
                    <button type="submit" class="btn btn-sm btn-dishub-primary fw-bold px-3">
                        <i class="bi bi-funnel me-1"></i> Filter
                    </button>
                    <a href="{{ route($rp . 'data.laporan.pemakaian.export', request()->all()) }}" class="btn btn-sm btn-outline-success fw-semibold px-2" title="Export Excel">
                        <i class="bi bi-file-earmark-excel me-1"></i> Excel
                    </a>
                    <div class="btn-group">
                        <button type="button" class="btn btn-sm btn-outline-danger fw-semibold px-2 dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false" title="Cetak PDF">
                            <i class="bi bi-printer me-1"></i> PDF
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 small">
                            <li>
                                <a class="dropdown-item" href="{{ route($rp . 'laporan.pemakaian', array_merge(request()->only(['barang_id', 'tanggal_awal', 'tanggal_akhir']), ['print' => 1, 'format_dokumen' => 'manual'])) }}" target="_blank">
                                    <i class="bi bi-pencil-square text-primary me-2"></i> Format Manual
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route($rp . 'laporan.pemakaian', array_merge(request()->only(['barang_id', 'tanggal_awal', 'tanggal_akhir']), ['print' => 1, 'format_dokumen' => 'srikandi'])) }}" target="_blank">
                                    <i class="bi bi-qr-code text-success me-2"></i> Format SRIKANDI
                                </a>
                            </li>
                        </ul>
                    </div>
                    <a href="{{ route($rp . 'laporan.pemakaian') }}" class="btn btn-sm btn-outline-secondary px-2" title="Reset Filter">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="card card-pju">
    <div class="card-pju-header">
        <h6 class="card-pju-title"><i class="bi bi-cart-check me-1"></i> Data Pemakaian Bahan/Material Lapangan</h6>
        <span class="badge bg-secondary">{{ $pemakaians->count() }} Transaksi Pemakaian</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0" style="font-size: 14px; min-width: 820px;">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Nama Barang</th>
                    <th class="text-center">Volume</th>
                    <th>Teknisi Pelaksana</th>
                    <th>Lokasi & KM</th>
                    <th>Pengaduan / Surat Tugas</th>
                    <th>Keterangan</th>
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
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $pb->tanggal ? \Carbon\Carbon::parse($pb->tanggal)->translatedFormat('d F Y') : '-' }}</td>
                        <td class="fw-bold text-dark">{{ $pb->barang->nama_barang ?? '-' }}</td>
                        <td class="text-center text-danger fw-bold">{{ number_format($pb->jumlah, 0, ',', '.') }} {{ $pb->barang->satuan ?? '' }}</td>
                        <td>{{ $teknisi->name ?? '-' }}</td>
                        <td>
                            <div>{{ $pengaduan->lokasi ?? '-' }}</div>
                            <small class="text-muted">{{ $pengaduan ? 'Kec. ' . $pengaduan->kecamatan : '' }}</small>
                        </td>
                        <td>
                            @if($suratTugas)
                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle">{{ $suratTugas->nomor_surat }}</span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td><small class="text-muted">{{ $pb->keterangan ?? '-' }}</small></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-4 text-muted">Belum ada data pemakaian barang sesuai filter.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
