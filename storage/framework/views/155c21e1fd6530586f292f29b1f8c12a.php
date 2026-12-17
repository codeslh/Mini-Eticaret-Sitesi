<?php $__env->startSection('title', 'Sipariş Detayı'); ?>

<?php $__env->startSection('content'); ?>
    <div class="app-content-header">
        <div class="container-fluid d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-2">
                <a href="<?php echo e(url()->previous()); ?>" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-arrow-left"></i> Geri Dön
                </a>
                <h1 class="mb-0 fs-4">Sipariş Detayı: <span class="font-monospace text-primary"><?php echo e($orders->order_number); ?></span></h1>
            </div>
            <div class="d-flex gap-2">
                <button type="button" class="btn btn-sm btn-outline-primary" onclick="alert('Fatura PDF olarak indiriliyor.')">Fatura İndir</button>
            </div>
        </div>
    </div>

    <div class="app-content mt-3">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-8 mb-4">
                    <div class="card shadow-sm border-0 mb-4">
                        <div class="card-header bg-white py-3">
                            <h5 class="card-title mb-0 fs-6 fw-bold">Sipariş Edilen Ürünler</h5>
                        </div>
                        <div class="card-body p-0">
                            <table class="table align-middle mb-0">
                                <thead class="table-light">
                                <tr>
                                    <th class="ps-3">Ürün Adı</th>
                                    <th class="text-center">Adet</th>
                                    <th class="text-end">Birim Fiyat</th>
                                    <th class="text-end pe-3">Toplam</th>
                                </tr>
                                </thead>
                                <?php $__empty_1 = true; $__currentLoopData = $orderbasket->baskets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tbody>
                                <tr>
                                    <td class="ps-3">
                                        <div class="fw-bold"><?php echo e($item->product_name ?? 'Ürün'); ?></div>
                                    </td>
                                    <td class="text-center"><?php echo e($item->product_sum); ?></td>
                                    <td class="text-end"><?php echo e($item->product_price); ?>₺</td>
                                    <td class="text-end pe-3 fw-bold"><?php echo e($item->product_total_price); ?>₺</td>
                                </tr>
                                </tbody>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <?php endif; ?>
                            </table>
                        </div>
                    </div>

                    <div class="card shadow-sm border-0">
                        <div class="card-body">
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Ara Toplam</span>
                                <span class="fw-bold"><?php echo e($orders->order_total_price); ?>₺</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Kargo Ücreti</span>
                                <?php if($toplam >= 2000): ?>
                                <span class="text-success">Ücretsiz Kargo</span>
                                <?php else: ?>
                                    <span class="fw-bold">50₺</span>
                                    <?php endif; ?>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between">
                                <span class="fw-bold fs-6">Genel Toplam</span>
                                <span class="fw-bold fs-5 text-success"><?php echo e($toplam); ?>₺</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 mb-4">
                    <div class="card shadow-sm border-0 mb-3">
                        <div class="card-header bg-white py-3">
                            <h5 class="card-title mb-0 fs-6 fw-bold">Müşteri Bilgileri</h5>
                        </div>
                        <div class="card-body">
                            <!-- Ad Soyad -->
                            <div class="d-flex align-items-center mb-3">
                                <div class="flex-shrink-0 bg-light text-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                                    <i class="bi bi-person-fill fs-6"></i>
                                </div>
                                <div class="ms-3">
                                    <span class="d-block text-muted small lh-1 mb-1">Ad Soyad</span>
                                    <span class="fw-bold text-dark"><?php echo e($orders->order_name); ?></span>
                                </div>
                            </div>

                            <!-- E-posta -->
                            <div class="d-flex align-items-center mb-3">
                                <div class="flex-shrink-0 bg-light text-info rounded-circle d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                                    <i class="bi bi-envelope-fill fs-6"></i>
                                </div>
                                <div class="ms-3">
                                    <span class="d-block text-muted small lh-1 mb-1">E-posta Adresi</span>
                                    <span class="fw-semibold text-dark"><?php echo e($orders->OrderToSiteUser->user_mail ?? 'E-posta yok'); ?></span>
                                </div>
                            </div>

                            <!-- Telefon -->
                            <div class="d-flex align-items-center mb-3">
                                <div class="flex-shrink-0 bg-light text-success rounded-circle d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                                    <i class="bi bi-telephone-fill fs-6"></i>
                                </div>
                                <div class="ms-3">
                                    <span class="d-block text-muted small lh-1 mb-1">Telefon</span>
                                    <span class="fw-semibold text-dark"><?php echo e($orders->order_gsm ?? 'Telefon yok'); ?></span>
                                </div>
                            </div>

                            <!-- Adres -->
                            <div class="d-flex align-items-start">
                                <div class="flex-shrink-0 bg-light text-danger rounded-circle d-flex align-items-center justify-content-center mt-1" style="width: 36px; height: 36px;">
                                    <i class="bi bi-geo-alt-fill fs-6"></i>
                                </div>
                                <div class="ms-3">
                                    <span class="d-block text-muted small lh-1 mb-1">Teslimat Adresi</span>
                                    <span class="text-secondary small d-block" style="line-height: 1.4;"><?php echo e($orders->order_address ?? 'Adres yok'); ?></span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card shadow-sm border-0 mb-3">
                        <div class="card-header bg-white py-3">
                            <h5 class="card-title mb-0 fs-6 fw-bold">Sipariş Durumu</h5>
                        </div>
                        <div class="card-body">
                            <span class="badge bg-warning text-dark"><?php echo e($orders->stateToOrder->state_name ?? 'Beklemede'); ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('adminlte.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/romateknoloji/Herd/e-commerce/resources/views/adminlte/pages/order_detail.blade.php ENDPATH**/ ?>