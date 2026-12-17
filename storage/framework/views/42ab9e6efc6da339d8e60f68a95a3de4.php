

<?php $__env->startSection('title', 'Sayfa Bulunamadı'); ?>

<?php $__env->startSection('content'); ?>
    <div class="container" style="padding: 100px 0; text-align: center; min-height: 70vh; display: flex; flex-direction: column; justify-content: center; align-items: center;">

        <div style="font-size: 80px; color: #e5e7eb; margin-bottom: 20px;">
            <i class="fa fa-shopping-basket"></i>
        </div>

        <h1 style="font-weight: 800; color: #1a1a1a; margin-bottom: 15px; font-size: 32px;">Aradığınız sayfa bulunamadı</h1>
        <p style="color: #666; font-size: 18px; margin-bottom: 30px; max-width: 500px;">
            Üzgünüz, ulaşmaya çalıştığınız sayfa taşınmış, silinmiş veya geçici olarak erişilemez durumda olabilir.
        </p>

        <div style="display: flex; gap: 15px;">
            <a href="<?php echo e(route('home')); ?>"
               style="background: #007bff; color: #fff; padding: 12px 30px; border-radius: 8px; text-decoration: none; font-weight: 600; transition: background 0.3s;">
                Ana Sayfaya Dön
            </a>
            <a href="<?php echo e(url()->previous()); ?>"
               style="background: #f8f9fa; color: #333; padding: 12px 30px; border-radius: 8px; text-decoration: none; font-weight: 600; border: 1px solid #eee;">
                Geri Git
            </a>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('marketshop.layouts.blank', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\e-commerce\resources\views/marketshop/pages/error.blade.php ENDPATH**/ ?>