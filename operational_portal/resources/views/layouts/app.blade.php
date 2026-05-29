<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Dashboard')</title>

    <!-- Fillow CSS -->
    <link rel="shortcut icon" href="{{ asset('admin/images/favicon.png') }}">
    <link href="{{ asset('admin/vendor/bootstrap-select/css/bootstrap-select.min.css') }}" rel="stylesheet">
    <link href="{{ asset('admin/vendor/owl-carousel/owl.carousel.css') }}" rel="stylesheet">
    <link href="{{ asset('admin/css/style.css') }}" rel="stylesheet">

    @stack('page-styles')
</head>
<body>

<div id="main-wrapper">

    {{-- NAVBAR / HEADER --}}
    @includeIf('admin.partials.header')

    {{-- SIDEBAR --}}
    @includeIf('admin.partials.sidebar')

    {{-- MAIN CONTENT --}}
    <div class="content-body">
        <div class="container-fluid">
            @yield('content')
        </div>
    </div>

     @include('admin.partials.footer')

</div>

<!-- Fillow JS -->
<script src="{{ asset('admin/vendor/global/global.min.js') }}"></script>
<script src="{{ asset('admin/vendor/bootstrap-select/js/bootstrap-select.min.js') }}"></script>
<script src="{{ asset('admin/vendor/owl-carousel/owl.carousel.js') }}"></script>
<script src="{{ asset('admin/js/custom.min.js') }}"></script>
<script src="{{ asset('admin/js/dlabnav-init.js') }}"></script>

@stack('page-scripts')

</body>

</html>
