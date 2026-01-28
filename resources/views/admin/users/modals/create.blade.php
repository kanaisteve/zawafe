<!-- Modal -->
<div class="modal fade" id="new-user" tabindex="-1" role="dialog" aria-labelledby="newEventLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title mb-0" id="newCatgoryLabel">Create User Account</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form method="POST" action="{{ route('admin.users.store') }}" class="row needs-validation" novalidate enctype="multipart/form-data">
                    @csrf
                    
                    <!-- First Name -->
                    <div class="col-md-6 mb-3 mb-2">
                        <label class="form-label" for="FirstName">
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
                    <div class="col-md-6 mb-3 mb-2">
                        <label class="form-label" for="LastName">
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

                    <!-- Photo -->
                    <div class="col-md-6 mb-3">
                        <label for="logo" class="form-label">Photo</label>
                        <input type="file" class="form-control shadow-none" id="photo" name="photo" value="{{ old('photo') }}">
                        @error('photo')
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

                    <!-- Selete Role -->
                    <div class="col-md-6 mb-3 mb-2">
                        <label class="form-label" for="role">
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

                    <!-- Email -->
                    <div class="mb-3">
                        <label for="email" class="form-label">
                            Email
                            <span class="text-danger">*</span>
                        </label>
                        <input type="email" id="email" class="form-control shadow-none" name="email" value="{{ old('email') }}" placeholder="sandra.ngozo@luwsi.org" required >
                        <div class="invalid-feedback">Please enter valid Email.</div>
                    </div>

                    <!-- Phone -->
                    <div class="mb-3">
                        <label for="phone" class="form-label">
                            Phone
                            <span class="text-danger">*</span>
                        </label>
                        <input type="string" id="phone" class="form-control shadow-none" name="phone" value="{{ old('phone') }}" placeholder="975651033" required >
                        <div class="invalid-feedback">Please enter valid Phone Number.</div>
                    </div>

                    <!-- Gender -->
                    <div class="col-md-6 mb-3 mb-2">
                        <label class="form-label" for="gender">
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
                    
                    <!-- Address -->
                    <div class="col-md-6 mb-3 mb-2">
                        <label class="form-label" for="FirstName">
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
                    <div class="col-md-6 mb-3 mb-2">
                        <label class="form-label" for="FirstName">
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
                    <div class="col-md-6 mb-3 mb-2">
                        <label class="form-label" for="LastName">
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

                    <!-- Password -->
                    <div class="col-md-6 mb-3">
                        <label for="password" class="form-label">
                            Password
                            <span class="text-danger">*</span>
                        </label>
                        <input type="password" id="password" class="form-control shadow-none" name="password" placeholder="**************" required >
                        <div class="invalid-feedback">Please enter valid password.</div>
                    </div>

                    <!-- Confirm Password -->
                    <div class="col-md-6 mb-3">
                        <label for="password" class="form-label">
                            Confirm Password
                            <span class="text-danger">*</span>
                        </label>
                        <input type="password" id="password" class="form-control shadow-none" name="password_confirmation" placeholder="**************" required >
                        <div class="invalid-feedback">Please enter valid password.</div>
                    </div>

                    {{-- <div class="mb-2">
                        <label class="form-label">Enabled</label>
                        <div class="form-check form-switch">
                        <input type="checkbox" class="form-check-input" id="customSwitch1" checked />
                        <label class="form-check-label" for="customSwitch1"></label>
                        </div>
                    </div> --}}

                    <div class="mt-2 text-end">
                        <button type="submit" class="btn btn-primary">Save</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>