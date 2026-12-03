@extends('layouts.seeker')

@section('title', 'Apply for Job')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    Apply for {{ $jobPost->title }}
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('applications.store', $jobPost) }}" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="job_post_id" value="{{ $jobPost->id }}">
                        
                        <div class="mb-3">
                            <label for="cv" class="form-label">Upload Your CV (PDF only, max 10MB)</label>
                            <input type="file" class="form-control @error('cv') is-invalid @enderror" id="cv" name="cv" accept=".pdf" required>
                            @error('cv')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label for="description" class="form-label">Cover Letter</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="8" required>{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">Submit Application</button>
                            <a href="{{ route('jobs.show', $jobPost->id) }}" class="btn btn-outline-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection