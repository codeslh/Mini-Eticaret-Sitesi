<?php $__env->startSection('content'); ?>
    <div class="container" style="padding: 20px 0 60px 0; font-family: system-ui, -apple-system, sans-serif;">
        <div class="container" style="padding-top: 20px;">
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

        <div style="margin-bottom: 25px;">
            <span style="background: #111827; color: #fff; padding: 6px 14px; border-radius: 20px; font-size: 12px; font-weight: 700; display: inline-block; margin-bottom: 10px;">
                <i class="fa fa-lock" style="margin-right: 5px; color: #dc2626;"></i> Güvenli Ödeme
            </span>
            <h3 style="font-weight: 800; margin: 0; color: #111827; font-size: 22px;">Teslimat ve Fatura Bilgileri</h3>
            <p style="color: #6b7280; margin-top: 5px; font-size: 14px;">Siparişini tamamlamak için son adım.</p>
        </div>

        <form action="<?php echo e(route('checkouted')); ?>" method="POST">
            <?php echo csrf_field(); ?>

            <div class="row">
                <div class="col-md-8">

                    <div style="border: 1px solid #f1f5f9; border-radius: 14px; background: #fff; margin-bottom: 25px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.02);">

                        <div style="background: #fafafa; padding: 16px 22px; border-bottom: 1px solid #f1f5f9; display: flex; align-items: center; gap: 12px;">
                            <span style="background: #dc2626; color: #fff; width: 28px; height: 28px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 13px; font-weight: 800; flex-shrink: 0;">1</span>
                            <div>
                                <strong style="color: #111827; font-size: 15px;">Teslimat Bilgileri</strong>
                                <div style="color: #6b7280; font-size: 13px;">Siparişin gönderileceği adres ve teslim alacak kişi</div>
                            </div>
                        </div>

                        <div style="padding: 22px;">
                            <div class="row">
                                <div class="col-md-6" style="margin-bottom: 18px;">
                                    <label style="font-size: 12px; color: #374151; font-weight: 700; display: block; margin-bottom: 6px;">AD SOYAD</label>
                                    <input type="text" value="<?php echo e(old('shipping_name')); ?>" name="shipping_name" placeholder="Adınız ve soyadınız" maxlength="70" style="width: 100%; border: 1px solid #e5e7eb; border-radius: 8px; padding: 11px 14px; font-size: 14px; color: #111827;" required>
                                </div>
                                <div class="col-md-6" style="margin-bottom: 18px;">
                                    <label style="font-size: 12px; color: #374151; font-weight: 700; display: block; margin-bottom: 6px;">TELEFON</label>
                                    <input type="text" value="<?php echo e(old('shipping_phone')); ?>" name="shipping_phone" placeholder="05xx xxx xx xx" maxlength="20" style="width: 100%; border: 1px solid #e5e7eb; border-radius: 8px; padding: 11px 14px; font-size: 14px; color: #111827;" required>
                                </div>
                                <div class="col-md-12">
                                    <label style="font-size: 12px; color: #374151; font-weight: 700; display: block; margin-bottom: 6px;">ADRES</label>
                                    <textarea name="shipping_address" value="<?php echo e(old('shipping_address')); ?>" rows="4" placeholder="Sokak, bina no, daire no..." style="width: 100%; border: 1px solid #e5e7eb; border-radius: 8px; padding: 11px 14px; font-size: 14px; color: #111827; resize: vertical;" required></textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div style="border: 1px solid #f1f5f9; border-radius: 14px; background: #fff; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.02);">

                        <div style="background: #fafafa; padding: 16px 22px; border-bottom: 1px solid #f1f5f9; display: flex; align-items: center; gap: 12px;">
                            <span style="background: #111827; color: #fff; width: 28px; height: 28px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 13px; font-weight: 800; flex-shrink: 0;">2</span>
                            <div>
                                <strong style="color: #111827; font-size: 15px;">Fatura Bilgileri</strong>
                                <div style="color: #6b7280; font-size: 13px;">Faturanın kesileceği bilgiler</div>
                            </div>
                        </div>

                        <div style="padding: 22px;">
                            <div class="row">
                                <div class="col-md-12" style="margin-bottom: 18px;">
                                    <label style="font-size: 12px; color: #374151; font-weight: 700; display: block; margin-bottom: 6px;">FATURA ÜNVANI</label>
                                    <input type="text" value="<?php echo e(old('billing_title')); ?>" name="billing_title"  maxlength="100" placeholder="Ad Soyad veya Şirket Ünvanı" style="width: 100%; border: 1px solid #e5e7eb; border-radius: 8px; padding: 11px 14px; font-size: 14px; color: #111827;" required>
                                </div>
                                <div class="col-md-12">
                                    <label style="font-size: 12px; color: #374151; font-weight: 700; display: block; margin-bottom: 6px;">FATURA ADRESİ</label>
                                    <textarea name="billing_address" value="<?php echo e(old('billing_address')); ?>" rows="4" placeholder="Teslimat adresiyle aynıysa boş bırakabilirsiniz" style="width: 100%; border: 1px solid #e5e7eb; border-radius: 8px; padding: 11px 14px; font-size: 14px; color: #111827; resize: vertical; margin-bottom: 12px;"></textarea>
                                    <label style="font-size: 13px; color: #4b5563; font-weight: 600; display: flex; align-items: center; gap: 8px; cursor: pointer;">
                                        <input type="checkbox" name="same_as_shipping" value="1"> Teslimat adresiyle aynı
                                    </label>
                                </div>
                            </div>
                        </div>

                    </div>

                </div>

                <div class="col-md-4">

                    <div style="border: 1px solid #f1f5f9; border-radius: 14px; background: #fff; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.03); position: sticky; top: 20px;">

                        <div style="background: #fafafa; padding: 16px 22px; border-bottom: 1px solid #f1f5f9;">
                            <strong style="color: #111827; font-size: 15px;">
                                <i class="fa fa-shopping-bag" style="margin-right: 6px; color: #dc2626;"></i> Sipariş Özeti
                            </strong>
                        </div>

                        <div style="padding: 22px;">
                            <?php $__empty_1 = true; $__currentLoopData = $checkout; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <div style="display: flex; align-items: center; justify-content: space-between; padding: 12px 0; border-bottom: 1px solid #f8fafc;">
                                    <div style="display: flex; align-items: center; gap: 12px;">
                                        <img src="<?php echo e(asset($item->product->product_image)); ?>" style="width: 52px; height: 52px; object-fit: cover; border-radius: 8px; border: 1px solid #f1f5f9;">
                                        <div>
                                            <h5 style="margin: 0 0 4px 0; font-weight: 700; font-size: 14px; color: #111827;">
                                                <?php echo e($item->product->product_name); ?></h5>
                                            <span style="color: #6b7280; font-size: 12px;">Adet: <strong><?php echo e($item->sepet_sum); ?></strong></span>
                                        </div>
                                    </div>
                                    <strong style="color: #111827; font-size: 14px;">₺<?php echo e($item->product_total_price); ?></strong>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <?php endif; ?>

                            <div style="display: flex; justify-content: space-between; padding-top: 16px; font-size: 14px; color: #6b7280;">
                                <span>Ara Toplam</span>
                                <strong style="color: #111827;">₺<?php echo e($araToplam); ?></strong>
                            </div>

                            <div style="display: flex; justify-content: space-between; margin-top: 8px; font-size: 14px; color: #6b7280;">
                                <span>Kargo</span>
                                <?php if($araToplam > 2000): ?>
                                    <strong style="color: #166534;">Ücretsiz</strong>
                                <?php else: ?>
                                    <strong>₺50</strong>
                                <?php endif; ?>
                            </div>

                            <div style="border-top: 1px dashed #e5e7eb; margin: 16px 0;"></div>

                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 22px;">
                                <span style="font-weight: 700; color: #111827;">Toplam</span>
                                <strong style="color: #dc2626; font-size: 22px; font-weight: 800;">₺<?php echo e($genelToplam); ?></strong>
                            </div>

                            <button type="submit" style="width: 100%; text-align: center; background-color: #dc2626; color: #fff; border: none; border-radius: 8px; padding: 14px; font-size: 14px; font-weight: 700; cursor: pointer; transition: background 0.2s;">
                                <i class="fa fa-shield" style="margin-right: 6px;"></i> Siparişi Tamamla
                            </button>

                            <a href="<?php echo e(route('cart')); ?>" style="display: block; text-align: center; margin-top:10px; background-color: #fafafa; color: #111827; border: 1px solid #e5e7eb; border-radius: 8px; padding: 12px; font-size: 14px; font-weight: 600; text-decoration: none;">
                                <i class="fa fa-undo" style="margin-right: 6px;"></i> Geri Dön
                            </a>

                            <p style="text-align: center; color: #9ca3af; font-size: 12px; margin: 14px 0 0 0;">
                                <i class="fa fa-truck" style="margin-right: 4px;"></i> Tahmini teslimat: 2-4 iş günü
                            </p>

                        </div>

                    </div>

                </div>
            </div>
        </form>

    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('marketshop.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/romateknoloji/Herd/e-commerce/resources/views/marketshop/pages/checkout.blade.php ENDPATH**/ ?>