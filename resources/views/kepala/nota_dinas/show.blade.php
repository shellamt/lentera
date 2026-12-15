@extends('layouts.admin')

@section('title', 'Detail & ACC Nota Dinas')

@section('content')
<div class="page-header-wrap mb-4">
    <div>
        <div class="d-flex align-items-center gap-2 mb-1">
            <a href="{{ route('kepala.nota-dinas.index') }}" class="btn btn-sm btn-light border text-muted"><i class="bi bi-arrow-left me-1"></i> Kembali</a>
            <span class="text-muted">/</span>
            <span class="text-primary fw-semibold small">{{ $pengadaan->nomor_surat }}</span>
        </div>
        <h1 class="page-title">Pemeriksaan & ACC Nota Dinas</h1>
        <p class="page-desc">Tinjau informasi surat, berikan keputusan ACC atau revisi, dan periksa rincian barang beserta stok gudang UPT saat ini.</p>
    </div>

    <div class="d-flex align-items-center gap-2 flex-wrap">
        <div class="btn-group">
            <button type="button" class="btn btn-outline-primary dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="bi bi-printer me-1"></i> Cetak / Preview Dokumen
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                <li><a class="dropdown-item" href="{{ route('kepala.nota-dinas.cetak', ['id' => $pengadaan->id, 'action' => 'preview']) }}" target="_blank"><i class="bi bi-eye text-secondary me-2"></i>Preview Browser</a></li>
                <li><a class="dropdown-item" href="{{ route('kepala.nota-dinas.cetak', ['id' => $pengadaan->id, 'action' => 'pdf', 'format' => 'manual']) }}" target="_blank"><i class="bi bi-file-earmark-pdf text-danger me-2"></i>PDF (Format Manual)</a></li>
                <li><a class="dropdown-item" href="{{ route('kepala.nota-dinas.cetak', ['id' => $pengadaan->id, 'action' => 'pdf', 'format' => 'srikandi']) }}" target="_blank"><i class="bi bi-qr-code text-success me-2"></i>PDF (Format SRIKANDI)</a></li>
                <li><a class="dropdown-item" href="{{ route('kepala.nota-dinas.cetak', ['id' => $pengadaan->id, 'action' => 'word', 'format' => 'manual']) }}"><i class="bi bi-file-earmark-word text-primary me-2"></i>Word (Format Manual)</a></li>
                <li><a class="dropdown-item" href="{{ route('kepala.nota-dinas.cetak', ['id' => $pengadaan->id, 'action' => 'word', 'format' => 'srikandi']) }}"><i class="bi bi-file-earmark-word text-success me-2"></i>Word (Format SRIKANDI)</a></li>
            </ul>
        </div>
    </div>
</div>

@php
    $stMeta = match($pengadaan->status) {
        'disetujui' => ['class' => 'text-success', 'label' => 'Disetujui (ACC)', 'icon' => 'bi-check-circle-fill'],
        'revisi'    => ['class' => 'text-danger', 'label' => 'Perlu Revisi', 'icon' => 'bi-exclamation-triangle-fill'],
        default     => ['class' => 'text-warning-emphasis', 'label' => 'Menunggu ACC', 'icon' => 'bi-hourglass-split'],
    };
@endphp

<div class="card card-pju mb-4">
    <div class="card-pju-header py-3 px-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
        <h6 class="card-pju-title mb-0"><i class="bi bi-file-earmark-text text-primary me-2"></i>Informasi Nota Dinas & Keputusan Kepala UPT</h6>
        <span class="d-inline-flex align-items-center {{ $stMeta['class'] }} fs-5"
              title="{{ $stMeta['label'] }}"
              aria-label="{{ $stMeta['label'] }}">
            <i class="bi {{ $stMeta['icon'] }}"></i>
        </span>
    </div>
    <div class="card-body p-4">
        <div class="row g-3 mb-3">
            <div class="col-md-4">
                <div class="small text-muted fw-semibold">Nomor Nota Dinas</div>
                <div class="fw-bold text-dark">{{ $pengadaan->nomor_surat }}</div>
            </div>
            <div class="col-md-3">
                <div class="small text-muted fw-semibold">Tanggal</div>
                <div class="fw-semibold text-dark">{{ $pengadaan->tanggal ? $pengadaan->tanggal->translatedFormat('d F Y') : '-' }}</div>
            </div>
            <div class="col-md-2">
                <div class="small text-muted fw-semibold">Format / Sifat</div>
                <div class="fw-semibold text-dark text-uppercase">{{ $pengadaan->format_dokumen ?? 'manual' }} &bull; {{ $pengadaan->sifat ?? 'Biasa' }}</div>
            </div>
            <div class="col-md-3">
                <div class="small text-muted fw-semibold">Diajukan Oleh</div>
                <div class="fw-semibold text-dark">{{ $pengadaan->dibuatOleh->name ?? 'Admin UPT' }}</div>
            </div>
            <div class="col-md-6">
                <div class="small text-muted fw-semibold">Kepada Yth.</div>
                <div class="text-dark">{{ $pengadaan->kepada ?: '-' }}</div>
            </div>
            <div class="col-md-6">
                <div class="small text-muted fw-semibold">Dari</div>
                <div class="text-dark">{{ $pengadaan->dari ?: '-' }}</div>
            </div>
            <div class="col-12">
                <div class="small text-muted fw-semibold">Perihal</div>
                <div class="fw-bold text-dark">{{ $pengadaan->perihal ?: '-' }}</div>
            </div>
            <div class="col-12">
                <div class="small text-muted fw-semibold mb-1">Dasar / Keterangan Permohonan</div>
                <div class="p-3 bg-light rounded-3 border text-dark small" style="line-height: 1.6;">
                    {{ $pengadaan->keterangan ?: '-' }}
                </div>
            </div>
        </div>

        @if($pengadaan->disetujui_pada)
            <div class="p-3 rounded-3 bg-light border mb-4 small">
                <div class="fw-bold text-dark mb-1">Riwayat Keputusan Terakhir</div>
                <div class="text-muted">
                    Diputuskan oleh <strong class="text-dark">{{ $pengadaan->disetujuiOleh->name ?? 'Kepala UPT' }}</strong>
                    pada {{ $pengadaan->disetujui_pada->translatedFormat('d M Y, H:i') }} WIB
                </div>
                @if($pengadaan->catatan_kepala_upt)
                    <div class="mt-2 p-2 bg-white rounded border text-dark">
                        <strong>Catatan:</strong> {{ $pengadaan->catatan_kepala_upt }}
                    </div>
                @endif
            </div>
        @endif

        <hr class="my-4">

        <div class="fw-bold text-dark mb-3"><i class="bi bi-shield-check text-primary me-2"></i>Keputusan Kepala UPT</div>
        <div class="row g-3">
            <div class="col-md-6">
                <form action="{{ route('kepala.nota-dinas.approve', $pengadaan->id) }}" method="POST" class="p-3 rounded-3 border bg-light-subtle h-100 d-flex flex-column justify-content-between">
                    @csrf
                    <div>
                        <label for="kepalaNdApproveNote" class="form-label small fw-bold text-success">1. Setujui (ACC) Nota Dinas</label>
                        <textarea name="catatan_kepala_upt" id="kepalaNdApproveNote" class="form-control form-control-sm mb-3" rows="2" placeholder="Catatan persetujuan (opsional)..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-success w-100 fw-semibold">
                        <i class="bi bi-check-circle me-1"></i> ACC / Setujui Nota Dinas
                    </button>
                </form>
            </div>
            <div class="col-md-6">
                <form action="{{ route('kepala.nota-dinas.revise', $pengadaan->id) }}" method="POST" class="p-3 rounded-3 border bg-light-subtle h-100 d-flex flex-column justify-content-between">
                    @csrf
                    <div>
                        <label for="kepalaNdReviseNote" class="form-label small fw-bold text-danger">2. Kembalikan untuk Revisi <span class="text-danger">*</span></label>
                        <textarea name="catatan_kepala_upt" id="kepalaNdReviseNote" class="form-control form-control-sm mb-2 @error('catatan_kepala_upt') is-invalid @enderror" rows="2" placeholder="Tuliskan bagian yang harus direvisi Admin UPT (mis. kurangi jumlah barang X, perbaiki perihal...)" required>{{ old('catatan_kepala_upt') }}</textarea>
                        @error('catatan_kepala_upt')
                            <div class="invalid-feedback mb-2">{{ $message }}</div>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-outline-danger w-100 fw-semibold">
                        <i class="bi bi-arrow-counterclockwise me-1"></i> Minta Revisi Admin UPT
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="card card-pju">
    <div class="card-pju-header py-3 px-4 d-flex justify-content-between align-items-center">
        <h6 class="card-pju-title mb-0"><i class="bi bi-box-seam text-primary me-2"></i>Rincian Barang yang Diminta</h6>
        <span class="text-muted small">Total: <strong>{{ $itemsPaginated->total() }}</strong> item</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0" style="font-size: 13.5px;">
            <thead class="bg-light">
                <tr>
                    <th class="ps-4" style="width: 50px;">No</th>
                    <th>Nama & Kode Barang</th>
                    <th class="text-center">Stok Gudang UPT</th>
                    <th class="text-center">Jumlah Diminta</th>
                    <th>Keterangan Kebutuhan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($itemsPaginated as $idx => $item)
                    @php
                        $stokUpt = (float) ($stokPerBarang[$item->barang_id] ?? 0);
                    @endphp
                    <tr>
                        <td class="ps-4 text-muted">{{ $itemsPaginated->firstItem() + $idx }}</td>
                        <td>
                            <div class="fw-bold text-dark">{{ $item->barang->nama_barang ?? 'Barang Terhapus' }}</div>
                            <code class="small text-muted">{{ $item->barang->kode_barang ?? '-' }}</code>
                        </td>
                        <td class="text-center">
                            <span class="fw-bold {{ $stokUpt <= 0 ? 'text-danger' : 'text-secondary' }}">
                                {{ number_format($stokUpt, 0, ',', '.') }} {{ $item->barang->satuan ?? '' }}
                            </span>
                        </td>
                        <td class="text-center">
                            <span class="fw-bold text-primary">
                                {{ number_format($item->volume_diminta, 0, ',', '.') }} {{ $item->barang->satuan ?? '' }}
                            </span>
                        </td>
                        <td>{{ $item->keterangan ?: '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted">Tidak ada item barang pada pengajuan ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($itemsPaginated->hasPages())
        <div class="px-4 py-3 border-top d-flex flex-wrap justify-content-between align-items-center gap-2">
            <small class="text-muted">
                Menampilkan {{ $itemsPaginated->firstItem() }}–{{ $itemsPaginated->lastItem() }} dari {{ $itemsPaginated->total() }} item
            </small>
            <div class="pagination-wrap">
                {{ $itemsPaginated->onEachSide(1)->links('pagination::bootstrap-5') }}
            </div>
        </div>
    @else
        <div class="px-4 py-2 border-top">
            <small class="text-muted">Menampilkan {{ $itemsPaginated->total() }} item</small>
        </div>
    @endif
</div>
@endsection
