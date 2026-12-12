<div class="col-xl-12 col-lg-12 col-md-12 col-12">
    <!-- Bg -->
    <div class="rounded-top" style="background: url({{ asset('assets/images/background/profile-bg.jpg') }}) no-repeat; background-size: cover; height: 100px"></div>
    <!-- Content -->
    <div class="card px-4 pt-2 pb-4 shadow-sm rounded-top-0 rounded-bottom-0 rounded-bottom-md-2">
        <div class="d-flex align-items-end justify-content-between">
            <div class="d-flex align-items-center">
                <div class="me-2 position-relative d-flex justify-content-end align-items-end mt-n5">
                    <img src="{{ asset('assets/images/avatar/avatar-1.jpg') }}" class="avatar-xl rounded-circle border border-4 border-white position-relative" alt="avatar" />
                    <a href="#" class="position-absolute top-0 end-0" data-bs-toggle="tooltip" data-placement="top" title="Verified">
                    <img src="{{ asset('assets/images/svg/checked-mark.svg') }}" alt="checked" height="30" width="30" />
                    </a>
                </div>
                <div class="lh-1">
                    <h2 class="mb-0">Mark Wilson</h2>
                    <p class="mb-0 d-block">@Markwilson</p>
                </div>
            </div>
            <div>
                <a href="{{ route('course.add') }}" class="btn btn-primary d-none d-md-block">Create New Course</a>
            </div>
        </div>
    </div>
</div>