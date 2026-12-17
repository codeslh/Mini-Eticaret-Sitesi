<?php $__env->startSection('title', 'Sepetim'); ?>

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
    <div class="container" style="padding: 20px 0 60px 0; min-height: 100vh; font-family: system-ui, -apple-system, sans-serif;">
        <h2 style="font-weight: 800; color: #111827; margin-bottom: 30px; font-size: 24px;">Sepetim</h2>

        <div class="row">
            <div class="col-md-8">
                <div style="background: #fff; border: 1px solid #f1f5f9; border-radius: 14px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.02);">
                    <table class="table" style="margin: 0;">
                        <thead>
                        <tr style="background: #fafafa; border-bottom: 1px solid #f1f5f9;">
                            <th style="padding: 18px 20px; color: #374151; font-weight: 700; font-size: 13px; text-transform: uppercase;">Ürün</th>
                            <th style="padding: 18px 20px; color: #374151; font-weight: 700; font-size: 13px; text-transform: uppercase;">Beden</th>
                            <th style="padding: 18px 20px; color: #374151; font-weight: 700; font-size: 13px; text-transform: uppercase; text-align: center;">Adet</th>
                            <th style="padding: 18px 20px; color: #374151; font-weight: 700; font-size: 13px; text-transform: uppercase; text-align: right;">Adet Fiyat</th>
                            <th style="padding: 18px 20px; color: #374151; font-weight: 700; font-size: 13px; text-transform: uppercase; text-align: right;">Toplam Fiyat</th>
                            <th style="padding: 18px 20px; color: #374151; font-weight: 700; font-size: 13px; text-transform: uppercase; text-align: center;">İşlemler</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $sepet; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr style="border-bottom: 1px solid #f8fafc;">
                                <td style="padding: 20px; vertical-align: middle;">
                                    <a href="<?php echo e(route('product', ['slug' => Str::slug($item->product->product_name), 'product_secret_id' => $item->product->product_secret_id])); ?>" style="text-decoration: none;">
                                        <div style="display: flex; align-items: center;">
                                            <img src="<?php echo e($item->product->product_image); ?>" width="60" height="60" style="border-radius: 8px; margin-right: 15px; border: 1px solid #f1f5f9; object-fit: cover;">
                                            <strong style="color: #111827; font-size: 14px;"><?php echo e($item->product->product_name); ?></strong>
                                        </div>
                                    </a>
                                </td>
                                <td style="padding: 20px; vertical-align: middle; font-weight: 600; color: #4b5563; font-size: 14px;">
                                    <?php echo e($item->variation->variation_value); ?>

                                </td>
                                <td style="padding: 20px; vertical-align: middle; text-align: center; font-weight: 600; color: #4b5563; font-size: 14px;">
                                    <?php echo e($item->sepet_sum); ?>

                                </td>
                                <td style="padding: 20px; vertical-align: middle; text-align: right; font-weight: 700; color: #111827; font-size: 14px;">
                                    ₺<?php echo e($item->product->product_price); ?>

                                </td>
                                <td style="padding: 20px; vertical-align: middle; text-align: right; font-weight: 800; color: #dc2626; font-size: 15px;">
                                    ₺<?php echo e($item->product_total_price); ?>

                                </td>
                                <td style="padding: 15px; vertical-align: middle; text-align: center;">
                                    <style>
                                        .qty-btn {
                                            width: 30px;
                                            height: 30px;
                                            border: none;
                                            background: #f3f4f6;
                                            color: #111827;
                                            font-weight: bold;
                                            font-size: 14px;
                                            cursor: pointer;
                                            display: flex;
                                            align-items: center;
                                            justify-content: center;
                                            transition: background 0.2s;
                                        }

                                        .qty-btn:hover {
                                            background-color: #e5e7eb;
                                        }

                                        .delete-btn {
                                            width: 34px;
                                            height: 34px;
                                            border: 1px solid #fee2e2;
                                            background: #fef2f2;
                                            border-radius: 8px;
                                            color: #dc2626;
                                            cursor: pointer;
                                            display: flex;
                                            align-items: center;
                                            justify-content: center;
                                            transition: all 0.2s;
                                        }

                                        .delete-btn:hover {
                                            background-color: #dc2626;
                                            color: #fff;
                                            border-color: #dc2626;
                                        }
                                    </style>
                                    <div style="display: inline-flex; align-items: center; justify-content: center; gap: 10px;">
                                        <div style="display: inline-flex; align-items: center; border: 1px solid #e5e7eb; border-radius: 8px; overflow: hidden; background: #fff;">
                                            <form action="<?php echo e(route('cart.remove')); ?>" method="POST" style="margin: 0;">
                                                <?php echo csrf_field(); ?>
                                                <input type="hidden" name="sepet_secret_id" value="<?php echo e($item->sepet_secret_id); ?>">
                                                <input type="hidden" name="action" value="decrease">
                                                <button type="submit" class="qty-btn">−</button>
                                            </form>
                                            <span style="min-width: 32px; text-align: center; font-weight: 700; font-size: 13px; color: #111827; user-select: none;">
                                                    <?php echo e($item->sepet_sum); ?>

                                                </span>
                                            <form action="<?php echo e(route('cart.raise')); ?>" method="POST" style="margin: 0;">
                                                <?php echo csrf_field(); ?>
                                                <input type="hidden" name="sepet_secret_id" value="<?php echo e($item->sepet_secret_id); ?>">
                                                <input type="hidden" name="action" value="increase">
                                                <button type="submit" class="qty-btn">+</button>
                                            </form>
                                        </div>
                                        <form action="<?php echo e(route('cart.remove.all')); ?>" method="POST" style="margin: 0;">
                                            <?php echo csrf_field(); ?>
                                            <input type="hidden" name="sepet_secret_id" value="<?php echo e($item->sepet_secret_id); ?>">
                                            <button type="submit" class="delete-btn" title="Ürünü Sepetten Kaldır">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <polyline points="3 6 5 6 21 6"></polyline>
                                                    <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="6" style="padding: 50px; text-align: center; color: #9ca3af; font-size: 15px;">
                                    <i class="fa fa-shopping-cart" style="font-size: 36px; color: #e5e7eb; display: block; margin-bottom: 10px;"></i>
                                    Sepetiniz şu an boş.
                                </td>
                            </tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="col-md-4">
                <div style="border: 1px solid #f1f5f9; padding: 25px; background: #fff; border-radius: 14px; box-shadow: 0 4px 15px rgba(0,0,0,0.03);">
                    <h4 style="margin-top: 0; margin-bottom: 20px; font-weight: 800; color: #111827; font-size: 18px;">Sipariş Özeti</h4>
                    <?php if(count($sepet) > 0): ?>
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; font-size: 16px;">
                            <span style="color: #6b7280;">Toplam Tutar</span>
                            <strong style="color: #dc2626; font-size: 24px; font-weight: 800;">₺<?php echo e($genelToplam); ?></strong>
                        </div>

                        <a href="<?php echo e(route('checkout')); ?>" class="btn btn-block" style="padding: 14px; font-weight: 700; font-size: 15px; border-radius: 8px; border: none; background: #dc2626; color: #fff; transition: background 0.2s;">
                            Devam Et <i class="fa fa-arrow-right" style="margin-left: 6px;"></i>
                        </a>
                    <?php else: ?>
                    <?php endif; ?>
                    <a href="<?php echo e(route('home')); ?>" class="btn btn-block" style="margin-top: 12px; padding: 12px; border: 1px solid #e5e7eb; border-radius: 8px; font-weight: 700; background: #fafafa; color: #111827;">
                        Alışverişe Devam Et
                    </a>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('marketshop.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/romateknoloji/Herd/e-commerce/resources/views/marketshop/pages/cart.blade.php ENDPATH**/ ?>