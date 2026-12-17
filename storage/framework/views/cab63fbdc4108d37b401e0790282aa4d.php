

<?php $__env->startSection('title', 'Sayfa Yönetimi'); ?>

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
            <h1 class="mb-0 fs-4 fw-bold">Gelişmiş Sayfa Yönetimi</h1>
        </div>
    </div>

    <div class="app-content mt-3">
        <div class="container-fluid">
            <div class="row">

                <div class="col-md-5 mb-4">
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-white py-3">
                            <h5 class="card-title mb-0 fs-6 fw-bold" id="pageFormTitle">Yeni Sayfa Ekle</h5>
                        </div>
                        <div class="card-body">
                            <form action="#" method="POST" id="pageForm">
                                <?php echo csrf_field(); ?>

                                <div class="mb-3">
                                    <label class="form-label text-secondary small fw-bold">Sayfa Başlığı</label>
                                    <input type="text" name="page_title" id="page_title" class="form-control" placeholder="Örn: Hakkımızda" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label text-secondary small fw-bold">URL (Slug)</label>
                                    <input type="text" name="page_slug" id="page_slug" class="form-control" placeholder="Örn: hakkimizda" required>
                                </div>

                                <ul class="nav nav-tabs nav-tabs-sm mb-3" id="pageFormTabs" role="tablist">
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link active small py-1 px-2" id="seo-tab" data-bs-toggle="tab" data-bs-target="#seo-pane" type="button" role="tab">SEO Ayarları</button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link small py-1 px-2" id="editor-tab" data-bs-toggle="tab" data-bs-target="#editor-pane" type="button" role="tab">Text Editör</button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link small py-1 px-2" id="code-tab" data-bs-toggle="tab" data-bs-target="#code-pane" type="button" role="tab">Özel Kod (HTML)</button>
                                    </li>
                                </ul>

                                <div class="tab-content" id="pageFormTabsContent">
                                    <div class="tab-pane fade show active" id="seo-pane" role="tabpanel">
                                        <div class="mb-2">
                                            <label class="form-label text-secondary small fw-bold">Meta Başlık (Title)</label>
                                            <input type="text" name="meta_title" id="meta_title" class="form-control form-control-sm" placeholder="SEO Başlığı">
                                        </div>
                                        <div class="mb-2">
                                            <label class="form-label text-secondary small fw-bold">Meta Açıklama (Description)</label>
                                            <textarea name="meta_description" id="meta_description" class="form-control form-control-sm" rows="2" placeholder="Google arama açıklaması..."></textarea>
                                        </div>
                                        <div class="mb-2">
                                            <label class="form-label text-secondary small fw-bold">Meta Anahtar Kelimeler (Keywords)</label>
                                            <input type="text" name="meta_keywords" id="meta_keywords" class="form-control form-control-sm" placeholder="kelime1, kelime2">
                                        </div>
                                    </div>

                                    <div class="tab-pane fade" id="editor-pane" role="tabpanel">
                                        <div class="mb-2">
                                            <label class="form-label text-secondary small fw-bold">Görsel Metin İçeriği</label>
                                            <textarea name="page_content_text" id="page_content_text" class="form-control" rows="6" placeholder="Zengin metin içeriği yazın..."></textarea>
                                        </div>
                                    </div>

                                    <div class="tab-pane fade" id="code-pane" role="tabpanel">
                                        <div class="mb-2">
                                            <label class="form-label text-secondary small fw-bold">HTML / Özel Kod İçeriği</label>
                                            <textarea name="page_content_html" id="page_content_html" class="form-control font-monospace fs-7" rows="6" placeholder="<div>Özel HTML kodlarınız...</div>"></textarea>
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-between mt-3">
                                    <button type="button" class="btn btn-light btn-sm d-none" id="cancelPageEditBtn" onclick="resetPageForm()">İptal</button>
                                    <button type="submit" class="btn btn-primary btn-sm ms-auto" id="pageSubmitBtn">Sayfayı Kaydet</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-md-7 mb-4">
                    <div class="card shadow-sm border-0">
                        <form action="#" method="POST" id="bulkPageDeleteForm" onsubmit="return confirm('Seçilen sayfaları silmek istediğinize emin misiniz?');">
                            <?php echo csrf_field(); ?>
                            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                                <h5 class="card-title mb-0 fs-6 fw-bold">Sistemdeki Sayfalar</h5>
                                <button type="submit" class="btn btn-sm btn-outline-danger d-none" id="btnBulkDeletePages">
                                    Seçilenleri Sil (<span id="selectedPageCount">0</span>)
                                </button>
                            </div>
                            <div class="card-body p-0">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="table-light">
                                    <tr>
                                        <th class="ps-3" style="width: 40px;">
                                            <input type="checkbox" class="form-check-input" id="checkAllPages">
                                        </th>
                                        <th>Sayfa Adı</th>
                                        <th>URL (Slug)</th>
                                        <th>SEO Durumu</th>
                                        <th class="text-end pe-3">İşlemler</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr>
                                        <td class="ps-3">
                                            <input type="checkbox" name="page_secret_ids[]" value="1" class="form-check-input page-select-check">
                                        </td>
                                        <td class="fw-bold">Hakkımızda</td>
                                        <td><code class="text-primary">/hakkimizda</code></td>
                                        <td>
                                            <span class="badge bg-success bg-opacity-10 text-success">SEO Ekli</span>
                                        </td>
                                        <td class="text-end pe-3">
                                            <button type="button" class="btn btn-sm btn-link text-decoration-none text-secondary me-1 p-0">Düzenle</button>
                                            <button type="button" class="btn btn-sm btn-link text-decoration-none text-danger p-0">Sil</button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="ps-3">
                                            <input type="checkbox" name="page_secret_ids[]" value="2" class="form-check-input page-select-check">
                                        </td>
                                        <td class="fw-bold">İletişim</td>
                                        <td><code class="text-primary">/iletisim</code></td>
                                        <td>
                                            <span class="badge bg-secondary bg-opacity-10 text-secondary">Eksik</span>
                                        </td>
                                        <td class="text-end pe-3">
                                            <button type="button" class="btn btn-sm btn-link text-decoration-none text-secondary me-1 p-0">Düzenle</button>
                                            <button type="button" class="btn btn-sm btn-link text-decoration-none text-danger p-0">Sil</button>
                                        </td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const checkAllPages = document.getElementById('checkAllPages');
            const pageChecks = document.querySelectorAll('.page-select-check');
            const btnBulkDeletePages = document.getElementById('btnBulkDeletePages');
            const selectedPageCount = document.getElementById('selectedPageCount');

            function updatePageBulkDeleteState() {
                const checkedCount = document.querySelectorAll('.page-select-check:checked').length;
                selectedPageCount.innerText = checkedCount;
                if (checkedCount > 0) {
                    btnBulkDeletePages.classList.remove('d-none');
                } else {
                    btnBulkDeletePages.classList.add('d-none');
                }
            }

            if(checkAllPages) {
                checkAllPages.addEventListener('change', function() {
                    pageChecks.forEach(cb => cb.checked = this.checked);
                    updatePageBulkDeleteState();
                });
            }

            pageChecks.forEach(cb => {
                cb.addEventListener('change', function() {
                    if(!this.checked && checkAllPages) checkAllPages.checked = false;
                    updatePageBulkDeleteState();
                });
            });
        });
    </script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('adminlte.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\e-commerce\resources\views/adminlte/pages/page_management.blade.php ENDPATH**/ ?>