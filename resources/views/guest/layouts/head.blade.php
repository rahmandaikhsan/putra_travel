<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    {{-- CSRF Token (penting untuk form/ajax) --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- Title (bisa dioverride di tiap view) --}}
    <title>@yield('title', 'PT. Putra Sicincin Travel')</title>

    {{-- Favicon --}}
    <link rel="shortcut icon" href="{{ asset('assets/images/logo/logo.png') }}" type="image/x-icon" />

    {{-- Styles --}}
    <link rel="stylesheet" href="{{ asset('assets/css/swiper-bundle.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/animate.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/src/css/tailwind.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/costum.css') }}" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">


    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')

    {{-- ==== WOW JS ==== --}}
    <script src="{{ asset('assets/js/wow.min.js') }}"></script>

    {{-- Inisialisasi WOW.js --}}
    <script defer>
        document.addEventListener('DOMContentLoaded', function() {
            if (typeof WOW === 'function') {
                new WOW().init();
            }
        });
    </script>

    {{-- Stack untuk script tambahan di head --}}
    @stack('head-scripts')
</head>
