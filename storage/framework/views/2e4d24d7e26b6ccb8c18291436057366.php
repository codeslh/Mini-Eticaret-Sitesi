<!doctype html>
<html lang="tr">

<head>
    <meta charset="utf-8">
    <title><?php echo $__env->yieldContent('title', 'MarketShop'); ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="<?php echo e(asset('marketshop/image/favicon.png')); ?>" rel="icon">

    <link rel="stylesheet" type="text/css" href="<?php echo e(asset('marketshop/js/bootstrap/css/bootstrap.min.css')); ?>">
    <link rel="stylesheet" type="text/css" href="<?php echo e(asset('marketshop/css/font-awesome/css/font-awesome.min.css')); ?>">
    <link rel="stylesheet" type="text/css" href="<?php echo e(asset('marketshop/css/stylesheet.css')); ?>">
    <link rel="stylesheet" type="text/css" href="<?php echo e(asset('marketshop/css/owl.carousel.css')); ?>">
    <link rel="stylesheet" type="text/css" href="<?php echo e(asset('marketshop/css/owl.transitions.css')); ?>">
    <link rel="stylesheet" type="text/css" href="<?php echo e(asset('marketshop/css/responsive.css')); ?>">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Open+Sans" type="text/css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/nprogress/0.2.0/nprogress.min.css" />

    <style>
        #nprogress .bar {
            background: #dc2626 !important;
            height: 3px !important;
        }
        #nprogress .peg {
            box-shadow: 0 0 10px #dc2626, 0 0 5px #dc2626 !important;
        }

        #container {
            animation: premiumFadeIn 0.8s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }

        @keyframes premiumFadeIn {
            0% {
                opacity: 0;
                transform: translateY(12px);
                filter: blur(4px);
            }
            100% {
                opacity: 1;
                transform: translateY(0);
                filter: blur(0);
            }
        }

        .page-is-leaving {
            opacity: 0 !important;
            transform: translateY(-8px) !important;
            filter: blur(3px) !important;
            transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1) !important;
            pointer-events: none;
        }
    </style>

    <?php echo $__env->yieldPushContent('css'); ?>
</head>

<body>
<div class="wrapper-wide">
    <?php echo $__env->make('marketshop.partials.header', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <div id="container">
        <?php echo $__env->yieldContent('content'); ?>
    </div>

    <?php echo $__env->make('marketshop.partials.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
</div>

<script type="text/javascript" src="<?php echo e(asset('marketshop/js/jquery-2.1.1.min.js')); ?>"></script>
<script type="text/javascript" src="<?php echo e(asset('marketshop/js/bootstrap/js/bootstrap.min.js')); ?>"></script>
<script type="text/javascript" src="<?php echo e(asset('marketshop/js/jquery.easing-1.3.min.js')); ?>"></script>
<script type="text/javascript" src="<?php echo e(asset('marketshop/js/jquery.dcjqaccordion.min.js')); ?>"></script>
<script type="text/javascript" src="<?php echo e(asset('marketshop/js/owl.carousel.min.js')); ?>"></script>
<script type="text/javascript" src="<?php echo e(asset('marketshop/js/custom.js')); ?>"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/nprogress/0.2.0/nprogress.min.js"></script>

<script type="text/javascript">
    NProgress.configure({ showSpinner: false, speed: 600, trickleSpeed: 300 });

    document.addEventListener("DOMContentLoaded", function () {
        NProgress.done();

        var links = document.querySelectorAll('a[href]:not([target="_blank"]):not([href^="#"]):not([href^="javascript"]):not([href^="mailto"]):not([href^="tel"])');

        links.forEach(function (link) {
            link.addEventListener('click', function (e) {
                if (link.hostname === window.location.hostname && !e.ctrlKey && !e.metaKey) {
                    e.preventDefault();
                    var targetUrl = link.href;

                    NProgress.start();

                    var container = document.getElementById('container');
                    if(container) {
                        container.classList.add('page-is-leaving');
                    }

                    setTimeout(function () {
                        window.location.href = targetUrl;
                    }, 150);
                }
            });
        });
    });

    window.addEventListener('pageshow', function (event) {
        if (event.persisted) {
            NProgress.done();
            var container = document.getElementById('container');
            if(container) container.classList.remove('page-is-leaving');
        }
    });
</script>

<?php echo $__env->yieldPushContent('js'); ?>
</body>

</html><?php /**PATH /Users/romateknoloji/Herd/e-commerce/resources/views/marketshop/layouts/app.blade.php ENDPATH**/ ?>