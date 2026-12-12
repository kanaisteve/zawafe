<!doctype html>
<html lang="en">
    <head>
        <!-- Required meta tags -->
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <meta name="description" content="" />
        <meta name="keywords" content="" />
        <meta name="author" content="Codescandy" />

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

        <title>Request Access | LuWSI</title>
        @stack('styles')
    </head>

    <body class="bg-white">
        <!-- Navbar -->
        <!-- navbar login -->
        <nav class="navbar navbar-expand-lg shadow-none">
            <div class="container px-0">
                <x-luwsi-logo :width="50" />
                <div class="d-flex align-items-center order-lg-3">
                    <div class="d-flex align-items-center">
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
                        <div class="d-none d-md-block me-2">
                            <a href="{{ route('course.pricing') }}" class="btn btn-primary">Buy Now</a>
                        </div>
                    </div>
                    <div>
                        <button
                            class="navbar-toggler collapsed"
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
                </div>
                <!-- Button -->

                <!-- Collapse -->
                <div class="collapse navbar-collapse" id="navbar-default">
                    <ul class="navbar-nav ">
                        <!-- Landings -->
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="navbarLanding" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Landings</a>
                            <ul class="dropdown-menu" aria-labelledby="navbarLanding">
                                <li>
                                    <h4 class="dropdown-header">Landings</h4>
                                </li>

                                <li>
                                    <a href="{{ route('landing.education') }}" class="dropdown-item justify-content-between">Education</a>
                                </li>

                                <li>
                                    <a href="{{ route('landing.academy') }}" class="dropdown-item justify-content-between">Home Academy</a>
                                </li>
                                
                                <li>
                                    <a href="{{ route('landing.courses') }}" class="dropdown-item">Courses</a>
                                </li>
                                
                                <li>
                                    <a href="{{ route('landing.lead.course') }}" class="dropdown-item">Lead Course</a>
                                </li>
                                
                                <li>
                                    <a href="{{ route('landing.request.access') }}" class="dropdown-item">Request Access</a>
                                </li>

                                <li>
                                    <a href="{{ route('landing.saas') }}" class="dropdown-item">SaaS</a>
                                </li>

                                <li>
                                    <a href="{{ route('jobs.home') }}" class="dropdown-item justify-content-between">Job Listing</a>
                                </li>
                            </ul>
                        </li>

                        <!-- Pages -->
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="navbarPages" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Pages</a>
                            <ul class="dropdown-menu dropdown-menu-arrow" aria-labelledby="navbarPages">
                                <!-- Events -->
                                <li class="dropdown-submenu dropend">
                                    <a class="dropdown-item dropdown-list-group-item dropdown-toggle" href="#">Events</a>
                                    <ul class="dropdown-menu">
                                        <li>
                                            <a class="dropdown-item" href="{{ route('event.single') }}">Event Single</a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item" href="{{ route('event.single.v2') }}">Event Single v2</a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item" href="{{ route('event.resume') }}">Event Resume</a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item" href="{{ route('event.category') }}">Event Category</a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item" href="{{ route('event.checkout') }}">Event Checkout</a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item" href="{{ route('event.filter.list') }}">Event List/Grid</a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item" href="{{ route('event.add') }}">Add New Event</a>
                                        </li>
                                    </ul>
                                </li>

                                <!-- Courses -->
                                <li class="dropdown-submenu dropend">
                                    <a class="dropdown-item dropdown-list-group-item dropdown-toggle" href="#">Courses</a>
                                    <ul class="dropdown-menu">
                                        <li>
                                            <a class="dropdown-item" href="{{ route('course.single') }}">Course Single</a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item" href="{{ route('course.single.v2') }}">Course Single v2</a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item" href="{{ route('course.resume') }}">Course Resume</a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item" href="{{ route('course.category') }}">Course Category</a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item" href="{{ route('course.checkout') }}">Course Checkout</a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item" href="{{ route('course.filter.list') }}">Course List/Grid</a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item" href="{{ route('course.add') }}">Add New Course</a>
                                        </li>
                                    </ul>
                                </li>

                                <!-- Paths -->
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

                                <!-- Blog -->
                                <li class="dropdown-submenu dropend">
                                    <a class="dropdown-item dropdown-list-group-item dropdown-toggle" href="#">Blog</a>
                                    <ul class="dropdown-menu">
                                        <li>
                                            <a class="dropdown-item" href="{{ route('blog.listing') }}">Listing</a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item" href="{{ route('blog.single') }}">Article</a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item" href="{{ route('blog.category') }}">Category</a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item" href="{{ route('blog') }}">Sidebar</a>
                                        </li>
                                    </ul>
                                </li>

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

                                <!-- Job -->
                                <li class="dropdown-submenu dropend">
                                    <a class="dropdown-item dropdown-list-group-item dropdown-toggle" href="#">Job</a>
                                    <ul class="dropdown-menu">
                                        <li>
                                            <a class="dropdown-item" href="{{ route('jobs.home') }}">Home</a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item" href="{{ route('job.listing') }}">List</a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item" href="{{ route('job.grid') }}">Grid</a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item" href="{{ route('job.single') }}">Single</a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item" href="{{ route('company.listing') }}">Company List</a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item" href="{{ route('company.single') }}">Company Single</a>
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

                                <!-- Help Center -->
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
                                    <a class="dropdown-item" href="{{ route('course.pricing') }}">Pricing</a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('compare.course.plan') }}">Compare Plan</a>
                                </li>

                                <li>
                                    <a class="dropdown-item" href="{{ route('contact') }}">Contact</a>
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

                                <!-- Instructor Pages -->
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

                                <!-- Student Pages -->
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

                                <!-- Admin -->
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

                        <!-- Documentation -->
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

        <main>
            {{ $slot }}
        </main>

        <!-- footer -->
        <footer class="py-lg-8 py-5">
            <div class="container">
                <div class="row  justify-content-center text-center  ">
                    <div class="col-12 col-md-12 col-xl-8 px-0 ">
                        <nav class="nav nav-footer justify-content-center">
                            <a class="nav-link" href="{{ route('about') }}">About </a>
                            <a class="nav-link" href="{{ route('blog') }}">Blog </a>
                            <a class="nav-link" href="{{ route('career.overview') }}">Send feedback</a>
                            <a class="nav-link" href="{{ route('terms.and.conditions') }}">Terms & Conditions</a>
                            <a class="nav-link" href="{{ route('help.center') }}">Get Support</a>
                        </nav>
                    </div>

                    <!-- Desc -->
                    <div class="col-lg-8 col-md-12 col-12">
                        <div class="my-6">
                            <!--Facebook-->
                            <a href="#" class=" me-4">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-facebook" viewBox="0 0 16 16">
                                    <path d="M16 8.049c0-4.446-3.582-8.05-8-8.05C3.58 0-.002 3.603-.002 8.05c0 4.017 2.926 7.347 6.75 7.951v-5.625h-2.03V8.05H6.75V6.275c0-2.017 1.195-3.131 3.022-3.131.876 0 1.791.157 1.791.157v1.98h-1.009c-.993 0-1.303.621-1.303 1.258v1.51h2.218l-.354 2.326H9.25V16c3.824-.604 6.75-3.934 6.75-7.951z"/>
                                </svg>
                            </a>
                            <!--Twitter-->
                            <a href="#" class=" me-4">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-twitter" viewBox="0 0 16 16">
                                    <path d="M5.026 15c6.038 0 9.341-5.003 9.341-9.334 0-.14 0-.282-.006-.422A6.685 6.685 0 0 0 16 3.542a6.658 6.658 0 0 1-1.889.518 3.301 3.301 0 0 0 1.447-1.817 6.533 6.533 0 0 1-2.087.793A3.286 3.286 0 0 0 7.875 6.03a9.325 9.325 0 0 1-6.767-3.429 3.289 3.289 0 0 0 1.018 4.382A3.323 3.323 0 0 1 .64 6.575v.045a3.288 3.288 0 0 0 2.632 3.218 3.203 3.203 0 0 1-.865.115 3.23 3.23 0 0 1-.614-.057 3.283 3.283 0 0 0 3.067 2.277A6.588 6.588 0 0 1 .78 13.58a6.32 6.32 0 0 1-.78-.045A9.344 9.344 0 0 0 5.026 15z"/>
                                </svg>
                            </a>
                            <!--LinkedIn-->
                            <a href="#" class=" me-4">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-linkedin" viewBox="0 0 16 16">
                                    <path d="M0 1.146C0 .513.526 0 1.175 0h13.65C15.474 0 16 .513 16 1.146v13.708c0 .633-.526 1.146-1.175 1.146H1.175C.526 16 0 15.487 0 14.854V1.146zm4.943 12.248V6.169H2.542v7.225h2.401zm-1.2-8.212c.837 0 1.358-.554 1.358-1.248-.015-.709-.52-1.248-1.342-1.248-.822 0-1.359.54-1.359 1.248 0 .694.521 1.248 1.327 1.248h.016zm4.908 8.212V9.359c0-.216.016-.432.08-.586.173-.431.568-.878 1.232-.878.869 0 1.216.662 1.216 1.634v3.865h2.401V9.25c0-2.22-1.184-3.252-2.764-3.252-1.274 0-1.845.7-2.165 1.193v.025h-.016a5.54 5.54 0 0 1 .016-.025V6.169h-2.4c.03.678 0 7.225 0 7.225h2.4z"/>
                                </svg>
                            </a>
                            <!--GitHub-->
                            <a href="#" class=" me-4">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-instagram" viewBox="0 0 16 16">
                                    <path d="M8 0C5.829 0 5.556.01 4.703.048 3.85.088 3.269.222 2.76.42a3.917 3.917 0 0 0-1.417.923A3.927 3.927 0 0 0 .42 2.76C.222 3.268.087 3.85.048 4.7.01 5.555 0 5.827 0 8.001c0 2.172.01 2.444.048 3.297.04.852.174 1.433.372 1.942.205.526.478.972.923 1.417.444.445.89.719 1.416.923.51.198 1.09.333 1.942.372C5.555 15.99 5.827 16 8 16s2.444-.01 3.298-.048c.851-.04 1.434-.174 1.943-.372a3.916 3.916 0 0 0 1.416-.923c.445-.445.718-.891.923-1.417.197-.509.332-1.09.372-1.942C15.99 10.445 16 10.173 16 8s-.01-2.445-.048-3.299c-.04-.851-.175-1.433-.372-1.941a3.926 3.926 0 0 0-.923-1.417A3.911 3.911 0 0 0 13.24.42c-.51-.198-1.092-.333-1.943-.372C10.443.01 10.172 0 7.998 0h.003zm-.717 1.442h.718c2.136 0 2.389.007 3.232.046.78.035 1.204.166 1.486.275.373.145.64.319.92.599.28.28.453.546.598.92.11.281.24.705.275 1.485.039.843.047 1.096.047 3.231s-.008 2.389-.047 3.232c-.035.78-.166 1.203-.275 1.485a2.47 2.47 0 0 1-.599.919c-.28.28-.546.453-.92.598-.28.11-.704.24-1.485.276-.843.038-1.096.047-3.232.047s-2.39-.009-3.233-.047c-.78-.036-1.203-.166-1.485-.276a2.478 2.478 0 0 1-.92-.598 2.48 2.48 0 0 1-.6-.92c-.109-.281-.24-.705-.275-1.485-.038-.843-.046-1.096-.046-3.233 0-2.136.008-2.388.046-3.231.036-.78.166-1.204.276-1.486.145-.373.319-.64.599-.92.28-.28.546-.453.92-.598.282-.11.705-.24 1.485-.276.738-.034 1.024-.044 2.515-.045v.002zm4.988 1.328a.96.96 0 1 0 0 1.92.96.96 0 0 0 0-1.92zm-4.27 1.122a4.109 4.109 0 1 0 0 8.217 4.109 4.109 0 0 0 0-8.217zm0 1.441a2.667 2.667 0 1 1 0 5.334 2.667 2.667 0 0 1 0-5.334z"/>
                                </svg>
                            </a>
                            <!--GitHub-->
                            <a href="#">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-twitch" viewBox="0 0 16 16">
                                    <path d="M3.857 0 1 2.857v10.286h3.429V16l2.857-2.857H9.57L14.714 8V0H3.857zm9.714 7.429-2.285 2.285H9l-2 2v-2H4.429V1.143h9.142v6.286z"/>
                                    <path d="M11.857 3.143h-1.143V6.57h1.143V3.143zm-3.143 0H7.571V6.57h1.143V3.143z"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                    
                    <div class="col-lg-8 col-md-12 col-12">
                        <span>© <span id="copyright3">
                            <script>document.getElementById('copyright3').appendChild(document.createTextNode(new Date().getFullYear()))</script>
                        </span> LuWSI. All Rights Reserved</span>
                    </div>

                    <!-- Links -->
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
