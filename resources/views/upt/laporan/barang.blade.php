@extends('layouts.admin')

@section('title', 'Laporan Rekapitulasi Stok Barang PJU')

@section('content')
@php $rp = (Auth::check() && Auth::user()->isKepalaUpt()) ? 'kepala.' : 'upt.'; @endphp
<div class="page-header-wrap mb-4">
    <div>
        <h1 class="page-title">Laporan Rekapitulasi Stok & Mutasi Barang PJU</h1>
        <p class="page-desc">Rekapitulasi pergerakan logistik, stok awal, mutasi masuk, pemakaian, dan sisa stok barang UPT PJU.</p>
    </div>
    <div class="d-flex align-items-center gap-2 flex-wrap">
        <a href="{{ route($rp . 'data.laporan.barang.export', request()->all()) }}" class="btn btn-outline-success">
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
                <span class="text-muted small fw-semibold">Total Jenis Barang</span>
                <span class="badge bg-primary-subtle text-primary rounded-pill px-2 py-1"><i class="bi bi-box-seam-fill"></i></span>
            </div>
            <h3 class="fw-bold mb-0 text-dark">{{ number_format($statistik['total_barang'] ?? 0, 0, ',', '.') }}</h3>
            <small class="text-muted" style="font-size: 12px;">Total item terdaftar</small>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100">
            <div class="d-flex align-items-center justify-content-between mb-1">
                <span class="text-muted small fw-semibold">Mutasi Masuk</span>
                <span class="badge bg-success-subtle text-success rounded-pill px-2 py-1"><i class="bi bi-arrow-down-left-circle-fill"></i></span>
            </div>
            <h3 class="fw-bold mb-0 text-success">{{ number_format($statistik['total_masuk'] ?? 0, 0, ',', '.') }}</h3>
            <small class="text-muted" style="font-size: 12px;">Total barang masuk periode ini</small>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100">
            <div class="d-flex align-items-center justify-content-between mb-1">
                <span class="text-muted small fw-semibold">Mutasi Keluar / Pakai</span>
                <span class="badge bg-warning-subtle text-warning-emphasis rounded-pill px-2 py-1"><i class="bi bi-arrow-up-right-circle-fill"></i></span>
            </div>
            <h3 class="fw-bold mb-0 text-warning-emphasis">{{ number_format($statistik['total_keluar'] ?? 0, 0, ',', '.') }}</h3>
            <small class="text-muted" style="font-size: 12px;">Dipakai perbaikan periode ini</small>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100">
            <div class="d-flex align-items-center justify-content-between mb-1">
                <span class="text-muted small fw-semibold">Total Sisa Stok</span>
                <span class="badge bg-info-subtle text-info rounded-pill px-2 py-1"><i class="bi bi-stack"></i></span>
            </div>
            <h3 class="fw-bold mb-0 text-info">{{ number_format($statistik['total_sisa_stok'] ?? 0, 0, ',', '.') }}</h3>
            <small class="text-muted" style="font-size: 12px;">Posisi akhir periode</small>
        </div>
    </div>
</div>

<div class="card card-pju mb-0 d-print-none" style="border-bottom-left-radius: 0; border-bottom-right-radius: 0; border-bottom: none; box-shadow: none; border: 1px solid rgba(0,0,0,0.1);">
    <div class="px-3 pt-2 pb-0">
        <ul class="nav nav-tabs border-0 gap-1 flex-nowrap overflow-x-auto text-nowrap" role="tablist">
            <li class="nav-item">
                <a href="{{ route($rp . 'laporan.barang', array_merge(request()->except(['mode', 'page']), ['mode' => 'harian'])) }}"
                   class="nav-link fw-semibold px-3 {{ $mode === 'harian' ? 'active bg-white text-primary border-bottom-0 shadow-none' : 'text-muted bg-light border-bottom-0' }}"
                   style="border-radius: 6px 6px 0 0; font-size: 13px; border: 1px solid {{ $mode === 'harian' ? 'rgba(0,0,0,0.12)' : 'rgba(0,0,0,0.08)' }}; {{ $mode === 'harian' ? 'border-bottom: 1px solid #ffffff !important; margin-bottom: -1px; z-index: 2;' : '' }} padding: 6px 16px;">
                    <i class="bi bi-calendar-day me-1"></i> Harian
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route($rp . 'laporan.barang', array_merge(request()->except(['mode', 'page']), ['mode' => 'bulanan'])) }}"
                   class="nav-link fw-semibold px-3 {{ $mode === 'bulanan' ? 'active bg-white text-primary border-bottom-0 shadow-none' : 'text-muted bg-light border-bottom-0' }}"
                   style="border-radius: 6px 6px 0 0; font-size: 13px; border: 1px solid {{ $mode === 'bulanan' ? 'rgba(0,0,0,0.12)' : 'rgba(0,0,0,0.08)' }}; {{ $mode === 'bulanan' ? 'border-bottom: 1px solid #ffffff !important; margin-bottom: -1px; z-index: 2;' : '' }} padding: 6px 16px;">
                    <i class="bi bi-calendar-month me-1"></i> Bulanan
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route($rp . 'laporan.barang', array_merge(request()->except(['mode', 'page']), ['mode' => 'triwulan'])) }}"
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
        <form action="{{ route($rp . 'laporan.barang') }}" method="GET" id="filterForm">
            <input type="hidden" name="mode" value="{{ $mode }}">

            <div class="row g-2 align-items-end">
                @if($mode === 'harian')
                    <div class="col-12 col-sm-6 col-md-3">
                        <label for="uptLapBrgTanggal" class="form-label small fw-bold text-muted mb-1">Tanggal</label>
                        <input id="uptLapBrgTanggal" type="date" name="tanggal" class="form-control form-control-sm" value="{{ request('tanggal', date('Y-m-d')) }}" onchange="this.form.submit()">
                    </div>
                @elseif($mode === 'triwulan')
                    <div class="col-6 col-sm-6 col-md-2">
                        <label for="uptLapBrgTriwulan" class="form-label small fw-bold text-muted mb-1">Triwulan</label>
                        @php $curQ = 'Q' . ceil(date('n') / 3); @endphp
                        <select id="uptLapBrgTriwulan" name="triwulan" class="form-select form-select-sm" onchange="this.form.submit()">
                            <option value="Q1" {{ request('triwulan', $curQ) == 'Q1' ? 'selected' : '' }}>Triwulan I (Jan - Mar)</option>
                            <option value="Q2" {{ request('triwulan', $curQ) == 'Q2' ? 'selected' : '' }}>Triwulan II (Apr - Jun)</option>
                            <option value="Q3" {{ request('triwulan', $curQ) == 'Q3' ? 'selected' : '' }}>Triwulan III (Jul - Sep)</option>
                            <option value="Q4" {{ request('triwulan', $curQ) == 'Q4' ? 'selected' : '' }}>Triwulan IV (Okt - Des)</option>
                        </select>
                    </div>
                    <div class="col-6 col-sm-6 col-md-2">
                        <label for="uptLapBrgTahun" class="form-label small fw-bold text-muted mb-1">Tahun</label>
                        <select id="uptLapBrgTahun" name="tahun_triwulan" class="form-select form-select-sm" onchange="this.form.submit()">
                            @foreach($availableYears as $yr)
                                <option value="{{ $yr }}" {{ request('tahun_triwulan', request('tahun', date('Y'))) == $yr ? 'selected' : '' }}>{{ $yr }}</option>
                            @endforeach
                        </select>
                    </div>
                @else
                    
                    <div class="col-6 col-sm-6 col-md-2">
                        <label for="uptLapBrgBulan" class="form-label small fw-bold text-muted mb-1">Bulan</label>
                        <select id="uptLapBrgBulan" name="bulan" class="form-select form-select-sm" onchange="this.form.submit()">
                            @foreach($monthNames as $val => $mLabel)
                                <option value="{{ $val }}" {{ request('bulan', date('m')) == $val ? 'selected' : '' }}>{{ $mLabel }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-6 col-sm-6 col-md-2">
                        <label for="uptLapBrgTahun2" class="form-label small fw-bold text-muted mb-1">Tahun</label>
                        <select id="uptLapBrgTahun2" name="tahun" class="form-select form-select-sm" onchange="this.form.submit()">
                            @foreach($availableYears as $yr)
                                <option value="{{ $yr }}" {{ request('tahun', date('Y')) == $yr ? 'selected' : '' }}>{{ $yr }}</option>
                            @endforeach
                        </select>
                    </div>
                @endif

                <div class="col-12 col-sm-8 col-md-5">
                    <label for="inputSearchLapBarang" class="form-label small fw-bold text-muted mb-1">Pencarian Barang</label>
                    <div class="input-group input-group-sm">
                        <input type="text" name="search" id="inputSearchLapBarang" class="form-control" placeholder="Cari nama barang, kode, atau penyedia..." value="{{ request('search') }}" autocomplete="off">
                        @if(request('search'))
                            <a href="{{ route($rp . 'laporan.barang', array_merge(request()->except(['search', 'page']), ['mode' => $mode])) }}" class="btn btn-outline-secondary" title="Hapus pencarian">
                                <i class="bi bi-x-lg"></i>
                            </a>
                        @endif
                        <button type="submit" class="btn btn-dishub-primary px-3">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                </div>

                <div class="col-12 col-sm-4 col-md-1">
                    <a href="{{ route($rp . 'laporan.barang', ['mode' => $mode]) }}" class="btn btn-sm btn-outline-secondary w-100" title="Reset Filter">
                        <i class="bi bi-arrow-counterclockwise me-1 d-md-none"></i>Reset
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="card card-pju shadow-sm border-0 rounded-4">
    <div class="card-pju-header py-3 px-3 px-md-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <div class="d-flex align-items-center gap-2">
                <h2 class="h6 fw-bold text-dark mb-0">Rekapitulasi Stok Barang & Suku Cadang</h2>
                <span class="text-muted small">
                    <i class="bi bi-calendar2-week me-1"></i> ({{ $periodeText }})
                </span>
            </div>
            <span class="text-muted small mt-1 d-block">
                Menampilkan {{ $barangs->firstItem() ?? 0 }} - {{ $barangs->lastItem() ?? 0 }} dari total {{ number_format($barangs->total(), 0, ',', '.') }} barang
            </span>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 modern-table" style="min-width: 820px;">
            <thead>
                <tr>
                    <th class="ps-4 text-center" style="width: 4%;">No</th>
                    <th style="width: 11%;">Kode</th>
                    <th style="width: 24%;">Nama Barang</th>
                    <th style="width: 16%;">Penyedia</th>
                    <th class="text-center" style="width: 9%;">Stok Awal</th>
                    <th class="text-center" style="width: 8%;">Masuk</th>
                    <th class="text-center" style="width: 8%;">Keluar</th>
                    <th class="text-center" style="width: 10%;">Sisa Stok</th>
                    <th style="width: 10%;">Sumber</th>
                </tr>
            </thead>
            <tbody>
                @forelse($barangs as $index => $b)
                    <tr>
                        <td class="ps-4 text-center text-muted fw-semibold">
                            {{ $barangs->firstItem() + $index }}
                        </td>
                        <td>
                            <span class="text-dark fw-medium">{{ $b->kode_barang }}</span>
                        </td>
                        <td>
                            <div class="fw-bold text-dark">{{ $b->nama_barang }}</div>
                        </td>
                        <td>
                            <span class="text-dark">{{ $b->supplier ?: '—' }}</span>
                        </td>
                        <td class="text-center text-secondary fw-semibold">
                            {{ number_format($b->stok_awal ?? 0, 0, ',', '.') }}
                        </td>
                        <td class="text-center fw-semibold text-dark">
                            {{ number_format($b->mutasi_masuk ?? 0, 0, ',', '.') }}
                        </td>
                        <td class="text-center fw-semibold text-dark">
                            {{ number_format($b->mutasi_keluar ?? 0, 0, ',', '.') }}
                        </td>
                        <td class="text-center fw-bold {{ ($b->stok_akhir ?? 0) <= 0 ? 'text-danger' : 'text-dark' }}">
                            {{ number_format($b->stok_akhir ?? 0, 0, ',', '.') }}
                        </td>
                        <td class="text-secondary fw-medium">
                            {{ strtoupper($b->sumber ?? 'APBD') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center py-5">
                            <div class="empty-state py-4 text-muted">
                                <i class="bi bi-box-seam fs-1 d-block text-secondary mb-2"></i>
                                <h6 class="fw-bold text-dark">Data Barang Tidak Ditemukan</h6>
                                <p class="text-muted mb-0 small">Belum ada data barang atau pergerakan stok yang sesuai dengan filter ini.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    
    @if($barangs->hasPages())
        <div class="card-pju-footer px-3 px-md-4 py-3 border-top bg-white rounded-bottom-4 overflow-x-auto">
            {{ $barangs->onEachSide(1)->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection

@push('styles')
<style>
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
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('inputSearchLapBarang');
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

