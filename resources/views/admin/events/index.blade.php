<x-layout.admin>
    <!-- Container fluid -->
    <section class="container-fluid p-4">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-12">
                <!-- Page Header -->
                <div class="border-bottom pb-3 mb-3 d-md-flex align-items-center justify-content-between">
                    <div class="mb-3 mb-md-0">
                        <h1 class="mb-1 h2 fw-bold">
                            Events
                            <span class="fs-5">({{ $events->count() }})</span>
                        </h1>
                        <!-- Breadcrumb -->
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item">
                                    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
                                </li>
                                {{-- <li class="breadcrumb-item">
                                    <a href="#">Events</a>
                                </li> --}}
                                <li class="breadcrumb-item active" aria-current="page">Events</li>
                            </ol>
                        </nav>
                    </div>
                    <div>
                        <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#new-event">Add New Event</a>
                        @include('admin.events.modals.create')
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-12 col-md-12 col-12">
                <!-- Card -->
                <div class="card rounded-3">
                    <!-- Card header -->
                    <div class="card-header p-0">
                        <div>
                            <!-- Nav -->
                            <ul class="nav nav-lb-tab border-bottom-0" id="tab" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link active" id="events-tab" data-bs-toggle="pill" href="#events" role="tab" aria-controls="events" aria-selected="true">All</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="approved-tab" data-bs-toggle="pill" href="#approved" role="tab" aria-controls="approved" aria-selected="false">Approved</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="pending-tab" data-bs-toggle="pill" href="#pending" role="tab" aria-controls="pending" aria-selected="false">Pending</a>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <div class="p-4 row">
                        <!-- Search Form -->
                        <form class="d-flex align-items-center col-12 col-md-12 col-lg-12">
                            <span class="position-absolute ps-3 search-icon"><i class="fe fe-search"></i></span>
                            <input type="search" class="form-control shadow-none ps-6" placeholder="Search Event">
                        </form>
                    </div>

                    <div>
                        <!-- Table -->
                        <div class="tab-content" id="tabContent">
                            <!--All Events -->
                            <div class="tab-pane fade show active" id="events" role="tabpanel" aria-labelledby="events-tab">
                                <div class="table-responsive border-0 overflow-y-hidden">
                                    <table class="table mb-0 text-nowrap table-centered table-hover">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Event</th>
                                                <th>Category</th>
                                                <th>Organizer</th>
                                                <th>Status</th>
                                                <th>Action</th>
                                                {{-- <th></th> --}}
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @if ($events->count() > 0)
                                                @foreach($events as $event)
                                                    <tr>
                                                        <td>

                                                            <a href="#" class="text-inherit">
                                                                <div class="d-flex align-items-center">
                                                                    
                                                                    <div>
                                                                        {{-- <img src="{{ asset('assets/images/course/course-gatsby.jpg') }}" 
                                                                            alt="" 
                                                                            class="img-4by3-lg rounded"> 
                                                                        --}}
                                                                        <img onclick="openFullscreen(this)"
                                                                            src="{{  (!empty($event->image)) ? asset($event->image) : asset('uploads/avatar.png') }}" 
                                                                            alt="" 
                                                                            class="img-4by3-lg rounded"
                                                                        >
                                                                    </div>
                                                                    <div class="ms-3">
                                                                        <h4 class="mb-1 text-primary-hover">{{ $event->title }}</h4>
                                                                        <span>Added on {{ $event->created_at_formatted }}</span>
                                                                    </div>
                                                                </div>
                                                            </a>
                                                        </td>
                                                        <td>
                                                            <div class="d-flex align-items-center">
                                                                <h5 class="mb-0">{{ $event->category->name }}</h5>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="d-flex align-items-center">
                                                                <img src="{{  (!empty($event->organizer->photo)) ? asset($event->organizer->photo) : asset('uploads/avatar.png') }}" alt="" class="rounded-circle avatar-xs me-2">
                                                                <h5 class="mb-0">{{ $event->organizer->full_name }}</h5>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            @if($event->status == 'pending')
                                                                <span class="badge-dot bg-warning me-1 d-inline-block align-middle"></span>
                                                                Pending
                                                            @elseif($event->status == 'approved')
                                                                <span class="badge-dot bg-success me-1 d-inline-block align-middle"></span>
                                                                Live
                                                            @else 
                                                                N/A
                                                            @endif
                                                        </td>
                                                        {{-- <td>
                                                            <a href="#" class="btn btn-outline-secondary btn-sm">Reject</a>
                                                            <a href="#" class="btn btn-success btn-sm">Approved</a>
                                                        </td> --}}
                                                        <td>
                                                            <span class="dropdown dropstart">
                                                                <a
                                                                    class="btn-icon btn btn-ghost btn-sm rounded-circle"
                                                                    href="#"
                                                                    role="button"
                                                                    id="courseDropdown1"
                                                                    data-bs-toggle="dropdown"
                                                                    data-bs-offset="-20,20"
                                                                    aria-expanded="false">
                                                                    <i class="fe fe-more-vertical"></i>
                                                                </a>
                                                                <span class="dropdown-menu" aria-labelledby="courseDropdown2">
                                                                    <span class="dropdown-header">Action</span>
                                                                    <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#edit-event-{{ $event->id }}">
                                                                        <i class="fe fe-edit dropdown-item-icon"></i>
                                                                        Edit
                                                                    </a>
                                                                    <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#show-event-{{ $event->id }}">
                                                                        <i class="fe fe-eye dropdown-item-icon"></i>
                                                                        Show
                                                                    </a>

                                                                    @if($event->status == 'pending')
                                                                        <a class="dropdown-item" href="{{ route('admin.event.approve', $event->id) }}">
                                                                            <i class="fe fe-check dropdown-item-icon"></i>
                                                                            Approve
                                                                        </a>
                                                                    @elseif($event->status == 'approved')
                                                                        <a class="dropdown-item" href="{{ route('admin.event.pending', $event->id) }}">
                                                                            <i class="fe fe-alert-circle dropdown-item-icon"></i>
                                                                            Mark As Pending
                                                                        </a>
                                                                    @else
                                                                    @endif
                                                                    {{-- <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#trash-event-{{ $event->id }}"> --}}
                                                                    <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#delete-event-{{ $event->id }}">
                                                                        <i class="fe fe-trash dropdown-item-icon"></i>
                                                                        Delete
                                                                    </a>
                                                                </span>
                                                            </span>
                                                        </td>
                                            
                                                        @include('admin.events.modals.edit')
                                                        @include('admin.events.modals.show')
                                                        @include('admin.events.modals.trash')
                                                        @include('admin.events.modals.delete')
                                                    </tr>
                                                @endforeach
                                            @else 
                                                <tr>
                                                    <td colspan="8" class="text-center pt-3">No events found.</td>
                                                </tr>
                                            @endif
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <!--Approved Events -->
                            <div class="tab-pane fade" id="approved" role="tabpanel" aria-labelledby="approved-tab">
                                <div class="table-responsive border-0 overflow-y-hidden">
                                    <table class="table mb-0 text-nowrap table-centered table-hover">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Event</th>
                                                <th>Organizer</th>
                                                <th>Status</th>
                                                <th>Action</th>
                                                {{-- <th></th> --}}
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @if ($approved_events->count() > 0)
                                                @foreach($approved_events as $event)
                                                    <tr>
                                                        <td>

                                                            <a href="#" class="text-inherit">
                                                                <div class="d-flex align-items-center">
                                                                    
                                                                    <div>
                                                                        {{-- <img src="{{ asset('assets/images/course/course-gatsby.jpg') }}" 
                                                                            alt="" 
                                                                            class="img-4by3-lg rounded"> 
                                                                        --}}
                                                                        <img onclick="openFullscreen(this)"
                                                                            src="{{  (!empty($event->image)) ? asset($event->image) : asset('uploads/avatar.png') }}" 
                                                                            onclick="openFullscreen(this)"
                                                                            alt="" 
                                                                            class="img-4by3-lg rounded"
                                                                        >
                                                                    </div>
                                                                    <div class="ms-3">
                                                                        <h4 class="mb-1 text-primary-hover">{{ $event->title }}</h4>
                                                                        <span>Added on {{ $event->created_at_formatted }}</span>
                                                                    </div>
                                                                </div>
                                                            </a>
                                                        </td>
                                                        <td>
                                                            <div class="d-flex align-items-center">
                                                                <img src="{{  (!empty($event->organizer->photo)) ? asset($event->organizer->photo) : asset('uploads/avatar.png') }}" alt="" class="rounded-circle avatar-xs me-2">
                                                                <h5 class="mb-0">{{ $event->organizer->full_name }}</h5>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            @if($event->status == 'pending')
                                                                <span class="badge-dot bg-warning me-1 d-inline-block align-middle"></span>
                                                                Pending
                                                            @elseif($event->status == 'approved')
                                                                <span class="badge-dot bg-success me-1 d-inline-block align-middle"></span>
                                                                Live
                                                            @else 
                                                                N/A
                                                            @endif
                                                        </td>
                                                        {{-- <td>
                                                            <a href="#" class="btn btn-outline-secondary btn-sm">Reject</a>
                                                            <a href="#" class="btn btn-success btn-sm">Approved</a>
                                                        </td> --}}
                                                        <td>
                                                            <span class="dropdown dropstart">
                                                                <a
                                                                    class="btn-icon btn btn-ghost btn-sm rounded-circle"
                                                                    href="#"
                                                                    role="button"
                                                                    id="courseDropdown1"
                                                                    data-bs-toggle="dropdown"
                                                                    data-bs-offset="-20,20"
                                                                    aria-expanded="false">
                                                                    <i class="fe fe-more-vertical"></i>
                                                                </a>
                                                                <span class="dropdown-menu" aria-labelledby="courseDropdown2">
                                                                    <span class="dropdown-header">Action</span>
                                                                    <a class="dropdown-item" href="#">
                                                                        <i class="fe fe-edit dropdown-item-icon"></i>
                                                                        Edit
                                                                    </a>
                                                                    <a class="dropdown-item" href="#">
                                                                        <i class="fe fe-eye dropdown-item-icon"></i>
                                                                        Show
                                                                    </a>

                                                                    @if($event->status == 'pending')
                                                                        <a class="dropdown-item" href="{{ route('admin.event.approve', $event->id) }}">
                                                                            <i class="fe fe-check dropdown-item-icon"></i>
                                                                            Approve
                                                                        </a>
                                                                    @elseif($event->status == 'approved')
                                                                        <a class="dropdown-item" href="{{ route('admin.event.pending', $event->id) }}">
                                                                            <i class="fe fe-alert-circle dropdown-item-icon"></i>
                                                                            Mark As Pending
                                                                        </a>
                                                                    @else
                                                                    @endif
                                                                    <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#delete-event-{{ $event->id }}">
                                                                        <i class="fe fe-trash dropdown-item-icon"></i>
                                                                        Delete
                                                                    </a>
                                                                </span>
                                                            </span>
                                                        </td>
                                            
                                                        @include('admin.events.modals.delete')
                                                    </tr>
                                                @endforeach
                                            @else 
                                                <tr>
                                                    <td colspan="8" class="text-center pt-3">No approved events found.</td>
                                                </tr>
                                            @endif
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <!--Pending Events -->
                            <div class="tab-pane fade" id="pending" role="tabpanel" aria-labelledby="pending-tab">
                                <div class="table-responsive border-0 overflow-y-hidden">
                                    <table class="table mb-0 text-nowrap table-centered table-hover">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Event</th>
                                                <th>Organizer</th>
                                                <th>Status</th>
                                                <th>Action</th>
                                                {{-- <th></th> --}}
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @if ($pending_events->count() > 0)
                                                @foreach($pending_events as $event)
                                                    <tr>
                                                        <td>

                                                            <a href="#" class="text-inherit">
                                                                <div class="d-flex align-items-center">
                                                                    
                                                                    <div>
                                                                        {{-- <img src="{{ asset('assets/images/course/course-gatsby.jpg') }}" 
                                                                            alt="" 
                                                                            class="img-4by3-lg rounded"> 
                                                                        --}}
                                                                        <img onclick="openFullscreen(this)"
                                                                            src="{{  (!empty($event->image)) ? asset($event->image) : asset('uploads/avatar.png') }}" 
                                                                            onclick="openFullscreen(this)"
                                                                            alt="" 
                                                                            class="img-4by3-lg rounded"
                                                                        >
                                                                    </div>
                                                                    <div class="ms-3">
                                                                        <h4 class="mb-1 text-primary-hover">{{ $event->title }}</h4>
                                                                        <span>Added on {{ $event->created_at_formatted }}</span>
                                                                    </div>
                                                                </div>
                                                            </a>
                                                        </td>
                                                        <td>
                                                            <div class="d-flex align-items-center">
                                                                <img src="{{  (!empty($event->organizer->photo)) ? asset($event->organizer->photo) : asset('uploads/avatar.png') }}" alt="" class="rounded-circle avatar-xs me-2">
                                                                <h5 class="mb-0">{{ $event->organizer->full_name }}</h5>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            @if($event->status == 'pending')
                                                                <span class="badge-dot bg-warning me-1 d-inline-block align-middle"></span>
                                                                Pending
                                                            @elseif($event->status == 'approved')
                                                                <span class="badge-dot bg-success me-1 d-inline-block align-middle"></span>
                                                                Live
                                                            @else 
                                                                N/A
                                                            @endif
                                                        </td>
                                                        {{-- <td>
                                                            <a href="#" class="btn btn-outline-secondary btn-sm">Reject</a>
                                                            <a href="#" class="btn btn-success btn-sm">Approved</a>
                                                        </td> --}}
                                                        <td>
                                                            <span class="dropdown dropstart">
                                                                <a
                                                                    class="btn-icon btn btn-ghost btn-sm rounded-circle"
                                                                    href="#"
                                                                    role="button"
                                                                    id="courseDropdown1"
                                                                    data-bs-toggle="dropdown"
                                                                    data-bs-offset="-20,20"
                                                                    aria-expanded="false">
                                                                    <i class="fe fe-more-vertical"></i>
                                                                </a>
                                                                <span class="dropdown-menu" aria-labelledby="courseDropdown2">
                                                                    <span class="dropdown-header">Action</span>
                                                                    <a class="dropdown-item" href="#">
                                                                        <i class="fe fe-edit dropdown-item-icon"></i>
                                                                        Edit
                                                                    </a>
                                                                    <a class="dropdown-item" href="#">
                                                                        <i class="fe fe-eye dropdown-item-icon"></i>
                                                                        Show
                                                                    </a>

                                                                    @if($event->status == 'pending')
                                                                        <a class="dropdown-item" href="{{ route('admin.event.approve', $event->id) }}">
                                                                            <i class="fe fe-check dropdown-item-icon"></i>
                                                                            Approve
                                                                        </a>
                                                                    @elseif($event->status == 'approved')
                                                                        <a class="dropdown-item" href="{{ route('admin.event.pending', $event->id) }}">
                                                                            <i class="fe fe-alert-circle dropdown-item-icon"></i>
                                                                            Mark As Pending
                                                                        </a>
                                                                    @else
                                                                    @endif
                                                                    <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#delete-event-{{ $event->id }}">
                                                                        <i class="fe fe-trash dropdown-item-icon"></i>
                                                                        Delete
                                                                    </a>
                                                                </span>
                                                            </span>
                                                        </td>
                                            
                                                        @include('admin.events.modals.delete')
                                                    </tr>
                                                @endforeach
                                            @else 
                                                <tr>
                                                    <td colspan="8" class="text-center pt-3">No pending events found.</td>
                                                </tr>
                                            @endif
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Card Footer [Pagination] -->
                    {{-- <div class="card-footer">
                        <nav>
                            <ul class="pagination justify-content-center mb-0">
                                <li class="page-item disabled">
                                    <a class="page-link mx-1 rounded" href="#">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" fill="currentColor" class="bi bi-chevron-left" viewBox="0 0 16 16">
                                            <path
                                                fill-rule="evenodd"
                                                d="M11.354 1.646a.5.5 0 0 1 0 .708L5.707 8l5.647 5.646a.5.5 0 0 1-.708.708l-6-6a.5.5 0 0 1 0-.708l6-6a.5.5 0 0 1 .708 0z">
                                        </svg>
                                    </a>
                                </li>
                                <li class="page-item active">
                                    <a class="page-link mx-1 rounded" href="#">1</a>
                                </li>
                                <li class="page-item">
                                    <a class="page-link mx-1 rounded" href="#">2</a>
                                </li>
                                <li class="page-item">
                                    <a class="page-link mx-1 rounded" href="#">3</a>
                                </li>
                                <li class="page-item">
                                    <a class="page-link mx-1 rounded" href="#">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" fill="currentColor" class="bi bi-chevron-right" viewBox="0 0 16 16">
                                            <path
                                                fill-rule="evenodd"
                                                d="M4.646 1.646a.5.5 0 0 1 .708 0l6 6a.5.5 0 0 1 0 .708l-6 6a.5.5 0 0 1-.708-.708L10.293 8 4.646 2.354a.5.5 0 0 1 0-.708z">
                                        </svg>
                                    </a>
                                </li>
                            </ul>
                        </nav>
                    </div> --}}
                </div>
            </div>
        </div>
    </section>
    

    @push('styles')    
        <link rel="stylesheet" href="{{ asset('assets/libs/quill/dist/quill.snow.css') }}" />
    @endpush

    @push('scripts')
        <script src="{{ asset('assets/libs/quill/dist/quill.min.js') }}"></script>
        <script src="{{ asset('assets/js/vendors/editor.js') }}"></script>
        <script src="{{ asset('assets/js/vendors/validation.js') }}"></script>
    @endpush
</x-layout.admin>