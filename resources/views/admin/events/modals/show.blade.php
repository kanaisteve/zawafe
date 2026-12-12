<!-- Modal -->
<div class="modal fade" id="show-event-{{ $event->id }}" tabindex="-1" role="dialog" aria-labelledby="showEventLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title mb-0" id="newCatgoryLabel">{{ $event->title }}</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form method="POST" action="{{ route('admin.events.update', $event->id) }}" class="row needs-validation" novalidate enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                     <!-- 2. Organizer & Status -->
                    <div class="row mb-3">

                        <div class="col">
                            <p class="fw-bold mb-0"> Organizer </p>
                            <p class="text-secondary mb-0">{{ $event->organizer->full_name }}</p>
                        </div>
                        
                        <div class="col">
                            <p class="fw-bold mb-0">Status</p>
                            <p class="text-secondary mb-0">
                                @if($event->status == 'pending')
                                    <span class="badge-dot bg-warning me-1 d-inline-block align-middle"></span>
                                    Pending
                                @elseif($event->status == 'approved')
                                    <span class="badge-dot bg-success me-1 d-inline-block align-middle"></span>
                                    Live
                                @else 
                                    N/A
                                @endif
                            </p>
                        </div>

                    </div>

                    {{-- <div class="mb-3 mb-2">
                        <label class="form-label">Slug</label>
                        <label for="basic-url" class="form-label">Your vanity URL</label>
                        <div class="input-group mb-3">
                        <span class="input-group-text" id="basic-addon3">https://example.com</span>
                        <input type="text" class="form-control" id="basic-url" aria-describedby="basic-addon3" />
                        </div>

                        <small>Field must contain a unique value</small>
                    </div> --}}

                    <div class="row mb-3">
                        <div class="col">
                            <p class="fw-bold mb-0">Start Date</p>
                            <p class="text-secondary mb-0">
                                {{ $event->formatted_start_date }}
                            </p>
                        </div>

                        <div class="col">
                            <p class="fw-bold mb-0">End Date</p>
                            <p class="text-secondary mb-0">
                                {{ $event->formatted_due_date }}
                            </p>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <!-- Title -->
                        <div class="col">
                            <p class="fw-bold mb-0">Event Category </p>
                            <p class="text-secondary mb-0">{{ $event->category->name }}</p>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <!-- Description -->
                        <div class="col">
                            <p class="fw-bold mb-0">Description</p>
                            <p class="text-secondary mb-0">
                                {{ $event->description }}
                            </p>
                        </div>
                    </div>

                    {{-- <div class="mb-3 mb-3">
                        <label class="form-label">Description</label>
                        <div id="editor">
                        <br />
                        <h4>One Ring to Rule Them All</h4>
                        <br />
                        <p>
                            Three Rings for the
                            <i>Elven-kingsunder</i>
                            the sky,
                            <br />
                            Seven for the
                            <u>Dwarf-lords</u>
                            in halls of stone, Nine for Mortal Men,
                            <br />
                            doomed to die, One for the Dark Lord on his dark throne.
                            <br />
                            In the Land of Mordor where the Shadows lie.
                            <br />
                            <br />
                        </p>
                        </div>
                    </div> --}}

                    {{-- <div class="mb-2">
                        <label class="form-label">Enabled</label>
                        <div class="form-check form-switch">
                        <input type="checkbox" class="form-check-input" id="customSwitch1" checked />
                        <label class="form-check-label" for="customSwitch1"></label>
                        </div>
                    </div> --}}

                    <!-- Start Time -->
                    {{-- <div class="mb-3 col-md-6">
                        <label class="form-label">
                        Start Date
                        <span class="text-danger">*</span>
                        </label>
                        <div class="input-group me-3">
                        <input class="form-control flatpickr" type="text" placeholder="Select Date" aria-describedby="basic-addon2 " />
        
                        <span class="input-group-text" id="basic-addon2"><i class="fe fe-calendar"></i></span>
                        </div>
                    </div> --}}

                    <div class="mt-2 text-end">
                        <button type="submit" class="btn btn-primary">Update</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>