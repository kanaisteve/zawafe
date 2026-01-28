<x-layout.guest>
    <!-- Page Content -->
    <section class="hero-wallpaper">
        <div class="container">
            <!-- Hero Section -->
            {{-- <div class="row align-items-center g-0">
                <div class="col-xl-5 col-lg-6 col-md-12">
                    <div class="py-7">
                        <h1 class="hero-text-white display-4 fw-bold">Swena Star</h1>
                        <p class="text-white-50 mb-4 lead">An event management platform to manage your ticket sales and automate your event management operaions</p>
                        <a href="{{ route('event.filter.list') }}" class="btn btn-primary">Browse Events</a>
                        <a href="{{ route('login') }}" class="btn btn-white">Create Event</a>
                    </div>
                </div>
                <div class="col-xl-7 col-lg-6 col-md-12 text-lg-end text-center">
                    <img src="assets/images/hero/bg-img.jpg" height="450" alt="heroimg"  />
                </div>
            </div> --}}
        </div>
    </section>

    <section class="bg-white py-4 shadow-sm">
        <div class="container">
            <div class="row align-items-center g-0">
                <!-- Features -->
                <div class="col-xl-4 col-lg-4 col-md-6 mb-lg-0 mb-4">
                    <div class="d-flex align-items-center">
                        <span class="icon-shape icon-lg bg-light-primary rounded-circle text-center text-dark-primary fs-4">
                            <i class="fe fe-video"></i>
                        </span>
                        <div class="ms-3">
                            <h4 class="mb-0 fw-semibold">Water and Energy Knowledgebase</h4>
                            {{-- <p class="mb-0">Enjoy a variety of fresh topics</p> --}}
                        </div>
                    </div>
                </div>

                <!-- Features -->
                <div class="col-xl-4 col-lg-4 col-md-6 mb-lg-0 mb-4">
                    <div class="d-flex align-items-center">
                        <span class="icon-shape icon-lg bg-light-primary rounded-circle text-center text-dark-primary fs-4">
                            <i class="fe fe-users"></i>
                        </span>
                        <div class="ms-3">
                            <h4 class="mb-0 fw-semibold">Multi-Stakeholder Collaboration</h4>
                            {{-- <p class="mb-0">Find the right instructor for you</p> --}}
                        </div>
                    </div>
                </div>
                
                <!-- Features -->
                <div class="col-xl-4 col-lg-4 col-md-12">
                    <div class="d-flex align-items-center">
                        <span class="icon-shape icon-lg bg-light-primary rounded-circle text-center fs-4">
                            <i class="fe fe-clock"></i>
                        </span>
                        <div class="ms-3">
                            <h4 class="mb-0 fw-semibold">Networking Opportunities</h4>
                            {{-- <p class="mb-0">Learn on your schedule</p> --}}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Why ZAWAFE -->
    <section class="py-8">
        <div class="container mb-lg-8">
            <div class="row justify-content-center mb-8">
                <div class="col-lg-8 col-md-12 col-12 text-center">
                    <!-- caption -->
                    <span class="text-primary mb-3 d-block text-uppercase fw-semibold ls-xl">Our Mission</span>
                    <h2 class="mb-2 display-5 fw-bold">"Uniting Stakeholders for Water Security and Sustainability Towards Vision 2030"</h2>
                    <p class="lead mb-0">ZAWAFE's mission statement includes key elements that will contribute to the achievement of its aspirations:</p>
                </div>
            </div>
            <!-- row -->
            <div class="row">
              <x-why-us.user-friendly />
              <x-why-us.suite />
              <x-why-us.automation />
              <x-why-us.insights />
            </div>
        </div>
    </section>
    
    <!--upcoming webinars-->
    <section class="py-lg-8 py-6">
        <div class="container my-lg-8">
          <div class="row">
            <div class="col-xl-6 col-md-12 col-12">
              <div class="mb-lg-8 mb-6">
                <h2 class="h1 fw-bold">
                  Upcoming
                  <u class="text-primary"><span class="text-primary">Events</span></u>
                </h2>
                <p class="lead mb-0">Events at ZAWAFE are amazing opportunities to have fun and learn.</p>
              </div>
            </div>
          </div>
          <div class="table-responsive-xl pb-6">
            <div class="row row-cols-lg-3 row-cols-1 flex-nowrap">
              @if ($upcoming_events->count() > 0)
                @foreach($upcoming_events as $event)
                  <div class="col">
                    <div class="card mb-4 mb-xl-0 card-hover border">
                      <a href="{{ route('event.registration', $event->slug) }}">
                        {{-- <img src="../../assets/images/course/course-react.jpg" alt="course" class="card-img-top"> --}}
                        <img src="{{  (!empty($event->image)) ? asset($event->image) : asset('uploads/avatar.png') }}" 
                            alt="event" 
                            class="card-img-top"
                        >
                      </a>
                      <div class="card-body">
                        <h3 class="mb-4 text-truncate">
                          <a href="{{ route('event.registration', $event->slug) }}" class="text-inherit">{{ $event->title }}</a>
                        </h3>
                        <div class="mb-4">
                          <div class="mb-3 lh-1">
                            <span class="me-1">
                              <i class="bi bi-calendar-check"></i>
                            </span>
                            <span>{{ $event->full_start_date }}</span>
                          </div>
                          <div class="lh-1">
                            <span class="align-text-top me-1">
                              <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" class="bi bi-clock" viewBox="0 0 16 16">
                                <path d="M8 3.5a.5.5 0 0 0-1 0V9a.5.5 0 0 0 .252.434l3.5 2a.5.5 0 0 0 .496-.868L8 8.71V3.5z" />
                                <path d="M8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16zm7-8A7 7 0 1 1 1 8a7 7 0 0 1 14 0z" />
                              </svg>
                            </span>
                            <span>{{ $event->start_time }} – {{ $event->due_time }}</span>
                          </div>
                        </div>
                        <a href="{{ route('event.registration', $event->slug) }}" class="btn btn-light-primary text-primary">Register Now</a>
                      </div>
                    </div>
                  </div>
                @endforeach
              @else 
                <p class="text-center pt-3">No upcoming events found.</p>
              @endif
            </div>
          </div>
        </div>
    </section>
    <!--/upcoming webinars-->
    
    <!-- Top Categories-->
    <section class="pt-5 pb-8 bg-light-gradient-bottom">
        <div class="container mb-lg-8">
            <div class="row">
                <div class="col-md-12">
                    <div class="mb-8">
                        <span class="text-primary mb-3 d-block text-uppercase fw-semibold ls-lg">Top Categories</span>
                        <h2 class="mb-1 display-4 fw-bold">ZAWAFE's top events</h2>
                        <p class="mb-0 lead">Choose from different events with new additions published every month</p>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <!-- Nav tab -->
                    <x-tab.nav />
    
                    <!-- Tab content -->
                    <x-tab.content :events="$events" :workshop_events="$workshop_events" :forum_events="$forum_events" :webinar_events="$webinar_events" :other_events="$other_events"  />
                    {{-- <x-tab.content :$events :$workshopEvents :$forumEvents :$webinarEvents :$otherEvents  /> --}}
                </div>
            </div>
        </div>
    </section>
    
    <!-- Event Speakers -->
    <section class="py-8">
        <div class="container my-lg-8">
            <div class="row justify-content-center">
                <!-- caption -->
                <div class="col-lg-8 col-md-12 col-12">
                    <div class="mb-8 text-center">
                        <span class="text-primary mb-3 d-block text-uppercase fw-semibold ls-xl">World-class Event Speakers</span>
                        <h2 class="mb-2 display-4 fw-bold">Speakers with Industry Expert</h2>
                        <p class="lead mb-0">ZAWAFE event speakers are icons, experts, and industry rock stars excited to create memorable experiences for their attendees.</p>
                    </div>
                </div>
            </div>
            <!-- row -->
            <div class="row">
                <div class="col-xl-3 col-lg-4 col-md-6 col-12">
                    <x-speaker.speaker-1 />
                </div>
                <div class="col-xl-3 col-lg-4 col-md-6 col-12">
                    <x-speaker.speaker-2 />
                </div>
                <div class="col-xl-3 col-lg-4 col-md-6 col-12">
                    <x-speaker.speaker-3 />
                </div>
                <div class="col-xl-3 col-lg-4 col-md-6 col-12 d-lg-none d-xl-block">
                    <x-speaker.speaker-4 />
                </div>
                <!-- btn -->
                <div class="col-md-12 mt-3 text-center">
                    <x-btn.text>See All</x-btn.text>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Become a Partner -->
    <section class="py-8">
        <div class="container mb-lg-8">
            <div class="row mb-4 justify-content-center">
                <div class="col-lg-11 col-md-12">
                    <div class="row align-items-center">
                        <div class="col-md-12 col-12 mb-4">
                            <x-avatar-group />
                        </div>
                        <!-- heading -->
                        <div class="col-lg-4 col-md-5 col-12 mb-6">
                            <h1 class="display-3 fw-bold">Become a ZAWAFE Partner</h1>
                        </div>
                        <div class="offset-lg-1 col-lg-6 col-md-7 col-12 mb-6">
                            <!-- para -->
                            <p class="lead mb-0">Leading organizations and businesses partner with ZAWAFE to enhance event experiences and expand their reach. We provide the tools and network to maximize your brand’s visibility and engagement.</p>
                        </div>
                    </div>
                    <!-- row -->
                    <div class="row">
                        <x-value-prop.expand-reach />
                        <x-value-prop.collaborations />
                        <x-value-prop.brand-visibility />
                        <!-- btn -->
                        <div class="col-md-12 mt-3">
                            <x-btn.text>Partner Today</x-btn.text>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    
        <!-- Testimonials -->
        {{-- <div class="container">
                <hr class="my-8">
                <div class="row justify-content-center">
                    <div class="col-lg-8 col-md-12 col-12 text-center">
                        <div class="mb-8">
                            <!-- caption -->
                            <span class="text-primary mb-3 d-block text-uppercase fw-semibold ls-xl">Testimonials</span>
                            <h2 class="mb-2 display-4 fw-bold">Don’t just take our word for it.</h2>
                            <p class="lead mb-0">12+ million people are already streaming their events on Swena Star.</p>
                        </div>
                    </div>
                </div>
                <!-- row -->
                <div class="row mb-8">
                    <!-- col -->
                    <div class="col-md-12">
                        <div class="position-relative">
                            <!-- controls -->
    
                            <!-- slider -->
                            <div class="sliderTestimonial">
                                <x-testimonial.one />
                                <x-testimonial.two />
                                <x-testimonial.three />
                                <x-testimonial.four />
                            </div>
                            <ul class="controls-testimonial controls" id="sliderTestimonialControls">
                                <li class="prev me-md-1">
                                    <i class="fe fe-chevron-left"></i>
                                </li>
                                <li class="next ms-md-1">
                                    <i class="fe fe-chevron-right"></i>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
        </div> --}}
    </section>

    {{-- <div class="container">
        <hr class="my-8">
    </div> --}}
</x-layout.guest>