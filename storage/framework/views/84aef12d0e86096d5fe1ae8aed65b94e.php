<?php $__env->startSection('title', 'Sipariş ve Satış Yönetimi'); ?>

<?php $__env->startSection('content'); ?>
    <?php if(session('success')): ?>
        <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
            <span><?php echo e(session('success')); ?></span>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="app-content-header">
        <div class="container-fluid">
            <h1 class="mb-0 fs-4">Sipariş ve Satış Yönetimi</h1>
        </div>
    </div>

    <div class="app-content mt-3">
        <div class="container-fluid">
            <ul class="nav nav-tabs mb-3" id="orderTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="orders-tab" data-bs-toggle="tab" data-bs-target="#orders-content" type="button" role="tab">1. Siparişler</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="returns-tab" data-bs-toggle="tab" data-bs-target="#returns-content" type="button" role="tab">2. İade ve Değişim Talepleri</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link text-primary" id="shipping-tab" data-bs-toggle="tab" data-bs-target="#shipping-content" type="button" role="tab">3. Kargo ve Sevkiyat</button>
                </li>
            </ul>

            <div class="tab-content" id="orderTabsContent">
                <div class="tab-pane fade show active" id="orders-content" role="tabpanel">
                    <div class="card shadow-sm border-0 mb-4">
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <input type="text" id="orderSearchInput" class="form-control form-control-sm" placeholder="Sipariş No, Müşteri Adı veya E-posta ara...">
                                </div>
                                <div class="col-md-3">
                                    <select id="orderStatusFilter" class="form-select form-select-sm">
                                        <option value="">Tüm Durumlar</option>
                                        <option value="Beklemede">Beklemede</option>
                                        <option value="Onaylandı">Onaylandı</option>
                                        <option value="Kargoda">Kargoda</option>
                                        <option value="Tamamlandı">Tamamlandı</option>
                                        <option value="İptal">İptal</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <input type="date" id="orderDateFilter" class="form-control form-control-sm">
                                </div>
                                <div class="col-md-2 d-flex gap-2">
                                    <button type="button" class="btn btn-sm btn-primary w-100">Filtrele</button>
                                    <button type="button" class="btn btn-sm btn-light">Sıfırla</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                            <h5 class="card-title mb-0 fs-6 fw-bold">Gelen Sipariş Listesi</h5>
                            <button type="button" class="btn btn-sm btn-outline-secondary">Seçilenleri Dışa Aktar (Excel)</button>
                        </div>
                        <div class="card-body p-0">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                <tr>
                                    <th class="ps-3" style="width: 40px;"><input type="checkbox" class="form-check-input"></th>
                                    <th>Sipariş No</th>
                                    <th>Müşteri</th>
                                    <th>Tarih</th>
                                    <th>Tutar</th>
                                    <th class="text-center">Sipariş Durumu</th>
                                    <th class="text-end pe-3">İşlemler</th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $orderdata; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <tr>
                                        <td class="ps-3"><input type="checkbox" class="form-check-input"></td>
                                        <td><span class="fw-bold font-monospace"><?php echo e($data->order_number); ?></span></td>
                                        <td>
                                            <div><?php echo e($data->order_name); ?></div>
                                            <small class="text-muted"><?php echo e($data->OrderToSiteUser->user_mail ?? 'Bulunamadı'); ?></small>
                                        </td>
                                        <td><?php echo e($data->created_at); ?></td>
                                        <td class="fw-bold text-success"><?php echo e($data->order_total_price); ?>₺</td>
                                        <td class="text-center">
                                            <span class="badge bg-warning text-dark"><?php echo e($data->stateToOrder->state_name ?? 'Beklemede'); ?></span>
                                        </td>
                                        <td class="text-end pe-3">
                                            <div class="dropdown">
                                                <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                    İşlem Seç
                                                </button>
                                                <div class="dropdown-menu dropdown-menu-end shadow-sm border-0 p-3" style="width: 250px;">
                                                    <form action="<?php echo e(route('admin.order.update-status')); ?>" method="POST">
                                                        <?php echo csrf_field(); ?>
                                                        <input type="hidden" name="order_number" value="<?php echo e($data->order_number); ?>">
                                                        <div class="mb-2">
                                                            <label class="form-label small fw-bold text-secondary mb-1">Durum Güncelle</label>
                                                            <select name="status" class="form-select form-select-sm mb-2" required>
                                                                <option value="" selected disabled>Durum Seç</option>
                                                                <?php $__currentLoopData = $states; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $state): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                    <option value="<?php echo e($state->state_id); ?>"><?php echo e($state->state_name); ?></option>
                                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                            </select>
                                                            <button type="submit" class="btn btn-sm btn-success w-100">Güncellemeyi Kaydet</button>
                                                        </div>
                                                    </form>

                                                    <div class="dropdown-divider"></div>

                                                    <a href="<?php echo e(route('admin.order.details',$data->order_secret_id)); ?>" class="btn btn-sm btn-primary w-100">
                                                        <i class="bi bi-eye me-1"></i> Sipariş Detayı
                                                    </a>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr>
                                        <td colspan="7" class="text-center py-4 text-muted">Kayıtlı sipariş bulunamadı.</td>
                                    </tr>
                                <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="tab-pane fade" id="returns-content" role="tabpanel">
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-white py-3">
                            <h5 class="card-title mb-0 fs-6 fw-bold">Müşteri İade ve Değişim Talepleri</h5>
                        </div>
                        <div class="card-body p-0">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                <tr>
                                    <th class="ps-3">Talep ID</th>
                                    <th>Sipariş No</th>
                                    <th>Müşteri</th>
                                    <th>İşlem Türü</th>
                                    <th>Gerekçe / Açıklama</th>
                                    <th class="text-center">Durum</th>
                                    <th class="text-end pe-3">İşlemler</th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $returns; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td class="ps-3 fw-bold font-monospace"><?php echo e($item->return_number); ?></td>
                                    <td><?php echo e($item->returnToBasket->order_number); ?></td>
                                    <td><?php echo e($item->returnToBasket->basketsToOrder->order_name); ?></td>
                                    <td><span class="badge bg-secondary"><?php echo e($item->RetOrderToReturn->type_name); ?></span></td>
                                    <td><?php echo e($item->return_description); ?></td>
                                    <td class="text-center">
                                        <?php if($item->RetOrderToState->state_id == 1): ?>
                                        <span class="badge bg-warning text-dark">Onay Bekliyor</span>
                                        <?php elseif($item->RetOrderToState->state_id == 1): ?>
                                            <span class="badge bg-success text-white">Onaylandı</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger text-white">Reddedildi</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end pe-3">
                                        <div class="dropdown">
                                            <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                İşlem Seç
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                                                <li>
                                                    <a class="dropdown-item" href="<?php echo e(route('admin.return.details',$item->return_secret_id)); ?>">
                                                        <i class="bi bi-eye text-primary me-2"></i> Detay Gör
                                                    </a>
                                                </li>
                                                <li><hr class="dropdown-divider"></li>
                                                <li>
                                                    <form action="<?php echo e(route('admin.return.accept')); ?>" method="POST">
                                                        <?php echo csrf_field(); ?>
                                                        <input type="hidden" name="return_secret_id" value="<?php echo e($item->return_secret_id); ?>">
                                                        <button type="submit" class="dropdown-item text-success">
                                                            <i class="bi bi-check-circle me-2"></i> Talebi Onayla
                                                        </button>
                                                    </form>
                                                </li>
                                                <li>
                                                    <form action="<?php echo e(route('admin.return.reject')); ?>" method="POST">
                                                        <?php echo csrf_field(); ?>
                                                        <input type="hidden" name="return_secret_id" value="<?php echo e($item->return_secret_id); ?>">
                                                        <button type="submit" class="dropdown-item text-danger">
                                                            <i class="bi bi-x-circle me-2"></i> Talebi Reddet
                                                        </button>
                                                    </form>
                                                </li>
                                            </ul>
                                        </div>
                                    </td>
                                </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr>
                                        <td colspan="7" class="text-center py-4 text-muted">Kayıtlı talep bulunamadı.</td>
                                    </tr>
                                <?php endif; ?>

                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="tab-pane fade" id="shipping-content" role="tabpanel">
                    <div class="row">
                        <div class="col-md-5 mb-4">
                            <div class="card shadow-sm border-0 h-100">
                                <div class="card-header bg-white py-3">
                                    <h5 class="card-title mb-0 fs-6 fw-bold">Kargo Takip Numarası Girişi</h5>
                                </div>
                                <div class="card-body">
                                    <form>
                                        <div class="mb-3">
                                            <label class="form-label text-secondary small fw-bold">Sipariş Seçin / No</label>
                                            <select class="form-select" required>
                                                <option value="">Sipariş Seçiniz</option>
                                                <option value="#SIP-2026-001">#SIP-2026-001 - Ahmet Yılmaz</option>
                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label text-secondary small fw-bold">Kargo Firması</label>
                                            <select class="form-select" required>
                                                <option value="Aras">Aras Kargo</option>
                                                <option value="Yurtiçi">Yurtiçi Kargo</option>
                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label text-secondary small fw-bold">Takip Numarası</label>
                                            <input type="text" class="form-control" placeholder="Örn: TR1234567890" required>
                                        </div>
                                        <div class="text-end">
                                            <button type="submit" class="btn btn-primary btn-sm px-4">Takip No Kaydet & Kargoya Ver</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-7 mb-4">
                            <div class="card shadow-sm border-0 h-100">
                                <div class="card-header bg-white py-3">
                                    <h5 class="card-title mb-0 fs-6 fw-bold">Toplu Barkod & Kargo Etiketi Oluştur</h5>
                                </div>
                                <div class="card-body">
                                    <p class="text-muted small">Sevkiyatı onaylanmış ve kargoya verilmeyi bekleyen siparişler için toplu etiket çıktısı alabilirsiniz.</p>
                                    <div class="d-flex gap-2 justify-content-end">
                                        <button type="button" class="btn btn-outline-secondary btn-sm">Toplu Barkod İndir (PDF)</button>
                                        <button type="button" class="btn btn-primary btn-sm">Etiket Yazdır</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('adminlte.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/romateknoloji/Herd/e-commerce/resources/views/adminlte/pages/orders.blade.php ENDPATH**/ ?>