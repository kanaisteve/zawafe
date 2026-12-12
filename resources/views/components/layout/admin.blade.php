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
        <link rel="stylesheet" href="{{ asset('assets/css/theme.min.css') }}" />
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

        <title>Dashboard | Admin</title>
        @stack('styles')
    </head>

    <body>
        <!-- Wrapper -->
        <div id="db-wrapper">
            <!-- navbar vertical -->
            <!-- Sidebar -->
            <nav class="navbar-vertical navbar">
                <div class="vh-100" data-simplebar>
                    <!-- Brand logo -->
                    <a class="navbar-brand" href="/" style="filter: brightness(1) invert(0)">
                        <img src="{{ asset('assets/images/brand/logos/zawafe_logo.png') }}" 
                            width="60" 
                            alt="ZAWAFE" />
                    </a>

                    <!-- Navbar nav -->
                    <ul class="navbar-nav flex-column" id="sideNavbar">
                        @if(Auth::user()->hasRoles(['super-admin', 'admin']))
                            <!-- Dashboard -->
                            <li class="nav-item">
                                <a class="nav-link" href="#" data-bs-toggle="collapse" data-bs-target="#navDashboard" aria-expanded="false" aria-controls="navDashboard">
                                    <i class="nav-icon fe fe-home me-2"></i>
                                    Dashboard
                                </a>
                                <div id="navDashboard" class="collapse {{ request()->routeIs('admin.dashboard') || request()->routeIs('admin.analytics') ? 'show' : '' }}" data-bs-parent="#sideNavbar">
                                    <ul class="nav flex-column">
                                        <li class="nav-item">
                                            <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">Overview</a>
                                        </li>
                                        <!-- Nav item -->
                                        <li class="nav-item">
                                            <a class="nav-link {{ request()->routeIs('admin.analytics') ? 'active' : '' }}" href="{{ route('admin.analytics') }}">Analytics</a>
                                        </li>
                                    </ul>
                                </div>
                            </li>

                            <!-- Users -->
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.users.index') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">
                                    <i class="nav-icon fe fe-user me-2"></i>
                                    Users
                                </a>
                            </li>

                            <!-- Partners -->
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.partners.index') ? 'active' : '' }}" href="{{ route('admin.partners.index') }}">
                                    <i class="nav-icon fe fe-globe me-2"></i>
                                    Partners
                                </a>
                            </li>

                            <!-- Events -->
                            <li class="nav-item">
                                <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#navEvents" aria-expanded="false" aria-controls="navEvents">
                                    <i class="nav-icon fe fe-calendar me-2"></i>
                                    Events
                                </a>
                                <div id="navEvents" class="collapse {{ request()->routeIs('admin.events.*') ? 'show' : '' }}" data-bs-parent="#sideNavbar">
                                    <ul class="nav flex-column">
                                        <li class="nav-item">
                                            <a class="nav-link {{ request()->routeIs('admin.events.index') ? 'active' : '' }}" href="{{ route('admin.events.index') }}">All Events</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link {{ request()->routeIs('admin.event_categories.index') ? 'active' : '' }}" href="{{ route('admin.event_categories.index') }}">Event Categories</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" href="#">Event Schedule</a>
                                        </li>
                                    </ul>
                                </div>
                            </li>

                            <!-- Courses -->
                            <li class="nav-item">
                                <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#navCourses" aria-expanded="false" aria-controls="navCourses">
                                    <i class="nav-icon fe fe-book me-2"></i>
                                    Courses
                                </a>
                                <div id="navCourses" class="collapse {{ request()->routeIs('admin.courses.*') ? 'show' : '' }}" data-bs-parent="#sideNavbar">
                                    <ul class="nav flex-column">
                                        <li class="nav-item">
                                            <a class="nav-link {{ request()->routeIs('admin.courses.index') ? 'active' : '' }}" href="{{ route('admin.courses.index') }}">All Courses</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link {{ request()->routeIs('admin.courses.category') ? 'active' : '' }}" href="{{ route('admin.courses.category') }}">Courses Category</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link {{ request()->routeIs('admin.courses.category.single') ? 'active' : '' }}" href="{{ route('admin.courses.category.single') }}">Category Single</a>
                                        </li>
                                    </ul>
                                </div>
                            </li>
    
                            <!-- CMS -->
                            <li class="nav-item">
                                <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#navCMS" aria-expanded="false" aria-controls="navCMS">
                                    <i class="nav-icon fe fe-book-open me-2"></i>
                                    CMS
                                </a>
                                <div id="navCMS" class="collapse {{ request()->routeIs('admin.cms.*') ? 'show' : '' }}" data-bs-parent="#sideNavbar">
                                    <ul class="nav flex-column"> 
                                        <li class="nav-item">
                                            <a class="nav-link {{ request()->routeIs('admin.cms.overview') ? 'active' : '' }}" href="{{ route('admin.cms.overview') }}">Overview</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link {{ request()->routeIs('admin.cms.posts.index') ? 'active' : '' }}" href="{{ route('admin.cms.posts.index') }}">All Post</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link {{ request()->routeIs('admin.cms.posts.create') ? 'active' : '' }}" href="{{ route('admin.cms.posts.create') }}">New Post</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link {{ request()->routeIs('admin.cms.posts.category') ? 'active' : '' }}" href="{{ route('admin.cms.posts.category') }}">Category</a>
                                        </li>
                                    </ul>
                                </div>
                            </li>
    
                            <!-- Projects -->
                            <li class="nav-item">
                                <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#navProject" aria-expanded="false" aria-controls="navProject">
                                    <i class="nav-icon fe fe-file me-2"></i>
                                    Project
                                </a>
                                <div id="navProject" class="collapse {{ request()->routeIs('admin.projects.*') ? 'show' : '' }}" data-bs-parent="#sideNavbar">
                                    <ul class="nav flex-column">
                                        <li class="nav-item">
                                            <a class="nav-link {{ request()->routeIs('admin.projects.grid') ? 'active' : '' }}" href="{{ route('admin.projects.grid') }}">Grid</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link {{ request()->routeIs('admin.projects.index') ? 'active' : '' }}" href="{{ route('admin.projects.index') }}">List</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#navprojectSingle" aria-expanded="false" aria-controls="navprojectSingle">Single</a>
                                            <div id="navprojectSingle" class="collapse {{ request()->routeIs('admin.projects.overview') || request()->routeIs('admin.projects.tasks.index') || request()->routeIs('admin.projects.budget') || 
                                                request()->routeIs('admin.projects.team') || request()->routeIs('admin.projects.files') || request()->routeIs('admin.projects.summary')  ? 'show' : '' }}" data-bs-parent="#navProject">
                                                <ul class="nav flex-column">
                                                    <li class="nav-item">
                                                        <a class="nav-link {{ request()->routeIs('admin.projects.overview') ? 'active' : '' }}" href="{{ route('admin.projects.overview') }}">Overview</a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link {{ request()->routeIs('admin.projects.tasks.index') ? 'active' : '' }}" href="{{ route('admin.projects.tasks.index') }}">Task</a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link {{ request()->routeIs('admin.projects.budget') ? 'active' : '' }}" href="{{ route('admin.projects.budget') }}">Budget</a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link {{ request()->routeIs('admin.projects.team') ? 'active' : '' }}" href="{{ route('admin.projects.team') }}">Team</a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link {{ request()->routeIs('admin.projects.files') ? 'active' : '' }}" href="{{ route('admin.projects.files') }}">Files</a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link {{ request()->routeIs('admin.projects.summary') ? 'active' : '' }}" href="{{ route('admin.projects.summary') }}">Summary</a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link {{ request()->routeIs('admin.projects.create') ? 'active' : '' }}" href="{{ route('admin.projects.create') }}">Create Project</a>
                                        </li>
                                    </ul>
                                </div>
                            </li>
    
                            <!-- Authentication -->
                            <li class="nav-item">
                                <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#navAuthentication" aria-expanded="false" aria-controls="navAuthentication">
                                    <i class="nav-icon fe fe-lock me-2"></i>
                                    Authentication
                                </a>
                                <div id="navAuthentication" class="collapse {{ request()->routeIs('admin.notification.history') ? 'show' : '' }}" data-bs-parent="#sideNavbar">
                                    <ul class="nav flex-column">
                                        <li class="nav-item">
                                            <a class="nav-link" href="{{ route('login') }}">Sign In</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" href="{{ route('register') }}">Sign Up</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" href="{{ route('password.request') }}">Forget Password</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link {{ request()->routeIs('admin.notification.history') ? 'active' : '' }}" href="{{ route('admin.notification.history') }}">Notifications</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" href="{{ route('error.404') }}">404 Error</a>
                                        </li>
                                    </ul>
                                </div>
                            </li>
    
                            <!-- Ecommerce -->
                            <li class="nav-item">
                                <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#navecommerce" aria-expanded="false" aria-controls="navecommerce">
                                    <i class="nav-icon fe fe-shopping-bag me-2"></i>
                                    Ecommerce
                                </a>
                                <div id="navecommerce" class="collapse {{ request()->routeIs('admin.ecommerce.*') ? 'show' : '' }}" data-bs-parent="#sideNavbar">
                                    <ul class="nav flex-column">
                                    <li class="nav-item">
                                        <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#navproduct" aria-expanded="false" aria-controls="navproduct">Product</a>
                                        <div id="navproduct" class="collapse {{ request()->routeIs('admin.ecommerce.products.*') ? 'show' : '' }}" data-bs-parent="#navProduct">
                                            <ul class="nav flex-column">
                                                <li class="nav-item">
                                                    <a class="nav-link {{ request()->routeIs('admin.ecommerce.products.grid') ? 'active' : '' }}" href="{{ route('admin.ecommerce.products.grid') }}">Grid</a>
                                                </li>
                                                <li class="nav-item">
                                                    <a class="nav-link {{ request()->routeIs('admin.ecommerce.products.grid.sidebar') ? 'active' : '' }}" href="{{ route('admin.ecommerce.products.grid.sidebar') }}">Grid Sidebar</a>
                                                </li>
                                                <li class="nav-item">
                                                    <a class="nav-link {{ request()->routeIs('admin.ecommerce.products.index') ? 'active' : '' }}" href="{{ route('admin.ecommerce.products.index') }}">Products</a>
                                                </li>
                                                <li class="nav-item">
                                                    <a class="nav-link {{ request()->routeIs('admin.ecommerce.products.single') ? 'active' : '' }}" href="{{ route('admin.ecommerce.products.single') }}">Product Single</a>
                                                </li>
                                                <li class="nav-item">
                                                    <a class="nav-link {{ request()->routeIs('admin.ecommerce.products.single.v2') ? 'active' : '' }}" href="{{ route('admin.ecommerce.products.single.v2') }}">Product Single v2</a>
                                                </li>
                                                <li class="nav-item">
                                                    <a class="nav-link {{ request()->routeIs('admin.ecommerce.products.create') ? 'active' : '' }}" href="{{ route('admin.ecommerce.products.create') }}">Add Product</a>
                                                </li>
                                            </ul>
                                        </div>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link {{ request()->routeIs('admin.ecommerce.cart') ? 'active' : '' }}" href="{{ route('admin.ecommerce.cart') }}">Shopping Cart</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link {{ request()->routeIs('admin.ecommerce.checkout') ? 'active' : '' }}" href="{{ route('admin.ecommerce.checkout') }}">Checkout</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link {{ request()->routeIs('admin.ecommerce.orders.index') ? 'active' : '' }}" href="{{ route('admin.ecommerce.orders.index') }}">Order</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link {{ request()->routeIs('admin.ecommerce.orders.show') ? 'active' : '' }}" href="{{ route('admin.ecommerce.orders.show') }}">Order Single</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link {{ request()->routeIs('admin.ecommerce.orders.history') ? 'active' : '' }}" href="{{ route('admin.ecommerce.orders.history') }}">Order History</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link {{ request()->routeIs('admin.ecommerce.orders.summary') ? 'active' : '' }}" href="{{ route('admin.ecommerce.orders.summary') }}">Order Summary</a>
                                    </li>
    
                                    <li class="nav-item">
                                        <a class="nav-link {{ request()->routeIs('admin.ecommerce.customers.index') ? 'active' : '' }}" href="{{ route('admin.ecommerce.customers.index') }}">Customers</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link {{ request()->routeIs('admin.ecommerce.customers.show') ? 'active' : '' }}" href="{{ route('admin.ecommerce.customers.show') }}">Customer Single</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link {{ request()->routeIs('admin.ecommerce.customers.create') ? 'active' : '' }}" href="{{ route('admin.ecommerce.customers.create') }}">Add Customer</a>
                                    </li>
                                    </ul>
                                </div>
                            </li>
    
                            <!-- Layouts -->
                            <li class="nav-item">
                                <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#navlayouts" aria-expanded="false" aria-controls="navlayouts">
                                    <i class="nav-icon fe fe-layout me-2"></i>
                                    Layouts
                                </a>
                                <div id="navlayouts" class="collapse {{ request()->routeIs('admin.layouts.*') ? 'show' : '' }}" data-bs-parent="#sideNavbar">
                                    <ul class="nav flex-column">
                                        <li class="nav-item">
                                            <a class="nav-link {{ request()->routeIs('admin.layouts.vertical') ? 'active' : '' }}" href="{{ route('admin.layouts.vertical') }}">Vertical</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link {{ request()->routeIs('admin.layouts.horizontal') ? 'active' : '' }}" href="{{ route('admin.layouts.horizontal') }}">Horizontal</a>
                                        </li>
    
                                        <li class="nav-item">
                                            <a class="nav-link {{ request()->routeIs('admin.layouts.compact') ? 'active' : '' }}" href="{{ route('admin.layouts.compact') }}">Compact</a>
                                        </li>
                                    </ul>
                                </div>
                            </li>

                            <!-- Divider -->
                            <li class="nav-item">
                                <div class="nav-divider"></div>
                            </li>
    
                            <!-- Apps Label -->
                            <li class="nav-item">
                                <div class="navbar-heading">Apps</div>
                            </li>
    
                            <!-- Chat -->
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.chat.app') ? 'active' : '' }}" href="{{ route('admin.chat.app') }}">
                                    <i class="nav-icon fe fe-message-square me-2"></i>
                                    Chat
                                </a>
                            </li>
    
                            <!-- Todo -->
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.tasks.kanban') ? 'active' : '' }}" href="{{ route('admin.tasks.kanban') }}">
                                    <span>
                                        <svg
                                            xmlns="http://www.w3.org/2000/svg"
                                            width="16"
                                            height="16"
                                            viewBox="0 0 24 24"
                                            fill="none"
                                            stroke="currentColor"
                                            stroke-width="2"
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            class="feather feather-trello">
                                            <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                                            <rect x="7" y="7" width="3" height="9"></rect>
                                            <rect x="14" y="7" width="3" height="5"></rect>
                                        </svg>
                                    </span>
                                    <span class="ms-2">Task</span>
                                </a>
                            </li>
    
                            <!-- Mail -->
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.mail.inbox') ? 'active' : '' }}" href="{{ route('admin.mail.inbox') }}">
                                    <span>
                                        <svg
                                            xmlns="http://www.w3.org/2000/svg"
                                            width="16"
                                            height="16"
                                            viewBox="0 0 24 24"
                                            fill="none"
                                            stroke="currentColor"
                                            stroke-width="2"
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            class="feather feather-mail">
                                            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                                            <polyline points="22,6 12,13 2,6"></polyline>
                                        </svg>
                                    </span>
                                    <span class="ms-2">Mail</span>
                                </a>
                            </li>
    
                            <!-- Calendar -->
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.events.calendar') ? 'active' : '' }}" href="{{ route('admin.events.calendar') }}">
                                    <span>
                                    <svg
                                        xmlns="http://www.w3.org/2000/svg"
                                        width="16"
                                        height="16"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="2"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        class="feather feather-calendar">
                                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                        <line x1="16" y1="2" x2="16" y2="6"></line>
                                        <line x1="8" y1="2" x2="8" y2="6"></line>
                                        <line x1="3" y1="10" x2="21" y2="10"></line>
                                    </svg>
                                    </span>
                                    <span class="ms-2">Calendar</span>
                                </a>
                            </li>
    
                            <li class="nav-item">
                                <div class="nav-divider"></div>
                            </li>
                            
                            <!-- Components -->
                            <li class="nav-item">
                                <div class="navbar-heading">Components</div>
                            </li>
    
                            <!-- Tables -->
                            <li class="nav-item">
                                <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#navTables" aria-expanded="false" aria-controls="navTables">
                                    <i class="nav-icon fe fe-database me-2"></i>
                                    Tables
                                </a>
                                <div id="navTables" class="collapse {{ request()->routeIs('admin.components.tables.*') ? 'show' : '' }}" data-bs-parent="#sideNavbar">
                                    <ul class="nav flex-column">
                                        <li class="nav-item">
                                            <a class="nav-link {{ request()->routeIs('admin.components.tables.basic') ? 'active' : '' }}" href="{{ route('admin.components.tables.basic') }}">Basic</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link {{ request()->routeIs('admin.components.tables.datatables') ? 'active' : '' }}" href="{{ route('admin.components.tables.datatables') }}">Data Tables</a>
                                        </li>
                                    </ul>
                                </div>
                            </li>
    
                            <!-- Help Center -->
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('help.center') }}">
                                    <i class="nav-icon fe fe-help-circle me-2"></i>
                                    Help Center
                                </a>
                            </li>
    
                            <!-- Site Setting -->
                            <li class="nav-item">
                                <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#navSiteSetting" aria-expanded="false" aria-controls="navSiteSetting">
                                    <i class="nav-icon fe fe-settings me-2"></i>
                                    Site Setting
                                </a>
                                <div id="navSiteSetting" class="collapse {{ request()->routeIs('admin.settings.*') ? 'show' : '' }}" data-bs-parent="#sideNavbar">
                                    <ul class="nav flex-column">
                                        <li class="nav-item">
                                            <a class="nav-link {{ request()->routeIs('admin.settings.general') ? 'active' : '' }}" href="{{ route('admin.settings.general') }}">General</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link {{ request()->routeIs('admin.settings.google') ? 'active' : '' }}" href="{{ route('admin.settings.google') }}">Google</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link {{ request()->routeIs('admin.settings.social') ? 'active' : '' }}" href="{{ route('admin.settings.social') }}">Social</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link {{ request()->routeIs('admin.settings.social.login') ? 'active' : '' }}" href="{{ route('admin.settings.social.login') }}">Social Login</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link {{ request()->routeIs('admin.settings.payment') ? 'active' : '' }}" href="{{ route('admin.settings.payment') }}">Payment</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link {{ request()->routeIs('admin.settings.smtp') ? 'active' : '' }}" href="{{ route('admin.settings.smtp') }}">SMPT</a>
                                        </li>
                                    </ul>
                                </div>
                            </li>
    
                            <!-- Divider -->
                            <li class="nav-item">
                                <div class="nav-divider"></div>
                            </li>
    
                            <!-- Documentation -->
                            <li class="nav-item">
                                <div class="navbar-heading">Documentation</div>
                            </li>
                            <!-- Nav item -->
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('docs.index') }}">
                                    <i class="nav-icon fe fe-clipboard me-2"></i>
                                    Documentation
                                </a>
                            </li>
                            <!-- Changelog -->
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('docs.index') }}">
                                    <i class="nav-icon fe fe-git-pull-request me-2"></i>
                                    Changelog
                                    <span class="text-primary ms-1" id="changelog"></span>
                                </a>
                            </li>

                        @elseif(Auth::user()->hasRoles(['monitoring-and-evaluation-officer']))

                            <!-- Dashboard -->
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                                    <i class="nav-icon fe fe-home me-2"></i>
                                    Dashboard
                                </a>
                            </li>

                            <!-- Users -->
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.users.index') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">
                                    <i class="nav-icon fe fe-user me-2"></i>
                                    Users
                                </a>
                            </li>

                            <!-- Partners -->
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.partners.index') ? 'active' : '' }}" href="{{ route('admin.partners.index') }}">
                                    <i class="nav-icon fe fe-globe me-2"></i>
                                    Partners
                                </a>
                            </li>

                            <!-- Events -->
                            <li class="nav-item">
                                <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#navEvents" aria-expanded="false" aria-controls="navEvents">
                                    <i class="nav-icon fe fe-calendar me-2"></i>
                                    Events
                                </a>
                                <div id="navEvents" class="collapse {{ request()->routeIs('admin.events.*') ? 'show' : '' }}" data-bs-parent="#sideNavbar">
                                    <ul class="nav flex-column">
                                        <li class="nav-item">
                                            <a class="nav-link {{ request()->routeIs('admin.events.index') ? 'active' : '' }}" href="{{ route('admin.events.index') }}">All Events</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link {{ request()->routeIs('admin.event_categories.index') ? 'active' : '' }}" href="{{ route('admin.event_categories.index') }}">Event Categories</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" href="#">Event Schedule</a>
                                        </li>
                                    </ul>
                                </div>
                            </li>

                            <!-- Registrations -->
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.registrations.index') ? 'active' : '' }}" href="{{ route('admin.registrations.index') }}">
                                    <i class="nav-icon fe fe-book-open me-2"></i>
                                    Registrations
                                </a>
                            </li>

                            <!-- Tickets -->
                            <li class="nav-item">
                                <a class="nav-link" href="#">
                                    <i class="nav-icon fe fe-compass me-2"></i>
                                    Tickets
                                </a>
                            </li>

                            <!-- Venues -->
                            <li class="nav-item">
                                <a class="nav-link" href="#">
                                    <i class="nav-icon fe fe-map-pin me-2"></i>
                                    Venues
                                </a>
                            </li>

                            <!-- Documents -->
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.documents.index') ? 'active' : '' }}" href="{{ route('admin.documents.index') }}">
                                    <i class="nav-icon fe fe-folder me-2"></i>
                                    Documents
                                </a>
                            </li>

                            <!-- Finance -->
                            <li class="nav-item">
                                <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#navFinance" aria-expanded="false" aria-controls="navFinance">
                                    <i class="nav-icon fe fe-credit-card me-2"></i>
                                    Finances
                                </a>
                                <div id="navFinance" class="collapse" data-bs-parent="#sideNavbar">
                                    <ul class="nav flex-column">
                                        <li class="nav-item">
                                            <a class="nav-link" href="{{ route('admin.events.index') }}">Budget</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" href="{{ route('admin.event_categories.index') }}">Expenses</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" href="{{ route('admin.events.category.single') }}">Ticket Sales</a>
                                        </li>
                                    </ul>
                                </div>
                            </li>

                            <!-- Notifications -->
                            <li class="nav-item">
                                <a class="nav-link" href="#">
                                    <i class="nav-icon fe fe-bell me-2"></i>
                                    Notifications
                                </a>
                            </li>

                            <!-- Reports -->
                            <li class="nav-item">
                                <a class="nav-link" href="#">
                                    <i class="nav-icon fe fe-bar-chart-2 me-2"></i>
                                    Reports
                                </a>
                            </li>

                            <!-- Users -->
                            {{-- <li class="nav-item">
                                <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#navProfile" aria-expanded="false" aria-controls="navProfile">
                                    <i class="nav-icon fe fe-user me-2"></i>
                                    User
                                </a>
                                <div id="navProfile" class="collapse {{ request()->routeIs('admin.users.*') ? 'show' : '' }}" data-bs-parent="#sideNavbar">
                                    <ul class="nav flex-column">
                                        <li class="nav-item">
                                            <a class="nav-link {{ request()->routeIs('admin.users.index') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">All Users</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link {{ request()->routeIs('admin.users.participants') ? 'active' : '' }}" href="{{ route('admin.users.participants') }}">Participants</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link {{ request()->routeIs('admin.users.organizers') ? 'active' : '' }}" href="{{ route('admin.users.organizers') }}">Organizers</a>
                                        </li>
                                    <li class="nav-item">
                                        <a class="nav-link {{ request()->routeIs('admin.users.speakers') ? 'active' : '' }}" href="{{ route('admin.users.speakers') }}">Speakers</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link {{ request()->routeIs('admin.users.partners') ? 'active' : '' }}" href="{{ route('admin.users.partners') }}">Partners</a>
                                    </li>
                                    </ul>
                                </div>
                            </li> --}}

                            <!-- Divider -->
                            <li class="nav-item">
                                <div class="nav-divider"></div>
                            </li>
    
                            <!-- Apps Label -->
                            <li class="nav-item">
                                <div class="navbar-heading">Apps</div>
                            </li>
    
                            <!-- CMS -->
                            <li class="nav-item">
                                <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#navCMS" aria-expanded="false" aria-controls="navCMS">
                                    <i class="nav-icon fe fe-book-open me-2"></i>
                                    CMS
                                </a>
                                <div id="navCMS" class="collapse {{ request()->routeIs('admin.cms.*') ? 'show' : '' }}" data-bs-parent="#sideNavbar">
                                    <ul class="nav flex-column"> 
                                        <li class="nav-item">
                                            <a class="nav-link {{ request()->routeIs('admin.cms.overview') ? 'active' : '' }}" href="{{ route('admin.cms.overview') }}">Overview</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link {{ request()->routeIs('admin.cms.posts.index') ? 'active' : '' }}" href="{{ route('admin.cms.posts.index') }}">All Post</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link {{ request()->routeIs('admin.cms.posts.create') ? 'active' : '' }}" href="{{ route('admin.cms.posts.create') }}">New Post</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link {{ request()->routeIs('admin.cms.posts.category') ? 'active' : '' }}" href="{{ route('admin.cms.posts.category') }}">Category</a>
                                        </li>
                                    </ul>
                                </div>
                            </li>
    
                            <!-- Projects -->
                            <li class="nav-item">
                                <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#navProject" aria-expanded="false" aria-controls="navProject">
                                    <i class="nav-icon fe fe-file me-2"></i>
                                    Project
                                </a>
                                <div id="navProject" class="collapse {{ request()->routeIs('admin.projects.*') ? 'show' : '' }}" data-bs-parent="#sideNavbar">
                                    <ul class="nav flex-column">
                                        <li class="nav-item">
                                            <a class="nav-link {{ request()->routeIs('admin.projects.grid') ? 'active' : '' }}" href="{{ route('admin.projects.grid') }}">Grid</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link {{ request()->routeIs('admin.projects.index') ? 'active' : '' }}" href="{{ route('admin.projects.index') }}">List</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#navprojectSingle" aria-expanded="false" aria-controls="navprojectSingle">Single</a>
                                            <div id="navprojectSingle" class="collapse {{ request()->routeIs('admin.projects.overview') || request()->routeIs('admin.projects.tasks.index') || request()->routeIs('admin.projects.budget') || 
                                                request()->routeIs('admin.projects.team') || request()->routeIs('admin.projects.files') || request()->routeIs('admin.projects.summary')  ? 'show' : '' }}" data-bs-parent="#navProject">
                                                <ul class="nav flex-column">
                                                    <li class="nav-item">
                                                        <a class="nav-link {{ request()->routeIs('admin.projects.overview') ? 'active' : '' }}" href="{{ route('admin.projects.overview') }}">Overview</a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link {{ request()->routeIs('admin.projects.tasks.index') ? 'active' : '' }}" href="{{ route('admin.projects.tasks.index') }}">Task</a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link {{ request()->routeIs('admin.projects.budget') ? 'active' : '' }}" href="{{ route('admin.projects.budget') }}">Budget</a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link {{ request()->routeIs('admin.projects.team') ? 'active' : '' }}" href="{{ route('admin.projects.team') }}">Team</a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link {{ request()->routeIs('admin.projects.files') ? 'active' : '' }}" href="{{ route('admin.projects.files') }}">Files</a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link {{ request()->routeIs('admin.projects.summary') ? 'active' : '' }}" href="{{ route('admin.projects.summary') }}">Summary</a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link {{ request()->routeIs('admin.projects.create') ? 'active' : '' }}" href="{{ route('admin.projects.create') }}">Create Project</a>
                                        </li>
                                    </ul>
                                </div>
                            </li>
    
                            <!-- Mail -->
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.mail.inbox') ? 'active' : '' }}" href="{{ route('admin.mail.inbox') }}">
                                    <span>
                                        <svg
                                            xmlns="http://www.w3.org/2000/svg"
                                            width="16"
                                            height="16"
                                            viewBox="0 0 24 24"
                                            fill="none"
                                            stroke="currentColor"
                                            stroke-width="2"
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            class="feather feather-mail">
                                            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                                            <polyline points="22,6 12,13 2,6"></polyline>
                                        </svg>
                                    </span>
                                    <span class="ms-2">Mail</span>
                                </a>
                            </li>
    
                            <!-- Calendar -->
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.events.calendar') ? 'active' : '' }}" href="{{ route('admin.events.calendar') }}">
                                    <span>
                                    <svg
                                        xmlns="http://www.w3.org/2000/svg"
                                        width="16"
                                        height="16"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="2"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        class="feather feather-calendar">
                                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                        <line x1="16" y1="2" x2="16" y2="6"></line>
                                        <line x1="8" y1="2" x2="8" y2="6"></line>
                                        <line x1="3" y1="10" x2="21" y2="10"></line>
                                    </svg>
                                    </span>
                                    <span class="ms-2">Calendar</span>
                                </a>
                            </li>
                        @elseif(Auth::user()->hasRole('communications-officer'))

                            <!-- Dashboard -->
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('communications.dashboard') ? 'active' : '' }}" href="{{ route('communications.dashboard') }}">
                                    <i class="nav-icon fe fe-home me-2"></i>
                                    Dashboard
                                </a>
                            </li>

                            <!-- Partners -->
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.partners.index') ? 'active' : '' }}" href="{{ route('admin.partners.index') }}">
                                    <i class="nav-icon fe fe-globe me-2"></i>
                                    Partners
                                </a>
                            </li>

                            <!-- Events -->
                            <li class="nav-item">
                                <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#navEvents" aria-expanded="false" aria-controls="navEvents">
                                    <i class="nav-icon fe fe-calendar me-2"></i>
                                    Events
                                </a>
                                <div id="navEvents" class="collapse {{ request()->routeIs('admin.events.*') ? 'show' : '' }}" data-bs-parent="#sideNavbar">
                                    <ul class="nav flex-column">
                                        <li class="nav-item">
                                            <a class="nav-link {{ request()->routeIs('admin.events.index') ? 'active' : '' }}" href="{{ route('admin.events.index') }}">All Events</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link {{ request()->routeIs('admin.event_categories.index') ? 'active' : '' }}" href="{{ route('admin.event_categories.index') }}">Event Categories</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" href="#">Event Schedule</a>
                                        </li>
                                    </ul>
                                </div>
                            </li>

                            <!-- Registrations -->
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.registrations.index') ? 'active' : '' }}" href="{{ route('admin.registrations.index') }}">
                                    <i class="nav-icon fe fe-book-open me-2"></i>
                                    Registrations
                                </a>
                            </li>

                            <!-- Documents -->
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.documents.index') ? 'active' : '' }}" href="{{ route('admin.documents.index') }}">
                                    <i class="nav-icon fe fe-folder me-2"></i>
                                    Documents
                                </a>
                            </li>

                            <!-- Finance -->
                            <li class="nav-item">
                                <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#navFinance" aria-expanded="false" aria-controls="navFinance">
                                    <i class="nav-icon fe fe-credit-card me-2"></i>
                                    Finances
                                </a>
                                <div id="navFinance" class="collapse" data-bs-parent="#sideNavbar">
                                    <ul class="nav flex-column">
                                        <li class="nav-item">
                                            <a class="nav-link" href="{{ route('admin.events.index') }}">Budget</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" href="{{ route('admin.event_categories.index') }}">Expenses</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" href="{{ route('admin.events.category.single') }}">Ticket Sales</a>
                                        </li>
                                    </ul>
                                </div>
                            </li>

                            <!-- Notifications -->
                            <li class="nav-item">
                                <a class="nav-link" href="#">
                                    <i class="nav-icon fe fe-bell me-2"></i>
                                    Notifications
                                </a>
                            </li>

                            <!-- Reports -->
                            <li class="nav-item">
                                <a class="nav-link" href="#">
                                    <i class="nav-icon fe fe-bar-chart-2 me-2"></i>
                                    Reports
                                </a>
                            </li>

                            <!-- Divider -->
                            <li class="nav-item">
                                <div class="nav-divider"></div>
                            </li>
    
                            <!-- Apps Label -->
                            <li class="nav-item">
                                <div class="navbar-heading">Apps</div>
                            </li>
    
                            <!-- CMS -->
                            <li class="nav-item">
                                <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#navCMS" aria-expanded="false" aria-controls="navCMS">
                                    <i class="nav-icon fe fe-book-open me-2"></i>
                                    CMS
                                </a>
                                <div id="navCMS" class="collapse {{ request()->routeIs('admin.cms.*') ? 'show' : '' }}" data-bs-parent="#sideNavbar">
                                    <ul class="nav flex-column"> 
                                        <li class="nav-item">
                                            <a class="nav-link {{ request()->routeIs('admin.cms.overview') ? 'active' : '' }}" href="{{ route('admin.cms.overview') }}">Overview</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link {{ request()->routeIs('admin.cms.posts.index') ? 'active' : '' }}" href="{{ route('admin.cms.posts.index') }}">All Post</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link {{ request()->routeIs('admin.cms.posts.create') ? 'active' : '' }}" href="{{ route('admin.cms.posts.create') }}">New Post</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link {{ request()->routeIs('admin.cms.posts.category') ? 'active' : '' }}" href="{{ route('admin.cms.posts.category') }}">Category</a>
                                        </li>
                                    </ul>
                                </div>
                            </li>
    
                            <!-- Projects -->
                            <li class="nav-item">
                                <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#navProject" aria-expanded="false" aria-controls="navProject">
                                    <i class="nav-icon fe fe-file me-2"></i>
                                    Project
                                </a>
                                <div id="navProject" class="collapse {{ request()->routeIs('admin.projects.*') ? 'show' : '' }}" data-bs-parent="#sideNavbar">
                                    <ul class="nav flex-column">
                                        <li class="nav-item">
                                            <a class="nav-link {{ request()->routeIs('admin.projects.grid') ? 'active' : '' }}" href="{{ route('admin.projects.grid') }}">Grid</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link {{ request()->routeIs('admin.projects.index') ? 'active' : '' }}" href="{{ route('admin.projects.index') }}">List</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#navprojectSingle" aria-expanded="false" aria-controls="navprojectSingle">Single</a>
                                            <div id="navprojectSingle" class="collapse {{ request()->routeIs('admin.projects.overview') || request()->routeIs('admin.projects.tasks.index') || request()->routeIs('admin.projects.budget') || 
                                                request()->routeIs('admin.projects.team') || request()->routeIs('admin.projects.files') || request()->routeIs('admin.projects.summary')  ? 'show' : '' }}" data-bs-parent="#navProject">
                                                <ul class="nav flex-column">
                                                    <li class="nav-item">
                                                        <a class="nav-link {{ request()->routeIs('admin.projects.overview') ? 'active' : '' }}" href="{{ route('admin.projects.overview') }}">Overview</a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link {{ request()->routeIs('admin.projects.tasks.index') ? 'active' : '' }}" href="{{ route('admin.projects.tasks.index') }}">Task</a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link {{ request()->routeIs('admin.projects.budget') ? 'active' : '' }}" href="{{ route('admin.projects.budget') }}">Budget</a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link {{ request()->routeIs('admin.projects.team') ? 'active' : '' }}" href="{{ route('admin.projects.team') }}">Team</a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link {{ request()->routeIs('admin.projects.files') ? 'active' : '' }}" href="{{ route('admin.projects.files') }}">Files</a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link {{ request()->routeIs('admin.projects.summary') ? 'active' : '' }}" href="{{ route('admin.projects.summary') }}">Summary</a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link {{ request()->routeIs('admin.projects.create') ? 'active' : '' }}" href="{{ route('admin.projects.create') }}">Create Project</a>
                                        </li>
                                    </ul>
                                </div>
                            </li>
    
                            <!-- Mail -->
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.mail.inbox') ? 'active' : '' }}" href="{{ route('admin.mail.inbox') }}">
                                    <span>
                                        <svg
                                            xmlns="http://www.w3.org/2000/svg"
                                            width="16"
                                            height="16"
                                            viewBox="0 0 24 24"
                                            fill="none"
                                            stroke="currentColor"
                                            stroke-width="2"
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            class="feather feather-mail">
                                            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                                            <polyline points="22,6 12,13 2,6"></polyline>
                                        </svg>
                                    </span>
                                    <span class="ms-2">Mail</span>
                                </a>
                            </li>
    
                            <!-- Calendar -->
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.events.calendar') ? 'active' : '' }}" href="{{ route('admin.events.calendar') }}">
                                    <span>
                                    <svg
                                        xmlns="http://www.w3.org/2000/svg"
                                        width="16"
                                        height="16"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="2"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        class="feather feather-calendar">
                                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                        <line x1="16" y1="2" x2="16" y2="6"></line>
                                        <line x1="8" y1="2" x2="8" y2="6"></line>
                                        <line x1="3" y1="10" x2="21" y2="10"></line>
                                    </svg>
                                    </span>
                                    <span class="ms-2">Calendar</span>
                                </a>
                            </li>
                        @elseif(Auth::user()->hasRoles(['student', 'participant']))
                            
                            <!-- Dashboard -->
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('participant.dashboard') ? 'active' : '' }}" href="{{ route('participant.dashboard') }}">
                                    <i class="nav-icon fe fe-home me-2"></i>
                                    Dashboard
                                </a>
                            </li>
                            
                            <!-- My Registrations -->
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('participant.dashboard') ? 'active' : '' }}" href="{{ route('participant.dashboard') }}">
                                    <i class="nav-icon fe fe-home me-2"></i>
                                    My Registrations
                                </a>
                            </li>
    
                            <!-- Event Schedule -->
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.events.calendar') ? 'active' : '' }}" href="{{ route('admin.events.calendar') }}">
                                    <span>
                                    <svg
                                        xmlns="http://www.w3.org/2000/svg"
                                        width="16"
                                        height="16"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="2"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        class="feather feather-calendar">
                                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                        <line x1="16" y1="2" x2="16" y2="6"></line>
                                        <line x1="8" y1="2" x2="8" y2="6"></line>
                                        <line x1="3" y1="10" x2="21" y2="10"></line>
                                    </svg>
                                    </span>
                                    <span class="ms-2">Event Schedule</span>
                                </a>
                            </li>
                            
                            <!-- Speakers -->
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('participant.dashboard') ? 'active' : '' }}" href="{{ route('participant.dashboard') }}">
                                    <i class="nav-icon fe fe-home me-2"></i>
                                    Speakers
                                </a>
                            </li>
                            
                            <!-- Networking & Community -->
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('participant.dashboard') ? 'active' : '' }}" href="{{ route('participant.dashboard') }}">
                                    <i class="nav-icon fe fe-home me-2"></i>
                                    Networking & Community
                                </a>
                            </li>
                        @else

                        @endif
                    </ul>

                    <!-- Unlimited Access -->
                    {{-- <div class="card bg-dark-primary shadow-none text-center mx-4 my-8">
                        <div class="card-body py-6">
                            <img src="{{ asset('assets/images/background/giftbox.png') }}" alt="" />
                            <div class="mt-4">
                                <h5 class="text-white">Unlimited Access</h5>
                                <p class="text-white-50 fs-6">Upgrade your plan from a Free trial, to select ‘Business Plan’. Start Now</p>
                                <a href="#" class="btn btn-white btn-sm mt-2">Upgrade Now</a>
                            </div>
                        </div>
                    </div> --}}
                </div>
            </nav>

            <!-- Page Content -->
            <main id="page-content">
                <div class="header">
                    <!-- navbar -->
                    <nav class="navbar-default navbar navbar-expand-lg">
                        <a id="nav-toggle" href="#">
                            <i class="fe fe-menu"></i>
                        </a>
                        <div class="ms-lg-3 d-none d-md-none d-lg-block">
                            <!-- Form -->
                            <form class="d-flex align-items-center">
                                <span class="position-absolute ps-3 search-icon">
                                <i class="fe fe-search"></i>
                                </span>
                                <input type="search" class="form-control ps-6" placeholder="Search Entire Dashboard" />
                            </form>
                        </div>
                        <!--Navbar nav -->
                        <div class="ms-auto d-flex">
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
                            
                            <ul class="navbar-nav navbar-right-wrap ms-2 d-flex nav-top-wrap">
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
                                            <ul class="list-group list-group-flush" data-simplebar style="max-height: 300px">
                                                <li class="list-group-item bg-light">
                                                    <div class="row">
                                                        <div class="col">
                                                        <a class="text-body" href="#">
                                                            <div class="d-flex">
                                                            <img src="{{ asset('assets/images/avatar/avatar-1.jpg') }}" alt="" class="avatar-md rounded-circle" />
                                                            <div class="ms-3">
                                                                <h5 class="fw-bold mb-1">Kristin Watson:</h5>
                                                                <p class="mb-3">Krisitn Watsan like your comment on course Javascript Introduction!</p>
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
                                                                <p class="mb-3">Just launched a new Courses React for Beginner.</p>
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
                                                                <p class="mb-3">Krisitn Watsan like your comment on course Javascript Introduction!</p>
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
                                                                <p class="mb-3">You earn new certificate for complete the Javascript Beginner course.</p>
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

                                <!-- Avatar Dropdown -->
                                <li class="dropdown ms-2">
                                    @php 
                                        $id = Auth::user()->id;
                                        $user = App\Models\User::find($id);
                                    @endphp
                                    <a class="rounded-circle" href="#" role="button" id="dropdownUser" data-bs-toggle="dropdown" aria-expanded="false">
                                        <div class="avatar avatar-md avatar-indicators avatar-online">
                                        <img alt="avatar" src="{{  (!empty($user->photo)) ? asset('uploads/avatars/'.$user->photo) : asset('uploads/avatar.png') }}" class="rounded-circle" />
                                        </div>
                                    </a>
                                    <div class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownUser">
                                        <div class="dropdown-item">
                                        <div class="d-flex">
                                            <div class="avatar avatar-md avatar-indicators avatar-online">
                                            <img alt="avatar" src="{{  (!empty($user->photo)) ? asset('uploads/avatars/'.$user->photo) : asset('uploads/avatar.png') }}" class="rounded-circle" />
                                            </div>
                                            <div class="ms-3 lh-1">
                                            <h5 class="mb-1">{{ $user->full_name }}</h5>
                                            <p class="mb-0">{{ $user->email }}</p>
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
                                                <a class="dropdown-item" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                                    <i class="fe fe-power me-2"></i>
                                                    Logout
                                                </a>

                                                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                                    @csrf
                                                </form>
                                            </li>
                                        </ul>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </nav>
                </div>

                {{ $slot }}
            </main>
        </div>

        <!-- Script -->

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
