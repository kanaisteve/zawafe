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

        <link rel="stylesheet" href="{{ asset('assets/libs/prismjs/themes/prism-okaidia.min.css') }}" />

        <title>Introduction | Swena - Bootstrap 5 Template</title>
        @stack('styles')
    </head>

    <body class="bg-white">
        <!-- Main wrapper -->
        <div class="docs-main-wrapper">
            <div class="docs-header">
                <nav class="navbar navbar-expand-md fixed-top ms-0">
                    <x-swena-logo width="120" />
                    <div class="ms-auto d-flex align-items-center">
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

                        <div class="d-flex">
                            <div class="me-2 me-lg-0 ms-2">
                                <a class="btn btn-primary" href="#">Buy now</a>
                            </div>
                            <div>
                                <button class="btn btn-icon navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                                    <span class="navbar-toggler-icon"></span>
                                </button>
                            </div>
                        </div>
                    </div>
                </nav>
            </div>

            <!-- left sidebar -->
            <aside class="docs-nav-sidebar">
                <div class="py-5"></div>
                <div class="docs-nav" data-simplebar>
                    <nav class="navbar navbar-expand-md">
                        <div class="collapse navbar-collapse" id="navbarNav">
                            <ul class="navbar-nav flex-column" id="sidebarnav">
                                <li class="navbar-header">
                                    <h5 class="heading">Getting Started</h5>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('docs.index') }}" class="nav-link {{ request()->routeIs('docs.index') ? 'active' : '' }}">Introduction</a>
                                </li>
                                <li class="nav-item"><a href="{{ route('docs.env.setup') }}" class="nav-link {{ request()->routeIs('docs.env.setup') ? 'active' : '' }}">Environment setup</a></li>
                                <li class="nav-item"><a href="{{ route('docs.gulp') }}" class="nav-link {{ request()->routeIs('docs.gulp') ? 'active' : '' }}">Working with Gulp</a></li>
                                <li class="nav-item"><a href="{{ route('docs.compiled.files') }}" class="nav-link {{ request()->routeIs('docs.compiled.files') ? 'active' : '' }}">Compiled Files</a></li>
                                <li class="nav-item"><a href="{{ route('docs.file.structure') }}" class="nav-link {{ request()->routeIs('docs.file.structure') ? 'active' : '' }}">File Structure</a></li>
                                <li class="nav-item"><a href="{{ route('docs.resources') }}" class="nav-link {{ request()->routeIs('docs.resources') ? 'active' : '' }}">Resources & assets</a></li>
                                <li class="nav-item"><a href="{{ route('docs.changelog') }}" class="nav-link {{ request()->routeIs('docs.changelog') ? 'active' : '' }}">Changelog</a></li>

                                <li>
                                    <div class="navbar-border"></div>
                                </li>

                                <li class="navbar-header mt-0">
                                    <h5 class="heading">Foundation</h5>
                                </li>
                                <li class="nav-item"><a href="{{ route('docs.typography') }}" class="nav-link {{ request()->routeIs('docs.typography') ? 'active' : '' }}">Typography</a></li>
                                <li class="nav-item"><a href="{{ route('docs.colors') }}" class="nav-link {{ request()->routeIs('docs.colors') ? 'active' : '' }}">Colors</a></li>
                                <li class="nav-item"><a href="{{ route('docs.shadows') }}" class="nav-link {{ request()->routeIs('docs.shadows') ? 'active' : '' }}">Shadows</a></li>
                                
                                <li>
                                    <div class="navbar-border"></div>
                                </li>

                                <li class="navbar-header mt-0">
                                    <h5 class="heading">Snippet</h5>
                                </li>

                                <li class="nav-item"><a href="{{ route('docs.snippet.index') }}" class="nav-link">Introduction</a></li>
                                <li class="nav-item"><a href="{{ route('docs.snippet.accordions') }}" class="nav-link">Accordions</a></li>
                                <li class="nav-item"><a href="{{ route('docs.snippet.card') }}" class="nav-link">Card</a></li>
                                <li class="nav-item"><a href="{{ route('docs.snippet.chart') }}" class="nav-link">Chart</a></li>
                                <li class="nav-item"><a href="{{ route('docs.snippet.clients') }}" class="nav-link">Clients</a></li>
                                <li class="nav-item"><a href="{{ route('docs.snippet.cta') }}" class="nav-link">CTA</a></li>
                                <li class="nav-item"><a href="{{ route('docs.snippet.features') }}" class="nav-link">Features</a></li>
                                <li class="nav-item"><a href="{{ route('docs.snippet.footer') }}" class="nav-link">Footer</a></li>
                                <li class="nav-item"><a href="{{ route('docs.snippet.header') }}" class="nav-link">Headers</a></li>
                                <li class="nav-item"><a href="{{ route('docs.snippet.hero') }}" class="nav-link">Hero</a></li>
                                <li class="nav-item"><a href="{{ route('docs.snippet.image') }}" class="nav-link">Image</a></li>
                                <li class="nav-item"><a href="{{ route('docs.snippet.integration') }}" class="nav-link">Integrations</a></li>
                                <li class="nav-item"><a href="{{ route('docs.snippet.pricing') }}" class="nav-link">Pricing</a></li>
                                <li class="nav-item"><a href="{{ route('docs.snippet.reviews') }}" class="nav-link">Reviews</a></li>
                                <li class="nav-item"><a href="{{ route('docs.snippet.slider') }}" class="nav-link">Slider</a></li>
                                <li class="nav-item"><a href="{{ route('docs.snippet.stats') }}" class="nav-link">Stats</a></li>
                                <li class="nav-item"><a href="{{ route('docs.snippet.tables') }}" class="nav-link">Tables</a></li>
                                <li class="nav-item"><a href="{{ route('docs.snippet.team') }}" class="nav-link">Team</a></li>
                                <li class="nav-item"><a href="{{ route('docs.snippet.testimonials') }}" class="nav-link">Testimonials</a></li>
                                <li class="nav-item"><a href="{{ route('docs.snippet.user.profile') }}" class="nav-link">User Profile</a></li>
                                
                                <li>
                                    <div class="navbar-border"></div>
                                </li>

                                <li class="navbar-header mt-0">
                                    <h5 class="heading">Components</h5>
                                </li>
                                <li class="nav-item"><a href="{{ route('docs.components.accordions') }}" class="nav-link">Accordions</a></li>
                                <li class="nav-item">
                                    <a href="{{ route('docs.components.alerts') }}" class="nav-link">Alerts</a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('docs.components.avatar') }}" class="nav-link">Avatar</a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('docs.components.badge') }}" class="nav-link">Badge</a>
                                </li>

                                <li class="nav-item">
                                    <a href="{{ route('docs.components.breadcrumb') }}" class="nav-link">Breadcrumb</a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('docs.components.buttons') }}" class="nav-link">Buttons</a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('docs.components.button_group') }}" class="nav-link">Button group</a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('docs.components.card') }}" class="nav-link">Card</a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('docs.components.carousel') }}" class="nav-link">Carousel</a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('docs.components.close_button') }}" class="nav-link">Close Button</a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('docs.components.collapse') }}" class="nav-link">Collapse</a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('docs.components.dropdowns') }}" class="nav-link">Dropdowns</a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('docs.components.images') }}" class="nav-link">Images</a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('docs.components.list_group') }}" class="nav-link">List group</a>
                                </li>

                                <li class="nav-item">
                                    <a href="{{ route('docs.components.modal') }}" class="nav-link">Modal</a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('docs.components.navs_tabs') }}" class="nav-link">Navs and tabs</a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('docs.components.navbar') }}" class="nav-link">Navbar</a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('docs.components.offcanvas') }}" class="nav-link">Offcanvas</a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('docs.components.pagination') }}" class="nav-link">Pagination</a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('docs.components.placeholders') }}" class="nav-link">Placeholders</a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('docs.components.popovers') }}" class="nav-link">Popovers</a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('docs.components.progress') }}" class="nav-link">Progress</a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('docs.components.scrollspy') }}" class="nav-link">Scrollspy</a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('docs.components.spinners') }}" class="nav-link">Spinners</a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('docs.components.tables') }}" class="nav-link">Tables</a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('docs.components.toasts') }}" class="nav-link">Toasts</a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('docs.components.tooltips') }}" class="nav-link">Tooltips</a>
                                </li>
                                
                                <li>
                                    <div class="navbar-border"></div>
                                </li>

                                <li class="navbar-header mt-0">
                                    <h5 class="heading">Forms</h5>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('docs.forms.basic') }}" class="nav-link">Basic Forms</a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('docs.forms.advanced') }}" class="nav-link">Advance Forms</a>
                                </li>

                                <li class="nav-item">
                                    <a href="{{ route('docs.forms.dropzone') }}" class="nav-link">Dropzone</a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('docs.forms.datepicker') }}" class="nav-link">Datepicker</a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('docs.forms.input.group') }}" class="nav-link">Input Group</a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('docs.forms.input.mask') }}" class="nav-link">Input Mask</a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('docs.forms.quill.editor') }}" class="nav-link">Quill Editor</a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('docs.forms.tagify') }}" class="nav-link">Tagify</a>
                                </li>

                                <li>
                                    <div class="navbar-border"></div>
                                </li>
                                <li class="navbar-header mt-0">
                                    <h5 class="heading">Utilities</h5>
                                </li>
                                <li class="nav-item"><a href="{{ route('docs.utilities.background') }}" class="nav-link">Background</a></li>
                                <li class="nav-item"><a href="{{ route('docs.utilities.borders') }}" class="nav-link">Borders</a></li>
                                <li class="nav-item"><a href="{{ route('docs.utilities.colored.links') }}" class="nav-link">Colored Links</a></li>
                                <li class="nav-item"><a href="{{ route('docs.utilities.opacity') }}" class="nav-link">Opacity</a></li>
                                <li class="nav-item"><a href="{{ route('docs.utilities.ratio') }}" class="nav-link">Ratio</a></li>
                                <li class="nav-item"><a href="{{ route('docs.utilities.stacks') }}" class="nav-link">Stacks</a></li>
                                <li class="nav-item"><a href="{{ route('docs.utilities.colors') }}" class="nav-link">Colors</a></li>
                                <li class="nav-item"><a href="{{ route('docs.utilities.text') }}" class="nav-link">Text</a></li>
                                <li class="nav-item"><a href="{{ route('docs.utilities.text.truncation') }}" class="nav-link">Text truncation</a></li>
                                <li class="nav-item"><a href="{{ route('docs.utilities.vertical.rule') }}" class="nav-link">Vertical rule</a></li>
                            </ul>
                        </div>
                    </nav>
                </div>
                <div class="nav-footer">
                    <p class="mb-0">
                        Developed by
                        <a href="https://kanaitech.com" target="_blank">Kanaitech</a>
                    </p>
                </div>
            </aside>

            <!-- Wrapper  -->
            <main class="docs-wrapper">
                <section class="container-fluid">
                    {{ $slot }}
                </section>
            </main>
        </div>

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

        <!-- Documentation Scripts -->
        <script src="{{ asset('assets/js/vendors/sidebarMenu.js') }}"></script>
        <script src="{{ asset('assets/libs/prismjs/prism.js') }}"></script>
        <script src="{{ asset('assets/libs/prismjs/components/prism-scss.min.js') }}"></script>
        <script src="{{ asset('assets/libs/prismjs/plugins/toolbar/prism-toolbar.min.js') }}"></script>
        <script src="{{ asset('assets/libs/prismjs/plugins/copy-to-clipboard/prism-copy-to-clipboard.min.js') }}"></script>
        @stack('scripts')
    </body>
</html>
