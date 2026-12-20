<?php $__env->startSection('title', 'Tambah Lapangan'); ?>

<?php $__env->startSection('content'); ?>
<main class="vp-container vp-main" style="max-width:720px;">
    <div class="vp-page-head">
        <div>
            <h1 class="vp-page-title">Tambah Lapangan Baru</h1>
            <p class="vp-page-sub">Tambahkan arena padel baru ke sistem reservasi VolaPadel.</p>
        </div>
        <a href="<?php echo e(route('courts.index')); ?>" class="vp-btn vp-btn-outline">&larr; Kembali</a>
    </div>

    <div class="vp-card">
        <form method="POST" action="<?php echo e(route('courts.store')); ?>">
            <?php echo csrf_field(); ?>
            <div class="vp-form-row">
                <div class="vp-field">
                    <label class="vp-label">Kode Lapangan</label>
                    <input type="text" name="code" value="<?php echo e(old('code')); ?>" class="vp-input vp-mono" placeholder="VP-06" required>
                    <?php $__errorArgs = ['code'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="vp-error"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <div class="vp-field">
                    <label class="vp-label">Nama Lapangan</label>
                    <input type="text" name="name" value="<?php echo e(old('name')); ?>" class="vp-input" placeholder="Court 6 · Sky Arena" required>
                </div>
            </div>
            <div class="vp-form-row">
                <div class="vp-field">
                    <label class="vp-label">Tipe Arena</label>
                    <select name="court_type" class="vp-select" required>
                        <?php $__currentLoopData = ['Indoor Panoramic', 'Indoor Classic', 'Outdoor Roofed', 'Championship']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($t); ?>" <?php echo e(old('court_type') === $t ? 'selected' : ''); ?>><?php echo e($t); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="vp-field">
                    <label class="vp-label">Jenis Permukaan</label>
                    <input type="text" name="surface" value="<?php echo e(old('surface', 'Mondo Supercourt WPT')); ?>" class="vp-input" required>
                </div>
            </div>
            <div class="vp-form-row">
                <div class="vp-field">
                    <label class="vp-label">Tarif Dasar / Jam (Rp)</label>
                    <input type="number" name="base_price" value="<?php echo e(old('base_price', 250000)); ?>" class="vp-input" required>
                </div>
                <div class="vp-field">
                    <label class="vp-label">Tambahan Jam Peak / Jam (Rp)</label>
                    <input type="number" name="peak_surcharge" value="<?php echo e(old('peak_surcharge', 50000)); ?>" class="vp-input" required>
                </div>
            </div>
            <div class="vp-field">
                <label class="vp-label">Status</label>
                <select name="status" class="vp-select" required>
                    <option value="active">Active (Siap Dibooking)</option>
                    <option value="maintenance">Maintenance</option>
                </select>
            </div>
            <div class="vp-field">
                <label class="vp-label">Fasilitas (pisahkan dengan koma)</label>
                <input type="text" name="facilities" value="<?php echo e(old('facilities')); ?>" class="vp-input" placeholder="Full AC, LED 800 Lux, Locker">
            </div>
            <div class="vp-field">
                <label class="vp-label">Deskripsi</label>
                <textarea name="description" rows="3" class="vp-textarea"><?php echo e(old('description')); ?></textarea>
            </div>
            <button type="submit" class="vp-btn vp-btn-orange vp-btn-lg">Simpan Lapangan</button>
        </form>
    </div>
</main>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\volapadel-laravel\resources\views/courts/create.blade.php ENDPATH**/ ?>