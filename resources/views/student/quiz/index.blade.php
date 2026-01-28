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

            <div class="col-lg-9 col-md-8 col-12">
                <!-- Card -->
                <div class="card border-0">
                    <!-- Card body -->
                    <div class="card-body p-10">
                        <div class="text-center">
                            <!-- img -->
                            <img src="{{ asset('assets/images/svg/survey-img.svg') }}" alt="survey" class="img-fluid" />
                            
                            <!-- text -->
                            <div class="px-lg-8">
                                <h1>Welcome to Quiz</h1>
                                <p class="mb-0">Engage live or asynchronously with quiz and poll questions that participants complete at their own pace.</p>
                                <a href="{{ route('student.quiz.start') }}" class="btn btn-primary mt-4">Start Your Quiz</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
          </div>
        </div>
    </section>
</x-layout.verified>