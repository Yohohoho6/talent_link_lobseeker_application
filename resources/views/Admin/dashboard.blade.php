@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <h1 class="mb-4">Admin Dashboard</h1>
    
    <!-- Tab Navigation -->
    <ul class="nav nav-tabs mb-4" id="adminTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="stats-tab" data-bs-toggle="tab" data-bs-target="#stats" type="button" role="tab">
                <i class="fas fa-chart-bar me-2"></i>Statistics
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="jobs-tab" data-bs-toggle="tab" data-bs-target="#jobs" type="button" role="tab">
                <i class="fas fa-briefcase me-2"></i>Recent Jobs
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="users-tab" data-bs-toggle="tab" data-bs-target="#users" type="button" role="tab">
                <i class="fas fa-users me-2"></i> Recent Users
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="feedbacks-tab" data-bs-toggle="tab" data-bs-target="#feedbacks" type="button" role="tab">
                <i class="fa-solid fa-comment-dots"></i> Recent Feedbacks   
            </button>
        </li>
    </ul>

    <!-- Tab Content -->
    <div class="tab-content" id="adminTabsContent">
        <!-- Stats Tab -->
        <div class="tab-pane fade show active" id="stats" role="tabpanel">
            <div class="row">
                <div class="col-md-3 mb-4">
                    <div class="card stat-card text-dark">
                        <div class="card-body">
                            <h5 class="card-title">Total Users</h5>
                            <h2 class="card-text">{{ $stats['users'] }}</h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="card stat-card text-dark">
                        <div class="card-body">
                            <h5 class="card-title">Total Companies</h5>
                            <h2 class="card-text">{{ $stats['companies'] }}</h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="card stat-card text-dark">
                        <div class="card-body">
                            <h5 class="card-title">Total Jobs</h5>
                            <h2 class="card-text">{{ $stats['jobs'] }}</h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="card stat-card text-dark">
                        <div class="card-body">
                            <h5 class="card-title">Total Applications</h5>
                            <h2 class="card-text">{{ $stats['applications'] }}</h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="card stat-card text-dark">
                        <div class="card-body">
                            <h5 class="card-title">Seeker Feedback</h5>
                            <h2 class="card-text">{{ $stats['contacts'] }}</h2>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Jobs Tab -->
        <div class="tab-pane fade" id="jobs" role="tabpanel">
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Title</th>
                                    <th>Company</th>
                                    <th>Posted</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentJobs as $job)
                                <tr>
                                    <td>{{ $job->title }}</td>
                                    <td>{{ $job->company->name }}</td>
                                    <td>{{ $job->created_at->diffForHumans() }}</td>
                                    <td>
                                        <span class="badge bg-{{ $job->is_active ? 'success' : 'secondary' }}">
                                            {{ $job->is_active ? 'Active' : 'Inactive' }}
                                        </span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Users Tab -->
        <div class="tab-pane fade" id="users" role="tabpanel">
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Joined</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentUsers as $user)
                                <tr>
                                    <td>{{ $user->name }}</td>
                                    <td>{{ $user->email }}</td>
                                    <td>{{ $user->created_at->diffForHumans() }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Feedbacks Tab -->
        <div class="tab-pane fade" id="feedbacks" role="tabpanel">
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Subject</th>
                                    <th>Content</th>
                                    <th>Post Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentFeedbacks as $feedbacks)
                                <tr>
                                    <td>{{ $feedbacks->name }}</td>
                                    <td>{{ $feedbacks->email }}</td> 
                                    <td>{{ $feedbacks->subject }}</td> 
                                    <td>{{ $feedbacks->message }}</td> 
                                    <td>{{ $feedbacks->created_at->diffForHumans() }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection