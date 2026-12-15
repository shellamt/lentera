<aside class="sidebar" id="sidebar">

    <div class="sb-brand d-flex align-items-center justify-content-between">
        <a href="{{ route('kepala.dashboard') }}" class="d-flex align-items-center gap-2 text-decoration-none min-w-0">
            <div class="brand-logo-wrap flex-shrink-0">
                <img src="{{ asset('images/Logo Dishub Kota Cirebon.png') }}" alt="Logo Dishub" class="brand-logo-img">
            </div>
            <div class="sb-brand-text">
                <div class="brand-title">LENTERA</div>
                <div class="brand-sub">UPT.PJU DISHUB CIREBON</div>
            </div>
        </a>
        <button type="button" class="btn-close-sidebar d-lg-none" id="btnCloseSidebar" aria-label="Tutup Menu Sidebar">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>

    <nav class="sb-nav">
        <div class="sb-section">MENU UTAMA</div>

        <a class="sb-link {{ request()->routeIs('kepala.dashboard') ? 'active' : '' }}" href="{{ route('kepala.dashboard') }}">
            <i class="bi bi-grid-fill"></i>
            <span>Dashboard</span>
        </a>

        <div class="sb-section"> MANAJEMEN PEMETAAN </div>

        <div class="sb-dropdown">
            <button class="sb-dropdown-toggle {{ request()->routeIs('kepala.pemetaan.*') ? 'active' : '' }}" type="button" data-bs-toggle="collapse" data-bs-target="#menuPemetaan" aria-expanded="true">
                <span class="d-flex align-items-center gap-2">
                    <i class="bi bi-geo-alt-fill"></i>
                    <span>Pemetaan & Titik PJU</span>
                </span>
                <i class="bi bi-chevron-down sb-chevron"></i>
            </button>
            <div id="menuPemetaan" class="collapse show">
                <div class="sb-submenu">
                    <a class="sb-sub-link {{ request()->routeIs('kepala.pemetaan.*') ? 'active' : '' }}" href="{{ route('kepala.pemetaan.index') }}">
                        <span>Pemetaan</span>
                    </a>
                </div>
            </div>
        </div>

        <div class="sb-section"> MANAJEMEN OPERASIONAL</div>
        @php
            $notifPengaduanBaru = \App\Models\Pengaduan::where('status', 'baru')
                ->whereDate('created_at', \Carbon\Carbon::today())
                ->count();
        @endphp

        <div class="sb-dropdown">
            <button class="sb-dropdown-toggle d-flex align-items-center justify-content-between {{ request()->routeIs('kepala.pengaduan.*', 'kepala.surat-tugas.*') ? 'active' : '' }}" type="button" data-bs-toggle="collapse" data-bs-target="#menuOperasional" aria-expanded="true">
                <span class="d-flex align-items-center gap-2">
                    <i class="bi bi-kanban-fill"></i>
                    <span>Layanan & Tugas</span>
                </span>
                <span class="d-flex align-items-center gap-1">
                    @if($notifPengaduanBaru > 0)
                        <span class="lamp-notification-pill" title="{{ $notifPengaduanBaru }} Pengaduan Baru Masuk Hari Ini">
                            <i class="bi bi-lightbulb-fill lamp-bulb"></i>
                            <span class="lamp-count">{{ $notifPengaduanBaru }}</span>
                        </span>
                    @endif
                    <i class="bi bi-chevron-down sb-chevron"></i>
                </span>
            </button>
            <div id="menuOperasional" class="collapse show">
                <div class="sb-submenu">
                    <a class="sb-sub-link d-flex align-items-center justify-content-between {{ request()->routeIs('kepala.pengaduan.*') ? 'active' : '' }}" href="{{ route('kepala.pengaduan.index') }}">
                        <span>Data Pengaduan</span>
                        @if($notifPengaduanBaru > 0)
                            <span class="lamp-badge-live" title="{{ $notifPengaduanBaru }} Pengaduan Baru Hari Ini">
                                <span class="lamp-dot"></span>
                                <span>{{ $notifPengaduanBaru }}</span>
                            </span>
                        @endif
                    </a>
                    <a class="sb-sub-link {{ request()->routeIs('kepala.surat-tugas.*') ? 'active' : '' }}" href="{{ route('kepala.surat-tugas.index') }}">
                        <span>Surat Tugas</span>
                    </a>
                </div>
            </div>
        </div>

        <div class="sb-section"> MANAJEMEN LOGISTIK </div>

        <div class="sb-dropdown">
            <button class="sb-dropdown-toggle {{ request()->routeIs('kepala.nota-dinas.*') ? 'active' : '' }}" type="button" data-bs-toggle="collapse" data-bs-target="#menuLogistik" aria-expanded="true">
                <span class="d-flex align-items-center gap-2">
                    <i class="bi bi-box-seam"></i>
                    <span>Persetujuan Barang</span>
                </span>
                <i class="bi bi-chevron-down sb-chevron"></i>
            </button>
            <div id="menuLogistik" class="collapse show">
                <div class="sb-submenu">
                    <a class="sb-sub-link {{ request()->routeIs('kepala.nota-dinas.*') ? 'active' : '' }}" href="{{ route('kepala.nota-dinas.index') }}">
                        <span>Nota Dinas</span>
                    </a>
                </div>
            </div>
        </div>

        <div class="sb-section">LAPORAN</div>

        <div class="sb-dropdown">
            <button class="sb-dropdown-toggle d-flex align-items-center justify-content-between {{ request()->routeIs('kepala.laporan.*') ? 'active' : '' }}" type="button" data-bs-toggle="collapse" data-bs-target="#menuLaporan" aria-expanded="true">
                <span class="d-flex align-items-center gap-2">
                    <i class="bi bi-file-earmark-bar-graph-fill"></i>
                    <span>Cetak Laporan</span>
                </span>
                <i class="bi bi-chevron-down sb-chevron"></i>
            </button>
            <div id="menuLaporan" class="collapse show">
                <div class="sb-submenu">
                    <a class="sb-sub-link {{ request()->routeIs('kepala.laporan.pengaduan') ? 'active' : '' }}" href="{{ route('kepala.laporan.pengaduan') }}">
                        <span>Laporan Pengaduan</span>
                    </a>
                    <a class="sb-sub-link {{ request()->routeIs('kepala.laporan.barang') ? 'active' : '' }}" href="{{ route('kepala.laporan.barang') }}">
                        <span>Laporan Barang</span>
                    </a>
                    <a class="sb-sub-link {{ request()->routeIs('kepala.laporan.harian', 'kepala.laporan.mingguan', 'kepala.laporan.bulanan', 'kepala.laporan.pekerjaan') ? 'active' : '' }}" href="{{ route('kepala.laporan.harian') }}">
                        <span>Laporan Pekerjaan</span>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <div class="p-3 mt-auto">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-outline-danger w-100 rounded-pill d-flex align-items-center justify-content-center gap-2 py-2 fw-semibold">
                <i class="bi bi-box-arrow-right fs-6"></i>
                <span>Keluar</span>
            </button>
        </form>
    </div>
</aside>
