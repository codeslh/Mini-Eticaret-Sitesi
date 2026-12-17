<?php $__env->startSection('title', 'Stok Yönetimi'); ?>

<?php $__env->startSection('content'); ?>
    <?php if($errors->any()): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    <?php if(session('success')): ?>
        <div class="alert alert-success">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <?php if(session('error')): ?>
        <div class="alert alert-danger">
            <?php echo e(session('error')); ?>

        </div>
    <?php endif; ?>
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row align-items-center">
                <div class="col-sm-6">
                    <h1 class="mb-0 fs-3">Stok Yönetimi</h1>
                </div>
            </div>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-body">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Ürün</th>
                                <th>Varyasyonlar</th>
                                <th>Toplam Stok</th>
                                <th>Durum</th>
                                <th>İşlem</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td><?php echo e($product->product_name); ?></td>
                                    <td>
                                        <?php
                                            $variations = $product->variations;
                                            $visible = $variations->take(3);
                                            $remaining = $variations->count() - 3;
                                        ?>

                                        <?php $__currentLoopData = $visible; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $variation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <span class="badge bg-info mb-1"><?php echo e($variation->variation_value); ?></span>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                                        <?php if($remaining > 0): ?>
                                            <span class="badge bg-secondary">+<?php echo e($remaining); ?> daha</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php echo e($product->variations->sum(fn($v) => $v->stock->sum('adet'))); ?>

                                    </td>

                                    <td>
                                        <?php
                                            $toplamStok = $product->variations->sum(fn($v) => $v->stock->sum('adet'));
                                        ?>

                                        <?php if($toplamStok == 0): ?>
                                            <span class="badge text-bg-danger">Stok Yok</span>
                                        <?php elseif($toplamStok < 50): ?>
                                            <span class="badge text-bg-warning">Azaldı (<?php echo e($toplamStok); ?>)</span>
                                        <?php else: ?>
                                            <span class="badge text-bg-success">Yeterli</span>
                                        <?php endif; ?>
                                    </td>

                                    <td>
                                        <?php if(!empty($variation)): ?>
                                            <a class="btn btn-outline-secondary btn-sm"
                                                href="<?php echo e(route('admin.stocks.edit', $product->product_id)); ?>">Düzenle</a>
                                        <?php else: ?>
                                            <a class="btn btn-outline-danger btn-sm" href="#">Düzenleme Yapılamaz</a>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="5" class="text-center">Kayıtlı ürün bulunamadı.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('adminlte.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/romateknoloji/Herd/e-commerce/resources/views/adminlte/pages/stocks.blade.php ENDPATH**/ ?>