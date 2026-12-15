@php
    $searchActionRoute = (Auth::check() && Auth::user()->isKepalaUpt()) ? route('kepala.pengaduan.index') : route('upt.pengaduan.index');
@endphp
<form action="{{ $searchActionRoute }}" method="GET" class="topbar-search m-0" id="topbarSearchForm">
    <i class="bi bi-search search-icon"></i>
    <input type="text" name="search" placeholder="Cari pengaduan, ID, lokasi..." id="globalSearch" autocomplete="off" value="{{ request('search') }}">
    @if(request('search'))
        <a href="{{ $searchActionRoute }}" class="clear-search-btn" title="Hapus pencarian">
            <i class="bi bi-x-circle-fill"></i>
        </a>
    @endif
</form>

