<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Job Seeker - @yield('title', 'Dashboard')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    @vite(['resources/sass/seeker.scss'])
    @vite(['resources/sass/_variable.scss'])

    @stack('styles')
</head>

<body class="seeker-layout">
    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container">
            <a class="navbar-brand" href="{{ route('jobs.index') }}">
                <img src="{{ asset('images/companylogo/nav_logo.png') }}" alt="Jobster Logo">

            </a>

            <button class="navbar-toggler d-lg-none" type="button" data-bs-toggle="offcanvas"
                data-bs-target="#offcanvasNavbar" aria-controls="offcanvasNavbar" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse d-none d-lg-flex" id="seekerNavDesktop">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="/">
                            Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('jobs.all') || request()->is('jobs/category*') ? 'active' : '' }}"
                            href="{{ route('jobs.all') }}">
                            Find Jobs
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('company.all_companies') ? 'active' : '' }}"
                            href="{{ route('company.all_companies') }}">
                            Companies
                        </a>
                    </li>
                    @auth('web')
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('applications.index') ? 'active' : '' }}"
                                href="{{ route('applications.index') }}">
                                Applications
                            </a>
                        </li>
                    @endauth

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('aboutus.show') ? 'active' : ''}}" href="{{ route('aboutus.show') }}">
                            About Us
                        </a>
                    </li>

                    @auth('web')
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('contact.show') ? 'active' : '' }}"
                                href="{{ route('contact.show') }}">
                                Contact
                            </a>
                        </li>
                    @endauth

                </ul>

                <ul class="navbar-nav navbar-right-buttons ms-auto">
                    @auth
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="userDropdown"
                                role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <div class="me-2 text-end">
                                    <div class="small text-primary">{{ Auth::user()->email }}</div>
                                </div>
                                <img src="{{ Auth::user()->profile_photo_url ?? 'https://ui-avatars.com/api/?name=' . urlencode(Auth::user()->name) . '&color=FFFFFF&background=3498db' }}"
                                    alt="Profile" class="rounded-circle" width="25" height="25">
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li class="px-3 py-2">
                                    <div class="fw-bold">{{ Auth::user()->name }}</div>
                                    <div class="text-muted small">{{ Auth::user()->email }}</div>
                                </li>
                                <li>
                                    <hr class="dropdown-divider m-0">
                                </li>
                                <li><a class="dropdown-item" href="{{ route('user.dashboard') }}"><i
                                            class="fas fa-user me-2"></i> Profile</a></li>
                                
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li>
                                    <form method="POST" action="{{ route('user.logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item"><i
                                                class="fas fa-sign-out-alt me-2"></i> Logout</button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @else
                        <li class="nav-item me-2">
                            <a class="btn btn-outline-primary" href="{{ route('company.register') }}">Company Register</a>
                        </li>
                        <li class="nav-item">
                            <a class="btn btn-primary" href="{{ route('user.login') }}">Sign In</a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasNavbar" aria-labelledby="offcanvasNavbarLabel">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title" id="offcanvasNavbarLabel">
                <a class="navbar-brand m-0" href="{{ route('jobs.index') }}">
                    <img src="{{ asset('images/companylogo/nav_logo.png') }}" alt="Jobster Logo"
                        style="width: 120px; height: auto;">

                </a>
            </h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body">
            <ul class="navbar-nav justify-content-end flex-grow-1 pe-3">
                <li class="nav-item">
                    <a class="nav-link active" href="{{ route('jobs.index') }}">
                        Demo
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('jobs.index') }}">
                        Find Jobs
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" {{-- href="{{ route('company.list') }}" --}}>
                        Companies
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" {{-- href="{{ route('candidates.list') }}" --}}>
                        Candidates
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" {{-- href="{{ route('blog.index') }}" --}}>
                        Blog
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" {{-- href="{{ route('pages.index') }}" --}}>
                        Pages
                    </a>
                </li>
            </ul>

            {{-- Duplicating the Auth/Guest buttons for the Offcanvas --}}
            <ul class="navbar-nav navbar-right-buttons">
                @auth
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center" href="#"
                            id="userDropdownOffcanvas" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <div class="me-2 text-end">
                                <div class="small text-primary">{{ Auth::user()->email }}</div>
                            </div>
                            <img src="{{ Auth::user()->profile_photo_url ?? 'https://ui-avatars.com/api/?name=' . urlencode(Auth::user()->name) . '&color=FFFFFF&background=3498db' }}"
                                alt="Profile" class="rounded-circle" width="25" height="25">
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li class="px-3 py-2">
                                <div class="fw-bold">{{ Auth::user()->name }}</div>
                                <div class="text-muted small">{{ Auth::user()->email }}</div>
                            </li>
                            <li>
                                <hr class="dropdown-divider m-0">
                            </li>
                            <li><a class="dropdown-item" href="#"><i class="fas fa-user me-2"></i> Profile</a></li>
                            <li><a class="dropdown-item" href="#"><i class="fas fa-cog me-2"></i> Settings</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li>
                                <form method="POST" action="{{ route('user.logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item"><i class="fas fa-sign-out-alt me-2"></i>
                                        Logout</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @else
                    <li class="nav-item">
                        <a class="btn btn-outline-primary" href="{{ route('company.register') }}">Company Register</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-primary" href="{{ route('user.login') }}">Sign In</a>
                    </li>
                @endauth
            </ul>
        </div>
    </div>

    <main class="py-4">
        <div class="container">
            @yield('content')
        </div>
    </main>

    {{-- Footer Section --}}
    <footer class="footer-section py-5">
        <div class="container">
            <div class="row align-items-center mb-5 pb-3 border-bottom-light">
                <div class="col-lg-3 col-md-6 mb-4 mb-lg-0 text-center text-md-start">
                    <a class="footer-brand" href="#">Talent Link</a>
                </div>
                <div class="col-lg-3 col-md-6 mb-4 mb-lg-0 text-center text-md-start">
                    <div class="footer-contact-item">
                        <i class="fa fa-phone me-2"></i>
                        <span>Phone Number</span>
                        <p class="mb-0">+ 959-999-123</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4 mb-lg-0 text-center text-md-start">
                    <div class="footer-contact-item">
                        <i class="fa fa-envelope me-2"></i>
                        <span>Our Email</span>
                        <p class="mb-0">hr@talentlink.com</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 text-center text-md-start">
                    <div class="footer-contact-item">
                        <i class="fa fa-map-marker-alt me-2"></i>
                        <span>Office Address</span>
                        <p class="mb-0">No.165, Pyay Road, Yangon</p>
                    </div>
                </div>
            </div>

            <div class="row pt-4">
                <div class="col-lg-3 col-md-6 mb-4 mb-lg-0">
                    <h5 class="footer-title">About Talent Link</h5>
                    <p class="footer-description">
                        Connecting top talent with leading companies to build successful futures.
                    </p>
                    <div class="social-icons mt-3">
                        <a href="https://www.facebook.com/" class="social-icon" target="_blank"><i
                                class="fab fa-facebook-f"></i></a>
                        <a href="https://x.com/" class="social-icon" target="_blank"><i
                                class="fab fa-twitter"></i></a>
                        <a href="https://www.linkedin.com/" class="social-icon" target="_blank"><i
                                class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4 mb-lg-0">
                    <h5 class="footer-title">Useful Links</h5>
                    <ul class="footer-links list-unstyled">
                        <li><a href="{{ route('aboutus.show') }}"><i class="fas fa-chevron-right me-2"></i>About Us</a></li>
                        <li><a href="{{ route('jobs.all') }}"><i class="fas fa-chevron-right me-2"></i>Job List</a></li>
                        <li><a href="{{ route('contact.show') }}"><i class="fas fa-chevron-right me-2"></i>FAQs</a></li>
                        <li><a href="https://www.termsfeed.com/live/2b8cd538-4685-4ed2-9751-7cca6ab87659" target="_blank"><i class="fas fa-chevron-right me-2"></i>Team</a></li>
                        <li><a href="{{ route('contact.show')}}"><i class="fas fa-chevron-right me-2"></i>Contact Us</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6 mb-4 mb-md-0">
                    <h5 class="footer-title">What We Do</h5>
                    <ul class="footer-links list-unstyled">
                        <li><a href="{{ route('jobs.index')}}"><i class="fas fa-chevron-right me-2"></i>Recruitment</a></li>
                        <li><a href="{{route('jobs.all')}}"><i class="fas fa-chevron-right me-2"></i>HR Outsourcing</a></li>
                        <li><a href="{{route('aboutus.show')}}"><i class="fas fa-chevron-right me-2"></i>Expatriate Services</a></li>
                        <li><a href="{{route('jobs.all')}}"><i class="fas fa-chevron-right me-2"></i>Executive Search</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h5 class="footer-title">Subscribe & Get Update Repeatedly</h5>
                    <div class="subscribe-form">
                        <input type="email" class="form-control" placeholder="Your Email">
                        <button class="btn btn-primary mt-3 w-100">Subscribe Now</button>
                    </div>
                </div>
            </div>

            <div class="row mt-5">
                <div class="col-12 text-center footer-copyright">
                    <p class="mb-0">Copyright 2025 © Talent Link</p>
                </div>
            </div>
        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>

</html>
