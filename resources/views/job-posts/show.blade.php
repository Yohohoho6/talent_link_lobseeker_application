@extends('layouts.app')

@section('title', 'Job Post Details')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4>{{ $jobPost->title }}</h4>
                </div>
                <div class="card-body">
                    <div class="mb-4">
                        <h5>Job Details</h5>
                        <p><strong>Location:</strong> {{ $jobPost->location }}</p>
                        <p><strong>Salary Range:</strong> {{ $jobPost->salary_range }}</p>
                        <p><strong>Status:</strong> 
                            <span class="badge {{ $jobPost->is_active ? 'bg-success' : 'bg-secondary' }}">
                                {{ $jobPost->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </p>
                    </div>

                    <div class="mb-4 ">
                        <h5>Description</h5>
                        <p>{!! nl2br(e($jobPost->description)) !!}</p>
                    </div>

                    <div class="mb-4">
                        <h5>Applications ({{ $jobPost->applications->count() }})</h5>
                        @if($jobPost->applications->count() > 0)
                            <ul class="list-group">
                                @foreach($jobPost->applications as $application)
                                <li class="list-group-item">
                                    {{ $application->user->name }} - 
                                    <span class="badge 
                                        @if($application->status->name == 'Pending') bg-warning text-dark
                                        @elseif($application->status->name == 'Under Review') bg-info
                                        @elseif($application->status->name == 'Shortlisted') bg-primary
                                        @elseif($application->status->name == 'Hired') bg-success
                                        @else bg-danger
                                        @endif">
                                        {{ $application->status->name }}
                                    </span>
                                </li>
                                @endforeach
                            </ul>
                        @else
                            <p>No applications yet</p>
                        @endif
                    </div>

                    <div class="mt-4">
                        <a href="{{ route('job-posts.edit', $jobPost->id) }}" class="btn btn-primary">
                            Edit Job Post
                        </a>
                        <a href="{{ route('company.dashboard') }}" class="btn btn-secondary">
                            Back to Dashboard
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection