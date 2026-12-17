

<?php $__env->startSection('title', 'Ana Sayfa'); ?>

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
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('marketshop.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/romateknoloji/Herd/e-commerce/resources/views/marketshop/pages/index.blade.php ENDPATH**/ ?>