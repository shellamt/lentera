@extends('layouts.admin')

@section('title', 'Buat Surat Tugas')

@section('content')
<div class="page-header-wrap">
    <div>
        <h1 class="page-title">Buat Surat Tugas Baru</h1>
        <p class="page-desc">Isi formulir di bawah untuk membuat surat penugasan teknisi.</p>
    </div>
    <a href="{{ route('upt.surat-tugas.index') }}" class="btn btn-dishub-secondary">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
</div>

<form method="GET" action="{{ route('upt.surat-tugas.create') }}" id="searchForm" class="d-none">
    <input type="hidden" name="tanggal" value="{{ $selectedTanggal }}"  `id="searchTanggalInput">
    <input type="hidden" name="filter_harian" value="{{ $filterHarian }}" id="searchFilterHarianInput">
    @if(request('pengaduan_id'))
        <input type="hidden" name="pengaduan_id" value="{{ request('pengaduan_id') }}">
    @endif
</form>

<div class="card card-pju">
    <div class="card-body p-4">
        <form action="{{ route('upt.surat-tugas.store') }}" method="POST" id="formSuratTugas">
            @csrf

            <div class="row mb-4 g-3">
                <div class="col-md-6">
                    <label for="inputNomorSurat" class="form-label fw-semibold d-flex justify-content-between align-items-center">
                        <span>Nomor Surat </span>
                    </label>
                    <input type="text" name="nomor_surat" id="inputNomorSurat" class="form-control font-monospace @error('nomor_surat') is-invalid @enderror"
                           value="{{ old('nomor_surat', $nomorSuratOtomatis) }}" required>
                    <div class="form-text small text-muted">Nomor urut otomatis dihitung per hari sesuai tanggal penugasan.</div>
                    @error('nomor_surat')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label for="inputTanggal" class="form-label fw-semibold">Tanggal Penugasan</label>
                    <input type="date" name="tanggal" id="inputTanggal" class="form-control" value="{{ old('tanggal', $selectedTanggal) }}" required>
                    <div class="form-text small text-muted">Mengubah tanggal akan menyesuaikan nomor register harian dan pengaduan real-time hari tersebut.</div>
                </div>
            </div>

            <div class="mb-4">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <div class="form-label fw-bold mb-0 text-dark">
                        <i class="bi bi-people-fill text-primary me-1"></i> Pilih Tim Penugasan <span class="text-danger">*</span>
                    </div>
                    <span class="text-muted small">Pilih tim untuk otomatis memilih seluruh teknisi yang bertugas</span>
                </div>
                @error('tim')<div class="text-danger small mb-2"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</div>@enderror

                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="team-option-box p-3 h-100 rounded-4 border-2 {{ old('tim') == 'putih' ? 'team-active-putih' : '' }}"
                             id="cardTeamPutih" onclick="pilihTim('putih')">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <div class="d-flex align-items-center gap-2">
                                    <input class="form-check-input mt-0 team-radio-input" type="radio" name="tim" id="radio_tim_putih"
                                           value="putih" {{ old('tim') == 'putih' ? 'checked' : '' }} required
                                           onclick="event.stopPropagation(); pilihTim('putih');">
                                    <label class="form-check-label fw-bold fs-6 mb-0 text-dark cursor-pointer" for="radio_tim_putih">
                                        <i class="bi bi-shield-fill text-secondary me-1"></i> Tim Putih
                                    </label>
                                </div>
                                <span class="badge bg-light text-dark border px-2 py-1 rounded-pill small">
                                    <i class="bi bi-person-check-fill text-primary me-1"></i> 4 Teknisi
                                </span>
                            </div>

                            <div class="text-muted small mb-2 fw-semibold">Daftar Teknisi Tim Putih:</div>
                            <div class="team-roster-list bg-white border rounded-3 p-2 mb-2">
                                <ol class="mb-0 ps-3 small text-dark fw-medium lh-lg">
                                    <li><span class="fw-bold">Adsim</span> <span class="text-muted" style="font-size:0.75rem;">(Pemeliharaan PJU)</span></li>
                                    <li><span class="fw-bold">Sugianto</span> <span class="text-muted" style="font-size:0.75rem;">(Teknisi Lapangan)</span></li>
                                    <li><span class="fw-bold">Bonar</span> <span class="text-muted" style="font-size:0.75rem;">(Bonar Sunarsyah)</span></li>
                                    <li><span class="fw-bold">Jaerudin</span> <span class="text-muted" style="font-size:0.75rem;">(Teknisi PJU)</span></li>
                                </ol>
                            </div>

                            <div class="d-flex align-items-center justify-content-between pt-1">
                                <small class="text-primary fw-semibold d-flex align-items-center gap-1">
                                    <i class="bi bi-cursor-fill"></i>
                                    <span id="hintPutih">Klik untuk memilih Tim Putih</span>
                                </small>
                                <span class="badge bg-primary text-white rounded-pill px-2 py-1 indicator-badge" id="badgePutih"
                                      style="{{ old('tim') == 'putih' ? '' : 'display: none;' }}">
                                    <i class="bi bi-check-lg me-1"></i> Terpilih
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="team-option-box p-3 h-100 rounded-4 border-2 {{ old('tim') == 'merah' ? 'team-active-merah' : '' }}"
                             id="cardTeamMerah" onclick="pilihTim('merah')">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <div class="d-flex align-items-center gap-2">
                                    <input class="form-check-input mt-0 team-radio-input" type="radio" name="tim" id="radio_tim_merah"
                                           value="merah" {{ old('tim') == 'merah' ? 'checked' : '' }} required
                                           onclick="event.stopPropagation(); pilihTim('merah');">
                                    <label class="form-check-label fw-bold fs-6 mb-0 text-danger cursor-pointer" for="radio_tim_merah">
                                        <i class="bi bi-shield-fill text-danger me-1"></i> Tim Merah
                                    </label>
                                </div>
                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1 rounded-pill small">
                                    <i class="bi bi-person-check-fill text-danger me-1"></i> 3 Teknisi
                                </span>
                            </div>

                            <div class="text-muted small mb-2 fw-semibold">Daftar Teknisi Tim Merah:</div>
                            <div class="team-roster-list bg-white border rounded-3 p-2 mb-2">
                                <ol class="mb-0 ps-3 small text-dark fw-medium lh-lg">
                                    <li><span class="fw-bold">Waskito</span> <span class="text-muted" style="font-size:0.75rem;">(Pemeliharaan PJU)</span></li>
                                    <li><span class="fw-bold">Rizal</span> <span class="text-muted" style="font-size:0.75rem;">(Rizal Maulana)</span></li>
                                    <li><span class="fw-bold">Tarsono</span> <span class="text-muted" style="font-size:0.75rem;">(Pemeliharaan PJU)</span></li>
                                </ol>
                            </div>

                            <div class="d-flex align-items-center justify-content-between pt-1">
                                <small class="text-danger fw-semibold d-flex align-items-center gap-1">
                                    <i class="bi bi-cursor-fill"></i>
                                    <span id="hintMerah">Klik untuk memilih Tim Merah</span>
                                </small>
                                <span class="badge bg-danger text-white rounded-pill px-2 py-1 indicator-badge" id="badgeMerah"
                                      style="{{ old('tim') == 'merah' ? '' : 'display: none;' }}">
                                    <i class="bi bi-check-lg me-1"></i> Terpilih
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mb-4">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
                    <div>
                        <div class="form-label fw-semibold mb-0">
                            Pilih Pengaduan Terkait
                            <span class="badge bg-primary ms-1" id="selectedCount">0 dipilih</span>
                        </div>
                    </div>

                    <div class="d-flex align-items-center gap-2">
                        @if($filterHarian === '1')
                            <a href="{{ route('upt.surat-tugas.create', array_merge(request()->all(), ['filter_harian' => '0', 'tanggal' => $selectedTanggal])) }}"
                               class="btn btn-sm btn-outline-secondary rounded-pill" style="font-size: 0.78rem;">
                                Tampilkan Semua Tanggal
                            </a>
                        @else
                            <span class="badge bg-light text-muted border px-3 py-2 rounded-pill small">
                                <i class="bi bi-collection me-1"></i> Menampilkan Semua Tanggal
                            </span>
                            <a href="{{ route('upt.surat-tugas.create', array_merge(request()->all(), ['filter_harian' => '1', 'tanggal' => $selectedTanggal])) }}"
                               class="btn btn-sm btn-outline-danger rounded-pill" style="font-size: 0.78rem;">
                                <i class="bi bi-funnel me-1"></i> Filter Real-time Tanggal Ini
                            </a>
                        @endif
                    </div>
                </div>

                @error('pengaduan_ids')<div class="text-danger small mb-2"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</div>@enderror

                <div id="hiddenSelectedInputs"></div>

                
                <div class="mb-3">
                    <div class="input-group" style="max-width:380px">
                        <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                        <input type="text" name="search_pengaduan" form="searchForm" class="form-control border-start-0 ps-0 shadow-none"
                               placeholder="Cari pelapor, lokasi, kecamatan..."
                               value="{{ request('search_pengaduan') }}"
                               id="searchPengaduanInput">
                        <button class="btn btn-outline-secondary" type="submit" form="searchForm"><i class="bi bi-search"></i></button>
                        @if(request('search_pengaduan'))
                            <a href="{{ route('upt.surat-tugas.create', array_filter(['pengaduan_id' => request('pengaduan_id'), 'tanggal' => $selectedTanggal, 'filter_harian' => $filterHarian])) }}"
                               class="btn btn-outline-secondary">
                                <i class="bi bi-x"></i>
                            </a>
                        @endif
                    </div>
                </div>

                
                <div class="border rounded-3 overflow-hidden">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="px-3 py-3 text-center" style="width:50px">
                                        <input class="form-check-input" type="checkbox" id="checkAllPage" title="Pilih semua di halaman ini">
                                    </th>
                                    <th class="px-3 py-3 text-center" style="width:50px">No</th>
                                    <th class="px-3 py-3">Tanggal</th>
                                    <th class="px-3 py-3">Pelapor / Kecamatan</th>
                                    <th class="px-3 py-3">Lokasi</th>
                                    <th class="px-3 py-3">Prioritas</th>
                                    <th class="px-3 py-3">Uraian Gangguan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($pengaduans as $index => $pengaduan)
                                    @php
                                        $prio  = strtolower($pengaduan->prioritas ?? 'medium');
                                        $pClass = match($prio) { 'high' => 'badge-priority-high', 'low' => 'badge-priority-low', default => 'badge-priority-medium' };
                                        $pLabel = match($prio) { 'high' => 'Tinggi', 'low' => 'Rendah', default => 'Sedang' };
                                        $isSelected = ($selectedPengaduan && $selectedPengaduan->id == $pengaduan->id);
                                        $wasOldSelected = is_array(old('pengaduan_ids')) && in_array($pengaduan->id, old('pengaduan_ids'));
                                    @endphp
                                    <tr class="pengaduan-row {{ ($isSelected || $wasOldSelected) ? 'table-primary' : '' }}"
                                        data-id="{{ $pengaduan->id }}">
                                        <td class="text-center px-3 py-3">
                                            <input class="form-check-input pengaduan-check" type="checkbox"
                                                   data-id="{{ $pengaduan->id }}"
                                                   {{ ($isSelected || $wasOldSelected) ? 'checked' : '' }}>
                                        </td>
                                        <td class="text-center px-3 py-3 text-muted fw-medium">{{ $pengaduans->firstItem() + $index }}</td>
                                        <td class="px-3 py-3">
                                            <span class="text-dark fw-medium d-block">{{ $pengaduan->created_at->translatedFormat('d M Y') }}</span>
                                            <small class="text-muted">{{ $pengaduan->created_at->format('H:i') }}</small>
                                        </td>
                                        <td class="px-3 py-3">
                                            <span class="fw-semibold d-block">{{ $pengaduan->nama_pelapor }}</span>
                                            <small class="text-muted"><i class="bi bi-geo-alt me-1"></i>{{ $pengaduan->kecamatan }}</small>
                                        </td>
                                        <td class="px-3 py-3">
                                            <span class="text-dark">{{ Str::limit($pengaduan->lokasi, 40) }}</span>
                                        </td>
                                        <td class="px-3 py-3">
                                            <span class="{{ $pClass }}">{{ $pLabel }}</span>
                                        </td>
                                        <td class="px-3 py-3">
                                            <span class="text-muted small">{{ Str::limit($pengaduan->uraian_gangguan, 50) }}</span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-5 text-muted">
                                            <i class="bi bi-inbox fs-4 d-block mb-2"></i>
                                            Tidak ada pengaduan yang sudah diverifikasi.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="px-4 py-3 bg-light border-top d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <small class="text-muted">
                            @if($pengaduans->total() > 0)
                                Menampilkan {{ $pengaduans->firstItem() }}–{{ $pengaduans->lastItem() }}
                                dari <strong>{{ $pengaduans->total() }}</strong> pengaduan
                            @else
                                Tidak ada data
                            @endif
                        </small>
                        @if($pengaduans->hasPages())
                            <div class="pagination-wrap">
                                {{ $pengaduans->onEachSide(1)->links('pagination::bootstrap-5') }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            
            <div class="text-end mt-4">
                <a href="{{ route('upt.surat-tugas.index') }}" class="btn btn-dishub-secondary me-2">Batal</a>
                <button type="submit" class="btn btn-dishub-primary" id="btnSimpan">
                    <i class="bi bi-save me-1"></i> Simpan Surat Tugas
                </button>
            </div>
        </form>
    </div>
</div>

@push('styles')
<style>
.team-option-box {
    background: #f8fafc;
    border: 2px solid #e2e8f0;
    cursor: pointer;
    transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
    position: relative;
}
.team-option-box:hover {
    border-color: #94a3b8;
    transform: translateY(-2px);
    box-shadow: 0 6px 18px rgba(0, 0, 0, 0.06);
}
.team-active-putih {
    background: #f0f7ff !important;
    border-color: #0d6efd !important;
    box-shadow: 0 6px 20px rgba(13, 110, 253, 0.15) !important;
}
.team-active-merah {
    background: #fff5f5 !important;
    border-color: #dc3545 !important;
    box-shadow: 0 6px 20px rgba(220, 53, 69, 0.15) !important;
}
.cursor-pointer {
    cursor: pointer;
}
.teknisi-item-card {
    transition: all 0.18s ease;
}
.teknisi-item-card:hover {
    border-color: #94a3b8;
    background-color: #f1f5f9 !important;
}
</style>
@endpush

@push('scripts')
<script>
window.pilihTim = function(team, autoCheck = true) {
    const radioPutih = document.getElementById('radio_tim_putih');
    const radioMerah = document.getElementById('radio_tim_merah');
    const cardPutih  = document.getElementById('cardTeamPutih');
    const cardMerah  = document.getElementById('cardTeamMerah');
    const badgePutih = document.getElementById('badgePutih');
    const badgeMerah = document.getElementById('badgeMerah');

    if (team === 'putih') {
        if (radioPutih) radioPutih.checked = true;
        if (cardPutih) cardPutih.classList.add('team-active-putih');
        if (cardMerah) cardMerah.classList.remove('team-active-merah');
        if (badgePutih) badgePutih.style.display = '';
        if (badgeMerah) badgeMerah.style.display = 'none';

        if (autoCheck) {
            document.querySelectorAll('.teknisi-checkbox').forEach(cb => {
                cb.checked = (cb.dataset.team === 'putih');
                syncTeknisiCardState(cb);
            });
        }
    } else if (team === 'merah') {
        if (radioMerah) radioMerah.checked = true;
        if (cardMerah) cardMerah.classList.add('team-active-merah');
        if (cardPutih) cardPutih.classList.remove('team-active-putih');
        if (badgeMerah) badgeMerah.style.display = '';
        if (badgePutih) badgePutih.style.display = 'none';

        if (autoCheck) {
            document.querySelectorAll('.teknisi-checkbox').forEach(cb => {
                cb.checked = (cb.dataset.team === 'merah');
                syncTeknisiCardState(cb);
            });
        }
    }
    updateTeknisiCounter();
};

window.syncTeknisiCardState = function(cb) {
    const card = document.getElementById('card_teknisi_' + cb.value);
    if (!card) return;
    if (cb.checked) {
        card.classList.add('border-primary', 'bg-primary-subtle');
        card.classList.remove('bg-light');
    } else {
        card.classList.remove('border-primary', 'bg-primary-subtle');
        card.classList.add('bg-light');
    }
    updateTeknisiCounter();
};

window.toggleTeknisi = function(id) {
    const cb = document.getElementById('tek_' + id);
    if (!cb) return;
    cb.checked = !cb.checked;
    syncTeknisiCardState(cb);
};

window.updateTeknisiCounter = function() {
    const checked = document.querySelectorAll('.teknisi-checkbox:checked').length;
    const badge = document.getElementById('teknisiCountBadge');
    if (badge) {
        badge.textContent = checked + ' teknisi dipilih';
    }
};

window.pilihSemuaAnggotaTimAktif = function() {
    const activeTeamRadio = document.querySelector('input[name="tim"]:checked');
    if (!activeTeamRadio) {
        alert('Silakan pilih Tim Putih atau Tim Merah terlebih dahulu.');
        return;
    }
    document.querySelectorAll('.teknisi-checkbox').forEach(cb => {
        if (cb.dataset.team === activeTeamRadio.value) {
            cb.checked = true;
        }
        syncTeknisiCardState(cb);
    });
};

window.kosongkanTeknisi = function() {
    document.querySelectorAll('.teknisi-checkbox').forEach(cb => {
        cb.checked = false;
        syncTeknisiCardState(cb);
    });
};

(function () {
    const selected = new Set();

    document.querySelectorAll('.pengaduan-check:checked').forEach(cb => {
        selected.add(parseInt(cb.dataset.id));
    });

    function sync() {
        document.getElementById('selectedCount').textContent = selected.size + ' dipilih';

        const container = document.getElementById('hiddenSelectedInputs');
        container.innerHTML = '';
        selected.forEach(id => {
            const inp = document.createElement('input');
            inp.type  = 'hidden';
            inp.name  = 'pengaduan_ids[]';
            inp.value = id;
            container.appendChild(inp);
        });

        document.querySelectorAll('.pengaduan-check').forEach(cb => {
            const id = parseInt(cb.dataset.id);
            cb.checked = selected.has(id);
            cb.closest('tr').classList.toggle('table-primary', selected.has(id));
        });

        const all  = document.querySelectorAll('.pengaduan-check');
        const chkd = document.querySelectorAll('.pengaduan-check:checked');
        const chkAll = document.getElementById('checkAllPage');
        if (all.length === 0) { chkAll.indeterminate = false; chkAll.checked = false; }
        else if (chkd.length === all.length) { chkAll.indeterminate = false; chkAll.checked = true; }
        else if (chkd.length === 0) { chkAll.indeterminate = false; chkAll.checked = false; }
        else { chkAll.indeterminate = true; }
    }

    document.querySelectorAll('.pengaduan-check').forEach(cb => {
        cb.addEventListener('change', function () {
            const id = parseInt(this.dataset.id);
            if (this.checked) selected.add(id);
            else selected.delete(id);
            sync();
        });
    });

    document.getElementById('checkAllPage')?.addEventListener('change', function () {
        document.querySelectorAll('.pengaduan-check').forEach(cb => {
            const id = parseInt(cb.dataset.id);
            if (this.checked) selected.add(id);
            else selected.delete(id);
        });
        sync();
    });

    document.querySelectorAll('.pengaduan-row').forEach(row => {
        row.addEventListener('click', function (e) {
            if (e.target.closest('input[type=checkbox]')) return;
            const cb = this.querySelector('.pengaduan-check');
            if (!cb) return;
            cb.checked = !cb.checked;
            cb.dispatchEvent(new Event('change'));
        });
        row.style.cursor = 'pointer';
    });

    document.getElementById('searchPengaduanInput')?.addEventListener('keydown', function (e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            document.getElementById('searchForm').submit();
        }
    });

    document.getElementById('formSuratTugas').addEventListener('submit', function (e) {
        const teamSelected = document.querySelector('input[name="tim"]:checked');
        if (!teamSelected) {
            e.preventDefault();
            alert('Silakan pilih Tim Penugasan (Tim Putih atau Tim Merah).');
            return;
        }

        if (selected.size === 0) {
            e.preventDefault();
            alert('Pilih minimal satu pengaduan terkait sebelum menyimpan.');
            return;
        }
    });

    const inputTgl = document.getElementById('inputTanggal');
    const inputNoSurat = document.getElementById('inputNomorSurat');
    if (inputTgl && inputNoSurat) {
        inputTgl.addEventListener('change', function () {
            const val = this.value;
            if (!val) return;

            fetch(`{{ route('upt.surat-tugas.generate-nomor') }}?tanggal=${encodeURIComponent(val)}`)
                .then(res => res.json())
                .then(data => {
                    if (data && data.nomor_surat) {
                        inputNoSurat.value = data.nomor_surat;
                    }
                })
                .catch(err => console.error('Error fetching register number:', err));

            const filterHarian = '{{ $filterHarian }}';
            if (filterHarian === '1') {
                const url = new URL(window.location.href);
                url.searchParams.set('tanggal', val);
                window.location.href = url.toString();
            }
        });
    }

    sync();

    const initialTeam = '{{ old('tim') }}';
    if (initialTeam === 'putih' || initialTeam === 'merah') {
        pilihTim(initialTeam, false);
    } else {
        updateTeknisiCounter();
    }
})();
</script>
@endpush
@endsection
