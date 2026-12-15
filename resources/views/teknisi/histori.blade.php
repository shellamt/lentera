@extends('layouts.admin')

@section('title', 'History Pengaduan Saya')

@section('content')
<div class="page-header-wrap">
    <div>
        <h1 class="page-title">History Pengaduan</h1>
        <p class="page-desc">Riwayat pengaduan yang pernah ditangani oleh Anda.</p>
    </div>
    <a href="{{ route('teknisi.tugas.index') }}" class="btn btn-dishub-secondary">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Tugas
    </a>
</div>

<div class="card card-pju">
    <div class="card-pju-header py-3 px-4 d-flex justify-content-between align-items-center">
        <div>
            <h2 class="h6 fw-bold text-dark mb-1"><i class="bi bi-clock-history me-1 text-primary"></i> Riwayat Penanganan Saya</h2>
            <span class="text-muted small">{{ number_format($historis->total(), 0, ',', '.') }} total riwayat</span>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 modern-table">
            <thead>
                <tr>
                    <th class="ps-4">No. Surat</th>
                    <th>Tanggal Tugas</th>
                    <th>Pengaduan Terkait</th>
                    <th>Tim</th>
                    <th>Status</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($historis as $st)
                    <tr>
                        <td class="ps-4 fw-bold text-primary">{{ $st->nomor_surat ?? '#'.$st->id }}</td>
                        <td class="text-muted small">
                            {{ $st->tanggal ? \Carbon\Carbon::parse($st->tanggal)->translatedFormat('d M Y') : '-' }}
                        </td>
                        <td>
                            @foreach($st->pengaduans->take(2) as $p)
                                <div class="small fw-semibold text-dark">{{ Str::limit($p->judul, 45) }}</div>
                                <div class="text-muted" style="font-size:0.75rem;"><i class="bi bi-geo-alt me-1"></i>{{ $p->kecamatan }}</div>
                            @endforeach
                            @if($st->pengaduans->count() > 2)
                                <span class="badge bg-secondary-subtle text-secondary">+{{ $st->pengaduans->count() - 2 }} lainnya</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge {{ $st->tim == 'merah' ? 'bg-danger-subtle text-danger border border-danger-subtle' : 'bg-primary-subtle text-primary border border-primary-subtle' }} rounded-pill">
                                Tim {{ ucfirst($st->tim ?? '-') }}
                            </span>
                        </td>
                        <td>
                            @php
                                $isAllSelesai = $st->laporanPengerjaans->isNotEmpty() || ($st->pengaduans->isNotEmpty() && $st->pengaduans->every(fn($p) => $p->status === 'selesai'));
                            @endphp
                            @if($isAllSelesai)
                                <span class="status-pill status-pill-green">
                                    <span class="status-dot"></span> Selesai
                                </span>
                            @else
                                <span class="status-pill status-pill-amber">
                                    <span class="status-dot"></span> Dalam Penugasan
                                </span>
                            @endif
                        </td>
                        <td class="text-center">
                            <a href="{{ route('teknisi.tugas.show', $st->id) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-eye"></i>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="bi bi-clock-history fs-2 d-block mb-2 opacity-25"></i>
                            Belum ada riwayat penanganan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($historis->hasPages())
        <div class="p-3 border-top">
            {{ $historis->onEachSide(1)->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
