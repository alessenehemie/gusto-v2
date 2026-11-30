<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Menu — GUSTO')</title>

    <link rel="stylesheet" href="{{ asset('front/assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('front/assets/css/fonts.css') }}">
    <link rel="stylesheet" href="{{ asset('front/assets/css/swiper-bundle.min.css') }}">
    <link rel="stylesheet" href="{{ asset('front/assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('front/assets/css/responsive.css') }}">

    @stack('styles')
</head>
<body>
    <div class="bb-topbar">
        <div class="container">
            <div class="bb-topbar__inner">
                <ul class="bb-topbar__list">
                    <li><i class="bi bi-geo-alt-fill" aria-hidden="true"></i>42 Rue du Port, Quartier Maritime, Abidjan</li>
                    <li class="d-none d-md-inline-flex"><i class="bi bi-clock-fill" aria-hidden="true"></i>Ouvert aujourd'hui 11h00 - 23h00</li>
                </ul>
                <ul class="bb-topbar__list bb-topbar__list--secondary">
                    <li><i class="bi bi-telephone-fill" aria-hidden="true"></i><a href="tel:+2250102030405">+225 01 02 03 04 05</a></li>
                    <li><a href="mailto:contact@GUSTO.ci"><i class="bi bi-envelope-fill" aria-hidden="true"></i>contact@GUSTO.ci</a></li>
                </ul>
            </div>
        </div>
    </div>

    <header>
        @include('layouts.head-foot.headersclient')
    </header>

    <main>
        @yield('content')
    </main>

    <footer>
        @include('layouts.head-foot.footerclient')
    </footer>

    <script src="{{ asset('front/assets/js/bootstrap.bundle.min.js') }}" defer></script>
    <script src="{{ asset('front/assets/js/swiper-bundle.min.js') }}" defer></script>
    <script src="{{ asset('front/assets/js/gsap.min.js') }}" defer></script>
    <script src="{{ asset('front/assets/js/ScrollTrigger.min.js') }}" defer></script>
    <script src="{{ asset('front/assets/js/main.js') }}" defer></script>

    {{-- Alpine.js --}}
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    @stack('scripts')
</body>
</html>