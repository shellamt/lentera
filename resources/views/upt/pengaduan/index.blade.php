@extends('layouts.admin')

@section('title', 'Data Pengaduan PJU')

@section('content')
@php
    $isKepala = Auth::check() && Auth::user()->isKepalaUpt();
    $rp = $isKepala ? 'kepala.' : 'upt.';
@endphp
<div class="page-header-wrap">
    <div>
        <h1 class="page-title">Data Pengaduan PJU</h1>
        <p class="page-desc">Kelola dan pantau seluruh laporan pengaduan penerangan jalan umum dari masyarakat.</p>
    </div>
    
    <div class="d-flex align-items-center gap-2 flex-wrap">
        @if(!$isKepala)
            <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalImportPengaduan">
                <i class="bi bi-upload me-1"></i> Import Excel
            </button>
            <button type="button" class="btn btn-dishub-primary" data-bs-toggle="modal" data-bs-target="#modalCreatePengaduan">
                <i class="bi bi-plus-lg me-1"></i> Tambah Pengaduan
            </button>
        @endif
    </div>
</div>

<div class="card card-pju mb-4">
    <div class="card-pju-header py-3 px-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
        <h2 class="card-pju-title mb-0"><i class="bi bi-funnel me-1 text-primary"></i> Filter Pengaduan Harian</h2>
    </div>
    <div class="p-4 bg-light-subtle rounded-bottom-4">
        <form id="formFilterPengaduan" action="{{ route($rp . 'pengaduan.index') }}" method="GET" class="row g-2 g-sm-3 align-items-end">
            <div class="col-12 col-sm-6 col-lg-3">
                <label for="uptPengaduanTanggalPengaduan" class="form-label small fw-bold text-muted mb-1">Tanggal Pengaduan</label>
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0"><i class="bi bi-calendar3 text-primary"></i></span>
                    <input id="uptPengaduanTanggalPengaduan" type="date" name="tanggal" class="form-control border-start-0 shadow-none" 
                           value="{{ $isAllDates ? '' : $filterTanggal }}" onchange="this.form.submit()">
                </div>
            </div>

            <div class="col-6 col-sm-6 col-lg-2">
                <label for="uptPengaduanStatus" class="form-label small fw-bold text-muted mb-1">Status</label>
                <select id="uptPengaduanStatus" name="status" class="form-select shadow-none" onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    <option value="baru" {{ request('status') == 'baru' ? 'selected' : '' }}>Baru</option>
                    <option value="diproses" {{ in_array(request('status'), ['diproses', 'diverifikasi', 'ditugaskan', 'dikerjakan']) ? 'selected' : '' }}>Diproses</option>
                    <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                </select>
            </div>

            <div class="col-6 col-sm-6 col-lg-2">
                <label for="uptPengaduanPrioritas" class="form-label small fw-bold text-muted mb-1">Prioritas</label>
                <select id="uptPengaduanPrioritas" name="prioritas" class="form-select shadow-none" onchange="this.form.submit()">
                    <option value="">Semua Prioritas</option>
                    <option value="high" {{ request('prioritas') == 'high' ? 'selected' : '' }}>Tinggi</option>
                    <option value="medium" {{ request('prioritas') == 'medium' ? 'selected' : '' }}>Sedang</option>
                    <option value="low" {{ request('prioritas') == 'low' ? 'selected' : '' }}>Rendah</option>
                </select>
            </div>

            <div class="col-6 col-sm-6 col-lg-2">
                <label for="uptPengaduanKecamatan" class="form-label small fw-bold text-muted mb-1">Kecamatan</label>
                <select id="uptPengaduanKecamatan" name="kecamatan" class="form-select shadow-none" onchange="this.form.submit()">
                    <option value="">Semua Kecamatan</option>
                    @foreach($kecamatans as $kec)
                        <option value="{{ $kec }}" {{ request('kecamatan') == $kec ? 'selected' : '' }}>{{ $kec }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-12 col-sm-6 col-lg-3">
                <label for="inputSearchPengaduan" class="form-label small fw-bold text-muted mb-1">Cari Kata Kunci</label>
                <div class="input-group">
                    <input type="text" name="search" id="inputSearchPengaduan" class="form-control shadow-none" placeholder="Tiket (H-01) / Nama / Lokasi..." value="{{ request('search') }}" autocomplete="off">
                    @if(request('search'))
                        <a href="{{ request()->fullUrlWithQuery(['search' => null, 'page' => null]) }}" class="input-group-text bg-white border-start-0 text-muted text-decoration-none" title="Hapus kata kunci">
                            <i class="bi bi-x-circle-fill text-secondary"></i>
                        </a>
                    @endif
                    <button type="submit" class="btn btn-dishub-primary px-3"><i class="bi bi-search"></i></button>
                    @if(request()->hasAny(['tanggal', 'status', 'prioritas', 'kecamatan', 'search', 'bulan', 'tahun']))
                        <a href="{{ route($rp . 'pengaduan.index') }}" class="btn btn-outline-secondary" title="Reset Filter"><i class="bi bi-arrow-counterclockwise"></i></a>
                    @endif
                </div>
            </div>
        </form>
    </div>
</div>

<div class="card card-pju">
    <div class="card-pju-header py-3 px-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <div class="d-flex align-items-center gap-2">
                <h2 class="h6 fw-bold text-dark mb-0">Daftar Pengaduan</h2>
                @if(!$isAllDates && $filterTanggal)
                    <span class="badge text-primary px-2 py-1 small">
                        <i class="bi bi-calendar2-day me-1"></i> {{ \Carbon\Carbon::parse($filterTanggal)->translatedFormat('l, d F Y') }}
                        @if($filterTanggal === date('Y-m-d'))
                            (Hari Ini)
                        @endif
                    </span>
                @else
                    <span class="badge bg-secondary-subtle text-secondary border px-2 py-1 small">
                        <i class="bi bi-collection me-1"></i> Semua Tanggal
                    </span>
                @endif
            </div>
            <span class="text-muted small mt-1 d-block">Menampilkan {{ $pengaduans->firstItem() ?? 0 }} - {{ $pengaduans->lastItem() ?? 0 }} dari total {{ number_format($pengaduans->total(), 0, ',', '.') }} data</span>
        </div>
        <div class="d-flex align-items-center gap-2 flex-wrap">
            @if(!$isAllDates)
                <a href="{{ request()->fullUrlWithQuery(['tanggal' => 'all', 'page' => null]) }}" class="btn btn-sm btn-outline-secondary py-1 px-2" style="font-size: 0.78rem;">
                    <i class="bi bi-collection me-1"></i> Lihat Semua Tanggal
                </a>
            @else
                <a href="{{ route($rp . 'pengaduan.index') }}" class="btn btn-sm btn-outline-primary py-1 px-2" style="font-size: 0.78rem;">
                    <i class="bi bi-calendar2-day me-1"></i> Tampilkan Hari Ini
                </a>
            @endif
            <span class="badge bg-light text-muted border px-2 py-1 small fw-normal">Urutan: Terbaru Masuk</span>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 modern-table">
            <thead>
                <tr>
                    <th class="ps-4" style="width: 5%;">No</th>
                    <th style="width: 11%;">Tiket</th>
                    <th style="width: 9%;">Prioritas</th>
                    <th style="width: 14%;">Pelapor</th>
                    <th style="width: 17%;">Lokasi</th>
                    <th style="width: 16%;">Uraian Gangguan</th>
                    <th style="width: 11%;">Tanggal</th>
                    <th style="width: 8%;">Status</th>
                    <th class="text-end pe-4" style="width: 9%;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pengaduans as $index => $pengaduan)
                    <tr>
                        <td class="ps-4 text-muted fw-medium">{{ $pengaduans->total() - ($pengaduans->firstItem() + $index - 1) }}</td>
                        <td>
                            @if($pengaduan->nomor_tiket)
                                @php $tMeta = $pengaduan->tiket_badge_meta; @endphp
                                <div class="fw-bold lh-1" style="font-size: 0.9rem; letter-spacing: 0.02em; color: {{ $tMeta['text'] }};">{{ $pengaduan->nomor_tiket }}</div>
                                <div class="text-muted mt-1" style="font-size: 0.7rem; line-height: 1.15;">{{ $pengaduan->tiket_tanggal_label }}</div>
                            @else
                                <span class="text-muted fw-semibold">#{{ $pengaduan->id }}</span>
                            @endif
                        </td>
                        <td>
                            @php
                                $prio = strtolower($pengaduan->prioritas ?? 'medium');
                                $prioMeta = match($prio) {
                                    'high'   => ['label' => 'Tinggi', 'textClass' => 'text-danger', 'dotBg' => '#ef4444'],
                                    'low'    => ['label' => 'Rendah', 'textClass' => 'text-success', 'dotBg' => '#10b981'],
                                    default  => ['label' => 'Sedang', 'textClass' => 'text-warning-emphasis', 'dotBg' => '#f59e0b']
                                };
                            @endphp
                            <span class="d-inline-flex align-items-center gap-2 fw-semibold {{ $prioMeta['textClass'] }}" style="font-size: 0.8rem;">
                                <span style="width: 7px; height: 7px; border-radius: 50%; background-color: {{ $prioMeta['dotBg'] }}; display: inline-block; flex-shrink: 0;"></span>
                                <span>{{ $prioMeta['label'] }}</span>
                            </span>
                        </td>
                        <td>
                            <div class="fw-bold text-dark">{{ $pengaduan->nama_pelapor }}</div>
                            <div class="text-muted" style="font-size: 0.75rem;">{{ $pengaduan->nomor_telepon }}</div>
                        </td>
                        <td>
                            <div class="fw-semibold text-dark">{{ $pengaduan->lokasi ?? '-' }}</div>
                            <div class="d-flex align-items-center gap-1 text-muted mt-1" style="font-size: 0.75rem;">
                                <i class="bi bi-geo-alt text-danger" style="font-size: 0.72rem;"></i>
                                <span>{{ $pengaduan->kecamatan }}, {{ $pengaduan->kelurahan }}</span>
                            </div>
                            @if($pengaduan->titikPju)
                                <div class="mt-1 d-flex align-items-center gap-1.5 flex-wrap">
                                    @if(!$isKepala)
                                        <a href="{{ route('upt.titik-pju.show', $pengaduan->titikPju->id) }}" class="text-primary text-decoration-none d-inline-flex align-items-center gap-1" style="font-size: 0.73rem;" title="Klik untuk melihat spesifikasi Titik PJU">
                                            <i class="bi bi-link-45deg text-secondary" style="font-size: 0.8rem;"></i>
                                            <span class="fw-medium text-decoration-underline-hover">PJU: {{ $pengaduan->titikPju->no_survey ?? ('#' . $pengaduan->titikPju->id) }}</span>
                                        </a>
                                    @else
                                        <span class="text-muted d-inline-flex align-items-center gap-1" style="font-size: 0.73rem;">
                                            <i class="bi bi-link-45deg text-secondary" style="font-size: 0.8rem;"></i>
                                            <span>PJU: {{ $pengaduan->titikPju->no_survey ?? ('#' . $pengaduan->titikPju->id) }}</span>
                                        </span>
                                    @endif
                                    <a href="{{ route($rp . 'pemetaan.index', ['focus' => $pengaduan->titikPju->id]) }}" class="badge bg-light text-primary border text-decoration-none d-inline-flex align-items-center gap-1" style="font-size: 0.68rem;" title="Lihat Lokasi Spasial di Peta GIS" target="_blank">
                                        <i class="bi bi-geo-alt-fill text-danger"></i> Peta
                                    </a>
                                </div>
                            @endif
                        </td>
                        <td>
                            <div class="fw-semibold text-dark">{{ $pengaduan->judul }}</div>
                            @if(!empty($pengaduan->uraian_gangguan))
                                <div class="text-muted mt-1" style="font-size: 0.75rem;">
                                    {{ $pengaduan->uraian_gangguan }}
                                </div>
                            @endif
                        </td>
                        <td>
                            <div class="text-dark fw-medium">{{ $pengaduan->tanggal_kejadian ? \Carbon\Carbon::parse($pengaduan->tanggal_kejadian)->translatedFormat('d F Y') : '-' }}</div>
                            <div class="text-muted" style="font-size: 0.75rem;">{{ $pengaduan->created_at->diffForHumans() }}</div>
                        </td>
                        <td>
                            @php
                                $st = strtolower($pengaduan->status);
                                $statusMap = [
                                    'baru' => ['label' => 'Baru', 'color' => '#d97706', 'dot' => '#f59e0b'],
                                    'menunggu pemeriksaan' => ['label' => 'Baru', 'color' => '#d97706', 'dot' => '#f59e0b'],
                                    'selesai' => ['label' => 'Selesai', 'color' => '#16a34a', 'dot' => '#16a34a'],
                                ];
                                $stInfo = $statusMap[$st] ?? ['label' => 'Diproses', 'color' => '#0284c7', 'dot' => '#0284c7'];
                            @endphp
                            <span class="d-inline-flex align-items-center gap-2 fw-semibold" style="color: {{ $stInfo['color'] }}; font-size: 0.8rem;">
                                <span style="width: 8px; height: 8px; border-radius: 50%; background-color: {{ $stInfo['dot'] }}; display: inline-block; flex-shrink: 0; box-shadow: 0 0 0 2px rgba(0,0,0,0.06);"></span>
                                <span>{{ $stInfo['label'] }}</span>
                            </span>
                        </td>
                        <td class="text-end pe-4 text-nowrap">
                            <div class="d-inline-flex align-items-center gap-1">
                                
                                <a href="{{ route($rp . 'pengaduan.show', $pengaduan->id) }}" 
                                   class="btn btn-sm btn-light border text-primary fw-semibold btn-hover-action d-inline-flex align-items-center gap-1 py-1 px-2.5 rounded-2" 
                                   title="Periksa Detail & Penugasan Pengaduan">
                                    <i class="bi bi-eye"></i>
                                </a>

                                @if($pengaduan->titik_pju_id)
                                    <a href="{{ route($rp . 'pemetaan.index', ['focus' => $pengaduan->titik_pju_id]) }}" 
                                       class="btn btn-sm btn-light border text-info-emphasis fw-semibold btn-hover-action d-inline-flex align-items-center gap-1 py-1 px-2 rounded-2" 
                                       title="Lihat Titik PJU di Pemetaan GIS" target="_blank">
                                        <i class="bi bi-geo-alt-fill text-danger"></i>
                                    </a>
                                @endif

                                
                                @if(!$isKepala)
                                    <button type="button" 
                                            class="btn btn-sm btn-light border text-warning-emphasis btn-edit-pengaduan py-1 px-2 rounded-2 btn-hover-action" 
                                            title="Edit Data Pengaduan"
                                            data-id="{{ $pengaduan->id }}"
                                            data-nama="{{ $pengaduan->nama_pelapor }}"
                                            data-telepon="{{ $pengaduan->nomor_telepon }}"
                                            data-judul="{{ $pengaduan->judul }}"
                                            data-status="{{ $pengaduan->status }}"
                                            data-prioritas="{{ $pengaduan->prioritas }}"
                                            data-tanggal="{{ $pengaduan->tanggal_kejadian ? (is_string($pengaduan->tanggal_kejadian) ? $pengaduan->tanggal_kejadian : $pengaduan->tanggal_kejadian->format('Y-m-d')) : '' }}"
                                            data-lokasi="{{ $pengaduan->lokasi }}"
                                            data-kecamatan="{{ $pengaduan->kecamatan }}"
                                            data-kelurahan="{{ $pengaduan->kelurahan }}"
                                            data-uraian="{{ $pengaduan->uraian_gangguan }}">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>

                                    
                                    <button type="button" 
                                            class="btn btn-sm btn-light border text-danger py-1 px-2 rounded-2 btn-hover-action" 
                                            title="Hapus Pengaduan"
                                            onclick="openDeleteModal({{ $pengaduan->id }})">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center py-5">
                            <div class="empty-state py-4">
                                <i class="bi bi-inbox text-muted display-4 mb-3"></i>
                                <h6 class="fw-bold text-dark">Data Tidak Ditemukan</h6>
                                <p class="text-muted mb-0 small">Belum ada data pengaduan yang sesuai filter.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($pengaduans->hasPages())
        <div class="card-pju-footer px-4 py-3 border-top">
            {{ $pengaduans->onEachSide(1)->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>

@push('styles')
<style>
    /* Table Styles */
    .modern-table thead th {
        background: #f8fafc;
        color: #64748b;
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        border-bottom: 1px solid #edf2f7;
        padding: 14px 16px;
    }
    .modern-table tbody td {
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
        padding: 14px 16px;
    }
    .modern-table tbody tr:last-child td { border-bottom: none; }
    .modern-table tbody tr:hover td { background: #f8fafc; }

    
    .status-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 0;
        font-size: 0.8rem;
        font-weight: 600;
        white-space: nowrap;
        background: transparent !important;
        border: none !important;
    }
    .status-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background-color: currentColor;
        display: inline-block;
        flex-shrink: 0;
    }
    .status-pill-amber { color: #d97706; }
    .status-pill-sky   { color: #0284c7; }
    .status-pill-blue  { color: #2563eb; }
    .status-pill-orange{ color: #ea580c; }
    .status-pill-green { color: #16a34a; }
    .status-pill-gray  { color: #64748b; }

    .btn-hover-action:hover {
        background: #f8fafc !important;
        border-color: #cbd5e1 !important;
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const inputSearch = document.getElementById('inputSearchPengaduan');
        const formFilter = document.getElementById('formFilterPengaduan');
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

        // Cek parameter create dari URL (misal: diarahkan dari GIS Pemetaan)
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.get('create') === '1') {
            const modalEl = document.getElementById('modalCreatePengaduan');
            if (modalEl) {
                const modal = new bootstrap.Modal(modalEl);
                modal.show();

                const pjuIdParam = urlParams.get('titik_pju_id');
                if (pjuIdParam) {
                    const selectPju = document.getElementById('modal_create_titik_pju');
                    if (selectPju) {
                        selectPju.value = pjuIdParam;
                        if (typeof onSelectTitikPju === 'function') {
                            onSelectTitikPju(selectPju);
                        }
                    }
                }
            }
        }
    });
</script>
@endpush

@if(!$isKepala)
    @include('upt.pengaduan.partials.create_modal')
    @include('upt.pengaduan.partials.edit_modal')
    @include('upt.pengaduan.partials.delete_modal')
    @include('upt.pengaduan.partials.import_modal')
@endif
@include('upt.pengaduan.partials.modal_panduan_severity')

@endsection

