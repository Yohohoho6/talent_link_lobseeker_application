@extends('layouts.seeker')

@section('content')

    <div class="container py-4">
        <div class="row">
            <div class="col-lg-4 col-md-12 mb-4 mb-lg-0">
                <div class="job-filters-section card p-4 sticky-lg-top">
                    <h5 class="filters-title mb-4">Categories</h5>
                    {{-- The form action will now always point to the base jobs index, and JS will handle redirection --}}
                    <form action="{{ route('jobs.index') }}" method="GET" id="category-filter-form">
                        <div class="filter-group">
                            <label class="filter-group-label mb-3">Filter by Category</label>
                            <ul class="list-unstyled">
                                <li>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="category_filter"
                                            id="categoryAll" value="all"
                                            {{ !isset($selectedCategory) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="categoryAll">
                                            All Categories ({{ \App\Models\JobPost::count() }})
                                        </label>
                                    </div>
                                </li>
                                @foreach ($categories as $category)
                                    <li>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="category_filter"
                                                id="category{{ $category->id }}" value="{{ $category->id }}"
                                                {{ isset($selectedCategory) && $selectedCategory->id == $category->id ? 'checked' : '' }}>
                                            <label class="form-check-label" for="category{{ $category->id }}">
                                                {{ $category->name }} ({{ $category->job_post_count }})
                                            </label>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                        {{-- Keep hidden inputs for existing keyword and location for consistency, though JS will manage it --}}
                        @if (request()->has('keyword'))
                            <input type="hidden" name="keyword" value="{{ request()->keyword }}">
                        @endif
                        @if (request()->has('location'))
                            <input type="hidden" name="location" value="{{ request()->location }}">
                        @endif
                    </form>
                </div>
            </div>

            <div class="col-lg-8 col-md-12">
                @if (request()->has('keyword') || request()->has('location'))
                    <div class="alert alert-info mb-4">
                        Search results for
                        @if (request()->keyword)
                            "<strong>{{ request()->keyword }}</strong>"
                        @endif
                        @if (request()->keyword && request()->location)
                            and
                        @endif
                        @if (request()->location)
                            in <strong>{{ request()->location }}</strong>
                        @endif
                    </div>
                @endif
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2>
                        @isset($selectedCategory)
                            {{ $selectedCategory->name }} Jobs
                        @else
                            All Jobs
                        @endisset
                        <small class="text-muted">({{ $jobs->total() }} found)</small>
                    </h2>
                </div>

                <div class="row">
                    @forelse($jobs as $job)
                        <div class="col-xl-6 col-lg-12 col-md-6 col-sm-12 mb-4">
                            <div class="job-card h-100">
                                <div class="card-top">
                                    @if ($job->company->verified)
                                        <span class="badge bg-success text-white">
                                            <i class="fas fa-check-circle me-1"></i> Verified
                                        </span>
                                    @endif
                                    <span class="category-tag">{{ $job->category->name ?? 'General' }}</span>
                                </div>
                                <div class="company-info">
                                    <div class="company-logo-wrapper">
                                        @if ($job->company->logo)
                                            <img src="{{ asset('storage/' . $job->company->logo) }}"
                                                alt="{{ $job->company->name }} Logo">
                                        @else
                                            <span
                                                style="font-size: 1.5rem; font-weight: bold; color: var(--text-primary);">{{ substr($job->company->name, 0, 1) }}</span>
                                        @endif
                                    </div>
                                    <div class="company-details">
                                        <div class="company-name">{{ $job->company->name }}</div>
                                        <div class="job-location"><i class="fas fa-map-marker-alt"></i>
                                            {{ $job->location }}
                                        </div>
                                    </div>
                                </div>
                                <h5 class="card-title">{{ $job->title }}</h5>
                                <p class="card-text">{{ Str::limit($job->description, 100) }}</p>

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
                                    <a href="{{ route('jobs.show', $job->id) }}" class="btn-apply-now">Apply Now</a>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12">
                            <div class="alert alert-info">No jobs found. Debug info:
                                Total jobs in DB: {{ \App\Models\JobPost::count() }},
                                Active jobs: {{ \App\Models\JobPost::where('is_active', true)->count() }}
                            </div>
                        </div>
                    @endforelse
                </div>

                {{-- pargination --}}
                @if ($jobs->hasPages())
                    <div class="pagination-wrapper">
                        <div class="pagination-info">
                            Showing {{ $jobs->firstItem() }} to {{ $jobs->lastItem() }} of {{ $jobs->total() }} results
                        </div>

                        <div class="pagination-nav">
                            @if ($jobs->onFirstPage())
                                <span class="page-link disabled">Previous</span>
                            @else
                                <a href="{{ $jobs->previousPageUrl() }}" class="page-link">Previous</a>
                            @endif

                            <ul class="pagination">
                                @foreach ($jobs->getUrlRange(1, $jobs->lastPage()) as $page => $url)
                                    <li class="page-item {{ $jobs->currentPage() == $page ? 'active' : '' }}">
                                        <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                                    </li>
                                @endforeach
                            </ul>

                            @if ($jobs->hasMorePages())
                                <a href="{{ $jobs->nextPageUrl() }}" class="page-link">Next</a>
                            @else
                                <span class="page-link disabled">Next</span>
                            @endif
                        </div>
                    </div>
                @endif

            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const categoryRadios = document.querySelectorAll('input[name="category_filter"]');
                const keywordInput = document.querySelector('input[name="keyword"]');
                const locationInput = document.querySelector('input[name="location"]');

                categoryRadios.forEach(radio => {
                    radio.addEventListener('change', function() {
                        let baseUrl = "{{ route('jobs.index') }}"; // Base URL for all jobs
                        let categoryId = this.value;

                        // Build query parameters for existing keyword/location
                        let queryParams = new URLSearchParams();
                        if (keywordInput && keywordInput.value) {
                            queryParams.append('keyword', keywordInput.value);
                        }
                        if (locationInput && locationInput.value) {
                            queryParams.append('location', locationInput.value);
                        }

                        let newUrl;
                        if (categoryId === 'all') {
                            // If "All Categories" is selected, go to base jobs index with existing filters
                            newUrl = baseUrl;
                            if (queryParams.toString()) {
                                newUrl += '?' + queryParams.toString();
                            }
                        } else {
                            // If a specific category is selected, use the category route
                            newUrl = "{{ url('jobs/category') }}/" + categoryId;
                            if (queryParams.toString()) {
                                newUrl += '?' + queryParams.toString();
                            }
                        }
                        window.location.href = newUrl;
                    });
                });
            });
        </script>
    @endpush
@endsection
