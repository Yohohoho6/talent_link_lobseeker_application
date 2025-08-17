@extends('layouts.seeker')

@section('title', $job->title)

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h2 class="card-title mb-1">{{ $job->title }}</h2>
                            <h4 class="card-subtitle text-muted">{{ $job->company->name }}</h4>
                        </div>
                        <span class="badge bg-primary">{{ $job->location }}</span>
                    </div>
                    
                    <div class="mb-4">
                        <h5 class="mb-2">Job Description</h5>
                        <p class="card-text">{!! nl2br(e($job->description)) !!}</p>
                    </div>
                    
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h5 class="mb-2">Salary Range</h5>
                            <p>{{ $job->salary_range }}</p>
                        </div>
                        <div class="col-md-6">
                            <h5 class="mb-2">Category</h5>
                            <p>{{ $job->category->name }}</p>
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-between align-items-center">
                        <small class="text-muted">Posted {{ $job->created_at->diffForHumans() }}</small>
                        @auth('web')
                          @if (!auth()->user()->applications()->where('job_post_id', $job->id)->exists())
                            <a href="{{route('applications.create', $job)}}" class="btn btn-primary">Apply Now</a>   
                          @else
                          
                            <button class="btn btn-success" disabled>Already Applied</button>
                            @endif
                        @else
                            <a href="{{ route('user.login')}}" class="btn btn-primary">Login to Apply</a>
                        @endauth
                    </div>
                </div>
            </div>
            
            <div class="card">
                <div class="card-header bg-primary">
                    <a class="text-light" href="{{ route('company.show', $job->company->id) }}">About {{ $job->company->name }}</a>

                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 text-center">
                            @if($job->company->logo)
                            <img src="{{ asset('storage/' . $job->company->logo) }}" class="img-fluid rounded mb-3" style="max-height: 100px;">
                            @else
                            <div class="bg-light rounded d-flex align-items-center justify-content-center mb-3" style="width: 100px; height: 100px; margin: 0 auto;">
                                <i class="fas fa-building fa-3x text-primary"></i>
                            </div>
                            @endif
                        </div>
                        <div class="col-md-9">
                            <p>{{ $job->company->description }}</p>
                            <div class="d-flex flex-wrap gap-2">
                                @if($job->company->website)
                                <a href="{{ $job->company->website }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-globe me-1"></i> Website
                                </a>
                                @endif
                                @if($job->company->address)
                                <a href="#" class="btn btn-sm btn-outline-secondary">
                                    <i class="fas fa-map-marker-alt me-1"></i> Location
                                </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection