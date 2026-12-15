{{-- Floating Detail Panel (Right Side) - Professional Government GIS --}}
<div class="gis-detail-panel" id="detailPanel">
    {{-- Header Panel --}}
    <div class="gis-detail-header">
        <div class="gis-detail-header-main">
            <div class="gis-detail-title-group">
                <h6 class="gis-detail-title">Detail Titik PJU</h6>
                <span class="gis-detail-id" id="dpNoSurvey">-</span>
            </div>
            <div class="gis-detail-subtitle">Data Spasial Aset Infrastruktur</div>
        </div>
        <button type="button" class="gis-detail-close-btn" id="btnCloseDetailPanel" title="Tutup Panel" aria-label="Tutup Panel">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>

    {{-- Body Panel --}}
    <div class="gis-detail-body">
        {{-- Foto Dokumentasi Lapangan (Proporsional, Jelas, & Rapi) --}}
        <div class="gis-detail-photo-section">
            <div class="gis-detail-photo-wrap" id="dpPhotoWrap">
                <img src="" alt="Foto Titik PJU" class="gis-detail-photo d-none" id="dpPhotoImg" onerror="handlePhotoError(this)" title="Klik untuk memperbesar foto">
                
                <div class="gis-detail-photo-empty" id="dpPhotoEmpty">
                    <i class="bi bi-camera text-secondary fs-3 d-block mb-1"></i>
                    <span>Tidak ada dokumentasi foto</span>
                </div>

                {{-- Hidden fallback for JS safety --}}
                <div class="gis-photo-top-bar d-none" id="dpPhotoTopBar" style="display: none !important;"></div>
            </div>

            {{-- Photo Action Toolbar --}}
            <div class="gis-photo-toolbar d-none" id="dpPhotoBottomBar">
                <span class="gis-photo-caption">
                    <i class="bi bi-camera me-1"></i> Dokumentasi Lapangan
                </span>
                <div class="gis-photo-actions">
                    <button type="button" class="gis-btn-photo-action" id="btnToggleAspect" title="Ubah mode tampilan foto">
                        <i class="bi bi-aspect-ratio me-1"></i><span id="btnToggleAspectText">Mode Penuh</span>
                    </button>
                    <button type="button" class="gis-btn-photo-action" id="btnOpenPhotoModal" title="Perbesar foto di layar">
                        <i class="bi bi-arrows-fullscreen me-1"></i> Perbesar
                    </button>
                    <a href="#" target="_blank" rel="noopener noreferrer" class="gis-btn-photo-action" id="dpPhotoBtn" title="Buka foto asli resolusi penuh">
                        <i class="bi bi-box-arrow-up-right me-1"></i> Foto Asli
                    </a>
                </div>
            </div>
        </div>

        {{-- Nama Ruas Jalan & Lokasi Administratif --}}
        <div class="gis-detail-location-block">
            <h5 class="gis-detail-road-name" id="dpNamaJalan">Nama Ruas Jalan</h5>
            <div class="gis-detail-adm-location" id="dpLokasi">
                <i class="bi bi-geo-alt text-danger"></i>
                <span>Kelurahan, Kecamatan, Kota Cirebon</span>
            </div>
        </div>

        {{-- Status Pengaduan Aktif (Tampil otomatis saat ada aduan) --}}
        <div class="gis-active-complaint-box d-none" id="dpComplaintBox">
            <div class="gis-complaint-header">
                <div class="d-flex align-items-center gap-1.5">
                    <i class="bi bi-clock-history" id="dpComplaintIcon"></i>
                    <span class="gis-complaint-status-label" id="dpComplaintStatusLabel">Status: Baru</span>
                </div>
                <span class="gis-complaint-number" id="dpComplaintNomor">#PGD-0000</span>
            </div>
            <div class="gis-complaint-body">
                <div class="gis-complaint-title" id="dpComplaintTitle">Judul Kasus Pengaduan</div>
                <div class="gis-complaint-desc" id="dpComplaintDesc">-</div>
                <div class="gis-complaint-footer">
                    <span class="text-muted"><i class="bi bi-calendar3 me-1"></i> <span id="dpComplaintTanggal">-</span></span>
                    <a href="#" target="_blank" class="gis-complaint-link" id="dpComplaintLink">
                        Tinjau Kasus <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

        {{-- Koordinat Geografis WGS84 --}}
        <div class="gis-coord-box">
            <div class="gis-coord-meta">
                <span class="gis-coord-label">Koordinat Geografis (WGS84)</span>
                <span class="gis-coord-text" id="dpCoordText">-6.xxxxxx, 108.xxxxxx</span>
            </div>
            <button type="button" class="btn-copy-coord" id="btnCopyCoord" title="Salin Koordinat ke Clipboard">
                <i class="bi bi-clipboard"></i>
                <span id="btnCopyCoordText">Salin</span>
            </button>
        </div>

        {{-- Spesifikasi Teknis Tiang & Lampu (Tabel Administratif Bersih) --}}
        <div class="gis-specs-block">
            <div class="gis-section-heading">Spesifikasi Infrastruktur</div>
            <div class="gis-specs-table">
                <div class="gis-spec-row">
                    <span class="gis-spec-label">Kondisi Lampu</span>
                    <span class="gis-spec-val" id="dpKondisi">-</span>
                </div>
                <div class="gis-spec-row">
                    <span class="gis-spec-label">Jenis Lampu</span>
                    <span class="gis-spec-val" id="dpJenisLampu">-</span>
                </div>
                <div class="gis-spec-row">
                    <span class="gis-spec-label">Daya Lampu</span>
                    <span class="gis-spec-val" id="dpDayaLampu">-</span>
                </div>
                <div class="gis-spec-row">
                    <span class="gis-spec-label">Jenis Tiang</span>
                    <span class="gis-spec-val" id="dpJenisTiang">-</span>
                </div>
                <div class="gis-spec-row">
                    <span class="gis-spec-label">Status Jalan</span>
                    <span class="gis-spec-val" id="dpStatusJalan">-</span>
                </div>
                <div class="gis-spec-row">
                    <span class="gis-spec-label">No. IDPEL PLN</span>
                    <span class="gis-spec-val" id="dpNoIdpel">-</span>
                </div>
            </div>
        </div>

        {{-- Informasi Pelaksanaan Survei --}}
        <div class="gis-survey-info-box">
            <div class="gis-survey-row">
                <span class="text-muted">Tim Pendata:</span>
                <strong class="text-dark" id="dpTimSurvey">-</strong>
            </div>
            <div class="gis-survey-row">
                <span class="text-muted">Tanggal Pendataan:</span>
                <strong class="text-dark" id="dpTanggalSurvey">-</strong>
            </div>
        </div>
    </div>

    {{-- Actions Footer --}}
    <div class="gis-detail-footer">
        <a href="#" class="btn btn-outline-secondary flex-fill gis-footer-btn" id="dpBtnDetail" title="Buka halaman rincian titik PJU">
            <i class="bi bi-file-text me-1"></i> Rincian
        </a>
        <a href="#" class="btn btn-outline-secondary flex-fill gis-footer-btn" id="dpBtnEdit" title="Edit data titik PJU">
            <i class="bi bi-pencil me-1"></i> Edit
        </a>
        <a href="#" target="_blank" rel="noopener noreferrer" class="btn btn-primary flex-fill gis-footer-btn" id="dpBtnGmaps" title="Navigasi rute di Google Maps">
            <i class="bi bi-cursor-fill me-1"></i> Rute Peta
        </a>
    </div>
</div>

{{-- Modal Lightbox Pratinjau Foto PJU Resolusi Penuh --}}
<div class="modal fade" id="modalPreviewFoto" tabindex="-1" aria-labelledby="modalPreviewFotoTitle" aria-hidden="true" style="z-index: 2200;">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg" style="background: #0b1528; color: #ffffff; border-radius: 8px; overflow: hidden;">
            <div class="modal-header border-bottom py-2.5 px-3" style="border-color: rgba(255,255,255,0.12) !important;">
                <div>
                    <h6 class="modal-title fs-6 fw-bold mb-0 text-white" id="modalPreviewFotoTitle">Dokumentasi Titik PJU</h6>
                    <small class="text-white-50" id="modalPreviewFotoSubtitle">-</small>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body p-2 text-center" style="background: #020617; min-height: 380px; display: flex; align-items: center; justify-content: center;">
                <img src="" id="modalPreviewFotoImg" class="img-fluid rounded" style="max-height: 72vh; max-width: 100%; object-fit: contain;" alt="Foto Titik PJU">
            </div>
            <div class="modal-footer border-top py-2 px-3 justify-content-between" style="border-color: rgba(255,255,255,0.12) !important;">
                <span class="text-white-50 small"><i class="bi bi-info-circle me-1"></i> Foto dokumentasi fisik tiang & lampu PJU</span>
                <div class="d-flex gap-2">
                    <a href="#" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-primary rounded-1" id="modalPreviewFotoBtnOriginal">
                        <i class="bi bi-box-arrow-up-right me-1"></i> Buka Foto Asli
                    </a>
                    <button type="button" class="btn btn-sm btn-outline-light rounded-1" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
</div>
