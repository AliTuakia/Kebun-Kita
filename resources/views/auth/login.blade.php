<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin &middot; Kebun Kita</title>

    <link rel="stylesheet" href="{{ asset('vendor/fonts/fonts.css') }}">
    <link rel="stylesheet" href="{{ asset('Bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.min.css') }}">

    <style>
        body {
            font-family: 'Inter', system-ui, -apple-system, 'Segoe UI', sans-serif;
            min-height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            padding: 2rem clamp(1rem, 7vw, 7rem);
            background:
                linear-gradient(90deg, rgba(14,30,21,.15) 0%, rgba(14,30,21,.55) 100%),
                url('{{ asset('images/login-bg.jpg') }}') center / cover no-repeat,
                #1b4332;
            color: #1c2420;
            -webkit-font-smoothing: antialiased;
        }
        .login-card {
            width: 100%;
            max-width: 400px;
            background: rgba(255,255,255,.97);
            border-radius: 12px;
            padding: 2.25rem 2rem 1.75rem;
            box-shadow: 0 20px 50px rgba(0,0,0,.25);
        }
        .login-brand {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            font-family: 'Playfair Display', Georgia, serif;
            font-size: 1.35rem;
            font-weight: 700;
            color: #1c2420;
            text-decoration: none;
        }
        .login-brand i { color: #2d6a4f; }
        .login-title { font-size: 1.5rem; font-weight: 700; margin: 1.25rem 0 .25rem; }
        .login-sub { font-size: .9rem; color: #5b665f; margin-bottom: 1.5rem; }
        .form-label { font-size: .85rem; font-weight: 600; }
        .form-control { padding: .65rem .85rem; }
        .form-control:focus { border-color: #2d6a4f; box-shadow: 0 0 0 .2rem rgba(45,106,79,.18); }
        .form-check-input:checked { background-color: #2d6a4f; border-color: #2d6a4f; }
        .btn-login {
            background: #2d6a4f;
            border: none;
            color: #fff;
            font-weight: 600;
            padding: .7rem;
            border-radius: 6px;
        }
        .btn-login:hover, .btn-login:focus { background: #1b4332; color: #fff; }
        .login-foot {
            text-align: center;
            font-size: .8rem;
            color: #5f6a63;
            margin-top: 1.5rem;
        }
        .login-akun {
            background: #eef5f0;
            border: 1px solid #cfe3d6;
            border-radius: 8px;
            padding: .85rem 1rem;
            margin-bottom: 1.25rem;
            font-size: .85rem;
            color: #1b4332;
        }
        .login-akun p { margin: 0 0 .4rem; font-weight: 600; }
        .login-akun dl { display: grid; grid-template-columns: auto 1fr; gap: .15rem .6rem; margin: 0; }
        .login-akun dt { font-weight: 400; color: #3f5a4c; }
        .login-akun dd { margin: 0; font-family: ui-monospace, 'Consolas', monospace; font-weight: 600; }
        @media (max-width: 575.98px) {
            body { justify-content: center; }
        }
    </style>
</head>
<body>
    <main class="login-card">
        <a href="{{ route('beranda') }}" class="login-brand"><i class="bi bi-flower1" aria-hidden="true"></i>Kebun Kita</a>
        <h1 class="login-title">Login</h1>
        <p class="login-sub">Masuk untuk mengelola data tanaman kebun.</p>

        @if (session('success'))
            <div class="alert alert-success py-2 small" role="alert">{{ session('success') }}</div>
        @endif

        <div class="login-akun">
            <p><i class="bi bi-key" aria-hidden="true"></i> Akun demo untuk pengujian</p>
            <dl>
                <dt>Username</dt>
                <dd>admin</dd>
                <dt>Password</dt>
                <dd>admin123</dd>
            </dl>
        </div>

        <form action="{{ route('login.proses') }}" method="POST" novalidate>
            @csrf
            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input type="text"
                       id="username"
                       name="username"
                       value="{{ old('username') }}"
                       class="form-control @error('username') is-invalid @enderror"
                       autocomplete="username"
                       autofocus
                       required>
                @error('username')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <div class="input-group has-validation">
                    <input type="password"
                           id="password"
                           name="password"
                           class="form-control @error('password') is-invalid @enderror"
                           autocomplete="current-password"
                           required>
                    <button type="button" class="btn btn-outline-secondary" id="togglePassword" aria-label="Tampilkan password" aria-pressed="false">
                        <i class="bi bi-eye" aria-hidden="true"></i>
                    </button>
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-check mb-4">
                <input class="form-check-input" type="checkbox" name="ingat" id="ingat" value="1">
                <label class="form-check-label small" for="ingat">Ingat saya</label>
            </div>

            <button type="submit" class="btn btn-login w-100">Login</button>
        </form>

        <p class="login-foot mb-0">
            <a href="{{ route('beranda') }}" class="text-decoration-none" style="color:#2d6a4f">&larr; Kembali ke halaman publik</a><br>
            Rekayasa Web &middot; SI UNPAM
        </p>
    </main>

    <script>
        document.getElementById('togglePassword').addEventListener('click', function () {
            var input = document.getElementById('password');
            var isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';
            this.setAttribute('aria-pressed', isHidden ? 'true' : 'false');
            this.setAttribute('aria-label', isHidden ? 'Sembunyikan password' : 'Tampilkan password');
            this.querySelector('i').className = isHidden ? 'bi bi-eye-slash' : 'bi bi-eye';
        });
    </script>
</body>
</html>
