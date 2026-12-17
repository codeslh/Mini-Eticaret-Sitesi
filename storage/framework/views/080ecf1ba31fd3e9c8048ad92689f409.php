

<?php $__env->startSection('title', 'Ana Sayfa'); ?>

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
        <div class="row">
            <div class="col-md-12">
                <?php $__empty_1 = true; $__currentLoopData = $sliders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $slider): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <?php if($index == 0): ?>
                        <div id="home-slider" class="carousel slide" data-ride="carousel" style="border-radius: 14px; overflow: hidden; border: 1px solid #f1f5f9; box-shadow: 0 4px 15px rgba(0,0,0,0.03);">
                            <div class="carousel-inner">
                                <?php endif; ?>
                                <div class="item <?php echo e($index == 0 ? 'active' : ''); ?>">
                                    <img src="<?php echo e(asset('uploads/slider/' . $slider->slider_photo)); ?>" alt="<?php echo e($slider->slider_title); ?>" style="width:100%; height:380px; object-fit:cover;">
                                    <div class="carousel-caption" style="background: rgba(17, 24, 39, 0.75); border-radius: 10px; padding: 18px 25px; backdrop-filter: blur(4px);">
                                        <h3 style="font-weight: 800; margin-top: 0;"><?php echo e($slider->slider_title); ?></h3>
                                        <p style="margin-bottom: 0;"><?php echo e($slider->slider_description); ?></p>
                                    </div>
                                </div>
                                <?php if($loop->last): ?>
                            </div>
                            <a class="left carousel-control" href="#home-slider" data-slide="prev"><span class="glyphicon glyphicon-chevron-left"></span></a>
                            <a class="right carousel-control" href="#home-slider" data-slide="next"><span class="glyphicon glyphicon-chevron-right"></span></a>
                        </div>
                    <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="col-md-12" style="text-align: center; padding: 50px; background: #fff; border: 1px solid #f1f5f9; border-radius: 12px;">
                        <h4 style="color: #111827; font-weight: 700; margin-top: 15px;">Slider Bulunamadı</h4>
                        <p style="color: #9ca3af;">Şu an için listelenecek bir slider bulunmuyor.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div style="margin: 40px 0;">
            <h3 style="font-weight: 800; margin-bottom: 20px; font-size: 20px; color: #111827;">Kategoriler</h3>
            <div class="row">
                <?php $__empty_1 = true; $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="col-md-3 col-sm-6">
                        <a href="<?php echo e(route('product.category', ['slug' => Str::slug($category->category_name), 'category_secret_id' => $category->category_secret_id])); ?>" style="text-decoration: none;">
                            <div style="border: 1px solid #f1f5f9; border-radius: 10px; padding: 18px; background: #fff; text-align: center; margin-bottom: 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.02); transition: all 0.2s;" onmouseover="this.style.borderColor='#dc2626'" onmouseout="this.style.borderColor='#f1f5f9'">
                                <h4 style="margin: 0; font-size: 15px; font-weight: 700; color: #111827;"><?php echo e($category->category_name); ?></h4>
                            </div>
                        </a>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="col-md-12" style="text-align: center; padding: 40px; border: 2px dashed #f1f5f9; border-radius: 12px;">
                        <i class="fa fa-folder-open-o" style="font-size: 36px; color: #dc2626;"></i>
                        <p style="color: #6b7280; margin-top: 10px; font-size: 14px;">Henüz kategori eklenmedi.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div>
            <h3 style="font-weight: 800; margin-bottom: 20px; font-size: 20px; color: #111827;">Tüm Ürünler</h3>
            <div class="row">
                <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="col-md-3 col-sm-6">
                        <div style="border: 1px solid #f1f5f9; border-radius: 12px; padding: 16px; background: #fff; margin-bottom: 25px; box-shadow: 0 4px 15px rgba(0,0,0,0.02); transition: transform 0.2s;" onmouseover="this.style.transform='translateY(-4px)'" onmouseout="this.style.transform='translateY(0)'">
                            <a href="<?php echo e(route('product', ['slug' => Str::slug($product->product_name), 'product_secret_id' => $product->product_secret_id])); ?>" style="text-decoration: none; color: inherit;">
                                <div style="width: 100%; height: 220px; overflow: hidden; border-radius: 8px; margin-bottom: 15px; background: #fafafa;">
                                    <img src="<?php echo e($product->product_image); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                                </div>
                                <h4 style="font-size: 15px; margin: 10px 0; font-weight: 700; color: #111827; height: 40px; overflow: hidden; line-height: 1.4;"><?php echo e($product->product_name); ?></h4>
                                <p style="color: #dc2626; font-weight: 800; font-size: 18px; margin: 0;">₺<?php echo e(number_format($product->product_price, 2, ',', '.')); ?></p>
                            </a>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="col-md-12" style="text-align: center; padding: 50px; background: #fff; border: 1px solid #f1f5f9; border-radius: 12px;">
                        <i class="fa fa-shopping-bag" style="font-size: 40px; color: #dc2626;"></i>
                        <h4 style="color: #111827; font-weight: 700; margin-top: 15px;">Ürün Bulunamadı</h4>
                        <p style="color: #6b7280;">Şu an için listelenecek bir ürün bulunmuyor.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('marketshop.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\e-commerce\resources\views/marketshop/pages/index.blade.php ENDPATH**/ ?>