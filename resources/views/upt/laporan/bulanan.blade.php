@extends('layouts.admin')

@section('title', 'Laporan Bulanan PJU')

@section('content')
@php $rp = (Auth::check() && Auth::user()->isKepalaUpt()) ? 'kepala.' : 'upt.'; @endphp
<div class="page-header-wrap">
    <div>
        <h1 class="page-title">{{ request('is_triwulan') ? 'Laporan Triwulan PJU' : 'Laporan Bulanan PJU' }}</h1>
        <p class="page-desc">Data seluruh riwayat pengerjaan laporan kerusakan oleh teknisi di lapangan.</p>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <a href="{{ route($rp . 'data.laporan.bulanan.export', ['tahun' => $tahun, 'periode' => $periode]) }}" class="btn btn-outline-success">
            <i class="bi bi-file-earmark-excel me-1"></i> Export Excel
        </a>
        <div class="btn-group">
            <button type="button" class="btn btn-dishub-primary dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="bi bi-printer me-1"></i> Cetak PDF
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                <li>
                    <a class="dropdown-item" href="{{ route($rp . 'laporan.bulanan', array_filter(['tahun' => $tahun, 'periode' => $periode, 'is_triwulan' => request('is_triwulan'), 'print' => 1, 'format_dokumen' => 'manual'])) }}" target="_blank">
                        <i class="bi bi-pencil-square text-primary me-2"></i> Format Manual
                    </a>
                </li>
                <li>
                    <a class="dropdown-item" href="{{ route($rp . 'laporan.bulanan', array_filter(['tahun' => $tahun, 'periode' => $periode, 'is_triwulan' => request('is_triwulan'), 'print' => 1, 'format_dokumen' => 'srikandi'])) }}" target="_blank">
                        <i class="bi bi-qr-code text-success me-2"></i> Format SRIKANDI
                    </a>
                </li>
            </ul>
        </div>
        @if($rp === 'upt.')
            <button type="button" class="btn btn-outline-primary fw-semibold" data-bs-toggle="modal" data-bs-target="#modalNotaDinasBulanan">
                <i class="bi bi-file-earmark-word me-1"></i> Nota Dinas (Srikandi Word)
            </button>
        @endif
    </div>
</div>

<div class="modal fade" id="modalNotaDinasBulanan" tabindex="-1" aria-labelledby="modalNotaDinasBulananLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <form action="{{ route('upt.data.laporan.bulanan.nota-dinas-word') }}" method="GET">
                <input type="hidden" name="jenis" value="{{ request('is_triwulan') ? 'triwulan' : 'bulanan' }}">
                <input type="hidden" name="tahun" value="{{ $tahun }}">
                <input type="hidden" name="periode" value="{{ $periode }}">
                @if(request('is_triwulan'))
                    <input type="hidden" name="is_triwulan" value="1">
                @endif
                <div class="modal-header border-0 pb-0">
                    <div>
                        <h6 class="modal-title fw-bold" id="modalNotaDinasBulananLabel"><i class="bi bi-file-earmark-word text-primary me-2"></i>Nota Dinas SRIKANDI (Word .docx)</h6>
                        <small class="text-muted">Format resmi Tata Naskah Dinas (.docx) sinkron laporan bulanan untuk upload SRIKANDI</small>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body py-3">
                    <div class="alert alert-info border-0 rounded-3 py-2 px-3 small d-flex align-items-center mb-3">
                        <i class="bi bi-info-circle-fill fs-5 me-2 text-info"></i>
                        <div>Dokumen Word (.docx) menyertakan Kop Resmi Dishub, naskah Nota Dinas, rekap pengaduan, daftar pemakaian barang, mutasi logistik, serta foto bukti pengerjaan lengkap.</div>
                    </div>
                    <div class="mb-3">
                        <div class="form-label small fw-bold d-block">Format Dokumen</div>
                        <div class="btn-group w-100" role="group">
                            <input type="radio" class="btn-check" name="format_dokumen" id="bulananFormatSrikandi" value="srikandi" autocomplete="off" checked>
                            <label class="btn btn-outline-primary btn-sm fw-semibold" for="bulananFormatSrikandi">
                                <i class="bi bi-qr-code me-1"></i> Format SRIKANDI
                            </label>
                            <input type="radio" class="btn-check" name="format_dokumen" id="bulananFormatManual" value="manual" autocomplete="off">
                            <label class="btn btn-outline-primary btn-sm fw-semibold" for="bulananFormatManual">
                                <i class="bi bi-pencil-square me-1"></i> Format Manual
                            </label>
                        </div>
                        <div id="bulananInfoSrikandi" class="form-text text-primary mt-1" style="font-size: 11.5px;">
                            Menggunakan variabel <code>${nomor_naskah}</code>, <code>${tanggal_naskah}</code>, <code>${jabatan_pengirim}</code>, <code>${ttd}</code>, <code>${nama_pengirim}</code>, <code>${pangkat_pengirim}</code>, <code>${nip_pengirim}</code>.
                        </div>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label for="uptLapBlnNomorNotaDinas" class="form-label small fw-bold">Nomor Nota Dinas</label>
                            <input id="uptLapBlnNomorNotaDinas" type="text" name="nomor_nota" class="form-control form-control-sm font-monospace bulanan-manual-field" value="000.1.2.3/{{ date('d') }}/UPT-PJU/{{ date('Y') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label for="uptLapBlnTanggalNotaDinas" class="form-label small fw-bold">Tanggal Nota Dinas</label>
                            <input id="uptLapBlnTanggalNotaDinas" type="date" name="tanggal_nota" class="form-control form-control-sm bulanan-manual-field" value="{{ date('Y-m-d') }}" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="uptLapBlnTujuanKepadaYth" class="form-label small fw-bold">Tujuan (Kepada Yth.)</label>
                        <input id="uptLapBlnTujuanKepadaYth" type="text" name="kepada" class="form-control form-control-sm" value="Kepala Dinas Perhubungan Kota Cirebon" required>
                    </div>
                    <div class="mb-3">
                        <label for="uptLapBlnPerihal" class="form-label small fw-bold">Perihal</label>
                        <textarea id="uptLapBlnPerihal" name="hal" class="form-control form-control-sm" rows="2" required>Laporan {{ request('is_triwulan') ? 'Triwulan' : 'Bulanan' }} Pemeliharaan dan Perbaikan PJU Periode {{ $namaBulan }}</textarea>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label for="uptLapBlnSifatNaskah" class="form-label small fw-bold">Sifat Naskah</label>
                            <select id="uptLapBlnSifatNaskah" name="sifat" class="form-select form-select-sm">
                                <option value="Biasa" selected>Biasa</option>
                                <option value="Penting">Penting</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="uptLapBlnJabatanPengirim" class="form-label small fw-bold">Jabatan Pengirim</label>
                            <input id="uptLapBlnJabatanPengirim" type="text" name="jabatan_pengirim" class="form-control form-control-sm bulanan-manual-field" value="Kepala UPT Penerangan Jalan Umum Dinas Perhubungan Kota Cirebon">
                        </div>
                    </div>
                    <div class="row g-2 mb-0">
                        <div class="col-md-5">
                            <label for="uptLapBlnNamaPenandatangan" class="form-label small fw-bold">Nama Penandatangan</label>
                            <input id="uptLapBlnNamaPenandatangan" type="text" name="nama_pengirim" class="form-control form-control-sm bulanan-manual-field" value="SURYA AGUNG HERMAWAN, ST., MT">
                        </div>
                        <div class="col-md-3">
                            <label for="uptLapBlnPangkat" class="form-label small fw-bold">Pangkat</label>
                            <input id="uptLapBlnPangkat" type="text" name="pangkat_pengirim" class="form-control form-control-sm bulanan-manual-field" value="Pembina IV/a">
                        </div>
                        <div class="col-md-4">
                            <label for="uptLapBlnNip" class="form-label small fw-bold">NIP</label>
                            <input id="uptLapBlnNip" type="text" name="nip_pengirim" class="form-control form-control-sm bulanan-manual-field" value="19770421 201001 1 004">
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0 d-flex justify-content-between">
                    <button type="button" class="btn btn-sm btn-light border px-3" data-bs-dismiss="modal">Batal</button>
                    <div class="d-flex gap-2">
                        <button type="submit" formaction="{{ route('upt.laporan.nota-dinas') }}" formtarget="_blank" class="btn btn-sm btn-outline-secondary">
                            <i class="bi bi-file-earmark-pdf me-1"></i> Preview PDF
                        </button>
                        <button type="submit" class="btn btn-sm btn-primary fw-bold px-3">
                            <i class="bi bi-file-earmark-word me-1"></i> Download Word (.docx) SRIKANDI
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

@include('upt.laporan._tabs_pekerjaan')

<div class="card card-pju mb-4 d-print-none" style="border-top-left-radius: 0; border-top-right-radius: 0; border-top: none;">
    <div class="p-3">
        <form id="formBulanan" action="{{ route($rp . 'laporan.bulanan') }}" method="GET" class="row g-2 align-items-end">
            @if(request('is_triwulan'))
                <input type="hidden" name="is_triwulan" value="1">
            @endif
            <div class="col-6 col-md-3 col-lg-2">
                <label for="uptLapBlnPeriode" class="form-label small fw-bold text-muted mb-1">{{ request('is_triwulan') ? 'Triwulan' : 'Bulan' }}</label>
                <select id="uptLapBlnPeriode" name="periode" class="form-select form-select-sm" onchange="this.form.submit()">
                    @if(request('is_triwulan'))
                        <option value="Q1" {{ request('periode') == 'Q1' ? 'selected' : '' }}>Triwulan I (Jan - Mar)</option>
                        <option value="Q2" {{ request('periode') == 'Q2' ? 'selected' : '' }}>Triwulan II (Apr - Jun)</option>
                        <option value="Q3" {{ request('periode') == 'Q3' ? 'selected' : '' }}>Triwulan III (Jul - Sep)</option>
                        <option value="Q4" {{ request('periode') == 'Q4' ? 'selected' : '' }}>Triwulan IV (Okt - Des)</option>
                    @else
                        @foreach(['01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April', '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus', '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'] as $val => $name)
                            <option value="{{ $val }}" {{ request('periode', date('m')) == $val ? 'selected' : '' }}>{{ $name }}</option>
                        @endforeach
                    @endif
                </select>
            </div>
            <div class="col-6 col-md-3 col-lg-2">
                <label for="uptLapBlnTahun" class="form-label small fw-bold text-muted mb-1">Tahun</label>
                <select id="uptLapBlnTahun" name="tahun" class="form-select form-select-sm" onchange="this.form.submit()">
                    @for($i = date('Y'); $i >= 2020; $i--)
                        <option value="{{ $i }}" {{ request('tahun', date('Y')) == $i ? 'selected' : '' }}>{{ $i }}</option>
                    @endfor
                </select>
            </div>
            <div class="col-12 col-md-auto">
                <button type="submit" class="btn btn-sm btn-dishub-primary fw-bold px-4">
                    <i class="bi bi-search me-1"></i> Tampilkan
                </button>
            </div>
            <div class="col-12 col-md text-md-end ms-auto mt-2 mt-md-0">
                <span class="badge bg-light text-muted border py-2 px-3 fw-normal">
                    <i class="bi bi-calendar2-month me-1 text-primary"></i>Periode: <strong class="text-dark">{{ $namaBulan }}</strong>
                </span>
            </div>
        </form>
    </div>
</div>

<h5 class="fw-bold text-dark mb-3">Rekapitulasi {{ request('is_triwulan') ? 'Periode' : 'Bulan' }}: <span class="text-primary">{{ $namaBulan }}</span></h5>

<div class="card card-pju mb-4 d-print-none">
    <div class="card-pju-header py-3 px-4">
        <h2 class="h6 fw-bold text-dark mb-0"><i class="bi bi-megaphone me-1 text-primary"></i> Ringkasan Pengaduan</h2>
    </div>
    <div class="row g-0 p-3">
        @php
            $statuses = ['baru' => 'Baru', 'diverifikasi' => 'Diverifikasi', 'ditugaskan' => 'Ditugaskan', 'dikerjakan' => 'Dikerjakan', 'selesai' => 'Selesai', 'ditolak' => 'Ditolak'];
        @endphp
        @foreach($statuses as $key => $label)
            <div class="col-6 col-md-2 p-2">
                <div class="bg-light rounded-3 p-3 text-center">
                    <div class="fw-bold fs-4 text-dark">{{ $pengaduans->where('status', $key)->count() }}</div>
                    <div class="text-muted small">{{ $label }}</div>
                </div>
            </div>
        @endforeach
    </div>
    <div class="px-3 pb-3">
        <span class="badge bg-primary-subtle text-primary border border-primary-subtle">Total Masuk: {{ $pengaduans->count() }} pengaduan</span>
    </div>
</div>

<div class="card card-pju mb-4">
    <div class="card-pju-header py-3 px-4 d-flex justify-content-between align-items-center">
        <h2 class="h6 fw-bold text-dark mb-0"><i class="bi bi-tools me-1 text-success"></i> Ringkasan Pekerjaan Lapangan & Pemakaian Material</h2>
        <span class="badge bg-success-subtle text-success border border-success-subtle">{{ $laporanPekerjaan->count() }} Kegiatan</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0" style="font-size: 13px; min-width: 820px;">
            <thead>
                <tr>
                    <th class="ps-3" style="width: 40px;">No</th>
                    <th>Tanggal</th>
                    <th>Nama Barang</th>
                    <th class="text-center">Volume</th>
                    <th>Satuan</th>
                    <th>Uraian Kerusakan & Perbaikan</th>
                    <th>Lokasi</th>
                    <th class="text-center">Realisasi</th>
                    <th class="text-center">Foto Bukti</th>
                    <th class="text-center">Tanda Tangan RT/RW / Warga</th>
                    <th>Teknisi</th>
                </tr>
            </thead>
            <tbody>
                @php $no = 1; @endphp
                @forelse($laporanPekerjaan as $lap)
                    @if($lap->barangs->isNotEmpty())
                        @foreach($lap->barangs as $b)
                            <tr>
                                <td class="ps-3 text-muted">{{ $no++ }}</td>
                                <td class="text-nowrap">{{ $lap->tanggal_kerja ? \Carbon\Carbon::parse($lap->tanggal_kerja)->translatedFormat('d M Y') : '-' }}</td>
                                <td class="fw-bold text-dark">{{ $b->nama_barang ?? '-' }}</td>
                                <td class="text-center fw-bold text-danger">{{ number_format($b->pivot->jumlah_dipakai ?? 1, 0, ',', '.') }}</td>
                                <td>{{ $b->satuan ?? '-' }}</td>
                                <td>{{ $lap->uraian_perbaikan ?? $lap->uraian_pekerjaan ?? '-' }}</td>
                                <td>{{ $lap->pengaduan->lokasi ?? $lap->lokasi ?? '-' }}</td>
                                <td class="text-center"><span class="badge bg-success-subtle text-success">Selesai</span></td>
                                <td class="text-center">
                                    @if($lap->foto_bukti)
                                        <a href="{{ asset('storage/' . $lap->foto_bukti) }}" target="_blank" title="Klik untuk memperbesar foto">
                                            <img src="{{ asset('storage/' . $lap->foto_bukti) }}" alt="Foto Bukti" class="rounded border shadow-sm" style="width: 44px; height: 44px; object-fit: cover;">
                                        </a>
                                    @else
                                        <span class="text-muted small">-</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <small class="d-block fw-semibold">{{ $lap->nama_warga_penandatangan ?? '-' }}</small>
                                    @if($lap->ttd_warga)
                                        <img src="{{ $lap->ttd_warga }}" alt="TTD" style="max-height: 35px;" class="border rounded bg-white p-1">
                                    @endif
                                </td>
                                <td><small class="text-muted">{{ $lap->teknisi?->user?->name ?? '-' }}</small></td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td class="ps-3 text-muted">{{ $no++ }}</td>
                            <td class="text-nowrap">{{ $lap->tanggal_kerja ? \Carbon\Carbon::parse($lap->tanggal_kerja)->translatedFormat('d M Y') : '-' }}</td>
                            <td class="text-muted">-</td>
                            <td class="text-center text-muted">-</td>
                            <td class="text-muted">-</td>
                            <td>{{ $lap->uraian_perbaikan ?? $lap->uraian_pekerjaan ?? '-' }}</td>
                            <td>{{ $lap->pengaduan->lokasi ?? $lap->lokasi ?? '-' }}</td>
                            <td class="text-center"><span class="badge bg-success-subtle text-success">Selesai</span></td>
                            <td class="text-center">
                                @if($lap->foto_bukti)
                                    <a href="{{ asset('storage/' . $lap->foto_bukti) }}" target="_blank" title="Klik untuk memperbesar foto">
                                        <img src="{{ asset('storage/' . $lap->foto_bukti) }}" alt="Foto Bukti" class="rounded border shadow-sm" style="width: 44px; height: 44px; object-fit: cover;">
                                    </a>
                                @else
                                    <span class="text-muted small">-</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <small class="d-block fw-semibold">{{ $lap->nama_warga_penandatangan ?? '-' }}</small>
                                @if($lap->ttd_warga)
                                    <img src="{{ $lap->ttd_warga }}" alt="TTD" style="max-height: 35px;" class="border rounded bg-white p-1">
                                @endif
                            </td>
                            <td><small class="text-muted">{{ $lap->teknisi?->user?->name ?? '-' }}</small></td>
                        </tr>
                    @endif
                @empty
                    <tr><td colspan="11" class="text-center py-4 text-muted">Tidak ada laporan pekerjaan bulan ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-6">
        <div class="card card-pju h-100">
            <div class="card-pju-header py-3 px-4">
                <h2 class="h6 fw-bold text-dark mb-0"><i class="bi bi-box-arrow-in-down text-success me-1"></i> Barang Masuk ({{ $mutasiMasuk->count() }} transaksi)</h2>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" style="font-size: 13px; min-width: 380px;">
                    <thead><tr><th class="ps-3">Barang</th><th class="text-center">Volume</th><th>Sumber</th></tr></thead>
                    <tbody>
                        @forelse($mutasiMasuk as $m)
                            <tr>
                                <td class="ps-3 fw-semibold">{{ $m->barang?->nama_barang ?? '-' }}</td>
                                <td class="text-center"><span class="badge bg-success-subtle text-success fw-bold">+{{ number_format($m->jumlah, 0, ',', '.') }}</span></td>
                                <td class="text-muted small">{{ strtoupper($m->sumber ?? 'APBD') }}{{ $m->supplier ? ' (' . $m->supplier . ')' : '' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-center py-3 text-muted">Tidak ada barang masuk.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card card-pju h-100">
            <div class="card-pju-header py-3 px-4">
                <h2 class="h6 fw-bold text-dark mb-0"><i class="bi bi-box-arrow-up text-danger me-1"></i> Barang Keluar ({{ $mutasiKeluar->count() }} transaksi)</h2>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" style="font-size: 13px; min-width: 380px;">
                    <thead><tr><th class="ps-3">Barang</th><th class="text-center">Volume</th><th>Keterangan</th></tr></thead>
                    <tbody>
                        @forelse($mutasiKeluar as $m)
                            <tr>
                                <td class="ps-3 fw-semibold">{{ $m->barang?->nama_barang ?? '-' }}</td>
                                <td class="text-center"><span class="badge bg-danger-subtle text-danger fw-bold">-{{ number_format($m->jumlah, 0, ',', '.') }}</span></td>
                                <td class="text-muted small">{{ Str::limit($m->keterangan ?? 'Pemakaian lapangan', 30) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-center py-3 text-muted">Tidak ada barang keluar.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    (function () {
        function syncBulananNotaDinasFormat() {
            const isSrikandi = document.getElementById('bulananFormatSrikandi')?.checked;
            const infoEl = document.getElementById('bulananInfoSrikandi');
            const manualFields = document.querySelectorAll('.bulanan-manual-field');

            if (infoEl) {
                infoEl.classList.toggle('d-none', !isSrikandi);
            }
            manualFields.forEach(el => {
                el.readOnly = !!isSrikandi;
                el.classList.toggle('bg-light', !!isSrikandi);
                el.classList.toggle('text-muted', !!isSrikandi);
            });
        }

        document.querySelectorAll('input[name="format_dokumen"]').forEach(r => {
            r.addEventListener('change', syncBulananNotaDinasFormat);
        });

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', syncBulananNotaDinasFormat);
        } else {
            syncBulananNotaDinasFormat();
        }
    })();
</script>
@endpush
@endsection
