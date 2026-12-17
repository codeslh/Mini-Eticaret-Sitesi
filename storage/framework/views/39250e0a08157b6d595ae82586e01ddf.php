<?php $__env->startSection('title', 'Taleplerim'); ?>

<?php $__env->startSection('content'); ?>

    <div class="container" style="padding: 30px 0 60px 0; min-height: 80vh; font-family: system-ui, -apple-system, sans-serif;">
        <div style="margin-bottom: 30px;">
            <h3 style="font-weight: 800; color: #09090b; margin: 0; font-size: 24px; letter-spacing: -0.02em;">Taleplerim</h3>
            <p style="color: #71717a; margin-top: 6px; font-size: 14px;">Oluşturduğunuz taleplerin durumunu buradan kolayca takip edebilirsiniz.</p>
        </div>

        <div class="row">
            <div class="col-md-12">
                <?php $__empty_1 = true; $__currentLoopData = $returns; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div style="border: 1px solid #e4e4e7; border-radius: 16px; background: #ffffff; margin-bottom: 24px; overflow: hidden; box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.04), 0 8px 10px -6px rgba(0, 0, 0, 0.04); transition: all 0.2s ease;">

                        <!-- Üst Bilgi Barı -->
                        <div style="background: #fafafa; padding: 18px 24px; border-bottom: 1px solid #e4e4e7; display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 16px;">
                            <div>
                                <span style="font-size: 11px; font-weight: 700; color: #71717a; display: block; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 3px;">TALEP TARİHİ</span>
                                <strong style="color: #09090b; font-size: 14px; font-weight: 600;"><?php echo e($item->created_at); ?></strong>
                            </div>
                            <div>
                                <span style="font-size: 11px; font-weight: 700; color: #71717a; display: block; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 3px;">TALEP TAKİP KODU</span>
                                <strong style="color: #dc2626; font-size: 14px; font-weight: 700;"><?php echo e($item->return_number); ?></strong>
                            </div>
                            <div>
                                <span style="font-size: 11px; font-weight: 700; color: #71717a; display: block; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 3px;">TALEP TÜRÜ</span>
                                <strong style="color: #09090b; font-size: 14px; font-weight: 600;"><?php echo e($item->RetOrderToReturn->type_name); ?></strong>
                            </div>
                            <div>
                                <span style="font-size: 11px; font-weight: 700; color: #71717a; display: block; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 3px;">İLGİLİ SİPARİŞ</span>
                                <strong style="color: #09090b; font-size: 14px; font-weight: 600;">#<?php echo e($item->returnToBasket->basketsToOrder->order_number); ?></strong>
                            </div>

                            <!-- Durum Rozetleri (Badge) -->
                            <div>
                                <?php if($item->RetOrderToState->state_id == 2): ?>
                                    <span style="background: #18181b; color: #ffffff; border: 1px solid #27272a; padding: 6px 14px; border-radius: 9999px; font-size: 12px; font-weight: 700; display: inline-flex; align-items: center; gap: 6px;">
                                        <span style="width: 6px; height: 6px; background: #22c55e; border-radius: 50%;"></span> Onaylandı
                                    </span>
                                <?php elseif($item->RetOrderToState->state_id == 3): ?>
                                    <span style="background: #fef2f2; color: #dc2626; border: 1px solid #fee2e2; padding: 6px 14px; border-radius: 9999px; font-size: 12px; font-weight: 700; display: inline-flex; align-items: center; gap: 6px;">
                                        <span style="width: 6px; height: 6px; background: #dc2626; border-radius: 50%;"></span> Reddedildi
                                    </span>
                                <?php else: ?>
                                    <span style="background: #f4f4f5; color: #18181b; border: 1px solid #e4e4e7; padding: 6px 14px; border-radius: 9999px; font-size: 12px; font-weight: 700; display: inline-flex; align-items: center; gap: 6px;">
                                        <span style="width: 6px; height: 6px; background: #eab308; border-radius: 50%;"></span> Beklemede
                                    </span>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- İçerik Alanı -->
                        <div style="padding: 24px;">
                            <div style="display: flex; align-items: flex-start; justify-content: space-between; gap: 20px;">
                                <div style="display: flex; align-items: flex-start; gap: 16px;">
                                    <div style="width: 48px; height: 48px; background: #fef2f2; border-radius: 12px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; border: 1px solid #fee2e2;">
                                        <i class="fa fa-undo" style="color: #dc2626; font-size: 18px;"></i>
                                    </div>
                                    <div>
                                        <h5 style="margin: 0 0 6px 0; font-weight: 700; font-size: 15px; color: #09090b;">
                                            Talep Nedeni / Açıklaması
                                        </h5>
                                        <p style="margin: 0; font-size: 14px; color: #52525b; line-height: 1.5;">
                                            <?php echo e($item->return_description); ?>

                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Alt Aksiyon Alanı -->
                        <div style="padding: 14px 24px; background: #ffffff; border-top: 1px solid #f4f4f5; text-align: right;">
                            <a href="<?php echo e(route('order-detail',$item->returnToBasket->basketsToOrder->order_secret_id)); ?>" class="btn" style="border-radius: 8px; font-size: 13px; font-weight: 700; background-color: #18181b; color: #ffffff; border: none; padding: 8px 18px; transition: all 0.2s ease;">
                                İlgili Siparişe Git <i class="fa fa-chevron-right" style="margin-left: 6px; font-size: 10px; color: #dc2626;"></i>
                            </a>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <!-- Boş Durum (Empty State) -->
                    <div style="text-align: center; padding: 70px 20px; background: #ffffff; border: 1px solid #e4e4e7; border-radius: 16px; box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.04);">
                        <div style="width: 76px; height: 76px; background: #fef2f2; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px auto; border: 1px solid #fee2e2;">
                            <i class="fa fa-undo" style="font-size: 30px; color: #dc2626;"></i>
                        </div>
                        <h4 style="font-weight: 800; color: #09090b; margin: 0 0 8px 0; font-size: 18px;">Henüz Talebiniz Bulunmamaktadır</h4>
                        <p style="color: #71717a; font-size: 14px; margin-bottom: 24px;">Oluşturduğunuz talepler bu alanda listelenecektir.</p>
                        <a href="<?php echo e(route('orders')); ?>" class="btn" style="border-radius: 10px; font-size: 14px; font-weight: 700; padding: 12px 26px; background-color: #dc2626; color: #ffffff; border: none; box-shadow: 0 4px 14px rgba(220, 38, 38, 0.3);">
                            Siparişlerime Git
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('marketshop.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/romateknoloji/Herd/e-commerce/resources/views/marketshop/pages/all-returns.blade.php ENDPATH**/ ?>