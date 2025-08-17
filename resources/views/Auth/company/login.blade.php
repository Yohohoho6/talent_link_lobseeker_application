@extends('layouts.app')

@section('title', 'Company Login')

@section('content')
    <div class="login-container">
        <div class="login-card">
            <div class="login-form-side">
                <div class="login-header">
                    <h2>COMPANY LOG IN</h2>
                    <p>Log In To Access Your Company Dashboard</p>
                </div>
                <form method="POST" action="{{ route('company.login') }}">
                    @csrf
                    
                    <div class="form-group">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" id="email"
                            name="email" required>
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
                    <p>Don't have an account? <a href="{{ route('company.register') }}">Register here</a></p>
                </div>
            </div>

            <div class="login-info-side">
                <div>
                    <div class="logo-text">PulseBoard</div>
                    <p class="info-text">
                        Welcome back! Log in to access your company dashboard where you can manage job postings, 
                        review applications, and connect with top talent. Gain insights into your hiring process 
                        and streamline your recruitment workflow. Your powerful hiring toolkit awaits!
                    </p>
                </div>
                <div class="trusted-companies">
                    <p>Trusted By Top Job Seekers:</p>
                    <div class="company-logos-slider">
                        <!-- You can add job seeker testimonials or featured candidates here if needed -->
                        <div class="partner-logo-item-new">
                            <span style="font-size: 2.5rem; font-weight: bold; color: var(--accent-color);">JS</span>
                        </div>
                        <div class="partner-logo-item-new">
                            <span style="font-size: 2.5rem; font-weight: bold; color: var(--accent-color);">TS</span>
                        </div>
                        <div class="partner-logo-item-new">
                            <span style="font-size: 2.5rem; font-weight: bold; color: var(--accent-color);">AS</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection