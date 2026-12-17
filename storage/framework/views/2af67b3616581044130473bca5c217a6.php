<?php $__env->startSection('title', 'Sayfa Yetkilendirme'); ?>

<?php $__env->startSection('content'); ?>
    <?php if(session('success')): ?>
        <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
            <?php echo e(session('success')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if(session('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
            <?php echo e(session('error')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if($errors->any()): ?>
        <div class="alert alert-danger mb-3">
            <ul class="mb-0 ps-3">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row align-items-center">
                <div class="col-sm-6">
                    <h1 class="mb-0 fs-4">Sayfa Yetkilendirme</h1>
                </div>
                <div class="col-sm-6 text-sm-end">
                    <a href="<?php echo e(route('admin.page.auth.get-all')); ?>" class="btn btn-success btn-sm px-3 shadow-sm">
                        Rotaları Güncelle
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="app-content mt-3">
        <div class="container-fluid">
            <div class="row">

                <div class="col-md-4 mb-4">
                    <div class="card shadow-sm border-0 position-sticky" style="top: 15px;">
                        <div class="card-header bg-white py-3">
                            <h5 class="card-title mb-0 fs-6 fw-bold" id="pageFormTitle">Sayfa Yetkisi Düzenle</h5>
                        </div>
                        <div class="card-body">
                            <div id="routeInfoBox" class="p-2 mb-3 bg-light rounded text-muted small d-none">
                                Seçilen Rota: <code id="selectedRouteName" class="fw-bold text-dark"></code>
                            </div>

                            <form action="" method="POST" id="pageAuthForm">
                                <?php echo csrf_field(); ?>
                                <div class="mb-3">
                                    <label class="form-label text-secondary small fw-bold">Sayfa / İşlem Adı</label>
                                    <input type="text" name="page_name" maxlength="60" id="page_name_input" class="form-control" placeholder="Örn: Stok Silme, Kullanıcı Listesi" required disabled>
                                    <small class="text-muted d-block mt-1 fs-7">Lütfen sağ taraftaki tablodan bir sayfa veya rota seçiniz.</small>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label text-secondary small fw-bold">Gerekli Yetki</label>
                                    <select name="auth_id" id="auth_id_select" class="form-select" required disabled>
                                        <option value="1">Yetki Yok / Herkese Açık</option>
                                        <?php if(isset($perms)): ?>
                                            <?php $__currentLoopData = $perms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $perm): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <option value="<?php echo e($perm->perm_secret_id); ?>"><?php echo e($perm->perm_name); ?></option>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        <?php endif; ?>
                                    </select>
                                </div>

                                <div class="d-flex justify-content-between pt-2">
                                    <button type="button" class="btn btn-light btn-sm d-none" id="cancelPageEditBtn" onclick="resetPageForm()">İptal</button>
                                    <button type="submit" class="btn btn-primary btn-sm ms-auto" id="pageSubmitBtn" disabled>Güncelle</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-md-8 mb-4">
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-white py-3">
                            <h5 class="card-title mb-0 fs-6 fw-bold">Rota ve Sayfa Listesi</h5>
                        </div>

                        <div class="p-3 border-bottom bg-light">
                            <input type="text" id="routeSearch" class="form-control form-control-sm" placeholder="Rota, sayfa adı veya yetki adı ile ara...">
                        </div>

                        <div class="card-body p-0">
                            <div class="table-responsive" style="max-height: 520px; overflow-y: auto;">
                                <table class="table table-hover align-middle mb-0" id="pageAuthTable">
                                    <thead class="table-light sticky-top shadow-sm" style="z-index: 1;">
                                    <tr>
                                        <th class="ps-3">Rota Bilgisi</th>
                                        <th>Sayfa Adı</th>
                                        <th>Gerekli Yetki</th>
                                        <th class="text-end pe-3">İşlem</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?php $__empty_1 = true; $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $route): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                        <?php $__empty_2 = true; $__currentLoopData = $route->pages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_2 = false; ?>
                                            <tr class="page-row">
                                                <td class="ps-3"><code><?php echo e($route->route_name); ?></code></td>
                                                <td class="fw-bold page-name-cell"><?php echo e($page->page_name ?? 'Sayfa İsmi Eklenmemiş'); ?></td>
                                                <td class="perm-name-cell">
                                                    <span class="badge <?php echo e($page->perms ? 'bg-light text-dark border-0' : 'bg-secondary'); ?> fw-normal px-2 py-1">
                                                        <?php echo e($page->perms->perm_name ?? 'Yetki Yok'); ?>

                                                    </span>
                                                </td>
                                                <td class="text-end pe-3">
                                                    <button type="button" class="btn btn-sm btn-link text-decoration-none text-secondary"
                                                            onclick="editPageAuth('<?php echo e($page->page_secret_id); ?>', '<?php echo e($route->route_name); ?>', '<?php echo e($page->page_name ?? ''); ?>', '<?php echo e($page->auth_id ?? 1); ?>', '<?php echo e(route('admin.page.auth.edited', $page->page_secret_id)); ?>')">
                                                        Düzenle
                                                    </button>
                                                </td>
                                            </tr>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_2): ?>
                                            <tr class="page-row">
                                                <td class="ps-3"><code><?php echo e($route->route_name); ?></code></td>
                                                <td class="text-muted small fst-italic page-name-cell">Sayfa Eşleştirilmemiş</td>
                                                <td class="perm-name-cell"><span class="badge bg-secondary fw-normal px-2 py-1">Yetki Yok</span></td>
                                                <td class="text-end pe-3">
                                                    <a href="#" class="text-decoration-none text-muted small fst-italic">
                                                        İşlem Yapılamaz
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php endif; ?>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                        <tr>
                                            <td colspan="4" class="text-center py-4 text-muted">Sistemde kayıtlı hiçbir rota bulunamadı.</td>
                                        </tr>
                                    <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const routeSearch = document.getElementById('routeSearch');
            if(routeSearch) {
                routeSearch.addEventListener('keyup', function() {
                    const filter = this.value.toLowerCase();
                    document.querySelectorAll('#pageAuthTable .page-row').forEach(row => {
                        const content = row.textContent.toLowerCase();
                        row.style.display = content.includes(filter) ? '' : 'none';
                    });
                });
            }
        });

        function editPageAuth(pageSecretId, routeName, pageName, authId, updateUrl) {
            document.getElementById('pageFormTitle').innerText = 'Sayfa Yetkisi Düzenle';
            document.getElementById('selectedRouteName').innerText = routeName;
            document.getElementById('routeInfoBox').classList.remove('d-none');

            const pageNameInput = document.getElementById('page_name_input');
            const authIdSelect = document.getElementById('auth_id_select');
            const submitBtn = document.getElementById('pageSubmitBtn');

            pageNameInput.removeAttribute('disabled');
            authIdSelect.removeAttribute('disabled');
            submitBtn.removeAttribute('disabled');

            pageNameInput.value = pageName;
            authIdSelect.value = authId;

            const form = document.getElementById('pageAuthForm');
            if(updateUrl) form.action = updateUrl;

            document.getElementById('cancelPageEditBtn').classList.remove('d-none');
        }

        function resetPageForm() {
            document.getElementById('pageFormTitle').innerText = 'Sayfa Yetkisi Düzenle';
            document.getElementById('routeInfoBox').classList.add('d-none');

            const pageNameInput = document.getElementById('page_name_input');
            const authIdSelect = document.getElementById('auth_id_select');
            const submitBtn = document.getElementById('pageSubmitBtn');

            pageNameInput.value = '';
            authIdSelect.value = '1';

            pageNameInput.setAttribute('disabled', 'disabled');
            authIdSelect.setAttribute('disabled', 'disabled');
            submitBtn.setAttribute('disabled', 'disabled');

            const form = document.getElementById('pageAuthForm');
            form.action = '';

            document.getElementById('cancelPageEditBtn').classList.add('d-none');
        }
    </script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('adminlte.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/romateknoloji/Herd/e-commerce/resources/views/adminlte/pages/page_auth.blade.php ENDPATH**/ ?>