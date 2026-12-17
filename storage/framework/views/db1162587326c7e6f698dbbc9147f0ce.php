<?php $__env->startSection('title', 'Sipariş ve Satış Yönetimi'); ?>

<?php $__env->startSection('content'); ?>
    <div class="alert alert-success alert-dismissible fade show mb-3 d-none" id="successAlert" role="alert">
        <span id="successAlertText">İşlem başarıyla gerçekleştirildi.</span>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>

    <div class="app-content-header">
        <div class="container-fluid">
            <h1 class="mb-0 fs-4">Sipariş ve Satış Yönetimi</h1>
        </div>
    </div>

    <div class="app-content mt-3">
        <div class="container-fluid">

            <ul class="nav nav-tabs mb-3" id="orderTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="orders-tab" data-bs-toggle="tab" data-bs-target="#orders-content"
                            type="button" role="tab">
                        1. Siparişler
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="returns-tab" data-bs-toggle="tab" data-bs-target="#returns-content"
                            type="button" role="tab">
                        2. İade ve Değişim Talepleri
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link text-primary" id="shipping-tab" data-bs-toggle="tab"
                            data-bs-target="#shipping-content" type="button" role="tab">
                        3. Kargo ve Sevkiyat
                    </button>
                </li>
            </ul>

            <div class="tab-content" id="orderTabsContent">

                <div class="tab-pane fade show active" id="orders-content" role="tabpanel">
                    <div class="card shadow-sm border-0 mb-4">
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <input type="text" id="orderSearchInput" class="form-control form-control-sm"
                                           placeholder="Sipariş No, Müşteri Adı veya E-posta ara...">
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
                                    <button type="button" class="btn btn-sm btn-primary w-100" onclick="showAlert('Siparişler filtrelendi.')">Filtrele</button>
                                    <button type="button" class="btn btn-sm btn-light" onclick="showAlert('Filtreler temizlendi.')">Sıfırla</button>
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
                                    <th class="ps-3" style="width: 40px;">
                                        <input type="checkbox" class="form-check-input">
                                    </th>
                                    <th>Sipariş No</th>
                                    <th>Müşteri</th>
                                    <th>Tarih</th>
                                    <th>Tutar</th>
                                    <th class="text-center">Sipariş Durumu</th>
                                    <th class="text-end pe-3">İşlemler / Durum Güncelle</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr>
                                    <td class="ps-3"><input type="checkbox" class="form-check-input"></td>
                                    <td><span class="fw-bold font-monospace">#SIP-2026-001</span></td>
                                    <td>
                                        <div>Ahmet Yılmaz</div>
                                        <small class="text-muted">ahmet@ornek.com</small>
                                    </td>
                                    <td>22.07.2026 09:15</td>
                                    <td class="fw-bold text-success">1.250,00 ₺</td>
                                    <td class="text-center">
                                        <span class="badge bg-warning text-dark status-badge">Beklemede</span>
                                    </td>
                                    <td class="text-end pe-3">
                                        <select class="form-select form-select-sm d-inline-block w-auto" onchange="changeOrderStatus(this)">
                                            <option value="" selected disabled>Durum Seç</option>
                                            <option value="Beklemede">Beklemede</option>
                                            <option value="Onaylandı">Onaylandı</option>
                                            <option value="Kargoda">Kargoda</option>
                                            <option value="Tamamlandı">Tamamlandı</option>
                                            <option value="İptal">İptal</option>
                                        </select>
                                        <button type="button" class="btn btn-sm btn-link text-decoration-none text-secondary" onclick="showAlert('Sipariş detayları görüntüleniyor.')">Detay</button>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="ps-3"><input type="checkbox" class="form-check-input"></td>
                                    <td><span class="fw-bold font-monospace">#SIP-2026-002</span></td>
                                    <td>
                                        <div>Ayşe Demir</div>
                                        <small class="text-muted">ayse@ornek.com</small>
                                    </td>
                                    <td>22.07.2026 08:40</td>
                                    <td class="fw-bold text-success">4.800,00 ₺</td>
                                    <td class="text-center">
                                        <span class="badge bg-info text-dark status-badge">Onaylandı</span>
                                    </td>
                                    <td class="text-end pe-3">
                                        <select class="form-select form-select-sm d-inline-block w-auto" onchange="changeOrderStatus(this)">
                                            <option value="" selected disabled>Durum Seç</option>
                                            <option value="Beklemede">Beklemede</option>
                                            <option value="Onaylandı">Onaylandı</option>
                                            <option value="Kargoda">Kargoda</option>
                                            <option value="Tamamlandı">Tamamlandı</option>
                                            <option value="İptal">İptal</option>
                                        </select>
                                        <button type="button" class="btn btn-sm btn-link text-decoration-none text-secondary" onclick="showAlert('Sipariş detayları görüntüleniyor.')">Detay</button>
                                    </td>
                                </tr>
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
                                    <th class="text-end pe-3">Onay Mekanizması</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr>
                                    <td class="ps-3 fw-bold font-monospace">#IADE-984</td>
                                    <td>#SIP-2026-001</td>
                                    <td>Ahmet Yılmaz</td>
                                    <td><span class="badge bg-secondary">İade</span></td>
                                    <td>Ürün beklentimi karşılamadı, rengi farklı.</td>
                                    <td class="text-center">
                                        <span class="badge bg-warning text-dark return-status">Onay Bekliyor</span>
                                    </td>
                                    <td class="text-end pe-3">
                                        <button type="button" class="btn btn-sm btn-success px-2 py-1" onclick="approveReturn(this, 'Onaylandı')">Onayla</button>
                                        <button type="button" class="btn btn-sm btn-danger px-2 py-1" onclick="approveReturn(this, 'Reddedildi')">Reddet</button>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="ps-3 fw-bold font-monospace">#DEG-985</td>
                                    <td>#SIP-2026-010</td>
                                    <td>Mehmet Kaya</td>
                                    <td><span class="badge bg-primary">Değişim</span></td>
                                    <td>Beden uymadı, bir büyüğü ile değiştirilsin.</td>
                                    <td class="text-center">
                                        <span class="badge bg-success return-status">Onaylandı</span>
                                    </td>
                                    <td class="text-end pe-3">
                                        <span class="text-muted small">İşlem Yapıldı</span>
                                    </td>
                                </tr>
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
                                    <form onsubmit="handleShippingSubmit(event)">
                                        <div class="mb-3">
                                            <label class="form-label text-secondary small fw-bold">Sipariş Seçin / No</label>
                                            <select class="form-select" required>
                                                <option value="">Sipariş Seçiniz</option>
                                                <option value="#SIP-2026-001">#SIP-2026-001 - Ahmet Yılmaz</option>
                                                <option value="#SIP-2026-002">#SIP-2026-002 - Ayşe Demir</option>
                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label text-secondary small fw-bold">Kargo Firması</label>
                                            <select class="form-select" required>
                                                <option value="Aras">Aras Kargo</option>
                                                <option value="Yurtiçi">Yurtiçi Kargo</option>
                                                <option value="MNG">MNG Kargo</option>
                                                <option value="HepsiJET">HepsiJET</option>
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

                                    <div class="border rounded p-3 mb-3 bg-light" style="max-height: 180px; overflow-y: auto;">
                                        <div class="form-check mb-2">
                                            <input class="form-check-input" type="checkbox" id="ship1" checked>
                                            <label class="form-check-label small" for="ship1">
                                                <strong>#SIP-2026-001</strong> - Ahmet Yılmaz (Aras Kargo)
                                            </label>
                                        </div>
                                        <div class="form-check mb-2">
                                            <input class="form-check-input" type="checkbox" id="ship2" checked>
                                            <label class="form-check-label small" for="ship2">
                                                <strong>#SIP-2026-002</strong> - Ayşe Demir (Yurtiçi Kargo)
                                            </label>
                                        </div>
                                    </div>

                                    <div class="d-flex gap-2 justify-content-end">
                                        <button type="button" class="btn btn-outline-secondary btn-sm" onclick="showAlert('Seçilen siparişler için toplu barkod dosyası indiriliyor.')">Toplu Barkod İndir (PDF)</button>
                                        <button type="button" class="btn btn-primary btn-sm" onclick="showAlert('Kargo etiketleri yazıcıya gönderildi.')">Etiket Yazdır</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </div>

    <script>
        function changeOrderStatus(selectObj) {
            const statusText = selectObj.value;
            const row = selectObj.closest('tr');
            const badge = row.querySelector('.status-badge');

            badge.innerText = statusText;
            badge.className = "badge status-badge ";

            if(statusText === 'Beklemede') badge.classList.add('bg-warning', 'text-dark');
            else if(statusText === 'Onaylandı') badge.classList.add('bg-info', 'text-dark');
            else if(statusText === 'Kargoda') badge.classList.add('bg-primary');
            else if(statusText === 'Tamamlandı') badge.classList.add('bg-success');
            else if(statusText === 'İptal') badge.classList.add('bg-danger');

            showAlert('Sipariş durumu "' + statusText + '" olarak güncellendi.');
        }

        function approveReturn(btn, status) {
            const row = btn.closest('tr');
            const badge = row.querySelector('.return-status');

            badge.innerText = status;
            badge.className = "badge return-status " + (status === 'Onaylandı' ? 'bg-success' : 'bg-danger');

            const actionTd = btn.closest('td');
            actionTd.innerHTML = '<span class="text-muted small">İşlem Yapıldı</span>';

            showAlert('İade talebi ' + status.toLowerCase() + '.');
        }

        function handleShippingSubmit(e) {
            e.preventDefault();
            showAlert('Kargo takip numarası başarıyla kaydedildi.');
            e.target.reset();
        }

        function showAlert(message) {
            const alertBox = document.getElementById('successAlert');
            document.getElementById('successAlertText').innerText = message;
            alertBox.classList.remove('d-none');
            setTimeout(() => {
                alertBox.classList.add('d-none');
            }, 3000);
        }
    </script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('adminlte.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/romateknoloji/Herd/e-commerce/resources/views/adminlte/pages/page_management.blade.php ENDPATH**/ ?>