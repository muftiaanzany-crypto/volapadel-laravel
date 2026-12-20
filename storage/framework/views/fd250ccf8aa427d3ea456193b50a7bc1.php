<?php $__env->startSection('title', 'Dashboard'); ?>

<?php $__env->startSection('content'); ?>
<main class="vp-container vp-main">
    <div class="vp-page-head">
        <div>
            <h1 class="vp-page-title">
                <?php if($isAdmin): ?>
                    Dashboard Klub VolaPadel
                <?php else: ?>
                    Halo, <?php echo e(Str::before(Auth::user()->name, ' ')); ?>!
                <?php endif; ?>
            </h1>
            <p class="vp-page-sub">
                <?php if($isAdmin): ?>
                    Ringkasan okupansi lapangan, pendapatan terkonfirmasi, dan reservasi hari ini (<?php echo e(\Carbon\Carbon::parse($today)->translatedFormat('d M Y')); ?>).
                <?php else: ?>
                    Level <strong style="color:var(--vp-orange);"><?php echo e(Auth::user()->skill_level); ?></strong> · Pantau jadwal bermain &amp; poin loyalitas Anda.
                <?php endif; ?>
            </p>
        </div>
        <div style="display:flex; gap:10px; flex-wrap:wrap;">
            <a href="<?php echo e(route('schedule.index')); ?>" class="vp-btn vp-btn-outline">Jadwal Live</a>
            <a href="<?php echo e(route('bookings.create')); ?>" class="vp-btn vp-btn-orange">+ Booking Baru</a>
        </div>
    </div>

    <?php if($isAdmin): ?>
        <div class="vp-grid-4" style="margin-bottom:24px;">
            <div class="vp-stat">
                <span class="vp-stat-label">Pendapatan Terkonfirmasi</span>
                <span class="vp-stat-value is-orange">Rp <?php echo e(number_format($confirmedRevenue, 0, ',', '.')); ?></span>
                <span class="vp-stat-meta">Confirmed, Playing &amp; Selesai</span>
            </div>
            <div class="vp-stat">
                <span class="vp-stat-label">Okupansi Hari Ini</span>
                <span class="vp-stat-value"><?php echo e($occupancyPct); ?>%</span>
                <span class="vp-stat-meta"><?php echo e($todayBookings->count()); ?> reservasi aktif hari ini</span>
            </div>
            <div class="vp-stat">
                <span class="vp-stat-label">Menunggu Pembayaran</span>
                <span class="vp-stat-value"><?php echo e($pendingCount); ?></span>
                <span class="vp-stat-meta">Perlu konfirmasi kasir / transfer</span>
            </div>
            <div class="vp-stat">
                <span class="vp-stat-label">Open Match Aktif</span>
                <span class="vp-stat-value"><?php echo e($openMatchCount); ?></span>
                <span class="vp-stat-meta">Sesi cari partner tersedia</span>
            </div>
        </div>

        <div class="vp-grid-2" style="margin-bottom:24px;">
            <div class="vp-card">
                <h2 style="margin:0 0 14px; font-size:1.1rem; color:var(--vp-navy);">Performa &amp; Okupansi per Lapangan</h2>
                <?php $__currentLoopData = $courtStats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div style="margin-bottom:14px;">
                        <div style="display:flex; justify-content:space-between; font-size:0.85rem;">
                            <strong style="color:var(--vp-navy);"><?php echo e($row['court']->name); ?></strong>
                            <span style="color:var(--vp-text-muted); font-weight:600;"><?php echo e($row['hours']); ?> jam · Rp <?php echo e(number_format($row['revenue'], 0, ',', '.')); ?></span>
                        </div>
                        <div class="vp-bar-track">
                            <div class="vp-bar-fill" style="width: <?php echo e(max(4, round(($row['revenue'] / $maxRevenue) * 100))); ?>%;"></div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>

            <div class="vp-card">
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:14px;">
                    <h2 style="margin:0; font-size:1.1rem; color:var(--vp-navy);">Jadwal Main Hari Ini</h2>
                    <a href="<?php echo e(route('schedule.index')); ?>" style="font-size:0.82rem; font-weight:700; color:var(--vp-orange);">Matriks Penuh &rarr;</a>
                </div>
                <?php $__empty_1 = true; $__currentLoopData = $todayBookings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bk): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div style="display:flex; justify-content:space-between; align-items:center; padding:11px 0; border-bottom:1px solid var(--vp-border); gap:12px;">
                        <div>
                            <div style="font-weight:700; font-size:0.9rem; color:var(--vp-navy);"><?php echo e($bk->time_range); ?> · <?php echo e($bk->court->code); ?></div>
                            <div style="font-size:0.8rem; color:var(--vp-text-muted);"><?php echo e($bk->player_name); ?> <?php if($bk->is_open_match): ?> · <span style="color:var(--vp-orange); font-weight:700;">Open Match</span> <?php endif; ?></div>
                        </div>
                        <div style="display:flex; align-items:center; gap:8px;">
                            <span class="vp-badge vp-badge-<?php echo e($bk->status_tone); ?>"><?php echo e($bk->status_label); ?></span>
                            <?php if($bk->status === 'confirmed' || $bk->status === 'pending'): ?>
                                <form method="POST" action="<?php echo e(route('bookings.checkin', $bk->id)); ?>" style="margin:0;">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit" class="vp-btn vp-btn-navy vp-btn-sm">Check-in</button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <p style="color:var(--vp-text-muted); font-size:0.88rem;">Belum ada reservasi untuk hari ini.</p>
                <?php endif; ?>
            </div>
        </div>

        <div class="vp-card" style="padding:0; overflow:hidden;">
            <div style="padding:18px 22px; display:flex; justify-content:space-between; align-items:center; border-bottom:1px solid var(--vp-border);">
                <h2 style="margin:0; font-size:1.1rem; color:var(--vp-navy);">Reservasi Terbaru</h2>
                <a href="<?php echo e(route('bookings.index')); ?>" class="vp-btn vp-btn-outline vp-btn-sm">Lihat Semua</a>
            </div>
            <div class="vp-table-wrap" style="border:none; border-radius:0;">
                <table class="vp-table">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Pemain</th>
                            <th>Lapangan</th>
                            <th>Jadwal</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $recentBookings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td class="vp-mono" style="font-weight:700; color:var(--vp-navy);"><?php echo e($b->booking_code); ?></td>
                                <td><?php echo e($b->player_name); ?></td>
                                <td><?php echo e($b->court->name); ?></td>
                                <td><?php echo e($b->booking_date->translatedFormat('d M')); ?> · <?php echo e($b->time_range); ?></td>
                                <td style="font-weight:700;">Rp <?php echo e(number_format($b->total_price, 0, ',', '.')); ?></td>
                                <td><span class="vp-badge vp-badge-<?php echo e($b->status_tone); ?>"><?php echo e($b->status_label); ?></span></td>
                                <td><a href="<?php echo e(route('bookings.show', $b->id)); ?>" class="vp-btn vp-btn-outline vp-btn-sm">Pass</a></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php else: ?>
        
        <div class="vp-grid-3" style="margin-bottom:24px;">
            <div class="vp-stat">
                <span class="vp-stat-label">Poin Loyalitas</span>
                <span class="vp-stat-value is-orange"><?php echo e(number_format(Auth::user()->loyalty_points, 0, ',', '.')); ?></span>
                <span class="vp-stat-meta">+50 pts/jam booking · +30 pts Open Match</span>
            </div>
            <div class="vp-stat">
                <span class="vp-stat-label">Jadwal Mendatang</span>
                <span class="vp-stat-value"><?php echo e($upcomingBookings->count()); ?></span>
                <span class="vp-stat-meta">Reservasi &amp; Open Match aktif</span>
            </div>
            <div class="vp-stat">
                <span class="vp-stat-label">Total Riwayat Main</span>
                <span class="vp-stat-value"><?php echo e($myBookings->count()); ?></span>
                <span class="vp-stat-meta"><?php echo e($activeCourtsCount); ?> lapangan siap dipilih</span>
            </div>
        </div>

        <div class="vp-grid-2">
            <div class="vp-card">
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:14px;">
                    <h2 style="margin:0; font-size:1.1rem; color:var(--vp-navy);">Reservasi Saya</h2>
                    <a href="<?php echo e(route('bookings.index')); ?>" style="font-size:0.82rem; font-weight:700; color:var(--vp-orange);">Semua &rarr;</a>
                </div>
                <?php $__empty_1 = true; $__currentLoopData = $myBookings->take(5); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div style="display:flex; justify-content:space-between; align-items:center; padding:12px 0; border-bottom:1px solid var(--vp-border); gap:10px;">
                        <div>
                            <div style="font-weight:700; color:var(--vp-navy); font-size:0.9rem;"><?php echo e($b->court->name); ?></div>
                            <div style="font-size:0.8rem; color:var(--vp-text-muted);"><?php echo e($b->booking_date->translatedFormat('d M Y')); ?> · <?php echo e($b->time_range); ?></div>
                        </div>
                        <div style="display:flex; align-items:center; gap:8px;">
                            <span class="vp-badge vp-badge-<?php echo e($b->status_tone); ?>"><?php echo e($b->status_label); ?></span>
                            <a href="<?php echo e(route('bookings.show', $b->id)); ?>" class="vp-btn vp-btn-outline vp-btn-sm">Pass</a>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <p style="color:var(--vp-text-muted); font-size:0.9rem;">Anda belum memiliki reservasi. Yuk booking lapangan pertama Anda!</p>
                <?php endif; ?>
            </div>

            <div class="vp-card">
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:14px;">
                    <h2 style="margin:0; font-size:1.1rem; color:var(--vp-navy);">Rekomendasi Open Match</h2>
                    <a href="<?php echo e(route('matches.index')); ?>" style="font-size:0.82rem; font-weight:700; color:var(--vp-orange);">Lihat Semua &rarr;</a>
                </div>
                <?php $__empty_1 = true; $__currentLoopData = $recommendedMatches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div style="display:flex; justify-content:space-between; align-items:center; padding:12px 0; border-bottom:1px solid var(--vp-border); gap:10px;">
                        <div>
                            <div style="font-weight:700; color:var(--vp-navy); font-size:0.9rem;"><?php echo e($m->court->name); ?> · <span style="color:var(--vp-orange);"><?php echo e($m->match_level); ?></span></div>
                            <div style="font-size:0.8rem; color:var(--vp-text-muted);"><?php echo e($m->booking_date->translatedFormat('d M')); ?> · <?php echo e($m->time_range); ?> · <?php echo e($m->matchPlayers->count()); ?>/<?php echo e($m->max_players); ?> pemain</div>
                        </div>
                        <a href="<?php echo e(route('matches.index')); ?>" class="vp-btn vp-btn-orange vp-btn-sm">Cek Slot</a>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <p style="color:var(--vp-text-muted); font-size:0.9rem;">Belum ada Open Match aktif.</p>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>
</main>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\volapadel-laravel\resources\views/dashboard.blade.php ENDPATH**/ ?>