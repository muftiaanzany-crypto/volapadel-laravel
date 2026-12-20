<?php $__env->startSection('title', 'Jadwal Live Lapangan'); ?>

<?php $__env->startSection('content'); ?>
<main class="vp-container vp-main">
    <div class="vp-page-head">
        <div>
            <h1 class="vp-page-title">Jadwal Live Lapangan</h1>
            <p class="vp-page-sub">
                <?php echo e($carbonDate->translatedFormat('l, d F Y')); ?>

                <?php if($isWeekend): ?>
                    · <strong style="color:var(--vp-orange);">Akhir Pekan (Tarif Peak Berlaku)</strong>
                <?php else: ?>
                    · Tarif Peak berlaku pukul 16:00 – 22:00 WIB
                <?php endif; ?>
            </p>
        </div>
        <form method="GET" action="<?php echo e(route('schedule.index')); ?>" style="display:flex; gap:8px; align-items:center;">
            <input type="date" name="date" value="<?php echo e($selectedDate); ?>" class="vp-input" style="width:auto;" onchange="this.form.submit()">
            <a href="<?php echo e(route('bookings.create', ['date' => $selectedDate])); ?>" class="vp-btn vp-btn-orange">+ Book Slot</a>
        </form>
    </div>

    <div class="vp-date-strip">
        <?php $__currentLoopData = $quickDates; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $qd): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a href="<?php echo e(route('schedule.index', ['date' => $qd['date']])); ?>"
               class="vp-date-pill <?php echo e($qd['date'] === $selectedDate ? 'is-active' : ''); ?> <?php echo e($qd['isWeekend'] ? 'is-weekend' : ''); ?>">
                <span><?php echo e($qd['day']); ?></span>
                <strong><?php echo e($qd['num']); ?></strong>
                <small><?php echo e($qd['month']); ?></small>
            </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <div style="display:flex; gap:14px; flex-wrap:wrap; margin-bottom:14px; font-size:0.8rem; color:var(--vp-text-muted); font-weight:600;">
        <span><span class="vp-badge vp-badge-emerald">Kosong</span> Off-Peak</span>
        <span><span class="vp-badge vp-badge-orange">Peak</span> Jam Ramai / Weekend</span>
        <span><span class="vp-badge vp-badge-navy">Terisi</span> Private Booking</span>
        <span><span class="vp-badge vp-badge-amber">Open Match</span> Bisa Gabung</span>
    </div>

    <div class="vp-matrix-wrap">
        <table class="vp-matrix">
            <thead>
                <tr>
                    <th class="vp-hour-col">Jam WIB</th>
                    <?php $__currentLoopData = $courts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $court): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <th>
                            <div><?php echo e($court->code); ?></div>
                            <div style="font-size:0.73rem; font-weight:500; opacity:0.82;"><?php echo e(Str::after($court->name, '· ')); ?></div>
                        </th>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $hours; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $hour): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php $isPeak = $isWeekend || $hour >= \App\Models\Court::PEAK_START_HOUR; ?>
                    <tr>
                        <td class="vp-hour-col vp-mono"><?php echo e(sprintf('%02d:00', $hour)); ?></td>
                        <?php $__currentLoopData = $courts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $court): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php $booking = $slotMap[$court->id][$hour] ?? null; ?>
                            <td>
                                <?php if($booking): ?>
                                    <?php if($booking->is_open_match): ?>
                                        <a href="<?php echo e(route('matches.index')); ?>" class="vp-cell-booked vp-cell-open">
                                            Open <?php echo e($booking->matchPlayers->count()); ?>/<?php echo e($booking->max_players); ?>

                                        </a>
                                    <?php else: ?>
                                        <span class="vp-cell-booked">
                                            <?php echo e(Auth::check() && Auth::user()->isAdmin() ? Str::before($booking->player_name, ' ') : 'Terisi'); ?>

                                        </span>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <?php $rate = $isPeak ? $court->base_price + $court->peak_surcharge : $court->base_price; ?>
                                    <a href="<?php echo e(route('bookings.create', ['court_id' => $court->id, 'date' => $selectedDate, 'start_hour' => $hour])); ?>"
                                       class="vp-cell-free <?php echo e($isPeak ? 'vp-cell-peak' : ''); ?>">
                                        Rp <?php echo e(number_format($rate / 1000, 0)); ?>k
                                    </a>
                                <?php endif; ?>
                            </td>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>
</main>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\volapadel-laravel\resources\views/schedule/index.blade.php ENDPATH**/ ?>