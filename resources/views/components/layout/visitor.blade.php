
<!doctype html>
<html lang="en">
    <head>
        <!-- Required meta tags -->
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <meta name="description" content="" />
        <meta name="keywords" content="" />
        <meta name="author" content="Kanaitech" />

        <!-- Favicon icon-->
        <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/images/favicon/favicon.png') }}" />

        <!-- darkmode js -->
        <script src="{{ asset('assets/js/vendors/darkMode.js') }}"></script>

        <!-- Libs CSS -->
        <link href="{{ asset('assets/fonts/feather/feather.css') }}" rel="stylesheet" />
        <link href="{{ asset('assets/libs/bootstrap-icons/font/bootstrap-icons.min.css') }}" rel="stylesheet" />
        <link href="{{ asset('assets/libs/simplebar/dist/simplebar.min.css') }}" rel="stylesheet" />

        <!-- Theme CSS -->
        <link rel="stylesheet" href="{{ asset('assets/css/theme.min.css') }}">

        <link href="{{ asset('assets/libs/tiny-slider/dist/tiny-slider.css') }}" rel="stylesheet">
        <title>LuWSI</title>
        @stack('styles')
    </head>

    <body class="bg-white">
        <!-- Navbar -->
        @include('partials._event_nav')

        <main>
            {{ $slot }}
        </main>

        <!-- Footer -->
        <x-footer />

        <!-- Scroll top -->
        <div class="btn-scroll-top">
            <svg class="progress-square svg-content" width="100%" height="100%" viewBox="0 0 40 40">
                <path d="M8 1H32C35.866 1 39 4.13401 39 8V32C39 35.866 35.866 39 32 39H8C4.13401 39 1 35.866 1 32V8C1 4.13401 4.13401 1 8 1Z" />
            </svg>
        </div>

        <!-- Scripts -->
        <script src="{{ asset('assets/libs/typed.js/dist/typed.umd.js') }}"></script>
        <!-- Libs JS -->
        <script src="{{ asset('assets/libs/@popperjs/core/dist/umd/popper.min.js') }}"></script>
        <script src="{{ asset('assets/libs/bootstrap/dist/js/bootstrap.min.js') }}"></script>
        <script src="{{ asset('assets/libs/simplebar/dist/simplebar.min.js') }}"></script>

        <!-- Theme JS -->
        <script src="{{ asset('assets/js/theme.min.js') }}"></script>

        <script src="{{ asset('assets/libs/tiny-slider/dist/min/tiny-slider.js') }}"></script>

        <script src="{{ asset('assets/libs/tippy.js/dist/tippy-bundle.umd.min.js') }}"></script>

        <script src="{{ asset('assets/js/vendors/tnsSlider.js') }}"></script>
        <script src="{{ asset('assets/js/vendors/tooltip.js') }}"></script>
        @stack('scripts')
    </body>
</html>