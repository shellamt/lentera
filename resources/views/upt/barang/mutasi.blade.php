@extends('layouts.admin')

@section('title', 'Barang')

@section('content')

<div class="page-header-wrap">
    <div>
        <h1 class="page-title">Mutasi Stok Suku Cadang PJU</h1>
        <p class="page-desc">Riwayat pergerakan stok Suku Cadang PJU — barang masuk dari pengadaan dan keluar dari pemakaian lapangan.</p>
    </div>
    <div class="d-flex align-items-center gap-2">
        <a href="{{ route('upt.barang.nota-dinas') }}" class="btn btn-outline-primary">
            <i class="bi bi-file-earmark-text me-1"></i> Buat Nota Dinas
        </a>
        <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalImportBarang">
            <i class="bi bi-upload me-1"></i> Import Excel
        </button>
    </div>
</div>

<div class="row g-3 mb-3">
    @foreach([
        ['label' => 'Total Jenis Barang', 'value' => $ringkasan['total'], 'icon' => 'bi-box-seam', 'class' => 'primary'],
        ['label' => 'Stok Tersedia', 'value' => $ringkasan['tersedia'], 'icon' => 'bi-check-circle', 'class' => 'success'],
        ['label' => 'Stok Menipis', 'value' => $ringkasan['menipis'], 'icon' => 'bi-exclamation-triangle', 'class' => 'warning'],
        ['label' => 'Stok Habis', 'value' => $ringkasan['habis'], 'icon' => 'bi-x-circle', 'class' => 'danger'],
    ] as $card)
        <div class="col-6 col-xl-3">
            <div class="card card-pju h-100 border-start border-4 border-{{ $card['class'] }} shadow-sm">
                <div class="card-body d-flex align-items-center justify-content-between p-3">
                    <div>
                        <div class="text-muted fw-semibold" style="font-size: 0.8rem;">{{ $card['label'] }}</div>
                        <div class="fs-4 fw-bold text-dark lh-1 mt-1">{{ $card['value'] }}</div>
                    </div>
                    <div class="bg-{{ $card['class'] }} bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                        <i class="bi {{ $card['icon'] }} fs-4 text-{{ $card['class'] }}"></i>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>

@if($barangHabis->count() > 0)
<div class="alert alert-danger d-flex align-items-center gap-3 border-0 border-start border-danger border-4 shadow-sm mb-4" role="alert">
    <i class="bi bi-exclamation-triangle-fill fs-4 text-danger"></i>
    <div>
        <h6 class="alert-heading fw-bold mb-1" style="font-size: 0.9rem;">Ada {{ $barangHabis->count() }} Barang Habis!</h6>
        <p class="mb-0 text-muted" style="font-size: 0.8rem;">
            @foreach($barangHabis->take(3) as $bh)
                <span class="fw-semibold text-danger">{{ $bh->nama_barang }}</span>{{ !$loop->last ? ', ' : '' }}
            @endforeach
            @if($barangHabis->count() > 3)
                dan <span class="fw-semibold text-danger">{{ $barangHabis->count() - 3 }} lainnya</span>
            @endif
            kosong. Segera catat barang masuk.
        </p>
    </div>
</div>
@endif

<div class="card card-pju mb-0" style="border-bottom-left-radius: 0; border-bottom-right-radius: 0; border-bottom: none; box-shadow: none; border: 1px solid rgba(0,0,0,0.1); border-bottom: 0;">
    <div class="px-3 pt-3 pb-0">
        <ul class="nav nav-tabs border-0 gap-2" id="mutasiTab" role="tablist">
            <li class="nav-item" role="presentation">
                <a href="{{ request()->fullUrlWithQuery(['tab' => 'masuk', 'pg_masuk' => null, 'pg_keluar' => null]) }}"
                   class="nav-link fw-semibold px-4 py-2 {{ $activeTab === 'masuk' ? 'active bg-white text-primary border-bottom-0' : 'text-muted bg-light border-bottom-0' }}"
                   style="border-radius: 5px 5px 0 0; font-size: 12px; border: 1px solid rgba(0,0,0,0.1);">
                    <i class="bi bi-box-arrow-in-down me-1"></i> Barang Masuk
                </a>
            </li>
            <li class="nav-item" role="presentation">
                <a href="{{ request()->fullUrlWithQuery(['tab' => 'keluar', 'pg_masuk' => null, 'pg_keluar' => null]) }}"
                   class="nav-link fw-semibold px-4 py-2 {{ $activeTab === 'keluar' ? 'active bg-white text-danger border-bottom-0' : 'text-muted bg-light border-bottom-0' }}"
                   style="border-radius: 5px 5px 0 0; font-size: 12px; border: 1px solid rgba(0,0,0,0.1);">
                    <i class="bi bi-box-arrow-up me-1"></i> Barang Keluar
                </a>
            </li>
        </ul>
    </div>
</div>

@if($activeTab === 'masuk')
<div class="card card-pju" style="border-top-left-radius: 0; border-top-right-radius: 0;">

    
    <div class="card-pju-header py-3 px-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <h2 class="h6 fw-bold text-dark mb-1"><i class="bi bi-box-arrow-in-down text-success me-2"></i>Riwayat Barang Masuk</h2>
            <span class="text-muted small">Stok yang diterima dari pengadaan atau penambahan manual</span>
        </div>
        <button type="button" class="btn btn-dishub-primary" data-bs-toggle="modal" data-bs-target="#modalBarangMasuk">
            <i class="bi bi-plus-lg me-1"></i> Catat Barang Masuk
        </button>
    </div>

    
    <div class="px-4 py-3 border-bottom bg-light-subtle">
        <form action="{{ route('upt.mutasi-barang.index') }}" method="GET" class="row g-2 align-items-end">
            <input type="hidden" name="tab" value="masuk">
            <div class="col-md-4">
                <label for="uptMutasiFilterBarang" class="form-label small fw-semibold text-muted mb-1">Filter Barang</label>
                <select id="uptMutasiFilterBarang" name="barang_id_masuk" class="form-select form-select-sm shadow-none">
                    <option value="">Semua Barang</option>
                    @foreach($barangs as $b)
                        <option value="{{ $b->id }}" {{ request('barang_id_masuk') == $b->id ? 'selected' : '' }}>
                            {{ $b->nama_barang }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label for="uptMutasiPeriodeBulan" class="form-label small fw-semibold text-muted mb-1">Periode Bulan</label>
                <select id="uptMutasiPeriodeBulan" name="bulan_masuk" class="form-select form-select-sm shadow-none">
                    <option value="">Semua Bulan</option>
                    @foreach([
                        '12' => 'Desember', '11' => 'November', '10' => 'Oktober',
                        '09' => 'September', '08' => 'Agustus', '07' => 'Juli',
                        '06' => 'Juni', '05' => 'Mei', '04' => 'April',
                        '03' => 'Maret', '02' => 'Februari', '01' => 'Januari'
                    ] as $val => $name)
                        <option value="{{ $val }}" {{ request('bulan_masuk') == $val ? 'selected' : '' }}>{{ $name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label for="uptMutasiPeriodeTahun" class="form-label small fw-semibold text-muted mb-1">Periode Tahun</label>
                <select id="uptMutasiPeriodeTahun" name="tahun_masuk" class="form-select form-select-sm shadow-none">
                    <option value="">Semua Tahun</option>
                    @for($i = date('Y'); $i >= 2020; $i--)
                        <option value="{{ $i }}" {{ request('tahun_masuk') == $i ? 'selected' : '' }}>{{ $i }}</option>
                    @endfor
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-sm btn-dishub-primary flex-grow-1"><i class="bi bi-funnel me-1"></i>Filter</button>
                <a href="{{ route('upt.mutasi-barang.index', ['tab' => 'masuk']) }}" class="btn btn-sm btn-dishub-secondary"><i class="bi bi-arrow-counterclockwise"></i></a>
            </div>
        </form>
    </div>

    
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0" style="font-size: 0.8rem;">
            <thead>
                <tr>
                    <th class="ps-4 py-3" style="width: 50px;">No</th>
                    <th class="py-3">Tanggal</th>
                    <th class="py-3">No. Nota Dinas</th>
                    <th class="py-3">Barang</th>
                    <th class="py-3 text-center">Jumlah</th>
                    <th class="py-3">Pendanaan</th>
                    <th class="py-3">Penyedia</th>
                    <th class="py-3">Keterangan</th>
                    <th class="text-end pe-4 py-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($masukList as $m)
                    <tr>
                        <td class="ps-4 py-3 text-muted fw-semibold">{{ $masukList->firstItem() + $loop->index }}</td>
                        <td class="py-3 text-muted" style="white-space: nowrap;">
                            {{ $m->tanggal->translatedFormat('d M Y') }}
                        </td>
                        <td class="py-3 text-secondary font-monospace">
                            {{ $m->no_nota_dinas ?: '—' }}
                        </td>
                        <td class="py-3 fw-semibold text-dark">{{ $m->barang->nama_barang ?? '-' }}</td>
                        <td class="py-3 text-center fw-bold text-success">
                            {{ number_format($m->jumlah, 0, ',', '.') }} {{ $m->barang->satuan ?? '' }}
                        </td>
                        <td class="py-3 fw-semibold text-dark">
                            {{ strtoupper($m->barang->sumber ?? $m->sumber ?? 'APBD') }}
                        </td>
                        <td class="py-3 text-secondary">
                            {{ $m->barang->supplier ?: ($m->supplier ?: '—') }}
                        </td>
                        <td class="py-3 text-muted small">{{ $m->keterangan ?? '—' }}</td>
                        <td class="text-end pe-4 py-3">
                            <div class="d-inline-flex gap-1">
                                <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalEditMasuk{{ $m->id }}" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-danger" title="Hapus"
                                    onclick="openDeleteMasukModal({{ $m->id }}, '{{ addslashes($m->barang->nama_barang ?? 'Barang') }}', '{{ number_format($m->jumlah, 0, ',', '.') }} {{ $m->barang->satuan ?? '' }}')">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">
                            <i class="bi bi-inbox fs-2 d-block mb-2 opacity-25"></i>
                            Belum ada riwayat barang masuk.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($masukList->hasPages())
        <div class="p-3 border-top">
            {{ $masukList->onEachSide(1)->appends(request()->query())->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>

@else
<div class="card card-pju" style="border-top-left-radius: 0; border-top-right-radius: 0;">

    
    <div class="card-pju-header py-3 px-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <h2 class="h6 fw-bold text-dark mb-1"><i class="bi bi-box-arrow-up text-danger me-2"></i>Riwayat Barang Keluar</h2>
            <span class="text-muted small">Otomatis tercatat saat teknisi submit Laporan Pengerjaan yang memakai material (Urut Periode Terbaru)</span>
        </div>
    </div>

    
    <div class="px-4 py-3 border-bottom bg-light-subtle">
        <form action="{{ route('upt.mutasi-barang.index') }}" method="GET" class="row g-2 align-items-end">
            <input type="hidden" name="tab" value="keluar">
            <div class="col-md-4">
                <label for="uptMutasiFilterBarang2" class="form-label small fw-semibold text-muted mb-1">Filter Barang</label>
                <select id="uptMutasiFilterBarang2" name="barang_id_keluar" class="form-select form-select-sm shadow-none">
                    <option value="">Semua Barang</option>
                    @foreach($barangs as $b)
                        <option value="{{ $b->id }}" {{ request('barang_id_keluar') == $b->id ? 'selected' : '' }}>
                            {{ $b->nama_barang }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label for="uptMutasiPeriodeBulan2" class="form-label small fw-semibold text-muted mb-1">Periode Bulan</label>
                <select id="uptMutasiPeriodeBulan2" name="bulan_keluar" class="form-select form-select-sm shadow-none">
                    <option value="">Semua Bulan</option>
                    @foreach([
                        '12' => 'Desember', '11' => 'November', '10' => 'Oktober',
                        '09' => 'September', '08' => 'Agustus', '07' => 'Juli',
                        '06' => 'Juni', '05' => 'Mei', '04' => 'April',
                        '03' => 'Maret', '02' => 'Februari', '01' => 'Januari'
                    ] as $val => $name)
                        <option value="{{ $val }}" {{ request('bulan_keluar') == $val ? 'selected' : '' }}>{{ $name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label for="uptMutasiPeriodeTahun2" class="form-label small fw-semibold text-muted mb-1">Periode Tahun</label>
                <select id="uptMutasiPeriodeTahun2" name="tahun_keluar" class="form-select form-select-sm shadow-none">
                    <option value="">Semua Tahun</option>
                    @for($i = date('Y'); $i >= 2020; $i--)
                        <option value="{{ $i }}" {{ request('tahun_keluar') == $i ? 'selected' : '' }}>{{ $i }}</option>
                    @endfor
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-sm btn-dishub-primary flex-grow-1"><i class="bi bi-funnel me-1"></i>Filter</button>
                <a href="{{ route('upt.mutasi-barang.index', ['tab' => 'keluar']) }}" class="btn btn-sm btn-dishub-secondary"><i class="bi bi-arrow-counterclockwise"></i></a>
            </div>
        </form>
    </div>

    
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0" style="font-size: 0.8rem;">
            <thead>
                <tr>
                    <th class="ps-4 py-3" style="width: 50px;">No</th>
                    <th class="py-3">Tanggal</th>
                    <th class="py-3">Barang</th>
                    <th class="py-3 text-center">Jumlah Keluar</th>
                    <th class="py-3">Teknisi</th>
                    <th class="py-3">Surat Tugas</th>
                    <th class="py-3">Keterangan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($keluarList as $m)
                    @php
                        $laporan   = $m->laporanPengerjaan;
                        $teknisi   = $laporan?->teknisi?->user;
                        $suratTugas = $laporan?->suratTugas;
                    @endphp
                    <tr>
                        <td class="ps-4 py-3 text-muted fw-semibold">{{ $keluarList->firstItem() + $loop->index }}</td>
                        <td class="py-3 text-muted" style="white-space: nowrap;">
                            {{ $m->tanggal->translatedFormat('d M Y') }}
                        </td>
                        <td class="py-3 fw-semibold text-dark">{{ $m->barang->nama_barang ?? '-' }}</td>
                        <td class="py-3 text-center fw-bold text-danger">
                            −{{ number_format($m->jumlah, 0, ',', '.') }} {{ $m->barang->satuan ?? '' }}
                        </td>
                        <td class="py-3">
                            @if($teknisi)
                                <div class="d-flex align-items-center gap-2">
                                    <div class="d-flex align-items-center justify-content-center bg-primary rounded-circle text-white flex-shrink-0"
                                         style="width: 28px; height: 28px; font-size: 0.72rem; font-weight: 700;">
                                        {{ strtoupper(substr($teknisi->name, 0, 1)) }}
                                    </div>
                                    <span class="fw-semibold text-dark">{{ $teknisi->name }}</span>
                                </div>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td class="py-3">
                            @if($suratTugas)
                                <a href="{{ route('upt.surat-tugas.show', $suratTugas->id) }}"
                                   class="badge bg-primary-subtle text-primary border border-primary-subtle text-decoration-none"
                                   title="{{ $suratTugas->nomor_surat }}">
                                    <i class="bi bi-file-earmark-text me-1"></i>
                                    {{ Str::limit($suratTugas->nomor_surat, 22) }}
                                </a>
                            @else
                                <span class="text-muted small">—</span>
                            @endif
                        </td>
                        <td class="py-3 text-muted small">{{ $m->keterangan ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="bi bi-box-arrow-up fs-2 d-block mb-2 opacity-25"></i>
                            Belum ada riwayat barang keluar.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($keluarList->hasPages())
        <div class="p-3 border-top">
            {{ $keluarList->onEachSide(1)->appends(request()->query())->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endif

<div class="modal fade" id="modalBarangMasuk" tabindex="-1" aria-labelledby="modalBarangMasukLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0" style="border-radius: 16px;">
            <form action="{{ route('upt.mutasi-barang.masuk') }}" method="POST">
                @csrf
                <div class="modal-header border-bottom-0 pb-0 pt-4 px-4">
                    <h5 class="modal-title fw-bold text-dark" id="modalBarangMasukLabel">
                        <i class="bi bi-box-arrow-in-down text-success me-2"></i>Catat Barang Masuk
                    </h5>
                    <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body px-4 py-3">
                    <div class="mb-3">
                        <label for="selectBarangMasuk" class="form-label small fw-semibold">Pilih Barang <span class="text-danger">*</span></label>
                        <select name="barang_id" id="selectBarangMasuk" class="form-select shadow-none" required>
                            <option value="">— Pilih Barang —</option>
                            @foreach($barangs as $b)
                                <option value="{{ $b->id }}"
                                    data-sumber="{{ $b->sumber ?? 'APBD' }}"
                                    data-supplier="{{ $b->supplier ?? '' }}">
                                    {{ $b->nama_barang }} (Stok: {{ $b->stok_saat_ini }} {{ $b->satuan }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <label for="uptMutasiJumlah" class="form-label small fw-semibold">Jumlah <span class="text-danger">*</span></label>
                            <input id="uptMutasiJumlah" type="number" step="1" min="1" name="jumlah" class="form-control shadow-none" placeholder="0" required>
                        </div>
                        <div class="col-6">
                            <label for="uptMutasiTanggal" class="form-label small fw-semibold">Tanggal <span class="text-danger">*</span></label>
                            <input id="uptMutasiTanggal" type="date" name="tanggal" class="form-control shadow-none" value="{{ date('Y-m-d') }}" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="inputNotaDinasMasuk" class="form-label small fw-semibold">Nomor Nota Dinas <span class="text-muted fw-normal">(Dasar Permintaan ke Bima)</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light text-muted"><i class="bi bi-file-earmark-text"></i></span>
                            <input type="text" name="no_nota_dinas" id="inputNotaDinasMasuk" class="form-control shadow-none" placeholder="Contoh: ND/024/UPT-PJU/2026">
                        </div>
                        <div class="form-text">Nomor Nota Dinas resmi permohonan material ke Kantor Bima.</div>
                    </div>
                    <div class="mb-3">
                        <label for="selectSumberMasuk" class="form-label small fw-semibold">Sumber Dana <span class="text-danger">*</span></label>
                        <select name="sumber" id="selectSumberMasuk" class="form-select shadow-none" required>
                            <option value="APBD" selected>APBD</option>
                            <option value="POKIR">POKIR</option>
                        </select>
                    </div>
                    <div class="mb-3" id="wrapperSupplierMasuk">
                        <label for="inputSupplierMasuk" class="form-label small fw-semibold">Penyedia</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light text-muted"><i class="bi bi-building"></i></span>
                            <input type="text" name="supplier" id="inputSupplierMasuk" class="form-control shadow-none" placeholder="Contoh: PT. Sumber Cahaya, CV. Mandiri Jaya, dll.">
                        </div>
                    </div>
                    <div class="mb-1">
                        <label for="uptMutasiKeterangan" class="form-label small fw-semibold">Keterangan</label>
                        <textarea id="uptMutasiKeterangan" name="keterangan" class="form-control shadow-none" rows="2" placeholder="Catatan tambahan..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-top-0 px-4 pb-4 pt-2 d-flex gap-2 justify-content-end">
                    <button type="button" class="btn btn-light border px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-dishub-primary px-4">
                        <i class="bi bi-save me-1"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@foreach($masukList as $m)
<div class="modal fade" id="modalEditMasuk{{ $m->id }}" tabindex="-1" aria-labelledby="modalEditMasukLabel{{ $m->id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0" style="border-radius: 16px;">
            <div class="modal-header border-bottom-0 pb-0 pt-4 px-4">
                <h5 class="modal-title fw-bold text-dark" id="modalEditMasukLabel{{ $m->id }}">
                    <i class="bi bi-pencil-square text-primary me-2"></i>Edit Riwayat Barang Masuk
                </h5>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('upt.mutasi-barang.update', $m->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body px-4 pt-3 pb-0">
                    <div class="mb-3">
                        <label for="uptMutasiBarangMaterial_{{ $m->id }}" class="form-label small fw-semibold">Barang / Material <span class="text-danger">*</span></label>
                        <select id="uptMutasiBarangMaterial_{{ $m->id }}" name="barang_id" class="form-select shadow-none" required>
                            @foreach($barangs as $b)
                                <option value="{{ $b->id }}" {{ $m->barang_id == $b->id ? 'selected' : '' }}>
                                    {{ $b->nama_barang }} (Stok: {{ $b->stok_saat_ini }} {{ $b->satuan }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <label for="uptMutasiJumlah_{{ $m->id }}" class="form-label small fw-semibold">Jumlah <span class="text-danger">*</span></label>
                            <input id="uptMutasiJumlah_{{ $m->id }}" type="number" step="any" min="0.01" name="jumlah" class="form-control shadow-none" value="{{ (float)$m->jumlah == (int)$m->jumlah ? (int)$m->jumlah : $m->jumlah }}" required>
                        </div>
                        <div class="col-6">
                            <label for="uptMutasiTanggal_{{ $m->id }}" class="form-label small fw-semibold">Tanggal <span class="text-danger">*</span></label>
                            <input id="uptMutasiTanggal_{{ $m->id }}" type="date" name="tanggal" class="form-control shadow-none" value="{{ $m->tanggal ? $m->tanggal->format('Y-m-d') : '' }}" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="uptMutasiNomorNotaDinasDasar_{{ $m->id }}" class="form-label small fw-semibold">Nomor Nota Dinas <span class="text-muted fw-normal">(Dasar Permintaan ke Bima)</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light text-muted"><i class="bi bi-file-earmark-text"></i></span>
                            <input id="uptMutasiNomorNotaDinasDasar_{{ $m->id }}" type="text" name="no_nota_dinas" class="form-control shadow-none" value="{{ $m->no_nota_dinas }}" placeholder="Contoh: ND/024/UPT-PJU/2026">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="uptMutasiSumberDana_{{ $m->id }}" class="form-label small fw-semibold">Sumber Dana <span class="text-danger">*</span></label>
                        <select id="uptMutasiSumberDana_{{ $m->id }}" name="sumber" class="form-select shadow-none" required>
                            <option value="APBD" {{ strtoupper($m->sumber) === 'APBD' || $m->sumber === 'pengadaan' ? 'selected' : '' }}>APBD</option>
                            <option value="POKIR" {{ strtoupper($m->sumber) === 'POKIR' ? 'selected' : '' }}>POKIR</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="uptMutasiPenyedia_{{ $m->id }}" class="form-label small fw-semibold">Penyedia</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light text-muted"><i class="bi bi-building"></i></span>
                            <input id="uptMutasiPenyedia_{{ $m->id }}" type="text" name="supplier" class="form-control shadow-none" value="{{ $m->supplier }}" placeholder="Contoh: PT. Sumber Cahaya, CV. Mandiri Jaya, dll.">
                        </div>
                    </div>
                    <div class="mb-1">
                        <label for="uptMutasiKeterangan_{{ $m->id }}" class="form-label small fw-semibold">Keterangan</label>
                        <textarea id="uptMutasiKeterangan_{{ $m->id }}" name="keterangan" class="form-control shadow-none" rows="2" placeholder="Catatan tambahan...">{{ $m->keterangan }}</textarea>
                    </div>
                </div>
                <div class="modal-footer border-top-0 px-4 pb-4 pt-3 d-flex gap-2 justify-content-end">
                    <button type="button" class="btn btn-light border px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-dishub-primary px-4">
                        <i class="bi bi-save me-1"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach

<div class="modal fade" id="modalDeleteMasuk" tabindex="-1" aria-labelledby="modalDeleteMasukLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0" style="border-radius: 16px;">
            <div class="modal-header border-bottom-0 pb-0 pt-4 px-4">
                <h5 class="modal-title fw-bold text-dark" id="modalDeleteMasukLabel">Hapus Riwayat Masuk</h5>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formDeleteMasuk" method="POST">
                @csrf
                @method('DELETE')
                <div class="modal-body px-4 py-4 text-center">
                    <div class="mb-3">
                        <div class="d-inline-flex align-items-center justify-content-center bg-danger-subtle text-danger rounded-circle" style="width: 64px; height: 64px;">
                            <i class="bi bi-exclamation-triangle-fill fs-2"></i>
                        </div>
                    </div>
                    <h6 class="fw-bold text-dark mb-1">Apakah Anda yakin?</h6>
                    <p class="text-muted small mb-0">Riwayat barang masuk untuk <strong id="deleteMasukNama"></strong> sejumlah <strong id="deleteMasukJumlah"></strong> akan dihapus dan stok barang akan berkurang.</p>
                </div>
                <div class="modal-footer border-top-0 pt-0 pb-4 px-4 d-flex justify-content-center gap-2">
                    <button type="button" class="btn btn-light px-4 border" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger px-4 fw-semibold">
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
                        <label for="uptMutasiPilihBerkasExcelXlsx" class="form-label fw-semibold small">Pilih Berkas Excel (.xlsx, .xls, .csv)</label>
                        <input id="uptMutasiPilihBerkasExcelXlsx" type="file" name="file" class="form-control" accept=".xlsx,.xls,.csv" required>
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
    function openDeleteMasukModal(id, nama, jumlah) {
        document.getElementById('formDeleteMasuk').action = `/upt/mutasi-barang/${id}`;
        document.getElementById('deleteMasukNama').textContent = nama;
        document.getElementById('deleteMasukJumlah').textContent = jumlah;
        new bootstrap.Modal(document.getElementById('modalDeleteMasuk')).show();
    }

    document.addEventListener('DOMContentLoaded', function () {
        const selectBarang = document.getElementById('selectBarangMasuk');
        const selectSumber = document.getElementById('selectSumberMasuk');
        const wrapperSupplier = document.getElementById('wrapperSupplierMasuk');
        const inputSupplier = document.getElementById('inputSupplierMasuk');

        function updateSupplierVisibility() {
            if (!selectSumber || !wrapperSupplier) return;
            wrapperSupplier.style.display = 'block';
            if (inputSupplier && !inputSupplier.value) {
                inputSupplier.placeholder = 'Contoh: PT. Sumber Cahaya, CV. Mandiri Jaya, dll.';
            }
        }

        if (selectBarang) {
            selectBarang.addEventListener('change', function () {
                const opt = this.options[this.selectedIndex];
                if (opt && opt.value) {
                    const defaultSumber = opt.getAttribute('data-sumber') || 'APBD';
                    const defaultSupplier = opt.getAttribute('data-supplier') || '';

                    if (selectSumber) {
                        selectSumber.value = defaultSumber;
                    }
                    if (inputSupplier) {
                        inputSupplier.value = defaultSupplier;
                    }
                    updateSupplierVisibility();
                }
            });
        }

        if (selectSumber) {
            selectSumber.addEventListener('change', updateSupplierVisibility);
            updateSupplierVisibility();
        }
    });
</script>
@endpush

@endsection
