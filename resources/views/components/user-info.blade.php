<div class="col-xl-12 col-lg-12 col-md-12 col-12">
    <!-- Bg -->
    <div class="pt-8 rounded-top-md" style="background: url({{ asset('assets/images/background/profile-bg.jpg') }}) no-repeat; background-size: cover; height: 100px"></div>
    <div class="card rounded-0 rounded-bottom px-4 pt-2 pb-4">
        <div class="d-flex align-items-end justify-content-between">
            <div class="d-flex align-items-center">
                <div class="me-2 position-relative d-flex justify-content-end align-items-end mt-n5">
                    <img src="{{  (!empty(Auth::user()->photo)) ? asset('uploads/avatars/'.Auth::user()->photo) : asset('uploads/avatar.png') }}" class="avatar-xl rounded-circle border border-4 border-white" alt="avatar">
                </div>
                <div class="lh-1">
                    <h2 class="mb-0">
                        {{ Auth::user()->full_name }}
                        <a href="#" class="" data-bs-toggle="tooltip" data-placement="top" title="Beginner">
                            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <rect x="3" y="8" width="2" height="6" rx="1" fill="#754FFE"></rect>
                                <rect x="7" y="5" width="2" height="9" rx="1" fill="#DBD8E9"></rect>
                                <rect x="11" y="2" width="2" height="12" rx="1" fill="#DBD8E9"></rect>
                            </svg>
                        </a>
                    </h2>
                    <p class="mb-0 d-block">{{ '@'.Auth::user()->user_name }}</p>
                </div>
            </div>
            <div>
                <a href="{{ route('student.invoices') }}" class="btn btn-primary btn-sm d-none d-md-block">Invoices</a>
            </div>
        </div>
    </div>
</div>