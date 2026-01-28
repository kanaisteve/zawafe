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
    <link rel="stylesheet" href="{{ asset('assets/css/theme.min.css') }}" />

    <title>ZAWAFE Academy</title>
    @stack('styles')
  </head>

  <body class="bg-white">
    <!-- Page content -->
    <nav class="navbar navbar-expand-lg">
      <div class="container-fluid px-0">
        <div class="d-flex">
          <x-zawafe-logo />
          <div class="dropdown d-none d-md-block">
            <button class="btn btn-light-primary text-primary" type="button" id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false">
              <i class="fe fe-list me-2 align-middle"></i>
              Category
            </button>
            <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
              <li>
                <a href="{{ route('course.category') }}" class="dropdown-item">Workshop</a>
              </li>
              <li>
                <a href="{{ route('course.category') }}" class="dropdown-item">Webinar</a>
              </li>
              <li>
                <a href="{{ route('course.category') }}" class="dropdown-item">Field Trip</a>
              </li>
              <li>
                <a href="{{ route('course.category') }}" class="dropdown-item">Forum</a>
              </li>
            </ul>
          </div>
        </div>

        <div class="order-lg-3">
          <div class="d-flex align-items-center">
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
            <a href="#" class="btn btn-icon btn-light rounded-circle d-none d-md-inline-flex ms-2"><i class="fe fe-shopping-cart align-middle"></i></a>
            <a href="{{ route('login') }}" class="btn btn-outline-primary ms-2 d-none d-lg-block">Login</a>
            <a href="{{ route('register') }}" class="btn btn-primary ms-2 d-none d-lg-block">Register</a>
            <!-- Button -->
            <button
              class="navbar-toggler collapsed ms-2 ms-lg-0"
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

        <!-- Collapse -->
        <div class="collapse navbar-collapse" id="navbar-default">
          <ul class="navbar-nav mx-auto">

            <!-- Landings -->
            {{-- <li class="nav-item dropdown">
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
                  <a href="{{ route('landing.events') }}" class="dropdown-item">Events</a>
                </li>
                <li>
                  <a href="{{ route('landing.lead.event') }}" class="dropdown-item">Lead Event</a>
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
            </li> --}}

            <!-- Events -->
            <li class="nav-item">
              <a class="nav-link" href="{{ route('event.filter.list') }}">Events</a>
            </li>

            <!-- About -->
            <li class="nav-item">
                <a class="nav-link" href="{{ route('about') }}">About</a>
            </li>

            <!-- Our Partners -->
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" id="navbarPages" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Our Partners</a>
                <ul class="dropdown-menu dropdown-menu-arrow dropdown-menu-end" aria-labelledby="navbarPages">
                    <li>
                        <a class="dropdown-item" href="{{ route('company.listing') }}">Partner List</a>
                    </li>
                    <li class="dropdown-submenu dropend">
                        <a class="dropdown-item dropdown-list-group-item dropdown-toggle" href="{{ route('company.single') }}">Partner Single</a>
                        <ul class="dropdown-menu">
                            <li>
                                <a class="dropdown-item" href="{{ route('company.about') }}">About</a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('company.reviews') }}">Reviews</a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('company.jobs') }}">Jobs</a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('company.benefits') }}">Benefits</a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('company.photos') }}">Photos</a>
                            </li>
                        </ul>
                    </li>
                    {{-- <li>
                        <a class="dropdown-item" href="{{ route('company.post.job') }}">Post A Job</a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="{{ route('upload.resume') }}">Upload Resume</a>
                    </li> --}}
                </ul>
            </li>
    
            <!-- Our Projects -->
            <li class="nav-item">
                <a class="nav-link" href="{{ route('contact') }}">Our Projects</a>
            </li>
    
            <!-- Downloads -->
            <li class="nav-item">
                <a class="nav-link" href="{{ route('contact') }}">Downloads</a>
            </li>
    
            <!-- Get Involved -->
            <li class="nav-item">
                <a class="nav-link" href="{{ route('contact') }}">Get Involved</a>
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
                      <a href="{{ route('course.path') }}" class="dropdown-item">Path Single</a>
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

                <!-- Portfolio -->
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
              <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Accounts</a>
              <ul class="dropdown-menu dropdown-menu-arrow">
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
                  <a class="dropdown-item" href="{{ route('login') }}">Login</a>
                </li>
                <li>
                  <a class="dropdown-item" href="{{ route('register') }}">Register</a>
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

            <!-- Mega Menue -->
            {{-- <li class="nav-item dropdown dropdown-fullwidth">
              <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Mega Menu</a>
              <div class="dropdown-menu dropdown-menu-md">
                <div class="px-4 pt-2 pb-2">
                  <div class="row">
                    <div class="col-12">
                      <div class="lh-1 mb-5">
                        <h3 class="mb-1">Earn a Degree</h3>
                        <p>Breakthrough pricing on 100% online degrees designed to fit into your life.</p>
                      </div>
                    </div>
                    <div class="col-lg-4 col-12">
                      <div class="border-bottom pb-2 mb-3">
                        <h5 class="mb-0">Degrees</h5>
                      </div>
                      <div>
                        <a href="#">
                          <div class="d-flex mb-3">
                            <img src="../../assets/images/png/degree-1.png" alt="" />
                            <div class="ms-2">
                              <small class="text-body">University of Michigan</small>
                              <h6 class="mb-0">Master of Applied Data Science</h6>
                            </div>
                          </div>
                        </a>
                        <a href="#">
                          <div class="d-flex mb-3">
                            <img src="../../assets/images/png/degree-2.png" alt="" />
                            <div class="ms-2">
                              <small class="text-body">A&B College 1980</small>
                              <h6 class="mb-0">MBA in Business Analytics</h6>
                            </div>
                          </div>
                        </a>
                        <a href="#">
                          <div class="d-flex mb-3">
                            <img src="../../assets/images/png/degree-3.png" alt="" />
                            <div class="ms-2">
                              <small class="text-body">Imperial College London</small>
                              <h6 class="mb-0">Master of Science in Machine</h6>
                            </div>
                          </div>
                        </a>
                        <a href="#">
                          <div class="d-flex mb-3">
                            <img src="../../assets/images/png/degree-4.png" alt="" />
                            <div class="ms-2">
                              <small class="text-body">University of Colorado</small>
                              <h6 class="mb-0">Master of Computer Science</h6>
                            </div>
                          </div>
                        </a>
                        <div class="mt-4">
                          <a href="#" class="btn btn-outline-primary btn-sm">View all degree</a>
                        </div>
                      </div>
                    </div>
                    <div class="col-lg-4 col-12 mt-4 mt-lg-0">
                      <div class="border-bottom pb-2 mb-3">
                        <h5 class="mb-0">Certificate Programs</h5>
                      </div>
                      <div>
                        <a href="#">
                          <div class="d-flex mb-3">
                            <img src="../../assets/images/png/google.png" alt="" />
                            <div class="ms-2">
                              <small class="text-body">No Prerequisites</small>
                              <h6 class="mb-0">Google Data Analytics</h6>
                            </div>
                          </div>
                        </a>
                        <a href="#">
                          <div class="d-flex mb-3">
                            <img src="../../assets/images/png/IBM.png" alt="" />
                            <div class="ms-2">
                              <small class="text-body">No Prerequisites</small>
                              <h6 class="mb-0">IBM Data Science</h6>
                            </div>
                          </div>
                        </a>
                        <a href="#">
                          <div class="d-flex mb-3">
                            <img src="../../assets/images/png/microsoft.png" alt="" />
                            <div class="ms-2">
                              <small class="text-body">Expert Feedback</small>
                              <h6 class="mb-0">Machine Leaning for Analytics</h6>
                            </div>
                          </div>
                        </a>
                        <a href="#">
                          <div class="d-flex mb-3">
                            <img src="../../assets/images/png/tensorflow.png" alt="" />
                            <div class="ms-2">
                              <small class="text-body">Certification Prerequisites</small>
                              <h6 class="mb-0">TensorFlow Developer Certificate</h6>
                            </div>
                          </div>
                        </a>
                        <a href="#">
                          <div class="d-flex mb-3">
                            <img src="../../assets/images/png/meta.png" alt="" />
                            <div class="ms-2">
                              <small class="text-body">University of Colorado</small>
                              <h6 class="mb-0">Meta Marketing Analytics</h6>
                            </div>
                          </div>
                        </a>
                        <div class="mt-4">
                          <a href="#" class="btn btn-outline-primary btn-sm">View all Certificates</a>
                        </div>
                      </div>
                    </div>
                    <div class="col-lg-4 col-12 mt-4 mt-lg-0">
                      <div class="border-bottom pb-2 mb-3">
                        <h5 class="mb-0">Popular Skills</h5>
                      </div>
                      <div>
                        <ul class="nav flex-column">
                          <li class="nav-item">
                            <a href="#" class="nav-link">Python</a>
                          </li>
                          <li class="nav-item">
                            <a href="#" class="nav-link">SQL</a>
                          </li>
                          <li class="nav-item">
                            <a href="#" class="nav-link">Microsoft Excel</a>
                          </li>
                          <li class="nav-item">
                            <a href="#" class="nav-link">Machine Learning</a>
                          </li>
                          <li class="nav-item">
                            <a href="#" class="nav-link">Data Science</a>
                          </li>
                          <li class="nav-item">
                            <a href="#" class="nav-link">Data Analytics</a>
                          </li>
                          <li class="nav-item">
                            <a href="#" class="nav-link">Power BI</a>
                          </li>
                          <li class="nav-item">
                            <a href="#" class="nav-link">Artificial Intelligence</a>
                          </li>
                        </ul>

                        <div class="mt-4">
                          <a href="#" class="btn btn-outline-primary btn-sm">View all Skills</a>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </li> --}}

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

      <!-- Page Content -->
      <section class="hero-wallpaper">
          <div class="container">
              <!-- Hero Section -->
              {{-- <div class="row align-items-center g-0">
                  <div class="col-xl-5 col-lg-6 col-md-12">
                      <div class="py-7 py-lg-0">
                          <h1 class="hero-text-white display-4 fw-bold">Swena Star</h1>
                          <p class="text-white-50 mb-4 lead">An event management platform to manage your ticket sales and automate your event management operaions</p>
                          <a href="{{ route('event.filter.list') }}" class="btn btn-primary">Browse Events</a>
                          <a href="{{ route('login') }}" class="btn btn-white">Create Event</a>
                      </div>
                  </div>
                  <div class="col-xl-7 col-lg-6 col-md-12 text-lg-end text-center">
                      <img src="assets/images/hero/bg-img.jpg" height="450" alt="heroimg"  />
                  </div>
              </div> --}}
          </div>
      </section>
  
      <section class="bg-white py-4 shadow-sm">
          <div class="container">
              <div class="row align-items-center g-0">
                  <!-- Features -->
                  <div class="col-xl-4 col-lg-4 col-md-6 mb-lg-0 mb-4">
                      <div class="d-flex align-items-center">
                          <span class="icon-shape icon-lg bg-light-primary rounded-circle text-center text-dark-primary fs-4">
                              <i class="fe fe-video"></i>
                          </span>
                          <div class="ms-3">
                              <h4 class="mb-0 fw-semibold">Water Security Knowledgebase</h4>
                              {{-- <p class="mb-0">Enjoy a variety of fresh topics</p> --}}
                          </div>
                      </div>
                  </div>
                  <!-- Features -->
                  <div class="col-xl-4 col-lg-4 col-md-6 mb-lg-0 mb-4">
                      <div class="d-flex align-items-center">
                          <span class="icon-shape icon-lg bg-light-primary rounded-circle text-center text-dark-primary fs-4">
                              <i class="fe fe-users"></i>
                          </span>
                          <div class="ms-3">
                              <h4 class="mb-0 fw-semibold">Strengthening Collaboration</h4>
                              {{-- <p class="mb-0">Find the right instructor for you</p> --}}
                          </div>
                      </div>
                  </div>
                  <!-- Features -->
                  <div class="col-xl-4 col-lg-4 col-md-12">
                      <div class="d-flex align-items-center">
                          <span class="icon-shape icon-lg bg-light-primary rounded-circle text-center fs-4">
                              <i class="fe fe-clock"></i>
                          </span>
                          <div class="ms-3">
                              <h4 class="mb-0 fw-semibold">Inpsiring Change</h4>
                              {{-- <p class="mb-0">Learn on your schedule</p> --}}
                          </div>
                      </div>
                  </div>
              </div>
          </div>
      </section>

      <!-- stats section -->
      <section class="pb-8">
        <div class="container mb-lg-8">
          <!-- row -->
          <div class="row">
            <div class="col-md-6 col-lg-3 border-top-md border-bottom border-end-md">
              <!-- text -->
              <div class="py-7 text-center">
                <div class="mb-3">
                  <i class="fe fe-award fs-2 text-info"></i>
                </div>
                <div class="lh-1">
                  <h2 class="mb-1">316,000+</h2>
                  <span>Qualified Instructor</span>
                </div>
              </div>
            </div>
            <div class="col-md-6 col-lg-3 border-top-md border-bottom border-end-lg">
              <!-- icon -->
              <div class="py-7 text-center">
                <div class="mb-3">
                  <i class="fe fe-users fs-2 text-warning"></i>
                </div>
                <!-- text -->
                <div class="lh-1">
                  <h2 class="mb-1">1.8 Billion+</h2>
                  <span>Course enrolments</span>
                </div>
              </div>
            </div>
            <div class="col-md-6 col-lg-3 border-top-lg border-bottom border-end-md">
              <!-- icon -->
              <div class="py-7 text-center">
                <div class="mb-3">
                  <i class="fe fe-tv fs-2 text-primary"></i>
                </div>
                <!-- text -->
                <div class="lh-1">
                  <h2 class="mb-1">41,000+</h2>
                  <span>Courses in 42 languages</span>
                </div>
              </div>
            </div>
            <div class="col-md-6 col-lg-3 border-top-lg border-bottom">
              <!-- icon -->
              <div class="py-7 text-center">
                <div class="mb-3">
                  <i class="fe fe-film fs-2 text-success"></i>
                </div>
                <!-- text -->
                <div class="lh-1">
                  <h2 class="mb-1">179,000+</h2>
                  <span>Online Videos</span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- most popular courses -->
      <section>
        <div class="container mb-lg-8">
          <div class="row">
            <!-- col -->
            <div class="col-12">
              <div class="mb-6">
                <h2 class="mb-1 h1">Most Popular Courses</h2>
                <p>These are the most popular courses among Geeks Courses learners worldwide in year 2022</p>
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-md-12">
              <!-- Nav tab -->
              <ul class="nav nav-lb-tab mb-6 bg-gray-200 px-5 rounded-3" id="pills-tab" role="tablist">
                <!-- nav item -->
                <li class="nav-item ms-0" role="presentation">
                  <a class="nav-link active" id="pills-development-tab" data-bs-toggle="pill" href="#pills-development" role="tab" aria-controls="pills-development" aria-selected="true">
                    Development
                  </a>
                </li>
                <!-- nav item -->
                <li class="nav-item" role="presentation">
                  <a class="nav-link" id="pills-design-tab" data-bs-toggle="pill" href="#pills-design" role="tab" aria-controls="pills-design" aria-selected="false">Design</a>
                </li>
                <!-- nav item -->
                <li class="nav-item" role="presentation">
                  <a class="nav-link" id="pills-marketing-tab" data-bs-toggle="pill" href="#pills-marketing" role="tab" aria-controls="pills-marketing" aria-selected="false">Marketing</a>
                </li>
                <!-- nav item -->
                <li class="nav-item" role="presentation">
                  <a class="nav-link" id="pills-business-tab" data-bs-toggle="pill" href="#pills-business" role="tab" aria-controls="pills-business" aria-selected="false">Business</a>
                </li>
                <!-- nav item -->
                <li class="nav-item" role="presentation">
                  <a class="nav-link" id="pills-health-tab" data-bs-toggle="pill" href="#pills-health" role="tab" aria-controls="pills-health" aria-selected="false">Health</a>
                </li>
              </ul>
              <!-- Tab content -->
              <div class="tab-content" id="pills-tabContent">
                <!-- tab content -->
                <div class="tab-pane fade show active" id="pills-development" role="tabpanel" aria-labelledby="pills-development-tab">
                  <!-- row -->

                  <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">
                    <div class="col">
                      <!-- Card -->
                      <div class="card card-hover">
                        <a href="../course-single.html"><img src="../../assets/images/course/course-javascript.jpg" alt="course" class="card-img-top" /></a>
                        <!-- Card Body -->
                        <div class="card-body">
                          <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="badge bg-info-soft">Intermediate</span>
                            <a href="#" class="fs-5"><i class="fe fe-heart align-middle"></i></a>
                          </div>
                          <h4 class="mb-2 text-truncate-line-2"><a href="../course-single.html" class="text-inherit">How to easily create a website with JavaScript</a></h4>

                          <small>By: Claire Evans</small>
                          <div class="lh-1 mt-3">
                            <span class="align-text-top">
                              <span class="fs-6">
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                              </span>
                            </span>
                            <span class="text-warning">4.5</span>
                            <span class="fs-6">(9,300)</span>
                          </div>
                        </div>
                        <!-- Card Footer -->
                        <div class="card-footer">
                          <div class="row align-items-center g-0">
                            <div class="col">
                              <h5 class="mb-0">$39.00</h5>
                            </div>

                            <div class="col-auto">
                              <a href="#" class="text-inherit">
                                <i class="fe fe-shopping-cart text-primary align-middle me-2"></i>
                                Get Enrolled
                              </a>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="col">
                      <!-- Card -->
                      <div class="card card-hover">
                        <a href="../course-single.html"><img src="../../assets/images/course/course-css.jpg" alt="course" class="card-img-top" /></a>
                        <!-- Card Body -->
                        <div class="card-body">
                          <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="badge bg-danger-soft">Beginner</span>
                            <a href="#" class="fs-5"><i class="fe fe-heart align-middle"></i></a>
                          </div>
                          <h4 class="mb-2 text-truncate-line-2">
                            <a href="../course-single.html" class="text-inherit">CSS: ultimate CSS course from beginner to advanced</a>
                          </h4>

                          <small>By: Carolyn Welborn</small>
                          <div class="lh-1 mt-3">
                            <span class="align-text-top">
                              <span class="fs-6">
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                              </span>
                            </span>
                            <span class="text-warning">4.5</span>
                            <span class="fs-6">(8,890)</span>
                          </div>
                        </div>
                        <!-- Card Footer -->
                        <div class="card-footer">
                          <div class="row align-items-center g-0">
                            <div class="col">
                              <h5 class="mb-0">$30.00</h5>
                            </div>

                            <div class="col-auto">
                              <a href="#" class="text-inherit">
                                <i class="fe fe-shopping-cart text-primary align-middle me-2"></i>
                                Get Enrolled
                              </a>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="col">
                      <!-- Card -->
                      <div class="card card-hover">
                        <a href="../course-single.html"><img src="../../assets/images/course/course-gatsby.jpg" alt="course" class="card-img-top" /></a>
                        <!-- Card Body -->
                        <div class="card-body">
                          <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="badge bg-info-soft">Intermediate</span>
                            <a href="#" class="fs-5"><i class="fe fe-heart align-middle"></i></a>
                          </div>
                          <h4 class="mb-2 text-truncate-line-2"><a href="../course-single.html" class="text-inherit">The Gatsby Course: build web application</a></h4>

                          <small>By: Floyd Amall</small>
                          <div class="lh-1 mt-3">
                            <span class="align-text-top">
                              <span class="fs-6">
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                              </span>
                            </span>
                            <span class="text-warning">4.5</span>
                            <span class="fs-6">(13,245)</span>
                          </div>
                        </div>
                        <!-- Card Footer -->
                        <div class="card-footer">
                          <div class="row align-items-center g-0">
                            <div class="col">
                              <h5 class="mb-0">$34.00</h5>
                            </div>

                            <div class="col-auto">
                              <a href="#" class="text-inherit">
                                <i class="fe fe-shopping-cart text-primary align-middle me-2"></i>
                                Get Enrolled
                              </a>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="col">
                      <!-- Card -->
                      <div class="card card-hover">
                        <a href="../course-single.html"><img src="../../assets/images/course/course-wordpress.jpg" alt="course" class="card-img-top" /></a>
                        <!-- Card Body -->
                        <div class="card-body">
                          <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="badge bg-danger-soft">Advance</span>
                            <a href="#" class="fs-5"><i class="fe fe-heart align-middle"></i></a>
                          </div>
                          <h4 class="mb-2 text-truncate-line-2">
                            <a href="../course-single.html" class="text-inherit">WordPress: introduction to wordpress for beginners</a>
                          </h4>

                          <small>By: Victor Elliott</small>
                          <div class="lh-1 mt-3">
                            <span class="align-text-top">
                              <span class="fs-6">
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                              </span>
                            </span>
                            <span class="text-warning">4.5</span>
                            <span class="fs-6">(9,300)</span>
                          </div>
                        </div>
                        <!-- Card Footer -->
                        <div class="card-footer">
                          <div class="row align-items-center g-0">
                            <div class="col">
                              <h5 class="mb-0">$39.00</h5>
                            </div>

                            <div class="col-auto">
                              <a href="#" class="text-inherit">
                                <i class="fe fe-shopping-cart text-primary align-middle me-2"></i>
                                Get Enrolled
                              </a>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="col">
                      <!-- Card -->
                      <div class="card card-hover">
                        <a href="../course-single.html"><img src="../../assets/images/course/course-react.jpg" alt="course" class="card-img-top" /></a>
                        <!-- Card Body -->
                        <div class="card-body">
                          <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="badge bg-info-soft">Intermediate</span>
                            <a href="#" class="fs-5"><i class="fe fe-heart align-middle"></i></a>
                          </div>
                          <h4 class="mb-2 text-truncate-line-2"><a href="../course-single.html" class="text-inherit">How to easily create a website with React</a></h4>
                          <!-- List -->
                          <small>By: Morris Mccoy</small>
                          <div class="lh-1 mt-3">
                            <span class="align-text-top">
                              <span class="fs-6">
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                              </span>
                            </span>
                            <span class="text-warning">4.5</span>
                            <span class="fs-6">(7,700)</span>
                          </div>
                        </div>
                        <!-- Card Footer -->
                        <div class="card-footer">
                          <div class="row align-items-center g-0">
                            <div class="col">
                              <h5 class="mb-0">$29.00</h5>
                            </div>

                            <div class="col-auto">
                              <a href="#" class="text-inherit">
                                <i class="fe fe-shopping-cart text-primary align-middle me-2"></i>
                                Get Enrolled
                              </a>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="col">
                      <!-- Card -->
                      <div class="card card-hover">
                        <a href="../course-single.html"><img src="../../assets/images/course/course-graphql.jpg" alt="course" class="card-img-top" /></a>
                        <!-- Card Body -->
                        <div class="card-body">
                          <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="badge bg-success-soft">Beginner</span>
                            <a href="#" class="fs-5"><i class="fe fe-heart align-middle"></i></a>
                          </div>
                          <h4 class="mb-2 text-truncate-line-2"><a href="../course-single.html" class="text-inherit">GraphQL: introduction to graphQL for beginners</a></h4>

                          <small>By: Michael Cundiff</small>
                          <div class="lh-1 mt-3">
                            <span class="align-text-top">
                              <span class="fs-6">
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                              </span>
                            </span>
                            <span class="text-warning">4.5</span>
                            <span class="fs-6">(9,300)</span>
                          </div>
                        </div>
                        <!-- Card Footer -->
                        <div class="card-footer">
                          <div class="row align-items-center g-0">
                            <div class="col">
                              <h5 class="mb-0">Free</h5>
                            </div>

                            <div class="col-auto">
                              <a href="#" class="text-inherit">
                                <i class="fe fe-shopping-cart text-primary align-middle me-2"></i>
                                Get Enrolled
                              </a>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="col">
                      <!-- Card -->
                      <div class="card card-hover">
                        <a href="../course-single.html"><img src="../../assets/images/course/course-angular.jpg" alt="course" class="card-img-top" /></a>
                        <!-- Card Body -->
                        <div class="card-body">
                          <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="badge bg-danger-soft">Advance</span>
                            <a href="#" class="fs-5"><i class="fe fe-heart align-middle"></i></a>
                          </div>
                          <h4 class="mb-2 text-truncate-line-2"><a href="../course-single.html" class="text-inherit">Angular - the complete guide for beginner</a></h4>

                          <small>By: Jeffrey McCoy</small>
                          <div class="lh-1 mt-3">
                            <span class="align-text-top">
                              <span class="fs-6">
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                              </span>
                            </span>
                            <span class="text-warning">4.5</span>
                            <span class="fs-6">(8,890)</span>
                          </div>
                        </div>
                        <!-- Card Footer -->
                        <div class="card-footer">
                          <div class="row align-items-center g-0">
                            <div class="col">
                              <h5 class="mb-0">$49.00</h5>
                            </div>

                            <div class="col-auto">
                              <a href="#" class="text-inherit">
                                <i class="fe fe-shopping-cart text-primary align-middle me-2"></i>
                                Get Enrolled
                              </a>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="col">
                      <!-- Card -->
                      <div class="card card-hover">
                        <a href="../course-single.html"><img src="../../assets/images/course/course-python.jpg" alt="card" class="card-img-top" /></a>
                        <!-- Card Body -->
                        <div class="card-body">
                          <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="badge bg-success-soft">Beginner</span>
                            <a href="#" class="fs-5"><i class="fe fe-heart align-middle"></i></a>
                          </div>
                          <h4 class="mb-2 text-truncate-line-2"><a href="../course-single.html" class="text-inherit">The Python Course: build web application</a></h4>

                          <small>By: Douglas Howell</small>
                          <div class="lh-1 mt-3">
                            <span class="align-text-top">
                              <span class="fs-6">
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                              </span>
                            </span>
                            <span class="text-warning">4.5</span>
                            <span class="fs-6">(13,245)</span>
                          </div>
                        </div>
                        <!-- Card Footer -->
                        <div class="card-footer">
                          <div class="row align-items-center g-0">
                            <div class="col">
                              <h5 class="mb-0">$19.00</h5>
                            </div>

                            <div class="col-auto">
                              <a href="#" class="text-inherit">
                                <i class="fe fe-shopping-cart text-primary align-middle me-2"></i>
                                Get Enrolled
                              </a>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <!-- tab content -->
                <div class="tab-pane fade" id="pills-design" role="tabpanel" aria-labelledby="pills-design-tab">
                  <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">
                    <div class="col">
                      <!-- Card -->
                      <div class="card card-hover">
                        <a href="../course-single.html"><img src="../../assets/images/course/course-graphql.jpg" alt="course" class="card-img-top" /></a>
                        <!-- Card Body -->
                        <div class="card-body">
                          <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="badge bg-success-soft">Beginner</span>
                            <a href="#" class="fs-5"><i class="fe fe-heart align-middle"></i></a>
                          </div>
                          <h4 class="mb-2 text-truncate-line-2"><a href="../course-single.html" class="text-inherit">GraphQL: introduction to graphQL for beginners</a></h4>

                          <small>By: Michael Cundiff</small>
                          <div class="lh-1 mt-3">
                            <span class="align-text-top">
                              <span class="fs-6">
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                              </span>
                            </span>
                            <span class="text-warning">4.5</span>
                            <span class="fs-6">(9,300)</span>
                          </div>
                        </div>
                        <!-- Card Footer -->
                        <div class="card-footer">
                          <div class="row align-items-center g-0">
                            <div class="col">
                              <h5 class="mb-0">Free</h5>
                            </div>

                            <div class="col-auto">
                              <a href="#" class="text-inherit">
                                <i class="fe fe-shopping-cart text-primary align-middle me-2"></i>
                                Get Enrolled
                              </a>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="col">
                      <!-- Card -->
                      <div class="card card-hover">
                        <a href="../course-single.html"><img src="../../assets/images/course/course-angular.jpg" alt="course" class="card-img-top" /></a>
                        <!-- Card Body -->
                        <div class="card-body">
                          <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="badge bg-danger-soft">Advance</span>
                            <a href="#" class="fs-5"><i class="fe fe-heart align-middle"></i></a>
                          </div>
                          <h4 class="mb-2 text-truncate-line-2"><a href="../course-single.html" class="text-inherit">Angular - the complete guide for beginner</a></h4>

                          <small>By: Jeffrey McCoy</small>
                          <div class="lh-1 mt-3">
                            <span class="align-text-top">
                              <span class="fs-6">
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                              </span>
                            </span>
                            <span class="text-warning">4.5</span>
                            <span class="fs-6">(8,890)</span>
                          </div>
                        </div>
                        <!-- Card Footer -->
                        <div class="card-footer">
                          <div class="row align-items-center g-0">
                            <div class="col">
                              <h5 class="mb-0">$49.00</h5>
                            </div>

                            <div class="col-auto">
                              <a href="#" class="text-inherit">
                                <i class="fe fe-shopping-cart text-primary align-middle me-2"></i>
                                Get Enrolled
                              </a>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="col">
                      <!-- Card -->
                      <div class="card card-hover">
                        <a href="../course-single.html"><img src="../../assets/images/course/course-python.jpg" alt="course" class="card-img-top" /></a>
                        <!-- Card Body -->
                        <div class="card-body">
                          <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="badge bg-success-soft">Beginner</span>
                            <a href="#" class="fs-5"><i class="fe fe-heart align-middle"></i></a>
                          </div>
                          <h4 class="mb-2 text-truncate-line-2"><a href="../course-single.html" class="text-inherit">The Python Course: build web application</a></h4>

                          <small>By: Douglas Howell</small>
                          <div class="lh-1 mt-3">
                            <span class="align-text-top">
                              <span class="fs-6">
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                              </span>
                            </span>
                            <span class="text-warning">4.5</span>
                            <span class="fs-6">(13,245)</span>
                          </div>
                        </div>
                        <!-- Card Footer -->
                        <div class="card-footer">
                          <div class="row align-items-center g-0">
                            <div class="col">
                              <h5 class="mb-0">$19.00</h5>
                            </div>

                            <div class="col-auto">
                              <a href="#" class="text-inherit">
                                <i class="fe fe-shopping-cart text-primary align-middle me-2"></i>
                                Get Enrolled
                              </a>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="col">
                      <!-- Card -->
                      <div class="card card-hover">
                        <a href="../course-single.html"><img src="../../assets/images/course/course-javascript.jpg" alt="course" class="card-img-top" /></a>
                        <!-- Card Body -->
                        <div class="card-body">
                          <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="badge bg-info-soft">Intermediate</span>
                            <a href="#" class="fs-5"><i class="fe fe-heart align-middle"></i></a>
                          </div>
                          <h4 class="mb-2 text-truncate-line-2"><a href="../course-single.html" class="text-inherit">How to easily create a website with JavaScript</a></h4>

                          <small>By: Claire Evans</small>
                          <div class="lh-1 mt-3">
                            <span class="align-text-top">
                              <span class="fs-6">
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                              </span>
                            </span>
                            <span class="text-warning">4.5</span>
                            <span class="fs-6">(9,300)</span>
                          </div>
                        </div>
                        <!-- Card Footer -->
                        <div class="card-footer">
                          <div class="row align-items-center g-0">
                            <div class="col">
                              <h5 class="mb-0">$39.00</h5>
                            </div>

                            <div class="col-auto">
                              <a href="#" class="text-inherit">
                                <i class="fe fe-shopping-cart text-primary align-middle me-2"></i>
                                Get Enrolled
                              </a>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="col">
                      <!-- Card -->
                      <div class="card card-hover">
                        <a href="../course-single.html"><img src="../../assets/images/course/course-css.jpg" alt="course" class="card-img-top" /></a>
                        <!-- Card Body -->
                        <div class="card-body">
                          <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="badge bg-danger-soft">Beginner</span>
                            <a href="#" class="fs-5"><i class="fe fe-heart align-middle"></i></a>
                          </div>
                          <h4 class="mb-2 text-truncate-line-2">
                            <a href="../course-single.html" class="text-inherit">CSS: ultimate CSS course from beginner to advanced</a>
                          </h4>

                          <small>By: Carolyn Welborn</small>
                          <div class="lh-1 mt-3">
                            <span class="align-text-top">
                              <span class="fs-6">
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                              </span>
                            </span>
                            <span class="text-warning">4.5</span>
                            <span class="fs-6">(8,890)</span>
                          </div>
                        </div>
                        <!-- Card Footer -->
                        <div class="card-footer">
                          <div class="row align-items-center g-0">
                            <div class="col">
                              <h5 class="mb-0">$30.00</h5>
                            </div>

                            <div class="col-auto">
                              <a href="#" class="text-inherit">
                                <i class="fe fe-shopping-cart text-primary align-middle me-2"></i>
                                Get Enrolled
                              </a>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="col">
                      <!-- Card -->
                      <div class="card card-hover">
                        <a href="../course-single.html"><img src="../../assets/images/course/course-gatsby.jpg" alt="course" class="card-img-top" /></a>
                        <!-- Card Body -->
                        <div class="card-body">
                          <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="badge bg-info-soft">Intermediate</span>
                            <a href="#" class="fs-5"><i class="fe fe-heart align-middle"></i></a>
                          </div>
                          <h4 class="mb-2 text-truncate-line-2"><a href="../course-single.html" class="text-inherit">The Gatsby Course: build web application</a></h4>

                          <small>By: Floyd Amall</small>
                          <div class="lh-1 mt-3">
                            <span class="align-text-top">
                              <span class="fs-6">
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                              </span>
                            </span>
                            <span class="text-warning">4.5</span>
                            <span class="fs-6">(13,245)</span>
                          </div>
                        </div>
                        <!-- Card Footer -->
                        <div class="card-footer">
                          <div class="row align-items-center g-0">
                            <div class="col">
                              <h5 class="mb-0">$34.00</h5>
                            </div>

                            <div class="col-auto">
                              <a href="#" class="text-inherit">
                                <i class="fe fe-shopping-cart text-primary align-middle me-2"></i>
                                Get Enrolled
                              </a>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="col">
                      <!-- Card -->
                      <div class="card card-hover">
                        <a href="../course-single.html"><img src="../../assets/images/course/course-wordpress.jpg" alt="course" class="card-img-top" /></a>
                        <!-- Card Body -->
                        <div class="card-body">
                          <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="badge bg-danger-soft">Advance</span>
                            <a href="#" class="fs-5"><i class="fe fe-heart align-middle"></i></a>
                          </div>
                          <h4 class="mb-2 text-truncate-line-2">
                            <a href="../course-single.html" class="text-inherit">WordPress: introduction to wordpress for beginners</a>
                          </h4>

                          <small>By: Victor Elliott</small>
                          <div class="lh-1 mt-3">
                            <span class="align-text-top">
                              <span class="fs-6">
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                              </span>
                            </span>
                            <span class="text-warning">4.5</span>
                            <span class="fs-6">(9,300)</span>
                          </div>
                        </div>
                        <!-- Card Footer -->
                        <div class="card-footer">
                          <div class="row align-items-center g-0">
                            <div class="col">
                              <h5 class="mb-0">$39.00</h5>
                            </div>

                            <div class="col-auto">
                              <a href="#" class="text-inherit">
                                <i class="fe fe-shopping-cart text-primary align-middle me-2"></i>
                                Get Enrolled
                              </a>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="col">
                      <!-- Card -->
                      <div class="card card-hover">
                        <a href="../course-single.html"><img src="../../assets/images/course/course-react.jpg" alt="course" class="card-img-top" /></a>
                        <!-- Card Body -->
                        <div class="card-body">
                          <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="badge bg-info-soft">Intermediate</span>
                            <a href="#" class="fs-5"><i class="fe fe-heart align-middle"></i></a>
                          </div>
                          <h4 class="mb-2 text-truncate-line-2"><a href="../course-single.html" class="text-inherit">How to easily create a website with React</a></h4>
                          <!-- List -->
                          <small>By: Morris Mccoy</small>
                          <div class="lh-1 mt-3">
                            <span class="align-text-top">
                              <span class="fs-6">
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                              </span>
                            </span>
                            <span class="text-warning">4.5</span>
                            <span class="fs-6">(7,700)</span>
                          </div>
                        </div>
                        <!-- Card Footer -->
                        <div class="card-footer">
                          <div class="row align-items-center g-0">
                            <div class="col">
                              <h5 class="mb-0">$29.00</h5>
                            </div>

                            <div class="col-auto">
                              <a href="#" class="text-inherit">
                                <i class="fe fe-shopping-cart text-primary align-middle me-2"></i>
                                Get Enrolled
                              </a>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <!-- Tab Pane -->
                <div class="tab-pane fade" id="pills-marketing" role="tabpanel" aria-labelledby="pills-marketing-tab">
                  <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">
                    <div class="col">
                      <!-- Card -->
                      <div class="card card-hover">
                        <a href="../course-single.html"><img src="../../assets/images/course/course-react.jpg" alt="course" class="card-img-top" /></a>
                        <!-- Card Body -->
                        <div class="card-body">
                          <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="badge bg-info-soft">Intermediate</span>
                            <a href="#" class="fs-5"><i class="fe fe-heart align-middle"></i></a>
                          </div>
                          <h4 class="mb-2 text-truncate-line-2"><a href="../course-single.html" class="text-inherit">How to easily create a website with React</a></h4>
                          <!-- List -->
                          <small>By: Morris Mccoy</small>
                          <div class="lh-1 mt-3">
                            <span class="align-text-top">
                              <span class="fs-6">
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                              </span>
                            </span>
                            <span class="text-warning">4.5</span>
                            <span class="fs-6">(7,700)</span>
                          </div>
                        </div>
                        <!-- Card Footer -->
                        <div class="card-footer">
                          <div class="row align-items-center g-0">
                            <div class="col">
                              <h5 class="mb-0">$29.00</h5>
                            </div>

                            <div class="col-auto">
                              <a href="#" class="text-inherit">
                                <i class="fe fe-shopping-cart text-primary align-middle me-2"></i>
                                Get Enrolled
                              </a>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="col">
                      <!-- Card -->
                      <div class="card card-hover">
                        <a href="../course-single.html"><img src="../../assets/images/course/course-graphql.jpg" alt="course" class="card-img-top" /></a>
                        <!-- Card Body -->
                        <div class="card-body">
                          <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="badge bg-success-soft">Beginner</span>
                            <a href="#" class="fs-5"><i class="fe fe-heart align-middle"></i></a>
                          </div>
                          <h4 class="mb-2 text-truncate-line-2"><a href="../course-single.html" class="text-inherit">GraphQL: introduction to graphQL for beginners</a></h4>

                          <small>By: Michael Cundiff</small>
                          <div class="lh-1 mt-3">
                            <span class="align-text-top">
                              <span class="fs-6">
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                              </span>
                            </span>
                            <span class="text-warning">4.5</span>
                            <span class="fs-6">(9,300)</span>
                          </div>
                        </div>
                        <!-- Card Footer -->
                        <div class="card-footer">
                          <div class="row align-items-center g-0">
                            <div class="col">
                              <h5 class="mb-0">Free</h5>
                            </div>

                            <div class="col-auto">
                              <a href="#" class="text-inherit">
                                <i class="fe fe-shopping-cart text-primary align-middle me-2"></i>
                                Get Enrolled
                              </a>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="col">
                      <!-- Card -->
                      <div class="card card-hover">
                        <a href="../course-single.html"><img src="../../assets/images/course/course-angular.jpg" alt="course" class="card-img-top" /></a>
                        <!-- Card Body -->
                        <div class="card-body">
                          <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="badge bg-danger-soft">Advance</span>
                            <a href="#" class="fs-5"><i class="fe fe-heart align-middle"></i></a>
                          </div>
                          <h4 class="mb-2 text-truncate-line-2"><a href="../course-single.html" class="text-inherit">Angular - the complete guide for beginner</a></h4>

                          <small>By: Jeffrey McCoy</small>
                          <div class="lh-1 mt-3">
                            <span class="align-text-top">
                              <span class="fs-6">
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                              </span>
                            </span>
                            <span class="text-warning">4.5</span>
                            <span class="fs-6">(8,890)</span>
                          </div>
                        </div>
                        <!-- Card Footer -->
                        <div class="card-footer">
                          <div class="row align-items-center g-0">
                            <div class="col">
                              <h5 class="mb-0">$49.00</h5>
                            </div>

                            <div class="col-auto">
                              <a href="#" class="text-inherit">
                                <i class="fe fe-shopping-cart text-primary align-middle me-2"></i>
                                Get Enrolled
                              </a>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>

                    <div class="col">
                      <!-- Card -->
                      <div class="card card-hover">
                        <a href="../course-single.html"><img src="../../assets/images/course/course-css.jpg" alt="course" class="card-img-top" /></a>
                        <!-- Card Body -->
                        <div class="card-body">
                          <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="badge bg-danger-soft">Beginner</span>
                            <a href="#" class="fs-5"><i class="fe fe-heart align-middle"></i></a>
                          </div>
                          <h4 class="mb-2 text-truncate-line-2">
                            <a href="../course-single.html" class="text-inherit">CSS: ultimate CSS course from beginner to advanced</a>
                          </h4>

                          <small>By: Carolyn Welborn</small>
                          <div class="lh-1 mt-3">
                            <span class="align-text-top">
                              <span class="fs-6">
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                              </span>
                            </span>
                            <span class="text-warning">4.5</span>
                            <span class="fs-6">(8,890)</span>
                          </div>
                        </div>
                        <!-- Card Footer -->
                        <div class="card-footer">
                          <div class="row align-items-center g-0">
                            <div class="col">
                              <h5 class="mb-0">$30.00</h5>
                            </div>

                            <div class="col-auto">
                              <a href="#" class="text-inherit">
                                <i class="fe fe-shopping-cart text-primary align-middle me-2"></i>
                                Get Enrolled
                              </a>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="col">
                      <!-- Card -->
                      <div class="card card-hover">
                        <a href="../course-single.html"><img src="../../assets/images/course/course-gatsby.jpg" alt="course" class="card-img-top" /></a>
                        <!-- Card Body -->
                        <div class="card-body">
                          <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="badge bg-info-soft">Intermediate</span>
                            <a href="#" class="fs-5"><i class="fe fe-heart align-middle"></i></a>
                          </div>
                          <h4 class="mb-2 text-truncate-line-2"><a href="../course-single.html" class="text-inherit">The Gatsby Course: build web application</a></h4>

                          <small>By: Floyd Amall</small>
                          <div class="lh-1 mt-3">
                            <span class="align-text-top">
                              <span class="fs-6">
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                              </span>
                            </span>
                            <span class="text-warning">4.5</span>
                            <span class="fs-6">(13,245)</span>
                          </div>
                        </div>
                        <!-- Card Footer -->
                        <div class="card-footer">
                          <div class="row align-items-center g-0">
                            <div class="col">
                              <h5 class="mb-0">$34.00</h5>
                            </div>

                            <div class="col-auto">
                              <a href="#" class="text-inherit">
                                <i class="fe fe-shopping-cart text-primary align-middle me-2"></i>
                                Get Enrolled
                              </a>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="col">
                      <!-- Card -->
                      <div class="card card-hover">
                        <a href="../course-single.html"><img src="../../assets/images/course/course-javascript.jpg" alt="course" class="card-img-top" /></a>
                        <!-- Card Body -->
                        <div class="card-body">
                          <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="badge bg-info-soft">Intermediate</span>
                            <a href="#" class="fs-5"><i class="fe fe-heart align-middle"></i></a>
                          </div>
                          <h4 class="mb-2 text-truncate-line-2"><a href="../course-single.html" class="text-inherit">How to easily create a website with JavaScript</a></h4>

                          <small>By: Claire Evans</small>
                          <div class="lh-1 mt-3">
                            <span class="align-text-top">
                              <span class="fs-6">
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                              </span>
                            </span>
                            <span class="text-warning">4.5</span>
                            <span class="fs-6">(9,300)</span>
                          </div>
                        </div>
                        <!-- Card Footer -->
                        <div class="card-footer">
                          <div class="row align-items-center g-0">
                            <div class="col">
                              <h5 class="mb-0">$39.00</h5>
                            </div>

                            <div class="col-auto">
                              <a href="#" class="text-inherit">
                                <i class="fe fe-shopping-cart text-primary align-middle me-2"></i>
                                Get Enrolled
                              </a>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="col">
                      <!-- Card -->
                      <div class="card card-hover">
                        <a href="../course-single.html"><img src="../../assets/images/course/course-wordpress.jpg" alt="course" class="card-img-top" /></a>
                        <!-- Card Body -->
                        <div class="card-body">
                          <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="badge bg-danger-soft">Advance</span>
                            <a href="#" class="fs-5"><i class="fe fe-heart align-middle"></i></a>
                          </div>
                          <h4 class="mb-2 text-truncate-line-2">
                            <a href="../course-single.html" class="text-inherit">WordPress: introduction to wordpress for beginners</a>
                          </h4>

                          <small>By: Victor Elliott</small>
                          <div class="lh-1 mt-3">
                            <span class="align-text-top">
                              <span class="fs-6">
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                              </span>
                            </span>
                            <span class="text-warning">4.5</span>
                            <span class="fs-6">(9,300)</span>
                          </div>
                        </div>
                        <!-- Card Footer -->
                        <div class="card-footer">
                          <div class="row align-items-center g-0">
                            <div class="col">
                              <h5 class="mb-0">$39.00</h5>
                            </div>

                            <div class="col-auto">
                              <a href="#" class="text-inherit">
                                <i class="fe fe-shopping-cart text-primary align-middle me-2"></i>
                                Get Enrolled
                              </a>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>

                    <div class="col">
                      <!-- Card -->
                      <div class="card card-hover">
                        <a href="../course-single.html"><img src="../../assets/images/course/course-python.jpg" alt="course" class="card-img-top" /></a>
                        <!-- Card Body -->
                        <div class="card-body">
                          <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="badge bg-success-soft">Beginner</span>
                            <a href="#" class="fs-5"><i class="fe fe-heart align-middle"></i></a>
                          </div>
                          <h4 class="mb-2 text-truncate-line-2"><a href="../course-single.html" class="text-inherit">The Python Course: build web application</a></h4>

                          <small>By: Douglas Howell</small>
                          <div class="lh-1 mt-3">
                            <span class="align-text-top">
                              <span class="fs-6">
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                              </span>
                            </span>
                            <span class="text-warning">4.5</span>
                            <span class="fs-6">(13,245)</span>
                          </div>
                        </div>
                        <!-- Card Footer -->
                        <div class="card-footer">
                          <div class="row align-items-center g-0">
                            <div class="col">
                              <h5 class="mb-0">$19.00</h5>
                            </div>

                            <div class="col-auto">
                              <a href="#" class="text-inherit">
                                <i class="fe fe-shopping-cart text-primary align-middle me-2"></i>
                                Get Enrolled
                              </a>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="tab-pane fade" id="pills-business" role="tabpanel" aria-labelledby="pills-business-tab">
                  <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">
                    <div class="col">
                      <!-- Card -->
                      <div class="card card-hover">
                        <a href="../course-single.html"><img src="../../assets/images/course/course-wordpress.jpg" alt="course" class="card-img-top" /></a>
                        <!-- Card Body -->
                        <div class="card-body">
                          <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="badge bg-danger-soft">Advance</span>
                            <a href="#" class="fs-5"><i class="fe fe-heart align-middle"></i></a>
                          </div>
                          <h4 class="mb-2 text-truncate-line-2">
                            <a href="../course-single.html" class="text-inherit">WordPress: introduction to wordpress for beginners</a>
                          </h4>

                          <small>By: Victor Elliott</small>
                          <div class="lh-1 mt-3">
                            <span class="align-text-top">
                              <span class="fs-6">
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                              </span>
                            </span>
                            <span class="text-warning">4.5</span>
                            <span class="fs-6">(9,300)</span>
                          </div>
                        </div>
                        <!-- Card Footer -->
                        <div class="card-footer">
                          <div class="row align-items-center g-0">
                            <div class="col">
                              <h5 class="mb-0">$39.00</h5>
                            </div>

                            <div class="col-auto">
                              <a href="#" class="text-inherit">
                                <i class="fe fe-shopping-cart text-primary align-middle me-2"></i>
                                Get Enrolled
                              </a>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>

                    <div class="col">
                      <!-- Card -->
                      <div class="card card-hover">
                        <a href="../course-single.html"><img src="../../assets/images/course/course-python.jpg" alt="course" class="card-img-top" /></a>
                        <!-- Card Body -->
                        <div class="card-body">
                          <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="badge bg-success-soft">Beginner</span>
                            <a href="#" class="fs-5"><i class="fe fe-heart align-middle"></i></a>
                          </div>
                          <h4 class="mb-2 text-truncate-line-2"><a href="../course-single.html" class="text-inherit">The Python Course: build web application</a></h4>

                          <small>By: Douglas Howell</small>
                          <div class="lh-1 mt-3">
                            <span class="align-text-top">
                              <span class="fs-6">
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                              </span>
                            </span>
                            <span class="text-warning">4.5</span>
                            <span class="fs-6">(13,245)</span>
                          </div>
                        </div>
                        <!-- Card Footer -->
                        <div class="card-footer">
                          <div class="row align-items-center g-0">
                            <div class="col">
                              <h5 class="mb-0">$19.00</h5>
                            </div>

                            <div class="col-auto">
                              <a href="#" class="text-inherit">
                                <i class="fe fe-shopping-cart text-primary align-middle me-2"></i>
                                Get Enrolled
                              </a>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="col">
                      <!-- Card -->
                      <div class="card card-hover">
                        <a href="../course-single.html"><img src="../../assets/images/course/course-react.jpg" alt="course" class="card-img-top" /></a>
                        <!-- Card Body -->
                        <div class="card-body">
                          <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="badge bg-info-soft">Intermediate</span>
                            <a href="#" class="fs-5"><i class="fe fe-heart align-middle"></i></a>
                          </div>
                          <h4 class="mb-2 text-truncate-line-2"><a href="../course-single.html" class="text-inherit">How to easily create a website with React</a></h4>
                          <!-- List -->
                          <small>By: Morris Mccoy</small>
                          <div class="lh-1 mt-3">
                            <span class="align-text-top">
                              <span class="fs-6">
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                              </span>
                            </span>
                            <span class="text-warning">4.5</span>
                            <span class="fs-6">(7,700)</span>
                          </div>
                        </div>
                        <!-- Card Footer -->
                        <div class="card-footer">
                          <div class="row align-items-center g-0">
                            <div class="col">
                              <h5 class="mb-0">$29.00</h5>
                            </div>

                            <div class="col-auto">
                              <a href="#" class="text-inherit">
                                <i class="fe fe-shopping-cart text-primary align-middle me-2"></i>
                                Get Enrolled
                              </a>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="col">
                      <!-- Card -->
                      <div class="card card-hover">
                        <a href="../course-single.html"><img src="../../assets/images/course/course-graphql.jpg" alt="course" class="card-img-top" /></a>
                        <!-- Card Body -->
                        <div class="card-body">
                          <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="badge bg-success-soft">Beginner</span>
                            <a href="#" class="fs-5"><i class="fe fe-heart align-middle"></i></a>
                          </div>
                          <h4 class="mb-2 text-truncate-line-2"><a href="../course-single.html" class="text-inherit">GraphQL: introduction to graphQL for beginners</a></h4>

                          <small>By: Michael Cundiff</small>
                          <div class="lh-1 mt-3">
                            <span class="align-text-top">
                              <span class="fs-6">
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                              </span>
                            </span>
                            <span class="text-warning">4.5</span>
                            <span class="fs-6">(9,300)</span>
                          </div>
                        </div>
                        <!-- Card Footer -->
                        <div class="card-footer">
                          <div class="row align-items-center g-0">
                            <div class="col">
                              <h5 class="mb-0">Free</h5>
                            </div>

                            <div class="col-auto">
                              <a href="#" class="text-inherit">
                                <i class="fe fe-shopping-cart text-primary align-middle me-2"></i>
                                Get Enrolled
                              </a>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="col">
                      <!-- Card -->
                      <div class="card card-hover">
                        <a href="../course-single.html"><img src="../../assets/images/course/course-angular.jpg" alt="course" class="card-img-top" /></a>
                        <!-- Card Body -->
                        <div class="card-body">
                          <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="badge bg-danger-soft">Advance</span>
                            <a href="#" class="fs-5"><i class="fe fe-heart align-middle"></i></a>
                          </div>
                          <h4 class="mb-2 text-truncate-line-2"><a href="../course-single.html" class="text-inherit">Angular - the complete guide for beginner</a></h4>

                          <small>By: Jeffrey McCoy</small>
                          <div class="lh-1 mt-3">
                            <span class="align-text-top">
                              <span class="fs-6">
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                              </span>
                            </span>
                            <span class="text-warning">4.5</span>
                            <span class="fs-6">(8,890)</span>
                          </div>
                        </div>
                        <!-- Card Footer -->
                        <div class="card-footer">
                          <div class="row align-items-center g-0">
                            <div class="col">
                              <h5 class="mb-0">$49.00</h5>
                            </div>

                            <div class="col-auto">
                              <a href="#" class="text-inherit">
                                <i class="fe fe-shopping-cart text-primary align-middle me-2"></i>
                                Get Enrolled
                              </a>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="col">
                      <!-- Card -->
                      <div class="card card-hover">
                        <a href="../course-single.html"><img src="../../assets/images/course/course-javascript.jpg" alt="course" class="card-img-top" /></a>
                        <!-- Card Body -->
                        <div class="card-body">
                          <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="badge bg-info-soft">Intermediate</span>
                            <a href="#" class="fs-5"><i class="fe fe-heart align-middle"></i></a>
                          </div>
                          <h4 class="mb-2 text-truncate-line-2"><a href="../course-single.html" class="text-inherit">How to easily create a website with JavaScript</a></h4>

                          <small>By: Claire Evans</small>
                          <div class="lh-1 mt-3">
                            <span class="align-text-top">
                              <span class="fs-6">
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                              </span>
                            </span>
                            <span class="text-warning">4.5</span>
                            <span class="fs-6">(9,300)</span>
                          </div>
                        </div>
                        <!-- Card Footer -->
                        <div class="card-footer">
                          <div class="row align-items-center g-0">
                            <div class="col">
                              <h5 class="mb-0">$39.00</h5>
                            </div>

                            <div class="col-auto">
                              <a href="#" class="text-inherit">
                                <i class="fe fe-shopping-cart text-primary align-middle me-2"></i>
                                Get Enrolled
                              </a>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="col">
                      <!-- Card -->
                      <div class="card card-hover">
                        <a href="../course-single.html"><img src="../../assets/images/course/course-css.jpg" alt="course" class="card-img-top" /></a>
                        <!-- Card Body -->
                        <div class="card-body">
                          <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="badge bg-danger-soft">Beginner</span>
                            <a href="#" class="fs-5"><i class="fe fe-heart align-middle"></i></a>
                          </div>
                          <h4 class="mb-2 text-truncate-line-2">
                            <a href="../course-single.html" class="text-inherit">CSS: ultimate CSS course from beginner to advanced</a>
                          </h4>

                          <small>By: Carolyn Welborn</small>
                          <div class="lh-1 mt-3">
                            <span class="align-text-top">
                              <span class="fs-6">
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                              </span>
                            </span>
                            <span class="text-warning">4.5</span>
                            <span class="fs-6">(8,890)</span>
                          </div>
                        </div>
                        <!-- Card Footer -->
                        <div class="card-footer">
                          <div class="row align-items-center g-0">
                            <div class="col">
                              <h5 class="mb-0">$30.00</h5>
                            </div>

                            <div class="col-auto">
                              <a href="#" class="text-inherit">
                                <i class="fe fe-shopping-cart text-primary align-middle me-2"></i>
                                Get Enrolled
                              </a>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="col">
                      <!-- Card -->
                      <div class="card card-hover">
                        <a href="../course-single.html"><img src="../../assets/images/course/course-gatsby.jpg" alt="course" class="card-img-top" /></a>
                        <!-- Card Body -->
                        <div class="card-body">
                          <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="badge bg-info-soft">Intermediate</span>
                            <a href="#" class="fs-5"><i class="fe fe-heart align-middle"></i></a>
                          </div>
                          <h4 class="mb-2 text-truncate-line-2"><a href="../course-single.html" class="text-inherit">The Gatsby Course: build web application</a></h4>

                          <small>By: Floyd Amall</small>
                          <div class="lh-1 mt-3">
                            <span class="align-text-top">
                              <span class="fs-6">
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                              </span>
                            </span>
                            <span class="text-warning">4.5</span>
                            <span class="fs-6">(13,245)</span>
                          </div>
                        </div>
                        <!-- Card Footer -->
                        <div class="card-footer">
                          <div class="row align-items-center g-0">
                            <div class="col">
                              <h5 class="mb-0">$34.00</h5>
                            </div>

                            <div class="col-auto">
                              <a href="#" class="text-inherit">
                                <i class="fe fe-shopping-cart text-primary align-middle me-2"></i>
                                Get Enrolled
                              </a>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="tab-pane fade" id="pills-health" role="tabpanel" aria-labelledby="pills-health-tab">
                  <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">
                    <div class="col">
                      <!-- Card -->
                      <div class="card card-hover">
                        <a href="../course-single.html"><img src="../../assets/images/course/course-python.jpg" alt="course" class="card-img-top" /></a>
                        <!-- Card Body -->
                        <div class="card-body">
                          <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="badge bg-success-soft">Beginner</span>
                            <a href="#" class="fs-5"><i class="fe fe-heart align-middle"></i></a>
                          </div>
                          <h4 class="mb-2 text-truncate-line-2"><a href="../course-single.html" class="text-inherit">The Python Course: build web application</a></h4>

                          <small>By: Douglas Howell</small>
                          <div class="lh-1 mt-3">
                            <span class="align-text-top">
                              <span class="fs-6">
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                              </span>
                            </span>
                            <span class="text-warning">4.5</span>
                            <span class="fs-6">(13,245)</span>
                          </div>
                        </div>
                        <!-- Card Footer -->
                        <div class="card-footer">
                          <div class="row align-items-center g-0">
                            <div class="col">
                              <h5 class="mb-0">$19.00</h5>
                            </div>

                            <div class="col-auto">
                              <a href="#" class="text-inherit">
                                <i class="fe fe-shopping-cart text-primary align-middle me-2"></i>
                                Get Enrolled
                              </a>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>

                    <div class="col">
                      <!-- Card -->
                      <div class="card card-hover">
                        <a href="../course-single.html"><img src="../../assets/images/course/course-wordpress.jpg" alt="course" class="card-img-top" /></a>
                        <!-- Card Body -->
                        <div class="card-body">
                          <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="badge bg-danger-soft">Advance</span>
                            <a href="#" class="fs-5"><i class="fe fe-heart align-middle"></i></a>
                          </div>
                          <h4 class="mb-2 text-truncate-line-2">
                            <a href="../course-single.html" class="text-inherit">WordPress: introduction to wordpress for beginners</a>
                          </h4>

                          <small>By: Victor Elliott</small>
                          <div class="lh-1 mt-3">
                            <span class="align-text-top">
                              <span class="fs-6">
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                              </span>
                            </span>
                            <span class="text-warning">5</span>
                            <span class="fs-6">(9,300)</span>
                          </div>
                        </div>
                        <!-- Card Footer -->
                        <div class="card-footer">
                          <div class="row align-items-center g-0">
                            <div class="col">
                              <h5 class="mb-0">$39.00</h5>
                            </div>

                            <div class="col-auto">
                              <a href="#" class="text-inherit">
                                <i class="fe fe-shopping-cart text-primary align-middle me-2"></i>
                                Get Enrolled
                              </a>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="col">
                      <!-- Card -->
                      <div class="card card-hover">
                        <a href="../course-single.html"><img src="../../assets/images/course/course-react.jpg" alt="course" class="card-img-top" /></a>
                        <!-- Card Body -->
                        <div class="card-body">
                          <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="badge bg-info-soft">Intermediate</span>
                            <a href="#" class="fs-5"><i class="fe fe-heart align-middle"></i></a>
                          </div>
                          <h4 class="mb-2 text-truncate-line-2"><a href="../course-single.html" class="text-inherit">How to easily create a website with React</a></h4>
                          <!-- List -->
                          <small>By: Morris Mccoy</small>
                          <div class="lh-1 mt-3">
                            <span class="align-text-top">
                              <span class="fs-6">
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                              </span>
                            </span>
                            <span class="text-warning">3.5</span>
                            <span class="fs-6">(7,700)</span>
                          </div>
                        </div>
                        <!-- Card Footer -->
                        <div class="card-footer">
                          <div class="row align-items-center g-0">
                            <div class="col">
                              <h5 class="mb-0">$29.00</h5>
                            </div>

                            <div class="col-auto">
                              <a href="#" class="text-inherit">
                                <i class="fe fe-shopping-cart text-primary align-middle me-2"></i>
                                Get Enrolled
                              </a>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="col">
                      <!-- Card -->
                      <div class="card card-hover">
                        <a href="../course-single.html"><img src="../../assets/images/course/course-graphql.jpg" alt="course" class="card-img-top" /></a>
                        <!-- Card Body -->
                        <div class="card-body">
                          <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="badge bg-success-soft">Beginner</span>
                            <a href="#" class="fs-5"><i class="fe fe-heart align-middle"></i></a>
                          </div>
                          <h4 class="mb-2 text-truncate-line-2"><a href="../course-single.html" class="text-inherit">GraphQL: introduction to graphQL for beginners</a></h4>

                          <small>By: Michael Cundiff</small>
                          <div class="d-flex align-text-top mt-3">
                            <span class="fs-6">
                              <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                <path
                                  d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                              </svg>
                              <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                <path
                                  d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                              </svg>
                              <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                <path
                                  d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                              </svg>
                              <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                <path
                                  d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                              </svg>
                              <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                <path
                                  d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                              </svg>
                            </span>

                            <span class="text-warning">4</span>
                            <span class="fs-6">(9,300)</span>
                          </div>
                        </div>
                        <!-- Card Footer -->
                        <div class="card-footer">
                          <div class="row align-items-center g-0">
                            <div class="col">
                              <h5 class="mb-0">Free</h5>
                            </div>

                            <div class="col-auto">
                              <a href="#" class="text-inherit">
                                <i class="fe fe-shopping-cart text-primary align-middle me-2"></i>
                                Get Enrolled
                              </a>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="col">
                      <!-- Card -->
                      <div class="card card-hover">
                        <a href="../course-single.html"><img src="../../assets/images/course/course-javascript.jpg" alt="course" class="card-img-top" /></a>
                        <!-- Card Body -->
                        <div class="card-body">
                          <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="badge bg-info-soft">Intermediate</span>
                            <a href="#" class="fs-5"><i class="fe fe-heart align-middle"></i></a>
                          </div>
                          <h4 class="mb-2 text-truncate-line-2"><a href="../course-single.html" class="text-inherit">How to easily create a website with JavaScript</a></h4>

                          <small>By: Claire Evans</small>
                          <div class="d-flex align-text-top mt-3">
                            <span class="fs-6">
                              <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                <path
                                  d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                              </svg>
                              <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                <path
                                  d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                              </svg>
                              <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                <path
                                  d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                              </svg>
                              <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                <path
                                  d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                              </svg>
                              <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                <path
                                  d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                              </svg>
                            </span>
                            <span class="text-warning">3.5</span>
                            <span class="fs-6">(9,300)</span>
                          </div>
                        </div>
                        <!-- Card Footer -->
                        <div class="card-footer">
                          <div class="row align-items-center g-0">
                            <div class="col">
                              <h5 class="mb-0">$39.00</h5>
                            </div>

                            <div class="col-auto">
                              <a href="#" class="text-inherit">
                                <i class="fe fe-shopping-cart text-primary align-middle me-2"></i>
                                Get Enrolled
                              </a>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="col">
                      <!-- Card -->
                      <div class="card card-hover">
                        <a href="../course-single.html"><img src="../../assets/images/course/course-css.jpg" alt="course" class="card-img-top" /></a>
                        <!-- Card Body -->
                        <div class="card-body">
                          <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="badge bg-danger-soft">Beginner</span>
                            <a href="#" class="fs-5"><i class="fe fe-heart align-middle"></i></a>
                          </div>
                          <h4 class="mb-2 text-truncate-line-2">
                            <a href="../course-single.html" class="text-inherit">CSS: ultimate CSS course from beginner to advanced</a>
                          </h4>

                          <small>By: Carolyn Welborn</small>
                          <div class="lh-1 mt-3">
                            <span class="align-text-top">
                              <span class="fs-6">
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                              </span>
                            </span>
                            <span class="text-warning">5</span>
                            <span class="fs-6">(8,890)</span>
                          </div>
                        </div>
                        <!-- Card Footer -->
                        <div class="card-footer">
                          <div class="row align-items-center g-0">
                            <div class="col">
                              <h5 class="mb-0">$30.00</h5>
                            </div>

                            <div class="col-auto">
                              <a href="#" class="text-inherit">
                                <i class="fe fe-shopping-cart text-primary align-middle me-2"></i>
                                Get Enrolled
                              </a>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="col">
                      <!-- Card -->
                      <div class="card card-hover">
                        <a href="../course-single.html"><img src="../../assets/images/course/course-gatsby.jpg" alt="course" class="card-img-top" /></a>
                        <!-- Card Body -->
                        <div class="card-body">
                          <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="badge bg-info-soft">Intermediate</span>
                            <a href="#" class="fs-5"><i class="fe fe-heart align-middle"></i></a>
                          </div>
                          <h4 class="mb-2 text-truncate-line-2"><a href="../course-single.html" class="text-inherit">The Gatsby Course: build web application</a></h4>

                          <small>By: Floyd Amall</small>
                          <div class="lh-1 mt-3">
                            <span class="align-text-top">
                              <span class="fs-6">
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                              </span>
                            </span>
                            <span class="text-warning">4.5</span>
                            <span class="fs-6">(13,245)</span>
                          </div>
                        </div>
                        <!-- Card Footer -->
                        <div class="card-footer">
                          <div class="row align-items-center g-0">
                            <div class="col">
                              <h5 class="mb-0">$34.00</h5>
                            </div>

                            <div class="col-auto">
                              <a href="#" class="text-inherit">
                                <i class="fe fe-shopping-cart text-primary align-middle me-2"></i>
                                Get Enrolled
                              </a>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="col">
                      <!-- Card -->
                      <div class="card card-hover">
                        <a href="../course-single.html"><img src="../../assets/images/course/course-angular.jpg" alt="course" class="card-img-top" /></a>
                        <!-- Card Body -->
                        <div class="card-body">
                          <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="badge bg-danger-soft">Advance</span>
                            <a href="#" class="fs-5"><i class="fe fe-heart align-middle"></i></a>
                          </div>
                          <h4 class="mb-2 text-truncate-line-2"><a href="../course-single.html" class="text-inherit">Angular - the complete guide for beginner</a></h4>

                          <small>By: Jeffrey McCoy</small>
                          <div class="lh-1 mt-3">
                            <span class="align-text-top">
                              <span class="fs-6">
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                              </span>
                            </span>
                            <span class="text-warning">4.5</span>
                            <span class="fs-6">(8,890)</span>
                          </div>
                        </div>
                        <!-- Card Footer -->
                        <div class="card-footer">
                          <div class="row align-items-center g-0">
                            <div class="col">
                              <h5 class="mb-0">$49.00</h5>
                            </div>

                            <div class="col-auto">
                              <a href="#" class="text-inherit">
                                <i class="fe fe-shopping-cart text-primary align-middle me-2"></i>
                                Get Enrolled
                              </a>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- Become an instructor -->
      <section class="my-8 py-lg-8">
        <!-- container -->
        <div class="container">
          <!-- row -->
          <div class="row align-items-center bg-primary gx-0 rounded-3">
            <!-- col -->
            <div class="col-lg-6 col-12 d-none d-lg-block">
              <div class="d-flex justify-content-center">
                <!-- img -->
                <div class="position-relative">
                  <img src="../../assets/images/png/cta-instructor-1.png" alt="image" class="img-fluid mt-n8" />
                  <div class="ms-n8 position-absolute bottom-0 start-0 mb-6">
                    <img src="../../assets/images/svg/dollor.svg" alt="dollor" />
                  </div>
                  <!-- img -->
                  <div class="me-n4 position-absolute top-0 end-0">
                    <img src="../../assets/images/svg/graph.svg" alt="graph" />
                  </div>
                </div>
              </div>
            </div>
            <div class="col-lg-5 col-12">
              <div class="text-white p-5 p-lg-0">
                <!-- text -->
                <h2 class="h1 text-white">Become an instructor today</h2>
                <p class="mb-0">Instructors from around the world teach millions of students on Geeks. We provide the tools and skills to teach what you love.</p>
                <a href="#" class="btn btn-white mt-4">Start Teaching Today</a>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- Reviews -->
      <section class="bg-gray-200 pt-8 pb-8">
        <div class="container pb-8">
          <!-- row -->
          <div class="row mb-lg-8 mb-5">
            <div class="offset-lg-1 col-lg-10 col-12">
              <div class="row align-items-center">
                <!-- col -->
                <div class="col-lg-6 col-md-8">
                  <!-- rating -->
                  <div>
                    <div class="mb-3">
                      <span class="lh-1">
                        <span class="text-dark fw-semibold">4.5/5.0</span>
                        <span class="align-text-top ms-2">
                          <svg xmlns="http://www.w3.org/2000/svg" width="11" height="11" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                            <path
                              d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                          </svg>
                          <svg xmlns="http://www.w3.org/2000/svg" width="11" height="11" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                            <path
                              d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                          </svg>
                          <svg xmlns="http://www.w3.org/2000/svg" width="11" height="11" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                            <path
                              d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                          </svg>
                          <svg xmlns="http://www.w3.org/2000/svg" width="11" height="11" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                            <path
                              d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                          </svg>
                          <svg xmlns="http://www.w3.org/2000/svg" width="11" height="11" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                            <path
                              d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                          </svg>
                        </span>
                      </span>
                      <span class="text-warning">5</span>
                      <span class="ms-2">(Based on 3265 ratings)</span>
                    </div>
                    <!-- heading -->
                    <h2 class="h1">What our customers say</h2>
                    <p class="mb-0">
                      Hear from
                      <span class="text-dark">teachers</span>
                      ,
                      <span class="text-dark">trainers</span>
                      , and
                      <span class="text-dark">leaders</span>
                      in the learning space about how Geeks empowers them to provide quality online learning experiences.
                    </p>
                  </div>
                </div>
                <div class="col-lg-6 col-md-4 text-md-end mt-4 mt-md-0">
                  <!-- btn -->
                  <a href="#" class="btn btn-primary">View Reviews</a>
                </div>
              </div>
            </div>
          </div>

          <!-- row -->
          <div class="row">
            <!-- col -->
            <div class="col-md-12">
              <div class="position-relative">
                <!-- controls -->

                <!-- slider -->
                <div class="sliderTestimonial">
                  <!-- item -->
                  <div class="item">
                    <div class="card">
                      <div class="card-body text-center p-6">
                        <!-- img -->
                        <img src="../../assets/images/avatar/avatar-1.jpg" alt="avatar" class="avatar avatar-lg rounded-circle" />
                        <p class="mb-0 mt-3">
                          “The generated lorem Ipsum is therefore always free from repetition, injected humour, or words etc generate lorem Ipsum which looks racteristic reasonable.”
                        </p>
                        <!-- rating -->
                        <div class="lh-1 mb-3 mt-4">
                          <span class="fs-6 align-top">
                            <svg xmlns="http://www.w3.org/2000/svg" width="11" height="11" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                              <path
                                d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                            </svg>
                            <svg xmlns="http://www.w3.org/2000/svg" width="11" height="11" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                              <path
                                d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                            </svg>
                            <svg xmlns="http://www.w3.org/2000/svg" width="11" height="11" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                              <path
                                d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                            </svg>
                            <svg xmlns="http://www.w3.org/2000/svg" width="11" height="11" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                              <path
                                d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                            </svg>
                            <svg xmlns="http://www.w3.org/2000/svg" width="11" height="11" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                              <path
                                d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                            </svg>
                          </span>
                          <span class="text-warning">5</span>
                          <!-- text -->
                        </div>
                        <h3 class="mb-0 h4">Gladys Colbert</h3>
                        <span>Software Engineer at Palantir</span>
                      </div>
                    </div>
                  </div>
                  <!-- item -->
                  <div class="item">
                    <div class="card">
                      <div class="card-body text-center p-6">
                        <!-- img -->
                        <img src="../../assets/images/avatar/avatar-2.jpg" alt="avatar" class="avatar avatar-lg rounded-circle" />
                        <p class="mb-0 mt-3">“Vestibulum ante ipsum primis in faucibus orci luctus et ultrices posuere cubilia curae; Proin nec justo risus. Quisque ornare nisl eu mi fermentum”</p>
                        <!-- rating -->
                        <div class="lh-1 mb-3 mt-4">
                          <span class="fs-6 align-top">
                            <svg xmlns="http://www.w3.org/2000/svg" width="11" height="11" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                              <path
                                d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                            </svg>
                            <svg xmlns="http://www.w3.org/2000/svg" width="11" height="11" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                              <path
                                d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                            </svg>
                            <svg xmlns="http://www.w3.org/2000/svg" width="11" height="11" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                              <path
                                d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                            </svg>
                            <svg xmlns="http://www.w3.org/2000/svg" width="11" height="11" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                              <path
                                d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                            </svg>
                            <svg xmlns="http://www.w3.org/2000/svg" width="11" height="11" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                              <path
                                d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                            </svg>
                          </span>
                          <span class="text-warning">3.5</span>
                        </div>
                        <!-- text -->
                        <h3 class="mb-0 h4">Lisa D. Roloff</h3>
                        <span>Web Developer at Codescandy</span>
                      </div>
                    </div>
                  </div>
                  <!-- item -->
                  <div class="item">
                    <div class="card">
                      <div class="card-body text-center p-6">
                        <!-- img -->
                        <img src="../../assets/images/avatar/avatar-3.jpg" alt="avatar" class="avatar avatar-lg rounded-circle" />
                        <p class="mb-0 mt-3">“Praesent aliquet diam a ligula imperdiet commodo. Donec eleifend, orci et accumsan interdum, ipsum leo porta velit, a placerat neque ex id est.”</p>
                        <!-- rating -->
                        <div class="lh-1 mb-3 mt-4">
                          <span class="fs-6 align-top">
                            <svg xmlns="http://www.w3.org/2000/svg" width="11" height="11" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                              <path
                                d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                            </svg>
                            <svg xmlns="http://www.w3.org/2000/svg" width="11" height="11" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                              <path
                                d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                            </svg>
                            <svg xmlns="http://www.w3.org/2000/svg" width="11" height="11" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                              <path
                                d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                            </svg>
                            <svg xmlns="http://www.w3.org/2000/svg" width="11" height="11" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                              <path
                                d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                            </svg>
                            <svg xmlns="http://www.w3.org/2000/svg" width="11" height="11" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                              <path
                                d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                            </svg>
                          </span>
                          <span class="text-warning">4.0</span>
                        </div>
                        <!-- text -->
                        <h3 class="mb-0 h4">Leigh F. Keller</h3>
                        <span>Marketing Manager at EaseTemplate</span>
                      </div>
                    </div>
                  </div>
                  <!-- item -->
                  <div class="item">
                    <div class="card">
                      <div class="card-body text-center p-6">
                        <!-- img -->
                        <img src="../../assets/images/avatar/avatar-4.jpg" alt="avatar" class="avatar avatar-lg rounded-circle" />
                        <p class="mb-0 mt-3">
                          “The generated lorem Ipsum is therefore always free from repetition, injected humour, or words etc generate lorem Ipsum which looks racteristic reasonable.”
                        </p>
                        <!-- rating -->
                        <div class="lh-1 mb-3 mt-4">
                          <span class="fs-6 align-top">
                            <svg xmlns="http://www.w3.org/2000/svg" width="11" height="11" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                              <path
                                d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                            </svg>
                            <svg xmlns="http://www.w3.org/2000/svg" width="11" height="11" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                              <path
                                d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                            </svg>
                            <svg xmlns="http://www.w3.org/2000/svg" width="11" height="11" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                              <path
                                d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                            </svg>
                            <svg xmlns="http://www.w3.org/2000/svg" width="11" height="11" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                              <path
                                d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                            </svg>
                            <svg xmlns="http://www.w3.org/2000/svg" width="11" height="11" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                              <path
                                d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                            </svg>
                          </span>
                          <span class="text-warning">5.0</span>
                        </div>
                        <!-- text -->
                        <h3 class="mb-0 h4">Gladys Colbert</h3>
                        <span>Software Engineer at Palantir</span>
                      </div>
                    </div>
                  </div>
                  <div class="item">
                    <div class="card">
                      <div class="card-body text-center p-6">
                        <!-- img -->
                        <img src="../../assets/images/avatar/avatar-5.jpg" alt="avatar" class="avatar avatar-lg rounded-circle" />
                        <p class="mb-0 mt-3">“Vestibulum ante ipsum primis in faucibus orci luctus et ultrices posuere cubilia curae; Proin nec justo risus. Quisque ornare nisl eu mi fermentum”</p>
                        <div class="lh-1 mb-3 mt-4">
                          <!-- rating -->
                          <span class="fs-6 align-top">
                            <svg xmlns="http://www.w3.org/2000/svg" width="11" height="11" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                              <path
                                d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                            </svg>
                            <svg xmlns="http://www.w3.org/2000/svg" width="11" height="11" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                              <path
                                d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                            </svg>
                            <svg xmlns="http://www.w3.org/2000/svg" width="11" height="11" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                              <path
                                d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                            </svg>
                            <svg xmlns="http://www.w3.org/2000/svg" width="11" height="11" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                              <path
                                d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                            </svg>
                            <svg xmlns="http://www.w3.org/2000/svg" width="11" height="11" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                              <path
                                d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                            </svg>
                          </span>
                          <span class="text-warning">3.5</span>
                        </div>
                        <!-- text -->
                        <h3 class="mb-0 h4">Lisa D. Roloff</h3>
                        <span>Web Developer at Codescandy</span>
                      </div>
                    </div>
                  </div>
                  <div class="item">
                    <div class="card">
                      <div class="card-body text-center p-6">
                        <!-- img -->
                        <img src="../../assets/images/avatar/avatar-6.jpg" alt="avatar" class="avatar avatar-lg rounded-circle" />
                        <p class="mb-0 mt-3">“Praesent aliquet diam a ligula imperdiet commodo. Donec eleifend, orci et accumsan interdum, ipsum leo porta velit, a placerat neque ex id est.”</p>
                        <!-- rating -->
                        <div class="lh-1 mb-3 mt-4">
                          <span class="fs-6 align-top">
                            <svg xmlns="http://www.w3.org/2000/svg" width="11" height="11" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                              <path
                                d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                            </svg>
                            <svg xmlns="http://www.w3.org/2000/svg" width="11" height="11" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                              <path
                                d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                            </svg>
                            <svg xmlns="http://www.w3.org/2000/svg" width="11" height="11" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                              <path
                                d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                            </svg>
                            <svg xmlns="http://www.w3.org/2000/svg" width="11" height="11" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                              <path
                                d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                            </svg>
                            <svg xmlns="http://www.w3.org/2000/svg" width="11" height="11" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                              <path
                                d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                            </svg>
                          </span>
                          <span class="text-warning">4.5</span>
                        </div>
                        <!-- text -->
                        <h3 class="mb-0 h4">Leigh F. Keller</h3>
                        <span>Marketing Manager at EaseTemplate</span>
                      </div>
                    </div>
                  </div>
                </div>
                <ul class="controls-testimonial controls" id="sliderTestimonialControls">
                  <li class="prev">
                    <i class="fe fe-chevron-left"></i>
                  </li>
                  <li class="next ms-2">
                    <i class="fe fe-chevron-right"></i>
                  </li>
                </ul>
              </div>
            </div>
          </div>
        </div>
      </section>
    </main>
    
    <!-- Footer -->
    <x-footer-lang />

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
