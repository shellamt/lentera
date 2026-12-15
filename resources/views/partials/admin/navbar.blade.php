<header class="topbar">
    <div class="topbar-left d-flex align-items-center gap-3">
        <button class="btn-toggle-sidebar" id="btnToggleSidebar" type="button" aria-label="Buka Menu Sidebar">
            <i class="bi bi-list"></i>
        </button>
        @if(!request()->routeIs('upt.pemetaan.*', 'kepala.pemetaan.*'))
            @include('partials.admin.searchbar')
        @endif
    </div>

    <div class="topbar-right d-flex align-items-center gap-2">
        <div class="dropdown">
            <button class="topbar-user-pill dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                <div class="user-avatar-circle overflow-hidden p-0 border bg-white">
                    <img src="{{ Auth::user()->foto_url }}" alt="{{ Auth::user()->name }}" class="w-100 h-100 object-fit-cover rounded-circle bg-white" style="aspect-ratio: 1/1; background-color: #ffffff !important;">
                </div>
                <div class="user-info-text d-none d-md-block text-start">
                    <div class="user-name text-truncate">{{ Auth::user()->name }}</div>
                    <div class="user-role text-truncate">{{ Auth::user()->jabatan ?? (Auth::user()->isTeknisi() ? 'Teknisi Lapangan' : (Auth::user()->isKepalaUpt() ? 'Kepala UPT PJU' : 'Admin Dishub')) }}</div>
                </div>
                <i class="bi bi-chevron-down chevron-icon"></i>
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow border-0 profile-dropdown p-2 mt-2" style="min-width: 250px;">
                <li class="px-3 py-2 border-bottom mb-1">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <img src="{{ Auth::user()->foto_url }}" alt="{{ Auth::user()->name }}" class="rounded-circle object-fit-cover border bg-white" width="38" height="38" style="aspect-ratio: 1/1; background-color: #ffffff !important;">
                        <div class="overflow-hidden">
                            <div class="fw-bold text-dark small text-truncate">{{ Auth::user()->name }}</div>
                            <div class="text-muted text-truncate" style="font-size: 0.72rem;">{{ Auth::user()->email ?? Auth::user()->username }}</div>
                        </div>
                    </div>
                    <div class="d-flex flex-wrap gap-1 mt-1">
                        <span class=" text-primary " style="font-size: 0.68rem;">{{ Auth::user()->jabatan ?? (Auth::user()->isTeknisi() ? 'Teknisi Lapangan' : 'UPT PJU Kota Cirebon') }}</span>
                        @if(Auth::user()->pangkat_golongan)
                            <span class=" text-secondary " style="font-size: 0.68rem;">{{ Auth::user()->pangkat_golongan }}</span>
                        @endif
                    </div>
                </li>
                <li>
                    <a class="dropdown-item rounded-3 py-2 small" href="{{ Auth::user()->isTeknisi() ? route('teknisi.profil.index') : (Auth::user()->isKepalaUpt() ? route('kepala.profil.index') : route('upt.profil.index')) }}">
                        <i class="bi bi-person me-2 text-primary"></i> Profil Saya
                    </a>
                </li>
                <li><hr class="dropdown-divider my-1"></li>
                <li>
                    <form action="{{ route('logout') }}" method="POST" class="m-0">
                        @csrf
                        <button type="submit" class="dropdown-item rounded-3 py-2 small text-danger d-flex align-items-center">
                            <i class="bi bi-box-arrow-left me-2"></i> Keluar
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</header>
