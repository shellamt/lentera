@extends('layouts.admin')

@section('title', 'Daftar Surat Tugas')

@section('content')
@php
    $isKepala = Auth::check() && Auth::user()->isKepalaUpt();
    $rp = $isKepala ? 'kepala.' : 'upt.';
@endphp
<div class="page-header-wrap">
    <div>
        <h1 class="page-title">Daftar Surat Tugas</h1>
        <p class="page-desc">Kelola dan pantau surat penugasan teknisi perbaikan PJU di wilayah Kota Cirebon.</p>
    </div>
    <div class="d-flex align-items-center gap-2 flex-wrap">
        <a href="{{ route($rp . 'data.surat-tugas.export') }}" class="btn btn-outline-success">
            <i class="bi bi-file-earmark-excel me-1"></i> Export Excel
        </a>
        @if(!$isKepala)
            <a href="{{ route('upt.surat-tugas.create') }}" class="btn btn-dishub-primary">
                <i class="bi bi-plus-lg me-1"></i> Buat Surat Tugas
            </a>
        @endif
    </div>
</div>

{{-- Filter & Pencarian Surat Tugas (Responsive) --}}
<div class="card card-pju border-0 shadow-sm mb-4">
    <div class="card-pju-header py-3 px-3 px-sm-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div class="d-flex align-items-center gap-2">
            <i class="bi bi-funnel text-primary"></i>
            <span class="fw-bold text-dark small">Filter & Pencarian Surat Tugas</span>
        </div>
        @if(request()->hasAny(['search', 'tim', 'tanggal']))
            <a href="{{ route($rp . 'surat-tugas.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3 py-1">
                <i class="bi bi-arrow-counterclockwise me-1"></i> Reset Filter
            </a>
        @endif
    </div>
    <div class="p-3 p-sm-4 bg-light-subtle rounded-bottom-4">
        <form id="formFilterSuratTugas" action="{{ route($rp . 'surat-tugas.index') }}" method="GET" class="row g-2 g-sm-3 align-items-end">
            <div class="col-12 col-md-5 col-lg-5">
                <label for="inputSearchSuratTugas" class="form-label small fw-bold text-muted mb-1">Cari Kata Kunci</label>
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" id="inputSearchSuratTugas" class="form-control border-start-0 ps-0 shadow-none" placeholder="Nomor surat, nama teknisi, lokasi..." value="{{ request('search') }}" autocomplete="off">
                    @if(request('search'))
                        <a href="{{ request()->fullUrlWithQuery(['search' => null, 'page' => null]) }}" class="input-group-text bg-white border-start-0 text-muted text-decoration-none" title="Hapus kata kunci">
                            <i class="bi bi-x-circle-fill text-secondary"></i>
                        </a>
                    @endif
                </div>
            </div>
            <div class="col-6 col-md-3 col-lg-3">
                <label for="uptSptIdxTimTeknisi" class="form-label small fw-bold text-muted mb-1">Tim Teknisi</label>
                <select id="uptSptIdxTimTeknisi" name="tim" class="form-select shadow-none" onchange="this.form.submit()">
                    <option value="">Semua Tim</option>
                    <option value="putih" {{ request('tim') === 'putih' ? 'selected' : '' }}>Tim Putih</option>
                    <option value="merah" {{ request('tim') === 'merah' ? 'selected' : '' }}>Tim Merah</option>
                </select>
            </div>
            <div class="col-6 col-md-3 col-lg-3">
                <label for="uptSptIdxTanggalSurat" class="form-label small fw-bold text-muted mb-1">Tanggal Surat</label>
                <input id="uptSptIdxTanggalSurat" type="date" name="tanggal" class="form-control shadow-none" value="{{ request('tanggal') }}" onchange="this.form.submit()">
            </div>
            <div class="col-12 col-md-1 col-lg-1 d-flex">
                <button type="submit" class="btn btn-dishub-primary w-100" title="Cari"><i class="bi bi-search"></i></button>
            </div>
        </form>
    </div>
</div>

<div class="card card-pju shadow-sm border-0 rounded-4">
    <div class="card-pju-header py-3 px-3 px-sm-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h2 class="h6 fw-bold text-dark mb-0">Daftar Surat Tugas</h2>
            <span class="text-muted small">Total: <strong>{{ $suratTugasList->total() }}</strong> berkas penugasan</span>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 modern-table">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-3 ps-sm-4 py-3 text-center" style="width: 5%">No</th>
                        <th class="py-3">Nomor Surat</th>
                        <th class="py-3">Tanggal</th>
                        <th class="py-3">Tim</th>
                        <th class="py-3">Teknisi</th>
                        <th class="py-3">Pengaduan Terkait</th>
                        <th class="pe-3 pe-sm-4 py-3 text-center" style="width: 80px;">Aksi</th>
                    </tr>
                </thead>
                <tbody class="border-top-0">
                    @forelse($suratTugasList as $index => $st)
                        <tr>
                            <td class="ps-3 ps-sm-4 py-3 text-center text-muted fw-medium">{{ $suratTugasList->firstItem() + $index }}</td>
                            <td class="py-3 fw-bold text-primary">{{ $st->nomor_surat }}</td>
                            <td class="py-3 text-nowrap">{{ \Carbon\Carbon::parse($st->tanggal)->translatedFormat('d M Y') }}</td>
                            <td class="py-3">
                                <span class="fw-semibold {{ $st->tim == 'merah' ? 'text-danger' : 'text-primary' }}">
                                    Tim {{ ucfirst($st->tim) }}
                                </span>
                            </td>
                            <td class="py-3">
                                @php
                                    $namaTeknisi = $st->teknisis->map(fn($t) => $t->nama ?? $t->user?->name)->filter()->values();
                                @endphp
                                @if($namaTeknisi->isNotEmpty())
                                    <span class="text-dark">{{ $namaTeknisi->join(', ') }}</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td class="py-3">
                                <span class="fw-semibold text-dark">{{ $st->pengaduans->count() }}</span>
                                <span class="text-muted small">Pengaduan</span>
                            </td>
                            <td class="pe-3 pe-sm-4 py-3 text-center">
                                <a href="{{ route($rp . 'surat-tugas.show', $st->id) }}" class="btn btn-sm btn-outline-primary py-1 px-2" title="Lihat Detail">
                                    <i class="bi bi-eye"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <div class="py-3">
                                    <i class="bi bi-inbox text-muted display-6 d-block mb-2 opacity-50"></i>
                                    <h6 class="fw-bold text-dark mb-1">Tidak Ada Data Surat Tugas</h6>
                                    <p class="text-muted small mb-3">
                                        {{ request()->hasAny(['search', 'tim', 'tanggal']) ? 'Tidak ada surat tugas yang cocok dengan filter pencarian.' : 'Belum ada surat tugas yang dibuat.' }}
                                    </p>
                                    @if(request()->hasAny(['search', 'tim', 'tanggal']))
                                        <a href="{{ route($rp . 'surat-tugas.index') }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                            <i class="bi bi-arrow-counterclockwise me-1"></i> Reset Filter
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($suratTugasList->hasPages())
            <div class="p-3 border-top">
                {{ $suratTugasList->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const inputSearch = document.getElementById('inputSearchSuratTugas');
        const formFilter = document.getElementById('formFilterSuratTugas');
        let searchTimeout = null;

        if (inputSearch && formFilter) {
            inputSearch.addEventListener('input', function () {
                clearTimeout(searchTimeout);
                const term = this.value.trim().toLowerCase();

                // Client-side quick filter
                const rows = document.querySelectorAll('.modern-table tbody tr');
                rows.forEach(row => {
                    if (row.querySelector('td[colspan]')) return;
                    const text = row.innerText.toLowerCase();
                    row.style.display = (!term || text.includes(term)) ? '' : 'none';
                });

                // Debounced server search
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
