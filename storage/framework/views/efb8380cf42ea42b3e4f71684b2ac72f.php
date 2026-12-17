<div id="header" style="font-family: system-ui, -apple-system, sans-serif;">
    <nav class="htop" style="padding: 12px 0; background: #09090b; border-bottom: 1px solid #27272a; box-shadow: 0 4px 20px rgba(0,0,0,0.15);">
        <div class="container">
            <div class="row" style="display: flex; align-items: center; justify-content: space-between;">

                <div class="col-sm-6" style="display: flex; align-items: center; gap: 20px;">
                    <a href="<?php echo e(route('home')); ?>" style="display: flex; align-items: center; gap: 10px; text-decoration: none;">
                        <div style="width: 36px; height: 36px; background: #dc2626; border-radius: 10px; display: flex; align-items: center; justify-content: center; box-shadow: 0 2px 10px rgba(220, 38, 38, 0.4);">
                            <i class="fa fa-shopping-bag" style="color: #ffffff; font-size: 16px;"></i>
                        </div>
                        <span style="font-size: 18px; font-weight: 800; color: #ffffff; letter-spacing: -0.03em;">
                            MARKET<span style="color: #dc2626;">SHOP</span>
                        </span>
                    </a>

                    <div style="width: 1px; height: 24px; background: #27272a; margin: 0 4px;"></div>

                    <div style="display: flex; align-items: center;">
                        <?php if(auth()->guard('site')->check()): ?>
                            <div style="display: flex; align-items: center; gap: 12px; font-size: 13px;">
                                <span style="color: #a1a1aa; font-weight: 500;">
                                    Hoş Geldiniz, <strong style="color: #ffffff; font-weight: 700;"><?php echo e(Auth::guard('site')->user()->user_name); ?></strong>
                                </span>
                                <form action="<?php echo e(route('logout.user')); ?>" method="POST" style="margin: 0; display: inline;">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit" style="border: none; background: #18181b; color: #ef4444; border: 1px solid #27272a; font-size: 12px; cursor: pointer; font-weight: 700; padding: 5px 12px; border-radius: 6px; transition: all 0.2s ease; display: inline-flex; align-items: center; gap: 6px;">
                                        <i class="fa fa-sign-out" style="font-size: 11px;"></i> Çıkış
                                    </button>
                                </form>
                            </div>
                        <?php else: ?>
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <a href="<?php echo e(route('login.user')); ?>" style="font-size: 13px; color: #ffffff; text-decoration: none; font-weight: 600; padding: 6px 14px; border-radius: 8px; background: #18181b; border: 1px solid #27272a; transition: all 0.2s ease;">
                                    Giriş Yap
                                </a>
                                <a href="<?php echo e(route('register')); ?>" style="font-size: 13px; color: #ffffff; text-decoration: none; font-weight: 600; padding: 6px 14px; border-radius: 8px; background: #dc2626; box-shadow: 0 2px 8px rgba(220, 38, 38, 0.3); transition: all 0.2s ease;">
                                    Kayıt Ol
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="col-sm-6 text-right" style="display: flex; justify-content: flex-end; align-items: center; gap: 8px;">
                    <a href="<?php echo e(route('home')); ?>" style="font-size: 13px; color: #a1a1aa; text-decoration: none; font-weight: 600; padding: 8px 14px; border-radius: 8px; display: inline-flex; align-items: center; gap: 8px; transition: all 0.2s ease;">
                        <i class="fa fa-home" style="color: #dc2626; font-size: 14px;"></i> Ana Sayfa
                    </a>

                    <?php if(auth()->guard('site')->check()): ?>
                        <a href="<?php echo e(route('cart')); ?>" style="font-size: 13px; color: #a1a1aa; text-decoration: none; font-weight: 600; padding: 8px 14px; border-radius: 8px; display: inline-flex; align-items: center; gap: 8px; transition: all 0.2s ease;">
                            <i class="fa fa-shopping-cart" style="color: #dc2626; font-size: 14px;"></i> Sepet
                        </a>
                        <a href="<?php echo e(route('account')); ?>" style="font-size: 13px; color: #a1a1aa; text-decoration: none; font-weight: 600; padding: 8px 14px; border-radius: 8px; display: inline-flex; align-items: center; gap: 8px; transition: all 0.2s ease;">
                            <i class="fa fa-user" style="color: #dc2626; font-size: 14px;"></i> Hesabım
                        </a>
                    <?php endif; ?>
                </div>

            </div>
        </div>
    </nav>
</div><?php /**PATH /Users/romateknoloji/Herd/e-commerce/resources/views/marketshop/partials/header.blade.php ENDPATH**/ ?>