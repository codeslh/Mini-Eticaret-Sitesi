

<?php $__env->startSection('title', 'Dashboard'); ?>

<?php $__env->startSection('content'); ?>
    <?php if(session('success')): ?>
        <div class="alert alert-success alert-dismissible fade show mb-3 border-0 shadow-sm" role="alert">
            <i class="bi bi-check-circle me-1"></i> <?php echo e(session('success')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if(session('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show mb-3 border-0 shadow-sm" role="alert">
            <i class="bi bi-exclamation-triangle me-1"></i> <?php echo e(session('error')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if($errors->any()): ?>
        <div class="alert alert-danger mb-3 border-0 shadow-sm">
            <ul class="mb-0 ps-3">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="app-content mt-3">
        <div class="container-fluid">

            <div class="card border-0 shadow-sm text-white mb-4" style="background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%); border-radius: 10px;">
                <div class="card-body p-4 d-flex justify-content-between align-items-center">
                    <div>
                        <h2 class="fw-bold mb-1 text-white">Hoş Geldiniz, <?php echo e($username->user_name ?? 'Yönetici'); ?></h2>
                        <p class="mb-0 text-white-50 fs-6">E-Ticaret yönetim panelinizdeki son durum ve istatistikler aşağıda özetlenmiştir.</p>
                    </div>
                    <div class="d-none d-md-block opacity-50 text-white">
                        <i class="bi bi-speedometer2" style="font-size: 3.5rem;"></i>
                    </div>
                </div>
            </div>

            <div class="row g-3">
                <div class="col-lg-4 col-md-6">
                    <div class="card shadow-sm border-0 border-start border-4 border-primary p-3 bg-white" style="border-radius: 8px;">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <span class="text-muted small fw-bold text-uppercase d-block mb-1">Toplam Ürün</span>
                                <h2 class="mb-0 fw-bold text-dark"><?php echo e($products ?? "0"); ?></h2>
                                <small class="text-success fw-bold fs-7"><i class="bi bi-arrow-up-short"></i> Aktif Katalog</small>
                            </div>
                            <div class="rounded-3 p-3 text-primary" style="background-color: #e8f0fe;">
                                <i class="bi bi-bag-check fs-2"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="card shadow-sm border-0 border-start border-4 border-success p-3 bg-white" style="border-radius: 8px;">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <span class="text-muted small fw-bold text-uppercase d-block mb-1">Aktif Slider</span>
                                <h2 class="mb-0 fw-bold text-dark"><?php echo e($sliders ?? "0"); ?></h2>
                                <small class="text-muted fs-7">Görsel Alanlar</small>
                            </div>
                            <div class="rounded-3 p-3 text-success" style="background-color: #e6f4ea;">
                                <i class="bi bi-images fs-2"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-12">
                    <div class="card shadow-sm border-0 border-start border-4 border-warning p-3 bg-white" style="border-radius: 8px;">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <span class="text-muted small fw-bold text-uppercase d-block mb-1">Kullanıcı Sayısı</span>
                                <h2 class="mb-0 fw-bold text-dark"><?php echo e($users ?? "0"); ?></h2>
                                <small class="text-warning fw-bold fs-7"><i class="bi bi-shield-check"></i> Yetkili Hesaplar</small>
                            </div>
                            <div class="rounded-3 p-3 text-warning" style="background-color: #fef7e0;">
                                <i class="bi bi-people-fill fs-2"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-3 mt-2">

                <div class="col-lg-8">
                    <div class="card shadow-sm border-0 bg-white" style="border-radius: 8px;">
                        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-bottom">
                            <h5 class="card-title mb-0 fs-6 fw-bold text-dark">
                                <i class="bi bi-clock-history me-1 text-primary"></i> Son Eklenen Kullanıcılar
                            </h5>
                            <a href="<?php echo e(route('admin.users')); ?>" class="btn btn-sm btn-outline-primary fw-bold">Tümünü Gör</a>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="table-light">
                                    <tr>
                                        <th class="ps-3">Kullanıcı Adı</th>
                                        <th>E-posta</th>
                                        <th class="text-center">Durum</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?php if(isset($recentUsers)): ?>
                                        <?php $__empty_1 = true; $__currentLoopData = $recentUsers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $recentUser): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                            <tr>
                                                <td class="ps-3 fw-bold"><?php echo e($recentUser->user_name); ?></td>
                                                <td class="text-muted"><?php echo e($recentUser->user_mail); ?></td>
                                                <td class="text-center">
                                                    <span class="badge bg-success bg-opacity-10 text-success border-0 px-2 py-1">Aktif</span>
                                                </td>
                                            </tr>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                            <tr>
                                                <td colspan="3" class="text-center py-4 text-muted">Kayıtlı kullanıcı bulunamadı.</td>
                                            </tr>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card shadow-sm border-0 bg-white mb-3" style="border-radius: 8px;">
                        <div class="card-header bg-white py-3 border-bottom">
                            <h5 class="card-title mb-0 fs-6 fw-bold text-dark">
                                <i class="bi bi-lightning-charge me-1 text-warning"></i> Hızlı Kısayollar
                            </h5>
                        </div>
                        <div class="card-body p-2">
                            <div class="list-group list-group-flush">
                                <a href="<?php echo e(route('admin.users')); ?>" class="list-group-item list-group-item-action border-0 rounded-2 d-flex justify-content-between align-items-center py-2">
                                    <span><i class="bi bi-person-gear me-2 text-primary"></i> Kullanıcı Yönetimi</span>
                                    <i class="bi bi-chevron-right text-muted small"></i>
                                </a>
                                <a href="<?php echo e(route('admin.products')); ?>" class="list-group-item list-group-item-action border-0 rounded-2 d-flex justify-content-between align-items-center py-2">
                                    <span><i class="bi bi-box-seam me-2 text-success"></i> Ürün Kataloğu</span>
                                    <i class="bi bi-chevron-right text-muted small"></i>
                                </a>
                                <a href="<?php echo e(route('admin.permissions')); ?>" class="list-group-item list-group-item-action border-0 rounded-2 d-flex justify-content-between align-items-center py-2">
                                    <span><i class="bi bi-shield-lock me-2 text-danger"></i> Yetkiler & Gruplar</span>
                                    <i class="bi bi-chevron-right text-muted small"></i>
                                </a>
                                <a href="<?php echo e(route('admin.sliders')); ?>" class="list-group-item list-group-item-action border-0 rounded-2 d-flex justify-content-between align-items-center py-2">
                                    <span><i class="bi bi-images me-2 text-info"></i> Slider Yönetimi</span>
                                    <i class="bi bi-chevron-right text-muted small"></i>
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="card shadow-sm border-0 p-3" style="background-color: #f8f9fa; border-radius: 8px;">
                        <h6 class="fw-bold mb-3 fs-7 text-uppercase text-secondary">Sistem Durumu</h6>
                        <div class="mb-3">
                            <div class="d-flex justify-content-between small mb-1">
                                <span>Panel Güvenliği</span>
                                <span class="text-success fw-bold">%100</span>
                            </div>
                            <div class="progress" style="height: 6px;">
                                <div class="progress-bar bg-success" style="width: 100%"></div>
                            </div>
                        </div>
                        <div>
                            <div class="d-flex justify-content-between small mb-1">
                                <span>Veritabanı Senkronu</span>
                                <span class="text-primary fw-bold">Aktif</span>
                            </div>
                            <div class="progress" style="height: 6px;">
                                <div class="progress-bar bg-primary" style="width: 100%"></div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('adminlte.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/romateknoloji/Herd/e-commerce/resources/views/adminlte/pages/index.blade.php ENDPATH**/ ?>