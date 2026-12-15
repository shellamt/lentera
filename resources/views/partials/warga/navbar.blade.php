<header class="site-header">
    <div class="container py-3">
        <div class="d-flex align-items-center justify-content-between">
            
            
            <a href="{{ route('public.home') }}" class="d-flex align-items-center gap-2 text-decoration-none">
                <img src="{{ asset('images/Logo Kota Cirebon.png') }}" alt="Logo Kota Cirebon" height="34" class="public-logo-img">
                <img src="{{ asset('images/Logo Dishub Kota Cirebon.png') }}" alt="Logo Dishub" height="34" class="public-logo-img">
                <div class="d-flex flex-column ms-1">
                    <span class="text-white fw-bold lh-1 public-brand-title" style="font-size: 0.95rem; letter-spacing: -0.01em;">LENTERA</span>
                    <span class="text-white-50 public-brand-sub" style="font-size: 0.72rem; letter-spacing: 0.02em;">UPT PJU KOTA CIREBON</span>
                </div>
            </a>

            
            <nav class="d-none d-lg-flex align-items-center gap-1">
                <a href="{{ route('public.home') }}" class="site-nav-link {{ request()->routeIs('public.home') && !request()->has('q') ? 'active' : '' }}">
                    Beranda
                </a>
                <a href="#layanan" class="site-nav-link">
                    Layanan
                </a>
                <a href="#laporan-warga" class="site-nav-link">
                    Pengaduan
                </a>
                <a href="#cek-status" class="site-nav-link">
                    Cek Status
                </a>
                <a href="#tentang" class="site-nav-link">
                    Kontak
                </a>
            </nav>
            <div class="d-flex align-items-center gap-2">

                
                <button class="btn btn-link text-white d-lg-none p-1 text-decoration-none" 
                        type="button" 
                        data-bs-toggle="offcanvas" 
                        data-bs-target="#mobileSidebar" 
                        aria-controls="mobileSidebar" 
                        aria-label="Buka Menu Navigasi">
                    <i class="bi bi-list fs-1 lh-1"></i>
                </button>
            </div>
        </div>
    </div>
</header>

<div class="offcanvas offcanvas-end mobile-offcanvas-sidebar" tabindex="-1" id="mobileSidebar" aria-labelledby="mobileSidebarLabel">
    <div class="offcanvas-header border-bottom py-3 px-4">
        <div class="d-flex align-items-center gap-2" id="mobileSidebarLabel">
            <img src="{{ asset('images/Logo Kota Cirebon.png') }}" alt="Logo Kota Cirebon" height="28">
            <img src="{{ asset('images/Logo Dishub Kota Cirebon.png') }}" alt="Logo Dishub" height="28">
            <div class="d-flex flex-column ms-1">
                <span class="fw-bold text-dark lh-1" style="font-size: 0.95rem;">LENTERA</span>
                <span class="text-muted" style="font-size: 0.7rem;">UPT PJU KOTA CIREBON</span>
            </div>
        </div>
        <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
    </div>

    <div class="offcanvas-body d-flex flex-column justify-content-between p-4">
        
        <nav class="d-flex flex-column gap-1">
            <span class="text-uppercase text-muted extra-small fw-bold mb-2 ps-2" style="font-size: 0.72rem; letter-spacing: 0.05em;">Menu Navigasi</span>
            <a href="{{ route('public.home') }}" class="mobile-sidebar-link {{ request()->routeIs('public.home') && !request()->has('q') ? 'active' : '' }}" data-bs-dismiss="offcanvas">
                <i class="bi bi-house me-2 text-primary"></i> Beranda
            </a>
            <a href="#layanan" class="mobile-sidebar-link" data-bs-dismiss="offcanvas">
                <i class="bi bi-shield-check me-2 text-primary"></i> Layanan
            </a>
            <a href="#laporan-warga" class="mobile-sidebar-link" data-bs-dismiss="offcanvas">
                <i class="bi bi-pencil-square me-2 text-primary"></i> Pengaduan
            </a>
            <a href="#cek-status" class="mobile-sidebar-link" data-bs-dismiss="offcanvas">
                <i class="bi bi-search me-2 text-primary"></i> Cek Status Laporan
            </a>
            <a href="#tentang" class="mobile-sidebar-link" data-bs-dismiss="offcanvas">
                <i class="bi bi-info-circle me-2 text-primary"></i> Kontak
            </a>
        </nav>

        
        <div class="pt-4 border-top d-flex flex-column gap-2 mt-4">
            <a href="https://wa.me/6287883122358?text=Halo%20UPT%20PJU%20Kota%20Cirebon,%20saya%20ingin%20melaporkan%20kendala%20lampu%20penerangan%20jalan" 
               target="_blank" 
               class="btn btn-outline-success rounded-pill d-flex align-items-center justify-content-center gap-2 py-2 small fw-semibold">
                <i class="bi bi-whatsapp"></i> WhatsApp Siaga PJU
            </a>
        </div>
    </div>
</div>
