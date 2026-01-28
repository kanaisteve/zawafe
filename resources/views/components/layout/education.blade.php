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
    <title>Education | LuWSI</title>
    @stack('styles')
  </head>

  <body class="bg-white">
    <!-- Page content -->
    <!-- Navbar -->
    <!-- navbar login -->
    <nav class="navbar navbar-expand-lg shadow-none">
      <div class="container px-0">
        <x-luwsi-logo-circle :width="60" />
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
          <a href="{{ route('register') }}" class="btn btn-primary">Sign Up</a>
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
          <ul class="navbar-nav mx-auto">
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
                          <a href="{{ route('course.path.single') }}" class="dropdown-item">Path Single</a>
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
        </div>
      </div>
    </nav>

    <!-- section -->
    <main>
      {{ $slot }}
    </main>
    <!-- Footer -->
    <!-- footer -->
    <footer class="pt-5 pb-3">
      <div class="container">
        <div class="row justify-content-center text-center align-items-center">
          <div class="col-12 col-md-12 col-xxl-6 px-0">
            <div class="mb-4">
              <x-luwsi-logo />
              <p class="lead">Swena Star automates tedious event tasks freeing up your time to focus on delivering an exceptional event experience.</p>
            </div>
            <nav class="nav nav-footer justify-content-center">
              <a class="nav-link" href="{{ route('about') }}">About</a>
              <span class="my-2 vr opacity-50"></span>
              <a class="nav-link" href="{{ route('career.overview') }}">Careers</a>
              <span class="my-2 vr opacity-50"></span>
              <a class="nav-link" href="{{ route('contact') }}">Contact</a>
              <span class="my-2 vr opacity-50"></span>
              <a class="nav-link" href="{{ route('course.pricing') }}">Pricing</a>
              <span class="my-2 vr opacity-50"></span>
              <a class="nav-link" href="{{ route('blog') }}">Blog</a>
              <span class="my-2 vr opacity-50"></span>
              <a class="nav-link" href="#">Affilliate</a>
              <span class="my-2 vr opacity-50"></span>
              <a class="nav-link" href="{{ route('help.center') }}">Help</a>
              <span class="my-2 vr opacity-50"></span>
              <a class="nav-link" href="#">Investors</a>
            </nav>
          </div>
        </div>
        <!-- Desc -->
        <hr class="mt-6 mb-3" />
        <div class="row align-items-center">
          <!-- Desc -->
          <div class="col-lg-3 col-md-6 col-12">
            <span>
              ©
              <span id="copyright4">
                <script>
                  document.getElementById("copyright4").appendChild(document.createTextNode(new Date().getFullYear()));
                </script>
              </span>
              LuWSI. All Rights Reserved
            </span>
          </div>

          <!-- Links -->
          <div class="col-12 col-md-6 col-lg-7 d-lg-flex justify-content-center">
            <nav class="nav nav-footer">
              <a class="nav-link ps-0" href="#">Privacy Policy</a>
              <a class="nav-link px-2 px-md-0" href="#">Cookie Notice</a>

              <a class="nav-link" href="#">Terms of Use</a>
            </nav>
          </div>
          <div class="col-lg-2 col-md-12 col-12 d-lg-flex justify-content-end">
            <div>
              <!--Facebook-->
              <a href="#" class="me-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-facebook" viewBox="0 0 16 16">
                  <path
                    d="M16 8.049c0-4.446-3.582-8.05-8-8.05C3.58 0-.002 3.603-.002 8.05c0 4.017 2.926 7.347 6.75 7.951v-5.625h-2.03V8.05H6.75V6.275c0-2.017 1.195-3.131 3.022-3.131.876 0 1.791.157 1.791.157v1.98h-1.009c-.993 0-1.303.621-1.303 1.258v1.51h2.218l-.354 2.326H9.25V16c3.824-.604 6.75-3.934 6.75-7.951z" />
                </svg>
              </a>
              <!--Twitter-->
              <a href="#" class="me-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-twitter" viewBox="0 0 16 16">
                  <path
                    d="M5.026 15c6.038 0 9.341-5.003 9.341-9.334 0-.14 0-.282-.006-.422A6.685 6.685 0 0 0 16 3.542a6.658 6.658 0 0 1-1.889.518 3.301 3.301 0 0 0 1.447-1.817 6.533 6.533 0 0 1-2.087.793A3.286 3.286 0 0 0 7.875 6.03a9.325 9.325 0 0 1-6.767-3.429 3.289 3.289 0 0 0 1.018 4.382A3.323 3.323 0 0 1 .64 6.575v.045a3.288 3.288 0 0 0 2.632 3.218 3.203 3.203 0 0 1-.865.115 3.23 3.23 0 0 1-.614-.057 3.283 3.283 0 0 0 3.067 2.277A6.588 6.588 0 0 1 .78 13.58a6.32 6.32 0 0 1-.78-.045A9.344 9.344 0 0 0 5.026 15z" />
                </svg>
              </a>

              <!--GitHub-->
              <a href="#">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-github" viewBox="0 0 16 16">
                  <path
                    d="M8 0C3.58 0 0 3.58 0 8c0 3.54 2.29 6.53 5.47 7.59.4.07.55-.17.55-.38 0-.19-.01-.82-.01-1.49-2.01.37-2.53-.49-2.69-.94-.09-.23-.48-.94-.82-1.13-.28-.15-.68-.52-.01-.53.63-.01 1.08.58 1.23.82.72 1.21 1.87.87 2.33.66.07-.52.28-.87.51-1.07-1.78-.2-3.64-.89-3.64-3.95 0-.87.31-1.59.82-2.15-.08-.2-.36-1.02.08-2.12 0 0 .67-.21 2.2.82.64-.18 1.32-.27 2-.27.68 0 1.36.09 2 .27 1.53-1.04 2.2-.82 2.2-.82.44 1.1.16 1.92.08 2.12.51.56.82 1.27.82 2.15 0 3.07-1.87 3.75-3.65 3.95.29.25.54.73.54 1.48 0 1.07-.01 1.93-.01 2.2 0 .21.15.46.55.38A8.012 8.012 0 0 0 16 8c0-4.42-3.58-8-8-8z" />
                </svg>
              </a>
            </div>
          </div>
        </div>

        <!-- Links -->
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

    <script src="{{ asset('assets/libs/glightbox/dist/js/glightbox.min.js') }}"></script>
    <script src="{{ asset('assets/js/vendors/glight.js') }}"></script>
    @stack('scripts')
  </body>
</html>
