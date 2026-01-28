<nav class="navbar navbar-expand-md shadow-sm mb-4 mb-lg-0 sidenav">
    <!-- Menu -->
    <a class="d-xl-none d-lg-none d-md-none text-inherit fw-bold" href="#">Menu</a>
    <!-- Button -->
    <button
        class="navbar-toggler d-md-none icon-shape icon-sm rounded bg-primary text-light"
        type="button"
        data-bs-toggle="collapse"
        data-bs-target="#sidenav"
        aria-controls="sidenav"
        aria-expanded="false"
        aria-label="Toggle navigation">
        <span class="fe fe-menu"></span>
    </button>
    <!-- Collapse -->
    <div class="collapse navbar-collapse" id="sidenav">
    <div class="navbar-nav flex-column">
        <span class="navbar-header">Dashboard</span>
        <ul class="list-unstyled ms-n2 mb-4">
            <!-- Nav item -->
            <li class="nav-item {{ request()->routeIs('instructor.dashboard') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('instructor.dashboard') }}">
                    <i class="fe fe-home nav-icon"></i>
                    My Dashboard
                </a>
            </li>
            <!-- Nav item -->
            <li class="nav-item {{ request()->routeIs('instructor.courses.*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('instructor.courses.index') }}">
                    <i class="fe fe-book nav-icon"></i>
                    My Courses
                </a>
            </li>
            <!-- Nav item -->
            <li class="nav-item {{ request()->routeIs('instructor.reviews.*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('instructor.reviews.index') }}">
                    <i class="fe fe-star nav-icon"></i>
                    Reviews
                </a>
            </li>
            <!-- Nav item -->
            <li class="nav-item {{ request()->routeIs('instructor.earnings.*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('instructor.earnings.index') }}">
                    <i class="fe fe-pie-chart nav-icon"></i>
                    Earnings
                </a>
            </li>
            <!-- Nav item -->
            <li class="nav-item {{ request()->routeIs('instructor.orders.*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('instructor.orders.index') }}">
                    <i class="fe fe-shopping-bag nav-icon"></i>
                    Orders
                </a>
            </li>
            <!-- Nav item -->
            <li class="nav-item {{ request()->routeIs('instructor.students.*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('instructor.students.index') }}">
                    <i class="fe fe-users nav-icon"></i>
                    Students
                </a>
            </li>
            <!-- Nav item -->
            <li class="nav-item {{ request()->routeIs('instructor.payouts.*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('instructor.payouts.index') }}">
                    <i class="fe fe-dollar-sign nav-icon"></i>
                    Payouts
                </a>
            </li>
            <!-- Nav item -->
            <li class="nav-item {{ request()->routeIs('instructor.quiz.index') || request()->routeIs('instructor.quiz.show') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('instructor.quiz.index') }}">
                <i class="fe fe-help-circle nav-icon"></i>
                Quiz
                </a>
            </li>
            <!-- Nav item -->
            <li class="nav-item {{ request()->routeIs('instructor.quiz.result') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('instructor.quiz.result') }}">
                <i class="fe fe-help-circle nav-icon"></i>
                Quiz Result
                </a>
            </li>
        </ul>
        
        <!-- Navbar header -->
        <span class="navbar-header">Account Settings</span>
        <ul class="list-unstyled ms-n2 mb-0">
            <!-- Nav item -->
            <li class="nav-item {{ request()->routeIs('profile.edit') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('profile.edit') }}">
                <i class="fe fe-settings nav-icon"></i>
                Edit Profile
                </a>
            </li>
            <!-- Nav item -->
            <li class="nav-item {{ request()->routeIs('security.setttings') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('security.setttings') }}">
                <i class="fe fe-user nav-icon"></i>
                Security
                </a>
            </li>   
            <!-- Nav item -->
            <li class="nav-item {{ request()->routeIs('social.profile') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('social.profile') }}">
                <i class="fe fe-refresh-cw nav-icon"></i>
                Social Profiles
                </a>
            </li>
            <!-- Nav item -->
            <li class="nav-item {{ request()->routeIs('notifications.setttings') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('notifications.setttings') }}">
                <i class="fe fe-bell nav-icon"></i>
                Notifications
                </a>
            </li>
            <!-- Nav item -->
            <li class="nav-item {{ request()->routeIs('profile.privacy') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('profile.privacy') }}">
                <i class="fe fe-lock nav-icon"></i>
                Profile Privacy
                </a>
            </li>
            <!-- Nav item -->
            <li class="nav-item {{ request()->routeIs('profile.delete') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('profile.delete') }}">
                <i class="fe fe-trash nav-icon"></i>
                Delete Profile
                </a>
            </li>
            <!-- Nav item -->
            <li class="nav-item">
                <a class="nav-link" href="{{ route('landing.welcome') }}">
                <i class="fe fe-power nav-icon"></i>
                Sign Out
                </a>
            </li>
        </ul>
    </div>
    </div>
</nav>