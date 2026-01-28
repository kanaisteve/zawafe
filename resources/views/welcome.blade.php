<x-layout.verified>

    <!-- Page Content -->
    <section class="hero-wallpaper">
        <div class="container">
            <!-- Hero Section -->
            <div class="row align-items-center g-0">
                <div class="col-xl-5 col-lg-6 col-md-12">
                    <div class="py-7 py-lg-0">
                        <h1 class="hero-text-white display-4 fw-bold">Welcome, Kamwanya</h1>
                        <p class="text-white-50 mb-4 lead">Browse online events, webinars, lessons and more at the comfort of your home.</p>
                        <a href="{{ route('pages.event.filter.list') }}" class="btn btn-dark">Browse Events</a>
                        <a href="{{ route('login') }}" class="btn btn-white">Create Event</a>
                    </div>
                </div>
                <div class="col-xl-7 col-lg-6 col-md-12 text-lg-end text-center">
                    <img src="assets/images/hero/bg-img.jpg" height="450" alt="heroimg"  />
                </div>
            </div>
        </div>
    </section>

    <section class="bg-white py-4 shadow-sm">
        <div class="container">
            <div class="row align-items-center g-0">
                <!-- Features -->
                <div class="col-xl-4 col-lg-4 col-md-6 mb-lg-0 mb-4">
                    <div class="d-flex align-items-center">
                        <span class="icon-shape icon-lg bg-light-warning rounded-circle text-center text-dark-warning fs-4">
                            <i class="fe fe-video"></i>
                        </span>
                        <div class="ms-3">
                            <h4 class="mb-0 fw-semibold">Browse 30,000+ events</h4>
                            {{-- <p class="mb-0">Enjoy a variety of fresh topics</p> --}}
                        </div>
                    </div>
                </div>
                <!-- Features -->
                <div class="col-xl-4 col-lg-4 col-md-6 mb-lg-0 mb-4">
                    <div class="d-flex align-items-center">
                        <span class="icon-shape icon-lg bg-light-warning rounded-circle text-center text-dark-warning fs-4">
                            <i class="fe fe-users"></i>
                        </span>
                        <div class="ms-3">
                            <h4 class="mb-0 fw-semibold">All-in-One Event Management Solution</h4>
                            {{-- <p class="mb-0">Find the right instructor for you</p> --}}
                        </div>
                    </div>
                </div>
                <!-- Features -->
                <div class="col-xl-4 col-lg-4 col-md-12">
                    <div class="d-flex align-items-center">
                        <span class="icon-shape icon-lg bg-light-warning rounded-circle text-center text-dark-warning fs-4">
                            <i class="fe fe-clock"></i>
                        </span>
                        <div class="ms-3">
                            <h4 class="mb-0 fw-semibold">Lifetime access</h4>
                            {{-- <p class="mb-0">Learn on your schedule</p> --}}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Recommended to you -->
    <section class="pt-lg-8 pb-lg-3 pt-5 pb-6">
        <div class="container">
            <div class="row mb-4">
                <div class="col">
                    <h2 class="mb-0">Recommended to you</h2>
                </div>
            </div>
            <div class="position-relative">
                <ul class="controls" id="sliderFirstControls">
                    <li class="prev">
                        <i class="fe fe-chevron-left"></i>
                    </li>
                    <li class="next">
                        <i class="fe fe-chevron-right"></i>
                    </li>
                </ul>
                <div class="sliderFirst">
                    <!-- Jazz Festival -->
                    <div class="item">
                        <!-- Card -->
                        <div class="card mb-4 card-hover">
                            <a href=""><img src="{{ asset('assets/images/event/jazz-festival.jfif') }}" alt="event" class="card-img-top" /></a>
                            <!-- Card Body -->
                            <div class="card-body">
                                <h4 class="mb-2 text-truncate-line-2"><a href="" class="text-inherit">Jazz Festival</a></h4>
                                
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

                    <!-- Black na white -->
                    <div class="item">
                        <!-- Card -->
                        <div class="card mb-4 card-hover">
                            <a href="#"><img src="assets/images/event/black-na-white.jfif" alt="course" class="card-img-top" /></a>
                            <!-- Card Body -->
                            <div class="card-body">
                                <h4 class="mb-2 text-truncate-line-2"><a href="#" class="text-inherit">Black na white</a></h4>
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
                    
                    <!-- Wine Tasting -->
                    <div class="item">
                        <!-- Card -->
                        <div class="card mb-4 card-hover">
                            <a href="#"><img src="{{ asset('assets/images/event/wine-tasting.jfif') }}" alt="event" class="card-img-top" /></a>
                            <!-- Card Body -->
                            <div class="card-body">
                                <h4 class="mb-2 text-truncate-line-2"><a href="#" class="text-inherit">Wine Tasting</a></h4>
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
                    
                    <!-- Fruticana Color Festival -->
                    <div class="item">
                        <!-- Card -->
                        <div class="card mb-4 card-hover">
                            <a href="#"><img src="assets/images/event/fruticana-color-festival-2024.jfif" alt="event" class="card-img-top" /></a>
                            <!-- Card Body -->
                            <div class="card-body">
                                <h4 class="mb-2 text-truncate-line-2"><a href="#" class="text-inherit">Fruticana Color Festival</a></h4>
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
                    
                    <!-- Valentines Dinner -->
                    <div class="item">
                        <!-- Card -->
                        <div class="card mb-4 card-hover">
                            <a href="#"><img src="{{ asset('assets/images/event/valentines-day-dinner.jfif') }}" alt="event" class="card-img-top" /></a>
                            <!-- Card Body -->
                            <div class="card-body">
                                <h4 class="mb-2 text-truncate-line-2"><a href="#" class="text-inherit">Valentines Dinner</a></h4>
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
                    
                    <!-- Gospel Music Fest -->
                    <div class="item">
                        <!-- Card -->
                        <div class="card mb-4 card-hover">
                            <a href="#"><img src="{{ asset('assets/images/event/gospel-music-fest.jfif') }}" alt="event" class="card-img-top" /></a>
                            <!-- Card Body -->
                            <div class="card-body">
                                <h4 class="mb-2 text-truncate-line-2"><a href="#" class="text-inherit">Gospel Music Fest</a></h4>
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
                    
                    <!-- Food and Drinks -->
                    <div class="item">
                        <!-- Card -->
                        <div class="card mb-4 card-hover">
                            <a href="#"><img src="{{ asset('assets/images/event/epma-eastern-province.jfif') }}" alt="event" class="card-img-top" /></a>
                            <!-- Card Body -->
                            <div class="card-body">
                                <h4 class="mb-2 text-truncate-line-2"><a href="#" class="text-inherit">EPMA Easter Province</a></h4>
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
    </section>

    <!-- Most Popular -->
    <section class="pb-lg-3 pt-lg-3">
        <div class="container">
            <div class="row mb-4">
                <div class="col">
                    <h2 class="mb-0">Most Popular</h2>
                </div>
            </div>
            <div class="position-relative">
                <ul class="controls" id="sliderSecondControls">
                    <li class="prev">
                        <i class="fe fe-chevron-left"></i>
                    </li>
                    <li class="next">
                        <i class="fe fe-chevron-right"></i>
                    </li>
                </ul>
                <div class="sliderSecond">
                    <!-- Mosi Music Festival -->
                    <div class="item">
                        <!-- Card -->
                        <div class="card mb-4 card-hover">
                            <a href="#"><img src="{{ asset('assets/images/event/mosi-music-festival.jfif') }}" alt="event" class="card-img-top" /></a>
                            <!-- Card Body -->
                            <div class="card-body">
                                <h4 class="mb-2 text-truncate-line-2"><a href="#" class="text-inherit">Mosi Music Festival</a></h4>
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

                    <!-- EPMA Eastern Province -->
                    <div class="item">
                        <!-- Card -->
                        <div class="card mb-4 card-hover">
                            <a href="#"><img src="{{ asset('assets/images/event/epma-eastern-province.jfif') }}" alt="event" class="card-img-top" /></a>
                            <!-- Card Body -->
                            <div class="card-body">
                                <h4 class="mb-2 text-truncate-line-2"><a href="#" class="text-inherit">EPMA Eastern Province</a></h4>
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
                    <div class="item">
                        <!-- Card -->
                        <div class="card mb-4 card-hover">
                            <a href="#"><img src="{{ asset('assets/images/event/live-band.jfif') }}" alt="event" class="card-img-top" /></a>
                            <!-- Card Body -->
                            <div class="card-body">
                                <h4 class="mb-2 text-truncate-line-2"><a href="#" class="text-inherit">Food and Drinks</a></h4>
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

                    <!-- Fruticana Color Festival -->
                    <div class="item">
                        <!-- Card -->
                        <div class="card mb-4 card-hover">
                            <a href="#"><img src="{{ asset('assets/images/event/fruticana-color-festival-2024.jfif') }}" alt="event" class="card-img-top" /></a>
                            <!-- Card Body -->
                            <div class="card-body">
                                <h4 class="mb-2 text-truncate-line-2"><a href="#" class="text-inherit">Fruticana Color Festival</a></h4>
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

                    <!-- Wine Tasting -->
                    <div class="item">
                        <!-- Card -->
                        <div class="card mb-4 card-hover">
                            <a href="#"><img src="{{ asset('assets/images/event/wine-tasting.jfif') }}" alt="event" class="card-img-top" /></a>
                            <!-- Card Body -->
                            <div class="card-body">
                                <h4 class="mb-2 text-truncate-line-2"><a href="#" class="text-inherit">Wine Tasting</a></h4>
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

                    <!-- Black na white -->
                    <div class="item">
                        <!-- Card -->
                        <div class="card mb-4 card-hover">
                            <a href="#"><img src="{{ asset('assets/images/event/black-na-white.jfif') }}" alt="course" class="card-img-top" /></a>
                            <!-- Card Body -->
                            <div class="card-body">
                                <h4 class="mb-2 text-truncate-line-2"><a href="#" class="text-inherit">Black na white</a></h4>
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

                    <!-- Jazz Festival -->
                    <div class="item">
                        <!-- Card -->
                        <div class="card mb-4 card-hover">
                            <a href="#"><img src="{{ asset('assets/images/event/jazz-festival.jfif') }}" alt="event" class="card-img-top" /></a>
                            <!-- Card Body -->
                            <div class="card-body">
                                <h4 class="mb-2 text-truncate-line-2"><a href="#" class="text-inherit">Jazz Festival</a></h4>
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
    </section>
    
    <!-- Trending -->
    <section class="pb-lg-8 pt-lg-3 py-6">
        <div class="container">
            <div class="row mb-4">
                <div class="col">
                    <h2 class="mb-0">Trending</h2>
                </div>
            </div>
            <div class="position-relative">
                <ul class="controls" id="sliderThirdControls">
                    <li class="prev">
                        <i class="fe fe-chevron-left"></i>
                    </li>
                    <li class="next">
                        <i class="fe fe-chevron-right"></i>
                    </li>
                </ul>
                <div class="sliderThird">
                    <!-- Black na white -->
                    <div class="item">
                        <!-- Card -->
                        <div class="card mb-4 card-hover">
                            <a href="#">
                                <img src="{{ asset('assets/images/event/black-na-white.jfif') }}" alt="event" class="card-img-top" />
                            </a>
                            <!-- Card Body -->
                            <div class="card-body">
                                <h4 class="mb-2 text-truncate-line-2"><a href="#" class="text-inherit">Black na white</a></h4>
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

                    <!-- Fruticana Color Festival -->
                    <div class="item">
                        <!-- Card -->
                        <div class="card mb-4 card-hover">
                            <a href="#"><img src="{{ asset('assets/images/event/fruticana-color-festival-2024.jfif') }}" alt="event" class="card-img-top" /></a>
                            <!-- Card Body -->
                            <div class="card-body">
                                <h4 class="mb-2 text-truncate-line-2"><a href="{{ route('course.single') }}" class="text-inherit">Fruticana Color Festival</a></h4>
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

                    <!-- EPMA Eastern Province -->
                    <div class="item">
                        <!-- Card -->
                        <div class="card mb-4 card-hover">
                            <a href="#"><img src="{{ asset('assets/images/event/epma-eastern-province.jfif') }}" alt="event" class="card-img-top" /></a>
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
                    <div class="item">
                        <!-- Card -->
                        <div class="card mb-4 card-hover">
                            <a href="#"><img src="{{ asset('assets/images/event/live-band.jfif') }}" alt="event" class="card-img-top" /></a>
                            <!-- Card Body -->
                            <div class="card-body">
                                <h4 class="mb-2 text-truncate-line-2"><a href="{{ route('course.single') }}" class="text-inherit">Live Band</a></h4>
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

                    <!-- Gospel Music Festival -->
                    <div class="item">
                        <!-- Card -->
                        <div class="card mb-4 card-hover">
                            <a href="#"><img src="{{ asset('assets/images/event/gospel-music-fest.jfif') }}" alt="course" class="card-img-top" /></a>
                            <!-- Card Body -->
                            <div class="card-body">
                                <h4 class="mb-2 text-truncate-line-2"><a href="#" class="text-inherit">Gospel Music Fest</a></h4>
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

                    <!-- Valentines Dinner -->
                    <div class="item">
                        <!-- Card -->
                        <div class="card mb-4 card-hover">
                            <a href="#"><img src="{{ asset('assets/images/event/valentines-day-dinner.jfif') }}" alt="event" class="card-img-top" /></a>
                            <!-- Card Body -->
                            <div class="card-body">
                                <h4 class="mb-2 text-truncate-line-2"><a href="#" class="text-inherit">Valentines Dinner</a></h4>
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

                    <!-- Wine Tasting -->
                    <div class="item">
                        <!-- Card -->
                        <div class="card mb-4 card-hover">
                            <a href="#"><img src="{{ asset('assets/images/event/wine-tasting.jfif') }}" alt="event" class="card-img-top" /></a>
                            <!-- Card Body -->
                            <div class="card-body">
                                <h4 class="mb-2 text-truncate-line-2"><a href="#" class="text-inherit">Wine Tasting</a></h4>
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
    </section>

    @push('styles')
        <link rel="stylesheet" href="{{ asset('assets/libs/tiny-slider/dist/tiny-slider.css') }}" />
    @endpush

    @push('scripts')
        <script src="{{ asset('assets/libs/tiny-slider/dist/min/tiny-slider.js') }}"></script>
        <script src="{{ asset('assets/libs/tippy.js/dist/tippy-bundle.umd.min.js') }}"></script>
        <script src="{{ asset('assets/js/vendors/tnsSlider.js') }}"></script>
        <script src="{{ asset('assets/js/vendors/tooltip.js') }}"></script>
    @endpush
    
</x-layout.verified>