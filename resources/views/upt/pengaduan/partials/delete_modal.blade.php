
<div class="modal fade" id="modalDeletePengaduan" tabindex="-1" aria-labelledby="modalDeletePengaduanLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0" style="border-radius: 16px;">
            <div class="modal-header border-bottom-0 pb-0 pt-4 px-4">
                <h5 class="modal-title fw-bold text-dark" id="modalDeletePengaduanLabel">Hapus Pengaduan</h5>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formDeletePengaduan" method="POST">
                @csrf
                @method('DELETE')
                <div class="modal-body px-4 py-4 text-center">
                    <div class="mb-3">
                        <div class="d-inline-flex align-items-center justify-content-center bg-danger-subtle text-danger rounded-circle" style="width: 64px; height: 64px;">
                            <i class="bi bi-exclamation-triangle-fill fs-2"></i>
                        </div>
                    </div>
                    <h6 class="fw-bold text-dark mb-2">Apakah Anda yakin?</h6>
                    <p class="text-muted small mb-0">Pengaduan yang dihapus tidak dapat dikembalikan lagi. Semua data terkait pengaduan ini akan ikut terhapus.</p>
                </div>
                <div class="modal-footer border-top-0 pt-0 pb-4 px-4 d-flex justify-content-center gap-2">
                    <button type="button" class="btn btn-light px-4 border" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" id="btnConfirmDelete" class="btn btn-danger px-4 fw-semibold">
                        <i class="bi bi-trash3 me-1"></i>Ya, Hapus Data
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function openDeleteModal(id) {
        document.getElementById('formDeletePengaduan').action = `/upt/pengaduan/${id}`;
        new bootstrap.Modal(document.getElementById('modalDeletePengaduan')).show();
    }
</script>
