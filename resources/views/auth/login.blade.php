<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Petugas – LENTERA PJU Dishub Kota Cirebon</title>
    <meta name="description" content="Portal login petugas UPT PJU dan Teknisi Dinas Perhubungan Kota Cirebon.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,300;0,14..32,400;0,14..32,500;0,14..32,600;0,14..32,700;0,14..32,800;0,14..32,900;1,14..32,400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --blue-deep:   #0d2d6e;
            --blue-brand:  #1a4db7;
            --blue-mid:    #1e56cc;
            --blue-light:  #3b82f6;
            --blue-pale:   #dbeafe;
            --gold:        #f5a623;
            --gold-light:  #fcd34d;
            --white:       #ffffff;
            --gray-50:     #f8fafc;
            --gray-100:    #f1f5f9;
            --gray-200:    #e2e8f0;
            --gray-400:    #94a3b8;
            --gray-500:    #64748b;
            --gray-700:    #334155;
            --gray-900:    #0f172a;
            --error:       #ef4444;
            --error-bg:    #fef2f2;
            --success:     #10b981;
            --success-bg:  #f0fdf4;
        }

        html, body {
            height: 100%;
            font-family: 'Inter', sans-serif;
            background: var(--gray-50);
        }

        /* ─── Page layout ─── */
        .page {
            display: flex;
            min-height: 100vh;
        }

        /* ══════════════════════════════
           LEFT – Form panel (white)
        ══════════════════════════════ */
        .left-panel {
            flex: 0 0 460px;
            width: 460px;
            background: var(--white);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 2.5rem 3rem;
            position: relative;
            z-index: 2;
            overflow-y: auto;
        }

        /* thin gold accent top bar */
        .left-panel::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 4px;
            background: var(--blue-brand);
        }

        /* Top brand row */
        .top-brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .top-brand img { height: 44px; width: auto; }
        .top-brand-sep {
            width: 1px; height: 36px;
            background: var(--gray-200);
        }
        .top-brand-text .agency {
            font-size: .65rem;
            font-weight: 600;
            color: var(--gray-400);
            letter-spacing: .08em;
            text-transform: uppercase;
            line-height: 1.3;
        }
        .top-brand-text .system {
            font-size: .82rem;
            font-weight: 700;
            color: var(--blue-brand);
            letter-spacing: .04em;
        }

        /* Form area */
        .form-area {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 2rem 0;
            max-width: 360px;
        }

        .form-headline {
            margin-bottom: 0.3rem;
        }
        .form-headline h1 {
            font-size: 1.75rem;
            font-weight: 800;
            color: var(--gray-900);
            line-height: 1.2;
        }
        .form-headline p {
            margin-top: .5rem;
            font-size: .875rem;
            color: var(--gray-500);
            line-height: 1.6;
        }

        /* Divider */
        .form-divider {
            height: 1px;
            background: var(--gray-200);
            margin: 1.5rem 0;
        }

        /* Alert */
        .alert {
            display: flex;
            align-items: flex-start;
            gap: 9px;
            padding: .8rem 1rem;
            border-radius: 8px;
            font-size: .84rem;
            margin-bottom: 1.25rem;
            animation: fadeSlide .3s ease;
        }
        .alert i { flex-shrink: 0; margin-top: 1px; font-size: 1rem; }
        .alert-error   { background: var(--error-bg);   border: 1px solid #fca5a5; color: #b91c1c; }
        .alert-success { background: var(--success-bg); border: 1px solid #6ee7b7; color: #065f46; }
        @keyframes fadeSlide {
            from { opacity: 0; transform: translateY(-6px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* Floating-label input */
        .field {
            position: relative;
            margin-bottom: 1.1rem;
        }
        .field label {
            position: absolute;
            top: 50%;
            left: 14px;
            transform: translateY(-50%);
            font-size: .88rem;
            color: var(--gray-400);
            pointer-events: none;
            transition: all .18s ease;
            background: var(--white);
            padding: 0 4px;
            letter-spacing: .01em;
        }
        .field input {
            width: 100%;
            padding: .85rem 2.8rem .85rem 14px;
            border: 1.5px solid var(--gray-200);
            border-radius: 8px;
            font-size: .95rem;
            font-family: inherit;
            color: var(--gray-900);
            outline: none;
            background: var(--white);
            transition: border-color .2s, box-shadow .2s;
        }
        .field input:focus,
        .field input:not(:placeholder-shown) {
            border-color: var(--blue-brand);
        }
        .field input:focus { box-shadow: 0 0 0 3px rgba(26,77,183,.12); }
        .field input:focus + label,
        .field input:not(:placeholder-shown) + label {
            top: 0;
            font-size: .72rem;
            color: var(--blue-brand);
            font-weight: 600;
        }
        .field input.is-invalid { border-color: var(--error); }
        .field input.is-invalid:focus { box-shadow: 0 0 0 3px rgba(239,68,68,.12); }

        /* Field icon */
        .field-icon {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--gray-400);
            font-size: 1rem;
            cursor: pointer;
            transition: color .2s;
            background: none;
            border: none;
            padding: 0;
        }
        .field-icon:hover { color: var(--blue-brand); }

        /* Submit */
        .btn-submit {
            width: 100%;
            padding: .9rem;
            background: var(--blue-brand);
            color: var(--white);
            border: none;
            border-radius: 8px;
            font-size: .95rem;
            font-weight: 700;
            font-family: inherit;
            cursor: pointer;
            letter-spacing: .02em;
            transition: background .2s, transform .15s, box-shadow .2s;
            box-shadow: 0 4px 14px rgba(26,77,183,.35);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        .btn-submit:hover {
            background: var(--blue-mid);
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(26,77,183,.45);
        }
        .btn-submit:active { transform: translateY(0); }
        .btn-submit:disabled { opacity: .65; cursor: not-allowed; transform: none; }

        .spinner {
            display: none;
            width: 17px; height: 17px;
            border: 2px solid rgba(255,255,255,.35);
            border-top-color: #fff;
            border-radius: 50%;
            animation: spin .7s linear infinite;
        }
        @keyframes spin { to { transform: rotate(360deg); } }

        /* Left footer */
        .left-footer {
            font-size: .72rem;
            color: var(--gray-400);
            line-height: 1.6;
        }

        /* ══════════════════════════════
           RIGHT – Decorative panel (blue)
        ══════════════════════════════ */
        .right-panel {
            flex: 1;
            position: relative;
            background: var(--blue-brand);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: flex-start;
            padding: 3.5rem 4rem;
            overflow: hidden;
        }

        /* Background circles */
        .rp-circle {
            position: absolute;
            border-radius: 50%;
            opacity: .12;
        }
        .rp-c1 { width: 560px; height: 560px; background: var(--white); top: -200px; right: -180px; }
        .rp-c2 { width: 320px; height: 320px; background: var(--white); bottom: -100px; left: -60px; }
        .rp-c3 { width: 180px; height: 180px; background: var(--gold); top: 55%; right: 8%; opacity: .18; }

        /* Wavy accent */
        .rp-wave {
            position: absolute;
            bottom: 0; left: 0; right: 0;
            height: 180px;
            opacity: .07;
        }

        /* Right content */
        .rp-content { position: relative; z-index: 2; max-width: 500px; }

        /* Headline */
        .rp-headline {
            font-size: clamp(2rem, 3.5vw, 3rem);
            font-weight: 900;
            color: var(--white);
            line-height: 1.12;
            letter-spacing: -.02em;
            margin-bottom: 1rem;
        }
        .rp-headline .gold-word { color: var(--gold-light); }

        /* Deskripsi Singkat */
        .rp-desc {
            color: rgba(255, 255, 255, 0.85);
            font-size: 0.95rem;
            line-height: 1.6;
            max-width: 420px;
            margin-bottom: 2.5rem;
        }

        /* Feature list Minimalis */
        .rp-features {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        .rp-feat {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 0.9rem;
            color: var(--white);
            font-weight: 500;
        }
        .rp-feat i {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 8px;
            font-size: 1rem;
            color: var(--gold-light);
            flex-shrink: 0;
        }

        /* ─── Responsive ─── */
        @media (max-width: 991.98px) {
            .left-panel {
                flex: 0 0 400px;
                width: 400px;
                padding: 2.2rem 2rem;
            }
            .rp-headline {
                font-size: 2.2rem;
            }
        }

        @media (max-width: 860px) {
            .page {
                flex-direction: column;
                min-height: 100vh;
            }
            .left-panel {
                flex: 1 0 auto;
                width: 100%;
                min-height: 100vh;
                padding: 2.5rem 2rem;
                justify-content: center;
                gap: 2rem;
            }
            .right-panel {
                display: none;
            }
        }

        @media (max-width: 480px) {
            .left-panel {
                padding: 2rem 1.25rem;
                gap: 1.5rem;
            }
            .top-brand img {
                height: 36px;
            }
            .top-brand-text .agency {
                font-size: 0.6rem;
            }
            .top-brand-text .system {
                font-size: 0.76rem;
            }
            .form-headline h1 {
                font-size: 1.5rem;
            }
            .form-headline p {
                font-size: 0.82rem;
            }
            .field input {
                font-size: 16px; /* Cegah auto-zoom di iOS */
                height: 48px;
            }
            .btn-submit {
                height: 46px;
                font-size: 0.92rem;
            }
            .left-footer {
                font-size: 0.72rem;
            }
        }
    </style>
</head>
<body>

<div class="page">
    <div class="left-panel">
        <div class="top-brand">
            <img src="{{ asset('images/Logo Kota Cirebon.png') }}"   alt="Logo Kota Cirebon">
            <img src="{{ asset('images/Logo Dishub Kota Cirebon.png') }}" alt="Logo Dishub Kota Cirebon">
            <div class="top-brand-sep"></div>
            <div class="top-brand-text">
                <div class="agency">Dinas Perhubungan</div>
                <div class="agency">Kota Cirebon</div>
                <div class="system">UPT Penerangan Jalan Umum</div>
            </div>
        </div>

        <div class="form-area">

            <div class="form-headline">
                <h1>Selamat Datang <br>Di LENTERA</h1>
                <p> UPT PJU Dinas Perhubungan Kota Cirebon.</p>
            </div>

            <div class="form-divider"></div>

            
            @if ($errors->any())
                <div class="alert alert-error" role="alert">
                    <i class="bi bi-exclamation-circle-fill"></i>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            @if (session('success'))
                <div class="alert alert-success" role="alert">
                    <i class="bi bi-check-circle-fill"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-error" role="alert">
                    <i class="bi bi-exclamation-circle-fill"></i>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST" id="loginForm" novalidate>
                @csrf

                <div class="field">
                    <input
                        type="text"
                        id="username"
                        name="username"
                        placeholder=" "
                        value="{{ old('username') }}"
                        class="{{ $errors->has('username') ? 'is-invalid' : '' }}"
                        autocomplete="username"
                        autofocus
                        required
                    >
                    <label for="username">Username</label>
                    <i class="bi bi-person field-icon" style="pointer-events:none"></i>
                </div>

                <div class="field">
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder=" "
                        class="{{ $errors->has('password') ? 'is-invalid' : '' }}"
                        autocomplete="current-password"
                        required
                    >
                    <label for="password">Password</label>
                    <button type="button" class="field-icon" id="togglePwd" aria-label="Tampilkan password">
                        <i class="bi bi-eye" id="eyeIcon"></i>
                    </button>
                </div>

                <button type="submit" id="btnSubmit" class="btn-submit">
                    <span class="spinner" id="spinner"></span>
                    <span id="btnText">Login</span>
                </button>
            </form>
        </div>

        <div class="left-footer">
            &copy; {{ date('Y') }} UPT Penerangan Jalan Umum Dinas Perhubungan Kota Cirebon
        </div>
    </div>

    <div class="right-panel">
        <div class="rp-circle rp-c1"></div>
        <div class="rp-circle rp-c2"></div>
        <div class="rp-circle rp-c3"></div>

        <svg class="rp-wave" viewBox="0 0 1440 180" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
            <path fill="white" d="M0,64L60,80C120,96,240,128,360,128C480,128,600,96,720,80C840,64,960,64,1080,74.7C1200,85,1320,107,1380,117.3L1440,128L1440,180L0,180Z"/>
        </svg>

        <div class="rp-content">
            <h2 class="rp-headline">
                Terangi<br>
                Kota <span class="gold-word">Cirebon.</span>
            </h2>

            <p class="rp-desc">
                Sistem pendukung kegiatan UPT PJU untuk membantu pengelolaan laporan gangguan dan pelaksanaan pekerjaan penerangan jalan.
            </p>
        </div>
    </div>
</div>

<script>
    document.querySelectorAll('.field input').forEach(function(input) {
        input.setAttribute('placeholder', ' ');
    });
    document.getElementById('togglePwd').addEventListener('click', function () {
        const pwd  = document.getElementById('password');
        const icon = document.getElementById('eyeIcon');
        if (pwd.type === 'password') {
            pwd.type = 'text';
            icon.classList.replace('bi-eye', 'bi-eye-slash');
        } else {
            pwd.type = 'password';
            icon.classList.replace('bi-eye-slash', 'bi-eye');
        }
    });

    // Submit loading state
    document.getElementById('loginForm').addEventListener('submit', function () {
        const btn     = document.getElementById('btnSubmit');
        const spinner = document.getElementById('spinner');
        const text    = document.getElementById('btnText');
        btn.disabled          = true;
        spinner.style.display = 'block';
        text.textContent      = 'Memproses...';
    });
</script>

</body>
</html>