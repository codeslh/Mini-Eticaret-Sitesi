<aside class="app-sidebar bg-dark shadow-lg" data-bs-theme="dark" style="min-height: 100vh;">

    <div class="sidebar-brand px-3 py-3 border-bottom border-secondary border-opacity-25 bg-dark bg-opacity-50">
        <a class="brand-link d-flex align-items-center text-decoration-none" href="<?php echo e(route('admin.dashboard')); ?>">
            <div class="rounded-3 bg-primary bg-opacity-10 p-2 me-2 d-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                <i class="bi bi-box-seam text-primary fs-5"></i>
            </div>
            <div class="d-flex flex-column">
                <span class="brand-text fw-bold text-white fs-6 lh-1">E-Commerce</span>
                <span class="text-muted fs-7 mt-1" style="font-size: 0.75rem;">Management Panel</span>
            </div>
        </a>
    </div>

    <div class="sidebar-wrapper d-flex flex-column justify-content-between" style="height: calc(100vh - 70px);">
        <nav aria-label="Main navigation" class="mt-2 px-2">

            <div class="d-flex align-items-center p-2 mb-3 rounded-3 bg-secondary bg-opacity-10 border border-secondary border-opacity-10">
                <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold me-2" style="width: 35px; height: 35px; font-size: 0.85rem;">
                    <?php echo e(strtoupper(substr(auth()->user()->user_name ?? 'A', 0, 2))); ?>

                </div>
                <div class="overflow-hidden">
                    <h6 class="mb-0 text-white fs-7 text-truncate"><?php echo e(auth()->user()->user_name ?? 'Yönetici'); ?></h6>
                    <small class="text-success fs-7 d-flex align-items-center" style="font-size: 0.7rem;">
                        <span class="bg-success rounded-circle me-1 d-inline-block" style="width: 6px; height: 6px;"></span>
                        Çevrimiçi
                    </small>
                </div>
            </div>

            <ul class="nav sidebar-menu flex-column gap-1">
                <li class="nav-header text-uppercase text-secondary fw-bold px-2 mb-1" style="font-size: 0.68rem; letter-spacing: 0.8px;">Genel</li>

                <li class="nav-item">
                    <a class="nav-link rounded-3 px-3 py-2 d-flex align-items-center <?php echo e(request()->is('admin') ? 'active bg-primary bg-opacity-10 text-primary border-start border-3 border-primary' : 'text-secondary-emphasis'); ?>" href="<?php echo e(route('admin.dashboard')); ?>">
                        <i class="nav-icon bi bi-speedometer2 me-2"></i>
                        <span class="fs-7">Dashboard</span>
                    </a>
                </li>
                <li class="nav-header text-uppercase text-secondary fw-bold px-2 mt-3 mb-1" style="font-size: 0.68rem; letter-spacing: 0.8px;">Katalog Yönetimi</li>

                <li class="nav-item">
                    <a class="nav-link rounded-3 px-3 py-2 d-flex align-items-center <?php echo e(request()->is('admin/products*') ? 'active bg-primary bg-opacity-10 text-primary border-start border-3 border-primary' : 'text-secondary-emphasis'); ?>" href="<?php echo e(route('admin.products')); ?>">
                        <i class="nav-icon bi bi-bag me-2"></i>
                        <span class="fs-7">Ürün Yönetimi</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link rounded-3 px-3 py-2 d-flex align-items-center <?php echo e(request()->is('admin/sliders*') ? 'active bg-primary bg-opacity-10 text-primary border-start border-3 border-primary' : 'text-secondary-emphasis'); ?>" href="<?php echo e(route('admin.sliders')); ?>">
                        <i class="nav-icon bi bi-images me-2"></i>
                        <span class="fs-7">Slider Yönetimi</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link rounded-3 px-3 py-2 d-flex align-items-center <?php echo e(request()->is('admin/orders*') ? 'active bg-primary bg-opacity-10 text-primary border-start border-3 border-primary' : 'text-secondary-emphasis'); ?>" href="<?php echo e(route('admin.orders')); ?>">
                        <i class="nav-icon bi bi-basket3 me-2"></i>
                        <span class="fs-7">Sipariş Yönetimi</span>
                    </a>
                </li>
                <li class="nav-header text-uppercase text-secondary fw-bold px-2 mt-3 mb-1" style="font-size: 0.68rem; letter-spacing: 0.8px;">Erişim & Yetkiler</li>

                <li class="nav-item">
                    <a class="nav-link rounded-3 px-3 py-2 d-flex align-items-center <?php echo e(request()->is('admin/users*') ? 'active bg-primary bg-opacity-10 text-primary border-start border-3 border-primary' : 'text-secondary-emphasis'); ?>" href="<?php echo e(route('admin.users')); ?>">
                        <i class="nav-icon bi bi-people me-2"></i>
                        <span class="fs-7">Kullanıcı Yönetimi</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link rounded-3 px-3 py-2 d-flex align-items-center <?php echo e(request()->is('admin/permissions*') ? 'active bg-primary bg-opacity-10 text-primary border-start border-3 border-primary' : 'text-secondary-emphasis'); ?>" href="<?php echo e(route('admin.permissions')); ?>">
                        <i class="nav-icon bi bi-shield-lock me-2"></i>
                        <span class="fs-7">Yetki Yönetimi</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link rounded-3 px-3 py-2 d-flex align-items-center <?php echo e(request()->is('admin/auth-pages*') ? 'active bg-primary bg-opacity-10 text-primary border-start border-3 border-primary' : 'text-secondary-emphasis'); ?>" href="<?php echo e(route('admin.page.auth')); ?>">
                        <i class="nav-icon bi bi-file-earmark-code me-2"></i>
                        <span class="fs-7">Sayfa Yetkilendirme</span>
                    </a>
                </li>

            </ul>
        </nav>
        <div class="p-3 border-top border-secondary border-opacity-25 mt-auto">
            <form action="<?php echo e(route('admin.logout')); ?>" method="POST" id="logout-form">
                <?php echo csrf_field(); ?>
                <button type="submit" class="btn btn-danger bg-danger bg-opacity-10 text-danger border-0 rounded-3 w-100 py-2 d-flex align-items-center justify-content-center transition-all">
                    <i class="bi bi-box-arrow-right me-2"></i>
                    <span class="fw-bold fs-7">Oturumu Kapat</span>
                </button>
            </form>
        </div>
    </div>
</aside><?php /**PATH /Users/romateknoloji/Herd/e-commerce/resources/views/adminlte/partials/sidebar.blade.php ENDPATH**/ ?>