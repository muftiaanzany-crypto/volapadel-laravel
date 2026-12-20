<?php $__env->startSection('title', 'Reservasi & Booking Lapangan Padel'); ?>

<?php $__env->startSection('content'); ?>
<section class="vp-hero">
    <div class="vp-container vp-hero-grid">
        <div>
            <div class="vp-eyebrow">
                <span style="width:8px; height:8px; border-radius:50%; background:#FF6B2C; display:inline-block;"></span>
                Booking Instan · 06:00 – 22:00 WIB
            </div>
            <h1>Main Padel Lebih Cepat.<br>Booking <span>Tanpa Ribet.</span></h1>
            <p class="vp-hero-sub">
                Cek slot lapangan secara real-time, sewa raket &amp; tabung bola, tambah sesi pelatih bersertifikat, atau gabung Open Match sesuai level permainan Anda.
            </p>
            <div class="vp-hero-cta">
                <a href="<?php echo e(route('bookings.create')); ?>" class="vp-btn vp-btn-orange vp-btn-lg">Booking Lapangan Sekarang</a>
                <a href="<?php echo e(route('schedule.index')); ?>" class="vp-btn vp-btn-white vp-btn-lg">Lihat Jadwal Live</a>
            </div>
            <div class="vp-hero-stats">
                <div class="vp-hero-stat">
                    <strong><?php echo e($courts->count()); ?></strong>
                    <span>Lapangan Standar WPT</span>
                </div>
                <div class="vp-hero-stat">
                    <strong><?php echo e($totalFreeToday); ?></strong>
                    <span>Slot Kosong Hari Ini</span>
                </div>
                <div class="vp-hero-stat">
                    <strong><?php echo e($openMatches->count()); ?></strong>
                    <span>Open Match Aktif</span>
                </div>
            </div>
        </div>

        <div class="vp-hero-card">
            <div class="vp-hero-card-top">
                <div>
                    <div style="font-size:0.73rem; text-transform:uppercase; letter-spacing:0.08em; color:#FFAD87; font-weight:700;">Live Hari Ini</div>
                    <div style="font-weight:800; font-size:1.15rem; margin-top:2px;"><?php echo e(\Carbon\Carbon::parse($today)->translatedFormat('d M Y')); ?></div>
                </div>
                <div class="vp-hero-ball">
                    <img src="<?php echo e(asset('images/padel-logo.svg')); ?>" alt="Bola Padel" style="width:46px; height:46px;">
                </div>
            </div>

            <?php $__currentLoopData = $courts->take(4); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $court): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php $av = $courtAvailability[$court->id] ?? ['free' => 0, 'total' => 16]; ?>
                <a href="<?php echo e(route('bookings.create', ['court_id' => $court->id, 'date' => $today])); ?>" class="vp-quick-slot">
                    <div>
                        <strong><?php echo e($court->name); ?></strong>
                        <small><?php echo e($court->court_type); ?> · mulai Rp <?php echo e(number_format($court->base_price / 1000, 0)); ?>k/jam</small>
                    </div>
                    <span class="vp-pill-free"><?php echo e($av['free']); ?> slot</span>
                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</section>

<main class="vp-container">
    
    <?php if($promos->isNotEmpty()): ?>
        <section class="vp-section" style="padding-bottom: 10px;">
            <div class="vp-grid-3">
                <?php $__currentLoopData = $promos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $promo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="vp-card" style="display:flex; align-items:center; justify-content:space-between; gap:12px; padding:16px 20px; border-left: 4px solid #FF6B2C;">
                        <div>
                            <div style="font-size:0.72rem; text-transform:uppercase; font-weight:700; color:var(--vp-text-light);">Kode Promo</div>
                            <div style="font-weight:700; font-size:0.9rem; color:var(--vp-navy);"><?php echo e($promo->label); ?></div>
                        </div>
                        <span class="vp-badge vp-badge-navy vp-mono"><?php echo e($promo->code); ?></span>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </section>
    <?php endif; ?>

    
    <section class="vp-section">
        <div class="vp-section-head">
            <div>
                <h2>Lapangan Unggulan</h2>
                <p class="vp-page-sub">Karpet Mondo WPT resmi dengan pencahayaan anti-glare &amp; kaca panoramic 12mm.</p>
            </div>
            <a href="<?php echo e(route('courts.index')); ?>" class="vp-btn vp-btn-outline vp-btn-sm">Semua Lapangan &rarr;</a>
        </div>

        <div class="vp-grid-3">
            <?php $__currentLoopData = $courts->take(3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $court): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                    $av = $courtAvailability[$court->id] ?? ['free' => 0, 'total' => 16];
                    $photoFile = match (true) {
                        str_contains($court->court_type, 'Championship') => 'court-championship.jpg',
                        str_contains($court->court_type, 'Outdoor') => 'court-outdoor.jpg',
                        str_contains($court->court_type, 'Classic') => 'court-classic.jpg',
                        default => 'court-indoor.jpg',
                    };
                ?>
                <div class="vp-card vp-card-hover">
                    <div class="vp-court-visual">
                        <img src="<?php echo e(asset('images/' . $photoFile)); ?>" alt="<?php echo e($court->name); ?>" class="vp-court-photo">
                        <span class="vp-badge vp-badge-orange vp-mono" style="align-self:flex-start;"><?php echo e($court->code); ?></span>
                        <div>
                            <div style="font-size:0.73rem; opacity:0.88;"><?php echo e($court->court_type); ?></div>
                            <div style="font-weight:800; font-size:1.05rem;"><?php echo e($court->surface); ?></div>
                        </div>
                    </div>
                    <h3 style="margin:0 0 6px; font-size:1.06rem; color:var(--vp-navy);"><?php echo e($court->name); ?></h3>
                    <p style="margin:0; font-size:0.84rem; color:var(--vp-text-muted);"><?php echo e(Str::limit($court->description, 95)); ?></p>
                    <div class="vp-court-tags">
                        <?php $__currentLoopData = array_slice($court->facilities_list, 0, 3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $fac): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <span class="vp-chip"><?php echo e($fac); ?></span>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                    <div style="display:flex; align-items:center; justify-content:space-between; padding-top:12px; border-top:1px solid var(--vp-border);">
                        <div>
                            <strong style="color:var(--vp-navy); font-size:1.05rem;">Rp <?php echo e(number_format($court->base_price, 0, ',', '.')); ?></strong>
                            <small style="color:var(--vp-text-light);">/jam · <?php echo e($av['free']); ?> kosong</small>
                        </div>
                        <a href="<?php echo e(route('bookings.create', ['court_id' => $court->id, 'date' => $today])); ?>" class="vp-btn vp-btn-navy vp-btn-sm">Pilih</a>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </section>

    
    <section class="vp-section" style="padding-top: 8px;">
        <div class="vp-section-head">
            <div>
                <h2>Open Match · Cari Partner Main</h2>
                <p class="vp-page-sub">Belum punya 4 pemain? Gabung sesi terbuka dan patungan biaya otomatis.</p>
            </div>
            <a href="<?php echo e(route('matches.index')); ?>" class="vp-btn vp-btn-outline vp-btn-sm">Lihat Semua Match &rarr;</a>
        </div>

        <div class="vp-grid-3">
            <?php $__empty_1 = true; $__currentLoopData = $openMatches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $match): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php $joined = $match->matchPlayers->count(); $max = $match->max_players; ?>
                <div class="vp-card vp-card-hover">
                    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px;">
                        <span class="vp-badge vp-badge-orange"><?php echo e($match->match_level); ?></span>
                        <span class="vp-badge vp-badge-navy"><?php echo e($match->booking_date->translatedFormat('d M')); ?> · <?php echo e($match->time_range); ?></span>
                    </div>
                    <h3 style="margin:0 0 4px; font-size:1rem; color:var(--vp-navy);"><?php echo e($match->court->name); ?></h3>
                    <p style="margin:0; font-size:0.83rem; color:var(--vp-text-muted);"><?php echo e($match->notes ?: 'Match santai & kompetitif terbuka untuk komunitas.'); ?></p>
                    <div class="vp-slots-dots">
                        <?php for($i = 0; $i < $max; $i++): ?>
                            <span class="vp-slot-dot <?php echo e($i < $joined ? 'is-filled' : 'is-open'); ?>">
                                <?php echo e($i < $joined ? strtoupper(substr($match->matchPlayers[$i]->player_name, 0, 1)) : '+'); ?>

                            </span>
                        <?php endfor; ?>
                        <span style="align-self:center; margin-left:6px; font-size:0.8rem; color:var(--vp-text-muted); font-weight:600;">
                            <?php echo e($joined); ?>/<?php echo e($max); ?> pemain
                        </span>
                    </div>
                    <div style="display:flex; justify-content:space-between; align-items:center; padding-top:12px; border-top:1px solid var(--vp-border);">
                        <div>
                            <small style="display:block; color:var(--vp-text-light); font-size:0.72rem;">Split / orang</small>
                            <strong style="color:var(--vp-orange);">Rp <?php echo e(number_format($match->split_price, 0, ',', '.')); ?></strong>
                        </div>
                        <a href="<?php echo e(route('matches.index')); ?>" class="vp-btn vp-btn-orange vp-btn-sm">Gabung</a>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="vp-card" style="grid-column:1/-1; text-align:center; color:var(--vp-text-muted);">
                    Belum ada Open Match aktif saat ini. Buat booking baru dan aktifkan opsi Open Match!
                </div>
            <?php endif; ?>
        </div>
    </section>

    
    <section class="vp-section" style="padding-top: 8px; padding-bottom: 16px;">
        <div class="vp-gear-banner">
            <span class="vp-badge vp-badge-orange" style="margin-bottom:12px;">Pro Shop Rental</span>
            <h2>Lupa Bawa Raket atau Butuh Bola Baru?</h2>
            <p>Sewa raket carbon Bullpadel &amp; Head, tabung bola standar FIP, serta pesan sesi pelatih langsung saat checkout booking lapangan.</p>
            <a href="<?php echo e(route('catalog.index')); ?>" class="vp-btn vp-btn-orange">Lihat Sewa &amp; Pelatih &rarr;</a>
        </div>
    </section>

    
    <section class="vp-section" style="padding-top: 8px;">
        <div class="vp-section-head">
            <div>
                <h2>Pelatih Tersertifikasi</h2>
                <p class="vp-page-sub">Tingkatkan bandeja, vibora, dan taktik ganda langsung bersama coach profesional.</p>
            </div>
            <a href="<?php echo e(route('catalog.index')); ?>" class="vp-btn vp-btn-outline vp-btn-sm">Katalog Sewa &amp; Coach &rarr;</a>
        </div>
        <div class="vp-grid-3">
            <?php $__currentLoopData = $coaches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $coach): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="vp-card">
                    <div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:10px;">
                        <span class="vp-badge vp-badge-navy"><?php echo e($coach->certification); ?></span>
                        <strong style="color:var(--vp-orange); font-size:0.85rem;">&#9733; <?php echo e(number_format($coach->rating, 1)); ?></strong>
                    </div>
                    <h3 style="margin:0 0 4px; color:var(--vp-navy); font-size:1.02rem;"><?php echo e($coach->name); ?></h3>
                    <div style="font-size:0.8rem; font-weight:700; color:var(--vp-orange); margin-bottom:6px;"><?php echo e($coach->specialty); ?></div>
                    <p style="margin:0 0 12px; font-size:0.82rem; color:var(--vp-text-muted);"><?php echo e($coach->bio); ?></p>
                    <div style="font-weight:800; color:var(--vp-navy);">Rp <?php echo e(number_format($coach->hourly_fee, 0, ',', '.')); ?> <small style="font-weight:500; color:var(--vp-text-light);">/jam</small></div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </section>
</main>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\volapadel-laravel\resources\views/home.blade.php ENDPATH**/ ?>