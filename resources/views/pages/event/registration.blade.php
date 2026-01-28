<x-layout.guest>
    <!-- Feature section -->
    <section class="py-lg-8 py-7 bg-white">
        <div class="container my-lg-8">
            <!-- Hero Section -->
            <div class="row">
                <div class="col-xl-6 col-lg-6 col-md-12">
                    <div class="mb-4 mb-xl-0 text-center text-md-start">
                        <!-- Caption -->
                        <h1 class="display-2 fw-bold mb-3 ls-sm">{{ $event->title }}</h1>
                        <p class="mb-4 lead">{{ $event->description }}</p>
                        <!-- List -->
                        <div class="mb-6 mb-0">
                            <ul class="list-unstyled fs-4">
                                <li class="mb-2">
                                    <span class="me-2"><i class="fe fe-clock text-primary"></i></span>
                                    <span class="align-text-top">
                                        <b>Workshop Date: </b> 
                                        @php
                                            // Convert start_date and end_date to Carbon instances
                                            $startDate = \Carbon\Carbon::parse($event->start_date);
                                            $endDate = \Carbon\Carbon::parse($event->end_date);
                                            
                                            $fieldTripStartDate = \Carbon\Carbon::parse($event->fieldtrip_start_date);
                                            $fieldTripEndDate = \Carbon\Carbon::parse($event->fieldtrip_end_date);
                                        @endphp
                                        @if($endDate->isSameDay($startDate))
                                            {{ $event->full_end_date }}
                                        @else
                                            {{ $event->start_date_only }} to {{ $event->formatted_end_date }}
                                        @endif
                                    </span>
                                </li>
                                <li class="mb-2">
                                    <span class="me-2"><i class="fe fe-video text-primary"></i></span>
                                    <span class="align-text-top">
                                        <b>Field Trip: </b> 
                                        @if($fieldTripEndDate->isSameDay($fieldTripStartDate))
                                            {{ $event->full_field_trip_end_date }}
                                        @else
                                            {{ $event->field_trip_date_only }} to {{ $event->field_trip_end_date_formatted }}
                                        @endif
                                    </span>
                                </li>
                                <li class="mb-2">
                                    <span class="me-2"><i class="fe fe-map-pin text-primary"></i></span>
                                    <span class="align-text-top"><b>Venue: </b> {{ $event->venue ?? 'TBA' }}</span>
                                </li>
                                <li class="mb-2">
                                    <span class="me-2"><i class="fe fe-calendar text-primary"></i></span>
                                    <span class="align-text-top"><b>Deadline: </b> {{ $event->deadline_formatted }}</span>
                                </li>
                            </ul>
                        </div>

                        <!-- Contact Info -->
                        <div class="row mb-3">
                            <div class="col">
                                {{-- <p class="fw-bold mb-0">Who should attend?</p> --}}
                            <p>
                                    <em class="text-secondary font-italic mb-3">
                                        For any inquiries, please contact Sandra Ngozo, Sonile Mutafya or Wyness Zimba on luwsisecretariat@gmail.com, sonilemutafya@giz.de, and wynesszimba@giz.de
                                    </em>
                            </p>
                                <em class="text-secondary mb-3">
                                    Please note that due to the nature of the event and its content, it will be held in-person only, and there will be no virtual option available.
                                </em>
                            </div>
                        </div>
                        {{-- <a href="https://www.youtube.com/watch?v=Nfzi7034Kbg" class="glightbox btn btn-success btn-lg fs-4">Watch Preview</a> --}}
                    </div>
                </div>
                <div class="offset-xxl-1 col-xxl-5 col-lg-6 col-md-12">
                    <!-- Card -->
                    <div class="card smooth-shadow-md" style="z-index: 1">
                        <!-- Card body -->
                        <div class="card-body p-xl-6">
                            <div class="mb-4">  
                                <h1 class="mb-4 lh-1 fw-bold h2">Event Registration Form</h1>
                                {{-- <div class="mt-3 mb-5 row g-2">
                                    <!-- btn group -->
                                    <div class="btn-group mb-2 mb-md-0 col-md-4" role="group" aria-label="socialButton">
                                        <button type="button" class="btn btn-light shadow-sm">
                                            <span class="me-1 align-text-bottom">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" class="bi bi-google text-danger" viewBox="0 0 16 16">
                                                    <path
                                                        d="M15.545 6.558a9.42 9.42 0 0 1 .139 1.626c0 2.434-.87 4.492-2.384 5.885h.002C11.978 15.292 10.158 16 8 16A8 8 0 1 1 8 0a7.689 7.689 0 0 1 5.352 2.082l-2.284 2.284A4.347 4.347 0 0 0 8 3.166c-2.087 0-3.86 1.408-4.492 3.304a4.792 4.792 0 0 0 0 3.063h.003c.635 1.893 2.405 3.301 4.492 3.301 1.078 0 2.004-.276 2.722-.764h-.003a3.702 3.702 0 0 0 1.599-2.431H8v-3.08h7.545z">
                                                </svg>
                                            </span>
                                            <span>Google</span>
                                        </button>
                                    </div>
                                    <!-- btn group -->
                                    <div class="btn-group mb-2 mb-md-0 col-md-4" role="group" aria-label="socialButton">
                                        <button type="button" class="btn btn-light shadow-sm">
                                            <span class="me-1 align-text-bottom">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" class="bi bi-twitter text-info" viewBox="0 0 16 16">
                                                    <path
                                                        d="M5.026 15c6.038 0 9.341-5.003 9.341-9.334 0-.14 0-.282-.006-.422A6.685 6.685 0 0 0 16 3.542a6.658 6.658 0 0 1-1.889.518 3.301 3.301 0 0 0 1.447-1.817 6.533 6.533 0 0 1-2.087.793A3.286 3.286 0 0 0 7.875 6.03a9.325 9.325 0 0 1-6.767-3.429 3.289 3.289 0 0 0 1.018 4.382A3.323 3.323 0 0 1 .64 6.575v.045a3.288 3.288 0 0 0 2.632 3.218 3.203 3.203 0 0 1-.865.115 3.23 3.23 0 0 1-.614-.057 3.283 3.283 0 0 0 3.067 2.277A6.588 6.588 0 0 1 .78 13.58a6.32 6.32 0 0 1-.78-.045A9.344 9.344 0 0 0 5.026 15z">
                                                </svg>
                                            </span>
                                            <span>Twitter</span>
                                        </button>
                                    </div>
                                    <!-- btn group -->
                                    <div class="btn-group col-md-4" role="group" aria-label="socialButton">
                                        <button type="button" class="btn btn-light shadow-sm">
                                            <span class="me-1 align-text-bottom">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" class="bi bi-facebook text-primary" viewBox="0 0 16 16">
                                                    <path
                                                        d="M16 8.049c0-4.446-3.582-8.05-8-8.05C3.58 0-.002 3.603-.002 8.05c0 4.017 2.926 7.347 6.75 7.951v-5.625h-2.03V8.05H6.75V6.275c0-2.017 1.195-3.131 3.022-3.131.876 0 1.791.157 1.791.157v1.98h-1.009c-.993 0-1.303.621-1.303 1.258v1.51h2.218l-.354 2.326H9.25V16c3.824-.604 6.75-3.934 6.75-7.951z">
                                                </svg>
                                            </span>
                                            <span>Facebook</span>
                                        </button>
                                    </div>
                                </div> --}}
                            </div>
                            {{-- <div class="mb-4">
                                <div class="border-bottom"></div>
                                <div class="text-center mt-n2 lh-1">
                                    <span class="bg-white px-2 fs-6 rounded">OR</span>
                                </div>
                            </div> --}}
                            <!-- Form -->
                            <form method="POST" action="{{ route('event_registrations.store') }}" class="row needs-validation" novalidate enctype="multipart/form-data">
                                @csrf
                                
                                <input type="hidden" name="event_id" value="{{ $event->id }}" >
                    
                                <!-- First Name -->
                                <div class="col-md-6 mb-3 mb-2">
                                    <label class="form-label text-secondary text-xs" for="FirstName">
                                        First Name
                                        <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" class="form-control shadow-none" placeholder="Sandra" name="first_name" value="{{ old('first_name') }}" required />
                                    @error('first_name')
                                        <span class="text-danger"> {{ $message }} </span>
                                    @enderror
                                    {{-- <small>Field must contain a unique value</small> --}}
                                    <div class="invalid-feedback">Please enter first name.</div>
                                </div>
                                
                                <!-- Last Name -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-secondary text-xs" for="LastName">
                                        Last Name
                                        <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" class="form-control shadow-none" placeholder="Ngozo" name="last_name" value="{{ old('last_name') }}"  required />
                                    @error('last_name')
                                        <span class="text-danger"> {{ $message }} </span>
                                    @enderror
                                    {{-- <small>Field must contain a unique value</small> --}}
                                    <div class="invalid-feedback">Please enter last name.</div>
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

                                <!-- Email -->
                                <div class="mb-3">
                                    <label for="email" class="form-label text-secondary text-xs">
                                        Email
                                        <span class="text-danger">*</span>
                                    </label>
                                    <input type="email" id="email" class="form-control shadow-none" name="email" value="{{ old('email') }}" placeholder="sandra.ngozo@luwsi.org" required >
                                    <div class="invalid-feedback">Please enter valid Email.</div>
                                </div>

                                <!-- Phone -->
                                <div class="mb-3">
                                    <label for="phone" class="form-label text-secondary text-xs">
                                        Phone
                                        <span class="text-danger">*</span>
                                    </label>
                                    <input type="string" id="phone" class="form-control shadow-none" name="phone" value="{{ old('phone') }}" placeholder="975651033" required >
                                    <div class="invalid-feedback">Please enter valid Phone Number.</div>
                                </div>

                                <!-- Gender -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-secondary text-xs" for="gender">
                                        Gender
                                        <span class="text-danger">*</span>
                                    </label>
                                    <select class="form-select shadow-none" name="gender" required>
                                        <option selected value="">-- Selete Gender --</option>
                                        <option value="male">Male</option>
                                        <option value="female">Female</option>
                                    </select>
                                    @error('gender')
                                        <span class="text-danger"> {{ $message }} </span>
                                    @enderror
                                </div>

                                <!-- Selete Role -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-secondary text-xs" for="role">
                                        User Type
                                        <span class="text-danger">*</span>
                                    </label>
                                    <select class="form-select shadow-none" name="role" required>
                                        <option selected value="">-- Selete User Type --</option>
                                        <option value="participant">Participant</option>
                                        <option value="speaker">Speaker</option>
                                        <option value="partner">Partner</option>
                                        <option value="organizer">Organizer</option>
                                        <option value="sponsor">Sponsor</option>
                                        <option value="exhibitor">Exhibitor</option>
                                    </select>
                                    @error('role')
                                        <span class="text-danger"> {{ $message }} </span>
                                    @enderror
                                </div>
                                
                                <!-- Address -->
                                <div class="col-md-12 mb-3">
                                    <label class="form-label text-secondary text-xs" for="FirstName">
                                        Address
                                        <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" class="form-control shadow-none" placeholder="Off Shantumbu Road, Chalala" name="address" value="{{ old('address') }}" required />
                                    @error('address')
                                        <span class="text-danger"> {{ $message }} </span>
                                    @enderror
                                    {{-- <small>Field must contain a unique value</small> --}}
                                    <div class="invalid-feedback">Please enter address.</div>
                                </div>
                                
                                <!-- City -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-secondary text-xs" for="FirstName">
                                        City
                                        <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" class="form-control shadow-none" placeholder="Lusaka" name="city" value="{{ old('city') }}" required />
                                    @error('city')
                                        <span class="text-danger"> {{ $message }} </span>
                                    @enderror
                                    {{-- <small>Field must contain a unique value</small> --}}
                                    <div class="invalid-feedback">Please enter city.</div>
                                </div>
                                
                                <!-- Country -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-secondary text-xs" for="LastName">
                                        Country
                                        <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" class="form-control shadow-none" placeholder="Zambia" name="country" value="{{ old('country') }}" required />
                                    @error('country')
                                        <span class="text-danger"> {{ $message }} </span>
                                    @enderror
                                    {{-- <small>Field must contain a unique value</small> --}}
                                    <div class="invalid-feedback">Please enter country.</div>
                                </div>

                                <!-- How did you hear about us? -->
                                <div class="col-md-12 mb-3">
                                    <label class="form-label" for="parent">
                                        How did you hear about us?
                                        <span class="text-danger">*</span>
                                    </label>
                                    <select class="form-select shadow-none" name="hear_about_us" required>
                                        <option selected value="">--Select Category--</option>
                                        <option value="invited">I was invited</option>
                                        <option value="social media">Social Media</option>
                                        <option value="refered">I was refered</option>
                                        <option value="other">Other</option>
                                    </select>
                                    @error('hear_about_us')
                                        <span class="text-danger"> {{ $message }} </span>
                                    @enderror
                                </div>

                                <!-- Going for Field Trip? -->
                                <div class="col-md-12">
                                    <label class="form-label text-secondary text-xs" for="parent">
                                        Will you take part in the field visits as part of the workshop?
                                        <span class="text-danger">*</span>
                                    </label>
                                    <select class="form-select shadow-none" name="attend_field_trip" required>
                                        <option selected value="">--Select--</option>
                                        <option value="yes">Yes</option>
                                        <option value="no">No</option>
                                        <option value="maybe">Maybe</option>
                                        <option value="proxy">Proxy</option>
                                    </select>
                                    @error('hear_about_us')
                                        <span class="text-danger"> {{ $message }} </span>
                                    @enderror
                            
                                </div>       
                                <small class="text-secondary mb-3">
                                    All participants are expected to be part of the field trip to Zambia Breweries.
                                </small>

                                <!-- Safety Equipment -->
                                <div class="col-md-12 mb-3">
                                    <label class="form-label text-secondary text-xs" for="parent">
                                        Do you have Personal Protective Equipment?
                                        <span class="text-danger">*</span>
                                    </label>
                                    <select class="form-select shadow-none" name="protective_equipment" required>
                                        <option selected value="">--Select--</option>
                                        <option value="yes">Yes</option>
                                        <option value="no">No</option>
                                    </select>
                                    @error('protective_equipment')
                                        <span class="text-danger"> {{ $message }} </span>
                                    @enderror
                            
                                </div>    

                                <!-- Photo -->
                                {{-- <div class="col-md-12 mb-3">
                                    <label for="logo" class="form-label text-secondary text-xs">Photo</label>
                                    <input type="file" class="form-control shadow-none" id="photo" name="photo" value="{{ old('photo') }}">
                                    @error('photo')
                                        <span class="text-danger"> {{ $message }} </span>
                                    @enderror
                                </div> --}}
                                <!-- Button -->
                                <div class="d-grid">
                                    <button type="submit" class="btn btn-primary">Register</button>
                                </div>
                            </form>
                        </div>
                        <!-- Card Footer -->
                        <div class="card-footer px-6 py-4">
                            <p class="mb-0">
                                By continuing you accept the
                                <a href="#" class="text-inherit fw-semibold">Terms of Use</a>
                                ,
                                <a href="#" class="text-inherit fw-semibold">Privacy Policy</a>
                                , and
                                <a href="#" class="text-inherit fw-semibold">Data Policy</a>
                            </p>
                        </div>
                    </div>
                    <!-- Pattern -->
                    <div class="position-relative">
                        <div class="position-absolute bottom-0 end-0 me-md-n3 mb-md-n6 me-lg-n4 mb-lg-n4 me-xl-n6 mb-xl-n8 d-none d-md-block">
                            <img src="{{ asset('assets/images/pattern/dots-pattern.svg') }}" alt="" class="opacity-25">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Feature section -->
    <section class="py-4 shadow-sm position-relative bg-white">
        <div class="container">
            <div class="row">
                <div class="col-lg-3 col-md-6 col-12">
                    <!-- Feature -->
                    <div class="text-dark fw-semibold lh-1 fs-4 mb-3 mb-lg-0">
                        <span class="icon-shape icon-xs rounded-circle bg-light-warning text-center me-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" class="bi bi-check text-danger" viewBox="0 0 16 16">
                                <path
                                    d="M10.97 4.97a.75.75 0 0 1 1.07 1.05l-3.99 4.99a.75.75 0 0 1-1.08.02L4.324 8.384a.75.75 0 1 1 1.06-1.06l2.094 2.093 3.473-4.425a.267.267 0 0 1 .02-.022z">
                            </svg>
                        </span>
                        <span class="align-middle">Water Security Knowledgebase</span>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-12">
                    <!-- Feature -->
                    <div class="text-dark fw-semibold lh-1 fs-4 mb-3 mb-lg-0">
                        <span class="icon-shape icon-xs rounded-circle bg-light-warning text-center me-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" class="bi bi-check text-danger" viewBox="0 0 16 16">
                                <path
                                    d="M10.97 4.97a.75.75 0 0 1 1.07 1.05l-3.99 4.99a.75.75 0 0 1-1.08.02L4.324 8.384a.75.75 0 1 1 1.06-1.06l2.094 2.093 3.473-4.425a.267.267 0 0 1 .02-.022z">
                            </svg>
                        </span>
                        <span class="align-middle">Strengthening Collaboration</span>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-12">
                    <!-- Feature -->
                    <div class="text-dark fw-semibold lh-1 fs-4 mb-3 mb-md-0">
                        <span class="icon-shape icon-xs rounded-circle bg-light-warning text-center me-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" class="bi bi-check text-danger" viewBox="0 0 16 16">
                                <path
                                    d="M10.97 4.97a.75.75 0 0 1 1.07 1.05l-3.99 4.99a.75.75 0 0 1-1.08.02L4.324 8.384a.75.75 0 1 1 1.06-1.06l2.094 2.093 3.473-4.425a.267.267 0 0 1 .02-.022z">
                            </svg>
                        </span>
                        <span class="align-middle">Networking</span>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-12">
                    <!-- Feature -->
                    <div class="text-dark fw-semibold lh-1 fs-4">
                        <span class="icon-shape icon-xs rounded-circle bg-light-warning text-center me-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" class="bi bi-check text-danger" viewBox="0 0 16 16">
                                <path
                                    d="M10.97 4.97a.75.75 0 0 1 1.07 1.05l-3.99 4.99a.75.75 0 0 1-1.08.02L4.324 8.384a.75.75 0 1 1 1.06-1.06l2.094 2.093 3.473-4.425a.267.267 0 0 1 .02-.022z">
                            </svg>
                        </span>
                        <span class="align-middle">Community</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQs -->
    <section class="py-7 py-lg-8">
        <div class="container my-lg-8">
            <div class="row mb-8 justify-content-center">
                <div class="col-lg-6 col-md-12 col-12 text-center">
                    <!-- caption -->
                    <span class="text-primary mb-3 d-block text-uppercase fw-semibold ls-xl">Need to Know</span>
                    <h2 class="mb-2 display-4 fw-bold">Frequently Asked Questions.</h2>
                    <p class="lead">Lorem ipsum dolor sit amet, consectetur adipiscing elit. In mattis non accumsan in, tempor dictum neque.</p>
                </div>
            </div>
            <!-- row -->
            <div class="row justify-content-center">
                <div class="col-lg-6 col-md-8 col-12">
                    <div class="accordion accordion-flush" id="accordionExample">
                        <div class="border-bottom py-3" id="headingOne">
                            <h3 class="mb-0 fw-bold">
                                <a
                                    href="#"
                                    class="d-flex align-items-center text-inherit active"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#collapseOne"
                                    aria-expanded="true"
                                    aria-controls="collapseOne">
                                    <span class="me-auto">What is the cost of an event?</span>
                                    <span class="collapse-toggle ms-4">
                                        <i class="fe fe-plus text-primary"></i>
                                    </span>
                                </a>
                            </h3>
                        </div>
                        <div id="collapseOne" class="collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                            <div class="py-3 fs-4">It depends, some events are free and some require payment.</div>
                        </div>
                        <!-- Card  -->
                        <!-- Card header  -->
                        <div class="border-bottom py-3" id="headingTwo">
                            <h3 class="mb-0 fw-bold">
                                <a
                                    href="#"
                                    class="d-flex align-items-center text-inherit"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#collapseTwo"
                                    aria-expanded="false"
                                    aria-controls="collapseTwo">
                                    <span class="me-auto">What do I need to attend an event?</span>
                                    <span class="collapse-toggle ms-4">
                                        <i class="fe fe-plus text-primary"></i>
                                    </span>
                                </a>
                            </h3>
                        </div>
                        <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                            <div class="py-3 fs-4">
                                Leggings occaecat craft beer farm-to-table, raw denim aesthetic synth nesciunt you probably haven't heard of them accusamus labore sustainable VHS.
                            </div>
                        </div>
                        <!-- Card  -->
                        <!-- Card header  -->
                        <div class="border-bottom py-3" id="headingThree">
                            <h3 class="mb-0 fw-bold">
                                <a
                                    href="#"
                                    class="d-flex align-items-center text-inherit active"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#collapseThree"
                                    aria-expanded="false"
                                    aria-controls="collapseThree">
                                    <span class="me-auto">What do I receive for attending this event?</span>
                                    <span class="collapse-toggle ms-4">
                                        <i class="fe fe-plus text-primary"></i>
                                    </span>
                                </a>
                            </h3>
                        </div>
                        <div id="collapseThree" class="collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                            <div class="py-3 fs-4">
                                Anim pariatur cliche reprehenderit, enim eiusmod high life accusamus terry richardson ad squid. 3 wolf moon officia aute, non cupidatat skateboard dolor brunch.
                                Food truck quinoa nesciunt laborum eiusmod.
                            </div>
                        </div>
                        <!-- Card  -->
                        <!-- Card header  -->
                        <div class="pt-3" id="headingFour">
                            <h3 class="mb-0 fw-bold">
                                <a
                                    href="#"
                                    class="d-flex align-items-center text-inherit active"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#collapseFour"
                                    aria-expanded="false"
                                    aria-controls="collapseFour">
                                    <span class="me-auto">What will I get if I subscribe to this Event?</span>
                                    <span class="collapse-toggle ms-4">
                                        <i class="fe fe-plus text-primary"></i>
                                    </span>
                                </a>
                            </h3>
                        </div>
                        <div id="collapseFour" class="collapse" aria-labelledby="headingFour" data-bs-parent="#accordionExample">
                            <div class="py-3 fs-4">
                                Anim pariatur cliche reprehenderit, enim eiusmod high life accusamus terry richardson ad squid. 3 wolf moon officia aute, non cupidatat skateboard dolor brunch.
                                Food truck quinoa nesciunt laborum eiusmod.
                            </div>
                        </div>
                    </div>
                    <div class="mt-8 text-center">
                        <a href="#" class="btn btn-outline-primary">More questions? Visit the Participant Help Center.</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- call to action -->
    {{-- <section class="py-8 bg-gray-200" style="background: url({{ asset('assets/images/background/course-graphics.svg') }}) no-repeat; background-size: cover; background-position: top center">
        <div class="container my-lg-8">
            <!-- row -->
            <div class="row justify-content-center text-center">
                <div class="col-md-9 col-12">
                    <!-- heading -->
                    <h2 class="display-4">Join more than 1 million Participants worldwide</h2>
                    <p class="lead px-lg-8 mb-6">Effective learning starts with assessment. Learning a new skill is hard work—Signal makes it easier.</p>
                    <!-- button -->
                    <div class="d-grid d-md-block">
                        <a href="{{ route('register') }}" class="btn btn-primary mb-2 mb-md-0">Start Learning for Free</a>
                        <a href="{{ route('register') }}" class="btn btn-info">LuWSI for Business</a>
                    </div>
                </div>
            </div>
        </div>
    </section> --}}
</x-layout.guest>