<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Panel - {{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @vite(['resources/sass/admin.scss'])
    @stack('styles')
</head>

<body class="admin-layout">
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <h4 class="text-white mb-4 full-title">Admin Panel</h4>
            <h4 class="text-white mb-4 short-title">Admin</h4>
        </div>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
                    href="{{ route('admin.dashboard') }}">
                    <i class="fas fa-tachometer-alt"></i>
                    <span class="link-text">Dashboard</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.user_dashboard') ? 'active' : '' }}"
                    href="{{ route('admin.user_dashboard') }}">
                    <i class="fas fa-users"></i>
                    <span class="link-text">Users</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.company_dashboard') ? 'active' : '' }}"
                    href="{{ route('admin.company_dashboard') }}">
                    <i class="fas fa-building"></i>
                    <span class="link-text">Companies</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.feedbacks*') ? 'active' : '' }}"
                    href="{{ route('admin.feedback_dashboard') }}">
                    <i class="fas fa-file-alt"></i>
                    <span class="link-text">Seeker Feedbacks</span>
                </a>
            </li>
            {{-- <li class="nav-item mt-4">
                <a class="nav-link" href="{{ route('jobs.index') }}">
                    <i class="fas fa-arrow-left"></i>
                    <span class="link-text">Back to Site</span>
                </a>
            </li> --}}
        </ul>
    </div>

    <!-- Toggle Button -->
    <button class="sidebar-toggle">
        <i class="fas fa-chevron-left toggle-icon"></i>
    </button>

    <!-- Main Content -->
    <div class="main-content">
        @include('partials.alerts')
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const toggleBtn = document.querySelector('.sidebar-toggle');
            const sidebar = document.querySelector('.sidebar');
            const mainContent = document.querySelector('.main-content');
            const toggleIcon = document.querySelector('.toggle-icon');

            // Check localStorage for saved state
            const isCollapsed = localStorage.getItem('sidebarCollapsed') === 'true';

            if (isCollapsed) {
                sidebar.classList.add('collapsed');
                mainContent.classList.add('collapsed');
                toggleIcon.classList.add('rotated');
            }

            toggleBtn.addEventListener('click', function() {
                sidebar.classList.toggle('collapsed');
                mainContent.classList.toggle('collapsed');
                toggleIcon.classList.toggle('rotated');

                // Save state to localStorage
                localStorage.setItem('sidebarCollapsed', sidebar.classList.contains('collapsed'));
            });
        });
    </script>
    @stack('scripts')
</body>

</html>
