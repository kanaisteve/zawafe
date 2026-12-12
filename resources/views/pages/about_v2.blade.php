<x-layout.guest>
    <!-- Page Content -->
    <section class="py-8 bg-auto bg-light">
        <div class="container my-lg-8">
            <x-hero-section />
        </div>
    </section>
    
    <!-- Sponsers -->
    <div class="bg-white py-8">
        <div class="container mt-lg-6">
            <!-- row -->
            <div class="row justify-content-center mb-6">
                <!-- caption -->
                <div class="col-lg-8 col-md-12 col-12 text-center">
                    <span class="text-primary mb-0 d-block text-uppercase fw-semibold ls-xl">Sponsers</span>
                </div>
            </div>
    
            <!-- row -->
            <div class="table-responsive-lg">
                <div class="row flex-nowrap">
                    <!-- Stripe logo -->
                    <x-partner-logo.stripe />
                    <!-- Airbnb logo -->
                    <x-partner-logo.airbnb />
                    <!-- Pinterest logo -->
                    <x-partner-logo.pinterest />
                    <!-- Discord logo -->
                    <x-partner-logo.discord />
                    <!-- Intercom logo -->
                    <x-partner-logo.intercom />
                    <!-- Netflix logo -->
                    <x-partner-logo.netflix />
                </div>
            </div>
        </div>
    </div>
    
    <!-- Why Swena Star -->
    <section class="py-8">
        <div class="container mb-lg-8">
            <div class="row justify-content-center mb-8">
                <div class="col-lg-8 col-md-12 col-12 text-center">
                    <!-- caption -->
                    <span class="text-primary mb-3 d-block text-uppercase fw-semibold ls-xl">Why Choose Swena Star</span>
                    <h2 class="mb-2 display-4 fw-bold">Manage Entire Event Lifecycle Seamlessly</h2>
                    <p class="lead mb-0">Explore new events, deepen exiting passions, and get lost in moment. What you find might surprise and inspire you</p>
                </div>
            </div>
            <!-- row -->
            <div class="row">
                <x-why-us.suite />
                <x-why-us.automation />
                <x-why-us.insights />
                <x-why-us.user-friendly />
            </div>
        </div>
    </section>
    
    <!-- Top Categories-->
    <section class="pt-5 pb-8 bg-light-gradient-bottom">
        <div class="container mb-lg-8">
            <div class="row">
                <div class="col-md-12">
                    <div class="mb-8">
                        <span class="text-primary mb-3 d-block text-uppercase fw-semibold ls-lg">Top Categories</span>
                        <h2 class="mb-1 display-4 fw-bold">Africa's top events</h2>
                        <p class="mb-0 lead">Choose from 10,0000 events with new additions published every month</p>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <!-- Nav tab -->
                    <x-tab.nav />
    
                    <!-- Tab content -->
                    <x-tab.content />
                </div>
            </div>
        </div>
    </section>
    
    <!-- Event Organizers -->
    <section class="py-8">
        <div class="container my-lg-8">
            <div class="row justify-content-center">
                <!-- caption -->
                <div class="col-lg-8 col-md-12 col-12">
                    <div class="mb-8 text-center">
                        <span class="text-primary mb-3 d-block text-uppercase fw-semibold ls-xl">World-class Event Organizers</span>
                        <h2 class="mb-2 display-4 fw-bold">Events Organized by Industry Expert</h2>
                        <p class="lead mb-0">Swena Star event organizers are icons, experts, and industry rock stars excited to create memorable experiences for their attendees.</p>
                    </div>
                </div>
            </div>
            <!-- row -->
            <div class="row">
                <div class="col-xl-3 col-lg-4 col-md-6 col-12">
                    <x-event-organizer.event-solutions />
                </div>
                <div class="col-xl-3 col-lg-4 col-md-6 col-12">
                    <x-event-organizer.africast />
                </div>
                <div class="col-xl-3 col-lg-4 col-md-6 col-12">
                    <x-event-organizer.pinnacle-creations />
                </div>
                <div class="col-xl-3 col-lg-4 col-md-6 col-12 d-lg-none d-xl-block">
                    <x-event-organizer.sound-wave />
                </div>
                <!-- btn -->
                <div class="col-md-12 mt-3 text-center">
                    <x-btn.text>See All</x-btn.text>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Become an Event Organizer -->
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
                            <h1 class="display-3 fw-bold">Become an Event Organizer</h1>
                        </div>
                        <div class="offset-lg-1 col-lg-6 col-md-7 col-12 mb-6">
                            <!-- para -->
                            <p class="lead mb-0">Top Event Organizers from around the world manage millions of events on SwenaStar. We provide the tools to streamline event operations, freeing up your time to focus on creating memorable experiences for your attendees.</p>
                        </div>
                    </div>
                    <!-- row -->
                    <div class="row">
                        <x-value-prop.ticket-sales />
                        <x-value-prop.streamlined-operations />
                        <x-value-prop.community />
                        <!-- btn -->
                        <div class="col-md-12 mt-3">
                            <x-btn.text>Start Planning Today</x-btn.text>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    
        <!-- Testimonials -->
        <div class="container">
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
        </div>
    </section>
    
    <!-- call to action -->
    <section class="py-8 bg-gray-200" style="background: url({{ asset('assets/images/background/course-graphics.svg') }}) no-repeat; background-size: cover; background-position: top center">
        <x-cta />
    </section>
</x-layout.guest>