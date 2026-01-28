<x-layout.verified>
    
    <section class="pt-5 pb-5">
        <div class="container">
          <!-- User info -->
          <div class="row align-items-center">
            <x-user-info />
          </div>

            <!-- Content -->
            <div class="row mt-0 mt-md-4">
                <div class="col-lg-3 col-md-4 col-12">
                    @include('student._nav')
                </div>

                <!-- Quiz Result -->
                <div class="col-lg-9 col-md-8 col-12">
                    <!-- card -->
                    <div class="card">
                        <!-- card body -->
                        <div class="card-body p-10 text-center">
                            <!-- text -->
                            <div class="mb-4">
                                <h2>🎉 Congratulations. You passed!</h2>
                                <p class="mb-0 px-lg-8">You are successfully completed the quiz. Now you click on finish and back to your quiz page.</p>
                            </div>
                            <!-- chart -->
                            <div class="d-flex justify-content-center">
                                <div class="resultChart"></div>
                            </div>

                            <!-- text -->
                            <div class="mt-3">
                                <span>
                                    Your Score:
                                    <span class="text-dark">85.83% (85.83 points)</span>
                                </span>
                                <br />
                                <span class="mt-2 d-block">
                                    Passing Score:
                                    <span class="text-dark">80%</span>
                                </span>
                            </div>

                            <!-- btn -->
                            <div class="mt-5">
                                <a href="#" class="btn btn-primary">Finish</a>
                                <a href="#" class="btn btn-outline-secondary ms-2">
                                    Share
                                    <i class="fe fe-external-link"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @push('scripts')
        <script src="{{ asset('assets/libs/apexcharts/dist/apexcharts.min.js') }}"></script>
        <script src="{{ asset('assets/js/vendors/chart.js') }}a"></script>
    @endpush
</x-layout.verified>