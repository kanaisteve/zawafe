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
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/images/favicon/favicon.png') }}" />

    <!-- darkmode js -->
    <script src="{{ asset('assets/js/vendors/darkMode.js') }}"></script>

    <!-- Libs CSS -->
    <link href="{{ asset('assets/fonts/feather/feather.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/libs/bootstrap-icons/font/bootstrap-icons.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/libs/simplebar/dist/simplebar.min.css') }}" rel="stylesheet" />

    <!-- Theme CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/theme.min.css') }}">

    <title>Course Single | Swena</title>
    @stack('styles')
</head>

<body>
    <!-- Page Content -->
    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid px-0">
            <x-swena-logo />
            <!-- Mobile view nav wrap -->
            <div class="ms-auto d-flex align-items-center order-lg-3">
                <!-- Toggle Thee -->
                <div class="dropdown">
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
                <ul class="navbar-nav navbar-right-wrap ms-2 flex-row d-none d-md-block">
                    <!-- Notifications -->
                    <li class="dropdown d-inline-block stopevent position-static">
                        <a
                            class="btn btn-light btn-icon rounded-circle indicator indicator-primary"
                            href="#"
                            role="button"
                            id="dropdownNotificationSecond"
                            data-bs-toggle="dropdown"
                            aria-haspopup="true"
                            aria-expanded="false">
                            <i class="fe fe-bell"></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end dropdown-menu-lg position-absolute mx-3 my-5" aria-labelledby="dropdownNotificationSecond">
                            <div>
                                <div class="border-bottom px-3 pb-3 d-flex justify-content-between align-items-center">
                                    <span class="h5 mb-0">Notifications</span>
                                    <a href="# ">
                                        <span class="align-middle"><i class="fe fe-settings me-1"></i></span>
                                    </a>
                                </div>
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
                                    <a href="../pages/notification-history.html" class="text-link fw-semibold">See all Notifications</a>
                                </div>
                            </div>
                        </div>
                    </li>

                    <!-- Account -->
                    <li class="dropdown ms-2 d-inline-block position-static">
                        <a class="rounded-circle" href="#" data-bs-toggle="dropdown" data-bs-display="static" aria-expanded="false">
                            <div class="avatar avatar-md avatar-indicators avatar-online">
                                <img alt="avatar" src="{{ asset('assets/images/avatar/avatar-1.jpg') }}" class="rounded-circle" />
                            </div>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end position-absolute mx-3 my-5">
                            <div class="dropdown-item">
                                <div class="d-flex">
                                    <div class="avatar avatar-md avatar-indicators avatar-online">
                                        <img alt="avatar" src="{{ asset('assets/images/avatar/avatar-1.jpg') }}" class="rounded-circle" />
                                    </div>
                                    <div class="ms-3 lh-1">
                                        <h5 class="mb-1">Kamwanya Tshilumba</h5>
                                        <p class="mb-0">ceo@swenastar.com</p>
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
                                    <a class="dropdown-item" href="../pages/student-subscriptions.html">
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

            <div>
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
            
            <!-- Collapse -->
            <div class="collapse navbar-collapse" id="navbar-default">
                <ul class="navbar-nav mt-3 mt-lg-0">
                    
                    <!-- Browse -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarBrowse" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" data-display="static">Browse</a>
                        <ul class="dropdown-menu dropdown-menu-arrow" aria-labelledby="navbarBrowse">
                            <li>
                                <a href="{{ route('event.category') }}" class="dropdown-item">Music</a>
                            </li>
                            <li>
                                <a href="{{ route('event.category') }}" class="dropdown-item">Business</a>
                            </li>
                            <li>
                                <a href="{{ route('event.category') }}" class="dropdown-item">Food & Drinks</a>
                            </li>
                            <li>
                                <a href="{{ route('event.category') }}" class="dropdown-item">Arts & Culture</a>
                            </li>
                            <li>
                                <a href="{{ route('event.category') }}" class="dropdown-item">Health & Fitness</a>
                            </li>
                            <li>
                                <a href="{{ route('event.category') }}" class="dropdown-item">Faith & Spirituality</a>
                            </li>
                            <li>
                                <a href="{{ route('event.category') }}" class="dropdown-item">Other</a>
                            </li>
                        </ul>
                    </li>
                
                    <!-- Events -->
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('event.filter.list') }}">Events</a>
                    </li>
                    
                    <!-- Pricing -->
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('compare.event.plan') }}">Pricing</a>
                    </li>
                    
                    <!-- Contact -->
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('contact') }}">Contact</a>
                    </li>
                    
                    <!-- Blog -->
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('blog.listing') }}">Blog</a>
                    </li>
                
                    <!-- Jobs -->
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('job.listing') }}">Jobs</a>
                    </li>
    
                    <!-- More -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarPages" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">More</a>
                        <ul class="dropdown-menu dropdown-menu-arrow" aria-labelledby="navbarPages">
    
                            <!-- Career -->
                            <li class="dropdown-submenu dropend">
                                <a class="dropdown-item dropdown-list-group-item dropdown-toggle" href="#">Career</a>
                                <ul class="dropdown-menu">
                                    <li>
                                        <a class="dropdown-item" href="{{ route('career.overview') }}">Overview</a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="{{ route('career.listing') }}">Listing</a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="{{ route('career.single') }}">Opening</a>
                                    </li>
                                </ul>
                            </li>
                            
                            <!-- Training Paths -->
                            <li class="dropdown-submenu dropend">
                                <a class="dropdown-item dropdown-list-group-item dropdown-toggle" href="#">Paths</a>
                                <ul class="dropdown-menu">
                                    <li>
                                        <a href="{{ route('course.path') }}" class="dropdown-item">Browse Path</a>
                                    </li>
                                    <li>
                                        <a href="{{ route('course.path.single') }}" class="dropdown-item">Path Single</a>
                                    </li>
                                </ul>
                            </li>
    
                            <!-- Trainings -->
                            <li class="dropdown-submenu dropend">
                                <a class="dropdown-item dropdown-list-group-item dropdown-toggle" href="#">Trainings</a>
                                <ul class="dropdown-menu">
                                    <li>
                                        <a class="dropdown-item" href="{{ route('course.single') }}">Training Single</a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="{{ route('course.single.v2') }}">Training Single v2</a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="{{ route('course.resume') }}">Training Resume</a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="{{ route('course.category') }}">Training Category</a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="{{ route('course.checkout') }}">Training Checkout</a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="{{ route('course.filter.list') }}">Training List/Grid</a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="{{ route('course.add') }}">Add New Training</a>
                                    </li>
                                </ul>
                            </li>
    
                            <!-- Portifolio -->
                            <li class="dropdown-submenu dropend">
                                <a class="dropdown-item dropdown-list-group-item dropdown-toggle" href="#">Portfolio</a>
                                <ul class="dropdown-menu">
                                    <li>
                                        <a class="dropdown-item" href="{{ route('portfolio') }}">List</a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="{{ route('portfolio.single') }}">Single</a>
                                    </li>
                                </ul>
                            </li>
    
                            <!-- Specialty -->
                            <li class="dropdown-submenu dropend">
                                <a class="dropdown-item dropdown-list-group-item dropdown-toggle" href="#">Specialty</a>
                                <ul class="dropdown-menu">
                                    <li>
                                        <a class="dropdown-item" href="{{ route('coming.soon') }}">Coming Soon</a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="{{ route('error.404') }}">Error 404</a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="{{ route('maintenance.mode') }}">Maintenance Mode</a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="{{ route('terms.and.conditions') }}">Terms & Conditions</a>
                                    </li>
                                </ul>
                            </li>
    
    
                            <li>
                                <hr class="mx-3" />
                            </li>
    
                            <li>
                                <a class="dropdown-item" href="{{ route('about') }}">About</a>
                            </li>
                            <li class="dropdown-submenu dropend">
                                <a class="dropdown-item dropdown-list-group-item dropdown-toggle" href="#">Help Center</a>
                                <ul class="dropdown-menu">
                                    <li>
                                        <a class="dropdown-item" href="{{ route('help.center') }}">Help Center</a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="{{ route('help.center.faq') }}">FAQ's</a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="{{ route('help.center.guide') }}">Guide</a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="{{ route('help.center.guide.single') }}">Guide Single</a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="{{ route('help.center.support') }}">Support</a>
                                    </li>
                                </ul>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('event.pricing') }}">Pricing</a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('compare.event.plan') }}">Compare Plan</a>
                            </li>
                        </ul>
                    </li>

                    <!-- Accounts -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarAccount" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Accounts</a>
                        <ul class="dropdown-menu dropdown-menu-arrow" aria-labelledby="navbarAccount">
                            <li>
                                <h4 class="dropdown-header">Accounts</h4>
                            </li>

                            <!-- Instructor Links -->
                            <li class="dropdown-submenu dropend">
                                <a class="dropdown-item dropdown-list-group-item dropdown-toggle" href="#">Instructor</a>
                                <ul class="dropdown-menu">
                                    <li class="text-wrap">
                                        <h5 class="dropdown-header text-dark">Instructor</h5>
                                        <p class="dropdown-text mb-0">Instructor dashboard for manage courses and earning.</p>
                                    </li>
                                    <li>
                                        <hr class="mx-3" />
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="{{ route('instructor.dashboard') }}">Dashboard</a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="{{ route('instructor.profile') }}">Profile</a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="{{ route('instructor.courses.index') }}">My Courses</a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="{{ route('instructor.orders.index') }}">Orders</a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="{{ route('instructor.reveiws.index') }}">Reviews</a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="{{ route('instructor.students.index') }}">Students</a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="{{ route('instructor.payouts.index') }}">Payouts</a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="{{ route('instructor.earnings.index') }}">Earning</a>
                                    </li>
                                    <li class="dropdown-submenu dropend">
                                        <a class="dropdown-item dropdown-list-group-item dropdown-toggle" href="#">
                                            Quiz
                                            <span class="badge bg-primary ms-1">New</span>
                                        </a>
                                        <ul class="dropdown-menu">
                                            <li>
                                                <a class="dropdown-item" href="{{ route('instructor.quiz.index') }}">Quiz</a>
                                            </li>
                                            <li>
                                                <a class="dropdown-item" href="{{ route('instructor.quiz.show') }}">Single</a>
                                            </li>
                                            <li>
                                                <a class="dropdown-item" href="{{ route('instructor.quiz.result') }}">Result</a>
                                            </li>
                                        </ul>
                                    </li>
                                </ul>
                            </li>

                            <!-- Student Links -->
                            <li class="dropdown-submenu dropend">
                                <a class="dropdown-item dropdown-list-group-item dropdown-toggle" href="#">Students</a>
                                <ul class="dropdown-menu">
                                    <li class="text-wrap">
                                        <h5 class="dropdown-header text-dark">Students</h5>
                                        <p class="dropdown-text mb-0">Students dashboard to manage your courses and subscriptions.</p>
                                    </li>
                                    <li>
                                        <hr class="mx-3" />
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="{{ route('student.dashboard') }}">Dashboard</a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="{{ route('subscriptions') }}">Subscriptions</a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="{{ route('payment.methods') }}">Payments</a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="{{ route('billing.info') }}">Billing Info</a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="{{ route('student.invoices') }}">Invoice</a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="{{ route('student.invoices.show') }}">Invoice Details</a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="{{ route('student.dashboard') }}">Bookmarked</a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="{{ route('student.dashboard') }}">My Path</a>
                                    </li>
                                    <li class="dropdown-submenu dropend">
                                        <a class="dropdown-item dropdown-list-group-item dropdown-toggle" href="#">
                                            Quiz
                                            <span class="badge bg-primary ms-1">New</span>
                                        </a>
                                        <ul class="dropdown-menu">
                                            <li>
                                                <a class="dropdown-item" href="{{ route('student.quiz.index') }}">Quiz</a>
                                            </li>
                                            <li>
                                                <a class="dropdown-item" href="{{ route('student.quiz.attempt') }}">Attempt</a>
                                            </li>
                                            <li>
                                                <a class="dropdown-item" href="{{ route('student.quiz.start') }}">Start</a>
                                            </li>
                                            <li>
                                                <a class="dropdown-item" href="{{ route('student.quiz.result') }}">Result</a>
                                            </li>
                                        </ul>
                                    </li>
                                </ul>
                            </li>

                            <!-- Admin Links -->
                            <li class="dropdown-submenu dropend">
                                <a class="dropdown-item dropdown-list-group-item dropdown-toggle" href="#">Admin</a>
                                <ul class="dropdown-menu">
                                    <li class="text-wrap">
                                        <h5 class="dropdown-header text-dark">Master Admin</h5>
                                        <p class="dropdown-text mb-0">Master admin dashboard to manage courses, user, site setting , and work with amazing apps.</p>
                                    </li>
                                    <li>
                                        <hr class="mx-3" />
                                    </li>
                                    <li class="px-3 d-grid">
                                        <a href="{{ route('admin.dashboard') }}" class="btn btn-sm btn-primary">Go to Dashboard</a>
                                    </li>
                                </ul>
                            </li>
                            <li>
                                <hr class="mx-3" />
                            </li>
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
                                <a class="dropdown-item" href="{{ route('profile.edit') }}">Edit Profile</a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('security.setttings') }}">Security</a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('social.profile') }}">Social Profiles</a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('notifications.setttings') }}">Notifications</a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('profile.privacy') }}">Privacy Settings</a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('profile.delete') }}">Delete Profile</a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('linked.accounts.setttings') }}">Linked Accounts</a>
                            </li>
                        </ul>
                    </li>

                    <!-- Documentations -->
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
                <form class="mt-3 mt-lg-0 ms-lg-3 d-flex align-items-center">
                    <span class="position-absolute ps-3 search-icon">
                        <i class="fe fe-search"></i>
                    </span>
                    <label for="search" class="visually-hidden"></label>
                    <input type="search" id="search" class="form-control ps-6" placeholder="Search Events" />
                </form>
            </div>
        </div>
    </nav>

    <main>
        {{ $slot }}
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row align-items-center g-0 border-top py-2">
                <!-- Desc -->
                <div class="col-md-6 col-12 text-center text-md-start">
                    <span>
                        ©
                        <span id="copyright">
                            <script>
                                document.getElementById("copyright").appendChild(document.createTextNode(new Date().getFullYear()));
                            </script>
                        </span>
                        Swena Star. All Rights Reserved.
                    </span>
                </div>
                <!-- Links -->
                <div class="col-12 col-md-6">
                    <nav class="nav nav-footer justify-content-center justify-content-md-end">
                        <a class="nav-link active ps-0" href="#!">Privacy</a>
                        <a class="nav-link" href="#!">Terms</a>
                        <a class="nav-link" href="#!">Feedback</a>
                        <a class="nav-link" href="#!">Support</a>
                    </nav>
                </div>
            </div>
        </div>
    </footer>


    <!-- Scroll top -->
    <div class="btn-scroll-top">
        <svg class="progress-square svg-content" width="100%" height="100%" viewBox="0 0 40 40">
            <path d="M8 1H32C35.866 1 39 4.13401 39 8V32C39 35.866 35.866 39 32 39H8C4.13401 39 1 35.866 1 32V8C1 4.13401 4.13401 1 8 1Z" />
        </svg>
    </div>

    <!-- Scripts -->
    <!-- Libs JS -->
    <script src="{{ asset('assets/libs/@popperjs/core/dist/umd/popper.min.js') }}"></script>
    <script src="{{ asset('assets/libs/bootstrap/dist/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('assets/libs/simplebar/dist/simplebar.min.js') }}"></script>

    <!-- Theme JS -->
    <script src="{{ asset('assets/js/theme.min.js') }}"></script>
    @stack('scripts')
</body>

</html>