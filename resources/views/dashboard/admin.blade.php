<x-layout.admin>
    <!-- Container fluid -->
    <section class="container-fluid p-4">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-12">
                <!-- Page header -->
                <div class="border-bottom pb-3 mb-3 d-flex align-items-center justify-content-between">
                    <div>
                      <h1 class="mb-1 h2 fw-bold">Dashboard</h1>
                    </div>
                    <div>
                      <a href="{{ route('admin.cms.posts.create') }}" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#new-event">New Event</a>
                      @include('admin.events.modals.create')
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row">
          <!-- Total Events -->
          <div class="col-xl-3 col-lg-6 col-md-12 col-12">
            <a href="{{ route('admin.events.index') }}">
              <!-- Card -->
              <div class="card mb-4">
                <!-- Card body -->
                <div class="card-body">
                  <span class="fs-6 text-uppercase fw-semibold ls-md">Total Events</span>
                  <div class="mt-2 d-flex justify-content-between align-items-center">
                    <div class="lh-1">
                      <h2 class="h1 fw-bold mb-1">{{ $total_events }}</h2>
                      {{-- <span>100Last 30Days</span> --}}
                    </div>
                    <div>
                      <span class="bg-light-primary icon-shape icon-xl rounded-3 text-dark-primary">
                        <svg
                          xmlns="http://www.w3.org/2000/svg"
                          width="24"
                          height="24"
                          viewBox="0 0 24 24"
                          fill="none"
                          stroke="currentColor"
                          stroke-width="2"
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          class="feather feather-file-text">
                          <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                          <polyline points="14 2 14 8 20 8"></polyline>
                          <line x1="16" y1="13" x2="8" y2="13"></line>
                          <line x1="16" y1="17" x2="8" y2="17"></line>
                          <polyline points="10 9 9 9 8 9"></polyline>
                        </svg>
                      </span>
                    </div>
                  </div>
                </div>
              </div>
            </a>
          </div>
  
          <!-- Total Documents -->
          <div class="col-xl-3 col-lg-6 col-md-12 col-12">
            <a href="{{ route('admin.documents.index') }}">
  
              <!-- Card -->
              <div class="card mb-4">
                <!-- Card Body -->
                <div class="card-body">
                  <span class="fs-6 text-uppercase fw-semibold ls-md">Documents</span>
                  <div class="mt-2 d-flex justify-content-between align-items-center">
                    <div class="lh-1">
                      <h2 class="h1 fw-bold mb-1">{{ $documents->count() }}</h2>
                      {{-- <span>300+ Media Object</span> --}}
                    </div>
                    <div>
                      <span class="bg-light-warning icon-shape icon-xl rounded-3 text-dark-warning">
                        <svg
                          xmlns="http://www.w3.org/2000/svg"
                          width="24"
                          height="24"
                          viewBox="0 0 24 24"
                          fill="none"
                          stroke="currentColor"
                          stroke-width="2"
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          class="feather feather-folder">
                          <path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"></path>
                        </svg>
                      </span>
                    </div>
                  </div>
                </div>
              </div>
            </a>
          </div>
  
          <!-- Total Users -->
          <div class="col-xl-3 col-lg-6 col-md-12 col-12">
            <a href="{{ route('admin.users.index') }}">
              <!-- Card -->
              <div class="card mb-4">
                <!-- Card Body -->
                <div class="card-body">
                  <span class="fs-6 text-uppercase fw-semibold ls-md">Users</span>
                  <div class="mt-2 d-flex justify-content-between align-items-center">
                    <div class="lh-1">
                      <h2 class="h1 fw-bold mb-1">{{ $users->count() }}</h2>
                      {{-- <span>1.5k in 30Days</span> --}}
                    </div>
                    <div>
                      <span class="bg-light-success icon-shape icon-xl rounded-3 text-dark-success">
                        <svg
                          xmlns="http://www.w3.org/2000/svg"
                          width="24"
                          height="24"
                          viewBox="0 0 24 24"
                          fill="none"
                          stroke="currentColor"
                          stroke-width="2"
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          class="feather feather-users">
                          <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                          <circle cx="9" cy="7" r="4"></circle>
                          <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                          <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                        </svg>
                      </span>
                    </div>
                  </div>
                </div>
              </div>
            </a>
          </div>
  
          <!-- Total Registrations -->    
          <div class="col-xl-3 col-lg-6 col-md-12 col-12">
            <a href="{{ route('admin.registrations.index') }}">
              <!-- Card -->
              <div class="card mb-4">
                <!-- Card Body -->
                <div class="card-body">
                  <span class="fs-6 text-uppercase fw-semibold ls-md">Registrations</span>
                  <div class="mt-2 d-flex justify-content-between align-items-center">
                    <div class="lh-1">
                      <h2 class="h1 fw-bold mb-1">{{ $registrations->count() }}</h2>
                      {{-- <span>20+ Comments</span> --}}
                    </div>
                    <div>
                      <span class="bg-light-info icon-shape icon-xl rounded-3 text-dark-info">
                        <svg
                          xmlns="http://www.w3.org/2000/svg"
                          width="24"
                          height="24"
                          viewBox="0 0 24 24"
                          fill="none"
                          stroke="currentColor"
                          stroke-width="2"
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          class="feather feather-message-square">
                          <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                        </svg>
                      </span>
                    </div>
                  </div>
                </div>
              </div>
            </a>
          </div>
        </div>
  
        <div class="row">
          <div class="col-lg-12 col-md-12 col-12">
            <!-- Card -->
            <div class="card mb-4">
              <!-- Card header -->
              <div class="card-header d-flex justify-content-between align-items-center border-bottom-0 card-header-height">
                <h4 class="mb-0">Recent Registrations</h4>
                <span class="dropdown dropstart">
                  <a class="btn-icon btn btn-ghost btn-sm rounded-circle" href="#" role="button" id="courseDropdown1" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="fe fe-more-vertical"></i>
                  </a>
                  <span class="dropdown-menu" aria-labelledby="courseDropdown1">
                    <span class="dropdown-header">Settings</span>
                    <a class="dropdown-item" href="#">
                      <i class="fe fe-edit dropdown-item-icon"></i>
                      Edit
                    </a>
                    <a class="dropdown-item" href="#">
                      <i class="fe fe-trash dropdown-item-icon"></i>
                      Remove
                    </a>
                  </span>
                </span>
              </div>
              <!-- Table -->
              <div class="table-responsive border-0 overflow-y-hidden">
                <table class="table mb-0 text-nowrap table-hover table-centered">
                  <thead class="table-light">
                    <tr>
                      <th>Name</th>
                      <th>Gender</th>
                      <th>Role</th>
                      <th>Registered On</th>
                      <th>Event</th>
                      <th>Status</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody>
                              
                    @if ($registrations->count() > 0)
                        @foreach($registrations as $participant)
                          <tr>
                            <td>
                              <div class="d-flex align-items-center">
                                <img src="{{  (!empty($participant->photo)) ? asset($participant->photo) : asset('uploads/avatar.png') }}" alt="" class="rounded-circle avatar-xs me-2" />
                                <h5 class="mb-0">{{ $participant->full_name }}</h5>
                              </div>
                            </td>
                            <td>{{ $participant->gender }}</td>
                            <td>{{ $participant->role }}</td>
                            <td>{{ $participant->created_at_formatted }}</td>
                            <td>{{ $participant->event->title }}</td>
                            <td>
                              <span class="badge-dot bg-warning me-1 d-inline-block align-middle"></span>
                              Draft
                            </td>
                            <td>
                              <span class="dropdown dropstart">
                                <a class="btn-icon btn btn-ghost btn-sm rounded-circle" href="#" role="button" id="courseDropdown2" data-bs-toggle="dropdown" data-bs-offset="-20,20" aria-expanded="false">
                                  <i class="fe fe-more-vertical"></i>
                                </a>
                                <span class="dropdown-menu" aria-labelledby="courseDropdown2">
                                  <span class="dropdown-header">Settings</span>
                                  <a class="dropdown-item" href="#">
                                    <i class="fe fe-edit dropdown-item-icon"></i>
                                    Edit
                                  </a>
                                  <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#show-registration-{{ $participant->id }}">
                                      <i class="fe fe-eye dropdown-item-icon"></i>
                                      Show
                                  </a>
                                  {{-- <a class="dropdown-item" href="#">
                                    <i class="fe fe-toggle-left dropdown-item-icon"></i>
                                    Mark As Pending
                                  </a> --}}
                                  <a class="dropdown-item" href="#">
                                    <i class="fe fe-toggle-right dropdown-item-icon"></i>
                                    Approve
                                  </a>
                                  <a class="dropdown-item" href="#">
                                    <i class="fe fe-trash dropdown-item-icon"></i>
                                    Delete
                                  </a>
                                </span>
                              </span>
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
              </div>
            </div>
          </div>
        </div>
    </section>
  </x-layout.admin>