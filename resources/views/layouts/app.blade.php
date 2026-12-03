<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JobSeeker - @yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    @vite(['resources/sass/seeker.scss'])
    @vite(['resources/sass/_variable.scss'])

    @stack('styles')
</head>

<body class="seeker-layout">
    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container">
            <a class="navbar-brand" href="">
                <img src="{{ asset('images/companylogo/nav_logo.png') }}" alt="Jobster Logo">

            </a>
            <button class="navbar-toggler d-lg-none" type="button" data-bs-toggle="offcanvas"
                data-bs-target="#offcanvasNavbar" aria-controls="offcanvasNavbar" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse d-none d-lg-flex" id="seekerNavDesktop">
                <ul class="navbar-nav ms-auto">
                    @auth('web')
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('user.dashboard') }}">Dashboard</a>
                        </li>
                        <li class="nav-item">
                            <form method="POST" action="{{ route('user.logout') }}">
                                @csrf
                                <button type="submit" class="nav-link btn btn-link">Logout</button>
                            </form>
                        </li>
                        @elseauth('company')
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('company.dashboard') }}">Dashboard</a>
                        </li>
                        <li class="nav-item">
                            <form method="POST" action="{{ route('company.logout') }}">
                                @csrf
                                <button type="submit" class="nav-link btn btn-link">Logout</button>
                            </form>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('user.login') }}">Job Seeker Login</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('company.login') }}">Company Login</a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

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
                        <a href="https://x.com/" class="social-icon" target="_blank"><i class="fab fa-twitter"></i></a>
                        <a href="https://www.linkedin.com/" class="social-icon" target="_blank"><i
                                class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4 mb-lg-0">
                    <h5 class="footer-title">Useful Links</h5>
                    <ul class="footer-links list-unstyled">
                        <li><a href="#"><i class="fas fa-chevron-right me-2"></i>About Us</a></li>
                        <li><a href="#"><i class="fas fa-chevron-right me-2"></i>Job List</a></li>
                        <li><a href="#"><i class="fas fa-chevron-right me-2"></i>FAQs</a></li>
                        <li><a href="#"><i class="fas fa-chevron-right me-2"></i>Team</a></li>
                        <li><a href="#"><i class="fas fa-chevron-right me-2"></i>Contact Us</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6 mb-4 mb-md-0">
                    <h5 class="footer-title">What We Do</h5>
                    <ul class="footer-links list-unstyled">
                        <li><a href="#"><i class="fas fa-chevron-right me-2"></i>Recruitment</a></li>
                        <li><a href="#"><i class="fas fa-chevron-right me-2"></i>HR Outsourcing</a></li>
                        <li><a href="#"><i class="fas fa-chevron-right me-2"></i>Expatriate Services</a></li>
                        <li><a href="#"><i class="fas fa-chevron-right me-2"></i>Executive Search</a></li>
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
                    <p class="mb-0">Copyright 2026 © Talent Link</p>
                </div>
            </div>
        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>

</html>
