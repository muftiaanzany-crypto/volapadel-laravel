<?php $__env->startSection('title', 'Open Match Komunitas'); ?>

<?php $__env->startSection('content'); ?>
<main class="vp-container vp-main">
    <div class="vp-page-head">
        <div>
            <h1 class="vp-page-title">Open Match · Cari Partner</h1>
            <p class="vp-page-sub">Gabung sesi padel terbuka sesuai level Anda. Biaya lapangan otomatis dibagi rata (split bill) untuk 4 pemain.</p>
        </div>
        <a href="<?php echo e(route('bookings.create')); ?>" class="vp-btn vp-btn-orange">+ Buat Open Match</a>
    </div>

    <div class="vp-filter-bar">
        <a href="<?php echo e(route('matches.index')); ?>" class="vp-filter-pill <?php echo e($level === '' ? 'is-active' : ''); ?>">Semua Level</a>
        <?php $__currentLoopData = ['Beginner', 'Intermediate', 'Advanced', 'Pro']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lvl): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a href="<?php echo e(route('matches.index', ['level' => $lvl])); ?>" class="vp-filter-pill <?php echo e($level === $lvl ? 'is-active' : ''); ?>"><?php echo e($lvl); ?></a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <div class="vp-grid-3">
        <?php $__empty_1 = true; $__currentLoopData = $matches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $match): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <?php
                $joined = $match->matchPlayers->count();
                $max = $match->max_players;
                $isJoined = Auth::check() && $match->matchPlayers->contains('user_id', Auth::id());
                $isHost = Auth::check() && $match->matchPlayers->where('user_id', Auth::id())->where('is_host', true)->isNotEmpty();
            ?>
            <div class="vp-card vp-card-hover">
                <div style="display:flex; justify-content:space-between; align-items:center; gap:8px; margin-bottom:10px;">
                    <span class="vp-badge vp-badge-orange"><?php echo e($match->match_level); ?></span>
                    <span class="vp-badge vp-badge-navy"><?php echo e($match->booking_date->translatedFormat('d M Y')); ?></span>
                </div>
                <h2 style="margin:0 0 4px; font-size:1.08rem; color:var(--vp-navy);"><?php echo e($match->court->name); ?></h2>
                <div style="font-size:0.84rem; font-weight:700; color:var(--vp-orange); margin-bottom:8px;"><?php echo e($match->time_range); ?> WIB (<?php echo e($match->duration_hours); ?> jam)</div>
                <p style="margin:0; font-size:0.83rem; color:var(--vp-text-muted);"><?php echo e($match->notes ?: 'Match terbuka untuk komunitas VolaPadel.'); ?></p>

                <div class="vp-slots-dots">
                    <?php for($i = 0; $i < $max; $i++): ?>
                        <?php $p = $match->matchPlayers[$i] ?? null; ?>
                        <span class="vp-slot-dot <?php echo e($p ? 'is-filled' : 'is-open'); ?>" title="<?php echo e($p ? $p->player_name . ' (' . $p->skill_level . ')' : 'Slot kosong'); ?>">
                            <?php echo e($p ? strtoupper(substr($p->player_name, 0, 1)) : '+'); ?>

                        </span>
                    <?php endfor; ?>
                    <span style="align-self:center; margin-left:6px; font-size:0.8rem; color:var(--vp-text-muted); font-weight:600;"><?php echo e($joined); ?>/<?php echo e($max); ?> terisi</span>
                </div>

                <div style="font-size:0.78rem; color:var(--vp-text-muted); margin-bottom:14px;">
                    Host: <strong style="color:var(--vp-navy);"><?php echo e($match->player_name); ?></strong>
                </div>

                <div style="display:flex; justify-content:space-between; align-items:center; padding-top:12px; border-top:1px solid var(--vp-border); gap:10px;">
                    <div>
                        <small style="display:block; color:var(--vp-text-light); font-size:0.72rem;">Patungan / orang</small>
                        <strong style="color:var(--vp-navy); font-size:1.02rem;">Rp <?php echo e(number_format($match->split_price, 0, ',', '.')); ?></strong>
                    </div>

                    <?php if(auth()->guard()->check()): ?>
                        <?php if($isHost): ?>
                            <a href="<?php echo e(route('bookings.show', $match->id)); ?>" class="vp-btn vp-btn-outline vp-btn-sm">Kelola Host</a>
                        <?php elseif($isJoined): ?>
                            <form method="POST" action="<?php echo e(route('matches.leave', $match->id)); ?>" style="margin:0;">
                                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="vp-btn vp-btn-danger vp-btn-sm">Keluar</button>
                            </form>
                        <?php elseif($joined >= $max): ?>
                            <span class="vp-badge vp-badge-muted">Penuh</span>
                        <?php else: ?>
                            <form method="POST" action="<?php echo e(route('matches.join', $match->id)); ?>" style="margin:0;">
                                <?php echo csrf_field(); ?>
                                <button type="submit" class="vp-btn vp-btn-orange vp-btn-sm">Gabung Match</button>
                            </form>
                        <?php endif; ?>
                    <?php else: ?>
                        <a href="<?php echo e(route('login')); ?>" class="vp-btn vp-btn-orange vp-btn-sm">Masuk &amp; Gabung</a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="vp-card" style="grid-column:1/-1; text-align:center; padding:36px; color:var(--vp-text-muted);">
                Belum ada Open Match untuk level ini.
            </div>
        <?php endif; ?>
    </div>
</main>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\volapadel-laravel\resources\views/open-matches/index.blade.php ENDPATH**/ ?>