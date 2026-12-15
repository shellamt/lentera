<div class="modal fade" id="modalEditProfil" tabindex="-1" aria-labelledby="modalEditProfilLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow rounded-4 overflow-hidden">
            <div class="modal-header border-bottom py-3 px-4 bg-white">
                <div class="d-flex align-items-center gap-2">
                    <div class="p-2 bg-primary-subtle text-primary rounded-3">
                        <i class="bi bi-pencil-square fs-5"></i>
                    </div>
                    <div>
                        <h6 class="modal-title fw-bold text-dark mb-0" id="modalEditProfilLabel">Perbarui Data Pegawai</h6>
                        <span class="text-muted small">Lengkapi data kepegawaian untuk keperluan administrasi dan pencetakan naskah dinas</span>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form action="{{ Auth::user()->isKepalaUpt() ? route('kepala.profil.editprofile') : route('upt.profil.editprofile') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body p-4">
                    {{-- Seksi Foto Profil Presisi & Rapih --}}
                    <div class="p-3 p-md-4 rounded-4 mb-4 bg-light border position-relative" id="avatarDropZoneUpt">
                        <div class="row align-items-center g-3">
                            <div class="col-auto">
                                <div class="position-relative cursor-pointer group" onclick="document.getElementById('fotoInputUpt').click()" title="Klik untuk pilih foto baru">
                                    <img id="avatarPreviewUpt" 
                                         src="{{ $user->foto_url }}" 
                                         alt="{{ $user->name }}" 
                                         class="rounded-circle border border-3 border-white shadow-sm object-fit-cover bg-white transition" 
                                         style="width: 88px; height: 88px; aspect-ratio: 1/1;">
                                    <div class="position-absolute bottom-0 end-0 bg-primary text-white rounded-circle p-1 shadow-sm d-flex align-items-center justify-content-center" style="width: 26px; height: 26px; border: 2px solid #ffffff;">
                                        <i class="bi bi-camera-fill" style="font-size: 0.72rem;"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="col">
                                <div class="d-flex align-items-center gap-2 mb-1">
                                    <h6 class="fw-bold text-dark mb-0">Foto Profil Pegawai</h6>
                                    <span id="fotoBadgeStatusUpt" class="badge bg-secondary-subtle text-secondary border rounded-pill px-2.5 py-0.5" style="font-size: 0.7rem;">
                                        @if(!empty($user->foto)) Foto Tersimpan @else Avatar Inisial @endif
                                    </span>
                                </div>
                                
                                <div class="d-flex flex-wrap align-items-center gap-2">
                                    <label for="fotoInputUpt" class="btn btn-sm btn-primary rounded-pill px-3 shadow-sm mb-0" style="cursor: pointer;">
                                        <i class="bi bi-upload me-1.5"></i> Pilih Foto
                                    </label>

                                   

                                    @if(!empty($user->foto))
                                        <button type="button" id="btnDeletePhotoUpt" class="btn btn-sm btn-outline-danger rounded-pill px-3" onclick="triggerDeletePhotoUpt()">
                                            <i class="bi bi-trash me-1"></i> Hapus Foto
                                        </button>
                                    @endif

                                    <button type="button" id="btnCancelPhotoChangeUpt" class="btn btn-sm btn-light border rounded-pill px-3 text-secondary d-none" onclick="cancelAvatarUpt()">
                                        <i class="bi bi-arrow-counterclockwise me-1"></i> Batalkan
                                    </button>
                                </div>

                                <input type="hidden" name="foto_cropped" id="fotoCroppedInputUpt" value="">
                                <input type="file" name="foto" id="fotoInputUpt" class="d-none" accept="image/jpeg,image/png,image/jpg,image/webp" onchange="handleFileSelectUpt(this)">
                                <input type="checkbox" name="hapus_foto" value="1" id="hapusFotoCheckboxUpt" class="d-none">
                            </div>
                        </div>

                       

                        {{-- Alert status foto dihapus --}}
                        <div id="fotoDeleteInfoUpt" class="alert alert-warning border-0 shadow-sm py-2 px-3 small rounded-3 d-none mt-3 mb-0">
                            <div class="d-flex align-items-center justify-content-between">
                                <span class="fw-semibold text-warning-emphasis">
                                    <i class="bi bi-exclamation-triangle-fill text-warning me-1"></i> Foto profil akan dihapus dan kembali ke inisial nama saat disimpan.
                                </span>
                                <button type="button" class="btn btn-link btn-sm text-decoration-none p-0 text-dark fw-semibold" onclick="cancelDeletePhotoUpt()">
                                    <i class="bi bi-arrow-counterclockwise me-1"></i> Batalkan Hapus
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <label for="uptProfEditNamaLengkapGelar" class="form-label small fw-bold text-dark mb-1">
                                Nama Lengkap & Gelar <span class="text-danger">*</span>
                            </label>
                            <input id="uptProfEditNamaLengkapGelar" type="text" 
                                   name="name" 
                                   class="form-control @error('name') is-invalid @enderror" 
                                   value="{{ old('name', $user->name) }}" 
                                   placeholder="Contoh: SURYA AGUNG HERMAWAN, ST., MT" 
                                   required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text small text-muted">Dicantumkan pada nota dinas, surat tugas, dan pengesahan.</div>
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="uptProfEditNomorIndukPegawaiNip" class="form-label small fw-bold text-dark mb-1">
                                Nomor Induk Pegawai (NIP)
                            </label>
                            <input id="uptProfEditNomorIndukPegawaiNip" type="text" 
                                   name="nip" 
                                   class="form-control @error('nip') is-invalid @enderror" 
                                   value="{{ old('nip', $user->nip) }}" 
                                   placeholder="Contoh: 19810425 2009002 1 002">
                            @error('nip')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="uptProfEditPangkatGolonganRuangPns" class="form-label small fw-bold text-dark mb-1">
                                Pangkat & Golongan Ruang PNS
                            </label>
                            <select id="uptProfEditPangkatGolonganRuangPns" name="pangkat_golongan" class="form-select @error('pangkat_golongan') is-invalid @enderror">
                                <option value="">— Pilih Pangkat / Golongan —</option>
                                @foreach($daftarGolongan as $kategori => $items)
                                    <optgroup label="{{ $kategori }}">
                                        @foreach($items as $val => $label)
                                            <option value="{{ $val }}" {{ old('pangkat_golongan', $user->pangkat_golongan) == $val ? 'selected' : '' }}>
                                                {{ $label }}
                                            </option>
                                        @endforeach
                                    </optgroup>
                                @endforeach
                            </select>
                            @error('pangkat_golongan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="uptProfEditJabatanKedinasan" class="form-label small fw-bold text-dark mb-1">Jabatan Kedinasan</label>
                            <input id="uptProfEditJabatanKedinasan" type="text" 
                                   name="jabatan" 
                                   class="form-control @error('jabatan') is-invalid @enderror" 
                                   value="{{ old('jabatan', $user->jabatan) }}" 
                                   placeholder="Contoh: Kepala Sub Bagian Tata Usaha (KTU)">
                            @error('jabatan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="uptProfEditUsernameSistem" class="form-label small fw-bold text-dark mb-1">
                                Username Sistem <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-white text-muted"><i class="bi bi-at"></i></span>
                                <input id="uptProfEditUsernameSistem" type="text" 
                                       name="username" 
                                       class="form-control @error('username') is-invalid @enderror" 
                                       value="{{ old('username', $user->username) }}" 
                                       placeholder="Username akun" 
                                       required>
                                @error('username')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-text small text-muted">Username untuk login ke sistem LENTERA.</div>
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="uptProfEditEmailDinasPribadi" class="form-label small fw-bold text-dark mb-1">Email Dinas / Pribadi</label>
                            <input id="uptProfEditEmailDinasPribadi" type="email" 
                                   name="email" 
                                   class="form-control @error('email') is-invalid @enderror" 
                                   value="{{ old('email', $user->email) }}" 
                                   placeholder="nama@cirebonkota.go.id">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label for="uptProfEditNomorWhatsappHp" class="form-label small fw-bold text-dark mb-1">Nomor WhatsApp / HP</label>
                            <input id="uptProfEditNomorWhatsappHp" type="tel" 
                                   name="no_hp" 
                                   class="form-control @error('no_hp') is-invalid @enderror" 
                                   value="{{ old('no_hp', $user->no_hp) }}" 
                                   placeholder="0812xxxxxxxx">
                            @error('no_hp')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-top py-3 px-4 bg-light">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">
                        Batal
                    </button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-semibold shadow-sm">
                        <i class="bi bi-check2-circle me-1"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>