<x-layout.verified>
    <section class="pt-5 pb-5">
        <div class="container">
            <!-- Page header -->
            <div class="row align-items-center">
                <x-user-info />
            </div>

            <!-- Content -->
            <div class="row mt-0 mt-md-4">
                <!-- Navbar -->
                <div class="col-lg-3 col-md-4 col-12">
                    @include('student._nav')
                </div>

                <div class="col-lg-9 col-md-8 col-12">
                    <!-- Card -->
                    <div class="card">
                        <!-- Card header -->
                        <div class="card-header">
                            <h3 class="mb-0">Delete your account</h3>
                            <p class="mb-0">Delete or Close your account permanently.</p>
                        </div>
                        <!-- Card body -->
                        <div class="card-body p-4">
                            <span class="text-danger h4">Warning</span>
                            <p>If you close your account, you will be unsubscribed from all your 0 courses, and will lose access forever.</p>
                            <a href="/" class="btn btn-danger">Close My Account</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-layout.verified>