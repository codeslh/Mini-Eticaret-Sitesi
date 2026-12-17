<?php $__env->startSection('title', 'Yetki Güncelle'); ?>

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
                    <h1 class="mb-0 fs-3">Yetki Güncelle</h1>
                </div>
                <div class="col-sm-6 text-sm-end">
                    <a class="btn btn-outline-secondary btn-sm" href="<?php echo e(route('admin.permissions')); ?>">Geri Dön</a>
                </div>
            </div>
        </div>
    </div>

    <div class="app-content mt-3">
        <div class="container-fluid">
            <div class="card shadow-none border">
                <div class="card-body">
                    <form action="<?php echo e(route('admin.perms.edited' , $edit->perm_secret_id)); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <div class="mb-3">
                            <label class="form-label">Grup Adı</label>
                            <select class="form-select" name="group_name">
                                <?php $__empty_1 = true; $__currentLoopData = $datas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $edits): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <option value="<?php echo e($edits->group->group_secret_id); ?>"><?php echo e($edits->group->group_name); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <option>Grup Bulunamadı</option>
                                <?php endif; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Yetki Adı</label>
                            <input class="form-control" type="text" value="<?php echo e($edit->perm_name); ?>" name="perm_name" placeholder="Örn: Kullanıcı Ekleme">
                        </div>
                        <button class="btn btn-primary">Kaydet</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('adminlte.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/romateknoloji/Herd/e-commerce/resources/views/adminlte/pages/perms_edit.blade.php ENDPATH**/ ?>