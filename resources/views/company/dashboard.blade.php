@extends('layouts.app')

@section('title', 'Company Dashboard')

@section('content')
    <div class="container">
        {{-- notify lister  --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show mb-4">
                <i class="fas fa-check-circle"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show mb-4">
                <i class="fas fa-check-circle"></i>
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        <div class="row">
            <div class="col-12">
                <div class="company-banner position-relative mb-4 rounded"
                    style="height: 300px; background-image: url('{{ asset('storage/' . auth('company')->user()->background_image) }}'); background-size: cover; background-position: center;">

                    <div class="overlay position-absolute top-0 start-0 w-100 h-100"
                        style="background-color: rgba(0,0,0,0.1);">
                        @if (!auth('company')->user()->background_image)
                            <div class="d-flex justify-content-center align-items-center h-100">
                                <h1 class="text-white fw-bold">
                                    Welcome to {{ auth('company')->user()->name }}'s Dashboard
                                </h1>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

        </div>
        <div class="row">
            <div class="col-md-3">
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        Company Profile
                    </div>
                    <div class="card-body">
                        @if (optional(auth('company')->user())->verified)
                            <span class="badge bg-info text-light">
                                <i class="fas fa-check-circle me-1"></i> Verified
                            </span>
                        @endif
                        <div class="text-center ">
                            @if (auth('company')->user()->logo)
                                <img src="{{ asset('storage/' . auth('company')->user()->logo) }}"
                                    style="width: 100px; height: 100px; object-fit: cover;">
                            @else
                                <div class="bg-light  d-flex align-items-center justify-content-center"
                                    style="width: 100px; height: 100px; margin: 0 auto;">
                                    <i class="fas fa-building fa-3x text-primary"></i>
                                </div>
                            @endif
                        </div>
                        <h5 class="card-title text-center">{{ auth('company')->user()->name }}</h5>
                        <p class="card-text text-center text-muted">{{ auth('company')->user()->email }}</p>
                        <p class="card-text text-start text-muted">Address - {{ auth('company')->user()->address }}</p>
                        <a href="{{ route('company.profile.edit') }}" class="btn btn-outline-primary w-100"><i
                                class="fas fa-edit me-2"></i> Edit Profile</a>
                    </div>
                </div>
            </div>
            <div class="col-md-9">
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                        <span>Your Job Posts</span>
                        <a href="{{ route('job-posts.create') }}" class="btn btn-sm btn-light">Post New Job</a>
                    </div>
                    <div class="card-body">
                        @if ($jobPosts->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Title</th>
                                            <th>Location</th>
                                            <th>Applications</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($jobPosts as $jobPost)
                                            <tr>
                                                <td>{{ $jobPost->title ?? 'N/A' }}</td>
                                                <td>{{ $jobPost->location ?? 'N/A' }}</td>
                                                <td>{{ $jobPost->applications_count ?? 0 }}</td>
                                                <td>
                                                    <span
                                                        class="badge {{ $jobPost->is_active ? 'bg-success' : 'bg-secondary' }}">
                                                        {{ $jobPost->is_active ? 'Active' : 'Inactive' }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <a href="{{ route('job-posts.show', $jobPost->id) }}"
                                                        class="btn btn-sm btn-outline-primary">View</a>

                                                    <a href="{{ route('job-posts.delete', $jobPost->id) }}"
                                                        class="btn btn-sm fw-bold btn-outline-danger">Delete</a>

                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                                {{-- <!-- Pagination with proper styling -->
                        <div class="alert alert-info">
                            You haven't posted any jobs yet. 
                            <a href="{{ route('job-posts.create') }}" class="alert-link">Create your first job post</a>
                        </div> --}}
                            @else
                                <div class="alert alert-info">
                                    You haven't posted any jobs yet.
                                </div>
                        @endif
                    </div>
                </div>

                <div class="card">
                    <div class="card-header bg-primary text-white">
                        Recent Applications
                    </div>
                    <div class="card-body">
                        @if ($applications->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Applicant</th>
                                            <th>Job Title</th>
                                            <th>Status</th>
                                            <th>Applied On</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($applications as $application)
                                            <tr>
                                                <td>{{ $application->user->name }}</td>
                                                <td>{{ $application->jobPost->title }}</td>
                                                <td>
                                                    <span
                                                        class="badge 
                                            @if ($application->status->name == 'Pending') bg-warning text-dark
                                            @elseif($application->status->name == 'Under Review') bg-info
                                            @elseif($application->status->name == 'Shortlisted') bg-primary
                                            @elseif($application->status->name == 'Hired') bg-success
                                            @else bg-danger @endif">
                                                        {{ $application->status->name }}
                                                    </span>
                                                </td>
                                                <td>{{ $application->created_at->format('M d, Y') }}</td>
                                                <td>
                                                    <a href="{{ route('company.applications.show', $application->id) }}"
                                                        class="btn btn-sm btn-outline-primary">View</a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="alert alert-info">
                                No applications received yet.
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@section('scripts')
    <script>
        // Auto-dismiss alerts after 5 seconds
        window.setTimeout(function() {
            $('.alert').fadeTo(500, 0).slideUp(500, function() {
                $(this).remove();
            });
        }, 3000);
    </script>
@endsection
@endsection
