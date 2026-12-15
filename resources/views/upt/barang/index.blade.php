@extends('layouts.admin')

@section('title', 'Data Barang PJU')

@section('content')
<div class="page-header-wrap">
    <div>
        <h1 class="page-title">Daftar Barang dan Suku Cadang UPT. PJU</h1>
        <p class="page-desc">Kelola daftar barang UPT.PJU</p>
    </div>
    <div class="d-flex align-items-center gap-2">
        <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalImportBarang">
            <i class="bi bi-upload me-1"></i> Import Excel
        </button>
        <button type="button" class="btn btn-dishub-primary" data-bs-toggle="modal" data-bs-target="#modalTambahBarang">
            <i class="bi bi-plus-lg me-1"></i> Tambah Barang
        </button>
    </div>
</div>

<div class="card card-pju mb-4">
    <div class="card-pju-header py-3 px-3 px-sm-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
        <h2 class="h6 fw-bold text-dark mb-0"><i class="bi bi-funnel me-1 text-primary"></i> Pencarian & Filter</h2>
        @if(request('search') || (request('tahun') && request('tahun') !== 'all' && request('tahun') != date('Y')))
            <a href="{{ route('upt.barang.index') }}" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-x-circle me-1"></i> Reset Filter
            </a>
        @endif
    </div>
    <div class="p-3 p-sm-4 bg-light-subtle rounded-bottom-4">
        <form id="formFilterBarang" action="{{ route('upt.barang.index') }}" method="GET" class="row g-2 g-sm-3 align-items-end">
            <div class="col-12 col-sm-5 col-md-4 col-lg-3">
                <label for="filterTahun" class="form-label small fw-bold text-muted mb-1">Tahun Anggaran</label>
                <select name="tahun" id="filterTahun" class="form-select shadow-none" onchange="this.form.submit();">
                    <option value="all" {{ request('tahun') === 'all' ? 'selected' : '' }}>Semua Tahun</option>
                    @foreach(['2026', '2025', '2024'] as $yr)
                        <option value="{{ $yr }}" {{ request('tahun', date('Y')) == $yr ? 'selected' : '' }}>Tahun {{ $yr }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-sm-7 col-md-8 col-lg-7">
                <label for="inputSearch" class="form-label small fw-bold text-muted mb-1">Cari Barang</label>
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" id="inputSearch" class="form-control border-start-0 border-end-0 ps-0 shadow-none" value="{{ request('search') }}" placeholder="Cari nama, kode barang, satuan, penyedia..." autocomplete="off">
                    @if(request('search'))
                        <a href="{{ route('upt.barang.index', array_filter(['tahun' => request('tahun')])) }}" class="input-group-text bg-white border-start-0 text-muted text-decoration-none" title="Hapus kata kunci">
                            <i class="bi bi-x-circle-fill text-secondary"></i>
                        </a>
                    @endif
                    <button type="submit" class="btn btn-dishub-primary px-3">
                        <i class="bi bi-search me-1"></i> Cari
                    </button>
                </div>
            </div>
            <div class="col-12 col-lg-2 d-none d-lg-flex">
                @if(request('search') || (request('tahun') && request('tahun') !== 'all' && request('tahun') != date('Y')))
                    <a href="{{ route('upt.barang.index') }}" class="btn btn-outline-secondary w-100" title="Reset filter">
                        <i class="bi bi-arrow-counterclockwise me-1"></i> Reset
                    </a>
                @endif
            </div>
        </form>
    </div>
</div>

<div class="card card-pju">
    <div class="card-pju-header py-3 px-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <h2 class="h6 fw-bold text-dark mb-1">Daftar Barang</h2>
            <span class="text-muted small">{{ $barangs->total() }} barang terdaftar</span>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 modern-table">
            <thead>
                <tr>
                    <th class="ps-4" style="width: 60px;">No</th>
                    <th>Barang</th>
                    <th>Satuan</th>
                    <th>Sumber</th>
                    <th>Penyedia</th>
                    <th class="text-end pe-4" style="width: 120px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($barangs as $index => $barang)
                    <tr>
                        <td class="ps-4 text-muted">{{ $barangs->firstItem() + $index }}</td>
                        <td>
                            <div class="fw-bold text-dark">{{ $barang->nama_barang }}</div>
                            <div class="text-muted small mt-1">
                                <code>{{ $barang->kode_barang }}</code>
                            </div>
                        </td>
                        <td class="text-secondary">{{ $barang->satuan }}</td>
                        <td>
                            <span class="fw-semibold text-dark">{{ strtoupper($barang->sumber ?? 'APBD') }}</span>
                        </td>
                        <td>
                            <span class="text-secondary">{{ $barang->supplier ?: '—' }}</span>
                        </td>
                        <td class="text-end pe-4">
                            <div class="d-inline-flex gap-1">
                                <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalEditBarang{{ $barang->id }}" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-danger" title="Hapus"
                                    onclick="openDeleteBarangModal({{ $barang->id }}, '{{ addslashes($barang->nama_barang) }}')">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center py-5 text-muted">Belum ada data barang.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($barangs->hasPages())
        <div class="p-3 border-top">{{ $barangs->onEachSide(1)->links('pagination::bootstrap-5') }}</div>
    @endif
</div>

<div class="modal fade" id="modalTambahBarang" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <form action="{{ route('upt.barang.store') }}" method="POST">
                @csrf
                <div class="modal-header bg-dishub-primary text-white">
                    <h5 class="modal-title fw-bold"><i class="bi bi-box-seam me-2"></i>Tambah Data Barang</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="alert alert-info border-0 rounded-3 small mb-3">
                        <i class="bi bi-info-circle me-1"></i>
                        Pilih <strong>Periode Tahun</strong> (misal 2024, 2025, 2026). Anda juga dapat mengisi stok awal yang otomatis dicatat pada periode tahun tersebut.
                    </div>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label for="uptBrgIdxKodeBarang" class="form-label fw-semibold">Kode Barang <span class="text-muted small fw-normal"></span></label>
                            <input id="uptBrgIdxKodeBarang" name="kode_barang" class="form-control" placeholder="Biarkan kosong untuk otomatis (atau isi manual)" maxlength="50" style="text-transform: uppercase;" oninput="this.value = this.value.toUpperCase()">
                            <div class="form-text">Kode unik barang</div>
                        </div>
                        <div class="col-md-8">
                            <label for="uptBrgIdxNamaBarang" class="form-label fw-semibold">Nama Barang <span class="text-danger">*</span></label>
                            <input id="uptBrgIdxNamaBarang" name="nama_barang" class="form-control" placeholder="Nama material PJU" required>
                        </div>
                        <div class="col-md-4">
                            <label for="uptBrgIdxPeriodeTahun" class="form-label fw-semibold">Periode Tahun <span class="text-danger">*</span></label>
                            <select id="uptBrgIdxPeriodeTahun" name="tahun_anggaran" class="form-select" required>
                                <option value="2024" {{ old('tahun_anggaran', '2024') == '2024' ? 'selected' : '' }}>2024 (Tahun 2024)</option>
                                <option value="2025" {{ old('tahun_anggaran') == '2025' ? 'selected' : '' }}>2025 (Tahun 2025)</option>
                                <option value="2026" {{ old('tahun_anggaran') == '2026' ? 'selected' : '' }}>2026 (Tahun 2026)</option>
                            </select>
                            <div class="form-text">Tahun anggaran pengadaan barang</div>
                        </div>
                        <div class="col-md-4">
                            <label for="uptBrgIdxSatuan" class="form-label fw-semibold">Satuan <span class="text-danger">*</span></label>
                            <select id="uptBrgIdxSatuan" name="satuan" class="form-select" required>
                                <option value="Buah">Buah</option>
                                <option value="Meter">Meter</option>
                                <option value="Unit">Unit</option>
                                <option value="Batang">Batang</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label for="uptBrgIdxSumberDana" class="form-label fw-semibold">Sumber Dana <span class="text-danger">*</span></label>
                            <select id="uptBrgIdxSumberDana" name="sumber" class="form-select" required>
                                <option value="APBD" {{ old('sumber', 'APBD') === 'APBD' ? 'selected' : '' }}>APBD</option>
                                <option value="POKIR" {{ old('sumber') === 'POKIR' ? 'selected' : '' }}>POKIR</option>
                            </select>
                        </div>
                        <div class="col-md-8">
                            <label for="uptBrgIdxPenyedia" class="form-label fw-semibold">Penyedia</label>
                            <input id="uptBrgIdxPenyedia" name="supplier" class="form-control" placeholder="Contoh: PT. Sumber Cahaya, CV. Mandiri Jaya">
                        </div>
                    </div>
                </div>
                <div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button><button class="btn btn-dishub-primary"><i class="bi bi-save me-1"></i>Simpan</button></div>
            </form>
        </div>
    </div>
</div>

@foreach($barangs as $barang)
    <div class="modal fade" id="modalEditBarang{{ $barang->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <form action="{{ route('upt.barang.update', $barang->id) }}" method="POST">
                    @csrf @method('PUT')
                    <div class="modal-header bg-dishub-primary text-white"><h5 class="modal-title fw-bold">Edit Data Barang</h5><button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button></div>
                    <div class="modal-body p-4">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label for="uptBrgIdxKodeBarang_{{ $barang->id }}" class="form-label fw-semibold">Kode Barang <span class="text-danger">*</span></label>
                                <input id="uptBrgIdxKodeBarang_{{ $barang->id }}" name="kode_barang" class="form-control" value="{{ $barang->kode_barang }}" required maxlength="50" style="text-transform: uppercase;" oninput="this.value = this.value.toUpperCase()">
                            </div>
                            <div class="col-md-8">
                                <label for="uptBrgIdxNamaBarang_{{ $barang->id }}" class="form-label fw-semibold">Nama Barang <span class="text-danger">*</span></label>
                                <input id="uptBrgIdxNamaBarang_{{ $barang->id }}" name="nama_barang" class="form-control" value="{{ $barang->nama_barang }}" required>
                            </div>
                            <div class="col-md-4">
                                <label for="uptBrgIdxSatuan_{{ $barang->id }}" class="form-label fw-semibold">Satuan <span class="text-danger">*</span></label>
                                <select id="uptBrgIdxSatuan_{{ $barang->id }}" name="satuan" class="form-select" required>
                                    @foreach(['Buah', 'Meter', 'Unit', 'Batang'] as $satuan)
                                        <option value="{{ $satuan }}" {{ $barang->satuan === $satuan ? 'selected' : '' }}>{{ $satuan }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="uptBrgIdxPeriodeTahun_{{ $barang->id }}" class="form-label fw-semibold">Periode Tahun <span class="text-danger">*</span></label>
                                <select id="uptBrgIdxPeriodeTahun_{{ $barang->id }}" name="tahun_anggaran" class="form-select" required>
                                    <option value="2024" {{ ($barang->tahun_anggaran ?? '2024') == '2024' ? 'selected' : '' }}>2024 (Tahun 2024)</option>
                                    <option value="2025" {{ ($barang->tahun_anggaran ?? '') == '2025' ? 'selected' : '' }}>2025 (Tahun 2025)</option>
                                    <option value="2026" {{ ($barang->tahun_anggaran ?? '') == '2026' ? 'selected' : '' }}>2026 (Tahun 2026)</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="uptBrgIdxSumberDana_{{ $barang->id }}" class="form-label fw-semibold">Sumber Dana <span class="text-danger">*</span></label>
                                <select id="uptBrgIdxSumberDana_{{ $barang->id }}" name="sumber" class="form-select" required>
                                    <option value="APBD" {{ strtoupper($barang->sumber ?? 'APBD') === 'APBD' || ($barang->sumber ?? '') === 'pengadaan' ? 'selected' : '' }}>APBD</option>
                                    <option value="POKIR" {{ strtoupper($barang->sumber ?? '') === 'POKIR' ? 'selected' : '' }}>POKIR</option>
                                </select>
                            </div>
                            <div class="col-md-12">
                                <label for="uptBrgIdxPenyedia_{{ $barang->id }}" class="form-label fw-semibold">Penyedia</label>
                                <input id="uptBrgIdxPenyedia_{{ $barang->id }}" name="supplier" class="form-control" value="{{ $barang->supplier }}" placeholder="Contoh: PT. Sumber Cahaya, CV. Mandiri Jaya">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button><button class="btn btn-dishub-primary">Simpan Perubahan</button></div>
                </form>
            </div>
        </div>
    </div>
@endforeach

<div class="modal fade" id="modalDeleteBarang" tabindex="-1" aria-labelledby="modalDeleteBarangLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0" style="border-radius: 16px;">
            <div class="modal-header border-bottom-0 pb-0 pt-4 px-4">
                <h5 class="modal-title fw-bold text-dark" id="modalDeleteBarangLabel">Hapus Barang</h5>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formDeleteBarang" method="POST">
                @csrf
                @method('DELETE')
                <div class="modal-body px-4 py-4 text-center">
                    <div class="mb-3">
                        <div class="d-inline-flex align-items-center justify-content-center bg-danger-subtle text-danger rounded-circle" style="width: 64px; height: 64px;">
                            <i class="bi bi-exclamation-triangle-fill fs-2"></i>
                        </div>
                    </div>
                    <h6 class="fw-bold text-dark mb-1">Apakah Anda yakin?</h6>
                    <p class="text-muted small mb-0">Barang <strong id="deleteBarangName"></strong> akan dihapus secara permanen beserta seluruh riwayat mutasinya.</p>
                </div>
                <div class="modal-footer border-top-0 pt-0 pb-4 px-4 d-flex justify-content-center gap-2">
                    <button type="button" class="btn btn-light px-4 border" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" id="btnConfirmDeleteBarang" class="btn btn-danger px-4 fw-semibold">
                        <i class="bi bi-trash3 me-1"></i>Ya, Hapus
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="modalImportBarang" tabindex="-1" aria-labelledby="modalImportBarangLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <div class="modal-header border-bottom-0 pb-0 pt-4 px-4">
                <h5 class="modal-title fw-bold text-dark" id="modalImportBarangLabel">
                    <i class="bi bi-file-earmark-excel text-success me-2"></i>Import Data Barang
                </h5>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('upt.data.barang.import') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body px-4 py-3">
                    <div class="mb-3">
                        <label for="uptBrgIdxPilihBerkasExcelXlsx" class="form-label fw-semibold small">Pilih Berkas Excel (.xlsx, .xls, .csv)</label>
                        <input id="uptBrgIdxPilihBerkasExcelXlsx" type="file" name="file" class="form-control" accept=".xlsx,.xls,.csv" required>
                    </div>
                    <div class="d-flex justify-content-between align-items-center pt-2">
                        <a href="{{ route('upt.data.barang.template') }}" class="btn btn-sm btn-outline-secondary">
                            <i class="bi bi-download me-1"></i> Unduh Template Excel
                        </a>
                    </div>
                </div>
                <div class="modal-footer border-top-0 pt-0 pb-4 px-4 d-flex justify-content-end gap-2">
                    <button type="button" class="btn btn-light px-4 border" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary px-4 fw-semibold">
                        <i class="bi bi-upload me-1"></i> Proses Import
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function openDeleteBarangModal(id, nama) {
        document.getElementById('formDeleteBarang').action = `/upt/barang/${id}`;
        document.getElementById('deleteBarangName').textContent = nama;
        new bootstrap.Modal(document.getElementById('modalDeleteBarang')).show();
    }

    // Live search & debounced submission
    document.addEventListener('DOMContentLoaded', function () {
        const inputSearch = document.getElementById('inputSearch');
        const formFilter = document.getElementById('formFilterBarang');
        let searchTimeout = null;

        if (inputSearch && formFilter) {
            inputSearch.addEventListener('input', function () {
                clearTimeout(searchTimeout);
                const term = this.value.trim().toLowerCase();

                // 1. Instant client-side filter on existing rows for 0ms visual response
                const rows = document.querySelectorAll('.modern-table tbody tr');
                let visibleCount = 0;
                rows.forEach(row => {
                    // Abaikan jika baris adalah pesan kosong
                    if (row.querySelector('td[colspan]')) return;
                    const text = row.innerText.toLowerCase();
                    if (!term || text.includes(term)) {
                        row.style.display = '';
                        visibleCount++;
                    } else {
                        row.style.display = 'none';
                    }
                });

                // 2. Debounce form submit (500ms) to sync full database pagination
                searchTimeout = setTimeout(() => {
                    formFilter.submit();
                }, 500);
            });

            // If page loaded with search query, place cursor at end of input
            if (inputSearch.value) {
                const len = inputSearch.value.length;
                inputSearch.setSelectionRange(len, len);
            }
        }
    });
</script>
@endpush
@endsection
