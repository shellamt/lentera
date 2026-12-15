<div class="modal fade" id="modalPassword" tabindex="-1" aria-labelledby="modalPasswordLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow rounded-4 overflow-hidden">
            <div class="modal-header border-bottom py-3 px-4 bg-white">
                <div class="d-flex align-items-center gap-2">
                    <div>
                        <h6 class="modal-title fw-bold text-dark mb-0" id="modalPasswordLabel">Keamanan Akun & Kata Sandi</h6>
                        <span class="text-muted small">Perbarui kata sandi secara berkala untuk menjaga keamanan akses sistem LENTERA</span>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form action="{{ Auth::user()->isKepalaUpt() ? route('kepala.profil.password') : route('upt.profil.password') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="row g-4">
                        <div class="col-12 col-md-7">
                            <div class="d-flex flex-column gap-3">
                                <div>
                                    <label for="passCurrent" class="form-label small fw-bold text-dark mb-1">
                                        Kata Sandi Saat Ini <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <input type="password" 
                                               name="current_password" 
                                               id="passCurrent" 
                                               class="form-control @error('current_password') is-invalid @enderror" 
                                               placeholder="Masukkan kata sandi saat ini" 
                                               required>
                                        <button class="btn btn-outline-secondary" type="button" onclick="togglePassEye('passCurrent', this)">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                    </div>
                                    @error('current_password')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div>
                                    <label for="passNew" class="form-label small fw-bold text-dark mb-1">
                                        Kata Sandi Baru <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <input type="password" 
                                               name="new_password" 
                                               id="passNew" 
                                               class="form-control @error('new_password') is-invalid @enderror" 
                                               placeholder="Minimal 6 karakter" 
                                               required>
                                        <button class="btn btn-outline-secondary" type="button" onclick="togglePassEye('passNew', this)">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                    </div>
                                    @error('new_password')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text small text-muted">Minimal 6 karakter kombinasi huruf dan angka.</div>
                                </div>

                                <div>
                                    <label for="passConfirm" class="form-label small fw-bold text-dark mb-1">
                                        Konfirmasi Kata Sandi Baru <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <input type="password" 
                                               name="new_password_confirmation" 
                                               id="passConfirm" 
                                               class="form-control" 
                                               placeholder="Ketik ulang kata sandi baru" 
                                               required>
                                        <button class="btn btn-outline-secondary" type="button" onclick="togglePassEye('passConfirm', this)">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                    </div>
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