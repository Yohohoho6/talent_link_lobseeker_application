@extends('layouts.seeker')

@section('content')
<div class="container py-5">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="display-5">Our Top Companies Hiring</h1>
            <p class="lead">Browse through verified companies posting jobs</p>
        </div>
    </div>

    <div class="row">
        @forelse($companies as $company)
        <div class="col-md-4 mb-4">
            <div class="card customer-card h-100">
                <div class="card-header position-relative">
                    @if($company->background_image)
                    <div class="customer-banner" style="background-image: url('{{ asset('storage/'.$company->background_image) }}');"></div>
                    @else
                    <div class="customer-banner no-banner"></div>
                    @endif
                    
                    <div class="customer-logo-wrapper">
                        <img src="{{ $company->logo_url }}" alt="{{ $company->name }}" class="customer-logo">
                    </div>
                </div>
                
                <div class="card-body text-center pt-5">
                    <h4 class="card-title">{{ $company->name }}</h4>
                    
                    @if($company->verified)
                    <span class="badge bg-success mb-2">
                        <i class="fas fa-check-circle"></i> Verified
                    </span>
                    @endif
                    
                    <p class="card-text text-muted">
                        {{ $company->JobPosts_count }} open positions
                    </p>
                    
                    <div class="d-flex justify-content-center gap-2">
                        <a href="{{ route('company.show', $company) }}" class="btn btn-outline-primary">
                            View Profile
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="alert alert-info">No companies found</div>
        </div>
        @endforelse
    </div>

    <div class="row mt-4">
        <div class="col-12 d-flex justify-content-center">
            {{ $companies->links() }}
        </div>
    </div>
</div>
@endsection