<div class="modal fade" id="modalPassword" tabindex="-1" aria-labelledby="modalPasswordLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow rounded-4 overflow-hidden">
            <div class="modal-header border-bottom py-3 px-4 bg-white">
                <div class="d-flex align-items-center gap-2">
                    <div class="p-2 bg-primary-subtle text-primary rounded-3">
                        <i class="bi bi-shield-lock fs-5"></i>
                    </div>
                    <div>
                        <h6 class="modal-title fw-bold text-dark mb-0" id="modalPasswordLabel">Keamanan Akun & Kata Sandi</h6>
                        <span class="text-muted small">Perbarui kata sandi secara berkala untuk menjaga keamanan akses akun teknisi LENTERA</span>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form action="{{ route('teknisi.profil.password') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="row g-4">
                        <div class="col-12 col-md-7">
                            <div class="d-flex flex-column gap-3">
                                <div>
                                    <label for="passCurrentTeknisi" class="form-label small fw-bold text-dark mb-1">
                                        Kata Sandi Saat Ini <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <input type="password" 
                                               name="current_password" 
                                               id="passCurrentTeknisi" 
                                               class="form-control @error('current_password') is-invalid @enderror" 
                                               placeholder="Masukkan kata sandi saat ini" 
                                               required>
                                        <button class="btn btn-outline-secondary" type="button" onclick="togglePassEye('passCurrentTeknisi', this)">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                    </div>
                                    @error('current_password')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div>
                                    <label for="passNewTeknisi" class="form-label small fw-bold text-dark mb-1">
                                        Kata Sandi Baru <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <input type="password" 
                                               name="new_password" 
                                               id="passNewTeknisi" 
                                               class="form-control @error('new_password') is-invalid @enderror" 
                                               placeholder="Minimal 6 karakter" 
                                               required>
                                        <button class="btn btn-outline-secondary" type="button" onclick="togglePassEye('passNewTeknisi', this)">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                    </div>
                                    @error('new_password')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text small text-muted">Minimal 6 karakter kombinasi huruf dan angka.</div>
                                </div>

                                <div>
                                    <label for="passConfirmTeknisi" class="form-label small fw-bold text-dark mb-1">
                                        Konfirmasi Kata Sandi Baru <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <input type="password" 
                                               name="new_password_confirmation" 
                                               id="passConfirmTeknisi" 
                                               class="form-control" 
                                               placeholder="Ketik ulang kata sandi baru" 
                                               required>
                                        <button class="btn btn-outline-secondary" type="button" onclick="togglePassEye('passConfirmTeknisi', this)">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-12 col-md-5">
                            <div class="p-3 bg-light rounded-4 border h-100 d-flex flex-column justify-content-between">
                                <div>
                                    <h6 class="fw-bold text-dark small text-uppercase mb-2">Panduan Keamanan</h6>
                                    <ul class="text-muted small ps-3 mb-0" style="font-size: 0.78rem;">
                                        <li class="mb-1.5">Gunakan kombinasi minimal 6 karakter.</li>
                                        <li class="mb-1.5">Hindari menggunakan tanggal lahir atau nomor HP.</li>
                                        <li class="mb-1.5">Jaga kerahasiaan kata sandi Anda dan jangan berikan ke pihak lain.</li>
                                    </ul>
                                </div>
                                <div class="alert alert-info py-2 px-3 small rounded-3 mb-0 mt-3" style="font-size: 0.73rem;">
                                    <i class="bi bi-info-circle me-1"></i> Setelah password diubah, gunakan password baru saat login berikutnya.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-top py-3 px-4 bg-light">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">
                        Batal
                    </button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-semibold shadow-sm">
                        <i class="bi bi-shield-check me-1"></i> Perbarui Kata Sandi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
