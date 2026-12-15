<aside class="sidebar" id="sidebar">

    
    <div class="sb-brand d-flex align-items-center justify-content-between">
        <a href="{{ route('teknisi.dashboard') }}" class="d-flex align-items-center gap-2 text-decoration-none min-w-0">
            <div class="brand-logo-wrap flex-shrink-0">
                <img src="{{ asset('images/Logo Dishub Kota Cirebon.png') }}" alt="Logo Dishub" class="brand-logo-img">
            </div>
            <div class="sb-brand-text">
                <div class="brand-title">LENTERA</div>
                <div class="brand-sub">UPT.PJU DISHUB CIREBON</div>
            </div>
        </a>
        <button type="button" class="btn-close-sidebar d-lg-none" id="btnCloseSidebarPetugas" aria-label="Tutup Menu Sidebar">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>

    
    <nav class="sb-nav">
        <div class="sb-section">MENU UTAMA</div>

        <a class="sb-link {{ request()->routeIs('teknisi.dashboard') ? 'active' : '' }}" href="{{ route('teknisi.dashboard') }}">
            <i class="bi bi-grid-fill"></i>
            <span>Dashboard</span>
        </a>

        <div class="sb-section">TUGAS & PENGERJAAN</div>
        @php
            $tekUser = Auth::user();
            $tekModel = $tekUser ? \App\Models\Teknisi::where('user_id', $tekUser->id)->first() : null;
            // Notifikasi tugas baru untuk teknisi pada hari ini yang belum selesai dilaporkan
            $notifTugasBaru = $tekModel ? \App\Models\SuratTugas::whereHas('teknisis', fn($q) => $q->where('teknisis.id', $tekModel->id))
                ->whereDate('tanggal', \Carbon\Carbon::today())
                ->whereDoesntHave('laporanPengerjaans')
                ->whereHas('pengaduans', fn($q) => $q->where('pengaduans.status', '!=', 'selesai'))
                ->count() : 0;
        @endphp

        <div class="sb-dropdown">
            <button class="sb-dropdown-toggle d-flex align-items-center justify-content-between {{ request()->routeIs('teknisi.tugas.*','teknisi.laporan.*') ? 'active' : '' }}" type="button" data-bs-toggle="collapse" data-bs-target="#menuTeknisi" aria-expanded="true">
                <span class="d-flex align-items-center gap-2">
                    <i class="bi bi-clipboard-data-fill"></i>
                    <span>Tugas & Laporan</span>
                </span>
                <span class="d-flex align-items-center gap-1">
                    @if($notifTugasBaru > 0)
                        <span class="lamp-notification-pill" title="{{ $notifTugasBaru }} Penugasan Baru Hari Ini">
                            <i class="bi bi-lightbulb-fill lamp-bulb"></i>
                            <span class="lamp-count">{{ $notifTugasBaru }}</span>
                        </span>
                    @endif
                    <i class="bi bi-chevron-down sb-chevron"></i>
                </span>
            </button>
            <div id="menuTeknisi" class="collapse show">
                <div class="sb-submenu">
                    <a class="sb-sub-link d-flex align-items-center justify-content-between {{ request()->routeIs('teknisi.tugas.index') ? 'active' : '' }}" href="{{ route('teknisi.tugas.index') }}">
                        <span>Data Tugas</span>
                        @if($notifTugasBaru > 0)
                            <span class="lamp-badge-live" title="{{ $notifTugasBaru }} Tugas Menunggu Tindakan">
                                <span class="lamp-dot"></span>
                                <span>{{ $notifTugasBaru }}</span>
                            </span>
                        @endif
                    </a>
                    <a class="sb-sub-link {{ request()->routeIs('teknisi.laporan.index','teknisi.laporan.show') ? 'active' : '' }}" href="{{ route('teknisi.laporan.index') }}">
                        <span>Data Laporan</span>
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
