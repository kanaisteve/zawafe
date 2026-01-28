<x-layout.specialty>
    <!-- Docs -->
    <div class="offset-xl-1 col-xl-4 col-lg-6 col-md-12 col-12 text-center text-lg-start">
        <h1 class="display-1 mb-3">404</h1>

        <p class="mb-5 lead px-4 px-md-0">
            Oops! Sorry, we couldn’t find the page you were looking for. If you think this is a problem with us, please
            <a href="{{ route('contact') }}" class="btn-link">Contact us</a>
        </p>
        <a href="/" class="btn btn-primary me-2">Back to Safety</a>
    </div>
    <!-- img -->
    <div class="offset-xl-1 col-xl-6 col-lg-6 col-md-12 col-12 mt-8 mt-lg-0">
        <img src="{{ asset('assets/images/error/404-error-img.svg') }}" alt="error" class="w-100" />
    </div>
</x-layout.specialty>