@extends('layouts.seeker')

@section('content')
    <div class="container py-4">
        <div class="row mb-4">
            <div class="col-12">
                <h1 class="display-5">My Applications</h1>
                <p class="lead">Track the status of your job applications</p>
            </div>
        </div>

        <div class="card">
            <div class="card-header bg-primary text-white">
                <i class="fas fa-file-alt me-2"></i> Application History
            </div>

            <div class="card-body">
                @if ($applications->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Job Title</th>
                                    <th>Company</th>
                                    <th>Status</th>
                                    <th>Applied On</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($applications as $application)
                                    <tr>
                                        <td>
                                            <a href="{{ route('jobs.show', $application->jobPost) }}"
                                                class="text-decoration-none">
                                                {{ $application->jobPost->title }}
                                            </a>
                                        </td>
                                        <td>
                                            <a href="{{ route('company.show', $application->jobPost->company) }}"
                                                class="text-decoration-none">
                                                {{ $application->jobPost->company->name }}
                                            </a>
                                        </td>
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
                                            <div class="d-flex gap-2">
                                                <a href="{{ route('applications.show', $application) }}"
                                                    class="btn btn-sm btn-primary text-light text-decoration-none">
                                                    <i class="fas fa-eye"></i> View
                                                </a>

                                                <form action="{{ route('applications.destroy', $application) }}"
                                                    method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger"
                                                        onclick="return confirm('Are you sure you want to delete this application? This action cannot be undone.')">
                                                        <i class="fas fa-trash-alt"></i> Delete
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i> You haven't applied to any jobs yet.
                        <a href="{{ route('jobs.all') }}" class="alert-link text-decoration-none">Browse jobs</a> to get
                        started.
                    </div>
                @endif
            </div>

            @if ($applications->hasPages())
                <div class="card-footer">
                    <div class="d-flex justify-content-center">
                        {{ $applications->links() }}
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .table-hover tbody tr:hover {
            background-color: rgba(0, 123, 255, 0.05);
        }

        .badge {
            font-size: 0.85em;
            padding: 0.5em 0.75em;
            border-radius: 0.25rem;
        }

        .card-header {
            font-weight: 600;
            font-size: 1.1rem;
        }

        /* Remove underline from all links in table */
        .table a {
            text-decoration: none;
            color: inherit;
        }

        /* Hover effect for table links */
        .table a:hover {
            color: var(--bs-primary);
        }

        /* Alert link styling */
        .alert-link {
            text-decoration: none;
            font-weight: 500;
        }
    </style>
@endpush
