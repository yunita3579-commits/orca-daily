<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Orca Daily')</title>
    <meta name="theme-color" content="#0c6b58">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('assets/css/vendor/bootstrap.min.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">

    <style>
        :root {
            --bs-primary: #0c6b58;
            --bs-primary-rgb: 12, 107, 88;
        }
        body { font-family: 'Manrope', sans-serif; background: #fff; }
        h1, h2, h3, h4, h5 { font-family: 'Plus Jakarta Sans', sans-serif; }

        .btn-primary {
            --bs-btn-bg: #0c6b58;
            --bs-btn-border-color: #0c6b58;
            --bs-btn-hover-bg: #095446;
            --bs-btn-hover-border-color: #095446;
            --bs-btn-active-bg: #095446;
            --bs-btn-active-border-color: #095446;
        }

        .orca-topbar { background: #0a4f41; color: #fff; font-size: 14px; padding: 8px 0; }
        .orca-topbar a { color: #fff; text-decoration: none; }
        .orca-header { background: #fff; padding: 16px 0; border-bottom: 1px solid #e8eceb; }
        .orca-brand {
            display: flex; align-items: center; gap: 12px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 800; font-size: 28px; color: #111; text-decoration: none;
        }
        .orca-logo {
            width: 44px; height: 44px; border-radius: 12px;
            background: #0c6b58; color: #fff;
            display: inline-flex; align-items: center; justify-content: center;
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="orca-topbar">
        <div class="container d-flex justify-content-between align-items-center">
            <span>✦ Gratis ongkir untuk pesanan tertentu di Batam</span>
            <a href="/lacak-pesanan">Lacak Pesanan</a>
        </div>
    </div>

    <header class="orca-header">
        <div class="container d-flex justify-content-between align-items-center">
            <a href="/" class="orca-brand">
                <span class="orca-logo"><i class="bi bi-bag"></i></span>
                Orca Daily
            </a>
            <div class="d-flex gap-2">
                <a href="/checkout" class="btn btn-primary rounded-pill px-4">
                    <i class="bi bi-cart me-1"></i> Checkout
                </a>
            </div>
        </div>
    </header>

    <main class="container py-4">
        @yield('content')
    </main>

    <footer class="text-center text-muted py-4">
        &copy; {{ date('Y') }} Orca Daily - Frozen Food Batam
    </footer>
</body>
</html>