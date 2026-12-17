

<?php $__env->startSection('title', 'Ürün Detayı'); ?>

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
        <div class="row" style="display: flex; flex-wrap: wrap; align-items: center;">

            <div class="col-md-6">
                <div style="border-radius: 16px; overflow: hidden; border: 1px solid #e4e4e7; background: #ffffff; box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.04), 0 8px 10px -6px rgba(0, 0, 0, 0.04); padding: 10px;">
                    <img class="img-responsive" src="<?php echo e(asset($product->product_image)); ?>" alt="<?php echo e($product->product_name); ?>" style="width: 100%; object-fit: cover; display: block; border-radius: 12px;">
                </div>
            </div>

            <div class="col-md-6" style="padding-left: 35px;">
                <div style="background: #ffffff; border: 1px solid #e4e4e7; border-radius: 16px; padding: 32px; box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.04), 0 8px 10px -6px rgba(0, 0, 0, 0.04);">
                    <h1 style="font-weight: 800; color: #09090b; margin-top: 0; font-size: 28px; letter-spacing: -0.02em; line-height: 1.2;">
                        <?php echo e($product->product_name); ?>

                    </h1>

                    <p class="lead" style="color: #52525b; font-size: 14px; margin: 16px 0 24px 0; line-height: 1.6;">
                        <?php echo e($product->product_description); ?>

                    </p>

                    <div style="background: #fafafa; border: 1px solid #f4f4f5; padding: 16px 20px; border-radius: 12px; margin-bottom: 24px;">
                        <span style="font-size: 11px; color: #71717a; display: block; margin-bottom: 2px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em;">FİYAT</span>
                        <h2 style="color: #dc2626; font-weight: 800; margin: 0; font-size: 32px; letter-spacing: -0.02em;">
                            ₺<?php echo e(number_format($product->product_price, 2, ',', '.')); ?>

                        </h2>
                    </div>

                    <?php if(auth()->guard('site')->check()): ?>
                        <form action="<?php echo e(route('cart.add')); ?>" method="POST">
                            <?php echo csrf_field(); ?>
                            <input type="hidden" name="product_id" value="<?php echo e($product->product_secret_id); ?>">

                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="form-group" style="margin-bottom: 20px;">
                                        <label style="font-weight: 700; color: #27272a; font-size: 13px; margin-bottom: 8px; display: block; text-transform: uppercase; letter-spacing: 0.03em;">Beden</label>
                                        <select name="variation_id" class="form-control" style="border-radius: 10px; height: 48px; border: 1px solid #d4d4d8; box-shadow: none; font-size: 14px; color: #09090b; background-color: #fafafa;" required>
                                            <?php $__empty_1 = true; $__currentLoopData = $product->variations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $variation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                                <option value="<?php echo e($variation->variation_secret_id); ?>">
                                                    <?php echo e($variation->variation_value); ?>

                                                </option>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                                <option value="">Beden Yok</option>
                                            <?php endif; ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group" style="margin-bottom: 20px;">
                                        <label style="font-weight: 700; color: #27272a; font-size: 13px; margin-bottom: 8px; display: block; text-transform: uppercase; letter-spacing: 0.03em;">Adet</label>
                                        <input type="number" name="adet_input" class="form-control" value="1" min="1" style="border-radius: 10px; height: 48px; border: 1px solid #d4d4d8; box-shadow: none; font-size: 14px; color: #09090b; background-color: #fafafa;" required>
                                    </div>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-block" style="width: 100%; padding: 14px; font-weight: 700; border-radius: 10px; margin-top: 10px; background-color: #dc2626; color: #ffffff; border: none; font-size: 15px; box-shadow: 0 4px 14px rgba(220, 38, 38, 0.3); transition: all 0.2s ease;">
                                <i class="fa fa-shopping-bag" style="margin-right: 8px;"></i> Sepete Ekle
                            </button>
                        </form>
                    <?php else: ?>
                        <div style="background: #18181b; padding: 20px; border-radius: 12px; border: 1px solid #27272a; color: #ffffff; font-weight: 500; font-size: 14px; text-align: center; box-shadow: 0 4px 12px rgba(0,0,0,0.05);">
                            Ürünü sepete eklemek için öncelikle <a href="<?php echo e(route('login.user')); ?>" style="color: #ef4444; font-weight: 700; text-decoration: underline;">giriş yapmalısınız</a>.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    <!-- Benzer Ürünler Alanı -->
    <div class="container" style="padding-bottom: 60px; font-family: system-ui, -apple-system, sans-serif;">
        <div style="border-top: 1px solid #e4e4e7; pt: 40px; padding-top: 32px; margin-bottom: 24px;">
            <h3 style="font-weight: 800; color: #09090b; font-size: 20px; letter-spacing: -0.02em; margin: 0;">
                İlginizi Çekebilecek Diğer Ürünler
            </h3>
        </div>

        <div class="row">
            <?php $__empty_1 = true; $__currentLoopData = $otherprod; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="col-md-3 col-sm-6" style="margin-bottom: 24px;">
                    <div style="background: #ffffff; border: 1px solid #e4e4e7; border-radius: 16px; padding: 16px; box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.04); height: 100%; display: flex; flex-direction: column; justify-content: space-between; transition: all 0.2s ease;" onmouseover="this.style.borderColor='#d4d4d8'; this.style.transform='translateY(-3px)';" onmouseout="this.style.borderColor='#e4e4e7'; this.style.transform='translateY(0)';">
                        <div>
                            <div style="border-radius: 12px; overflow: hidden; background: #fafafa; margin-bottom: 16px; aspect-ratio: 1/1; display: flex; align-items: center; justify-content: center;">
                                <img src="<?php echo e(asset($product->product_image)); ?>" alt="<?php echo e($product->product_name); ?>" style="width: 100%; height: 100%; object-fit: cover; display: block;">
                            </div>

                            <h4 style="font-weight: 700; color: #09090b; font-size: 15px; margin: 0 0 8px 0; line-height: 1.3; height: 40px; overflow: hidden; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical;">
                                <?php echo e($product->product_name); ?>

                            </h4>

                            <?php if(!empty($product->product_description)): ?>
                                <p style="color: #71717a; font-size: 13px; margin-bottom: 16px; line-height: 1.4; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                    <?php echo e($product->product_description); ?>

                                </p>
                            <?php endif; ?>
                        </div>

                        <div style="display: flex; align-items: center; justify-content: space-between; padding-top: 12px; border-top: 1px solid #f4f4f5; margin-top: auto;">
                <span style="color: #dc2626; font-weight: 800; font-size: 18px;">
                    ₺<?php echo e(number_format($product->product_price, 2, ',', '.')); ?>

                </span>

                            <a href="<?php echo e(route('product', ['slug' => Str::slug($product->product_name), 'product_secret_id' => $product->product_secret_id])); ?>" class="btn" style="background-color: #18181b; color: #ffffff; border-radius: 8px; font-weight: 600; font-size: 13px; padding: 8px 14px; text-decoration: none; transition: all 0.2s ease;">
                                İncele
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="col-md-12" style="text-align: center; padding: 50px; background: #ffffff; border: 1px solid #e4e4e7; border-radius: 16px; box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.04);">
                    <i class="fa fa-shopping-bag" style="font-size: 40px; color: #dc2626;"></i>
                    <h4 style="color: #09090b; font-weight: 700; margin-top: 15px;">Ürün Bulunamadı</h4>
                    <p style="color: #71717a; font-size: 14px; margin-bottom: 0;">Şu an için listelenecek bir ürün bulunmuyor.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('marketshop.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/romateknoloji/Herd/e-commerce/resources/views/marketshop/pages/product.blade.php ENDPATH**/ ?>