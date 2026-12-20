<?php $__env->startSection('title', 'Daftar Lapangan Padel'); ?>

<?php $__env->startSection('content'); ?>
<main class="vp-container vp-main">
    <div class="vp-page-head">
        <div>
            <h1 class="vp-page-title">Lapangan Padel VolaPadel</h1>
            <p class="vp-page-sub">5 pilihan arena berstandar internasional dengan tarif transparan Off-Peak &amp; Peak.</p>
        </div>
        <?php if(Auth::check() && Auth::user()->isAdmin()): ?>
            <a href="<?php echo e(route('courts.create')); ?>" class="vp-btn vp-btn-orange">+ Tambah Lapangan</a>
        <?php endif; ?>
    </div>

    <div class="vp-filter-bar">
        <a href="<?php echo e(route('courts.index')); ?>" class="vp-filter-pill <?php echo e($type === '' ? 'is-active' : ''); ?>">Semua Tipe</a>
        <?php $__currentLoopData = ['Indoor Panoramic', 'Indoor Classic', 'Outdoor Roofed', 'Championship']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a href="<?php echo e(route('courts.index', ['type' => $t])); ?>" class="vp-filter-pill <?php echo e($type === $t ? 'is-active' : ''); ?>"><?php echo e($t); ?></a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <div class="vp-grid-3">
        <?php $__currentLoopData = $courts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $court): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
                $av = $availability[$court->id] ?? ['free' => 0, 'total' => 16];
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
                    <div style="display:flex; justify-content:space-between; align-items:center;">
                        <span class="vp-badge vp-badge-orange vp-mono"><?php echo e($court->code); ?></span>
                        <span class="vp-badge <?php echo e($court->status === 'active' ? 'vp-badge-emerald' : 'vp-badge-rose'); ?>">
                            <?php echo e($court->status === 'active' ? $av['free'] . ' slot hari ini' : 'Maintenance'); ?>

                        </span>
                    </div>
                    <div>
                        <div style="font-size:0.74rem; opacity:0.88;"><?php echo e($court->court_type); ?></div>
                        <div style="font-weight:800; font-size:1.05rem;"><?php echo e($court->surface); ?></div>
                    </div>
                </div>

                <h2 style="margin:0 0 6px; font-size:1.08rem; color:var(--vp-navy);"><?php echo e($court->name); ?></h2>
                <p style="margin:0; font-size:0.84rem; color:var(--vp-text-muted);"><?php echo e($court->description); ?></p>

                <div class="vp-court-tags">
                    <?php $__currentLoopData = $court->facilities_list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $fac): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <span class="vp-chip"><?php echo e($fac); ?></span>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>

                <div style="display:flex; justify-content:space-between; align-items:center; padding-top:12px; border-top:1px solid var(--vp-border); gap:8px;">
                    <div>
                        <div style="font-weight:800; color:var(--vp-navy);">Rp <?php echo e(number_format($court->base_price, 0, ',', '.')); ?><small style="font-weight:500; color:var(--vp-text-light);">/jam</small></div>
                        <div style="font-size:0.72rem; color:var(--vp-orange); font-weight:700;">Peak +Rp <?php echo e(number_format($court->peak_surcharge, 0, ',', '.')); ?></div>
                    </div>
                    <div style="display:flex; gap:6px;">
                        <?php if(Auth::check() && Auth::user()->isAdmin()): ?>
                            <a href="<?php echo e(route('courts.edit', $court->id)); ?>" class="vp-btn vp-btn-outline vp-btn-sm">Edit</a>
                        <?php endif; ?>
                        <?php if($court->status === 'active'): ?>
                            <a href="<?php echo e(route('bookings.create', ['court_id' => $court->id, 'date' => $today])); ?>" class="vp-btn vp-btn-navy vp-btn-sm">Book</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</main>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\volapadel-laravel\resources\views/courts/index.blade.php ENDPATH**/ ?>