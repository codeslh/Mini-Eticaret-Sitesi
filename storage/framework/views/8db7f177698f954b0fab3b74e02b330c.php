<?php $__env->startSection('title', 'Siparişlerim'); ?>

<?php $__env->startSection('content'); ?>

    <div class="container" style="padding: 30px 0 60px 0; min-height: 80vh; font-family: system-ui, -apple-system, sans-serif;">
        <div style="margin-bottom: 25px;">
            <h3 style="font-weight: 800; margin: 0; color: #111827;">Siparişlerim</h3>
            <p style="color: #6b7280; margin-top: 5px; font-size: 14px;">Geçmiş ve aktif siparişlerinizi buradan takip edebilirsiniz.</p>
        </div>

        <div class="row">
            <div class="col-md-12">
                <?php $__empty_1 = true; $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div style="border: 1px solid #f1f5f9; border-radius: 14px; background: #fff; margin-bottom: 25px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.03);">
                        <div style="background: #fafafa; padding: 18px 24px; border-bottom: 1px solid #f1f5f9; display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 15px;">
                            <div>
                                <span style="font-size: 11px; font-weight: 600; color: #6b7280; text-transform: uppercase; display: block;">SİPARİŞ TARİHİ</span>
                                <strong style="color: #111827;"><?php echo e($order->created_at); ?></strong>
                            </div>
                            <div>
                                <span style="font-size: 11px; font-weight: 600; color: #6b7280; text-transform: uppercase; display: block;">SİPARİŞ NUMARASI</span>
                                <strong style="color: #dc2626;"><?php echo e($order->order_number); ?></strong>
                            </div>
                            <div>
                                <span style="font-size: 11px; font-weight: 600; color: #6b7280; text-transform: uppercase; display: block;">TOPLAM TUTAR</span>
                                <strong style="color: #111827; font-size: 16px; font-weight: 800;">₺<?php echo e($order->order_total_price); ?></strong>
                            </div>
                            <div>
                                <span style="background: #111827; color: #fff; padding: 6px 16px; border-radius: 30px; font-size: 12px; font-weight: 700; display: inline-flex; align-items: center;">
                                    <?php echo e($order->stateToOrder->state_name); ?>

                                </span>
                            </div>
                        </div>

                        <div style="padding: 22px;">
                            <?php $__empty_2 = true; $__currentLoopData = $order->baskets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $basket): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_2 = false; ?>
                                <div style="display: flex; align-items: center; justify-content: space-between; padding: 12px 0; border-bottom: 1px solid #f8fafc;">
                                    <div style="display: flex; align-items: center; gap: 16px;">
                                        <div>
                                            <a href="<?php echo e(route('product', ['slug' => Str::slug($basket->product_name), 'product_secret_id' => $basket->product_secret_id])); ?>">
                                                <img src="<?php echo e("uploads/order-photos/".$basket->product_photo); ?>" alt="<?php echo e($basket->product_name); ?>" style="width: 65px; height: 65px; object-fit: cover; border-radius: 8px; border: 1px solid #f1f5f9;">
                                            </a>
                                        </div>
                                        <div>
                                            <h5 style="margin: 0 0 4px 0; font-weight: 700; font-size: 15px; color: #111827;">
                                                <?php echo e($basket->product_name ?? 'Ürün'); ?></h5>

                                            <?php if($basket): ?>
                                                <p style="margin: 0 0 4px 0; font-size: 13px; color: #6b7280;">Beden: <strong><?php echo e($basket->product_variation); ?></strong></p>
                                            <?php endif; ?>

                                            <span style="color: #9ca3af; font-size: 13px;"><?php echo e($basket->prod_piece); ?> x ₺<?php echo e($basket->product_price ?? 0); ?></span>
                                        </div>
                                    </div>
                                    <div style="text-align: right;">
                                        <strong style="color: #111827; font-size: 15px; font-weight: 700;">₺<?php echo e($basket->product_total_price); ?></strong>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_2): ?>
                                <div style="text-align: center; padding: 18px; color: #6b7280; background: #fafafa; border-radius: 8px; font-size: 14px;">
                                    <i class="fa fa-info-circle" style="margin-right: 6px;"></i> Bu siparişe ait ürün bilgisi bulunamadı.
                                </div>
                            <?php endif; ?>
                        </div>

                        <div style="padding: 14px 24px; background: #fff; border-top: 1px solid #f8fafc; text-align: right;">
                            <a href="<?php echo e(route('returns',$order->order_secret_id)); ?>" class="btn" style="border-radius: 8px; font-size: 13px; font-weight: 700; background-color: #fafafa; color: #111827; border: 1px solid #e5e7eb; padding: 8px 16px;">
                                <i class="fa fa-undo" style="margin-right: 6px; color: #dc2626;"></i> Talep Oluştur
                            </a>
                            <a href="<?php echo e(route('order-detail', $order->order_secret_id)); ?>" class="btn" style="border-radius: 8px; font-size: 13px; font-weight: 700; background-color: #111827; color: #fff; border: none; margin-left: 6px; padding: 8px 16px;">
                                Sipariş Detayı <i class="fa fa-chevron-right" style="margin-left: 6px; font-size: 10px;"></i>
                            </a>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div style="text-align: center; padding: 70px 20px; background: #fff; border: 1px solid #f1f5f9; border-radius: 14px; box-shadow: 0 4px 15px rgba(0,0,0,0.02);">
                        <div style="width: 76px; height: 76px; background: #fef2f2; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 18px auto;">
                            <i class="fa fa-shopping-bag" style="font-size: 30px; color: #dc2626;"></i>
                        </div>
                        <h4 style="font-weight: 800; color: #111827; margin: 0 0 8px 0; font-size: 18px;">Henüz Hiç Siparişiniz Yok</h4>
                        <p style="color: #6b7280; font-size: 14px; margin-bottom: 22px;">Verdiğiniz siparişler burada listelenecektir.</p>
                        <a href="<?php echo e(url('/')); ?>" class="btn" style="border-radius: 8px; font-size: 14px; font-weight: 700; padding: 12px 24px; background-color: #dc2626; color: #fff; border: none;">
                            Alışverişe Başla
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('marketshop.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/romateknoloji/Herd/e-commerce/resources/views/marketshop/pages/orders.blade.php ENDPATH**/ ?>