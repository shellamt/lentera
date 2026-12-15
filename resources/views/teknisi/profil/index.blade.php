@extends('layouts.admin')

@section('title', 'Profil Teknisi Lapangan')
@section('page-header', 'Profil & Pengaturan Akun')

@section('content')
@push('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/cropperjs@1.6.2/dist/cropper.min.css">
    <style>
        .profile-header-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
        }
        .profile-avatar-wrapper {
            position: relative;
            width: 88px;
            height: 88px;
            border-radius: 50%;
            flex-shrink: 0;
        }
        .profile-avatar-img {
            width: 88px;
            height: 88px;
            border-radius: 50%;
            border: 3px solid #ffffff;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.08), 0 0 0 2px #cbd5e1;
            object-fit: cover;
            aspect-ratio: 1/1;
            background-color: #ffffff !important;
        }
        .avatar-edit-badge {
            position: absolute;
            bottom: 0;
            right: 0;
            width: 28px;
            height: 28px;
            background: #1d58d8;
            color: #ffffff;
            border-radius: 50%;
            border: 2px solid #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.72rem;
            cursor: pointer;
            box-shadow: 0 2px 6px rgba(0,0,0,0.2);
            transition: transform 0.15s ease, background-color 0.15s ease;
        }
        .avatar-edit-badge:hover {
            transform: scale(1.12);
            background: #2563eb;
            color: #ffffff;
        }
        .info-tile {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 1rem 1.15rem;
            height: 100%;
            transition: border-color 0.15s ease, background-color 0.15s ease;
        }
        .info-tile:hover {
            border-color: #cbd5e1;
            background: #ffffff;
        }
        .info-label {
            font-size: 0.72rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #64748b;
            margin-bottom: 0.35rem;
            display: flex;
            align-items: center;
            gap: 0.35rem;
        }
        .info-val {
            font-size: 0.95rem;
            font-weight: 600;
            color: #0f172a;
            word-break: break-word;
        }
        /* Cropper circular mask */
        .crop-stage-container .cropper-view-box,
        .crop-stage-container .cropper-face {
            border-radius: 50% !important;
        }
        .crop-stage-container .cropper-view-box {
            outline: 0;
            box-shadow: 0 0 0 1px #2563eb, 0 0 0 1000px rgba(11, 31, 68, 0.65);
        }
        .crop-preview-circle {
            background-color: #ffffff;
            aspect-ratio: 1/1;
        }
        .cursor-pointer {
            cursor: pointer;
        }
    </style>
@endpush

<div class="container-fluid px-0">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 d-flex align-items-center mb-4" role="alert">
            <i class="bi bi-check-circle-fill fs-5 me-2 text-success"></i>
            <div>
                <strong>Berhasil!</strong> {{ session('success') }}
            </div>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4" role="alert">
            <div class="d-flex align-items-center mb-1">
                <i class="bi bi-exclamation-triangle-fill fs-5 me-2 text-danger"></i>
                <strong class="text-danger">Terjadi Kesalahan:</strong>
            </div>
            <ul class="mb-0 ps-4 small text-danger">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @php
        $hasPasswordError = $errors->has('current_password') || $errors->has('new_password');
        $hasProfileError = $errors->has('name') || $errors->has('nip') || $errors->has('pangkat_golongan') || $errors->has('jabatan') || $errors->has('username') || $errors->has('email') || $errors->has('no_hp') || $errors->has('foto');
    @endphp

    {{-- Kartu Header Profil Teknisi (Sama Persis dengan Admin) --}}
    <div class="card profile-header-card shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">
            <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-4">
                <div class="d-flex align-items-center gap-3">
                    <div class="profile-avatar-wrapper cursor-pointer" data-bs-toggle="modal" data-bs-target="#modalEditProfil" title="Klik untuk ubah foto profil teknisi">
                        <img src="{{ $user->foto_url }}" 
                             alt="{{ $user->name }}" 
                             class="profile-avatar-img">
                        <span class="avatar-edit-badge" title="Ubah foto">
                            <i class="bi bi-camera-fill"></i>
                        </span>
                    </div>

                    <div>
                        <h5 class="fw-bold text-dark mb-1">{{ $user->name }}</h5>
                        <div class="d-flex flex-wrap align-items-center gap-2 text-muted small">
                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-2.5 py-1 fw-semibold">
                                <i class="bi bi-person-badge me-1"></i> {{ $user->jabatan ?: ($teknisi ? 'Teknisi Lapangan (' . ucfirst($teknisi->default_tim) . ')' : 'Teknisi Lapangan') }}
                            </span>
                            @if($teknisi && !empty($teknisi->default_tim))
                                <span class="badge {{ $teknisi->default_tim === 'merah' ? 'bg-danger-subtle text-danger border-danger-subtle' : 'bg-primary-subtle text-primary border-primary-subtle' }} border rounded-pill px-2.5 py-1 fw-semibold">
                                    <i class="bi bi-tools me-1"></i> Tim {{ ucfirst($teknisi->default_tim) }}
                                </span>
                            @endif
                            @if(!empty($user->pangkat_golongan))
                                <span class="badge bg-light text-secondary border rounded-pill px-2.5 py-1">
                                    <i class="bi bi-award-fill text-warning me-1"></i> {{ $user->pangkat_golongan }}
                                </span>
                            @endif
                            <span class="text-secondary">
                                <i class="bi bi-building me-1"></i> UPT PJU Dishub Kota Cirebon
                            </span>
                        </div>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-semibold" data-bs-toggle="modal" data-bs-target="#modalEditProfil">
                        <i class="bi bi-pencil me-1"></i> Edit Data
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3 fw-semibold" data-bs-toggle="modal" data-bs-target="#modalPassword">
                        <i class="bi bi-shield-lock me-1"></i> Edit Password
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Grid 2 Kolom Informasi --}}
    <div class="row g-4">
        <div class="col-12 col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-bottom py-3 px-4 d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center gap-2">
                        <div class="p-2 bg-primary-subtle text-primary rounded-3">
                            <i class="bi bi-person-badge fs-5"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold text-dark mb-0">Data Kepegawaian & Lapangan</h6>
                        </div>
                    </div>
                </div>

                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <div class="info-tile">
                                <div class="info-label">
                                    <i class="bi bi-person text-primary"></i> Nama Personel
                                </div>
                                <div class="info-val text-dark fw-bold">{{ $user->name }}</div>
                            </div>
                        </div>

                        <div class="col-12 col-md-6">
                            <div class="info-tile">
                                <div class="info-label">
                                    <i class="bi bi-card-text text-primary"></i> Nomor Induk Pegawai (NIP) / ID
                                </div>
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="info-val">{{ $user->nip ?: ($teknisi?->nip !== '-' ? $teknisi?->nip : '— (Non-PNS)') }}</div>
                                    @if(!empty($user->nip))
                                        <button type="button" class="btn btn-sm btn-light border py-0 px-2 rounded text-muted" 
                                                onclick="copyText('{{ $user->nip }}', this)" title="Salin NIP">
                                            <i class="bi bi-clipboard"></i>
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="col-12 col-md-6">
                            <div class="info-tile">
                                <div class="info-label">
                                    <i class="bi bi-award text-primary"></i> Pangkat & Golongan
                                </div>
                                <div class="info-val">
                                    @if(!empty($user->pangkat_golongan))
                                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-1 rounded-pill fw-semibold">
                                            <i class="bi bi-patch-check-fill me-1"></i> {{ $user->pangkat_golongan }}
                                        </span>
                                    @else
                                        <span class="text-muted fw-normal">Tenaga Teknis Lapangan</span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="col-12 col-md-6">
                            <div class="info-tile">
                                <div class="info-label">
                                    <i class="bi bi-tools text-primary"></i> Tim & Spesialisasi
                                </div>
                                <div class="info-val">
                                    @if($teknisi && !empty($teknisi->default_tim))
                                        <span class="badge {{ $teknisi->default_tim === 'merah' ? 'bg-danger-subtle text-danger border-danger-subtle' : 'bg-primary-subtle text-primary border-primary-subtle' }} border px-2.5 py-1 rounded-pill fw-semibold">
                                            Tim {{ ucfirst($teknisi->default_tim) }}
                                        </span>
                                        @if(!empty($teknisi->spesialisasi))
                                            <span class="small text-muted ms-1">{{ $teknisi->spesialisasi }}</span>
                                        @endif
                                    @else
                                        {{ $user->jabatan ?: 'Teknisi Lapangan PJU' }}
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="info-tile">
                                <div class="info-label">
                                    <i class="bi bi-building text-primary"></i> Unit Kerja Operasional
                                </div>
                                <div class="info-val">UPT Penerangan Jalan Umum (PJU)</div>
                                <div class="small text-muted mt-1">Dinas Perhubungan Pemerintah Daerah Kota Cirebon</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-bottom py-3 px-4">
                    <h6 class="fw-bold text-dark mb-0 d-flex align-items-center gap-2">
                        <i class="bi bi-person-lines-fill text-primary"></i> Kontak & Akun
                    </h6>
                </div>
                <div class="card-body p-4 d-flex flex-column gap-4">
                    <div>
                        <div class="text-muted small fw-semibold text-uppercase mb-2">Username Login</div>
                        <div class="d-flex align-items-center justify-content-between p-2 px-3 bg-light rounded-3 border">
                            <span class="fw-medium text-dark"><i class="bi bi-at text-muted me-1"></i>{{ $user->username }}</span>
                        </div>
                    </div>

                    <div>
                        <div class="text-muted small fw-semibold text-uppercase mb-2">Email</div>
                        <div class="fw-semibold text-dark">
                            @if(!empty($user->email))
                                <a href="mailto:{{ $user->email }}" class="text-primary text-decoration-none d-inline-flex align-items-center gap-2">
                                    <i class="bi bi-envelope fs-6"></i> {{ $user->email }}
                                </a>
                            @else
                                <span class="text-muted fw-normal">— (Belum diisi)</span>
                            @endif
                        </div>
                    </div>

                    <div>
                        <div class="text-muted small fw-semibold text-uppercase mb-2">Nomor WhatsApp / HP</div>
                        <div>
                            @php
                                $kontakTeknisi = $user->no_hp ?? $teknisi?->kontak;
                            @endphp
                            @if(!empty($kontakTeknisi))
                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $kontakTeknisi) }}" target="_blank" class="btn btn-sm btn-outline-success rounded-pill px-3 py-1.5 d-inline-flex align-items-center gap-2 fw-semibold">
                                    <i class="bi bi-whatsapp"></i> {{ $kontakTeknisi }}
                                </a>
                            @else
                                <span class="text-muted fw-normal">— (Belum diisi)</span>
                            @endif
                        </div>
                    </div>

                    <div class="border-top pt-3 mt-auto text-muted small">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-calendar-check text-secondary"></i>
                            <span>Terdaftar sejak: <strong class="text-dark">{{ $user->created_at ? $user->created_at->translatedFormat('d F Y') : '—' }}</strong></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('teknisi.profil.editprofile')
    @include('teknisi.profil.crop_modal')
    @include('teknisi.profil.password')
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/cropperjs@1.6.2/dist/cropper.min.js"></script>
<script>
    const originalAvatarTeknisi = "{{ $user->foto_url }}";
    const defaultInitialAvatarTeknisi = 'https://ui-avatars.com/api/?name=' + encodeURIComponent("{{ $user->name }}") + '&background=0d3b66&color=ffffff&bold=true&size=256';
    
    let cropperTeknisiInstance = null;
    let currentRawImageSrcTeknisi = null;
    let flipXStateTeknisi = 1;

    document.addEventListener('DOMContentLoaded', function() {
        @if($hasProfileError)
            const modalEditEl = document.getElementById('modalEditProfil');
            if (modalEditEl) {
                const modalEdit = new bootstrap.Modal(modalEditEl);
                modalEdit.show();
            }
        @elseif($hasPasswordError)
            const modalPassEl = document.getElementById('modalPassword');
            if (modalPassEl) {
                const modalPass = new bootstrap.Modal(modalPassEl);
                modalPass.show();
            }
        @endif

        // Setup Drag & Drop on avatar card
        const dropZone = document.getElementById('avatarDropZoneTeknisi');
        if (dropZone) {
            ['dragenter', 'dragover'].forEach(eventName => {
                dropZone.addEventListener(eventName, (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    dropZone.classList.add('border-primary', 'bg-primary-subtle');
                }, false);
            });

            ['dragleave', 'drop'].forEach(eventName => {
                dropZone.addEventListener(eventName, (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    dropZone.classList.remove('border-primary', 'bg-primary-subtle');
                }, false);
            });

            dropZone.addEventListener('drop', (e) => {
                const dt = e.dataTransfer;
                const files = dt.files;
                if (files && files.length > 0) {
                    processSelectedAvatarFileTeknisi(files[0]);
                }
            }, false);
        }
    });

    // Handle File Input Selection
    function handleFileSelectTeknisi(input) {
        if (input.files && input.files[0]) {
            processSelectedAvatarFileTeknisi(input.files[0]);
        }
    }

    // Process Selected File & Open Precision Cropper
    function processSelectedAvatarFileTeknisi(file) {
        if (!file.type.match(/^image\/(jpeg|png|jpg|webp)$/i)) {
            alert('Format berkas harus berupa JPG, PNG, atau WebP.');
            return;
        }

        if (file.size > 5 * 1024 * 1024) {
            alert('Ukuran berkas foto melebihi batas maksimal 5 MB!');
            return;
        }

        const reader = new FileReader();
        reader.onload = function(e) {
            currentRawImageSrcTeknisi = e.target.result;
            openCropperModalTeknisi(currentRawImageSrcTeknisi);
        };
        reader.readAsDataURL(file);
    }

    // Open Cropper Modal
    function openCropperModalTeknisi(imageSrc) {
        const modalEditEl = document.getElementById('modalEditProfil');
        const modalCropEl = document.getElementById('modalCropAvatarTeknisi');
        const imageTarget = document.getElementById('cropperImageTargetTeknisi');

        if (!modalCropEl || !imageTarget) return;

        // Hide Edit Profile Modal temporarily
        if (modalEditEl) {
            const editModalInstance = bootstrap.Modal.getInstance(modalEditEl);
            if (editModalInstance) editModalInstance.hide();
        }

        // Show Crop Modal
        const cropModalInstance = new bootstrap.Modal(modalCropEl, { backdrop: 'static', keyboard: false });
        cropModalInstance.show();

        // Destroy previous cropper if existing
        if (cropperTeknisiInstance) {
            cropperTeknisiInstance.destroy();
            cropperTeknisiInstance = null;
        }

        imageTarget.src = imageSrc;
        flipXStateTeknisi = 1;

        // Init Cropper after modal is fully rendered
        modalCropEl.addEventListener('shown.bs.modal', function onCropShown() {
            modalCropEl.removeEventListener('shown.bs.modal', onCropShown);
            
            cropperTeknisiInstance = new Cropper(imageTarget, {
                aspectRatio: 1,
                viewMode: 1,
                dragMode: 'move',
                autoCropArea: 0.92,
                restore: false,
                guides: true,
                center: true,
                highlight: false,
                cropBoxMovable: true,
                cropBoxResizable: true,
                toggleDragModeOnDblclick: false,
                preview: '.crop-preview-circle',
                ready: function () {
                    // Initial setup ready
                }
            });
        });
    }

    // Reopen cropper for existing raw image
    function reopenCropperTeknisi() {
        if (currentRawImageSrcTeknisi) {
            openCropperModalTeknisi(currentRawImageSrcTeknisi);
        } else {
            document.getElementById('fotoInputTeknisi').click();
        }
    }

    // Cropper Toolbar Actions
    function cropZoomTeknisi(delta) {
        if (cropperTeknisiInstance) cropperTeknisiInstance.zoom(delta);
    }

    function cropRotateTeknisi(deg) {
        if (cropperTeknisiInstance) cropperTeknisiInstance.rotate(deg);
    }

    function cropFlipHorizontalTeknisi() {
        if (cropperTeknisiInstance) {
            flipXStateTeknisi = flipXStateTeknisi === 1 ? -1 : 1;
            cropperTeknisiInstance.scaleX(flipXStateTeknisi);
        }
    }

    function cropResetTeknisi() {
        if (cropperTeknisiInstance) {
            cropperTeknisiInstance.reset();
            flipXStateTeknisi = 1;
        }
    }

    // Cancel Cropping and Return to Edit Profile Modal
    function cancelCroppingTeknisi() {
        if (cropperTeknisiInstance) {
            cropperTeknisiInstance.destroy();
            cropperTeknisiInstance = null;
        }

        const modalCropEl = document.getElementById('modalCropAvatarTeknisi');
        if (modalCropEl) {
            const cropModalInstance = bootstrap.Modal.getInstance(modalCropEl);
            if (cropModalInstance) cropModalInstance.hide();
        }

        const modalEditEl = document.getElementById('modalEditProfil');
        if (modalEditEl) {
            const editModalInstance = bootstrap.Modal.getOrCreateInstance(modalEditEl);
            editModalInstance.show();
        }
    }

    // Apply Cropped Image to Profile Form
    function applyCroppedAvatarTeknisi() {
        if (!cropperTeknisiInstance) return;

        // Render high resolution 500x500 square canvas
        const canvas = cropperTeknisiInstance.getCroppedCanvas({
            width: 500,
            height: 500,
            minWidth: 256,
            minHeight: 256,
            maxWidth: 1024,
            maxHeight: 1024,
            fillColor: '#ffffff',
            imageSmoothingEnabled: true,
            imageSmoothingQuality: 'high',
        });

        if (!canvas) {
            alert('Gagal memproses gambar foto.');
            return;
        }

        // Export as WebP (or fallback PNG)
        let croppedBase64 = canvas.toDataURL('image/webp', 0.92);
        if (!croppedBase64.startsWith('data:image/webp')) {
            croppedBase64 = canvas.toDataURL('image/png');
        }

        // Put in hidden form input
        const croppedInput = document.getElementById('fotoCroppedInputTeknisi');
        if (croppedInput) croppedInput.value = croppedBase64;

        // Update preview in Edit Profile Modal
        const avatarPreview = document.getElementById('avatarPreviewTeknisi');
        if (avatarPreview) avatarPreview.src = croppedBase64;

        // Update status badge & alerts
        const badgeStatus = document.getElementById('fotoBadgeStatusTeknisi');
        if (badgeStatus) {
            badgeStatus.className = 'badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2.5 py-0.5';
            badgeStatus.innerHTML = '<i class="bi bi-check-circle-fill me-1"></i> Presisi 1:1 Siap Disimpan';
        }

        const uploadInfo = document.getElementById('fotoUploadInfoTeknisi');
        if (uploadInfo) uploadInfo.classList.remove('d-none');

        const btnRecrop = document.getElementById('btnRecropTeknisi');
        if (btnRecrop) btnRecrop.classList.remove('d-none');

        const btnCancel = document.getElementById('btnCancelPhotoChangeTeknisi');
        if (btnCancel) btnCancel.classList.remove('d-none');

        const delInfo = document.getElementById('fotoDeleteInfoTeknisi');
        if (delInfo) delInfo.classList.add('d-none');

        const delChk = document.getElementById('hapusFotoCheckboxTeknisi');
        if (delChk) delChk.checked = false;

        // Close Cropper Modal and return to Edit Profile
        cancelCroppingTeknisi();
    }

    // Cancel / Revert Photo Changes back to original
    function cancelAvatarTeknisi() {
        const input = document.getElementById('fotoInputTeknisi');
        if (input) input.value = '';

        const croppedInput = document.getElementById('fotoCroppedInputTeknisi');
        if (croppedInput) croppedInput.value = '';

        currentRawImageSrcTeknisi = null;

        const avatarPreview = document.getElementById('avatarPreviewTeknisi');
        if (avatarPreview) avatarPreview.src = originalAvatarTeknisi;

        const uploadInfo = document.getElementById('fotoUploadInfoTeknisi');
        if (uploadInfo) uploadInfo.classList.add('d-none');

        const btnRecrop = document.getElementById('btnRecropTeknisi');
        if (btnRecrop) btnRecrop.classList.add('d-none');

        const btnCancel = document.getElementById('btnCancelPhotoChangeTeknisi');
        if (btnCancel) btnCancel.classList.add('d-none');

        const badgeStatus = document.getElementById('fotoBadgeStatusTeknisi');
        if (badgeStatus) {
            badgeStatus.className = 'badge bg-secondary-subtle text-secondary border rounded-pill px-2.5 py-0.5';
            badgeStatus.innerHTML = '@if(!empty($user->foto)) Foto Tersimpan @else Avatar Inisial @endif';
        }
    }

    // Trigger Photo Deletion
    function triggerDeletePhotoTeknisi() {
        const delChk = document.getElementById('hapusFotoCheckboxTeknisi');
        if (delChk) delChk.checked = true;

        const delInfo = document.getElementById('fotoDeleteInfoTeknisi');
        if (delInfo) delInfo.classList.remove('d-none');

        const uploadInfo = document.getElementById('fotoUploadInfoTeknisi');
        if (uploadInfo) uploadInfo.classList.add('d-none');

        const btnRecrop = document.getElementById('btnRecropTeknisi');
        if (btnRecrop) btnRecrop.classList.add('d-none');

        const croppedInput = document.getElementById('fotoCroppedInputTeknisi');
        if (croppedInput) croppedInput.value = '';

        const fileInput = document.getElementById('fotoInputTeknisi');
        if (fileInput) fileInput.value = '';

        const avatarPreview = document.getElementById('avatarPreviewTeknisi');
        if (avatarPreview) avatarPreview.src = defaultInitialAvatarTeknisi;

        const badgeStatus = document.getElementById('fotoBadgeStatusTeknisi');
        if (badgeStatus) {
            badgeStatus.className = 'badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill px-2.5 py-0.5';
            badgeStatus.innerHTML = '<i class="bi bi-trash-fill me-1"></i> Akan Dihapus';
        }
    }

    // Cancel Photo Deletion
    function cancelDeletePhotoTeknisi() {
        const delChk = document.getElementById('hapusFotoCheckboxTeknisi');
        if (delChk) delChk.checked = false;

        const delInfo = document.getElementById('fotoDeleteInfoTeknisi');
        if (delInfo) delInfo.classList.add('d-none');

        const avatarPreview = document.getElementById('avatarPreviewTeknisi');
        if (avatarPreview) avatarPreview.src = originalAvatarTeknisi;

        const badgeStatus = document.getElementById('fotoBadgeStatusTeknisi');
        if (badgeStatus) {
            badgeStatus.className = 'badge bg-secondary-subtle text-secondary border rounded-pill px-2.5 py-0.5';
            badgeStatus.innerHTML = '@if(!empty($user->foto)) Foto Tersimpan @else Avatar Inisial @endif';
        }
    }

    // Toggle Password Visibility
    function togglePassEye(inputId, btn) {
        const el = document.getElementById(inputId);
        const icon = btn.querySelector('i');
        if (!el || !icon) return;
        if (el.type === 'password') {
            el.type = 'text';
            icon.classList.remove('bi-eye');
            icon.classList.add('bi-eye-slash');
        } else {
            el.type = 'password';
            icon.classList.remove('bi-eye-slash');
            icon.classList.add('bi-eye');
        }
    }

    // Copy Text to Clipboard
    function copyText(text, btn) {
        navigator.clipboard.writeText(text).then(function() {
            const origHtml = btn.innerHTML;
            btn.innerHTML = '<i class="bi bi-check text-success"></i>';
            setTimeout(() => {
                btn.innerHTML = origHtml;
            }, 1800);
        });
    }
</script>
@endpush
@endsection
