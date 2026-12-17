<?php $__env->startSection('title', 'İade ve Değişim Talep Detayı'); ?>

<?php $__env->startSection('content'); ?>
    <div class="app-content-header">
        <div class="container-fluid d-flex justify-content-between align-items-center">
            <h1 class="mb-0 fs-4">Talep Detayı <span class="text-muted font-monospace fs-5"><?php echo e($return->return_number); ?></span></h1>
            <a href="<?php echo e(route('admin.orders')); ?>" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Geri Dön
            </a>
        </div>
    </div>

    <div class="app-content mt-3">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-8">
                    <div class="card shadow-sm border-0 mb-4">
                        <div class="card-header bg-white py-3">
                            <h5 class="card-title mb-0 fs-6 fw-bold">Talep Edilen Sepet / Ürün Bilgisi</h5>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <p class="mb-1 text-muted small">İlgili Sipariş Numarası:</p>
                                    <p class="fw-bold font-monospace"><?php echo e($return->returnToBasket->basketsToOrder->order_number); ?></p>
                                </div>
                                <div class="col-md-6">
                                    <p class="mb-1 text-muted small">İşlem Türü:</p>
                                    <p><span class="badge bg-secondary"><?php echo e($return->RetOrderToReturn->type_name); ?></span></p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card shadow-sm border-0 mb-4">
                        <div class="card-header bg-white py-3">
                            <h5 class="card-title mb-0 fs-6 fw-bold">Müşteri Açıklaması ve Gerekçe</h5>
                        </div>
                        <div class="card-body">
                            <div class="p-3 bg-light rounded border-start border-4 border-warning">
                                <p class="mb-0 text-dark"><?php echo e($return->return_description); ?></p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card shadow-sm border-0 mb-4">
                        <div class="card-header bg-white py-3">
                            <h5 class="card-title mb-0 fs-6 fw-bold">Müşteri Bilgileri</h5>
                        </div>
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-3">
                                <div class="flex-shrink-0 bg-light text-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                                    <i class="bi bi-person-fill fs-6"></i>
                                </div>
                                <div class="ms-3">
                                    <span class="d-block text-muted small lh-1 mb-1">Ad Soyad</span>
                                    <span class="fw-bold text-dark"><?php echo e($return->returnToBasket->basketsToOrder->order_name); ?></span>
                                </div>
                            </div>

                            <div class="d-flex align-items-center mb-3">
                                <div class="flex-shrink-0 bg-light text-info rounded-circle d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                                    <i class="bi bi-envelope-fill fs-6"></i>
                                </div>
                                <div class="ms-3">
                                    <span class="d-block text-muted small lh-1 mb-1">E-posta Adresi</span>
                                    <span class="fw-semibold text-dark"><?php echo e($return->returnToBasket->basketsToOrder->OrderToSiteUser->user_mail ?? 'E-posta yok'); ?></span>
                                </div>
                            </div>

                            <div class="d-flex align-items-center mb-3">
                                <div class="flex-shrink-0 bg-light text-success rounded-circle d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                                    <i class="bi bi-telephone-fill fs-6"></i>
                                </div>
                                <div class="ms-3">
                                    <span class="d-block text-muted small lh-1 mb-1">Telefon</span>
                                    <span class="fw-semibold text-dark"><?php echo e($return->returnToBasket->basketsToOrder->order_gsm); ?></span>
                                </div>
                            </div>

                            <div class="d-flex align-items-start">
                                <div class="flex-shrink-0 bg-light text-danger rounded-circle d-flex align-items-center justify-content-center mt-1" style="width: 36px; height: 36px;">
                                    <i class="bi bi-geo-alt-fill fs-6"></i>
                                </div>
                                <div class="ms-3">
                                    <span class="d-block text-muted small lh-1 mb-1">Teslimat Adresi</span>
                                    <span class="text-secondary small d-block" style="line-height: 1.4;"><?php echo e($return->returnToBasket->basketsToOrder->order_address); ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('adminlte.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/romateknoloji/Herd/e-commerce/resources/views/adminlte/pages/return-detail.blade.php ENDPATH**/ ?>