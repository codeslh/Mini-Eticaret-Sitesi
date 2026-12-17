

<?php $__env->startSection('title', 'Yeni Sayfa Ekle'); ?>

<?php $__env->startSection('content'); ?>
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row align-items-center">
                <div class="col-sm-6">
                    <h1 class="mb-0 fs-3">Yeni Sayfa Ekle</h1>
                </div>
                <div class="col-sm-6 text-sm-end">
                    <a class="btn btn-outline-secondary btn-sm" href="<?php echo e(route('admin.pages')); ?>">Geri Dön</a>
                </div>
            </div>
        </div>
    </div>

    <div class="app-content mt-3">
        <div class="container-fluid">
            <div class="card shadow-none border">
                <div class="card-body">
                    <form action="#" method="POST">
                        <?php echo csrf_field(); ?>
                        <div class="mb-3">
                            <label class="form-label">Sayfa Adı</label>
                            <input class="form-control" name="page_name" type="text" placeholder="Örn: Stok Silme">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Route Bilgisi</label>
                            <input class="form-control" name="route_name" type="text"
                                placeholder="Örn: admin.stock.delete">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Gerekli Yetki</label>
                            <select class="form-select" name="perm_id">
                                <?php $__empty_1 = true; $__currentLoopData = $permData; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <option value="<?php echo e($data->perm_secret_id); ?>"><?php echo e($data->perm_name); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <option>Yetki Bulunamadı</option>
                                <?php endif; ?>
                            </select>
                        </div>
                        <button class="btn btn-primary">Kaydet</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('adminlte.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\xampp\htdocs\e-commerce\resources\views/adminlte/pages/pages_create.blade.php ENDPATH**/ ?>