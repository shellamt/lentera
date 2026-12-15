
<div class="modal fade" id="modalEditPengaduan" tabindex="-1" aria-labelledby="modalEditPengaduanLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0" style="border-radius: 16px;">
            <div class="modal-header border-bottom-0 pb-0 pt-4 px-4">
                <div>
                    <h5 class="modal-title fw-bold text-dark" id="modalEditPengaduanLabel">Edit Data Pengaduan</h5>
                    <p class="text-muted small mb-0">Perbarui rincian laporan, status, prioritas, atau foto kerusakan awal.</p>
                </div>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formEditPengaduan" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-body px-4 py-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="edit_nama_pelapor" class="form-label small fw-bold text-muted mb-1">Nama Pelapor <span class="text-danger">*</span></label>
                            <input type="text" name="nama_pelapor" id="edit_nama_pelapor" class="form-control form-control-sm border-light-subtle shadow-none" required>
                        </div>
                        <div class="col-md-6">
                            <label for="edit_nomor_telepon" class="form-label small fw-bold text-muted mb-1">No. HP / WhatsApp <span class="text-danger">*</span></label>
                            <input type="text" name="nomor_telepon" id="edit_nomor_telepon" class="form-control form-control-sm border-light-subtle shadow-none" required>
                        </div>
                        <div class="col-12">
                            <label for="edit_judul" class="form-label small fw-bold text-muted mb-1">Judul Pengaduan <span class="text-danger">*</span></label>
                            <input type="text" name="judul" id="edit_judul" class="form-control form-control-sm border-light-subtle shadow-none" required>
                        </div>
                        <div class="col-md-4">
                            <label for="edit_status" class="form-label small fw-bold text-muted mb-1">Status Pengaduan <span class="text-danger">*</span></label>
                            <select name="status" id="edit_status" class="form-select form-select-sm border-light-subtle shadow-none" required>
                                <option value="baru">Baru</option>
                                <option value="diproses">Diproses</option>
                                <option value="selesai">Selesai</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label for="edit_prioritas" class="form-label small fw-bold text-muted mb-1">Prioritas</label>
                            <select name="prioritas" id="edit_prioritas" class="form-select form-select-sm border-light-subtle shadow-none">
                                <option value="high">High (Tinggi)</option>
                                <option value="medium">Medium (Sedang)</option>
                                <option value="low">Low (Rendah)</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label for="edit_tanggal_kejadian" class="form-label small fw-bold text-muted mb-1">Tanggal Kejadian <span class="text-danger">*</span></label>
                            <input type="date" name="tanggal_kejadian" id="edit_tanggal_kejadian" class="form-control form-control-sm border-light-subtle shadow-none" required>
                        </div>
                        <div class="col-md-6">
                            <label for="edit_kecamatan" class="form-label small fw-bold text-muted mb-1">Kecamatan <span class="text-danger">*</span></label>
                            <select name="kecamatan" id="edit_kecamatan" class="form-select form-select-sm border-light-subtle shadow-none" required onchange="updateEditKelurahan(this.value)">
                                <option value="">Pilih Kecamatan</option>
                                @php
                                    $listKec = $kecamatans ?? \App\Models\Pengaduan::getKecamatans();
                                @endphp
                                @foreach($listKec as $kec)
                                    <option value="{{ $kec }}">Kecamatan {{ $kec }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="edit_kelurahan" class="form-label small fw-bold text-muted mb-1">Kelurahan <span class="text-danger">*</span></label>
                            <select name="kelurahan" id="edit_kelurahan" class="form-select form-select-sm border-light-subtle shadow-none" required>
                                <option value="">Pilih Kelurahan</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label for="edit_lokasi" class="form-label small fw-bold text-muted mb-1">Alamat / Patokan Lokasi <span class="text-danger">*</span></label>
                            <input type="text" name="lokasi" id="edit_lokasi" class="form-control form-control-sm border-light-subtle shadow-none" required>
                        </div>
                        <div class="col-12">
                            <label for="edit_uraian_gangguan" class="form-label small fw-bold text-muted mb-1">Uraian Masalah & Kendala <span class="text-danger">*</span></label>
                            <textarea name="uraian_gangguan" id="edit_uraian_gangguan" class="form-control border-light-subtle shadow-none" rows="3" required></textarea>
                        </div>
                        <div class="col-12">
                            <label for="edit_foto_lampiran" class="form-label small fw-bold text-muted mb-1">
                                Foto Kerusakan Awal <span class="badge bg-light text-secondary border fw-normal">Opsional</span>
                            </label>
                            <input type="file" name="foto_lampiran" id="edit_foto_lampiran" class="form-control form-control-sm border-light-subtle shadow-none" accept="image/jpeg,image/png,image/jpg,image/webp">
                            <span class="text-muted" style="font-size: 0.72rem;">Unggah untuk mengganti foto kerusakan awal saat ini (JPG, PNG, maks 5 MB).</span>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top-0 pt-0 pb-4 px-4 d-flex justify-content-end gap-2">
                    <button type="button" class="btn btn-light px-4 border rounded-pill" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary px-4 rounded-pill fw-semibold">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    const kelurahanMap = @json($kelurahanData ?? \App\Models\Pengaduan::getKelurahanByKecamatan());

    function updateCreateKelurahan(kecamatan, selectedKel = '') {
        const kelSelect = document.getElementById('modal_create_kelurahan');
        if (!kelSelect) return;
        kelSelect.innerHTML = '<option value="">Pilih Kelurahan</option>';
        if (kelurahanMap[kecamatan]) {
            kelurahanMap[kecamatan].forEach(kel => {
                const opt = document.createElement('option');
                opt.value = kel;
                opt.textContent = kel;
                if (selectedKel && selectedKel === kel) opt.selected = true;
                kelSelect.appendChild(opt);
            });
        }
    }

    function updateEditKelurahan(kecamatan, selectedKel = '') {
        const kelSelect = document.getElementById('edit_kelurahan');
        if (!kelSelect) return;
        kelSelect.innerHTML = '<option value="">Pilih Kelurahan</option>';
        if (kelurahanMap[kecamatan]) {
            kelurahanMap[kecamatan].forEach(kel => {
                const opt = document.createElement('option');
                opt.value = kel;
                opt.textContent = kel;
                if (selectedKel && selectedKel === kel) opt.selected = true;
                kelSelect.appendChild(opt);
            });
        }
    }

    function openEditModal(pengaduan) {
        if (!pengaduan) return;
        document.getElementById('formEditPengaduan').action = `{{ url('upt/pengaduan') }}/${pengaduan.id}`;
        document.getElementById('edit_nama_pelapor').value = pengaduan.nama_pelapor || '';
        document.getElementById('edit_nomor_telepon').value = pengaduan.nomor_telepon || '';
        document.getElementById('edit_judul').value = pengaduan.judul || '';
        let stVal = (pengaduan.status || 'baru').toLowerCase();
        if (['diverifikasi', 'ditugaskan', 'dikerjakan', 'diproses'].includes(stVal)) stVal = 'diproses';
        document.getElementById('edit_status').value = stVal;
        document.getElementById('edit_prioritas').value = pengaduan.prioritas || 'medium';
        if (pengaduan.tanggal_kejadian) {
            document.getElementById('edit_tanggal_kejadian').value = String(pengaduan.tanggal_kejadian).split('T')[0];
        }
        document.getElementById('edit_lokasi').value = pengaduan.lokasi || '';
        document.getElementById('edit_kecamatan').value = pengaduan.kecamatan || '';
        updateEditKelurahan(pengaduan.kecamatan, pengaduan.kelurahan || '');
        document.getElementById('edit_uraian_gangguan').value = pengaduan.uraian_gangguan || '';
        
        var editModalEl = document.getElementById('modalEditPengaduan');
        var editModal = bootstrap.Modal.getInstance(editModalEl) || new bootstrap.Modal(editModalEl);
        editModal.show();
    }

    document.addEventListener('DOMContentLoaded', function () {
        document.addEventListener('click', function(e) {
            const btn = e.target.closest('.btn-edit-pengaduan');
            if (!btn) return;
            
            e.preventDefault();
            const d = btn.dataset;
            document.getElementById('formEditPengaduan').action = `{{ url('upt/pengaduan') }}/${d.id}`;
            document.getElementById('edit_nama_pelapor').value = d.nama || '';
            document.getElementById('edit_nomor_telepon').value = d.telepon || '';
            document.getElementById('edit_judul').value = d.judul || '';
            let clickSt = (d.status || 'baru').toLowerCase();
            if (['diverifikasi', 'ditugaskan', 'dikerjakan', 'diproses'].includes(clickSt)) clickSt = 'diproses';
            document.getElementById('edit_status').value = clickSt;
            document.getElementById('edit_prioritas').value = d.prioritas || 'medium';
            document.getElementById('edit_tanggal_kejadian').value = d.tanggal || '';
            document.getElementById('edit_lokasi').value = d.lokasi || '';
            document.getElementById('edit_kecamatan').value = d.kecamatan || '';
            updateEditKelurahan(d.kecamatan, d.kelurahan || '');
            document.getElementById('edit_uraian_gangguan').value = d.uraian || '';

            const modalEl = document.getElementById('modalEditPengaduan');
            const modal = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
            modal.show();
        });
    });
</script>
