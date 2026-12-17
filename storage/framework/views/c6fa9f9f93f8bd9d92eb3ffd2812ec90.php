<?php $__env->startSection('title', 'İade ve İptal Talepleri'); ?>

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

    <div class="container" style="padding: 10px 0 60px 0; min-height: 80vh; font-family: system-ui, -apple-system, sans-serif;">
        <div class="row">

            <div class="col-md-5">
                <div style="border: 1px solid #e4e4e7; border-radius: 16px; background: #ffffff; padding: 28px; margin-bottom: 30px; box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.04), 0 8px 10px -6px rgba(0, 0, 0, 0.04);">
                    <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 24px;">
                        <div style="width: 40px; height: 40px; background: #fef2f2; border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                            <i class="fa fa-undo" style="color: #dc2626; font-size: 16px;"></i>
                        </div>
                        <h4 style="font-weight: 800; margin: 0; color: #09090b; font-size: 18px; letter-spacing: -0.02em;">Talep Oluştur</h4>
                    </div>

                    <form action="<?php echo e(route('returns.new',$getorder->order_secret_id)); ?>" method="POST">
                        <input type="hidden" name="order_number" value="<?php echo e($getorder->order_number); ?>">
                        <input type="hidden" name="user_id" value="<?php echo e(auth()->id()); ?>">
                        <?php echo csrf_field(); ?>

                        <div class="form-group" style="margin-bottom: 20px;">
                            <label style="font-weight: 700; color: #27272a; font-size: 13px; margin-bottom: 8px; display: block; text-transform: uppercase; letter-spacing: 0.03em;">Sipariş Seçin</label>
                            <select class="form-control" name="basket_prod" style="border-radius: 10px; height: 48px; border: 1px solid #d4d4d8; font-size: 14px; color: #09090b; background-color: #fafafa; box-shadow: none;">
                                <?php $__empty_1 = true; $__currentLoopData = $order->baskets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $basket): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <option value="<?php echo e($basket->basket_id); ?>"><?php echo e($basket->product_name); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <option>Ürün Bulunmamaktadır.</option>
                                <?php endif; ?>
                            </select>
                        </div>

                        <div class="form-group" style="margin-bottom: 20px;">
                            <label style="font-weight: 700; color: #27272a; font-size: 13px; margin-bottom: 8px; display: block; text-transform: uppercase; letter-spacing: 0.03em;">İşlem Türü</label>
                            <select class="form-control" name="type" style="border-radius: 10px; height: 48px; border: 1px solid #d4d4d8; font-size: 14px; color: #09090b; background-color: #fafafa; box-shadow: none;">
                                <?php $__empty_1 = true; $__currentLoopData = $type; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <option value="<?php echo e($item->type_id); ?>"><?php echo e($item->type_name); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <option>Tür Bulunmamaktadır.</option>
                                <?php endif; ?>
                            </select>
                        </div>

                        <div class="form-group" style="margin-bottom: 24px;">
                            <label style="font-weight: 700; color: #27272a; font-size: 13px; margin-bottom: 8px; display: block; text-transform: uppercase; letter-spacing: 0.03em;">İşlem Nedeni ve Açıklama</label>
                            <textarea class="form-control" name="ret_desc" required rows="4" style="border-radius: 10px; border: 1px solid #d4d4d8; padding: 14px 16px; font-size: 14px; color: #09090b; background-color: #fafafa; box-shadow: none;" placeholder="Talebinizle ilgili detaylı bilgi veriniz..."></textarea>
                        </div>

                        <button type="submit" class="btn" style="width: 100%; border-radius: 10px; padding: 14px; font-weight: 700; background-color: #dc2626; color: #ffffff; border: none; font-size: 15px; box-shadow: 0 4px 14px rgba(220, 38, 38, 0.3); transition: all 0.2s ease;">
                            Talebi Gönder <i class="fa fa-paper-plane" style="margin-left: 8px; font-size: 13px;"></i>
                        </button>
                    </form>
                </div>
            </div>

            <div class="col-md-7">
                <div style="border: 1px solid #e4e4e7; border-radius: 16px; background: #ffffff; padding: 28px; box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.04), 0 8px 10px -6px rgba(0, 0, 0, 0.04);">
                    <div style="margin-bottom: 24px; padding-bottom: 16px; border-bottom: 1px solid #f4f4f5; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
                        <div>
                            <h4 style="font-weight: 800; margin: 0 0 4px 0; color: #09090b; font-size: 18px; letter-spacing: -0.02em;">
                                Sipariş Ürünleri
                            </h4>
                            <p style="color: #71717a; font-size: 13px; margin: 0;">Talebe ait ürün listesi aşağıdadır.</p>
                        </div>
                        <span style="background: #18181b; color: #ffffff; font-weight: 700; font-size: 12px; padding: 6px 14px; border-radius: 30px; letter-spacing: 0.05em;">
                            #<?php echo e($getorder->order_number); ?>

                        </span>
                    </div>

                    <?php $__empty_1 = true; $__currentLoopData = $order->baskets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $basket): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div style="display: flex; align-items: center; border: 1px solid #f4f4f5; border-radius: 12px; padding: 16px; margin-bottom: 16px; background: #ffffff; transition: all 0.2s ease; box-shadow: 0 2px 4px rgba(0,0,0,0.01);">
                            <div style="width: 68px; height: 68px; background: #fafafa; border: 1px solid #e4e4e7; border-radius: 10px; margin-right: 16px; display: flex; align-items: center; justify-content: center; overflow: hidden; flex-shrink: 0;">
                                <img src="<?php echo e(asset('uploads/order-photos/' . $basket->product_photo)); ?>" alt="Ürün" style="width: 100%; height: 100%; object-fit: cover;">
                            </div>

                            <div style="flex-grow: 1;">
                                <strong style="color: #09090b; font-size: 15px; display: block; margin-bottom: 6px; font-weight: 700;">
                                    <?php echo e($basket->product_name ?? 'Ürün Adı Bulunamadı'); ?>

                                </strong>
                                <div style="display: flex; gap: 12px; align-items: center; flex-wrap: wrap;">
                                    <span style="font-size: 12px; color: #71717a; background: #f4f4f5; padding: 4px 10px; border-radius: 6px; font-weight: 600;">
                                        Adet: <strong style="color: #09090b;"><?php echo e($basket->prod_piece ?? 1); ?></strong>
                                    </span>
                                    <span style="font-size: 12px; color: #dc2626; background: #fef2f2; padding: 4px 10px; border-radius: 6px; font-weight: 700; border: 1px solid #fee2e2;">
                                        Fiyat: <?php echo e($basket->product_total_price ?? 0); ?> TL
                                    </span>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div style="text-align: center; color: #71717a; padding: 40px 20px; font-size: 14px; background: #fafafa; border-radius: 12px; border: 1px dashed #e4e4e7;">
                            <div style="width: 56px; height: 56px; background: #fef2f2; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 12px auto;">
                                <i class="fa fa-box-open" style="font-size: 24px; color: #dc2626;"></i>
                            </div>
                            Bu siparişe ait ürün bulunmamaktadır.
                        </div>
                    <?php endif; ?>

                </div>
            </div>

        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('marketshop.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/romateknoloji/Herd/e-commerce/resources/views/marketshop/pages/returns.blade.php ENDPATH**/ ?>