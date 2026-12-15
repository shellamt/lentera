@extends('layouts.admin')

@section('title', 'Dashboard Monitoring PJU')

@section('content')

@php
    $isKepala = Auth::check() && Auth::user()->isKepalaUpt();
    $rp = $isKepala ? 'kepala.' : 'upt.';
@endphp

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="h3 fw-bold text-dark mb-1" style="letter-spacing: -0.02em;">Dashboard Monitoring PJU</h1>
        <p class="text-muted small mb-0">Pusat kendali laporan pengaduan, perbaikan lapangan, dan logistik PJU Kota Cirebon.</p>
    </div>

    <div class="d-flex align-items-center gap-2">
        @if($isKepala)
            @php $notaMenungguHeader = \App\Models\Pengadaan::where('status', 'menunggu')->count(); @endphp
            @if($notaMenungguHeader > 0)
                <a href="{{ route('kepala.nota-dinas.index', ['status' => 'menunggu']) }}" class="btn btn-warning text-dark fw-semibold py-2 px-3 rounded-3 shadow-sm">
                    <i class="bi bi-file-earmark-check me-1"></i> {{ $notaMenungguHeader }} Nota Dinas Menunggu ACC
                </a>
            @endif
        @endif
        <button type="button" class="btn btn-outline-danger py-2 px-3 shadow-none rounded-3" data-bs-toggle="modal" data-bs-target="#modalPanduanSeverity">
            <i class="bi bi-shield-exclamation me-1"></i> Panduan Prioritas
        </button>
    </div>
</div>

@php
    $notifLaporanHariIniCount = $isKepala ? 0 : \App\Models\LaporanPengerjaan::countUnreadForAdmin();
@endphp
@if(!$isKepala && $notifLaporanHariIniCount > 0)
    <div class="alert alert-dismissible fade show border-0 shadow-sm rounded-4 p-3 mb-4 d-flex align-items-center justify-content-between flex-wrap gap-2" role="alert" style="background: linear-gradient(135deg, #ecfdf5 0%, #e0f2fe 100%); border-left: 5px solid #0284c7 !important;">
        <div class="d-flex align-items-center gap-3">
            <div class="p-2 bg-primary text-white rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width: 42px; height: 42px; font-size: 1.25rem;">
                <i class="bi bi-journal-check"></i>
            </div>
            <div>
                <div class="fw-bold text-dark d-flex align-items-center gap-2">
                    <span>Laporan Pekerjaan Masuk Dari Teknisi!</span>
                    <span class="fw-semibold text-danger small">({{ $notifLaporanHariIniCount }} Laporan Baru)</span>
                </div>
                <div class="small text-muted mt-1">
                    Teknisi lapangan telah mengirimkan laporan hasil perbaikan hari ini. Anda dapat meninjau detail perbaikan dan tanda tangan warga.
                </div>
            </div>
        </div>
        <div class="d-flex align-items-center gap-2">
            <a href="{{ route($rp . 'laporan.harian') }}" class="btn btn-sm btn-primary rounded-pill px-3 shadow-none fw-semibold">
                <i class="bi bi-eye me-1"></i> Periksa Laporan
            </a>
            <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close" style="position: static; padding: 0.5rem;" onclick="fetch('{{ route('upt.laporan.mark-read') }}', { method: 'POST', headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' } })"></button>
        </div>
    </div>
@endif

{{-- ══════════════════════════════════════════════════════
     2. METRIC STAT CARDS (Tampilan Asli Dashboard)
══════════════════════════════════════════════════════ --}}
<div class="row g-3 mb-4">
    {{-- Card 1: Total Pengaduan Hari Ini & Total Keseluruhan --}}
    <div class="col-12 col-md-4">
        <div class="card card-pju stat-card-modern p-3 h-100">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <span class="stat-card-title">Pengaduan Hari Ini</span>
                <div class="dropdown">
                    <button class="btn-card-dots" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-three-dots-vertical"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 rounded-3 small">
                        <li><a class="dropdown-item" href="{{ route($rp . 'pengaduan.index') }}">Lihat Pengaduan Hari Ini</a></li>
                        <li><a class="dropdown-item" href="{{ route($rp . 'pengaduan.index', ['tanggal' => 'all']) }}">Lihat Semua Riwayat</a></li>
                    </ul>
                </div>
            </div>
            <div class="stat-card-number mb-2">{{ number_format($totalPengaduanHariIni) }}</div>
            <div class="d-flex align-items-center justify-content-between">
                <span class="text-muted small" style="font-size: 0.72rem;">{{ number_format($totalPengaduan) }} Total Laporan</span>
            </div>
        </div>
    </div>

    {{-- Card 2: Prioritas Tertinggi (High) Hari Ini --}}
    <div class="col-12 col-md-4">
        <div class="card card-pju stat-card-modern p-3 h-100">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <div class="d-flex align-items-center gap-1">
                    <span class="stat-card-title text-danger fw-bold">Prioritas Tinggi Hari Ini</span>
                </div>
                <div class="dropdown">
                    <button class="btn-card-dots" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-three-dots-vertical"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 rounded-3 small">
                        <li><a class="dropdown-item text-danger fw-semibold" href="{{ route($rp . 'pengaduan.index', ['prioritas' => 'high']) }}"><i class="bi bi-exclamation-octagon-fill me-1"></i> Lihat Prioritas High</a></li>
                        @if(!$isKepala)
                            <li><a class="dropdown-item" href="{{ route('upt.surat-tugas.create') }}"><i class="bi bi-file-earmark-plus me-1"></i> Buat Surat Tugas Segera</a></li>
                        @endif
                    </ul>
                </div>
            </div>
            <div class="stat-card-number text-danger mb-2">{{ number_format($prioritasHighHariIni) }}</div>
            <div class="d-flex align-items-center justify-content-between">
                <span class="text-muted small" style="font-size: 0.72rem;">{{ number_format($totalPrioritasHigh) }} Total High</span>
            </div>
        </div>
    </div>

    {{-- Card 3: Selesai Ditangani Hari Ini --}}
    <div class="col-12 col-md-4">
        <div class="card card-pju stat-card-modern p-3 h-100">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <span class="stat-card-title">Pekerjaan Selesai</span>
                <div class="dropdown">
                    <button class="btn-card-dots" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-three-dots-vertical"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 rounded-3 small">
                        <li><a class="dropdown-item" href="{{ route($rp . 'pengaduan.index', ['status' => 'selesai']) }}">Daftar Pengaduan Selesai</a></li>
                        <li><a class="dropdown-item" href="{{ route($rp . 'laporan.harian') }}">Laporan Pekerjaan</a></li>
                    </ul>
                </div>
            </div>
            <div class="stat-card-number mb-2">{{ number_format($pengaduanSelesaiHariIni) }}</div>
            <div class="d-flex align-items-center justify-content-between">
                <span class="text-muted small" style="font-size: 0.72rem;">{{ number_format($pengaduanSelesai) }} Total Selesai</span>
            </div>
        </div>
    </div>
</div>

{{-- ══════════════════════════════════════════════════════
     3. PEMETAAN SPASIAL TITIK PJU & PENGADUAN (GIS MAP CARD)
══════════════════════════════════════════════════════ --}}
<div class="row g-3 mb-4">
    <div class="col-12">
        <div class="card card-pju p-3 p-md-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="table-badge-icon" style="background: rgba(29, 88, 216, 0.1); color: #1d58d8;">
                        <i class="bi bi-geo-alt-fill"></i>
                    </div>
                    <div>
                        <h2 class="h5 fw-bold text-dark mb-0">Peta Pemantauan Titik PJU & Pengaduan</h2>
                        <span class="text-muted small">Sebaran titik infrastruktur PJU dan titik lokasi pengaduan aktif Kota Cirebon secara spasial.</span>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <div class="d-flex align-items-center gap-1 text-muted small" style="font-size: 0.76rem;">
                        <i class="bi bi-geo-alt-fill text-primary"></i>
                        <span class="fw-semibold text-dark">{{ number_format($totalTitikPjuValid ?? 10265) }}</span> Titik PJU
                    </div>

                    <div class="btn-group btn-group-sm rounded-pill p-1 bg-light border ms-md-2" id="dashMapFilterGroup">
                        <button type="button" class="btn btn-xs rounded-pill btn-primary fw-semibold dash-filter-btn" data-filter="all">Semua Titik</button>
                        <button type="button" class="btn btn-xs rounded-pill btn-light text-muted dash-filter-btn" data-filter="complaint">Ada Pengaduan</button>
                    </div>
                </div>
            </div>

            {{-- Map Container Wrapper --}}
            <div class="position-relative" style="border-radius: 10px; overflow: hidden; border: 1px solid #e2e8f0;">
                <div id="dashboardGisMap" style="height: 400px; width: 100%; z-index: 1;"></div>

                {{-- Map Spinner Loader --}}
                <div id="dashMapLoader" class="position-absolute top-50 start-50 translate-middle text-center p-3 rounded-3 bg-white shadow" style="z-index: 1000; border: 1px solid #e2e8f0;">
                    <div class="spinner-border spinner-border-sm text-primary me-2" role="status"></div>
                    <span class="small fw-semibold text-dark">Loading...</span>
                </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    
    <div class="col-lg-8">
        <div class="card card-pju h-100 p-3 p-sm-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
                <div>
                    <h2 class="h5 fw-bold text-dark mb-1">Perkecamatan & Total Pengaduan</h2>
                    <p class="text-muted small mb-0">
                        Periode: <strong class="text-primary">{{ $labelPeriodeGrafik }}</strong> &bull; Total: <strong>{{ number_format($totalPengaduanPeriode) }}</strong> Laporan
                    </p>
                </div>
                
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    
                    <div class="btn-group btn-group-sm rounded-pill p-1 bg-light border">
                        <a href="{{ route($rp . 'dashboard', array_merge(request()->query(), ['periode_grafik' => 'hari_ini'])) }}" 
                           class="btn btn-xs rounded-pill {{ ($periodeGrafik ?? 'hari_ini') === 'hari_ini' ? 'btn-primary fw-semibold' : 'btn-light text-muted' }}">
                            Hari Ini
                        </a>
                        <a href="{{ route($rp . 'dashboard', array_merge(request()->query(), ['periode_grafik' => 'minggu_ini'])) }}" 
                           class="btn btn-xs rounded-pill {{ ($periodeGrafik ?? '') === 'minggu_ini' ? 'btn-primary fw-semibold' : 'btn-light text-muted' }}">
                            Per Minggu
                        </a>
                        <a href="{{ route($rp . 'dashboard', array_merge(request()->query(), ['periode_grafik' => 'bulan_ini'])) }}" 
                           class="btn btn-xs rounded-pill {{ ($periodeGrafik ?? '') === 'bulan_ini' ? 'btn-primary fw-semibold' : 'btn-light text-muted' }}">
                            Bulan Ini
                        </a>
                        <a href="{{ route($rp . 'dashboard', array_merge(request()->query(), ['periode_grafik' => 'semua'])) }}" 
                           class="btn btn-xs rounded-pill {{ ($periodeGrafik ?? '') === 'semua' ? 'btn-primary fw-semibold' : 'btn-light text-muted' }}">
                            Semua
                        </a>
                    </div>
                </div>
            </div>
            <div id="chartBarKelurahan" style="min-height: 310px;"></div>
        </div>
    </div>

    
    <div class="col-lg-4">
        <div class="card card-pju h-100 p-3 p-sm-4 d-flex flex-column justify-content-between">
            <div class="mb-2">
                <div class="d-flex justify-content-between align-items-start gap-2 flex-wrap mb-1">
                    <h2 class="h5 fw-bold text-dark mb-0">Persentase Wilayah</h2>
                    <span class="text-muted small fw-medium">{{ $labelPeriodeGrafik }}</span>
                </div>
                <p class="text-muted small mb-0" style="font-size: 0.78rem;">Laporan Masuk 5 Kecamatan.</p>
            </div>
            <div id="chartPieStatus" class="d-flex justify-content-center align-items-center my-auto" style="min-height: 275px;"></div>
        </div>
    </div>
</div>

<div class="row g-4">
    
    <div class="col-lg-8">
        <div class="card card-pju h-100">
            <div class="card-pju-header py-3 px-3 px-sm-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div class="d-flex align-items-center gap-3">
                    <div class="table-badge-icon">
                        <i class="bi bi-inboxes-fill"></i>
                    </div>
                    <div>
                        <div class="d-flex align-items-center gap-2 flex-wrap">
                            <h2 class="h5 fw-bold text-dark mb-0">Pengaduan Lapangan Terkini</h2>
                            <span class="text-muted small fw-normal" style="font-size: 0.78rem;">
                                &bull; {{ $isToday ? 'Hari Ini' : (!$isAllDates && $activeTanggal ? \Carbon\Carbon::parse($activeTanggal)->translatedFormat('d M Y') : 'Semua Riwayat') }}
                            </span>
                        </div>
                        <span class="text-muted" style="font-size: 0.76rem;">
                            @if($isToday)
                                Laporan masuk per hari ini ({{ \Carbon\Carbon::parse($todayStr)->translatedFormat('d F Y') }})
                            @elseif(!$isAllDates && $activeTanggal)
                                Laporan masuk tanggal {{ \Carbon\Carbon::parse($activeTanggal)->translatedFormat('d F Y') }}
                            @else
                                Seluruh riwayat laporan pengaduan lapangan yang tercatat
                            @endif
                        </span>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-2 flex-wrap">
                    {{-- Quick Switcher: Hari Ini vs Semua Riwayat --}}
                    <div class="btn-group btn-group-sm rounded-pill p-1 bg-light border">
                        <a href="{{ route($rp . 'dashboard', array_merge(request()->except(['tanggal', 'page']), [])) }}" 
                           class="btn btn-xs rounded-pill {{ $isToday ? 'btn-primary fw-semibold' : 'btn-light text-muted' }}" 
                           title="Tampilkan Pengaduan Hari Ini">
                            Hari Ini
                        </a>
                        <a href="{{ route($rp . 'dashboard', array_merge(request()->except(['tanggal', 'page']), ['tanggal' => 'all'])) }}" 
                           class="btn btn-xs rounded-pill {{ $isAllDates ? 'btn-primary fw-semibold' : 'btn-light text-muted' }}" 
                           title="Tampilkan Semua Riwayat">
                            Semua Riwayat
                        </a>
                    </div>

                    <button class="btn btn-sm btn-light border rounded-pill px-3 py-1 fw-semibold d-inline-flex align-items-center gap-1" type="button" data-bs-toggle="collapse" data-bs-target="#filterCollapse" aria-expanded="false">
                        <i class="bi bi-sliders text-primary"></i> Filter
                    </button>

                    @if($pengaduanTerbaru->hasPages())
                        <div class="btn-group btn-group-sm">
                            <a href="{{ $pengaduanTerbaru->previousPageUrl() ?: '#' }}" class="btn btn-light border {{ $pengaduanTerbaru->onFirstPage() ? 'disabled' : '' }}" title="Sebelumnya">
                                <i class="bi bi-chevron-left"></i>
                            </a>
                            <a href="{{ $pengaduanTerbaru->nextPageUrl() ?: '#' }}" class="btn btn-light border {{ !$pengaduanTerbaru->hasMorePages() ? 'disabled' : '' }}" title="Berikutnya">
                                <i class="bi bi-chevron-right"></i>
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            <div class="collapse {{ request()->anyFilled(['status', 'kecamatan', 'kelurahan', 'prioritas', 'search']) || (request()->filled('tanggal') && request('tanggal') !== $todayStr) ? 'show' : '' }} border-bottom bg-light-subtle px-3 px-sm-4 py-3" id="filterCollapse">
                <form id="formFilterDashboard" action="{{ route($rp . 'dashboard') }}" method="GET" class="row g-2 align-items-end">
                    <div class="col-12 col-sm-6 col-md-3">
                        <label for="inputSearchDashboard" class="form-label small fw-bold text-muted mb-1">Cari Kata Kunci</label>
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-white text-muted border-end-0"><i class="bi bi-search"></i></span>
                            <input type="text" name="search" id="inputSearchDashboard" class="form-control border-start-0 ps-0 shadow-none" placeholder="Pelapor / ID / Lokasi..." value="{{ request('search') }}" autocomplete="off">
                            @if(request('search'))
                                <a href="{{ request()->fullUrlWithQuery(['search' => null, 'page' => null]) }}" class="input-group-text bg-white border-start-0 text-muted text-decoration-none" title="Hapus kata kunci">
                                    <i class="bi bi-x-circle-fill text-secondary"></i>
                                </a>
                            @endif
                        </div>
                    </div>
                    <div class="col-6 col-sm-6 col-md-2">
                        <label for="uptDashTanggal" class="form-label small fw-bold text-muted mb-1">Tanggal</label>
                        <input id="uptDashTanggal" type="date" name="tanggal" class="form-control form-control-sm rounded-3 shadow-none" value="{{ $isAllDates ? '' : ($activeTanggal ?: '') }}" placeholder="Hari Ini">
                    </div>
                    <div class="col-6 col-sm-6 col-md-2">
                        <label for="uptDashStatus" class="form-label small fw-bold text-muted mb-1">Status</label>
                        <select id="uptDashStatus" name="status" class="form-select form-select-sm rounded-3 shadow-none">
                            <option value="">Semua Status</option>
                            <option value="baru" {{ request('status') == 'baru' ? 'selected' : '' }}>Baru</option>
                            <option value="diverifikasi" {{ request('status') == 'diverifikasi' ? 'selected' : '' }}>Diverifikasi</option>
                            <option value="ditugaskan" {{ request('status') == 'ditugaskan' ? 'selected' : '' }}>Ditugaskan</option>
                            <option value="dikerjakan" {{ request('status') == 'dikerjakan' ? 'selected' : '' }}>Dikerjakan</option>
                            <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                        </select>
                    </div>
                    <div class="col-6 col-sm-6 col-md-2">
                        <label for="uptDashPrioritas" class="form-label small fw-bold text-muted mb-1">Prioritas</label>
                        <select id="uptDashPrioritas" name="prioritas" class="form-select form-select-sm rounded-3 shadow-none">
                            <option value="">Semua Prioritas</option>
                            <option value="low" {{ request('prioritas') == 'low' ? 'selected' : '' }}>Low</option>
                            <option value="medium" {{ request('prioritas') == 'medium' ? 'selected' : '' }}>Medium</option>
                            <option value="high" {{ request('prioritas') == 'high' ? 'selected' : '' }}>High</option>
                        </select>
                    </div>
                    <div class="col-6 col-sm-6 col-md-3">
                        <label for="uptDashKecamatan" class="form-label small fw-bold text-muted mb-1">Kecamatan</label>
                        <select id="uptDashKecamatan" name="kecamatan" class="form-select form-select-sm rounded-3 shadow-none">
                            <option value="">Semua Kecamatan</option>
                            @foreach($kecamatans as $kec)
                                <option value="{{ $kec }}" {{ request('kecamatan') == $kec ? 'selected' : '' }}>{{ $kec }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-12 d-flex justify-content-end gap-2 pt-1">
                        <a href="{{ route($rp . 'dashboard') }}" class="btn btn-sm btn-light border py-1 px-3" title="Reset Hari Ini">
                            <i class="bi bi-arrow-counterclockwise me-1"></i> Reset Hari Ini
                        </a>
                        <button type="submit" class="btn btn-sm btn-dishub-primary py-1 px-4">
                            <i class="bi bi-search me-1"></i> Terapkan Filter
                        </button>
                    </div>
                </form>
            </div>

            
            <div class="table-responsive px-2">
                <table class="table table-hover align-middle mb-0 modern-table">
                    <thead>
                        <tr>
                            <th class="ps-3" style="width: 50px;">No</th>
                            <th>Pelapor</th>
                            <th>Prioritas</th>
                            <th>Lokasi</th>
                            <th>Uraian Gangguan</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th class="text-end pe-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pengaduanTerbaru as $p)
                            <tr>
                                <td class="ps-3 py-3 text-muted fw-semibold">{{ $loop->iteration }}</td>
                                <td class="py-3">
                                    <div class="fw-bold text-dark text-truncate" style="max-width: 150px;">{{ $p->nama_pelapor }}</div>
                                    <div class="text-muted" style="font-size: 0.72rem;">{{ $p->nomor_telepon ?? $p->no_hp }}</div>
                                </td>
                                <td>
                                    @php
                                        $prio = strtolower($p->prioritas ?? 'medium');
                                        $prioMeta = match($prio) {
                                            'high'   => ['label' => 'Tinggi', 'textClass' => 'text-danger', 'dotBg' => '#ef4444'],
                                            'low'    => ['label' => 'Rendah', 'textClass' => 'text-success', 'dotBg' => '#10b981'],
                                            default  => ['label' => 'Sedang', 'textClass' => 'text-warning-emphasis', 'dotBg' => '#f59e0b']
                                        };
                                    @endphp
                                    <span class="d-inline-flex align-items-center gap-2 fw-semibold {{ $prioMeta['textClass'] }}" style="font-size: 0.78rem;">
                                        <span style="width: 7px; height: 7px; border-radius: 50%; background-color: {{ $prioMeta['dotBg'] }}; display: inline-block; flex-shrink: 0;"></span>
                                        <span>{{ $prioMeta['label'] }}</span>
                                    </span>
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark text-truncate" style="max-width: 180px;" title="{{ $p->lokasi ?? $p->lokasi_kejadian }}">{{ $p->lokasi ?? $p->lokasi_kejadian ?? '-' }}</div>
                                    <div class="d-flex align-items-center gap-1 text-muted mt-1" style="font-size: 0.74rem;">
                                        <i class="bi bi-geo-alt text-danger" style="font-size: 0.72rem;"></i>
                                        <span class="text-truncate" style="max-width: 150px;">{{ $p->kecamatan }}{{ $p->kelurahan ? ', ' . $p->kelurahan : '' }}</span>
                                    </div>
                                    @if($p->titikPju)
                                        <div class="mt-1">
                                            @if(!$isKepala)
                                                <a href="{{ route('upt.titik-pju.show', $p->titikPju->id) }}" class="text-primary text-decoration-none d-inline-flex align-items-center gap-1" style="font-size: 0.73rem;" title="Lihat Spesifikasi Titik PJU">
                                                    <i class="bi bi-link-45deg text-secondary" style="font-size: 0.8rem;"></i>
                                                    <span class="fw-medium text-decoration-underline-hover">PJU: {{ $p->titikPju->no_survey ?? ('#' . $p->titikPju->id) }}</span>
                                                </a>
                                            @else
                                                <span class="text-muted d-inline-flex align-items-center gap-1" style="font-size: 0.73rem;">
                                                    <i class="bi bi-link-45deg text-secondary" style="font-size: 0.8rem;"></i>
                                                    <span>PJU: {{ $p->titikPju->no_survey ?? ('#' . $p->titikPju->id) }}</span>
                                                </span>
                                            @endif
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark text-truncate" style="max-width: 200px;" title="{{ $p->judul ?? $p->judul_pengaduan }}">{{ $p->judul ?? $p->judul_pengaduan }}</div>
                                    @if(!empty($p->uraian_gangguan))
                                        <div class="text-muted text-truncate mt-1" style="max-width: 200px; font-size: 0.74rem;" title="{{ $p->uraian_gangguan }}">
                                            {{ $p->uraian_gangguan }}
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <div class="text-dark small fw-medium">{{ $p->tanggal_kejadian ? $p->tanggal_kejadian->translatedFormat('d F Y') : ($p->tanggal_pengaduan ? $p->tanggal_pengaduan->translatedFormat('d F Y') : $p->created_at->translatedFormat('d F Y')) }}</div>
                                    <div class="text-muted" style="font-size: 0.7rem;">{{ $p->created_at->diffForHumans() }}</div>
                                </td>
                                <td>
                                    @php
                                        $st = strtolower($p->status);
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
                                <td class="text-end pe-3">
                                    <a href="{{ route($rp . 'pengaduan.show', $p->id) }}" class="btn btn-sm btn-light border rounded-pill px-3 py-1 text-primary fw-semibold btn-hover-action" title="Periksa Pengaduan">
                                        Periksa <i class="bi bi-arrow-right ms-1"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5">
                                    <div class="empty-state py-3">
                                        <div class="p-3 bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-2" style="width: 58px; height: 58px;">
                                            <i class="bi bi-inbox text-primary fs-3"></i>
                                        </div>
                                        <h6 class="fw-bold text-dark mt-2 mb-1">
                                            @if($isToday)
                                                Belum Ada Pengaduan Masuk Hari Ini
                                            @elseif(!$isAllDates && $activeTanggal)
                                                Tidak Ada Pengaduan Pada Tanggal {{ \Carbon\Carbon::parse($activeTanggal)->translatedFormat('d F Y') }}
                                            @else
                                                Belum Ada Data Pengaduan Yang Sesuai
                                            @endif
                                        </h6>
                                        <p class="text-muted small mb-3" style="max-width: 480px; margin: 0 auto;">
                                            @if($isToday)
                                                Belum ada laporan pengaduan lapangan untuk hari ini ({{ \Carbon\Carbon::parse($todayStr)->translatedFormat('d F Y') }}).
                                            @elseif(!$isAllDates && $activeTanggal)
                                                Tidak ditemukan laporan pengaduan yang masuk pada tanggal {{ \Carbon\Carbon::parse($activeTanggal)->translatedFormat('d F Y') }}.
                                            @else
                                                Tidak ditemukan data pengaduan yang cocok dengan kriteria pencarian atau filter yang dipilih.
                                            @endif
                                        </p>
                                        <div class="d-flex justify-content-center gap-2 flex-wrap">
                                            @if($isToday)
                                                <a href="{{ route($rp . 'dashboard', array_merge(request()->except(['tanggal', 'page']), ['tanggal' => 'all'])) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                                    <i class="bi bi-clock-history me-1"></i> Tampilkan Semua Riwayat
                                                </a>
                                            @endif
                                            <a href="{{ route($rp . 'pengaduan.index') }}" class="btn btn-sm btn-dishub-primary rounded-pill px-3">
                                                <i class="bi bi-list-ul me-1"></i> Manajemen Pengaduan
                                            </a>
                                            @if(request()->anyFilled(['status', 'kecamatan', 'kelurahan', 'prioritas', 'search']) || (!$isToday && request()->filled('tanggal')))
                                                <a href="{{ route($rp . 'dashboard') }}" class="btn btn-sm btn-light border rounded-pill px-3">
                                                    <i class="bi bi-arrow-counterclockwise me-1"></i> Kembali ke Hari Ini
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($pengaduanTerbaru->hasPages())
                <div class="card-pju-footer px-4 py-3 border-top">
                    {{ $pengaduanTerbaru->onEachSide(1)->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>
    </div>

    <div class="col-lg-4">
        
        <div class="card card-pju p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <div>
                    <h2 class="h5 fw-bold text-dark mb-0">Tim Terbaik Bulan Ini</h2>
                    <span class="text-muted small" style="font-size: 0.74rem;">Kinerja perbaikan lapangan {{ $namaBulanTim ?? $namaBulanTeknisi }}</span>
                </div>
                <a href="{{ route($rp . 'surat-tugas.index') }}" class="small fw-semibold text-primary text-decoration-none">{{ $isKepala ? 'Lihat Semua' : 'Kelola' }}</a>
            </div>

            
            @if(isset($topTim) && ($topTim->pekerjaan_bulan_ini > 0 || $topTim->total_pekerjaan > 0))
                @php
                    $isTopMerah = $topTim->kode === 'merah';
                @endphp
                <div class="top-performer-card p-3 my-2 position-relative overflow-hidden">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="text-muted fw-semibold small" style="font-size: 0.72rem;">
                            <i class="bi bi-trophy-fill text-warning me-1"></i> Tim Terbaik Bulan Ini
                        </span>
                        <span class="text-muted small" style="font-size: 0.72rem;">
                            {{ $topTim->jumlah_personel }} Personel
                        </span>
                    </div>
                    <div class="overflow-hidden flex-grow-1">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-shield-fill {{ $isTopMerah ? 'text-danger' : 'text-primary' }} fs-5"></i>
                            <div class="fw-bold text-dark fs-6">{{ $topTim->nama }}</div>
                        </div>
                        <div class="text-muted mt-1" style="font-size: 0.72rem;">
                            Tim Perbaikan Lapangan &bull; {{ $topTim->kontak }}
                        </div>
                        <div class="d-flex align-items-center gap-3 mt-2 text-muted" style="font-size: 0.74rem;">
                            <span><strong class="text-dark">{{ $topTim->total_pekerjaan }}</strong> Total Selesai</span>
                            <span>&bull;</span>
                            <span><strong class="text-dark">{{ $topTim->total_surat_tugas }}</strong> Surat Tugas</span>
                        </div>
                    </div>
                </div>
            @endif

            
            <div class="d-flex flex-column gap-2 mt-2">
                @php
                    $maxPekerjaan = max(1, $topTim->pekerjaan_bulan_ini ?? 1);
                @endphp
                @forelse($timList as $index => $tim)
                    @php
                        $rank = $index + 1;
                        $pctPerf = min(100, round((($tim->pekerjaan_bulan_ini ?? 0) / $maxPekerjaan) * 100));
                        $rankBadge = match($rank) {
                            1 => ['class' => 'rank-badge-gold', 'icon' => '#1'],
                            2 => ['class' => 'rank-badge-silver', 'icon' => '#2'],
                            3 => ['class' => 'rank-badge-bronze', 'icon' => '#3'],
                            default => ['class' => 'rank-badge-default', 'icon' => '#' . $rank]
                        };
                        $isMerah = $tim->kode === 'merah';
                    @endphp

                    <div class="p-2 rounded-3 border bg-white hover-shadow-sm transition">
                        <div class="d-flex align-items-center justify-content-between mb-1">
                            <div class="d-flex align-items-center gap-2 overflow-hidden">
                                <div class="rank-indicator {{ $rankBadge['class'] }}">
                                    {{ $rankBadge['icon'] }}
                                </div>
                                <div class="overflow-hidden">
                                    <div class="d-flex align-items-center gap-1">
                                        <i class="bi bi-shield-fill {{ $isMerah ? 'text-danger' : 'text-primary' }} small"></i>
                                        <span class="fw-bold text-dark small">{{ $tim->nama }}</span>
                                    </div>
                                    <div class="text-muted" style="font-size: 0.68rem;">{{ $tim->kontak }} &bull; {{ $tim->jumlah_personel }} Teknisi</div>
                                </div>
                            </div>
                            <div class="text-end">
                                <div class="fw-bold text-dark small" style="font-size: 0.74rem;">
                                    {{ $tim->pekerjaan_bulan_ini ?? 0 }} Selesai
                                </div>
                                <div class="text-muted" style="font-size: 0.65rem;">{{ $tim->total_pekerjaan ?? 0 }} total</div>
                            </div>
                        </div>

                        {{-- Progress Bar Mini --}}
                        <div class="progress rounded-pill mt-1" style="height: 4px; background-color: #f1f5f9;">
                            <div class="progress-bar rounded-pill {{ $rank == 1 ? 'bg-warning' : ($isMerah ? 'bg-danger' : 'bg-primary') }}" style="width: {{ $pctPerf }}%"></div>
                        </div>

                        {{-- Nama Personel --}}
                        @if($tim->personel->isNotEmpty())
                            <div class="text-muted mt-2 pt-1 border-top" style="font-size: 0.68rem; border-color: #f1f5f9 !important;">
                                <span class="fw-medium text-secondary">Personel:</span> {{ $tim->personel->pluck('nama')->implode(', ') }}
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="text-center py-4 text-muted small">Belum ada data tim perbaikan terdaftar.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>

{{-- Stok Suku Cadang yang Masih Tersedia  --}}
<div class="row g-4 mt-1 mb-4">
    <div class="col-12">
        <div class="card card-pju p-4">
            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                <div>
                    <h2 class="h5 fw-bold text-dark mb-0">
                        <i class="bi bi-boxes text-primary me-2"></i>Stok yang masih tersedia
                    </h2>
                    <span class="text-muted small" style="font-size: 0.76rem;">Monitoring ketersediaan suku cadang dan material operasional lampu PJU</span>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <a href="{{ $isKepala ? route('kepala.laporan.barang') : route('upt.barang.index') }}" class="btn btn-sm btn-outline-secondary">
                        Lihat Semua
                    </a>
                </div>
            </div>

            <div class="row g-3">
                @forelse($ringkasanBarang as $brg)
                    @php
                        $stokVal = (int) round((float) ($brg->stok_saat_ini ?? 0));
                        $stokMin = (int) round((float) ($brg->stok_minimum ?? 5));
                        $pctStok = $stokMin > 0 ? min(100, round(($stokVal / ($stokMin * 2)) * 100)) : 50;
                        $progressColor = $stokVal <= $stokMin ? 'bg-danger' : 'bg-primary';
                    @endphp
                    <div class="col-12 col-sm-6 col-md-4 col-xl">
                        <div class="p-3 rounded-3 border bg-light-subtle h-100 d-flex flex-column justify-content-between hover-shadow-sm transition">
                            <div>
                                <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                                    <span class="small fw-semibold text-dark text-truncate" style="max-width: 170px;" title="{{ $brg->nama_barang }}">{{ $brg->nama_barang }}</span>
                                    <span class="fw-bold small {{ $stokVal <= $stokMin ? 'text-danger' : 'text-dark' }} text-nowrap">
                                        {{ (int) $stokVal }} <span class="text-muted fw-normal" style="font-size: 0.72rem;">{{ $brg->satuan }}</span>
                                    </span>
                                </div>
                                <div class="progress rounded-pill mb-2" style="height: 6px; background-color: #f1f5f9;">
                                    <div class="progress-bar rounded-pill {{ $progressColor }}" style="width: {{ $pctStok }}%"></div>
                                </div>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mt-2 pt-2 border-top text-muted" style="font-size: 0.72rem;">
                                <span>Min: {{ (int) $stokMin }} {{ $brg->satuan }}</span>
                                @if($stokVal <= $stokMin)
                                    <span class="text-danger fw-semibold"><i class="bi bi-exclamation-circle me-1"></i> Segera Restok</span>
                                @else
                                    <span class="text-success"><i class="bi bi-check-circle me-1"></i> Tersedia</span>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-4 text-muted small">Data stok suku cadang kosong.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>

@push('styles')
    {{-- Leaflet.js CSS (Local) --}}
    <link rel="stylesheet" href="{{ asset('vendor/leaflet/leaflet.css') }}" />
    <link rel="stylesheet" href="{{ asset('vendor/leaflet-markercluster/MarkerCluster.css') }}" />
    <link rel="stylesheet" href="{{ asset('vendor/leaflet-markercluster/MarkerCluster.Default.css') }}" />
<style>
    /* ─── Leaflet Map Marker Pins ─── */
    .pju-marker-pin {
        width: 24px;
        height: 24px;
        border-radius: 50%;
        border: 2px solid #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #ffffff;
        font-size: 0.68rem;
        cursor: pointer;
        transition: all 0.18s ease;
        position: relative;
    }
    .pju-marker-pin.marker-normal {
        background: #1d58d8;
        box-shadow: 0 2px 6px rgba(29, 88, 216, 0.45);
    }
    .pju-marker-pin.marker-high {
        background: #dc2626;
        box-shadow: 0 0 10px rgba(220, 38, 38, 0.85);
        z-index: 500;
    }
    .pju-marker-pin.marker-medium {
        background: #f59e0b;
        box-shadow: 0 0 8px rgba(245, 158, 11, 0.8);
        z-index: 400;
    }
    .pju-marker-pin.marker-low {
        background: #10b981;
        box-shadow: 0 0 7px rgba(16, 185, 129, 0.7);
        z-index: 300;
    }
    .pju-dash-popup {
        font-family: var(--font-main, 'Inter', sans-serif);
        font-size: 0.8rem;
        min-width: 190px;
    }
    .leaflet-popup-content-wrapper {
        border-radius: 8px !important;
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.14) !important;
        padding: 8px 12px !important;
    }

    /* ─── Metric Stat Cards ─── */
    .stat-card-modern {
        background: #ffffff;
        border: 1px solid #edf2f7;
        border-radius: 18px;
        box-shadow: 0 2px 12px rgba(15, 30, 65, 0.035);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .stat-card-modern:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(37, 99, 235, 0.08);
    }
    .stat-card-title {
        font-size: 0.84rem;
        font-weight: 600;
        color: #64748b;
    }
    .stat-card-number {
        font-size: 1.85rem;
        font-weight: 800;
        color: #0f172a;
        letter-spacing: -0.03em;
        line-height: 1.1;
    }

    /* Trend Badges */
    .stat-trend-badge {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 3px 10px;
        border-radius: 99px;
        font-size: 0.74rem;
        font-weight: 600;
    }
    .trend-up {
        background: #ecfdf5;
        color: #059669;
        border: 1px solid #a7f3d0;
    }
    .trend-green {
        background: #f0fdf4;
        color: #16a34a;
        border: 1px solid #bbf7d0;
    }
    .trend-blue {
        background: #eff6ff;
        color: #2563eb;
        border: 1px solid #bfdbfe;
    }
    .trend-amber {
        background: #fffbeb;
        color: #d97706;
        border: 1px solid #fde68a;
    }
    .trend-red {
        background: #fef2f2;
        color: #dc2626;
        border: 1px solid #fecaca;
    }

    /* Badge Icons Soft */
    .badge-icon-soft {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
        flex-shrink: 0;
    }

    /* Top Performer Card (Requirement 10) */
    .top-performer-card {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.05);
    }
    .avatar-top-performer {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        background: #f59e0b;
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        box-shadow: none;
        flex-shrink: 0;
    }

    /* Rank Badges */
    .rank-indicator {
        font-size: 0.85rem;
        font-weight: 700;
        width: 26px;
        text-align: center;
        flex-shrink: 0;
    }
    .rank-badge-default {
        font-size: 0.72rem;
        color: #64748b;
        background: #f1f5f9;
        padding: 2px 6px;
        border-radius: 6px;
    }
    .rank-badge-gold {
        font-size: 0.85rem;
        font-weight: 800;
        color: #d97706;
    }
    .rank-badge-silver {
        font-size: 0.85rem;
        font-weight: 800;
        color: #64748b;
    }
    .rank-badge-bronze {
        font-size: 0.85rem;
        font-weight: 800;
        color: #b45309;
    }

    /* ─── Table Modern Styling ─── */
    .table-badge-icon {
        width: 40px;
        height: 40px;
        border-radius: 12px;
        background: #eff6ff;
        color: #2563eb;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
        flex-shrink: 0;
    }
    .modern-table thead th {
        background: #f8fafc;
        color: #64748b;
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        border-bottom: 1px solid #edf2f7;
        padding: 12px 14px;
    }
    .modern-table tbody td {
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
        padding: 12px 14px;
    }
    .modern-table tbody tr:last-child td {
        border-bottom: none;
    }
    .modern-table tbody tr:hover td {
        background: #f8fafc;
    }

    .avatar-pelapor {
        width: 34px;
        height: 34px;
        border-radius: 10px;
        background: #1d58d8;
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.8rem;
        font-weight: 600;
        flex-shrink: 0;
    }

    /* Priority Badges */
    .badge-priority-high {
        background: #fef2f2;
        color: #dc2626;
        border: 1px solid #fecaca;
        font-weight: 700;
        font-size: 0.72rem;
        padding: 3px 8px;
        border-radius: 99px;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }
    .badge-priority-high::before {
        content: '';
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background-color: #dc2626;
    }
    .badge-priority-medium {
        background: #fffbeb;
        color: #d97706;
        border: 1px solid #fde68a;
        font-weight: 600;
        font-size: 0.72rem;
        padding: 3px 8px;
        border-radius: 99px;
    }
    .badge-priority-low {
        background: #f0fdf4;
        color: #16a34a;
        border: 1px solid #bbf7d0;
        font-weight: 600;
        font-size: 0.72rem;
        padding: 3px 8px;
        border-radius: 99px;
    }

    /* Status Clean Indicator (Tanpa Badge) */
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
    .status-pill-red   { color: #dc2626; }
    .status-pill-gray  { color: #64748b; }

    .btn-hover-action:hover {
        background: #eff6ff !important;
        border-color: #bfdbfe !important;
        color: #1d4ed8 !important;
    }

    /* ApexCharts Custom Tooltip */
    .apexcharts-tooltip.grocify-tooltip {
        background: rgba(255, 255, 255, 0.96) !important;
        backdrop-filter: blur(8px) !important;
        border-radius: 14px !important;
        box-shadow: 0 10px 25px rgba(15, 30, 65, 0.12) !important;
        border: 1px solid rgba(226, 232, 240, 0.8) !important;
        padding: 12px 14px !important;
        color: #0f172a !important;
    }
</style>
@endpush

@push('scripts')
{{-- Leaflet.js Scripts (Local) --}}
<script src="{{ asset('vendor/leaflet/leaflet.js') }}"></script>
<script src="{{ asset('vendor/leaflet-markercluster/leaflet.markercluster.js') }}"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // ══════════════════════════════════════════════════════
    // 0. PEMETAAN SPASIAL PJU & PENGADUAN (GIS MAP)
    // ══════════════════════════════════════════════════════
    const mapContainer = document.getElementById('dashboardGisMap');
    if (mapContainer && typeof L !== 'undefined') {
        const dashMap = L.map('dashboardGisMap', {
            zoomControl: true,
            scrollWheelZoom: false,
            attributionControl: false
        }).setView([-6.7320, 108.5523], 13);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap'
        }).addTo(dashMap);

        const markerCluster = L.markerClusterGroup({
            chunkedLoading: true,
            maxClusterRadius: 45,
            spiderfyOnMaxZoom: true,
            showCoverageOnHover: false,
            zoomToBoundsOnClick: true
        });

        dashMap.addLayer(markerCluster);

        let allPointsData = [];
        let currentFilter = 'all';

        function getPinIcon(priority) {
            let cls = 'marker-normal';
            let iconHtml = '<i class="bi bi-lightbulb-fill"></i>';
            if (priority === 'high') {
                cls = 'marker-high';
                iconHtml = '<i class="bi bi-exclamation-triangle-fill"></i>';
            } else if (priority === 'medium') {
                cls = 'marker-medium';
                iconHtml = '<i class="bi bi-exclamation-circle-fill"></i>';
            } else if (priority === 'low') {
                cls = 'marker-low';
                iconHtml = '<i class="bi bi-info-circle-fill"></i>';
            }
            return L.divIcon({
                className: 'custom-pju-icon',
                html: `<div class="pju-marker-pin ${cls}">${iconHtml}</div>`,
                iconSize: [24, 24],
                iconAnchor: [12, 12],
                popupAnchor: [0, -12]
            });
        }

        function renderMarkers() {
            markerCluster.clearLayers();
            const markers = [];

            let filtered = allPointsData;
            if (currentFilter === 'complaint') {
                filtered = allPointsData.filter(pt => pt.p === 'high' || pt.p === 'medium' || pt.p === 'low');
            } else if (currentFilter === 'high') {
                filtered = allPointsData.filter(pt => pt.p === 'high');
            }

            filtered.forEach(pt => {
                if (!pt.lat || !pt.lng) return;
                const marker = L.marker([pt.lat, pt.lng], {
                    icon: getPinIcon(pt.p)
                });

                let statusBadge = '<span class="d-inline-flex align-items-center gap-1 small fw-semibold text-primary"><span style="width:6px;height:6px;border-radius:50%;background:#1d58d8;display:inline-block;"></span> Normal</span>';
                if (pt.p === 'high') {
                    statusBadge = '<span class="d-inline-flex align-items-center gap-1 small fw-semibold text-danger"><span style="width:6px;height:6px;border-radius:50%;background:#dc2626;display:inline-block;"></span> Kritis</span>';
                } else if (pt.p === 'medium') {
                    statusBadge = '<span class="d-inline-flex align-items-center gap-1 small fw-semibold text-warning-emphasis"><span style="width:6px;height:6px;border-radius:50%;background:#f59e0b;display:inline-block;"></span> Sedang</span>';
                } else if (pt.p === 'low') {
                    statusBadge = '<span class="d-inline-flex align-items-center gap-1 small fw-semibold text-success"><span style="width:6px;height:6px;border-radius:50%;background:#10b981;display:inline-block;"></span> Rendah</span>';
                }

                const popupContent = `
                    <div class="pju-dash-popup">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            ${statusBadge}
                            <small class="text-muted">ID #${pt.id}</small>
                        </div>
                        <div class="fw-bold text-dark mb-1">${escapeHtml(pt.j || 'Ruas Jalan PJU')}</div>
                        <div class="text-muted small mb-2"><i class="bi bi-geo-alt"></i> Kel. ${escapeHtml(pt.kl || '-')}, Kec. ${escapeHtml(pt.k || '-')}</div>
                        <a href="{{ route($rp . 'pemetaan.index') }}?highlight=${pt.id}" class="btn btn-xs btn-outline-primary w-100 py-1 fw-semibold text-center text-decoration-none">
                            Buka di Peta GIS &rarr;
                        </a>
                    </div>
                `;
                marker.bindPopup(popupContent);
                markers.push(marker);
            });

            markerCluster.addLayers(markers);
        }

        function escapeHtml(str) {
            if (!str) return '';
            return String(str).replace(/[&<>"']/g, m => ({
                '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;'
            }[m]));
        }

        // Load data from Pemetaan AJAX endpoint
        const loader = document.getElementById('dashMapLoader');
        fetch('{{ route($rp . 'pemetaan.data') }}?kategori_tiang=pju')
            .then(res => res.json())
            .then(res => {
                if (loader) loader.style.display = 'none';
                if (res && res.data) {
                    allPointsData = res.data;
                    renderMarkers();
                }
            })
            .catch(err => {
                console.error('Error loading dashboard GIS points:', err);
                if (loader) loader.innerHTML = '<span class="text-danger small">Gagal memuat data peta spasial.</span>';
            });

        // Filter Buttons
        const filterBtns = document.querySelectorAll('.dash-filter-btn');
        filterBtns.forEach(btn => {
            btn.addEventListener('click', function () {
                filterBtns.forEach(b => {
                    b.classList.remove('btn-primary', 'fw-semibold');
                    b.classList.add('btn-light', 'text-muted');
                });
                this.classList.remove('btn-light', 'text-muted');
                this.classList.add('btn-primary', 'fw-semibold');
                currentFilter = this.getAttribute('data-filter');
                renderMarkers();
            });
        });
    }

    // ══════════════════════════════════════════════════════
    // 3. BAR CHART: Perkecamatan (Total, High, Medium, Low)
    // ══════════════════════════════════════════════════════
    const barKelData = @json($chartPerKecamatan ?? []);
    const barKelHighData = @json($chartKecamatanHigh ?? []);
    const barKelMedData = @json($chartKecamatanMedium ?? []);
    const barKelLowData = @json($chartKecamatanLow ?? []);

    const barKelLabels = Object.keys(barKelData);
    const barKelTotalValues = Object.values(barKelData);
    const barKelHighValues = barKelLabels.map(k => barKelHighData[k] || 0);
    const barKelMedValues  = barKelLabels.map(k => barKelMedData[k] || 0);
    const barKelLowValues  = barKelLabels.map(k => barKelLowData[k] || 0);

    const optionsBar = {
        series: [
            {
                name: 'Total Pengaduan',
                data: barKelTotalValues
            },
            {
                name: 'Tinggi (High)',
                data: barKelHighValues
            },
            {
                name: 'Sedang (Medium)',
                data: barKelMedValues
            },
            {
                name: 'Rendah (Low)',
                data: barKelLowValues
            }
        ],
        chart: {
            type: 'bar',
            height: 310,
            fontFamily: "'Inter', sans-serif",
            toolbar: { show: false }
        },
        colors: ['#0284c7', '#dc2626', '#d97706', '#16a34a'],
        plotOptions: {
            bar: {
                borderRadius: 4,
                horizontal: false,
                columnWidth: '65%',
                dataLabels: {
                    position: 'top',
                }
            }
        },
        dataLabels: {
            enabled: false
        },
        stroke: {
            show: true,
            width: 2,
            colors: ['transparent']
        },
        xaxis: {
            categories: barKelLabels,
            labels: {
                style: { colors: '#475569', fontSize: '11px', fontWeight: 600 }
            },
            axisBorder: { show: false },
            axisTicks: { show: false }
        },
        yaxis: {
            labels: {
                style: { colors: '#94a3b8', fontSize: '12px', fontWeight: 500 },
                formatter: function(val) { return Math.round(val); }
            }
        },
        legend: {
            position: 'top',
            horizontalAlign: 'right',
            fontSize: '11px',
            fontWeight: 600,
            labels: { colors: '#475569' },
            itemMargin: { horizontal: 6, vertical: 0 }
        },
        grid: {
            borderColor: '#f1f5f9',
            strokeDashArray: 4,
        },
        tooltip: {
            shared: true,
            intersect: false,
            custom: function({ series, seriesIndex, dataPointIndex, w }) {
                const kec = barKelLabels[dataPointIndex] || (w.config.xaxis.categories && w.config.xaxis.categories[dataPointIndex]) || 'Wilayah';
                const total = (series[0] && series[0][dataPointIndex] !== undefined) ? series[0][dataPointIndex] : 0;
                const high  = (series[1] && series[1][dataPointIndex] !== undefined) ? series[1][dataPointIndex] : 0;
                const med   = (series[2] && series[2][dataPointIndex] !== undefined) ? series[2][dataPointIndex] : 0;
                const low   = (series[3] && series[3][dataPointIndex] !== undefined) ? series[3][dataPointIndex] : 0;
                return `
                    <div class="grocify-tooltip p-2" style="font-size: 0.78rem; min-width: 170px;">
                        <div class="fw-bold small mb-2 text-dark border-bottom pb-1"><i class="bi bi-geo-alt-fill text-primary me-1"></i> Kec. ${kec}</div>
                        <div class="d-flex justify-content-between gap-3 mb-1">
                            <span class="text-muted"><i class="bi bi-square-fill text-primary me-1" style="font-size: 0.6rem;"></i> Total Pengaduan:</span>
                            <span class="fw-bold text-primary">${total}</span>
                        </div>
                        <div class="d-flex justify-content-between gap-3 mb-1">
                            <span class="text-danger fw-semibold"><i class="bi bi-square-fill text-danger me-1" style="font-size: 0.6rem;"></i> Tinggi (High):</span>
                            <span class="fw-bold text-danger">${high}</span>
                        </div>
                        <div class="d-flex justify-content-between gap-3 mb-1">
                            <span class="text-warning-emphasis fw-semibold"><i class="bi bi-square-fill text-warning me-1" style="font-size: 0.6rem;"></i> Sedang (Medium):</span>
                            <span class="fw-bold text-warning-emphasis">${med}</span>
                        </div>
                        <div class="d-flex justify-content-between gap-3">
                            <span class="text-success fw-semibold"><i class="bi bi-square-fill text-success me-1" style="font-size: 0.6rem;"></i> Rendah (Low):</span>
                            <span class="fw-bold text-success">${low}</span>
                        </div>
                    </div>
                `;
            }
        }
    };

    const chartBar = new ApexCharts(document.querySelector("#chartBarKelurahan"), optionsBar);
    chartBar.render();

    // ══════════════════════════════════════════════════════
    // 4. PIE CHART (Persentase Kecamatan)
    // ══════════════════════════════════════════════════════
    const pieStatusData = @json($chartKecamatanPie ?? []);
    const pieStatusLabels = Object.keys(pieStatusData);
    const pieStatusValues = Object.values(pieStatusData).map(value => Number(value));

    const optionsPie = {
        series: pieStatusValues,
        labels: pieStatusLabels,
        chart: {
            type: 'pie',
            height: 270,
            fontFamily: "'Inter', sans-serif"
        },
        colors: ['#2563eb', '#16a34a', '#f59e0b', '#ef4444', '#0ea5e9'],
        dataLabels: {
            enabled: true,
            formatter: function (val) {
                return Math.round(val) + "%";
            },
            style: {
                fontSize: '12px',
                fontWeight: 'bold',
                colors: ['#fff']
            },
            dropShadow: {
                enabled: true,
                top: 1,
                left: 1,
                blur: 1,
                color: '#000',
                opacity: 0.45
            }
        },
        legend: {
            position: 'bottom',
            fontSize: '11px',
            fontWeight: 500,
            labels: { colors: '#64748b' },
            itemMargin: { horizontal: 5, vertical: 2 }
        },
        stroke: {
            width: 2,
            colors: ['#ffffff']
        },
        tooltip: {
            y: {
                formatter: function (val) {
                    return val + "% dari total pengaduan";
                }
            }
        }
    };

    const chartPie = new ApexCharts(document.querySelector("#chartPieStatus"), optionsPie);
    chartPie.render();

    // Period selector interactivity
    document.querySelectorAll('.period-opt').forEach(item => {
        item.addEventListener('click', function(e) {
            e.preventDefault();
            document.querySelectorAll('.period-opt').forEach(el => el.classList.remove('active'));
            this.classList.add('active');
            const p = this.getAttribute('data-period');
            document.getElementById('labelPeriod').textContent = p;
        });
    });

    // Dashboard Pengaduan Instant & Debounced Search
    const inputSearchDash = document.getElementById('inputSearchDashboard');
    const formFilterDash = document.getElementById('formFilterDashboard');
    let dashSearchTimeout = null;

    if (inputSearchDash && formFilterDash) {
        inputSearchDash.addEventListener('input', function () {
            clearTimeout(dashSearchTimeout);
            const term = this.value.trim().toLowerCase();

            // Client-side quick filter on visible rows
            const rows = document.querySelectorAll('.modern-table tbody tr');
            rows.forEach(row => {
                if (row.querySelector('td[colspan]')) return;
                const text = row.innerText.toLowerCase();
                row.style.display = (!term || text.includes(term)) ? '' : 'none';
            });

            // Debounced submit for complete database search
            dashSearchTimeout = setTimeout(() => {
                formFilterDash.submit();
            }, 500);
        });

        if (inputSearchDash.value) {
            const len = inputSearchDash.value.length;
            inputSearchDash.setSelectionRange(len, len);
        }
    }
});
</script>
@endpush

@include('upt.pengaduan.partials.modal_panduan_severity')

@endsection

