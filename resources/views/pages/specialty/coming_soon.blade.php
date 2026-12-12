<x-layout.specialty>
    <!-- Docs -->
    <div class="offset-xl-1 col-xl-5 col-lg-6 col-md-12 col-12 text-center text-lg-start">
        <h1 class="display-3 mb-2 fw-bold">We're coming soon.</h1>
        <p class="mb-4 fs-4">Our website is under construction. We'll be here soon with our new awesome site, subscribe to be notified.</p>
        <div class="countdown">
            <ul class="list-inline">
                <li class="list-inline-item me-md-5">
                    <span class="day display-4 fw-bold text-primary">OO</span>
                    <p class="fs-4 mb-0">Days</p>
                </li>
                <li class="list-inline-item me-md-5">
                    <span class="hour display-4 fw-bold text-primary">OO</span>
                    <p class="fs-4 mb-0">Hours</p>
                </li>
                <li class="list-inline-item me-md-5">
                    <span class="minute display-4 fw-bold text-primary">OO</span>
                    <p class="fs-4 mb-0">Minutes</p>
                </li>
                <li class="list-inline-item me-md-5">
                    <span class="second display-4 fw-bold text-primary">OO</span>
                    <p class="fs-4 mb-0">Seconds</p>
                </li>
            </ul>
        </div>
        <hr class="my-4" />
        <div>
            <h3 class="mb-3">Notify me when its’s ready.</h3>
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
    <div class="offset-xl-1 col-xl-5 col-lg-6 col-md-12 col-12 mt-8 mt-lg-0">
        <img src="{{ asset('assets/images/background/comingsoon.svg') }}" alt="commingsoon" class="w-100" />
    </div>
</x-layout.specialty>