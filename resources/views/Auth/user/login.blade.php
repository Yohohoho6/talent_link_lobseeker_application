@extends('layouts.seeker')

@section('title', 'Job Seeker Login')

@section('content')

    <div class="login-container">
        <div class="login-card">
            <div class="login-form-side">
                <div class="login-header">
                    <h2>LOG IN</h2>
                    <p>Log In To Access Job Application</p>
                </div>
                <form method="POST" action="{{ route('user.login') }}">
                    @csrf
                    
                    <div class="form-group">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" id="email"
                            name="email" required autofocus>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="password" class="form-label d-flex justify-content-between align-items-center">
                            <span>Password</span>
                            <a href="#" class="forgot-password-link">Forgot Password?</a>
                        </label>
                        <input type="password" class="form-control @error('password') is-invalid @enderror" id="password"
                            name="password" required>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group form-check">
                        <input type="checkbox" class="form-check-input" id="remember_me" name="remember">
                        <label class="form-check-label" for="remember_me">Remember Me</label>
                    </div>
                    <button type="submit" class="btn login-button w-100">Login</button>
                </form>



                <div class="register-link">
                    <p>Already Have An Account? <a href="{{ route('user.register') }}">Sign Up</a></p>
                </div>
            </div>

            <div class="login-info-side">
                <div>
                    <div class="logo-text">PulseBoard</div>
                    <p class="info-text">
                        Welcome back! Log in to access your personalized dashboard, where real-time data and insights are
                        just
                        a click away. Stay on top of your performance metrics, manage tasks efficiently, and unlock the full
                        potential
                        of your workspace. Your streamlined control center awaits!
                    </p>
                </div>
                <div class="trusted-companies">
                    <p>Our Trusted Companies:</p>
                    <div class="company-logos-slider">
                        @foreach ($companies as $company)
                            <div class="partner-logo-item-new">
                                <a href="{{ route('company.show', $company) }}" title="View {{ $company->name }} profile">
                                    @if ($company->logo)
                                        <img src="{{ asset('storage/' . $company->logo) }}" alt="{{ $company->name }} Logo">
                                    @else
                                        <span
                                            style="font-size: 2.5rem; font-weight: bold; color: var(--accent-color);">{{ substr($company->name, 0, 1) }}</span>
                                    @endif
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
