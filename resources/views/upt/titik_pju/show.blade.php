@extends('layouts.admin')

@section('title', 'Detail Titik PJU #' . $item->id)

@section('content')
<div class="page-header-wrap d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3">
    <div>
        <h1 class="page-title">{{ $item->nama_jalan }}</h1>
        <p class="page-desc mb-0">Informasi detail spesifikasi teknis dan lokasi tiang penerangan jalan umum.</p>
    </div>
    <div class="d-flex flex-wrap align-items-center gap-2 w-100 w-sm-auto">
        <a href="{{ route('upt.titik-pju.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Data PJU
        </a>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="row g-3 g-lg-4 mb-4">
    
    <div class="col-12">
        <div class="card card-pju border-0 shadow-sm">
            <div class="card-pju-header py-3 px-3 px-sm-4 d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between gap-2">
                <h2 class="h6 fw-bold text-dark mb-0">
                    <i class="bi bi-geo-alt-fill me-2 text-primary"></i>Lokasi & Administrasi Jalan
                </h2>
                <span class="badge bg-primary-subtle text-primary border px-2 py-1">
                    {{ $item->status_jalan ?? 'Jalan Kota' }}
                </span>
            </div>
            <div class="p-3 p-sm-4">
                <div class="row g-3">
                    <div class="col-12 col-sm-6">
                        <div class="small text-muted fw-semibold">Nama Ruas Jalan</div>
                        <div class="fs-6 fw-bold text-dark">{{ $item->nama_jalan }}</div>
                    </div>
                    <div class="col-12 col-sm-6">
                        <div class="small text-muted fw-semibold">Titik Koordinat</div>
                        <div class="d-flex flex-wrap align-items-center gap-2 mt-1">
                            <span class="fs-6 font-monospace text-primary text-break">
                                {{ $item->titik_koordinat ?? '-' }}
                            </span>
                            @if($item->titik_koordinat)
                                <a href="{{ $item->gmaps_url }}" target="_blank" class="btn btn-sm btn-outline-danger py-0 px-2 fw-semibold" style="font-size: 0.75rem;" title="Buka Lokasi di Google Maps">
                                    <i class="bi bi-geo-alt-fill me-1"></i>Buka di Maps <i class="bi bi-box-arrow-up-right ms-1" style="font-size: 0.65rem;"></i>
                                </a>
                            @endif
                        </div>
                    </div>
                    <div class="col-6 col-sm-4">
                        <div class="small text-muted fw-semibold">Kelurahan</div>
                        <div class="fw-semibold text-dark">{{ $item->kelurahan ?? '-' }}</div>
                    </div>
                    <div class="col-6 col-sm-4">
                        <div class="small text-muted fw-semibold">Kecamatan</div>
                        <div class="fw-semibold text-dark">{{ $item->kecamatan ?? '-' }}</div>
                    </div>
                    <div class="col-12 col-sm-4">
                        <div class="small text-muted fw-semibold">Lebar Jalan</div>
                        <div class="fw-semibold text-dark">{{ $item->lebar_jalan ? $item->lebar_jalan . ' Meter' : '-' }}</div>
                    </div>
                    <div class="col-12 col-sm-6">
                        <div class="small text-muted fw-semibold">Fungsi Jalan</div>
                        <div class="fw-semibold text-dark">{{ $item->fungsi_jalan ?? '-' }}</div>
                    </div>
                    <div class="col-12 col-sm-6">
                        <div class="small text-muted fw-semibold">Status Jalan</div>
                        <div class="fw-semibold text-dark">{{ $item->status_jalan ?? '-' }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    
    <div class="col-12">
        <div class="card card-pju border-0 shadow-sm">
            <div class="card-pju-header py-3 px-3 px-sm-4 d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between gap-2">
                <h2 class="h6 fw-bold text-dark mb-0">
                    <i class="bi bi-lightbulb-fill me-2 text-primary"></i>Spesifikasi Tiang & Lampu
                </h2>
                @if(strtoupper($item->kondisi_lampu) === 'BAIK')
                    <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">
                        <i class="bi bi-check-circle-fill me-1"></i> KONDISI BAIK
                    </span>
                @else
                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1">
                        <i class="bi bi-x-circle-fill me-1"></i> KONDISI RUSAK
                    </span>
                @endif
            </div>
            <div class="p-3 p-sm-4">
                <div class="row g-3">
                    <div class="col-6 col-sm-4">
                        <div class="small text-muted fw-semibold">Jenis Tiang</div>
                        <div class="fw-bold text-dark">{{ $item->jenis_tiang ?? '-' }}</div>
                    </div>
                    <div class="col-6 col-sm-4">
                        <div class="small text-muted fw-semibold">Jenis Lampu</div>
                        <div class="fw-bold text-dark">{{ $item->jenis_lampu ?? '-' }}</div>
                    </div>
                    <div class="col-6 col-sm-4">
                        <div class="small text-muted fw-semibold">Jumlah Lampu</div>
                        <div class="fw-bold text-dark">{{ $item->jumlah_lampu ?? 1 }} Buah</div>
                    </div>
                    <div class="col-6 col-sm-4">
                        <div class="small text-muted fw-semibold">Daya Lampu</div>
                        <div class="fw-semibold text-dark">{{ $item->daya_lampu ?? ($item->kwh_total ? $item->kwh_total.' W' : '-') }}</div>
                    </div>
                    <div class="col-6 col-sm-4">
                        <div class="small text-muted fw-semibold">No IDPEL PLN</div>
                        <div class="font-monospace fw-semibold text-dark">{{ $item->no_idpel ?? '-' }}</div>
                    </div>
                    <div class="col-6 col-sm-4">
                        <div class="small text-muted fw-semibold">KWh Total</div>
                        <div class="font-monospace fw-semibold text-dark">{{ $item->kwh_total ? number_format($item->kwh_total, 2) : '-' }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    
    <div class="col-12">
        <div class="card card-pju border-0 shadow-sm">
            <div class="card-pju-header py-3 px-3 px-sm-4 d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between gap-2">
                <h2 class="h6 fw-bold text-dark mb-0">
                    <i class="bi bi-image me-2 text-primary"></i>Dokumentasi Foto
                </h2>
                @if($item->foto_lampu)
                    <a href="{{ $item->foto_lampu }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-box-arrow-up-right me-1"></i> Buka Foto Lampu
                    </a>
                @endif
            </div>
            <div class="p-3 p-sm-4 text-center">
                @if($item->foto_lampu)
                    <div class="mb-3 d-flex justify-content-center">
                        <img src="{{ $item->foto_lampu }}" alt="Foto Lampu PJU" class="img-fluid rounded border shadow-sm" style="max-height: 380px; max-width: 100%; object-fit: contain;" onerror="this.onerror=null; this.parentElement.innerHTML='<div class=\'alert alert-secondary small mb-0 d-inline-block text-start p-3\'><i class=\'bi bi-info-circle me-2\'></i>Pratinjau gambar langsung tidak didukung oleh link Drive eksternal. Silakan klik tombol di bawah untuk membuka foto.</div>';">
                    </div>
                    <div>
                        <a href="{{ $item->foto_lampu }}" target="_blank" rel="noopener noreferrer" class="btn btn-primary btn-sm px-4">
                            <i class="bi bi-box-arrow-up-right me-1"></i> Buka Foto Lampu
                        </a>
                    </div>
                @else
                    <div class="py-4 py-sm-5 text-muted">
                        <i class="bi bi-image text-secondary display-4 d-block mb-2"></i>
                        <span class="small">Belum ada foto lampu untuk titik ini.</span>
                    </div>
                @endif
            </div>
        </div>
    </div>

    
    {{-- Baris: Riwayat Survei & Riwayat Pengaduan (Side-by-side) --}}
    <div class="col-12 col-lg-5">
        <div class="card card-pju border-0 shadow-sm h-100">
            <div class="card-pju-header py-3 px-3 px-sm-4 border-bottom">
                <h2 class="h6 fw-bold text-dark mb-0">Riwayat Survei</h2>
            </div>
            <div class="p-3 p-sm-4">
                <div class="d-flex flex-column gap-3">
                    <div class="d-flex justify-content-between align-items-center pb-2 border-bottom">
                        <span class="text-muted small">No. Survey</span>
                        <span class="fw-bold text-dark">#{{ $item->no_survey ?? $item->id }}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center pb-2 border-bottom">
                        <span class="text-muted small">Tim Survey</span>
                        <span class="fw-semibold text-dark">{{ $item->tim_survey ?: '—' }}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-muted small">Tanggal Survey</span>
                        <span class="fw-semibold text-dark">{{ $item->tanggal ?: '—' }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-7">
        <div class="card card-pju border-0 shadow-sm h-100">
            <div class="card-pju-header py-3 px-3 px-sm-4 d-flex justify-content-between align-items-center flex-wrap gap-2 border-bottom">
                <div>
                    <h2 class="h6 fw-bold text-dark mb-0">Riwayat Pengaduan di Titik Ini</h2>
                    <span class="text-muted small" style="font-size: 0.76rem;">{{ $item->pengaduans->count() }} laporan tercatat</span>
                </div>
                @if($item->has_active_pengaduan)
                    <span class="text-warning fw-semibold small">
                        <i class="bi bi-exclamation-circle me-1"></i> Ada Pengaduan Aktif
                    </span>
                @endif
            </div>
            <div class="p-0 d-flex flex-column justify-content-center flex-grow-1">
                @if($item->pengaduans->isNotEmpty())
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" style="font-size: 0.85rem;">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-3 py-2">ID</th>
                                    <th class="py-2">Tanggal</th>
                                    <th class="py-2">Pelapor</th>
                                    <th class="py-2">Uraian Masalah</th>
                                    <th class="py-2 text-center">Status</th>
                                    <th class="pe-3 py-2 text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($item->pengaduans->take(10) as $p)
                                    <tr>
                                        <td class="ps-3 fw-bold text-primary">#{{ $p->id }}</td>
                                        <td class="text-muted" style="white-space: nowrap;">{{ \Carbon\Carbon::parse($p->tanggal_kejadian)->format('d/m/Y') }}</td>
                                        <td>
                                            <div class="fw-semibold text-dark">{{ $p->nama_pelapor }}</div>
                                            <small class="text-muted" style="font-size: 0.72rem;">{{ $p->nomor_telepon }}</small>
                                        </td>
                                        <td>
                                            <div class="fw-semibold text-dark text-truncate" style="max-width: 170px;">{{ $p->judul }}</div>
                                            <small class="text-muted text-truncate d-block" style="max-width: 170px; font-size: 0.72rem;">{{ Str::limit($p->uraian_gangguan, 50) }}</small>
                                        </td>
                                        <td class="text-center">
                                            <span class="small fw-semibold text-secondary">{{ ucfirst($p->status) }}</span>
                                        </td>
                                        <td class="pe-3 text-end">
                                            <a href="{{ route('upt.pengaduan.show', $p->id) }}" class="btn btn-sm btn-outline-primary py-0 px-2" style="font-size: 0.75rem;" target="_blank">
                                                Detail
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @if($item->pengaduans->count() > 10)
                        <div class="p-2 text-center text-muted small border-top bg-light">
                            Menampilkan 10 pengaduan terbaru dari total {{ $item->pengaduans->count() }} pengaduan.
                        </div>
                    @endif
                @else
                    <div class="py-4 px-3 text-center text-muted my-auto">
                        <p class="text-muted small mb-0">Belum pernah ada laporan gangguan yang tercatat untuk titik PJU ini.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalHapus" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold text-danger">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>Konfirmasi Hapus
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin menghapus data Titik PJU di ruas:</p>
                <div class="p-3 bg-light rounded border fw-bold text-dark text-break">
                    {{ $item->nama_jalan }} (ID #{{ $item->id }})
                </div>
                <small class="text-danger mt-2 d-block">* Data yang dihapus tidak dapat dipulihkan kembali.</small>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                <form action="{{ route('upt.titik-pju.destroy', $item->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">Ya, Hapus Data</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
