

<?php $__env->startSection('title', 'Slider Yönetimi'); ?>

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
                    <h1 class="mb-0 fs-3">Slider Yönetimi</h1>
                </div>
                <div class="col-sm-6 text-sm-end">
                    <a class="btn btn-primary btn-sm" href="<?php echo e(route('admin.sliders.create')); ?>"><i class="fas fa-plus"></i> Yeni Slider Ekle</a>
                </div>
            </div>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-body">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                        <tr>
                            <th>Önizleme</th>
                            <th>Başlık</th>
                            <th>Alt Başlık</th>
                            <th>İşlem</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $slider; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $slide): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td><img src="<?php echo e(asset('uploads/slider/' . $slide->slider_photo)); ?>" alt="" width="100" height="auto"></td>
                                <td><?php echo e($slide->slider_title); ?></td>
                                <td><?php echo e($slide->slider_description); ?></td>
                                <td>
                                    <a class="btn btn-outline-success btn-sm" href="<?php echo e(route('admin.sliders.edit' , $slide->slider_secret_id)); ?>"><i class="fas fa-edit"></i>Düzenle</a>
                                    <a class="btn btn-outline-danger btn-sm" href="<?php echo e(route('admin.sliders.delete', $slide->slider_secret_id)); ?>"><i class="fas fa-trash"></i>Sil</a>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="10" class="text-center">Kayıtlı slider bulunamadı.</td>
                            </tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('adminlte.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\xampp\htdocs\e-commerce\resources\views/adminlte/pages/sliders.blade.php ENDPATH**/ ?>