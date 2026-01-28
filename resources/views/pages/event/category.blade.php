<x-layout.verified>
    <section class="py-4 py-lg-6 bg-primary">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-12">
                    <div>
                        <h1 class="text-white mb-1 display-4">Music Events</h1>
                        <p class="mb-0 text-white lead">6,979,934 attendees are attending Music Events on Swena.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Content -->
    <section class="py-7">
        <div class="container">
            <div class="row mb-6">
                <div class="col-md-12">
                    <!-- Nav -->
                    <ul class="nav nav-lb-tab mb-6" id="tab" role="tablist">
                        <li class="nav-item ms-0" role="presentation">
                            <a class="nav-link active" id="most-popular-tab" data-bs-toggle="pill" href="#most-popular" role="tab" aria-controls="most-popular" aria-selected="true">
                                Most Popular
                            </a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a class="nav-link" id="trending-tab" data-bs-toggle="pill" href="#trending" role="tab" aria-controls="trending" aria-selected="false">Trending</a>
                        </li>
                    </ul>
                    <!-- Tab Content -->
                    <div class="tab-content" id="tabContent">
                        <!-- Most Popular -->
                        <div class="tab-pane fade show active" id="most-popular" role="tabpanel" aria-labelledby="most-popular-tab">
                            <div class="row">
                                <!-- Black na white -->
                                <div class="col-lg-3 col-md-6 col-12">
                                    <!-- Card -->
                                    <div class="card mb-4 card-hover">
                                        <a href="{{ route('event.single') }}">
                                            <img src="{{ asset('assets/images/event/black-na-white.jfif') }}" alt="event" class="card-img-top" />
                                        </a>
                                        <!-- Card Body -->
                                        <div class="card-body">
                                            <h4 class="mb-2 text-truncate-line-2"><a href="{{ route('event.single') }}" class="text-inherit">Black na white</a></h4>
                                            <!-- Category -->
                                            <div class="lh-1 mb-3">
                                                <span class="fs-6">Food & Drinks</span>
                                            </div>
                                            <!-- Date and Time -->
                                            <div class="row align-items-center g-0">
                                                <div class="col">
                                                    <span>Fri, 1 Feb 2024</span>
                                                </div>
                                                <div class="col-auto">
                                                    <span>12:45</span>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- Card Footer -->
                                        <div class="card-footer">
                                            <!-- Row -->
                                            <div class="row align-items-center g-0">
                                                <div class="col ms-2">
                                                    <span>ZMW 100.00</span>
                                                </div>
                                                <div class="col-auto">
                                                    <a href="#" class="text-reset bookmark">
                                                        <i class="fe fe-bookmark fs-4"></i>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- EPMA Eastern Province -->
                                <div class="col-lg-3 col-md-6 col-12">
                                    <div class="card mb-4 card-hover">
                                        <a href="{{ route('event.single') }}"><img src="{{ asset('assets/images/event/epma-eastern-province.jfif') }}" alt="event" class="card-img-top" /></a>
                                        <!-- Card Body -->
                                        <div class="card-body">
                                            <h4 class="mb-2 text-truncate-line-2"><a href="{{ route('course.single') }}" class="text-inherit">EPMA Eastern Province</a></h4>
                                            <!-- Category -->
                                            <div class="lh-1 mb-3">
                                                <span class="fs-6">Food & Drinks</span>
                                            </div>
                                            <!-- Date and Time -->
                                            <div class="row align-items-center g-0">
                                                <div class="col">
                                                    <span>Fri, 1 Feb 2024</span>
                                                </div>
                                                <div class="col-auto">
                                                    <span>12:45</span>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- Card Footer -->
                                        <div class="card-footer">
                                            <!-- Row -->
                                            <div class="row align-items-center g-0">
                                                <div class="col ms-2">
                                                    <span>ZMW 300.00</span>
                                                </div>
                                                <div class="col-auto">
                                                    <a href="#" class="text-reset bookmark">
                                                        <i class="fe fe-bookmark fs-4"></i>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Mosi Music Festival -->
                                <div class="col-lg-3 col-md-6 col-12">
                                    <!-- Card -->
                                    <div class="card mb-4 card-hover">
                                        <a href="{{ route('event.single') }}"><img src="{{ asset('assets/images/event/mosi-music-festival.jfif') }}" alt="event" class="card-img-top" /></a>
                                        <!-- Card Body -->
                                        <div class="card-body">
                                            <h4 class="mb-2 text-truncate-line-2"><a href="{{ route('event.single') }}" class="text-inherit">Mosi Music Festival</a></h4>
                                            <!-- Category -->
                                            <div class="lh-1 mb-3">
                                                <span class="fs-6">Food & Drinks</span>
                                            </div>
                                            <!-- Date and Time -->
                                            <div class="row align-items-center g-0">
                                                <div class="col">
                                                    <span>Fri, 1 Feb 2024</span>
                                                </div>
                                                <div class="col-auto">
                                                    <span>12:45</span>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- Card Footer -->
                                        <div class="card-footer">
                                            <!-- Row -->
                                            <div class="row align-items-center g-0">
                                                <div class="col ms-2">
                                                    <span>ZMW 200.00</span>
                                                </div>
                                                <div class="col-auto">
                                                    <a href="#" class="text-reset bookmark">
                                                        <i class="fe fe-bookmark fs-4"></i>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Jazz Festival -->
                                <div class="col-lg-3 col-md-6 col-12">
                                    <!-- Card -->
                                    <div class="card mb-4 card-hover">
                                        <a href="{{ route('event.single') }}"><img src="{{ asset('assets/images/event/jazz-festival.jfif') }}" alt="event" class="card-img-top" /></a>
                                        <!-- Card Body -->
                                        <div class="card-body">
                                            <h4 class="mb-2 text-truncate-line-2"><a href="{{ route('event.single') }}" class="text-inherit">Jazz Festival</a></h4>
                                            <!-- Category -->
                                            <div class="lh-1 mb-3">
                                                <span class="fs-6">Food & Drinks</span>
                                            </div>
                                            <!-- Date and Time -->
                                            <div class="row align-items-center g-0">
                                                <div class="col">
                                                    <span>Fri, 1 Feb 2024</span>
                                                </div>
                                                <div class="col-auto">
                                                    <span>12:45</span>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- Card Footer -->
                                        <div class="card-footer">
                                            <!-- Row -->
                                            <div class="row align-items-center g-0">
                                                <div class="col ms-2">
                                                    <span>ZMW 600.00</span>
                                                </div>
                                                <div class="col-auto">
                                                    <a href="#" class="text-reset bookmark">
                                                        <i class="fe fe-bookmark fs-4"></i>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Trending -->
                        <div class="tab-pane fade" id="trending" role="tabpanel" aria-labelledby="trending-tab">
                            <div class="row">
                                <!-- Fruticana Color Festival -->
                                <div class="col-lg-3 col-md-6 col-12">
                                    <!-- Card -->
                                    <div class="card mb-4 card-hover">
                                        <a href="{{ route('event.single') }}"><img src="{{ asset('assets/images/event/fruticana-color-festival-2024.jfif') }}" alt="event" class="card-img-top" /></a>
                                        <!-- Card Body -->
                                        <div class="card-body">
                                            <h4 class="mb-2 text-truncate-line-2"><a href="{{ route('event.single') }}" class="text-inherit">Fruticana Color Festival</a></h4>
                                            <!-- Category -->
                                            <div class="lh-1 mb-3">
                                                <span class="fs-6">Food & Drinks</span>
                                            </div>
                                            <!-- Date and Time -->
                                            <div class="row align-items-center g-0">
                                                <div class="col">
                                                    <span>Fri, 1 Feb 2024</span>
                                                </div>
                                                <div class="col-auto">
                                                    <span>12:45</span>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- Card Footer -->
                                        <div class="card-footer">
                                            <!-- Row -->
                                            <div class="row align-items-center g-0">
                                                <div class="col ms-2">
                                                    <span>ZMW 200.00</span>
                                                </div>
                                                <div class="col-auto">
                                                    <a href="#" class="text-reset bookmark">
                                                        <i class="fe fe-bookmark fs-4"></i>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                 <!-- Live Band -->
                                <div class="col-lg-3 col-md-6 col-12">
                                    <!-- Card -->
                                    <div class="card mb-4 card-hover">
                                        <a href="{{ route('event.single') }}"><img src="{{ asset('assets/images/event/live-band.jfif') }}" alt="event" class="card-img-top" /></a>
                                        <!-- Card Body -->
                                        <div class="card-body">
                                            <h4 class="mb-2 text-truncate-line-2"><a href="{{ route('event.single') }}" class="text-inherit">Food and Drinks</a></h4>
                                            <!-- Category -->
                                            <div class="lh-1 mb-3">
                                                <span class="fs-6">Food & Drinks</span>
                                            </div>
                                            <!-- Date and Time -->
                                            <div class="row align-items-center g-0">
                                                <div class="col">
                                                    <span>Fri, 1 Feb 2024</span>
                                                </div>
                                                <div class="col-auto">
                                                    <span>12:45</span>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- Card Footer -->
                                        <div class="card-footer">
                                            <!-- Row -->
                                            <div class="row align-items-center g-0">
                                                <div class="col ms-2">
                                                    <span>ZMW 300.00</span>
                                                </div>
                                                <div class="col-auto">
                                                    <a href="#" class="text-reset bookmark">
                                                        <i class="fe fe-bookmark fs-4"></i>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Jazz Festival -->
                                <div class="col-lg-3 col-md-6 col-12">
                                    <!-- Card -->
                                    <div class="card mb-4 card-hover">
                                        <a href="{{ route('event.single') }}"><img src="{{ asset('assets/images/event/jazz-festival.jfif') }}" alt="event" class="card-img-top" /></a>
                                        <!-- Card Body -->
                                        <div class="card-body">
                                            <h4 class="mb-2 text-truncate-line-2"><a href="{{ route('event.single') }}" class="text-inherit">Jazz Festival</a></h4>
                                            <!-- Category -->
                                            <div class="lh-1 mb-3">
                                                <span class="fs-6">Food & Drinks</span>
                                            </div>
                                            <!-- Date and Time -->
                                            <div class="row align-items-center g-0">
                                                <div class="col">
                                                    <span>Fri, 1 Feb 2024</span>
                                                </div>
                                                <div class="col-auto">
                                                    <span>12:45</span>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- Card Footer -->
                                        <div class="card-footer">
                                            <!-- Row -->
                                            <div class="row align-items-center g-0">
                                                <div class="col ms-2">
                                                    <span>ZMW 500.00</span>
                                                </div>
                                                <div class="col-auto">
                                                    <a href="#" class="text-reset bookmark">
                                                        <i class="fe fe-bookmark fs-4"></i>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Gospel Music Festival -->
                                <div class="col-lg-3 col-md-6 col-12">
                                    <!-- Card -->
                                    <div class="card mb-4 card-hover">
                                        <a href="{{ route('event.single') }}"><img src="{{ asset('assets/images/event/gospel-music-fest.jfif') }}" alt="course" class="card-img-top" /></a>
                                        <!-- Card Body -->
                                        <div class="card-body">
                                            <h4 class="mb-2 text-truncate-line-2"><a href="{{ route('event.single') }}" class="text-inherit">Gospel Music Fest</a></h4>
                                            <!-- Category -->
                                            <div class="lh-1 mb-3">
                                                <span class="fs-6">Food & Drinks</span>
                                            </div>
                                            <!-- Date and Time -->
                                            <div class="row align-items-center g-0">
                                                <div class="col">
                                                    <span>Fri, 1 Feb 2024</span>
                                                </div>
                                                <div class="col-auto">
                                                    <span>12:45</span>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- Card Footer -->
                                        <div class="card-footer">
                                            <!-- Row -->
                                            <div class="row align-items-center g-0">
                                                <div class="col ms-2">
                                                    <span>ZMW 600.00</span>
                                                </div>
                                                <div class="col-auto">
                                                    <a href="#" class="text-reset bookmark">
                                                        <i class="fe fe-bookmark fs-4"></i>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Content -->
            <div class="row">
                <div class="col-lg-12 col-md-12 col-12">
                    <div class="mb-5">
                        <h2 class="mb-1">Popular Event Planners</h2>
                        <p class="mb-0">Popular event planners in Music Events.</p>
                    </div>
                </div>
            </div>
            <div class="row mb-6">
                <div class="col-lg-3 col-md-6 col-12">
                    <!-- Card -->
                    <div class="card mb-4">
                        <!-- Card body -->
                        <div class="card-body">
                            <div class="text-center">
                                <img src="{{ asset('assets/images/avatar/avatar-11.jpg') }}" class="rounded-circle avatar-xl mb-3" alt="avatar" />
                                <h4 class="mb-0">Wade Warren</h4>
                                <p class="mb-0 fs-6">Event Planner</p>
                            </div>
                            <div class="d-flex justify-content-between border-bottom py-2 mt-4">
                                <span>Attendees</span>
                                <span class="text-dark">50,274</span>
                            </div>
                            <div class="d-flex justify-content-between border-bottom py-2">
                                <span>Event Planner Rating</span>
                                <span class="text-warning lh-1">
                                    4.5
                                    <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                        <path
                                            d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                                    </svg>
                                </span>
                            </div>
                            <div class="d-flex justify-content-between pt-2">
                                <span>Events</span>
                                <span class="text-dark">12</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-12">
                    <!-- Card -->
                    <div class="card mb-4">
                        <!-- Card body -->
                        <div class="card-body">
                            <div class="text-center">
                                <img src="{{ asset('assets/images/avatar/avatar-13.jpg') }}" class="rounded-circle avatar-xl mb-3" alt="avatar" />
                                <h4 class="mb-0">Dianna Smiley</h4>
                                <p class="mb-0 fs-6">Event Planner</p>
                            </div>
                            <div class="d-flex justify-content-between border-bottom py-2 mt-4">
                                <span>Attendees</span>
                                <span class="text-dark">1,004</span>
                            </div>
                            <div class="d-flex justify-content-between border-bottom py-2">
                                <span>Event Planner Rating</span>
                                <span class="text-warning lh-1">
                                    4.5
                                    <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                        <path
                                            d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                                    </svg>
                                </span>
                            </div>
                            <div class="d-flex justify-content-between pt-2">
                                <span>Events</span>
                                <span class="text-dark">42</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 col-12">
                    <!-- Card -->
                    <div class="card mb-4">
                        <!-- Card body -->
                        <div class="card-body">
                            <div class="text-center">
                                <img src="{{ asset('assets/images/avatar/avatar-14.jpg') }}" class="rounded-circle avatar-xl mb-3" alt="avatar" />
                                <h4 class="mb-0">Esther Howard</h4>
                                <p class="mb-0 fs-6">Event Planner</p>
                            </div>
                            <div class="d-flex justify-content-between border-bottom py-2 mt-4">
                                <span>Attendees</span>
                                <span class="text-dark">26,060</span>
                            </div>
                            <div class="d-flex justify-content-between border-bottom py-2">
                                <span>Event Planner Rating</span>
                                <span class="text-warning lh-1">
                                    4.5
                                    <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                        <path
                                            d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                                    </svg>
                                </span>
                            </div>
                            <div class="d-flex justify-content-between pt-2">
                                <span>Event</span>
                                <span class="text-dark">3</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-12">
                    <!-- Card -->
                    <div class="card mb-4">
                        <!-- Card body -->
                        <div class="card-body">
                            <div class="text-center">
                                <img src="{{ asset('assets/images/avatar/avatar-15.jpg') }}" class="rounded-circle avatar-xl mb-3" alt="avatar" />
                                <h4 class="mb-0">Guy Hawkins</h4>
                                <p class="mb-0 fs-6">Event Planner</p>
                            </div>
                            <div class="d-flex justify-content-between border-bottom py-2 mt-4">
                                <span>Attendees</span>
                                <span class="text-dark">2,345</span>
                            </div>
                            <div class="d-flex justify-content-between border-bottom py-2">
                                <span>Event Planner Rating</span>
                                <span class="text-warning lh-1">
                                    4.5
                                    <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                        <path
                                            d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                                    </svg>
                                </span>
                            </div>
                            <div class="d-flex justify-content-between pt-2">
                                <span>Events</span>
                                <span class="text-dark">2</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Content -->
            <div class="row">
                <div class="col-lg-12 col-md-12 col-12">
                    <div class="mb-5">
                        <h2 class="mb-1">Free Music Events</h2>
                        <p class="mb-0">Bite-sized event experiences in minutes</p>
                    </div>
                </div>
            </div>

            <div class="row mb-6">
                <!-- Gospel Music Festival -->
                <div class="col-lg-3 col-md-6 col-12">
                    <!-- Card -->
                    <div class="card mb-4 card-hover">
                        <a href="{{ route('event.single') }}"><img src="{{ asset('assets/images/event/gospel-music-fest.jfif') }}" alt="course" class="card-img-top" /></a>
                        <!-- Card Body -->
                        <div class="card-body">
                            <h4 class="mb-2 text-truncate-line-2"><a href="{{ route('event.single') }}" class="text-inherit">Gospel Music Fest</a></h4>
                            <!-- Category -->
                            <div class="lh-1 mb-3">
                                <span class="fs-6">Food & Drinks</span>
                            </div>
                            <!-- Date and Time -->
                            <div class="row align-items-center g-0">
                                <div class="col">
                                    <span>Fri, 1 Feb 2024</span>
                                </div>
                                <div class="col-auto">
                                    <span>12:45</span>
                                </div>
                            </div>
                        </div>
                        <!-- Card Footer -->
                        <div class="card-footer">
                            <!-- Row -->
                            <div class="row align-items-center g-0">
                                <div class="col ms-2">
                                    <span>ZMW 600.00</span>
                                </div>
                                <div class="col-auto">
                                    <a href="#" class="text-reset bookmark">
                                        <i class="fe fe-bookmark fs-4"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Live Band -->
                <div class="col-lg-3 col-md-6 col-12">
                    <!-- Card -->
                    <div class="card mb-4 card-hover">
                        <a href="{{ route('event.single') }}"><img src="{{ asset('assets/images/event/live-band.jfif') }}" alt="event" class="card-img-top" /></a>
                        <!-- Card Body -->
                        <div class="card-body">
                            <h4 class="mb-2 text-truncate-line-2"><a href="{{ route('event.single') }}" class="text-inherit">Live Band</a></h4>
                            <!-- Category -->
                            <div class="lh-1 mb-3">
                                <span class="fs-6">Food & Drinks</span>
                            </div>
                            <!-- Date and Time -->
                            <div class="row align-items-center g-0">
                                <div class="col">
                                    <span>Fri, 1 Feb 2024</span>
                                </div>
                                <div class="col-auto">
                                    <span>12:45</span>
                                </div>
                            </div>
                        </div>
                        <!-- Card Footer -->
                        <div class="card-footer">
                            <!-- Row -->
                            <div class="row align-items-center g-0">
                                <div class="col ms-2">
                                    <span>ZMW 300.00</span>
                                </div>
                                <div class="col-auto">
                                    <a href="#" class="text-reset bookmark">
                                        <i class="fe fe-bookmark fs-4"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Worship Festival -->
                <div class="col-lg-3 col-md-6 col-12">
                    <!-- Card -->
                    <div class="card mb-4 card-hover">
                        <a href="{{ route('event.single') }}"><img src="{{ asset('assets/images/event/worship-festival.jfif') }}" alt="event" class="card-img-top" /></a>
                        <!-- Card Body -->
                        <div class="card-body">
                            <h4 class="mb-2 text-truncate-line-2"><a href="{{ route('event.single') }}" class="text-inherit">Worship Festival</a></h4>
                            <!-- Category -->
                            <div class="lh-1 mb-3">
                                <span class="fs-6">Food & Drinks</span>
                            </div>
                            <!-- Date and Time -->
                            <div class="row align-items-center g-0">
                                <div class="col">
                                    <span>Fri, 1 Feb 2024</span>
                                </div>
                                <div class="col-auto">
                                    <span>12:45</span>
                                </div>
                            </div>
                        </div>
                        <!-- Card Footer -->
                        <div class="card-footer">
                            <!-- Row -->
                            <div class="row align-items-center g-0">
                                <div class="col ms-2">
                                    <span>ZMW 100.00</span>
                                </div>
                                <div class="col-auto">
                                    <a href="#" class="text-reset bookmark">
                                        <i class="fe fe-bookmark fs-4"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Mercy Chinwo -->
                <div class="col-lg-3 col-md-6 col-12">
                    <!-- Card -->
                    <div class="card mb-4 card-hover">
                        <a href="{{ route('event.single') }}"><img src="{{ asset('assets/images/event/live-band-bo-jangles.jfif') }}" alt="event" class="card-img-top" /></a>
                        <!-- Card Body -->
                        <div class="card-body">
                            <h4 class="mb-2 text-truncate-line-2"><a href="{{ route('event.single') }}" class="text-inherit">The Optimistic Band</a></h4>
                            <!-- Category -->
                            <div class="lh-1 mb-3">
                                <span class="fs-6">Food & Drinks</span>
                            </div>
                            <!-- Date and Time -->
                            <div class="row align-items-center g-0">
                                <div class="col">
                                    <span>Fri, 1 Feb 2024</span>
                                </div>
                                <div class="col-auto">
                                    <span>12:45</span>
                                </div>
                            </div>
                        </div>
                        <!-- Card Footer -->
                        <div class="card-footer">
                            <!-- Row -->
                            <div class="row align-items-center g-0">
                                <div class="col ms-2">
                                    <span>ZMW 100.00</span>
                                </div>
                                <div class="col-auto">
                                    <a href="#" class="text-reset bookmark">
                                        <i class="fe fe-bookmark fs-4"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Content -->
            <div class="row">
                <div class="col-lg-12 col-md-12 col-12">
                    <div class="mb-5">
                        <h2 class="mb-1">All Music events</h2>
                        <p class="mb-0">
                            Discover a world of music events with our platform. Whether you’re into rock, jazz, or electronic, our events cater to all tastes. Explore performances, from local bands to international stars. Find your next favorite gig on Swena Star today!
                        </p>
                    </div>
                </div>
            </div>
            <div class="row">
                <!-- Fruticana Color Festival -->
                <div class="col-lg-3 col-md-6 col-12">
                    <!-- Card -->
                    <div class="card mb-4 card-hover">
                        <a href="{{ route('event.single') }}"><img src="{{ asset('assets/images/event/fruticana-color-festival-2024.jfif') }}" alt="event" class="card-img-top" /></a>
                        <!-- Card Body -->
                        <div class="card-body">
                            <h4 class="mb-2 text-truncate-line-2"><a href="{{ route('event.single') }}" class="text-inherit">Fruticana Color Festival</a></h4>
                            <!-- Category -->
                            <div class="lh-1 mb-3">
                                <span class="fs-6">Food & Drinks</span>
                            </div>
                            <!-- Date and Time -->
                            <div class="row align-items-center g-0">
                                <div class="col">
                                    <span>Fri, 1 Feb 2024</span>
                                </div>
                                <div class="col-auto">
                                    <span>12:45</span>
                                </div>
                            </div>
                        </div>
                        <!-- Card Footer -->
                        <div class="card-footer">
                            <!-- Row -->
                            <div class="row align-items-center g-0">
                                <div class="col ms-2">
                                    <span>ZMW 200.00</span>
                                </div>
                                <div class="col-auto">
                                    <a href="#" class="text-reset bookmark">
                                        <i class="fe fe-bookmark fs-4"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Live Band -->
                <div class="col-lg-3 col-md-6 col-12">
                    <!-- Card -->
                    <div class="card mb-4 card-hover">
                        <a href="{{ route('event.single') }}"><img src="{{ asset('assets/images/event/live-band.jfif') }}" alt="event" class="card-img-top" /></a>
                        <!-- Card Body -->
                        <div class="card-body">
                            <h4 class="mb-2 text-truncate-line-2"><a href="{{ route('event.single') }}" class="text-inherit">Food and Drinks</a></h4>
                            <!-- Category -->
                            <div class="lh-1 mb-3">
                                <span class="fs-6">Food & Drinks</span>
                            </div>
                            <!-- Date and Time -->
                            <div class="row align-items-center g-0">
                                <div class="col">
                                    <span>Fri, 1 Feb 2024</span>
                                </div>
                                <div class="col-auto">
                                    <span>12:45</span>
                                </div>
                            </div>
                        </div>
                        <!-- Card Footer -->
                        <div class="card-footer">
                            <!-- Row -->
                            <div class="row align-items-center g-0">
                                <div class="col ms-2">
                                    <span>ZMW 300.00</span>
                                </div>
                                <div class="col-auto">
                                    <a href="#" class="text-reset bookmark">
                                        <i class="fe fe-bookmark fs-4"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Jazz Festival -->
                <div class="col-lg-3 col-md-6 col-12">
                    <!-- Card -->
                    <div class="card mb-4 card-hover">
                        <a href="{{ route('event.single') }}"><img src="{{ asset('assets/images/event/jazz-festival.jfif') }}" alt="event" class="card-img-top" /></a>
                        <!-- Card Body -->
                        <div class="card-body">
                            <h4 class="mb-2 text-truncate-line-2"><a href="{{ route('event.single') }}" class="text-inherit">Jazz Festival</a></h4>
                            <!-- Category -->
                            <div class="lh-1 mb-3">
                                <span class="fs-6">Food & Drinks</span>
                            </div>
                            <!-- Date and Time -->
                            <div class="row align-items-center g-0">
                                <div class="col">
                                    <span>Fri, 1 Feb 2024</span>
                                </div>
                                <div class="col-auto">
                                    <span>12:45</span>
                                </div>
                            </div>
                        </div>
                        <!-- Card Footer -->
                        <div class="card-footer">
                            <!-- Row -->
                            <div class="row align-items-center g-0">
                                <div class="col ms-2">
                                    <span>ZMW 500.00</span>
                                </div>
                                <div class="col-auto">
                                    <a href="#" class="text-reset bookmark">
                                        <i class="fe fe-bookmark fs-4"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Gospel Music Festival -->
                <div class="col-lg-3 col-md-6 col-12">
                    <!-- Card -->
                    <div class="card mb-4 card-hover">
                        <a href="{{ route('event.single') }}"><img src="{{ asset('assets/images/event/gospel-music-fest.jfif') }}" alt="course" class="card-img-top" /></a>
                        <!-- Card Body -->
                        <div class="card-body">
                            <h4 class="mb-2 text-truncate-line-2"><a href="{{ route('event.single') }}" class="text-inherit">Gospel Music Fest</a></h4>
                            <!-- Category -->
                            <div class="lh-1 mb-3">
                                <span class="fs-6">Food & Drinks</span>
                            </div>
                            <!-- Date and Time -->
                            <div class="row align-items-center g-0">
                                <div class="col">
                                    <span>Fri, 1 Feb 2024</span>
                                </div>
                                <div class="col-auto">
                                    <span>12:45</span>
                                </div>
                            </div>
                        </div>
                        <!-- Card Footer -->
                        <div class="card-footer">
                            <!-- Row -->
                            <div class="row align-items-center g-0">
                                <div class="col ms-2">
                                    <span>ZMW 600.00</span>
                                </div>
                                <div class="col-auto">
                                    <a href="#" class="text-reset bookmark">
                                        <i class="fe fe-bookmark fs-4"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <!-- Black na white -->
                <div class="col-lg-3 col-md-6 col-12">
                    <!-- Card -->
                    <div class="card mb-4 card-hover">
                        <a href="{{ route('event.single') }}">
                            <img src="{{ asset('assets/images/event/black-na-white.jfif') }}" alt="event" class="card-img-top" />
                        </a>
                        <!-- Card Body -->
                        <div class="card-body">
                            <h4 class="mb-2 text-truncate-line-2"><a href="{{ route('event.single') }}" class="text-inherit">Black na white</a></h4>
                            <!-- Category -->
                            <div class="lh-1 mb-3">
                                <span class="fs-6">Food & Drinks</span>
                            </div>
                            <!-- Date and Time -->
                            <div class="row align-items-center g-0">
                                <div class="col">
                                    <span>Fri, 1 Feb 2024</span>
                                </div>
                                <div class="col-auto">
                                    <span>12:45</span>
                                </div>
                            </div>
                        </div>
                        <!-- Card Footer -->
                        <div class="card-footer">
                            <!-- Row -->
                            <div class="row align-items-center g-0">
                                <div class="col ms-2">
                                    <span>ZMW 100.00</span>
                                </div>
                                <div class="col-auto">
                                    <a href="#" class="text-reset bookmark">
                                        <i class="fe fe-bookmark fs-4"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- EPMA Eastern Province -->
                <div class="col-lg-3 col-md-6 col-12">
                    <div class="card mb-4 card-hover">
                        <a href="{{ route('event.single') }}"><img src="{{ asset('assets/images/event/epma-eastern-province.jfif') }}" alt="event" class="card-img-top" /></a>
                        <!-- Card Body -->
                        <div class="card-body">
                            <h4 class="mb-2 text-truncate-line-2"><a href="{{ route('course.single') }}" class="text-inherit">EPMA Eastern Province</a></h4>
                            <!-- Category -->
                            <div class="lh-1 mb-3">
                                <span class="fs-6">Food & Drinks</span>
                            </div>
                            <!-- Date and Time -->
                            <div class="row align-items-center g-0">
                                <div class="col">
                                    <span>Fri, 1 Feb 2024</span>
                                </div>
                                <div class="col-auto">
                                    <span>12:45</span>
                                </div>
                            </div>
                        </div>
                        <!-- Card Footer -->
                        <div class="card-footer">
                            <!-- Row -->
                            <div class="row align-items-center g-0">
                                <div class="col ms-2">
                                    <span>ZMW 300.00</span>
                                </div>
                                <div class="col-auto">
                                    <a href="#" class="text-reset bookmark">
                                        <i class="fe fe-bookmark fs-4"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Mosi Music Festival -->
                <div class="col-lg-3 col-md-6 col-12">
                    <!-- Card -->
                    <div class="card mb-4 card-hover">
                        <a href="{{ route('event.single') }}"><img src="{{ asset('assets/images/event/mosi-music-festival.jfif') }}" alt="event" class="card-img-top" /></a>
                        <!-- Card Body -->
                        <div class="card-body">
                            <h4 class="mb-2 text-truncate-line-2"><a href="{{ route('event.single') }}" class="text-inherit">Mosi Music Festival</a></h4>
                            <!-- Category -->
                            <div class="lh-1 mb-3">
                                <span class="fs-6">Food & Drinks</span>
                            </div>
                            <!-- Date and Time -->
                            <div class="row align-items-center g-0">
                                <div class="col">
                                    <span>Fri, 1 Feb 2024</span>
                                </div>
                                <div class="col-auto">
                                    <span>12:45</span>
                                </div>
                            </div>
                        </div>
                        <!-- Card Footer -->
                        <div class="card-footer">
                            <!-- Row -->
                            <div class="row align-items-center g-0">
                                <div class="col ms-2">
                                    <span>ZMW 200.00</span>
                                </div>
                                <div class="col-auto">
                                    <a href="#" class="text-reset bookmark">
                                        <i class="fe fe-bookmark fs-4"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Jazz Festival -->
                <div class="col-lg-3 col-md-6 col-12">
                    <!-- Card -->
                    <div class="card mb-4 card-hover">
                        <a href="{{ route('event.single') }}"><img src="{{ asset('assets/images/event/jazz-festival.jfif') }}" alt="event" class="card-img-top" /></a>
                        <!-- Card Body -->
                        <div class="card-body">
                            <h4 class="mb-2 text-truncate-line-2"><a href="{{ route('event.single') }}" class="text-inherit">Jazz Festival</a></h4>
                            <!-- Category -->
                            <div class="lh-1 mb-3">
                                <span class="fs-6">Food & Drinks</span>
                            </div>
                            <!-- Date and Time -->
                            <div class="row align-items-center g-0">
                                <div class="col">
                                    <span>Fri, 1 Feb 2024</span>
                                </div>
                                <div class="col-auto">
                                    <span>12:45</span>
                                </div>
                            </div>
                        </div>
                        <!-- Card Footer -->
                        <div class="card-footer">
                            <!-- Row -->
                            <div class="row align-items-center g-0">
                                <div class="col ms-2">
                                    <span>ZMW 600.00</span>
                                </div>
                                <div class="col-auto">
                                    <a href="#" class="text-reset bookmark">
                                        <i class="fe fe-bookmark fs-4"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @push('scripts')
        <script src="{{ asset('assets/libs/tippy.js/dist/tippy-bundle.umd.min.js') }}"></script>
        <script src="{{ asset('assets/js/vendors/tooltip.js') }}"></script>
    @endpush
</x-layout.verified>