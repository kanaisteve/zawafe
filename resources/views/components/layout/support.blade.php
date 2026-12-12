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

    <title>Help Center | ZAWAFE</title>
  </head>

  <body class="bg-white">
    <!-- Navbar -->
    <div class="collapse" id="collapseExample">
      <div class="container">
        <div class="row align-items-center">
          <div class="col-md-11 col-10">
            <div class="py-4">
              <form class="d-flex align-items-center">
                <span class="position-absolute ps-3">
                  <i class="fe fe-search"></i>
                </span>
                <input type="search" class="form-control ps-6 border-0 py-3 smooth-shadow-md" placeholder="Enter a question, topic or keyword" />
              </form>
            </div>
          </div>
          <div class="col-md-1 col-2">
            <div>
              <button type="button" class="btn-close" aria-label="Close" data-bs-toggle="collapse" data-bs-target="#collapseExample" aria-expanded="false" aria-controls="collapseExample"></button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <nav class="navbar navbar-expand {{ request()->routeIs('help.center') ? 'navbar-transparent shadow-none' : '' }}">
      <div class="container px-0">
        <div class="d-flex align-items-center">
            <a class="navbar-brand me-4" href="/">
            <img src="{{ asset('assets/images/brand/logos/zawafe_logo.png') }}" width="90px" alt="zawafe" />
            </a>
          <ul class="list-unstyled mb-0 lh-1">
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle text-dark" href="#" id="navbarBrowse" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" data-bs-display="static">Help Center</a>
              <ul class="dropdown-menu dropdown-menu-arrow" aria-labelledby="navbarBrowse">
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
          </ul>
        </div>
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
        <div class="d-flex align-items-center">
          <a href="#" class="ms-2 me-md-4 text-dark" data-bs-toggle="collapse" data-bs-target="#collapseExample" aria-expanded="false" aria-controls="collapseExample">
            <i class="fe fe-search fs-3"></i>
          </a>
          <a href="{{ route('help.center.support') }}" class="btn btn-primary d-lg-block d-none">Submit Ticket</a>
        </div>
      </div>
      <!-- Collapse -->
    </nav>

    <main>
        {{ $slot }}
    </main>
    
    <!-- footer -->
    <x-footer />

    <!-- Scroll top -->
    <div class="btn-scroll-top">
      <svg class="progress-square svg-content" width="100%" height="100%" viewBox="0 0 40 40">
        <path d="M8 1H32C35.866 1 39 4.13401 39 8V32C39 35.866 35.866 39 32 39H8C4.13401 39 1 35.866 1 32V8C1 4.13401 4.13401 1 8 1Z" />
      </svg>
    </div>

    <!-- Scripts -->
    <!-- Libs JS -->
    <script src="../assets/libs/@popperjs/core/dist/umd/popper.min.js"></script>
    <script src="../assets/libs/bootstrap/dist/js/bootstrap.min.js"></script>
    <script src="../assets/libs/simplebar/dist/simplebar.min.js"></script>

    <!-- Theme JS -->
    <script src="../assets/js/theme.min.js"></script>
  </body>
</html>
