@extends('layouts.admin')

@section('title', 'Dashboard Teknisi PJU')
@section('page-header', 'Dashboard Petugas Teknisi Lapangan')

@section('content')
<div class="page-header-wrap">
    <div>
        <h1 class="page-title">Dashboard Petugas Teknisi Lapangan</h1>
        <p class="page-desc">Pantau surat penugasan perbaikan PJU dan buat laporan pengerjaan lapangan.</p>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-xl-3 col-sm-6">
        <div class="card card-pju stat-card p-3 h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small fw-semibold">Total Tugas Saya</div>
                    <div class="fs-3 fw-bold text-dark">{{ $totalTugas }}</div>
                </div>
                <div class="bg-primary-subtle text-primary p-3 rounded-circle">
                    <i class="bi bi-clipboard-data fs-4"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-sm-6">
        <div class="card card-pju stat-card p-3 h-100 border-start border-4 border-secondary">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small fw-semibold">Tugas Belum Dikerjakan</div>
                    <div class="fs-3 fw-bold text-secondary">{{ $tugasBaru }}</div>
                </div>
                <div class="bg-secondary-subtle text-secondary p-3 rounded-circle">
                    <i class="bi bi-clock-history fs-4"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-sm-6">
        <div class="card card-pju stat-card p-3 h-100 border-start border-4 border-warning">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small fw-semibold">Sedang Dikerjakan</div>
                    <div class="fs-3 fw-bold text-warning">{{ $tugasDiproses }}</div>
                </div>
                <div class="bg-warning-subtle text-warning p-3 rounded-circle">
                    <i class="bi bi-gear-wide-connected fs-4"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-sm-6">
        <div class="card card-pju stat-card p-3 h-100 border-start border-4 border-success">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small fw-semibold">Tugas Selesai</div>
                    <div class="fs-3 fw-bold text-success">{{ $tugasSelesai }}</div>
                </div>
                <div class="bg-success-subtle text-success p-3 rounded-circle">
                    <i class="bi bi-check2-all fs-4"></i>
                </div>
            </div>
        </div>
    </div>
</div>

@php
    $tugasBaruHariIni = $suratTugasList->filter(function($t) {
        return (\Carbon\Carbon::parse($t->tanggal)->isToday() || \Carbon\Carbon::parse($t->created_at)->isToday());
    });
@endphp
@if($tugasBaruHariIni->count() > 0)
    <div class="alert alert-dismissible fade show border-0 bg-light p-3 mb-4 rounded-3 d-flex align-items-center justify-content-between flex-wrap gap-2" role="alert" style="border-left: 4px solid var(--dishub-blue, #1d58d8) !important;">
        <div class="d-flex align-items-center gap-3">
            <div class="text-primary fs-4">
                <i class="bi bi-info-circle-fill"></i>
            </div>
            <div>
                <div class="fw-bold text-dark d-flex align-items-center gap-2">
                    <span>Surat Tugas Baru</span>
                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill px-2 py-0 fw-medium" style="font-size: 0.72rem;">{{ $tugasBaruHariIni->count() }} Baru</span>
                </div>
                <div class="small text-muted mt-1">
                    Admin UPT telah mendelegasikan surat tugas perbaikan baru untuk Anda hari ini. Segera tinjau detail lokasi dan lakukan penanganan lapangan.
                </div>
            </div>
        </div>
        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('teknisi.tugas.index') }}" class="btn btn-sm btn-dishub-primary px-3 shadow-none fw-semibold">
                <i class="bi bi-eye me-1"></i> Buka Daftar Tugas
            </a>
            <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close" style="position: static; padding: 0.5rem;"></button>
        </div>
    </div>
@endif

<div class="row g-4">
    
    <div class="col-lg-12">
        <div class="card card-pju">
            <div class="card-pju-header py-3 px-4 d-flex justify-content-between align-items-center">
                <h2 class="card-pju-title mb-0"><i class="bi bi-briefcase text-primary me-2"></i>Tugas Lapangan Terbaru</h2>
                <a href="{{ route('teknisi.tugas.index') }}" class="btn btn-sm btn-outline-secondary">Lihat Semua</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 modern-table" style="font-size: 13.5px;">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">No. Surat</th>
                            <th>Prioritas</th>
                            <th>Lokasi Pekerjaan</th>
                            <th>Tanggal Tugas</th>
                            <th>Status</th>
                            <th class="text-end pe-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($suratTugasList as $st)
                            @php
                                $firstPengaduan = $st->pengaduans->first();
                                $prio = strtolower($firstPengaduan->prioritas ?? 'medium');
                                $prioMeta = match($prio) {
                                    'high'   => ['label' => 'Tinggi', 'textClass' => 'text-danger', 'dotBg' => '#ef4444'],
                                    'low'    => ['label' => 'Rendah', 'textClass' => 'text-success', 'dotBg' => '#10b981'],
                                    default  => ['label' => 'Sedang', 'textClass' => 'text-warning-emphasis', 'dotBg' => '#f59e0b']
                                };
                            @endphp
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-bold text-dark">{{ $st->nomor_surat ?? '-' }}</div>
                                    @if($firstPengaduan)
                                        <small class="text-muted text-truncate d-block mt-1" style="max-width: 180px;">Pelapor: {{ $firstPengaduan->nama_pelapor }}</small>
                                    @endif
                                </td>
                                <td>
                                    <span class="d-inline-flex align-items-center gap-2 fw-semibold {{ $prioMeta['textClass'] }}" style="font-size: 0.8rem;">
                                        <span style="width: 7px; height: 7px; border-radius: 50%; background-color: {{ $prioMeta['dotBg'] }}; display: inline-block; flex-shrink: 0;"></span>
                                        <span>{{ $prioMeta['label'] }}</span>
                                    </span>
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark">{{ $firstPengaduan->lokasi ?? '-' }}</div>
                                    <div class="d-flex align-items-center gap-1 text-muted mt-1 small">
                                        <i class="bi bi-geo-alt-fill text-danger"></i>
                                        <span>Kec. {{ $firstPengaduan->kecamatan ?? '-' }}</span>
                                    </div>
                                </td>
                                <td>
                                    <div class="text-dark fw-medium">{{ $st->tanggal ? \Carbon\Carbon::parse($st->tanggal)->translatedFormat('d M Y') : '-' }}</div>
                                </td>
                                <td>
                                    @php
                                        $stStatus = $firstPengaduan->status ?? 'ditugaskan';
                                    @endphp
                                    @if($stStatus == 'dikerjakan')
                                        <span class="status-pill status-pill-sky">
                                            <span class="status-dot"></span>
                                            Dikerjakan
                                        </span>
                                    @else
                                        <span class="status-pill status-pill-amber">
                                            <span class="status-dot"></span>
                                            Dalam Penugasan
                                        </span>
                                    @endif
                                </td>
                                <td class="text-end pe-4">
                                    <a href="{{ route('teknisi.tugas.show', $st->id) }}" class="btn btn-sm btn-outline-secondary" title="Lihat Detail">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">
                                    <i class="bi bi-check2-circle text-success fs-3 d-block mb-1"></i>
                                    <div class="fw-semibold text-dark">Tidak Ada Tugas Lapangan Aktif</div>
                                    <small class="text-muted">Semua tugas telah diselesaikan. Tugas baru akan muncul bila didelegasikan oleh UPT.</small>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
