<x-layout.admin>
    <!-- Container fluid -->
    <section class="container-fluid p-4">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-12">
                <!-- Page Header -->
                <div class="border-bottom pb-3 mb-3 d-flex justify-content-between align-items-center">
                    <div class="mb-2 mb-lg-0">
                        <h1 class="mb-1 h2 fw-bold">
                            Event Registrations
                            <span class="fs-5">({{ $registrations->count() }})</span>
                        </h1>
                        <!-- Breadcrumb  -->
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item">
                                    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
                                </li>
                                {{-- <li class="breadcrumb-item"><a href="{{ route('admin.registrations.index') }}">partner</a></li> --}}
                                <li class="breadcrumb-item active" aria-current="page">Event Registrations</li>
                            </ol>
                        </nav>
                    </div>
                    <div class="nav btn-group" role="tablist">
                        <button class="btn btn-outline-secondary active" data-bs-toggle="tab" data-bs-target="#tabPaneGrid" role="tab" aria-controls="tabPaneGrid" aria-selected="true">
                            <span class="fe fe-grid"></span>
                        </button>
                        <button class="btn btn-outline-secondary" data-bs-toggle="tab" data-bs-target="#tabPaneList" role="tab" aria-controls="tabPaneList" aria-selected="false">
                            <span class="fe fe-list"></span>
                        </button>
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#new-registration" aria-controls="tabPaneList" aria-selected="false">
                            <span class="fe fe-plus-circle"></span> 
                            New Registration
                        </button>
                        @include('admin.registrations.modals.create')
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-12 col-md-12 col-12">
                <!-- Tab -->
                <div class="tab-content">
                    <!-- Tab Pane Grid -->
                    <div class="tab-pane fade show active" id="tabPaneGrid" role="tabpanel" aria-labelledby="tabPaneGrid">
                        <div class="mb-4">
                            <input type="search" class="form-control shadow-none" placeholder="Search Registrations" >
                        </div>
                        <div class="row">
                            
                            @if ($registrations->count() > 0)
                                @foreach($registrations as $participant)
                                    <div class="col-xl-3 col-lg-6 col-md-6 col-12">
                                        <!-- Card -->
                                        <div class="card mb-4">
                                            <!-- Card body -->
                                            <div class="card-body">
                                                <div class="text-center">
                                                    <div class="position-relative">
                                                        <img src="{{  (!empty($participant->logo)) ? asset($participant->logo) : asset('uploads/avatar.png') }}" class="rounded-circle avatar-xl mb-3" alt="" >
                                                        <a href="#" class="position-absolute mt-8 ms-n5">
                                                            <span class="status bg-success"></span>
                                                        </a>
                                                    </div>
                                                    <h4 class="mb-0">{{ $participant->full_name }}</h4>
                                                    <p class="mb-0">
                                                        <i class="fe fe-map-pin me-1 fs-6"></i>
                                                        {{ $participant->city . ', ' . $participant->country }}
                                                    </p>
                                                </div>
                                                <div class="d-flex justify-content-between border-bottom py-2 mt-5">
                                                    <span>Phone</span>
                                                    <span>+260 {{ $participant->phone }}</span>
                                                </div>
                                                <div class="d-flex justify-content-between border-bottom py-2">
                                                    <span>Created at</span>
                                                    <span>{{ $participant->created_at_formatted }}</span>
                                                </div>
                                                <div class="d-flex justify-content-between border-bottom py-2">
                                                    <span>Role</span>
                                                    <span>{{ ucwords($participant->role) }}</span>
                                                </div>
                                                <div class="d-flex justify-content-between pt-2">
                                                    <span>Gender</span>
                                                    <span>{{ ucwords($participant->gender) }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            @else 
                             <div class="text-center">
                                No registrations found.
                             </div>
                            @endif
                        </div>
                    </div>

                    <!-- Tab Pane List  -->
                    <div class="tab-pane fade" id="tabPaneList" role="tabpanel" aria-labelledby="tabPaneList">
                        <!-- Card -->
                        <div class="card">
                            <!-- Card Header -->
                            <div class="card-header">
                                <input type="search" class="form-control shadow-none" placeholder="Search Registrations" >
                            </div>
                            <!-- Table -->
                            <div class="table-responsive">
                                <table class="table mb-0 text-nowrap table-hover table-centered">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Name</th>
                                            {{-- <th>Enrolled</th> --}}
                                            <th>Registered On</th>
                                            <th>Gender</th>
                                            <th>Role</th>
                                            <th>Event</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                            
                                        @if ($registrations->count() > 0)
                                            @foreach($registrations as $participant)
                                                <tr>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            <div class="position-relative">
                                                                <img src="{{  (!empty($participant->photo)) ? asset($participant->photo) : asset('uploads/avatar.png') }}" alt="" class="rounded-circle avatar-md me-2" >
                                                                <a href="#" class="position-absolute mt-5 ms-n4">
                                                                    <span class="status bg-success"></span>
                                                                </a>
                                                            </div>
                                                            <h5 class="mb-0">{{ $participant->full_name }}</h5>
                                                        </div>
                                                    </td>
                                                    {{-- <td>6 Events</td> --}}
                                                    <td>{{ $participant->created_at_formatted }}</td>
                                                    <td>{{ ucwords($participant->gender) }}</td>
                                                    <td>{{ ucwords($participant->role) }}</td>
                                                    <td>{{ $participant->event->title }}</td>

                                                    <td>
                                                        <div class="hstack gap-4">
                                                            <a href="#" class="fe fe-mail" data-bs-toggle="tooltip" data-placement="top" title="Message"></a>
                                                            <a href="#" data-bs-toggle="tooltip" data-placement="top" title="Delete"><i class="fe fe-trash"></i></a>
                                                            <span class="dropdown dropstart">
                                                                <a
                                                                    class="btn-icon btn btn-ghost btn-sm rounded-circle"
                                                                    href="#"
                                                                    role="button"
                                                                    data-bs-toggle="dropdown"
                                                                    data-bs-offset="-20,20"
                                                                    aria-expanded="false">
                                                                    <i class="fe fe-more-vertical"></i>
                                                                </a>
                                                                <span class="dropdown-menu">
                                                                    <span class="dropdown-header">Settings</span>
                                                                    <a class="dropdown-item" href="#">
                                                                        <i class="fe fe-edit dropdown-item-icon"></i>
                                                                        Edit
                                                                    </a>
                                                                    <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#show-registration-{{ $participant->id }}">
                                                                        <i class="fe fe-eye dropdown-item-icon"></i>
                                                                        Show
                                                                    </a>
                                                                    <a class="dropdown-item" href="#">
                                                                        <i class="fe fe-trash dropdown-item-icon"></i>
                                                                        Remove
                                                                    </a>
                                                                </span>
                                                            </span>
                                                        </div>
                                                    </td>

                                                    @include('admin.registrations.modals.show')
                                                    {{-- @include('admin.registrations.modals.trash') --}}
                                                    {{-- @include('admin.registrations.modals.delete') --}}
                                                </tr>
                                            @endforeach
                                        @else 
                                            <tr>
                                                <td colspan="8" class="text-center pt-3">No registrations found.</td>
                                            </tr>
                                        @endif
                                    </tbody>
                                </table>
                                

                                {{-- Pagination --}}
                                {{-- <div class="card-footer">
                                    <nav>
                                        <ul class="pagination justify-content-center">
                                            <li class="page-item disabled">
                                                <a class="page-link mx-1 rounded" href="#">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" fill="currentColor" class="bi bi-chevron-left" viewBox="0 0 16 16">
                                                        <path
                                                            fill-rule="evenodd"
                                                            d="M11.354 1.646a.5.5 0 0 1 0 .708L5.707 8l5.647 5.646a.5.5 0 0 1-.708.708l-6-6a.5.5 0 0 1 0-.708l6-6a.5.5 0 0 1 .708 0z" >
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
                                                            d="M4.646 1.646a.5.5 0 0 1 .708 0l6 6a.5.5 0 0 1 0 .708l-6 6a.5.5 0 0 1-.708-.708L10.293 8 4.646 2.354a.5.5 0 0 1 0-.708z" >
                                                    </svg>
                                                </a>
                                            </li>
                                        </ul>
                                    </nav>
                                </div> --}}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-layout.admin>