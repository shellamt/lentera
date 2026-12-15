@extends('layouts.admin')

@section('title', 'Data Titik PJU')

@section('content')
<div class="page-header-wrap d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3 mb-4">
    <div>
        <h1 class="page-title">Data Titik PJU</h1>
        <p class="page-desc mb-0">Sebaran Titik Penerangan Jalan Umum Kota Cirebon.</p>
    </div>
    <div class="d-flex flex-wrap align-items-center gap-2 w-100 w-sm-auto justify-content-start justify-content-sm-end">
        <a href="{{ route('upt.data.titik-pju.export') }}" class="btn btn-outline-success flex-fill flex-sm-grow-0">
            <i class="bi bi-file-earmark-excel me-1"></i> Export Excel
        </a>
        <button type="button" class="btn btn-outline-primary flex-fill flex-sm-grow-0" data-bs-toggle="modal" data-bs-target="#modalImportTitikPju">
            <i class="bi bi-upload me-1"></i> Import Excel
        </button>
        <a href="{{ route('upt.titik-pju.create') }}" class="btn btn-dishub-primary flex-fill flex-sm-grow-0">
            <i class="bi bi-plus-lg me-1"></i> Tambah Titik PJU
        </a>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

{{-- Metric Cards (2 kolom di mobile, 4 kolom di desktop) --}}
<div class="row g-2 g-sm-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card card-pju p-3 border-0 shadow-sm h-100">
            <div class="d-flex align-items-center gap-2 gap-sm-3">
                <div class="p-2 p-sm-3 rounded-3 bg-primary-subtle text-primary">
                    <i class="bi bi-lightbulb-fill fs-4 fs-sm-3"></i>
                </div>
                <div>
                    <div class="text-muted small fw-semibold text-uppercase" style="font-size: 0.7rem;">Titik PJU Aktif</div>
                    <div class="fs-5 fs-sm-4 fw-bold text-dark">{{ number_format($totalTitikPju, 0, ',', '.') }}</div>
                    <small class="text-secondary d-none d-sm-block" style="font-size: 0.72rem;">Non-APP & Ada Foto</small>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card card-pju p-3 border-0 shadow-sm h-100">
            <div class="d-flex align-items-center gap-2 gap-sm-3">
                <div class="p-2 p-sm-3 rounded-3 bg-success-subtle text-success">
                    <i class="bi bi-check-circle-fill fs-4 fs-sm-3"></i>
                </div>
                <div>
                    <div class="text-muted small fw-semibold text-uppercase" style="font-size: 0.7rem;">Kondisi Baik</div>
                    <div class="fs-5 fs-sm-4 fw-bold text-success">{{ number_format($totalBaik, 0, ',', '.') }}</div>
                    <small class="text-secondary d-none d-sm-block" style="font-size: 0.72rem;">PJU Normal</small>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card card-pju p-3 border-0 shadow-sm h-100">
            <div class="d-flex align-items-center gap-2 gap-sm-3">
                <div class="p-2 p-sm-3 rounded-3 bg-danger-subtle text-danger">
                    <i class="bi bi-exclamation-triangle-fill fs-4 fs-sm-3"></i>
                </div>
                <div>
                    <div class="text-muted small fw-semibold text-uppercase" style="font-size: 0.7rem;">Kondisi Rusak</div>
                    <div class="fs-5 fs-sm-4 fw-bold text-danger">{{ number_format($totalRusak, 0, ',', '.') }}</div>
                    <small class="text-secondary d-none d-sm-block" style="font-size: 0.72rem;">PJU Perlu Perbaikan</small>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card card-pju p-3 border-0 shadow-sm h-100">
            <div class="d-flex align-items-center gap-2 gap-sm-3">
                <div class="p-2 p-sm-3 rounded-3 bg-warning-subtle text-warning">
                    <i class="bi bi-map-fill fs-4 fs-sm-3"></i>
                </div>
                <div>
                    <div class="text-muted small fw-semibold text-uppercase" style="font-size: 0.7rem;">Cakupan</div>
                    <div class="fs-5 fs-sm-4 fw-bold text-dark">5 Kec / 22 Kel</div>
                    <small class="text-secondary d-none d-sm-block" style="font-size: 0.72rem;">Wilayah Operasional</small>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Filter Card --}}
<div class="card card-pju border-0 shadow-sm mb-4">
    <div class="card-pju-header py-3 px-3 px-sm-4 d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between gap-2">
        <h2 class="h6 fw-bold text-dark mb-0">
            <i class="bi bi-funnel me-1 text-primary"></i> Filter & Pencarian Titik PJU
        </h2>
        @if(request()->hasAny(['search', 'kecamatan', 'kelurahan', 'jenis_lampu', 'kondisi_lampu', 'kategori_tiang', 'status_foto', 'sort']) || (request('tab') && request('tab') !== 'semua'))
            <a href="{{ route('upt.titik-pju.index') }}" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-x-circle me-1"></i> Reset Filter
            </a>
        @endif
    </div>
    <div class="p-3 p-sm-4 bg-light-subtle rounded-bottom-4">
        <form id="formFilterTitik" action="{{ route('upt.titik-pju.index') }}" method="GET" class="row g-2 g-sm-3">
            <input type="hidden" name="tab" id="filterTabHidden" value="{{ $activeTab ?? 'semua' }}">

            <div class="col-12 col-md-4 col-lg-3">
                <label for="inputSearchTitik" class="form-label small fw-medium text-muted">Cari Jalan / IDPEL / No Survey / Koordinat</label>
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" id="inputSearchTitik" class="form-control border-start-0 ps-0 shadow-none" value="{{ request('search') }}" placeholder="Ketik kata kunci..." autocomplete="off">
                    @if(request('search'))
                        <a href="{{ request()->fullUrlWithQuery(['search' => null, 'page' => null]) }}" class="input-group-text bg-white border-start-0 text-muted text-decoration-none" title="Hapus kata kunci">
                            <i class="bi bi-x-circle-fill text-secondary"></i>
                        </a>
                    @endif
                </div>
            </div>

            <div class="col-6 col-md-3 col-lg-2">
                <label for="selectKecamatan" class="form-label small fw-medium text-muted">Kecamatan</label>
                <select name="kecamatan" id="selectKecamatan" class="form-select shadow-none" onchange="syncKelurahan(); this.form.submit();">
                    <option value="">Semua Kecamatan</option>
                    @foreach($kecamatanList as $kec)
                        <option value="{{ $kec }}" {{ request('kecamatan') == $kec ? 'selected' : '' }}>{{ $kec }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-6 col-md-3 col-lg-2">
                <label for="selectKelurahan" class="form-label small fw-medium text-muted">Kelurahan</label>
                <select name="kelurahan" id="selectKelurahan" class="form-select shadow-none" onchange="this.form.submit();">
                    <option value="">Semua Kelurahan</option>
                    @foreach($kelurahanList as $kel)
                        <option value="{{ $kel }}" {{ request('kelurahan') == $kel ? 'selected' : '' }}>{{ $kel }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-6 col-md-3 col-lg-2">
                <label for="selectKategoriTiang" class="form-label small fw-medium text-muted">Kategori Tiang</label>
                <select name="kategori_tiang" id="selectKategoriTiang" class="form-select shadow-none" onchange="syncFilterTab(); this.form.submit();">
                    <option value="pju" {{ ($filterInput['kategori_tiang'] ?? '') === 'pju' ? 'selected' : '' }}>Tiang Standar (PJU)</option>
                    <option value="app" {{ ($filterInput['kategori_tiang'] ?? '') === 'app' ? 'selected' : '' }}>Khusus APP</option>
                    <option value="all" {{ ($activeTab === 'master' && empty($filterInput['kategori_tiang'])) || request('kategori_tiang') === 'all' ? 'selected' : '' }}>Semua Tiang (Master)</option>
                </select>
            </div>

            <div class="col-6 col-md-3 col-lg-2">
                <label for="selectStatusFoto" class="form-label small fw-medium text-muted">Status Foto</label>
                <select name="status_foto" id="selectStatusFoto" class="form-select shadow-none" onchange="syncFilterTab(); this.form.submit();">
                    <option value="ada" {{ ($filterInput['status_foto'] ?? '') === 'ada' ? 'selected' : '' }}>Ada Foto</option>
                    <option value="tanpa" {{ ($filterInput['status_foto'] ?? '') === 'tanpa' ? 'selected' : '' }}>Tanpa Foto</option>
                    <option value="all" {{ ($activeTab === 'master' && empty($filterInput['status_foto'])) || request('status_foto') === 'all' ? 'selected' : '' }}>Semua Foto (Master)</option>
                </select>
            </div>

            <div class="col-6 col-md-3 col-lg-1">
                <label for="uptPjuIdxKondisi" class="form-label small fw-medium text-muted">Kondisi</label>
                <select id="uptPjuIdxKondisi" name="kondisi_lampu" class="form-select shadow-none" onchange="this.form.submit();">
                    <option value="">Semua</option>
                    <option value="BAIK" {{ request('kondisi_lampu') == 'BAIK' ? 'selected' : '' }}>Baik</option>
                    <option value="RUSAK" {{ request('kondisi_lampu') == 'RUSAK' ? 'selected' : '' }}>Rusak</option>
                </select>
            </div>

            <div class="col-12 d-flex flex-wrap justify-content-end gap-2 pt-2">
                <button type="submit" class="btn btn-dishub-primary px-4">
                    <i class="bi bi-filter me-1"></i> Terapkan Filter
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Data Table Card --}}
<div class="card card-pju border-0 shadow-sm mb-4">
    <div class="card-pju-header py-2.5 px-3 px-sm-4 d-flex justify-content-between align-items-center flex-wrap gap-2 border-bottom">
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <span class="fw-bold text-dark me-2 small">
                <i class="bi bi-table me-1 text-primary"></i> Daftar Titik PJU
            </span>
            <ul class="nav nav-pills gap-1">
                <li class="nav-item">
                    <a class="nav-link py-1 px-2.5 small {{ $activeTab === 'semua' ? 'active bg-primary text-white' : 'text-secondary' }}" 
                       href="{{ route('upt.titik-pju.index', array_merge(request()->except(['tab', 'kategori_tiang', 'status_foto', 'page']), ['tab' => 'semua'])) }}">
                         Titik PJU
                        
                    </a>
                </li>
            </ul>
        </div>
        <div class="d-flex align-items-center gap-2 flex-wrap text-muted small">
            <span>Menampilkan {{ $titikPjuList->firstItem() ?? 0 }} - {{ $titikPjuList->lastItem() ?? 0 }} dari {{ number_format($titikPjuList->total(), 0, ',', '.') }} data</span>
        </div>
    </div>

    {{-- Petunjuk mobile scroll --}}
    <div class="d-block d-md-none text-muted small px-3 pt-2" style="font-size: 0.75rem;">
        <i class="bi bi-arrows-expand me-1 text-primary"></i> Geser tabel ke samping untuk melihat kolom lengkap.
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0" style="min-width: 1080px; font-size: 0.85rem;">
            <thead class="table-light text-uppercase text-secondary" style="font-size: 0.74rem; letter-spacing: 0.05em;">
                <tr>
                    <th class="ps-3 ps-sm-4" style="width: 50px;">No</th>
                    <th style="width: 90px;">No Survey</th>
                    <th style="width: 110px;">Tanggal & Jam</th>
                    <th style="width: 130px;">Koordinat</th>
                    <th style="width: 220px;">Lokasi Jalan</th>
                    <th style="width: 140px;">Kel / Kec</th>
                    <th style="width: 100px;">Tiang</th>
                    <th style="width: 110px;">Lampu & Daya</th>
                    <th style="width: 80px;">Kondisi</th>
                    <th style="width: 120px;">No IDPEL / KWh</th>
                    <th class="text-center" style="width: 60px;">Foto</th>
                    <th class="text-end pe-3 pe-sm-4" style="width: 120px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($titikPjuList as $index => $item)
                    <tr>
                        <td class="ps-3 ps-sm-4 text-muted fw-semibold">{{ $titikPjuList->firstItem() + $index }}</td>
                        <td class="text-muted"><small class="fw-semibold">#{{ $item->no_survey ?? $item->id }}</small></td>
                        <td>{{ $item->tanggal ?? '-' }}</td>
                        <td>
                            @if($item->titik_koordinat)
                                @php
                                    $coord = trim($item->titik_koordinat);
                                    if (preg_match('/^(\d{1,2}\s*[A-Za-z])\s+(.+)$/', $coord, $mCoord)) {
                                        $cTop = $mCoord[1];
                                        $cBottom = $mCoord[2];
                                    } elseif (str_contains($coord, ',')) {
                                        $parts = explode(',', $coord, 2);
                                        $cTop = trim($parts[0]);
                                        $cBottom = trim($parts[1]);
                                    } elseif (strlen($coord) > 11 && str_contains($coord, ' ')) {
                                        $parts = explode(' ', $coord, 2);
                                        $cTop = trim($parts[0]);
                                        $cBottom = trim($parts[1]);
                                    } else {
                                        $cTop = $coord;
                                        $cBottom = null;
                                    }
                                @endphp
                                <a href="{{ $item->gmaps_url }}" target="_blank" class="badge bg-light text-dark border text-decoration-none fw-normal d-inline-block text-start" style="font-size: 0.72rem; font-family: 'Inter', sans-serif; padding: 3px 6px; border-radius: 4px; line-height: 1.3;" title="Buka di Google Maps">
                                    <div class="d-flex align-items-center gap-1">
                                        <i class="bi bi-geo-alt-fill text-danger" style="font-size: 0.65rem;"></i>
                                        <span>{{ $cTop }}</span>
                                    </div>
                                    @if($cBottom)
                                        <div class="text-secondary" style="font-size: 0.68rem; padding-left: 11px;">{{ $cBottom }}</div>
                                    @endif
                                </a>
                            @else
                                <span class="text-muted small">-</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('upt.titik-pju.show', $item->id) }}" class="fw-bold text-primary text-decoration-none">
                                {{ $item->nama_jalan ?? '-' }}
                            </a>
                            <div class="small text-muted" style="font-size: 0.78rem;">
                                <span>{{ $item->fungsi_jalan ?? '-' }}</span> &bull; 
                                <span>{{ $item->status_jalan ?? '-' }}</span>
                                @if($item->lebar_jalan)
                                    &bull; <span>Lbr: {{ $item->lebar_jalan }} m</span>
                                @endif
                            </div>
                        </td>
                        <td>
                            <div class="fw-semibold text-dark">{{ $item->kelurahan ?? '-' }}</div>
                            <small class="text-muted" style="font-size: 0.78rem;">Kec. {{ $item->kecamatan ?? '-' }}</small>
                        </td>
                        <td>
                            @if(strtoupper($item->jenis_tiang ?? '') === 'APP')
                                <div class="fw-bold text-dark">APP</div>
                                <small class="text-muted d-block" style="font-size: 0.75rem;">Panel PLN</small>
                            @else
                                <div class="fw-semibold text-dark">{{ $item->jenis_tiang ?? '-' }}</div>
                            @endif
                        </td>
                        <td>
                            <div class="fw-bold text-dark">{{ $item->jenis_lampu ?? '-' }}</div>
                            <small class="text-muted" style="font-size: 0.78rem;">
                                {{ $item->daya_lampu ?? ($item->kwh_total ? $item->kwh_total.' W' : '-') }}
                                ({{ $item->jumlah_lampu ?? 1 }} bh)
                            </small>
                        </td>
                        <td>
                            @if(strtoupper($item->kondisi_lampu) === 'BAIK')
                                <span class="text-success small fw-semibold" title="Kondisi Baik">
                                    <i class="bi bi-check-circle-fill me-1"></i> Baik
                                </span>
                            @elseif(strtoupper($item->kondisi_lampu) === 'RUSAK')
                                <span class="text-danger small fw-semibold" title="Kondisi Rusak">
                                    <i class="bi bi-x-circle-fill me-1"></i> Rusak
                                </span>
                            @else
                                <span class="text-secondary small">
                                    {{ $item->kondisi_lampu ?? '-' }}
                                </span>
                            @endif
                        </td>
                        <td>
                            <div class="font-monospace fw-semibold text-dark">{{ $item->no_idpel ?? '-' }}</div>
                            @if($item->kwh_total)
                                <small class="text-muted" style="font-size: 0.78rem;">KWh: {{ number_format($item->kwh_total, 2) }}</small>
                            @endif
                        </td>
                        <td class="text-center">
                            @if($item->foto_lampu)
                                <a href="{{ $item->foto_lampu }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-primary py-1 px-2" title="Lihat Foto Lampu">
                                    <i class="bi bi-image"></i>
                                </a>
                            @else
                                <span class="text-muted small">-</span>
                            @endif
                        </td>
                        <td class="text-end pe-3 pe-sm-4">
                            <div class="d-inline-flex gap-1">
                                <a href="{{ route('upt.titik-pju.show', $item->id) }}" class="btn btn-sm btn-light border text-primary py-1 px-2" title="Detail">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('upt.titik-pju.edit', $item->id) }}" class="btn btn-sm btn-light border text-secondary py-1 px-2" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <button type="button" class="btn btn-sm btn-light border text-danger py-1 px-2" title="Hapus" data-bs-toggle="modal" data-bs-target="#modalHapus{{ $item->id }}">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>

                            {{-- Modal Konfirmasi Hapus --}}
                            <div class="modal fade" id="modalHapus{{ $item->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content text-start">
                                        <div class="modal-header">
                                            <h5 class="modal-title fw-bold text-danger">
                                                <i class="bi bi-exclamation-triangle-fill me-2"></i>Hapus Titik PJU
                                            </h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <p class="mb-2">Apakah Anda yakin ingin menghapus data Titik PJU ini?</p>
                                            <div class="p-3 bg-light rounded border fw-bold text-dark mb-2">
                                                {{ $item->nama_jalan }} (ID #{{ $item->id }})
                                            </div>
                                            <small class="text-muted">No Survey: #{{ $item->no_survey ?? '-' }} &bull; Kec: {{ $item->kecamatan ?? '-' }}</small>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                                            <form action="{{ route('upt.titik-pju.destroy', $item->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">Ya, Hapus</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="12" class="text-center py-5 text-muted">
                            <i class="bi bi-inbox display-6 d-block mb-2"></i>
                            @if(request()->hasAny(['search', 'kecamatan', 'kelurahan', 'jenis_lampu', 'kondisi_lampu', 'kategori_tiang', 'status_foto']))
                                Tidak ada data titik PJU yang cocok dengan kriteria filter yang dipilih.
                                <div class="mt-2">
                                    <a href="{{ route('upt.titik-pju.index') }}" class="btn btn-sm btn-outline-secondary">
                                        <i class="bi bi-arrow-counterclockwise me-1"></i> Reset Filter
                                    </a>
                                </div>
                            @else
                                Belum ada data titik PJU.
                            @endif
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if(method_exists($titikPjuList, 'hasPages') && $titikPjuList->hasPages())
        <div class="card-footer bg-white py-3 px-3 px-sm-4 d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
            <div class="text-muted small text-center text-md-start">
                Halaman {{ $titikPjuList->currentPage() }} dari {{ $titikPjuList->lastPage() }}
            </div>
            <div class="overflow-auto w-100 w-md-auto d-flex justify-content-center justify-content-md-end">
                {{ $titikPjuList->onEachSide(1)->links('pagination::bootstrap-5') }}
            </div>
        </div>
    @endif
</div>

{{-- Modal Import Excel --}}
<div class="modal fade" id="modalImportTitikPju" tabindex="-1" aria-labelledby="modalImportTitikPjuLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <div class="modal-header border-bottom-0 pb-0 pt-4 px-4">
                <h5 class="modal-title fw-bold text-dark" id="modalImportTitikPjuLabel">
                    <i class="bi bi-file-earmark-excel text-success me-2"></i>Import Data Titik PJU
                </h5>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('upt.data.titik-pju.import') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body px-4 py-3">
                    <div class="mb-3">
                        <label for="uptPjuIdxPilihBerkasExcelXlsx" class="form-label fw-semibold small">Pilih Berkas Excel (.xlsx, .xls, .csv)</label>
                        <input id="uptPjuIdxPilihBerkasExcelXlsx" type="file" name="file" class="form-control" accept=".xlsx,.xls,.csv" required>
                    </div>
                    <div class="d-flex justify-content-between align-items-center pt-2">
                        <a href="{{ route('upt.data.titik-pju.template') }}" class="btn btn-sm btn-outline-secondary">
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

<script>
    const kecamatanMapData = @json($kecamatanOptions ?? []);

    function syncFilterTab() {
        const tabInput = document.getElementById('filterTabHidden');
        const selKat = document.getElementById('selectKategoriTiang');
        const selFoto = document.getElementById('selectStatusFoto');
        if (!tabInput || !selKat || !selFoto) return;

        const kat = selKat.value;
        const foto = selFoto.value;

        if (kat === 'app') {
            tabInput.value = 'app';
        } else if (foto === 'tanpa' && kat !== 'app') {
            tabInput.value = 'tanpa_foto';
        } else if (kat === 'all' && foto === 'all') {
            tabInput.value = 'master';
        } else {
            tabInput.value = 'semua';
        }
    }

    function syncKelurahan() {
        const kecVal = document.getElementById('selectKecamatan').value;
        const kelSelect = document.getElementById('selectKelurahan');

        kelSelect.innerHTML = '<option value="">Semua Kelurahan</option>';

        if (kecVal && kecamatanMapData[kecVal]) {
            kecamatanMapData[kecVal].forEach(kel => {
                const opt = document.createElement('option');
                opt.value = kel;
                opt.textContent = kel;
                kelSelect.appendChild(opt);
            });
        }
    }

    // Live debounced search & client-side filter
    document.addEventListener('DOMContentLoaded', function () {
        const inputSearch = document.getElementById('inputSearchTitik');
        const formFilter = document.getElementById('formFilterTitik');
        let searchTimeout = null;

        if (inputSearch && formFilter) {
            inputSearch.addEventListener('input', function () {
                clearTimeout(searchTimeout);
                const term = this.value.trim().toLowerCase();

                // Instant client-side filter on current table rows
                const rows = document.querySelectorAll('table tbody tr');
                rows.forEach(row => {
                    if (row.querySelector('td[colspan]')) return;
                    const text = row.innerText.toLowerCase();
                    row.style.display = (!term || text.includes(term)) ? '' : 'none';
                });

                // Debounce submit for database pagination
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
@endsection
