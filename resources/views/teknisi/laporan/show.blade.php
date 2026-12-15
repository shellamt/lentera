@extends('layouts.admin')

@section('title', 'Detail Laporan Pekerjaan')
@section('page-header', 'Detail Laporan Hasil Pekerjaan Lapangan')

@section('content')
<div class="card card-pju mb-4">
    <div class="card-pju-header">
        <h6 class="card-pju-title"><i class="bi bi-journal-check text-danger me-1"></i> Informasi Laporan Pekerjaan</h6>
        <span class="badge bg-success">Laporan Selesai</span>
    </div>
    <div class="p-4">
        <div class="row g-3 mb-3">
            <div class="col-md-3 col-sm-6">
                <div class="text-muted small">Nomor Surat Tugas Terkait</div>
                <div class="fw-bold text-dark">{{ $laporan->suratTugas->nomor_surat ?? '-' }}</div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="text-muted small">Tanggal Pekerjaan Selesai</div>
                <div class="fw-bold text-danger">{{ \Carbon\Carbon::parse($laporan->tanggal_kerja)->translatedFormat('d F Y') }}</div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="text-muted small">Prioritas Penanganan</div>
                <div>
                    @php
                        $prio = strtolower($laporan->pengaduan->prioritas ?? 'medium');
                    @endphp
                    @if($prio == 'high')
                        <span class="fw-bold text-danger">High</span>
                    @elseif($prio == 'low')
                        <span class="fw-bold text-success">Low</span>
                    @else
                        <span class="fw-bold text-warning">Medium</span>
                    @endif
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="text-muted small">Jam Penanganan Lapangan</div>
                <div class="fw-bold text-dark font-monospace">
                    @if($laporan->waktu_mulai && $laporan->waktu_selesai)
                        <i class="bi bi-clock me-1 text-primary"></i> {{ \Carbon\Carbon::parse($laporan->waktu_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($laporan->waktu_selesai)->format('H:i') }} WIB
                    @else
                        <span class="text-muted fw-normal">-</span>
                    @endif
                </div>
            </div>
            <div class="col-12">
                <div class="text-muted small">Lokasi Pekerjaan</div>
                <div class="fw-bold text-dark"><i class="bi bi-geo-alt-fill text-danger me-1"></i> {{ $laporan->pengaduan->lokasi ?? '-' }}</div>
            </div>
            <div class="col-md-6">
                <div class="text-muted small mb-1">Uraian Gangguan / Laporan Awal</div>
                <div class="bg-light p-2 rounded border small h-100">{{ $laporan->pengaduan->uraian_gangguan ?? '-' }}</div>
            </div>
            <div class="col-md-6">
                <div class="text-muted small mb-1">Hasil / Uraian Perbaikan</div>
                <div class="bg-light p-2 rounded border fw-semibold text-dark h-100">{{ $laporan->uraian_perbaikan ?? '-' }}</div>
            </div>
        </div>

        
        <div class="border-top pt-3 mb-4">
            <h6 class="fw-bold text-dark mb-2"><i class="bi bi-box-seam me-1"></i> Bahan & Material Yang Digunakan:</h6>
            @if($laporan->barangs->isEmpty())
                <p class="text-muted small mb-0">Tidak ada barang yang digunakan / hanya perbaikan mekanis.</p>
            @else
                <ul class="list-group list-group-flush small">
                    @foreach($laporan->barangs as $barang)
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <div>
                                <strong>{{ $barang->nama_barang ?? '-' }}</strong>
                            </div>
                            <span class="badge bg-danger rounded-pill">{{ (int) $barang->pivot->jumlah_dipakai }} {{ $barang->satuan ?? 'buah' }}</span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>

        
        <div class="border-top pt-3">
            <div class="row g-4">
                
                <div class="col-md-6">
                    <h6 class="fw-bold text-dark mb-2"><i class="bi bi-camera me-1"></i> Foto Dokumentasi:</h6>
                    @if($laporan->foto_bukti)
                        <div class="d-inline-block">
                            <a href="{{ asset('storage/' . $laporan->foto_bukti) }}" target="_blank">
                                <img src="{{ asset('storage/' . $laporan->foto_bukti) }}" alt="Foto Bukti" class="rounded border shadow-sm" style="max-height: 180px; width: auto; max-width: 100%; object-fit: cover;">
                            </a>
                            <div class="small fw-semibold text-muted mt-1"><i class="bi bi-zoom-in me-1"></i>Klik foto untuk memperbesar</div>
                        </div>
                    @else
                        <p class="text-muted small mb-0">Tidak ada foto dokumentasi yang dilampirkan.</p>
                    @endif
                </div>

                
                <div class="col-md-6">
                    <h6 class="fw-bold text-dark mb-2"><i class="bi bi-pen-fill text-danger me-1"></i> Tanda Tangan Warga Sekitar:</h6>
                    <div class="text-muted small mb-2">Nama Penandatangan: <span class="fw-bold text-dark">{{ $laporan->nama_warga_penandatangan ?: ($laporan->pengaduan?->nama_pelapor ?? 'Warga Sekitar') }}</span></div>
                    @if($laporan->ttd_warga)
                        <div class="border rounded p-2 bg-white shadow-sm d-inline-block mb-2">
                            <img src="{{ $laporan->ttd_warga }}" alt="Tanda Tangan Digital Warga" class="img-fluid" style="max-height: 140px;">
                        </div>
                        <div>
                            <small class="text-muted"><i class="bi bi-shield-check text-success"></i> Tanda tangan telah divalidasi oleh sistem.</small>
                        </div>
                    @else
                        <p class="text-muted small mb-0">Tidak ada tanda tangan yang dilampirkan.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
