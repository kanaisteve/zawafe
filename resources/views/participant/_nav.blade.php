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

    <!-- Collapse navbar -->
    <div class="collapse navbar-collapse" id="sidenav">
        <div class="navbar-nav flex-column">
            <span class="navbar-header">Subscription</span>
            <!-- Subscription List -->
            <ul class="list-unstyled ms-n2 mb-4">
                <!-- Nav item -->
                <li class="nav-item {{ request()->routeIs('student.dashboard') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ route('student.dashboard') }}">
                    <i class="fe fe-calendar nav-icon"></i>
                    Dashboard
                    </a>
                </li>
                <!-- Nav item -->
                <li class="nav-item {{ request()->routeIs('subscriptions') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ route('subscriptions') }}">
                    <i class="fe fe-calendar nav-icon"></i>
                    My Subscriptions
                    </a>
                </li>
                <!-- Nav item -->
                <li class="nav-item {{ request()->routeIs('billing.info') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ route('billing.info') }}">
                    <i class="fe fe-credit-card nav-icon"></i>
                    Billing Info
                    </a>
                </li>
                <!-- Nav item -->
                <li class="nav-item {{ request()->routeIs('payment.methods') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ route('payment.methods') }}">
                    <i class="fe fe-credit-card nav-icon"></i>
                    Payment
                    </a>
                </li>
                <!-- Nav item -->
                <li class="nav-item {{ request()->routeIs('student.invoices') || request()->routeIs('student.invoices.show') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ route('student.invoices') }}">
                    <i class="fe fe-clipboard nav-icon"></i>
                    Invoice
                    </a>
                </li>
                <!-- Nav item -->
                <li class="nav-item {{ request()->routeIs('student.quiz.*') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ route('student.quiz.index') }}">
                    <i class="fe fe-help-circle nav-icon"></i>
                    My Quiz Attempt
                    </a>
                </li>
            </ul>

            <span class="navbar-header">Account Settings</span>
            <!-- Account Settings List -->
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
                <li class="nav-item {{ request()->routeIs('linked.accounts.setttings') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ route('linked.accounts.setttings') }}">
                    <i class="fe fe-user nav-icon"></i>
                    Linked Accounts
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