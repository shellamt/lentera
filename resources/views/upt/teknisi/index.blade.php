@extends('layouts.admin')

@section('title', 'Data Teknisi PJU')
@section('page-header', 'Kelola Petugas Teknisi PJU Lapangan')

@section('content')
<div class="row g-4">
    <div class="col-12">
        {{-- Filter & Pencarian Teknisi (Responsive) --}}
        <div class="card card-pju border-0 shadow-sm mb-4">
            <div class="card-pju-header py-3 px-3 px-sm-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-funnel text-primary"></i>
                    <span class="fw-bold text-dark small">Filter & Pencarian Personel Teknisi</span>
                </div>
                @if(request()->hasAny(['search', 'tim', 'status']))
                    <a href="{{ route('upt.teknisi.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3 py-1">
                        <i class="bi bi-arrow-counterclockwise me-1"></i> Reset Filter
                    </a>
                @endif
            </div>
            <div class="p-3 p-sm-4 bg-light-subtle rounded-bottom-4">
                <form id="formFilterTeknisi" action="{{ route('upt.teknisi.index') }}" method="GET" class="row g-2 g-sm-3 align-items-end">
                    <div class="col-12 col-md-6 col-lg-6">
                        <label for="inputSearchTeknisi" class="form-label small fw-bold text-muted mb-1">Cari Teknisi</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                            <input type="text" name="search" id="inputSearchTeknisi" class="form-control border-start-0 ps-0 shadow-none" placeholder="Cari nama, NIP, kontak, spesialisasi..." value="{{ request('search') }}" autocomplete="off">
                            @if(request('search'))
                                <a href="{{ request()->fullUrlWithQuery(['search' => null, 'page' => null]) }}" class="input-group-text bg-white border-start-0 text-muted text-decoration-none" title="Hapus kata kunci">
                                    <i class="bi bi-x-circle-fill text-secondary"></i>
                                </a>
                            @endif
                        </div>
                    </div>
                    <div class="col-6 col-md-3 col-lg-3">
                        <label for="uptTekIdxTim" class="form-label small fw-bold text-muted mb-1">Tim</label>
                        <select id="uptTekIdxTim" name="tim" class="form-select shadow-none" onchange="this.form.submit()">
                            <option value="">Semua Tim</option>
                            <option value="putih" {{ request('tim') === 'putih' ? 'selected' : '' }}>Tim Putih</option>
                            <option value="merah" {{ request('tim') === 'merah' ? 'selected' : '' }}>Tim Merah</option>
                        </select>
                    </div>
                    <div class="col-6 col-md-3 col-lg-3">
                        <label for="uptTekIdxStatusKeaktifan" class="form-label small fw-bold text-muted mb-1">Status Keaktifan</label>
                        <select id="uptTekIdxStatusKeaktifan" name="status" class="form-select shadow-none" onchange="this.form.submit()">
                            <option value="">Semua Status</option>
                            <option value="aktif" {{ request('status') === 'aktif' ? 'selected' : '' }}>Aktif</option>
                            <option value="nonaktif" {{ request('status') === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                        </select>
                    </div>
                </form>
            </div>
        </div>

        <div class="card card-pju">
            <div class="card-pju-header py-3 px-3 px-sm-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
                <h6 class="card-pju-title mb-0"><i class="bi bi-people me-1"></i> Daftar Petugas Teknisi PJU Lapangan</h6>
                <div class="d-flex align-items-center gap-2">
                    <span class="badge bg-secondary">{{ $teknisis->total() }} Personel</span>
                    <button type="button" class="btn btn-sm btn-dishub-primary fw-bold" data-bs-toggle="modal" data-bs-target="#tambahTeknisiModal">
                        <i class="bi bi-plus-circle me-1"></i> Tambah Personel
                    </button>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 modern-table" style="font-size: 0.88rem;">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 60px;">No</th>
                            <th>Teknisi</th>
                            <th>NIP / ID</th>
                            <th>Tim</th>
                            <th>Kontak</th>
                            <th>Status</th>
                            <th>Aktivitas</th>
                            <th class="text-center" style="width: 140px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($teknisis as $index => $teknisi)
                            <tr>
                                <td class="fw-bold text-muted">{{ $teknisis->firstItem() + $index }}</td>
                                <td>
                                    <div class="fw-bold text-dark fs-6">{{ $teknisi->nama }}</div>
                                </td>
                                <td>
                                    @if(!empty($teknisi->nip) && trim($teknisi->nip) !== '-')
                                        <span class="text-dark fw-medium">{{ $teknisi->nip }}</span>
                                    @else
                                        <span class="badge bg-light text-secondary border fw-semibold px-2 py-1">ID: #{{ $teknisi->id }}</span>
                                    @endif
                                </td>
                                <td>
                                    @if($teknisi->default_tim === 'merah')
                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1 rounded-pill">
                                            Tim Merah
                                        </span>
                                    @else
                                        <span class="badge bg-light text-dark border px-2 py-1 rounded-pill">
                                            Tim Putih
                                        </span>
                                    @endif
                                </td>
                                <td><small class="fw-medium text-dark">{{ $teknisi->kontak ?? '-' }}</small></td>
                                <td>
                                    @if($teknisi->status_aktif)
                                        <span class="badge bg-success">Aktif</span>
                                    @else
                                        <span class="badge bg-secondary">Nonaktif</span>
                                    @endif
                                </td>
                                <td>
                                    <small class="d-block text-muted">Tugas: <strong>{{ $teknisi->tugas_teknisis_count ?? $teknisi->suratTugas()->count() }}</strong></small>
                                    <small class="d-block text-muted">Laporan: <strong>{{ $teknisi->laporan_pekerjaans_count ?? $teknisi->laporanPengerjaans()->count() }}</strong></small>
                                </td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-1">
                                        <form action="{{ route('upt.teknisi.toggle-status', $teknisi->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-outline-warning py-0 px-2" title="{{ $teknisi->status_aktif ? 'Nonaktifkan' : 'Aktifkan' }}">
                                                <i class="bi {{ $teknisi->status_aktif ? 'bi-toggle-on' : 'bi-toggle-off' }}"></i>
                                            </button>
                                        </form>
                                        <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2" data-bs-toggle="modal" data-bs-target="#editTeknisiModal{{ $teknisi->id }}" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline-danger py-0 px-2" title="Hapus"
                                            onclick="openDeleteTeknisiModal({{ $teknisi->id }}, '{{ addslashes($teknisi->nama) }}')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>

                                    
                                    <div class="modal fade text-start" id="editTeknisiModal{{ $teknisi->id }}" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <form action="{{ route('upt.teknisi.update', $teknisi->id) }}" method="POST">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="modal-header bg-dishub-primary text-white py-2">
                                                        <h6 class="modal-title fw-bold">Edit Personel Teknisi</h6>
                                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="mb-3">
                                                            <label for="uptTekIdxNamaTeknisi_{{ $teknisi->id }}" class="form-label small fw-bold">Nama Teknisi <span class="text-danger">*</span></label>
                                                            <input id="uptTekIdxNamaTeknisi_{{ $teknisi->id }}" type="text" name="nama" class="form-control form-control-sm" value="{{ $teknisi->nama }}" required>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="uptTekIdxNipIdTeknisi_{{ $teknisi->id }}" class="form-label small fw-bold">NIP/ ID Teknisi</label>
                                                            <input id="uptTekIdxNipIdTeknisi_{{ $teknisi->id }}" type="text" name="nip" class="form-control form-control-sm" value="{{ $teknisi->nip }}" placeholder="Contoh: 19850612 201201 1 008 atau -">
                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="uptTekIdxTim_{{ $teknisi->id }}" class="form-label small fw-bold">Tim <span class="text-danger">*</span></label>
                                                            <select id="uptTekIdxTim_{{ $teknisi->id }}" name="tim" class="form-select form-select-sm" required>
                                                                <option value="putih" {{ $teknisi->default_tim === 'putih' ? 'selected' : '' }}>Tim Putih</option>
                                                                <option value="merah" {{ $teknisi->default_tim === 'merah' ? 'selected' : '' }}>Tim Merah</option>
                                                            </select>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="uptTekIdxNomorHpWhatsapp_{{ $teknisi->id }}" class="form-label small fw-bold">Nomor HP / WhatsApp</label>
                                                            <input id="uptTekIdxNomorHpWhatsapp_{{ $teknisi->id }}" type="tel" name="kontak" class="form-control form-control-sm" value="{{ $teknisi->kontak }}">
                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="uptTekIdxSpesialisasi_{{ $teknisi->id }}" class="form-label small fw-bold">Spesialisasi</label>
                                                            <input id="uptTekIdxSpesialisasi_{{ $teknisi->id }}" type="text" name="spesialisasi" class="form-control form-control-sm" value="{{ $teknisi->spesialisasi }}">
                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="uptTekIdxStatusOperasional_{{ $teknisi->id }}" class="form-label small fw-bold">Status Operasional</label>
                                                            <select id="uptTekIdxStatusOperasional_{{ $teknisi->id }}" name="status" class="form-select form-select-sm" required>
                                                                <option value="aktif" {{ $teknisi->status_aktif ? 'selected' : '' }}>Aktif</option>
                                                                <option value="nonaktif" {{ !$teknisi->status_aktif ? 'selected' : '' }}>Nonaktif</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer py-2">
                                                        <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                        <button type="submit" class="btn btn-sm btn-dishub-primary fw-bold">Simpan Perubahan</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5">
                                    <div class="py-3">
                                        <i class="bi bi-people text-muted display-6 d-block mb-2 opacity-50"></i>
                                        <h6 class="fw-bold text-dark mb-1">Tidak Ada Data Personel Teknisi</h6>
                                        <p class="text-muted small mb-3">
                                            {{ request()->hasAny(['search', 'tim', 'status']) ? 'Tidak ada personel yang sesuai dengan kriteria pencarian/filter.' : 'Belum ada data personel teknisi.' }}
                                        </p>
                                        @if(request()->hasAny(['search', 'tim', 'status']))
                                            <a href="{{ route('upt.teknisi.index') }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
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

            @if($teknisis->hasPages())
                <div class="p-3 border-top">
                    {{ $teknisis->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>
    </div>
</div>

<div class="modal fade text-start" id="tambahTeknisiModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="{{ route('upt.teknisi.store') }}" method="POST">
                @csrf
                <div class="modal-header bg-dishub-primary text-white py-2">
                    <h6 class="modal-title fw-bold"><i class="bi bi-person-plus me-1"></i> Tambah Personel Teknisi Baru</h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="uptTekIdxNamaLengkapTeknisi" class="form-label small fw-bold">Nama Lengkap Teknisi <span class="text-danger">*</span></label>
                        <input id="uptTekIdxNamaLengkapTeknisi" type="text" name="nama" class="form-control form-control-sm" placeholder="Contoh: Waskito" value="{{ old('nama') }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="uptTekIdxNipIdTeknisi" class="form-label small fw-bold">NIP / ID Teknisi</label>
                        <input id="uptTekIdxNipIdTeknisi" type="text" name="nip" class="form-control form-control-sm" placeholder="Contoh: 19850612 201201 1 008 atau -" value="{{ old('nip') }}">
                    </div>

                    <div class="mb-3">
                        <label for="uptTekIdxTim2" class="form-label small fw-bold">Tim <span class="text-danger">*</span></label>
                        <select id="uptTekIdxTim2" name="tim" class="form-select form-select-sm" required>
                            <option value="putih" {{ old('tim') == 'putih' ? 'selected' : '' }}>Tim Putih (Akun Login: timputih)</option>
                            <option value="merah" {{ old('tim') == 'merah' ? 'selected' : '' }}>Tim Merah (Akun Login: timmerah)</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="uptTekIdxWhatsapp" class="form-label small fw-bold">WhatsApp</label>
                        <input id="uptTekIdxWhatsapp" type="tel" name="kontak" class="form-control form-control-sm" placeholder="Contoh: 081234567801" value="{{ old('kontak') }}">
                    </div>
                    <div class="mb-3">
                        <label for="uptTekIdxStatusOperasional" class="form-label small fw-bold">Status Operasional <span class="text-danger">*</span></label>
                        <select id="uptTekIdxStatusOperasional" name="status" class="form-select form-select-sm" required>
                            <option value="aktif" selected>Aktif</option>
                            <option value="nonaktif">Nonaktif</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer py-2">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-dishub-primary fw-bold">
                        <i class="bi bi-save me-1"></i> Simpan Data Teknisi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

<div class="modal fade" id="modalDeleteTeknisi" tabindex="-1" aria-labelledby="modalDeleteTeknisiLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0" style="border-radius: 16px;">
            <div class="modal-header border-bottom-0 pb-0 pt-4 px-4">
                <h5 class="modal-title fw-bold text-dark" id="modalDeleteTeknisiLabel">Hapus Data Teknisi</h5>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formDeleteTeknisi" method="POST">
                @csrf
                @method('DELETE')
                <div class="modal-body px-4 py-4 text-center">
                    <div class="mb-3">
                        <div class="d-inline-flex align-items-center justify-content-center bg-danger-subtle text-danger rounded-circle" style="width: 64px; height: 64px;">
                            <i class="bi bi-person-x-fill fs-2"></i>
                        </div>
                    </div>
                    <h6 class="fw-bold text-dark mb-1">Apakah Anda yakin?</h6>
                    <p class="text-muted small mb-0">Data personel teknisi <strong id="deleteTeknisiName"></strong> akan dihapus.</p>
                </div>
                <div class="modal-footer border-top-0 pt-0 pb-4 px-4 d-flex justify-content-center gap-2">
                    <button type="button" class="btn btn-light px-4 border" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" id="btnConfirmDeleteTeknisi" class="btn btn-danger px-4 fw-semibold">
                        <i class="bi bi-trash3 me-1"></i>Ya, Hapus Data Teknisi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function openDeleteTeknisiModal(id, nama) {
        document.getElementById('formDeleteTeknisi').action = `/upt/teknisi/${id}`;
        document.getElementById('deleteTeknisiName').textContent = nama;
        new bootstrap.Modal(document.getElementById('modalDeleteTeknisi')).show();
    }

    document.addEventListener('DOMContentLoaded', function () {
        const inputSearch = document.getElementById('inputSearchTeknisi');
        const formFilter = document.getElementById('formFilterTeknisi');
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
