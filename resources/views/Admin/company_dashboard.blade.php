@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Company Management</h1>
    </div>

    {{-- @include('partials.alerts') --}}

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Company</th>
                            <th>Email</th>
                            <th>Jobs</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($companies as $company)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <img src="{{ $company->logo_url }}" alt="{{ $company->name }}" 
                                         class="rounded-circle me-2" width="40" height="40">
                                    {{ $company->name }}
                                </div>
                            </td>
                            <td>{{ $company->email }}</td>
                            <td>{{ $company->job_posts_count }}</td>
                            <td>
                                @if($company->verified)
                                    <span class="badge bg-success">Verified</span>
                                @else
                                    <span class="badge bg-secondary">Unverified</span>
                                @endif
                            </td>
                            <td>
                                @if($company->verified)
                                    <form action="{{ route('admin.companies.unverify', $company->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-warning">
                                            <i class="fas fa-times-circle"></i> Unverify
                                        </button>
                                    </form>
                                @else
                                    <form action="{{ route('admin.companies.verify', $company->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-success">
                                            <i class="fas fa-check-circle"></i> Verify
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center">No companies found</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($companies->hasPages())
            <div class="pagination-wrapper">
                <div class="pagination-info">
                    Showing {{ $companies->firstItem() }} to {{ $companies->lastItem() }} 
                    of {{ $companies->total() }} results
                </div>
                
                <div class="pagination-nav">
                    @if($companies->onFirstPage())
                        <span class="page-link disabled">Previous</span>
                    @else
                        <a href="{{ $companies->previousPageUrl() }}" class="page-link">Previous</a>
                    @endif

                    <ul class="pagination">
                        @foreach($companies->getUrlRange(1, $companies->lastPage()) as $page => $url)
                            <li class="page-item {{ $companies->currentPage() == $page ? 'active' : '' }}">
                                <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                            </li>
                        @endforeach
                    </ul>

                    @if($companies->hasMorePages())
                        <a href="{{ $companies->nextPageUrl() }}" class="page-link">Next</a>
                    @else
                        <span class="page-link disabled">Next</span>
                    @endif
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection