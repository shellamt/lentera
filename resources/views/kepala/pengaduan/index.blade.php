@extends('layouts.admin')

@section('title', 'Monitoring Data Pengaduan PJU')

@section('content')
<div class="page-header-wrap">
    <div>
        <h1 class="page-title">Data Pengaduan PJU</h1>
        <p class="page-desc">Monitoring laporan pengaduan masyarakat Kota Cirebon (mode baca / read-only).</p>
    </div>
    <div class="d-flex align-items-center gap-2">
        <a href="{{ route('kepala.pengaduan.histori') }}" class="btn btn-outline-primary">
            <i class="bi bi-clock-history me-1"></i> History Pengaduan
        </a>
    </div>
</div>

<div class="card card-pju mb-4">
    <div class="card-pju-header py-3 px-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
        <h2 class="card-pju-title mb-0"><i class="bi bi-funnel me-1 text-primary"></i> Filter Pengaduan Harian</h2>
    </div>
    <div class="p-4 bg-light-subtle rounded-bottom-4">
        <form id="formFilterPengaduan" action="{{ route('kepala.pengaduan.index') }}" method="GET" class="row g-2 g-sm-3 align-items-end">
            <div class="col-12 col-sm-6 col-lg-3">
                <label for="kepalaPengaduanTanggal" class="form-label small fw-bold text-muted mb-1">Tanggal Pengaduan</label>
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0"><i class="bi bi-calendar3 text-primary"></i></span>
                    <input type="date" name="tanggal" id="kepalaPengaduanTanggal" class="form-control border-start-0 shadow-none"
                           value="{{ $isAllDates ? '' : $filterTanggal }}" onchange="this.form.submit()">
                </div>
            </div>

            <div class="col-6 col-sm-6 col-lg-2">
                <label for="kepalaPengaduanStatus" class="form-label small fw-bold text-muted mb-1">Status</label>
                <select name="status" id="kepalaPengaduanStatus" class="form-select shadow-none" onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    <option value="baru" {{ request('status') == 'baru' ? 'selected' : '' }}>Baru</option>
                    <option value="diproses" {{ in_array(request('status'), ['diproses', 'diverifikasi', 'ditugaskan', 'dikerjakan']) ? 'selected' : '' }}>Diproses</option>
                    <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                    <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                </select>
            </div>

            <div class="col-6 col-sm-6 col-lg-2">
                <label for="kepalaPengaduanPrioritas" class="form-label small fw-bold text-muted mb-1">Prioritas</label>
                <select name="prioritas" id="kepalaPengaduanPrioritas" class="form-select shadow-none" onchange="this.form.submit()">
                    <option value="">Semua Prioritas</option>
                    <option value="high" {{ request('prioritas') == 'high' ? 'selected' : '' }}>Tinggi</option>
                    <option value="medium" {{ request('prioritas') == 'medium' ? 'selected' : '' }}>Sedang</option>
                    <option value="low" {{ request('prioritas') == 'low' ? 'selected' : '' }}>Rendah</option>
                </select>
            </div>

            <div class="col-6 col-sm-6 col-lg-2">
                <label for="kepalaPengaduanKecamatan" class="form-label small fw-bold text-muted mb-1">Kecamatan</label>
                <select name="kecamatan" id="kepalaPengaduanKecamatan" class="form-select shadow-none" onchange="this.form.submit()">
                    <option value="">Semua Kecamatan</option>
                    @foreach($kecamatans as $kec)
                        <option value="{{ $kec }}" {{ request('kecamatan') == $kec ? 'selected' : '' }}>{{ $kec }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-12 col-sm-6 col-lg-3">
                <label for="kepalaPengaduanSearch" class="form-label small fw-bold text-muted mb-1">Cari Kata Kunci</label>
                <div class="input-group">
                    <input type="text" name="search" id="kepalaPengaduanSearch" class="form-control shadow-none" placeholder="Tiket (H-01) / Nama / Lokasi..." value="{{ request('search') }}" autocomplete="off">
                    <button type="submit" class="btn btn-dishub-primary px-3"><i class="bi bi-search"></i></button>
                    @if(request()->hasAny(['tanggal', 'status', 'prioritas', 'kecamatan', 'search', 'bulan', 'tahun']))
                        <a href="{{ route('kepala.pengaduan.index') }}" class="btn btn-outline-secondary" title="Reset Filter"><i class="bi bi-arrow-counterclockwise"></i></a>
                    @endif
                </div>
            </div>
        </form>
    </div>
</div>

<div class="card card-pju">
    <div class="card-pju-header py-3 px-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <div class="d-flex align-items-center gap-2">
                <h2 class="h6 fw-bold text-dark mb-0">Daftar Pengaduan</h2>
                @if(!$isAllDates && $filterTanggal)
                    <span class="badge text-primary px-2 py-1 small">
                        <i class="bi bi-calendar2-day me-1"></i> {{ \Carbon\Carbon::parse($filterTanggal)->translatedFormat('l, d F Y') }}
                    </span>
                @else
                    <span class="badge bg-secondary-subtle text-secondary border px-2 py-1 small">
                        <i class="bi bi-collection me-1"></i> Semua Tanggal
                    </span>
                @endif
            </div>
            <span class="text-muted small mt-1 d-block">Menampilkan {{ $pengaduans->firstItem() ?? 0 }} - {{ $pengaduans->lastItem() ?? 0 }} dari total {{ number_format($pengaduans->total(), 0, ',', '.') }} data</span>
        </div>
        <div class="d-flex align-items-center gap-2 flex-wrap">
            @if(!$isAllDates)
                <a href="{{ request()->fullUrlWithQuery(['tanggal' => 'all', 'page' => null]) }}" class="btn btn-sm btn-outline-secondary py-1 px-2" style="font-size: 0.78rem;">
                    <i class="bi bi-collection me-1"></i> Lihat Semua Tanggal
                </a>
            @else
                <a href="{{ route('kepala.pengaduan.index') }}" class="btn btn-sm btn-outline-primary py-1 px-2" style="font-size: 0.78rem;">
                    <i class="bi bi-calendar2-day me-1"></i> Tampilkan Hari Ini
                </a>
            @endif
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 modern-table">
            <thead>
                <tr>
                    <th class="ps-4" style="width: 5%;">No</th>
                    <th style="width: 11%;">Tiket</th>
                    <th style="width: 9%;">Prioritas</th>
                    <th style="width: 14%;">Pelapor</th>
                    <th style="width: 18%;">Lokasi</th>
                    <th style="width: 18%;">Uraian Gangguan</th>
                    <th style="width: 11%;">Tanggal</th>
                    <th style="width: 8%;">Status</th>
                    <th class="text-end pe-4" style="width: 6%;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pengaduans as $index => $pengaduan)
                    <tr>
                        <td class="ps-4 text-muted fw-medium">{{ $pengaduans->total() - ($pengaduans->firstItem() + $index - 1) }}</td>
                        <td>
                            @if($pengaduan->nomor_tiket)
                                @php $tMeta = $pengaduan->tiket_badge_meta; @endphp
                                <div class="fw-bold lh-1" style="font-size: 0.9rem; color: {{ $tMeta['text'] }};">{{ $pengaduan->nomor_tiket }}</div>
                                <div class="text-muted mt-1" style="font-size: 0.7rem;">{{ $pengaduan->tiket_tanggal_label }}</div>
                            @else
                                <span class="text-muted fw-semibold">#{{ $pengaduan->id }}</span>
                            @endif
                        </td>
                        <td>
                            @php
                                $prio = strtolower($pengaduan->prioritas ?? 'medium');
                                $prioMeta = match($prio) {
                                    'high'  => ['label' => 'Tinggi', 'textClass' => 'text-danger', 'dotBg' => '#ef4444'],
                                    'low'   => ['label' => 'Rendah', 'textClass' => 'text-success', 'dotBg' => '#10b981'],
                                    default => ['label' => 'Sedang', 'textClass' => 'text-warning-emphasis', 'dotBg' => '#f59e0b'],
                                };
                            @endphp
                            <span class="d-inline-flex align-items-center gap-2 fw-semibold {{ $prioMeta['textClass'] }}" style="font-size: 0.8rem;">
                                <span style="width: 7px; height: 7px; border-radius: 50%; background-color: {{ $prioMeta['dotBg'] }}; display: inline-block;"></span>
                                <span>{{ $prioMeta['label'] }}</span>
                            </span>
                        </td>
                        <td>
                            <div class="fw-bold text-dark">{{ $pengaduan->nama_pelapor }}</div>
                            <div class="text-muted" style="font-size: 0.75rem;">{{ $pengaduan->nomor_telepon }}</div>
                        </td>
                        <td>
                            <div class="fw-semibold text-dark">{{ $pengaduan->lokasi ?? '-' }}</div>
                            <div class="text-muted mt-1" style="font-size: 0.75rem;">
                                <i class="bi bi-geo-alt text-danger"></i> {{ $pengaduan->kecamatan }}, {{ $pengaduan->kelurahan }}
                            </div>
                            @if($pengaduan->titikPju)
                                <div class="mt-1">
                                    <a href="{{ route('kepala.pemetaan.index', ['focus' => $pengaduan->titikPju->id]) }}" class="badge bg-light text-primary border text-decoration-none" style="font-size: 0.68rem;" target="_blank">
                                        <i class="bi bi-geo-alt-fill text-danger"></i> PJU: {{ $pengaduan->titikPju->no_survey ?? ('#' . $pengaduan->titikPju->id) }}
                                    </a>
                                </div>
                            @endif
                        </td>
                        <td>
                            <div class="fw-semibold text-dark">{{ $pengaduan->judul }}</div>
                            @if(!empty($pengaduan->uraian_gangguan))
                                <div class="text-muted mt-1" style="font-size: 0.75rem;">{{ \Illuminate\Support\Str::limit($pengaduan->uraian_gangguan, 80) }}</div>
                            @endif
                        </td>
                        <td>
                            <div class="text-dark fw-medium">{{ $pengaduan->tanggal_kejadian ? \Carbon\Carbon::parse($pengaduan->tanggal_kejadian)->translatedFormat('d F Y') : '-' }}</div>
                            <div class="text-muted" style="font-size: 0.75rem;">{{ $pengaduan->created_at->diffForHumans() }}</div>
                        </td>
                        <td>
                            @php
                                $st = strtolower($pengaduan->status);
                                $statusMap = [
                                    'baru'    => ['label' => 'Baru', 'color' => '#d97706'],
                                    'selesai' => ['label' => 'Selesai', 'color' => '#16a34a'],
                                    'ditolak' => ['label' => 'Ditolak', 'color' => '#dc2626'],
                                ];
                                $stInfo = $statusMap[$st] ?? ['label' => ucfirst($st), 'color' => '#0284c7'];
                            @endphp
                            <span class="fw-semibold" style="color: {{ $stInfo['color'] }}; font-size: 0.8rem;">{{ $stInfo['label'] }}</span>
                        </td>
                        <td class="text-end pe-4 text-nowrap">
                            <a href="{{ route('kepala.pengaduan.show', $pengaduan->id) }}" class="btn btn-sm btn-light border text-primary py-1 px-2 rounded-2" title="Lihat Detail">
                                <i class="bi bi-eye"></i>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center py-5 text-muted">Tidak ada data pengaduan sesuai filter.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($pengaduans->hasPages())
        <div class="p-3 border-top">
            {{ $pengaduans->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
