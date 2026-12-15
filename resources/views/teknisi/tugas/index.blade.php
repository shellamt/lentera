@extends('layouts.admin')

@section('title', 'Data Penugasan Lapangan Teknisi')
@section('page-header', 'Data Penugasan Lapangan Teknisi')

@section('content')
<div class="page-header-wrap">
    <div>
        <h1 class="page-title">Data Penugasan Lapangan Teknisi</h1>
        <p class="page-desc">Daftar surat tugas perbaikan PJU yang didelegasikan oleh UPT PJU Kota Cirebon.</p>
    </div>
    <div class="d-flex align-items-center gap-2">
        <span class="text-muted small fw-semibold">
            <i class="bi bi-receipt me-1"></i>
            <span class="text-primary fw-medium">{{ $tugasList->total() }}</span> Surat Tugas Masuk
        </span>
    </div> 
</div>

@php
    $tugasBaruHariIni = $tugasList->filter(function($t) {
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
                    Admin UPT telah mendelegasikan surat tugas perbaikan baru untuk Anda hari ini. Silakan periksa detail lokasi dan segera lakukan tindakan di lapangan.
                </div>
            </div>
        </div>
        <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close" style="position: static; padding: 0.5rem;"></button>
    </div>
@endif

<div class="card card-pju mb-4">
    <div class="card-pju-header py-3 px-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
        <h2 class="card-pju-title mb-0"><i class="bi bi-clipboard-data text-primary me-2"></i>Daftar Surat Tugas</h2>
        <span class="text-muted small">Menampilkan {{ $tugasList->firstItem() ?? 0 }} - {{ $tugasList->lastItem() ?? 0 }} dari {{ $tugasList->total() }} tugas</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 modern-table" style="font-size: 13.5px; min-width: 850px;">
            <thead>
                <tr>
                    <th class="ps-4" style="width: 16%;">No. Surat</th>
                    <th style="width: 10%;">Prioritas</th>
                    <th style="width: 12%;">Tanggal</th>
                    <th style="width: 10%;">Tim</th>
                    <th style="width: 22%;">Lokasi</th>
                    <th style="width: 22%;">Pengaduan</th>
                    <th style="width: 12%;">Status</th>
                    <th class="text-end pe-4" style="width: 10%;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tugasList as $tugas)
                    @php
                        $isBaruHariIni = \Carbon\Carbon::parse($tugas->tanggal)->isToday() || \Carbon\Carbon::parse($tugas->created_at)->isToday();
                        $isSelesai = $tugas->laporanPengerjaans->isNotEmpty() || ($tugas->pengaduans->isNotEmpty() && $tugas->pengaduans->every(fn($p) => $p->status === 'selesai'));
                        $firstPengaduan = $tugas->pengaduans->first();
                        $prio = strtolower($firstPengaduan->prioritas ?? 'medium');
                        $prioMeta = match($prio) {
                            'high'   => ['label' => 'Tinggi', 'textClass' => 'text-danger', 'dotBg' => '#ef4444'],
                            'low'    => ['label' => 'Rendah', 'textClass' => 'text-success', 'dotBg' => '#10b981'],
                            default  => ['label' => 'Sedang', 'textClass' => 'text-warning-emphasis', 'dotBg' => '#f59e0b']
                        };
                    @endphp
                    <tr>
                        <td class="ps-4">
                            <div class="fw-bold text-dark text-break lh-sm" style="max-width: 200px; word-break: break-word;">{{ $tugas->nomor_surat ?? '-' }}</div>
                            <div class="text-muted small mt-1">
                                <code>#ST-{{ $tugas->id }}</code>
                            </div>
                        </td>
                        <td>
                            <span class="d-inline-flex align-items-center gap-2 fw-semibold {{ $prioMeta['textClass'] }}" style="font-size: 0.8rem;">
                                <span style="width: 7px; height: 7px; border-radius: 50%; background-color: {{ $prioMeta['dotBg'] }}; display: inline-block; flex-shrink: 0;"></span>
                                <span>{{ $prioMeta['label'] }}</span>
                            </span>
                        </td>
                        <td class="text-nowrap">
                            <div class="text-dark fw-medium">
                                {{ $tugas->tanggal ? \Carbon\Carbon::parse($tugas->tanggal)->translatedFormat('d M Y') : '-' }}
                            </div>
                            @if($isBaruHariIni)
                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill px-2 py-0 fw-medium mt-1" style="font-size: 10.5px;">Hari Ini</span>
                            @endif
                        </td>
                        <td>
                            <span class="fw-semibold {{ $tugas->tim == 'merah' ? 'text-danger' : 'text-primary' }}">
                                Tim {{ ucfirst($tugas->tim ?? 'Teknisi') }}
                            </span>
                        </td>
                        <td>
                            @if($firstPengaduan)
                                <div class="fw-semibold text-dark text-truncate" style="max-width: 220px;">{{ $firstPengaduan->lokasi }}</div>
                                <div class="d-flex align-items-center gap-1 text-muted mt-1 small">
                                    <i class="bi bi-geo-alt-fill text-danger"></i>
                                    <span>{{ $firstPengaduan->kecamatan }}, {{ $firstPengaduan->kelurahan }}</span>
                                </div>
                            @else
                                <div class="text-muted">Pemeliharaan Rutin</div>
                            @endif
                        </td>
                        <td>
                            @if($tugas->pengaduans->count() > 0)
                                <div class="fw-semibold text-dark text-truncate" style="max-width: 230px;">{{ $firstPengaduan->judul }}</div>
                                <div class="text-muted small mt-1 text-truncate" style="max-width: 220px;">
                                    Pelapor: {{ $firstPengaduan->nama_pelapor }}
                                </div>
                            @else
                                <span class="text-muted small">Tugas Mandiri UPT</span>
                            @endif
                        </td>
                        <td>
                            @if($isSelesai)
                                <span class="status-pill status-pill-green">
                                    <span class="status-dot"></span>
                                    Selesai
                                </span>
                            @else
                                <span class="status-pill status-pill-amber">
                                    <span class="status-dot"></span>
                                    Dalam Penugasan
                                </span>
                            @endif
                        </td>
                        <td class="text-end pe-4">
                            <div class="d-inline-flex gap-1 justify-content-end">
                                <a href="{{ route('teknisi.tugas.show', $tugas->id) }}" class="btn btn-sm btn-outline-secondary" title="Lihat Detail Surat Tugas">
                                    <i class="bi bi-eye"></i>
                                </a>
                                @if(!$isSelesai)
                                    <a href="{{ route('teknisi.laporan.create', ['surat_tugas_id' => $tugas->id]) }}" class="btn btn-sm btn-dishub-primary" title="Buat Laporan Pekerjaan">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">
                            <div class="empty-state py-4">
                                <i class="bi bi-check2-circle fs-1 text-success d-block mb-2"></i>
                                <h6 class="fw-bold text-dark">Tidak Ada Surat Tugas Masuk</h6>
                                <p class="text-muted small mb-0">Belum Ada Surat Tugas Masuk Dari UPT PJU</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($tugasList->hasPages())
        <div class="p-3 border-top">
            {{ $tugasList->onEachSide(1)->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
