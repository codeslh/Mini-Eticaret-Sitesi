<?php $__env->startSection('title', 'Sipariş Detayı'); ?>

<?php $__env->startSection('content'); ?>
    <div class="container" style="padding-top: 25px; font-family: system-ui, -apple-system, sans-serif;">
        <div style="margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center;">
            <a href="<?php echo e(route('orders')); ?>" class="btn" style="border-radius: 8px; font-size: 13px; font-weight: 600; color: #111827; border: 1px solid #e5e7eb; background: #fff; padding: 8px 16px;">
                <i class="fa fa-arrow-left" style="margin-right: 6px;"></i> Siparişlerime Dön
            </a>
            <button onclick="window.print()" class="btn" style="border-radius: 8px; font-size: 13px; font-weight: 600; color: #111827; border: 1px solid #e5e7eb; background: #fff; padding: 8px 16px;">
                <i class="fa fa-print" style="margin-right: 6px;"></i> Yazdır / PDF
            </button>
        </div>
    </div>

    <div class="container" style="padding: 0 0 60px 0; min-height: 80vh; font-family: system-ui, -apple-system, sans-serif;">

        <div style="border: 1px solid #f1f5f9; border-radius: 14px; background: #fff; padding: 22px 28px; margin-bottom: 25px; box-shadow: 0 4px 15px rgba(0,0,0,0.02); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
            <div>
                <h4 style="font-weight: 800; margin: 0 0 4px 0; color: #111827; font-size: 18px;"><?php echo e($orderdetail->order_number); ?></h4>
                <span style="color: #6b7280; font-size: 13px;"><?php echo e($orderdetail->created_at); ?></span>
            </div>
            <div>
                <span style="background: #111827; color: #fff; padding: 6px 16px; border-radius: 30px; font-size: 12px; font-weight: 700; display: inline-flex; align-items: center;">
                    <?php echo e($orderdetail->stateToOrder->state_name); ?>

                </span>
            </div>
        </div>

        <div class="row">
            <div class="col-md-8">
                <div style="border: 1px solid #f1f5f9; border-radius: 14px; background: #fff; padding: 22px; margin-bottom: 25px; box-shadow: 0 4px 15px rgba(0,0,0,0.02);">
                    <h4 style="font-weight: 800; margin-top: 0; margin-bottom: 20px; color: #111827; font-size: 16px;">Sipariş Edilen Ürünler</h4>
                    <?php $__empty_1 = true; $__currentLoopData = $orderdetail->baskets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div style="display: flex; align-items: center; justify-content: space-between; padding: 16px 0; border-bottom: 1px solid #f8fafc;">
                            <div style="display: flex; align-items: center; gap: 16px;">
                                <a href="<?php echo e(route('product', ['slug' => Str::slug($item->product_name), 'product_secret_id' => $item->product_secret_id])); ?>">
                                    <img src="<?php echo e(asset("uploads/order-photos/".$item->product_photo)); ?>" style="width: 75px; height: 75px; object-fit: cover; border-radius: 8px; border: 1px solid #f1f5f9;">
                                </a>
                                <div>
                                    <h5 style="margin: 0 0 6px 0; font-weight: 700; font-size: 15px; color: #111827;">
                                        <?php echo e($item->product_name); ?></h5>
                                    <span style="color: #6b7280; font-size: 13px; display: block; margin-bottom: 4px;">Beden: <strong><?php echo e($item->product_variation); ?></strong></span>
                                    <span style="color: #111827; font-weight: 600; font-size: 13px;">₺<?php echo e($item->product_price); ?> x <?php echo e($item->prod_piece); ?></span>
                                </div>
                            </div>
                            <div style="text-align: right;">
                                <strong style="color: #dc2626; font-size: 16px; font-weight: 800;">₺<?php echo e($item->product_total_price); ?></strong>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <?php endif; ?>
                </div>

                <div style="border: 1px solid #f1f5f9; border-radius: 14px; background: #fff; padding: 22px; box-shadow: 0 4px 15px rgba(0,0,0,0.02); margin-bottom: 25px;">
                    <h5 style="font-weight: 800; margin-top: 0; margin-bottom: 15px; color: #111827; font-size: 15px;">
                        <i class="fa fa-map-marker" style="color: #dc2626; margin-right: 8px;"></i> Teslimat Adresi
                    </h5>
                    <p style="margin: 0; color: #4b5563; font-size: 14px; line-height: 1.6;">
                        <strong><?php echo e($orders->order_name); ?></strong>
                        <br><?php echo e($orders->order_address); ?><br>
                        <span style="color: #6b7280;">Tel: <?php echo e($orders->order_gsm); ?></span>
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div style="border: 1px solid #f1f5f9; border-radius: 14px; background: #fff; padding: 22px; margin-bottom: 25px; box-shadow: 0 4px 15px rgba(0,0,0,0.02);">
                    <h5 style="font-weight: 800; margin-top: 0; margin-bottom: 16px; color: #111827; font-size: 15px; border-bottom: 1px solid #f1f5f9; padding-bottom: 12px;">
                        Ödeme Özeti</h5>

                    <div style="display: flex; justify-content: space-between; margin-bottom: 10px; color: #4b5563; font-size: 14px;">
                        <span>Ara Toplam</span>
                        <span>₺<?php echo e($orderdetail->order_total_price); ?></span>
                    </div>
                    <div style="display: flex; justify-content: space-between; margin-bottom: 10px; color: #4b5563; font-size: 14px;">
                        <span>Kargo Ücreti</span>
                        <?php if($orderdetail->order_total_price >= 2000): ?>
                            <span style="color: #166534; font-weight: 600;">Ücretsiz Kargo</span>
                        <?php else: ?>
                            <strong>₺50</strong>
                        <?php endif; ?>
                    </div>
                    <div style="border-top: 1px dashed #e5e7eb; padding-top: 15px; margin-top: 10px; display: flex; justify-content: space-between; align-items: center;">
                        <strong style="font-size: 15px; color: #111827;">Toplam Tutar</strong>
                        <strong style="font-size: 20px; color: #dc2626; font-weight: 800;">₺<?php echo e($orderdetail->order_total_price); ?></strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('marketshop.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/romateknoloji/Herd/e-commerce/resources/views/marketshop/pages/order-detail.blade.php ENDPATH**/ ?>