<nav class="navbar navbar-expand-lg">
    <div class="container-fluid px-0">
        <x-luwsi-logo />
        <div class="order-lg-3 d-flex align-items-center">
            <div>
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
                    <a href="{{ route('login') }}" class="btn btn-outline-primary shadow-sm me-2 d-none d-md-block">Sign In</a>
                    <a href="{{ route('register') }}" class="btn btn-primary d-none d-md-block me-2 me-lg-0">Sign Up</a>
                </div>
            </div>
            <!-- Button -->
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

        <!-- Collapse -->
        <div class="collapse navbar-collapse" id="navbar-default">
            <ul class="navbar-nav">
                <!-- Browse -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarBrowse" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" data-display="static">Browse</a>
                    <ul class="dropdown-menu dropdown-menu-arrow" aria-labelledby="navbarBrowse">
                        <!-- Design -->
                        <li class="dropdown-submenu dropend">
                            <a class="dropdown-item dropdown-list-group-item dropdown-toggle" href="#">Design</a>
                            <ul class="dropdown-menu">
                                <li>
                                    <a class="dropdown-item" href="{{ route('course.category') }}">Graphic Design</a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('course.category') }}">Illustrator</a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('course.category') }}">UX / UI Design</a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('course.category') }}">Figma Design</a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('course.category') }}">Adobe XD</a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('course.category') }}">Sketch</a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('course.category') }}">Icon Design</a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('course.category') }}">Photoshop</a>
                                </li>
                            </ul>
                        </li>
                        <!-- Web Dev -->
                        <li class="dropdown-submenu dropend">
                            <a class="dropdown-item dropdown-list-group-item dropdown-toggle" href="#">Web Development</a>
                            <ul class="dropdown-menu">
                                <li>
                                    <a class="dropdown-item" href="{{ route('course.category') }}">HTML5</a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('course.category') }}">Bootstrap</a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('course.category') }}">Tailwind</a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('course.category') }}">JavaScript</a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('course.category') }}">Java</a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('course.category') }}">Python</a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('course.category') }}">Php</a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('course.category') }}">MySQL</a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('course.category') }}">Posgres</a>
                                </li>
                            </ul>
                        </li>
                        <!-- Frameworks -->
                        <li class="dropdown-submenu dropend">
                            <a class="dropdown-item dropdown-list-group-item dropdown-toggle" href="#">Frameworks</a>
                            <ul class="dropdown-menu">
                                <li>
                                    <a class="dropdown-item" href="{{ route('course.category') }}">jQuery</a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('course.category') }}">React</a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('course.category') }}">Vue</a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('course.category') }}">Laravel</a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('course.category') }}">Spring</a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('course.category') }}">Flask</a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('course.category') }}">Django</a>
                                </li>
                            </ul>
                        </li>
                        <li>
                            <a href="{{ route('course.category') }}" class="dropdown-item">Mobile App</a>
                        </li>
                        <li>
                            <a href="{{ route('course.category') }}" class="dropdown-item">Marketing</a>
                        </li>
                        <li>
                            <a href="{{ route('course.category') }}" class="dropdown-item">Business</a>
                        </li>
                        <li>
                            <a href="{{ route('course.category') }}" class="dropdown-item">Startup School</a>
                        </li>
                    </ul>
                </li>

                <!-- Landing -->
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