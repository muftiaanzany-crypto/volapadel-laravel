<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'Reservasi Lapangan Padel'); ?> — VolaPadel</title>
    <link rel="icon" type="image/svg+xml" href="<?php echo e(asset('images/padel-logo.svg')); ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Mono:wght@400;500&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo e(asset('css/volapadel.css')); ?>?v=<?php echo e(file_exists(public_path('css/volapadel.css')) ? filemtime(public_path('css/volapadel.css')) : '1'); ?>">
</head>
<body>
    <header class="vp-header">
        <div class="vp-container vp-nav-bar">
            <a href="<?php echo e(route('home')); ?>" class="vp-brand" aria-label="VolaPadel Home">
                <img src="<?php echo e(asset('images/padel-logo.svg')); ?>" alt="Logo Bola Padel VolaPadel" class="vp-logo">
                <div>
                    <div class="vp-brand-name">Vola<span>Padel</span></div>
                    <span class="vp-brand-tag">Court Reservation Club</span>
                </div>
            </a>

            <nav class="vp-nav-links" id="vp-nav-links" aria-label="Navigasi utama">
                <a href="<?php echo e(route('schedule.index')); ?>" class="vp-nav-link <?php echo e(request()->routeIs('schedule.*') ? 'is-active' : ''); ?>">Jadwal Live</a>
                <a href="<?php echo e(route('courts.index')); ?>" class="vp-nav-link <?php echo e(request()->routeIs('courts.*') ? 'is-active' : ''); ?>">Lapangan</a>
                <a href="<?php echo e(route('matches.index')); ?>" class="vp-nav-link <?php echo e(request()->routeIs('matches.*') ? 'is-active' : ''); ?>">Open Match</a>
                <a href="<?php echo e(route('catalog.index')); ?>" class="vp-nav-link <?php echo e(request()->routeIs('catalog.*') ? 'is-active' : ''); ?>">Sewa &amp; Pelatih</a>
                <?php if(auth()->guard()->check()): ?>
                    <a href="<?php echo e(route('dashboard')); ?>" class="vp-nav-link <?php echo e(request()->routeIs('dashboard') ? 'is-active' : ''); ?>">Dashboard</a>
                    <a href="<?php echo e(route('bookings.index')); ?>" class="vp-nav-link <?php echo e(request()->routeIs('bookings.*') ? 'is-active' : ''); ?>">Reservasi</a>
                <?php endif; ?>
            </nav>

            <div class="vp-nav-actions">
                <?php if(auth()->guard()->check()): ?>
                    <a href="<?php echo e(route('bookings.create')); ?>" class="vp-btn vp-btn-orange vp-btn-sm">+ Book Court</a>
                    <a href="<?php echo e(route('dashboard')); ?>" class="vp-user-pill" title="Dashboard Akun">
                        <span class="vp-avatar <?php echo e(Auth::user()->isAdmin() ? 'vp-avatar-orange' : ''); ?>">
                            <?php echo e(strtoupper(substr(Auth::user()->name, 0, 1))); ?>

                        </span>
                        <span class="vp-user-name"><?php echo e(Str::before(Auth::user()->name, ' ')); ?></span>
                    </a>
                    <form method="POST" action="<?php echo e(route('logout')); ?>" style="margin:0;">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="vp-btn vp-btn-ghost vp-btn-sm" title="Keluar">Keluar</button>
                    </form>
                <?php else: ?>
                    <a href="<?php echo e(route('login')); ?>" class="vp-btn vp-btn-ghost vp-btn-sm">Masuk</a>
                    <a href="<?php echo e(route('register')); ?>" class="vp-btn vp-btn-orange vp-btn-sm">Daftar &amp; Book</a>
                <?php endif; ?>
                <button type="button" class="vp-menu-btn" id="vp-menu-btn">Menu</button>
            </div>
        </div>
    </header>

    <?php if(session('success') || session('error')): ?>
        <div class="vp-container vp-no-print" style="padding-top: 18px;">
            <?php if(session('success')): ?>
                <div class="vp-alert vp-alert-success">
                    <span><?php echo e(session('success')); ?></span>
                    <button type="button" class="vp-alert-close" aria-label="Tutup">&times;</button>
                </div>
            <?php endif; ?>
            <?php if(session('error')): ?>
                <div class="vp-alert vp-alert-error">
                    <span><?php echo e(session('error')); ?></span>
                    <button type="button" class="vp-alert-close" aria-label="Tutup">&times;</button>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <?php echo $__env->yieldContent('content'); ?>

    <footer class="vp-footer">
        <div class="vp-container vp-footer-row">
            <div style="display:flex; align-items:center; gap:10px;">
                <img src="<?php echo e(asset('images/padel-logo.svg')); ?>" alt="VolaPadel" style="width:28px; height:28px;">
                <div>
                    <strong style="color:#fff;">Vola<span style="color:#FF6B2C;">Padel</span></strong>
                    <span style="margin-left:8px;">Reservasi Lapangan Padel · Buka setiap hari 06:00 – 22:00 WIB</span>
                </div>
            </div>
            <div>&copy; <?php echo e(date('Y')); ?> VolaPadel Club · Powered by Laravel</div>
        </div>
    </footer>

    <script>
        window.VOLAPADEL_CFG = {
            slotsUrl: <?php echo json_encode(route('api.slots'), 15, 512) ?>,
            promoUrl: <?php echo json_encode(route('api.promo'), 15, 512) ?>
        };
    </script>
    <script src="<?php echo e(asset('js/volapadel.js')); ?>?v=<?php echo e(file_exists(public_path('js/volapadel.js')) ? filemtime(public_path('js/volapadel.js')) : '1'); ?>" defer></script>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\volapadel-laravel\resources\views/layouts/app.blade.php ENDPATH**/ ?>