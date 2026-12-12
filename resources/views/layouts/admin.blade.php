<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') &middot; Admin Kebun Kita</title>

    <link rel="stylesheet" href="{{ asset('vendor/fonts/fonts.css') }}">
    <link rel="stylesheet" href="{{ asset('Bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.min.css') }}">
    @yield('extra-head')

    <style>
        :root {
            --font-sans: 'Inter', system-ui, -apple-system, 'Segoe UI', sans-serif;
            --font-serif: 'Playfair Display', Georgia, serif;
            --sidebar-w: 248px;
            --sidebar-bg: #16261d;
            --sidebar-ink: #b9c7bf;
            --color-ink: #1c2420;
            --color-ink-light: #4b5650;
            --color-ink-muted: #5f6a63;
            --color-bg: #f4f5f2;
            --color-border: #e3e5df;
            --color-accent: #2d6a4f;
            --color-accent-dark: #1b4332;
            --color-accent-bg: #eef5f0;
            --bs-primary: #2d6a4f;
            --bs-primary-rgb: 45, 106, 79;
            --bs-link-color: #2d6a4f;
            --bs-link-color-rgb: 45, 106, 79;
            --bs-link-hover-color: #1b4332;
        }

        body {
            font-family: var(--font-sans);
            background: var(--color-bg);
            color: var(--color-ink);
            -webkit-font-smoothing: antialiased;
            font-size: .925rem;
        }

        .btn-primary {
            --bs-btn-bg: var(--color-accent);
            --bs-btn-border-color: var(--color-accent);
            --bs-btn-hover-bg: var(--color-accent-dark);
            --bs-btn-hover-border-color: var(--color-accent-dark);
            --bs-btn-active-bg: var(--color-accent-dark);
            --bs-btn-active-border-color: var(--color-accent-dark);
            --bs-btn-disabled-bg: var(--color-accent);
            --bs-btn-disabled-border-color: var(--color-accent);
        }
        .btn-outline-primary {
            --bs-btn-color: var(--color-accent);
            --bs-btn-border-color: var(--color-accent);
            --bs-btn-hover-bg: var(--color-accent);
            --bs-btn-hover-border-color: var(--color-accent);
            --bs-btn-active-bg: var(--color-accent-dark);
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--color-accent);
            box-shadow: 0 0 0 .2rem rgba(45,106,79,.18);
        }

        .sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            width: var(--sidebar-w);
            background: var(--sidebar-bg);
            color: var(--sidebar-ink);
            display: flex;
            flex-direction: column;
            z-index: 1040;
            transition: transform .2s ease;
        }
        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: .6rem;
            padding: 1.25rem 1.5rem;
            font-family: var(--font-serif);
            font-size: 1.25rem;
            font-weight: 700;
            color: #fff;
            border-bottom: 1px solid rgba(255,255,255,.07);
        }
        .sidebar-brand i { color: #74c69d; }
        .sidebar-brand:hover { color: #fff; }
        .sidebar-label {
            font-size: .7rem;
            font-weight: 600;
            letter-spacing: .09em;
            text-transform: uppercase;
            color: #7f9388;
            padding: 1.25rem 1.5rem .5rem;
        }
        .sidebar-menu { list-style: none; margin: 0; padding: 0 .75rem; }
        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: .75rem;
            padding: .65rem .85rem;
            border-radius: 6px;
            color: var(--sidebar-ink);
            text-decoration: none;
            font-weight: 500;
            margin-bottom: .2rem;
        }
        .sidebar-menu a:hover { background: rgba(255,255,255,.06); color: #fff; }
        .sidebar-menu a.active { background: #2d6a4f; color: #fff; }
        .sidebar-menu i { font-size: 1.05rem; }
        .sidebar-foot {
            margin-top: auto;
            padding: 1rem 1.5rem;
            font-size: .75rem;
            color: #7f9388;
            border-top: 1px solid rgba(255,255,255,.07);
        }

        .main-wrap { margin-left: var(--sidebar-w); min-height: 100vh; display: flex; flex-direction: column; }
        .topbar {
            position: sticky;
            top: 0;
            z-index: 1030;
            background: #fff;
            border-bottom: 1px solid var(--color-border);
            height: 64px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 1.5rem;
        }
        .sidebar-toggle {
            display: none;
            border: none;
            background: none;
            font-size: 1.5rem;
            width: 44px;
            height: 44px;
            padding: 0;
            color: var(--color-ink);
        }
        .topbar-user {
            display: flex;
            align-items: center;
            gap: .6rem;
            border: none;
            background: none;
            padding: .35rem .5rem;
            min-height: 44px;
            border-radius: 6px;
            color: var(--color-ink);
        }
        .topbar-user:hover { background: var(--color-bg); }
        .avatar {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: var(--color-accent-bg);
            color: var(--color-accent-dark);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: .85rem;
        }

        .content { padding: 1.75rem 1.5rem 2rem; flex: 1; }
        .page-head {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            gap: 1rem;
            flex-wrap: wrap;
            margin-bottom: 1.5rem;
        }
        .page-title { font-size: 1.4rem; font-weight: 700; margin: 0; }
        .breadcrumb { font-size: .8rem; margin: .25rem 0 0; }

        .panel {
            background: #fff;
            border: 1px solid var(--color-border);
            border-radius: 10px;
            padding: 1.5rem;
        }

        .admin-footer {
            padding: 1rem 1.5rem;
            font-size: .78rem;
            color: var(--color-ink-muted);
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: .5rem;
            border-top: 1px solid var(--color-border);
            background: #fff;
        }

        /* Image picker used by the tanaman create and edit forms. */
        .preview-box {
            aspect-ratio: 4 / 3;
            border: 1px dashed var(--color-border);
            border-radius: 8px;
            background: var(--color-bg);
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .preview-box img { width: 100%; height: 100%; object-fit: cover; }
        .preview-empty { display: flex; flex-direction: column; align-items: center; gap: .35rem; color: var(--color-ink-muted); font-size: .85rem; }
        .preview-empty i { font-size: 2rem; }

        .sidebar-backdrop { display: none; }
        @media (max-width: 991.98px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.open { transform: none; }
            .main-wrap { margin-left: 0; }
            .sidebar-toggle { display: inline-block; }
            .sidebar-backdrop.open {
                display: block;
                position: fixed;
                inset: 0;
                background: rgba(0,0,0,.4);
                z-index: 1035;
            }
        }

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
    <aside class="sidebar" id="sidebar" aria-label="Menu admin">
        <a href="{{ route('dashboard') }}" class="sidebar-brand text-decoration-none"><i class="bi bi-flower1" aria-hidden="true"></i>Kebun Kita</a>

        <div class="sidebar-label">Menu</div>
        <ul class="sidebar-menu">
            <li><a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}"><i class="bi bi-grid-1x2" aria-hidden="true"></i>Dashboard</a></li>
            <li><a href="{{ route('tanaman.index') }}" class="{{ request()->routeIs('tanaman.*') ? 'active' : '' }}"><i class="bi bi-flower2" aria-hidden="true"></i>Data Tanaman</a></li>
        </ul>

        <div class="sidebar-label">Lainnya</div>
        <ul class="sidebar-menu">
            <li><a href="{{ route('beranda') }}" target="_blank" rel="noopener"><i class="bi bi-globe2" aria-hidden="true"></i>Lihat Halaman Publik</a></li>
        </ul>

        <div class="sidebar-foot">UAS Rekayasa Web &middot; 251011700957</div>
    </aside>
    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

    <div class="main-wrap">
        <header class="topbar">
            <button class="sidebar-toggle" id="sidebarToggle" aria-label="Buka menu" aria-controls="sidebar" aria-expanded="false">
                <i class="bi bi-list" aria-hidden="true"></i>
            </button>
            <span class="d-none d-lg-inline text-secondary small">Sistem Pengelolaan Data Tanaman Kebun</span>

            <div class="dropdown">
                <button class="topbar-user dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                    <span class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                    <span class="d-none d-sm-inline fw-medium">{{ auth()->user()->name }}</span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                    <li><span class="dropdown-item-text small text-secondary">Login sebagai <strong>{{ auth()->user()->username }}</strong></span></li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2" aria-hidden="true"></i>Logout</button>
                        </form>
                    </li>
                </ul>
            </div>
        </header>

        <main class="content">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2" role="alert">
                    <i class="bi bi-check-circle-fill" aria-hidden="true"></i>
                    <span>{{ session('success') }}</span>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif

            @yield('content')
        </main>

        <footer class="admin-footer">
            <span>&copy; {{ date('Y') }} Kebun Kita &middot; Data Tanaman Kebun</span>
            <span>Universitas Pamulang &middot; Sistem Informasi</span>
        </footer>
    </div>

    <script src="{{ asset('Bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script>
        (function () {
            var sidebar = document.getElementById('sidebar');
            var backdrop = document.getElementById('sidebarBackdrop');
            var toggle = document.getElementById('sidebarToggle');

            function setOpen(isOpen) {
                sidebar.classList.toggle('open', isOpen);
                backdrop.classList.toggle('open', isOpen);
                toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            }

            toggle.addEventListener('click', function () { setOpen(!sidebar.classList.contains('open')); });
            backdrop.addEventListener('click', function () { setOpen(false); });

            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape' && sidebar.classList.contains('open')) {
                    setOpen(false);
                    toggle.focus();
                }
            });
        })();

        // Show the chosen file straight away on the tanaman create and edit forms.
        (function () {
            var input = document.getElementById('gambar');
            if (!input) { return; }

            input.addEventListener('change', function () {
                var file = this.files[0];
                if (!file || !file.type.startsWith('image/')) { return; }

                document.getElementById('previewGambar').src = URL.createObjectURL(file);
                document.getElementById('previewGambar').classList.remove('d-none');
                document.getElementById('previewKosong').classList.add('d-none');
            });
        })();
    </script>
    @yield('extra-js')
</body>
</html>
