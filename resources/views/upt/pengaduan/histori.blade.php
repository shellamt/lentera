@extends('layouts.admin')

@section('title', 'History Pengaduan PJU')

@section('content')
@php
    $isKepala = Auth::check() && Auth::user()->isKepalaUpt();
    $rp = $isKepala ? 'kepala.' : 'upt.';
@endphp
<div class="page-header-wrap">
    <div>
        <h1 class="page-title">History Pengaduan</h1>
        <p class="page-desc">Riwayat lengkap pengaduan yang telah selesai ditangani atau ditolak.</p>
    </div>
    <a href="{{ route($rp . 'pengaduan.index') }}" class="btn btn-dishub-secondary">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Data Pengaduan
    </a>
</div>

<div class="card card-pju mb-4">
    <div class="card-pju-header py-3 px-4">
        <h2 class="h6 fw-bold text-dark mb-0"><i class="bi bi-funnel me-1 text-primary"></i> Filter History</h2>
    </div>
    <div class="p-4 bg-light-subtle rounded-bottom-4">
        <form id="formFilterHistori" action="{{ route($rp . 'pengaduan.histori') }}" method="GET" class="row g-2 g-sm-3 align-items-end">
            <div class="col-12 col-md-5 col-lg-4">
                <label for="inputSearchHistori" class="form-label small fw-bold text-muted mb-1">Pencarian</label>
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" id="inputSearchHistori" class="form-control border-start-0 ps-0 shadow-none" placeholder="Nama / Judul / Lokasi..." value="{{ request('search') }}" autocomplete="off">
                    @if(request('search'))
                        <a href="{{ request()->fullUrlWithQuery(['search' => null, 'page' => null]) }}" class="input-group-text bg-white border-start-0 text-muted text-decoration-none" title="Hapus kata kunci">
                            <i class="bi bi-x-circle-fill text-secondary"></i>
                        </a>
                    @endif
                </div>
            </div>
            <div class="col-6 col-md-3 col-lg-3">
                <label for="uptHistoriStatusAkhir" class="form-label small fw-bold text-muted mb-1">Status Akhir</label>
                <select id="uptHistoriStatusAkhir" name="status" class="form-select shadow-none" onchange="this.form.submit()">
                    <option value="">Semua</option>
                    <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                    <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                </select>
            </div>
            <div class="col-6 col-md-4 col-lg-3">
                <label for="uptHistoriKecamatan" class="form-label small fw-bold text-muted mb-1">Kecamatan</label>
                <select id="uptHistoriKecamatan" name="kecamatan" class="form-select shadow-none" onchange="this.form.submit()">
                    <option value="">Semua Kecamatan</option>
                    @foreach($kecamatans as $kec)
                        <option value="{{ $kec }}" {{ request('kecamatan') == $kec ? 'selected' : '' }}>{{ $kec }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-lg-2 d-flex gap-2">
                <button type="submit" class="btn btn-dishub-primary flex-grow-1"><i class="bi bi-search me-1"></i> Cari</button>
                <a href="{{ route($rp . 'pengaduan.histori') }}" class="btn btn-dishub-secondary" title="Reset"><i class="bi bi-arrow-counterclockwise"></i></a>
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
                    <th>Tanggal</th>
                    <th>Pelapor</th>
                    <th>Lokasi</th>
                    <th>Uraian Gangguan</th>
                    <th>Status Akhir</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($historis as $h)
                    @php
                        $isSelesai = $h->status === 'selesai';
                    @endphp
                    <tr>
                        <td class="ps-4 text-muted fw-semibold">{{ $historis->firstItem() + $loop->index }}</td>
                        <td class="text-muted small">
                            {{ \Carbon\Carbon::parse($h->tanggal_kejadian)->translatedFormat('d M Y') }}
                        </td>
                        <td>
                            @if($h->nomor_tiket)
                                @php $tMeta = $h->tiket_badge_meta; @endphp
                                <div class="mb-1">
                                    <span class="fw-bold" style="font-size: 0.82rem; color: {{ $tMeta['text'] }};">{{ $h->nomor_tiket }}</span>
                                    <span class="text-muted ms-1" style="font-size: 0.7rem;">({{ $h->tiket_tanggal_label }})</span>
                                </div>
                            @endif
                            <div class="fw-semibold text-dark">{{ $h->nama_pelapor }}</div>
                            <div class="text-muted small">{{ $h->nomor_telepon }}</div>
                        </td>
                        <td>
                            <div class="fw-semibold text-dark text-truncate" style="max-width: 180px;" title="{{ $h->lokasi }}">{{ $h->lokasi ?? '-' }}</div>
                            <div class="d-flex align-items-center gap-1 text-muted mt-1" style="font-size: 0.74rem;">
                                <i class="bi bi-geo-alt-fill text-danger" style="font-size: 0.7rem;"></i>
                                <span class="text-truncate" style="max-width: 150px;">{{ $h->kecamatan }}{{ $h->kelurahan ? ', ' . $h->kelurahan : '' }}</span>
                            </div>
                            @if($h->titikPju)
                                <div class="mt-1">
                                    @if(!$isKepala)
                                        <a href="{{ route('upt.titik-pju.show', $h->titikPju->id) }}" class="text-primary text-decoration-none d-inline-flex align-items-center gap-1" style="font-size: 0.73rem;" title="Lihat Spesifikasi Titik PJU">
                                            <i class="bi bi-link-45deg text-secondary" style="font-size: 0.8rem;"></i>
                                            <span class="fw-medium text-decoration-underline-hover">PJU: {{ $h->titikPju->no_survey ?? ('#' . $h->titikPju->id) }}</span>
                                        </a>
                                    @else
                                        <span class="text-muted d-inline-flex align-items-center gap-1" style="font-size: 0.73rem;">
                                            <i class="bi bi-link-45deg text-secondary" style="font-size: 0.8rem;"></i>
                                            <span>PJU: {{ $h->titikPju->no_survey ?? ('#' . $h->titikPju->id) }}</span>
                                        </span>
                                    @endif
                                </div>
                            @endif
                        </td>
                        <td>
                            <div class="fw-semibold text-dark text-truncate" style="max-width: 200px;" title="{{ $h->judul }}">{{ $h->judul }}</div>
                            @if(!empty($h->uraian_gangguan))
                                <div class="text-muted text-truncate mt-1" style="max-width: 200px; font-size: 0.74rem;" title="{{ $h->uraian_gangguan }}">
                                    {{ $h->uraian_gangguan }}
                                </div>
                            @endif
                        </td>
                        <td>
                            <span class="d-inline-flex align-items-center gap-2 fw-semibold text-success" style="font-size: 0.8rem;">
                                <span style="width: 8px; height: 8px; border-radius: 50%; background-color: #16a34a; display: inline-block; flex-shrink: 0; box-shadow: 0 0 0 2px rgba(0,0,0,0.06);"></span>
                                <span>Selesai</span>
                            </span>
                        </td>
                        <td class="text-center">
                            <a href="{{ route($rp . 'pengaduan.show', $h->id) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-eye"></i>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="bi bi-clock-history fs-2 d-block mb-2 opacity-25"></i>
                            Belum ada riwayat pengaduan selesai atau ditolak.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($historis->hasPages())
        <div class="p-3 border-top">
            {{ $historis->onEachSide(1)->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const inputSearch = document.getElementById('inputSearchHistori');
        const formFilter = document.getElementById('formFilterHistori');
        let searchTimeout = null;

        if (inputSearch && formFilter) {
            inputSearch.addEventListener('input', function () {
                clearTimeout(searchTimeout);
                const term = this.value.trim().toLowerCase();

                // Instant client-side filter
                const rows = document.querySelectorAll('.modern-table tbody tr');
                rows.forEach(row => {
                    if (row.querySelector('td[colspan]')) return;
                    const text = row.innerText.toLowerCase();
                    row.style.display = (!term || text.includes(term)) ? '' : 'none';
                });

                // Debounce submit
                searchTimeout = setTimeout(() => {
                    formFilter.submit();
                }, 500);
            });

            if (inputSearch.value) {
                const len = inputSearch.value.length;
                inputSearch.setSelectionRange(len, len);
            }
        }
    });
</script>
@endpush
@endsection
