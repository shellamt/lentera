@extends('layouts.admin')

@section('title', 'Persetujuan Nota Dinas Pengadaan Barang')

@section('content')
<div class="page-header-wrap mb-4">
    <div>
        <h1 class="page-title">Nota Dinas Pengadaan Barang</h1>
        <p class="page-desc">Periksa pengajuan Nota Dinas permintaan material dari Admin UPT dan berikan persetujuan (ACC) atau catatan revisi.</p>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <a href="{{ route('kepala.nota-dinas.index', ['status' => 'menunggu']) }}" class="text-decoration-none">
            <div class="card card-pju p-3 h-100 {{ request('status') === 'menunggu' ? 'border-warning' : '' }}">
                <div class="text-muted small fw-semibold mb-1">Menunggu ACC</div>
                <h3 class="fw-bold text-warning-emphasis mb-0">{{ $counts['menunggu'] }}</h3>
            </div>
        </a>
    </div>
    <div class="col-6 col-md-3">
        <a href="{{ route('kepala.nota-dinas.index', ['status' => 'revisi']) }}" class="text-decoration-none">
            <div class="card card-pju p-3 h-100 {{ request('status') === 'revisi' ? 'border-danger' : '' }}">
                <div class="text-muted small fw-semibold mb-1">Dikembalikan Revisi</div>
                <h3 class="fw-bold text-danger mb-0">{{ $counts['revisi'] }}</h3>
            </div>
        </a>
    </div>
    <div class="col-6 col-md-3">
        <a href="{{ route('kepala.nota-dinas.index', ['status' => 'disetujui']) }}" class="text-decoration-none">
            <div class="card card-pju p-3 h-100 {{ request('status') === 'disetujui' ? 'border-success' : '' }}">
                <div class="text-muted small fw-semibold mb-1">Disetujui (ACC)</div>
                <h3 class="fw-bold text-success mb-0">{{ $counts['disetujui'] }}</h3>
            </div>
        </a>
    </div>
    <div class="col-6 col-md-3">
        <a href="{{ route('kepala.nota-dinas.index') }}" class="text-decoration-none">
            <div class="card card-pju p-3 h-100 {{ !request('status') ? 'border-primary' : '' }}">
                <div class="text-muted small fw-semibold mb-1">Semua Pengajuan</div>
                <h3 class="fw-bold text-dark mb-0">{{ $counts['semua'] }}</h3>
            </div>
        </a>
    </div>
</div>

<div class="card card-pju mb-4">
    <div class="p-3 bg-light-subtle rounded-4">
        <form action="{{ route('kepala.nota-dinas.index') }}" method="GET" class="row g-2 align-items-end">
            <div class="col-12 col-md-5">
                <label for="kepalaNdSearch" class="form-label small fw-bold text-muted mb-1">Cari Nomor / Perihal</label>
                <input type="text" name="search" id="kepalaNdSearch" class="form-control form-control-sm" placeholder="Nomor nota dinas, perihal, tujuan..." value="{{ request('search') }}">
            </div>
            <div class="col-6 col-md-3">
                <label for="kepalaNdStatus" class="form-label small fw-bold text-muted mb-1">Status ACC</label>
                <select name="status" id="kepalaNdStatus" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    <option value="menunggu" {{ request('status') === 'menunggu' ? 'selected' : '' }}>Menunggu ACC</option>
                    <option value="revisi" {{ request('status') === 'revisi' ? 'selected' : '' }}>Perlu Revisi</option>
                    <option value="disetujui" {{ request('status') === 'disetujui' ? 'selected' : '' }}>Disetujui (ACC)</option>
                </select>
            </div>
            <div class="col-6 col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-sm btn-dishub-primary px-3"><i class="bi bi-search me-1"></i> Filter</button>
                <a href="{{ route('kepala.nota-dinas.index') }}" class="btn btn-sm btn-outline-secondary px-3">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card card-pju">
    <div class="card-pju-header py-3 px-4 d-flex justify-content-between align-items-center">
        <h6 class="card-pju-title mb-0"><i class="bi bi-list-ul text-primary me-2"></i>Daftar Pengajuan Nota Dinas</h6>
        <span class="text-muted small">Total: <strong>{{ $notaDinasList->total() }}</strong> pengajuan</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0" style="font-size: 13.5px;">
            <thead class="bg-light">
                <tr>
                    <th class="ps-4" style="width: 50px;">No</th>
                    <th>Nomor & Tanggal</th>
                    <th>Perihal</th>
                    <th class="text-center">Item Barang</th>
                    <th>Diajukan Oleh</th>
                    <th class="text-center" style="width: 80px;">Status</th>
                    <th>Catatan Kepala UPT</th>
                    <th class="text-center pe-4" style="width: 80px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($notaDinasList as $idx => $nd)
                    @php
                        $stMeta = match($nd->status) {
                            'disetujui' => ['class' => 'text-success', 'label' => 'Disetujui (ACC)', 'icon' => 'bi-check-circle-fill'],
                            'revisi'    => ['class' => 'text-danger', 'label' => 'Perlu Revisi', 'icon' => 'bi-exclamation-triangle-fill'],
                            default     => ['class' => 'text-warning-emphasis', 'label' => 'Menunggu ACC', 'icon' => 'bi-hourglass-split'],
                        };
                    @endphp
                    <tr>
                        <td class="ps-4 text-muted">{{ $notaDinasList->firstItem() + $idx }}</td>
                        <td>
                            <div class="fw-bold text-dark">{{ $nd->nomor_surat }}</div>
                            <small class="text-muted">
                                {{ $nd->tanggal ? $nd->tanggal->translatedFormat('d M Y') : '-' }}
                                &bull; <span class="text-uppercase">{{ $nd->format_dokumen ?? 'manual' }}</span>
                            </small>
                        </td>
                        <td>
                            <div class="fw-semibold text-dark">{{ $nd->perihal ?: '-' }}</div>
                            <small class="text-muted">Kepada: {{ $nd->kepada ?: '-' }}</small>
                        </td>
                        <td class="text-center">
                            <span class="fw-semibold text-dark">{{ $nd->items->count() }}</span>
                            <span class="text-muted small">Item</span>
                        </td>
                        <td>
                            <div class="text-dark fw-medium">{{ $nd->dibuatOleh->name ?? 'Admin UPT' }}</div>
                            <small class="text-muted">{{ $nd->created_at?->diffForHumans() }}</small>
                        </td>
                        <td class="text-center">
                            <span class="d-inline-flex align-items-center justify-content-center {{ $stMeta['class'] }} fs-5"
                                  title="{{ $stMeta['label'] }}"
                                  aria-label="{{ $stMeta['label'] }}">
                                <i class="bi {{ $stMeta['icon'] }}"></i>
                            </span>
                        </td>
                        <td style="max-width: 240px;">
                            <span class="small text-dark">{{ $nd->catatan_kepala_upt ?: '-' }}</span>
                        </td>
                        <td class="text-center pe-4 text-nowrap">
                            <a href="{{ route('kepala.nota-dinas.show', $nd->id) }}"
                               class="btn btn-sm btn-light border text-primary py-1 px-2"
                               title="Periksa & ACC"
                               aria-label="Periksa & ACC">
                                <i class="bi bi-eye"></i>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">Belum ada pengajuan Nota Dinas dari Admin UPT.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($notaDinasList->hasPages())
        <div class="p-3 border-top d-flex flex-wrap justify-content-between align-items-center gap-2">
            <small class="text-muted">
                Menampilkan {{ $notaDinasList->firstItem() }}–{{ $notaDinasList->lastItem() }} dari {{ $notaDinasList->total() }} pengajuan
            </small>
            {{ $notaDinasList->onEachSide(1)->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
