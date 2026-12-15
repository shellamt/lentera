@extends('layouts.admin')

@section('title', 'Buat Laporan Pekerjaan')
@section('page-header', 'Form Laporan Pekerjaan Teknisi')

@push('styles')
<style>
    .signature-pad-wrapper {
        border: 2px dashed #cbd5e1;
        border-radius: 8px;
        background-color: #ffffff;
        position: relative;
        cursor: crosshair;
        touch-action: none;
    }
    .signature-pad-canvas {
        width: 100%;
        height: 180px;
        display: block;
        border-radius: 6px;
    }
    .section-header-form {
        font-weight: 600;
        font-size: 0.88rem;
        color: #1e3a5f;
        border-bottom: 2px solid #1e3a5f;
        padding-bottom: 5px;
        margin-bottom: 14px;
    }
</style>
@endpush

@section('content')
<div class="mb-3">
    <a href="{{ route('teknisi.laporan.index') }}" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Laporan
    </a>
</div>

@if(session('error'))
<div class="alert alert-danger alert-dismissible fade show">
    <i class="bi bi-exclamation-triangle-fill me-1"></i> {{ session('error') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<div class="card border-0 shadow-sm">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2 py-3">
        <i class="bi bi-clipboard-check-fill fs-5"></i>
        <span class="fw-semibold">Formulir Laporan Pekerjaan Lapangan</span>
    </div>
    <div class="card-body p-4">
        <form action="{{ route('teknisi.laporan.store') }}" method="POST" enctype="multipart/form-data" id="formLaporan">
            @csrf

            
            <div class="bg-light p-3 rounded mb-4 border">
                <h6 class="section-header-form"><i class="bi bi-file-earmark-text-fill me-1"></i> 1. Data Penugasan</h6>
                <div class="row g-3">
                    <div class="col-md-8">
                        <label for="surat_tugas_id" class="form-label small fw-bold">Pilih Surat Tugas <span class="text-danger">*</span></label>
                        <select name="surat_tugas_id" id="surat_tugas_id" class="form-select form-select-sm @error('surat_tugas_id') is-invalid @enderror"
                                required onchange="muatPengaduan()">
                            <option value="">-- Pilih Surat Tugas --</option>
                            @forelse($tugasList as $tugas)
                                <option value="{{ $tugas->id }}"
                                    {{ old('surat_tugas_id', $selectedTugas?->id) == $tugas->id ? 'selected' : '' }}>
                                    No. {{ $tugas->nomor_surat }} &bull; Tim {{ ucfirst($tugas->tim) }} ({{ \Carbon\Carbon::parse($tugas->tanggal)->format('d/m/Y') }})
                                </option>
                            @empty
                                <option value="" disabled>Tidak ada surat tugas yang menunggu laporan (semua pengaduan telah selesai dikerjakan)</option>
                            @endforelse
                        </select>
                        @error('surat_tugas_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-4">
                        <label for="tekLapCreateTanggalPekerjaan" class="form-label small fw-bold">Tanggal Pekerjaan <span class="text-danger">*</span></label>
                        <input id="tekLapCreateTanggalPekerjaan" type="date" name="tanggal_kerja" class="form-control form-control-sm @error('tanggal_kerja') is-invalid @enderror"
                               value="{{ old('tanggal_kerja', date('Y-m-d')) }}" required>
                        @error('tanggal_kerja')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-12">
                        <label for="pengaduan_id" class="form-label small fw-bold">Pilih Pengaduan Yang Dikerjakan <span class="text-danger">*</span></label>
                        <select name="pengaduan_id" id="pengaduan_id" class="form-select form-select-sm @error('pengaduan_id') is-invalid @enderror" required onchange="sesuaikanWaktuPrioritas()">
                            <option value="">-- Pilih surat tugas terlebih dahulu --</option>
                        </select>
                        @error('pengaduan_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        <small class="text-muted">Daftar pengaduan akan muncul sesuai surat tugas yang dipilih.</small>
                    </div>

                    
                    <div class="col-12">
                        <div class="p-3 bg-white rounded border">
                            <div class="d-flex justify-content-between align-items-center mb-2 flex-wrap gap-2">
                                <div class="form-label small fw-bold mb-0 text-dark">
                                    <i class="bi bi-clock-history text-primary me-1"></i> Jam Penanganan Lapangan
                                </div>
                                <span class="badge bg-secondary rounded-pill px-3 py-1 font-monospace" id="badgePrioritasSla">
                                    Pilih Pengaduan Terlebih Dahulu
                                </span>
                            </div>
                            <div class="row g-2">
                                <div class="col-md-6">
                                    <label for="inputJamMulai" class="form-label extra-small text-muted mb-1">Jam Mulai Pengerjaan</label>
                                    <input type="time" name="jam_mulai" id="inputJamMulai"
                                           class="form-control form-control-sm @error('jam_mulai') is-invalid @enderror"
                                           value="{{ old('jam_mulai', '09:00') }}" required>
                                    @error('jam_mulai')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="inputJamSelesai" class="form-label extra-small text-muted mb-1">Jam Selesai Pengerjaan</label>
                                    <input type="time" name="jam_selesai" id="inputJamSelesai"
                                           class="form-control form-control-sm @error('jam_selesai') is-invalid @enderror"
                                           value="{{ old('jam_selesai', '11:30') }}" required>
                                    @error('jam_selesai')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>
                            <small class="text-muted d-block mt-2" style="font-size: 0.75rem;">
                                <i class="bi bi-info-circle text-primary me-1"></i> Jam penanganan diisi otomatis sesuai tingkat prioritas (SLA SOP) dan tetap dapat disesuaikan dengan kondisi riil pengerjaan di lapangan.
                            </small>
                        </div>
                    </div>

                    <div class="col-12">
                        <label for="tekLapCreateUraianPerbaikanHasilPekerjaan" class="form-label small fw-bold">Uraian Perbaikan / Hasil Pekerjaan <span class="text-danger">*</span></label>
                        <textarea id="tekLapCreateUraianPerbaikanHasilPekerjaan" name="uraian_perbaikan" class="form-control form-control-sm @error('uraian_perbaikan') is-invalid @enderror"
                                  rows="3" placeholder="Jelaskan pekerjaan yang dilakukan: penggantian lampu, perbaikan kabel, dsb..." required>{{ old('uraian_perbaikan') }}</textarea>
                        @error('uraian_perbaikan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>

            
            <div class="bg-light p-3 rounded mb-4 border">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h6 class="section-header-form mb-0"><i class="bi bi-box-seam me-1"></i> 2. Pemakaian Barang Material</h6>
                    <button type="button" class="btn btn-sm btn-outline-primary" onclick="tambahBarisBarang()">
                        <i class="bi bi-plus-circle me-1"></i> Tambah Baris
                    </button>
                </div>
                <small class="text-muted d-block mb-3">Barang yang dipilih akan otomatis memotong stok. Kosongkan jika tidak ada pemakaian bahan.</small>

                <div id="container-barang">
                    <div class="row g-2 align-items-end mb-2 baris-barang">
                        <div class="col-md-5">
                            <div class="form-label small fw-bold">Nama Barang</div>
                            <select name="barang_id[]" aria-label="Nama Barang" class="form-select form-select-sm select-barang" onchange="updateSatuanRow(this)">
                                <option value="">-- Pilih Barang (Jika Ada Pemakaian) --</option>
                                @foreach($barangs as $b)
                                    <option value="{{ $b->id }}" data-satuan="{{ $b->satuan }}" data-stok="{{ $b->stok_saat_ini }}">
                                        {{ $b->nama_barang }} (Stok: {{ $b->stok_saat_ini }} {{ $b->satuan }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <div class="form-label small fw-bold">Volume</div>
                            <input type="number" name="jumlah_barang[]" aria-label="Volume" class="form-control form-control-sm input-qty" min="1" value="1">
                        </div>
                        <div class="col-md-2">
                            <div class="form-label small fw-bold">Satuan</div>
                            <input type="text" aria-label="Satuan" class="form-control form-control-sm bg-white input-satuan" readonly placeholder="-">
                        </div>
                        <div class="col-md-2">
                            <div class="form-label small fw-bold">Sisa Stok</div>
                            <input type="text" aria-label="Sisa Stok" class="form-control form-control-sm bg-white input-stok" readonly placeholder="-">
                        </div>
                        <div class="col-md-1 d-flex align-items-end">
                            <button type="button" class="btn btn-sm btn-outline-danger w-100" onclick="hapusBaris(this)">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            
            <div class="bg-light p-3 rounded mb-4 border">
                <h6 class="section-header-form"><i class="bi bi-camera-fill me-1"></i> 3. Foto Bukti Pekerjaan</h6>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="tekLapCreateUploadFotoBuktiPekerjaan" class="form-label small fw-bold">Upload Foto Bukti Pekerjaan</label>
                        <input id="tekLapCreateUploadFotoBuktiPekerjaan" type="file" name="foto_bukti" class="form-control form-control-sm @error('foto_bukti') is-invalid @enderror"
                               accept="image/jpeg,image/png,image/jpg" onchange="previewFoto(this)">
                        <small class="text-muted">Format: JPG/PNG. Maks. 5MB.</small>
                        @error('foto_bukti')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6 d-flex align-items-center">
                        <div id="preview-foto" class="d-none">
                            <img id="img-preview" src="" alt="Preview" class="img-thumbnail" style="max-height: 150px;">
                        </div>
                    </div>
                </div>
            </div>

            
            <div class="bg-light p-3 rounded mb-4 border">
                <h6 class="section-header-form"><i class="bi bi-pen-fill me-1"></i> 4. Tanda Tangan Digital Warga / RT / RW</h6>
                <p class="small text-muted mb-3">Minta warga atau pengurus RT/RW di sekitar lokasi untuk menandatangani sebagai bukti pekerjaan selesai.</p>

                <div class="row g-3">
                    <div class="col-md-5">
                        <label for="tekLapCreateNamaWargaPenandatangan" class="form-label small fw-bold">Nama Warga Penandatangan <span class="text-danger">*</span></label>
                        <input id="tekLapCreateNamaWargaPenandatangan" type="text" name="nama_warga_penandatangan"
                               class="form-control form-control-sm @error('nama_warga_penandatangan') is-invalid @enderror"
                               placeholder="Contoh: Bapak Supriyanto (Ketua RT 02)"
                               value="{{ old('nama_warga_penandatangan') }}" required>
                        @error('nama_warga_penandatangan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        <div class="alert alert-light border small text-muted mt-2 p-2">
                            <i class="bi bi-info-circle me-1"></i> Warga dapat menandatangani menggunakan jari di HP/tablet atau mouse di komputer.
                        </div>
                    </div>
                    <div class="col-md-7">
                        <div class="form-label small fw-bold">Tanda Tangan Digital <span class="text-danger">*</span></div>
                        <div class="signature-pad-wrapper mb-2">
                            <canvas id="signatureCanvas" class="signature-pad-canvas"></canvas>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-muted" style="font-size: 0.72rem;">Goreskan tanda tangan pada kotak di atas.</small>
                            <button type="button" class="btn btn-sm btn-outline-secondary" onclick="clearSignature()">
                                <i class="bi bi-arrow-counterclockwise me-1"></i> Bersihkan TTD
                            </button>
                        </div>
                        <input type="hidden" name="ttd_warga" id="ttd_warga">
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                <a href="{{ route('teknisi.laporan.index') }}" class="btn btn-sm btn-secondary">Batal</a>
                <button type="submit" class="btn btn-sm btn-primary fw-bold px-4">
                    <i class="bi bi-check-circle-fill me-1"></i> Simpan Laporan Pekerjaan
                </button>
            </div>
        </form>
    </div>
</div>

<script id="dataAllPengaduan" type="application/json">
{!! json_encode($tugasList->mapWithKeys(function($tugas) {
    return [$tugas->id => $tugas->pengaduans->map(fn($p) => [
        'id'        => $p->id,
        'prioritas' => strtolower($p->prioritas ?? 'medium'),
        'label'     => '[' . strtoupper($p->prioritas ?? 'SEDANG') . '] ' . $p->judul . ' • ' . $p->lokasi . ', ' . $p->kecamatan,
    ])->values()];
})) !!}
</script>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/signature_pad@4.1.7/dist/signature_pad.umd.min.js"></script>
<script>
    let signaturePad;
    const allPengaduan = JSON.parse(document.getElementById('dataAllPengaduan').textContent);

    document.addEventListener('DOMContentLoaded', function () {
        const canvas = document.getElementById('signatureCanvas');

        function resizeCanvas() {
            const ratio = Math.max(window.devicePixelRatio || 1, 1);
            const data = (typeof signaturePad !== 'undefined' && signaturePad) ? signaturePad.toData() : null;
            canvas.width = canvas.offsetWidth * ratio;
            canvas.height = canvas.offsetHeight * ratio;
            canvas.getContext("2d").scale(ratio, ratio);
            if (signaturePad && data && data.length > 0) {
                signaturePad.fromData(data);
            }
        }
        window.addEventListener("resize", resizeCanvas);
        resizeCanvas();

        signaturePad = new SignaturePad(canvas, {
            backgroundColor: 'rgb(255, 255, 255)',
            penColor: 'rgb(15, 23, 42)'
        });

        const form = document.getElementById('formLaporan');
        form.addEventListener('submit', function (e) {
            if (signaturePad.isEmpty()) {
                e.preventDefault();
                alert('Tanda tangan digital warga/RT/RW wajib diisi.');
                return false;
            }
            document.getElementById('ttd_warga').value = signaturePad.toDataURL('image/png');
        });

        // Auto-muat pengaduan jika ada surat tugas yang dipilih
        const stId = document.getElementById('surat_tugas_id').value;
        if (stId) {
            muatPengaduan();
        }
    });

    function clearSignature() {
        if (signaturePad) signaturePad.clear();
    }

    function muatPengaduan() {
        const stId = document.getElementById('surat_tugas_id').value;
        const select = document.getElementById('pengaduan_id');
        const oldVal = '{{ old("pengaduan_id") }}';

        select.innerHTML = '<option value="">-- Pilih Pengaduan --</option>';

        if (stId && allPengaduan[stId] && allPengaduan[stId].length > 0) {
            allPengaduan[stId].forEach(function(p) {
                const opt = document.createElement('option');
                opt.value = p.id;
                opt.textContent = p.label;
                opt.setAttribute('data-prioritas', p.prioritas);
                if (oldVal && oldVal == p.id) opt.selected = true;
                select.appendChild(opt);
            });
            sesuaikanWaktuPrioritas();
        } else {
            select.innerHTML = '<option value="">-- Tidak ada pengaduan untuk surat tugas ini --</option>';
            sesuaikanWaktuPrioritas();
        }
    }

    function sesuaikanWaktuPrioritas() {
        const select = document.getElementById('pengaduan_id');
        const badge = document.getElementById('badgePrioritasSla');
        const inputMulai = document.getElementById('inputJamMulai');
        const inputSelesai = document.getElementById('inputJamSelesai');

        if (!select || select.selectedIndex < 0) return;
        const selectedOpt = select.options[select.selectedIndex];
        const prioritas = selectedOpt ? (selectedOpt.getAttribute('data-prioritas') || '').toLowerCase() : '';

        if (!selectedOpt || !selectedOpt.value) {
            badge.className = 'badge bg-secondary rounded-pill px-3 py-1 font-monospace';
            badge.innerHTML = 'Pilih Pengaduan Terlebih Dahulu';
            return;
        }

        if (prioritas === 'high') {
            badge.className = 'badge bg-danger text-white rounded-pill px-3 py-1 font-monospace shadow-sm';
            badge.innerHTML = '<i class="bi bi-fire me-1"></i> Prioritas TINGGI (Target 1×24 Jam)';
            inputMulai.value = '08:30';
            inputSelesai.value = '10:00';
        } else if (prioritas === 'low') {
            badge.className = 'badge bg-success text-white rounded-pill px-3 py-1 font-monospace shadow-sm';
            badge.innerHTML = '<i class="bi bi-wrench-adjustable me-1"></i> Prioritas RENDAH (Target 1×24 Jam)';
            inputMulai.value = '13:00';
            inputSelesai.value = '14:00';
        } else {
            // Default medium
            badge.className = 'badge bg-warning text-dark rounded-pill px-3 py-1 font-monospace shadow-sm';
            badge.innerHTML = '<i class="bi bi-lightning-charge-fill me-1"></i> Prioritas SEDANG (Target 1×24 Jam)';
            inputMulai.value = '09:00';
            inputSelesai.value = '11:30';
        }
    }

    function updateSatuanRow(selectElem) {
        const opt = selectElem.options[selectElem.selectedIndex];
        const row = selectElem.closest('.baris-barang');
        row.querySelector('.input-satuan').value = opt.value ? (opt.getAttribute('data-satuan') || '') : '';
        row.querySelector('.input-stok').value   = opt.value ? (opt.getAttribute('data-stok') || '') : '';
        if (opt.value) {
            row.querySelector('.input-qty').max = opt.getAttribute('data-stok') || '';
        } else {
            row.querySelector('.input-qty').removeAttribute('max');
        }
    }

    function tambahBarisBarang() {
        const container = document.getElementById('container-barang');
        const firstRow = container.querySelector('.baris-barang');
        const newRow = firstRow.cloneNode(true);
        newRow.querySelector('.select-barang').selectedIndex = 0;
        newRow.querySelector('.input-qty').value = 1;
        newRow.querySelector('.input-satuan').value = '';
        newRow.querySelector('.input-stok').value = '';
        container.appendChild(newRow);
    }

    function hapusBaris(btn) {
        const container = document.getElementById('container-barang');
        if (container.querySelectorAll('.baris-barang').length > 1) {
            btn.closest('.baris-barang').remove();
        } else {
            const row = btn.closest('.baris-barang');
            row.querySelector('.select-barang').selectedIndex = 0;
            row.querySelector('.input-qty').value = 1;
            row.querySelector('.input-satuan').value = '';
            row.querySelector('.input-stok').value = '';
        }
    }

    function previewFoto(input) {
        const preview = document.getElementById('preview-foto');
        const img = document.getElementById('img-preview');
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = e => {
                img.src = e.target.result;
                preview.classList.remove('d-none');
            };
            reader.readAsDataURL(input.files[0]);
        } else {
            preview.classList.add('d-none');
        }
    }
</script>
@endpush
