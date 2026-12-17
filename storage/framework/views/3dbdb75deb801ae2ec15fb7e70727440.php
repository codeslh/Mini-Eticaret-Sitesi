

<?php $__env->startSection('title', 'Dashboard'); ?>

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
                    <h1 class="mb-0 fs-3">Dashboard</h1>
                </div>
            </div>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">
            <div class="row g-4">
                <div class="col-lg-4 col-6">
                    <div class="small-box text-bg-primary">
                        <div class="inner">
                            <h3><?php echo e($products ?? "0"); ?></h3>
                            <p>Toplam Ürün</p>
                        </div>
                        <i class="bi bi-bag small-box-icon"></i>
                    </div>
                </div>
                <div class="col-lg-4 col-6">
                    <div class="small-box text-bg-success">
                        <div class="inner">
                            <h3><?php echo e($sliders ?? "0"); ?></h3>
                            <p>Aktif Slider</p>
                        </div>
                        <i class="bi bi-sliders small-box-icon"></i>
                    </div>
                </div>
                <div class="col-lg-4 col-6">
                    <div class="small-box text-bg-warning">
                        <div class="inner">
                            <h3><?php echo e($users ?? "0"); ?></h3>
                            <p>Aktif Kullanıcı</p>
                        </div>
                        <i class="bi bi-people small-box-icon"></i>
                    </div>
                </div>
            </div>

            <div class="row g-4 mt-1">
                <div class="col-lg-4">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Hızlı Erişim</h3>
                        </div>
                        <div class="card-body">
                            <div class="d-grid gap-2">
                                <a class="btn btn-outline-primary" href="<?php echo e(route('admin.users')); ?>">Kullanıcı Yönetimi</a>
                                <a class="btn btn-outline-primary" href="<?php echo e(route('admin.products')); ?>">Ürün Yönetimi</a>
                                <a class="btn btn-outline-primary" href="<?php echo e(route('admin.sliders')); ?>">Slider Yönetimi</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('adminlte.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\xampp\htdocs\e-commerce\resources\views/adminlte/pages/index.blade.php ENDPATH**/ ?>