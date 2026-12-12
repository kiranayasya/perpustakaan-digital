<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') | Perpustakaan Digital</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body class="auth-page">

    <div class="auth-shell">

        {{-- Panel kiri: branding --}}
        <aside class="auth-brand">
            <div class="auth-logo"><i class="bi bi-book-half"></i></div>
            <h1>Perpustakaan Digital</h1>
            <p>Kelola koleksi buku, stok, dan akses pengguna dalam satu sistem yang rapi dan aman.</p>
            <ul class="auth-points">
                <li><i class="bi bi-journal-richtext"></i> Data buku lengkap dengan cover</li>
                <li><i class="bi bi-shield-check"></i> Akses sesuai peran pengguna</li>
                <li><i class="bi bi-phone"></i> Nyaman dibuka di HP maupun laptop</li>
            </ul>
        </aside>

        {{-- Panel kanan: form --}}
        <main class="auth-main">
            <div class="auth-box">
                @if (session('success'))
                    <div class="alert alert-success">
                        <i class="bi bi-check-circle-fill"></i> <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger">
                        <i class="bi bi-exclamation-triangle-fill"></i> <span>{{ session('error') }}</span>
                    </div>
                @endif

                @yield('content')
            </div>
        </main>

    </div>

    <script src="{{ asset('js/validasi.js') }}"></script>
    <script>
        document.querySelectorAll('[data-toggle-pw]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var input = document.getElementById(btn.dataset.togglePw);
                var show = input.type === 'password';
                input.type = show ? 'text' : 'password';
                btn.innerHTML = show ? '<i class="bi bi-eye-slash"></i>' : '<i class="bi bi-eye"></i>';
            });
        });
    </script>
</body>
</html>