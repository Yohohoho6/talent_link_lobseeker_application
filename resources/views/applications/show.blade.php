@extends('layouts.seeker')

@section('title', 'Application Details')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <span>Application Details</span>
                    <span class="badge 
                        @if($application->status->name == 'Pending') bg-warning text-dark
                        @elseif($application->status->name == 'Under Review') bg-info
                        @elseif($application->status->name == 'Shortlisted') bg-primary
                        @elseif($application->status->name == 'Hired') bg-success
                        @else bg-danger
                        @endif">
                        {{ $application->status->name }}
                    </span>
                </div>
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h5>Job Details</h5>
                            <p class="mb-1"><strong>Title:</strong> {{ $application->jobPost->title }}</p>
                            <p class="mb-1"><strong>Company:</strong> {{ $application->jobPost->company->name }}</p>
                            <p class="mb-1"><strong>Location:</strong> {{ $application->jobPost->location }}</p>
                            <p class="mb-1"><strong>Salary Range:</strong> {{ $application->jobPost->salary_range }}</p>
                        </div>
                        <div class="col-md-6">
                            <h5>Application Info</h5>
                            <p class="mb-1"><strong>Applied On:</strong> {{ $application->created_at->format('M d, Y') }}</p>
                            <p class="mb-1"><strong>Last Updated:</strong> {{ $application->updated_at->format('M d, Y') }}</p>
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <h5>Applient</h5>
                        <div class="border p-3 bg-light rounded">
                            {!! nl2br(e($application->user->name)) !!}
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <h5>Cover Letter</h5>
                        <div class="border p-3 bg-light rounded">
                            {!! nl2br(e($application->description)) !!}
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <h5>Attached CV</h5>
                        <a href="{{ asset('storage/' . $application->cv_form) }}" target="_blank" class="btn btn-outline-primary">
                            <i class="fas fa-file-pdf me-1"></i> View CV
                        </a>
                        <span class="ms-2 text-muted">({{ \Illuminate\Support\Str::afterLast($application->cv_form, '/') }})</span>
                    </div>
                </div>
            </div>
            
            @if(auth()->guard('company')->check() && auth()->guard('company')->user()->id == $application->jobPost->company_id)
            <div class="card">
                <div class="card-header bg-primary text-white">
                    Update Application Status
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('company.applications.updateStatus', $application) }}">
                        @csrf
                    <div class="mb-3">
                    <select name="status_id" class="form-select">
                        @foreach($statuses as $status)
                            <option value="{{ $status->id }}" 
                                {{ $application->status_id == $status->id ? 'selected' : '' }}>
                                {{ $status->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">Update Status</button>
                        </form>
                    </div>
                </div>
            @endif
            
            @if(auth()->guard('web')->check() && auth()->id() == $application->user_id)
            <div class="text-center mt-3">
                <a href="{{ route('jobs.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Back to My Applications
                </a>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection