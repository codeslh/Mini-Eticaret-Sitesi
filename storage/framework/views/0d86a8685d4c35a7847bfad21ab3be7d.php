<!doctype html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <title><?php echo $__env->yieldContent('title'); ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="<?php echo e(asset('marketshop/image/favicon.png')); ?>" rel="icon">

    <link rel="stylesheet" type="text/css" href="<?php echo e(asset('marketshop/js/bootstrap/css/bootstrap.min.css')); ?>">
    <link rel="stylesheet" type="text/css" href="<?php echo e(asset('marketshop/css/font-awesome/css/font-awesome.min.css')); ?>">
    <link rel="stylesheet" type="text/css" href="<?php echo e(asset('marketshop/css/stylesheet.css')); ?>">
    <link rel="stylesheet" type="text/css" href="<?php echo e(asset('marketshop/css/owl.carousel.css')); ?>">
    <link rel="stylesheet" type="text/css" href="<?php echo e(asset('marketshop/css/owl.transitions.css')); ?>">
    <link rel="stylesheet" type="text/css" href="<?php echo e(asset('marketshop/css/responsive.css')); ?>">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Open+Sans" type="text/css">

    <?php echo $__env->yieldPushContent('css'); ?>
</head>
<body style="background-color:white;">
    <div class="wrapper-wide">
        <div id="container">
            <?php echo $__env->yieldContent('content'); ?>
        </div>
    </div>

    <script type="text/javascript" src="<?php echo e(asset('marketshop/js/jquery-2.1.1.min.js')); ?>"></script>
    <script type="text/javascript" src="<?php echo e(asset('marketshop/js/bootstrap/js/bootstrap.min.js')); ?>"></script>
    <script type="text/javascript" src="<?php echo e(asset('marketshop/js/jquery.easing-1.3.min.js')); ?>"></script>
    <script type="text/javascript" src="<?php echo e(asset('marketshop/js/jquery.dcjqaccordion.min.js')); ?>"></script>
    <script type="text/javascript" src="<?php echo e(asset('marketshop/js/owl.carousel.min.js')); ?>"></script>
    <script type="text/javascript" src="<?php echo e(asset('marketshop/js/custom.js')); ?>"></script>

    <?php echo $__env->yieldPushContent('js'); ?>
</body>
</html>
<?php /**PATH /Users/romateknoloji/Herd/e-commerce/resources/views/marketshop/layouts/blank.blade.php ENDPATH**/ ?>