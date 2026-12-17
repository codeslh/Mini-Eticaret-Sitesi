<?php $__env->startSection('title', 'Ürün Yönetimi'); ?>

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
            <h1 class="mb-0 fs-4">Ürün Yönetimi</h1>
        </div>
    </div>

    <div class="app-content mt-3">
        <div class="container-fluid">
            <div class="row">

                <div class="col-md-4 mb-4">
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-white py-3">
                            <h5 class="card-title mb-0 fs-6 fw-bold" id="productFormTitle">Yeni Ürün</h5>
                        </div>
                        <div class="card-body">
                            <form action="<?php echo e(route('admin.products.creating')); ?>" method="POST"
                                enctype="multipart/form-data" id="productForm">
                                <?php echo csrf_field(); ?>
                                <div class="mb-3">
                                    <label class="form-label text-secondary small fw-bold">Ürün Adı</label>
                                    <input type="text" name="product_name" value="<?php echo e(old('product_name')); ?>"
                                        maxlength="255" id="product_name_input" class="form-control" placeholder="Ürün Adı"
                                        required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label text-secondary small fw-bold">Kategori</label>
                                    <select class="form-select" name="product_type" id="product_type_select" required>
                                        <option value="">Kategori Seçiniz...</option>
                                        <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($category->category_id); ?>" <?php echo e(old('product_type') == $category->category_id ? 'selected' : ''); ?>>
                                                <?php echo e($category->category_name); ?>

                                            </option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label text-secondary small fw-bold">Fiyat</label>
                                    <input class="form-control" value="<?php echo e(old('product_price')); ?>" name="product_price"
                                        id="product_price_input" type="text" placeholder="₺999" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label text-secondary small fw-bold">Fotoğraf</label>
                                    <input type="file" name="product_photo" value="<?php echo e(old('product_photo')); ?>" class="form-control"
                                        accept="image/jpeg,image/png">
                                    <div class="form-text">Lütfen bir resim dosyası seçin (JPG, PNG). Yeni foto seçilmezse
                                        eski kalır.</div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label text-secondary small fw-bold">Açıklama</label>
                                    <textarea class="form-control" name="product_description" id="product_description_input" rows="3"
                                        placeholder="Ürün açıklaması"><?php echo e(old('product_description')); ?></textarea>
                                </div>

                                <hr>

                                <div class="mb-3">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <label class="form-label text-secondary small fw-bold mb-0">Varyasyonlar ve
                                            Stoklar</label>
                                    </div>

                                    <div class="row g-2 mb-3">
                                        <div class="col-md-8">
                                            <select id="variationTypeSelect" class="form-select form-select-sm"
                                                onchange="loadVariationsByType()">
                                                <option value="" selected disabled>Varyasyon Kategorisi Seçin...
                                                </option>
                                                <option value="1">Harf Bazlı Standart Bedenler</option>
                                                <option value="2">Sayısal ve Ölçü Bazlı Bedenler</option>
                                                <option value="3">Bölgesel ve Ülke Bazlı Beden Sistemleri</option>
                                                <option value="4">Vücut Yapısı ve Özel Tip Bedenleri</option>
                                                <option value="5">Ayakkabı Beden Sistemleri</option>
                                            </select>
                                        </div>
                                        <div class="col-md-4">
                                            <button type="button" class="btn btn-outline-primary btn-sm w-100"
                                                onclick="addSelectedVariations()">
                                                <i class="bi bi-plus-lg"></i> Seçilenleri Ekle
                                            </button>
                                        </div>
                                    </div>

                                    <div id="variationOptionsContainer" class="border rounded p-3 bg-light mb-3"
                                        style="display: none;">
                                        <span class="d-block small fw-bold text-dark mb-2">Eklemek İstediklerinizi
                                            İşaretleyin:</span>
                                        <div id="checkboxList" class="row g-2">
                                        </div>
                                    </div>

                                    <div class="table-responsive">
                                        <table class="table table-bordered table-sm align-middle"
                                            id="selectedVariationsTable" style="display: none;">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>Varyasyon</th>
                                                    <th style="width: 150px;">Stok Adedi</th>
                                                    <th style="width: 50px;" class="text-center">İşlem</th>
                                                </tr>
                                            </thead>
                                            <tbody id="variationContainer">
                                            </tbody>
                                        </table>
                                    </div>

                                    <small class="text-muted d-block mt-1 fs-7">Kategori seçip varyasyonları işaretledikten
                                        sonra ekleyin ve stok miktarlarını girin.</small>
                                </div>

                                <script>
                                    const allVariations = <?php echo json_encode($variations, 15, 512) ?>;

                                    function loadVariationsByType() {
                                        const typeId = document.getElementById('variationTypeSelect').value;
                                        const container = document.getElementById('checkboxList');
                                        const wrapper = document.getElementById('variationOptionsContainer');

                                        container.innerHTML = '';

                                        if (allVariations[typeId]) {
                                            wrapper.style.display = 'block';
                                            allVariations[typeId].forEach(item => {
                                                container.innerHTML += `
                    <div class="col-md-3 col-6">
                        <div class="form-check">
                            <input class="form-check-input variation-checkbox" type="checkbox" value="${item.variation_id}" data-value="${item.variation_value}" id="var_${item.variation_id}">
                            <label class="form-check-label small" for="var_${item.variation_id}">${item.variation_value}</label>
                        </div>
                    </div>
                `;
                                            });
                                        }
                                    }

                                    function addSelectedVariations() {
                                        const checkboxes = document.querySelectorAll('.variation-checkbox:checked');
                                        const tableBody = document.getElementById('variationContainer');
                                        const tableElement = document.getElementById('selectedVariationsTable');

                                        if (checkboxes.length > 0) {
                                            tableElement.style.display = 'table';
                                        }

                                        checkboxes.forEach(cb => {
                                            const varId = cb.value;
                                            const varValue = cb.getAttribute('data-value');

                                            if (document.getElementById(`row_${varId}`)) return;

                                            tableBody.innerHTML += `
                <tr id="row_${varId}">
                    <td>
                        <input type="hidden" name="variations[${varId}][id]" value="${varId}">
                        <span class="fw-semibold">${varValue}</span>
                    </td>
                    <td>
                        <input type="number" name="variations[${varId}][stock]" class="form-control form-control-sm" placeholder="Stok" min="0" required>
                    </td>
                    <td class="text-center">
                        <button type="button" class="btn btn-outline-danger btn-sm border-0" onclick="removeRow(${varId})">
                            <i class="bi bi-trash"></i>
                        </button>
                    </td>
                </tr>
            `;
                                        });

                                        document.getElementById('variationOptionsContainer').style.display = 'none';
                                        document.getElementById('variationTypeSelect').value = '';
                                    }

                                    function removeRow(id) {
                                        document.getElementById(`row_${id}`).remove();
                                        const tableBody = document.getElementById('variationContainer');
                                        if (tableBody.children.length === 0) {
                                            document.getElementById('selectedVariationsTable').style.display = 'none';
                                        }
                                    }
                                </script>

                                <div class="d-flex justify-content-between pt-2">
                                    <button type="button" class="btn btn-light btn-sm d-none" id="cancelProductEditBtn"
                                        onclick="resetProductForm()">İptal</button>
                                    <button type="submit" class="btn btn-primary btn-sm ms-auto"
                                        id="productSubmitBtn">Kaydet</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-md-8 mb-4">
                    <div class="card shadow-sm border-0">
                        <form action="<?php echo e(route('admin.products.bulkDelete')); ?>" method="POST"
                            id="bulkProductDeleteForm">
                            <?php echo csrf_field(); ?>
                            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                                <h5 class="card-title mb-0 fs-6 fw-bold">Ürün Listesi</h5>
                                <button type="submit" class="btn btn-sm btn-outline-danger d-none"
                                    id="btnBulkDeleteProducts"
                                    onclick="return confirm('Seçilen ürünleri silmek istediğinize emin misiniz?');">
                                    Seçilenleri Sil (<span id="selectedProductCount">0</span>)
                                </button>
                            </div>

                            <div class="p-3 border-bottom bg-light">
                                <input type="text" id="productSearch" class="form-control form-control-sm"
                                    placeholder="Ürün adı veya kategori ile anlık ara...">
                            </div>

                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-hover align-middle mb-0" id="productTable">
                                        <thead class="table-light">
                                            <tr>
                                                <th class="ps-3" style="width: 40px;">
                                                    <input type="checkbox" class="form-check-input"
                                                        id="checkAllProducts">
                                                </th>
                                                <th>Fotoğraf</th>
                                                <th>Ürün Adı & Kategori</th>
                                                <th>Varyasyonlar & Stoklar</th>
                                                <th>Toplam Stok</th>
                                                <th class="text-end pe-3">İşlem</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                                <?php
                                                    $toplamStok = $product->variations->sum(
                                                        fn($v) => $v->stock->sum('adet'),
                                                    );
                                                ?>
                                                <tr class="product-row">
                                                    <td class="ps-3">
                                                        <input type="checkbox" name="product_secret_ids[]"
                                                            value="<?php echo e($product->product_secret_id); ?>"
                                                            class="form-check-input product-select-check">
                                                    </td>
                                                    <td>
                                                        <img src="<?php echo e(asset($product->product_image)); ?>"
                                                            class="img-thumbnail" width="50" height="auto">
                                                    </td>
                                                    <td>
                                                        <div class="fw-bold product-name-cell">
                                                            <?php echo e($product->product_name); ?></div>
                                                        <small
                                                            class="text-muted product-category-cell"><?php echo e($product->category->category_name ?? '-'); ?></small>
                                                    </td>
                                                    <td>
                                                        <?php $__empty_2 = true; $__currentLoopData = $product->variations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $variation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_2 = false; ?>
                                                            <div class="mb-1">
                                                                <span
                                                                    class="badge bg-info"><?php echo e($variation->variation_value); ?></span>
                                                                <span class="badge bg-light text-dark border">Stok:
                                                                    <?php echo e($variation->stock->sum('adet')); ?></span>
                                                            </div>
                                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_2): ?>
                                                            <span class="text-muted small">Varyasyon yok</span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td>
                                                        <?php if($toplamStok == 0): ?>
                                                            <span class="badge text-bg-danger">Stok Yok</span>
                                                        <?php elseif($toplamStok < 50): ?>
                                                            <span class="badge text-bg-warning">Azaldı
                                                                (<?php echo e($toplamStok); ?>)
                                                            </span>
                                                        <?php else: ?>
                                                            <span class="badge text-bg-success"><?php echo e($toplamStok); ?></span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td class="text-end pe-3">
                                                        <button type="button"
                                                            class="btn btn-outline-secondary btn-sm me-1"
                                                            onclick="editProduct(
    '<?php echo e($product->product_secret_id); ?>',
    <?php echo e(json_encode($product->product_name)); ?>,
    '<?php echo e($product->category_id); ?>',
    '<?php echo e($product->product_price); ?>',
    <?php echo e(json_encode($product->product_description)); ?>,
    '<?php echo e(route('admin.products.editing', $product->product_secret_id)); ?>',
    <?php echo e(json_encode(
        $product->variations->map(
            fn($v) => [
                'id' => $v->variation_id,
                'value' => $v->variation_value,
                'adet' => $v->stock->sum('adet'),
            ],
        ),
    )); ?>)">
                                                            Düzenle
                                                        </button>
                                                        <button type="button" class="btn btn-outline-danger btn-sm"
                                                            onclick="deleteSingleProduct('<?php echo e(route('admin.products.delete', $product->product_secret_id)); ?>')">
                                                            Sil
                                                        </button>
                                                    </td>
                                                </tr>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                                <tr>
                                                    <td colspan="6" class="text-center py-4 text-muted">Kayıtlı ürün
                                                        bulunamadı.</td>
                                                </tr>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <form id="singleProductDeleteForm" method="POST" style="display: none;">
        <?php echo csrf_field(); ?>
    </form>

    <script>
        function addVariationRowDirect(id, value, adet) {
            const container = document.getElementById('variationContainer');
            const tableElement = document.getElementById('selectedVariationsTable');
            if (!container) return;

            tableElement.style.display = 'table';

            if (document.getElementById(`row_${id}`)) return;

            container.innerHTML += `
                <tr id="row_${id}">
                    <td>
                        <input type="hidden" name="variations[${id}][id]" value="${id}">
                        <span class="fw-semibold">${value}</span>
                    </td>
                    <td>
                        <input type="number" name="variations[${id}][stock]" class="form-control form-control-sm" placeholder="Stok" value="${adet}" min="0" required>
                    </td>
                    <td class="text-center">
                        <button type="button" class="btn btn-outline-danger btn-sm border-0" onclick="removeRow(${id})">
                            <i class="bi bi-trash"></i>
                        </button>
                    </td>
                </tr>
            `;
        }

        document.addEventListener('DOMContentLoaded', function() {
            const productSearch = document.getElementById('productSearch');
            if (productSearch) {
                productSearch.addEventListener('keyup', function() {
                    const filter = this.value.toLowerCase();
                    document.querySelectorAll('#productTable .product-row').forEach(row => {
                        const name = row.querySelector('.product-name-cell').textContent
                            .toLowerCase();
                        const category = row.querySelector('.product-category-cell').textContent
                            .toLowerCase();
                        row.style.display = (name.includes(filter) || category.includes(filter)) ?
                            '' : 'none';
                    });
                });
            }

            const checkAllProducts = document.getElementById('checkAllProducts');
            const btnBulkDeleteProducts = document.getElementById('btnBulkDeleteProducts');
            const selectedProductCount = document.getElementById('selectedProductCount');

            function updateProductBulkDeleteState() {
                const checkedCount = document.querySelectorAll('.product-select-check:checked').length;
                if (selectedProductCount) selectedProductCount.innerText = checkedCount;
                if (btnBulkDeleteProducts) {
                    if (checkedCount > 0) {
                        btnBulkDeleteProducts.classList.remove('d-none');
                    } else {
                        btnBulkDeleteProducts.classList.add('d-none');
                    }
                }
            }

            if (checkAllProducts) {
                checkAllProducts.addEventListener('change', function() {
                    document.querySelectorAll('.product-select-check').forEach(cb => cb.checked = this
                        .checked);
                    updateProductBulkDeleteState();
                });
            }

            document.addEventListener('change', function(e) {
                if (e.target && e.target.classList.contains('product-select-check')) {
                    if (!e.target.checked && checkAllProducts) checkAllProducts.checked = false;
                    updateProductBulkDeleteState();
                }
            });
        });

        function deleteSingleProduct(url) {
            if (confirm('Bu ürünü silmek istediğinize emin misiniz?')) {
                const form = document.getElementById('singleProductDeleteForm');
                form.action = url;
                form.submit();
            }
        }

        function editProduct(secretId, name, type, price, description, updateUrl, variations) {
            document.getElementById('productFormTitle').innerText = 'Ürünü Düzenle';
            document.getElementById('product_name_input').value = name ?? '';
            document.getElementById('product_type_select').value = type ?? '';
            document.getElementById('product_price_input').value = price ?? '';
            document.getElementById('product_description_input').value = description ?? '';

            const form = document.getElementById('productForm');
            if (updateUrl) form.action = updateUrl;

            const container = document.getElementById('variationContainer');
            const tableElement = document.getElementById('selectedVariationsTable');

            if (container) {
                container.innerHTML = '';
                if (variations && variations.length > 0) {
                    tableElement.style.display = 'table';
                    variations.forEach(v => {
                        addVariationRowDirect(v.id ?? '', v.value ?? '', v.adet ?? 0);
                    });
                } else {
                    tableElement.style.display = 'none';
                }
            }

            document.getElementById('productSubmitBtn').innerText = 'Güncelle';
            document.getElementById('cancelProductEditBtn').classList.remove('d-none');
        }

        function resetProductForm() {
            document.getElementById('productFormTitle').innerText = 'Yeni Ürün';
            document.getElementById('product_name_input').value = '';
            document.getElementById('product_type_select').value = '';
            document.getElementById('product_price_input').value = '';
            document.getElementById('product_description_input').value = '';

            const form = document.getElementById('productForm');
            form.action = "<?php echo e(route('admin.products.creating')); ?>";

            const container = document.getElementById('variationContainer');
            const tableElement = document.getElementById('selectedVariationsTable');
            if (container) {
                container.innerHTML = '';
                tableElement.style.display = 'none';
            }

            document.getElementById('productSubmitBtn').innerText = 'Kaydet';
            document.getElementById('cancelProductEditBtn').classList.add('d-none');
        }
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('adminlte.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/romateknoloji/Herd/e-commerce/resources/views/adminlte/pages/products.blade.php ENDPATH**/ ?>