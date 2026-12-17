

<?php $__env->startSection('title', 'Kayıt Ol'); ?>

<?php $__env->startSection('content'); ?>
    <div class="container" style="padding-top: 24px; font-family: system-ui, -apple-system, sans-serif;">
        <?php if($errors->any()): ?>
            <div style="background: #fef2f2; border: 1px solid #fee2e2; color: #991b1b; padding: 16px 20px; border-radius: 12px; margin-bottom: 24px; box-shadow: 0 2px 4px rgba(0,0,0,0.02);">
                <ul style="margin: 0; padding-left: 20px;">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>

        <?php if(session('success')): ?>
            <div style="background: #18181b; border: 1px solid #27272a; color: #ffffff; padding: 16px 20px; border-radius: 12px; margin-bottom: 24px; font-weight: 500; display: flex; align-items: center; box-shadow: 0 4px 12px rgba(0,0,0,0.05);">
                <i class="fa fa-check-circle" style="margin-right: 10px; font-size: 18px; color: #ef4444;"></i> <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>

        <?php if(session('error')): ?>
            <div style="background: #fef2f2; border: 1px solid #fecaca; color: #dc2626; padding: 16px 20px; border-radius: 12px; margin-bottom: 24px; font-weight: 500; display: flex; align-items: center; box-shadow: 0 2px 4px rgba(0,0,0,0.02);">
                <i class="fa fa-exclamation-triangle" style="margin-right: 10px; font-size: 18px;"></i> <?php echo e(session('error')); ?>

            </div>
        <?php endif; ?>
    </div>

    <div class="container" style="padding: 20px 0 80px 0; min-height: 80vh; display: flex; align-items: center; justify-content: center; font-family: system-ui, -apple-system, sans-serif;">
        <div style="width: 100%; max-width: 460px; margin: 0 auto; background: #ffffff; border-radius: 16px; border: 1px solid #e4e4e7; box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.04), 0 8px 10px -6px rgba(0, 0, 0, 0.04); padding: 40px;">

            <div style="text-align: center; margin-bottom: 32px;">
                <div style="width: 52px; height: 52px; background: #fef2f2; border-radius: 12px; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px auto; border: 1px solid #fee2e2;">
                    <i class="fa fa-user-plus" style="color: #dc2626; font-size: 20px;"></i>
                </div>
                <h2 style="margin: 0; font-weight: 800; color: #09090b; font-size: 24px; letter-spacing: -0.02em;">Hesap Oluştur</h2>
                <p style="color: #71717a; font-size: 14px; margin-top: 6px;">Alışverişe başlamak için hemen kayıt olun.</p>
            </div>

            <form action="<?php echo e(route('registered')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <div class="form-group" style="margin-bottom: 20px;">
                    <label style="font-weight: 700; color: #27272a; font-size: 12px; margin-bottom: 6px; display: block; text-transform: uppercase; letter-spacing: 0.03em;">Ad Soyad</label>
                    <input class="form-control" maxlength="70" name="site_user_name" value="<?php echo e(old('site_user_name')); ?>" type="text" placeholder="Örn: Murat Öztürk" style="border-radius: 10px; padding: 12px 16px; height: 46px; border: 1px solid #d4d4d8; font-size: 14px; color: #09090b; background-color: #fafafa; box-shadow: none;">
                </div>

                <div class="form-group" style="margin-bottom: 20px;">
                    <label style="font-weight: 700; color: #27272a; font-size: 12px; margin-bottom: 6px; display: block; text-transform: uppercase; letter-spacing: 0.03em;">E-posta</label>
                    <input class="form-control" maxlength="100" name="site_user_mail" value="<?php echo e(old('site_user_mail')); ?>" type="email" placeholder="ornek@mail.com" style="border-radius: 10px; padding: 12px 16px; height: 46px; border: 1px solid #d4d4d8; font-size: 14px; color: #09090b; background-color: #fafafa; box-shadow: none;">
                </div>

                <div class="form-group" style="margin-bottom: 20px;">
                    <label style="font-weight: 700; color: #27272a; font-size: 12px; margin-bottom: 6px; display: block; text-transform: uppercase; letter-spacing: 0.03em;">Şifre</label>
                    <input class="form-control" maxlength="24" name="site_user_pass" type="password" placeholder="********" style="border-radius: 10px; padding: 12px 16px; height: 46px; border: 1px solid #d4d4d8; font-size: 14px; color: #09090b; background-color: #fafafa; box-shadow: none;">
                </div>

                <div class="form-group" style="margin-bottom: 28px;">
                    <label style="font-weight: 700; color: #27272a; font-size: 12px; margin-bottom: 6px; display: block; text-transform: uppercase; letter-spacing: 0.03em;">Şifre Tekrar</label>
                    <input class="form-control" maxlength="24" name="pass_confirm" type="password" placeholder="********" style="border-radius: 10px; padding: 12px 16px; height: 46px; border: 1px solid #d4d4d8; font-size: 14px; color: #09090b; background-color: #fafafa; box-shadow: none;">
                </div>

                <button class="btn btn-block" type="submit" style="width: 100%; padding: 14px; font-weight: 700; border-radius: 10px; border: none; background: #dc2626; color: #ffffff; font-size: 15px; box-shadow: 0 4px 14px rgba(220, 38, 38, 0.3); transition: all 0.2s ease;">
                    Kayıt Ol <i class="fa fa-arrow-right" style="margin-left: 6px; font-size: 13px;"></i>
                </button>
            </form>

            <div style="text-align: center; margin-top: 24px; border-top: 1px solid #f4f4f5; padding-top: 20px;">
                <span style="color: #71717a; font-size: 14px;">Zaten hesabın var mı?</span>
                <a href="<?php echo e(route('login.user')); ?>" style="color: #dc2626; font-size: 14px; font-weight: 700; text-decoration: none; margin-left: 4px;">
                    Giriş Yap
                </a>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('marketshop.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/romateknoloji/Herd/e-commerce/resources/views/marketshop/pages/register.blade.php ENDPATH**/ ?>