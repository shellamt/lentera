<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'UPT PJU Kota Cirebon') - Dinas Perhubungan Kota Cirebon</title>
    <meta name="description" content="Layanan resmi Penerangan Jalan Umum (PJU) UPT Dinas Perhubungan Kota Cirebon. Pemeliharaan dan pelaporan lampu jalan terintegrasi untuk kenyamanan warga.">

    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Newsreader:ital,opsz,wght@1,6..72,400;1,6..72,500;1,6..72,600&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">

    <style>
        :root {
            --primary-blue: #1d58d8;
            --primary-blue-dark: #123fa3;
            --navy-dark: #0a1733;
            --slate-text: #1e293b;
            --muted-text: #64748b;
            --surface-bg: #ffffff;
            --surface-subtle: #f8fafc;
            --border-light: #e2e8f0;
            --pill-radius: 9999px;
            --card-radius: 22px;
        }

        * { box-sizing: border-box; }

        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            color: var(--slate-text);
            background-color: var(--surface-bg);
            line-height: 1.6;
            margin: 0;
            padding: 0;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
        }

        /* Serif Italic Accent Class (Sesuai Referensi) */
        .font-serif-italic {
            font-family: 'Newsreader', Georgia, serif;
            font-style: italic;
            font-weight: 500;
        }

        /* Header & Navbar */
        .site-header {
            background-color: var(--primary-blue);
            border-bottom: 1px solid rgba(255, 255, 255, 0.12);
            position: sticky;
            top: 0;
            z-index: 1040;
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            transition: all 0.3s ease;
        }

        .site-nav-link {
            color: rgba(255, 255, 255, 0.85);
            font-size: 0.9rem;
            font-weight: 500;
            text-decoration: none;
            padding: 0.5rem 0.9rem;
            border-radius: var(--pill-radius);
            transition: all 0.2s ease;
        }

        .site-nav-link:hover,
        .site-nav-link.active {
            color: #ffffff;
            background: rgba(255, 255, 255, 0.12);
        }

        .btn-header-action {
            background: rgba(255, 255, 255, 0.15);
            color: #ffffff;
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: var(--pill-radius);
            font-size: 0.85rem;
            font-weight: 600;
            padding: 0.5rem 1.25rem;
            text-decoration: none;
            backdrop-filter: blur(8px);
            transition: all 0.2s ease;
        }

        .btn-header-action:hover {
            background: #ffffff;
            color: var(--primary-blue);
            border-color: #ffffff;
        }

        /* Mobile Offcanvas Sidebar */
        .mobile-offcanvas-sidebar {
            width: 320px !important;
            max-width: 85vw;
            background-color: #ffffff;
            box-shadow: -4px 0 25px rgba(0, 0, 0, 0.15);
        }

        .mobile-sidebar-link {
            display: flex;
            align-items: center;
            padding: 0.65rem 1rem;
            color: #334155;
            text-decoration: none;
            font-size: 0.92rem;
            font-weight: 500;
            border-radius: 10px;
            transition: all 0.2s ease;
        }

        .mobile-sidebar-link:hover {
            background-color: #f1f5f9;
            color: var(--primary-blue);
        }

        .mobile-sidebar-link.active {
            background-color: #eff6ff;
            color: var(--primary-blue);
            font-weight: 600;
        }

        .mobile-sidebar-contact {
            display: flex;
            align-items: center;
            gap: 0.85rem;
            padding: 0.65rem 0.85rem;
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            text-decoration: none;
            color: #1e293b;
            font-size: 0.88rem;
            transition: all 0.2s ease;
        }

        .mobile-sidebar-contact:hover {
            background-color: #f1f5f9;
            border-color: #cbd5e1;
        }

        /* Hero Section dengan Real Image Background & Blue Translucent Scrim */
        .hero-canvas {
            position: relative;
            background-color: var(--primary-blue-dark);
            color: #ffffff;
            padding: 5rem 0 4.5rem;
            overflow: hidden;
        }

        .hero-bg-backdrop {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center 55%;
            z-index: 0;
            filter: brightness(0.92) contrast(1.05);
        }

        .hero-scrim-overlay {
            position: absolute;
            inset: 0;
            background: rgba(11, 31, 68, 0.88);
            z-index: 1;
        }

        .hero-content-z {
            position: relative;
            z-index: 2;
        }

        /* Subtle Frosted Badge Pill */
        .hero-pill-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.6rem;
            background: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.25);
            border-radius: var(--pill-radius);
            padding: 0.35rem 1.1rem;
            font-size: 0.82rem;
            font-weight: 600;
            color: #ffffff;
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
        }

        .hero-pill-badge .badge-dot {
            width: 7px;
            height: 7px;
            background-color: #ffffff;
            border-radius: 50%;
            display: inline-block;
        }

        /* Heading */
        .hero-headline {
            font-size: clamp(2.2rem, 4.5vw, 3.4rem);
            font-weight: 700;
            line-height: 1.18;
            letter-spacing: -0.02em;
            color: #ffffff;
            margin-bottom: 1.25rem;
        }

        .hero-subtext {
            font-size: 1.05rem;
            color: rgba(255, 255, 255, 0.88);
            max-width: 620px;
            line-height: 1.65;
            margin: 0 auto 2rem;
            font-weight: 400;
        }

        /* Primary Rounded Pill Button */
        .btn-pill-light {
            background: #ffffff;
            color: var(--primary-blue);
            border: none;
            border-radius: var(--pill-radius);
            padding: 0.75rem 1.75rem;
            font-size: 0.95rem;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            transition: all 0.2s ease;
        }

        .btn-pill-light:hover {
            background: #f8fafc;
            color: var(--primary-blue-dark);
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
        }

        .btn-pill-translucent {
            background: rgba(255, 255, 255, 0.12);
            color: #ffffff;
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: var(--pill-radius);
            padding: 0.75rem 1.75rem;
            font-size: 0.95rem;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            backdrop-filter: blur(8px);
            transition: all 0.2s ease;
        }

        .btn-pill-translucent:hover {
            background: rgba(255, 255, 255, 0.2);
            color: #ffffff;
            border-color: rgba(255, 255, 255, 0.5);
            transform: translateY(-2px);
        }

        /* Region / District Strip */
        .region-strip {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-wrap: wrap;
            gap: 1.5rem;
            padding: 1.5rem 0 0.5rem;
            color: rgba(255, 255, 255, 0.7);
            font-size: 0.85rem;
            font-weight: 500;
        }

        .region-item {
            opacity: 0.85;
            letter-spacing: 0.02em;
        }

        /* Hero Image Showcase Cards */
        .hero-photo-card {
            border-radius: var(--card-radius);
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 20px 40px -15px rgba(10, 23, 51, 0.25);
            background: #ffffff;
            height: 220px;
            position: relative;
        }

        .hero-photo-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* Section Styling */
        .section-white {
            background: #ffffff;
            padding: 5rem 0;
        }

        .section-subtle {
            background: var(--surface-subtle);
            padding: 5rem 0;
        }

        .section-heading {
            font-size: clamp(1.8rem, 3.2vw, 2.5rem);
            font-weight: 700;
            line-height: 1.25;
            color: var(--slate-text);
            letter-spacing: -0.02em;
        }

        .section-lead {
            font-size: 0.95rem;
            color: var(--muted-text);
            line-height: 1.7;
        }

        /* Featured Image with Overlaid Frosted Cards */
        .featured-banner-wrap {
            position: relative;
            border-radius: 26px;
            overflow: hidden;
            height: 440px;
            margin: 2.5rem 0 3rem;
            box-shadow: 0 16px 36px -12px rgba(15, 23, 42, 0.12);
        }

        .featured-banner-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .featured-overlay-scrim {
            position: absolute;
            inset: 0;
            background: rgba(15, 23, 42, 0.45);
        }

        .featured-floating-cards {
            position: absolute;
            bottom: 20px;
            left: 20px;
            right: 20px;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            z-index: 2;
        }

        .frosted-feature-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border: 1px solid rgba(255, 255, 255, 0.7);
            border-radius: 18px;
            padding: 1.25rem 1.4rem;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.08);
            transition: transform 0.2s ease;
        }

        .frosted-feature-card:hover {
            transform: translateY(-3px);
            background: #ffffff;
        }

        .frosted-card-icon {
            color: var(--primary-blue);
            font-size: 1.2rem;
            margin-bottom: 0.5rem;
            display: inline-block;
        }

        .frosted-card-title {
            font-size: 0.95rem;
            font-weight: 700;
            color: var(--slate-text);
            margin-bottom: 0.35rem;
        }

        .frosted-card-desc {
            font-size: 0.8rem;
            color: var(--muted-text);
            line-height: 1.5;
            margin: 0;
        }

        /* Minimal Statistics Bar */
        .stat-minimal-item {
            text-align: center;
        }

        .stat-minimal-number {
            font-size: 2.2rem;
            font-weight: 800;
            color: var(--slate-text);
            line-height: 1.1;
            letter-spacing: -0.02em;
        }

        .stat-minimal-label {
            font-size: 0.85rem;
            color: var(--muted-text);
            margin-top: 0.35rem;
            font-weight: 500;
        }

        /* Form Card */
        .clean-form-card {
            background: #ffffff;
            border-radius: 24px;
            border: 1px solid var(--border-light);
            box-shadow: 0 14px 35px -10px rgba(15, 23, 42, 0.07);
            padding: 2.5rem;
        }

        .form-control-clean,
        .form-select-clean {
            border: 1px solid #e2e8f0;
            background-color: #f8fafc;
            border-radius: 12px;
            padding: 0.75rem 1rem;
            font-size: 0.9rem;
            color: var(--slate-text);
            transition: all 0.2s ease;
        }

        .form-control-clean:focus,
        .form-select-clean:focus {
            background-color: #ffffff;
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 3px rgba(29, 88, 216, 0.12);
            outline: none;
        }

        .clean-form-label {
            font-size: 0.82rem;
            font-weight: 600;
            color: var(--slate-text);
            margin-bottom: 0.4rem;
        }

        /* Category Filter Pills */
        .tag-pill {
            display: inline-block;
            background: #f1f5f9;
            color: var(--slate-text);
            border: 1px solid #e2e8f0;
            border-radius: var(--pill-radius);
            padding: 0.4rem 1rem;
            font-size: 0.8rem;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .tag-pill:hover,
        .tag-pill.active {
            background: var(--primary-blue);
            color: #ffffff;
            border-color: var(--primary-blue);
        }

        /* Dark Footer */
        .site-footer {
            background-color: var(--navy-dark);
            color: #ffffff;
            padding: 4.5rem 0 2.5rem;
        }

        .footer-headline {
            font-size: clamp(1.8rem, 3.5vw, 2.6rem);
            font-weight: 700;
            color: #ffffff;
            text-align: center;
            margin-bottom: 3.5rem;
            letter-spacing: -0.02em;
        }

        .footer-link {
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            font-size: 0.85rem;
            transition: color 0.2s ease;
        }

        .footer-link:hover {
            color: #ffffff;
        }

        /* Floating WhatsApp Button (Clean & Minimal) */
        .floating-wa-clean {
            position: fixed;
            bottom: 24px;
            right: 24px;
            z-index: 1060;
            background: #ffffff;
            color: var(--primary-blue);
            border: 1px solid #e2e8f0;
            border-radius: var(--pill-radius);
            padding: 0.6rem 1.15rem;
            font-size: 0.85rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.15);
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .floating-wa-clean:hover {
            background: var(--primary-blue);
            color: #ffffff;
            border-color: var(--primary-blue);
            transform: translateY(-2px);
            box-shadow: 0 14px 30px -5px rgba(29, 88, 216, 0.3);
        }

        .wa-dot {
            width: 8px;
            height: 8px;
            background: #22c55e;
            border-radius: 50%;
            display: inline-block;
        }

        /* ══════════════════════════════════════════════════════
           RESPONSIVE BREAKPOINTS (HP & TABLET)
        ══════════════════════════════════════════════════════ */
        @media (max-width: 991.98px) {
            .featured-floating-cards {
                grid-template-columns: 1fr;
                position: relative;
                bottom: auto;
                left: auto;
                right: auto;
                padding: 1rem;
                background: #f8fafc;
            }
            .featured-banner-wrap {
                height: auto;
            }
            .featured-banner-wrap img {
                height: 260px;
            }
            .section-white,
            .section-subtle {
                padding: 3.5rem 0;
            }
        }

        @media (max-width: 767.98px) {
            .hero-canvas {
                padding: 3.5rem 0 2.5rem;
            }
            .hero-headline {
                font-size: clamp(1.65rem, 5.5vw, 2.3rem);
                line-height: 1.22;
                margin-bottom: 1rem;
            }
            .hero-subtext {
                font-size: 0.88rem;
                line-height: 1.6;
                margin-bottom: 1.5rem;
            }
            .hero-photo-card {
                height: 180px;
                border-radius: 16px;
            }
            .region-strip {
                gap: 0.5rem 0.8rem;
                font-size: 0.78rem;
                padding: 1rem 0 0.5rem;
            }
            .section-white,
            .section-subtle {
                padding: 3rem 0;
            }
            .section-heading {
                font-size: clamp(1.5rem, 4.5vw, 2rem);
            }
            .section-lead {
                font-size: 0.86rem;
            }
            .clean-form-card {
                padding: 1.5rem 1.25rem;
                border-radius: 18px;
            }
            .form-control-clean,
            .form-select-clean {
                font-size: 16px; /* Cegah auto-zoom di iOS */
                padding: 0.65rem 0.85rem;
            }
            .stat-minimal-number {
                font-size: 1.75rem;
            }
            .stat-minimal-label {
                font-size: 0.78rem;
            }
            .footer-headline {
                font-size: 1.65rem;
                margin-bottom: 2rem;
            }
            .site-footer {
                padding: 3rem 0 2rem;
            }
        }

        @media (max-width: 575.98px) {
            .public-logo-img {
                height: 28px !important;
            }
            .public-brand-title {
                font-size: 0.85rem !important;
            }
            .public-brand-sub {
                font-size: 0.65rem !important;
            }
            .hero-pill-badge {
                font-size: 0.72rem;
                padding: 0.3rem 0.8rem;
            }
            .btn-pill-light,
            .btn-pill-translucent {
                width: 100%;
                max-width: 300px;
                justify-content: center;
                padding: 0.65rem 1.25rem;
                font-size: 0.88rem;
            }
            .clean-form-card {
                padding: 1.25rem 1rem;
                border-radius: 14px;
            }
            .clean-form-card button[type="submit"] {
                width: 100%;
            }
            .floating-wa-clean {
                bottom: 16px;
                right: 16px;
                padding: 0.5rem 0.95rem;
                font-size: 0.76rem;
                border-radius: 999px;
            }
            .stat-minimal-number {
                font-size: 1.5rem;
            }
            .stat-minimal-label {
                font-size: 0.72rem;
            }
            .mobile-offcanvas-sidebar {
                width: min(300px, 86vw) !important;
            }
        }
    </style>
</head>
<body>

    
    @include('partials.warga.navbar')

    
    @if(session('success'))
        <div class="container mt-3">
            <div class="alert alert-light border border-primary border-opacity-25 rounded-4 shadow-sm py-3 px-4 d-flex align-items-center gap-3" role="alert">
                <i class="bi bi-check2-circle text-primary fs-4"></i>
                <div>
                    <strong class="d-block text-dark small">{{ session('success') }}</strong>
                </div>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        </div>
    @endif

    <main>
        @yield('content')
    </main>

    
    <a href="https://wa.me/6287883122358?text=Halo%20UPT%20PJU%20Kota%20Cirebon,%20saya%20ingin%20melaporkan%20kendala%20lampu%20penerangan%20jalan"
       target="_blank"
       class="floating-wa-clean"
       title="Kontak WhatsApp Siaga PJU">
        <span class="wa-dot"></span>
        <span>WhatsApp: <strong>0878-8312-2358</strong></span>
    </a>

    
    @include('partials.warga.footer')

    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>