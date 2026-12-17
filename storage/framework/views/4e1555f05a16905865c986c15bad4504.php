

<?php $__env->startSection('title', 'Sayfa Yetkilendirme'); ?>

<?php $__env->startSection('content'); ?>
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row align-items-center">
                <div class="col-sm-6">
                    <h1 class="mb-0 fs-3">Sayfa Yetkilendirme</h1>
                </div>
                <div class="col-sm-6 text-sm-end">
                    <a class="btn btn-primary btn-sm" href="<?php echo e(route('admin.page.auth.create')); ?>">
                        Yeni Yetkilendirme
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="app-content mt-3">
        <div class="container-fluid">
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th>Sayfa Adı</th>
                                    <th>Rota Bilgisi</th>
                                    <th>Gerekli Yetki</th>
                                    <th>İşlem</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="fw-bold">Stok Silme</td>
                                    <td><code>admin.stock.delete</code></td>
                                    <td><span class="badge bg-warning text-dark">ID: 5 - Stok Yetkisi</span></td>
                                    <td>
                                        <a class="btn btn-outline-primary btn-sm" href="<?php echo e(route('admin.page.auth.edit')); ?>">Düzenle</a>
                                        <a class="btn btn-outline-danger btn-sm" href="#">Sil</a>
                                    </td>
                                </tr>

                                <tr>
                                    <td class="fw-bold">Kullanıcı Listesi</td>
                                    <td><code>admin.users.list</code></td>
                                    <td><span class="badge bg-info">ID: 2 - Okuma Yetkisi</span></td>
                                    <td>
                                        <a class="btn btn-outline-primary btn-sm" href="#">Düzenle</a>
                                        <a class="btn btn-outline-danger btn-sm" href="#">Sil</a>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('adminlte.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\xampp\htdocs\e-commerce\resources\views/adminlte/pages/page_auth.blade.php ENDPATH**/ ?>