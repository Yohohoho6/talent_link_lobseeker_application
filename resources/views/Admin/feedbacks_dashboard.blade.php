@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Seeker Feedbacks</h1>
    </div>

    @include('partials.alerts')

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>User</th>
                            <th>Subject</th>
                            <th>Message</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($feedbacks as $feedback)
                        <tr>
                            <td>
                                @if($feedback->user)
                                    {{ $feedback->user->name }}<br>
                                    <small class="text-muted">{{ $feedback->user->email }}</small>
                                @else
                                    {{ $feedback->name }}<br>
                                    <small class="text-muted">{{ $feedback->email }}</small>
                                @endif
                            </td>
                            <td>{{ $feedback->subject }}</td>
                            <td>{{ Str::limit($feedback->message, 50) }}</td>
                            <td>{{ $feedback->created_at->format('M d, Y h:i A') }}</td>
                            <td>
                                <button class="btn btn-sm btn-primary" data-bs-toggle="modal" 
                                    data-bs-target="#feedbackModal{{ $feedback->id }}">
                                    <i class="fas fa-eye"></i> View
                                </button>
                                
                                <form action="{{ route('admin.feedbacks.delete', $feedback->id) }}" 
                                    method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger"
                                        onclick="return confirm('Delete this feedback?')">
                                        <i class="fas fa-trash"></i> Delete
                                    </button>
                                </form>
                            </td>
                        </tr>

                        <!-- Modal for each feedback -->
                        <div class="modal fade" id="feedbackModal{{ $feedback->id }}" tabindex="-1">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Feedback Details</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <strong>From:</strong>
                                            @if($feedback->user)
                                                {{ $feedback->user->name }} ({{ $feedback->user->email }})
                                            @else
                                                {{ $feedback->name }} ({{ $feedback->email }})
                                            @endif
                                        </div>
                                        <div class="mb-3">
                                            <strong>Subject:</strong> {{ $feedback->subject }}
                                        </div>
                                        <div class="mb-3">
                                            <strong>Message:</strong>
                                            <div class="p-3 bg-light rounded">
                                                {{ $feedback->message }}
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <strong>Received:</strong> 
                                            {{ $feedback->created_at->format('F j, Y \a\t h:i A') }}
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center">No feedbacks found</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($feedbacks->hasPages())
            <div class="pagination-wrapper">
                <div class="pagination-info">
                    Showing {{ $feedbacks->firstItem() }} to {{ $feedbacks->lastItem() }} of {{ $feedbacks->total() }} results
                </div>
                <div class="pagination-nav">
                    @if($feedbacks->onFirstPage())
                        <span class="page-link disabled">Previous</span>
                    @else
                        <a href="{{ $feedbacks->previousPageUrl() }}" class="page-link">Previous</a>
                    @endif

                    <ul class="pagination">
                        @foreach($feedbacks->getUrlRange(1, $feedbacks->lastPage()) as $page => $url)
                            <li class="page-item {{ $feedbacks->currentPage() == $page ? 'active' : '' }}">
                                <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                            </li>
                        @endforeach
                    </ul>

                    @if($feedbacks->hasMorePages())
                        <a href="{{ $feedbacks->nextPageUrl() }}" class="page-link">Next</a>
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