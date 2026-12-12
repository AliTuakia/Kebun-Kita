<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Kebun Kita - katalog tanaman kebun: sayuran, buah, rempah, tanaman obat, dan tanaman hias beserta lokasi dan cara perawatannya.">
    <title>@yield('title', 'Kebun Kita')</title>

    <link rel="stylesheet" href="{{ asset('vendor/fonts/fonts.css') }}">
    <link rel="stylesheet" href="{{ asset('Bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.min.css') }}">

    <style>
        :root {
            --font-sans: 'Inter', system-ui, -apple-system, 'Segoe UI', sans-serif;
            --font-serif: 'Playfair Display', Georgia, serif;

            --color-ink: #1c2420;
            --color-ink-light: #4b5650;
            --color-ink-muted: #5f6a63;
            --color-bg: #f8f7f2;
            --color-surface: #ffffff;
            --color-border: #e3e2d9;
            --color-border-light: #efeee7;
            --color-accent: #2d6a4f;
            --color-accent-dark: #1b4332;
            --color-accent-bg: #eef5f0;
            --color-soil: #8a5a2b;
        }

        *, *::before, *::after { box-sizing: border-box; }

        body {
            font-family: var(--font-sans);
            background-color: var(--color-bg);
            color: var(--color-ink);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            -webkit-font-smoothing: antialiased;
            margin: 0;
        }

        a { color: var(--color-accent); text-decoration: none; }
        a:hover { color: var(--color-accent-dark); }
        img { max-width: 100%; height: auto; }
        :focus-visible { outline: 2px solid var(--color-accent); outline-offset: 2px; }

        .site-nav {
            background: var(--color-surface);
            border-bottom: 1px solid var(--color-border);
            padding: .75rem 0;
            position: sticky;
            top: 0;
            z-index: 1020;
        }
        .site-nav .container {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .site-logo {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            font-family: var(--font-serif);
            font-weight: 700;
            font-size: 1.3rem;
            color: var(--color-ink);
        }
        .site-logo i { color: var(--color-accent); font-size: 1.15rem; }
        .site-logo:hover { color: var(--color-ink); }
        .site-nav-right {
            display: flex;
            align-items: center;
            gap: 1.75rem;
        }
        .site-nav-links {
            display: flex;
            align-items: center;
            gap: 1.5rem;
            list-style: none;
            margin: 0;
            padding: 0;
        }
        .site-nav-links a {
            font-size: .9rem;
            font-weight: 500;
            color: var(--color-ink-light);
        }
        .site-nav-links a:hover { color: var(--color-ink); }
        .btn-nav {
            display: inline-flex;
            align-items: center;
            gap: .4rem;
            background: var(--color-accent);
            color: #fff;
            border-radius: 6px;
            padding: .5rem 1rem;
            font-size: .875rem;
            font-weight: 600;
            min-height: 44px;
        }
        .btn-nav:hover { background: var(--color-accent-dark); color: #fff; }

        .nav-toggle {
            display: none;
            background: none;
            border: none;
            width: 44px;
            height: 44px;
            padding: 0;
            cursor: pointer;
        }
        .nav-toggle span {
            display: block;
            width: 22px;
            height: 2px;
            background: var(--color-ink);
            margin: 4px auto;
        }
        @media (max-width: 767.98px) {
            .nav-toggle { display: block; }
            .site-nav .container { position: relative; flex-wrap: wrap; }
            .site-nav-right {
                display: none;
                flex-direction: column;
                align-items: flex-start;
                position: absolute;
                top: calc(100% + .75rem);
                left: 0; right: 0;
                background: var(--color-surface);
                border-bottom: 1px solid var(--color-border);
                padding: 1rem 1.5rem 1.25rem;
                gap: 1rem;
            }
            .site-nav-right.open { display: flex; }
            .site-nav-links { flex-direction: column; align-items: flex-start; gap: .75rem; }
        }

        main { flex: 1; }

        .site-footer {
            border-top: 1px solid var(--color-border);
            padding: 2rem 0;
            margin-top: 3rem;
            text-align: center;
            font-size: .82rem;
            color: var(--color-ink-muted);
        }
        .site-footer strong { font-weight: 600; color: var(--color-ink-light); }

        /* Honour the operating-system setting for people who get motion sickness. */
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: .01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: .01ms !important;
                scroll-behavior: auto !important;
            }
        }

        @yield('extra-css')
    </style>
</head>
<body>

    <nav class="site-nav" aria-label="Navigasi utama">
        <div class="container">
            <a class="site-logo" href="{{ route('beranda') }}"><i class="bi bi-flower1" aria-hidden="true"></i>Kebun Kita</a>

            <button class="nav-toggle" id="navToggle" aria-label="Buka menu navigasi" aria-expanded="false" aria-controls="navRight">
                <span></span><span></span><span></span>
            </button>

            <div class="site-nav-right" id="navRight">
                <ul class="site-nav-links">
                    <li><a href="{{ route('beranda') }}#koleksi">Koleksi Tanaman</a></li>
                    <li><a href="{{ route('beranda') }}#perawatan">Perawatan</a></li>
                </ul>
                @auth
                    <a href="{{ route('dashboard') }}" class="btn-nav"><i class="bi bi-speedometer2" aria-hidden="true"></i>Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="btn-nav"><i class="bi bi-box-arrow-in-right" aria-hidden="true"></i>Login Admin</a>
                @endauth
            </div>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="container">
            <p class="mb-1"><strong>Kebun Kita</strong> &middot; Data Tanaman Kebun</p>
            <p class="mb-0">UAS Rekayasa Web &middot; NIM 251011700957 &middot; Laravel &amp; Bootstrap</p>
        </div>
    </footer>

    <script src="{{ asset('Bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script>
        document.getElementById('navToggle').addEventListener('click', function () {
            var menu = document.getElementById('navRight');
            var isOpen = menu.classList.toggle('open');
            this.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });
    </script>

    @yield('extra-js')
</body>
</html>
