<?php $__env->startSection('title', 'Sayfa Bulunamadı'); ?>

<?php $__env->startSection('content'); ?>
    <div class="container" style="padding: 100px 0; text-align: center; min-height: 75vh; display: flex; flex-direction: column; justify-content: center; align-items: center; font-family: system-ui, -apple-system, sans-serif;">

        <div style="width: 100px; height: 100px; background: #fef2f2; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-bottom: 25px;">
            <i class="fa fa-shopping-basket" style="font-size: 42px; color: #dc2626;"></i>
        </div>

        <h1 style="font-weight: 800; color: #111827; margin-bottom: 12px; font-size: 30px;">Aradığınız sayfa bulunamadı</h1>
        <p style="color: #6b7280; font-size: 16px; margin-bottom: 30px; max-width: 480px; line-height: 1.6;">
            Üzgünüz, ulaşmaya çalıştığınız sayfa taşınmış, silinmiş veya geçici olarak erişilemez durumda olabilir.
        </p>

        <div style="display: flex; gap: 12px;">
            <a href="<?php echo e(route('home')); ?>" style="background: #dc2626; color: #fff; padding: 12px 28px; border-radius: 8px; text-decoration: none; font-weight: 700; transition: background 0.2s;">
                Ana Sayfaya Dön
            </a>
            <a href="<?php echo e(url()->previous()); ?>" style="background: #fafafa; color: #111827; padding: 12px 28px; border-radius: 8px; text-decoration: none; font-weight: 700; border: 1px solid #e5e7eb;">
                Geri Git
            </a>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('marketshop.layouts.blank', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/romateknoloji/Herd/e-commerce/resources/views/marketshop/pages/error.blade.php ENDPATH**/ ?>