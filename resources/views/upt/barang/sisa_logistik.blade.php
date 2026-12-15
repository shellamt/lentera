@extends('layouts.admin')

@section('title', 'Sisa Ketersediaan Logistik')

@section('content')
<div class="page-header-wrap mb-4">
    <div>
        <h1 class="page-title">Sisa Ketersediaan Logistik</h1>
        <p class="page-desc">Laporan sisa stok barang/material PJU per periode.</p>
    </div>
    <div class="d-flex align-items-center gap-2">
        <button onclick="window.print()" class="btn btn-dishub-primary">
            <i class="bi bi-printer me-1"></i> Cetak
        </button>
    </div>
</div>

<div class="card card-pju mb-4">
    <div class="card-pju-header py-3 px-4 pb-0" style="border-bottom: none;">
        <h2 class="h6 fw-bold text-dark mb-3"><i class="bi bi-funnel me-1 text-primary"></i> Filter Periode</h2>
        
        <ul class="nav nav-tabs border-0 gap-2" role="tablist">
            <li class="nav-item" role="presentation">
                <a href="{{ route('upt.sisa-logistik.index') }}"
                   class="nav-link fw-semibold px-4 py-2 {{ !request('is_triwulan') ? 'active bg-light-subtle text-primary border-bottom-0' : 'text-muted bg-light border-bottom-0' }}"
                   style="border-radius: 8px 8px 0 0; font-size: 0.9rem; border: 1px solid rgba(0,0,0,0.1); border-bottom: none;">
                    <i class="bi bi-calendar-month me-1"></i> Bulanan
                </a>
            </li>
            <li class="nav-item" role="presentation">
                <a href="{{ route('upt.sisa-logistik.index', ['is_triwulan' => 1, 'periode' => 'Q' . ceil(date('n')/3)]) }}"
                   class="nav-link fw-semibold px-4 py-2 {{ request('is_triwulan') ? 'active bg-light-subtle text-primary border-bottom-0' : 'text-muted bg-light border-bottom-0' }}"
                   style="border-radius: 8px 8px 0 0; font-size: 0.9rem; border: 1px solid rgba(0,0,0,0.1); border-bottom: none;">
                    <i class="bi bi-calendar-range me-1"></i> Triwulan
                </a>
            </li>
        </ul>
    </div>
    <div class="p-4 bg-light-subtle rounded-bottom-4 border-top" style="border-top: 1px solid rgba(0,0,0,0.1) !important;">
        <form action="{{ route('upt.sisa-logistik.index') }}" method="GET" class="row g-3 align-items-end">
            @if(request('is_triwulan'))
                <input type="hidden" name="is_triwulan" value="1">
            @endif
            <div class="col-md-3">
                <label for="uptSisaLogPeriode" class="form-label small fw-bold text-muted">{{ request('is_triwulan') ? 'Triwulan' : 'Bulan' }}</label>
                <select id="uptSisaLogPeriode" name="periode" class="form-select">
                    @if(request('is_triwulan'))
                        <option value="Q4" {{ request('periode') == 'Q4' ? 'selected' : '' }}>Triwulan IV (Okt - Des)</option>
                        <option value="Q3" {{ request('periode') == 'Q3' ? 'selected' : '' }}>Triwulan III (Jul - Sep)</option>
                        <option value="Q2" {{ request('periode') == 'Q2' ? 'selected' : '' }}>Triwulan II (Apr - Jun)</option>
                        <option value="Q1" {{ request('periode') == 'Q1' ? 'selected' : '' }}>Triwulan I (Jan - Mar)</option>
                    @else
                        @foreach([
                            '12' => 'Desember', '11' => 'November', '10' => 'Oktober',
                            '09' => 'September', '08' => 'Agustus', '07' => 'Juli',
                            '06' => 'Juni', '05' => 'Mei', '04' => 'April',
                            '03' => 'Maret', '02' => 'Februari', '01' => 'Januari'
                        ] as $val => $name)
                            <option value="{{ $val }}" {{ request('periode', date('m')) == $val ? 'selected' : '' }}>{{ $name }}</option>
                        @endforeach
                    @endif
                </select>
            </div>
            <div class="col-12 col-sm-6 col-md-3">
                <label for="uptSisaLogTahun" class="form-label small fw-bold text-muted mb-1">Tahun</label>
                <select id="uptSisaLogTahun" name="tahun" class="form-select shadow-none" onchange="this.form.submit()">
                    @for($i = date('Y'); $i >= 2020; $i--)
                        <option value="{{ $i }}" {{ request('tahun', date('Y')) == $i ? 'selected' : '' }}>{{ $i }}</option>
                    @endfor
                </select>
            </div>
            <div class="col-12 col-md-4">
                <label for="inputSearchSisa" class="form-label small fw-bold text-muted mb-1">Cari Barang</label>
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" id="inputSearchSisa" class="form-control border-start-0 ps-0 shadow-none" value="{{ request('search') }}" placeholder="Kode atau nama barang..." autocomplete="off">
                    @if(request('search'))
                        <a href="{{ request()->fullUrlWithQuery(['search' => null, 'page' => null]) }}" class="input-group-text bg-white border-start-0 text-muted text-decoration-none" title="Hapus pencarian">
                            <i class="bi bi-x-circle-fill text-secondary"></i>
                        </a>
                    @endif
                </div>
            </div>
            <div class="col-12 col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-dishub-primary flex-grow-1"><i class="bi bi-filter me-1"></i> Tampilkan</button>
                <a href="{{ route('upt.sisa-logistik.index', request('is_triwulan') ? ['is_triwulan' => 1] : []) }}" class="btn btn-dishub-secondary" title="Reset"><i class="bi bi-arrow-counterclockwise"></i></a>
            </div>
        </form>
    </div>
</div>

<div class="card card-pju">
    <div class="d-none d-print-block pt-3 px-3">
        <div style="text-align: center; margin-bottom: 12px; width: 100%;">
            <table style="margin: 0 auto; border-collapse: collapse; border: none; display: inline-table;">
                <tr>
                    <td style="vertical-align: middle; text-align: center; padding-right: 18px; border: none;">
                        <img src="{{ \App\Support\PrintLogo::dataUri() ?? asset('images/Logo Kota Cirebon.png') }}" alt="Logo Kota Cirebon" style="width: 65px; height: auto;">
                    </td>
                    <td style="vertical-align: middle; text-align: center; border: none; padding: 0;">
                        <div style="font-family: 'Times New Roman', Times, serif; font-size: 13pt; font-weight: bold; text-transform: uppercase; line-height: 1.2; color: #000; letter-spacing: 0.5px;">PEMERINTAH KOTA CIREBON</div>
                        <div style="font-family: 'Times New Roman', Times, serif; font-size: 15pt; font-weight: bold; text-transform: uppercase; line-height: 1.2; color: #000; letter-spacing: 0.5px; margin-top: 2px;">DINAS PERHUBUNGAN</div>
                        <div style="font-family: 'Times New Roman', Times, serif; font-size: 12pt; font-weight: bold; text-transform: uppercase; line-height: 1.2; color: #000; margin-top: 2px;">UPT PENERANGAN JALAN UMUM</div>
                        <div style="font-family: 'Times New Roman', Times, serif; font-size: 9pt; color: #000; margin-top: 4px; line-height: 1.2;">Jl. Dukuh Semar No.9, Drajat, Kec. Kesambi, Kota Cirebon, Jawa Barat 45133</div>
                    </td>
                </tr>
            </table>
            <div style="border-top: 3px solid #000; margin-top: 8px; width: 100%;"></div>
            <div style="border-top: 1px solid #000; margin-top: 2px; width: 100%;"></div>
        </div>
    </div>
    <div class="card-pju-header py-3 px-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <h2 class="h6 fw-bold text-dark mb-1">Daftar Sisa Logistik</h2>
            <span class="text-muted small">Periode: <strong>{{ $namaPeriode }}</strong> &bull; Total: {{ $barangs->total() }} barang</span>
        </div>
       
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 modern-table">
            <thead>
                <tr>
                    <th class="ps-4">No</th>
                    <th>Kode Barang</th>
                    <th>Nama Barang</th>
                    <th class="text-center">Stok Awal</th>
                    <th class="text-center">Masuk</th>
                    <th class="text-center">Keluar</th>
                    <th class="text-center">Sisa Stok</th>
                    <th class="text-end pe-4">Satuan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($barangs as $index => $item)
                    <tr>
                        <td class="ps-4 text-muted">{{ $barangs->firstItem() + $index }}</td>
                        <td><code class="small">{{ $item->kode_barang }}</code></td>
                        <td><div class="fw-bold text-dark">{{ $item->nama_barang }}</div></td>
                        <td class="text-center">{{ number_format($item->stok_awal ?? 0, 0, ',', '.') }}</td>
                        <td class="text-center text-success">{{ number_format($item->masuk ?? 0, 0, ',', '.') }}</td>
                        <td class="text-center text-danger">{{ number_format($item->keluar ?? 0, 0, ',', '.') }}</td>
                        <td class="text-center fw-bold text-primary">{{ number_format($item->sisa ?? 0, 0, ',', '.') }}</td>
                        <td class="text-end pe-4">{{ $item->satuan }}</td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center py-5 text-muted">Belum ada data barang.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($barangs->hasPages())
        <div class="p-3 border-top">
            {{ $barangs->onEachSide(1)->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>

<style>
@media print {
    body * {
        visibility: hidden;
    }
    .card-pju, .card-pju * {
        visibility: visible;
    }
    .card-pju {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
    }
    .btn, form, .page-header-wrap {
        display: none !important;
    }
}
</style>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const inputSearch = document.getElementById('inputSearchSisa');
        const formFilter = inputSearch ? inputSearch.closest('form') : null;
        let searchTimeout = null;

        if (inputSearch && formFilter) {
            inputSearch.addEventListener('input', function () {
                clearTimeout(searchTimeout);
                const term = this.value.trim().toLowerCase();

                // Instant client-side filter
                const rows = document.querySelectorAll('table tbody tr');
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
