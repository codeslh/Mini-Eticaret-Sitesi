<?php $__env->startSection('title', 'Kullanıcı Ekle'); ?>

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
                    <h1 class="mb-0 fs-3">Yeni Kullanıcı</h1>
                </div>
                <div class="col-sm-6 text-sm-end">
                    <a class="btn btn-outline-secondary btn-sm" href="<?php echo e(route('admin.users')); ?>">Geri Dön</a>
                </div>
            </div>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-body">
                    <form action="<?php echo e(route('admin.users.created')); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Ad Soyad</label>
                                <input class="form-control" type="text" name="user_name" placeholder="Ad-Soyad">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">E-posta</label>
                                <input class="form-control" type="email" name="user_email" placeholder="E-Posta">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Şifre</label>
                                <input class="form-control" type="password" name="password" placeholder="Şifre">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Şifre Tekrar</label>
                                <input class="form-control" type="password" name="password_confirmation"
                                    placeholder="Şifre Tekrar">
                            </div>
                            <div class="col-md-6">
                                <select class="form-select" name="role_input">
                                <?php $__empty_1 = true; $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <option value="<?php echo e($item->group_secret_id); ?>"><?php echo e($item->group_name); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <option>Grup Bulunamadı</option>
                                    <?php endif; ?>
                                    </select>
                            </div>
                            <div class="mt-4">
                                <button class="btn btn-primary" type="submit">Kaydet</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('adminlte.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/romateknoloji/Herd/e-commerce/resources/views/adminlte/pages/users-create.blade.php ENDPATH**/ ?>