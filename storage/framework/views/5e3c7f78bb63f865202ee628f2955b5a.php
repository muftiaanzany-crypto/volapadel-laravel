<?php $__env->startSection('title', 'Daftar Member Baru'); ?>

<?php $__env->startSection('content'); ?>
<div class="vp-auth-wrap">
    <div class="vp-auth-card">
        <div class="vp-auth-side">
            <div>
                <div style="display:flex; align-items:center; gap:12px; margin-bottom:32px;">
                    <img src="<?php echo e(asset('images/padel-logo.svg')); ?>" alt="VolaPadel" style="width:46px; height:46px;">
                    <div>
                        <div style="font-weight:800; font-size:1.3rem;">Vola<span style="color:#FF6B2C;">Padel</span></div>
                        <div style="font-size:0.7rem; opacity:0.65; letter-spacing:0.08em; text-transform:uppercase;">Member Registration</div>
                    </div>
                </div>
                <h2 style="font-size:1.7rem; font-weight:800; line-height:1.2; margin:0 0 14px;">Bonus 100 Poin Loyalitas untuk Member Baru.</h2>
                <p style="opacity:0.76; font-size:0.9rem; margin:0;">
                    Pilih level permainan Anda agar mudah dicocokkan saat bergabung ke sesi Open Match di VolaPadel.
                </p>
            </div>
            <div style="position:relative; z-index:2; margin-top:28px; font-size:0.8rem; opacity:0.78;">
                Gunakan kode <strong style="color:#FFAD87;">PADELNEW</strong> untuk diskon 15% booking perdana.
            </div>
        </div>

        <div class="vp-auth-form">
            <h1 style="margin:0 0 6px; font-size:1.45rem; color:var(--vp-navy); font-weight:800;">Buat Akun Member</h1>
            <p style="margin:0 0 22px; color:var(--vp-text-muted); font-size:0.88rem;">Daftar dalam 30 detik dan langsung booking lapangan.</p>

            <form method="POST" action="<?php echo e(route('register.store')); ?>">
                <?php echo csrf_field(); ?>
                <div class="vp-field">
                    <label class="vp-label" for="name">Nama Lengkap</label>
                    <input id="name" type="text" name="name" value="<?php echo e(old('name')); ?>" class="vp-input" placeholder="Contoh: Dimas Aditya" required>
                    <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="vp-error"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div class="vp-form-row">
                    <div class="vp-field">
                        <label class="vp-label" for="email">Email</label>
                        <input id="email" type="email" name="email" value="<?php echo e(old('email')); ?>" class="vp-input" placeholder="dimas@email.com" required>
                        <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="vp-error"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div class="vp-field">
                        <label class="vp-label" for="phone">No. WhatsApp</label>
                        <input id="phone" type="text" name="phone" value="<?php echo e(old('phone')); ?>" class="vp-input" placeholder="0812-xxxx-xxxx" required>
                        <?php $__errorArgs = ['phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="vp-error"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                </div>

                <div class="vp-field">
                    <label class="vp-label" for="skill_level">Level Permainan</label>
                    <select id="skill_level" name="skill_level" class="vp-select" required>
                        <?php $__currentLoopData = ['Beginner', 'Intermediate', 'Advanced', 'Pro']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lvl): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($lvl); ?>" <?php echo e(old('skill_level', 'Intermediate') === $lvl ? 'selected' : ''); ?>><?php echo e($lvl); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>

                <div class="vp-form-row">
                    <div class="vp-field">
                        <label class="vp-label" for="password">Password</label>
                        <input id="password" type="password" name="password" class="vp-input" placeholder="Min. 6 karakter" required>
                        <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="vp-error"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div class="vp-field">
                        <label class="vp-label" for="password_confirmation">Konfirmasi Password</label>
                        <input id="password_confirmation" type="password" name="password_confirmation" class="vp-input" placeholder="Ulangi password" required>
                    </div>
                </div>

                <button type="submit" class="vp-btn vp-btn-orange vp-btn-block vp-btn-lg">Daftar &amp; Mulai Main</button>
            </form>

            <p style="margin:20px 0 0; text-align:center; font-size:0.86rem; color:var(--vp-text-muted);">
                Sudah punya akun? <a href="<?php echo e(route('login')); ?>" style="color:var(--vp-orange); font-weight:700;">Masuk di sini</a>
            </p>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\volapadel-laravel\resources\views/auth/register.blade.php ENDPATH**/ ?>