<?php $__env->startSection('title', 'Slider Yönetimi'); ?>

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
            <h1 class="mb-0 fs-4 fw-bold">Slider Yönetimi</h1>
        </div>
    </div>

    <div class="app-content mt-3">
        <div class="container-fluid">
            <div class="row">

                <div class="col-md-4 mb-4">
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-white py-3">
                            <h5 class="card-title mb-0 fs-6 fw-bold" id="sliderFormTitle">Yeni Slider Ekle</h5>
                        </div>
                        <div class="card-body">
                            <form action="<?php echo e(route('admin.sliders.created')); ?>" method="POST" enctype="multipart/form-data" id="sliderForm">
                                <?php echo csrf_field(); ?>
                                <div class="mb-3">
                                    <label class="form-label text-secondary small fw-bold">Slider Görseli</label>
                                    <input class="form-control" type="file" name="slider_photo" value="<?php echo e(old('slider_photo')); ?>" id="slider_photo_input">
                                    <small class="text-muted" id="photoHelp">Önerilen boyut: 1920x600px</small>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label text-secondary small fw-bold">Başlık</label>
                                    <input class="form-control" type="text" value="<?php echo e(old('slider_title')); ?>" maxlength="100" name="slider_title" id="slider_title_input" placeholder="Slider başlığı giriniz" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label text-secondary small fw-bold">Açıklama</label>
                                    <textarea class="form-control"  name="slider_description" id="slider_desc_input" rows="2" placeholder="Slider açıklaması giriniz" required><?php echo e(old('slider_description')); ?></textarea>
                                </div>

                                <div class="d-flex justify-content-between">
                                    <button type="button" class="btn btn-light btn-sm d-none" id="cancelSliderEditBtn" onclick="resetSliderForm()">İptal</button>
                                    <button type="submit" class="btn btn-primary btn-sm ms-auto" id="sliderSubmitBtn">Kaydet</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-md-8 mb-4">
                    <div class="card shadow-sm border-0">
                        <form action="<?php echo e(route('admin.sliders.bulkDelete')); ?>" method="POST" id="bulkSliderDeleteForm" onsubmit="return confirm('Seçilen sliderları silmek istediğinize emin misiniz?');">
                            <?php echo csrf_field(); ?>
                            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                                <h5 class="card-title mb-0 fs-6 fw-bold">Mevcut Sliderlar</h5>
                                <button type="submit" class="btn btn-sm btn-outline-danger d-none" id="btnBulkDeleteSliders">
                                    Seçilenleri Sil (<span id="selectedSliderCount">0</span>)
                                </button>
                            </div>
                            <div class="card-body p-0">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="table-light">
                                    <tr>
                                        <th class="ps-3" style="width: 40px;">
                                            <input type="checkbox" class="form-check-input" id="checkAllSliders">
                                        </th>
                                        <th style="width: 100px;">Önizleme</th>
                                        <th>Başlık & Açıklama</th>
                                        <th class="text-end pe-3" style="width: 130px;">İşlemler</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?php if(isset($slider)): ?>
                                        <?php $__empty_1 = true; $__currentLoopData = $slider; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $slide): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                            <tr>
                                                <td class="ps-3">
                                                    <input type="checkbox" name="slider_secret_ids[]" value="<?php echo e($slide->slider_secret_id); ?>" class="form-check-input slider-select-check">
                                                </td>
                                                <td class="py-2">
                                                    <img src="<?php echo e(asset('uploads/slider/' . $slide->slider_photo)); ?>" alt="" class="rounded shadow-sm" width="80" height="auto">
                                                </td>
                                                <td>
                                                    <span class="fw-bold d-block"><?php echo e($slide->slider_title); ?></span>
                                                    <small class="text-muted text-truncate d-block" style="max-width: 250px;"><?php echo e($slide->slider_description); ?></small>
                                                </td>
                                                <td class="text-end pe-3">
                                                    <button type="button" class="btn btn-sm btn-link text-decoration-none text-secondary me-1 p-0"
                                                            onclick="editSlider('<?php echo e($slide->slider_secret_id); ?>', '<?php echo e(addslashes($slide->slider_title)); ?>', '<?php echo e(addslashes($slide->slider_description)); ?>', '<?php echo e(route('admin.sliders.editing', $slide->slider_secret_id)); ?>')">
                                                        Düzenle
                                                    </button>
                                                    <button type="button" class="btn btn-sm btn-link text-decoration-none text-danger p-0" onclick="deleteSingleSlider('<?php echo e(route('admin.sliders.delete', $slide->slider_secret_id)); ?>')">
                                                        Sil
                                                    </button>
                                                </td>
                                            </tr>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                            <tr>
                                                <td colspan="4" class="text-center py-4 text-muted">Kayıtlı slider bulunamadı.</td>
                                            </tr>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <form id="singleDeleteForm" method="GET" style="display: none;"></form>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const checkAllSliders = document.getElementById('checkAllSliders');
            const sliderChecks = document.querySelectorAll('.slider-select-check');
            const btnBulkDeleteSliders = document.getElementById('btnBulkDeleteSliders');
            const selectedSliderCount = document.getElementById('selectedSliderCount');

            function updateSliderBulkDeleteState() {
                const checkedCount = document.querySelectorAll('.slider-select-check:checked').length;
                selectedSliderCount.innerText = checkedCount;
                if (checkedCount > 0) {
                    btnBulkDeleteSliders.classList.remove('d-none');
                } else {
                    btnBulkDeleteSliders.classList.add('d-none');
                }
            }

            if(checkAllSliders) {
                checkAllSliders.addEventListener('change', function() {
                    sliderChecks.forEach(cb => cb.checked = this.checked);
                    updateSliderBulkDeleteState();
                });
            }

            sliderChecks.forEach(cb => {
                cb.addEventListener('change', function() {
                    if(!this.checked && checkAllSliders) checkAllSliders.checked = false;
                    updateSliderBulkDeleteState();
                });
            });
        });

        function deleteSingleSlider(url) {
            if(confirm('Bu sliderı silmek istediğinize emin misiniz?')) {
                const form = document.getElementById('singleDeleteForm');
                form.action = url;
                form.submit();
            }
        }

        function editSlider(secretId, title, description, updateUrl) {
            document.getElementById('sliderFormTitle').innerText = 'Sliderı Düzenle';
            document.getElementById('slider_title_input').value = title;
            document.getElementById('slider_desc_input').value = description;

            const photoInput = document.getElementById('slider_photo_input');
            photoInput.removeAttribute('required');
            document.getElementById('photoHelp').innerText = 'Fotoğrafı değiştirmek istemiyorsanız boş bırakın.';

            const form = document.getElementById('sliderForm');
            if(updateUrl) form.action = updateUrl;

            document.getElementById('sliderSubmitBtn').innerText = 'Güncelle';
            document.getElementById('cancelSliderEditBtn').classList.remove('d-none');

            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        function resetSliderForm() {
            document.getElementById('sliderFormTitle').innerText = 'Yeni Slider Ekle';
            document.getElementById('slider_title_input').value = '';
            document.getElementById('slider_desc_input').value = '';

            const photoInput = document.getElementById('slider_photo_input');
            photoInput.setAttribute('required', 'required');
            document.getElementById('photoHelp').innerText = 'Önerilen boyut: 1920x600px';

            const form = document.getElementById('sliderForm');
            form.action = "<?php echo e(route('admin.sliders.created')); ?>";

            document.getElementById('sliderSubmitBtn').innerText = 'Kaydet';
            document.getElementById('cancelSliderEditBtn').classList.add('d-none');
        }
    </script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('adminlte.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/romateknoloji/Herd/e-commerce/resources/views/adminlte/pages/sliders.blade.php ENDPATH**/ ?>