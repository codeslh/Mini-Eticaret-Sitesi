

<?php $__env->startSection('title', 'Ürün Düzenle'); ?>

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
                    <h1 class="mb-0 fs-3">Ürün Düzenle</h1>
                </div>
                <div class="col-sm-6 text-sm-end">
                    <a class="btn btn-outline-secondary btn-sm" href="<?php echo e(route('admin.products')); ?>">Geri Dön</a>
                </div>
            </div>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-body">
                    <form action="<?php echo e(route('admin.products.editing', $product->product_secret_id)); ?>" method="POST"
                        enctype="multipart/form-data">
                        <?php echo csrf_field(); ?>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Ürün Adı</label>
                                <input class="form-control" type="text" name="product_name"
                                    value="<?php echo e($product->product_name); ?>" placeholder="Ürün Adı">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Kategori</label>
                                <select class="form-select" name="product_type">
                                    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($category->category_id); ?>"><?php echo e($category->category_name); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Fiyat</label>
                                <input class="form-control" name="product_price" type="text"
                                    value="<?php echo e($product->product_price); ?>" placeholder="₺999">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Ürün Fotoğrafı</label>
                                <input type="file" name="product_photo" class="form-control" accept="image/*">
                                <div class="form-text">Yeni bir fotoğraf seçerek eskisiyle değiştirebilirsiniz (JPG, PNG).
                                </div>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Açıklama</label>
                                <textarea class="form-control" name="product_description" rows="4" placeholder="Ürün açıklaması"><?php echo e($product->product_description); ?></textarea>
                            </div>
                        </div>
                        <div class="mt-4">
                            <button class="btn btn-primary">Kaydet</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('adminlte.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\xampp\htdocs\e-commerce\resources\views/adminlte/pages/products-edit.blade.php ENDPATH**/ ?>