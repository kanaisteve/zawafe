<x-layout.specialty>
    <!-- Docs -->
    <div class="offset-xl-1 col-xl-5 col-lg-6 col-md-12 col-12 text-center text-lg-start">
        <h1 class="display-3 mb-2 fw-bold">Fixing a few things behind the scenes.</h1>

        <p class="mb-5 fs-4">
        We apologize for the inconvenience, but are performing some maintenance. You can still contact us at
        <a href="#">support@swenastar.com</a>
        . We’ll be back up soon
        </p>

        <hr class="my-5" />
        <div>
        <h3 class="mb-3">Notify me when it’s ready.</h3>
        <form class="row d-inline-flex justify-content-center justify-content-lg-start needs-validation g-3" novalidate>
            <div class="col-md-10">
            <label class="visually-hidden" for="subscribeInput">Email</label>
            <input type="email" class="form-control mb-2 me-2" id="subscribeInput" placeholder="Your e-mail..." required />
            <div class="invalid-feedback">Please enter valid email</div>
            </div>
            <div class="col-md-2">
            <button type="submit" class="btn btn-primary mb-2">Subscribe</button>
            </div>
        </form>
        </div>
    </div>

    <!-- img -->
    <div class="offset-xl-1 col-xl-5 col-lg-6 col-md-12 col-12">
        <img src="{{ asset('assets/images/background/maintenance-mode.svg') }}" alt="maintenance" class="w-100" />
    </div>
</x-layout.specialty>