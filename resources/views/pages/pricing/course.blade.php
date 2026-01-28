<x-layout.guest>
    
    <section class="py-8 bg-primary">
        <div class="container my-lg-8">
          <!-- Page header -->
          <div class="row align-items-center">
            <div class="offset-xl-2 col-xl-8">
              <div class="text-center mb-6 px-md-8">
                <h1 class="text-white display-3 fw-bold">Simple pricing that scales with your business</h1>
                <p class="text-white lead mb-4">Reference giving information on its origins, as well as a random Lipsum generator.</p>
                <!-- Switch Toggle -->
                <div id="pricing-switch" class="d-flex justify-content-center align-items-center">
                  <span class="text-white me-2">Monthly</span>
                  <span class="form-check form-switch form-switch-price">
                    <input type="checkbox" class="form-check-input" id="customSwitch1" checked />
                    <label class="form-check-label" for="customSwitch1"></label>
                  </span>
                  <span class="text-white ms-2">Yearly</span>
                </div>
              </div>
            </div>
          </div>
        </div>
    </section>
    
    <!-- Content -->
    <section class="mt-n8 pb-8">
        <div class="container">
            <div class="row">
                <div class="col-lg-4">
                    <x-pricing.starter />
                </div>

                <div class="col-lg-4">
                    <x-pricing.standard />
                </div>

                <div class="col-lg-4">
                    <x-pricing.premium />
                </div>
            </div>
        </div>
    </section>

    <!-- Client logos -->
    <section class="py-lg-8 py-3">
        <div class="container">
          <div class="row">
            <div>
              <div class="mb-8 text-center">
                <h4>Loved by over 5 million users from companies like</h4>
              </div>
            </div>
          </div>
          <div class="row">
            <x-brand.paypal />
            <x-brand.netflix />
            <x-brand.xbox />
            <x-brand.instagram />
            <x-brand.pinterest />
            <x-brand.stripe />
          </div>
        </div>
    </section>

    <!-- FAQ -->
    <section class="py-lg-8 py-5">
        <div class="container">
          <div class="row">
            <!-- Row -->
            <div class="mb-8 text-center">
              <h2 class="h1">Frequently Asked Questions</h2>
            </div>
          </div>
          <!-- Row -->
          <div class="row">
            <!-- Col -->
            <div class="col-md-6 col-lg-4 mb-3">
              <h4>Will i be charged now for a FREE trial?</h4>
              <p>Vestibulum pulvinar est at erat laoreet fringilla. Nullam imperdiet, augue non vestibulum triuam quam, at maximus ex mauris a felis.</p>
            </div>
            <!-- Col -->
            <div class="col-md-6 col-lg-4 mb-3">
              <h4>How does a Course subscription work?</h4>
              <p>Donec tempus imperdiet libero quis ultricies. Donec nunc nisi, imperdiet nec porta ultrices, accumsan a nibh.</p>
            </div>
            <!-- Col -->
            <div class="col-md-6 col-lg-4 mb-3">
              <h4>Can I cancel anytime?</h4>
              <p>Yes, Pellentesque habitant morbi tristique senectus et netus fficitur eget lacus eu, gravida blandit sem. Duis aliquam convallis tempor.</p>
            </div>
            <!-- Col -->
            <div class="col-md-6 col-lg-4 mb-3">
              <h4>How long is my personal free trial?</h4>
              <p>Aliquam vel sodales est. Mauris eu dignissim dolor. Praesent scelerisque dolor risus, quis viverra interdum turpis tincidunt interdum.</p>
            </div>
            <!-- Col -->
            <div class="col-md-6 col-lg-4 mb-3">
              <h4>What are Course team plan?</h4>
              <p>Quisque accumsan odio sed congue u eleifend est porttitor nisi lobortis, sit aget dolor rhoncus tincidunt vel a mauris.</p>
            </div>
            <!-- Col -->
            <div class="col-md-6 col-lg-4 mb-3">
              <h4>Are the lectures downloadable?</h4>
              <p>Pellentesque habitant morbi tristique senectus et netus et malesuada fitur eget lacus eu, gravida blandit sem.</p>
            </div>
            <!-- Col -->
            <div class="mt-lg-10 mt-4">
              <!-- Card-->
              <div class="card">
                <!-- Card body -->
                <div class="card-body">
                  <div class="d-lg-flex justify-content-between align-items-center">
                    <h4 class="mb-0">Have other questions?</h4>
                    <span>
                      Send us a mail via:
                      <a href="#" target="_blank">support@swenastar.com</a>
                    </span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
    </section>

    @push('styles')
        <link rel="stylesheet" href="{{ asset('assets/libs/odometer/themes/odometer-theme-default.css') }}" />
    @endpush

    @push('scripts')
        <script src="{{ asset('assets/libs/odometer/odometer.min.js') }}"></script>
        <script src="{{ asset('assets/js/vendors/pricing.js') }}"></script>    
    @endpush
</x-layout.guest>

