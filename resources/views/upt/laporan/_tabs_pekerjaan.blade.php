<div class="card card-pju mb-0 d-print-none" style="border-bottom-left-radius: 0; border-bottom-right-radius: 0; border-bottom: none; box-shadow: none; border: 1px solid rgba(0,0,0,0.1);">
    <div class="px-3 pt-2 pb-0">
        @php
            $rp = (Auth::check() && Auth::user()->isKepalaUpt()) ? 'kepala.' : 'upt.';
            $notifLaporanHariIniTab = $rp === 'upt.' ? \App\Models\LaporanPengerjaan::countUnreadForAdmin() : 0;
        @endphp
        <ul class="nav nav-tabs border-0 gap-1 flex-nowrap overflow-x-auto text-nowrap" role="tablist">
            <li class="nav-item" role="presentation">
                @php $isActiveHarian = (request()->routeIs($rp . 'laporan.harian') || request()->routeIs($rp . 'laporan.pekerjaan')); @endphp
                <a href="{{ route($rp . 'laporan.harian') }}"
                   class="nav-link fw-semibold d-flex align-items-center gap-1 {{ $isActiveHarian ? 'active bg-white text-primary border-bottom-0 shadow-none' : 'text-muted bg-light border-bottom-0' }}"
                   style="border-radius: 6px 6px 0 0; font-size: 13px; border: 1px solid {{ $isActiveHarian ? 'rgba(0,0,0,0.12)' : 'rgba(0,0,0,0.08)' }}; {{ $isActiveHarian ? 'border-bottom: 1px solid #ffffff !important; margin-bottom: -1px; z-index: 2;' : '' }} padding: 6px 16px;">
                    <span><i class="bi bi-calendar-day me-1"></i> Harian</span>
                    @if($notifLaporanHariIniTab > 0)
                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill ms-1 fw-semibold" style="font-size: 11px; padding: 1px 5px;">
                            {{ $notifLaporanHariIniTab }}
                        </span>
                    @endif
                </a>
            </li>
            <li class="nav-item" role="presentation">
                @php $isActiveMingguan = request()->routeIs($rp . 'laporan.mingguan'); @endphp
                <a href="{{ route($rp . 'laporan.mingguan') }}"
                   class="nav-link fw-semibold d-flex align-items-center gap-1 {{ $isActiveMingguan ? 'active bg-white text-primary border-bottom-0 shadow-none' : 'text-muted bg-light border-bottom-0' }}"
                   style="border-radius: 6px 6px 0 0; font-size: 13px; border: 1px solid {{ $isActiveMingguan ? 'rgba(0,0,0,0.12)' : 'rgba(0,0,0,0.08)' }}; {{ $isActiveMingguan ? 'border-bottom: 1px solid #ffffff !important; margin-bottom: -1px; z-index: 2;' : '' }} padding: 6px 16px;">
                    <span><i class="bi bi-calendar-week me-1"></i> Mingguan</span>
                </a>
            </li>
            <li class="nav-item" role="presentation">
                @php $isActiveBulanan = (request()->routeIs($rp . 'laporan.bulanan') && !request()->has('is_triwulan')); @endphp
                <a href="{{ route($rp . 'laporan.bulanan') }}"
                   class="nav-link fw-semibold d-flex align-items-center gap-1 {{ $isActiveBulanan ? 'active bg-white text-primary border-bottom-0 shadow-none' : 'text-muted bg-light border-bottom-0' }}"
                   style="border-radius: 6px 6px 0 0; font-size: 13px; border: 1px solid {{ $isActiveBulanan ? 'rgba(0,0,0,0.12)' : 'rgba(0,0,0,0.08)' }}; {{ $isActiveBulanan ? 'border-bottom: 1px solid #ffffff !important; margin-bottom: -1px; z-index: 2;' : '' }} padding: 6px 16px;">
                    <span><i class="bi bi-calendar-month me-1"></i> Bulanan</span>
                </a>
            </li>
            <li class="nav-item" role="presentation">
                @php $isActiveTriwulan = request('is_triwulan'); @endphp
                <a href="{{ route($rp . 'laporan.bulanan', ['is_triwulan' => 1, 'periode' => 'Q' . ceil(date('n')/3)]) }}"
                   class="nav-link fw-semibold d-flex align-items-center gap-1 {{ $isActiveTriwulan ? 'active bg-white text-primary border-bottom-0 shadow-none' : 'text-muted bg-light border-bottom-0' }}"
                   style="border-radius: 6px 6px 0 0; font-size: 13px; border: 1px solid {{ $isActiveTriwulan ? 'rgba(0,0,0,0.12)' : 'rgba(0,0,0,0.08)' }}; {{ $isActiveTriwulan ? 'border-bottom: 1px solid #ffffff !important; margin-bottom: -1px; z-index: 2;' : '' }} padding: 6px 16px;">
                    <span><i class="bi bi-calendar-range me-1"></i> Triwulan</span>
                </a>
            </li>
        </ul>
    </div>
</div>
