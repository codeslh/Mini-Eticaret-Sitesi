<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
    <div class="sidebar-brand px-3 py-3">
        <a class="brand-link d-flex align-items-center text-decoration-none" href="<?php echo e(route('admin.dashboard')); ?>">
            <i class="bi bi-box-seam me-2 fs-4"></i>
            <span class="brand-text fw-bold">E-Commerce Admin</span>
        </a>
    </div>
    <div class="sidebar-wrapper">
        <nav aria-label="Main navigation" class="mt-2">
            <ul class="nav sidebar-menu flex-column">
                <li class="nav-item">
                    <a class="nav-link <?php echo e(request()->is('admin') ? 'active' : ''); ?>" href="<?php echo e(route('admin.dashboard')); ?>">
                        <i class="nav-icon bi bi-speedometer2"></i>
                        <p>Dashboard</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo e(request()->is('admin/users*') ? 'active' : ''); ?>" href="<?php echo e(route('admin.users')); ?>">
                        <i class="nav-icon bi bi-people"></i>
                        <p>Kullanıcı Yönetimi</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo e(request()->is('admin/pages-auth') ? 'active' : ''); ?>" href="<?php echo e(route('admin.page.auth')); ?>">
                        <i class="nav-icon bi bi-file-earmark-code"></i>
                        <p>Sayfa Yetkilendirme</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo e(request()->is('admin/products*') ? 'active' : ''); ?>" href="<?php echo e(route('admin.products')); ?>">
                        <i class="nav-icon bi bi-bag"></i>
                        <p>Ürün Yönetimi</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo e(request()->is('admin/variations') ? 'active' : ''); ?>" href="<?php echo e(route('admin.variations')); ?>">
                        <i class="nav-icon bi bi-diagram-3"></i>
                        <p>Varyasyon Yönetimi</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo e(request()->is('admin/stocks') ? 'active' : ''); ?>" href="<?php echo e(route('admin.stocks')); ?>">
                        <i class="nav-icon bi bi-boxes"></i>
                        <p>Stok Yönetimi</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo e(request()->is('admin/sliders') ? 'active' : ''); ?>" href="<?php echo e(route('admin.sliders')); ?>">
                        <i class="nav-icon bi bi-images"></i>
                        <p>Slider Yönetimi</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo e(request()->is('admin/permissions') ? 'active' : ''); ?>" href="<?php echo e(route('admin.permissions')); ?>">
                        <i class="nav-icon bi bi-shield-lock"></i>
                        <p>Yetki Yönetimi</p>
                    </a>
                </li>
                <li class="p-3 mt-auto border-top">
                    <form action="<?php echo e(route('admin.logout')); ?>" method="POST" id="logout-form">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="btn btn-outline-danger btn-sm w-100 d-flex align-items-center justify-content-center">
                            <i class="bi bi-box-arrow-right me-1"></i>
                            <span>Çıkış Yap</span>
                        </button>
                    </form>
                </li>
            </ul>
        </nav>
    </div>
</aside><?php /**PATH D:\xampp\htdocs\e-commerce\resources\views/adminlte/partials/sidebar.blade.php ENDPATH**/ ?>