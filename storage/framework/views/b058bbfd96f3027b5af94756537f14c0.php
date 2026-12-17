<?php $__env->startSection('title', 'Sayfa Düzenle'); ?>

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
                    <h1 class="mb-0 fs-3">Sayfa Düzenle</h1>
                </div>
                <div class="col-sm-6 text-sm-end">
                    <a class="btn btn-outline-secondary btn-sm" href="<?php echo e(route('admin.page.auth')); ?>">Geri Dön</a>
                </div>
            </div>
        </div>
    </div>

    <div class="app-content mt-3">
        <div class="container-fluid">
            <div class="card shadow-none border">
                <div class="card-body">
                    <div class="alert alert-info border-0 d-flex align-items-center mb-4" role="alert">
                        <i class="bi bi-info-circle-fill me-2 fs-5"></i>
                        <div>
                            Şu anahtara bağlı sayfayı düzenliyorsunuz:
                            <code class="bg-white px-2 py-1 rounded ms-1 fw-bold fs-6"><?php echo e($page->route->route_name ?? 'Rota Bulunamadı'); ?></code>
                        </div>
                    </div>
                    <form action="<?php echo e(route('admin.page.auth.edited' ,$page->page_secret_id)); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Sayfa Adı</label>
                            <input class="form-control" name="page_name" type="text" value="<?php echo e($page->page_name ?? ''); ?>" placeholder="Örn: Stok Silme">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Gerekli Yetki</label>
                            <select class="form-select" name="auth_id">
                                <option value="1">Yetki Yok / Herkese Açık</option>
                                <?php $__empty_1 = true; $__currentLoopData = $perms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $perm): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <option value="<?php echo e($perm->perm_secret_id); ?>" <?php echo e($page->auth_id == $perm->perm_secret_id ? 'selected' : ''); ?>>
                                        <?php echo e($perm->perm_name); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <option disabled>Sistemde tanımlı yetki bulunamadı</option>
                                <?php endif; ?>
                            </select>
                        </div>

                        <button class="btn btn-primary px-4">Güncelle</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('adminlte.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/romateknoloji/Herd/e-commerce/resources/views/adminlte/pages/page_auth_edit.blade.php ENDPATH**/ ?>