<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Peminjaman Ruang Rapat') - Pemerintah Kabupaten Bandung Barat</title>
    <link rel="icon" href="{{ asset('images/logo-kbb.png') }}">
    @if (file_exists(public_path('vendor/bootstrap/bootstrap.min.css')))
        <link href="{{ asset('vendor/bootstrap/bootstrap.min.css') }}" rel="stylesheet">
    @else
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    @endif
    <style>
        :root {
            --brand: #0B3C6F;       /* biru tua pemerintahan */
            --brand-dark: #082B50;
            --brand-light: #EAF0F7;
            --accent: #C9A227;      /* emas */
            --ink: #1F2937;
        }
        body { background: #F3F5F8; color: var(--ink); font-family: "Segoe UI", system-ui, -apple-system, Roboto, Arial, sans-serif; }
        a { color: var(--brand); }

        .topbar { background: var(--brand-dark); color: #cfd8e3; font-size: .8rem; padding: .35rem 0; }
        .site-header { background: #fff; border-bottom: 1px solid #e3e8ef; padding: .9rem 0; }
        .brand-logo { height: 66px; width: auto; }
        .brand-text small { display: block; letter-spacing: .08em; text-transform: uppercase; color: #6b7280; font-size: .72rem; }
        .brand-text strong { display: block; color: var(--brand); font-size: 1.3rem; line-height: 1.15; }
        .brand-text span { color: #4b5563; font-size: .9rem; }

        .main-nav { background: var(--brand); border-bottom: 4px solid var(--accent); padding: 0; }
        .main-nav .nav-link { color: #fff; font-weight: 500; padding: .85rem 1.1rem; }
        .main-nav .nav-link:hover, .main-nav .nav-link.active { background: var(--brand-dark); color: #fff; }
        .main-nav .btn-link { text-decoration: none; }

        .btn-primary { --bs-btn-bg: var(--brand); --bs-btn-border-color: var(--brand);
            --bs-btn-hover-bg: var(--brand-dark); --bs-btn-hover-border-color: var(--brand-dark);
            --bs-btn-active-bg: var(--brand-dark); --bs-btn-active-border-color: var(--brand-dark); }
        .btn-outline-primary { --bs-btn-color: var(--brand); --bs-btn-border-color: var(--brand);
            --bs-btn-hover-bg: var(--brand); --bs-btn-hover-border-color: var(--brand); }
        .btn-accent { background: var(--accent); border-color: var(--accent); color: #1b1b1b; font-weight: 600; }
        .btn-accent:hover { background: #b08d1f; border-color: #b08d1f; color: #1b1b1b; }

        .nav-pills { --bs-nav-pills-link-active-bg: var(--brand); }
        .nav-pills .nav-link { color: var(--brand); }
        .nav-pills .nav-link.active { color: #fff; }
        .card { border: 1px solid #e3e8ef; border-radius: .5rem; }
        .card-header { border-bottom: 2px solid var(--accent); }
        .section-title { color: var(--brand); font-weight: 700; border-left: 5px solid var(--accent); padding-left: .75rem; }

        .site-footer { background: var(--brand-dark); color: #cfd8e3; font-size: .85rem; border-top: 4px solid var(--accent); }
        .site-footer a { color: #fff; }

        @media print {
            .topbar, .site-header, .main-nav, .site-footer, .no-print, .alert { display: none !important; }
            body { background: #fff; }
            * { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            .card { box-shadow: none !important; }
        }
    </style>
</head>
<body>
<div class="topbar">
    <div class="container d-flex justify-content-between flex-wrap gap-1">
        <span>Layanan Internal Pemerintah Kabupaten Bandung Barat</span>
        <span>{{ now()->translatedFormat('l, d F Y') }}</span>
    </div>
</div>

<header class="site-header">
    <div class="container d-flex align-items-center gap-3">
        <a href="{{ route('beranda') }}" class="d-flex align-items-center gap-3 text-decoration-none">
            @include('partials.logo', ['class' => 'brand-logo'])
            <div class="brand-text">
                <small>Pemerintah Kabupaten Bandung Barat</small>
                <strong>Layanan Peminjaman Ruang Rapat</strong>
                <span>Dinas Komunikasi, Informatika, dan Statistik (Diskominfotik)</span>
            </div>
        </a>
    </div>
</header>

<nav class="navbar navbar-expand-lg navbar-dark main-nav">
    <div class="container">
        <button class="navbar-toggler my-2" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('beranda') ? 'active' : '' }}" href="{{ route('beranda') }}">Beranda</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('booking.create', 'booking.sukses') ? 'active' : '' }}" href="{{ route('booking.create') }}">Ajukan Peminjaman</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('booking.status') ? 'active' : '' }}" href="{{ route('booking.status') }}">Cek Status</a></li>
            </ul>
            <ul class="navbar-nav">
                @auth
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.*') ? 'active' : '' }}" href="{{ route('admin.index') }}">Dashboard Admin</a></li>
                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}">@csrf
                            <button class="btn btn-link nav-link">Keluar</button>
                        </form>
                    </li>
                @else
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('login') ? 'active' : '' }}" href="{{ route('login') }}">Login Admin</a></li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

<main class="container py-4">
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    @yield('content')
</main>

<footer class="site-footer mt-4">
    <div class="container py-3 d-flex justify-content-between flex-wrap gap-1">
        <span>&copy; {{ date('Y') }} Pemerintah Kabupaten Bandung Barat</span>
        <span>Dinas Komunikasi, Informatika, dan Statistik</span>
    </div>
</footer>
@if (file_exists(public_path('vendor/bootstrap/bootstrap.bundle.min.js')))
    <script src="{{ asset('vendor/bootstrap/bootstrap.bundle.min.js') }}"></script>
@else
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@endif
@stack('scripts')
</body>
</html>
