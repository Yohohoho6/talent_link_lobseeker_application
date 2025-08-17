@extends('layouts.seeker')

@section('content')
<div class="container py-2">
    {{-- Company Banner Section (full width) --}}
    <div class="row">
        <div class="col-12">
            <div class="company-banner position-relative mb-4 rounded"
                style="height: 300px; background-image: url('{{ asset('storage/'.$company->background_image) }}'); background-size: cover; background-position: center;">
                <div class="overlay position-absolute top-0 start-0 w-100 h-100" style="background-color: rgba(0,0,0,0.1);">
                    @if (!$company->background_image)
                        <div class="d-flex justify-content-center align-items-center h-100">
                            <h1 class="text-white fw-bold">
                                Welcome to {{ $company->name }}'s Dashboard
                            </h1>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

   <div class="company-info-container">

     <!-- Contact Us Widget -->
        <div class="company-widget contact-widget">
            
            <div class="widget-header" style="background-color: var(--text-secondary);">
                <i class="fas fa-envelope"></i>
                <h3>Contact Us</h3>
            </div>

            {{-- Company Logo --}}
            @if($company->logo)
                <div class="widget-logo text-start ms-5"> {{-- Added text-center and mb-3 for styling --}}
                    <img src="{{ asset('storage/'.$company->logo) }}"
                        alt="{{ $company->name }} logo"
                        style="max-width: 80px; height: auto; border-radius: 8px;"> {{-- Basic styling for logo --}}
                </div>
            @endif


            <div class="widget-content">
                @if($company->name)
                    <div class="contact-item">
                        <i class="fas fa-building"></i>
                        <a href="mailto:{{ $company->name }}" class="fw-bold">{{ $company->name }}</a>
                    </div>
                @endif
                @if($company->email)
                    <div class="contact-item">
                        <i class="fas fa-envelope"></i>
                        <a href="mailto:{{ $company->email }}">{{ $company->email }}</a>
                    </div>
                @endif
                
                @if($company->address)
                    <div class="contact-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <span>{{ $company->address }}</span>
                    </div>
                @endif
            </div>
        </div>

    <!-- About Us Widget -->
    <div class="company-widget about-widget">
        <div class="widget-header" style="background-color:var(--text-secondary)">
            <i class="fas fa-building"></i>
            <h3>About Us</h3>
        </div>
        <div class="widget-content">
            <p>{{ $company->description ?? 'Learn more about our company and what we stand for.' }}</p>
            @if($company->website)
                <a href="{{ $company->website }}" target="_blank" class="widget-link">
                    Visit Website <i class="fas fa-external-link-alt"></i>
                </a>
            @endif
        </div>
    </div>

    </div>

    {{-- Company Job Listing Section (Full Width below main profile) --}}
    <div class="row mt-4"> {{-- New row for the job listings, ensuring it's full width --}}
        <div class="col-12">
            <h2 class="text-center" style="font-family: var(--font-heading); font-weight: 700; font-size: 2.2rem; margin-bottom: 30px;">Avaliable Job Listing from - {{$company->name}}</h2>
        </div>
    </div>
    <div class="row">
        @foreach($company->jobPosts as $job)
            <div class="col-md-6 col-lg-4 mb-4"> {{-- Changed to col-lg-4 for 3 columns on large screens --}}
                <div class="job-card h-100">
                    <div class="card-top">
                        <span class="badge badge-verified"><i class="fas fa-check-circle"></i> Verified </span>
                        <span class="category-tag">{{ $job->category->name ?? 'General' }}</span>
                    </div>
                    <div class="company-info">
                        <div class="company-logo-wrapper">
                            @if($job->company->logo)
                                <img src="{{ asset('storage/' . $job->company->logo) }}" alt="{{ $job->company->name }} Logo">
                            @else
                                <span style="font-size: 1.5rem; font-weight: bold; color: var(--text-primary);">{{ substr($job->company->name, 0, 1) }}</span>
                            @endif
                        </div>
                        <div class="company-details">
                            <div class="company-name">{{ $job->company->name }}</div>
                            <div class="job-location"><i class="fas fa-map-marker-alt"></i>{{ $job->location }}</div>
                        </div>
                    </div>
                    <h5 class="card-title">{{ $job->title }}</h5>
                    <p class="card-text">{{ Str::limit($job->description, 100) }}</p>

                    <div class="job-meta-list">
                        <div class="job-meta-item">
                            <i class="fas fa-briefcase"></i> <span>{{ $job->job_type }}</span>
                        </div>
                        <div class="job-meta-item">
                            <span>{{ ($job->salary_range) }} </span>
                        </div>
                    </div>

                    <div class="card-actions">
                        <div class="date-posted">
                            <i class="far fa-clock"></i> {{ $job->created_at->diffForHumans() }}
                        </div>
                        <a href="{{ route('jobs.show', $job->id) }}" class="btn-apply-now">Apply Now</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection