@extends('layouts.admin')

@section('title', 'Detail Pengaduan ' . ($pengaduan->nomor_tiket ?? '#' . $pengaduan->id))

@section('content')
<div class="page-header-wrap mb-4">
    <div>
        <div class="d-flex align-items-center gap-2 flex-wrap mb-1">
            <h1 class="page-title mb-0">Pengaduan {{ $pengaduan->nomor_tiket ?? ('#' . $pengaduan->id) }}</h1>
            @php
                $st = strtolower($pengaduan->status);
                $statusMap = [
                    'baru'         => ['label' => 'Belum Diverifikasi', 'class' => 'status-pill-amber'],
                    'diverifikasi' => ['label' => 'Diverifikasi', 'class' => 'status-pill-sky'],
                    'ditugaskan'   => ['label' => 'Ditugaskan', 'class' => 'status-pill-blue'],
                    'dikerjakan'   => ['label' => 'Sedang Dikerjakan', 'class' => 'status-pill-orange'],
                    'selesai'      => ['label' => 'Selesai', 'class' => 'status-pill-green'],
                    'ditolak'      => ['label' => 'Ditolak', 'class' => 'status-pill-gray'],
                ];
                $stInfo = $statusMap[$st] ?? ['label' => ucfirst($pengaduan->status), 'class' => 'status-pill-gray'];

                $prio = strtolower($pengaduan->prioritas ?? 'medium');
                $pClass = match($prio) {
                    'high' => 'badge-priority-high',
                    'low'  => 'badge-priority-low',
                    default => 'badge-priority-medium',
                };
                $pLabel = match($prio) {
                    'high' => 'Prioritas Tinggi',
                    'low'  => 'Prioritas Rendah',
                    default => 'Prioritas Sedang',
                };
            @endphp
            <span class="status-pill {{ $stInfo['class'] }}">
                <span class="status-dot"></span>
                {{ $stInfo['label'] }}
            </span>
            @if($pengaduan->status !== 'baru' && $pengaduan->status !== 'ditolak')
                <span class="{{ $pClass }}">{{ $pLabel }}</span>
            @endif
        </div>
        <p class="page-desc mb-0">
            Diterima pada {{ $pengaduan->created_at->translatedFormat('d F Y, H:i') }} WIB
            @if($pengaduan->diverifikasi_pada)
                &bull; Diverifikasi oleh <strong>{{ $pengaduan->diverifikasiOleh->name ?? 'Petugas UPT' }}</strong>
            @endif
        </p>
    </div>

    <div class="d-flex align-items-center gap-2">
        @if($pengaduan->titikPju)
            <a href="{{ route('kepala.pemetaan.index', ['focus' => $pengaduan->titikPju->id]) }}" target="_blank" class="btn btn-outline-primary rounded-pill px-3">
                <i class="bi bi-geo-alt-fill text-danger me-1"></i> Lihat di Pemetaan
            </a>
        @endif
        <a href="{{ route('kepala.pengaduan.index') }}" class="btn btn-dishub-secondary rounded-pill px-3">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar
        </a>
    </div>
</div>

@if($pengaduan->status === 'ditolak')
<div class="alert alert-danger border-0 rounded-3 p-4 mb-4">
    <div class="d-flex align-items-center gap-2 mb-1">
        <i class="bi bi-x-circle-fill text-danger fs-5"></i>
        <strong class="fs-6">Laporan Ini Telah Ditolak</strong>
    </div>
    <p class="mb-0 text-dark"><strong>Alasan Penolakan:</strong> {{ $pengaduan->alasan_tolak ?? '-' }}</p>
</div>
@endif

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card card-pju p-4 mb-4">
            <h6 class="fw-bold text-dark mb-3 pb-2 border-bottom">
                <i class="bi bi-chat-left-dots text-primary me-2"></i>Keluhan & Keterangan Warga
            </h6>

            <div class="mb-3">
                <div class="text-muted small d-block mb-1">Pokok Masalah / Jenis Kerusakan</div>
                <div class="fs-5 fw-bold text-dark">{{ $pengaduan->judul }}</div>
            </div>

            <div class="mb-4">
                <div class="text-muted small d-block mb-1">Uraian / Keterangan Warga</div>
                <div class="p-3 bg-light rounded-3 text-dark border" style="line-height: 1.6; white-space: pre-line; font-size: 0.95rem;">
                    {{ $pengaduan->uraian_gangguan }}
                </div>
            </div>

            <div>
                <div class="text-muted small d-block mb-2">Foto Bukti Kerusakan dari Warga</div>
                @if($pengaduan->foto_lampiran)
                    <div class="rounded-3 border overflow-hidden text-center bg-light p-2">
                        <a href="{{ Storage::url($pengaduan->foto_lampiran) }}" target="_blank" title="Klik untuk membuka ukuran penuh">
                            <img src="{{ Storage::url($pengaduan->foto_lampiran) }}"
                                 alt="Foto Lampiran Pengaduan"
                                 class="img-fluid rounded"
                                 style="max-height: 380px; width: auto; object-fit: contain;">
                        </a>
                    </div>
                @else
                    <div class="p-4 bg-light rounded-3 text-center text-muted border">
                        <i class="bi bi-image text-secondary fs-3 d-block mb-1 opacity-50"></i>
                        <span class="small">Warga tidak melampirkan foto</span>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card card-pju p-4 mb-4">
            <h6 class="fw-bold text-dark mb-3 pb-2 border-bottom">
                <i class="bi bi-geo-alt text-primary me-2"></i>Data Pelapor & Titik Lokasi
            </h6>

            <table class="table table-borderless table-sm mb-0 align-middle">
                <tbody>
                    <tr>
                        <td class="text-muted small py-2" style="width: 38%;">Nama Pelapor</td>
                        <td class="py-2"><strong class="text-dark">{{ $pengaduan->nama_pelapor }}</strong></td>
                    </tr>
                    <tr>
                        <td class="text-muted small py-2">No. WhatsApp / HP</td>
                        <td class="py-2 font-monospace fw-bold text-dark">{{ $pengaduan->nomor_telepon }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted small py-2">Kecamatan</td>
                        <td class="py-2"><span class="badge bg-light text-dark border">{{ $pengaduan->kecamatan }}</span></td>
                    </tr>
                    <tr>
                        <td class="text-muted small py-2">Kelurahan</td>
                        <td class="py-2"><span class="badge bg-light text-dark border">{{ $pengaduan->kelurahan }}</span></td>
                    </tr>
                    <tr>
                        <td class="text-muted small py-2 align-top">Lokasi / Patokan</td>
                        <td class="py-2 text-dark">{{ $pengaduan->lokasi }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted small py-2">Tanggal Kejadian</td>
                        <td class="py-2 text-dark">{{ $pengaduan->tanggal_kejadian ? \Carbon\Carbon::parse($pengaduan->tanggal_kejadian)->translatedFormat('d F Y') : '-' }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        @if($pengaduan->suratTugas && $pengaduan->suratTugas->isNotEmpty())
        <div class="card card-pju p-4">
            <h6 class="fw-bold text-dark mb-3 pb-2 border-bottom">
                <i class="bi bi-file-earmark-text text-primary me-2"></i>Monitoring Surat Tugas Terkait
            </h6>
            @foreach($pengaduan->suratTugas as $stItem)
                <div class="{{ !$loop->last ? 'pb-3 mb-3 border-bottom' : '' }}">
                    <div class="small text-muted">Nomor Surat</div>
                    <div class="fw-bold text-dark mb-1">{{ $stItem->nomor_surat }}</div>
                    <div class="small text-muted">Tim Pelaksana</div>
                    <div class="fw-semibold text-dark mb-2">Tim {{ ucfirst($stItem->tim) }}</div>
                    <a href="{{ route('kepala.surat-tugas.show', $stItem->id) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                        <i class="bi bi-eye me-1"></i> Lihat Detail Surat Tugas
                    </a>
                </div>
            @endforeach
        </div>
        @endif
    </div>
</div>
@endsection
