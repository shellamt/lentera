@extends('layouts.admin')

@section('title', 'Detail Tugas Lapangan')
@section('page-header', 'Detail Surat Tugas & Pengaduan PJU')

@section('content')
<div class="page-header-wrap">
    <div>
        <h1 class="page-title">Detail Surat Tugas #{{ $suratTugas->nomor_surat ?? $suratTugas->id }}</h1>
        <p class="page-desc">Informasi penugasan teknisi dan rincian pengaduan kerusakan PJU terkait.</p>
    </div>
    <div class="d-flex align-items-center gap-2">
        <a href="{{ route('teknisi.tugas.index') }}" class="btn btn-dishub-secondary">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
        @if($suratTugas->laporanPengerjaans->isEmpty())
            <a href="{{ route('teknisi.laporan.create', ['surat_tugas_id' => $suratTugas->id]) }}" class="btn btn-dishub-primary">
                <i class="bi bi-pencil-square me-1"></i> Buat Laporan Hasil Pekerjaan
            </a>
        @endif
    </div>
</div>

<div class="row g-4">
    
    <div class="col-12">
        <div class="card card-pju">
            <div class="card-pju-header py-3 px-3 px-md-4 d-flex justify-content-between align-items-center">
                <h6 class="card-pju-title mb-0"><i class="bi bi-file-earmark-text text-primary me-1"></i> Informasi Surat Tugas</h6>
                <span class="badge {{ $suratTugas->laporanPengerjaans->isNotEmpty() ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-warning-subtle text-warning-emphasis border border-warning-subtle' }} rounded-pill">
                    {{ $suratTugas->laporanPengerjaans->isNotEmpty() ? 'Selesai' : 'Dalam Penugasan' }}
                </span>
            </div>
            <div class="p-3 p-md-4">
                <div class="row g-3">
                    <div class="col-6 col-md-3">
                        <div class="text-muted small">Nomor Surat Tugas</div>
                        <div class="fw-semibold text-dark">{{ $suratTugas->nomor_surat ?? '-' }}</div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="text-muted small">Tanggal Penugasan</div>
                        <div class="fw-semibold text-primary">{{ $suratTugas->tanggal ? \Carbon\Carbon::parse($suratTugas->tanggal)->translatedFormat('d M Y') : '-' }}</div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="text-muted small">Tim Kerja</div>
                        <div class="fw-semibold text-dark">
                            <span class="badge {{ $suratTugas->tim == 'merah' ? 'bg-danger-subtle text-danger border border-danger-subtle' : 'bg-primary-subtle text-primary border border-primary-subtle' }} rounded-pill">
                                Tim {{ ucfirst($suratTugas->tim ?? 'Teknisi') }}
                            </span>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="text-muted small">Diterbitkan Oleh</div>
                        <div class="fw-semibold text-dark">{{ $suratTugas->dibuatOleh->name ?? 'Admin UPT PJU' }}</div>
                    </div>
                    <div class="col-12 pt-2 border-top">
                        <div class="text-muted small mb-1">Daftar Personel Teknisi</div>
                        <div class="d-flex flex-wrap gap-2">
                            @forelse($suratTugas->teknisis as $tek)
                                <span class="badge bg-light text-dark border px-2 py-1">
                                    <i class="bi bi-person me-1 text-primary"></i>{{ $tek->nama ?? $tek->user?->name }}
                                </span>
                            @empty
                                <span class="text-muted small">Belum ada personel terkait.</span>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    
    <div class="col-12">
        @if($suratTugas->laporanPengerjaans->isNotEmpty())
            <div class="card card-pju">
                <div class="card-pju-header py-3 px-3 px-md-4 d-flex justify-content-between align-items-center">
                    <h6 class="card-pju-title mb-0"><i class="bi bi-check-circle-fill text-success me-1"></i> Laporan Pekerjaan Terlampir</h6>
                    <span class="badge bg-success">Telah Dilaporkan</span>
                </div>
                <div class="p-3 p-md-4">
                    @foreach($suratTugas->laporanPengerjaans as $lap)
                        <div class="border-bottom pb-3 mb-3 {{ $loop->last ? 'border-bottom-0 pb-0 mb-0' : '' }}">
                            <div class="small text-muted mb-1">Tanggal Pengerjaan: <strong>{{ \Carbon\Carbon::parse($lap->tanggal_kerja)->translatedFormat('d M Y') }}</strong></div>
                            <div class="small mb-2">
                                <strong>Uraian Tindakan Perbaikan:</strong>
                                <div class="bg-light p-2 rounded border mt-1">{{ $lap->uraian_perbaikan }}</div>
                            </div>
                            @if($lap->barangs->isNotEmpty())
                                <div class="small mb-2">
                                    <strong>Material / Komponen Digunakan:</strong>
                                    <ul class="mb-0 ps-3 mt-1">
                                        @foreach($lap->barangs as $brg)
                                            <li>{{ $brg->nama_barang }} ({{ $brg->pivot->jumlah_dipakai ?? $brg->pivot->jumlah }} {{ $brg->satuan ?? 'unit' }})</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                            @if($lap->foto_bukti)
                                <div class="mt-2">
                                    <span class="small text-muted d-block">Foto Bukti Selesai:</span>
                                    <img src="{{ asset('storage/' . $lap->foto_bukti) }}" alt="Bukti Pengerjaan" class="img-thumbnail mt-1" style="max-height: 120px;">
                                </div>
                            @endif
                            @if($lap->ttd_warga)
                                <div class="mt-2">
                                    <span class="small text-muted d-block">Tanda Tangan Saksi / Warga (<strong>{{ $lap->nama_warga_penandatangan ?: ($lap->pengaduan?->nama_pelapor ?? 'Warga') }}</strong>):</span>
                                    <img src="{{ $lap->ttd_warga }}" alt="TTD Warga" class="border bg-white rounded p-1 mt-1" style="max-height: 70px;">
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @else
            <div class="card card-pju border-0 shadow-sm rounded-4 overflow-hidden" style="border-left: 5px solid #1d58d8 !important;">
                <div class="card-body p-3 p-md-4">
                    <div class="row align-items-center g-3">
                        <div class="col-auto">
                            <div class="bg-primary-subtle text-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 52px; height: 52px;">
                                <i class="bi bi-cone-striped fs-3"></i>
                            </div>
                        </div>
                        <div class="col-12 col-sm">
                            <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                                <h6 class="fw-bold text-dark mb-0">Tugas Lapangan Aktif</h6>
                                <span class="badge bg-primary-subtle text-primary rounded-pill px-2 py-1" style="font-size: 11px;">Aksi Diperlukan</span>
                            </div>
                            <p class="text-muted small mb-0">
                                Silakan lakukan survei dan perbaikan titik PJU di lokasi. Setelah selesai, dokumentasikan hasil pengerjaan, material yang dipakai, serta tanda tangan digital saksi warga setempat.
                            </p>
                        </div>
                        <div class="col-12 col-md-auto text-md-end">
                            <a href="{{ route('teknisi.laporan.create', ['surat_tugas_id' => $suratTugas->id]) }}" class="btn btn-dishub-primary fw-bold px-4 py-2 shadow-sm d-inline-flex align-items-center justify-content-center gap-2 btn-cta-laporan">
                                <i class="bi bi-pencil-square"></i> Buat Laporan Pekerjaan Sekarang
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>

    
    <div class="col-12">
        <div class="card card-pju">
            <div class="card-pju-header py-3 px-3 px-md-4">
                <h6 class="card-pju-title mb-0"><i class="bi bi-geo-alt-fill text-danger me-1"></i> Lokasi & Laporan Kerusakan Terkait ({{ $suratTugas->pengaduans->count() }})</h6>
            </div>
            <div class="p-3 p-md-4">
                @forelse($suratTugas->pengaduans as $pengaduan)
                    <div class="bg-light p-3 rounded-3 border mb-3 {{ $loop->last ? 'mb-0' : '' }}">
                        <div class="d-flex justify-content-between align-items-start mb-2 flex-wrap gap-2">
                            <div>
                                <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                                    <span class="badge bg-primary-subtle text-primary fw-medium">Tiket #{{ $pengaduan->id }}</span>
                                    @php
                                        $prio = strtolower($pengaduan->prioritas ?? 'medium');
                                        $pClass = match($prio) {
                                            'high' => 'badge-priority-high',
                                            'low' => 'badge-priority-low',
                                            default => 'badge-priority-medium'
                                        };
                                    @endphp
                                    <span class="{{ $pClass }}">{{ strtoupper($prio) }}</span>
                                </div>
                                <div class="fw-semibold text-dark">{{ $pengaduan->judul }}</div>
                            </div>
                            <span class="status-pill {{ $pengaduan->status == 'selesai' ? 'status-pill-green' : 'status-pill-sky' }}">
                                <span class="status-dot"></span>
                                {{ ucfirst($pengaduan->status) }}
                            </span>
                        </div>
                        <div class="small text-muted mb-2">
                            <div><i class="bi bi-geo-alt me-1 text-danger"></i> <strong>Lokasi:</strong> {{ $pengaduan->lokasi }}</div>
                            <div><i class="bi bi-map me-1 text-primary"></i> <strong>Wilayah:</strong> Kec. {{ $pengaduan->kecamatan }}, Kel. {{ $pengaduan->kelurahan }}</div>
                            <div><i class="bi bi-person me-1"></i> <strong>Pelapor:</strong> {{ $pengaduan->nama_pelapor }} ({{ $pengaduan->nomor_telepon }})</div>
                            <div><i class="bi bi-calendar me-1"></i> <strong>Tgl Kejadian:</strong> {{ $pengaduan->tanggal_kejadian ? $pengaduan->tanggal_kejadian->translatedFormat('d M Y') : '-' }}</div>
                            @if($pengaduan->titikPju)
                                <div class="mt-2 p-2 bg-white rounded border d-flex flex-wrap justify-content-between align-items-center gap-2">
                                    <div class="small">
                                        <span class="badge bg-primary-subtle text-primary fw-bold"><i class="bi bi-lightning-charge me-1"></i>No Survey: {{ $pengaduan->titikPju->no_survey ?? ('#' . $pengaduan->titikPju->id) }}</span>
                                        @if($pengaduan->titikPju->titik_koordinat)
                                            <span class="text-muted font-monospace ms-1" style="font-size: 12px;">({{ $pengaduan->titikPju->titik_koordinat }})</span>
                                        @endif
                                    </div>
                                    <a href="{{ $pengaduan->titikPju->gmaps_url }}" target="_blank" class="btn btn-sm btn-outline-danger py-1 px-2 fw-semibold" style="font-size: 12px;">
                                        <i class="bi bi-geo-alt-fill me-1"></i>Navigasi Google Maps <i class="bi bi-box-arrow-up-right ms-1" style="font-size: 11px;"></i>
                                    </a>
                                </div>
                            @endif
                        </div>
                        <div class="small p-2 bg-white rounded border">
                            <strong>Uraian Gangguan:</strong>
                            <p class="mb-0 text-secondary">{{ $pengaduan->uraian_gangguan }}</p>
                        </div>
                        @if($pengaduan->foto_lampiran)
                            <div class="mt-2">
                                <span class="small text-muted d-block mb-1"><i class="bi bi-image me-1"></i>Foto Lampiran dari Warga:</span>
                                <img src="{{ Storage::url($pengaduan->foto_lampiran) }}"
                                     alt="Foto Lampiran Pengaduan"
                                     class="img-thumbnail"
                                     style="max-height: 180px; cursor: zoom-in;"
                                     onclick="window.open(this.src, '_blank')"
                                     title="Klik untuk memperbesar">
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="text-muted small p-3 bg-light rounded text-center">
                        Tidak ada tiket pengaduan spesifik yang dilampirkan (Surat Tugas Rutin).
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .btn-cta-laporan {
        width: 100%;
    }
    @media (min-width: 768px) {
        .btn-cta-laporan {
            width: auto;
            white-space: nowrap;
        }
    }
</style>
@endpush
