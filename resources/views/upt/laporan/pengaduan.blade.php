@extends('layouts.admin')

@section('title', 'Laporan Pengaduan PJU')

@section('content')
@php $rp = (Auth::check() && Auth::user()->isKepalaUpt()) ? 'kepala.' : 'upt.'; @endphp
<div class="page-header-wrap mb-4">
    <div>
        <h1 class="page-title">Laporan Rekapitulasi Pengaduan PJU</h1>
        <p class="page-desc">Rekapitulasi data laporan pengaduan masyarakat secara berkala </p>
    </div>
    <div class="d-flex align-items-center gap-2 flex-wrap">
        <a href="{{ route($rp . 'data.laporan.pengaduan.export', request()->all()) }}" class="btn btn-outline-success">
            <i class="bi bi-file-earmark-excel me-1"></i> Export Excel
        </a>
        <div class="btn-group">
            <button type="button" class="btn btn-dishub-primary dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="bi bi-printer me-1"></i> Cetak PDF
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                <li>
                    <a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['print' => 1, 'format_dokumen' => 'manual']) }}" target="_blank">
                        <i class="bi bi-pencil-square text-primary me-2"></i> Format Manual
                    </a>
                </li>
                <li>
                    <a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['print' => 1, 'format_dokumen' => 'srikandi']) }}" target="_blank">
                        <i class="bi bi-qr-code text-success me-2"></i> Format SRIKANDI
                    </a>
                </li>
            </ul>
        </div>
    </div>
</div>

<div class="row g-3 mb-4 d-print-none">
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100">
            <div class="d-flex align-items-center justify-content-between mb-1">
                <span class="text-muted small fw-semibold">Total Pengaduan</span>
                <span class="badge bg-primary-subtle text-primary rounded-pill px-2 py-1"><i class="bi bi-inbox-fill"></i></span>
            </div>
            <h3 class="fw-bold mb-0 text-dark">{{ number_format($statistik['total'] ?? 0, 0, ',', '.') }}</h3>
            <small class="text-muted" style="font-size: 12px;">Sesuai filter periode</small>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100">
            <div class="d-flex align-items-center justify-content-between mb-1">
                <span class="text-muted small fw-semibold">Selesai Ditangani</span>
                <span class="badge bg-success-subtle text-success rounded-pill px-2 py-1"><i class="bi bi-check-circle-fill"></i></span>
            </div>
            <h3 class="fw-bold mb-0 text-success">{{ number_format($statistik['selesai'] ?? 0, 0, ',', '.') }}</h3>
            <small class="text-muted" style="font-size: 12px;">Perbaikan tuntas</small>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100">
            <div class="d-flex align-items-center justify-content-between mb-1">
                <span class="text-muted small fw-semibold">Dalam Proses</span>
                <span class="badge bg-warning-subtle text-warning-emphasis rounded-pill px-2 py-1"><i class="bi bi-tools"></i></span>
            </div>
            <h3 class="fw-bold mb-0 text-warning-emphasis">{{ number_format($statistik['proses'] ?? 0, 0, ',', '.') }}</h3>
            <small class="text-muted" style="font-size: 12px;">Verifikasi / Teknisi</small>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100">
            <div class="d-flex align-items-center justify-content-between mb-1">
                <span class="text-muted small fw-semibold">Prioritas Tinggi</span>
                <span class="badge bg-danger-subtle text-danger rounded-pill px-2 py-1"><i class="bi bi-exclamation-triangle-fill"></i></span>
            </div>
            <h3 class="fw-bold mb-0 text-danger">{{ number_format($statistik['prioritas_high'] ?? 0, 0, ',', '.') }}</h3>
            <small class="text-muted" style="font-size: 12px;">Darurat / Kritis</small>
        </div>
    </div>
</div>

<div class="card card-pju mb-0 d-print-none" style="border-bottom-left-radius: 0; border-bottom-right-radius: 0; border-bottom: none; box-shadow: none; border: 1px solid rgba(0,0,0,0.1);">
    <div class="px-3 pt-2 pb-0">
        <ul class="nav nav-tabs border-0 gap-1 flex-nowrap overflow-x-auto text-nowrap" role="tablist">
            <li class="nav-item">
                <a href="{{ route($rp . 'laporan.pengaduan', array_merge(request()->except(['mode', 'page']), ['mode' => 'harian'])) }}"
                   class="nav-link fw-semibold px-3 {{ $mode === 'harian' ? 'active bg-white text-primary border-bottom-0 shadow-none' : 'text-muted bg-light border-bottom-0' }}"
                   style="border-radius: 6px 6px 0 0; font-size: 13px; border: 1px solid {{ $mode === 'harian' ? 'rgba(0,0,0,0.12)' : 'rgba(0,0,0,0.08)' }}; {{ $mode === 'harian' ? 'border-bottom: 1px solid #ffffff !important; margin-bottom: -1px; z-index: 2;' : '' }} padding: 6px 16px;">
                    <i class="bi bi-calendar-day me-1"></i> Harian
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route($rp . 'laporan.pengaduan', array_merge(request()->except(['mode', 'page']), ['mode' => 'bulanan'])) }}"
                   class="nav-link fw-semibold px-3 {{ $mode === 'bulanan' ? 'active bg-white text-primary border-bottom-0 shadow-none' : 'text-muted bg-light border-bottom-0' }}"
                   style="border-radius: 6px 6px 0 0; font-size: 13px; border: 1px solid {{ $mode === 'bulanan' ? 'rgba(0,0,0,0.12)' : 'rgba(0,0,0,0.08)' }}; {{ $mode === 'bulanan' ? 'border-bottom: 1px solid #ffffff !important; margin-bottom: -1px; z-index: 2;' : '' }} padding: 6px 16px;">
                    <i class="bi bi-calendar-month me-1"></i> Bulanan
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route($rp . 'laporan.pengaduan', array_merge(request()->except(['mode', 'page']), ['mode' => 'triwulan'])) }}"
                   class="nav-link fw-semibold px-3 {{ $mode === 'triwulan' ? 'active bg-white text-primary border-bottom-0 shadow-none' : 'text-muted bg-light border-bottom-0' }}"
                   style="border-radius: 6px 6px 0 0; font-size: 13px; border: 1px solid {{ $mode === 'triwulan' ? 'rgba(0,0,0,0.12)' : 'rgba(0,0,0,0.08)' }}; {{ $mode === 'triwulan' ? 'border-bottom: 1px solid #ffffff !important; margin-bottom: -1px; z-index: 2;' : '' }} padding: 6px 16px;">
                    <i class="bi bi-calendar-range me-1"></i> Triwulan
                </a>
            </li>
        </ul>
    </div>
</div>

<div class="card card-pju mb-4 d-print-none" style="border-top-left-radius: 0; border-top-right-radius: 0; border-top: none;">
    <div class="p-3">
        <form action="{{ route($rp . 'laporan.pengaduan') }}" method="GET" id="filterForm">
            <input type="hidden" name="mode" value="{{ $mode }}">

            <div class="row g-2 align-items-end">
                @if($mode === 'harian')
                    <div class="col-12 col-sm-6 col-md-3">
                        <label for="uptLapPngTanggalKegiatan" class="form-label small fw-bold text-muted mb-1">Tanggal Kegiatan</label>
                        <input id="uptLapPngTanggalKegiatan" type="date" name="tanggal" class="form-control form-control-sm" value="{{ request('tanggal', date('Y-m-d')) }}" onchange="this.form.submit()">
                    </div>
                @elseif($mode === 'triwulan')
                    <div class="col-6 col-sm-6 col-md-2">
                        <label for="uptLapPngTriwulan" class="form-label small fw-bold text-muted mb-1">Triwulan</label>
                        @php $curQ = 'Q' . ceil(date('n') / 3); @endphp
                        <select id="uptLapPngTriwulan" name="triwulan" class="form-select form-select-sm" onchange="this.form.submit()">
                            <option value="Q1" {{ request('triwulan', $curQ) == 'Q1' ? 'selected' : '' }}>Triwulan I (Jan - Mar)</option>
                            <option value="Q2" {{ request('triwulan', $curQ) == 'Q2' ? 'selected' : '' }}>Triwulan II (Apr - Jun)</option>
                            <option value="Q3" {{ request('triwulan', $curQ) == 'Q3' ? 'selected' : '' }}>Triwulan III (Jul - Sep)</option>
                            <option value="Q4" {{ request('triwulan', $curQ) == 'Q4' ? 'selected' : '' }}>Triwulan IV (Okt - Des)</option>
                        </select>
                    </div>
                    <div class="col-6 col-sm-6 col-md-2">
                        <label for="uptLapPngTahun" class="form-label small fw-bold text-muted mb-1">Tahun</label>
                        <select id="uptLapPngTahun" name="tahun_triwulan" class="form-select form-select-sm" onchange="this.form.submit()">
                            @foreach($availableYears as $yr)
                                <option value="{{ $yr }}" {{ request('tahun_triwulan', request('tahun', date('Y'))) == $yr ? 'selected' : '' }}>{{ $yr }}</option>
                            @endforeach
                        </select>
                    </div>
                @else
                    
                    <div class="col-6 col-sm-6 col-md-2">
                        <label for="uptLapPngBulan" class="form-label small fw-bold text-muted mb-1">Bulan</label>
                        <select id="uptLapPngBulan" name="bulan" class="form-select form-select-sm" onchange="this.form.submit()">
                            @foreach($monthNames as $val => $mLabel)
                                <option value="{{ $val }}" {{ request('bulan', date('m')) == $val ? 'selected' : '' }}>{{ $mLabel }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-6 col-sm-6 col-md-2">
                        <label for="uptLapPngTahun2" class="form-label small fw-bold text-muted mb-1">Tahun</label>
                        <select id="uptLapPngTahun2" name="tahun" class="form-select form-select-sm" onchange="this.form.submit()">
                            @foreach($availableYears as $yr)
                                <option value="{{ $yr }}" {{ request('tahun', date('Y')) == $yr ? 'selected' : '' }}>{{ $yr }}</option>
                            @endforeach
                        </select>
                    </div>
                @endif

                <div class="col-6 col-sm-6 col-md-2">
                    <label for="uptLapPngPrioritas" class="form-label small fw-bold text-muted mb-1">Prioritas</label>
                    <select id="uptLapPngPrioritas" name="prioritas" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">Semua Prioritas</option>
                        <option value="high" {{ request('prioritas') == 'high' ? 'selected' : '' }}>Tinggi</option>
                        <option value="medium" {{ request('prioritas') == 'medium' ? 'selected' : '' }}>Sedang</option>
                        <option value="low" {{ request('prioritas') == 'low' ? 'selected' : '' }}>Rendah</option>
                    </select>
                </div>

                <div class="col-6 col-sm-6 col-md-2">
                    <label for="uptLapPngKecamatan" class="form-label small fw-bold text-muted mb-1">Kecamatan</label>
                    <select id="uptLapPngKecamatan" name="kecamatan" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">Semua Kecamatan</option>
                        @foreach($kecamatans as $k)
                            <option value="{{ $k }}" {{ request('kecamatan') == $k ? 'selected' : '' }}>{{ $k }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-sm-8 col-md-3">
                    <label for="inputSearchLapPengaduan" class="form-label small fw-bold text-muted mb-1">Pencarian</label>
                    <div class="input-group input-group-sm">
                        <input type="text" name="search" id="inputSearchLapPengaduan" class="form-control" placeholder="Cari tiket, lokasi, pelapor..." value="{{ request('search') }}" autocomplete="off">
                        @if(request('search'))
                            <a href="{{ route($rp . 'laporan.pengaduan', array_merge(request()->except(['search', 'page']), ['mode' => $mode])) }}" class="btn btn-outline-secondary" title="Hapus pencarian">
                                <i class="bi bi-x-lg"></i>
                            </a>
                        @endif
                        <button type="submit" class="btn btn-dishub-primary px-3">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                </div>

                <div class="col-12 col-sm-4 col-md-1">
                    <a href="{{ route($rp . 'laporan.pengaduan', ['mode' => $mode]) }}" class="btn btn-sm btn-outline-secondary w-100" title="Reset Filter">
                        <i class="bi bi-arrow-counterclockwise me-1 d-md-none"></i>Reset
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="card card-pju">
    <div class="card-pju-header py-3 px-3 px-md-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div class="d-flex align-items-center gap-2">
            <h6 class="card-pju-title mb-0"><i class="bi bi-megaphone me-1 text-primary"></i> Rekapitulasi Pengaduan Selesai ({{ $periodeText }})</h6>
            <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 small">
                Total Selesai: {{ number_format($pengaduans->total(), 0, ',', '.') }}
            </span>
        </div>
        <span class="text-muted small">
            Menampilkan {{ $pengaduans->firstItem() ?? 0 }} - {{ $pengaduans->lastItem() ?? 0 }}
        </span>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0" style="font-size: 14px; min-width: 900px;">
            <thead class="table-light">
                <tr>
                    <th class="ps-4 text-center" style="width: 5%;">No</th>
                    <th style="width: 13%;">Tanggal </th>
                    <th style="width: 17%;">Pelapor</th>
                    <th style="width: 22%;">Lokasi</th>
                    <th style="width: 23%;">Uraian Pengaduan</th>
                    <th class="text-center" style="width: 10%;">Prioritas</th>
                    <th class="text-center" style="width: 10%;">Status</th>
                    <th class="text-end pe-4" style="width: 8%;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pengaduans as $index => $p)
                    <tr>
                        <td class="ps-4 text-center text-muted fw-semibold">
                            {{ $pengaduans->firstItem() + $index }}
                        </td>
                        <td>
                            <div class="fw-medium text-dark">{{ \Carbon\Carbon::parse($p->tanggal_kejadian)->translatedFormat('d M Y') }}</div>
                            <small class="text-muted">{{ $p->created_at ? $p->created_at->format('H:i') . ' WIB' : '-' }}</small>
                        </td>
                        <td>
                            <div class="fw-bold text-dark">{{ $p->nama_pelapor }}</div>
                            @if(!empty($p->nomor_telepon))
                                <div class="text-muted small"><i class="bi bi-telephone me-1"></i>{{ $p->nomor_telepon }}</div>
                            @endif
                        </td>
                        <td>
                            <div class="fw-semibold text-dark">{{ $p->lokasi ?? '-' }}</div>
                            <div class="d-flex align-items-center gap-1 text-muted mt-1 small">
                                <i class="bi bi-geo-alt-fill text-danger"></i>
                                <span>{{ $p->kecamatan }}{{ $p->kelurahan ? ', ' . $p->kelurahan : '' }}</span>
                            </div>
                            @if($p->titikPju)
                                <div class="mt-1">
                                    @if($rp === 'upt.')
                                        <a href="{{ route('upt.titik-pju.show', $p->titikPju->id) }}" class="text-primary text-decoration-none d-inline-flex align-items-center gap-1" style="font-size: 0.73rem;" title="Klik untuk melihat spesifikasi Titik PJU">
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
                            <div class="fw-semibold text-dark">{{ $p->judul }}</div>
                            @if(!empty($p->uraian_gangguan))
                                <div class="text-muted mt-1 small">
                                    {{ $p->uraian_gangguan }}
                                </div>
                            @endif
                        </td>
                        <td class="text-center">
                            @php
                                $prio = strtolower($p->prioritas ?? 'medium');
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
                        <td class="text-center">
                            @php
                                $st = strtolower($p->status);
                                $stMeta = match($st) {
                                    'baru' => ['label' => 'Baru', 'class' => 'status-pill-amber'],
                                    'selesai' => ['label' => 'Selesai', 'class' => 'status-pill-green'],
                                    'ditolak' => ['label' => 'Ditolak', 'class' => 'status-pill-red'],
                                    default => ['label' => ucfirst($st), 'class' => 'status-pill-sky']
                                };
                            @endphp
                            <span class="status-pill {{ $stMeta['class'] }}" style="font-size: 0.75rem;">
                                <span class="status-dot"></span>
                                {{ $stMeta['label'] }}
                            </span>
                        </td>
                        <td class="text-end pe-4">
                            <a href="{{ route($rp . 'pengaduan.show', $p->id) }}" class="btn btn-sm btn-outline-primary" title="Lihat Detail Pengaduan #{{ $p->id }}">
                                <i class="bi bi-eye"></i>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-5">
                            <div class="empty-state py-4 text-muted">
                                <i class="bi bi-inbox fs-1 d-block text-secondary mb-2"></i>
                                <h6 class="fw-bold text-dark">Tidak Ada Data Pengaduan</h6>
                                <p class="text-muted mb-0 small">Tidak ditemukan data pengaduan yang sesuai dengan kriteria filter pada periode ini.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    
    @if($pengaduans->hasPages())
        <div class="card-pju-footer px-3 px-md-4 py-3 border-top bg-white rounded-bottom-4 overflow-x-auto">
            {{ $pengaduans->onEachSide(1)->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection

@push('styles')
<style>
    /* Table Styles */
    .modern-table thead th {
        background: #f8fafc;
        color: #64748b;
        font-size: 12px;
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

    /* Status Clean Indicator (Tanpa Badge) */
    .status-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 0;
        font-size: 12.5px;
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

    /* Priority Badges */
    .badge-priority-high {
        background-color: #fee2e2;
        color: #b91c1c;
        border: 1px solid #fecaca;
        padding: 4px 10px;
        border-radius: 99px;
        font-size: 12px;
        font-weight: 600;
    }
    .badge-priority-medium {
        background-color: #fef3c7;
        color: #b45309;
        border: 1px solid #fde68a;
        padding: 4px 10px;
        border-radius: 99px;
        font-size: 12px;
        font-weight: 600;
    }
    .badge-priority-low {
        background-color: #dcfce7;
        color: #15803d;
        border: 1px solid #bbf7d0;
        padding: 4px 10px;
        border-radius: 99px;
        font-size: 12px;
        font-weight: 600;
    }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('inputSearchLapPengaduan');
    const filterForm = document.getElementById('filterForm');
    const tableBody = document.querySelector('.card-pju table tbody');
    if (!searchInput || !filterForm) return;

    // Focus preservation
    if (searchInput.value) {
        searchInput.focus();
        const len = searchInput.value.length;
        searchInput.setSelectionRange(len, len);
    }

    let debounceTimer = null;
    searchInput.addEventListener('input', function () {
        const query = this.value.trim().toLowerCase();

        // 1. Instant local client filter on rendered table rows
        if (tableBody) {
            const rows = tableBody.querySelectorAll('tr');
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(query) ? '' : 'none';
            });
        }

        // 2. Debounced server-side submit after 500ms
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(() => {
            filterForm.submit();
        }, 500);
    });
});
</script>
@endpush

