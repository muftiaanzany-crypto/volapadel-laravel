<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Reservasi Lapangan Padel') — VolaPadel</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/padel-logo.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Mono:wght@400;500&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/volapadel.css') }}?v={{ file_exists(public_path('css/volapadel.css')) ? filemtime(public_path('css/volapadel.css')) : '1' }}">
</head>
<body>
    <header class="vp-header">
        <div class="vp-container vp-nav-bar">
            <a href="{{ route('home') }}" class="vp-brand" aria-label="VolaPadel Home">
                <img src="{{ asset('images/padel-logo.svg') }}" alt="Logo Bola Padel VolaPadel" class="vp-logo">
                <div>
                    <div class="vp-brand-name">Vola<span>Padel</span></div>
                    <span class="vp-brand-tag">Court Reservation Club</span>
                </div>
            </a>

            <nav class="vp-nav-links" id="vp-nav-links" aria-label="Navigasi utama">
                <a href="{{ route('schedule.index') }}" class="vp-nav-link {{ request()->routeIs('schedule.*') ? 'is-active' : '' }}">Jadwal Live</a>
                <a href="{{ route('courts.index') }}" class="vp-nav-link {{ request()->routeIs('courts.*') ? 'is-active' : '' }}">Lapangan</a>
                <a href="{{ route('matches.index') }}" class="vp-nav-link {{ request()->routeIs('matches.*') ? 'is-active' : '' }}">Open Match</a>
                <a href="{{ route('catalog.index') }}" class="vp-nav-link {{ request()->routeIs('catalog.*') ? 'is-active' : '' }}">Sewa &amp; Pelatih</a>
                @auth
                    <a href="{{ route('dashboard') }}" class="vp-nav-link {{ request()->routeIs('dashboard') ? 'is-active' : '' }}">Dashboard</a>
                    <a href="{{ route('bookings.index') }}" class="vp-nav-link {{ request()->routeIs('bookings.*') ? 'is-active' : '' }}">Reservasi</a>
                @endauth
            </nav>

            <div class="vp-nav-actions">
                @auth
                    <a href="{{ route('bookings.create') }}" class="vp-btn vp-btn-orange vp-btn-sm">+ Book Court</a>
                    <a href="{{ route('dashboard') }}" class="vp-user-pill" title="Dashboard Akun">
                        <span class="vp-avatar {{ Auth::user()->isAdmin() ? 'vp-avatar-orange' : '' }}">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </span>
                        <span class="vp-user-name">{{ Str::before(Auth::user()->name, ' ') }}</span>
                    </a>
                    <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                        @csrf
                        <button type="submit" class="vp-btn vp-btn-ghost vp-btn-sm" title="Keluar">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="vp-btn vp-btn-ghost vp-btn-sm">Masuk</a>
                    <a href="{{ route('register') }}" class="vp-btn vp-btn-orange vp-btn-sm">Daftar &amp; Book</a>
                @endauth
                <button type="button" class="vp-menu-btn" id="vp-menu-btn">Menu</button>
            </div>
        </div>
    </header>

    @if (session('success') || session('error'))
        <div class="vp-container vp-no-print" style="padding-top: 18px;">
            @if (session('success'))
                <div class="vp-alert vp-alert-success">
                    <span>{{ session('success') }}</span>
                    <button type="button" class="vp-alert-close" aria-label="Tutup">&times;</button>
                </div>
            @endif
            @if (session('error'))
                <div class="vp-alert vp-alert-error">
                    <span>{{ session('error') }}</span>
                    <button type="button" class="vp-alert-close" aria-label="Tutup">&times;</button>
                </div>
            @endif
        </div>
    @endif

    @yield('content')

    <footer class="vp-footer">
        <div class="vp-container vp-footer-row">
            <div style="display:flex; align-items:center; gap:10px;">
                <img src="{{ asset('images/padel-logo.svg') }}" alt="VolaPadel" style="width:28px; height:28px;">
                <div>
                    <strong style="color:#fff;">Vola<span style="color:#FF6B2C;">Padel</span></strong>
                    <span style="margin-left:8px;">Reservasi Lapangan Padel · Buka setiap hari 06:00 – 22:00 WIB</span>
                </div>
            </div>
            <div>&copy; {{ date('Y') }} VolaPadel Club · Powered by Laravel</div>
        </div>
    </footer>

    <script>
        window.VOLAPADEL_CFG = {
            slotsUrl: @json(route('api.slots')),
            promoUrl: @json(route('api.promo'))
        };
    </script>
    <script src="{{ asset('js/volapadel.js') }}?v={{ file_exists(public_path('js/volapadel.js')) ? filemtime(public_path('js/volapadel.js')) : '1' }}" defer></script>
</body>
</html>
