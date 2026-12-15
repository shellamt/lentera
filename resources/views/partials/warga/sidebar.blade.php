
<div class="offcanvas offcanvas-start pju-offcanvas" tabindex="-1"
     id="wargaSidebar" aria-labelledby="wargaSidebarLabel">

    
    <div class="offcanvas-header">
        <div class="d-flex align-items-center gap-2">
            <img src="{{ asset('images/Logo Dishub Kota Cirebon.png') }}"
                 alt="Logo Dishub" height="36">
            <div>
                <h6 class="offcanvas-title fw-bold mb-0" id="wargaSidebarLabel">
                    UPT PJU CIREBON
                </h6>
                <small class="text-warning" style="font-size:0.72rem;">
                    Dinas Perhubungan Kota Cirebon
                </small>
            </div>
        </div>
        <button type="button" class="btn-close btn-close-white"
                data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
    </div>

    
    <div class="offcanvas-body d-flex flex-column">

        
        <ul class="nav nav-pills flex-column gap-1 flex-grow-1">
            <li class="nav-item">
                <a class="nav-link pju-sidebar-link {{ request()->routeIs('public.home') ? 'active' : '' }}"
                   href="{{ route('public.home') }}" data-bs-dismiss="offcanvas">
                    <i class="bi bi-house-door me-2"></i> Beranda
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link pju-sidebar-link" href="#layanan" data-bs-dismiss="offcanvas">
                    <i class="bi bi-lightning-charge me-2"></i> Layanan 
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link pju-sidebar-link" href="#kontak" data-bs-dismiss="offcanvas">
                    <i class="bi bi-telephone me-2"></i> Kontak
                </a>
            </li>
        </ul>

        <div class="border-top pt-3 mt-3">
            <div class="text-center text-muted small mt-3" style="font-size:0.7rem;">
                &copy; {{ date('Y') }} UPT PJU Dishub Kota Cirebon
            </div>
        </div>

    </div>
</div>
