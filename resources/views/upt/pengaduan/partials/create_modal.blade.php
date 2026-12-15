
<div class="modal fade" id="modalCreatePengaduan" tabindex="-1" aria-labelledby="modalCreatePengaduanLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0" style="border-radius: 16px;">
            <div class="modal-header border-bottom-0 pb-0 pt-4 px-4">
                <div>
                    <h5 class="modal-title fw-bold text-dark" id="modalCreatePengaduanLabel">Tambah Pengaduan Baru</h5>
                    <p class="text-muted small mb-0">Input laporan aduan masyarakat lengkap dengan klasifikasi tingkat keparahan (Severity).</p>
                </div>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('upt.pengaduan.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body px-4 py-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="uptCreatePengaduanNamaPelapor" class="form-label small fw-bold text-muted mb-1">Nama Pelapor <span class="text-danger">*</span></label>
                            <input id="uptCreatePengaduanNamaPelapor" type="text" name="nama_pelapor" class="form-control form-control-sm border-light-subtle shadow-none" placeholder="Contoh: Bpk. Bambang" required>
                        </div>
                        <div class="col-md-6">
                            <label for="uptCreatePengaduanNoHpWhatsapp" class="form-label small fw-bold text-muted mb-1">No. HP / WhatsApp <span class="text-danger">*</span></label>
                            <input id="uptCreatePengaduanNoHpWhatsapp" type="text" name="nomor_telepon" class="form-control form-control-sm border-light-subtle shadow-none" placeholder="08xxxxxxxxxx" required>
                        </div>

                        
                        <div class="col-12">
                            <label for="selectKlasifikasiKerusakan" class="form-label small fw-bold text-muted mb-1">Klasifikasi Jenis Kerusakan / Severity</label>
                            <select id="selectKlasifikasiKerusakan" class="form-select form-select-sm border-primary shadow-none" onchange="applyDamagePreset(this)">
                                <option value=""> Pilih Jenis Kerusakan </option>
                                <optgroup label="[SEVERITY 1] PRIORITAS TINGGI (DARURAT & KRITIS)">
                                    <option value="kabel_putus" data-prio="high" data-title="Kabel PJU Putus / Menjuntai ke Jalan">Kabel Putus / Menjuntai ke Jalan (Bahaya Sengatan / Lalu Lintas)</option>
                                    <option value="tiang_roboh" data-prio="high" data-title="Tiang PJU Roboh / Tertabrak Kendaraan">Tiang PJU Roboh / Tertabrak Kendaraan (Halangi Jalan)</option>
                                    <option value="tiang_kesetrum" data-prio="high" data-title="Tiang PJU Kesetrum / Kabel Terkelupas Digigit Tikus">Tiang PJU Kesetrum / Arus Bocor (Kabel Terkelupas / Tikus)</option>
                                    <option value="panel_korslet" data-prio="high" data-title="Box Panel PJU Korsleting / Percikan Api">Box Panel PJU Korsleting / Percikan Api</option>
                                </optgroup>
                                <optgroup label="[SEVERITY 2] PRIORITAS SEDANG (GANGGUAN FUNGSIONAL)">
                                    <option value="lampu_padam" data-prio="medium" data-title="Lampu PJU Padam / Mati Total">Lampu PJU Padam / Mati Total (1-3 Titik)</option>
                                    <option value="komponen_rusak" data-prio="medium" data-title="Komponen Lampu PJU Rusak (Driver/Photocell)">Komponen Driver / Timer / Photocell Rusak</option>
                                    <option value="armature_pecah" data-prio="medium" data-title="Kap Lampu / Armature PJU Pecah / Miring">Kap Lampu / Armature Retak / Miring Rawan Jatuh</option>
                                </optgroup>
                                <optgroup label="[SEVERITY 3] PRIORITAS RENDAH (PEMELIHARAAN)">
                                    <option value="lampu_redup" data-prio="low" data-title="Lampu PJU Redup / Berkedip-kedip">Lampu PJU Redup / Berkedip-kedip (Flickering)</option>
                                    <option value="tertutup_pohon" data-prio="low" data-title="Sorot Lampu PJU Terhalang Ranting Pohon">Sorot Lampu Terhalang Ranting / Miring</option>
                                    <option value="tiang_karat" data-prio="low" data-title="Pemeliharaan Fisik Tiang PJU (Cat/Karat)">Tiang Berkarat / Cat Terkelupas</option>
                                </optgroup>

                            </select>
                        </div>

                        <div class="col-12">
                            <label for="inputJudulPengaduan" class="form-label small fw-bold text-muted mb-1">Judul Pengaduan <span class="text-danger">*</span></label>
                            <input type="text" name="judul" id="inputJudulPengaduan" class="form-control form-control-sm border-light-subtle shadow-none" placeholder="Uraian ringkas kerusakan" required>
                        </div>

                        <div class="col-md-5">
                            <label for="selectPrioritas" class="form-label small fw-bold text-muted mb-1">Tingkat Prioritas <span class="text-danger">*</span></label>
                            <select name="prioritas" id="selectPrioritas" class="form-select form-select-sm border-light-subtle shadow-none" required onchange="updateSlaBadge(this.value)">
                                <option value="high">High (Prioritas Tinggi)</option>
                                <option value="medium" selected>Medium (Prioritas Sedang)</option>
                                <option value="low">Low (Prioritas Rendah)</option>
                            </select>
                            <div id="slaBadgeContainer" class="mt-1">
                            </div>
                        </div>

                        <div class="col-md-7">
                            <label for="uptCreatePengaduanTanggalKejadian" class="form-label small fw-bold text-muted mb-1">Tanggal Kejadian <span class="text-danger">*</span></label>
                            <input id="uptCreatePengaduanTanggalKejadian" type="date" name="tanggal_kejadian" class="form-control form-control-sm border-light-subtle shadow-none" required value="{{ date('Y-m-d') }}">
                        </div>

                        
                        <div class="col-12">
                            <label for="modal_create_titik_pju" class="form-label small fw-bold text-muted mb-1">
                                Integrasi Titik PJU <span class="badge bg-light text-secondary border fw-normal">Opsional</span>
                            </label>
                            <select name="titik_pju_id" id="modal_create_titik_pju" class="form-select form-select-sm border-light-subtle shadow-none" onchange="onSelectTitikPju(this)">
                                <option value="">-- Pilih Titik PJU (Bila diketahui nomor survey/tiang) --</option>
                                @if(isset($titikPjus))
                                    @foreach($titikPjus as $tp)
                                        <option value="{{ $tp->id }}"
                                                data-jalan="{{ $tp->nama_jalan }}"
                                                data-kecamatan="{{ $tp->kecamatan }}"
                                                data-kelurahan="{{ $tp->kelurahan }}">
                                            [{{ $tp->no_survey ?? ('#' . $tp->id) }}] {{ $tp->nama_jalan }} (Kec. {{ $tp->kecamatan }} - {{ $tp->kelurahan }})
                                        </option>
                                    @endforeach
                                @endif
                            </select>
                            <span class="text-muted" style="font-size: 0.72rem;">Memilih Titik PJU akan otomatis mengisi data jalan, kecamatan, dan kelurahan di bawah.</span>
                        </div>

                        <div class="col-md-6">
                            <label for="modal_create_kecamatan" class="form-label small fw-bold text-muted mb-1">Kecamatan <span class="text-danger">*</span></label>
                            <select name="kecamatan" id="modal_create_kecamatan" class="form-select form-select-sm border-light-subtle shadow-none" required onchange="updateCreateKelurahan(this.value)">
                                <option value="">Pilih Kecamatan</option>
                                @foreach($kecamatans as $kec)
                                    <option value="{{ $kec }}">Kecamatan {{ $kec }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="modal_create_kelurahan" class="form-label small fw-bold text-muted mb-1">Kelurahan <span class="text-danger">*</span></label>
                            <select name="kelurahan" id="modal_create_kelurahan" class="form-select form-select-sm border-light-subtle shadow-none" required>
                                <option value="">Pilih Kelurahan</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <label for="modal_create_lokasi" class="form-label small fw-bold text-muted mb-1">Lokasi Detail / Patokan <span class="text-danger">*</span></label>
                            <input type="text" name="lokasi" id="modal_create_lokasi" class="form-control form-control-sm border-light-subtle shadow-none" placeholder="Contoh: Jl. Kesambi No. 45 depan Apotek Kimia Farma" required>
                        </div>

                        <div class="col-12">
                            <label for="inputUraianGangguan" class="form-label small fw-bold text-muted mb-1">Uraian Masalah & Detail Kerusakan <span class="text-danger">*</span></label>
                            <textarea name="uraian_gangguan" id="inputUraianGangguan" class="form-control border-light-subtle shadow-none" rows="3" placeholder="Jelaskan kondisi kerusakan di lapangan secara rinci..." required></textarea>
                        </div>

                        
                        <div class="col-12">
                            <label for="modalCreateFotoInput" class="form-label small fw-bold text-muted mb-1">
                                Foto Kerusakan Awal <span class="badge bg-light text-secondary border fw-normal">Opsional</span>
                            </label>
                            <input type="file" name="foto_lampiran" id="modalCreateFotoInput" class="form-control form-control-sm border-light-subtle shadow-none" accept="image/jpeg,image/png,image/jpg,image/webp">
                            <span class="text-muted" style="font-size: 0.72rem;">Unggah foto fisik tiang / lampu yang rusak dari hasil survei lapangan (JPG, PNG, maks 5 MB).</span>
                            <div id="modalCreateFotoPreviewWrap" class="mt-2 d-none">
                                <img id="modalCreateFotoPreview" src="" alt="Pratinjau Foto" class="rounded border shadow-sm" style="max-height: 120px; object-fit: cover;">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top-0 pt-0 pb-4 px-4 d-flex justify-content-between align-items-center">
                    <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#modalPanduanSeverity">
                        <i class="bi bi-info-circle me-1"></i> Panduan Severity
                    </button>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-light px-4 border rounded-pill" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-dishub-primary px-4 rounded-pill">Simpan Pengaduan</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function applyDamagePreset(select) {
    const selectedOpt = select.options[select.selectedIndex];
    if (!selectedOpt || !selectedOpt.value) return;

    const prio = selectedOpt.getAttribute('data-prio');
    const title = selectedOpt.getAttribute('data-title');

    if (title) {
        document.getElementById('inputJudulPengaduan').value = title;
    }
    if (prio) {
        document.getElementById('selectPrioritas').value = prio;
        updateSlaBadge(prio);
    }
}

function updateSlaBadge(prio) {
    const container = document.getElementById('slaBadgeContainer');
    if (!container) return;

    if (prio === 'high') {
        container.innerHTML = `
            <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill small" style="font-size: 0.7rem;">
                <i class="bi bi-lightning-fill me-1"></i> Severity 1 (Tinggi): Target SLA Maksimal 2 Jam (Tindakan Cepat Darurat)
            </span>
        `;
    } else if (prio === 'low') {
        container.innerHTML = `
            <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill small" style="font-size: 0.7rem;">
                <i class="bi bi-calendar-check me-1"></i> Severity 3 (Rendah): Target SLA Maksimal 12 Jam (Pemeliharaan Terjadwal)
            </span>
        `;
    } else {
        container.innerHTML = `
            <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle rounded-pill small" style="font-size: 0.7rem;">
                <i class="bi bi-stopwatch me-1"></i> Severity 2 (Sedang): Target SLA Maksimal 6 Jam (Hari Kerja Berjalan)
            </span>
        `;
    }
}

function onSelectTitikPju(select) {
    const opt = select.options[select.selectedIndex];
    if (!opt || !opt.value) return;

    const jalan = opt.getAttribute('data-jalan');
    const kecamatan = opt.getAttribute('data-kecamatan');
    const kelurahan = opt.getAttribute('data-kelurahan');

    if (jalan) {
        document.getElementById('modal_create_lokasi').value = jalan;
    }
    if (kecamatan) {
        const kecSelect = document.getElementById('modal_create_kecamatan');
        if (kecSelect) {
            kecSelect.value = kecamatan;
            if (typeof updateCreateKelurahan === 'function') {
                updateCreateKelurahan(kecamatan, kelurahan);
            }
        }
    }
}

document.addEventListener('DOMContentLoaded', function() {
    const createFotoInput = document.getElementById('modalCreateFotoInput');
    const previewWrap = document.getElementById('modalCreateFotoPreviewWrap');
    const previewImg = document.getElementById('modalCreateFotoPreview');
    if (createFotoInput) {
        createFotoInput.addEventListener('change', function () {
            const file = this.files[0];
            if (file && previewWrap && previewImg) {
                const reader = new FileReader();
                reader.onload = e => {
                    previewImg.src = e.target.result;
                    previewWrap.classList.remove('d-none');
                };
                reader.readAsDataURL(file);
            } else if (previewWrap) {
                previewWrap.classList.add('d-none');
            }
        });
    }
});
</script>

