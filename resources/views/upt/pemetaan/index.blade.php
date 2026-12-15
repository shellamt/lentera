@extends('layouts.admin')

@section('title', 'Pemetaan Titik PJU GIS')

@push('styles')
    {{-- Leaflet.js CSS (Local) --}}
    <link rel="stylesheet" href="{{ asset('vendor/leaflet/leaflet.css') }}" />
    {{-- Leaflet MarkerCluster CSS --}}
    <link rel="stylesheet" href="{{ asset('vendor/leaflet-markercluster/MarkerCluster.css') }}" />
    <link rel="stylesheet" href="{{ asset('vendor/leaflet-markercluster/MarkerCluster.Default.css') }}" />

    <style>
        /* ─── Variabel & Theme Khusus GIS Pemetaan LENTERA ─── */
        :root {
            --dishub-navy: #0b1f44;
            --dishub-blue: #1d58d8;
            --dishub-gold: #f59e0b;
            --card-bdr: #e2e8f0;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --pju-high: #dc2626;
            --pju-medium: #f59e0b;
            --pju-low: #10b981;
            --pju-normal: #1d58d8;
        }

        .gis-page-wrap {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        /* ─── Top Header Bar & Live Metrics ─── */
        .gis-header-bar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        .gis-header-title {
            font-size: 1.22rem;
            font-weight: 700;
            color: var(--dishub-navy);
            margin: 0;
            letter-spacing: -0.01em;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .gis-header-subtitle {
            font-size: 0.77rem;
            color: var(--text-muted);
            margin: 2px 0 0;
        }

        .gis-metric-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 11px;
            background: #ffffff;
            border: 1px solid var(--card-bdr);
            border-radius: 999px;
            font-size: 0.74rem;
            font-weight: 600;
            color: var(--text-main);
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
            white-space: nowrap;
        }

        .gis-metric-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            display: inline-block;
        }

        /* ─── GIS Control Strip (Toolbar Atas Luar Peta - Tidak Mengganggu Pandangan) ─── */
        .gis-control-strip {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
            background: #ffffff;
            border: 1px solid var(--card-bdr);
            border-radius: 12px;
            padding: 7px 12px;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.05);
            position: relative;
            z-index: 20;
        }

        .gis-search-box {
            position: relative;
            width: 320px;
            max-width: 100%;
            background: #f8fafc;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            display: flex;
            align-items: center;
            padding: 0 10px;
            transition: all 0.2s ease;
        }

        .gis-search-box:focus-within {
            background: #ffffff;
            border-color: var(--dishub-blue);
            box-shadow: 0 0 0 3px rgba(29, 88, 216, 0.12);
        }

        .gis-search-icon {
            color: #94a3b8;
            font-size: 0.9rem;
            margin-right: 7px;
            flex-shrink: 0;
        }

        .gis-search-input {
            width: 100%;
            border: none;
            outline: none;
            background: transparent;
            font-size: 0.78rem;
            color: var(--text-main);
            padding: 6px 0;
        }

        .gis-search-input::placeholder {
            color: #94a3b8;
        }

        .gis-search-clear {
            background: transparent;
            border: none;
            color: #94a3b8;
            font-size: 0.85rem;
            padding: 2px 4px;
            cursor: pointer;
            display: none;
        }

        .gis-search-clear:hover {
            color: #475569;
        }

        .gis-search-spinner {
            display: none;
            width: 14px;
            height: 14px;
            border: 2px solid #e2e8f0;
            border-top-color: var(--dishub-blue);
            border-radius: 50%;
            animation: spin 0.6s linear infinite;
        }

        @keyframes spin { to { transform: rotate(360deg); } }

        /* Search Results Autocomplete Dropdown */
        .gis-search-results {
            position: absolute;
            top: calc(100% + 6px);
            left: 0;
            width: 380px;
            max-width: 90vw;
            background: #ffffff;
            border-radius: 10px;
            box-shadow: 0 12px 28px rgba(15, 23, 42, 0.16);
            border: 1px solid #cbd5e1;
            max-height: 320px;
            overflow-y: auto;
            z-index: 2100;
            display: none;
        }

        .gis-search-item {
            padding: 8px 12px;
            border-bottom: 1px solid #f1f5f9;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            transition: background 0.15s ease;
        }

        .gis-search-item:last-child {
            border-bottom: none;
        }

        .gis-search-item:hover {
            background: #f8fafc;
        }

        .gis-search-item-title {
            font-size: 0.78rem;
            font-weight: 600;
            color: var(--dishub-navy);
            margin-bottom: 2px;
        }

        .gis-search-item-sub {
            font-size: 0.7rem;
            color: var(--text-muted);
        }

        .gis-result-indicator {
            font-size: 0.68rem;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 3px;
            white-space: nowrap;
        }

        .indicator-high { color: #dc2626; }
        .indicator-medium { color: #d97706; }
        .indicator-low { color: #16a34a; }
        .indicator-normal { color: #1d58d8; }
        .indicator-baru { color: #ea580c; }
        .indicator-aduan { color: #dc2626; }
        .indicator-dikerjakan { color: #7c3aed; }

        /* Filter Trigger Button & Popover */
        .btn-gis-filter {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #f8fafc;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            padding: 6px 12px;
            font-size: 0.77rem;
            font-weight: 600;
            color: var(--text-main);
            cursor: pointer;
            transition: all 0.15s ease;
            position: relative;
        }

        .btn-gis-filter:hover, .btn-gis-filter.active {
            background: #eff6ff;
            color: var(--dishub-blue);
            border-color: var(--dishub-blue);
        }

        .gis-filter-badge-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background-color: var(--dishub-gold);
            display: inline-block;
        }

        .gis-filter-popover {
            position: absolute;
            top: calc(100% + 8px);
            left: 0;
            z-index: 2100;
            width: 340px;
            max-width: 90vw;
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 14px 32px rgba(15, 23, 42, 0.18);
            border: 1px solid #cbd5e1;
            padding: 14px 16px;
            display: none;
        }

        .gis-filter-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 12px;
            padding-bottom: 8px;
            border-bottom: 1px solid #f1f5f9;
        }

        .gis-filter-title {
            font-weight: 700;
            color: var(--dishub-navy);
            font-size: 0.85rem;
            margin: 0;
        }

        /* Quick Filter Severity Buttons (1-Click Filtering Tanpa Badge) */
        .gis-quick-filters {
            display: flex;
            align-items: center;
            gap: 4px;
            flex-wrap: wrap;
        }

        .btn-quick-filter {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 5px 10px;
            border-radius: 6px;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #475569;
            font-size: 0.73rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.15s ease;
            line-height: 1.2;
        }

        .btn-quick-filter:hover {
            background: #f8fafc;
            color: var(--dishub-navy);
            border-color: #94a3b8;
        }

        .btn-quick-filter.active {
            background: #0b1f44 !important;
            color: #ffffff !important;
            border-color: #0b1f44 !important;
        }

        .btn-quick-filter.filter-kritis.active {
            background: #dc2626 !important;
            border-color: #dc2626 !important;
            color: #ffffff !important;
        }

        .btn-quick-filter.filter-sedang.active {
            background: #d97706 !important;
            border-color: #d97706 !important;
            color: #ffffff !important;
        }

        .btn-quick-filter.filter-rendah.active {
            background: #16a34a !important;
            border-color: #16a34a !important;
            color: #ffffff !important;
        }

        .quick-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            display: inline-block;
        }
        .dot-red    { background: #dc2626; }
        .dot-orange { background: #f59e0b; }
        .dot-green  { background: #10b981; }
        .dot-blue   { background: #1d58d8; }

        /* ─── Map Canvas & Container (100% Bersih & Bebas Halangan) ─── */
        .gis-container {
            position: relative;
            width: 100%;
            height: calc(100vh - 245px);
            min-height: 560px;
            border-radius: 14px;
            overflow: hidden;
            border: 1px solid var(--card-bdr);
            background: #e5e7eb;
            box-shadow: 0 4px 20px -2px rgba(15, 23, 42, 0.08);
        }

        #gisMap {
            width: 100%;
            height: 100%;
            z-index: 1;
            background: #f1f5f9;
        }

        /* ─── Floating GIS Navigation Toolbar (Right Edge) ─── */
        .gis-toolbar {
            position: absolute;
            top: 14px;
            right: 14px;
            z-index: 1000;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .gis-tool-btn {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            background: #ffffff;
            border: 1px solid rgba(226, 232, 240, 0.9);
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.1);
            color: var(--text-main);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.95rem;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .gis-tool-btn:hover {
            background: #f8fafc;
            color: var(--dishub-blue);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.15);
        }

        /* Layer Selection Popover */
        .gis-layer-popover {
            position: absolute;
            top: 14px;
            right: 58px;
            z-index: 1000;
            width: 240px;
            background: #ffffff;
            border-radius: 10px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.15);
            border: 1px solid var(--card-bdr);
            padding: 12px;
            display: none;
        }

        .gis-layer-section-title {
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #94a3b8;
            margin-bottom: 6px;
        }

        .gis-layer-item {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.77rem;
            color: var(--text-main);
            padding: 5px 6px;
            border-radius: 6px;
            cursor: pointer;
            transition: background 0.15s ease;
        }

        .gis-layer-item:hover {
            background: #f8fafc;
        }

        /* ─── Floating Legend (Bottom Left) ─── */
        .gis-legend-card {
            position: absolute;
            bottom: 18px;
            left: 14px;
            z-index: 1000;
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(6px);
            border: 1px solid rgba(226, 232, 240, 0.9);
            border-radius: 10px;
            padding: 9px 13px;
            box-shadow: 0 4px 14px rgba(15, 23, 42, 0.1);
            font-size: 0.72rem;
            min-width: 190px;
        }

        .gis-legend-header {
            font-weight: 700;
            color: var(--dishub-navy);
            margin-bottom: 6px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 0.69rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }

        .gis-legend-row {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 4px;
            color: var(--text-main);
            font-size: 0.71rem;
        }

        .gis-legend-row:last-child {
            margin-bottom: 0;
        }

        .gis-legend-dot {
            width: 11px;
            height: 11px;
            border-radius: 50%;
            display: inline-block;
            flex-shrink: 0;
        }

        /* ─── Floating Detail Panel (Right Side) - Professional Government GIS ─── */
        .gis-detail-panel {
            position: absolute;
            top: 14px;
            right: 14px;
            bottom: 14px;
            width: 420px;
            max-width: calc(100% - 28px);
            background: #ffffff;
            border-radius: 8px;
            box-shadow: -2px 0 20px rgba(15, 23, 42, 0.08);
            border: 1px solid #e2e8f0;
            z-index: 1010;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            transform: translateX(110%);
            transition: transform 0.28s cubic-bezier(0.16, 1, 0.3, 1);
            font-family: var(--font-main, 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif);
        }

        .gis-detail-panel.open {
            transform: translateX(0);
        }

        /* Header Detail */
        .gis-detail-header {
            padding: 12px 16px;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            background: #ffffff;
            gap: 12px;
        }

        .gis-detail-header-main {
            flex: 1;
            min-width: 0;
        }

        .gis-detail-title-group {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .gis-detail-title {
            font-size: 0.95rem;
            font-weight: 700;
            color: var(--dishub-navy);
            margin: 0;
            line-height: 1.25;
            letter-spacing: -0.01em;
        }

        .gis-detail-id {
            font-size: 0.72rem;
            font-weight: 600;
            color: #475569;
            background: #f1f5f9;
            border: 1px solid #e2e8f0;
            border-radius: 4px;
            padding: 2px 7px;
            line-height: 1.2;
            font-family: inherit !important;
        }

        .gis-detail-subtitle {
            font-size: 0.72rem;
            color: #64748b;
            margin-top: 3px;
            font-weight: 400;
        }

        .gis-detail-close-btn,
        .gis-detail-close {
            background: transparent;
            border: 1px solid transparent;
            color: #64748b;
            font-size: 1.05rem;
            cursor: pointer;
            padding: 3px 6px;
            border-radius: 4px;
            line-height: 1;
            transition: all 0.15s ease;
            flex-shrink: 0;
        }

        .gis-detail-close-btn:hover,
        .gis-detail-close:hover {
            color: #0f172a;
            background: #f1f5f9;
            border-color: #e2e8f0;
        }

        /* Body Detail */
        .gis-detail-body {
            padding: 14px 16px;
            overflow-y: auto;
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        /* Foto Dokumentasi Lapangan */
        .gis-detail-photo-section {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .gis-detail-photo-wrap {
            position: relative;
            width: 100%;
            height: 230px;
            min-height: 230px;
            flex-shrink: 0 !important;
            background: #0f172a;
            border-radius: 6px;
            overflow: hidden;
            border: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .gis-detail-photo {
            width: 100%;
            height: 100%;
            object-fit: contain;
            object-position: center;
            cursor: pointer;
            transition: opacity 0.2s ease;
        }

        .gis-detail-photo.mode-cover {
            object-fit: cover !important;
        }

        .gis-detail-photo:hover {
            opacity: 0.92;
        }

        .gis-detail-photo-empty {
            width: 100%;
            height: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            background: #f8fafc;
            color: #94a3b8;
            font-size: 0.78rem;
            gap: 4px;
        }

        /* Photo Action Toolbar (Di bawah foto, bersih & tidak menghalangi) */
        .gis-photo-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            padding: 2px 0;
        }

        .gis-photo-caption {
            font-size: 0.72rem;
            color: #64748b;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
        }

        .gis-photo-actions {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .gis-btn-photo-action {
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 4px;
            padding: 3px 8px;
            font-size: 0.72rem;
            font-weight: 500;
            color: #334155;
            text-decoration: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            line-height: 1.3;
            transition: all 0.15s ease;
        }

        .gis-btn-photo-action:hover {
            background: #f1f5f9;
            border-color: #94a3b8;
            color: #0f172a;
        }

        /* Leaflet Map Marker Popup with Photo */
        .leaflet-popup-content-wrapper {
            border-radius: 8px !important;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.14) !important;
            padding: 0 !important;
            overflow: hidden !important;
            border: 1px solid #e2e8f0 !important;
        }

        .leaflet-popup-content {
            margin: 0 !important;
            line-height: 1.4 !important;
            font-family: var(--font-main, 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif);
        }

        .pju-map-popup {
            width: 220px;
        }

        .pju-map-popup-photo {
            width: 100%;
            height: 125px;
            background: #0f172a;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            position: relative;
        }

        .pju-map-popup-photo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .pju-map-popup-body {
            padding: 10px 12px;
        }

        .pju-map-popup-title {
            font-size: 0.86rem;
            font-weight: 700;
            color: var(--dishub-navy);
            margin: 0 0 3px;
            line-height: 1.25;
        }

        .pju-map-popup-sub {
            font-size: 0.72rem;
            color: #64748b;
            margin-bottom: 6px;
        }

        .pju-map-popup-btn {
            display: block;
            width: 100%;
            text-align: center;
            background: #eff6ff;
            color: var(--dishub-blue);
            border: 1px solid #bfdbfe;
            font-size: 0.74rem;
            font-weight: 600;
            padding: 5px 0;
            border-radius: 4px;
            text-decoration: none;
            transition: all 0.15s ease;
        }

        .pju-map-popup-btn:hover {
            background: var(--dishub-blue);
            color: #ffffff;
            border-color: var(--dishub-blue);
        }

        /* Informasi Ruas Jalan & Lokasi */
        .gis-detail-location-block {
            margin-bottom: 2px;
        }

        .gis-detail-road-name,
        .gis-detail-main-name {
            font-size: 1.05rem;
            font-weight: 700;
            color: var(--dishub-navy);
            margin: 0 0 3px;
            line-height: 1.3;
            word-break: break-word;
        }

        .gis-detail-adm-location,
        .gis-detail-sub-loc {
            font-size: 0.78rem;
            color: #64748b;
            display: flex;
            align-items: center;
            gap: 4px;
            font-weight: 400;
        }

        /* Active Complaint Card inside Detail Panel */
        .gis-active-complaint-box {
            background: #ffffff;
            border-radius: 6px;
            overflow: hidden;
            border: 1px solid #e2e8f0;
            font-family: inherit;
        }

        .gis-active-complaint-box.status-baru,
        .gis-active-complaint-box.complaint-high {
            border-left: 4px solid #ea580c;
            background: #fffaf5;
        }
        .status-baru .gis-complaint-header { color: #ea580c; }

        .gis-active-complaint-box.status-diverifikasi {
            border-left: 4px solid #2563eb;
            background: #f8faff;
        }
        .status-diverifikasi .gis-complaint-header { color: #2563eb; }

        .gis-active-complaint-box.status-ditugaskan {
            border-left: 4px solid #0284c7;
            background: #f0f9ff;
        }
        .status-ditugaskan .gis-complaint-header { color: #0284c7; }

        .gis-active-complaint-box.status-dikerjakan {
            border-left: 4px solid #7c3aed;
            background: #faf5ff;
        }
        .status-dikerjakan .gis-complaint-header { color: #7c3aed; }

        .gis-active-complaint-box.status-selesai {
            border-left: 4px solid #16a34a;
            background: #fbfdfc;
        }
        .status-selesai .gis-complaint-header { color: #16a34a; }

        .gis-active-complaint-box.status-default {
            border-left: 4px solid #dc2626;
            background: #fffcfc;
        }
        .status-default .gis-complaint-header { color: #dc2626; }

        .gis-complaint-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 8px 12px;
            border-bottom: 1px solid #f1f5f9;
            font-size: 0.78rem;
        }

        .gis-complaint-status-label,
        .gis-complaint-severity-label {
            font-weight: 700;
            font-size: 0.8rem;
        }

        .gis-complaint-number {
            font-size: 0.74rem;
            font-weight: 600;
            color: #475569;
            font-family: inherit !important;
        }

        .gis-complaint-body {
            padding: 10px 12px;
        }

        .gis-complaint-title {
            font-weight: 600;
            color: var(--dishub-navy);
            font-size: 0.82rem;
            margin-bottom: 3px;
        }

        .gis-complaint-desc {
            font-size: 0.76rem;
            color: #475569;
            line-height: 1.45;
            margin-bottom: 8px;
        }

        .gis-complaint-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-top: 7px;
            border-top: 1px solid #f1f5f9;
            font-size: 0.74rem;
        }

        .gis-complaint-link {
            font-weight: 600;
            color: var(--dishub-blue);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 3px;
        }

        .gis-complaint-link:hover {
            text-decoration: underline;
        }

        /* Koordinat Bar */
        .gis-coord-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            padding: 8px 12px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        .gis-coord-meta {
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        .gis-coord-label {
            font-size: 0.65rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #64748b;
            margin-bottom: 2px;
        }

        .gis-coord-text {
            font-family: inherit !important;
            font-size: 0.82rem;
            color: var(--dishub-blue);
            font-weight: 600;
            word-break: break-all;
        }

        .btn-copy-coord {
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 4px;
            padding: 4px 9px;
            font-size: 0.72rem;
            color: #334155;
            font-weight: 500;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            transition: all 0.15s ease;
            white-space: nowrap;
        }

        .btn-copy-coord:hover {
            background: #f1f5f9;
            border-color: #94a3b8;
            color: #0f172a;
        }

        /* Spesifikasi Infrastruktur (Tabel Administratif Formal) */
        .gis-specs-block {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .gis-section-heading {
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #64748b;
            margin: 0;
        }

        .gis-specs-table {
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            background: #ffffff;
            overflow: hidden;
        }

        .gis-spec-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 7px 12px;
            font-size: 0.78rem;
            border-bottom: 1px solid #f1f5f9;
        }

        .gis-spec-row:last-child {
            border-bottom: none;
        }

        .gis-spec-label,
        .gis-spec-key {
            color: #64748b;
            font-weight: 500;
            font-size: 0.78rem;
        }

        .gis-spec-val {
            color: var(--dishub-navy);
            font-weight: 600;
            font-size: 0.78rem;
            text-align: right;
            font-family: inherit !important;
            word-break: break-word;
        }

        /* Informasi Pelaksanaan Survei */
        .gis-survey-info-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            padding: 8px 12px;
            font-size: 0.74rem;
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .gis-survey-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        /* Actions Footer Panel */
        .gis-detail-footer {
            padding: 12px 16px;
            border-top: 1px solid #e2e8f0;
            background: #ffffff;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .gis-detail-footer .btn,
        .gis-footer-btn {
            font-size: 0.78rem;
            font-weight: 600;
            padding: 7px 10px;
            border-radius: 6px !important;
        }

        /* ─── Map Markers (Sesuai Level Prioritas & Tanpa Badge) ─── */
        .pju-marker-pin {
            width: 26px;
            height: 26px;
            border-radius: 50%;
            border: 2px solid #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            font-size: 0.75rem;
            cursor: pointer;
            transition: all 0.18s ease;
            position: relative;
        }

        /* Marker Normal (Dishub Blue) */
        .pju-marker-pin.marker-normal {
            background: #1d58d8;
            box-shadow: 0 2px 7px rgba(29, 88, 216, 0.45);
        }
        .pju-marker-pin.marker-normal:hover {
            transform: scale(1.22);
            background: #1e40af;
            z-index: 1000 !important;
        }

        /* Marker Pengaduan Prioritas Kritis / High (Red) */
        .pju-marker-pin.marker-high {
            background: #dc2626;
            box-shadow: 0 0 10px rgba(220, 38, 38, 0.85);
            z-index: 500;
        }
        .pju-marker-pin.marker-high::after {
            content: '';
            position: absolute;
            inset: -4px;
            border-radius: 50%;
            border: 2px solid #ef4444;
            opacity: 0.8;
            animation: pjuPulseRed 1.8s infinite;
        }
        .pju-marker-pin.marker-high:hover {
            transform: scale(1.25);
            background: #b91c1c;
            z-index: 1000 !important;
        }

        @keyframes pjuPulseRed {
            0% { transform: scale(0.9); opacity: 0.9; }
            70% { transform: scale(1.5); opacity: 0; }
            100% { transform: scale(0.9); opacity: 0; }
        }

        /* Marker Pengaduan Prioritas Sedang / Medium (Orange / Amber) */
        .pju-marker-pin.marker-medium {
            background: #f59e0b;
            box-shadow: 0 0 8px rgba(245, 158, 11, 0.8);
            z-index: 400;
        }
        .pju-marker-pin.marker-medium:hover {
            transform: scale(1.22);
            background: #d97706;
            z-index: 1000 !important;
        }

        /* Marker Pengaduan Prioritas Rendah / Low (Green) */
        .pju-marker-pin.marker-low {
            background: #10b981;
            box-shadow: 0 0 7px rgba(16, 185, 129, 0.7);
            z-index: 300;
        }
        .pju-marker-pin.marker-low:hover {
            transform: scale(1.22);
            background: #059669;
            z-index: 1000 !important;
        }

        /* Marker Selected (Golden Highlight) */
        .pju-marker-pin.selected {
            background: #fbbf24 !important;
            transform: scale(1.35) !important;
            border-color: #ffffff !important;
            box-shadow: 0 0 16px rgba(251, 191, 36, 0.95) !important;
            z-index: 9999 !important;
        }

        /* Cluster Custom Styling */
        .pju-cluster-icon {
            background: rgba(29, 88, 216, 0.88);
            border: 3px solid rgba(255, 255, 255, 0.95);
            border-radius: 50%;
            color: #ffffff;
            font-size: 0.75rem;
            font-weight: 700;
            text-align: center;
            line-height: 34px;
            box-shadow: 0 3px 12px rgba(11, 31, 68, 0.35);
        }

        .pju-cluster-icon-lg {
            background: rgba(11, 31, 68, 0.92);
            line-height: 42px;
            font-size: 0.82rem;
        }

        /* Loading Overlay inside Map Canvas */
        .gis-loading-overlay {
            position: absolute;
            inset: 0;
            background: rgba(255, 255, 255, 0.75);
            backdrop-filter: blur(2px);
            z-index: 1005;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: opacity 0.25s ease;
        }

        .gis-loading-overlay.hidden {
            opacity: 0;
            pointer-events: none;
        }

        /* Mobile Adjustments */
        @media (max-width: 767.98px) {
            .gis-container {
                height: calc(100vh - 210px);
                min-height: 480px;
            }

            .gis-search-box {
                width: 100%;
            }

            .gis-detail-panel {
                top: auto;
                bottom: 0;
                left: 0;
                right: 0;
                width: 100%;
                max-width: 100%;
                height: 75vh;
                border-radius: 16px 16px 0 0;
                transform: translateY(110%);
            }

            .gis-detail-panel.open {
                transform: translateY(0);
            }

            .gis-legend-card {
                display: none;
            }
        }
    </style>
@endpush

@section('content')
<div class="gis-page-wrap">

    {{-- Header Bar & Live Metrics --}}
    <div class="gis-header-bar">
        <div>
            <h1 class="gis-header-title">
                <i class="bi bi-geo-alt-fill text-primary"></i>
                <span>Pemetaan Titik PJU Kota Cirebon</span>
            </h1>
            <p class="gis-header-subtitle">
                Sistem Informasi Geografis (GIS) pemantauan sebaran infrastruktur & status penanganan pengaduan secara spasial.
            </p>
        </div>
        <div class="d-flex align-items-center flex-wrap gap-2">
            <div class="gis-metric-pill" title="Total Titik PJU Aktif yang dipetakan">
                <span class="gis-metric-dot" style="background-color: #1d58d8;"></span>
                <span id="counterLabel">Titik PJU:</span>
                <strong class="text-primary fw-bold" id="counterTotalDisplay">{{ number_format($totalTitik, 0, ',', '.') }}</strong>
            </div>
            <div class="gis-metric-pill" title="Titik PJU dengan Pengaduan Aktif (Belum Selesai)">
                <span class="gis-metric-dot" style="background-color: #dc2626;"></span>
                <span>Ada Aduan:</span>
                <strong class="text-danger fw-bold">{{ $totalTitikBermasalah }}</strong>
            </div>
            <div class="gis-metric-pill" title="Laporan Aduan yang Baru Masuk">
                <span class="gis-metric-dot" style="background-color: #f59e0b;"></span>
                <span>Aduan Baru:</span>
                <strong class="text-warning-emphasis fw-bold">{{ $countBaru }}</strong>
            </div>
            <div class="gis-metric-pill" title="Laporan Pengaduan Darurat / Butuh Penanganan Cepat">
                <span class="gis-metric-dot" style="background-color: #b91c1c;"></span>
                <span>Kritis:</span>
                <strong class="text-danger-emphasis fw-bold">{{ $countHigh }}</strong>
            </div>
        </div>
    </div>

    {{-- GIS Control Strip (Toolbar Atas Luar Peta - Tidak Mengganggu Pandangan) --}}
    <div class="gis-control-strip">
        {{-- Search Input Box --}}
        <div class="gis-search-box">
            <i class="bi bi-search gis-search-icon"></i>
            <input type="text" class="gis-search-input" id="searchPjuInput" placeholder="Cari nama ruas jalan, no survey, atau ID..." autocomplete="off">
            <div class="gis-search-spinner" id="searchSpinner"></div>
            <button type="button" class="gis-search-clear" id="searchClearBtn" title="Hapus pencarian">
                <i class="bi bi-x-circle-fill"></i>
            </button>
            {{-- Autocomplete Dropdown List --}}
            <div class="gis-search-results" id="searchResults"></div>
        </div>

        {{-- Filter Button & Attached Popover --}}
        <div class="position-relative">
            <button type="button" class="btn-gis-filter" id="btnToggleFilter" title="Filter Parameter Spasial Titik PJU">
                <i class="bi bi-funnel"></i>
                <span>Filter</span>
                <span class="primary" id="filterActiveDot"></span>
            </button>

            {{-- Floating Filter Popover Card --}}
            <div class="gis-filter-popover" id="filterPopover">
                <div class="giscd -filter-header">
                    <h6 class="gis-filter-title">
                        <i class="bi bi-sliders me-1 text-primary"></i> Filter Titik PJU
                    </h6>
                    <button type="button" class="btn-close btn-sm shadow-none" id="btnCloseFilter" aria-label="Tutup"></button>
                </div>
                <form id="filterForm">
                    <div class="mb-2">
                        <label for="filterPrioritas" class="form-label small fw-semibold text-muted mb-1">Status Pengaduan</label>
                        <select class="form-select form-select-sm" id="filterPrioritas">
                            <option value="">Semua Titik (Normal & Aduan)</option>
                            <option value="ada">Hanya Titik Ada Pengaduan ({{ $totalTitikBermasalah }})</option>
                            <option value="baru">Aduan Baru Masuk ({{ $countBaru }})</option>
                            <option value="normal">Titik Normal (Tanpa Pengaduan)</option>
                        </select>
                    </div>

                    <div class="mb-2">
                        <label for="filterKecamatan" class="form-label small fw-semibold text-muted mb-1">Kecamatan</label>
                        <select class="form-select form-select-sm" id="filterKecamatan">
                            <option value="">Semua Kecamatan</option>
                            @foreach($kecamatans as $kec)
                                <option value="{{ $kec }}">{{ $kec }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-2">
                        <label for="filterKelurahan" class="form-label small fw-semibold text-muted mb-1">Kelurahan</label>
                        <select class="form-select form-select-sm" id="filterKelurahan">
                            <option value="">Semua Kelurahan</option>
                        </select>
                    </div>

                    <div class="mb-2">
                        <label for="filterKondisi" class="form-label small fw-semibold text-muted mb-1">Kondisi Lampu</label>
                        <select class="form-select form-select-sm" id="filterKondisi">
                            <option value="">Semua</option>
                            @foreach($kondisiOptions as $kd)
                                <option value="{{ $kd }}">{{ $kd }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label for="filterJenisTiang" class="form-label small fw-semibold text-muted mb-1">Jenis Tiang</label>
                            <select class="form-select form-select-sm" id="filterJenisTiang">
                                <option value="">Semua Tiang</option>
                                @foreach($jenisTiangOptions as $jt)
                                    <option value="{{ $jt }}">{{ $jt }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-6">
                            <label for="filterJenisLampu" class="form-label small fw-semibold text-muted mb-1">Jenis Lampu</label>
                            <select class="form-select form-select-sm" id="filterJenisLampu">
                                <option value="">Semua Lampu</option>
                                @foreach($jenisLampuOptions as $jl)
                                    <option value="{{ $jl }}">{{ $jl }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="d-flex align-items-center gap-2 pt-2 border-top">
                        <button type="button" class="btn btn-outline-secondary btn-sm flex-fill" id="btnResetFilter">
                            Reset
                        </button>
                        <button type="submit" class="btn btn-primary btn-sm flex-fill" id="btnApplyFilter">
                            Terapkan Filter
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Quick Status Filter Pills (1-Click Filtering Berdasarkan Status Pengaduan) --}}
        <div class="gis-quick-filters d-none d-lg-flex ms-1">
            <button type="button" class="btn-quick-filter active" data-prioritas="" title="Tampilkan seluruh titik PJU aktif">
                Semua Titik
            </button>
            <button type="button" class="btn-quick-filter filter-tinggi" data-prioritas="ada" title="Hanya titik dengan laporan pengaduan aktif">
                <span class="quick-dot dot-red"></span> Ada Aduan ({{ $totalTitikBermasalah }})
            </button>
            <button type="button" class="btn-quick-filter filter-sedang" data-prioritas="baru" title="Hanya titik dengan aduan baru masuk">
                <span class="quick-dot dot-orange"></span> Aduan Baru ({{ $countBaru }})
            </button>
        </div>

        {{-- Tombol Refresh Data --}}
        <button type="button" class="btn btn-sm btn-outline-secondary d-flex align-items-center gap-1 ms-auto" id="btnRefreshData" title="Muat Ulang Data Titik PJU">
            <i class="bi bi-arrow-clockwise"></i>
            <span class="d-none d-sm-inline">Refresh</span>
        </button>
    </div>

    {{-- GIS Map Canvas Container (Bersih 100% dari Elemen Search yang Menghalangi) --}}
    <div class="gis-container" id="gisContainer">

        {{-- Leaflet Map Canvas --}}
        <div id="gisMap"></div>

        {{-- Loading Overlay --}}
        <div class="gis-loading-overlay" id="gisLoader">
            <div class="spinner-border text-primary" role="status" style="width: 2.2rem; height: 2.2rem;">
                <span class="visually-hidden">Memuat Peta...</span>
            </div>
            <div class="fw-semibold text-dark small" id="gisLoaderText">Memuat titik PJU Kota Cirebon...</div>
        </div>

        {{-- Floating GIS Navigation Toolbar (Right) --}}
        <div class="gis-toolbar">
            <button type="button" class="gis-tool-btn" id="btnZoomIn" title="Perbesar Peta (+)">
                <i class="bi bi-plus-lg"></i>
            </button>
            <button type="button" class="gis-tool-btn" id="btnZoomOut" title="Perkecil Peta (-)">
                <i class="bi bi-dash-lg"></i>
            </button>
            <button type="button" class="gis-tool-btn" id="btnResetView" title="Pusat Peta Kota Cirebon">
                <i class="bi bi-arrow-counterclockwise"></i>
            </button>
            <button type="button" class="gis-tool-btn" id="btnMyLocation" title="Lokasi Saya Saat Ini">
                <i class="bi bi-crosshair"></i>
            </button>
            <button type="button" class="gis-tool-btn" id="btnToggleLayers" title="Pilihan Layer Peta">
                <i class="bi bi-layers-fill"></i>
            </button>
            <button type="button" class="gis-tool-btn" id="btnFullscreen" title="Layar Penuh (Fullscreen)">
                <i class="bi bi-fullscreen" id="fullscreenIcon"></i>
            </button>
        </div>

        {{-- Floating Layer Selection Popover --}}
        <div class="gis-layer-popover" id="layerPopover">
            <div class="gis-layer-section-title">Pilihan Basemap</div>
            <div class="gis-layer-item">
                <input class="form-check-input mt-0" type="radio" name="basemap" id="bmOsm" value="osm" checked>
                <label class="form-check-label w-100" for="bmOsm">OpenStreetMap Standard</label>
            </div>
            <div class="gis-layer-item">
                <input class="form-check-input mt-0" type="radio" name="basemap" id="bmCarto" value="carto">
                <label class="form-check-label w-100" for="bmCarto">CartoDB Positron (Minimal)</label>
            </div>
            <div class="gis-layer-item">
                <input class="form-check-input mt-0" type="radio" name="basemap" id="bmSat" value="sat">
                <label class="form-check-label w-100" for="bmSat">Esri World Imagery (Satelit)</label>
            </div>

            <hr class="my-2 text-muted">

            <div class="gis-layer-section-title">Overlay & Tampilan</div>
            <div class="gis-layer-item">
                <input class="form-check-input mt-0" type="checkbox" id="chkCluster" checked>
                <label class="form-check-label w-100" for="chkCluster">Marker Clustering</label>
            </div>
            <div class="gis-layer-item">
                <input class="form-check-input mt-0" type="checkbox" id="chkMarkers" checked>
                <label class="form-check-label w-100" for="chkMarkers">Tampilkan Titik PJU</label>
            </div>
        </div>

        {{-- Floating Map Legend (Bottom Left) --}}
        <div class="gis-legend-card" id="legendCard">
            <div class="gis-legend-section-title"><strong>Status Titik PJU</strong></div>

            <div class="gis-legend-row">
                <span class="gis-legend-dot" style="background: #1d58d8;"></span>
                <i class="bi bi-lightbulb-fill text-primary" style="font-size: 0.75rem;"></i>
                <span>Normal (Operasional)</span>
            </div>
            <div class="gis-legend-row">
                <span class="gis-legend-dot" style="background: #dc2626; box-shadow: 0 0 6px rgba(220, 38, 38, 0.6);"></span>
                <i class="bi bi-exclamation-triangle-fill text-danger" style="font-size: 0.75rem;"></i>
                <span>Severity 1 (Kritis)</span>
            </div>
            <div class="gis-legend-row">
                <span class="gis-legend-dot" style="background: #f59e0b; box-shadow: 0 0 6px rgba(245, 158, 11, 0.6);"></span>
                <i class="bi bi-wrench-adjustable-circle-fill text-warning" style="font-size: 0.75rem;"></i>
                <span>Severity 2 (Sedang)</span>
            </div>
            <div class="gis-legend-row">
                <span class="gis-legend-dot" style="background: #10b981; box-shadow: 0 0 6px rgba(16, 185, 129, 0.6);"></span>
                <i class="bi bi-tools text-success" style="font-size: 0.75rem;"></i>
                <span>Severity 3 (Rendah)</span>
            </div> 
        </div>

        {{-- Floating Detail Panel (Right Side - Terpisah dalam Partial) --}}
        @include('upt.pemetaan.partials.detail_panel')

    </div>

</div>
@endsection

@push('scripts')
    {{-- Leaflet JS & MarkerCluster (Local Assets) --}}
    <script src="{{ asset('vendor/leaflet/leaflet.js') }}"></script>
    <script src="{{ asset('vendor/leaflet-markercluster/leaflet.markercluster.js') }}"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            'use strict';

            // Koordinat Geografis Pusat Kota Cirebon
            const CITY_CENTER  = [-6.7320, 108.5523];
            const DEFAULT_ZOOM = 13;

            // Cache Kelurahan per Kecamatan dari DB
            const kelurahansByKec = @json($kelurahansByKec);

            // Elemen Kontrol UI
            const searchInput         = document.getElementById('searchPjuInput');
            const searchClearBtn      = document.getElementById('searchClearBtn');
            const searchSpinner       = document.getElementById('searchSpinner');
            const searchResultsBox    = document.getElementById('searchResults');
            const btnToggleFilter     = document.getElementById('btnToggleFilter');
            const filterPopover       = document.getElementById('filterPopover');
            const btnCloseFilter      = document.getElementById('btnCloseFilter');
            const filterForm          = document.getElementById('filterForm');
            const filterPrioritas     = document.getElementById('filterPrioritas');
            const filterKecamatan     = document.getElementById('filterKecamatan');
            const filterKelurahan     = document.getElementById('filterKelurahan');
            const filterKondisi       = document.getElementById('filterKondisi');
            const filterJenisTiang    = document.getElementById('filterJenisTiang');
            const filterJenisLampu    = document.getElementById('filterJenisLampu');
            const btnResetFilter      = document.getElementById('btnResetFilter');
            const filterActiveDot     = document.getElementById('filterActiveDot');
            const counterDisplay      = document.getElementById('counterTotalDisplay');
            const counterLabel        = document.getElementById('counterLabel');
            const btnRefreshData      = document.getElementById('btnRefreshData');
            const quickFilterBtns     = document.querySelectorAll('.btn-quick-filter');

            // Toolbar Elemen
            const btnZoomIn        = document.getElementById('btnZoomIn');
            const btnZoomOut       = document.getElementById('btnZoomOut');
            const btnResetView     = document.getElementById('btnResetView');
            const btnMyLocation    = document.getElementById('btnMyLocation');
            const btnToggleLayers  = document.getElementById('btnToggleLayers');
            const layerPopover     = document.getElementById('layerPopover');
            const btnFullscreen    = document.getElementById('btnFullscreen');
            const fullscreenIcon   = document.getElementById('fullscreenIcon');

            // Floating Detail Panel Elemen
            const detailPanel             = document.getElementById('detailPanel');
            const btnCloseDetail          = document.getElementById('btnCloseDetailPanel');
            const dpNoSurvey              = document.getElementById('dpNoSurvey');
            const dpNamaJalan             = document.getElementById('dpNamaJalan');
            const dpLokasi                = document.getElementById('dpLokasi');
            const dpCoordText             = document.getElementById('dpCoordText');
            const btnCopyCoord            = document.getElementById('btnCopyCoord');
            const btnCopyCoordText        = document.getElementById('btnCopyCoordText');
            const dpKondisi               = document.getElementById('dpKondisi');
            const dpJenisLampu            = document.getElementById('dpJenisLampu');
            const dpDayaLampu             = document.getElementById('dpDayaLampu');
            const dpJenisTiang            = document.getElementById('dpJenisTiang');
            const dpStatusJalan           = document.getElementById('dpStatusJalan');
            const dpNoIdpel               = document.getElementById('dpNoIdpel');
            const dpTimSurvey             = document.getElementById('dpTimSurvey');
            const dpTanggalSurvey         = document.getElementById('dpTanggalSurvey');
            const dpPhotoImg              = document.getElementById('dpPhotoImg');
            const dpPhotoEmpty            = document.getElementById('dpPhotoEmpty');
            const dpPhotoBtn              = document.getElementById('dpPhotoBtn');
            const dpBtnDetail             = document.getElementById('dpBtnDetail');
            const dpBtnEdit               = document.getElementById('dpBtnEdit');
            const dpBtnGmaps              = document.getElementById('dpBtnGmaps');
            const dpComplaintBox          = document.getElementById('dpComplaintBox');
            const dpComplaintIcon         = document.getElementById('dpComplaintIcon');
            const dpComplaintStatusLabel  = document.getElementById('dpComplaintStatusLabel') || document.getElementById('dpComplaintSeverityLabel');
            const dpComplaintSeverityLabel= dpComplaintStatusLabel;
            const dpComplaintNomor        = document.getElementById('dpComplaintNomor');
            const dpComplaintTitle        = document.getElementById('dpComplaintTitle');
            const dpComplaintDesc         = document.getElementById('dpComplaintDesc');
            const dpComplaintStatus       = document.getElementById('dpComplaintStatus');
            const dpComplaintTanggal      = document.getElementById('dpComplaintTanggal');
            const dpComplaintLink         = document.getElementById('dpComplaintLink');

            // ─── Variabel State GIS ───
            let map;
            let currentMarkers = [];
            let markerClusterGroup;
            let markerById = new Map();
            let selectedMarkerId = null;
            let currentPointsData = [];
            let myLocationMarker = null;
            let myLocationCircle = null;
            let activePrioritasFilter = '';
            let hasHandledInitialFocus = false;

            // ─── Definisi Tile Layers (Basemap) ───
            const basemapLayers = {
                osm: L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19,
                    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright" target="_blank">OpenStreetMap</a> kontributor | Dishub Kota Cirebon'
                }),
                carto: L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', {
                    maxZoom: 19,
                    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> &copy; <a href="https://carto.com/attributions">CARTO</a>'
                }),
                sat: L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
                    maxZoom: 19,
                    attribution: 'Tiles &copy; Esri &mdash; Source: Esri, i-cubed, USDA, USGS, AEX, GeoEye, Getmapping, Aerogrid, IGN, IGP, UPR-EGP, and the GIS User Community'
                })
            };

            let activeBasemap = basemapLayers.osm;

            // ─── Inisialisasi Peta Leaflet ───
            function initMap() {
                map = L.map('gisMap', {
                    center: CITY_CENTER,
                    zoom: DEFAULT_ZOOM,
                    zoomControl: false,
                    layers: [activeBasemap]
                });

                // Inisialisasi MarkerCluster Group dengan Chunked Loading untuk 10.000+ Titik Super Cepat
                markerClusterGroup = L.markerClusterGroup({
                    showCoverageOnHover: false,
                    maxClusterRadius: 50,
                    spiderfyOnMaxZoom: true,
                    chunkedLoading: true,
                    chunkInterval: 100,
                    chunkDelay: 10,
                    iconCreateFunction: function(cluster) {
                        const count = cluster.getChildCount();
                        let sizeClass = 'pju-cluster-icon';
                        let size = 34;
                        if (count > 200) {
                            sizeClass = 'pju-cluster-icon pju-cluster-icon-lg';
                            size = 42;
                        }
                        return L.divIcon({
                            html: `<div>${count.toLocaleString('id-ID')}</div>`,
                            className: sizeClass,
                            iconSize: L.point(size, size)
                        });
                    }
                });

                map.addLayer(markerClusterGroup);

                // Event listener klik di canvas peta -> tutup panel detail
                map.on('click', function(e) {
                    if (e.originalEvent.target.id === 'gisMap' || e.originalEvent.target.classList.contains('leaflet-container')) {
                        closeDetailPanel();
                    }
                });

                window.addEventListener('resize', () => {
                    if (map) map.invalidateSize();
                });

                const btnToggleSidebar = document.getElementById('btnToggleSidebar');
                if (btnToggleSidebar) {
                    btnToggleSidebar.addEventListener('click', () => {
                        setTimeout(() => { if (map) map.invalidateSize(); }, 300);
                    });
                }
            }

            // ─── Shared Icon Instances (Menghemat Memori & DOM 10.000 Titik) ───
            const iconNormal = L.divIcon({
                className: 'pju-marker-wrap',
                html: '<div class="pju-marker-pin marker-normal"><i class="bi bi-lightbulb-fill"></i></div>',
                iconSize: [26, 26],
                iconAnchor: [13, 13],
                popupAnchor: [0, -13]
            });

            const iconHigh = L.divIcon({
                className: 'pju-marker-wrap',
                html: '<div class="pju-marker-pin marker-high"><i class="bi bi-exclamation-triangle-fill"></i></div>',
                iconSize: [26, 26],
                iconAnchor: [13, 13],
                popupAnchor: [0, -13]
            });

            const iconBaru = L.divIcon({
                className: 'pju-marker-wrap',
                html: '<div class="pju-marker-pin marker-medium"><i class="bi bi-clock-history"></i></div>',
                iconSize: [26, 26],
                iconAnchor: [13, 13],
                popupAnchor: [0, -13]
            });

            const iconMedium = L.divIcon({
                className: 'pju-marker-wrap',
                html: '<div class="pju-marker-pin marker-medium"><i class="bi bi-wrench-adjustable-circle-fill"></i></div>',
                iconSize: [26, 26],
                iconAnchor: [13, 13],
                popupAnchor: [0, -13]
            });

            const iconLow = L.divIcon({
                className: 'pju-marker-wrap',
                html: '<div class="pju-marker-pin marker-low"><i class="bi bi-tools"></i></div>',
                iconSize: [26, 26],
                iconAnchor: [13, 13],
                popupAnchor: [0, -13]
            });

            function getPjuIcon(pt, isSelected = false) {
                if (isSelected) {
                    let markerClass = 'marker-normal';
                    if (pt.pr === 'high') {
                        markerClass = 'marker-high';
                    } else if (pt.pr === 'medium') {
                        markerClass = 'marker-medium';
                    } else if (pt.pr === 'low') {
                        markerClass = 'marker-low';
                    }
                    return L.divIcon({
                        className: 'pju-marker-wrap',
                        html: `<div class="pju-marker-pin ${markerClass} selected"><i class="bi bi-geo-alt-fill"></i></div>`,
                        iconSize: [30, 30],
                        iconAnchor: [15, 15],
                        popupAnchor: [0, -15]
                    });
                }

                if (pt.pr === 'high') return iconHigh;
                if (pt.pr === 'medium') return iconMedium;
                if (pt.pr === 'low') return iconLow;
                return iconNormal;
            }

            // ─── Ambil Filter yang Sedang Aktif ───
            function getActiveFilters() {
                return {
                    prioritas:      activePrioritasFilter || (filterPrioritas ? filterPrioritas.value : ''),
                    kategori_tiang: 'pju',
                    kecamatan:      filterKecamatan ? filterKecamatan.value : '',
                    kelurahan:      filterKelurahan ? filterKelurahan.value : '',
                    kondisi_lampu:  filterKondisi ? filterKondisi.value : '',
                    status_foto:    'ada',
                    jenis_tiang:    filterJenisTiang ? filterJenisTiang.value : '',
                    jenis_lampu:    filterJenisLampu ? filterJenisLampu.value : ''
                };
            }

            // ─── Load Data Titik dari Server via AJAX ───
            function loadPjuData(customFilters = null) {
                showLoader('Memuat sebaran titik PJU Kota Cirebon...');

                const activeFilters = customFilters !== null ? customFilters : getActiveFilters();
                const params = new URLSearchParams();
                Object.keys(activeFilters).forEach(key => {
                    const val = activeFilters[key];
                    if (val !== '' && val !== null && val !== undefined) {
                        params.append(key, val);
                    }
                });

                @php
                    $rp = (Auth::check() && Auth::user()->isKepalaUpt()) ? 'kepala.' : 'upt.';
                    $pemetaanDetailBaseUrl = (Auth::check() && Auth::user()->isKepalaUpt()) ? url('kepala-upt/pemetaan') : url('upt/pemetaan');
                @endphp
                fetch(`{{ route($rp . 'pemetaan.data', [], false) }}?${params.toString()}`, {
                    headers: { 'Accept': 'application/json' }
                })
                .then(res => {
                    if (!res.ok) throw new Error('Gagal mengambil data titik PJU');
                    return res.json();
                })
                .then(res => {
                    if (res.status === 'success') {
                        currentPointsData = res.data;
                        renderMarkers(res.data);
                        if (counterDisplay) {
                            counterDisplay.textContent = res.count.toLocaleString('id-ID');
                        }
                        if (counterLabel) {
                            if (res.prioritas === 'ada' || res.prioritas === 'has_pengaduan') {
                                counterLabel.textContent = 'Ada Aduan:';
                            } else if (res.prioritas === 'baru') {
                                counterLabel.textContent = 'Aduan Baru:';
                            } else if (res.prioritas === 'high') {
                                counterLabel.textContent = 'PJU Kritis:';
                            } else if (res.prioritas === 'medium') {
                                counterLabel.textContent = 'PJU Sedang:';
                            } else if (res.prioritas === 'low') {
                                counterLabel.textContent = 'PJU Rendah:';
                            } else if (res.prioritas === 'normal') {
                                counterLabel.textContent = 'PJU Normal:';
                            } else if (res.kategori_tiang === 'khusus_pju') {
                                counterLabel.textContent = 'Khusus Tiang PJU:';
                            } else if (res.kategori_tiang === 'all') {
                                counterLabel.textContent = 'Semua Master DB:';
                            } else if (res.kategori_tiang === 'app') {
                                counterLabel.textContent = 'Panel Box APP:';
                            } else {
                                counterLabel.textContent = 'Titik PJU:';
                            }
                        }

                        // Cek parameter fokus awal (URL atau Controller)
                        if (!hasHandledInitialFocus) {
                            hasHandledInitialFocus = true;
                            const urlParams = new URLSearchParams(window.location.search);
                            const targetFocusId = parseInt(urlParams.get('focus') || urlParams.get('pju_id') || '{{ $focusId ?? "" }}');
                            if (targetFocusId) {
                                setTimeout(() => {
                                    focusOnTitikPju(targetFocusId);
                                }, 300);
                            }
                        }
                    }
                    hideLoader();
                })
                .catch(err => {
                    hideLoader();
                    console.error('Error loadPjuData:', err);
                    alert('Terjadi kendala saat memuat data titik PJU: ' + err.message);
                });
            }

            // ─── Render Marker pada Peta (Bulk Insertion Cepat Tanpa Lag) ───
            function renderMarkers(points) {
                markerClusterGroup.clearLayers();
                markerById.clear();
                currentMarkers = [];

                const isClusterEnabled = document.getElementById('chkCluster').checked;
                const isMarkersVisible = document.getElementById('chkMarkers').checked;

                if (!isMarkersVisible || !points || points.length === 0) {
                    hideLoader();
                    return;
                }

                const markersToAdd = [];
                for (let i = 0; i < points.length; i++) {
                    const pt = points[i];
                    const marker = L.marker([pt.lat, pt.lng], {
                        icon: getPjuIcon(pt, pt.id === selectedMarkerId),
                        title: `${pt.jl} (#${pt.no})`
                    });

                    marker.pjuData = pt;

                    marker.on('click', (e) => {
                        L.DomEvent.stopPropagation(e);
                        selectMarker(pt.id, [pt.lat, pt.lng], true);
                    });

                    markerById.set(pt.id, marker);
                    markersToAdd.push(marker);
                }

                currentMarkers = markersToAdd;

                if (isClusterEnabled) {
                    markerClusterGroup.addLayers(markersToAdd);
                } else {
                    for (let i = 0; i < markersToAdd.length; i++) {
                        markersToAdd[i].addTo(map);
                    }
                }

                hideLoader();
            }

            // ─── Pilih / Highlight Marker ───
            function selectMarker(id, latLng, openPanel = true) {
                if (selectedMarkerId && markerById.has(selectedMarkerId)) {
                    const prevMarker = markerById.get(selectedMarkerId);
                    prevMarker.setIcon(getPjuIcon(prevMarker.pjuData, false));
                }

                selectedMarkerId = id;

                if (markerById.has(id)) {
                    const newMarker = markerById.get(id);
                    newMarker.setIcon(getPjuIcon(newMarker.pjuData, true));
                }

                if (latLng) {
                    map.setView(latLng, Math.max(map.getZoom(), 16), {
                        animate: true,
                        duration: 0.5
                    });
                }

                if (openPanel) {
                    openDetailPanel(id);
                }
            }

            // ─── Fokus ke Titik PJU Spesifik (misal dari URL / Pengaduan) ───
            function focusOnTitikPju(id) {
                if (markerById.has(id)) {
                    const marker = markerById.get(id);
                    const latLng = marker.getLatLng();
                    selectMarker(id, [latLng.lat, latLng.lng], true);
                } else {
                    fetch(`{{ $pemetaanDetailBaseUrl }}/${id}`, {
                        headers: { 'Accept': 'application/json' }
                    })
                    .then(r => r.json())
                    .then(data => {
                        if (data && data.lat && data.lng) {
                            map.setView([data.lat, data.lng], 18, { animate: true });
                            openDetailPanel(id);
                        }
                    })
                    .catch(err => console.error('Gagal fokus titik PJU:', err));
                }
            }

            // ─── Buka Floating Detail Panel ───
            function openDetailPanel(id) {
                detailPanel.classList.add('open');

                dpNamaJalan.textContent = 'Memuat rincian titik...';
                dpLokasi.textContent = 'Harap tunggu...';
                dpCoordText.textContent = 'Memuat koordinat...';
                dpPhotoImg.classList.add('d-none');
                dpPhotoEmpty.classList.remove('d-none');
                dpComplaintBox.classList.add('d-none');
                const photoTopBar = document.getElementById('dpPhotoTopBar');
                const photoBottomBar = document.getElementById('dpPhotoBottomBar');
                if (photoTopBar) photoTopBar.classList.add('d-none');
                if (photoBottomBar) photoBottomBar.classList.add('d-none');

                fetch(`{{ $pemetaanDetailBaseUrl }}/${id}`, {
                    headers: { 'Accept': 'application/json' }
                })
                .then(res => {
                    if (!res.ok) throw new Error('Gagal mengambil detail');
                    return res.json();
                })
                .then(data => {
                    renderDetailPanel(data);
                })
                .catch(err => {
                    console.error('Error openDetailPanel:', err);
                    dpNamaJalan.textContent = 'Gagal memuat detail titik';
                    dpLokasi.textContent = err.message;
                });
            }

            function closeDetailPanel() {
                detailPanel.classList.remove('open');
                if (selectedMarkerId && markerById.has(selectedMarkerId)) {
                    const marker = markerById.get(selectedMarkerId);
                    marker.setIcon(getPjuIcon(marker.pjuData, false));
                    if (marker.isPopupOpen && marker.isPopupOpen()) {
                        marker.closePopup();
                    }
                    selectedMarkerId = null;
                }
            }

            // ─── State Foto & Lightbox Modal ───
            let currentPjuData = null;
            let currentPhotoUrl = null;

            const btnOpenPhotoModal   = document.getElementById('btnOpenPhotoModal');
            const btnToggleAspect     = document.getElementById('btnToggleAspect');
            const btnToggleAspectText = document.getElementById('btnToggleAspectText');

            function openPhotoModal() {
                if (!currentPhotoUrl) return;
                const modalImg = document.getElementById('modalPreviewFotoImg');
                const modalTitle = document.getElementById('modalPreviewFotoTitle');
                const modalSubtitle = document.getElementById('modalPreviewFotoSubtitle');
                const modalBtnOriginal = document.getElementById('modalPreviewFotoBtnOriginal');

                if (modalImg) modalImg.src = currentPhotoUrl;
                if (modalTitle) modalTitle.textContent = currentPjuData ? currentPjuData.nama_jalan : 'Foto Titik PJU';
                if (modalSubtitle) modalSubtitle.textContent = currentPjuData ? `#${currentPjuData.no_survey} • Kel. ${currentPjuData.kelurahan}` : '';
                if (modalBtnOriginal) modalBtnOriginal.href = (currentPjuData && currentPjuData.foto_lampu) || currentPhotoUrl;

                const modalEl = document.getElementById('modalPreviewFoto');
                if (modalEl && typeof bootstrap !== 'undefined') {
                    const bsModal = bootstrap.Modal.getOrCreateInstance(modalEl);
                    bsModal.show();
                }
            }

            if (dpPhotoImg) dpPhotoImg.addEventListener('click', openPhotoModal);
            if (btnOpenPhotoModal) btnOpenPhotoModal.addEventListener('click', openPhotoModal);

            if (btnToggleAspect) {
                btnToggleAspect.addEventListener('click', () => {
                    if (dpPhotoImg.classList.contains('mode-cover')) {
                        dpPhotoImg.classList.remove('mode-cover');
                        if (btnToggleAspectText) btnToggleAspectText.textContent = 'Mode Penuh';
                    } else {
                        dpPhotoImg.classList.add('mode-cover');
                        if (btnToggleAspectText) btnToggleAspectText.textContent = 'Mode Utuh';
                    }
                });
            }

            // ─── Render Data ke Floating Detail Panel & Map Popup ───
            function renderDetailPanel(data) {
                currentPjuData = data;
                dpNoSurvey.textContent = data.no_survey !== '-' ? `#${data.no_survey}` : `ID #${data.id}`;
                dpNamaJalan.textContent = data.nama_jalan;
                dpLokasi.innerHTML = `<i class="bi bi-geo-alt text-danger"></i> <span>Kel. ${data.kelurahan}, Kec. ${data.kecamatan}</span>`;

                // Tampilkan Kotak Pengaduan Aktif (Hanya Logo & Nama Status)
                if (data.active_pengaduan) {
                    const ap = data.active_pengaduan;
                    const st = (ap.status || 'baru').toLowerCase();
                    let stIcon = 'bi-exclamation-circle-fill';
                    let stClass = 'status-default';
                    let stText = 'Status: ' + (ap.status_label || 'Ada Aduan');

                    if (st === 'baru') {
                        stIcon = 'bi-clock-history';
                        stClass = 'status-baru';
                        stText = 'Status: Baru';
                    } else if (st === 'diverifikasi') {
                        stIcon = 'bi-patch-check-fill';
                        stClass = 'status-diverifikasi';
                        stText = 'Status: Diverifikasi';
                    } else if (st === 'ditugaskan') {
                        stIcon = 'bi-person-check-fill';
                        stClass = 'status-ditugaskan';
                        stText = 'Status: Ditugaskan';
                    } else if (st === 'dikerjakan') {
                        stIcon = 'bi-tools';
                        stClass = 'status-dikerjakan';
                        stText = 'Status: Dikerjakan';
                    } else if (st === 'selesai') {
                        stIcon = 'bi-check-circle-fill';
                        stClass = 'status-selesai';
                        stText = 'Status: Selesai';
                    }

                    // Icon Severity berdasarkan prioritas tingkat keparahan
                    let sevIcon = 'bi-exclamation-triangle-fill';
                    if (ap.prioritas === 'medium') {
                        sevIcon = 'bi-wrench-adjustable-circle-fill';
                    } else if (ap.prioritas === 'low') {
                        sevIcon = 'bi-tools';
                    }

                    dpComplaintBox.classList.remove('d-none');
                    dpComplaintBox.className = `gis-active-complaint-box ${stClass}`;
                    if (dpComplaintIcon) dpComplaintIcon.className = `bi ${sevIcon}`;
                    if (dpComplaintStatusLabel) dpComplaintStatusLabel.textContent = stText;
                    dpComplaintNomor.textContent = ap.nomor_pengaduan ? `#${ap.nomor_pengaduan}` : '';
                    dpComplaintTitle.textContent = ap.judul || 'Kerusakan PJU';
                    dpComplaintDesc.textContent = ap.uraian ? `"${ap.uraian}"` : 'Pengaduan sedang ditangani oleh UPT PJU.';
                    if (dpComplaintTanggal) dpComplaintTanggal.textContent = ap.tanggal || '-';
                    if (dpComplaintStatus) dpComplaintStatus.textContent = ap.status_label || ap.status;
                    dpComplaintLink.href = ap.url;
                } else {
                    dpComplaintBox.classList.add('d-none');
                }

                // Koordinat
                if (data.lat && data.lng) {
                    dpCoordText.textContent = `${data.lat_formatted}, ${data.lng_formatted}`;
                    btnCopyCoord.setAttribute('data-coord', `${data.lat}, ${data.lng}`);
                } else {
                    dpCoordText.textContent = data.titik_koordinat;
                    btnCopyCoord.setAttribute('data-coord', data.titik_koordinat);
                }

                // Foto Dokumentasi
                const photoTopBar = document.getElementById('dpPhotoTopBar');
                const photoBottomBar = document.getElementById('dpPhotoBottomBar');
                const photoSrc = data.foto_thumbnail || data.foto_lampu;
                currentPhotoUrl = photoSrc;

                if (photoSrc) {
                    dpPhotoImg.src = photoSrc;
                    dpPhotoImg.classList.remove('d-none');
                    dpPhotoEmpty.classList.add('d-none');
                    if (dpPhotoBtn) dpPhotoBtn.href = data.foto_lampu || photoSrc;
                    if (photoTopBar) photoTopBar.classList.remove('d-none');
                    if (photoBottomBar) photoBottomBar.classList.remove('d-none');
                } else {
                    dpPhotoImg.classList.add('d-none');
                    dpPhotoEmpty.classList.remove('d-none');
                    if (photoTopBar) photoTopBar.classList.add('d-none');
                    if (photoBottomBar) photoBottomBar.classList.add('d-none');
                }

                // Tampilkan Popup berfoto pada Marker di peta
                if (markerById.has(data.id)) {
                    const m = markerById.get(data.id);
                    let photoPopupHtml = '';
                    if (photoSrc) {
                        photoPopupHtml = `
                            <div class="pju-map-popup-photo">
                                <img src="${photoSrc}" alt="Foto PJU" />
                            </div>
                        `;
                    }
                    let badgePopupHtml = '';
                    if (data.active_pengaduan) {
                        const ap = data.active_pengaduan;
                        const st = (ap.status || 'baru').toLowerCase();
                        let stIcon = 'bi-exclamation-circle-fill';
                        let stColor = '#dc2626';
                        let stText = 'Status: ' + (ap.status_label || 'Ada Aduan');

                        if (st === 'baru') {
                            stIcon = 'bi-clock-history';
                            stColor = '#ea580c';
                            stText = 'Status: Baru';
                        } else if (st === 'diverifikasi') {
                            stIcon = 'bi-patch-check-fill';
                            stColor = '#2563eb';
                            stText = 'Status: Diverifikasi';
                        } else if (st === 'ditugaskan') {
                            stIcon = 'bi-person-check-fill';
                            stColor = '#0284c7';
                            stText = 'Status: Ditugaskan';
                        } else if (st === 'dikerjakan') {
                            stIcon = 'bi-tools';
                            stColor = '#7c3aed';
                            stText = 'Status: Dikerjakan';
                        } else if (st === 'selesai') {
                            stIcon = 'bi-check-circle-fill';
                            stColor = '#16a34a';
                            stText = 'Status: Selesai';
                        }

                        badgePopupHtml = `<div style="background: ${stColor}; color: #fff; font-size: 0.69rem; font-weight: 600; padding: 2px 8px; border-radius: 10px; display: inline-flex; align-items: center; gap: 4px; margin-bottom: 5px;"><i class="bi ${stIcon}"></i> ${escapeHtml(stText)}</div>`;
                    }
                    const popupHtml = `
                        <div class="pju-map-popup">
                            ${photoPopupHtml}
                            <div class="pju-map-popup-body">
                                ${badgePopupHtml}
                                <div class="pju-map-popup-title">${escapeHtml(data.nama_jalan)}</div>
                                <div class="pju-map-popup-sub">#${escapeHtml(data.no_survey)} &bull; Kel. ${escapeHtml(data.kelurahan)}</div>
                                <div style="font-size: 0.72rem; color: #475569; margin-bottom: 6px;">
                                    <strong>Tiang:</strong> ${escapeHtml(data.jenis_tiang)} &bull; <strong>Lampu:</strong> ${escapeHtml(data.jenis_lampu)}
                                </div>
                            </div>
                        </div>
                    `;
                    m.bindPopup(popupHtml, { maxWidth: 240, offset: [0, -10] }).openPopup();
                }

                // Spesifikasi Teknis
                dpKondisi.textContent     = data.kondisi_lampu;
                dpJenisLampu.textContent   = data.jenis_lampu;
                dpDayaLampu.textContent    = data.daya_lampu;
                dpJenisTiang.textContent   = data.jenis_tiang;
                dpStatusJalan.textContent  = data.status_jalan;
                dpNoIdpel.textContent      = data.no_idpel;
                dpTimSurvey.textContent    = data.tim_survey;
                dpTanggalSurvey.textContent= data.tanggal;

                // Action Links
                dpBtnDetail.href = data.detail_url;
                dpBtnEdit.href   = data.edit_url;
                dpBtnGmaps.href  = data.gmaps_url;
            }

            // ─── Salin Koordinat ke Clipboard ───
            if (btnCopyCoord) {
                btnCopyCoord.addEventListener('click', () => {
                    const coord = btnCopyCoord.getAttribute('data-coord');
                    if (!coord) return;

                    navigator.clipboard.writeText(coord).then(() => {
                        btnCopyCoordText.textContent = 'Tersalin!';
                        btnCopyCoord.classList.add('text-success');
                        setTimeout(() => {
                            btnCopyCoordText.textContent = 'Salin';
                            btnCopyCoord.classList.remove('text-success');
                        }, 2000);
                    }).catch(err => {
                        console.error('Copy failed:', err);
                    });
                });
            }

            // ─── Autocomplete Search Titik PJU ───
            let searchDebounceTimer = null;
            if (searchInput) {
                searchInput.addEventListener('input', function() {
                    const query = this.value.trim();
                    searchClearBtn.style.display = query.length > 0 ? 'block' : 'none';

                    clearTimeout(searchDebounceTimer);
                    if (query.length < 2) {
                        searchResultsBox.style.display = 'none';
                        return;
                    }

                    searchDebounceTimer = setTimeout(() => {
                        executeSearch(query);
                    }, 280);
                });

                searchInput.addEventListener('keydown', function(e) {
                    if (e.key === 'Escape') {
                        searchResultsBox.style.display = 'none';
                    }
                });
            }

            if (searchClearBtn) {
                searchClearBtn.addEventListener('click', () => {
                    searchInput.value = '';
                    searchClearBtn.style.display = 'none';
                    searchResultsBox.style.display = 'none';
                    searchInput.focus();
                });
            }

            function executeSearch(query) {
                if (query.length < 2) return;

                searchSpinner.style.display = 'block';

                const params = new URLSearchParams();
                params.append('q', query);
                params.append('kategori_tiang', 'pju');
                params.append('status_foto', 'ada');

                fetch(`{{ route($rp . 'pemetaan.search', [], false) }}?${params.toString()}`, {
                    headers: { 'Accept': 'application/json' }
                })
                .then(res => res.json())
                .then(results => {
                    searchSpinner.style.display = 'none';
                    renderSearchResults(results);
                })
                .catch(err => {
                    searchSpinner.style.display = 'none';
                    console.error('Search error:', err);
                });
            }

            function renderSearchResults(items) {
                searchResultsBox.innerHTML = '';

                if (items.length === 0) {
                    searchResultsBox.innerHTML = `
                        <div class="p-3 text-center text-muted small">
                            <i class="bi bi-search me-1"></i> Tidak ada titik PJU yang cocok.
                        </div>
                    `;
                    searchResultsBox.style.display = 'block';
                    return;
                }

                items.forEach(item => {
                    const row = document.createElement('div');
                    row.className = 'gis-search-item';

                    let indicatorHtml = '';
                    if (item.status_pengaduan) {
                        if (item.status_pengaduan === 'baru') {
                            indicatorHtml = '<span class="gis-result-indicator indicator-baru"><i class="bi bi-clock-history"></i> Baru</span>';
                        } else if (item.status_pengaduan === 'dikerjakan') {
                            indicatorHtml = '<span class="gis-result-indicator indicator-dikerjakan"><i class="bi bi-tools"></i> Dikerjakan</span>';
                        } else {
                            indicatorHtml = '<span class="gis-result-indicator indicator-aduan"><i class="bi bi-exclamation-triangle-fill"></i> Ada Aduan</span>';
                        }
                    } else {
                        indicatorHtml = '<span class="gis-result-indicator indicator-normal"><i class="bi bi-lightbulb-fill"></i> Normal</span>';
                    }

                    row.innerHTML = `
                        <div>
                            <div class="gis-search-item-title">${escapeHtml(item.nama_jalan)}</div>
                            <div class="gis-search-item-sub">
                                <span class="badge bg-light text-secondary me-1">#${escapeHtml(item.no_survey)}</span>
                                ${escapeHtml(item.lokasi)}
                            </div>
                        </div>
                        ${indicatorHtml}
                    `;

                    row.addEventListener('click', () => {
                        searchResultsBox.style.display = 'none';
                        searchInput.value = item.nama_jalan;
                        selectMarker(item.id, [item.lat, item.lng], true);
                    });

                    searchResultsBox.appendChild(row);
                });

                searchResultsBox.style.display = 'block';
            }

            // Tutup popover / search saat klik di luar
            document.addEventListener('click', (e) => {
                if (!e.target.closest('.gis-search-box')) {
                    if (searchResultsBox) searchResultsBox.style.display = 'none';
                }
                if (!e.target.closest('#filterPopover') && !e.target.closest('#btnToggleFilter')) {
                    if (filterPopover) filterPopover.style.display = 'none';
                }
                if (!e.target.closest('#layerPopover') && !e.target.closest('#btnToggleLayers')) {
                    if (layerPopover) layerPopover.style.display = 'none';
                }
            });

            // ─── Filter Popover & Form Handling ───
            if (btnToggleFilter) {
                btnToggleFilter.addEventListener('click', (e) => {
                    e.stopPropagation();
                    const isVisible = filterPopover.style.display === 'block';
                    filterPopover.style.display = isVisible ? 'none' : 'block';
                });
            }

            if (btnCloseFilter) {
                btnCloseFilter.addEventListener('click', () => {
                    filterPopover.style.display = 'none';
                });
            }

            // Sinkronisasi Kelurahan berdasarkan Kecamatan
            if (filterKecamatan) {
                filterKecamatan.addEventListener('change', function() {
                    const selectedKec = this.value;
                    filterKelurahan.innerHTML = '<option value="">Semua Kelurahan</option>';

                    if (selectedKec && kelurahansByKec[selectedKec]) {
                        kelurahansByKec[selectedKec].forEach(kel => {
                            const opt = document.createElement('option');
                            opt.value = kel;
                            opt.textContent = kel;
                            filterKelurahan.appendChild(opt);
                        });
                    }
                });
            }

            // Quick Priority Filter Pills Click Handler
            quickFilterBtns.forEach(btn => {
                btn.addEventListener('click', function() {
                    quickFilterBtns.forEach(b => b.classList.remove('active'));
                    this.classList.add('active');

                    activePrioritasFilter = this.dataset.prioritas || '';
                    if (filterPrioritas) {
                        filterPrioritas.value = activePrioritasFilter;
                    }

                    closeDetailPanel();
                    loadPjuData();
                });
            });

            // Terapkan Filter Lengkap
            if (filterForm) {
                filterForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    filterPopover.style.display = 'none';

                    activePrioritasFilter = filterPrioritas.value;

                    // Update state quick filter buttons
                    quickFilterBtns.forEach(b => {
                        if (b.dataset.prioritas === activePrioritasFilter) {
                            b.classList.add('active');
                        } else {
                            b.classList.remove('active');
                        }
                    });

                    const filters = getActiveFilters();

                    const isCustom = (filters.prioritas !== '') ||
                                     (filters.kecamatan !== '') ||
                                     (filters.kelurahan !== '') ||
                                     (filters.kondisi_lampu !== '') ||
                                     (filters.jenis_tiang !== '') ||
                                     (filters.jenis_lampu !== '');

                    if (isCustom) {
                        btnToggleFilter.classList.add('active');
                        filterActiveDot.classList.remove('d-none');
                    } else {
                        btnToggleFilter.classList.remove('active');
                        filterActiveDot.classList.add('d-none');
                    }

                    closeDetailPanel();
                    loadPjuData(filters);
                });
            }

            // Reset Filter
            if (btnResetFilter) {
                btnResetFilter.addEventListener('click', () => {
                    filterForm.reset();
                    activePrioritasFilter = '';
                    quickFilterBtns.forEach(b => {
                        b.classList.toggle('active', b.dataset.prioritas === '');
                    });
                    if (filterPrioritas) filterPrioritas.value = '';
                    if (filterKelurahan) filterKelurahan.innerHTML = '<option value="">Semua Kelurahan</option>';
                    if (filterKondisi) filterKondisi.value = '';
                    if (filterJenisTiang) filterJenisTiang.value = '';
                    if (filterJenisLampu) filterJenisLampu.value = '';
                    btnToggleFilter.classList.remove('active');
                    filterActiveDot.classList.add('d-none');
                    filterPopover.style.display = 'none';
                    closeDetailPanel();
                    loadPjuData(getActiveFilters());
                });
            }

            // ─── GIS Navigation Toolbar Actions ───
            if (btnZoomIn) {
                btnZoomIn.addEventListener('click', () => map && map.zoomIn());
            }
            if (btnZoomOut) {
                btnZoomOut.addEventListener('click', () => map && map.zoomOut());
            }
            if (btnResetView) {
                btnResetView.addEventListener('click', () => {
                    if (map) {
                        map.setView(CITY_CENTER, DEFAULT_ZOOM, { animate: true });
                    }
                });
            }
            if (btnRefreshData) {
                btnRefreshData.addEventListener('click', () => {
                    closeDetailPanel();
                    loadPjuData();
                });
            }

            // Toggle Layer Popover
            if (btnToggleLayers) {
                btnToggleLayers.addEventListener('click', (e) => {
                    e.stopPropagation();
                    const isVis = layerPopover.style.display === 'block';
                    layerPopover.style.display = isVis ? 'none' : 'block';
                });
            }

            // Pergantian Basemap
            document.querySelectorAll('input[name="basemap"]').forEach(radio => {
                radio.addEventListener('change', function() {
                    const val = this.value;
                    if (map && basemapLayers[val]) {
                        map.removeLayer(activeBasemap);
                        activeBasemap = basemapLayers[val];
                        map.addLayer(activeBasemap);
                    }
                });
            });

            // Toggle Clustering Overlay
            const chkCluster = document.getElementById('chkCluster');
            if (chkCluster) {
                chkCluster.addEventListener('change', function() {
                    if (!map) return;
                    if (this.checked) {
                        currentMarkers.forEach(m => map.removeLayer(m));
                        markerClusterGroup.clearLayers();
                        markerClusterGroup.addLayers(currentMarkers);
                        map.addLayer(markerClusterGroup);
                    } else {
                        map.removeLayer(markerClusterGroup);
                        currentMarkers.forEach(m => m.addTo(map));
                    }
                });
            }

            // Toggle Visibility Markers Titik PJU
            const chkMarkers = document.getElementById('chkMarkers');
            if (chkMarkers) {
                chkMarkers.addEventListener('change', function() {
                    if (!map) return;
                    if (this.checked) {
                        renderMarkers(currentPointsData);
                    } else {
                        markerClusterGroup.clearLayers();
                        currentMarkers.forEach(m => map.removeLayer(m));
                    }
                });
            }

            // Fullscreen Map Toggle
            if (btnFullscreen) {
                btnFullscreen.addEventListener('click', () => {
                    const container = document.getElementById('gisContainer');
                    if (!document.fullscreenElement) {
                        container.requestFullscreen().then(() => {
                            fullscreenIcon.className = 'bi bi-fullscreen-exit';
                        }).catch(err => console.error(err));
                    } else {
                        document.exitFullscreen().then(() => {
                            fullscreenIcon.className = 'bi bi-fullscreen';
                        }).catch(err => console.error(err));
                    }
                });
            }

            // Geolocation GPS Pengguna
            if (btnMyLocation) {
                btnMyLocation.addEventListener('click', () => {
                    if (!navigator.geolocation) {
                        alert('Browser Anda tidak mendukung layanan geolokasi GPS.');
                        return;
                    }

                    showLoader('Mencari posisi Anda saat ini...');
                    navigator.geolocation.getCurrentPosition(
                        (pos) => {
                            hideLoader();
                            const userLat = pos.coords.latitude;
                            const userLng = pos.coords.longitude;
                            const accuracy = pos.coords.accuracy;

                            if (myLocationMarker) map.removeLayer(myLocationMarker);
                            if (myLocationCircle) map.removeLayer(myLocationCircle);

                            myLocationMarker = L.circleMarker([userLat, userLng], {
                                radius: 8,
                                color: '#ffffff',
                                weight: 2,
                                fillColor: '#2563eb',
                                fillOpacity: 1
                            }).addTo(map);

                            myLocationCircle = L.circle([userLat, userLng], {
                                radius: accuracy,
                                color: '#3b82f6',
                                weight: 1,
                                fillColor: '#93c5fd',
                                fillOpacity: 0.2
                            }).addTo(map);

                            map.setView([userLat, userLng], 16, { animate: true });
                        },
                        (err) => {
                            hideLoader();
                            console.warn('Geolocation error:', err);
                            alert('Gagal mengambil lokasi GPS Anda: ' + err.message);
                        },
                        { enableHighAccuracy: true, timeout: 10000, maximumAge: 0 }
                    );
                });
            }

            if (btnCloseDetail) {
                btnCloseDetail.addEventListener('click', closeDetailPanel);
            }

            // ─── Helpers ───
            function showLoader(text = 'Memuat...') {
                const loader = document.getElementById('gisLoader');
                const loaderText = document.getElementById('gisLoaderText');
                if (loaderText) loaderText.textContent = text;
                if (loader) loader.classList.remove('hidden');
            }

            function hideLoader() {
                const loader = document.getElementById('gisLoader');
                if (loader) loader.classList.add('hidden');
            }

            function escapeHtml(str) {
                if (!str) return '';
                const div = document.createElement('div');
                div.textContent = str;
                return div.innerHTML;
            }

            window.handlePhotoError = function(img) {
                img.classList.add('d-none');
                if (dpPhotoEmpty) dpPhotoEmpty.classList.remove('d-none');
            };

            // ─── Eksekusi Awal ───
            try {
                initMap();
                loadPjuData();
            } catch (err) {
                console.error('Fatal initialization error:', err);
                hideLoader();
                alert('Gagal menginisialisasi peta GIS: ' + err.message);
            }
        });
    </script>
@endpush
