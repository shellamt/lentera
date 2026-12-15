{{-- Modal Crop & Presisi Foto Profil Teknisi --}}
<div class="modal fade" id="modalCropAvatarTeknisi" tabindex="-1" aria-labelledby="modalCropAvatarTeknisiLabel" aria-hidden="true" data-bs-backdrop="static" style="z-index: 1060;">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header border-bottom py-3 px-4 bg-white">
                <div class="d-flex align-items-center gap-2">
                    <div class="p-2 bg-primary-subtle text-primary rounded-3">
                        <i class="bi bi-crop fs-5"></i>
                    </div>
                    <div>
                        <div class="d-flex align-items-center gap-2">
                            <h6 class="modal-title fw-bold text-dark mb-0" id="modalCropAvatarTeknisiLabel">Sesuaikan & Potong Foto</h6>
                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-2 py-0.5" style="font-size: 0.7rem;">Presisi 1:1</span>
                        </div>
                        <span class="text-muted small">Atur posisi, perbesar/perkecil, atau putar foto agar pas dan rapi di dalam lingkaran profil teknisi.</span>
                    </div>
                </div>
                <button type="button" class="btn-close" onclick="cancelCroppingTeknisi()" aria-label="Close"></button>
            </div>

            <div class="modal-body p-4 bg-light">
                <div class="row g-4">
                    {{-- Cropper Area --}}
                    <div class="col-12 col-md-8">
                        <div class="crop-stage-container bg-dark rounded-4 overflow-hidden position-relative shadow-inner d-flex align-items-center justify-content-center" style="min-height: 380px; max-height: 420px; background-color: #0b132b !important;">
                            <img id="cropperImageTargetTeknisi" src="" alt="Area Potong Foto" style="max-width: 100%; display: block;">
                        </div>

                        {{-- Control Toolbar --}}
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mt-3 p-2 bg-white rounded-3 border shadow-sm">
                            <div class="btn-group btn-group-sm" role="group" aria-label="Zoom Controls">
                                <button type="button" class="btn btn-outline-secondary" onclick="cropZoomTeknisi(0.1)" title="Perbesar (Zoom In)">
                                    <i class="bi bi-zoom-in"></i>
                                </button>
                                <button type="button" class="btn btn-outline-secondary" onclick="cropZoomTeknisi(-0.1)" title="Perkecil (Zoom Out)">
                                    <i class="bi bi-zoom-out"></i>
                                </button>
                            </div>

                            <div class="btn-group btn-group-sm" role="group" aria-label="Rotate Controls">
                                <button type="button" class="btn btn-outline-secondary" onclick="cropRotateTeknisi(-90)" title="Putar Kiri 90°">
                                    <i class="bi bi-arrow-counterclockwise"></i> -90°
                                </button>
                                <button type="button" class="btn btn-outline-secondary" onclick="cropRotateTeknisi(90)" title="Putar Kanan 90°">
                                    <i class="bi bi-arrow-clockwise"></i> +90°
                                </button>
                            </div>

                            <div class="btn-group btn-group-sm" role="group" aria-label="Flip Controls">
                                <button type="button" class="btn btn-outline-secondary" onclick="cropFlipHorizontalTeknisi()" title="Balik Horizontal">
                                    <i class="bi bi-arrow-left-right"></i>
                                </button>
                            </div>

                            <button type="button" class="btn btn-sm btn-outline-danger" onclick="cropResetTeknisi()" title="Kembalikan Posisi Awal">
                                <i class="bi bi-arrow-repeat me-1"></i> Reset
                            </button>
                        </div>
                    </div>

                    {{-- Live Preview Sidebar --}}
                    <div class="col-12 col-md-4 d-flex flex-column justify-content-between">
                        <div class="p-3 bg-white rounded-4 border shadow-sm h-100">
                            <h6 class="fw-bold text-dark small text-uppercase mb-3 d-flex align-items-center gap-1.5" style="letter-spacing: 0.03em;">
                                <i class="bi bi-eye text-primary"></i> Pratinjau Presisi
                            </h6>

                            {{-- Large Circle Preview --}}
                            <div class="text-center mb-3">
                                <div class="crop-preview-circle mx-auto mb-2 overflow-hidden rounded-circle border border-3 border-primary shadow-sm" style="width: 104px; height: 104px; background: #ffffff;">
                                </div>
                                <span class="small fw-semibold text-muted d-block" style="font-size: 0.75rem;">Halaman Profil (104px)</span>
                            </div>

                            {{-- Small Navbar Preview --}}
                            <div class="text-center mb-3 pt-2 border-top">
                                <div class="crop-preview-circle mx-auto mb-2 overflow-hidden rounded-circle border border-2 border-primary-subtle shadow-sm" style="width: 42px; height: 42px; background: #ffffff;">
                                </div>
                                <span class="small fw-semibold text-muted d-block" style="font-size: 0.72rem;">Navbar Topbar (42px)</span>
                            </div>

                            <div class="alert alert-primary-subtle py-2 px-3 small rounded-3 mt-auto mb-0" style="font-size: 0.73rem;">
                                <i class="bi bi-info-circle-fill me-1 text-primary"></i> 
                                <span>Posisikan foto di tengah lingkaran agar tampak profesional dan rapih di sistem LENTERA.</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal-footer border-top py-3 px-4 bg-white d-flex justify-content-between">
                <button type="button" class="btn btn-outline-secondary rounded-pill px-4" onclick="cancelCroppingTeknisi()">
                    <i class="bi bi-x me-1"></i> Batal
                </button>
                <button type="button" class="btn btn-primary rounded-pill px-4 fw-semibold shadow-sm" onclick="applyCroppedAvatarTeknisi()">
                    <i class="bi bi-check-circle-fill me-1.5"></i> Terapkan Foto Presisi
                </button>
            </div>
        </div>
    </div>
</div>
