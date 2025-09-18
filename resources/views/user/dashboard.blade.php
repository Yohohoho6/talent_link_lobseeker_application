@extends('layouts.seeker')

@section('title', 'Job Seeker Dashboard')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-3">
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    User Profile
                </div>
                <div class="card-body">
                    <div class="text-center mb-3">
                        <div class="bg-light rounded-circle d-flex align-items-center justify-content-center" style="width: 100px; height: 100px; margin: 0 auto;">
                            <i class="fas fa-user fa-3x text-primary"></i>
                        </div>
                    </div>
                    <h5 class="card-title text-center">{{ auth()->user()->name }}</h5>
                    <p class="card-text text-center text-muted">{{ auth()->user()->email }}</p>
                    <a href="{{ route('user.profile.edit')}}" class="btn btn-outline-primary w-100">Edit Profile</a>
                </div>
            </div>
        </div>
        <div class="col-md-9">
            <div class="card mb-4">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <span>Recommended Jobs For You</span>
                    <a href="{{ route('jobs.index') }}" class="btn btn-sm btn-light">View All</a>
                </div>
                <div class="card-body">
                    <div class="row">
                        @foreach($jobs as $job)
                        <div class="col-md-6 mb-4">
                            <div class="card h-100">
                                <div class="card-body">
                                    <h5 class="card-title">{{ $job->title }}</h5>
                                    <h6 class="card-subtitle mb-2 text-muted">{{ $job->company->name }}</h6>
                                    <p class="card-text">{{ Str::limit($job->description, 100) }}</p>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="badge bg-primary">{{ $job->location }}</span>
                                        <a href="{{ route('jobs.show', $job->id) }}" class="btn btn-sm btn-outline-primary">View Details</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header bg-primary text-white">
                    My Applications
                </div>
                <div class="card-body">
                    @if($applications->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Job Title</th>
                                    <th>Company</th>
                                    <th>Status</th>
                                    <th>Applied On</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($applications as $application)
                                <tr>
                                    <td>{{ $application->jobPost->title }}</td>
                                    <td>{{ $application->jobPost->company->name }}</td>
                                    <td>
                                        <span class="badge 
                                            @if($application->status->name == 'Pending') bg-warning text-dark
                                            @elseif($application->status->name == 'Under Review') bg-info
                                            @elseif($application->status->name == 'Shortlisted') bg-primary
                                            @elseif($application->status->name == 'Hired') bg-success
                                            @else bg-danger
                                            @endif">
                                            {{ $application->status->name }}
                                        </span>
                                    </td>
                                    <td>{{ $application->created_at->format('M d, Y') }}</td>
                                    <td>
                                        <a href="{{ route('applications.show', $application) }}" class="btn btn-sm btn-outline-primary">View</a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                    <div class="alert alert-info">
                        You haven't applied to any jobs yet.
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection