@extends('layouts.admin')

@section('title', 'Detail Surat Tugas')

@section('content')
@php
    $isKepala = Auth::check() && Auth::user()->isKepalaUpt();
    $rp = $isKepala ? 'kepala.' : 'upt.';
@endphp
<div class="page-header-wrap">
    <div>
        <h1 class="page-title">Detail Surat Tugas</h1>
        <p class="page-desc">{{ $suratTugas->nomor_surat }}</p>
    </div>
    <div class="d-flex align-items-center gap-2">
        <div class="btn-group">
            <button type="button" class="btn btn-outline-primary dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="bi bi-file-earmark-word me-1"></i> Cetak Word (.docx)
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                <li>
                    <a class="dropdown-item" href="{{ route($rp . 'data.surat-tugas.word', ['id' => $suratTugas->id, 'format' => 'manual']) }}">
                        <i class="bi bi-pencil-square text-primary me-2"></i> Format Manual
                    </a>
                </li>
                <li>
                    <a class="dropdown-item" href="{{ route($rp . 'data.surat-tugas.word', ['id' => $suratTugas->id, 'format' => 'srikandi']) }}">
                        <i class="bi bi-qr-code text-success me-2"></i> Format SRIKANDI (TTE BSrE)
                    </a>
                </li>
            </ul>
        </div>
        <a href="{{ route($rp . 'surat-tugas.cetak', $suratTugas->id) }}" target="_blank" class="btn btn-dishub-secondary">
            <i class="bi bi-file-pdf me-1"></i> Cetak PDF
        </a>
        <a href="{{ route($rp . 'surat-tugas.index') }}" class="btn btn-dishub-secondary">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>
</div>

<div class="row g-4">
    
    <div class="col-12">
        <div class="card card-pju">
            <div class="card-pju-header py-3 px-4 d-flex justify-content-between align-items-center">
                <h6 class="card-pju-title mb-0"><i class="bi bi-info-circle text-primary me-2"></i>Informasi Surat Tugas</h6>
                <span class="badge {{ $suratTugas->tim == 'merah' ? 'bg-danger' : 'bg-primary' }} px-3 py-1">
                    Tim {{ ucfirst($suratTugas->tim) }}
                </span>
            </div>
            <div class="card-body p-4">
                <div class="row g-3">
                    <div class="col-12 col-sm-6 col-lg-3">
                        <div class="small text-muted fw-semibold">Nomor Surat</div>
                        <div class="fw-bold text-dark fs-6">{{ $suratTugas->nomor_surat }}</div>
                    </div>
                    <div class="col-6 col-sm-6 col-lg-3">
                        <div class="small text-muted fw-semibold">Tanggal Surat</div>
                        <div class="fw-semibold text-dark">{{ \Carbon\Carbon::parse($suratTugas->tanggal)->translatedFormat('d F Y') }}</div>
                    </div>
                    <div class="col-6 col-sm-6 col-lg-3">
                        <div class="small text-muted fw-semibold">Dibuat Oleh</div>
                        <div class="fw-semibold text-dark">{{ $suratTugas->dibuatOleh?->name ?? '-' }}</div>
                    </div>
                    <div class="col-6 col-sm-6 col-lg-3">
                        <div class="small text-muted fw-semibold">Total Pengaduan Ditugaskan</div>
                        <div class="fw-bold text-primary fs-6">{{ $pengaduansPaginated->total() }} Pengaduan</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    
    <div class="col-12">
        <div class="card card-pju">
            <div class="card-pju-header py-3 px-4 d-flex justify-content-between align-items-center">
                <h6 class="card-pju-title mb-0"><i class="bi bi-people text-primary me-2"></i>Teknisi Bertugas</h6>
                <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1">
                    {{ $suratTugas->teknisis->count() }} Personel
                </span>
            </div>
            <div class="card-body p-4">
                <div class="row g-3">
                    @forelse($suratTugas->teknisis as $teknisi)
                        <div class="col-12 col-sm-6 col-md-4">
                            <div class="p-3 rounded border bg-light d-flex align-items-center justify-content-between">
                                <div>
                                    <span class="fw-bold text-dark d-block">{{ $teknisi->nama ?? $teknisi->user?->name }}</span>
                                    @if(!empty($teknisi->nip))
                                        <small class="text-muted font-monospace d-block">NIP: {{ $teknisi->nip }}</small>
                                    @endif
                                    <small class="text-primary">{{ $teknisi->spesialisasi ?? 'Pemeliharaan Penerangan Jalan' }}</small>
                                </div>
                                <span class="badge bg-primary rounded-circle p-2 text-white">
                                    <i class="bi bi-check2"></i>
                                </span>
                            </div>
                        </div>
                    @empty
                        <div class="col-12 text-muted text-center py-3">Belum ada teknisi yang ditugaskan.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    
    <div class="col-12">
        <div class="card card-pju">
            <div class="card-pju-header py-3 px-4 d-flex justify-content-between align-items-center">
                <h6 class="card-pju-title mb-0">
                    <i class="bi bi-list-task text-primary me-2"></i>Daftar Pengaduan Terkait
                </h6>
                <span class="badge bg-primary rounded-pill">{{ $pengaduansPaginated->total() }} Pengaduan</span>
            </div>

            <div class="card-body p-0">
                
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="px-4 py-3" style="width:60px">No</th>
                                <th class="px-4 py-3">Judul / Lokasi</th>
                                <th class="px-4 py-3">Pelapor</th>
                                <th class="px-4 py-3 text-center" style="width:120px">Prioritas</th>
                                <th class="px-4 py-3 text-center" style="width:130px">Status</th>
                                <th class="px-4 py-3 text-center" style="width:90px">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="border-top-0">
                            @forelse($pengaduansPaginated as $index => $pengaduan)
                                @php
                                    // Status pill
                                    $st = strtolower($pengaduan->status);
                                    $statusMap = [
                                        'baru'         => ['label' => 'Baru',         'class' => 'status-pill-amber'],
                                        'diverifikasi' => ['label' => 'Diverifikasi', 'class' => 'status-pill-sky'],
                                        'ditugaskan'   => ['label' => 'Ditugaskan',   'class' => 'status-pill-blue'],
                                        'dikerjakan'   => ['label' => 'Dikerjakan',   'class' => 'status-pill-orange'],
                                        'selesai'      => ['label' => 'Selesai',      'class' => 'status-pill-green'],
                                        'ditolak'      => ['label' => 'Ditolak',      'class' => 'status-pill-red'],
                                    ];
                                    $stInfo = $statusMap[$st] ?? ['label' => ucfirst($st), 'class' => 'status-pill-gray'];

                                    // Prioritas badge
                                    $prio = strtolower($pengaduan->prioritas ?? 'medium');
                                    $pClass = match($prio) {
                                        'high'  => 'badge-priority-high',
                                        'low'   => 'badge-priority-low',
                                        default => 'badge-priority-medium'
                                    };
                                    $pLabel = match($prio) {
                                        'high'  => 'Tinggi',
                                        'low'   => 'Rendah',
                                        default => 'Sedang'
                                    };
                                @endphp
                                <tr>
                                    <td class="px-4 py-3 text-muted small">
                                        {{ $pengaduansPaginated->firstItem() + $index }}
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="fw-semibold d-block text-dark" style="line-height:1.3">
                                            {{ $pengaduan->judul }}
                                        </span>
                                        <small class="text-muted">
                                            <i class="bi bi-geo-alt me-1"></i>{{ $pengaduan->lokasi }}
                                        </small>
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="d-block fw-medium">{{ $pengaduan->nama_pelapor }}</span>
                                        <small class="text-muted">{{ $pengaduan->nomor_telepon }}</small>
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        <span class="{{ $pClass }}">{{ $pLabel }}</span>
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        <span class="status-pill {{ $stInfo['class'] }}">
                                            <span class="status-dot"></span>
                                            {{ $stInfo['label'] }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        <a href="{{ route($rp . 'pengaduan.show', $pengaduan->id) }}"
                                           class="btn btn-sm btn-outline-primary rounded-pill px-3"
                                           title="Lihat Detail">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-5 text-muted">
                                        <i class="bi bi-inbox fs-4 d-block mb-2"></i>
                                        Belum ada pengaduan terkait untuk surat tugas ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                
                @if($pengaduansPaginated->hasPages())
                    <div class="px-4 py-3 border-top d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <small class="text-muted">
                            Menampilkan {{ $pengaduansPaginated->firstItem() }}–{{ $pengaduansPaginated->lastItem() }}
                            dari {{ $pengaduansPaginated->total() }} pengaduan
                        </small>
                        <div class="pagination-wrap">
                            {{ $pengaduansPaginated->onEachSide(1)->links('pagination::bootstrap-5') }}
                        </div>
                    </div>
                @else
                    <div class="px-4 py-2 border-top">
                        <small class="text-muted">
                            Menampilkan {{ $pengaduansPaginated->total() }} pengaduan
                        </small>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
