

<?php $__env->startSection('title', 'Giriş Yap'); ?>

<?php $__env->startSection('content'); ?>
    <div class="container" style="padding-top: 20px; font-family: system-ui, -apple-system, sans-serif;">
        <?php if($errors->any()): ?>
            <div style="background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; padding: 16px 20px; border-radius: 12px; margin-bottom: 20px;">
                <ul style="margin: 0; padding-left: 20px; font-weight: 500;">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>

        <?php if(session('success')): ?>
            <div style="background: #f0fdf4; border: 1px solid #bbf7d0; color: #166534; padding: 16px 20px; border-radius: 12px; margin-bottom: 20px; font-weight: 500;">
                <i class="fa fa-check-circle" style="margin-right: 8px;"></i> <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>

        <?php if(session('error')): ?>
            <div style="background: #fff7ed; border: 1px solid #fed7aa; color: #c2410c; padding: 16px 20px; border-radius: 12px; margin-bottom: 20px; font-weight: 500;">
                <i class="fa fa-exclamation-triangle" style="margin-right: 8px;"></i> <?php echo e(session('error')); ?>

            </div>
        <?php endif; ?>
    </div>
    <div class="container" style="padding: 50px 0; min-height: 80vh; font-family: system-ui, -apple-system, sans-serif;">
        <div style="max-width: 440px; margin: 0 auto; background: #fff; border-radius: 14px; border: 1px solid #f1f5f9; box-shadow: 0 4px 20px rgba(0,0,0,0.03); padding: 35px;">

            <div style="text-align: center; margin-bottom: 28px;">
                <div style="width: 50px; height: 50px; background: #fef2f2; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; margin-bottom: 12px;">
                    <i class="fa fa-user" style="color: #dc2626; font-size: 20px;"></i>
                </div>
                <h2 style="margin: 0; font-weight: 800; color: #111827; font-size: 22px;">Giriş Yap</h2>
            </div>

            <form action="<?php echo e(route('logged.user')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <div class="form-group" style="margin-bottom: 20px;">
                    <label style="font-weight: 600; color: #374151; font-size: 13px; margin-bottom: 6px; display: block;">E-posta Adresi</label>
                    <input class="form-control" name="site_user_email" maxlength="100" value="<?php echo e(old('site_user_email')); ?>" type="email" placeholder="ornek@mail.com" style="border-radius: 8px; padding: 11px 14px; height: auto; border: 1px solid #e5e7eb; font-size: 14px;">
                </div>

                <div class="form-group" style="margin-bottom: 25px;">
                    <label style="font-weight: 600; color: #374151; font-size: 13px; margin-bottom: 6px; display: block;">Şifre</label>
                    <input class="form-control" name="site_user_pass" maxlength="24" type="password" placeholder="********" style="border-radius: 8px; padding: 11px 14px; height: auto; border: 1px solid #e5e7eb; font-size: 14px;">
                </div>

                <button class="btn btn-block" style="padding: 13px; font-weight: 700; border-radius: 8px; border: none; background: #dc2626; color: #fff; margin-bottom: 12px; font-size: 14px; transition: background 0.2s;">
                    Giriş Yap
                </button>

                <div style="text-align: center; margin-top: 18px;">
                    <a href="<?php echo e(route('register')); ?>" style="color: #111827; font-size: 13px; font-weight: 600; text-decoration: none;">
                        Hesabın yok mu? <span style="color: #dc2626;">Kayıt ol</span>
                    </a>
                </div>
            </form>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('marketshop.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/romateknoloji/Herd/e-commerce/resources/views/marketshop/pages/login.blade.php ENDPATH**/ ?>