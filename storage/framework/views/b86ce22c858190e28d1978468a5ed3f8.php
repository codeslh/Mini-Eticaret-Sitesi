<?php $__env->startSection('title', 'Grup Yönetimi'); ?>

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
                    <h1 class="mb-0 fs-3">Grup Yönetimi</h1>
                </div>

                <div class="col-sm-6 text-sm-end mt-2 mt-sm-0">
                    <a class="btn btn-outline-secondary btn-sm me-2" href="<?php echo e(route('admin.permissions')); ?>">
                        Geri Dön
                    </a>
                    <a class="btn btn-primary btn-sm" href="<?php echo e(route('admin.groups.add')); ?>">
                        <i class="bi bi-plus-lg"></i> Yeni Grup
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="app-content mt-3">
        <div class="container-fluid">
            <div class="card shadow-none border">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th class="ps-4">Grup Adı</th>
                                    <th>Bağlı Olan Yetkiler</th>
                                    <th class="text-end pe-4">İşlem</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $datas): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <tr>
                                        <td class="ps-4"><?php echo e($datas->group_name); ?></td>
                                        <td>
                                            <?php if($datas->permgroup->count() > 0): ?>
                                                <?php $__currentLoopData = $datas->permgroup; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $perm): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <span class="badge bg-primary"><?php echo e($perm->perm_name); ?></span>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            <?php else: ?>
                                                Bağlı Yetki Bulunamadı
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-end pe-4">
                                            <a class="btn btn-outline-secondary btn-sm"
                                                href="<?php echo e(route('admin.groups.edit', $datas->group_secret_id)); ?>">Düzenle</a>
                                            <form action="<?php echo e(route('admin.groups.delete', $datas->group_secret_id)); ?>"
                                                method="POST" style="display:inline;">
                                                <?php echo csrf_field(); ?>
                                                <button type="submit" class="btn btn-outline-danger btn-sm">Sil</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr>
                                        <td colspan="10" class="text-center">Kayıtlı grup bulunamadı.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('adminlte.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/romateknoloji/Herd/e-commerce/resources/views/adminlte/pages/perm_groups.blade.php ENDPATH**/ ?>