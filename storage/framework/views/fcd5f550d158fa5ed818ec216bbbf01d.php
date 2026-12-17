<?php $__env->startSection('title', 'Hesabım'); ?>

<?php $__env->startSection('content'); ?>
    <div class="container" style="padding-top: 35px; padding-bottom: 60px; min-height: 85vh; font-family: system-ui, -apple-system, sans-serif;">

        <?php if($errors->any()): ?>
            <div style="background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; padding: 16px 20px; border-radius: 12px; margin-bottom: 25px; box-shadow: 0 2px 4px rgba(220, 38, 38, 0.05);">
                <ul style="margin: 0; padding-left: 20px; font-weight: 500;">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>

        <?php if(session('success')): ?>
            <div style="background: #f0fdf4; border: 1px solid #bbf7d0; color: #166534; padding: 16px 20px; border-radius: 12px; margin-bottom: 25px; font-weight: 500; box-shadow: 0 2px 4px rgba(22, 101, 52, 0.05);">
                <i class="fa fa-check-circle" style="margin-right: 8px;"></i> <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>

        <?php if(session('error')): ?>
            <div style="background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; padding: 16px 20px; border-radius: 12px; margin-bottom: 25px; font-weight: 500; box-shadow: 0 2px 4px rgba(220, 38, 38, 0.05);">
                <i class="fa fa-exclamation-circle" style="margin-right: 8px;"></i> <?php echo e(session('error')); ?>

            </div>
        <?php endif; ?>

        <div style="margin-bottom: 25px; background: #fff; border: 1px solid #f1f5f9; border-radius: 14px; padding: 22px 28px; display: flex; align-items: center; justify-content: space-between; box-shadow: 0 4px 15px rgba(0,0,0,0.03);">
            <div>
                <h2 style="margin: 0; font-weight: 800; font-size: 22px; color: #111827; letter-spacing: -0.5px;">
                    Hesabım <span style="font-weight: 400; color: #6b7280; font-size: 16px;">| <?php echo e($userinfo->user_name); ?></span>
                </h2>
            </div>
            <div>
                <span class="label" style="font-size: 12px; padding: 8px 16px; border-radius: 30px; font-weight: 600; background: #fef2f2; color: #dc2626; border: 1px solid #fee2e2;">
                    <i class="fa fa-check-circle" style="margin-right: 4px;"></i> Onaylı Müşteri
                </span>
            </div>
        </div>

        <div class="row">
            <div class="col-md-3 col-sm-4" style="margin-bottom: 25px;">
                <div style="background: #fff; border: 1px solid #f1f5f9; border-radius: 14px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.03);">
                    <div style="padding: 16px 20px; background: #111827; border-bottom: 1px solid #1f2937; font-weight: 700; color: #fff; font-size: 14px; letter-spacing: 0.5px; text-transform: uppercase;">
                        Kullanıcı Menüsü
                    </div>
                    <ul class="nav nav-pills nav-stacked account-menu" style="border: none; padding: 12px;">
                        <li class="active">
                            <a href="#orders" data-toggle="tab" style="border-radius: 8px; font-weight: 600; padding: 12px 16px; font-size: 14px;">
                                <i class="fa fa-shopping-bag" style="margin-right: 8px;"></i> Siparişlerim
                            </a>
                        </li>
                        <li>
                            <a href="#requests" data-toggle="tab" style="border-radius: 8px; font-weight: 600; padding: 12px 16px; font-size: 14px;">
                                <i class="fa fa-life-ring" style="margin-right: 8px;"></i> Taleplerim
                            </a>
                        </li>
                        <li>
                            <a href="#account-details" data-toggle="tab" style="border-radius: 8px; font-weight: 600; padding: 12px 16px; font-size: 14px;">
                                <i class="fa fa-user" style="margin-right: 8px;"></i> Kullanıcı Bilgilerim
                            </a>
                        </li>
                        <li>
                            <a href="#password-change" data-toggle="tab" style="border-radius: 8px; font-weight: 600; padding: 12px 16px; font-size: 14px;">
                                <i class="fa fa-lock" style="margin-right: 8px;"></i> Şifre Değiştir
                            </a>
                        </li>
                        <li>
                            <a href="#delete-account" data-toggle="tab" style="border-radius: 8px; font-weight: 600; padding: 12px 16px; font-size: 14px; color: #dc2626;">
                                <i class="fa fa-trash" style="margin-right: 8px;"></i> Hesabımı Sil
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="col-md-9 col-sm-8">
                <div class="tab-content">

                    <div class="tab-pane active" id="orders">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                            <h3 style="font-weight: 800; margin: 0; font-size: 18px; color: #111827;">Sipariş Geçmişim</h3>
                            <a href="<?php echo e(route('orders')); ?>" class="btn" style="border-radius: 8px; font-weight: 600; border: 1px solid #e5e7eb; background: #fff; color: #111827; padding: 8px 16px; transition: all 0.2s;">
                                Tüm Siparişlerim
                            </a>
                        </div>

                        <?php
                            $orderStateClasses = [
                                1 => 'background: #fef3c7; color: #b45309;',
                                2 => 'background: #dcfce7; color: #15803d;',
                                3 => 'background: #e0f2fe; color: #0369a1;',
                                4 => 'background: #dcfce7; color: #15803d;',
                                5 => 'background: #fef2f2; color: #dc2626;',
                            ];
                        ?>

                        <?php $__empty_1 = true; $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <?php
                                $orderStateId = $order->state_id ?? $order->stateToOrder->id ?? 0;
                                $orderStateStyle = $orderStateClasses[$orderStateId] ?? 'background: #f3f4f6; color: #4b5563;';
                            ?>
                            <div style="background: #fff; border: 1px solid #f1f5f9; border-radius: 12px; margin-bottom: 20px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.02);">
                                <div style="background: #fafafa; padding: 16px 20px; border-bottom: 1px solid #f1f5f9; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
                                    <div>
                                        <span style="font-size: 11px; font-weight: 600; color: #6b7280; text-transform: uppercase; display: block;">Sipariş Tarihi</span>
                                        <strong style="color: #111827; font-size: 14px;"><?php echo e($order->created_at); ?></strong>
                                    </div>
                                    <div>
                                        <span style="font-size: 11px; font-weight: 600; color: #6b7280; text-transform: uppercase; display: block;">Sipariş Numarası</span>
                                        <strong style="color: #dc2626; font-size: 14px;"><?php echo e($order->order_number); ?></strong>
                                    </div>
                                    <div>
                                        <span style="font-size: 11px; font-weight: 600; color: #6b7280; text-transform: uppercase; display: block;">Toplam Tutar</span>
                                        <strong style="color: #111827; font-size: 16px; font-weight: 800;">₺<?php echo e(number_format($order->order_total_price, 2, ',', '.')); ?></strong>
                                    </div>
                                </div>

                                <div style="padding: 20px;">
                                    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 15px;">
                                        <span style="font-size: 12px; padding: 6px 14px; border-radius: 30px; font-weight: 700; <?php echo e($orderStateStyle); ?>">
                                            <?php echo e($order->stateToOrder->state_name ?? 'Durum Belirtilmedi'); ?>

                                        </span>
                                    </div>

                                    <?php $__empty_2 = true; $__currentLoopData = $order->baskets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_2 = false; ?>
                                        <div style="display: flex; gap: 15px; border-top: 1px solid #f8fafc; padding-top: 15px; align-items: center;">
                                            <div style="width: 65px; height: 65px; border: 1px solid #f1f5f9; border-radius: 8px; overflow: hidden; flex-shrink: 0;">
                                                <img src="<?php echo e(asset('uploads/order-photos/' . $item->product_photo)); ?>" alt="Ürün" style="width: 100%; height: 100%; object-fit: cover;">
                                            </div>
                                            <div style="flex-grow: 1;">
                                                <h4 style="margin: 0 0 5px 0; font-size: 14px; font-weight: 700; color: #111827;"><?php echo e($item->product_name); ?></h4>
                                                <p style="margin: 0; font-size: 13px; color: #6b7280;">Adet: <strong><?php echo e($item->prod_piece); ?></strong> | Beden: <strong><?php echo e($item->product_variation); ?></strong></p>
                                            </div>
                                            <div style="text-align: right;">
                                                <strong style="font-size: 15px; color: #dc2626; font-weight: 800;">₺<?php echo e(number_format($item->product_total_price, 2, ',', '.')); ?></strong>
                                            </div>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_2): ?>
                                        <div style="padding: 15px; text-align: center; color: #9ca3af; font-size: 13px; border-top: 1px solid #f8fafc;">
                                            Bu siparişe ait ürün detayı bulunamadı.
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <div style="background: #fff; border: 1px solid #f1f5f9; border-radius: 12px; padding: 50px 20px; text-align: center; box-shadow: 0 4px 15px rgba(0,0,0,0.02);">
                                <div style="width: 70px; height: 70px; background: #fef2f2; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px auto;">
                                    <i class="fa fa-shopping-bag" style="font-size: 28px; color: #dc2626;"></i>
                                </div>
                                <h4 style="font-size: 16px; font-weight: 700; color: #111827; margin: 0 0 5px 0;">Henüz Bir Siparişiniz Yok</h4>
                                <p style="font-size: 13px; color: #6b7280; margin-bottom: 20px;">Geçmişe ait herhangi bir sipariş kaydı bulunamadı.</p>
                                <a href="<?php echo e(route('home')); ?>" class="btn" style="border-radius: 8px; font-weight: 700; background: #dc2626; color: #fff; border: none; padding: 10px 24px; transition: background 0.2s;">
                                    Alışverişe Başla
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="tab-pane" id="requests">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                            <h3 style="font-weight: 800; margin: 0; font-size: 18px; color: #111827;">Taleplerim ve Destek</h3>
                            <div>
                                <a href="<?php echo e(route('returns.all')); ?>" class="btn" style="border-radius: 8px; font-weight: 600; border: 1px solid #e5e7eb; background: #fff; color: #111827; padding: 8px 16px;">
                                    Tüm Taleplerim
                                </a>
                            </div>
                        </div>

                        <?php
                            $typeClasses = [
                                1 => 'background: #fef2f2; color: #dc2626;',
                                2 => 'background: #f3f4f6; color: #111827;',
                            ];

                            $requestStateClasses = [
                                1 => 'background: #fef3c7; color: #b45309;',
                                2 => 'background: #dcfce7; color: #15803d;',
                                3 => 'background: #fef2f2; color: #dc2626;',
                            ];
                        ?>

                        <?php $__empty_1 = true; $__currentLoopData = $returns; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $return): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <?php
                                $typeId = $return->type_id ?? $return->RetOrderToReturn->id ?? 0;
                                $stateId = $return->state_id ?? $return->RetOrderToState->id ?? 0;

                                $typeStyle = $typeClasses[$typeId] ?? 'background: #f3f4f6; color: #4b5563;';
                                $stateStyle = $requestStateClasses[$stateId] ?? 'background: #f3f4f6; color: #4b5563;';
                            ?>
                            <div style="background: #fff; border: 1px solid #f1f5f9; border-radius: 12px; margin-bottom: 15px; padding: 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.02);">
                                <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 10px;">
                                    <div>
                                        <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 8px;">
                                            <span style="font-size: 11px; padding: 4px 10px; border-radius: 6px; font-weight: 700; <?php echo e($typeStyle); ?>">
                                                <?php echo e($return->RetOrderToReturn->type_name ?? 'Talep'); ?>

                                            </span>
                                            <span style="font-size: 12px; color: #6b7280;">Talep No: <strong style="color: #111827;"><?php echo e($return->return_number); ?></strong></span>
                                            <span style="font-size: 12px; color: #9ca3af;">• <?php echo e($return->created_at); ?></span>
                                        </div>
                                        <h4 style="margin: 0 0 5px 0; font-size: 15px; font-weight: 700; color: #111827;"><?php echo e($return->returnToBasket->product_name ?? 'İlgili Ürün'); ?></h4>
                                        <p style="margin: 0; font-size: 13px; color: #6b7280;">Sipariş No: <strong><?php echo e($return->returnToBasket->order_number ?? '-'); ?></strong></p>
                                    </div>
                                    <div style="text-align: right;">
                                        <span style="font-size: 12px; padding: 6px 14px; border-radius: 30px; font-weight: 700; display: inline-block; <?php echo e($stateStyle); ?>">
                                            <?php echo e($return->RetOrderToState->state_name ?? 'Durum Belirtilmedi'); ?>

                                        </span>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <div style="background: #fff; border: 1px solid #f1f5f9; border-radius: 12px; padding: 50px 20px; text-align: center; box-shadow: 0 4px 15px rgba(0,0,0,0.02);">
                                <div style="width: 70px; height: 70px; background: #fef2f2; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px auto;">
                                    <i class="fa fa-life-ring" style="font-size: 28px; color: #dc2626;"></i>
                                </div>
                                <h4 style="font-size: 16px; font-weight: 700; color: #111827; margin: 0 0 5px 0;">Oluşturulmuş Talep Bulunmuyor</h4>
                                <p style="font-size: 13px; color: #6b7280; margin: 0;">Herhangi bir iade veya değişim talebiniz bulunmamaktadır.</p>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="tab-pane" id="account-details">
                        <div style="background: #fff; border: 1px solid #f1f5f9; border-radius: 12px; padding: 28px; box-shadow: 0 4px 15px rgba(0,0,0,0.02);">
                            <h3 style="font-weight: 800; margin-top: 0; margin-bottom: 22px; font-size: 18px; color: #111827;">Üyelik Bilgilerim</h3>

                            <form action="<?php echo e(route('account.user.update')); ?>" method="POST">
                                <?php echo csrf_field(); ?>
                                <div class="row">
                                    <div class="col-md-6 form-group">
                                        <label style="font-weight: 600; font-size: 13px; color: #374151;">E-Posta Adresi</label>
                                        <input type="email" value="<?php echo e($userinfo->user_mail); ?>" maxlength="100" class="form-control" name="user_mail" style="border-radius: 8px; height: 44px; border: 1px solid #e5e7eb; padding: 10px 14px;">
                                    </div>
                                    <div class="col-md-6 form-group">
                                        <label style="font-weight: 600; font-size: 13px; color: #374151;">Cep Telefonu</label>
                                        <input type="text" value="<?php echo e(old('user_phone')); ?>" maxlength="20" class="form-control" placeholder="Telefonunuz kayıtlı değil." name="user_phone" style="border-radius: 8px; height: 44px; border: 1px solid #e5e7eb; padding: 10px 14px;">
                                    </div>
                                </div>
                                <button type="submit" class="btn" style="border-radius: 8px; padding: 12px 28px; font-weight: 700; background: #dc2626; color: #fff; border: none; margin-top: 10px; transition: background 0.2s;">
                                    Bilgilerimi Güncelle
                                </button>
                            </form>
                        </div>
                    </div>

                    <div class="tab-pane" id="password-change">
                        <div style="background: #fff; border: 1px solid #f1f5f9; border-radius: 12px; padding: 28px; box-shadow: 0 4px 15px rgba(0,0,0,0.02);">
                            <h3 style="font-weight: 800; margin-top: 0; margin-bottom: 22px; font-size: 18px; color: #111827;">Şifre Yenileme</h3>

                            <form action="<?php echo e(route('account.user.change.password')); ?>" method="POST" style="max-width: 500px;">
                                <?php echo csrf_field(); ?>
                                <div class="form-group" style="margin-bottom: 18px;">
                                    <label style="font-weight: 600; font-size: 13px; color: #374151;">Mevcut Şifre</label>
                                    <input type="password" maxlength="24" class="form-control" name="password_old" style="border-radius: 8px; height: 44px; border: 1px solid #e5e7eb; padding: 10px 14px;">
                                </div>
                                <div class="form-group" style="margin-bottom: 18px;">
                                    <label style="font-weight: 600; font-size: 13px; color: #374151;">Yeni Şifre</label>
                                    <input type="password" maxlength="24" class="form-control" name="password_new_1" style="border-radius: 8px; height: 44px; border: 1px solid #e5e7eb; padding: 10px 14px;">
                                </div>
                                <div class="form-group" style="margin-bottom: 22px;">
                                    <label style="font-weight: 600; font-size: 13px; color: #374151;">Yeni Şifre (Tekrar)</label>
                                    <input type="password" maxlength="24" class="form-control" name="password_new_2" style="border-radius: 8px; height: 44px; border: 1px solid #e5e7eb; padding: 10px 14px;">
                                </div>
                                <button type="submit" class="btn" style="border-radius: 8px; padding: 12px 28px; font-weight: 700; background: #dc2626; color: #fff; border: none; transition: background 0.2s;">
                                    Şifremi Değiştir
                                </button>
                            </form>
                        </div>
                    </div>

                    <div class="tab-pane" id="delete-account">
                        <div style="background: #fff; border: 1px solid #fecaca; border-radius: 12px; padding: 28px; box-shadow: 0 4px 15px rgba(220,38,38,0.03);">
                            <h3 style="font-weight: 800; margin-top: 0; margin-bottom: 15px; font-size: 18px; color: #991b1b;">Hesabımı Sil</h3>

                            <div style="background: #fef2f2; border-left: 4px solid #dc2626; padding: 16px; border-radius: 6px; margin-bottom: 22px;">
                                <p style="margin: 0; font-size: 13px; color: #991b1b; line-height: 1.6;">
                                    <strong>Dikkat:</strong> Hesabınızı sildiğinizde sipariş geçmişiniz, kayıtlı adresleriniz ve tüm kişisel verileriniz kalıcı olarak silinecektir. Bu işlem geri alınamaz.
                                </p>
                            </div>

                            <form action="<?php echo e(route('account.delete')); ?>" method="POST" style="max-width: 500px;" onsubmit="return confirm('Hesabınızı kalıcı olarak silmek istediğinizden emin misiniz?');">
                                <?php echo csrf_field(); ?>
                                <div class="form-group" style="margin-bottom: 20px;">
                                    <label style="font-weight: 600; font-size: 13px; color: #374151;">Onay için Mevcut Şifreniz</label>
                                    <input type="password" maxlength="24" name="user_pass" class="form-control" placeholder="Mevcut şifrenizi girin" required style="border-radius: 8px; height: 44px; border: 1px solid #e5e7eb; padding: 10px 14px;">
                                </div>

                                <button type="submit" class="btn" style="border-radius: 8px; padding: 12px 28px; font-weight: 700; background: #dc2626; color: #fff; border: none; transition: background 0.2s;">
                                    Hesabımı Kalıcı Olarak Sil
                                </button>
                            </form>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <style>
        .account-menu > li > a {
            color: #374151;
            transition: all 0.2s ease;
        }
        .account-menu > li.active > a,
        .account-menu > li.active > a:focus,
        .account-menu > li.active > a:hover {
            background-color: #fef2f2 !important;
            color: #dc2626 !important;
        }
        .account-menu > li > a:hover {
            background-color: #fafafa;
            color: #dc2626;
        }
    </style>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('marketshop.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/romateknoloji/Herd/e-commerce/resources/views/marketshop/pages/account.blade.php ENDPATH**/ ?>