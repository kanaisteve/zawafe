<x-layout.admin>
    <!-- Container fluid -->
    <section class="container-fluid p-4">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-12">
                <!-- Page Header -->
                <div class="border-bottom pb-3 mb-3 d-md-flex align-items-center justify-content-between">
                    <div class="mb-3 mb-md-0">
                        <h1 class="mb-1 h2 fw-bold">
                            Users
                            <span class="fs-5">({{ $users->count() }})</span>
                        </h1>
                        <!-- Breadcrumb -->
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item">
                                    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
                                </li>
                                {{-- <li class="breadcrumb-item">
                                    <a href="#">Users</a>
                                </li> --}}
                                <li class="breadcrumb-item active" aria-current="page">Users</li>
                            </ol>
                        </nav>
                    </div>
                    <div>
                        <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#new-user">Create Account</a>
                        @include('admin.users.modals.create')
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
                                    <a class="nav-link active" id="users-tab" data-bs-toggle="pill" href="#users" role="tab" aria-controls="users" aria-selected="true">All</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="staff-tab" data-bs-toggle="pill" href="#staff" role="tab" aria-controls="staff" aria-selected="false">Staff Members</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="participants-tab" data-bs-toggle="pill" href="#participants" role="tab" aria-controls="participants" aria-selected="false">Participants</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="speakers-tab" data-bs-toggle="pill" href="#speakers" role="tab" aria-controls="speakers" aria-selected="false">Speakers</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="partners-tab" data-bs-toggle="pill" href="#partners" role="tab" aria-controls="partners" aria-selected="false">Partners</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="organizers-tab" data-bs-toggle="pill" href="#organizers" role="tab" aria-controls="organizers" aria-selected="false">Organizers</a>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <div class="p-4 row">
                        <!-- Search Form -->
                        <form class="d-flex align-items-center col-12 col-md-12 col-lg-12">
                            <span class="position-absolute ps-3 search-icon"><i class="fe fe-search"></i></span>
                            <input type="search" class="form-control shadow-none ps-6" placeholder="Search User">
                        </form>
                    </div>

                    <div>
                        <!-- Table -->
                        <div class="tab-content" id="tabContent">
                            <!--All Users -->
                            <div class="tab-pane fade show active" id="users" role="tabpanel" aria-labelledby="users-tab">
                                <div class="table-responsive border-0 overflow-y-hidden">
                                    <table class="table mb-0 text-nowrap table-centered table-hover">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Name</th>
                                                <th>Email</th>
                                                <th>Phone</th>
                                                <th>Status</th>
                                                <th>Action</th>
                                                {{-- <th></th> --}}
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @if ($users->count() > 0)
                                                @foreach($users as $user)
                                                    <tr>
                                                        <td>
                                                            <a href="#">
                                                                <div class="d-flex align-items-center">
                                                                    <img onclick="openFullscreen(this)"
                                                                        src="{{  (!empty($user->photo)) ? asset($user->photo) : asset('uploads/avatar.png') }}" 
                                                                        onclick="openFullscreen(this)"
                                                                        alt="" 
                                                                         class="rounded-circle avatar-xs me-2"
                                                                    >
                                                                    <h5 class="mb-0">{{ $user->full_name }}</h5>
                                                                </div>
                                                            </a>
                                                        </td>
                                                        <td>
                                                            <div class="d-flex align-items-center">
                                                                <h5 class="mb-0">{{ $user->email }}</h5>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="d-flex align-items-center">
                                                                <h5 class="mb-0">+260 {{ $user->phone }}</h5>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            @if($user->hasRoles(['super-admin', 'it-manager']))
                                                                <span  class="badge bg-danger-soft">{{ $user->roles[0]->name }}</span>
                                                            @elseif($user->hasRole('admin'))
                                                                <span  class="badge bg-danger-soft">{{ $user->roles[0]->name }}</span>
                                                            @elseif($user->hasRoles(['director', 'sponsor', 'finance-manager']))
                                                                <span  class="badge bg-success-soft">{{ $user->roles[0]->name }}</span>
                                                            @elseif($user->hasRole('monitoring-and-evaluation-officer'))
                                                                    <span  class="badge bg-info-soft">M&E Officer</span>
                                                            @elseif($user->hasRoles(['chief-operating-officer', 'partner', 'compliance-officer', 'organizer']))
                                                                <span  class="badge bg-info-soft">{{ $user->roles[0]->name }}</span>
                                                            @elseif($user->hasRoles(['communications-officer', 'exhibitor']))
                                                                <span  class="badge bg-secondary-soft">{{ $user->roles[0]->name }}</span>
                                                            @elseif($user->hasRoles(['participant', 'student', 'speaker']))
                                                                <span  class="badge bg-warning-soft">{{ $user->roles[0]->name }}</span>
                                                            @elseif($user->hasRole('human-resources'))
                                                                <span  class="badge bg-primary-soft">{{ $user->roles[0]->name }}</span>
                                                            @elseif($user->hasRole('accountant'))
                                                                <span  class="badge bg-info">{{ $user->roles[0]->name }}</span>
                                                            @elseif($user->hasRole('procurement-officer'))
                                                                <span  class="badge bg-warning-soft">{{ $user->roles[0]->name }}</span>
                                                            @elseif($user->hasRole('executive-assistant'))
                                                                <span  class="badge bg-warning-soft">{{ $user->roles[0]->name }}</span>
                                                            @elseif($user->hasRole('receptionist'))
                                                                <span  class="badge bg-warning">{{ $user->roles[0]->name }}</span>
                                                            @elseif($user->hasRole('office-assistant'))
                                                                <span  class="badge bg-warning-soft">{{ $user->roles[0]->name }}</span>
                                                            @elseif($user->hasRole('logistics'))
                                                                <span  class="badge bg-danger-soft">{{ $user->roles[0]->name }}</span>
                                                            @elseif($user->hasRole('driver'))
                                                                <span  class="badge bg-info">{{ $user->roles[0]->name }}</span>
                                                            @elseif($user->hasRole('marketing'))
                                                                <span  class="badge bg-info-soft">{{ $user->roles[0]->name }}</span>
                                                            @elseif($user->hasRole('sales'))
                                                                <span  class="badge bg-success-soft">{{ $user->roles[0]->name }}</span>
                                                            @elseif($user->hasRole('customer-service'))
                                                                <span  class="badge bg-success-soft">{{ $user->roles[0]->name }}</span>
                                                            @else
                                                                <span  class="badge bg-secondary-soft">user</span>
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
                                                                    <a class="dropdown-item" href="#">
                                                                        <i class="fe fe-trash dropdown-item-icon"></i>
                                                                        Delete
                                                                    </a>
                                                                </span>
                                                            </span>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            @else 
                                                <tr>
                                                    <td colspan="8" class="text-center pt-3">No users found.</td>
                                                </tr>
                                            @endif
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <!--Staff Members -->
                            <div class="tab-pane fade" id="staff" role="tabpanel" aria-labelledby="staff-tab">
                                <div class="table-responsive border-0 overflow-y-hidden">
                                    <table class="table mb-0 text-nowrap table-centered table-hover">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Name</th>
                                                <th>Email</th>
                                                <th>Phone</th>
                                                <th>Status</th>
                                                <th>Action</th>
                                                {{-- <th></th> --}}
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @if ($staff_members->count() > 0)
                                                @foreach($staff_members as $user)
                                                    <tr>
                                                        <td>
                                                            <a href="#">
                                                                <div class="d-flex align-items-center">
                                                                    <img onclick="openFullscreen(this)"
                                                                        src="{{  (!empty($user->photo)) ? asset($user->photo) : asset('uploads/avatar.png') }}" 
                                                                        onclick="openFullscreen(this)"
                                                                        alt="" 
                                                                         class="rounded-circle avatar-xs me-2"
                                                                    >
                                                                    <h5 class="mb-0">{{ $user->full_name }}</h5>
                                                                </div>
                                                            </a>
                                                        </td>
                                                        <td>
                                                            <div class="d-flex align-items-center">
                                                                <h5 class="mb-0">{{ $user->email }}</h5>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="d-flex align-items-center">
                                                                <h5 class="mb-0">+260 {{ $user->phone }}</h5>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            @if($user->hasRoles(['super-admin', 'it-manager']))
                                                                <span  class="badge bg-danger-soft">{{ $user->roles[0]->name }}</span>
                                                            @elseif($user->hasRole('admin'))
                                                                <span  class="badge bg-danger-soft">{{ $user->roles[0]->name }}</span>
                                                            @elseif($user->hasRoles(['director', 'sponsor', 'finance-manager']))
                                                                <span  class="badge bg-success-soft">{{ $user->roles[0]->name }}</span>
                                                            @elseif($user->hasRole('monitoring-and-evaluation-officer'))
                                                                    <span  class="badge bg-info-soft">M&E Officer</span>
                                                            @elseif($user->hasRoles(['chief-operating-officer', 'partner', 'compliance-officer', 'organizer']))
                                                                <span  class="badge bg-info-soft">{{ $user->roles[0]->name }}</span>
                                                            @elseif($user->hasRoles(['communications-officer', 'exhibitor']))
                                                                <span  class="badge bg-secondary-soft">{{ $user->roles[0]->name }}</span>
                                                            @elseif($user->hasRoles(['participant', 'student', 'speaker']))
                                                                <span  class="badge bg-warning-soft">{{ $user->roles[0]->name }}</span>
                                                            @elseif($user->hasRole('human-resources'))
                                                                <span  class="badge bg-primary-soft">{{ $user->roles[0]->name }}</span>
                                                            @elseif($user->hasRole('accountant'))
                                                                <span  class="badge bg-info">{{ $user->roles[0]->name }}</span>
                                                            @elseif($user->hasRole('procurement-officer'))
                                                                <span  class="badge bg-warning-soft">{{ $user->roles[0]->name }}</span>
                                                            @elseif($user->hasRole('executive-assistant'))
                                                                <span  class="badge bg-warning-soft">{{ $user->roles[0]->name }}</span>
                                                            @elseif($user->hasRole('receptionist'))
                                                                <span  class="badge bg-warning">{{ $user->roles[0]->name }}</span>
                                                            @elseif($user->hasRole('office-assistant'))
                                                                <span  class="badge bg-warning-soft">{{ $user->roles[0]->name }}</span>
                                                            @elseif($user->hasRole('logistics'))
                                                                <span  class="badge bg-danger-soft">{{ $user->roles[0]->name }}</span>
                                                            @elseif($user->hasRole('driver'))
                                                                <span  class="badge bg-info">{{ $user->roles[0]->name }}</span>
                                                            @elseif($user->hasRole('marketing'))
                                                                <span  class="badge bg-info-soft">{{ $user->roles[0]->name }}</span>
                                                            @elseif($user->hasRole('sales'))
                                                                <span  class="badge bg-success-soft">{{ $user->roles[0]->name }}</span>
                                                            @elseif($user->hasRole('customer-service'))
                                                                <span  class="badge bg-success-soft">{{ $user->roles[0]->name }}</span>
                                                            @else
                                                                <span  class="badge bg-secondary-soft">user</span>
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
                                                                    <a class="dropdown-item" href="#">
                                                                        <i class="fe fe-trash dropdown-item-icon"></i>
                                                                        Delete
                                                                    </a>
                                                                </span>
                                                            </span>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            @else 
                                                <tr>
                                                    <td colspan="8" class="text-center pt-3">No staff members found.</td>
                                                </tr>
                                            @endif
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <!--Participants -->
                            <div class="tab-pane fade" id="participants" role="tabpanel" aria-labelledby="participants-tab">
                                <div class="table-responsive border-0 overflow-y-hidden">
                                    <table class="table mb-0 text-nowrap table-centered table-hover">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Name</th>
                                                <th>Email</th>
                                                <th>Phone</th>
                                                <th>Status</th>
                                                <th>Action</th>
                                                {{-- <th></th> --}}
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @if ($participants->count() > 0)
                                                @foreach($participants as $user)
                                                    <tr>
                                                        <td>
                                                            <a href="#">
                                                                <div class="d-flex align-items-center">
                                                                    <img onclick="openFullscreen(this)"
                                                                        src="{{  (!empty($user->photo)) ? asset($user->photo) : asset('uploads/avatar.png') }}" 
                                                                        onclick="openFullscreen(this)"
                                                                        alt="" 
                                                                         class="rounded-circle avatar-xs me-2"
                                                                    >
                                                                    <h5 class="mb-0">{{ $user->full_name }}</h5>
                                                                </div>
                                                            </a>
                                                        </td>
                                                        <td>
                                                            <div class="d-flex align-items-center">
                                                                <h5 class="mb-0">{{ $user->email }}</h5>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="d-flex align-items-center">
                                                                <h5 class="mb-0">+260 {{ $user->phone }}</h5>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            @if($user->hasRoles(['super-admin', 'it-manager']))
                                                                <span  class="badge bg-danger-soft">{{ $user->roles[0]->name }}</span>
                                                            @elseif($user->hasRole('admin'))
                                                                <span  class="badge bg-danger-soft">{{ $user->roles[0]->name }}</span>
                                                            @elseif($user->hasRoles(['director', 'sponsor', 'finance-manager']))
                                                                <span  class="badge bg-success-soft">{{ $user->roles[0]->name }}</span>
                                                            @elseif($user->hasRole('monitoring-and-evaluation-officer'))
                                                                <span  class="badge bg-info-soft">M&E Officer</span>
                                                            @elseif($user->hasRoles(['chief-operating-officer', 'partner', 'compliance-officer', 'organizer']))
                                                                <span  class="badge bg-info-soft">{{ $user->roles[0]->name }}</span>
                                                            @elseif($user->hasRoles(['communications-officer', 'exhibitor']))
                                                                <span  class="badge bg-secondary-soft">{{ $user->roles[0]->name }}</span>
                                                            @elseif($user->hasRoles(['participant', 'student', 'speaker']))
                                                                <span  class="badge bg-warning-soft">{{ $user->roles[0]->name }}</span>
                                                            @elseif($user->hasRole('human-resources'))
                                                                <span  class="badge bg-primary-soft">{{ $user->roles[0]->name }}</span>
                                                            @elseif($user->hasRole('accountant'))
                                                                <span  class="badge bg-info">{{ $user->roles[0]->name }}</span>
                                                            @elseif($user->hasRole('procurement-officer'))
                                                                <span  class="badge bg-warning-soft">{{ $user->roles[0]->name }}</span>
                                                            @elseif($user->hasRole('executive-assistant'))
                                                                <span  class="badge bg-warning-soft">{{ $user->roles[0]->name }}</span>
                                                            @elseif($user->hasRole('receptionist'))
                                                                <span  class="badge bg-warning">{{ $user->roles[0]->name }}</span>
                                                            @elseif($user->hasRole('office-assistant'))
                                                                <span  class="badge bg-warning-soft">{{ $user->roles[0]->name }}</span>
                                                            @elseif($user->hasRole('logistics'))
                                                                <span  class="badge bg-danger-soft">{{ $user->roles[0]->name }}</span>
                                                            @elseif($user->hasRole('driver'))
                                                                <span  class="badge bg-info">{{ $user->roles[0]->name }}</span>
                                                            @elseif($user->hasRole('marketing'))
                                                                <span  class="badge bg-info-soft">{{ $user->roles[0]->name }}</span>
                                                            @elseif($user->hasRole('sales'))
                                                                <span  class="badge bg-success-soft">{{ $user->roles[0]->name }}</span>
                                                            @elseif($user->hasRole('customer-service'))
                                                                <span  class="badge bg-success-soft">{{ $user->roles[0]->name }}</span>
                                                            @else
                                                                <span  class="badge bg-secondary-soft">user</span>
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
                                                                    <a class="dropdown-item" href="#">
                                                                        <i class="fe fe-trash dropdown-item-icon"></i>
                                                                        Delete
                                                                    </a>
                                                                </span>
                                                            </span>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            @else 
                                                <tr>
                                                    <td colspan="8" class="text-center pt-3">No participants found.</td>
                                                </tr>
                                            @endif
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <!--Speakers -->
                            <div class="tab-pane fade" id="speakers" role="tabpanel" aria-labelledby="speakers-tab">
                                <div class="table-responsive border-0 overflow-y-hidden">
                                    <table class="table mb-0 text-nowrap table-centered table-hover">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Name</th>
                                                <th>Email</th>
                                                <th>Phone</th>
                                                <th>Status</th>
                                                <th>Action</th>
                                                {{-- <th></th> --}}
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @if ($speakers->count() > 0)
                                                @foreach($speakers as $user)
                                                    <tr>
                                                        <td>
                                                            <a href="#">
                                                                <div class="d-flex align-items-center">
                                                                    <img onclick="openFullscreen(this)"
                                                                        src="{{  (!empty($user->photo)) ? asset($user->photo) : asset('uploads/avatar.png') }}" 
                                                                        onclick="openFullscreen(this)"
                                                                        alt="" 
                                                                         class="rounded-circle avatar-xs me-2"
                                                                    >
                                                                    <h5 class="mb-0">{{ $user->full_name }}</h5>
                                                                </div>
                                                            </a>
                                                        </td>
                                                        <td>
                                                            <div class="d-flex align-items-center">
                                                                <h5 class="mb-0">{{ $user->email }}</h5>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="d-flex align-items-center">
                                                                <h5 class="mb-0">+260 {{ $user->phone }}</h5>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            @if($user->hasRoles(['super-admin', 'it-manager']))
                                                                <span  class="badge bg-danger-soft">{{ $user->roles[0]->name }}</span>
                                                            @elseif($user->hasRole('admin'))
                                                                <span  class="badge bg-danger-soft">{{ $user->roles[0]->name }}</span>
                                                            @elseif($user->hasRoles(['director', 'sponsor', 'finance-manager']))
                                                                <span  class="badge bg-success-soft">{{ $user->roles[0]->name }}</span>
                                                            @elseif($user->hasRole('monitoring-and-evaluation-officer'))
                                                                    <span  class="badge bg-info-soft">M&E Officer</span>
                                                            @elseif($user->hasRoles(['chief-operating-officer', 'partner', 'compliance-officer', 'organizer']))
                                                                <span  class="badge bg-info-soft">{{ $user->roles[0]->name }}</span>
                                                            @elseif($user->hasRoles(['communications-officer', 'exhibitor']))
                                                                <span  class="badge bg-secondary-soft">{{ $user->roles[0]->name }}</span>
                                                            @elseif($user->hasRoles(['participant', 'student', 'speaker']))
                                                                <span  class="badge bg-warning-soft">{{ $user->roles[0]->name }}</span>
                                                            @elseif($user->hasRole('human-resources'))
                                                                <span  class="badge bg-primary-soft">{{ $user->roles[0]->name }}</span>
                                                            @elseif($user->hasRole('accountant'))
                                                                <span  class="badge bg-info">{{ $user->roles[0]->name }}</span>
                                                            @elseif($user->hasRole('procurement-officer'))
                                                                <span  class="badge bg-warning-soft">{{ $user->roles[0]->name }}</span>
                                                            @elseif($user->hasRole('executive-assistant'))
                                                                <span  class="badge bg-warning-soft">{{ $user->roles[0]->name }}</span>
                                                            @elseif($user->hasRole('receptionist'))
                                                                <span  class="badge bg-warning">{{ $user->roles[0]->name }}</span>
                                                            @elseif($user->hasRole('office-assistant'))
                                                                <span  class="badge bg-warning-soft">{{ $user->roles[0]->name }}</span>
                                                            @elseif($user->hasRole('logistics'))
                                                                <span  class="badge bg-danger-soft">{{ $user->roles[0]->name }}</span>
                                                            @elseif($user->hasRole('driver'))
                                                                <span  class="badge bg-info">{{ $user->roles[0]->name }}</span>
                                                            @elseif($user->hasRole('marketing'))
                                                                <span  class="badge bg-info-soft">{{ $user->roles[0]->name }}</span>
                                                            @elseif($user->hasRole('sales'))
                                                                <span  class="badge bg-success-soft">{{ $user->roles[0]->name }}</span>
                                                            @elseif($user->hasRole('customer-service'))
                                                                <span  class="badge bg-success-soft">{{ $user->roles[0]->name }}</span>
                                                            @else
                                                                <span  class="badge bg-secondary-soft">user</span>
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
                                                                    <a class="dropdown-item" href="#">
                                                                        <i class="fe fe-trash dropdown-item-icon"></i>
                                                                        Delete
                                                                    </a>
                                                                </span>
                                                            </span>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            @else 
                                                <tr>
                                                    <td colspan="8" class="text-center pt-3">No speakers found.</td>
                                                </tr>
                                            @endif
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <!--Partners -->
                            <div class="tab-pane fade" id="partners" role="tabpanel" aria-labelledby="partners-tab">
                                <div class="table-responsive border-0 overflow-y-hidden">
                                    <table class="table mb-0 text-nowrap table-centered table-hover">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Name</th>
                                                <th>Email</th>
                                                <th>Phone</th>
                                                <th>Status</th>
                                                <th>Action</th>
                                                {{-- <th></th> --}}
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @if ($partners->count() > 0)
                                                @foreach($partners as $user)
                                                    <tr>
                                                        <td>
                                                            <a href="#">
                                                                <div class="d-flex align-items-center">
                                                                    <img onclick="openFullscreen(this)"
                                                                        src="{{  (!empty($user->photo)) ? asset($user->photo) : asset('uploads/avatar.png') }}" 
                                                                        onclick="openFullscreen(this)"
                                                                        alt="" 
                                                                         class="rounded-circle avatar-xs me-2"
                                                                    >
                                                                    <h5 class="mb-0">{{ $user->full_name }}</h5>
                                                                </div>
                                                            </a>
                                                        </td>
                                                        <td>
                                                            <div class="d-flex align-items-center">
                                                                <h5 class="mb-0">{{ $user->email }}</h5>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="d-flex align-items-center">
                                                                <h5 class="mb-0">+260 {{ $user->phone }}</h5>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            @if($user->hasRoles(['super-admin', 'it-manager']))
                                                                <span  class="badge bg-danger-soft">{{ $user->roles[0]->name }}</span>
                                                            @elseif($user->hasRole('admin'))
                                                                <span  class="badge bg-danger-soft">{{ $user->roles[0]->name }}</span>
                                                            @elseif($user->hasRoles(['director', 'sponsor', 'finance-manager']))
                                                                <span  class="badge bg-success-soft">{{ $user->roles[0]->name }}</span>
                                                            @elseif($user->hasRole('monitoring-and-evaluation-officer'))
                                                                    <span  class="badge bg-info-soft">M&E Officer</span>
                                                            @elseif($user->hasRoles(['chief-operating-officer', 'partner', 'compliance-officer', 'organizer']))
                                                                <span  class="badge bg-info-soft">{{ $user->roles[0]->name }}</span>
                                                            @elseif($user->hasRoles(['communications-officer', 'exhibitor']))
                                                                <span  class="badge bg-secondary-soft">{{ $user->roles[0]->name }}</span>
                                                            @elseif($user->hasRoles(['participant', 'student', 'speaker']))
                                                                <span  class="badge bg-warning-soft">{{ $user->roles[0]->name }}</span>
                                                            @elseif($user->hasRole('human-resources'))
                                                                <span  class="badge bg-primary-soft">{{ $user->roles[0]->name }}</span>
                                                            @elseif($user->hasRole('accountant'))
                                                                <span  class="badge bg-info">{{ $user->roles[0]->name }}</span>
                                                            @elseif($user->hasRole('procurement-officer'))
                                                                <span  class="badge bg-warning-soft">{{ $user->roles[0]->name }}</span>
                                                            @elseif($user->hasRole('executive-assistant'))
                                                                <span  class="badge bg-warning-soft">{{ $user->roles[0]->name }}</span>
                                                            @elseif($user->hasRole('receptionist'))
                                                                <span  class="badge bg-warning">{{ $user->roles[0]->name }}</span>
                                                            @elseif($user->hasRole('office-assistant'))
                                                                <span  class="badge bg-warning-soft">{{ $user->roles[0]->name }}</span>
                                                            @elseif($user->hasRole('logistics'))
                                                                <span  class="badge bg-danger-soft">{{ $user->roles[0]->name }}</span>
                                                            @elseif($user->hasRole('driver'))
                                                                <span  class="badge bg-info">{{ $user->roles[0]->name }}</span>
                                                            @elseif($user->hasRole('marketing'))
                                                                <span  class="badge bg-info-soft">{{ $user->roles[0]->name }}</span>
                                                            @elseif($user->hasRole('sales'))
                                                                <span  class="badge bg-success-soft">{{ $user->roles[0]->name }}</span>
                                                            @elseif($user->hasRole('customer-service'))
                                                                <span  class="badge bg-success-soft">{{ $user->roles[0]->name }}</span>
                                                            @else
                                                                <span  class="badge bg-secondary-soft">user</span>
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
                                                                    <a class="dropdown-item" href="#">
                                                                        <i class="fe fe-trash dropdown-item-icon"></i>
                                                                        Delete
                                                                    </a>
                                                                </span>
                                                            </span>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            @else 
                                                <tr>
                                                    <td colspan="8" class="text-center pt-3">No speakers found.</td>
                                                </tr>
                                            @endif
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <!--Organizers -->
                            <div class="tab-pane fade" id="organizers" role="tabpanel" aria-labelledby="organizers-tab">
                                <div class="table-responsive border-0 overflow-y-hidden">
                                    <table class="table mb-0 text-nowrap table-centered table-hover">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Name</th>
                                                <th>Email</th>
                                                <th>Phone</th>
                                                <th>Status</th>
                                                <th>Action</th>
                                                {{-- <th></th> --}}
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @if ($organizers->count() > 0)
                                                @foreach($organizers as $user)
                                                    <tr>
                                                        <td>
                                                            <a href="#">
                                                                <div class="d-flex align-items-center">
                                                                    <img onclick="openFullscreen(this)"
                                                                        src="{{  (!empty($user->photo)) ? asset($user->photo) : asset('uploads/avatar.png') }}" 
                                                                        onclick="openFullscreen(this)"
                                                                        alt="" 
                                                                         class="rounded-circle avatar-xs me-2"
                                                                    >
                                                                    <h5 class="mb-0">{{ $user->full_name }}</h5>
                                                                </div>
                                                            </a>
                                                        </td>
                                                        <td>
                                                            <div class="d-flex align-items-center">
                                                                <h5 class="mb-0">{{ $user->email }}</h5>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="d-flex align-items-center">
                                                                <h5 class="mb-0">+260 {{ $user->phone }}</h5>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            @if($user->hasRoles(['super-admin', 'it-manager']))
                                                                <span  class="badge bg-danger-soft">{{ $user->roles[0]->name }}</span>
                                                            @elseif($user->hasRole('admin'))
                                                                <span  class="badge bg-danger-soft">{{ $user->roles[0]->name }}</span>
                                                            @elseif($user->hasRoles(['director', 'sponsor', 'finance-manager']))
                                                                <span  class="badge bg-success-soft">{{ $user->roles[0]->name }}</span>
                                                            @elseif($user->hasRole('monitoring-and-evaluation-officer'))
                                                                <span  class="badge bg-info-soft">M&E Officer</span>
                                                            @elseif($user->hasRoles(['chief-operating-officer', 'partner', 'compliance-officer', 'organizer']))
                                                                <span  class="badge bg-info-soft">{{ $user->roles[0]->name }}</span>
                                                            @elseif($user->hasRoles(['communications-officer', 'exhibitor']))
                                                                <span  class="badge bg-secondary-soft">{{ $user->roles[0]->name }}</span>
                                                            @elseif($user->hasRoles(['participant', 'student', 'speaker']))
                                                                <span  class="badge bg-warning-soft">{{ $user->roles[0]->name }}</span>
                                                            @elseif($user->hasRole('human-resources'))
                                                                <span  class="badge bg-primary-soft">{{ $user->roles[0]->name }}</span>
                                                            @elseif($user->hasRole('accountant'))
                                                                <span  class="badge bg-info">{{ $user->roles[0]->name }}</span>
                                                            @elseif($user->hasRole('procurement-officer'))
                                                                <span  class="badge bg-warning-soft">{{ $user->roles[0]->name }}</span>
                                                            @elseif($user->hasRole('executive-assistant'))
                                                                <span  class="badge bg-warning-soft">{{ $user->roles[0]->name }}</span>
                                                            @elseif($user->hasRole('receptionist'))
                                                                <span  class="badge bg-warning">{{ $user->roles[0]->name }}</span>
                                                            @elseif($user->hasRole('office-assistant'))
                                                                <span  class="badge bg-warning-soft">{{ $user->roles[0]->name }}</span>
                                                            @elseif($user->hasRole('logistics'))
                                                                <span  class="badge bg-danger-soft">{{ $user->roles[0]->name }}</span>
                                                            @elseif($user->hasRole('driver'))
                                                                <span  class="badge bg-info">{{ $user->roles[0]->name }}</span>
                                                            @elseif($user->hasRole('marketing'))
                                                                <span  class="badge bg-info-soft">{{ $user->roles[0]->name }}</span>
                                                            @elseif($user->hasRole('sales'))
                                                                <span  class="badge bg-success-soft">{{ $user->roles[0]->name }}</span>
                                                            @elseif($user->hasRole('customer-service'))
                                                                <span  class="badge bg-success-soft">{{ $user->roles[0]->name }}</span>
                                                            @else
                                                                <span  class="badge bg-secondary-soft">user</span>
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
                                                                    <a class="dropdown-item" href="#">
                                                                        <i class="fe fe-trash dropdown-item-icon"></i>
                                                                        Delete
                                                                    </a>
                                                                </span>
                                                            </span>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            @else 
                                                <tr>
                                                    <td colspan="8" class="text-center pt-3">No organizers found.</td>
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
        <!-- Logo Preview -->
        <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
        <script type="text/javascript">
            $(document).ready(function(){
                $('#image').change(function(e){
                    var reader = new FileReader();
                    reader.onload = function(e){
                        $('#showImage').attr('src', e.target.result);
                    }
                    reader.readAsDataURL(e.target.files['0']);
                })
            });

            function openFullscreen(elem) {
                if (elem.requestFullscreen) {
                    elem.requestFullscreen();
                } else if (elem.webkitRequestFullscreen) {
                    // Safari
                    elem.webkitRequestFullscreen();
                } else if (elem.msRequestFullscreen) {
                    // IE11
                    elem.msRequestFullscreen();
                }
            }
        </script>

        <script src="{{ asset('assets/libs/quill/dist/quill.min.js') }}"></script>
        <script src="{{ asset('assets/js/vendors/editor.js') }}"></script>
        <script src="{{ asset('assets/js/vendors/validation.js') }}"></script>
    @endpush
</x-layout.admin>