@props(['events', 'workshop_events', 'forum_events', 'webinar_events', 'other_events'])
<div class="tab-content" id="pills-tabContent">
    <!-- All Categories Pane -->
    <div class="tab-pane fade show active" id="pills-allcategory" role="tabpanel" aria-labelledby="pills-allcategory-tab">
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
                @if ($events->count() > 0)
                    @foreach($events as $event)
                        <div class="item">
                            <!-- Card -->
                            <div class="card card-hover mb-3">
                                
                                <a href="{{ route('event.registration', $event->slug) }}">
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
    </div>

    <!-- Workshop Pane -->
    <div class="tab-pane fade" id="pills-workshop" role="tabpanel" aria-labelledby="pills-workshop-tab">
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
                @if ($workshop_events->count() > 0)
                    @foreach($workshop_events as $event)
                        <div class="item">
                            <!-- Card -->
                            <div class="card card-hover mb-3">
                                
                                <a href="{{ route('event.registration', $event->slug) }}">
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
                    <p class="text-center pt-3">No workshop events found.</p>
                @endif
            </div>
        </div>
    </div>

    <!-- Forum Pane -->
    <div class="tab-pane fade" id="pills-forum" role="tabpanel" aria-labelledby="pills-forum-tab">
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
                @if ($forum_events->count() > 0)
                    @foreach($forum_events as $event)
                        <div class="item">
                            <div class="card card-hover mb-3">
                                
                                <a href="{{ route('event.registration', $event->slug) }}">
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
                    <p class="text-center pt-3">No forum events found.</p>
                @endif
            </div>
        </div>
    </div>
    
    <!-- Webinar Pane -->
    <div class="tab-pane fade" id="pills-webinar" role="tabpanel" aria-labelledby="pills-webinar-tab">
        <div class="position-relative">
            <ul class="controls" id="sliderFourthControls">
                <li class="prev">
                    <i class="fe fe-chevron-left"></i>
                </li>
                <li class="next">
                    <i class="fe fe-chevron-right"></i>
                </li>
            </ul>

            <div class="sliderFourth">
                @if ($webinar_events->count() > 0)
                    @foreach($webinar_events as $event)
                        <div class="item">
                            <div class="card card-hover mb-3">
                                
                                <a href="{{ route('event.registration', $event->slug) }}">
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
                    <p class="text-center pt-3">No webinar events found.</p>
                @endif
            </div>
        </div>
    </div>
    
    <!-- Other Pane -->
    <div class="tab-pane fade" id="pills-other" role="tabpanel" aria-labelledby="pills-other-tab">
        <div class="position-relative">
            <ul class="controls" id="sliderFifthControls">
                <li class="prev">
                    <i class="fe fe-chevron-left"></i>
                </li>
                <li class="next">
                    <i class="fe fe-chevron-right"></i>
                </li>
            </ul>

            <div class="sliderFifth">
                @if ($other_events->count() > 0)
                    @foreach($other_events as $event)
                        <div class="item">
                            <div class="card card-hover mb-3">
                                
                                <a href="{{ route('event.registration', $event->slug) }}">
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
                    <p class="text-center pt-3">Other events not found.</p>
                @endif
            </div>
        </div>
    </div>
</div>