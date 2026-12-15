
<div class="modal fade" id="modalImportPengaduan" tabindex="-1" aria-labelledby="modalImportPengaduanLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow" style="border-radius: 16px;">
            <div class="modal-header border-bottom-0 pb-0 pt-4 px-4">
                <div>
                    <h5 class="modal-title fw-bold text-dark d-flex align-items-center gap-2" id="modalImportPengaduanLabel">
                        <span class="p-2 rounded-3 bg-success-subtle text-success d-inline-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                            <i class="bi bi-file-earmark-excel fs-5"></i>
                        </span>
                        Import Data Pengaduan
                    </h5>
                    <p class="text-muted small mb-0 mt-1">Unggah berkas Excel untuk menambahkan atau memperbarui data pengaduan masyarakat secara massal.</p>
                </div>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('upt.data.pengaduan.import') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body px-4 py-3">
                    <div class="alert alert-light border rounded-3 p-3 mb-3" style="background-color: #f8fafc;">
                        <div class="d-flex gap-2">
                            <i class="bi bi-info-circle-fill text-primary mt-1"></i>
                            <div class="small text-muted">
                                <strong class="text-dark d-block mb-1">Ketentuan Berkas:</strong>
                                <ul class="mb-0 ps-3">
                                    <li>Format berkas yang didukung: <strong>.xlsx, .xls, .csv</strong> (maks. 10 MB).</li>
                                    <li>Kolom utama: <strong>Tanggal Aduan, Nama Pelapor, Kontak, Judul Aduan, Lokasi, Kecamatan, Kelurahan, Uraian Gangguan</strong>.</li>
                                    <li>Prioritas (Tinggi/Sedang/Rendah) dan Tautan Titik PJU akan terdeteksi otomatis bila dikosongkan.</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="uptImportPengaduanPilihBerkasExcel" class="form-label fw-bold small text-muted mb-1">Pilih Berkas Excel <span class="text-danger">*</span></label>
                        <input id="uptImportPengaduanPilihBerkasExcel" type="file" name="file" class="form-control form-control-sm border-light-subtle shadow-none py-2" accept=".xlsx,.xls,.csv" required>
                    </div>

                    <div class="p-3 bg-light rounded-3 d-flex align-items-center justify-content-between">
                        <div>
                            <span class="d-block small fw-bold text-dark">Belum punya format?</span>
                            <span class="text-muted" style="font-size: 0.75rem;">Unduh template resmi siap isi</span>
                        </div>
                        <a href="{{ route('upt.data.pengaduan.template') }}" class="btn btn-sm btn-outline-success fw-semibold">
                            <i class="bi bi-download me-1"></i> Unduh Template
                        </a>
                    </div>
                </div>
                <div class="modal-footer border-top-0 pt-0 pb-4 px-4 d-flex justify-content-end gap-2">
                    <button type="button" class="btn btn-light px-4 border" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-dishub-primary px-4 fw-semibold">
                        <i class="bi bi-upload me-1"></i> Proses Import
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
