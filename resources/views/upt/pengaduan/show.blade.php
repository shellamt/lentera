@extends('layouts.admin')

@section('title', 'Detail Pengaduan ' . ($pengaduan->nomor_tiket ?? '#' . $pengaduan->id))

@section('content')
@php
    $isKepala = Auth::check() && Auth::user()->isKepalaUpt();
    $rp = $isKepala ? 'kepala.' : 'upt.';
@endphp
{{-- Header Halaman --}}
<div class="page-header-wrap mb-4">
    <div>
        <div class="d-flex align-items-center gap-2 flex-wrap mb-1">
            <h1 class="page-title mb-0">Pengaduan {{ $pengaduan->nomor_tiket ?? ('#' . $pengaduan->id) }}</h1>
            @if($pengaduan->nomor_tiket)
                <span class="text-muted small">{{ $pengaduan->tiket_tanggal_label }}</span>
            @endif
            @php
                $st = strtolower($pengaduan->status);
                $statusMap = [
                    'baru'         => ['label' => 'Belum Diverifikasi', 'class' => 'status-pill-amber', 'icon' => 'bi-hourglass-split'],
                    'diverifikasi' => ['label' => 'Diverifikasi', 'class' => 'status-pill-sky', 'icon' => 'bi-check-circle'],
                    'ditugaskan'   => ['label' => 'Ditugaskan', 'class' => 'status-pill-blue', 'icon' => 'bi-send'],
                    'dikerjakan'   => ['label' => 'Sedang Dikerjakan', 'class' => 'status-pill-orange', 'icon' => 'bi-tools'],
                    'selesai'      => ['label' => 'Selesai', 'class' => 'status-pill-green', 'icon' => 'bi-check2-all'],
                    'ditolak'      => ['label' => 'Ditolak', 'class' => 'status-pill-gray', 'icon' => 'bi-x-circle'],
                ];
                $stInfo = $statusMap[$st] ?? ['label' => ucfirst($pengaduan->status), 'class' => 'status-pill-gray', 'icon' => 'bi-info-circle'];

                $prio = strtolower($pengaduan->prioritas ?? 'medium');
                $pClass = match($prio) {
                    'high' => 'badge-priority-high',
                    'low'  => 'badge-priority-low',
                    default => 'badge-priority-medium'
                };
                $pLabel = match($prio) {
                    'high' => 'Prioritas Tinggi',
                    'low'  => 'Prioritas Rendah',
                    default => 'Prioritas Sedang'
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
        <a href="{{ route($rp . 'pengaduan.index') }}" class="btn btn-dishub-secondary rounded-pill px-3">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar
        </a>
    </div>
</div>

{{-- AREA AKSI UTAMA (Sangat jelas & mudah digunakan untuk pengguna awam) --}}
@if(!$isKepala && $pengaduan->status == 'baru')
    @php
        $suggestedPrio = \App\Models\Pengaduan::deteksiPrioritasOtomatis($pengaduan->judul, $pengaduan->uraian_gangguan);
    @endphp
    <div class="card card-pju border-2 border-primary mb-4">
        <div class="card-pju-header bg-primary text-white py-3 px-4 d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold text-white fs-6">
                <i class="bi bi-shield-check me-2"></i>Verifikasi Laporan Pengaduan
            </h5>
            <span class="badge bg-white text-primary fw-semibold">Langkah 1 dari 2</span>
        </div>
        <div class="p-4 bg-white">
            <form action="{{ route('upt.pengaduan.verifikasi', $pengaduan->id) }}" method="POST">
                @csrf
                <p class="text-dark mb-3">
                    Laporan ini baru masuk dari warga. Silakan tentukan <strong>tingkat prioritas perbaikan</strong> di bawah ini lalu klik <strong>Setujui & Verifikasi</strong>:
                </p>

                @if($suggestedPrio == 'high')
                    <div class="alert alert-danger border-0 rounded-3 p-3 mb-3 d-flex align-items-center gap-2">
                        <i class="bi bi-exclamation-triangle-fill fs-4 text-danger flex-shrink-0"></i>
                        <div>
                            <strong>Deteksi Kerusakan Bahaya / Darurat:</strong>
                            <div class="small">Laporan ini memuat kata kunci bahaya (kabel putus / tiang roboh / kesetrum). Direkomendasikan memilih <strong>Prioritas Tinggi</strong>.</div>
                        </div>
                    </div>
                @endif

                {{-- Opsi Pilihan Prioritas Berupa Tombol / Card Visual yang Sangat Jelas --}}
                <div class="row g-3 mb-3">
                    {{-- Prioritas Tinggi --}}
                    <div class="col-md-4">
                        <label class="priority-select-card h-100 p-3 rounded-3 border d-block position-relative cursor-pointer text-start {{ $suggestedPrio == 'high' ? 'border-danger bg-danger-subtle' : 'bg-light' }}">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <input type="radio" name="prioritas" value="high" class="form-check-input mt-0" {{ $suggestedPrio == 'high' ? 'checked' : '' }} required>
                                <strong class="text-danger fs-6">🔴 Prioritas TINGGI</strong>
                            </div>
                            <div class="small text-muted mb-1 fw-bold">Darurat / Bahaya Keselamatan</div>
                            <div class="small text-secondary" style="font-size: 0.8rem; line-height: 1.4;">
                                Kabel putus, tiang roboh, tiang nyetrum, korsleting, padam jalan protokol utama.
                            </div>
                        </label>
                    </div>

                    {{-- Prioritas Sedang --}}
                    <div class="col-md-4">
                        <label class="priority-select-card h-100 p-3 rounded-3 border d-block position-relative cursor-pointer text-start {{ $suggestedPrio == 'medium' ? 'border-warning bg-warning-subtle' : 'bg-light' }}">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <input type="radio" name="prioritas" value="medium" class="form-check-input mt-0" {{ $suggestedPrio == 'medium' ? 'checked' : '' }} required>
                                <strong class="text-warning-emphasis fs-6">🟡 Prioritas SEDANG</strong>
                            </div>
                            <div class="small text-muted mb-1 fw-bold">Lampu Padam / Rusak</div>
                            <div class="small text-secondary" style="font-size: 0.8rem; line-height: 1.4;">
                                Lampu mati (1-3 titik), driver rusak, sensor/timer rusak, kap lampu pecah.
                            </div>
                        </label>
                    </div>

                    {{-- Prioritas Rendah --}}
                    <div class="col-md-4">
                        <label class="priority-select-card h-100 p-3 rounded-3 border d-block position-relative cursor-pointer text-start {{ $suggestedPrio == 'low' ? 'border-success bg-success-subtle' : 'bg-light' }}">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <input type="radio" name="prioritas" value="low" class="form-check-input mt-0" {{ $suggestedPrio == 'low' ? 'checked' : '' }} required>
                                <strong class="text-success fs-6">🟢 Prioritas RENDAH</strong>
                            </div>
                            <div class="small text-muted mb-1 fw-bold">Perawatan / Gangguan Ringan</div>
                            <div class="small text-secondary" style="font-size: 0.8rem; line-height: 1.4;">
                                Lampu redup/berkedip, terhalang dahan pohon, perapian kabel non-bahaya.
                            </div>
                        </label>
                    </div>
                </div>

                <div class="form-check mb-4">
                    <input class="form-check-input" type="checkbox" name="terkait_pejabat_penting" value="1" id="pejabatCheck">
                    <label class="form-check-label text-dark small" for="pejabatCheck">
                        Tandai jika lokasi merupakan area jalur protokol penting Kota Cirebon
                    </label>
                </div>

                {{-- Tombol Aksi Langsung --}}
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 pt-2 border-top">
                    <button type="button" class="btn btn-outline-danger rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#tolakModal">
                        <i class="bi bi-x-circle me-1"></i> Tolak Laporan Ini
                    </button>
                    <button type="submit" class="btn btn-success rounded-pill px-5 py-2 fw-bold shadow-sm">
                        <i class="bi bi-check-circle me-1"></i> Setujui & Verifikasi Laporan
                    </button>
                </div>
            </form>
        </div>
    </div>

@elseif($pengaduan->status == 'diverifikasi')
    <div class="card card-pju border-2 border-primary mb-4">
        <div class="p-4 bg-light rounded-3 d-flex align-items-center justify-content-between flex-wrap gap-3">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; font-size: 1.5rem;">
                    <i class="bi bi-check2"></i>
                </div>
                <div>
                    <h6 class="fw-bold text-dark mb-1">Laporan Ini Telah Diverifikasi</h6>
                    <p class="text-muted small mb-0">
                        Prioritas: <strong class="text-dark">{{ $pLabel }}</strong> &bull; Siap dibuatkan Surat Tugas untuk diterjunkan ke teknisi lapangan.
                    </p>
                </div>
            </div>
            @if(!$isKepala)
            <div>
                <a href="{{ route('upt.surat-tugas.create', ['pengaduan_id' => $pengaduan->id]) }}" class="btn btn-dishub-primary rounded-pill px-4 py-2 fw-semibold">
                    <i class="bi bi-plus-lg me-1"></i> Buat Surat Tugas Teknisi
                </a>
            </div>
            @endif
        </div>
    </div>

@elseif($pengaduan->suratTugas->isNotEmpty())
    @php $latestST = $pengaduan->suratTugas->first(); @endphp
    <div class="card card-pju border-2 border-info mb-4">
        <div class="p-4 bg-light rounded-3 d-flex align-items-center justify-content-between flex-wrap gap-3">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-circle bg-info text-white d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; font-size: 1.4rem;">
                    <i class="bi bi-file-earmark-text"></i>
                </div>
                <div>
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <span class="badge {{ $latestST->tim == 'merah' ? 'bg-danger' : 'bg-primary' }}">Tim {{ ucfirst($latestST->tim) }}</span>
                        <h6 class="fw-bold text-dark mb-0">Surat Tugas: {{ $latestST->nomor_surat }}</h6>
                    </div>
                    <p class="text-muted small mb-0">
                        Tanggal Penugasan: <strong>{{ \Carbon\Carbon::parse($latestST->tanggal)->translatedFormat('d F Y') }}</strong> &bull; 
                        Teknisi: <strong>{{ $latestST->teknisis->pluck('user.name')->join(', ') ?: '-' }}</strong>
                    </p>
                </div>
            </div>
            <div>
                <a href="{{ route($rp . 'surat-tugas.show', $latestST->id) }}" class="btn btn-outline-primary rounded-pill px-4 py-2 fw-semibold">
                    <i class="bi bi-eye me-1"></i> Buka Surat Tugas
                </a>
            </div>
        </div>
    </div>

@elseif($pengaduan->status == 'ditolak')
    <div class="alert alert-danger border-0 rounded-3 p-4 mb-4">
        <div class="d-flex align-items-center gap-2 mb-2">
            <i class="bi bi-x-circle-fill text-danger fs-5"></i>
            <strong class="fs-6">Laporan Ini Telah Ditolak</strong>
        </div>
        <p class="mb-0 text-dark"><strong>Alasan Penolakan:</strong> {{ $pengaduan->alasan_tolak ?? 'Data laporan tidak memenuhi kriteria / di luar wilayah kewenangan UPT PJU Kota Cirebon.' }}</p>
    </div>
@endif

{{-- INFORMASI RINCIAN PENGADUAN --}}
<div class="row g-4">
    {{-- KOLOM KIRI: Masalah & Keterangan Warga + Bukti Foto --}}
    <div class="col-lg-7">
        <div class="card card-pju p-4 mb-4">
            <h6 class="fw-bold text-dark mb-3 pb-2 border-bottom">
                <i class="bi bi-chat-left-dots text-primary me-2"></i>Keluhan & Keterangan Warga
            </h6>

            {{-- Pokok Masalah --}}
            <div class="mb-3">
                <div class="text-muted small d-block mb-1">Pokok Masalah / Jenis Kerusakan</div>
                <div class="fs-5 fw-bold text-dark">{{ $pengaduan->judul }}</div>
            </div>

            {{-- Uraian Lengkap --}}
            <div class="mb-4">
                <div class="text-muted small d-block mb-1">Uraian / Keterangan Warga</div>
                <div class="p-3 bg-light rounded-3 text-dark border" style="line-height: 1.6; white-space: pre-line; font-size: 0.95rem;">
                    {{ $pengaduan->uraian_gangguan }}
                </div>
            </div>

            {{-- Foto Bukti --}}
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
                        <small class="text-muted d-block mt-2">
                            <i class="bi bi-arrows-fullscreen me-1"></i> Klik foto di atas untuk memperbesar
                        </small>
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

    {{-- KOLOM KANAN: Data Pelapor & Lokasi --}}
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
                        <td class="py-2">
                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                <span class="font-monospace fw-bold text-dark">{{ $pengaduan->nomor_telepon }}</span>
                                @php
                                    $cleanPhone = preg_replace('/[^0-9]/', '', $pengaduan->nomor_telepon);
                                    if(str_starts_with($cleanPhone, '0')) {
                                        $cleanPhone = '62' . substr($cleanPhone, 1);
                                    }
                                @endphp
                                <a href="https://wa.me/{{ $cleanPhone }}" target="_blank" class="btn btn-xs btn-success rounded-pill px-2 py-0 text-decoration-none" style="font-size: 0.75rem;">
                                    <i class="bi bi-whatsapp"></i> Chat WA
                                </a>
                            </div>
                        </td>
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
                        <td class="py-2 text-dark">{{ \Carbon\Carbon::parse($pengaduan->tanggal_kejadian)->translatedFormat('d F Y') }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        {{-- Bantuan / Panduan SOP Singkat --}}
        <div class="card card-pju p-4">
            <h6 class="fw-bold text-dark mb-2">
                <i class="bi bi-info-circle text-primary me-2"></i>Panduan Petugas
            </h6>
            <ul class="small text-muted ps-3 mb-0" style="line-height: 1.6;">
                <li>Periksa kesesuaian lokasi apakah berada di wilayah Kota Cirebon.</li>
                <li>Gunakan nomor WhatsApp pelapor jika memerlukan klarifikasi titik lokasi tiang.</li>
                <li>Target penanganan seluruh pengaduan adalah maksimal <strong>1×24 Jam</strong>.</li>
            </ul>
        </div>
    </div>
</div>

@if(!$isKepala)
{{-- MODAL TOLAK LAPORAN --}}
<div class="modal fade" id="tolakModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <form action="{{ route('upt.pengaduan.tolak', $pengaduan->id) }}" method="POST">
                @csrf
                <div class="modal-header border-0 pb-0 pt-4 px-4">
                    <h5 class="modal-title fw-bold text-danger">
                        <i class="bi bi-exclamation-triangle me-1"></i> Tolak Laporan Pengaduan
                    </h5>
                    <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body px-4 py-3">
                    <p class="small text-muted mb-3">
                        Berikan alasan penolakan yang jelas agar dapat dipertanggungjawabkan dalam rekapitulasi laporan.
                    </p>
                    <div class="mb-3">
                        <label for="uptShowPengaduanAlasanPenolakan" class="form-label small fw-bold text-dark mb-1">Alasan Penolakan <span class="text-danger">*</span></label>
                        <textarea id="uptShowPengaduanAlasanPenolakan" name="alasan_tolak" class="form-control shadow-none" rows="3" required placeholder="Contoh: Lokasi berada di luar wilayah Kota Cirebon / Bukan wewenang PJU Dishub..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0 pb-4 px-4">
                    <button type="button" class="btn btn-light rounded-pill px-4 border" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger rounded-pill px-4 fw-semibold">Tolak Pengaduan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

<style>
.priority-select-card {
    transition: border-color 0.15s ease, background-color 0.15s ease;
}
.priority-select-card:hover {
    border-color: #0284c7 !important;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Interaktivitas pemilihan card prioritas
    const cards = document.querySelectorAll('.priority-select-card');
    cards.forEach(card => {
        const radio = card.querySelector('input[type="radio"]');
        if (radio) {
            card.addEventListener('click', function() {
                radio.checked = true;
                cards.forEach(c => {
                    c.classList.remove('border-danger', 'bg-danger-subtle', 'border-warning', 'bg-warning-subtle', 'border-success', 'bg-success-subtle');
                    c.classList.add('bg-light');
                });
                if (radio.value === 'high') {
                    card.classList.remove('bg-light');
                    card.classList.add('border-danger', 'bg-danger-subtle');
                } else if (radio.value === 'medium') {
                    card.classList.remove('bg-light');
                    card.classList.add('border-warning', 'bg-warning-subtle');
                } else if (radio.value === 'low') {
                    card.classList.remove('bg-light');
                    card.classList.add('border-success', 'bg-success-subtle');
                }
            });
        }
    });
});
</script>
@endsection

