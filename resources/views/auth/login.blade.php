
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#10243c">

    <title>SIDBROED | SMA Bruderan Purwokerto</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --navy: #10243c;
            --navy-light: #1a3656;
            --blue: #285e9c;
            --blue-light: #dce8f4;
            --ink: #1d2b3b;
            --muted: #778493;
            --line: #e4e8ed;
            --paper: #fbfcfd;
            --gold: #d9bc7d;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            color: var(--ink);
            background: var(--paper);
            min-height: 100vh;
        }

        /* =================================
           SPLASH SCREEN SIDBROED
        ================================= */

        .splash-screen {
            position: fixed;
            inset: 0;
            z-index: 99999;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            background:
                radial-gradient(ellipse at 50% 40%,
                    rgba(40, 80, 119, .65) 0%,
                    transparent 48%),
                linear-gradient(145deg, #091827, #10243c 55%, #081522);
            opacity: 1;
            visibility: visible;
            transition: opacity .8s ease, visibility .8s ease;
        }

        .splash-screen.hide {
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
        }

        .splash-glow {
            position: absolute;
            width: 440px;
            height: 440px;
            border-radius: 50%;
            background: rgba(217, 188, 125, .07);
            filter: blur(75px);
            animation: glowPulse 3s ease-in-out infinite alternate;
        }

        .splash-content {
            position: relative;
            z-index: 2;
            display: flex;
            align-items: center;
            flex-direction: column;
            text-align: center;
            padding: 25px;
        }

        .splash-logo {
            width: 115px;
            height: 115px;
            object-fit: contain;
            opacity: 0;
            transform: scale(.65) translateY(20px);
            animation: logoReveal 1s cubic-bezier(.2,.8,.2,1) .2s forwards;
            filter: drop-shadow(0 0 22px rgba(217,188,125,.25));
        }

        .splash-divider {
            width: 0;
            height: 2px;
            margin-top: 27px;
            background: linear-gradient(90deg, transparent, var(--gold), transparent);
            animation: dividerReveal .8s ease 1s forwards;
        }

        .splash-title {
            margin-top: 24px;
            color: #fff;
            font-family: 'Manrope', sans-serif;
            font-size: clamp(36px, 7vw, 54px);
            font-weight: 800;
            letter-spacing: 7px;
            opacity: 0;
            transform: translateY(15px);
            animation: textReveal .8s ease 1.1s forwards;
        }

        .splash-subtitle {
            margin-top: 10px;
            color: rgba(255,255,255,.72);
            font-size: 11px;
            letter-spacing: 3px;
            text-transform: uppercase;
            opacity: 0;
            animation: textReveal .8s ease 1.5s forwards;
        }

        .splash-school {
            margin-top: 9px;
            color: var(--gold);
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 1.3px;
            opacity: 0;
            animation: textReveal .8s ease 1.8s forwards;
        }

        .splash-loading {
            width: 190px;
            height: 3px;
            margin-top: 42px;
            overflow: hidden;
            border-radius: 10px;
            background: rgba(255,255,255,.14);
            opacity: 0;
            animation: textReveal .5s ease 1.9s forwards;
        }

        .splash-loading span {
            display: block;
            width: 0;
            height: 100%;
            border-radius: 10px;
            background: linear-gradient(90deg, #b99856, #f1dba7, #b99856);
            animation: loadingProgress 1.6s ease 2s forwards;
        }

        .splash-caption {
            margin-top: 15px;
            color: rgba(255,255,255,.43);
            font-size: 9px;
            letter-spacing: 2px;
            text-transform: uppercase;
            opacity: 0;
            animation: textReveal .5s ease 2s forwards;
        }

        .splash-corner {
            position: absolute;
            width: 75px;
            height: 75px;
            border-color: rgba(217,188,125,.3);
            border-style: solid;
        }

        .splash-corner.top-left {
            top: 35px;
            left: 35px;
            border-width: 1px 0 0 1px;
        }

        .splash-corner.top-right {
            top: 35px;
            right: 35px;
            border-width: 1px 1px 0 0;
        }

        .splash-corner.bottom-left {
            bottom: 35px;
            left: 35px;
            border-width: 0 0 1px 1px;
        }

        .splash-corner.bottom-right {
            bottom: 35px;
            right: 35px;
            border-width: 0 1px 1px 0;
        }

        @keyframes logoReveal {
            to {
                opacity: 1;
                transform: scale(1) translateY(0);
            }
        }

        @keyframes dividerReveal {
            to { width: 120px; }
        }

        @keyframes textReveal {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes loadingProgress {
            to { width: 100%; }
        }

        @keyframes glowPulse {
            from { transform: scale(.8); opacity: .5; }
            to { transform: scale(1.2); opacity: 1; }
        }

        /* =================================
           HALAMAN LOGIN
        ================================= */

        .site {
            min-height: 100vh;
            display: grid;
            grid-template-columns: minmax(0, 1.12fr) minmax(420px, .88fr);
        }

        .visual {
            min-height: 100vh;
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 42px 6.5%;
            color: #fff;
            background: var(--navy);
            isolation: isolate;
        }

        .visual-background {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center center;
            z-index: -2;
        }

        .visual::before {
            content: "";
            position: absolute;
            inset: 0;
            z-index: -1;
            background:
                linear-gradient(
                    180deg,
                    rgba(12, 32, 55, .40) 0%,
                    rgba(12, 32, 55, .16) 36%,
                    rgba(9, 27, 49, .94) 100%
                ),
                linear-gradient(
                    90deg,
                    rgba(12, 34, 58, .30),
                    transparent 75%
                );
        }

        .identity {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .identity img {
            width: 58px;
            height: 58px;
            object-fit: contain;
            flex-shrink: 0;
        }

        .identity-copy {
            border-left: 1px solid rgba(255,255,255,.38);
            padding-left: 15px;
        }

        .identity-copy strong {
            display: block;
            font-family: 'Manrope', sans-serif;
            font-size: 19px;
            letter-spacing: 1.7px;
            font-weight: 800;
        }

        .identity-copy span {
            display: block;
            font-size: 11px;
            color: rgba(255,255,255,.83);
            margin-top: 3px;
        }

        .hero {
            max-width: 650px;
            margin-top: auto;
            margin-bottom: 30px;
        }

        .eyebrow {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 2.4px;
            color: #c3d8ef;
            text-transform: uppercase;
            margin-bottom: 22px;
        }

        .eyebrow::before {
            content: "";
            display: block;
            width: 32px;
            height: 1px;
            background: #b8d3ef;
        }

        .hero h1 {
            font-family: 'Manrope', sans-serif;
            font-size: clamp(37px, 4.5vw, 62px);
            font-weight: 800;
            letter-spacing: -2.8px;
            line-height: 1.08;
            max-width: 600px;
        }

        .hero h1 span { color: #b8d2ef; }

        .hero-description {
            max-width: 420px;
            margin-top: 23px;
            color: rgba(255,255,255,.79);
            font-size: 14px;
            line-height: 1.9;
        }

        .academic-strip {
            display: flex;
            align-items: stretch;
            gap: 0;
            margin-top: 48px;
            border-top: 1px solid rgba(255,255,255,.26);
            border-bottom: 1px solid rgba(255,255,255,.26);
            max-width: 590px;
        }

        .academic-item {
            padding: 17px 22px 17px 0;
            margin-right: 22px;
            border-right: 1px solid rgba(255,255,255,.20);
        }

        .academic-item:last-child {
            border-right: 0;
            margin-right: 0;
        }

        .academic-item small {
            display: block;
            font-size: 9px;
            color: rgba(255,255,255,.66);
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-bottom: 5px;
        }

        .academic-item strong {
            font-size: 12px;
            font-weight: 700;
            color: #fff;
        }

        .visual-bottom {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            color: rgba(255,255,255,.64);
            font-size: 10px;
            letter-spacing: .2px;
        }

        .login-side {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 55px clamp(35px, 6.5vw, 95px);
            background: var(--paper);
        }

        .login-inner {
            width: 100%;
            max-width: 390px;
        }

        .institution {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 45px;
        }

        .institution img {
            width: 57px;
            height: 57px;
            object-fit: contain;
        }

        .institution-text small {
            display: block;
            color: var(--muted);
            font-size: 10px;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            margin-bottom: 4px;
        }

        .institution-text strong {
            display: block;
            color: var(--navy);
            font-family: 'Manrope', sans-serif;
            font-size: 14px;
            font-weight: 800;
        }

        .institution-text span {
            display: block;
            color: #778493;
            font-size: 11px;
            margin-top: 3px;
        }

        .login-heading { margin-bottom: 35px; }

        .login-heading .number {
            font-size: 10px;
            color: var(--blue);
            letter-spacing: 2px;
            font-weight: 700;
            text-transform: uppercase;
            margin-bottom: 12px;
        }

        .login-heading h2 {
            font-family: 'Manrope', sans-serif;
            color: var(--navy);
            font-size: 32px;
            line-height: 1.2;
            letter-spacing: -1.2px;
            font-weight: 800;
        }

        .login-heading p {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.8;
            margin-top: 12px;
        }

        .alert {
            border-radius: 7px;
            padding: 12px 14px;
            font-size: 12px;
            line-height: 1.6;
            margin-bottom: 20px;
        }

        .alert-error {
            background: #fff2f0;
            color: #a23e34;
            border: 1px solid #f0d4cf;
        }

        .alert-success {
            background: #eef8f1;
            color: #287247;
            border: 1px solid #d0e9d8;
        }

        .field { margin-bottom: 21px; }

        .field label {
            display: block;
            color: #34465a;
            font-size: 11px;
            font-weight: 700;
            margin-bottom: 9px;
        }

        .input {
            width: 100%;
            height: 53px;
            border: 1px solid #dce2e9;
            background: #fff;
            border-radius: 6px;
            padding: 0 15px;
            font-family: inherit;
            font-size: 13px;
            color: var(--ink);
            outline: none;
            transition: border-color .2s, box-shadow .2s;
        }

        .input::placeholder { color: #a4afba; }

        .input:focus {
            border-color: var(--blue);
            box-shadow: 0 0 0 3px rgba(40,94,156,.09);
        }

        .password-wrap { position: relative; }

        .password-wrap .input { padding-right: 100px; }

        .password-toggle {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            border: 0;
            background: transparent;
            color: var(--blue);
            font-family: inherit;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
        }

        .form-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 2px 0 27px;
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #697888;
            font-size: 11px;
            cursor: pointer;
        }

        .remember input {
            accent-color: var(--blue);
            width: 14px;
            height: 14px;
        }

        .submit {
            width: 100%;
            height: 53px;
            border: 0;
            border-radius: 6px;
            color: white;
            background: var(--navy);
            font-family: inherit;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: .4px;
            cursor: pointer;
            transition: .2s;
        }

        .submit:hover {
            background: var(--blue);
            box-shadow: 0 8px 20px rgba(16,36,60,.13);
        }

        .access-note {
            margin-top: 26px;
            padding: 17px 18px;
            border-left: 3px solid var(--blue);
            background: #f0f4f8;
        }

        .access-note strong {
            display: block;
            color: var(--navy);
            font-size: 11px;
            margin-bottom: 5px;
        }

        .access-note p {
            color: #738092;
            font-size: 11px;
            line-height: 1.8;
        }

        .login-footer {
            margin-top: 42px;
            padding-top: 17px;
            border-top: 1px solid var(--line);
            display: flex;
            justify-content: space-between;
            gap: 12px;
            color: #9aa5b1;
            font-size: 9px;
        }

        @media(max-width: 900px) {
            .site { grid-template-columns: 1fr; }
            .visual {
                min-height: 390px;
                padding: 30px 7%;
            }
            .hero { margin-top: 85px; }
            .hero h1 { font-size: 43px; }
            .academic-strip, .visual-bottom { display: none; }
            .login-side {
                min-height: auto;
                padding: 55px 25px;
            }
        }

        @media(max-width: 480px) {
            .visual {
                min-height: 280px;
                padding: 24px;
            }
            .identity img {
                width: 48px;
                height: 48px;
            }
            .identity-copy strong { font-size: 16px; }
            .hero { margin-top: 55px; }
            .hero h1 {
                font-size: 34px;
                letter-spacing: -1.5px;
            }
            .hero-description {
                font-size: 12px;
                margin-top: 14px;
            }
            .login-side { padding: 40px 23px; }
            .institution { margin-bottom: 35px; }
            .login-heading h2 { font-size: 28px; }
            .login-footer { flex-direction: column; }

            .splash-logo {
                width: 95px;
                height: 95px;
            }

            .splash-corner {
                width: 35px;
                height: 35px;
            }

            .splash-corner.top-left,
            .splash-corner.top-right { top: 20px; }

            .splash-corner.bottom-left,
            .splash-corner.bottom-right { bottom: 20px; }

            .splash-corner.top-left,
            .splash-corner.bottom-left { left: 20px; }

            .splash-corner.top-right,
            .splash-corner.bottom-right { right: 20px; }

            .splash-subtitle { font-size: 9px; }
        }

        @media(prefers-reduced-motion: reduce) {
            .splash-screen *,
            .splash-screen {
                animation-duration: .01ms !important;
                transition-duration: .01ms !important;
            }
        }
    </style>
</head>

<body>

<!-- =================================
     SPLASH SCREEN
================================= -->

<div class="splash-screen" id="splashScreen">
    <div class="splash-glow"></div>

    <div class="splash-corner top-left"></div>
    <div class="splash-corner top-right"></div>
    <div class="splash-corner bottom-left"></div>
    <div class="splash-corner bottom-right"></div>

    <div class="splash-content">

        <img
            src="{{ asset('images/bruder.png') }}"
            alt="Logo SMA Bruderan"
            class="splash-logo"
        >

        <div class="splash-divider"></div>

        <h1 class="splash-title">SIDBROED</h1>

        <p class="splash-subtitle">
            Sistem Informasi Akademik
        </p>

        <p class="splash-school">
            SMA Bruderan Purwokerto
        </p>

        <div class="splash-loading">
            <span></span>
        </div>

        <p class="splash-caption">
            Mempersiapkan portal akademik
        </p>

    </div>
</div>

<div class="site">

    <!-- PANEL KIRI -->

    <section class="visual">

        <img
            src="{{ asset('images/bc.jpg') }}"
            alt=""
            class="visual-background"
        >

        <header class="identity">
            <img
                src="{{ asset('images/bruder.png') }}"
                alt="Logo SMA Bruderan"
            >

            <div class="identity-copy">
                <strong>SIDBROED</strong>
                <span>Sistem Informasi Akademik</span>
                <span>SMA Bruderan Purwokerto</span>
            </div>
        </header>

        <div class="hero">

            <div class="eyebrow">
                Portal Akademik Sekolah
            </div>

            <div class="academic-strip">

                <div class="academic-item">
                    <small>Platform</small>
                    <strong>Akademik Terpadu</strong>
                </div>

                <div class="academic-item">
                    <small>Pengguna</small>
                    <strong>Siswa & Guru</strong>
                </div>

                <div class="academic-item">
                    <small>Institusi</small>
                    <strong>SMA Bruderan</strong>
                </div>

            </div>

        </div>

        <footer class="visual-bottom">
            <span>SMA BRUDERAN PURWOKERTO</span>
            <span>Belajar · Berkarya · Berprestasi</span>
        </footer>

    </section>

    <!-- PANEL KANAN -->

    <main class="login-side">

        <div class="login-inner">

            <div class="institution">

                <img
                    src="{{ asset('images/bruder.png') }}"
                    alt="Logo Sekolah"
                >

                <div class="institution-text">
                    <small>Portal Resmi Sekolah</small>
                    <strong>SMA Bruderan Purwokerto</strong>
                    <span>Sistem Informasi Akademik SIDBROED</span>
                </div>

            </div>

            <div class="login-heading">

                

                <h2>
                    Selamat datang<br>
                    kembali.
                </h2>

                <p>
                    Masuk menggunakan akun yang telah terdaftar
                    untuk melanjutkan ke portal akademik.
                </p>

            </div>

            <!-- NOTIFIKASI -->

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-error">
                    {{ $errors->first() }}
                </div>
            @endif

            <!-- FORM LOGIN -->

            <form action="{{ route('login.process') }}" method="POST">

                @csrf

                <div class="field">

                    <label for="username">USERNAME</label>

                    <input
                        class="input"
                        type="text"
                        name="username"
                        id="username"
                        value="{{ old('username') }}"
                        placeholder="Masukkan NIPD, NUPTK, atau admin"
                        autocomplete="username"
                        required
                        autofocus
                    >

                </div>

                <div class="field">

                    <label for="password">PASSWORD</label>

                    <div class="password-wrap">

                        <input
                            class="input"
                            type="password"
                            name="password"
                            id="password"
                            placeholder="Masukkan password"
                            autocomplete="current-password"
                            required
                        >

                        <button
                            class="password-toggle"
                            type="button"
                            id="togglePassword"
                        >
                            Tampilkan
                        </button>

                    </div>

                </div>

                <div class="form-options">

                    <label class="remember">
                        <input
                            type="checkbox"
                            name="remember"
                            value="1"
                        >
                        Ingat saya
                    </label>

                </div>

                <button class="submit" type="submit">
                    MASUK KE PORTAL AKADEMIK
                </button>

            </form>

            <!-- INFORMASI ROLE -->

            <div class="access-note">

                <strong>Informasi akses</strong>

                <p>
                    Siswa menggunakan NIPD, guru menggunakan NUPTK,
                    dan administrator menggunakan username admin.
                </p>

            </div>

            <!-- FOOTER -->

            <footer class="login-footer">

                <span>
                    © {{ date('Y') }} SMA Bruderan Purwokerto
                </span>

                <span>
                    SIDBROED · Sistem Akademik
                </span>

            </footer>

        </div>

    </main>

</div>

<!-- =================================
     JAVASCRIPT
================================= -->

<script>
    document.addEventListener('DOMContentLoaded', function () {

        const splash = document.getElementById('splashScreen');
        const splashKey = 'sidbroed_splash_shown';

        // Splash hanya muncul sekali dalam satu sesi tab.
        if (sessionStorage.getItem(splashKey)) {
            splash.remove();
        } else {
            sessionStorage.setItem(splashKey, '1');

            // Durasi animasi sekitar 3,8 detik.
            setTimeout(function () {
                splash.classList.add('hide');

                setTimeout(function () {
                    splash.remove();
                }, 850);

            }, 3800);
        }

        // Toggle password
        const toggle = document.getElementById('togglePassword');
        const password = document.getElementById('password');

        if (toggle && password) {
            toggle.addEventListener('click', function () {

                const visible = password.type === 'password';

                password.type = visible ? 'text' : 'password';

                this.textContent = visible
                    ? 'Sembunyikan'
                    : 'Tampilkan';

            });
        }

    });
</script>

</body>
</html>
