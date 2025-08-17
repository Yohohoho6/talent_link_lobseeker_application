@extends('layouts.app')

@section('title', 'Company - ' . ($__env->yieldContent('title') ?? 'Dashboard'))

@section('content')
    <div class="company-container">
        @auth('company')
            <div class="row">
                <div class="col-md-3">
                    <div class="card company-sidebar">
                        <div class="card-body">
                            <h5 class="card-title">Company Menu</h5>
                            <ul class="nav flex-column">
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('company.dashboard') }}">Dashboard</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('company.profile') }}">Company Profile</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('company.jobs.index') }}">Job Posts</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('company.jobs.create') }}">Post New Job</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('company.applicants') }}">Applicants</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-md-9">
                    @yield('company-content')
                </div>
            </div>
        @else
            @yield('company-content')
        @endauth
    </div>
@endsection

@push('styles')
    @vite(['resources/sass/company.scss'])
@endpush