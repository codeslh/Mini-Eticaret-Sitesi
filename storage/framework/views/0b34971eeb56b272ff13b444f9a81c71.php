<?php $__env->startSection('title', 'Yetkisiz Erişim'); ?>

<?php $__env->startSection('content'); ?>
    <div class="app-content mt-4">
        <div class="container-fluid">
            <div class="row justify-content-center">
                <div class="col-md-6">
                    <div class="card shadow-sm border-0 text-center py-5 px-4">
                        <div class="card-body">
                            <div class="mb-4">
                            <span class="display-3 text-danger bg-danger-subtle p-4 rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 100px; height: 100px;">
                                <i class="bi bi-shield-lock-fill"></i>
                            </span>
                            </div>

                            <h2 class="fw-bold text-dark mb-2">Erişim Engellendi</h2>
                            <h4 class="text-muted fs-6 mb-3">Bu sayfayı görüntülemek için yetkiniz bulunmamaktadır.</h4>

                            <p class="text-secondary small mb-4 px-4">
                                Bulunduğunuz sayfa özel bir güvenlik grubu veya yetki seviyesi gerektirmektedir. Eğer bu sayfaya erişmeniz gerektiğini düşünüyorsanız, sistem yöneticiniz ile iletişime geçebilirsiniz.
                            </p>

                            <div class="d-flex justify-content-center gap-2">
                                <a href="javascript:history.back()" class="btn btn-outline-secondary btn-sm px-4">
                                    <i class="bi bi-arrow-left me-1"></i> Geri Dön
                                </a>
                                <a href="<?php echo e(route('admin.dashboard')); ?>" class="btn btn-primary btn-sm px-4">
                                    <i class="bi bi-speedometer2 me-1"></i> Anasayfa
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('adminlte.layouts.blank', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/romateknoloji/Herd/e-commerce/resources/views/adminlte/pages/error.blade.php ENDPATH**/ ?>