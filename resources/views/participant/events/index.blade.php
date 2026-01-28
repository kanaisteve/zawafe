<x-layout.verified>
    <!-- Page header -->
    <section class="bg-primary py-4 py-lg-6">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-xl-12 col-lg-12 col-md-12 col-12">
                    <div>
                        <h1 class="mb-0 text-white display-4">Browse Events</h1>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Content -->
    <section class="py-6">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-12 mb-4">
                    <div class="row d-md-flex justify-content-between align-items-center">
                        <div class="col-md-6 col-lg-8 col-xl-9">
                            <h4 class="mb-3 mb-md-0">Displaying 9 out of 68 events</h4>
                        </div>
                        <div class="d-inline-flex col-md-6 col-lg-4 col-xl-3">
                            <div class="me-2">
                                <!-- Nav -->
                                <div class="nav btn-group flex-nowrap" role="tablist">
                                    <button
                                        class="btn btn-outline-secondary active"
                                        data-bs-toggle="tab"
                                        data-bs-target="#tabPaneGrid"
                                        role="tab"
                                        aria-controls="tabPaneGrid"
                                        aria-selected="true">
                                        <span class="fe fe-grid"></span>
                                    </button>
                                    <button class="btn btn-outline-secondary" data-bs-toggle="tab" data-bs-target="#tabPaneList" role="tab" aria-controls="tabPaneList" aria-selected="false">
                                        <span class="fe fe-list"></span>
                                    </button>
                                </div>
                            </div>
                            <!-- List  -->
                            <select class="form-select">
                                <option value="">Sort by</option>
                                <option value="Newest">Newest</option>
                                <option value="Free">Free</option>
                                <option value="Most Popular">Most Popular</option>
                                <option value="Highest Rated">Highest Rated</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-3 col-md-4 col-12 mb-4 mb-lg-0">
                    <!-- Card -->
                    <div class="card">
                        <!-- Card header -->
                        <div class="card-header">
                            <h4 class="mb-0">Filter</h4>
                        </div>

                        <!-- Types -->
                        <div class="card-body">
                            <span class="dropdown-header px-0 mb-2">Types</span>
                            <!-- Physical -->
                            <div class="form-check mb-1">
                                <input type="checkbox" class="form-check-input" id="physicalEventsCheck" checked>
                                <label class="form-check-label" for="physicalEventsCheck">Physical Events</label>
                            </div>
                            <!-- Online -->
                            <div class="form-check mb-1">
                                <input type="checkbox" class="form-check-input" id="onlineEventsCheck" >
                                <label class="form-check-label" for="onlineEventsCheck">Online Events</label>
                            </div>
                        </div>

                        <!-- Category -->
                        <div class="card-body border-top">
                            <span class="dropdown-header px-0 mb-2">Category</span>
                            <!-- Music -->
                            <div class="form-check mb-1">
                                <input type="checkbox" class="form-check-input" id="musicCheck">
                                <label class="form-check-label" for="musicCheck">Music</label>
                            </div>
                            <!-- Arts & Culture -->
                            <div class="form-check mb-1">
                                <input type="checkbox" class="form-check-input" id="artsCheck">
                                <label class="form-check-label" for="artsCheck">Arts & Culture</label>
                            </div>
                            <!-- Business & Industry -->
                            <div class="form-check mb-1">
                                <input type="checkbox" class="form-check-input" id="businessIndustryCheck">
                                <label class="form-check-label" for="businessIndustryCheck">Business & Industry</label>
                            </div>
                            <!-- Food & Drinks -->
                            <div class="form-check mb-1">
                                <input type="checkbox" class="form-check-input" id="foodDrinkCheck">
                                <label class="form-check-label" for="foodDrinkCheck">Food & Drink</label>
                            </div>
                            <!-- Health & Fitness -->
                            <div class="form-check mb-1">
                                <input type="checkbox" class="form-check-input" id="HealthFitnessCheck">
                                <label class="form-check-label" for="HealthFitnessCheck">Health & Fitness</label>
                            </div>
                            <!-- Faith & Spirituality -->
                            <div class="form-check mb-1">
                                <input type="checkbox" class="form-check-input" id="faithSpiritualityCheck">
                                <label class="form-check-label" for="faithSpiritualityCheck">Faith & Spirituality</label>
                            </div>
                            <!-- Other -->
                            <div class="form-check mb-1">
                                <input type="checkbox" class="form-check-input" id="otherCheck">
                                <label class="form-check-label" for="otherCheck">Other</label>
                            </div>
                        </div>

                        <!-- Country -->
                        <div class="card-body border-top">
                            <span class="dropdown-header px-0 mb-2">Country</span>
                            <!-- Zambia -->
                            <div class="form-check mb-1">
                                <input type="checkbox" class="form-check-input" id="zambiaCheck" checked>
                                <label class="form-check-label" for="zambiaCheck">Zambia</label>
                            </div>
                            <!-- South Africa -->
                            <div class="form-check mb-1">
                                <input type="checkbox" class="form-check-input" id="southAficaCheck">
                                <label class="form-check-label" for="southAficaCheck">South Africa</label>
                            </div>
                            <!-- Kenya -->
                            <div class="form-check mb-1">
                                <input type="checkbox" class="form-check-input" id="kenyaCheck">
                                <label class="form-check-label" for="kenyaCheck">Kenya</label>
                            </div>
                            <!-- Namibia -->
                            <div class="form-check mb-1">
                                <input type="checkbox" class="form-check-input" id="namibiaCheck">
                                <label class="form-check-label" for="namibiaCheck">Namibia</label>
                            </div>
                        </div>

                        <!-- Provinces -->
                        <div class="card-body border-top">
                            <span class="dropdown-header px-0 mb-2">Provinces</span>
                            <!-- Lusaka -->
                            <div class="form-check mb-1">
                                <input type="checkbox" class="form-check-input" id="lusakaCheck">
                                <label class="form-check-label" for="lusakaCheck">Lusaka</label>
                            </div>
                            <!-- Copperbelt -->
                            <div class="form-check mb-1">
                                <input type="checkbox" class="form-check-input" id="copperbeltCheck">
                                <label class="form-check-label" for="copperbeltCheck">Copperbelt</label>
                            </div>
                            <!-- North Western -->
                            <div class="form-check mb-1">
                                <input type="checkbox" class="form-check-input" id="northWesternCheck">
                                <label class="form-check-label" for="northWesternCheck">North Western</label>
                            </div>
                            <!-- Livingstone -->
                            <div class="form-check mb-1">
                                <input type="checkbox" class="form-check-input" id="livingstoneCheck">
                                <label class="form-check-label" for="livingstoneCheck">Livingstone</label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tab content -->
                <div class="col-xl-9 col-lg-9 col-md-8 col-12">
                    <div class="tab-content">
                        <!-- Tab pane -->
                        <div class="tab-pane fade show active pb-4" id="tabPaneGrid" role="tabpanel" aria-labelledby="tabPaneGrid">
                            <div class="row">
                                <!-- Jazz Festival -->
                                <div class="col-lg-4 col-md-6 col-12">
                                    <!-- Card -->
                                    <div class="card mb-4 card-hover">
                                        <a href="{{ route('event.single') }}"><img src="{{ asset('assets/images/event/jazz-festival.jfif') }}" alt="event" class="card-img-top"></a>
                                        <!-- Card body -->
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
                                        <!-- Card footer -->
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
                                <div class="col-lg-4 col-md-6 col-12">
                                    <!-- Card -->
                                    <div class="card mb-4 card-hover">
                                        <a href="{{ route('event.single') }}"><img src="{{ asset('assets/images/event/black-na-white.jfif') }}" alt="event" class="card-img-top"></a>
                                        <!-- Card body -->
                                        <div class="card-body">
                                            <h4 class="mb-2 text-truncate-line-2"><a href="{{ route('event.single') }}" class="text-inherit">Black na White</a></h4>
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
                                        <!-- Card footer -->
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
                                <div class="col-lg-4 col-md-6 col-12">
                                    <!-- Card -->
                                    <div class="card mb-4 card-hover">
                                        <a href="{{ route('event.single') }}"><img src="{{ asset('assets/images/event/wine-tasting.jfif') }}" alt="event" class="card-img-top"></a>
                                        <!-- Card body -->
                                        <div class="card-body">
                                            <h4 class="mb-2 text-truncate-line-2"><a href="{{ route('event.single') }}" class="text-inherit">Wine Tasting</a></h4>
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
                                        <!-- Card footer -->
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
                                <div class="col-lg-4 col-md-6 col-12">
                                    <!-- Card -->
                                    <div class="card mb-4 card-hover">
                                        <a href="{{ route('event.single') }}"><img src="{{ asset('assets/images/event/fruticana-color-festival-2024.jfif') }}" alt="event" class="card-img-top"></a>
                                        <!-- Card body -->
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
                                        <!-- Card footer -->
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
                                <div class="col-lg-4 col-md-6 col-12">
                                    <!-- Card -->
                                    <div class="card mb-4 card-hover">
                                        <a href="{{ route('event.single') }}"><img src="{{ asset('assets/images/event/valentines-day-dinner.jfif') }}" alt="event" class="card-img-top"></a>
                                        <!-- Card body -->
                                        <div class="card-body">
                                            <h4 class="mb-2 text-truncate-line-2"><a href="{{ route('event.single') }}" class="text-inherit">Valentines Dinner</a></h4>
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
                                        <!-- Card footer -->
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
                                <div class="col-lg-4 col-md-6 col-12">
                                    <!-- Card -->
                                    <div class="card mb-4 card-hover">
                                        <a href="{{ route('event.single') }}"><img src="{{ asset('assets/images/event/gospel-music-fest.jfif') }}" alt="event" class="card-img-top"></a>
                                        <!-- Card body -->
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
                                        <!-- Card footer -->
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
                                <div class="col-lg-4 col-md-6 col-12">
                                    <!-- Card -->
                                    <div class="card mb-4 card-hover">
                                        <a href="{{ route('event.single') }}"><img src="{{ asset('assets/images/event/epma-eastern-province.jfif') }}" alt="event" class="card-img-top"></a>
                                        <!-- Card body -->
                                        <div class="card-body">
                                            <h4 class="mb-2 text-truncate-line-2"><a href="{{ route('event.single') }}" class="text-inherit">EPMA Easter Province</a></h4>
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
                                        <!-- Card footer -->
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

                                <!-- Mosi Music Festival -->
                                <div class="col-lg-4 col-md-6 col-12">
                                    <!-- Card -->
                                    <div class="card mb-4 card-hover">
                                        <a href="{{ route('event.single') }}"><img src="{{ asset('assets/images/event/mosi-music-festival.jfif') }}" alt="event" class="card-img-top"></a>
                                        <!-- Card body -->
                                        <div class="card-body">
                                            <h4 class="mb-2 text-truncate-line-2">
                                                <a href="{{ route('event.single') }}" class="text-inherit">Mosi Music Festival</a>
                                            </h4>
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
                                        <!-- Card footer -->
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
                                <div class="col-lg-4 col-md-6 col-12">
                                    <!-- Card -->
                                    <div class="card mb-4 card-hover">
                                        <a href="{{ route('event.single') }}"><img src="{{ asset('assets/images/event/live-band.jfif') }}" alt="" class="card-img-top"></a>
                                        <!-- Card Body -->
                                        <div class="card-body">
                                            <h4 class="mb-2 text-truncate-line-2"><a href="{{ route('event.single') }}" class="text-inherit">Live Bankd</a></h4>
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
                                        <!-- Card footer -->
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
                        <!-- Tab pane -->
                        <div class="tab-pane fade pb-4" id="tabPaneList" role="tabpanel" aria-labelledby="tabPaneList">
                            <!-- Card -->
                            <div class="card mb-4 card-hover">
                                <div class="row g-0">
                                    <a class="col-12 col-md-12 col-xl-3 col-lg-3 bg-cover img-left-rounded" style="background-image: url({{ asset('assets/images/course/course-vue.jpg') }})" href="#">
                                        <img src="{{ asset('assets/images/course/course-vue.jpg') }}" alt="..." class="img-fluid d-lg-none invisible">
                                    </a>
                                    <div class="col-lg-9 col-md-12 col-12">
                                        <!-- Card body -->
                                        <div class="card-body">
                                            <h3 class="mb-2 text-truncate-line-2"><a href="#" class="text-inherit">Vue.js Components Fundamentals</a></h3>
                                            <!-- List inline -->
                                            <ul class="mb-5 list-inline">
                                                <li class="list-inline-item">
                                                    <span>
                                                       <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-clock align-baseline" viewBox="0 0 16 16">
                                                <path d="M8 3.5a.5.5 0 0 0-1 0V9a.5.5 0 0 0 .252.434l3.5 2a.5.5 0 0 0 .496-.868L8 8.71V3.5z"></path>
                                                <path d="M8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16zm7-8A7 7 0 1 1 1 8a7 7 0 0 1 14 0z"></path>
                                            </svg>
                                                    </span>
                                                    <span>3h 56m</span>
                                                </li>
                                                <li class="list-inline-item">
                                                    <svg class="me-1 mt-n1" width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <rect x="3" y="8" width="2" height="6" rx="1" fill="#754FFE"></rect>
                                                        <rect x="7" y="5" width="2" height="9" rx="1" fill="#DBD8E9"></rect>
                                                        <rect x="11" y="2" width="2" height="12" rx="1" fill="#DBD8E9"></rect>
                                                    </svg>
                                                    Beginner
                                                </li>
                                                <li class="list-inline-item">
                                                    <span class="align-text-top lh-1">
                                                        <span class="fs-6">
                                                            <svg
                                                                xmlns="http://www.w3.org/2000/svg"
                                                                width="11"
                                                                height="11"
                                                                fill="currentColor"
                                                                class="bi bi-star-fill text-warning"
                                                                viewBox="0 0 16 16">
                                                                <path
                                                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z">
                                                            </svg>
                                                            <svg
                                                                xmlns="http://www.w3.org/2000/svg"
                                                                width="11"
                                                                height="11"
                                                                fill="currentColor"
                                                                class="bi bi-star-fill text-warning"
                                                                viewBox="0 0 16 16">
                                                                <path
                                                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z">
                                                            </svg>
                                                            <svg
                                                                xmlns="http://www.w3.org/2000/svg"
                                                                width="11"
                                                                height="11"
                                                                fill="currentColor"
                                                                class="bi bi-star-fill text-warning"
                                                                viewBox="0 0 16 16">
                                                                <path
                                                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z">
                                                            </svg>
                                                            <svg
                                                                xmlns="http://www.w3.org/2000/svg"
                                                                width="11"
                                                                height="11"
                                                                fill="currentColor"
                                                                class="bi bi-star-fill text-warning"
                                                                viewBox="0 0 16 16">
                                                                <path
                                                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z">
                                                            </svg>
                                                            <svg
                                                                xmlns="http://www.w3.org/2000/svg"
                                                                width="11"
                                                                height="11"
                                                                fill="currentColor"
                                                                class="bi bi-star-fill text-warning"
                                                                viewBox="0 0 16 16">
                                                                <path
                                                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z">
                                                            </svg>
                                                        </span>
                                                    </span>

                                                    <span class="text-warning">4.5</span>
                                                    <span class="fs-6">(9,300)</span>
                                                </li>
                                            </ul>
                                            <!-- Row -->
                                            <div class="row align-items-center g-0">
                                                <div class="col-auto">
                                                    <img src="{{ asset('assets/images/avatar/avatar-3.jpg') }}" class="rounded-circle avatar-xs" alt="">
                                                </div>
                                                <div class="col ms-2">
                                                    <span>Morris Mccoy</span>
                                                </div>
                                                <div class="col-auto">
                                                    <a href="#" class="text-reset bookmark">
                                                        <i class="fe fe-bookmark fs-4"></i>
                                                    </a>
                                                </div>
                                            </div>
                                            <div></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Card -->
                            <div class="card mb-4 card-hover">
                                <!-- Row -->
                                <div class="row g-0">
                                    <a
                                        class="col-12 col-md-12 col-xl-3 col-lg-3 bg-cover img-left-rounded"
                                        style="background-image: url({{ asset('assets/images/course/course-bootstrap.jpg') }})"
                                        href="#">
                                        <img src="{{ asset('assets/images/course/course-bootstrap.jpg') }}" alt="..." class="img-fluid d-lg-none invisible">
                                    </a>
                                    <div class="col-lg-9 col-md-12 col-12">
                                        <!-- Card body -->
                                        <div class="card-body">
                                            <h3 class="mb-2 text-truncate-line-2"><a href="#" class="text-inherit">Bootstrap 5 Beginner Tutorial</a></h3>
                                            <!-- List inline -->
                                            <ul class="mb-5 list-inline">
                                                <li class="list-inline-item">
                                                    <span>
                                                       <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-clock align-baseline" viewBox="0 0 16 16">
                                                <path d="M8 3.5a.5.5 0 0 0-1 0V9a.5.5 0 0 0 .252.434l3.5 2a.5.5 0 0 0 .496-.868L8 8.71V3.5z"></path>
                                                <path d="M8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16zm7-8A7 7 0 1 1 1 8a7 7 0 0 1 14 0z"></path>
                                            </svg>
                                                    </span>
                                                    <span>2h 46m</span>
                                                </li>
                                                <li class="list-inline-item">
                                                    <svg class="me-1 mt-n1" width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <rect x="3" y="8" width="2" height="6" rx="1" fill="#754FFE"></rect>
                                                        <rect x="7" y="5" width="2" height="9" rx="1" fill="#754FFE"></rect>
                                                        <rect x="11" y="2" width="2" height="12" rx="1" fill="#754FFE"></rect>
                                                    </svg>
                                                    Advance
                                                </li>
                                                <li class="list-inline-item">
                                                    <span class="align-text-top lh-1">
                                                        <span class="fs-6">
                                                            <svg
                                                                xmlns="http://www.w3.org/2000/svg"
                                                                width="11"
                                                                height="11"
                                                                fill="currentColor"
                                                                class="bi bi-star-fill text-warning"
                                                                viewBox="0 0 16 16">
                                                                <path
                                                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z">
                                                            </svg>
                                                            <svg
                                                                xmlns="http://www.w3.org/2000/svg"
                                                                width="11"
                                                                height="11"
                                                                fill="currentColor"
                                                                class="bi bi-star-fill text-warning"
                                                                viewBox="0 0 16 16">
                                                                <path
                                                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z">
                                                            </svg>
                                                            <svg
                                                                xmlns="http://www.w3.org/2000/svg"
                                                                width="11"
                                                                height="11"
                                                                fill="currentColor"
                                                                class="bi bi-star-fill text-warning"
                                                                viewBox="0 0 16 16">
                                                                <path
                                                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z">
                                                            </svg>
                                                            <svg
                                                                xmlns="http://www.w3.org/2000/svg"
                                                                width="11"
                                                                height="11"
                                                                fill="currentColor"
                                                                class="bi bi-star-fill text-warning"
                                                                viewBox="0 0 16 16">
                                                                <path
                                                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z">
                                                            </svg>
                                                            <svg
                                                                xmlns="http://www.w3.org/2000/svg"
                                                                width="11"
                                                                height="11"
                                                                fill="currentColor"
                                                                class="bi bi-star-fill text-warning"
                                                                viewBox="0 0 16 16">
                                                                <path
                                                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z">
                                                            </svg>
                                                        </span>
                                                    </span>

                                                    <span class="text-warning">4.5</span>
                                                    <span class="fs-6">(7,900)</span>
                                                </li>
                                            </ul>
                                            <!-- Row -->
                                            <div class="row align-items-center g-0">
                                                <div class="col-auto">
                                                    <img src="{{ asset('assets/images/avatar/avatar-2.jpg') }}" class="rounded-circle avatar-xs" alt="">
                                                </div>
                                                <div class="col ms-2">
                                                    <span>Ted Hawkins</span>
                                                </div>
                                                <div class="col-auto">
                                                    <a href="#" class="text-reset bookmark">
                                                        <i class="fe fe-bookmark fs-4"></i>
                                                    </a>
                                                </div>
                                            </div>
                                            <div></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Card -->
                            <div class="card mb-4 card-hover">
                                <!-- Row -->
                                <div class="row g-0">
                                    <a class="col-12 col-md-12 col-xl-3 col-lg-3 bg-cover img-left-rounded" style="background-image: url({{ asset('assets/images/course/course-graphql.jpg') }})" href="#">
                                        <img src="{{ asset('assets/images/course/course-graphql.jpg') }}" alt="..." class="img-fluid d-lg-none invisible">
                                    </a>
                                    <div class="col-lg-9 col-md-12 col-12">
                                        <!-- Card body -->
                                        <div class="card-body">
                                            <h3 class="mb-2 text-truncate-line-2"><a href="#" class="text-inherit">Getting Started WithGraphQL.js</a></h3>
                                            <!-- List inline -->
                                            <ul class="mb-5 list-inline">
                                                <li class="list-inline-item">
                                                    <span>
                                                       <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-clock align-baseline" viewBox="0 0 16 16">
                                                <path d="M8 3.5a.5.5 0 0 0-1 0V9a.5.5 0 0 0 .252.434l3.5 2a.5.5 0 0 0 .496-.868L8 8.71V3.5z"></path>
                                                <path d="M8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16zm7-8A7 7 0 1 1 1 8a7 7 0 0 1 14 0z"></path>
                                            </svg>
                                                    </span>
                                                    <span>1h 30m</span>
                                                </li>
                                                <li class="list-inline-item">
                                                    <svg class="me-1 mt-n1" width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <rect x="3" y="8" width="2" height="6" rx="1" fill="#754FFE"></rect>
                                                        <rect x="7" y="5" width="2" height="9" rx="1" fill="#DBD8E9"></rect>
                                                        <rect x="11" y="2" width="2" height="12" rx="1" fill="#DBD8E9"></rect>
                                                    </svg>
                                                    Beginner
                                                </li>
                                                <li class="list-inline-item">
                                                    <span class="align-text-top lh-1">
                                                        <span class="fs-6">
                                                            <svg
                                                                xmlns="http://www.w3.org/2000/svg"
                                                                width="11"
                                                                height="11"
                                                                fill="currentColor"
                                                                class="bi bi-star-fill text-warning"
                                                                viewBox="0 0 16 16">
                                                                <path
                                                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z">
                                                            </svg>
                                                            <svg
                                                                xmlns="http://www.w3.org/2000/svg"
                                                                width="11"
                                                                height="11"
                                                                fill="currentColor"
                                                                class="bi bi-star-fill text-warning"
                                                                viewBox="0 0 16 16">
                                                                <path
                                                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z">
                                                            </svg>
                                                            <svg
                                                                xmlns="http://www.w3.org/2000/svg"
                                                                width="11"
                                                                height="11"
                                                                fill="currentColor"
                                                                class="bi bi-star-fill text-warning"
                                                                viewBox="0 0 16 16">
                                                                <path
                                                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z">
                                                            </svg>
                                                            <svg
                                                                xmlns="http://www.w3.org/2000/svg"
                                                                width="11"
                                                                height="11"
                                                                fill="currentColor"
                                                                class="bi bi-star-fill text-warning"
                                                                viewBox="0 0 16 16">
                                                                <path
                                                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z">
                                                            </svg>
                                                            <svg
                                                                xmlns="http://www.w3.org/2000/svg"
                                                                width="11"
                                                                height="11"
                                                                fill="currentColor"
                                                                class="bi bi-star-fill text-warning"
                                                                viewBox="0 0 16 16">
                                                                <path
                                                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z">
                                                            </svg>
                                                        </span>
                                                    </span>

                                                    <span class="text-warning">4.5</span>

                                                    <span class="fs-6">(8,245)</span>
                                                </li>
                                            </ul>
                                            <!-- Row -->
                                            <div class="row align-items-center g-0">
                                                <div class="col-auto">
                                                    <img src="{{ asset('assets/images/avatar/avatar-4.jpg') }}" class="rounded-circle avatar-xs" alt="">
                                                </div>
                                                <div class="col ms-2">
                                                    <span>Juanita Bell</span>
                                                </div>
                                                <div class="col-auto">
                                                    <a href="#" class="text-reset bookmark">
                                                        <i class="fe fe-bookmark fs-4"></i>
                                                    </a>
                                                </div>
                                            </div>
                                            <div></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Card -->
                            <div class="card mb-4 card-hover">
                                <!-- Row -->
                                <div class="row g-0">
                                    <a class="col-12 col-md-12 col-xl-3 col-lg-3 bg-cover img-left-rounded" style="background-image: url({{ asset('assets/images/course/course-react.jpg') }})" href="#">
                                        <img src="{{ asset('assets/images/course/course-react.jpg') }}" alt="..." class="img-fluid d-lg-none invisible">
                                    </a>
                                    <div class="col-lg-9 col-md-12 col-12">
                                        <!-- Card body -->
                                        <div class="card-body">
                                            <h3 class="mb-2 text-truncate-line-2"><a href="#" class="text-inherit">The Beginner's Guide to React</a></h3>
                                            <!-- List inline -->
                                            <ul class="mb-5 list-inline">
                                                <li class="list-inline-item">
                                                    <span>
                                                       <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-clock align-baseline" viewBox="0 0 16 16">
                                                <path d="M8 3.5a.5.5 0 0 0-1 0V9a.5.5 0 0 0 .252.434l3.5 2a.5.5 0 0 0 .496-.868L8 8.71V3.5z"></path>
                                                <path d="M8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16zm7-8A7 7 0 1 1 1 8a7 7 0 0 1 14 0z"></path>
                                            </svg>
                                                    </span>
                                                    <span>2h 30m</span>
                                                </li>
                                                <li class="list-inline-item">
                                                    <svg class="me-1 mt-n1" width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <rect x="3" y="8" width="2" height="6" rx="1" fill="#754FFE"></rect>
                                                        <rect x="7" y="5" width="2" height="9" rx="1" fill="#754FFE"></rect>
                                                        <rect x="11" y="2" width="2" height="12" rx="1" fill="#DBD8E9"></rect>
                                                    </svg>
                                                    Intermediate
                                                </li>
                                                <li class="list-inline-item">
                                                    <span class="align-text-top lh-1">
                                                        <span class="fs-6">
                                                            <svg
                                                                xmlns="http://www.w3.org/2000/svg"
                                                                width="11"
                                                                height="11"
                                                                fill="currentColor"
                                                                class="bi bi-star-fill text-warning"
                                                                viewBox="0 0 16 16">
                                                                <path
                                                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z">
                                                            </svg>
                                                            <svg
                                                                xmlns="http://www.w3.org/2000/svg"
                                                                width="11"
                                                                height="11"
                                                                fill="currentColor"
                                                                class="bi bi-star-fill text-warning"
                                                                viewBox="0 0 16 16">
                                                                <path
                                                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z">
                                                            </svg>
                                                            <svg
                                                                xmlns="http://www.w3.org/2000/svg"
                                                                width="11"
                                                                height="11"
                                                                fill="currentColor"
                                                                class="bi bi-star-fill text-warning"
                                                                viewBox="0 0 16 16">
                                                                <path
                                                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z">
                                                            </svg>
                                                            <svg
                                                                xmlns="http://www.w3.org/2000/svg"
                                                                width="11"
                                                                height="11"
                                                                fill="currentColor"
                                                                class="bi bi-star-fill text-warning"
                                                                viewBox="0 0 16 16">
                                                                <path
                                                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z">
                                                            </svg>
                                                            <svg
                                                                xmlns="http://www.w3.org/2000/svg"
                                                                width="11"
                                                                height="11"
                                                                fill="currentColor"
                                                                class="bi bi-star-fill text-warning"
                                                                viewBox="0 0 16 16">
                                                                <path
                                                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z">
                                                            </svg>
                                                        </span>
                                                    </span>
                                                    <span class="text-warning">4.5</span>
                                                    <span class="fs-6">(3,200)</span>
                                                </li>
                                            </ul>
                                            <!-- Row -->
                                            <div class="row align-items-center g-0">
                                                <div class="col-auto">
                                                    <img src="{{ asset('assets/images/avatar/avatar-5.jpg') }}" class="rounded-circle avatar-xs" alt="">
                                                </div>
                                                <div class="col ms-2">
                                                    <span>Claire Robertson</span>
                                                </div>
                                                <div class="col-auto">
                                                    <a href="#" class="text-reset bookmark">
                                                        <i class="fe fe-bookmark fs-4"></i>
                                                    </a>
                                                </div>
                                            </div>
                                            <div></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Card -->
                            <div class="card mb-4 card-hover">
                                <div class="row g-0">
                                    <a
                                        class="col-12 col-md-12 col-xl-3 col-lg-3 bg-cover img-left-rounded"
                                        style="background-image: url({{ asset('assets/images/course/course-javascript.jpg') }})"
                                        href="#">
                                        <img src="{{ asset('assets/images/course/course-javascript.jpg') }}" alt="..." class="img-fluid d-lg-none invisible">
                                    </a>
                                    <div class="col-lg-9 col-md-12 col-12">
                                        <!-- Card body -->
                                        <div class="card-body">
                                            <h3 class="mb-2 text-truncate-line-2"><a href="#" class="text-inherit">Applying JavaScript and using the console.</a></h3>
                                            <!-- List inline -->
                                            <ul class="mb-5 list-inline">
                                                <li class="list-inline-item">
                                                    <span>
                                                       <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-clock align-baseline" viewBox="0 0 16 16">
                                                <path d="M8 3.5a.5.5 0 0 0-1 0V9a.5.5 0 0 0 .252.434l3.5 2a.5.5 0 0 0 .496-.868L8 8.71V3.5z"></path>
                                                <path d="M8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16zm7-8A7 7 0 1 1 1 8a7 7 0 0 1 14 0z"></path>
                                            </svg>
                                                    </span>
                                                    <span>1h 30m</span>
                                                </li>
                                                <li class="list-inline-item">
                                                    <svg class="me-1 mt-n1" width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <rect x="3" y="8" width="2" height="6" rx="1" fill="#754FFE"></rect>
                                                        <rect x="7" y="5" width="2" height="9" rx="1" fill="#DBD8E9"></rect>
                                                        <rect x="11" y="2" width="2" height="12" rx="1" fill="#DBD8E9"></rect>
                                                    </svg>
                                                    Beginner
                                                </li>
                                                <li class="list-inline-item">
                                                    <span class="align-text-top lh-1">
                                                        <span class="fs-6">
                                                            <svg
                                                                xmlns="http://www.w3.org/2000/svg"
                                                                width="11"
                                                                height="11"
                                                                fill="currentColor"
                                                                class="bi bi-star-fill text-warning"
                                                                viewBox="0 0 16 16">
                                                                <path
                                                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z">
                                                            </svg>
                                                            <svg
                                                                xmlns="http://www.w3.org/2000/svg"
                                                                width="11"
                                                                height="11"
                                                                fill="currentColor"
                                                                class="bi bi-star-fill text-warning"
                                                                viewBox="0 0 16 16">
                                                                <path
                                                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z">
                                                            </svg>
                                                            <svg
                                                                xmlns="http://www.w3.org/2000/svg"
                                                                width="11"
                                                                height="11"
                                                                fill="currentColor"
                                                                class="bi bi-star-fill text-warning"
                                                                viewBox="0 0 16 16">
                                                                <path
                                                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z">
                                                            </svg>
                                                            <svg
                                                                xmlns="http://www.w3.org/2000/svg"
                                                                width="11"
                                                                height="11"
                                                                fill="currentColor"
                                                                class="bi bi-star-fill text-warning"
                                                                viewBox="0 0 16 16">
                                                                <path
                                                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z">
                                                            </svg>
                                                            <svg
                                                                xmlns="http://www.w3.org/2000/svg"
                                                                width="11"
                                                                height="11"
                                                                fill="currentColor"
                                                                class="bi bi-star-fill text-warning"
                                                                viewBox="0 0 16 16">
                                                                <path
                                                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z">
                                                            </svg>
                                                        </span>
                                                    </span>
                                                    <span class="text-warning">4.5</span>
                                                    <span class="fs-6">(6,600)</span>
                                                </li>
                                            </ul>
                                            <!-- Row -->
                                            <div class="row align-items-center g-0">
                                                <div class="col-auto">
                                                    <img src="{{ asset('assets/images/avatar/avatar-10.jpg') }}" class="rounded-circle avatar-xs" alt="">
                                                </div>
                                                <div class="col ms-2">
                                                    <span>Ted Hawkins</span>
                                                </div>
                                                <div class="col-auto">
                                                    <a href="#" class="text-reset bookmark">
                                                        <i class="fe fe-bookmark fs-4"></i>
                                                    </a>
                                                </div>
                                            </div>
                                            <div></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Card -->
                            <div class="card mb-4 card-hover">
                                <div class="row g-0">
                                    <a class="col-12 col-md-12 col-xl-3 col-lg-3 bg-cover img-left-rounded" style="background-image: url({{ asset('assets/images/course/course-node.jpg') }})" href="#">
                                        <img src="{{ asset('assets/images/course/course-node.jpg') }}" alt="..." class="img-fluid d-lg-none invisible">
                                    </a>
                                    <div class="col-lg-9 col-md-12 col-12">
                                        <!-- Card body -->
                                        <div class="card-body">
                                            <h3 class="mb-2 text-truncate-line-2"><a href="#" class="text-inherit">Node.js Tutorials - For beginners and professionals</a></h3>
                                            <!-- list inline -->
                                            <ul class="mb-5 list-inline">
                                                <li class="list-inline-item">
                                                    <span>
                                                       <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-clock align-baseline" viewBox="0 0 16 16">
                                                <path d="M8 3.5a.5.5 0 0 0-1 0V9a.5.5 0 0 0 .252.434l3.5 2a.5.5 0 0 0 .496-.868L8 8.71V3.5z"></path>
                                                <path d="M8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16zm7-8A7 7 0 1 1 1 8a7 7 0 0 1 14 0z"></path>
                                            </svg>
                                                    </span>
                                                    <span>1h 30m</span>
                                                </li>
                                                <li class="list-inline-item">
                                                    <svg class="me-1 mt-n1" width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <rect x="3" y="8" width="2" height="6" rx="1" fill="#754FFE"></rect>
                                                        <rect x="7" y="5" width="2" height="9" rx="1" fill="#DBD8E9"></rect>
                                                        <rect x="11" y="2" width="2" height="12" rx="1" fill="#DBD8E9"></rect>
                                                    </svg>
                                                    Beginner
                                                </li>
                                                <li class="list-inline-item">
                                                    <span class="align-text-top lh-1">
                                                        <span class="fs-6">
                                                            <svg
                                                                xmlns="http://www.w3.org/2000/svg"
                                                                width="11"
                                                                height="11"
                                                                fill="currentColor"
                                                                class="bi bi-star-fill text-warning"
                                                                viewBox="0 0 16 16">
                                                                <path
                                                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z">
                                                            </svg>
                                                            <svg
                                                                xmlns="http://www.w3.org/2000/svg"
                                                                width="11"
                                                                height="11"
                                                                fill="currentColor"
                                                                class="bi bi-star-fill text-warning"
                                                                viewBox="0 0 16 16">
                                                                <path
                                                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z">
                                                            </svg>
                                                            <svg
                                                                xmlns="http://www.w3.org/2000/svg"
                                                                width="11"
                                                                height="11"
                                                                fill="currentColor"
                                                                class="bi bi-star-fill text-warning"
                                                                viewBox="0 0 16 16">
                                                                <path
                                                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z">
                                                            </svg>
                                                            <svg
                                                                xmlns="http://www.w3.org/2000/svg"
                                                                width="11"
                                                                height="11"
                                                                fill="currentColor"
                                                                class="bi bi-star-fill text-warning"
                                                                viewBox="0 0 16 16">
                                                                <path
                                                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z">
                                                            </svg>
                                                            <svg
                                                                xmlns="http://www.w3.org/2000/svg"
                                                                width="11"
                                                                height="11"
                                                                fill="currentColor"
                                                                class="bi bi-star-fill text-warning"
                                                                viewBox="0 0 16 16">
                                                                <path
                                                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z">
                                                            </svg>
                                                        </span>
                                                    </span>
                                                    <span class="text-warning">4.5</span>
                                                    <span class="fs-6">(2,700)</span>
                                                </li>
                                            </ul>
                                            <!-- row -->
                                            <div class="row align-items-center g-0">
                                                <div class="col-auto">
                                                    <img src="{{ asset('assets/images/avatar/avatar-6.jpg') }}" class="rounded-circle avatar-xs" alt="">
                                                </div>
                                                <div class="col ms-2">
                                                    <span>Sumona Khaat</span>
                                                </div>
                                                <div class="col-auto">
                                                    <a href="#" class="text-reset bookmark">
                                                        <i class="fe fe-bookmark fs-4"></i>
                                                    </a>
                                                </div>
                                            </div>
                                            <div></div>
                                        </div>
                                    </div>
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