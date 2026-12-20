<?php $__env->startSection('title', 'Daftar Reservasi'); ?>

<?php $__env->startSection('content'); ?>
<main class="vp-container vp-main">
    <div class="vp-page-head">
        <div>
            <h1 class="vp-page-title"><?php echo e(Auth::user()->isAdmin() ? 'Semua Reservasi Klub' : 'Reservasi Saya'); ?></h1>
            <p class="vp-page-sub">Kelola jadwal bermain, check-in, ubah status, dan cetak Court Pass.</p>
        </div>
        <a href="<?php echo e(route('bookings.create')); ?>" class="vp-btn vp-btn-orange">+ Booking Baru</a>
    </div>

    <form method="GET" action="<?php echo e(route('bookings.index')); ?>" class="vp-card" style="padding:16px; margin-bottom:20px;">
        <div style="display:grid; grid-template-columns: 1.5fr 1fr 1fr 1fr auto; gap:10px; align-items:end;">
            <div>
                <label class="vp-label" for="q">Cari Kode / Pemain</label>
                <input id="q" type="text" name="q" value="<?php echo e(request('q')); ?>" class="vp-input" placeholder="VP-2026... atau nama">
            </div>
            <div>
                <label class="vp-label" for="court_id">Lapangan</label>
                <select id="court_id" name="court_id" class="vp-select">
                    <option value="">Semua Lapangan</option>
                    <?php $__currentLoopData = $courts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($c->id); ?>" <?php echo e(request('court_id') == $c->id ? 'selected' : ''); ?>><?php echo e($c->code); ?> · <?php echo e($c->name); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div>
                <label class="vp-label" for="status">Status</label>
                <select id="status" name="status" class="vp-select">
                    <option value="">Semua Status</option>
                    <?php $__currentLoopData = \App\Models\Booking::STATUS_META; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $meta): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($key); ?>" <?php echo e(request('status') === $key ? 'selected' : ''); ?>><?php echo e($meta['label']); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div>
                <label class="vp-label" for="date">Tanggal</label>
                <input id="date" type="date" name="date" value="<?php echo e(request('date')); ?>" class="vp-input">
            </div>
            <div style="display:flex; gap:6px;">
                <button type="submit" class="vp-btn vp-btn-navy">Filter</button>
                <a href="<?php echo e(route('bookings.index')); ?>" class="vp-btn vp-btn-outline">Reset</a>
            </div>
        </div>
    </form>

    <div class="vp-table-wrap">
        <table class="vp-table">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Pemesan</th>
                    <th>Lapangan</th>
                    <th>Tanggal &amp; Jam</th>
                    <th>Tipe</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $bookings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td class="vp-mono" style="font-weight:700; color:var(--vp-navy);"><?php echo e($b->booking_code); ?></td>
                        <td>
                            <div style="font-weight:700;"><?php echo e($b->player_name); ?></div>
                            <div style="font-size:0.77rem; color:var(--vp-text-light);"><?php echo e($b->player_phone); ?></div>
                        </td>
                        <td><?php echo e($b->court->name); ?></td>
                        <td>
                            <div><?php echo e($b->booking_date->translatedFormat('d M Y')); ?></div>
                            <div style="font-size:0.78rem; color:var(--vp-text-muted);"><?php echo e($b->time_range); ?> (<?php echo e($b->duration_hours); ?>j)</div>
                        </td>
                        <td>
                            <?php if($b->is_open_match): ?>
                                <span class="vp-badge vp-badge-orange">Open Match</span>
                            <?php else: ?>
                                <span class="vp-badge vp-badge-navy">Private</span>
                            <?php endif; ?>
                        </td>
                        <td style="font-weight:800; color:var(--vp-navy);">Rp <?php echo e(number_format($b->total_price, 0, ',', '.')); ?></td>
                        <td><span class="vp-badge vp-badge-<?php echo e($b->status_tone); ?>"><?php echo e($b->status_label); ?></span></td>
                        <td>
                            <div style="display:flex; gap:6px; flex-wrap:wrap;">
                                <a href="<?php echo e(route('bookings.show', $b->id)); ?>" class="vp-btn vp-btn-outline vp-btn-sm">Pass</a>
                                <?php if(Auth::user()->isAdmin() || $b->user_id === Auth::id()): ?>
                                    <a href="<?php echo e(route('bookings.edit', $b->id)); ?>" class="vp-btn vp-btn-navy vp-btn-sm">Edit</a>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="8" style="text-align:center; padding:32px; color:var(--vp-text-muted);">
                            Belum ada data reservasi yang cocok.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div style="margin-top:18px;">
        <?php echo e($bookings->links()); ?>

    </div>
</main>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\volapadel-laravel\resources\views/bookings/index.blade.php ENDPATH**/ ?>