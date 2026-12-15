@extends('layouts.admin')

@section('title', 'Data Laporan Pekerjaan')
@section('page-header', 'Data Laporan Hasil Pekerjaan')

@section('content')
<div class="page-header-wrap mb-3">
    <div>
        <h1 class="page-title">Data Laporan Hasil Pekerjaan</h1>
        <p class="page-desc">Riwayat laporan pekerjaan perbaikan PJU yang telah diselesaikan di lapangan.</p>
    </div>
    <div class="d-flex align-items-center gap-2">
        <span class="text-muted small">
            Total: <strong class="text-primary fs-6">{{ number_format($totalLaporan, 0, ',', '.') }}</strong> Laporan
        </span>
    </div>
</div>

<div class="card card-pju mb-4">
    <div class="p-3 bg-white border-bottom">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            
            <div class="d-inline-flex p-1 bg-light border rounded-pill gap-1 overflow-x-auto text-nowrap">
                <a href="{{ route('teknisi.laporan.index', array_merge(request()->except(['mode', 'page']), ['mode' => 'harian'])) }}"
                   class="btn btn-xs rounded-pill px-3 py-1 fw-semibold transition-all {{ $mode === 'harian' ? 'btn-primary text-white shadow-sm' : 'text-muted border-0 bg-transparent' }}">
                    <i class="bi bi-calendar-day me-1"></i> Per Hari
                </a>
                <a href="{{ route('teknisi.laporan.index', array_merge(request()->except(['mode', 'page']), ['mode' => 'mingguan'])) }}"
                   class="btn btn-xs rounded-pill px-3 py-1 fw-semibold transition-all {{ $mode === 'mingguan' ? 'btn-primary text-white shadow-sm' : 'text-muted border-0 bg-transparent' }}">
                    <i class="bi bi-calendar-week me-1"></i> Per Minggu
                </a>
                <a href="{{ route('teknisi.laporan.index', array_merge(request()->except(['mode', 'page']), ['mode' => 'bulanan'])) }}"
                   class="btn btn-xs rounded-pill px-3 py-1 fw-semibold transition-all {{ $mode === 'bulanan' ? 'btn-primary text-white shadow-sm' : 'text-muted border-0 bg-transparent' }}">
                    <i class="bi bi-calendar-month me-1"></i> Per Bulan
                </a>
                <a href="{{ route('teknisi.laporan.index', array_merge(request()->except(['mode', 'page']), ['mode' => 'triwulan'])) }}"
                   class="btn btn-xs rounded-pill px-3 py-1 fw-semibold transition-all {{ $mode === 'triwulan' ? 'btn-primary text-white shadow-sm' : 'text-muted border-0 bg-transparent' }}">
                    <i class="bi bi-calendar-range me-1"></i> Per Triwulan
                </a>
                <a href="{{ route('teknisi.laporan.index', array_merge(request()->except(['mode', 'page']), ['mode' => 'all'])) }}"
                   class="btn btn-xs rounded-pill px-3 py-1 fw-semibold transition-all {{ $mode === 'all' ? 'btn-primary text-white shadow-sm' : 'text-muted border-0 bg-transparent' }}">
                    <i class="bi bi-list-task me-1"></i> Semua Riwayat
                </a>
            </div>

            <div class="text-muted small">
                Periode aktif: <strong class="text-dark">{{ $periodeText }}</strong>
            </div>
        </div>
    </div>

    
    <div class="p-3 bg-light-subtle border-bottom">
        <form action="{{ route('teknisi.laporan.index') }}" method="GET" id="filterForm">
            <input type="hidden" name="mode" value="{{ $mode }}">

            <div class="row g-2 align-items-end">
                @if($mode === 'harian')
                    <div class="col-12 col-sm-6 col-md-3">
                        <label for="tekLapIdxTanggalKegiatan" class="form-label small fw-bold text-muted mb-1">Tanggal Kegiatan</label>
                        <input id="tekLapIdxTanggalKegiatan" type="date" name="tanggal" class="form-control form-control-sm rounded-3" value="{{ $tanggal }}" onchange="this.form.submit()">
                    </div>
                @elseif($mode === 'mingguan')
                    <div class="col-6 col-sm-6 col-md-3">
                        <label for="tekLapIdxTanggalMulaiSenin" class="form-label small fw-bold text-muted mb-1">Tanggal Mulai (Senin)</label>
                        <input id="tekLapIdxTanggalMulaiSenin" type="date" name="tanggal_awal" class="form-control form-control-sm rounded-3" value="{{ $tanggalAwal }}" onchange="this.form.submit()">
                    </div>
                    <div class="col-6 col-sm-6 col-md-3">
                        <label for="tekLapIdxTanggalSelesaiMinggu" class="form-label small fw-bold text-muted mb-1">Tanggal Selesai (Minggu)</label>
                        <input id="tekLapIdxTanggalSelesaiMinggu" type="date" name="tanggal_akhir" class="form-control form-control-sm rounded-3" value="{{ $tanggalAkhir }}" onchange="this.form.submit()">
                    </div>
                @elseif($mode === 'bulanan')
                    <div class="col-6 col-sm-6 col-md-2">
                        <label for="tekLapIdxBulan" class="form-label small fw-bold text-muted mb-1">Bulan</label>
                        <select id="tekLapIdxBulan" name="bulan" class="form-select form-select-sm rounded-3" onchange="this.form.submit()">
                            @foreach($monthNames as $val => $mLabel)
                                <option value="{{ $val }}" {{ (int)$bulan === (int)$val ? 'selected' : '' }}>{{ $mLabel }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-6 col-sm-6 col-md-2">
                        <label for="tekLapIdxTahun" class="form-label small fw-bold text-muted mb-1">Tahun</label>
                        <select id="tekLapIdxTahun" name="tahun" class="form-select form-select-sm rounded-3" onchange="this.form.submit()">
                            @foreach($availableYears as $yr)
                                <option value="{{ $yr }}" {{ (int)$tahun === (int)$yr ? 'selected' : '' }}>{{ $yr }}</option>
                            @endforeach
                        </select>
                    </div>
                @elseif($mode === 'triwulan')
                    <div class="col-6 col-sm-6 col-md-3">
                        <label for="tekLapIdxTriwulan" class="form-label small fw-bold text-muted mb-1">Triwulan</label>
                        <select id="tekLapIdxTriwulan" name="triwulan" class="form-select form-select-sm rounded-3" onchange="this.form.submit()">
                            <option value="Q1" {{ $triwulan === 'Q1' ? 'selected' : '' }}>Triwulan I (Jan - Mar)</option>
                            <option value="Q2" {{ $triwulan === 'Q2' ? 'selected' : '' }}>Triwulan II (Apr - Jun)</option>
                            <option value="Q3" {{ $triwulan === 'Q3' ? 'selected' : '' }}>Triwulan III (Jul - Sep)</option>
                            <option value="Q4" {{ $triwulan === 'Q4' ? 'selected' : '' }}>Triwulan IV (Okt - Des)</option>
                        </select>
                    </div>
                    <div class="col-6 col-sm-6 col-md-2">
                        <label for="tekLapIdxTahun2" class="form-label small fw-bold text-muted mb-1">Tahun</label>
                        <select id="tekLapIdxTahun2" name="tahun_triwulan" class="form-select form-select-sm rounded-3" onchange="this.form.submit()">
                            @foreach($availableYears as $yr)
                                <option value="{{ $yr }}" {{ (int)$tahunTriwulan === (int)$yr ? 'selected' : '' }}>{{ $yr }}</option>
                            @endforeach
                        </select>
                    </div>
                @endif

                <div class="col-12 col-sm-8 {{ $mode === 'all' ? 'col-md-9' : 'col-md-4' }}">
                    <label for="inputSearchTeknisi" class="form-label small fw-bold text-muted mb-1">Pencarian</label>
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" id="inputSearchTeknisi" class="form-control border-start-0 ps-0 shadow-none" value="{{ request('search') }}" placeholder="Cari nomor surat, uraian, lokasi..." autocomplete="off">
                        @if(request('search'))
                            <a href="{{ route('teknisi.laporan.index', array_merge(request()->except(['search', 'page']), ['mode' => $mode])) }}" class="btn btn-outline-secondary border-start-0" title="Hapus pencarian">
                                <i class="bi bi-x-lg"></i>
                            </a>
                        @endif
                        <button type="submit" class="btn btn-sm btn-dishub-primary px-3">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                </div>

                <div class="col-12 col-sm-4 col-md-2 d-flex gap-1">
                    <a href="{{ route('teknisi.laporan.index', ['mode' => $mode]) }}" class="btn btn-sm btn-light border w-100 d-flex align-items-center justify-content-center gap-1" title="Reset Filter">
                        <i class="bi bi-arrow-counterclockwise"></i>
                        <span>Reset</span>
                    </a>
                </div>
            </div>
        </form>
    </div>

    
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 modern-table" style="font-size: 13.5px;">
            <thead>
                <tr>
                    <th class="ps-4 text-center" style="width: 45px;">No</th>
                    <th class="text-nowrap" style="width: 120px;">Tanggal</th>
                    <th style="min-width: 140px;">No. Surat Tugas</th>
                    <th style="min-width: 180px;">Lokasi</th>
                    <th style="min-width: 150px;">Pelapor</th>
                    <th style="min-width: 180px;">Uraian Perbaikan</th>
                    <th style="min-width: 150px;">Barang</th>
                    <th class="text-center" style="width: 60px;">TTD</th>
                    <th class="text-center pe-4" style="width: 60px;">Aksi</th>
                </tr>
            </thead>    
            <tbody>
                @forelse($laporans as $lap)
                    <tr>
                        <td class="ps-4 text-center text-muted fw-semibold">{{ $laporans->firstItem() + $loop->index }}</td>
                        <td class="text-nowrap">
                            <div class="fw-semibold text-dark">{{ \Carbon\Carbon::parse($lap->tanggal_kerja)->translatedFormat('d M Y') }}</div>
                            <div class="text-muted" style="font-size: 0.72rem;">{{ \Carbon\Carbon::parse($lap->tanggal_kerja)->translatedFormat('l') }}</div>
                        </td>
                        <td>
                            <div class="fw-bold text-primary text-break lh-sm" style="max-width: 180px; word-break: break-word;">
                                {{ $lap->suratTugas->nomor_surat ?? ('#ST-' . $lap->surat_tugas_id) }}
                            </div>
                        </td>
                        <td>
                            <div class="fw-semibold text-dark text-truncate" style="max-width: 220px;" title="{{ $lap->pengaduan->lokasi ?? '-' }}">
                                {{ $lap->pengaduan->lokasi ?? '-' }}
                            </div>
                            @if(!empty($lap->pengaduan->kecamatan) || !empty($lap->pengaduan->kelurahan))
                                <div class="text-muted d-flex align-items-center gap-1 mt-1" style="font-size: 0.73rem;">
                                    <i class="bi bi-geo-alt text-secondary"></i>
                                    <span class="text-truncate" style="max-width: 200px;">
                                        {{ $lap->pengaduan->kecamatan ?? '' }}{{ (!empty($lap->pengaduan->kecamatan) && !empty($lap->pengaduan->kelurahan)) ? ' • ' : '' }}{{ $lap->pengaduan->kelurahan ?? '' }}
                                    </span>
                                </div>
                            @endif
                        </td>
                        <td>
                            <div class="fw-medium text-dark text-truncate" style="max-width: 160px;" title="{{ $lap->pengaduan->nama_pelapor ?? '-' }}">
                                <i class="bi bi-person me-1 text-muted"></i>{{ $lap->pengaduan->nama_pelapor ?? '-' }}
                            </div>
                            @if(!empty($lap->pengaduan->no_hp ?? $lap->pengaduan->nomor_telepon))
                                <div class="text-muted mt-1" style="font-size: 0.73rem;">
                                    <i class="bi bi-telephone me-1 text-muted"></i>{{ $lap->pengaduan->no_hp ?? $lap->pengaduan->nomor_telepon }}
                                </div>
                            @endif
                        </td>
                        <td>
                            <div class="text-dark text-truncate" style="max-width: 220px;" title="{{ $lap->uraian_perbaikan }}">
                                {{ $lap->uraian_perbaikan }}
                            </div>
                        </td>
                        <td>
                            @if($lap->barangs->isNotEmpty())
                                <div class="d-flex flex-column gap-1">
                                    @foreach($lap->barangs as $brg)
                                        <div class="text-dark lh-sm" style="font-size: 0.8rem;">
                                            <span>&bull; {{ $brg->nama_barang }}</span>
                                            <span class="text-muted" style="font-size: 0.72rem;">({{ (float)($brg->pivot->jumlah_dipakai ?? 1) }} {{ $brg->satuan }})</span>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td class="text-center align-middle">
                            @if($lap->ttd_warga)
                                <i class="bi bi-check-circle-fill text-success fs-5" title="Sudah bertanda tangan warga"></i>
                            @else
                                <span class="text-muted fs-6" title="Belum ada tanda tangan warga">—</span>
                            @endif
                        </td>
                        <td class="text-center align-middle pe-4">
                            <a href="{{ route('teknisi.laporan.show', $lap->id) }}" class="btn btn-sm btn-outline-secondary" title="Lihat Detail Laporan">
                                <i class="bi bi-eye"></i>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center py-5">
                            <div class="empty-state py-3">
                                <i class="bi bi-inbox text-muted display-6"></i>
                                <h6 class="fw-bold text-dark mt-2 mb-1">Belum Ada Laporan Hasil Pekerjaan</h6>
                                <p class="text-muted small mb-3">Tidak ditemukan data laporan untuk periode <strong>{{ $periodeText }}</strong>.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($laporans->hasPages())
        <div class="p-3 border-top d-flex justify-content-between align-items-center flex-wrap gap-2">
            <span class="text-muted small">
                Menampilkan {{ $laporans->firstItem() }} - {{ $laporans->lastItem() }} dari {{ $laporans->total() }} laporan
            </span>
            <div>
                {{ $laporans->onEachSide(1)->links('pagination::bootstrap-5') }}
            </div>
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('inputSearchTeknisi');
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

