<!doctype html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <title>@yield('title')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="{{ asset('marketshop/image/favicon.png') }}" rel="icon">

    <link rel="stylesheet" type="text/css" href="{{ asset('marketshop/js/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('marketshop/css/font-awesome/css/font-awesome.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('marketshop/css/stylesheet.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('marketshop/css/owl.carousel.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('marketshop/css/owl.transitions.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('marketshop/css/responsive.css') }}">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Open+Sans" type="text/css">

    @stack('css')
</head>
<body style="background-color:white;">
    <div class="wrapper-wide">
        <div id="container">
            @yield('content')
        </div>
    </div>

    <script type="text/javascript" src="{{ asset('marketshop/js/jquery-2.1.1.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('marketshop/js/bootstrap/js/bootstrap.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('marketshop/js/jquery.easing-1.3.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('marketshop/js/jquery.dcjqaccordion.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('marketshop/js/owl.carousel.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('marketshop/js/custom.js') }}"></script>

    @stack('js')
</body>
</html>
