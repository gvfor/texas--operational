<!-- PAGE TITLE HERE -->
<title>@yield('title', 'Management Dashboard')</title>

<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="author" content="Dexignlabs">
<meta name="robots" content="index, follow">

@stack('meta')

<!-- FAVICONS ICON -->
<link rel="shortcut icon" type="image/png" href="{{ asset('admin/images/favicon.png') }}">
<link rel="stylesheet" href="{{ asset('admin/vendor/bootstrap-select/css/bootstrap-select.min.css') }}">
<link rel="stylesheet" href="{{ asset('admin/vendor/owl-carousel/owl.carousel.css') }}">
<link rel="stylesheet" href="{{ asset('admin/vendor/nouislider/nouislider.min.css') }}">
<!-- Style css -->
<link rel="stylesheet" href="{{ asset('admin/css/style.css') }}">

@stack('styles')