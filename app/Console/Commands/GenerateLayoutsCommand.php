<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class GenerateLayoutsCommand extends Command
{
    protected $signature = 'make:layouts {--force : Overwrite existing files}';
    protected $description = 'Create seeker and company layout files';

    public function handle()
    {
        $layouts = [
            'seeker' => [
                'view' => __DIR__.'/../../../resources/views/layouts/seeker.blade.php',
                'content' => <<<'BLADE'
@extends('layouts.app')

@section('title', 'Job Seeker - ' . ($__env->yieldContent('title') ?? 'Dashboard'))

@section('content')
    <div class="seeker-container">
        @auth('web')
            <div class="row">
                <div class="col-md-3">
                    <div class="card seeker-sidebar">
                        <div class="card-body">
                            <h5 class="card-title">Job Seeker Menu</h5>
                            <ul class="nav flex-column">
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('user.dashboard') }}">Dashboard</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('user.profile') }}">My Profile</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('user.jobs.index') }}">Browse Jobs</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('user.applications') }}">My Applications</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-md-9">
                    @yield('seeker-content')
                </div>
            </div>
        @else
            @yield('seeker-content')
        @endauth
    </div>
@endsection

@push('styles')
    @vite(['resources/sass/seeker.scss'])
@endpush
BLADE,
                'scss' => __DIR__.'/../../../resources/sass/seeker.scss',
                'scss_content' => <<<'SCSS'
.seeker-container {
    .seeker-sidebar {
        background-color: #f8f9fa;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        
        .nav-link {
            color: #495057;
            padding: 0.5rem 1rem;
            border-radius: 5px;
            
            &:hover {
                background-color: #e9ecef;
                color: #0d6efd;
            }
        }
    }
    
    .card {
        margin-bottom: 20px;
        border: none;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }
}
SCSS
            ],
            'company' => [
                'view' => __DIR__.'/../../../resources/views/layouts/company.blade.php',
                'content' => <<<'BLADE'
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
BLADE,
                'scss' => __DIR__.'/../../../resources/sass/company.scss',
                'scss_content' => <<<'SCSS'
.company-container {
    .company-sidebar {
        background-color: #f8f9fa;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        
        .nav-link {
            color: #495057;
            padding: 0.5rem 1rem;
            border-radius: 5px;
            
            &:hover {
                background-color: #e9ecef;
                color: #198754;
            }
        }
    }
    
    .card {
        margin-bottom: 20px;
        border: none;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }
}
SCSS
            ]
        ];

        foreach ($layouts as $type => $files) {
            // Create view file
            if (!File::exists($files['view']) || $this->option('force')) {
                File::put($files['view'], $files['content']);
                $this->info("Created {$type} layout view: " . str_replace(base_path(), '', $files['view']));
            } else {
                $this->error("{$type} layout view already exists: " . str_replace(base_path(), '', $files['view']));
            }

            // Create SCSS file
            if (!File::exists($files['scss']) || $this->option('force')) {
                File::put($files['scss'], $files['scss_content']);
                $this->info("Created {$type} SCSS file: " . str_replace(base_path(), '', $files['scss']));
            } else {
                $this->error("{$type} SCSS file already exists: " . str_replace(base_path(), '', $files['scss']));
            }
        }

        $this->info('Layout files generated successfully!');
    }
}