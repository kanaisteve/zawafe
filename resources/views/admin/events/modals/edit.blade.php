<!-- Modal -->
<div class="modal fade" id="edit-event-{{ $event->id }}" tabindex="-1" role="dialog" aria-labelledby="editEventLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title mb-0" id="newCatgoryLabel">Edit Event</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form method="POST" action="{{ route('admin.events.update', $event->id) }}" class="row needs-validation" novalidate enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row">
                    
                        <!-- Title -->
                        <div class="mb-3 mb-2">
                            <label class="form-label" for="title">
                                Title
                                <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control shadow-none" placeholder="Alliance for Water Stewardship Foundation" name="title"  value="{{ old('title', $event->title) }}" required />
                            @error('title')
                                <span class="text-danger"> {{ $message }} </span>
                            @enderror
                            {{-- <small>Field must contain a unique value</small> --}}
                            <div class="invalid-feedback">Please enter event title.</div>
                        </div>
                        
                        <!-- Theme -->
                        <div class="mb-3 mb-2">
                            <label class="form-label" for="theme">
                                Theme
                            </label>
                            <input type="text" class="form-control shadow-none" placeholder="Event Theme" name="theme"  value="{{ old('theme', $event->theme) }}" />
                            @error('theme')
                                <span class="text-danger"> {{ $message }} </span>
                            @enderror
                            {{-- <small>Field must contain a unique value</small> --}}
                            <div class="invalid-feedback">Please event theme.</div>
                        </div>

                        <!-- Description -->
                        <div class="mb-3 col-12">
                            <label class="form-label" for="description">Description</label>
                            <textarea class="form-control shadow-none" name="description" id="description" placeholder="Enter brief about event..." rows="5" required>{{ old('description', $event->description) }}</textarea>
                            @error('description')
                                <span class="text-danger"> {{ $message }} </span>
                            @enderror
                            <div class="invalid-feedback">Please enter event description</div>
                        </div>

                        <!-- Image -->
                        <div class="col-md-6 mb-3">
                            <label for="image" class="form-label">
                                Image
                                <span class="text-danger">*</span>
                            </label>
                            <input type="file" class="form-control shadow-none" id="image" name="image" value="{{ old('image') }}">
                            @error('image')
                                <span class="text-danger"> {{ $message }} </span>
                            @enderror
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

                        <!-- Category -->
                        <div class="col-md-6 mb-3 mb-2">
                            <label class="form-label" for="parent">
                                Category
                                <span class="text-danger">*</span>
                            </label>
                            <select class="form-select shadow-none" name="event_id" required>
                                <option selected value="">--Select Category--</option>
                                @foreach($event_categories as $event_category)
                                    <option value="{{ $event_category->id }}" {{ old('event_id', $event->event_id) == $event_category->id ? 'selected' : '' }}>{{ $event_category->name }}</option>
                                @endforeach
                            </select>
                            @error('event_category_id')
                                <span class="text-danger"> {{ $message }} </span>
                            @enderror
                        </div>
                        
                        <!-- Price -->
                        <div class="mb-3 col-md-6">
                            <label class="form-label" for="price">
                                Price
                            </label>
                            <input type="number" class="form-control shadow-none" placeholder="100" name="price"  value="{{ old('price', $event->price) }}" />
                            @error('price')
                                <!--<span class="text-danger"> {{ $message }} </span>-->
                                <span class="invalid-feedback"> {{ $message }} </span>
                            @enderror
                        </div>
                    
                        <!-- Venue -->
                        <div class="mb-3 col-md-6">
                            <label class="form-label" for="venue">
                                Venue
                            </label>
                            <input type="text" class="form-control shadow-none" placeholder="Sarova Hotel, Lusaka" name="venue"  value="{{ old('venue', $event->venue) }}" />
                            @error('venue')
                                <!--<span class="text-danger"> {{ $message }} </span>-->
                                <span class="invalid-feedback"> {{ $message }} </span>
                            @enderror
                        </div>
    
                        <!-- Deadline -->
                        <div class="mb-3 col-md-12">
                            <label class="form-label">
                                Deadline
                                <span class="text-danger">*</span>
                            </label>
                            <input class="form-control shadow-none" type="datetime-local" name="deadline" id="deadline" value="{{ old('deadline', $event->deadline) }}" placeholder="Deadline Date" />
                            @error('deadline')
                                <span class="text-danger"> {{ $message }} </span>
                            @enderror
                        </div>
    
                        <!-- Start Date -->
                        <div class="mb-3 col-md-6">
                            <label class="form-label">
                                Start Date
                                <span class="text-danger">*</span>
                            </label>
                            <input class="form-control shadow-none" name="start_date" value="{{ old('start_date', $event->start_date) }}" type="datetime-local" placeholder="Select Date" />
                            @error('start_date')
                                <span class="text-danger"> {{ $message }} </span>
                            @enderror
                        </div>

                        <!-- End Date -->
                        <div class="mb-3 col-md-6">
                            <label class="form-label">
                                End Date
                                <span class="text-danger">*</span>
                            </label>
                            <input class="form-control shadow-none" type="datetime-local" name="end_date" id="end_date" value="{{ old('end_date', $event->end_date) }}" placeholder="End Date" />
                            @error('end_date')
                                <span class="text-danger"> {{ $message }} </span>
                            @enderror
                        </div>
    
                        <!-- Field Trip Start Date -->
                        <div class="mb-3 col-md-6">
                            <label class="form-label">
                                Field Trip Start Date
                            </label>
                            <input class="form-control shadow-none" name="fieldtrip_start_date" value="{{ old('fieldtrip_start_date', $event->fieldtrip_start_date) }}" type="datetime-local" placeholder="Select Date" />
                            @error('fieldtrip_start_date')
                                <span class="text-danger"> {{ $message }} </span>
                            @enderror
                        </div>
    
                        <!-- Field Trip End Date -->
                        <div class="mb-3 col-md-6">
                            <label class="form-label">
                                Field Trip End Date
                            </label>
                            <input class="form-control shadow-none" type="datetime-local" name="fieldtrip_end_date" id="fieldtrip_end_date" value="{{ old('fieldtrip_end_date', $event->fieldtrip_end_date) }}" placeholder="End Date" />
                            @error('fieldtrip_end_date')
                                <span class="text-danger"> {{ $message }} </span>
                            @enderror
                        </div>

                        <!-- Inquiries -->
                        <!--<div class="mb-3 col-12">-->
                        <!--    <label class="form-label" for="description">Inquiries</label>-->
                        <!--    <textarea class="form-control shadow-none" name="inquiries" id="inquiries" placeholder="For any inquiries, please contact ..." rows="4" required>{{ old('inquiries') }}</textarea>-->
                        <!--    @error('inquiries')-->
                        <!--        <span class="text-danger"> {{ $message }} </span>-->
                        <!--    @enderror-->
                        <!--    <div class="invalid-feedback">Please enter inquiries detail</div>-->
                        <!--</div>-->
    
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
                    </div>

                    <div class="mt-2 text-end">
                        <button type="submit" class="btn btn-primary">Update</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>