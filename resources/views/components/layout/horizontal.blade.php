<!doctype html>
<html lang="en">
    <head>
        <!-- Required meta tags -->
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <meta name="description" content="" />
        <meta name="keywords" content="" />
        <meta name="author" content="Kanaitech" />

        <!-- Favicon icon-->
        <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/images/favicon/favicon.ico') }}" />

        <!-- darkmode js -->
        <script src="{{ asset('assets/js/vendors/darkMode.js') }}"></script>

        <!-- Libs CSS -->
        <link href="{{ asset('assets/fonts/feather/feather.css') }}" rel="stylesheet" />
        <link href="{{ asset('assets/libs/bootstrap-icons/font/bootstrap-icons.min.css') }}" rel="stylesheet" />
        <link href="{{ asset('assets/libs/simplebar/dist/simplebar.min.css') }}" rel="stylesheet" />

        <!-- Theme CSS -->
        <link rel="stylesheet" href="{{ asset('assets/css/theme.min.css') }}">
        
        <!-- Toastr -->
        <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.css" >
        {{-- <link rel="stylesheet" href="{{ asset('vendor/toastr/css/toastr.min.css') }}"> --}}
    
        <style>
            .btn-xs {
                padding: 1px 5px !important;
                font-size: 12px !important;
                line-height: 1.5 !important;
                border-radius: 3px !important;
            }
            
            .text-xs {
                font-size: 85%;
            }
    
            .nav-divider {
                height: 2rem;
                border-left: .1rem solid rgba(0, 34, 28, .1);
                margin: 0 .5rem;
                margin-top: 1.1rem;
            }
        </style>

        <title>Navbar Horizontal | ZAWAFE</title>
        @stack('styles')
    </head>

    <body>
        <!-- Wrapper -->
        <main>
            <!-- navbar vertical -->
            <nav class="navbar navbar-expand-lg">
                <div class="container px-0">
                    <x-zawafe-logo :width="80" />

                    <div class="ms-lg-3 d-none d-md-none d-lg-block">
                        <!-- Form -->
                        <form class="d-flex align-items-center">
                            <span class="position-absolute ps-3 search-icon">
                                <i class="fe fe-search"></i>
                            </span>
                            <input type="search" class="form-control ps-6" placeholder="Search Entire Dashboard" />
                        </form>
                    </div>

                    <div class="ms-auto d-flex align-items-center">
                        <div class="dropdown me-2">
                            <button class="btn btn-light btn-icon rounded-circle d-flex align-items-center" type="button" aria-expanded="false" data-bs-toggle="dropdown" aria-label="Toggle theme (auto)">
                                <i class="bi theme-icon-active"></i>
                                <span class="visually-hidden bs-theme-text">Toggle theme</span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="bs-theme-text">
                                <li>
                                    <button type="button" class="dropdown-item d-flex align-items-center" data-bs-theme-value="light" aria-pressed="false">
                                        <i class="bi theme-icon bi-sun-fill"></i>
                                        <span class="ms-2">Light</span>
                                    </button>
                                </li>
                                <li>
                                    <button type="button" class="dropdown-item d-flex align-items-center" data-bs-theme-value="dark" aria-pressed="false">
                                        <i class="bi theme-icon bi-moon-stars-fill"></i>
                                        <span class="ms-2">Dark</span>
                                    </button>
                                </li>
                                <li>
                                    <button type="button" class="dropdown-item d-flex align-items-center active" data-bs-theme-value="auto" aria-pressed="true">
                                        <i class="bi theme-icon bi-circle-half"></i>
                                        <span class="ms-2">Auto</span>
                                    </button>
                                </li>
                            </ul>
                        </div>
                        <ul class="navbar-nav navbar-right-wrap d-flex nav-top-wrap ms-2">
                            <li class="dropdown stopevent">
                                <a
                                    class="btn btn-light btn-icon rounded-circle indicator indicator-primary"
                                    href="#"
                                    role="button"
                                    id="dropdownNotification"
                                    data-bs-toggle="dropdown"
                                    aria-haspopup="true"
                                    aria-expanded="false">
                                    <i class="fe fe-bell"></i>
                                </a>
                                <div class="dropdown-menu dropdown-menu-end dropdown-menu-lg" aria-labelledby="dropdownNotification">
                                    <div>
                                        <div class="border-bottom px-3 pb-3 d-flex justify-content-between align-items-center">
                                            <span class="h4 mb-0">Notifications</span>
                                            <a href="# ">
                                                <span class="align-middle">
                                                    <i class="fe fe-settings me-1"></i>
                                                </span>
                                            </a>
                                        </div>
                                        <!-- List group -->
                                        <ul class="list-group list-group-flush" style="height: 300px" data-simplebar>
                                            <li class="list-group-item bg-light">
                                                <div class="row">
                                                    <div class="col">
                                                        <a class="text-body" href="#">
                                                            <div class="d-flex">
                                                                <img src="{{ asset('assets/images/avatar/avatar-1.jpg') }}" alt="" class="avatar-md rounded-circle" />
                                                                <div class="ms-3">
                                                                    <h5 class="fw-bold mb-1">Kristin Watson:</h5>
                                                                    <p class="mb-3 text-body">Krisitn Watsan like your comment on course Javascript Introduction!</p>
                                                                    <span class="fs-6">
                                                                        <span>
                                                                            <span class="fe fe-thumbs-up text-success me-1"></span>
                                                                            2 hours ago,
                                                                        </span>
                                                                        <span class="ms-1">2:19 PM</span>
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        </a>
                                                    </div>
                                                    <div class="col-auto text-center me-2">
                                                        <a href="#" class="badge-dot bg-info" data-bs-toggle="tooltip" data-bs-placement="top" title="Mark as read"></a>
                                                        <div>
                                                            <a href="#" class="bg-transparent" data-bs-toggle="tooltip" data-bs-placement="top" title="Remove">
                                                                <i class="fe fe-x"></i>
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </li>
                                            <li class="list-group-item">
                                                <div class="row">
                                                    <div class="col">
                                                        <a class="text-body" href="#">
                                                            <div class="d-flex">
                                                                <img src="{{ asset('assets/images/avatar/avatar-2.jpg') }}" alt="" class="avatar-md rounded-circle" />
                                                                <div class="ms-3">
                                                                    <h5 class="fw-bold mb-1">Brooklyn Simmons</h5>
                                                                    <p class="mb-3 text-body">Just launched a new Courses React for Beginner.</p>
                                                                    <span class="fs-6">
                                                                        <span>
                                                                            <span class="fe fe-thumbs-up text-success me-1"></span>
                                                                            Oct 9,
                                                                        </span>
                                                                        <span class="ms-1">1:20 PM</span>
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        </a>
                                                    </div>
                                                    <div class="col-auto text-center me-2">
                                                        <a href="#" class="badge-dot bg-secondary" data-bs-toggle="tooltip" data-bs-placement="top" title="Mark as unread"></a>
                                                    </div>
                                                </div>
                                            </li>
                                            <li class="list-group-item">
                                                <div class="row">
                                                    <div class="col">
                                                        <a class="text-body" href="#">
                                                            <div class="d-flex">
                                                                <img src="{{ asset('assets/images/avatar/avatar-3.jpg') }}" alt="" class="avatar-md rounded-circle" />
                                                                <div class="ms-3">
                                                                    <h5 class="fw-bold mb-1">Jenny Wilson</h5>
                                                                    <p class="mb-3 text-body">Krisitn Watsan like your comment on course Javascript Introduction!</p>
                                                                    <span class="fs-6">
                                                                        <span>
                                                                            <span class="fe fe-thumbs-up text-info me-1"></span>
                                                                            Oct 9,
                                                                        </span>
                                                                        <span class="ms-1">1:56 PM</span>
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        </a>
                                                    </div>
                                                    <div class="col-auto text-center me-2">
                                                        <a href="#" class="badge-dot bg-secondary" data-bs-toggle="tooltip" data-bs-placement="top" title="Mark as unread"></a>
                                                    </div>
                                                </div>
                                            </li>
                                            <li class="list-group-item">
                                                <div class="row">
                                                    <div class="col">
                                                        <a class="text-body" href="#">
                                                            <div class="d-flex">
                                                                <img src="{{ asset('assets/images/avatar/avatar-4.jpg') }}" alt="" class="avatar-md rounded-circle" />
                                                                <div class="ms-3">
                                                                    <h5 class="fw-bold mb-1">Sina Ray</h5>
                                                                    <p class="mb-3 text-body">You earn new certificate for complete the Javascript Beginner course.</p>
                                                                    <span class="fs-6">
                                                                        <span>
                                                                            <span class="fe fe-award text-warning me-1"></span>
                                                                            Oct 9,
                                                                        </span>
                                                                        <span class="ms-1">1:56 PM</span>
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        </a>
                                                    </div>
                                                    <div class="col-auto text-center me-2">
                                                        <a href="#" class="badge-dot bg-secondary" data-bs-toggle="tooltip" data-bs-placement="top" title="Mark as unread"></a>
                                                    </div>
                                                </div>
                                            </li>
                                        </ul>
                                        <div class="border-top px-3 pt-3 pb-0">
                                            <a href="{{ route('admin.notification.history') }}" class="text-link fw-semibold">See all Notifications</a>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <!-- List -->
                            <li class="dropdown ms-2">
                                <a class="rounded-circle" href="#" role="button" id="dropdownUser" data-bs-toggle="dropdown" aria-expanded="false">
                                    <div class="avatar avatar-md avatar-indicators avatar-online">
                                        <img alt="avatar" src="{{ asset('assets/images/avatar/avatar-1.jpg') }}" class="rounded-circle" />
                                    </div>
                                </a>
                                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownUser">
                                    <div class="dropdown-item">
                                        <div class="d-flex">
                                            <div class="avatar avatar-md avatar-indicators avatar-online">
                                                <img alt="avatar" src="{{ asset('assets/images/avatar/avatar-1.jpg') }}" class="rounded-circle" />
                                            </div>
                                            <div class="ms-3 lh-1">
                                                <h5 class="mb-1">Annette Black</h5>
                                                <p class="mb-0">annette@luwsi.org</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="dropdown-divider"></div>
                                    <ul class="list-unstyled">
                                        <li class="dropdown-submenu dropstart-lg">
                                            <a class="dropdown-item dropdown-list-group-item dropdown-toggle" href="#">
                                                <i class="fe fe-circle me-2"></i>
                                                Status
                                            </a>
                                            <ul class="dropdown-menu">
                                                <li>
                                                    <a class="dropdown-item" href="#">
                                                        <span class="badge-dot bg-success me-2"></span>
                                                        Online
                                                    </a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item" href="#">
                                                        <span class="badge-dot bg-secondary me-2"></span>
                                                        Offline
                                                    </a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item" href="#">
                                                        <span class="badge-dot bg-warning me-2"></span>
                                                        Away
                                                    </a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item" href="#">
                                                        <span class="badge-dot bg-danger me-2"></span>
                                                        Busy
                                                    </a>
                                                </li>
                                            </ul>
                                        </li>
                                        <li>
                                            <a class="dropdown-item" href="{{ route('profile.edit') }}">
                                                <i class="fe fe-user me-2"></i>
                                                Profile
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item" href="{{ route('subscriptions') }}">
                                                <i class="fe fe-star me-2"></i>
                                                Subscription
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item" href="#">
                                                <i class="fe fe-settings me-2"></i>
                                                Settings
                                            </a>
                                        </li>
                                    </ul>
                                    <div class="dropdown-divider"></div>
                                    <ul class="list-unstyled">
                                        <li>
                                            <a class="dropdown-item" href="/">
                                                <i class="fe fe-power me-2"></i>
                                                Sign Out
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </li>
                        </ul>
                    </div>
                    <!-- Button -->
                    <button
                        class="navbar-toggler collapsed ms-2"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#navbar-default"
                        aria-controls="navbar-default"
                        aria-expanded="false"
                        aria-label="Toggle navigation">
                        <span class="icon-bar top-bar mt-0"></span>
                        <span class="icon-bar middle-bar"></span>
                        <span class="icon-bar bottom-bar"></span>
                    </button>
                </div>
            </nav>

            <nav class="navbar navbar-expand-lg navbar-default py-0 py-lg-2">
                <div class="container px-0">
                    <!-- Collapse -->
                    <div class="collapse navbar-collapse" id="navbar-default">
                        <ul class="navbar-nav">
                            <!-- Dashboard -->
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" id="navbarDashboard" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" data-bs-display="static">Dashboard</a>
                                <ul class="dropdown-menu dropdown-menu-arrow" aria-labelledby="navbarDashboard">
                                    <li>
                                        <a class="dropdown-item" href="{{ route('admin.layouts.horizontal') }}">Overview</a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="{{ route('admin.analytics') }}">Analytics</a>
                                    </li>
                                </ul>
                            </li>

                            <!-- Pages -->
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" id="navbarPages" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Pages</a>
                                <ul class="dropdown-menu" aria-labelledby="navbarPages">
                                    <!-- Courses -->
                                    <li class="dropdown-submenu dropend">
                                        <a class="dropdown-item dropdown-list-group-item dropdown-toggle" href="#">Courses</a>
                                        <ul class="dropdown-menu">
                                            <li>
                                                <a href="{{ route('admin.courses.index') }}" class="dropdown-item">All Courses</a>
                                            </li>
                                            <li>
                                                <a href="{{ route('admin.courses.category') }}" class="dropdown-item">Course Category</a>
                                            </li>
                                            <li>
                                                <a href="{{ route('admin.courses.category.single') }}" class="dropdown-item">Category Single</a>
                                            </li>
                                        </ul>
                                    </li>

                                    <!-- Users -->
                                    <li class="dropdown-submenu dropend">
                                        <a class="dropdown-item dropdown-list-group-item dropdown-toggle" href="#">Users</a>
                                        <ul class="dropdown-menu">
                                            <li>
                                                <a href="{{ route('admin.users.instructors') }}" class="dropdown-item">Instructor</a>
                                            </li>
                                            <li>
                                                <a href="{{ route('admin.users.students') }}" class="dropdown-item">Students</a>
                                            </li>
                                        </ul>
                                    </li>

                                    <!-- CMS -->
                                    <li class="dropdown-submenu dropend">
                                        <a class="dropdown-item dropdown-list-group-item dropdown-toggle" href="#">CMS</a>
                                        <ul class="dropdown-menu">
                                            <li>
                                                <a href="{{ route('admin.cms.overview') }}" class="dropdown-item">Overview</a>
                                            </li>
                                            <li>
                                                <a href="{{ route('admin.cms.posts.index') }}" class="dropdown-item">All Post</a>
                                            </li>
                                            <li>
                                                <a href="{{ route('admin.cms.posts.create') }}" class="dropdown-item">New Post</a>
                                            </li>
                                            <li>
                                                <a href="{{ route('admin.cms.posts.category') }}" class="dropdown-item">Category</a>
                                            </li>
                                        </ul>
                                    </li>

                                    <!-- Projects -->
                                    <li class="dropdown-submenu dropend">
                                        <a class="dropdown-item dropdown-list-group-item dropdown-toggle" href="#">Project</a>
                                        <ul class="dropdown-menu">
                                            <li>
                                                <a class="dropdown-item" href="{{ route('admin.projects.grid') }}">Grid</a>
                                            </li>
                                            <li>
                                                <a class="dropdown-item" href="{{ route('admin.projects.index') }}">List</a>
                                            </li>

                                            <!-- Project Single -->
                                            <li class="dropdown-submenu dropend">
                                                <a class="dropdown-item dropdown-list-group-item dropdown-toggle" href="#">Single</a>
                                                <ul class="dropdown-menu">
                                                    <li>
                                                        <a class="dropdown-item" href="{{ route('admin.projects.overview') }}">Overview</a>
                                                    </li>
                                                    <li>
                                                        <a class="dropdown-item" href="{{ route('admin.projects.tasks.index') }}">Task</a>
                                                    </li>
                                                    <li>
                                                        <a class="dropdown-item" href="{{ route('admin.projects.budget') }}">Budget</a>
                                                    </li>
                                                    <li>
                                                        <a class="dropdown-item" href="{{ route('admin.projects.team') }}">Team</a>
                                                    </li>
                                                    <li>
                                                        <a class="dropdown-item" href="{{ route('admin.projects.files') }}">Files</a>
                                                    </li>
                                                    <li>
                                                        <a class="dropdown-item" href="{{ route('admin.projects.summary') }}">Summary</a>
                                                    </li>
                                                </ul>
                                            </li>

                                            <li>
                                                <a class="dropdown-item" href="{{ route('admin.projects.create') }}">Create Project</a>
                                            </li>
                                        </ul>
                                    </li>

                                    <!-- Site Settings -->
                                    <li class="dropdown-submenu dropend">
                                        <a class="dropdown-item dropdown-list-group-item dropdown-toggle" href="#">Site Setting</a>
                                        <ul class="dropdown-menu">
                                            <li>
                                                <a class="dropdown-item" href="{{ route('admin.settings.general') }}">General</a>
                                            </li>
                                            <li>
                                                <a class="dropdown-item" href="{{ asset('admin.settings.google') }}">google</a>
                                            </li>
                                            <li>
                                                <a class="dropdown-item" href="{{ asset('admin.settings.social') }}">Social</a>
                                            </li>
                                            <li>
                                                <a class="dropdown-item" href="{{ asset('admin.settings.social.login') }}">Social Login</a>
                                            </li>
                                            <li>
                                                <a class="dropdown-item" href="{{ asset('admin.settings.payment') }}">Payment</a>
                                            </li>
                                            <li>
                                                <a class="dropdown-item" href="{{ asset('admin.settings.smtp') }}">SMPT</a>
                                            </li>
                                        </ul>
                                    </li>
                                </ul>
                            </li>

                            <!-- Apps -->
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" id="navbarApps" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Apps</a>
                                <ul class="dropdown-menu dropdown-menu-arrow" aria-labelledby="navbarApps">
                                    <li>
                                        <a class="dropdown-item" href="{{ route('chat.app') }}">Chat</a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="{{ route('admin.tasks.kanban') }}">Task</a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="{{ route('mail.inbox') }}">Mail</a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="{{ route('admin.events.calendar') }}">Calendar</a>
                                    </li>
                                </ul>
                            </li>

                            <!-- Authentication -->
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" id="navbarAuthentication" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Authentication</a>
                                <ul class="dropdown-menu dropdown-menu-arrow" aria-labelledby="navbarAuthentication">
                                    <li>
                                        <a class="dropdown-item" href="{{ route('login') }}">Sign In</a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="{{ route('register') }}">Sign Up</a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="{{ route('password.request') }}">Forgot Password</a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="{{ route('admin.notification.history') }}">Notifications</a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="{{ route('error.404') }}">404 Error</a>
                                    </li>
                                </ul>
                            </li>

                            <!-- Ecommerce -->
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" id="ecommerceDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">Ecommerce</a>
                                <ul class="dropdown-menu dropdown-menu-arrow" aria-labelledby="ecommerceDropdown">
                                    <li><span class="dropdown-header">Ecommerce</span></li>
                                    <li class="dropdown-submenu dropend">
                                        <a class="dropdown-item dropdown-toggle d-flex justify-content-between" href="#">Products</a>
                                        <!-- Products -->
                                        <ul class="dropdown-menu">
                                            <li class="nav-item">
                                                <a class="dropdown-item" href="{{ route('admin.ecommerce.products.grid') }}">Grid</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="dropdown-item" href="{{ route('admin.ecommerce.products.grid.sidebar') }}">Grid Sidebar</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="dropdown-item" href="{{ route('admin.ecommerce.products.index') }}">Products</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="dropdown-item" href="{{ route('admin.ecommerce.products.single') }}">Product Single</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="dropdown-item" href="{{ route('admin.ecommerce.products.single.v2') }}">Product Single v2</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="dropdown-item" href="{{ route('admin.ecommerce.products.create') }}">Add Product</a>
                                            </li>
                                        </ul>
                                    </li>

                                    <li class="nav-item">
                                        <a class="dropdown-item" href="{{ route('admin.ecommerce.cart') }}">Shopping Cart</a>
                                    </li>

                                    <li class="nav-item">
                                        <a class="dropdown-item" href="{{ route('admin.ecommerce.checkout') }}">Checkout</a>
                                    </li>

                                    <li class="nav-item">
                                        <a class="dropdown-item" href="{{ route('admin.ecommerce.orders.index') }}">Order</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="dropdown-item" href="{{ route('admin.ecommerce.orders.show') }}">Order Single</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="dropdown-item" href="{{ route('admin.ecommerce.orders.history') }}">Order History</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="dropdown-item" href="{{ route('admin.ecommerce.orders.summary') }}">Order Summary</a>
                                    </li>

                                    <li class="nav-item">
                                        <a class="dropdown-item" href="{{ route('admin.ecommerce.customers.index') }}">Customers</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="dropdown-item" href="{{ route('admin.ecommerce.customers.show') }}">Customer Single</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="dropdown-item" href="{{ route('admin.ecommerce.customers.create') }}">Add Customer</a>
                                    </li>
                                </ul>
                            </li>

                            <!-- Layouts -->
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" id="layoutsDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">Layouts</a>
                                <ul class="dropdown-menu dropdown-menu-start" aria-labelledby="layoutsDropdown">
                                    <li><span class="dropdown-header">Layouts</span></li>

                                    <li class="nav-item">
                                        <a class="dropdown-item" href="{{ route('admin.layouts.horizontal') }}">Top</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="dropdown-item" href="{{ route('admin.layouts.compact') }}">Compact</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="dropdown-item" href="{{ route('admin.layouts.vertical') }}">Vertical</a>
                                    </li>
                                </ul>
                            </li>

                            <!-- Tables -->
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" id="navbarTables" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Tables</a>
                                <ul class="dropdown-menu dropdown-menu-arrow" aria-labelledby="navbarTables">
                                    <li>
                                        <a class="dropdown-item" href="{{ route('admin.components.tables.basic') }}">Basic</a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="{{ route('admin.components.tables.datatables') }}">Datatables</a>
                                    </li>
                                </ul>
                            </li>

                            <!-- More -->
                            <li class="nav-item dropdown">
                                <a class="nav-link" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class="fe fe-more-horizontal"></i>
                                </a>
                                <div class="dropdown-menu dropdown-menu-md" aria-labelledby="navbarDropdown">
                                    <div class="list-group">
                                        <a class="list-group-item list-group-item-action border-0" href="{{ route('docs.index') }}">
                                            <div class="d-flex align-items-center">
                                                <i class="fe fe-file-text fs-3 text-primary"></i>
                                                <div class="ms-3">
                                                    <h5 class="mb-0">Documentations</h5>
                                                    <p class="mb-0 fs-6">Browse the all documentation</p>
                                                </div>
                                            </div>
                                        </a>
                                        <a class="list-group-item list-group-item-action border-0" href="{{ route('docs.snippet.index') }}">
                                            <div class="d-flex align-items-center">
                                                <i class="bi bi-files fs-3 text-primary"></i>
                                                <div class="ms-3">
                                                    <h5 class="mb-0">Snippet</h5>
                                                    <p class="mb-0 fs-6">Bunch of Snippet</p>
                                                </div>
                                            </div>
                                        </a>
                                        <a class="list-group-item list-group-item-action border-0" href="{{ route('docs.changelog') }}">
                                            <div class="d-flex align-items-center">
                                                <i class="fe fe-layers fs-3 text-primary"></i>
                                                <div class="ms-3">
                                                    <h5 class="mb-0">
                                                        Changelog
                                                        <span class="text-primary ms-1" id="changelog"></span>
                                                    </h5>
                                                    <p class="mb-0 fs-6">See what's new</p>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </nav>

            {{ $slot }}
        </main>

        <!-- Scripts -->

        <!-- jQuery -->
        <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
        <script src="{{ asset('vendor/jquery/jquery-3.6.0.min.js') }}"></script>

        <!-- Handlerbars Js -->
        {{-- <script src="{{ asset('backend/assets/js/handlebars.js') }}"></script> --}}
        {{-- <script src="https://cdnjs.cloudflare.com/ajax/libs/notify/0.4.2/notify.min.js"></script> --}}
        
        <!-- Toastr js  -->
        <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
        {{-- <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.0.1/js/toastr.js"></script> --}}
        {{-- <script src="{{ asset('vendor/toastr/js/toastr.min.js') }}"> --}}

        <script>
            @if(Session::has('success'))
                toastr.success("{{ Session::get('success') }}")
            @endif

            @if(Session::has('info'))
                toastr.info("{{ Session::get('info') }}")
            @endif

            @if(Session::has('warning'))
                toastr.warning("{{ Session::get('info') }}")
            @endif

            @if(Session::has('danger'))
                toastr.error("{{ Session::get('danger') }}")
            @endif

            @if(Session::has('error'))
                toastr.error("{{ Session::get('danger') }}")
            @endif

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

        <!-- Libs JS -->
        <script src="{{ asset('assets/libs/@popperjs/core/dist/umd/popper.min.js') }}"></script>
        <script src="{{ asset('assets/libs/bootstrap/dist/js/bootstrap.min.js') }}"></script>
        <script src="{{ asset('assets/libs/simplebar/dist/simplebar.min.js') }}"></script>

        <!-- Theme JS -->
        <script src="{{ asset('assets/js/theme.min.js') }}"></script>
        
        @stack('scripts')
    </body>
</html>
