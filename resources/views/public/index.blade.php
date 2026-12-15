@extends('layouts.public')

@section('title', 'Layanan Pengaduan PJU Kota Cirebon')

@section('content')

<section class="hero-canvas" id="beranda">
    <img src="{{ asset('images/hero-bg.jpeg') }}" alt="Penerangan Jalan Umum Kota Cirebon" class="hero-bg-backdrop">
    <div class="hero-scrim-overlay"></div>
    <div class="hero-megamendung-overlay" style="position: absolute; right: -40px; bottom: -40px; width: 420px; height: 420px; background: url('{{ asset('images/mega-mendung.png') }}') no-repeat center/contain; opacity: 0.12; z-index: 1; pointer-events: none;"></div>

    <div class="container text-center hero-content-z">
        <h1 class="hero-headline">
            Mewujudkan Ruang Publik Terang <br>
            dalam Satu <span class="font-serif-italic fw-normal">Layanan Terpadu</span>
        </h1>
        <p class="hero-subtext">
            Sistem pemeliharaan dan pelaporan gangguan Penerangan Jalan Umum (PJU) Kota Cirebon. Hadir memberikan respons sigap dan penanganan terarah untuk kenyamanan seluruh warga.
        </p>
        <div class="d-flex flex-wrap align-items-center justify-content-center gap-3 mb-3">
            <a href="#laporan-warga" class="btn-pill-light">
                Buat Laporan Warga
            </a>
            <a href="#cek-status" class="btn-pill-translucent">
                Lacak Status Laporan
            </a>
        </div>
        <div class="region-strip">
            <span class="opacity-50">Wilayah Layanan:</span>
            <span class="region-item">Kecamatan Kesambi</span>
            <span class="opacity-25">·</span>
            <span class="region-item">Kecamatan Kejaksan</span>
            <span class="opacity-25">·</span>
            <span class="region-item">Kecamatan Pekalipan</span>
            <span class="opacity-25">·</span>
            <span class="region-item">Kecamatan Harjamukti</span>
            <span class="opacity-25">·</span>
            <span class="region-item">Kecamatan Lemahwungkuk</span>
        </div>

        <div class="row g-4 mt-3 justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="hero-photo-card">
                    <img src="{{ asset('images/cirebon-alun-alun.jpg') }}" alt="Pusat Kota & Alun-Alun Kejaksan Kota Cirebon">
                </div>
            </div>
            <div class="col-md-6 col-lg-5">
                <div class="hero-photo-card">
                    <img src="{{ asset('images/perbaikan.jpeg') }}" alt="Teknisi Pemeliharaan PJU Dishub Kota Cirebon">
                </div>
            </div>
        </div>

    </div>
</section>

<section class="section-white" id="layanan">
    <div class="container">
        <div class="row align-items-end g-4 mb-2">
            <div class="col-lg-6">
                <h2 class="section-heading mb-0">
                    Hadir untuk <span class="font-serif-italic fw-normal text-primary">Menjaga</span> <br>
                    Terangnya Kota Cirebon
                </h2>
            </div>
            <div class="col-lg-6">
                <p class="section-lead mb-0">
                    Dinas Perhubungan Kota Cirebon melalui UPT PJU senantiasa melakukan pemeliharaan berkala dan respons cepat terhadap laporan padam untuk memastikan jalan aman dan nyaman dilalui warga.
                </p>
            </div>
        </div>

        <div class="featured-banner-wrap">
            <img src="{{ asset('images/cirebon-balkot.jpg') }}" alt="Kawasan Balai Kota Cirebon dan Koridor Jalan Utama">
            <div class="featured-overlay-scrim"></div>
            <div class="featured-floating-cards">
                <div class="frosted-feature-card">
                    <div class="frosted-card-icon">
                        <i class="bi bi-clock-history"></i>
                    </div>
                    <div class="frosted-card-title">
                        Respon <span class="font-serif-italic">Cepat</span>
                    </div>
                    <p class="frosted-card-desc">
                        Laporan warga segera diverifikasi oleh tim administrasi untuk penjadwalan teknisi regu piket.
                    </p>
                </div>

                <div class="frosted-feature-card">
                    <div class="frosted-card-icon">
                        <i class="bi bi-people"></i>
                    </div>
                    <div class="frosted-card-title">
                        Teknisi <span class="font-serif-italic">Terlatih</span>
                    </div>
                    <p class="frosted-card-desc">
                        Penanganan langsung oleh Teknisi UPT PJU Bersertifikasi
                    </p>    
                </div>

                <div class="frosted-feature-card">
                    <div class="frosted-card-icon">
                        <i class="bi bi-shield-check"></i>
                    </div>
                    <div class="frosted-card-title">
                        Bebas <span class="font-serif-italic">Biaya</span>
                    </div>
                    <p class="frosted-card-desc">
                        Seluruh kegiatan perbaikan dan penggantian suku cadang lampu jalan publik tidak dipungut biaya retribusi.
                    </p>
                </div>
            </div>
        </div>

        
        <div class="row g-4 pt-2">
            <div class="col-6 col-lg-3">
                <div class="stat-minimal-item">
                    <div class="stat-minimal-number">{{ number_format($totalTitikPju, 0, ',', '.') }}</div>
                    <div class="stat-minimal-label">Titik PJU Se-Kota Cirebon</div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="stat-minimal-item">
                    <div class="stat-minimal-number">5 / 22</div>
                    <div class="stat-minimal-label">Kecamatan & Kelurahan</div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="stat-minimal-item">
                    <div class="stat-minimal-number">+{{ number_format($totalPengaduan) }}</div>
                    <div class="stat-minimal-label">Total Laporan Ditangani</div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="stat-minimal-item">
                    <div class="stat-minimal-number">100%</div>
                    <div class="stat-minimal-label">Pelayanan Bebas Pungutan</div>
                </div>
            </div>
        </div>

    </div>
</section>

<section class="section-subtle" id="sebaran-pju">
    <div class="container">
        
        <div class="row align-items-end g-4 mb-4">
            <div class="col-lg-7">
                <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill bg-primary bg-opacity-10 text-primary small fw-semibold mb-2">
                    <i class="bi bi-geo-alt-fill"></i>
                    <span>Cakupan Wilayah Operasional UPT PJU Kota Cirebon</span>
                </div>
                <h2 class="section-heading mb-0">
                    Sebaran Titik PJU di <br>
                    <span class="font-serif-italic fw-normal text-primary">5 Kecamatan & 22 Kelurahan</span>
                </h2>
            </div>
            <div class="col-lg-5">
                <p class="section-lead mb-0 text-muted small" style="line-height: 1.7;">
                    Meskipun data angka eksak jumlah lampu per kelurahan bersifat data teknis operasional dinas, seluruh <strong>{{ number_format($totalTitikPju, 0, ',', '.') }} titik</strong> PJU tersebut tersebar menyelimuti jalan protokol, jalan lingkungan, dan permukiman di seluruh penjuru Kota Cirebon.
                </p>
            </div>
        </div>

        <div class="row g-4">
            @foreach($sebaranPju as $kecName => $info)
                <div class="col-lg-4 col-md-6">
                    <div class="clean-form-card h-100 p-4 border border-light shadow-sm bg-white d-flex flex-column justify-content-between">
                        <div>
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <h5 class="fw-bold text-dark mb-0">Kecamatan {{ $kecName }}</h5>
                                <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 rounded-pill px-3 py-1 fw-semibold small">
                                    {{ count($info['kelurahan']) }} Kelurahan
                                </span>
                            </div>

                            <div class="mb-3">
                                <div class="text-muted extra-small fw-semibold text-uppercase mb-2" style="letter-spacing: 0.05em; font-size: 0.72rem;">Cakupan Wilayah Kelurahan:</div>
                                <div class="d-flex flex-wrap gap-1">
                                    @foreach($info['kelurahan'] as $kel)
                                        <span class="tag-pill py-1 px-2" style="font-size: 0.78rem;">{{ $kel }}</span>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <div class="pt-3 border-top border-light mt-2">
                            <div class="text-muted extra-small fw-semibold text-uppercase mb-1" style="letter-spacing: 0.05em; font-size: 0.72rem;">Kondisi Sebaran Titik PJU:</div>
                            <p class="text-muted small mb-0" style="line-height: 1.55; font-size: 0.82rem;">
                                {{ $info['karakteristik'] }}
                            </p>
                        </div>
                    </div>
                </div>
            @endforeach

            
            <div class="col-lg-4 col-md-6">
                <div class="clean-form-card h-100 p-4 border-0 shadow-sm d-flex flex-column justify-content-between text-white" style="background: #1d58d8;">
                    <div>
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <h5 class="fw-bold text-white mb-0">Total PJU Kota Cirebon</h5>
                            <span class="badge bg-white bg-opacity-20 text-white rounded-pill px-3 py-1 fw-semibold small">
                                Terintegrasi
                            </span>
                        </div>
                        <div class="display-5 fw-bold mb-2">{{ number_format($totalTitikPju, 0, ',', '.') }}</div>
                        <p class="text-white text-opacity-85 small mb-3" style="line-height: 1.6;">
                            Titik lampu penerangan jalan umum menyelimuti 5 kecamatan dan 22 kelurahan demi kenyamanan aktivitas malam warga Kota Cirebon.
                        </p>
                    </div>

                    <div class="pt-3 border-top border-white border-opacity-20">
                        <a href="#laporan-warga" class="btn btn-light text-primary rounded-pill px-4 py-2 w-100 fw-semibold text-decoration-none text-center">
                            Laporkan Gangguan di Wilayah Anda
                        </a>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>

<section class="section-subtle" id="prosedur">
    <div class="container">
        <div class="row g-5 align-items-center">
            
            
            <div class="col-lg-6">
                <h2 class="section-heading mb-4">
                    Pelayanan Sigap <br>
                    <span class="font-serif-italic fw-normal text-primary">Tepat Sasaran</span>
                </h2>

                <div class="clean-form-card p-0 overflow-hidden border-0 shadow-sm mb-0">
                    <img src="{{ asset('images/perbaikan.jpeg') }}" alt="Pekerjaan Lapangan Teknisi Dishub Cirebon" class="w-100" style="height: 250px; object-fit: cover;">
                    <div class="p-4 bg-white">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span class="fw-bold small text-dark">Pemeliharaan Terpadu</span>
                            <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 rounded-pill px-3 py-1 fw-semibold" style="font-size: 0.75rem;">DISHUB KOTA CIREBON</span>
                        </div>
                        <p class="text-muted small mb-0" style="line-height: 1.6;">
                            Perbaikan jaringan kabel, armature lampu hemat energi, penggantian sensor fotosel, dan penataan tiang penerangan di seluruh titik kota.
                    </div>
                </div>
            </div>

            
            <div class="col-lg-6">
                <p class="text-muted small mb-4" style="line-height: 1.7;">
                    UPT PJU Dinas Perhubungan menangani berbagai jenis gangguan penerangan jalan secara terstandar demi keselamatan mobilitas warga pada malam hari.
                </p>

                
                <div class="d-flex flex-wrap gap-2 mb-5">
                    <span class="tag-pill">Lampu Padam Total</span>
                    <span class="tag-pill">Lampu Berkedip</span>
                    <span class="tag-pill">Tiang Miring</span>
                    <span class="tag-pill">Kabel Terputus</span>
                    <span class="tag-pill">Komponen MCB</span>
                    <span class="tag-pill">Lampu Menyala Siang Hari</span>
                </div>

                
                <div class="d-flex flex-column gap-4 pt-2 border-top border-secondary border-opacity-10">
                    <div class="d-flex align-items-baseline gap-3">
                        <span class="fs-2 fw-bold text-dark lh-1">+5</span>
                        <div>
                            <strong class="d-block text-dark small">Wilayah Kecamatan Terjangkau</strong>
                            <span class="text-muted extra-small">Kesambi, Kejaksan, Pekalipan, Harjamukti, Lemahwungkuk</span>
                        </div>
                    </div>

                    <div class="d-flex align-items-baseline gap-3">
                        <span class="fs-2 fw-bold text-dark lh-1">+{{ number_format($pengaduanDiproses) }}</span>
                        <div>
                            <strong class="d-block text-dark small">Laporan Dalam Penanganan</strong>
                            <span class="text-muted extra-small">Dalam proses verifikasi dan penugasan teknisi lapangan</span>
                        </div>
                    </div>

                    <div class="d-flex align-items-baseline gap-3">
                        <span class="fs-2 fw-bold text-dark lh-1">+{{ number_format($totalTeknisi) }}</span>
                        <div>
                            <strong class="d-block text-dark small">Personil Siaga Pemeliharaan</strong>
                            <span class="text-muted extra-small">Petugas teknis bersertifikasi siap bertugas di lapangan</span>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </div>
</section>

<section class="section-white" id="laporan-warga">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10 col-xl-9">
                
                
                <div class="text-center mb-4">
                    <h2 class="section-heading mb-2">
                        Formulir Pengaduan <span class="font-serif-italic fw-normal text-primary">Warga</span>
                    </h2>
                    <p class="section-lead mx-auto" style="max-width: 580px;">
                        Silakan lengkapi informasi titik lokasi dan rincian gangguan penerangan jalan untuk ditindaklanjuti oleh petugas UPT PJU Kota Cirebon.
                    </p>
                </div>

                
                <div class="clean-form-card">
                    <form action="{{ route('public.pengaduan.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="row g-4">
                            
                            <div class="col-md-6">
                                <label for="publicNamaPelaporInput" class="clean-form-label">Nama Lengkap Pelapor <span class="text-primary">*</span></label>
                                <input type="text" name="nama_pelapor" id="publicNamaPelaporInput" value="{{ old('nama_pelapor') }}"
                                       class="form-control form-control-clean @error('nama_pelapor') is-invalid @enderror"
                                       placeholder="Nama sesuai identitas" required>
                                @error('nama_pelapor') <div class="invalid-feedback small">{{ $message }}</div> @enderror
                            </div>

                            
                            <div class="col-md-6">
                                <label for="publicTeleponInput" class="clean-form-label">Nomor Telepon / WhatsApp <span class="text-primary">*</span></label>
                                <input type="tel" name="nomor_telepon" id="publicTeleponInput" value="{{ old('nomor_telepon') }}"
                                       class="form-control form-control-clean @error('nomor_telepon') is-invalid @enderror"
                                       placeholder="Contoh: 08123456789" required>
                                @error('nomor_telepon') <div class="invalid-feedback small">{{ $message }}</div> @enderror
                            </div>

                            
                            <div class="col-md-8">
                                <label for="publicInputJudul" class="clean-form-label d-flex justify-content-between align-items-center">
                                    <span>Pokok Laporan Kerusakan <span class="text-primary">*</span></span>
                                </label>
                                <input type="text" name="judul" id="publicInputJudul" value="{{ old('judul') }}"
                                       class="form-control form-control-clean @error('judul') is-invalid @enderror"
                                       placeholder="Contoh: Kabel PJU putus menjuntai ke jalan" required>
                                @error('judul') <div class="invalid-feedback small">{{ $message }}</div> @enderror
                                <div class="d-flex flex-wrap gap-1 mt-2">
                                </div>
                            </div>

                            
                            <div class="col-md-4">
                                <label for="publicTanggalKejadianInput" class="clean-form-label">Tanggal Diketahui <span class="text-primary">*</span></label>
                                <input type="date" name="tanggal_kejadian" id="publicTanggalKejadianInput" value="{{ old('tanggal_kejadian', date('Y-m-d')) }}"
                                       class="form-control form-control-clean @error('tanggal_kejadian') is-invalid @enderror" required>
                                @error('tanggal_kejadian') <div class="invalid-feedback small">{{ $message }}</div> @enderror
                            </div>

                            
                            <div class="col-md-6">
                                <label for="kecamatanSelect" class="clean-form-label">Kecamatan <span class="text-primary">*</span></label>
                                <select name="kecamatan" id="kecamatanSelect"
                                        class="form-select form-select-clean @error('kecamatan') is-invalid @enderror" required>
                                    <option value="">Pilih Kecamatan</option>
                                    @foreach($kecamatans as $kec => $kels)
                                        <option value="{{ $kec }}" {{ old('kecamatan') == $kec ? 'selected' : '' }}>
                                            Kecamatan {{ $kec }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('kecamatan') <div class="invalid-feedback small">{{ $message }}</div> @enderror
                            </div>

                            
                            <div class="col-md-6">
                                <label for="kelurahanSelect" class="clean-form-label">Kelurahan <span class="text-primary">*</span></label>
                                <select name="kelurahan" id="kelurahanSelect"
                                        class="form-select form-select-clean @error('kelurahan') is-invalid @enderror" required>
                                    <option value="">Pilih Kelurahan</option>
                                </select>
                                @error('kelurahan') <div class="invalid-feedback small">{{ $message }}</div> @enderror
</div>

                            <div class="col-12">
                                <label for="publicLokasiInput" class="clean-form-label">Nama Jalan & Patokan Lokasi <span class="text-primary">*</span></label>
                                <input type="text" name="lokasi" id="publicLokasiInput" value="{{ old('lokasi') }}"
                                       class="form-control form-control-clean @error('lokasi') is-invalid @enderror"
                                       placeholder="Contoh: Jl. Cipto Mangunkusumo depan CSB Mall / seberang gapura RT 03" required>
                                <div class="form-text small text-muted">Tuliskan nama jalan dan patokan lokasi (nomor rumah/ruko/bangunan) tiang PJU yang padam atau bermasalah.</div>
                                @error('lokasi') <div class="invalid-feedback small">{{ $message }}</div> @enderror
                            </div>

                            
                            <div class="col-12">
                                <label for="publicUraianInput" class="clean-form-label">Rincian Kendala <span class="text-primary">*</span></label>
                                <textarea name="uraian_gangguan" id="publicUraianInput" rows="3"
                                          class="form-control form-control-clean @error('uraian_gangguan') is-invalid @enderror"
                                          placeholder="Jelaskan kondisi lampu jalan (padam total, menyala tidak stabil, tiang miring, dll)" required>{{ old('uraian_gangguan') }}</textarea>
                                @error('uraian_gangguan') <div class="invalid-feedback small">{{ $message }}</div> @enderror
                            </div>

                            
                            <div class="col-12">
                                <label for="fotoInput" class="clean-form-label">Lampiran Foto Lokasi (Opsional)</label>
                                <input type="file" name="foto_lampiran" id="fotoInput" accept="image/*"
                                       class="form-control form-control-clean @error('foto_lampiran') is-invalid @enderror">
                                @error('foto_lampiran') <div class="invalid-feedback small">{{ $message }}</div> @enderror
                                
                                <div id="fotoPreviewWrap" class="mt-3 d-none">
                                    <img id="fotoPreview" src="" alt="Pratinjau Foto" class="rounded-3 border" style="max-height: 120px; object-fit: cover;">
                                </div>
                            </div>
                        </div>

                        <div class="pt-4 mt-3 border-top border-light d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary rounded-pill px-4 py-2 fw-semibold" style="background-color: var(--primary-blue); border: none;">
                                Kirim Laporan Pengaduan
                            </button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
</section>

<section class="section-subtle" id="cek-status">
    <div class="container">
        
        <div class="text-center mb-4">
            <h2 class="section-heading mb-2">
                Pelacakan Status <span class="font-serif-italic fw-normal text-primary">Laporan</span>
            </h2>
            <p class="section-lead mx-auto" style="max-width: 520px;">
                Pantau proses penanganan pengaduan yang telah disampaikan secara transparan.
            </p>
        </div>

        
        <div class="row justify-content-center mb-4">
            <div class="col-lg-8">
                <form action="#cek-status" method="GET">
                    <div class="row g-2 p-2 bg-white rounded-4 shadow-sm border border-light align-items-center">
                        <div class="col-12 col-md-6">
                            <input type="text" name="q" value="{{ request('q') }}"
                                   class="form-control border-0 rounded-pill px-3 shadow-none text-dark small"
                                   placeholder="Nomor tiket (misal: H-01) atau nama pelapor" required>
                        </div>
                        <div class="col-8 col-md-4">
                            <input type="date" name="tanggal" value="{{ request('tanggal') }}"
                                   class="form-control border-0 border-md-start rounded-pill px-3 shadow-none text-dark small"
                                   title="Tanggal lapor (opsional untuk membedakan tiket antar hari)">
                        </div>
                        <div class="col-4 col-md-2 d-grid">
                            <button type="submit" class="btn btn-primary rounded-pill px-3 fw-medium border-0" style="background-color: var(--primary-blue);">
                                Cari
                            </button>
                        </div>
                    </div>
                    <div class="text-center text-muted mt-2" style="font-size: 0.76rem;">
                        Contoh: masukkan nomor tiket <strong>H-01</strong> / <strong>M-02</strong> / <strong>L-01</strong> dan pilih tanggal lapor agar hasil tepat sasaran.
                    </div>
                </form>
            </div>
        </div>

        
        @if(request()->has('q'))
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="bg-white rounded-4 border border-light shadow-sm p-4">
                        <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom flex-wrap gap-2">
                            <span class="small text-muted">
                                Hasil pencarian untuk: <strong>{{ request('q') }}</strong>
                                @if(request('tanggal'))
                                    &bull; Tanggal: <strong>{{ \Carbon\Carbon::parse(request('tanggal'))->translatedFormat('l, d M Y') }}</strong>
                                @endif
                            </span>
                            <a href="{{ route('public.home') }}#cek-status" class="small text-decoration-none text-muted">Hapus Pencarian</a>
                        </div>

                        @if(isset($searchResult) && count($searchResult) > 0)
                            <div class="d-flex flex-column gap-3">
                                @foreach($searchResult as $item)
                                    @php
                                        $laporanSelesai = $item->laporanPengerjaans->last();
                                        $isSelesai = $item->status === 'selesai' || $laporanSelesai;
                                        $tiketBadge = $item->tiket_badge_meta;
                                    @endphp
                                    <div class="p-3 p-sm-4 rounded-3 bg-light border border-light">
                                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                                            <div>
                                                <div class="fw-bold lh-1" style="font-size: 1.15rem; letter-spacing: 0.03em; color: {{ $tiketBadge['text'] }};">
                                                    {{ $item->nomor_tiket ?? ('#' . $item->id) }}
                                                </div>
                                                <div class="text-muted mt-1" style="font-size: 0.72rem; line-height: 1.15;">
                                                    {{ $item->tiket_tanggal_label }}
                                                </div>
                                            </div>
                                            <span class="badge rounded-pill px-3 py-1 fw-medium 
                                                @if($item->status == 'selesai') bg-success-subtle text-success border border-success-subtle
                                                @elseif($item->status == 'ditugaskan' || $item->status == 'dikerjakan') bg-primary-subtle text-primary border border-primary-subtle
                                                @elseif($item->status == 'diverifikasi') bg-info-subtle text-info border border-info-subtle
                                                @else bg-secondary-subtle text-secondary border border-secondary-subtle @endif">
                                                Status: {{ ucfirst($item->status) }}
                                            </span>
                                        </div>
                                        <div class="fw-semibold text-dark mb-1 fs-6">{{ $item->judul }}</div>
                                        <div class="small text-muted mb-2">
                                            <i class="bi bi-geo-alt-fill text-danger me-1"></i>Lokasi: {{ $item->lokasi }}, Kec. {{ $item->kecamatan }}, Kel. {{ $item->kelurahan }}
                                        </div>
                                        <div class="extra-small text-muted mb-3">
                                            <i class="bi bi-person me-1"></i>Pelapor: <strong>{{ $item->nama_pelapor }}</strong> &bull; Diterima: {{ $item->created_at ? $item->created_at->translatedFormat('d F Y, H:i') : '-' }} WIB
                                        </div>

                                        
                                        @if($isSelesai)
                                            <div class="p-3 rounded-3 bg-white border border-success-subtle shadow-sm mt-3">
                                                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-2 pb-2 border-bottom">
                                                    <div class="d-flex align-items-center gap-2">
                                                        <i class="bi bi-patch-check-fill text-success fs-5"></i>
                                                        <strong class="text-success small">Perbaikan Telah Selesai Ditangani</strong>
                                                    </div>
                                                    @if($laporanSelesai && $laporanSelesai->tanggal_kerja)
                                                        <span class="badge bg-success-subtle text-success border border-success-subtle small">
                                                            <i class="bi bi-calendar-check me-1"></i>{{ \Carbon\Carbon::parse($laporanSelesai->tanggal_kerja)->translatedFormat('d F Y') }}
                                                        </span>
                                                    @endif
                                                </div>

                                                @if($laporanSelesai)
                                                    <div class="small text-dark mb-2">
                                                        <span class="text-muted d-block" style="font-size: 0.78rem;">Uraian Tindakan Perbaikan:</span>
                                                        <div class="fw-semibold mt-1 p-2 bg-light rounded border text-secondary" style="font-size: 0.85rem; line-height: 1.5;">
                                                            {{ $laporanSelesai->uraian_perbaikan ?? 'Pekerjaan perbaikan jaringan/lampu PJU telah tuntas diselesaikan oleh tim teknisi.' }}
                                                        </div>
                                                    </div>
                                                    @php
                                                        $suratTugas = $laporanSelesai->suratTugas ?: $item->suratTugas->first();
                                                        $timNama = $suratTugas && $suratTugas->tim 
                                                            ? 'Tim ' . ucfirst($suratTugas->tim) 
                                                            : ($laporanSelesai->teknisi?->default_tim ? 'Tim ' . ucfirst($laporanSelesai->teknisi->default_tim) : 'Tim Teknisi PJU');
                                                        $anggotaTim = $suratTugas && $suratTugas->teknisis->isNotEmpty() 
                                                            ? $suratTugas->teknisis->pluck('nama')->filter()->join(', ') 
                                                            : ($laporanSelesai->teknisi?->nama ?? null);
                                                        $isMerah = $suratTugas && $suratTugas->tim === 'merah';
                                                    @endphp

                                                    <div class="p-3 rounded-3 bg-light border mb-3">
                                                        <div class="row g-3 align-items-center">
                                                            <div class="col-12 col-md-6">
                                                                <span class="text-muted d-block small mb-1">
                                                                    <i class="bi bi-people-fill text-primary me-1"></i>Tim Penanganan:
                                                                </span>
                                                                <div class="d-flex align-items-center gap-1 flex-wrap">
                                                                    <span class="badge {{ $isMerah ? 'bg-danger text-white' : 'bg-primary text-white' }} px-2 py-1" style="font-size: 0.8rem;">
                                                                        {{ $timNama }}
                                                                    </span>
                                                                    @if($anggotaTim)
                                                                        <span class="text-dark small fw-medium">({{ $anggotaTim }})</span>
                                                                    @endif
                                                                </div>
                                                            </div>

                                                            @php
                                                                $namaPenandatangan = !empty($laporanSelesai->nama_warga_penandatangan) 
                                                                    ? $laporanSelesai->nama_warga_penandatangan 
                                                                    : $item->nama_pelapor;
                                                                $labelPenandatangan = !empty($laporanSelesai->nama_warga_penandatangan)
                                                                    ? '(Warga Penandatangan)'
                                                                    : '(Warga / Pelapor)';
                                                            @endphp

                                                            <div class="col-12 col-md-6">
                                                                <span class="text-muted d-block small mb-1">
                                                                    <i class="bi bi-pen-fill text-success me-1"></i>Tanda Tangan Pengesahan Selesai:
                                                                </span>
                                                                <div class="d-flex align-items-center gap-2 flex-wrap">
                                                                    <span class="text-dark small fw-semibold">
                                                                        {{ $namaPenandatangan }} 
                                                                        <span class="text-muted fw-normal" style="font-size: 0.78rem;">{{ $labelPenandatangan }}</span>
                                                                    </span>
                                                                    @if($laporanSelesai->ttd_warga)
                                                                        <button type="button" class="btn btn-sm btn-outline-success rounded-pill px-2 py-0 d-inline-flex align-items-center gap-1 shadow-sm" style="font-size: 0.75rem;" data-bs-toggle="modal" data-bs-target="#modalTtd{{ $item->id }}" title="Lihat Tanda Tangan Digital Penuh">
                                                                            <i class="bi bi-check-circle-fill text-success"></i> Lihat TTD
                                                                        </button>
                                                                    @endif
                                                                </div>
                                                                @if($laporanSelesai->ttd_warga)
                                                                    <div class="mt-2">
                                                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#modalTtd{{ $item->id }}" role="button" title="Klik untuk melihat ukuran penuh">
                                                                            <img src="{{ $laporanSelesai->ttd_warga }}" alt="Tanda Tangan Digital Warga" class="border rounded bg-white p-1 shadow-sm" style="max-height: 52px; max-width: 140px; object-fit: contain; cursor: pointer;">
                                                                        </a>
                                                                    </div>

                                                                    {{-- Modal Dialog Lihat TTD Digital --}}
                                                                    <div class="modal fade" id="modalTtd{{ $item->id }}" tabindex="-1" aria-labelledby="modalTtdLabel{{ $item->id }}" aria-hidden="true">
                                                                        <div class="modal-dialog modal-dialog-centered">
                                                                            <div class="modal-content rounded-4 border-0 shadow">
                                                                                <div class="modal-header border-bottom pb-2">
                                                                                    <div>
                                                                                        <h6 class="modal-title fw-bold text-dark mb-0" id="modalTtdLabel{{ $item->id }}">
                                                                                            <i class="bi bi-pen-fill text-success me-2"></i>Tanda Tangan Pengesahan Selesai
                                                                                        </h6>
                                                                                        <small class="text-muted" style="font-size: 0.78rem;">Tiket {{ $item->nomor_tiket ?? ('#' . $item->id) }} ({{ $item->tiket_tanggal_label }}) &bull; {{ $item->lokasi }}</small>
                                                                                    </div>
                                                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                                                </div>
                                                                                <div class="modal-body text-center p-3 p-md-4">
                                                                                    <div class="mb-3 text-start bg-light p-3 rounded-3 border">
                                                                                        <div class="small text-muted mb-1">Nama Penandatangan (Warga):</div>
                                                                                        <div class="fw-bold text-dark fs-6">
                                                                                            <i class="bi bi-person-check-fill text-success me-1"></i>
                                                                                            {{ $namaPenandatangan }}
                                                                                        </div>
                                                                                        @if($laporanSelesai->tanggal_kerja)
                                                                                            <div class="extra-small text-muted mt-1">
                                                                                                <i class="bi bi-calendar-check me-1"></i>Tanggal Pekerjaan: {{ \Carbon\Carbon::parse($laporanSelesai->tanggal_kerja)->translatedFormat('d F Y') }}
                                                                                            </div>
                                                                                        @endif
                                                                                    </div>

                                                                                    <div class="p-3 bg-white border rounded-3 shadow-sm d-inline-block w-100 text-center mb-2">
                                                                                        <img src="{{ $laporanSelesai->ttd_warga }}" alt="Tanda Tangan Digital Warga" class="img-fluid" style="max-height: 220px; object-fit: contain;">
                                                                                    </div>
                                                                                    <div class="text-muted extra-small">
                                                                                        <i class="bi bi-shield-check text-success me-1"></i>Tanda tangan digital sah yang dibubuhkan oleh warga di lapangan melalui perangkat teknisi.
                                                                                    </div>
                                                                                </div>
                                                                                <div class="modal-footer border-top py-2">
                                                                                    <button type="button" class="btn btn-secondary btn-sm rounded-pill px-3" data-bs-dismiss="modal">Tutup</button>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endif

                                                
                                                <div class="row g-3 mt-1">
                                                    @if($item->foto_lampiran)
                                                        @php
                                                            $fotoAwalUrl = str_starts_with($item->foto_lampiran, 'data:image') || str_starts_with($item->foto_lampiran, 'http')
                                                                ? $item->foto_lampiran 
                                                                : asset('storage/' . $item->foto_lampiran);
                                                        @endphp
                                                        <div class="col-12 col-sm-6">
                                                            <div class="small fw-semibold text-muted mb-1" style="font-size: 0.78rem;">
                                                                <i class="bi bi-image me-1"></i> Foto Laporan Awal Warga:
                                                            </div>
                                                            <a href="{{ $fotoAwalUrl }}" target="_blank" title="Klik untuk melihat foto ukuran penuh">
                                                                <img src="{{ $fotoAwalUrl }}" alt="Foto Laporan Warga" class="img-fluid rounded border shadow-sm w-100" style="max-height: 200px; object-fit: cover;">
                                                            </a>
                                                        </div>
                                                    @endif

                                                    @if($laporanSelesai && $laporanSelesai->foto_bukti)
                                                        @php
                                                            $fotoTeknisiUrl = str_starts_with($laporanSelesai->foto_bukti, 'data:image') || str_starts_with($laporanSelesai->foto_bukti, 'http')
                                                                ? $laporanSelesai->foto_bukti 
                                                                : asset('storage/' . $laporanSelesai->foto_bukti);
                                                        @endphp
                                                        <div class="col-12 {{ $item->foto_lampiran ? 'col-sm-6' : 'col-12' }}">
                                                            <div class="small fw-semibold text-success mb-1" style="font-size: 0.78rem;">
                                                                <i class="bi bi-camera-fill me-1"></i> Foto Bukti Hasil Perbaikan (Teknisi):
                                                            </div>
                                                            <a href="{{ $fotoTeknisiUrl }}" target="_blank" title="Klik untuk melihat foto ukuran penuh">
                                                                <img src="{{ $fotoTeknisiUrl }}" alt="Foto Bukti Teknisi" class="img-fluid rounded border border-success-subtle shadow-sm w-100" style="max-height: 200px; object-fit: cover;">
                                                            </a>
                                                            <small class="text-muted d-block mt-1" style="font-size: 0.72rem;">
                                                                <i class="bi bi-box-arrow-up-right me-1"></i>Klik foto untuk melihat ukuran penuh
                                                            </small>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        @elseif($item->status == 'dikerjakan' || $item->status == 'ditugaskan')
                                            <div class="p-3 rounded-3 bg-white border border-primary-subtle mt-3">
                                                <div class="d-flex align-items-center gap-2 text-primary small fw-semibold">
                                                    <i class="bi bi-tools fs-5"></i>
                                                    <span>Laporan sedang dalam proses penanganan oleh teknisi lapangan.</span>
                                                </div>
                                                @php
                                                    $suratTugasAktif = $item->suratTugas->first();
                                                @endphp
                                                @if($suratTugasAktif && $suratTugasAktif->tim)
                                                    <div class="mt-2 pt-2 border-top small text-secondary">
                                                        <i class="bi bi-people-fill text-primary me-1"></i>Tim Penugasan:
                                                        <span class="badge {{ $suratTugasAktif->tim === 'merah' ? 'bg-danger text-white' : 'bg-primary text-white' }} px-2 py-1 ms-1">
                                                            Tim {{ ucfirst($suratTugasAktif->tim) }}
                                                        </span>
                                                        @if($suratTugasAktif->teknisis->isNotEmpty())
                                                            <span class="text-dark fw-medium ms-1">({{ $suratTugasAktif->teknisis->pluck('nama')->filter()->join(', ') }})</span>
                                                        @endif
                                                    </div>
                                                @endif
                                                @if($item->foto_lampiran)
                                                    @php
                                                        $fotoAwalUrl = str_starts_with($item->foto_lampiran, 'data:image') || str_starts_with($item->foto_lampiran, 'http')
                                                            ? $item->foto_lampiran 
                                                            : asset('storage/' . $item->foto_lampiran);
                                                    @endphp
                                                    <div class="mt-2 pt-2 border-top">
                                                        <div class="small text-muted mb-1" style="font-size: 0.78rem;">Foto Laporan Awal:</div>
                                                        <a href="{{ $fotoAwalUrl }}" target="_blank">
                                                            <img src="{{ $fotoAwalUrl }}" alt="Foto Laporan" class="img-fluid rounded border" style="max-height: 160px; object-fit: cover;">
                                                        </a>
                                                    </div>
                                                @endif
                                            </div>
                                        @elseif($item->foto_lampiran)
                                            @php
                                                $fotoAwalUrl = str_starts_with($item->foto_lampiran, 'data:image') || str_starts_with($item->foto_lampiran, 'http')
                                                    ? $item->foto_lampiran 
                                                    : asset('storage/' . $item->foto_lampiran);
                                            @endphp
                                            <div class="mt-2">
                                                <a href="{{ $fotoAwalUrl }}" target="_blank" class="small text-decoration-none text-muted">
                                                    <i class="bi bi-image me-1"></i>Lihat foto lampiran awal
                                                </a>
                                            </div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-4 text-muted small">
                                Laporan dengan kata kunci tersebut tidak ditemukan. Pastikan data yang dimasukkan telah sesuai.
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @endif

    </div>
</section>

<section class="section-white" id="tentang">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6">
                <h2 class="section-heading mb-3">
                    Dedikasi untuk <br>
                    <span class="font-serif-italic fw-normal text-primary">Kota Cirebon</span>
                </h2>
                <p class="text-muted small mb-4" style="line-height: 1.8;">
                    Unit Pelaksana Teknis Penerangan Jalan Umum (UPT PJU) merupakan unit kerja operasional di bawah Dinas Perhubungan Kota Cirebon. Tugas utama kami meliputi perencanaan pemeliharaan, penanganan kendala kelistrikan jalan, serta peremajaan lampu penerangan umum demi menunjang keselamatan berlalu lintas dan aktivitas ekonomi warga pada malam hari.
                </p>
                <div class="d-flex flex-column gap-3">
                    <div class="d-flex align-items-center gap-3">
                        <i class="bi bi-geo-alt text-primary fs-5"></i>
                        <span class="small text-dark">Melayani penerangan jalan di 5 kecamatan dan 22 kelurahan se-Kota Cirebon.</span>
                    </div>
                    <div class="d-flex align-items-center gap-3">
                        <i class="bi bi-clock text-primary fs-5"></i>
                        <span class="small text-dark">Regu teknisi piket siaga menangani laporan darurat keselamatan.</span>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="clean-form-card bg-light border-0 p-4 p-md-5">
                    <h5 class="fw-bold text-dark mb-3">Kontak Pelayanan UPT PJU</h5>
                    <p class="text-muted small mb-4">
                        Warga dapat menghubungi saluran resmi berikut untuk informasi dan koordinasi penerangan jalan:
                    </p>
                    <div class="d-flex flex-column gap-3 mb-4 text-dark small">
                        <div>Kantor: <strong>(0231) 489717</strong></div>
                        <div>WhatsApp Siaga: <strong>0878-8312-2358</strong></div>
                        <div>Alamat: <strong>Jl. Dukuh Semar No.9, Drajat, Kec. Kesambi, Kota Cirebon</strong></div>
                    </div>
                    <a href="https://wa.me/6287883122358?text=Halo%20UPT%20PJU%20Kota%20Cirebon" target="_blank" class="btn btn-outline-primary rounded-pill px-4 py-2 small fw-medium">
                        Hubungi Melalui WhatsApp
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

@if(session('tiket_baru'))
@php $tiket = session('tiket_baru'); @endphp
<div class="modal fade" id="modalTiketWarga" tabindex="-1" aria-labelledby="modalTiketWargaLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header border-0 text-white py-3 px-4" style="background-color: var(--primary-blue);">
                <div>
                    <h6 class="modal-title fw-bold mb-0 text-white" id="modalTiketWargaLabel">
                        <i class="bi bi-ticket-perforated-fill me-2"></i>Tiket Pengaduan PJU Anda
                    </h6>
                    <small class="opacity-75">Simpan nomor tiket ini untuk melacak progres perbaikan</small>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body p-4 text-center bg-light">
                <div class="bg-white rounded-4 border p-4 shadow-sm mx-auto" style="max-width: 340px; border-style: dashed !important; border-width: 2px !important; border-color: {{ $tiket['badge']['border'] ?? '#cbd5e1' }} !important;">
                    <div class="text-uppercase text-muted fw-semibold mb-2" style="font-size: 0.7rem; letter-spacing: 0.08em;">
                        Nomor Antrean Laporan
                    </div>
                    <div class="fw-extrabold lh-1 my-2" id="kodeTiketBaruText"
                         style="font-size: 2.75rem; font-weight: 800; letter-spacing: 0.05em; color: {{ $tiket['badge']['text'] ?? '#1d58d8' }};">
                        {{ $tiket['nomor_tiket'] }}
                    </div>
                    <div class="text-muted fw-medium mb-2" style="font-size: 0.78rem;">
                        {{ $tiket['tanggal_label'] }} &bull; {{ $tiket['jam_lapor'] }}
                    </div>
                    <div class="small fw-semibold mb-1" style="color: {{ $tiket['badge']['text'] ?? '#1d58d8' }};">
                        {{ $tiket['severity_label'] }}
                    </div>
                    <hr class="my-3" style="border-style: dashed;">
                    <div class="text-start small text-secondary">
                        <div class="fw-semibold text-dark text-truncate" title="{{ $tiket['judul'] }}">{{ $tiket['judul'] }}</div>
                        <div class="text-muted mt-1" style="font-size: 0.76rem;"><i class="bi bi-geo-alt-fill text-danger me-1"></i>{{ $tiket['lokasi'] }}</div>
                    </div>
                </div>
                <div class="d-flex flex-wrap justify-content-center gap-2 mt-4">
                    <button type="button" class="btn btn-outline-primary rounded-pill px-3 btn-sm fw-semibold" id="btnCopyTiketBaru" data-tiket="{{ $tiket['nomor_tiket'] }}">
                        <i class="bi bi-clipboard me-1"></i> Salin Nomor Tiket
                    </button>
                    <a href="{{ route('public.home', ['q' => $tiket['nomor_tiket'], 'tanggal' => $tiket['tanggal_tiket']]) }}#cek-status"
                       class="btn btn-primary rounded-pill px-3 btn-sm fw-semibold border-0" style="background-color: var(--primary-blue);">
                        <i class="bi bi-search me-1"></i> Lacak Tiket Ini
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

@endsection

@push('scripts')
<script>
    const kelurahanData = @json($kecamatans);

    document.addEventListener('DOMContentLoaded', function () {
        const kecamatanSelect = document.getElementById('kecamatanSelect');
        const kelurahanSelect = document.getElementById('kelurahanSelect');
        const btnGpsDeteksi   = document.getElementById('btnGpsDeteksi');
        const gpsAlertBox     = document.getElementById('gpsAlertBox');
        const lokasiInput     = document.getElementById('publicLokasiInput');
        const fotoInput       = document.getElementById('fotoInput');
        const fotoPreviewWrap = document.getElementById('fotoPreviewWrap');
        const fotoPreview     = document.getElementById('fotoPreview');

        function populateKelurahan(kecamatan, selectedKelurahan = '') {
            kelurahanSelect.innerHTML = '<option value="">Pilih Kelurahan</option>';

            if (kecamatan && kelurahanData[kecamatan]) {
                kelurahanData[kecamatan].forEach(function (kel) {
                    const option = document.createElement('option');
                    option.value = kel;
                    option.textContent = 'Kelurahan ' + kel;
                    if (selectedKelurahan && selectedKelurahan === kel) {
                        option.selected = true;
                    }
                    kelurahanSelect.appendChild(option);
                });
            }
        }

        if (kecamatanSelect) {
            kecamatanSelect.addEventListener('change', function () {
                populateKelurahan(this.value);
            });
        }

        // Fitur GPS Deteksi Titik Terdekat
        if (btnGpsDeteksi) {
            btnGpsDeteksi.addEventListener('click', function () {
                if (!navigator.geolocation) {
                    showGpsAlert('danger', 'Fitur lokasi / GPS tidak didukung oleh browser Anda.');
                    return;
                }

                const originalBtnHtml = btnGpsDeteksi.innerHTML;
                btnGpsDeteksi.disabled = true;
                btnGpsDeteksi.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status"></span> Mendeteksi Lokasi...';

                navigator.geolocation.getCurrentPosition(
                    function (position) {
                        const lat = position.coords.latitude;
                        const lng = position.coords.longitude;

                        const url = new URL("{{ route('public.titik-pju.nearest') }}", window.location.origin);
                        url.searchParams.set('lat', lat);
                        url.searchParams.set('lng', lng);

                        fetch(url)
                            .then(res => res.json())
                            .then(data => {
                                btnGpsDeteksi.disabled = false;
                                btnGpsDeteksi.innerHTML = originalBtnHtml;

                                if (!data.success) {
                                    showGpsAlert('warning', data.message || 'Tiang PJU terdekat tidak ditemukan.');
                                    return;
                                }

                                // Auto select Kecamatan & Kelurahan
                                if (data.kecamatan && kecamatanSelect) {
                                    kecamatanSelect.value = data.kecamatan;
                                    populateKelurahan(data.kecamatan, data.kelurahan);
                                }

                                // Auto fill Alamat / Patokan jika masih kosong
                                if (lokasiInput && (!lokasiInput.value || lokasiInput.value.trim() === '')) {
                                    lokasiInput.value = data.nama_jalan;
                                }

                                showGpsAlert('success', `
                                    <i class="bi bi-check-circle-fill me-1 text-success"></i>
                                    Berhasil mendeteksi lokasi di ruas: <strong>${data.nama_jalan || data.label}</strong>
                                    (Kec. ${data.kecamatan}, Kel. ${data.kelurahan} &bull; Jarak ±${data.jarak_meter} meter).
                                `);
                            })
                            .catch(err => {
                                btnGpsDeteksi.disabled = false;
                                btnGpsDeteksi.innerHTML = originalBtnHtml;
                                showGpsAlert('danger', 'Gagal menghubungi server untuk pencarian tiang terdekat.');
                            });
                    },
                    function (error) {
                        btnGpsDeteksi.disabled = false;
                        btnGpsDeteksi.innerHTML = originalBtnHtml;
                        let msg = 'Gagal mengakses GPS. Pastikan izin lokasi telah aktif.';
                        if (error.code === error.PERMISSION_DENIED) {
                            msg = 'Izin akses lokasi ditolak. Silakan pilih Kecamatan & Kelurahan secara manual.';
                        }
                        showGpsAlert('warning', msg);
                    },
                    { enableHighAccuracy: true, timeout: 10000, maximumAge: 0 }
                );
            });
        }

        function showGpsAlert(type, message) {
            if (!gpsAlertBox) return;
            gpsAlertBox.className = `alert alert-${type} alert-dismissible fade show p-2 px-3 small border-0 shadow-sm mt-2`;
            gpsAlertBox.innerHTML = `
                ${message}
                <button type="button" class="btn-close p-2" data-bs-dismiss="alert" aria-label="Close"></button>
            `;
            gpsAlertBox.classList.remove('d-none');
        }

        // Restore nilai lama jika ada validasi error
        const oldKecamatan = "{{ old('kecamatan') }}";
        const oldKelurahan = "{{ old('kelurahan') }}";

        if (oldKecamatan) {
            populateKelurahan(oldKecamatan, oldKelurahan);
        }

        if (fotoInput) {
            fotoInput.addEventListener('change', function () {
                const file = this.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function (e) {
                        fotoPreview.src = e.target.result;
                        fotoPreviewWrap.classList.remove('d-none');
                    };
                    reader.readAsDataURL(file);
                } else {
                    fotoPreviewWrap.classList.add('d-none');
                }
            });
        }

        const modalTiketEl = document.getElementById('modalTiketWarga');
        if (modalTiketEl && typeof bootstrap !== 'undefined') {
            const tiketModal = new bootstrap.Modal(modalTiketEl);
            tiketModal.show();
        }

        const btnCopyTiket = document.getElementById('btnCopyTiketBaru');
        if (btnCopyTiket) {
            btnCopyTiket.addEventListener('click', function () {
                const code = this.getAttribute('data-tiket') || '';
                if (navigator.clipboard && code) {
                    navigator.clipboard.writeText(code).then(() => {
                        const ori = this.innerHTML;
                        this.innerHTML = '<i class="bi bi-check2 me-1"></i> Tersalin!';
                        setTimeout(() => { this.innerHTML = ori; }, 2000);
                    });
                }
            });
        }
    });

    function setPublicDamageTitle(title) {
        const input = document.getElementById('publicInputJudul');
        if (input) {
            input.value = title;
            input.focus();
        }
    }
</script>
@endpush