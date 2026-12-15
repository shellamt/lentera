@extends('layouts.admin')

@section('title', 'History Pengaduan PJU')

@section('content')
<div class="page-header-wrap">
    <div>
        <h1 class="page-title">History Pengaduan</h1>
        <p class="page-desc">Riwayat pengaduan masyarakat yang telah selesai ditangani atau ditolak (read-only).</p>
    </div>
    <a href="{{ route('kepala.pengaduan.index') }}" class="btn btn-dishub-secondary">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Data Pengaduan
    </a>
</div>

<div class="card card-pju mb-4">
    <div class="card-pju-header py-3 px-4">
        <h2 class="h6 fw-bold text-dark mb-0"><i class="bi bi-funnel me-1 text-primary"></i> Filter History</h2>
    </div>
    <div class="p-4 bg-light-subtle rounded-bottom-4">
        <form action="{{ route('kepala.pengaduan.histori') }}" method="GET" class="row g-2 g-sm-3 align-items-end">
            <div class="col-12 col-md-5 col-lg-4">
                <label for="kepalaHistoriSearch" class="form-label small fw-bold text-muted mb-1">Pencarian</label>
                <input type="text" name="search" id="kepalaHistoriSearch" class="form-control shadow-none" placeholder="Tiket / Nama / Judul / Lokasi..." value="{{ request('search') }}">
            </div>
            <div class="col-6 col-md-3 col-lg-3">
                <label for="kepalaHistoriStatus" class="form-label small fw-bold text-muted mb-1">Status Akhir</label>
                <select name="status" id="kepalaHistoriStatus" class="form-select shadow-none" onchange="this.form.submit()">
                    <option value="">Semua</option>
                    <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                    <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                </select>
            </div>
            <div class="col-6 col-md-4 col-lg-3">
                <label for="kepalaHistoriKecamatan" class="form-label small fw-bold text-muted mb-1">Kecamatan</label>
                <select name="kecamatan" id="kepalaHistoriKecamatan" class="form-select shadow-none" onchange="this.form.submit()">
                    <option value="">Semua Kecamatan</option>
                    @foreach($kecamatans as $kec)
                        <option value="{{ $kec }}" {{ request('kecamatan') == $kec ? 'selected' : '' }}>{{ $kec }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-lg-2 d-flex gap-2">
                <button type="submit" class="btn btn-dishub-primary flex-grow-1"><i class="bi bi-search me-1"></i> Cari</button>
                <a href="{{ route('kepala.pengaduan.histori') }}" class="btn btn-dishub-secondary" title="Reset"><i class="bi bi-arrow-counterclockwise"></i></a>
            </div>
        </form>
    </div>
</div>

<div class="card card-pju">
    <div class="card-pju-header py-3 px-4 d-flex justify-content-between align-items-center">
        <div>
            <h2 class="h6 fw-bold text-dark mb-1"><i class="bi bi-clock-history me-1 text-primary"></i> Riwayat Pengaduan Selesai & Ditolak</h2>
            <span class="text-muted small">{{ number_format($historis->total(), 0, ',', '.') }} total riwayat</span>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 modern-table">
            <thead>
                <tr>
                    <th class="ps-4" style="width: 50px;">No</th>
                    <th>Tiket / Tanggal</th>
                    <th>Pelapor</th>
                    <th>Lokasi</th>
                    <th>Uraian Gangguan</th>
                    <th>Status Akhir</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($historis as $idx => $h)
                    <tr>
                        <td class="ps-4 text-muted">{{ $historis->firstItem() + $idx }}</td>
                        <td>
                            <div class="fw-bold text-dark">{{ $h->nomor_tiket ?? ('#' . $h->id) }}</div>
                            <small class="text-muted">{{ $h->tanggal_kejadian ? \Carbon\Carbon::parse($h->tanggal_kejadian)->translatedFormat('d M Y') : '-' }}</small>
                        </td>
                        <td>
                            <div class="fw-semibold text-dark">{{ $h->nama_pelapor }}</div>
                            <small class="text-muted">{{ $h->nomor_telepon }}</small>
                        </td>
                        <td>
                            <div class="fw-semibold text-dark">{{ $h->lokasi }}</div>
                            <small class="text-muted">{{ $h->kecamatan }}, {{ $h->kelurahan }}</small>
                        </td>
                        <td>
                            <div class="fw-semibold text-dark">{{ $h->judul }}</div>
                            <small class="text-muted">{{ \Illuminate\Support\Str::limit($h->uraian_gangguan, 65) }}</small>
                        </td>
                        <td>
                            @if($h->status === 'selesai')
                                <span class="status-pill status-pill-green"><span class="status-dot"></span> Selesai</span>
                            @else
                                <span class="status-pill status-pill-red"><span class="status-dot"></span> Ditolak</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <a href="{{ route('kepala.pengaduan.show', $h->id) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                <i class="bi bi-eye"></i> Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">Belum ada riwayat pengaduan selesai atau ditolak.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($historis->hasPages())
        <div class="p-3 border-top">
            {{ $historis->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
