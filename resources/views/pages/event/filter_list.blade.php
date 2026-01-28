<x-layout.guest>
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
                            <h4 class="mb-3 mb-md-0">Displaying 6 out of {{ $events->count() }} events</h4>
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
                            <!-- All Type -->
                            <div class="form-check mb-1">
                                <input type="checkbox" class="form-check-input" id="allCheck" checked>
                                <label class="form-check-label" for="allCheck">All Types</label>
                            </div>
                            <!-- Physical -->
                            <div class="form-check mb-1">
                                <input type="checkbox" class="form-check-input" id="physicalEventsCheck">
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
                            <div class="form-check mb-1">
                                <input type="checkbox" class="form-check-input" id="allCheck" checked>
                                <label class="form-check-label" for="allCheck">All</label>
                            </div>
                            @if ($event_categories->count() > 0)
                                @foreach($event_categories as $category)
                                    <div class="form-check mb-1">
                                        <input type="checkbox" class="form-check-input" id="{{ $category->name }}Check">
                                        <label class="form-check-label" for="{{ $category->name }}Check">{{ $category->name }}</label>
                                    </div>
                                @endforeach
                            @else 
                                <p class="text-center pt-3">No categories found.</p>
                            @endif

                        </div>
                    </div>
                </div>

                <!-- Tab content -->
                <div class="col-xl-9 col-lg-9 col-md-8 col-12">
                    <div class="tab-content">
                        <!-- Tab pane Grid -->
                        <div class="tab-pane fade show active pb-4" id="tabPaneGrid" role="tabpanel" aria-labelledby="tabPaneGrid">
                            <div class="row">
                                @if ($events->count() > 0)
                                    @foreach($events as $event)
                                        <div class="col-lg-4 col-md-6 col-12">
                                            <!-- Card -->
                                            <div class="card card-hover mb-4">
                                              
                                                <a href="{{ route('event.single', $event->slug) }}">
                                                    <img src="{{  (!empty($event->image)) ? asset($event->image) : asset('uploads/avatar.png') }}" 
                                                        alt="event" 
                                                        class="card-img-top"
                                                    >
                                                </a>
                                                <!-- Card Body -->
                                                <div class="card-body">
                                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                                        @if($event->category->slug === 'forum')
                                                            <span class="badge bg-success-soft">{{ $event->category->name }}</span>
                                                        @elseif($event->category->slug === 'workshop')
                                                            <span class="badge bg-primary-soft">{{ $event->category->name }}</span>
                                                        @elseif($event->category->slug === 'webinar' || $event->category->slug === 'serminar')
                                                            <span class="badge bg-warning-soft">{{ $event->category->name }}</span>
                                                        @elseif($event->category->slug === 'marathon')
                                                            <span class="badge bg-danger-soft">{{ $event->category->name }}</span>
                                                        @else
                                                            <span class="badge bg-secondary-soft">{{ $event->category->name }}</span>
                                                        @endif
                                                        
                                                        <a href="#" class="fs-5">
                                                            <i class="fe fe-bookmark align-middle fs-4 text-reset bookmark"></i>
                                                            {{-- <i class="fe fe-heart align-middle"></i> --}}
                                                        </a>
                                                    </div>
                                                    <h4 class="mb-3 text-truncate-line-2">
                                                        <a href="{{ route('event.registration', $event->slug) }}" class="text-inherit">{{ $event->title }}</a>
                                                    </h4>
                                             
                                                    <div class="mb-0">
                                                        <p class="lh-1 fs-6">
                                                            <span class="me-1">
                                                                <i class="bi bi-calendar-check"></i>
                                                            </span>
                                                            <span>{{ $event->full_start_date }}</span>
                                                        </p>
                                                        <p class="lh-1 fs-6">
                                                            <span class="align-text-top me-1">
                                                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" class="bi bi-clock" viewBox="0 0 16 16">
                                                                <path d="M8 3.5a.5.5 0 0 0-1 0V9a.5.5 0 0 0 .252.434l3.5 2a.5.5 0 0 0 .496-.868L8 8.71V3.5z" />
                                                                <path d="M8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16zm7-8A7 7 0 1 1 1 8a7 7 0 0 1 14 0z" />
                                                                </svg>
                                                            </span>
                                                            <span>{{ $event->start_time }} – {{ $event->due_time }}</span>
                                                        </p>
                                                    </div>
                                                </div>
                                                <!-- Card Footer -->
                                                <div class="card-footer">
                                                    <div class="row align-items-center g-0">
                                                        <div class="col">
                                                            <h5 class="mb-0">$39.00</h5>
                                                        </div>
                            
                                                        <div class="col-auto">
                                                            {{-- <a href="#" class="text-inherit">
                                                                <i class="fe fe-shopping-cart text-primary align-middle me-2"></i>
                                                                Register
                                                            </a> --}}
                                                            <a href="{{ route('event.registration', $event->slug) }}" class="btn btn-light-primary text-primary">Register Now</a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                @else 
                                    <p class="text-center pt-3">No events found.</p>
                                @endif
                            </div>
                        </div>

                        <!-- Tab pane List -->
                        <div class="tab-pane fade pb-4" id="tabPaneList" role="tabpanel" aria-labelledby="tabPaneList">
                            <!-- Card -->
                            @if ($events->count() > 0)
                                @foreach($events as $event)
                                    <div class="card mb-4 card-hover">
                                        <div class="row g-0">
                                            <a class="col-12 col-md-12 col-xl-3 col-lg-3 bg-cover img-left-rounded" style="background-image: url({{  (!empty($event->image)) ? asset($event->image) : asset('uploads/avatar.png') }})" href="{{ route('event.registration', $event->slug) }}">
                                                <img src="{{  (!empty($event->image)) ? asset($event->image) : asset('uploads/avatar.png') }}" 
                                                    alt="event" 
                                                    class="img-fluid d-lg-none invisible"
                                                >
                                            </a>
                                            <div class="col-lg-9 col-md-12 col-12">
                                                <!-- Card body -->
                                                <div class="card-body">
                                                    <!-- Title -->
                                                    <h3 class="mb-2 text-truncate-line-2"><a href="{{ route('event.registration', $event->slug) }}" class="text-inherit">{{ $event->title }}</a></h3>
                                                    
                                                    <!-- Event Category -->
                                                    @if($event->category->slug === 'forum')
                                                        <span class="badge bg-success-soft mb-3">{{ $event->category->name }}</span>
                                                    @elseif($event->category->slug === 'workshop')
                                                        <span class="badge bg-primary-soft mb-3">{{ $event->category->name }}</span>
                                                    @elseif($event->category->slug === 'webinar' || $event->category->slug === 'serminar')
                                                        <span class="badge bg-warning-soft mb-3">{{ $event->category->name }}</span>
                                                    @elseif($event->category->slug === 'marathon')
                                                        <span class="badge bg-danger-soft mb-3">{{ $event->category->name }}</span>
                                                    @else
                                                        <span class="badge bg-secondary-soft mb-3">{{ $event->category->name }}</span>
                                                    @endif

                                                    <!-- Date and Time -->
                                                    <div class="mb-0">
                                                        <p class="lh-1 fs-6">
                                                            <span class="me-1">
                                                                <i class="bi bi-calendar-check"></i>
                                                            </span>
                                                            <span>{{ $event->full_start_date }}</span>
                                                        </p>
                                                        <p class="lh-1 fs-6">
                                                            <span class="align-text-top me-1">
                                                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" class="bi bi-clock" viewBox="0 0 16 16">
                                                                <path d="M8 3.5a.5.5 0 0 0-1 0V9a.5.5 0 0 0 .252.434l3.5 2a.5.5 0 0 0 .496-.868L8 8.71V3.5z" />
                                                                <path d="M8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16zm7-8A7 7 0 1 1 1 8a7 7 0 0 1 14 0z" />
                                                                </svg>
                                                            </span>
                                                            <span>{{ $event->start_time }} – {{ $event->due_time }}</span>
                                                        </p>
                                                    </div>

                                                    <!-- Row -->
                                                    <div class="row justify-content-between g-0">
                                                        {{-- <div class="col-auto">
                                                            <img src="{{ asset('assets/images/avatar/avatar-3.jpg') }}" class="rounded-circle avatar-xs" alt="">
                                                        </div>
                                                        <div class="col ms-2">
                                                            <span>Morris Mccoy</span>
                                                        </div> --}}
                                                        <div class="col-auto">
                                                            <a href="{{ route('landing.lead.event') }}" class="btn btn-light-primary text-primary">Register Now</a>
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
                                @endforeach
                            @else 
                                <p class="text-center pt-3">No events found.</p>
                            @endif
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
</x-layout.guest>