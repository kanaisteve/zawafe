<x-layout.admin>
    
    <!-- Container fluid -->
    <section class="container-fluid p-4">
        <div class="row">
          <!-- Page Header -->
          <div class="col-lg-12 col-md-12 col-12">
            <div class="border-bottom pb-3 mb-3 d-md-flex align-items-center justify-content-between">
                <div class="mb-3 mb-md-0">
                    <h1 class="mb-1 h2 fw-bold">Events Category</h1>
                    <!-- Breadcrumb -->
                    <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
                        </li>
                        <li class="breadcrumb-item">
                            <a href="{{ route('admin.events.index') }}">Events</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">Event Categories</li>
                    </ol>
                    </nav>
                </div>
                <div>
                    <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#new-event-catgory">Add New Category</a>
                    @include('admin.events.modals.categories.create')
                </div>
            </div>
          </div>
        </div>

        <div class="row">
            <div class="col-lg-12 col-md-12 col-12">
                <!-- Card -->
                <div class="card mb-4">
                    <!-- Card header -->
                    <div class="card-header border-bottom-0">
                        <!-- Form -->
                        <form class="d-flex align-items-center">
                            <span class="position-absolute ps-3 search-icon">
                                <i class="fe fe-search"></i>
                            </span>
                            <input type="search" class="form-control shadow-none ps-6" placeholder="Search Event Category" />
                        </form>
                    </div>

                    <!-- Table -->
                    <div class="table-responsive border-0 overflow-y-hidden">
                        <table class="table mb-0 text-nowrap table-centered table-hover table-with-checkbox">
                            <thead class="table-light">
                                <tr>
                                    <th>
                                        <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="checkAll" />
                                        <label class="form-check-label" for="checkAll"></label>
                                        </div>
                                    </th>
                                    <th>Category</th>
                                    <th>Slug</th>
                                    <th>Event</th>
                                    <th>Date Created</th>
                                    <th>Date Updated</th>
                                    <th>Status</th>
                                    <th></th>
                                </tr>
                            </thead>

                            <tbody>
                                @if ($event_categories->count() > 0)
                                    @foreach($event_categories as $event_category)
                                        <tr>
                                            <td>
                                                <div class="form-check">
                                                    <input type="checkbox" class="form-check-input" id="categoryCheck{{ $event_category->id }}" />
                                                    <label class="form-check-label" for="categoryCheck{{ $event_category->id }}"></label>
                                                </div>
                                            </td>
                                            <td>
                                                <a href="{{ route('admin.event_categories.show', $event_category->slug) }}" class="text-inherit">
                                                    <h5 class="mb-0 text-primary-hover">{{ $event_category->name }}</h5>
                                                </a>
                                            </td>
                                            <td>{{ $event_category->slug }}</td>
                                            <td>{{ $event_category->events->count() }}</td>
                                            <td>16 Oct, 2020</td>
                                            <td>16 Nov, 2020</td>
                                            <td>
                                                @if($event_category->status == 'draft')
                                                    <span class="badge bg-warning">Draft</span>
                                                @elseif($task->status == 'live')
                                                    <span class="badge bg-success">Live</span>
                                                @else
                                                    <span class="badge bg-secondary">{{ $event_category->status }}</span>
                                                @endif
                                            </td>
                                            <td>
                                                <span class="dropdown dropstart">
                                                    <a class="btn-icon btn btn-ghost btn-sm rounded-circle" href="#" role="button" id="courseDropdown7" data-bs-toggle="dropdown" data-bs-offset="-20,20" aria-expanded="false">
                                                        <i class="fe fe-more-vertical"></i>
                                                    </a>
                                                    <span class="dropdown-menu" aria-labelledby="courseDropdown7">
                                                        <span class="dropdown-header">Action</span>
                                                        <a class="dropdown-item" href="#">
                                                            <i class="fe fe-edit dropdown-item-icon"></i>
                                                            Edit
                                                        </a>
                                                        {{-- <a class="dropdown-item" href="#">
                                                            <i class="fe fe-eye dropdown-item-icon"></i>
                                                            Show
                                                        </a> --}}
                                                        @if($event_category->status == 'draft')
                                                            <a class="dropdown-item" href="#">
                                                                <i class="fe fe-toggle-left dropdown-item-icon"></i>
                                                                Publish
                                                            </a>
                                                        @elseif($event_category->status == 'live')
                                                            <a class="dropdown-item" href="#">
                                                                <i class="fe fe-toggle-right dropdown-item-icon"></i>
                                                                Unpublish
                                                            </a>
                                                        @else
                                                        @endif
                                                        <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#delete-event-category-{{ $event_category->id }}">
                                                            <i class="fe fe-trash dropdown-item-icon"></i>
                                                            Delete
                                                        </a>
                                                    </span>
                                                </span>
                                            </td>
                                            
                                            @include('admin.events.modals.categories.delete')
                                        </tr>
                                    @endforeach
                                @else 
                                    <tr>
                                        <td colspan="8" class="text-center pt-3">No event categories found.</td>
                                    </tr>
                                @endif

                                
                                {{-- <tr>
                                    <td>
                                        <div class="form-check">
                                            <input type="checkbox" class="form-check-input" id="categoryCheck5" />
                                            <label class="form-check-label" for="categoryCheck5"></label>
                                        </div>
                                    </td>
                                    <td>
                                        <a href="#" class="text-inherit">
                                            <h5 class="mb-0 text-primary-hover">Company</h5>
                                        </a>
                                    </td>
                                    <td>company</td>
                                    <td>4</td>
                                    <td>16 Oct, 2020</td>
                                    <td>16 Nov, 2020</td>
                                    <td>
                                        <span class="badge bg-success">Live</span>
                                    </td>
                                    <td>
                                        <span class="dropdown dropstart">
                                        <a class="btn-icon btn btn-ghost btn-sm rounded-circle" href="#" role="button" id="courseDropdown5" data-bs-toggle="dropdown" data-bs-offset="-20,20" aria-expanded="false">
                                            <i class="fe fe-more-vertical"></i>
                                        </a>
                                        <span class="dropdown-menu" aria-labelledby="courseDropdown5">
                                            <span class="dropdown-header">Action</span>
                                            <a class="dropdown-item" href="#">
                                            <i class="fe fe-send dropdown-item-icon"></i>
                                            Publish
                                            </a>
                                            <a class="dropdown-item" href="#">
                                            <i class="fe fe-inbox dropdown-item-icon"></i>
                                            Moved Draft
                                            </a>
                                            <a class="dropdown-item" href="#">
                                            <i class="fe fe-trash dropdown-item-icon"></i>
                                            Delete
                                            </a>
                                        </span>
                                        </span>
                                    </td>
                                </tr> --}}
                            </tbody>
                        </table>
                    </div>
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