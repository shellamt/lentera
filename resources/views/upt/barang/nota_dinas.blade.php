@extends('layouts.admin')

@section('title', 'Buat Nota Dinas Permintaan Barang')

@section('content')
<div class="page-header-wrap mb-4">
    <div>
        <div class="d-flex align-items-center gap-2 mb-1">
            <a href="{{ route('upt.barang.index') }}" class="btn btn-sm btn-light border text-muted"><i class="bi bi-arrow-left me-1"></i> Kembali</a>
            <span class="text-muted">/</span>
            <span class="text-primary fw-semibold small">Nota Dinas</span>
        </div>
        <h1 class="page-title">{{ $editingPengadaan ? 'Revisi & Ajukan Ulang Nota Dinas' : 'Buat Nota Dinas Permintaan Barang' }}</h1>
        <p class="page-desc">Surat permintaan Barang dari UPT PJU &mdash; dapat diajukan ke Kepala UPT untuk mendapatkan ACC.</p>
    </div>
    @if($editingPengadaan)
        <div>
            <a href="{{ route('upt.barang.nota-dinas') }}" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-x-circle me-1"></i> Batal Edit / Buat Baru
            </a>
        </div>
    @endif
</div>

@if($editingPengadaan && $editingPengadaan->status === 'revisi')
<div class="alert alert-warning border-0 border-start border-warning border-4 shadow-sm mb-4" role="alert">
    <div class="d-flex align-items-start gap-2">
        <i class="bi bi-exclamation-circle-fill fs-5 text-warning-emphasis mt-1"></i>
        <div>
            <div class="fw-bold text-dark">Nota Dinas Ini Memerlukan Revisi dari Kepala UPT</div>
            <div class="small text-muted mb-1">Nomor: <strong>{{ $editingPengadaan->nomor_surat }}</strong></div>
            <div class="p-2 bg-white rounded border small text-dark">
                <strong>Catatan Kepala UPT:</strong> {{ $editingPengadaan->catatan_kepala_upt ?: '-' }}
            </div>
        </div>
    </div>
</div>
@endif

@if(session('error'))
<div class="alert alert-danger alert-dismissible fade show border-0 border-start border-danger border-4 shadow-sm mb-4" role="alert">
    <div class="d-flex align-items-center gap-2">
        <i class="bi bi-exclamation-triangle-fill fs-5 text-danger"></i>
        <div>{{ session('error') }}</div>
    </div>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

@php
    $defFormat = old('format_dokumen', $editingPengadaan->format_dokumen ?? 'manual');
    $defSifat  = old('sifat', $editingPengadaan->sifat ?? 'Biasa');
@endphp

<form action="{{ route('upt.barang.nota-dinas.cetak') }}" method="POST" target="_blank">
    @csrf
    @if($editingPengadaan)
        <input type="hidden" name="pengadaan_id" value="{{ $editingPengadaan->id }}">
    @endif

    <div class="card card-pju mb-4">
        <div class="card-pju-header py-3 px-4 bg-light-subtle">
            <h2 class="h6 fw-bold text-dark mb-0"><i class="bi bi-file-earmark-text text-primary me-2"></i>Informasi Surat Nota Dinas</h2>
        </div>
        <div class="card-body p-4">
            <div class="row g-3">
                <div class="col-12">
                    <div class="form-label small fw-bold text-muted d-block">Format Penomoran & Tanda Tangan Dokumen</div>
                    <div class="btn-group" role="group" aria-label="Format Dokumen">
                        <input type="radio" class="btn-check" name="format_dokumen" id="formatManual" value="manual" autocomplete="off" {{ $defFormat === 'manual' ? 'checked' : '' }}>
                        <label class="btn btn-outline-primary btn-sm px-3 fw-semibold" for="formatManual">
                            <i class="bi bi-pencil-square me-1"></i> Format Manual
                        </label>

                        <input type="radio" class="btn-check" name="format_dokumen" id="formatSrikandi" value="srikandi" autocomplete="off" {{ $defFormat === 'srikandi' ? 'checked' : '' }}>
                        <label class="btn btn-outline-primary btn-sm px-3 fw-semibold" for="formatSrikandi">
                            <i class="bi bi-qr-code me-1"></i> Format SRIKANDI 
                        </label>
                    </div>
                </div>
                <div class="col-md-4">
                    <label for="inputNomorNota" class="form-label small fw-bold text-muted">Nomor Nota Dinas</label>
                    <input type="text" name="nomor_nota" id="inputNomorNota" class="form-control manual-only-field" value="{{ old('nomor_nota', $editingPengadaan->nomor_surat ?? $nomorOtomatis) }}" placeholder="Nomor Nota Dinas">
                    <div class="form-text" style="font-size: 0.72rem;">Pada mode SRIKANDI otomatis menjadi <code>${nomor_naskah}</code>.</div>
                </div>
                <div class="col-md-4">
                    <label for="inputTanggalNota" class="form-label small fw-bold text-muted">Tanggal Surat <span class="text-danger">*</span></label>
                    <input type="date" name="tanggal_nota" id="inputTanggalNota" class="form-control manual-only-field" value="{{ old('tanggal_nota', $editingPengadaan?->tanggal?->format('Y-m-d') ?? date('Y-m-d')) }}" required>
                </div>
                <div class="col-md-4">
                    <label for="uptNdSifatSurat" class="form-label small fw-bold text-muted">Sifat Surat</label>
                    <select id="uptNdSifatSurat" name="sifat" class="form-select">
                        <option value="Biasa" {{ $defSifat === 'Biasa' ? 'selected' : '' }}>Biasa</option>
                        <option value="Penting" {{ $defSifat === 'Penting' ? 'selected' : '' }}>Penting</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label for="uptNdKepadaYth" class="form-label small fw-bold text-muted">Kepada Yth. <span class="text-danger">*</span></label>
                    <input id="uptNdKepadaYth" type="text" name="kepada" class="form-control" value="{{ old('kepada', $editingPengadaan->kepada ?? 'Kepala Dinas Perhubungan Kota Cirebon') }}" required>
                </div>
                <div class="col-md-6">
                    <label for="uptNdDari" class="form-label small fw-bold text-muted">Dari <span class="text-danger">*</span></label>
                    <input id="uptNdDari" type="text" name="dari" class="form-control manual-only-field" value="{{ old('dari', $editingPengadaan->dari ?? 'Kepala UPT Penerangan Jalan Umum') }}" required>
                    <div class="form-text" style="font-size: 0.72rem;">Pada mode SRIKANDI otomatis menjadi <code>${nama_pengirim}</code>.</div>
                </div>
                <div class="col-md-12">
                    <label for="uptNdPerihal" class="form-label small fw-bold text-muted">Perihal <span class="text-danger">*</span></label>
                    <input id="uptNdPerihal" type="text" name="perihal" class="form-control" value="{{ old('perihal', $editingPengadaan->perihal ?? 'Permohonan Pengambilan Material / Suku Cadang Lampu PJU') }}" required>
                </div>
                <div class="col-md-12">
                    <label for="uptNdDasarCatatanPermohonan" class="form-label small fw-bold text-muted">Dasar / Catatan Permohonan</label>
                    <textarea id="uptNdDasarCatatanPermohonan" name="alasan" class="form-control" rows="2" placeholder="Contoh: Sehubungan dengan banyaknya lampu PJU padam hasil laporan masyarakat dan penugasan teknisi di lapangan, bersama ini kami memohon pengeluaran material suku cadang berikut dari Kantor Bima untuk disimpan di Gudang UPT PJU:">{{ old('alasan', $editingPengadaan->keterangan ?? 'Sehubungan dengan tingginya intensitas perbaikan lampu penerangan jalan umum di Kota Cirebon dan persediaan di Gudang UPT menipis, bersama ini kami mengajukan permohonan material suku cadang PJU dari Kantor Bima sebagai berikut:') }}</textarea>
                </div>
                <div class="col-md-6">
                    <label for="uptNdJabatanPenandatangan" class="form-label small fw-bold text-muted">Jabatan Penandatangan</label>
                    <input id="uptNdJabatanPenandatangan" type="text" name="jabatan_kepala_upt" class="form-control manual-only-field" value="{{ old('jabatan_kepala_upt', $editingPengadaan->jabatan_kepala_upt ?? 'Kepala UPT Penerangan Jalan Umum Dinas Perhubungan Kota Cirebon') }}" placeholder="Jabatan pengirim">
                </div>
                <div class="col-md-6">
                    <label for="uptNdNamaPejabatPenandatangan" class="form-label small fw-bold text-muted">Nama Pejabat Penandatangan</label>
                    <input id="uptNdNamaPejabatPenandatangan" type="text" name="nama_kepala_upt" class="form-control manual-only-field" value="{{ old('nama_kepala_upt', $editingPengadaan->nama_kepala_upt ?? 'SURYA AGUNG HERMAWAN, ST., MT') }}" placeholder="Kosongkan jika tanpa nama">
                </div>
                <div class="col-md-6">
                    <label for="uptNdPangkatGolongan" class="form-label small fw-bold text-muted">Pangkat / Golongan</label>
                    <input id="uptNdPangkatGolongan" type="text" name="pangkat_kepala_upt" class="form-control manual-only-field" value="{{ old('pangkat_kepala_upt', $editingPengadaan->pangkat_kepala_upt ?? 'Pembina IV/a') }}" placeholder="Contoh: Pembina IV/a">
                </div>
                <div class="col-md-6">
                    <label for="uptNdNipPejabatPenandatangan" class="form-label small fw-bold text-muted">NIP Pejabat Penandatangan</label>
                    <input id="uptNdNipPejabatPenandatangan" type="text" name="nip_kepala_upt" class="form-control manual-only-field" value="{{ old('nip_kepala_upt', $editingPengadaan->nip_kepala_upt ?? '19770421 201001 1 004') }}" placeholder="Kosongkan jika tanpa NIP">
                </div>
            </div>
        </div>
    </div>

    <div class="card card-pju mb-4">
        <div class="card-pju-header py-3 px-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div>
                    <h2 class="h6 fw-bold text-dark mb-1"><i class="bi bi-box-seam text-primary me-2"></i>Daftar Barang yang Diminta</h2>
                    <span class="text-muted small">Centang barang yang akan diajukan ke Bima dan masukkan jumlah yang diminta.</span>
                </div>
                <div class="btn-group btn-group-sm" role="group">
                    <button type="button" class="btn btn-outline-secondary active filter-btn" data-filter="all">Semua (<span id="badgeTotalAll">0</span>)</button>
                    <button type="button" class="btn btn-outline-primary filter-btn" data-filter="selected">Dipilih (<span id="badgeSelectedFilter">0</span>)</button>
                    <button type="button" class="btn btn-outline-danger filter-btn" data-filter="kritis">Stok Habis/Kritis (<span id="badgeKritis">0</span>)</button>
                </div>
            </div>

            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 pt-3 mt-3 border-top">
                <div class="text-muted small">
                    Gunakan centang di header kolom <strong>Pilih</strong> untuk memilih / membatalkan semua barang pada tabel.
                </div>
                <div class="d-flex align-items-center gap-2 flex-grow-1 justify-content-end" style="max-width: 420px;">
                    <div class="input-group input-group-sm flex-grow-1">
                        <span class="input-group-text bg-white text-muted border-end-0"><i class="bi bi-search"></i></span>
                        <input type="text" id="cariBarangInput" class="form-control border-start-0 ps-0 shadow-none" placeholder="Cari nama/kode barang...">
                    </div>
                    <select id="selectPageSize" class="form-select form-select-sm shadow-none" style="width: 105px;">
                        <option value="15" selected>15 / hal</option>
                        <option value="25">25 / hal</option>
                        <option value="50">50 / hal</option>
                        <option value="all">Semua</option>
                    </select>
                </div>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="tabelPilihBarang" style="font-size: 13.5px;">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4 text-center align-middle" style="width: 70px;">
                            <div class="d-inline-flex align-items-center gap-1">
                                <input type="checkbox" id="checkAllBarang" class="form-check-input cursor-pointer my-0" title="Pilih / Batal Semua">
                                <label for="checkAllBarang" class="cursor-pointer mb-0 fw-bold small text-muted">Pilih</label>
                            </div>
                        </th>
                        <th class="align-middle">Kode & Nama Barang</th>
                        <th class="text-center align-middle" style="width: 150px;">Sisa Stok di UPT</th>
                        <th class="text-center align-middle" style="width: 160px;">Jumlah Diminta</th>
                        <th class="align-middle pe-4" style="width: 260px;">Keterangan Kebutuhan</th>
                    </tr>
                </thead>
                <tbody id="tbodyBarang">
                    @forelse($barangs as $b)
                        @php
                            $stokUpt = $b->stok_upt ?? 0;
                            $isKritis = $stokUpt <= ($b->stok_minimum ?? 0);
                            if ($editingPengadaan) {
                                $isSelected = array_key_exists($b->id, $selectedItemMap);
                                $defQty = $isSelected ? $selectedItemMap[$b->id]['jumlah'] : '';
                                $defKet = $isSelected ? ($selectedItemMap[$b->id]['keterangan'] ?? '') : '';
                            } else {
                                $isSelected = $isKritis;
                                $defQty = $isKritis ? 10 : '';
                                $defKet = '';
                            }
                        @endphp
                        <tr class="barang-row {{ $isKritis ? 'is-kritis' : '' }}"
                            data-id="{{ $b->id }}"
                            data-nama="{{ strtolower($b->nama_barang) }}"
                            data-kode="{{ strtolower($b->kode_barang) }}"
                            data-kritis="{{ $isKritis ? '1' : '0' }}">
                            <td class="ps-4 text-center">
                                <input type="checkbox" name="barang_ids[]" value="{{ $b->id }}" class="form-check-input check-barang" id="check_{{ $b->id }}" {{ $isSelected ? 'checked' : '' }}>
                            </td>
                            <td>
                                <label for="check_{{ $b->id }}" class="fw-bold text-dark mb-0 d-block cursor-pointer">{{ $b->nama_barang }}</label>
                                <code class="small text-muted">{{ $b->kode_barang }}</code> &bull; <span class="text-muted small">{{ $b->satuan }}</span>
                            </td>
                            <td class="text-center">
                                <span class="fw-bold {{ $stokUpt <= 0 ? 'text-danger' : 'text-primary' }}" style="font-size: 0.85rem;">
                                    {{ number_format($stokUpt, 0, ',', '.') }} {{ $b->satuan }}
                                </span>
                            </td>
                            <td class="text-center">
                                <div class="input-group input-group-sm">
                                    <input type="number" step="any" min="0" name="jumlah[{{ $b->id }}]" class="form-control text-center input-jumlah shadow-none" placeholder="0" value="{{ $defQty }}">
                                    <span class="input-group-text bg-light text-muted small">{{ $b->satuan }}</span>
                                </div>
                            </td>
                            <td>
                                <input type="text" name="keterangan[{{ $b->id }}]" class="form-control form-control-sm shadow-none" value="{{ $defKet }}" placeholder="Contoh: Stok menipis / pemeliharaan...">
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">Belum ada data barang pemeliharaan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        
        <div class="card-footer bg-light-subtle py-3 px-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div class="d-flex align-items-center gap-3">
                <nav aria-label="Page navigation" id="paginationNav">
                    <ul class="pagination pagination-sm mb-0" id="paginationList">
                        
                    </ul>
                </nav>
                <div class="text-muted small" id="pageInfoText">
                    Menampilkan 0 barang
                </div>
            </div>
            <div class="d-flex align-items-center gap-3">
                <div class="text-muted small fw-medium">
                    <span id="selectedCount" class="fw-bold text-primary me-1">0</span> barang dipilih
                </div>
                <div class="d-flex gap-2 flex-wrap">
                    <a href="{{ route('upt.barang.index') }}" class="btn btn-sm btn-light border px-3">Batal</a>
                    <button type="submit" formaction="{{ route('upt.barang.nota-dinas.ajukan') }}" formtarget="_self" class="btn btn-sm btn-success px-3 fw-semibold">
                        <i class="bi bi-send-check me-1"></i> {{ $editingPengadaan ? 'Kirim Ulang ke Kepala UPT' : 'Ajukan ACC ke Kepala UPT' }}
                    </button>
                    <button type="submit" formaction="{{ route('upt.barang.nota-dinas.preview') }}" class="btn btn-sm btn-outline-secondary px-3 fw-semibold">
                        <i class="bi bi-eye me-1"></i> Preview
                    </button>
                    <button type="submit" formaction="{{ route('upt.barang.nota-dinas.pdf') }}" class="btn btn-sm btn-outline-danger px-3 fw-semibold">
                        <i class="bi bi-file-earmark-pdf me-1"></i> Download PDF
                    </button>
                    <button type="submit" formaction="{{ route('upt.barang.nota-dinas.word') }}" class="btn btn-sm btn-primary px-3 fw-semibold">
                        <i class="bi bi-file-earmark-word me-1"></i> Download Word
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>

@if(isset($pengajuans) && $pengajuans->isNotEmpty())
<div class="card card-pju mt-4">
    <div class="card-pju-header py-3 px-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h2 class="h6 fw-bold text-dark mb-0"><i class="bi bi-clipboard2-check text-primary me-2"></i>Riwayat Pengajuan Nota Dinas & Status ACC Kepala UPT</h2>
            <span class="text-muted small">Pantau status persetujuan (ACC) serta catatan revisi langsung dari Kepala UPT.</span>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0" style="font-size: 13.5px;">
            <thead class="bg-light">
                <tr>
                    <th class="ps-4" style="width: 50px;">No</th>
                    <th>Nomor & Tanggal</th>
                    <th>Perihal</th>
                    <th class="text-center">Item</th>
                    <th class="text-center" style="width: 80px;">Status</th>
                    <th>Catatan Kepala UPT</th>
                    <th class="text-center pe-4" style="width: 95px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pengajuans as $idx => $nd)
                    @php
                        $ndMeta = match($nd->status) {
                            'disetujui' => ['class' => 'text-success', 'label' => 'Disetujui (ACC)', 'icon' => 'bi-check-circle-fill'],
                            'revisi'    => ['class' => 'text-danger', 'label' => 'Perlu Revisi', 'icon' => 'bi-exclamation-triangle-fill'],
                            default     => ['class' => 'text-warning-emphasis', 'label' => 'Menunggu ACC', 'icon' => 'bi-hourglass-split'],
                        };
                        $ndTooltip = $ndMeta['label'] . ($nd->disetujui_pada ? (' (' . $nd->disetujui_pada->translatedFormat('d M Y H:i') . ')') : '');
                    @endphp
                    <tr>
                        <td class="ps-4 text-muted">{{ $pengajuans->firstItem() + $idx }}</td>
                        <td>
                            <div class="fw-bold text-dark">{{ $nd->nomor_surat }}</div>
                            <small class="text-muted">
                                {{ $nd->tanggal ? $nd->tanggal->translatedFormat('d M Y') : '-' }}
                                &bull; <span class="text-uppercase">{{ $nd->format_dokumen ?? 'manual' }}</span>
                            </small>
                        </td>
                        <td>
                            <div class="fw-semibold text-dark">{{ $nd->perihal ?: '-' }}</div>
                            <small class="text-muted">Kepada: {{ $nd->kepada ?: '-' }}</small>
                        </td>
                        <td class="text-center">
                            <span class="fw-semibold text-dark">{{ $nd->items->count() }}</span>
                            <span class="text-muted small">Barang</span>
                        </td>
                        <td class="text-center">
                            <span class="d-inline-flex align-items-center justify-content-center {{ $ndMeta['class'] }} fs-5"
                                  title="{{ $ndTooltip }}"
                                  aria-label="{{ $ndTooltip }}">
                                <i class="bi {{ $ndMeta['icon'] }}"></i>
                            </span>
                        </td>
                        <td style="max-width: 260px;">
                            @if($nd->catatan_kepala_upt)
                                <div class="p-2 rounded bg-light border small text-dark">{{ $nd->catatan_kepala_upt }}</div>
                            @else
                                <span class="text-muted small">-</span>
                            @endif
                        </td>
                        <td class="text-center pe-4 text-nowrap">
                            <div class="d-inline-flex align-items-center gap-1">
                                @if($nd->status !== 'disetujui')
                                    <a href="{{ route('upt.barang.nota-dinas', ['edit_id' => $nd->id]) }}"
                                       class="btn btn-sm {{ $nd->status === 'revisi' ? 'btn-warning text-dark' : 'btn-light border text-primary' }} py-1 px-2"
                                       title="{{ $nd->status === 'revisi' ? 'Revisi & Ajukan Ulang' : 'Edit Pengajuan' }}"
                                       aria-label="{{ $nd->status === 'revisi' ? 'Revisi & Ajukan Ulang' : 'Edit Pengajuan' }}">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                @endif
                                <div class="btn-group">
                                    <button type="button"
                                            class="btn btn-sm btn-light border text-secondary py-1 px-2"
                                            data-bs-toggle="dropdown"
                                            aria-expanded="false"
                                            title="Cetak / Preview"
                                            aria-label="Cetak / Preview">
                                        <i class="bi bi-printer"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 small">
                                        <li><a class="dropdown-item" href="{{ route('upt.barang.nota-dinas.saved.cetak', ['id' => $nd->id, 'action' => 'preview']) }}" target="_blank"><i class="bi bi-eye me-2 text-secondary"></i>Preview</a></li>
                                        <li><a class="dropdown-item" href="{{ route('upt.barang.nota-dinas.saved.cetak', ['id' => $nd->id, 'action' => 'pdf', 'format' => 'manual']) }}" target="_blank"><i class="bi bi-file-earmark-pdf me-2 text-danger"></i>PDF (Manual)</a></li>
                                        <li><a class="dropdown-item" href="{{ route('upt.barang.nota-dinas.saved.cetak', ['id' => $nd->id, 'action' => 'pdf', 'format' => 'srikandi']) }}" target="_blank"><i class="bi bi-qr-code me-2 text-success"></i>PDF (SRIKANDI)</a></li>
                                        <li><a class="dropdown-item" href="{{ route('upt.barang.nota-dinas.saved.cetak', ['id' => $nd->id, 'action' => 'word', 'format' => 'manual']) }}"><i class="bi bi-file-earmark-word me-2 text-primary"></i>Word (Manual)</a></li>
                                        <li><a class="dropdown-item" href="{{ route('upt.barang.nota-dinas.saved.cetak', ['id' => $nd->id, 'action' => 'word', 'format' => 'srikandi']) }}"><i class="bi bi-file-earmark-word me-2 text-success"></i>Word (SRIKANDI)</a></li>
                                    </ul>
                                </div>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @if($pengajuans->hasPages())
        <div class="px-4 py-3 border-top d-flex flex-wrap justify-content-between align-items-center gap-2">
            <small class="text-muted">
                Menampilkan {{ $pengajuans->firstItem() }}–{{ $pengajuans->lastItem() }} dari {{ $pengajuans->total() }} pengajuan
            </small>
            {{ $pengajuans->onEachSide(1)->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endif

@push('scripts')
<script>
    (function () {
        function initNotaDinasPagination() {
            const cariInput = document.getElementById('cariBarangInput');
            const selectPageSize = document.getElementById('selectPageSize');
            const rows = Array.from(document.querySelectorAll('.barang-row'));
            const checkboxes = document.querySelectorAll('.check-barang');
            const checkAllBarang = document.getElementById('checkAllBarang');
            const btnSelectAll = document.getElementById('btnSelectAll');
            const btnUnselectAll = document.getElementById('btnUnselectAll');
            const selectedCountEl = document.getElementById('selectedCount');
            const badgeSelectedFilter = document.getElementById('badgeSelectedFilter');
            const badgeTotalAll = document.getElementById('badgeTotalAll');
            const badgeKritis = document.getElementById('badgeKritis');
            const paginationList = document.getElementById('paginationList');
            const pageInfoText = document.getElementById('pageInfoText');
            const filterBtns = document.querySelectorAll('.filter-btn');

            if (!rows.length) return;

        let currentPage = 1;
        let pageSize = 15;
        let activeFilter = 'all';
        let searchQuery = '';

        // Initial badges count
        badgeTotalAll.textContent = rows.length;
        badgeKritis.textContent = rows.filter(r => r.getAttribute('data-kritis') === '1').length;

        function updateSelectedCounts() {
            let count = 0;
            checkboxes.forEach(cb => {
                if (cb.checked) count++;
            });
            selectedCountEl.textContent = count;
            badgeSelectedFilter.textContent = count;
        }

        function syncCheckAllState() {
            if (!checkAllBarang) return;
            const currentVisible = getFilteredRows();
            if (currentVisible.length === 0) {
                checkAllBarang.checked = false;
                checkAllBarang.indeterminate = false;
                return;
            }
            const visibleCheckboxes = currentVisible.map(r => r.querySelector('.check-barang')).filter(Boolean);
            const checkedCount = visibleCheckboxes.filter(cb => cb.checked).length;
            if (checkedCount === visibleCheckboxes.length) {
                checkAllBarang.checked = true;
                checkAllBarang.indeterminate = false;
            } else if (checkedCount > 0) {
                checkAllBarang.checked = false;
                checkAllBarang.indeterminate = true;
            } else {
                checkAllBarang.checked = false;
                checkAllBarang.indeterminate = false;
            }
        }

        function setAllVisible(checked) {
            const targetRows = getFilteredRows();
            targetRows.forEach(r => {
                const cb = r.querySelector('.check-barang');
                if (cb) {
                    cb.checked = checked;
                    const jumlahInput = r.querySelector('.input-jumlah');
                    if (jumlahInput) {
                        if (checked && (!jumlahInput.value || parseFloat(jumlahInput.value) <= 0)) {
                            jumlahInput.value = 10;
                        } else if (!checked) {
                            jumlahInput.value = '';
                        }
                    }
                }
            });
            updateSelectedCounts();
            syncCheckAllState();
            if (activeFilter === 'selected') {
                renderPagination();
            }
        }

        if (checkAllBarang) {
            checkAllBarang.addEventListener('change', function () {
                setAllVisible(this.checked);
            });
        }

        if (btnSelectAll) {
            btnSelectAll.addEventListener('click', function () {
                setAllVisible(true);
            });
        }

        if (btnUnselectAll) {
            btnUnselectAll.addEventListener('click', function () {
                setAllVisible(false);
            });
        }

        checkboxes.forEach(cb => {
            cb.addEventListener('change', function () {
                const tr = this.closest('tr');
                const jumlahInput = tr.querySelector('.input-jumlah');
                if (this.checked && (!jumlahInput.value || parseFloat(jumlahInput.value) <= 0)) {
                    jumlahInput.value = 10;
                } else if (!this.checked && jumlahInput) {
                    jumlahInput.value = '';
                }
                updateSelectedCounts();
                syncCheckAllState();
                if (activeFilter === 'selected') {
                    renderPagination();
                }
            });
        });

        // Filter buttons (Semua, Dipilih, Stok Kritis)
        filterBtns.forEach(btn => {
            btn.addEventListener('click', function () {
                filterBtns.forEach(b => b.classList.remove('active', 'btn-secondary', 'btn-primary', 'btn-danger'));
                filterBtns.forEach(b => {
                    if (b.getAttribute('data-filter') === 'all') b.classList.add('btn-outline-secondary');
                    if (b.getAttribute('data-filter') === 'selected') b.classList.add('btn-outline-primary');
                    if (b.getAttribute('data-filter') === 'kritis') b.classList.add('btn-outline-danger');
                });

                this.classList.add('active');
                activeFilter = this.getAttribute('data-filter');
                currentPage = 1;
                renderPagination();
            });
        });

        // Search live
        if (cariInput) {
            cariInput.addEventListener('input', function () {
                searchQuery = this.value.toLowerCase().trim();
                currentPage = 1;
                renderPagination();
            });
        }

        // Page size change
        if (selectPageSize) {
            selectPageSize.addEventListener('change', function () {
                pageSize = this.value === 'all' ? 999999 : parseInt(this.value);
                currentPage = 1;
                renderPagination();
            });
        }

        function getFilteredRows() {
            return rows.filter(r => {
                const nama = r.getAttribute('data-nama') || '';
                const kode = r.getAttribute('data-kode') || '';
                const isKritis = r.getAttribute('data-kritis') === '1';
                const isChecked = r.querySelector('.check-barang').checked;

                // Tab Filter
                if (activeFilter === 'selected' && !isChecked) return false;
                if (activeFilter === 'kritis' && !isKritis) return false;

                // Search Filter
                if (searchQuery && !nama.includes(searchQuery) && !kode.includes(searchQuery)) {
                    return false;
                }

                return true;
            });
        }

        function renderPagination() {
            const filtered = getFilteredRows();
            const total = filtered.length;
            const totalPages = Math.max(1, Math.ceil(total / pageSize));

            if (currentPage > totalPages) currentPage = totalPages;
            if (currentPage < 1) currentPage = 1;

            const startIndex = (currentPage - 1) * pageSize;
            const endIndex = startIndex + pageSize;

            // Hide all rows first
            rows.forEach(r => r.style.display = 'none');

            // Show current page items
            filtered.slice(startIndex, endIndex).forEach(r => {
                r.style.display = '';
            });

            // Update info text
            if (total === 0) {
                pageInfoText.textContent = 'Tidak ada barang yang cocok.';
            } else {
                const displayEnd = Math.min(endIndex, total);
                pageInfoText.textContent = `Menampilkan ${startIndex + 1} - ${displayEnd} dari ${total} barang`;
            }

            // Build pagination buttons
            paginationList.innerHTML = '';
            if (totalPages <= 1) return;

            // Prev button
            const prevLi = document.createElement('li');
            prevLi.className = `page-item ${currentPage === 1 ? 'disabled' : ''}`;
            prevLi.innerHTML = `<button type="button" class="page-link shadow-none" aria-label="Previous">&laquo;</button>`;
            prevLi.addEventListener('click', () => {
                if (currentPage > 1) {
                    currentPage--;
                    renderPagination();
                }
            });
            paginationList.appendChild(prevLi);

            // Page numbers
            const maxVisiblePages = 5;
            let startPage = Math.max(1, currentPage - Math.floor(maxVisiblePages / 2));
            let endPage = Math.min(totalPages, startPage + maxVisiblePages - 1);
            if (endPage - startPage + 1 < maxVisiblePages) {
                startPage = Math.max(1, endPage - maxVisiblePages + 1);
            }

            for (let i = startPage; i <= endPage; i++) {
                const li = document.createElement('li');
                li.className = `page-item ${i === currentPage ? 'active' : ''}`;
                li.innerHTML = `<button type="button" class="page-link shadow-none">${i}</button>`;
                const pageNum = i;
                li.addEventListener('click', () => {
                    currentPage = pageNum;
                    renderPagination();
                });
                paginationList.appendChild(li);
            }

            // Next button
            const nextLi = document.createElement('li');
            nextLi.className = `page-item ${currentPage === totalPages ? 'disabled' : ''}`;
            nextLi.innerHTML = `<button type="button" class="page-link shadow-none" aria-label="Next">&raquo;</button>`;
            nextLi.addEventListener('click', () => {
                if (currentPage < totalPages) {
                    currentPage++;
                    renderPagination();
                }
            });
            paginationList.appendChild(nextLi);

            syncCheckAllState();
        }

            updateSelectedCounts();
            syncCheckAllState();
            renderPagination();
        }

        function syncFormatDokumenUI() {
            const isSrikandi = document.getElementById('formatSrikandi')?.checked;
            const infoBanner = document.getElementById('infoFormatSrikandi');
            const manualFields = document.querySelectorAll('.manual-only-field');

            if (infoBanner) {
                infoBanner.classList.toggle('d-none', !isSrikandi);
            }
            manualFields.forEach(el => {
                el.readOnly = !!isSrikandi;
                el.classList.toggle('bg-light', !!isSrikandi);
                el.classList.toggle('text-muted', !!isSrikandi);
            });
        }

        document.querySelectorAll('input[name="format_dokumen"]').forEach(radio => {
            radio.addEventListener('change', syncFormatDokumenUI);
        });

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', () => {
                initNotaDinasPagination();
                syncFormatDokumenUI();
            });
        } else {
            initNotaDinasPagination();
            syncFormatDokumenUI();
        }
    })();
</script>
@endpush
@endsection
