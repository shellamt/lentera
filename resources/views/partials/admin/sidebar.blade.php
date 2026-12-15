<aside class="sidebar" id="sidebar">

    <div class="sb-brand d-flex align-items-center justify-content-between">
        <a href="{{ route('upt.dashboard') }}" class="d-flex align-items-center gap-2 text-decoration-none min-w-0">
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

        <a class="sb-link {{ request()->routeIs('upt.dashboard') ? 'active' : '' }}" href="{{ route('upt.dashboard') }}">
            <i class="bi bi-grid-fill"></i>
            <span>Dashboard</span>
        </a>

        <div class="sb-section"> MANAJEMEN PEMETAAN </div>

        <div class="sb-dropdown">
            <button class="sb-dropdown-toggle {{ request()->routeIs('upt.titik-pju.*', 'upt.pemetaan.*') ? 'active' : '' }}" type="button" data-bs-toggle="collapse" data-bs-target="#menuPemetaan" aria-expanded="true">
                <span class="d-flex align-items-center gap-2">
                    <i class="bi bi-geo-alt-fill"></i>
                    <span>Pemetaan & Titik PJU</span>
                </span>
                <i class="bi bi-chevron-down sb-chevron"></i>
            </button>
            <div id="menuPemetaan" class="collapse show">
                <div class="sb-submenu">
                    <a class="sb-sub-link {{ request()->routeIs('upt.pemetaan.*') ? 'active' : '' }}" href="{{ route('upt.pemetaan.index') }}">
                        <span>Pemetaan</span>
                    </a>
                    <a class="sb-sub-link {{ request()->routeIs('upt.titik-pju.*') ? 'active' : '' }}" href="{{ route('upt.titik-pju.index') }}">
                        <span>Data Titik PJU</span>
                    </a>
                </div>
            </div>
        </div>

        <div class="sb-section"> MANAJEMEN OPERASIONAL</div>
        @php
            // Notifikasi hanya pengaduan berstatus BARU (belum diverifikasi/ditugaskan/dikerjakan) yang masuk HARI INI
            $notifPengaduanBaru = \App\Models\Pengaduan::where('status', 'baru')
                ->whereDate('created_at', \Carbon\Carbon::today())
                ->count();
        @endphp

        <div class="sb-dropdown">
            <button class="sb-dropdown-toggle d-flex align-items-center justify-content-between {{ request()->routeIs('upt.pengaduan.*','upt.teknisi.*','upt.surat-tugas.*') ? 'active' : '' }}" type="button" data-bs-toggle="collapse" data-bs-target="#menuOperasional" aria-expanded="true">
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
                    <a class="sb-sub-link d-flex align-items-center justify-content-between {{ request()->routeIs('upt.pengaduan.index','upt.pengaduan.show','upt.pengaduan.verifikasi','upt.pengaduan.tolak','upt.pengaduan.store') ? 'active' : '' }}" href="{{ route('upt.pengaduan.index') }}">
                        <span>Data Pengaduan</span>
                        @if($notifPengaduanBaru > 0)
                            <span class="lamp-badge-live" title="{{ $notifPengaduanBaru }} Pengaduan Baru Hari Ini">
                                <span class="lamp-dot"></span>
                                <span>{{ $notifPengaduanBaru }}</span>
                            </span>
                        @endif
                    </a>
                    <a class="sb-sub-link {{ request()->routeIs('upt.teknisi.*') ? 'active' : '' }}" href="{{ route('upt.teknisi.index') }}">
                        <span>Data Teknisi</span>
                    </a>
                    <a class="sb-sub-link {{ request()->routeIs('upt.surat-tugas.*') ? 'active' : '' }}" href="{{ route('upt.surat-tugas.index') }}">
                        <span>Surat Tugas</span>
                    </a>
                </div>
            </div>
        </div>

        <div class="sb-section"> MANAJEMEN LOGISTIK </div>

        <div class="sb-dropdown">
            <button class="sb-dropdown-toggle {{ request()->routeIs('upt.barang.*','upt.mutasi-barang.*','upt.sisa-logistik.*') ? 'active' : '' }}" type="button" data-bs-toggle="collapse" data-bs-target="#menuLogistik" aria-expanded="true">
                <span class="d-flex align-items-center gap-2">
                    <i class="bi bi-box-seam"></i>
                    <span>Stok & Barang</span>
                </span>
                <i class="bi bi-chevron-down sb-chevron"></i>
            </button>
            <div id="menuLogistik" class="collapse show">
                <div class="sb-submenu">
                    <a class="sb-sub-link {{ request()->routeIs('upt.barang.index') ? 'active' : '' }}" href="{{ route('upt.barang.index') }}">
                        <span>Daftar Barang</span>
                    </a>
                    <a class="sb-sub-link {{ request()->routeIs('upt.barang.nota-dinas*') ? 'active' : '' }}" href="{{ route('upt.barang.nota-dinas') }}">
                        <span>Nota Dinas</span>
                    </a>
                    <a class="sb-sub-link {{ request()->routeIs('upt.mutasi-barang.*') ? 'active' : '' }}" href="{{ route('upt.mutasi-barang.index') }}">
                        <span>Mutasi Barang</span>
                    </a>
                    <a class="sb-sub-link {{ request()->routeIs('upt.sisa-logistik.*') ? 'active' : '' }}" href="{{ route('upt.sisa-logistik.index') }}">
                        <span>Sisa Logistik</span>
                    </a>
                </div>
            </div>
        </div>

        <div class="sb-section">LAPORAN</div>
        @php
            // Notifikasi laporan pekerjaan yang diselesaikan & dikirim oleh teknisi HARI INI yang belum dicek
            $notifLaporanTeknisi = \App\Models\LaporanPengerjaan::countUnreadForAdmin();
        @endphp

        <div class="sb-dropdown">
            <button class="sb-dropdown-toggle d-flex align-items-center justify-content-between {{ request()->routeIs('upt.laporan.*') ? 'active' : '' }}" type="button" data-bs-toggle="collapse" data-bs-target="#menuLaporan" aria-expanded="true">
                <span class="d-flex align-items-center gap-2">
                    <i class="bi bi-file-earmark-bar-graph-fill"></i>
                    <span>Cetak Laporan</span>
                </span>
                <span class="d-flex align-items-center gap-1">
                    @if($notifLaporanTeknisi > 0)
                        <span class="lamp-notification-pill" title="{{ $notifLaporanTeknisi }} Laporan Pekerjaan Baru Masuk Hari Ini">
                            <i class="bi bi-lightbulb-fill lamp-bulb"></i>
                            <span class="lamp-count">{{ $notifLaporanTeknisi }}</span>
                        </span>
                    @endif
                    <i class="bi bi-chevron-down sb-chevron"></i>
                </span>
            </button>
            <div id="menuLaporan" class="collapse show">
                <div class="sb-submenu">
                    <a class="sb-sub-link {{ request()->routeIs('upt.laporan.pengaduan') ? 'active' : '' }}" href="{{ route('upt.laporan.pengaduan') }}">
                        <span>Laporan Pengaduan</span>
                    </a>
                    <a class="sb-sub-link {{ request()->routeIs('upt.laporan.barang') ? 'active' : '' }}" href="{{ route('upt.laporan.barang') }}">
                        <span>Laporan Barang</span>
                    </a>
                    <a class="sb-sub-link d-flex align-items-center justify-content-between {{ request()->routeIs('upt.laporan.harian', 'upt.laporan.mingguan', 'upt.laporan.bulanan', 'upt.laporan.pekerjaan') ? 'active' : '' }}" href="{{ route('upt.laporan.harian') }}">
                        <span>Laporan Pekerjaan</span>
                        @if($notifLaporanTeknisi > 0)
                            <span class="lamp-badge-live" title="{{ $notifLaporanTeknisi }} Laporan Baru Hari Ini">
                                <span class="lamp-dot"></span>
                                <span>{{ $notifLaporanTeknisi }}</span>
                            </span>
                        @endif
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
