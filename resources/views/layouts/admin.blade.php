<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') – LENTERA UPT PJU Dishub Kota Cirebon</title>

    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

    <style>
        /* ─── Variables (Dishub Clean Solid Theme - No Gradients) ─── */
        :root {
            --sidebar-w:        230px;
            --topbar-h:         60px;
            --font-main:        'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            --bs-body-font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif !important;
            --bs-font-sans-serif:  'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif !important;
            
            /* Dishub Brand Colors */
            --dishub-navy:      #0b1f44;
            --dishub-navy-deep: #07152e;
            --dishub-blue:      #1d58d8;
            --dishub-blue-rgb:  29, 88, 216;
            --dishub-royal:     #1d58d8;
            --dishub-accent:    #2563eb;
            --dishub-light:     #eff6ff;
            --dishub-pale:      #dbeafe;
            --dishub-gold:      #f59e0b;
            --dishub-gold-light:#fef3c7;
            
            /* Status Colors */
            --status-success:   #10b981;
            --status-success-bg:#ecfdf5;
            --status-warning:   #f59e0b;
            --status-warning-bg:#fffbeb;
            --status-danger:    #ef4444;
            --status-danger-bg: #fef2f2;
            --status-info:      #0ea5e9;
            --status-info-bg:   #f0f9ff;

            /* Neutrals & Surfaces */
            --body-bg:          #f8fafc;
            --card-bg:          #ffffff;
            --card-bdr:         #e2e8f0;
            --card-shadow:      0 1px 3px rgba(15, 23, 42, 0.06);
            --card-radius:      12px;
            
            --text-main:        #1e293b;
            --text-muted:       #64748b;
            --text-light:       #94a3b8;
        }

        *, *::before, *::after { box-sizing: border-box; }

        body, table, th, td, input, button, select, textarea, .table {
            font-family: var(--font-main) !important;
        }

        body {
            font-family: var(--font-main) !important;
            font-size: 0.82rem;
            background: #f8fafc;
            color: var(--text-main);
            margin: 0;
            -webkit-font-smoothing: antialiased;
        }

        /* Standardized Typography & Headings (Comfortable weight, not overly bold) */
        h1, h2, h3, h4, h5, h6, .h1, .h2, .h3, .h4, .h5, .h6 {
            font-family: var(--font-main) !important;
            font-weight: 600;
            color: var(--dishub-navy);
            letter-spacing: -0.01em;
            margin-top: 0;
        }

        .page-header-wrap {
            margin-bottom: 1.5rem;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
        }

        .page-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--dishub-navy);
            margin: 0;
            line-height: 1.3;
        }

        .page-desc {
            font-size: 0.78rem;
            color: var(--text-muted);
            margin: 4px 0 0;
        }

        /* Unified Priority Badges (High, Medium, Low) */
        .badge-priority-high {
            background-color: #fee2e2 !important;
            color: #b91c1c !important;
            border: 1px solid #fca5a5 !important;
            font-weight: 600 !important;
            font-size: 0.72rem !important;
            padding: 3px 9px !important;
            border-radius: 999px !important;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            text-transform: uppercase;
            letter-spacing: 0.02em;
        }
        .badge-priority-medium {
            background-color: #fef3c7 !important;
            color: #b45309 !important;
            border: 1px solid #fde68a !important;
            font-weight: 600 !important;
            font-size: 0.72rem !important;
            padding: 3px 9px !important;
            border-radius: 999px !important;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            text-transform: uppercase;
            letter-spacing: 0.02em;
        }
        .badge-priority-low {
            background-color: #ecfdf5 !important;
            color: #047857 !important;
            border: 1px solid #a7f3d0 !important;
            font-weight: 600 !important;
            font-size: 0.72rem !important;
            padding: 3px 9px !important;
            border-radius: 999px !important;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            text-transform: uppercase;
            letter-spacing: 0.02em;
        }

        /* ─── Global Clean Status Indicator (Tanpa Badge / Background Pill) ─── */
        .status-pill {
            display: inline-flex !important;
            align-items: center !important;
            gap: 6px !important;
            font-size: 0.8rem !important;
            font-weight: 600 !important;
            white-space: nowrap !important;
            background: transparent !important;
            background-color: transparent !important;
            border: none !important;
            box-shadow: none !important;
            padding: 0 !important;
            border-radius: 0 !important;
        }
        .status-dot {
            width: 7px !important;
            height: 7px !important;
            border-radius: 50% !important;
            background-color: currentColor !important;
            display: inline-block !important;
            flex-shrink: 0 !important;
        }
        .status-pill-amber { color: #d97706 !important; background: transparent !important; border: none !important; }
        .status-pill-sky   { color: #0284c7 !important; background: transparent !important; border: none !important; }
        .status-pill-blue  { color: #2563eb !important; background: transparent !important; border: none !important; }
        .status-pill-orange{ color: #ea580c !important; background: transparent !important; border: none !important; }
        .status-pill-green { color: #16a34a !important; background: transparent !important; border: none !important; }
        .status-pill-red   { color: #dc2626 !important; background: transparent !important; border: none !important; }
        .status-pill-gray  { color: #64748b !important; background: transparent !important; border: none !important; }

        /* ─── Glowing Kelap-Kelip Lamp Notification (Sidebar) ─── */
        .lamp-notification-pill {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            background: #fffbeb;
            border: 1px solid #fde68a;
            padding: 2px 7px;
            border-radius: 999px;
            font-size: 0.7rem;
            font-weight: 700;
            color: #b45309;
            box-shadow: 0 0 8px rgba(245, 158, 11, 0.45);
            animation: lampGlowPulse 1.4s infinite alternate ease-in-out;
            line-height: 1;
        }
        .lamp-bulb {
            color: #f59e0b;
            font-size: 0.82rem;
            filter: drop-shadow(0 0 5px #f59e0b);
            animation: lampBlink 1.1s infinite ease-in-out;
        }
        .lamp-badge-live {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            background: #dc2626;
            color: #ffffff;
            padding: 2px 7px;
            border-radius: 999px;
            font-size: 0.68rem;
            font-weight: 700;
            box-shadow: 0 0 10px rgba(220, 38, 38, 0.6);
            animation: lampAlertPulse 1.1s infinite ease-in-out;
            line-height: 1;
        }
        .lamp-dot {
            width: 5px;
            height: 5px;
            background-color: #ffffff;
            border-radius: 50%;
            display: inline-block;
            animation: lampFlicker 0.7s infinite alternate;
        }

        @keyframes lampGlowPulse {
            0% {
                box-shadow: 0 0 3px rgba(245, 158, 11, 0.3);
                transform: scale(0.97);
            }
            100% {
                box-shadow: 0 0 12px rgba(245, 158, 11, 0.75);
                transform: scale(1.03);
            }
        }

        @keyframes lampBlink {
            0%, 100% { opacity: 1; filter: drop-shadow(0 0 6px #f59e0b); }
            50% { opacity: 0.3; filter: drop-shadow(0 0 1px #f59e0b); }
        }

        @keyframes lampAlertPulse {
            0%, 100% {
                background-color: #dc2626;
                box-shadow: 0 0 5px rgba(220, 38, 38, 0.5);
            }
            50% {
                background-color: #ef4444;
                box-shadow: 0 0 12px rgba(239, 68, 68, 0.95);
            }
        }

        @keyframes lampFlicker {
            0% { opacity: 0.25; }
            100% { opacity: 1; }
        }

        /* Responsive Compact Pagination */
        .pagination {
            flex-wrap: wrap !important;
            gap: 2px !important;
            margin-bottom: 0 !important;
        }
        .pagination .page-item .page-link {
            font-size: 0.78rem !important;
            padding: 0.28rem 0.6rem !important;
            border-radius: 6px !important;
            border-color: #e2e8f0 !important;
            color: #475569 !important;
        }
        .pagination .page-item.active .page-link {
            background-color: var(--primary) !important;
            border-color: var(--primary) !important;
            color: #ffffff !important;
            font-weight: 600 !important;
        }
        .pagination .page-item.disabled .page-link {
            color: #94a3b8 !important;
            background-color: #f8fafc !important;
        }
        .card-pju-footer {
            overflow-x: auto;
        }
        /* Pagination wrapper agar tidak overflow keluar card */
        .pagination-wrap {
            overflow-x: auto;
            max-width: 100%;
        }
        .pagination-wrap .pagination {
            flex-wrap: nowrap;
            justify-content: flex-end;
        }
        @media (max-width: 576px) {
            .pagination-wrap .pagination {
                flex-wrap: wrap;
                justify-content: center;
            }
            .pagination-wrap .page-item.d-none-sm { display: none !important; }
        }

        .form-label,
        .form-control,
        .form-select,
        .table,
        .btn,
        .badge,
        .modal,
        .dropdown-menu {
            font-size: 0.78rem !important;
        }

        /* ════════════════════════════════
           SIDEBAR (Grocify White + Dishub Blue Pill)
        ════════════════════════════════ */
        .sidebar {
            position: fixed;
            top: 0; left: 0; bottom: 0;
            width: var(--sidebar-w);
            background: #ffffff;
            border-right: 1px solid var(--card-bdr);
            display: flex;
            flex-direction: column;
            z-index: 1050;
            overflow-y: auto;
            overflow-x: hidden;
            transition: transform .28s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .sidebar::-webkit-scrollbar { width: 5px; }
        .sidebar::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 99px; }

        /* Brand */
        .sb-brand {
            padding: 16px;
            flex-shrink: 0;
            border-bottom: 1px solid #f8fafc;
        }
        .brand-logo-wrap {
            display: flex; 
            align-items: center; 
            justify-content: center;
            flex-shrink: 0;
            background: transparent;
            box-shadow: none;
        }
        .brand-logo-img { 
            height: 32px; 
            width: auto; 
            object-fit: contain; 
        }
        .sb-brand-text .brand-title {
            font-size: 0.9rem;
            font-weight: 700;
            color: var(--dishub-navy);
            letter-spacing: -0.01em;
            line-height: 1.2;
        }
        .sb-brand-text .brand-sub {
            font-size: 0.6rem;
            font-weight: 600;
            color: var(--dishub-royal);
            letter-spacing: 0.06em;
        }

        /* Navigation */
        .sb-nav {
            flex: 1;
            padding: 8px 10px;
        }
        .sb-section {
            font-size: 0.6rem;
            font-weight: 600;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: var(--text-light);
            padding: 12px 10px 4px;
        }

        .sb-dropdown {
            margin-bottom: 4px;
        }

        .sb-dropdown-toggle {
            width: 100%;
            border: 0;
            background: transparent;
            color: var(--text-muted);
            text-decoration: none;
            font-size: 0.78rem;
            font-weight: 600;
            border-radius: 8px;
            padding: 9px 12px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            transition: all 0.18s ease;
            text-align: left;
        }

        .sb-dropdown-toggle:hover,
        .sb-dropdown-toggle.active {
            background: #f8fafc;
            color: var(--dishub-navy);
        }

        .sb-dropdown-toggle i:first-child {
            font-size: 0.95rem;
            width: 20px;
            text-align: center;
            color: #94a3b8;
        }

        .sb-dropdown-toggle.active i:first-child,
        .sb-dropdown-toggle.active .sb-chevron {
            color: var(--dishub-royal);
        }

        .sb-dropdown-toggle .sb-chevron {
            font-size: 0.72rem;
            color: #94a3b8;
            transition: transform 0.2s ease;
        }

        .sb-dropdown-toggle[aria-expanded="true"] .sb-chevron {
            transform: rotate(180deg);
        }

        .sb-link {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 12px;
            color: var(--text-muted);
            text-decoration: none;
            font-size: 0.78rem;
            font-weight: 500;
            border-radius: 8px;
            transition: all 0.18s ease;
            white-space: nowrap;
            margin-bottom: 2px;
        }
        .sb-link i {
            font-size: 0.95rem;
            width: 20px;
            text-align: center;
            flex-shrink: 0;
            color: #94a3b8;
            transition: color 0.18s ease;
        }
        .sb-link:hover {
            background: #f8fafc;
            color: var(--dishub-navy);
        }
        .sb-link:hover i {
            color: var(--dishub-royal);
        }
        /* Active Link: Solid Dishub Blue Pill */
        .sb-link.active {
            background: var(--dishub-blue);
            color: #ffffff !important;
            font-weight: 600;
            box-shadow: 0 2px 8px rgba(29, 88, 216, 0.25);
        }
        .sb-link.active i {
            color: #ffffff !important;
        }
        
        /* Dropdown Chevron */
        .sb-link.collapsed .sb-chevron {
            transform: rotate(-90deg);
        }
        .sb-chevron {
            margin-left: auto;
            transition: transform 0.2s ease;
            font-size: 0.75rem !important;
            width: auto !important;
        }

        /* Submenu */
        .sb-submenu {
            padding-left: 32px;
            margin-top: 2px;
            margin-bottom: 6px;
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .sb-submenu .sb-sub-link {
            padding-left: 10px;
        }
        .sb-sub-link {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 8px 12px;
            color: var(--text-muted);
            text-decoration: none;
            font-size: 0.75rem;
            font-weight: 500;
            border-radius: 6px;
            transition: all 0.18s ease;
        }
        .sb-sub-link:hover {
            color: var(--dishub-navy);
            background: #f8fafc;
        }
        .sb-sub-link.active {
            color: var(--dishub-royal);
            font-weight: 700;
            background: #eff6ff;
        }
        .sb-sub-link i {
            font-size: 0.4rem;
            color: #cbd5e1;
            transition: color 0.18s ease;
        }
        .sb-sub-link.active i {
            color: var(--dishub-royal);
        }

        /* Bottom User Card */
        .sb-bottom-card {
            margin: 12px 14px 16px;
            padding: 10px 12px;
            background: #f8fafc;
            border: 1px solid var(--card-bdr);
            border-radius: 14px;
            display: flex;
            align-items: center;
            gap: 10px;
            flex-shrink: 0;
        }
        .sb-user-avatar {
            width: 36px; height: 36px;
            border-radius: 10px;
            background: var(--dishub-blue);
            color: #fff;
            display: flex; align-items: center; justify-content: center;
            font-size: 0.85rem;
            font-weight: 600;
            flex-shrink: 0;
        }
        .sb-user-name {
            font-size: 0.82rem;
            font-weight: 600;
            color: var(--text-main);
            line-height: 1.2;
        }
        .sb-user-sub {
            font-size: 0.7rem;
            color: var(--text-muted);
        }
        .sb-btn-logout {
            background: none;
            border: none;
            color: #94a3b8;
            padding: 6px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 1rem;
            line-height: 1;
            transition: all 0.18s ease;
        }
        .sb-btn-logout:hover {
            color: #ef4444;
            background: #fef2f2;
        }

        /* Mobile Overlay */
        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.45);
            backdrop-filter: blur(3px);
            z-index: 1040;
        }

        /* ════════════════════════════════
           MAIN WRAPPER & TOPBAR
        ════════════════════════════════ */
        .main-wrap {
            margin-left: var(--sidebar-w);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .topbar {
            position: sticky;
            top: 0;
            z-index: 900;
            height: var(--topbar-h);
            background: rgba(255, 255, 255, 0.9);
            border-bottom: 1px solid rgba(148, 163, 184, 0.22);
            backdrop-filter: blur(10px);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 28px;
            gap: 16px;
            box-shadow: 0 6px 18px rgba(15, 23, 42, 0.04);
        }

        .btn-toggle-sidebar {
            display: none;
            background: #f8fafc;
            border: 1px solid var(--card-bdr);
            border-radius: 10px;
            width: 38px; height: 38px;
            align-items: center; justify-content: center;
            cursor: pointer;
            color: var(--text-muted);
        }
        .btn-toggle-sidebar:hover { background: #eff6ff; color: var(--dishub-royal); }

        /* Topbar Search Pill */
        .topbar-search {
            position: relative;
            width: 360px;
            max-width: 100%;
        }
        .topbar-search input {
            width: 100%;
            height: 42px;
            padding: 8px 14px 8px 40px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            font-size: 0.84rem;
            color: var(--text-main);
            outline: none;
            transition: all 0.2s ease;
        }
        .topbar-search input:focus {
            background: #ffffff;
            border-color: var(--dishub-royal);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }
        .topbar-search .search-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 0.9rem;
            pointer-events: none;
        }
        .topbar-search .clear-search-btn {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 0.85rem;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: color 0.15s ease;
        }
        .topbar-search .clear-search-btn:hover {
            color: #475569;
        }

        /* Topbar Right Items */
        .topbar-right {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .topbar-date-pill {
            padding: 7px 14px;
            background: #f8fafc;
            border: 1px solid var(--card-bdr);
            border-radius: 12px;
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--text-muted);
        }
        .topbar-icon-btn {
            width: 42px; height: 42px;
            border-radius: 12px;
            background: #f8fafc;
            border: 1px solid var(--card-bdr);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: var(--text-muted);
            text-decoration: none;
            font-size: 1.05rem;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .topbar-icon-btn:hover {
            background: #eff6ff;
            color: var(--dishub-royal);
            border-color: var(--dishub-pale);
        }
        .notification-indicator {
            position: absolute;
            top: 10px; right: 10px;
            width: 8px; height: 8px;
            background: #ef4444;
            border: 2px solid #ffffff;
            border-radius: 50%;
        }
        @keyframes bellSwing {
            0%, 100% { transform: rotate(0); }
            10%, 30% { transform: rotate(14deg); }
            20%, 40% { transform: rotate(-14deg); }
            50% { transform: rotate(0); }
        }
        .bell-ringing {
            animation: bellSwing 2.5s infinite ease-in-out;
            transform-origin: top center;
            display: inline-block;
        }

        /* Topbar User Pill (Grocify Top Right) */
        .topbar-user-pill {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 4px 10px 4px 5px;
            background: #f8fafc;
            border: 1px solid var(--card-bdr);
            border-radius: 30px;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.18s ease;
        }
        .topbar-user-pill:hover,
        .topbar-user-pill[aria-expanded="true"] {
            background: #ffffff;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            border-color: #cbd5e1;
        }
        .topbar-user-pill::after { display: none; }
        .user-avatar-circle {
            width: 34px; height: 34px;
            border-radius: 50%;
            background-color: #ffffff !important;
            color: var(--dishub-navy);
            display: flex; align-items: center; justify-content: center;
            font-size: 0.85rem;
            font-weight: 600;
        }
        .user-info-text .user-name {
            font-size: 0.82rem;
            font-weight: 600;
            color: var(--text-main);
            line-height: 1.2;
            max-width: 120px;
        }
        .user-info-text .user-role {
            font-size: 0.68rem;
            color: var(--text-muted);
            max-width: 120px;
        }
        .topbar-user-pill .chevron-icon {
            font-size: 0.75rem;
            color: #94a3b8;
        }

        /* ════════════════════════════════
           CONTENT AREA
        ════════════════════════════════ */
        .content {
            padding: 26px 28px 40px;
            flex: 1;
        }

        .content > * {
            animation: fadeInUp 0.28s ease;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(8px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Standard Card Style */
        .card-pju {
            background: var(--card-bg);
            border: 1px solid var(--card-bdr);
            border-radius: var(--card-radius);
            box-shadow: var(--card-shadow);
            transition: box-shadow 0.2s ease;
        }
        .card-pju:hover {
            box-shadow: 0 6px 20px rgba(15, 30, 65, 0.06);
        }
        .card-pju-header {
            padding: 18px 22px 14px;
            border-bottom: 1px solid #f8fafc;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .card-pju-title {
            font-size: 0.95rem;
            font-weight: 700;
            color: var(--text-main);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .card-pju-body {
            padding: 20px 22px;
        }

        /* Dropdown 3-dots Button */
        .btn-card-dots {
            background: none;
            border: none;
            color: #94a3b8;
            padding: 4px 6px;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.18s;
        }
        .btn-card-dots:hover {
            color: var(--text-main);
            background: #f1f5f9;
        }
        .btn-card-dots::after { display: none; }

        /* Dishub Buttons */
        .btn-dishub-primary {
            background: var(--dishub-blue);
            color: #ffffff;
            font-weight: 600;
            border: none;
            border-radius: 10px;
            padding: 8px 16px;
            font-size: 0.82rem;
            box-shadow: 0 2px 8px rgba(29, 88, 216, 0.2);
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s ease;
            text-decoration: none;
        }
        .btn-dishub-primary:hover {
            background: #1545b3;
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(29, 88, 216, 0.3);
            transform: translateY(-1px);
        }

        .btn-dishub-secondary {
            background: #ffffff;
            border: 1px solid var(--card-bdr);
            color: var(--text-main);
            font-weight: 600;
            border-radius: 12px;
            padding: 9px 16px;
            font-size: 0.84rem;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s ease;
            text-decoration: none;
        }
        .btn-dishub-secondary:hover {
            background: #f8fafc;
            border-color: #cbd5e1;
            color: var(--dishub-royal);
        }

        /* ════════════════════════════════
           TOAST NOTIFICATIONS
        ════════════════════════════════ */
        #toast-container {
            position: fixed;
            top: 80px;
            right: 24px;
            z-index: 99999;
            display: flex;
            flex-direction: column;
            gap: 12px;
            pointer-events: none;
        }
        .toast-notif {
            pointer-events: all;
            min-width: 320px;
            max-width: 420px;
            background: #fff;
            border-radius: 16px;
            padding: 16px 18px 14px;
            display: flex;
            align-items: flex-start;
            gap: 14px;
            box-shadow: 0 8px 32px rgba(15,23,42,0.14), 0 2px 8px rgba(15,23,42,0.06);
            border-left: 4px solid transparent;
            position: relative;
            overflow: hidden;
            animation: toastSlideIn 0.45s cubic-bezier(0.34, 1.56, 0.64, 1) forwards;
            transform: translateX(120%);
            opacity: 0;
        }
        .toast-notif.toast-hiding {
            animation: toastSlideOut 0.35s ease-in forwards;
        }
        .toast-notif.toast-success { border-left-color: #10b981; }
        .toast-notif.toast-error   { border-left-color: #ef4444; }
        .toast-notif.toast-warning { border-left-color: #f59e0b; }

        .toast-icon-wrap {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 1.1rem;
            animation: iconBounce 0.5s 0.3s cubic-bezier(0.34, 1.56, 0.64, 1) both;
        }
        .toast-success .toast-icon-wrap { background: #ecfdf5; color: #10b981; }
        .toast-error   .toast-icon-wrap { background: #fef2f2; color: #ef4444; }
        .toast-warning .toast-icon-wrap { background: #fffbeb; color: #f59e0b; }

        .toast-body { flex: 1; min-width: 0; }
        .toast-title {
            font-size: 0.82rem;
            font-weight: 700;
            color: var(--text-main);
            margin: 0 0 2px;
            letter-spacing: -0.01em;
        }
        .toast-msg {
            font-size: 0.79rem;
            color: var(--text-muted);
            margin: 0;
            line-height: 1.45;
        }
        .toast-close {
            background: none;
            border: none;
            padding: 2px 4px;
            cursor: pointer;
            color: var(--text-light);
            font-size: 0.9rem;
            line-height: 1;
            border-radius: 6px;
            transition: background 0.15s, color 0.15s;
            flex-shrink: 0;
            margin-top: -2px;
        }
        .toast-close:hover { background: #f1f5f9; color: var(--text-muted); }

        /* Progress bar */
        .toast-progress {
            position: absolute;
            bottom: 0;
            left: 0;
            height: 3px;
            border-radius: 0 0 0 12px;
            animation: toastProgress 4s linear forwards;
        }
        .toast-success .toast-progress { background: #10b981; }
        .toast-error   .toast-progress { background: #ef4444; }
        .toast-warning .toast-progress { background: #f59e0b; }

        @keyframes toastSlideIn {
            to { transform: translateX(0); opacity: 1; }
        }
        @keyframes toastSlideOut {
            from { transform: translateX(0); opacity: 1; max-height: 120px; margin-bottom: 0; }
            to   { transform: translateX(120%); opacity: 0; max-height: 0; padding: 0; }
        }
        @keyframes iconBounce {
            0%   { transform: scale(0.5); }
            60%  { transform: scale(1.15); }
            100% { transform: scale(1); }
        }
        @keyframes toastProgress {
            from { width: 100%; }
            to   { width: 0%; }
        }

        /* Delete-specific toast */
        .toast-delete { border-left-color: #ef4444; }
        .toast-delete .toast-icon-wrap {
            background: #fef2f2;
            color: #ef4444;
            animation: trashShake 0.5s 0.2s ease both;
        }
        .toast-delete .toast-progress { background: #ef4444; }
        @keyframes trashShake {
            0%   { transform: rotate(0deg) scale(0.8); }
            20%  { transform: rotate(-12deg) scale(1.1); }
            40%  { transform: rotate(10deg) scale(1.1); }
            60%  { transform: rotate(-6deg); }
            80%  { transform: rotate(4deg); }
            100% { transform: rotate(0deg) scale(1); }
        }

        /* Row collapse animation when deleting */
        .row-deleting {
            animation: rowCollapse 0.4s ease-in forwards;
            overflow: hidden;
            pointer-events: none;
        }
        @keyframes rowCollapse {
            0%   { opacity: 1; transform: scaleY(1) translateX(0); max-height: 120px; }
            30%  { background: #fef2f2; transform: translateX(6px); }
            70%  { opacity: 0.4; transform: translateX(-4px) scaleY(0.8); }
            100% { opacity: 0; transform: scaleY(0); max-height: 0; padding: 0; }
        }

        /* Delete button loading state */
        .btn-deleting {
            position: relative;
            pointer-events: none;
            opacity: 0.75;
        }
        .btn-deleting::after {
            content: '';
            display: inline-block;
            width: 14px;
            height: 14px;
            border: 2px solid rgba(255,255,255,0.4);
            border-top-color: #fff;
            border-radius: 50%;
            animation: btnSpin 0.6s linear infinite;
            margin-left: 8px;
            vertical-align: middle;
        }
        @keyframes btnSpin {
            to { transform: rotate(360deg); }
        }

        /* ══════════════════════════════════════════════════════
           PAGE LOADER (CLEAN & INTEGRATED DISHUB THEME)
        ══════════════════════════════════════════════════════ */
        .page-loader {
            position: fixed;
            inset: 0;
            background: #f8fafc; /* Menyatu 100% dengan background halaman */
            z-index: 999999;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: opacity 0.35s ease, visibility 0.35s ease;
        }
        .page-loader.fade-out {
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
        }
        .loader-top-line {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: #e2e8f0;
            overflow: hidden;
        }
        .loader-top-line::after {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            height: 100%;
            width: 30%;
            background: #1d58d8; /* var(--dishub-blue) */
            animation: topBarSlide 1.2s ease-in-out infinite;
        }
        .loader-body-content {
            text-align: center;
            padding: 20px;
        }
        .loader-brand-img {
            width: 64px;
            height: 64px;
            object-fit: contain;
            margin-bottom: 14px;
            filter: drop-shadow(0 2px 6px rgba(15, 23, 42, 0.08));
        }
        .loader-title-text {
            font-family: var(--font-main);
            font-size: 1.5rem;
            font-weight: 800;
            color: #0b1f44; /* var(--dishub-navy) */
            letter-spacing: 0.12em;
            margin: 0;
            line-height: 1.2;
        }
        .loader-desc-text {
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 0.08em;
            color: #64748b; /* var(--text-muted) */
            text-transform: uppercase;
            margin: 6px 0 0;
        }
        .loader-progress-bar {
            width: 140px;
            height: 4px;
            background: #e2e8f0;
            border-radius: 999px;
            overflow: hidden;
            position: relative;
            margin: 18px auto 0;
        }
        .loader-progress-fill {
            position: absolute;
            top: 0;
            left: 0;
            height: 100%;
            width: 40%;
            background: #1d58d8; /* var(--dishub-blue) */
            border-radius: 999px;
            animation: barRun 1.2s ease-in-out infinite;
        }
        @keyframes barRun {
            0% { left: -40%; width: 35%; }
            50% { left: 35%; width: 50%; }
            100% { left: 105%; width: 35%; }
        }
        @keyframes topBarSlide {
            0% { transform: translateX(-100%); }
            100% { transform: translateX(350%); }
        }

        /* ══════════════════════════════════════════════════════
           COMPREHENSIVE RESPONSIVE DESIGN SYSTEM (HP & TABLET)
        ══════════════════════════════════════════════════════ */

        /* Smooth touch scrolling & mobile optimizations */
        .table-responsive {
            -webkit-overflow-scrolling: touch;
            position: relative;
        }

        /* Responsive Navigation Tabs (Horizontal Scroll on Mobile/Tablet) */
        .nav-tabs {
            flex-wrap: nowrap !important;
            overflow-x: auto !important;
            overflow-y: hidden !important;
            -webkit-overflow-scrolling: touch;
            white-space: nowrap;
            border-bottom: 1px solid var(--card-bdr) !important;
            scrollbar-width: none;
            -ms-overflow-style: none;
        }
        .nav-tabs::-webkit-scrollbar {
            display: none;
        }
        .nav-tabs .nav-item {
            flex-shrink: 0 !important;
        }

        /* Mobile Sidebar Close Button */
        .btn-close-sidebar {
            display: none;
            background: #f1f5f9;
            border: none;
            width: 32px;
            height: 32px;
            border-radius: 8px;
            align-items: center;
            justify-content: center;
            color: #64748b;
            font-size: 0.9rem;
            cursor: pointer;
            transition: all 0.2s ease;
            flex-shrink: 0;
        }
        .btn-close-sidebar:hover {
            background: #fee2e2;
            color: #ef4444;
        }

        /* Chart container overflow guard */
        .apexcharts-canvas,
        [id^="chart"] {
            max-width: 100% !important;
            min-width: 0 !important;
        }

        /* ─── Tablet & Below (<= 991.98px) ─── */
        @media (max-width: 991.98px) {
            .sidebar {
                width: min(280px, 86vw);
                transform: translateX(-100%);
                box-shadow: 12px 0 32px rgba(15, 23, 42, 0.18);
                z-index: 1060;
            }
            .sidebar.open {
                transform: translateX(0);
            }
            .sidebar-overlay.open {
                display: block;
            }
            .btn-close-sidebar {
                display: inline-flex;
            }

            .main-wrap {
                margin-left: 0;
            }

            .btn-toggle-sidebar {
                display: inline-flex;
            }

            .topbar {
                padding: 0 16px;
                height: 58px;
                gap: 12px;
            }

            .topbar-left {
                flex: 1;
                min-width: 0;
            }

            .topbar-search {
                width: 100%;
                max-width: 260px;
            }
            .topbar-search input {
                height: 38px;
                font-size: 0.8rem;
                padding: 6px 14px 6px 36px;
            }
            .topbar-search .search-icon {
                left: 12px;
                font-size: 0.85rem;
            }

            .topbar-right {
                flex-shrink: 0;
                gap: 8px;
            }

            .content {
                padding: 20px 16px 40px;
            }
        }

        /* ─── Mobile Devices (<= 767.98px) ─── */
        @media (max-width: 767.98px) {
            body {
                font-size: 0.8rem;
            }

            .page-header-wrap {
                margin-bottom: 1.1rem;
                gap: 0.75rem;
            }
            .page-title {
                font-size: 1.15rem;
            }
            .page-desc {
                font-size: 0.74rem;
            }

            /* Responsive Topbar on Phones */
            .topbar {
                padding: 0 12px;
                height: 56px;
                gap: 8px;
            }
            .topbar-search {
                max-width: 190px;
                transition: max-width 0.25s ease;
            }
            .topbar-search:focus-within {
                max-width: 260px;
            }
            .topbar-search input {
                height: 36px;
                font-size: 0.76rem;
                padding: 6px 28px 6px 32px;
                border-radius: 10px;
            }
            .topbar-search .search-icon {
                left: 10px;
                font-size: 0.8rem;
            }

            .topbar-user-pill {
                padding: 3px 6px;
                border-radius: 999px;
            }
            .user-avatar-circle {
                width: 32px;
                height: 32px;
                font-size: 0.8rem;
            }

            .content {
                padding: 16px 12px 36px;
            }

            /* Card adjustments */
            .card-pju {
                border-radius: 12px;
            }
            .card-pju-header {
                padding: 14px 16px 12px;
                flex-wrap: wrap;
                gap: 8px;
            }
            .card-pju-title {
                font-size: 0.88rem;
            }
            .card-pju-body {
                padding: 16px;
            }

            /* Metric / Stat Card typography */
            .stat-card-number {
                font-size: 1.6rem !important;
            }
            .stat-card-title {
                font-size: 0.76rem !important;
            }

            /* Table refinements for touchscreens */
            .table th, .table td,
            .modern-table th, .modern-table td {
                padding: 0.55rem 0.65rem !important;
                font-size: 0.76rem !important;
                white-space: nowrap;
            }
            .table .btn,
            .modern-table .btn {
                padding: 0.28rem 0.55rem !important;
                font-size: 0.72rem !important;
                border-radius: 6px !important;
            }

            /* Action buttons wrap smoothly */
            .page-header-wrap > div:last-child {
                display: flex;
                flex-wrap: wrap;
                gap: 0.4rem;
                width: 100%;
            }
            .page-header-wrap > div:last-child .btn {
                flex: 1 1 auto;
                justify-content: center;
            }
        }

        /* ─── Extra Small Phones (<= 480px) ─── */
        @media (max-width: 480px) {
            .topbar {
                padding: 0 10px;
                height: 52px;
                gap: 6px;
            }
            .btn-toggle-sidebar {
                width: 34px;
                height: 34px;
                border-radius: 8px;
                font-size: 0.95rem;
            }
            .topbar-search {
                max-width: 145px;
                transition: max-width 0.25s ease;
            }
            .topbar-search:focus-within {
                max-width: 220px;
            }
            .topbar-search input {
                height: 34px;
                font-size: 0.72rem;
                padding-left: 28px;
                padding-right: 26px;
            }
            .topbar-search .search-icon {
                left: 9px;
                font-size: 0.75rem;
            }

            .content {
                padding: 12px 10px 30px;
            }

            /* Toast full width on mobile */
            #toast-container {
                top: 60px !important;
                left: 10px !important;
                right: 10px !important;
                width: calc(100% - 20px) !important;
            }
            .toast-notif {
                min-width: 100% !important;
                max-width: 100% !important;
                width: 100% !important;
                border-radius: 12px !important;
                padding: 12px 14px !important;
            }

            /* Modals fit small screens */
            .modal-dialog {
                margin: 0.5rem !important;
                max-width: calc(100% - 1rem) !important;
            }
            .modal-content {
                border-radius: 14px !important;
            }
            .modal-body {
                padding: 1rem !important;
            }
            .modal-footer {
                padding: 0.75rem 1rem !important;
                flex-wrap: wrap;
                gap: 0.5rem;
            }
            .modal-footer .btn {
                flex: 1 1 100%;
            }
        }

        /* ─── Media Print (Browser Print / Cetak Dokumen) ─── */
        @media print {
            .sidebar,
            .topbar,
            .sidebar-overlay,
            #page-loader,
            #toast-container,
            .d-print-none,
            .page-header-wrap .btn,
            .page-header-wrap a.btn,
            .nav-tabs,
            form#filterForm,
            form[method="GET"],
            .pagination,
            .dataTables_paginate,
            .btn-toggle-sidebar {
                display: none !important;
            }

            body {
                background: #ffffff !important;
                color: #000000 !important;
                font-size: 12px !important;
            }

            .main-wrap {
                margin-left: 0 !important;
                padding: 0 !important;
            }

            .content {
                padding: 0 !important;
                margin: 0 !important;
            }

            .card {
                box-shadow: none !important;
                border: 1px solid #e2e8f0 !important;
                break-inside: avoid;
            }

            .card-pju {
                box-shadow: none !important;
                border: 1px solid #ddd !important;
            }

            .table {
                width: 100% !important;
                color: #000 !important;
            }

            .table th, .table td {
                border-color: #000 !important;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    
    <div id="page-loader" class="page-loader">
        <div class="loader-top-line"></div>
        <div class="loader-body-content">
            <img src="{{ asset('images/Logo Dishub Kota Cirebon.png') }}" alt="Logo Dishub Kota Cirebon" class="loader-brand-img">
            <h2 class="loader-title-text">LENTERA</h2>
            <p class="loader-desc-text">UPT PJU DISHUB KOTA CIREBON</p>
            <div class="loader-progress-bar">
                <div class="loader-progress-fill"></div>
            </div>
        </div>
    </div>

    
    @if(Auth::check() && Auth::user()->isTeknisi())
        @include('partials.petugas.sidebar')
    @elseif(Auth::check() && Auth::user()->isKepalaUpt())
        @include('partials.kepala.sidebar')
    @else
        @include('partials.admin.sidebar')
    @endif

    
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    
    <div class="main-wrap">

        
        @include('partials.admin.navbar')

        
        <main class="content">

            
            @if(session('success') || session('deleted') || session('error') || $errors->any())
            <div id="toast-container">
                @if(session('success'))
                <div class="toast-notif toast-success" role="alert">
                    <div class="toast-icon-wrap"><i class="bi bi-check-lg"></i></div>
                    <div class="toast-body">
                        <p class="toast-title">Berhasil!</p>
                        <p class="toast-msg">{{ session('success') }}</p>
                    </div>
                    <button class="toast-close" onclick="dismissToast(this)"><i class="bi bi-x"></i></button>
                    <div class="toast-progress"></div>
                </div>
                @endif
                @if(session('deleted'))
                <div class="toast-notif toast-delete" role="alert">
                    <div class="toast-icon-wrap"><i class="bi bi-trash3-fill"></i></div>
                    <div class="toast-body">
                        <p class="toast-title">Data Dihapus</p>
                        <p class="toast-msg">{{ session('deleted') }}</p>
                    </div>
                    <button class="toast-close" onclick="dismissToast(this)"><i class="bi bi-x"></i></button>
                    <div class="toast-progress"></div>
                </div>
                @endif
                @if(session('error'))
                <div class="toast-notif toast-error" role="alert">
                    <div class="toast-icon-wrap"><i class="bi bi-x-lg"></i></div>
                    <div class="toast-body">
                        <p class="toast-title">Terjadi Kesalahan</p>
                        <p class="toast-msg">{{ session('error') }}</p>
                    </div>
                    <button class="toast-close" onclick="dismissToast(this)"><i class="bi bi-x"></i></button>
                    <div class="toast-progress" style="background:#ef4444"></div>
                </div>
                @endif
                @if($errors->any())
                <div class="toast-notif toast-error" role="alert">
                    <div class="toast-icon-wrap"><i class="bi bi-exclamation-triangle"></i></div>
                    <div class="toast-body">
                        <p class="toast-title">Terdapat Kesalahan</p>
                        <p class="toast-msg">{{ implode(' · ', $errors->all()) }}</p>
                    </div>
                    <button class="toast-close" onclick="dismissToast(this)"><i class="bi bi-x"></i></button>
                    <div class="toast-progress" style="background:#ef4444"></div>
                </div>
                @endif
            </div>
            @endif

            @yield('content')
        </main>

        
        @include('partials.admin.footer')

    </div>

    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Page loader dismiss with comfortable presentation duration
        (function() {
            const loader = document.getElementById('page-loader');
            if (!loader) return;

            const startTime = Date.now();
            const minDisplayTime = 1200; // 1.2 detik agar tulisan LENTERA dan logo terbaca jelas & nyaman

            function dismissLoader() {
                if (loader.classList.contains('fade-out')) return;
                const elapsed = Date.now() - startTime;
                const remaining = Math.max(0, minDisplayTime - elapsed);

                setTimeout(() => {
                    loader.classList.add('fade-out');
                    setTimeout(() => {
                        loader.style.display = 'none';
                    }, 350);
                }, remaining);
            }

            if (document.readyState === 'complete') {
                dismissLoader();
            } else {
                window.addEventListener('load', dismissLoader);
                setTimeout(dismissLoader, 2500);
            }

            window.previewLoader = function(durationMs = 2500) {
                loader.style.display = 'flex';
                loader.classList.remove('fade-out');
                setTimeout(() => {
                    loader.classList.add('fade-out');
                    setTimeout(() => { loader.style.display = 'none'; }, 350);
                }, durationMs);
            };
        })();

        // Sidebar Toggle for Mobile & Tablet
        const sidebar   = document.getElementById('sidebar');
        const overlay   = document.getElementById('sidebarOverlay');
        const btnToggle = document.getElementById('btnToggleSidebar');

        if (sidebar && overlay) {
            function openSidebar() {
                sidebar.classList.add('open');
                overlay.classList.add('open');
                if (window.innerWidth < 992) {
                    document.body.style.overflow = 'hidden';
                }
            }
            function closeSidebar() {
                sidebar.classList.remove('open');
                overlay.classList.remove('open');
                document.body.style.overflow = '';
            }

            if (btnToggle) {
                btnToggle.addEventListener('click', (e) => {
                    e.stopPropagation();
                    sidebar.classList.contains('open') ? closeSidebar() : openSidebar();
                });
            }

            // Mobile close button inside sidebar header
            const btnClose = document.getElementById('btnCloseSidebar') || document.getElementById('btnCloseSidebarPetugas');
            if (btnClose) {
                btnClose.addEventListener('click', (e) => {
                    e.stopPropagation();
                    closeSidebar();
                });
            }

            overlay.addEventListener('click', closeSidebar);

            // Close on Escape key
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && sidebar.classList.contains('open')) {
                    closeSidebar();
                }
            });

            // Auto-close sidebar on mobile when navigating links
            sidebar.querySelectorAll('.sb-link:not([data-bs-toggle]), .sb-sub-link').forEach(link => {
                link.addEventListener('click', () => {
                    if (window.innerWidth < 992) {
                        closeSidebar();
                    }
                });
            });
        }
    </script>

    <script>
        // ── Toast Notification System ──
        function dismissToast(btn) {
            const toast = btn.closest('.toast-notif');
            if (!toast) return;
            toast.classList.add('toast-hiding');
            toast.addEventListener('animationend', () => toast.remove(), { once: true });
        }

        // Auto-dismiss semua toast setelah 4 detik
        document.querySelectorAll('.toast-notif').forEach(function(toast) {
            setTimeout(function() {
                if (toast.isConnected) {
                    toast.classList.add('toast-hiding');
                    toast.addEventListener('animationend', () => toast.remove(), { once: true });
                }
            }, 4200);
        });
    </script>

    
    
    
    <div class="modal fade" id="modalExportPreview" tabindex="-1" aria-labelledby="modalExportPreviewLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content border-0 shadow-lg rounded-4">
                <div class="modal-header border-bottom py-3 px-4 bg-light-subtle d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center gap-3">
                        <div class="p-2 rounded-3 bg-success-subtle text-success d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                            <i class="bi bi-file-earmark-spreadsheet-fill fs-4"></i>
                        </div>
                        <div>
                            <div class="d-flex align-items-center gap-2">
                                <h5 class="modal-title fw-bold text-dark mb-0" id="exportPreviewTitle">Pratinjau Ekspor Excel</h5>
                                <span class="badge bg-success-subtle text-success border border-success-subtle small fw-semibold">.XLSX</span>
                            </div>
                            <small class="text-muted" id="exportPreviewSubtitle">Tinjau susunan kolom dan sampel data sebelum mengunduh berkas</small>
                        </div>
                    </div>
                    <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                
                <div class="modal-body p-4">
                    
                    <div id="exportPreviewLoading" class="text-center py-5">
                        <div class="spinner-border text-success mb-3" style="width: 2.5rem; height: 2.5rem;" role="status">
                            <span class="visually-hidden">Memuat...</span>
                        </div>
                        <h6 class="fw-bold text-dark mb-1">Menyiapkan Pratinjau Lembar Kerja...</h6>
                        <p class="text-muted small mb-0">Mengambil sampel data dan memeriksa susunan kolom ekspor.</p>
                    </div>

                    
                    <div id="exportPreviewError" class="d-none text-center py-5">
                        <div class="p-3 rounded-circle bg-danger-subtle text-danger d-inline-flex mb-3">
                            <i class="bi bi-exclamation-triangle-fill fs-2"></i>
                        </div>
                        <h6 class="fw-bold text-dark mb-1">Gagal Memuat Pratinjau</h6>
                        <p class="text-muted small mb-3" id="exportPreviewErrorMessage">Terjadi kendala saat membaca data.</p>
                        <p class="small text-secondary mb-0">Anda tetap dapat langsung mengunduh berkas menggunakan tombol di bawah.</p>
                    </div>

                    
                    <div id="exportPreviewContent" class="d-none">
                        
                        <div class="row g-3 mb-3">
                            <div class="col-sm-4 col-12">
                                <div class="p-3 rounded-3 bg-light border d-flex align-items-center gap-3">
                                    <div class="p-2 rounded-2 bg-primary-subtle text-primary">
                                        <i class="bi bi-table fs-5"></i>
                                    </div>
                                    <div>
                                        <div class="text-muted small fw-medium" style="font-size: 0.72rem;">TOTAL DATA TERFILTER</div>
                                        <div class="fw-bold text-dark fs-6" id="exportPreviewTotal">0 Baris Data</div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-5 col-12">
                                <div class="p-3 rounded-3 bg-light border d-flex align-items-center gap-3">
                                    <div class="p-2 rounded-2 bg-warning-subtle text-warning">
                                        <i class="bi bi-funnel-fill fs-5"></i>
                                    </div>
                                    <div class="overflow-hidden">
                                        <div class="text-muted small fw-medium" style="font-size: 0.72rem;">FILTER AKTIF</div>
                                        <div class="fw-bold text-dark small text-truncate" id="exportPreviewFilter" title="">Semua Data</div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-3 col-12">
                                <div class="p-3 rounded-3 bg-light border d-flex align-items-center gap-3">
                                    <div class="p-2 rounded-2 bg-success-subtle text-success">
                                        <i class="bi bi-file-earmark-check-fill fs-5"></i>
                                    </div>
                                    <div>
                                        <div class="text-muted small fw-medium" style="font-size: 0.72rem;">FORMAT BERKAS</div>
                                        <div class="fw-bold text-dark fs-6">Excel (.xlsx)</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        
                        <div class="border rounded-3 overflow-hidden shadow-sm bg-white mb-2">
                            <div class="text-white px-3 py-2 small d-flex align-items-center justify-content-between" style="background-color: #1e3a8a !important;">
                                <div class="d-flex align-items-center gap-2">
                                    <i class="bi bi-file-earmark-ruled me-1 text-info"></i>
                                    <span class="fw-bold text-light" id="exportPreviewSheetName">Data Ekspor Excel</span>
                                </div>
                                <span class="badge bg-white text-dark small fw-semibold">Pratinjau Sampel Baris Teratas</span>
                            </div>
                            
                            <div class="table-responsive" style="max-height: 380px;">
                                <table class="table table-bordered table-hover mb-0 align-middle small" style="font-size: 0.8rem;">
                                    <thead class="sticky-top border-bottom" id="exportPreviewThead">
                                        
                                    </thead>
                                    <tbody id="exportPreviewTbody">
                                        
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mt-2 px-1">
                            <small class="text-muted fst-italic">
                                <i class="bi bi-info-circle me-1 text-primary"></i>
                                Pratinjau di atas menampilkan format dan baris sampel pertama. Seluruh baris data yang terfilter akan termuat lengkap saat berkas diunduh.
                            </small>
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-top py-3 px-4 bg-light-subtle d-flex flex-column flex-sm-row justify-content-between gap-2">
                    <button type="button" class="btn btn-outline-secondary px-4 w-100 w-sm-auto" data-bs-dismiss="modal">
                        <i class="bi bi-x-lg me-1"></i> Batal / Tutup
                    </button>
                    <a id="btnExportConfirmDownload" href="#" class="btn btn-success px-4 fw-semibold w-100 w-sm-auto shadow-sm direct-download">
                        <i class="bi bi-cloud-arrow-down-fill me-1"></i> Unduh File Excel (.xlsx)
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script>
        // ── Universal Export Preview System ──
        function openExportPreview(exportUrl) {
            const modalEl = document.getElementById('modalExportPreview');
            if (!modalEl) {
                window.location.href = exportUrl;
                return;
            }
            const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
            
            // Elements
            const loadingEl = document.getElementById('exportPreviewLoading');
            const errorEl = document.getElementById('exportPreviewError');
            const contentEl = document.getElementById('exportPreviewContent');
            const titleEl = document.getElementById('exportPreviewTitle');
            const totalEl = document.getElementById('exportPreviewTotal');
            const filterEl = document.getElementById('exportPreviewFilter');
            const theadEl = document.getElementById('exportPreviewThead');
            const tbodyEl = document.getElementById('exportPreviewTbody');
            const sheetNameEl = document.getElementById('exportPreviewSheetName');
            const btnDownload = document.getElementById('btnExportConfirmDownload');
            
            // Set Loading state
            loadingEl.classList.remove('d-none');
            errorEl.classList.add('d-none');
            contentEl.classList.add('d-none');
            btnDownload.href = exportUrl;
            
            modal.show();
            
            // Fetch preview data from preview endpoint
            const previewUrl = "{{ route('upt.data.preview') }}?url=" + encodeURIComponent(exportUrl);
            
            fetch(previewUrl)
                .then(response => {
                    if (!response.ok) throw new Error('Status respon server: ' + response.status);
                    return response.json();
                })
                .then(data => {
                    loadingEl.classList.add('d-none');
                    contentEl.classList.remove('d-none');
                    
                    titleEl.textContent = data.title || 'Pratinjau Ekspor Excel';
                    sheetNameEl.textContent = data.title || 'Data Ekspor Excel';
                    totalEl.textContent = (data.total_records !== undefined ? Number(data.total_records).toLocaleString('id-ID') : 0) + ' Baris Data';
                    filterEl.textContent = data.filter_info || 'Semua Data';
                    filterEl.title = data.filter_info || '';
                    
                    // Render Table Headers
                    theadEl.innerHTML = '';
                    const trHead = document.createElement('tr');
                    (data.headers || []).forEach(headerText => {
                        const th = document.createElement('th');
                        th.className = 'text-nowrap py-2 px-3 fw-bold';
                        th.style.backgroundColor = '#1E3A8A';
                        th.style.color = '#FFFFFF';
                        th.textContent = headerText;
                        trHead.appendChild(th);
                    });
                    theadEl.appendChild(trHead);
                    
                    // Render Table Body
                    tbodyEl.innerHTML = '';
                    if (data.rows && data.rows.length > 0) {
                        data.rows.forEach((row, rIdx) => {
                            const tr = document.createElement('tr');
                            if (rIdx % 2 === 1) {
                                tr.style.backgroundColor = '#F8FAFC';
                            }
                            row.forEach(val => {
                                const td = document.createElement('td');
                                td.className = 'text-nowrap py-2 px-3';
                                td.textContent = (val !== null && val !== undefined) ? val : '-';
                                tr.appendChild(td);
                            });
                            tbodyEl.appendChild(tr);
                        });
                    } else {
                        const colCount = data.headers ? data.headers.length : 1;
                        tbodyEl.innerHTML = `<tr><td colspan="${colCount}" class="text-center py-4 text-muted"><i class="bi bi-inbox me-1"></i> Tidak ada baris data untuk kriteria filter ini</td></tr>`;
                    }
                    
                    btnDownload.href = exportUrl;
                })
                .catch(err => {
                    loadingEl.classList.add('d-none');
                    errorEl.classList.remove('d-none');
                    document.getElementById('exportPreviewErrorMessage').textContent = err.message || 'Gagal memuat pratinjau data.';
                    btnDownload.href = exportUrl;
                });
        }

        // Global click delegator: Intercept all export excel buttons on admin pages
        document.addEventListener('click', function(e) {
            const exportBtn = e.target.closest('a[href*="/data/"][href*="/export"]');
            if (exportBtn && !exportBtn.classList.contains('direct-download')) {
                e.preventDefault();
                openExportPreview(exportBtn.href);
            }
        });
    </script>

    @stack('scripts')
</body>
</html>
