

<?php $__env->startSection('title', 'Yetki Yönetimi'); ?>

<?php $__env->startSection('content'); ?>

    <style>
        .collapse:not(.show) {
            display: none;
        }

        .collapsing {
            transition: none !important;
        }
    </style>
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
                    <h1 class="mb-0 fs-3">Yetki Yönetimi</h1>
                </div>
                <div class="col-sm-6 text-sm-end">
                    <a href="<?php echo e(route('admin.perms')); ?>" class="btn btn-primary btn-sm rounded-0">
                        <i class="fas fa-plus me-1"></i> Yetkileri Yönet
                    </a>
                    <a href="<?php echo e(route('admin.perm.groups')); ?>" class="btn btn-primary btn-sm rounded-0">
                        <i class="fas fa-plus me-1"></i> Grupları Yönet
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="app-content mt-3">
        <div class="container-fluid">
            <form action="<?php echo e(route('admin.permissions.edited')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <div class="row" id="yetkiAccordion">
                    <?php $__empty_1 = true; $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $datas): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="col-md-4" id="yetki_<?php echo e($datas->group_secret_id); ?>">
                            <div class="card card-primary card-outline shadow-none border-top-3">
                                <div class="card-header border-bottom-0">
                                    <h3 class="card-title"><?php echo e($datas->group_name); ?></h3>
                                </div>
                                <div class="card-body p-0">
                                    <ul class="list-group list-group-flush">
                                        <?php $__empty_2 = true; $__currentLoopData = $datas->permgroup; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $perm): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_2 = false; ?>
                                            <li class="list-group-item">
                                                <a href="javascript:void(0)" class="text-decoration-none text-dark d-block"
                                                    data-bs-toggle="collapse" data-bs-target="#collapse_<?php echo e($perm->perm_secret_id); ?>"
                                                    data-bs-parent="#yetkiAccordion">
                                                    <?php echo e($perm->perm_name); ?>

                                                </a>
                                            </li>

                                            <div class="collapse mt-2" id="collapse_<?php echo e($perm->perm_secret_id); ?>">
                                                <div class="card card-body border p-3">
                                                    <?php $__empty_3 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_3 = false; ?>
                                                        <div class="form-check mb-1">
                                                            <input class="form-check-input" type="checkbox"
                                                                name="permissions[<?php echo e($perm->perm_secret_id); ?>][]"
                                                                value="<?php echo e($user->user_secret_id); ?>"
                                                                id="user_<?php echo e($perm->perm_secret_id); ?>_<?php echo e($user->user_secret_id); ?>"
                                                                <?php if(\App\Models\UserAuthModel::where('auth_id', $perm->perm_secret_id)->where('user_id', $user->user_secret_id)->where('status', '1')->exists()): ?> checked <?php endif; ?>>
                                                            <label class="form-check-label text-sm"
                                                                for="user_<?php echo e($perm->perm_secret_id); ?>_<?php echo e($user->user_secret_id); ?>">
                                                                <?php echo e($user->user_name); ?>

                                                            </label>
                                                        </div>
                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_3): ?>
                                                        <div class="text-muted text-sm fst-italic">Kullanıcı bulunamadı.
                                                        </div>
                                                    <?php endif; ?>
                                                    <button type="submit"
                                                        class="btn btn-primary btn-sm rounded-0 mt-2">Onayla</button>
                                                </div>
                                            </div>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_2): ?>
                                            <li class="list-group-item text-muted text-sm">Bu grupta yetki bulunamadı.</li>
                                        <?php endif; ?>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="col-12 text-center">Kayıtlı grup bulunamadı.</div>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('adminlte.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\xampp\htdocs\e-commerce\resources\views/adminlte/pages/permissions.blade.php ENDPATH**/ ?>