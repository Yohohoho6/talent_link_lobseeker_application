@extends('layouts.seeker')

@section('title', 'Available Jobs')

@section('content')
    <div class="container">
        {{-- Welcome Popup Modal --}}
        {{-- This modal will only be rendered if a 'welcome_message' flash session variable exists --}}
        @if (session('welcome_message'))
            <div class="modal fade" id="welcomeModal" tabindex="-1" aria-labelledby="welcomeModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header border-0">
                            {{-- No title in header, just a close button for a clean look --}}
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body text-center pb-4">
                            <i class="fas fa-hand-sparkles text-gradient-blue-end mb-3" style="font-size: 3rem;"></i>
                            <h4 class="modal-title" id="welcomeModalLabel"
                                style="font-family: var(--font-heading); color: var(--text-primary); font-weight: 700;">
                                {{ session('welcome_message') }}
                            </h4>
                            <p class="text-secondary mt-2">We're excited to have you here!</p>
                        </div>
                        {{-- Optionally, you can add a modal-footer for an "OK" button or similar --}}

                        <div class="modal-footer justify-content-center">
                            <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Got it!</button>
                        </div>

                    </div>
                </div>
            </div>
        @endif
        {{-- Hero Section Start --}}
        <div class="hero-section ms-5">
            <div class="background-placeholder">
                {{-- Background image will be added here via CSS or inline style --}}
            </div>
            <div class="container hero-content">
                <div class="row align-items-center">
                    <div class="col-lg-6 text-center text-lg-start">
                        <h1 class="hero-title"><span id="typed-text"></span><span id="typing-cursor">|</span></h1>
                        <p class="hero-subtitle">Search your career opportunity through 12,800 jobs</p>

                        {{-- REVISED HERO SEARCH FORM START --}}
                        <form class="hero-search-form" action="{{ route('jobs.all') }}" method="GET">
                            <div class="input-group">
                                <span class="input-group-text"></span>
                                <input type="text" class="form-control" name="keyword"
                                    placeholder="Job Title or Keyword" autofocus>
                                <span class="input-group-text location-icon"><i class="fas fa-map-marker-alt"></i></span>
                                <input type="text" class="form-control location-input" name="location"
                                    placeholder="All Locations">
                                <button class="btn " type="submit"><i
                                        class="fas fw-bold text-primary fa-search"></i></button>
                            </div>
                        </form>
                        {{-- REVISED HERO SEARCH FORM END --}}

                        <div class="popular-searches mt-4">
                            <span class="d-block mb-2">Popular searches:</span>
                            <div class="d-flex flex-wrap">
                                @foreach (['designer', 'writer', 'team leader', 'fullstack', 'web developer', 'Senior', 'Analyst', 'Software', 'Web', 'Tester'] as $term)
                                    <a href="{{ route('jobs.all', ['keyword' => $term]) }}" class="text-decoration-none">
                                        <span
                                            class="badge bg-light text-dark me-2 mb-2 hover-badge">{{ $term }}</span>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 d-none d-lg-flex justify-content-end position-relative">
                        <img src="{{ asset('images/jobseeker_hero_person.png') }}" alt="Job Seeker"
                            class="hero-image img-fluid">
                        <div class="job-offer-cards">
                            <div class="card job-offer-card mb-3">
                                <div class="card-body">
                                    <h5 class="card-title">319 jobs </h5>
                                    <p class="card-text text-muted">in Business Development</p>
                                </div>
                            </div>
                            <div class="card job-offer-card mb-3">
                                <div class="card-body">
                                    <h5 class="card-title">265 jobs </h5>
                                    <p class="card-text text-muted">in Marketing & Communication</p>
                                </div>
                            </div>
                            <div class="card job-offer-card">
                                <div class="card-body">
                                    <h5 class="card-title">324 jobs </h5>
                                    <p class="card-text text-muted">Project Management</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        {{-- Hero Section End --}}
        {{-- search by category --}}
        <div class="container-fluid category-section py-3"
            style="background-color: var(--shadow-light); border-radius: 12px;">
            <div class="container">
                <div class="row mb-3">
                    <div class="col-12 d-flex justify-content-between align-items-center">
                        <div>
                            <h2 class="mb-1">Search by Category</h2>
                            <p class="text-muted" style="font-size: 0.9rem;">Search your career opportunity with our
                                categories</p>
                        </div>
                        <a href="{{ route('jobs.all') }}" class="text-primary text-decoration-none"
                            style="font-weight: 500;">
                            All Categories <i class="fas fa-chevron-right ms-1"></i>
                        </a>
                    </div>
                </div>

                <div class="row flex-nowrap scrollable-row pt-2"
                    style="overflow-x: auto; scrollbar-width: none; -ms-overflow-style: none;">
                    @foreach ($categories as $category)
                        <div class="col-auto mb-3">
                            <a href="{{ route('jobs.by_category', $category->id) }}" class="text-decoration-none">
                                <div class="category-card widget p-4 h-100" style="min-width: 180px;">
                                    <h5 class="mb-3"
                                        style="font-family: var(--font-heading); color: var(--text-primary);">
                                        {{ $category->name }}
                                    </h5>
                                    <span class="text-muted" style="font-size: 0.85rem;">
                                        {{ $category->job_post_count }} open
                                        position{{ $category->job_post_count != 1 ? 's' : '' }}
                                    </span>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- New Partner Companies Section --}}
        <div class="row">
            <div class="col-12">
                <div class="partner-widget">
                    <h3 class="widget-title">Our Valued Partners</h3>
                    <div class="partner-logo-grid">

                        @foreach ($companies as $company)
                            <div class="partner-logo-item">
                                <a href="{{ route('company.show', $company) }}"
                                    title="View {{ $company->name }} profile">
                                    @if ($company->logo)
                                        <img src="{{ asset('storage/' . $company->logo) }}"
                                            alt="{{ $company->name }} Logo">
                                    @else
                                        <span
                                            style="font-size: 2rem; font-weight: bold; color: var(--accent-color);">{{ substr($company->name, 0, 1) }}</span>
                                    @endif
                                </a>
                                <span class="partner-name">{{ $company->name }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        {{-- Why Choose Us Section --}}
        <div class="why-choose-us-section my-5">
            <div class="container">
                <div class="row align-iptems-center">
                    {{-- This is the blank column for your image --}}
                    <div class="col-lg-6 col-md-12">
                        <img src="{{ asset('images/Apply now.png') }}" alt="Why Choose Us Image"
                            class="img-fluid main-image ms-5">
                    </div>

                    {{-- The generated right column content --}}
                    <div class="col-lg-6 col-md-12 why-choose-us-content">
                        <h6 class="sub-title">Why Choose Us?</h6>
                        <h2 class="section-title">Finding The Right Fit, Every Time</h2>
                        <p class="section-description">
                            Our comprehensive approach ensures that both job seekers find their dream careers and employers
                            secure the perfect candidates to drive their success.
                        </p>

                        <div class="feature-list">
                            <div class="feature-item">
                                <span class="feature-number">01</span>
                                <div class="feature-text">
                                    <h4 class="feature-title">Profile The Ideal Candidates</h4>
                                    <p class="feature-description">
                                        We meticulously analyze requirements to create detailed candidate profiles, ensuring
                                        a precise match for every role, focusing on skills, culture, and long-term
                                        potential.
                                    </p>
                                </div>
                            </div>
                            <div class="feature-item">
                                <span class="feature-number">02</span>
                                <div class="feature-text">
                                    <h4 class="feature-title">Targeted Headhunting</h4>
                                    <p class="feature-description">
                                        Our expert headhunting team actively seeks out top-tier professionals, not just
                                        those actively looking, ensuring you access to the best hidden talent in the market.
                                    </p>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- slide show  --}}
        <section class="hero-carousel-section">
            <div id="jobSeekerCarousel" class="carousel slide" data-bs-ride="carousel">
                {{-- Carousel Indicators (optional) --}}
                <div class="carousel-indicators">
                    <button type="button" data-bs-target="#jobSeekerCarousel" data-bs-slide-to="0" class="active"
                        aria-current="true" aria-label="Slide 1"></button>
                    <button type="button" data-bs-target="#jobSeekerCarousel" data-bs-slide-to="1"
                        aria-label="Slide 2"></button>
                    <button type="button" data-bs-target="#jobSeekerCarousel" data-bs-slide-to="2"
                        aria-label="Slide 3"></button>
                    <button type="button" data-bs-target="#jobSeekerCarousel" data-bs-slide-to="3"
                        aria-label="Slide 4"></button>
                </div>

                {{-- Carousel Inner Slides --}}
                <div class="carousel-inner">

                    {{-- Example of a dynamic slide from a database --}}
                    @foreach ($slides as $key => $slide)
                        <div class="carousel-item {{ $key === 0 ? 'active' : '' }}">
                            <img src="{{ asset($slide['image']) }}" class="d-block w-100">
                            <div class="carousel-caption d-none d-md-block">

                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Carousel Controls (Previous/Next) --}}
                <button class="carousel-control-prev" type="button" data-bs-target="#jobSeekerCarousel"
                    data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#jobSeekerCarousel"
                    data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
        </section>

        {{-- latest job listing --}}
        <div class="row mt-4">
            <div class="col-12">
                <h2 class="text-center"
                    style="font-family: var(--font-heading); color: var(--gradient-blue-end); font-weight: 700; font-size: 2.2rem; margin-bottom: 30px;">
                    Latest Job Listing</h2>
            </div>
        </div>
        <div class="row">
            @foreach ($jobs as $job)
                <div class="col-md-6 col-lg-4 mb-4"> {{-- Changed to col-lg-4 for 3 columns on large screens --}}
                    <div class="job-card h-100">
                        <div class="card-top">
                            @if ($job->company->verified)
                                <span class="badge bg-success text-white">
                                    <i class="fas fa-check-circle me-1"></i> Verified
                                </span>
                            @endif

                            <!-- Assuming job->category->name exists, otherwise provide a default or remove -->
                            <span class="category-tag">{{ $job->category->name ?? 'General' }}</span>
                        </div>
                        <div class="company-info">
                            <div class="company-logo-wrapper">
                                <!-- Company Logo: Use asset() for public path, storage/ for uploaded files -->
                                @if ($job->company->logo)
                                    <img src="{{ asset('storage/' . $job->company->logo) }}"
                                        alt="{{ $job->company->name }} Logo">
                                @else
                                    <!-- Fallback if no logo: display first letter of company name -->
                                    <span
                                        style="font-size: 1.5rem; font-weight: bold; color: var(--text-primary);">{{ substr($job->company->name, 0, 1) }}</span>
                                @endif
                            </div>
                            <div class="company-details">
                                <div class="company-name">{{ $job->company->name }}</div>
                                <div class="job-location"><i class="fas fa-map-marker-alt"></i> {{ $job->location }}
                                </div>
                            </div>
                        </div>
                        <h5 class="card-title">{{ $job->title }}</h5>
                        <p class="card-text">{{ Str::limit($job->description, 100) }}</p>
                        <!-- Shorter description as per design -->

                        <div class="job-meta-list">
                            <div class="job-meta-item">
                                <i class="fas fa-briefcase"></i> <span>{{ $job->job_type }}</span>
                            </div>
                            <div class="job-meta-item">
                                <span>{{ $job->salary_range }} </span>
                            </div>
                        </div>

                        <div class="card-actions">
                            <div class="date-posted">
                                <i class="far fa-clock"></i> {{ $job->created_at->diffForHumans() }}
                            </div>
                            <!-- This button will use the primary-btn styling -->
                            <a href="{{ route('jobs.show', $job->id) }}" class="btn-apply-now">Apply Now</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>





    </div>
@endsection


@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const textElement = document.getElementById('typed-text');
            const textToType = "Find the perfect job for you";
            let charIndex = 0;
            const typingSpeed = 90; // milliseconds per character



            function typeText() {
                if (charIndex < textToType.length) {
                    textElement.textContent += textToType.charAt(charIndex);
                    charIndex++;
                    setTimeout(typeText, typingSpeed);
                }
            }
            // --- Welcome Popup Script ---
            // Check if the welcomeModal element exists on the page
            const welcomeModalElement = document.getElementById('welcomeModal');
            if (welcomeModalElement) {
                const welcomeModal = new bootstrap.Modal(welcomeModalElement);
                // This will show the modal if it's rendered (which happens if session('welcome_message') is set)
                welcomeModal.show();
            }

            // Start the typing animation when the page loads
            typeText();



        });
    </script>
