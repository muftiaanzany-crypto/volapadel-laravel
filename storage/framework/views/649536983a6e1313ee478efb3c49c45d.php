<?php $__env->startSection('title', 'Court Pass ' . $booking->booking_code); ?>

<?php $__env->startSection('content'); ?>
<main class="vp-container vp-main">
    <div class="vp-no-print" style="max-width:780px; margin:0 auto 18px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px;">
        <a href="<?php echo e(route('bookings.index')); ?>" class="vp-btn vp-btn-outline vp-btn-sm">&larr; Kembali ke Reservasi</a>
        <div style="display:flex; gap:8px; flex-wrap:wrap;">
            <?php if((Auth::user()->isAdmin() || $booking->user_id === Auth::id()) && in_array($booking->status, ['pending', 'confirmed'], true)): ?>
                <form method="POST" action="<?php echo e(route('bookings.checkin', $booking->id)); ?>" style="margin:0;">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="vp-btn vp-btn-navy vp-btn-sm">Check-in Sekarang</button>
                </form>
            <?php endif; ?>
            <button type="button" onclick="window.print()" class="vp-btn vp-btn-orange vp-btn-sm">Cetak Court Pass</button>
        </div>
    </div>

    <div class="vp-pass">
        <div class="vp-pass-head">
            <div style="display:flex; align-items:center; gap:14px;">
                <img src="<?php echo e(asset('images/padel-logo.svg')); ?>" alt="VolaPadel" style="width:48px; height:48px;">
                <div>
                    <div style="font-size:0.72rem; letter-spacing:0.1em; text-transform:uppercase; color:#FFAD87; font-weight:700;">VolaPadel Court Pass</div>
                    <h1 style="margin:2px 0 0; font-size:1.35rem; font-weight:800;"><?php echo e($booking->court->name); ?></h1>
                </div>
            </div>
            <div style="text-align:right;">
                <span class="vp-badge vp-badge-<?php echo e($booking->status_tone); ?>"><?php echo e($booking->status_label); ?></span>
                <div class="vp-mono" style="margin-top:6px; font-weight:700; font-size:0.95rem;"><?php echo e($booking->booking_code); ?></div>
            </div>
        </div>

        <div class="vp-pass-body">
            <div class="vp-pass-grid">
                <div>
                    <div style="font-size:0.72rem; text-transform:uppercase; color:var(--vp-text-light); font-weight:700;">Nama Pemesan</div>
                    <div style="font-weight:800; color:var(--vp-navy); margin-top:2px;"><?php echo e($booking->player_name); ?></div>
                    <div style="font-size:0.8rem; color:var(--vp-text-muted);"><?php echo e($booking->player_phone); ?></div>
                </div>
                <div>
                    <div style="font-size:0.72rem; text-transform:uppercase; color:var(--vp-text-light); font-weight:700;">Tanggal &amp; Jam</div>
                    <div style="font-weight:800; color:var(--vp-navy); margin-top:2px;"><?php echo e($booking->booking_date->translatedFormat('d F Y')); ?></div>
                    <div style="font-size:0.82rem; color:var(--vp-orange); font-weight:700;"><?php echo e($booking->time_range); ?> WIB (<?php echo e($booking->duration_hours); ?> Jam)</div>
                </div>
                <div>
                    <div style="font-size:0.72rem; text-transform:uppercase; color:var(--vp-text-light); font-weight:700;">Pembayaran</div>
                    <div style="font-weight:800; color:var(--vp-navy); margin-top:2px;"><?php echo e($booking->payment_method); ?></div>
                    <div style="font-size:0.8rem; color:var(--vp-text-muted);"><?php echo e($booking->is_peak_rate ? 'Termasuk Tarif Peak' : 'Tarif Off-Peak'); ?></div>
                </div>
            </div>

            <div style="margin-bottom:20px;">
                <h2 style="margin:0 0 10px; font-size:0.95rem; color:var(--vp-navy);">Rincian Biaya</h2>
                <div style="display:flex; justify-content:space-between; padding:6px 0; font-size:0.88rem;">
                    <span>Sewa Lapangan (<?php echo e($booking->court->code); ?> · <?php echo e($booking->duration_hours); ?> jam)</span>
                    <strong>Rp <?php echo e(number_format($booking->court_subtotal, 0, ',', '.')); ?></strong>
                </div>
                <?php if($booking->coach): ?>
                    <div style="display:flex; justify-content:space-between; padding:6px 0; font-size:0.88rem;">
                        <span>Pelatih: <?php echo e($booking->coach->name); ?></span>
                        <strong>Rp <?php echo e(number_format($booking->coach_subtotal, 0, ',', '.')); ?></strong>
                    </div>
                <?php endif; ?>
                <?php $__currentLoopData = $booking->equipments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div style="display:flex; justify-content:space-between; padding:6px 0; font-size:0.88rem;">
                        <span><?php echo e($item->equipment->name); ?> &times; <?php echo e($item->quantity); ?></span>
                        <strong>Rp <?php echo e(number_format($item->subtotal, 0, ',', '.')); ?></strong>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php if($booking->discount_amount > 0): ?>
                    <div style="display:flex; justify-content:space-between; padding:6px 0; font-size:0.88rem; color:var(--vp-emerald);">
                        <span>Diskon Promo (<?php echo e($booking->promo_code); ?>)</span>
                        <strong>-Rp <?php echo e(number_format($booking->discount_amount, 0, ',', '.')); ?></strong>
                    </div>
                <?php endif; ?>
                <div style="display:flex; justify-content:space-between; padding-top:12px; margin-top:8px; border-top:1px solid var(--vp-border); font-size:1.08rem;">
                    <strong style="color:var(--vp-navy);">Total Pembayaran</strong>
                    <strong style="color:var(--vp-orange);">Rp <?php echo e(number_format($booking->total_price, 0, ',', '.')); ?></strong>
                </div>
                <div style="text-align:right; font-size:0.8rem; color:var(--vp-text-muted); margin-top:4px;">
                    Estimasi Split Bill (4 pemain): <strong>Rp <?php echo e(number_format($booking->split_price, 0, ',', '.')); ?> / orang</strong>
                </div>
            </div>

            <?php if($booking->is_open_match): ?>
                <div style="background:var(--vp-navy-soft); border-radius:12px; padding:14px 16px; margin-bottom:20px;">
                    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:8px;">
                        <strong style="color:var(--vp-navy); font-size:0.9rem;">Roster Open Match (<?php echo e($booking->match_level); ?>)</strong>
                        <span class="vp-badge vp-badge-orange"><?php echo e($booking->matchPlayers->count()); ?>/<?php echo e($booking->max_players); ?> Pemain</span>
                    </div>
                    <div style="display:flex; flex-wrap:wrap; gap:8px;">
                        <?php $__currentLoopData = $booking->matchPlayers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <span class="vp-chip" style="background:#fff;">
                                <?php echo e($mp->player_name); ?> (<?php echo e($mp->skill_level); ?>) <?php if($mp->is_host): ?> · Host <?php endif; ?>
                            </span>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            <?php endif; ?>

            <?php if($booking->checked_in_at): ?>
                <div style="font-size:0.82rem; color:var(--vp-emerald); font-weight:700; margin-bottom:16px;">
                    &#10003; Check-in terverifikasi pada <?php echo e($booking->checked_in_at->translatedFormat('d M Y, H:i')); ?> WIB
                </div>
            <?php endif; ?>

            <div class="vp-barcode" aria-hidden="true"></div>
            <div style="display:flex; justify-content:space-between; margin-top:8px; font-size:0.75rem; color:var(--vp-text-light);" class="vp-mono">
                <span>Tunjukkan Court Pass ini di meja resepsionis</span>
                <span><?php echo e($booking->booking_code); ?></span>
            </div>
        </div>
    </div>

    <?php if(Auth::user()->isAdmin() || $booking->user_id === Auth::id()): ?>
        <div class="vp-card vp-no-print" style="max-width:780px; margin:20px auto 0; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;">
            <form method="POST" action="<?php echo e(route('bookings.status', $booking->id)); ?>" style="display:flex; gap:8px; align-items:center; margin:0;">
                <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                <select name="status" class="vp-select" style="width:auto;">
                    <?php $__currentLoopData = \App\Models\Booking::STATUS_META; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($k); ?>" <?php echo e($booking->status === $k ? 'selected' : ''); ?>><?php echo e($m['label']); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <button type="submit" class="vp-btn vp-btn-navy vp-btn-sm">Update Status</button>
            </form>
            <div style="display:flex; gap:8px;">
                <a href="<?php echo e(route('bookings.edit', $booking->id)); ?>" class="vp-btn vp-btn-outline vp-btn-sm">Edit Jadwal</a>
                <form method="POST" action="<?php echo e(route('bookings.destroy', $booking->id)); ?>" onsubmit="return confirm('Hapus reservasi ini?');" style="margin:0;">
                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                    <button type="submit" class="vp-btn vp-btn-danger vp-btn-sm">Hapus</button>
                </form>
            </div>
        </div>
    <?php endif; ?>
</main>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\volapadel-laravel\resources\views/bookings/show.blade.php ENDPATH**/ ?>