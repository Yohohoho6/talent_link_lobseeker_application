@extends('layouts.seeker')

@section('title', 'Job Seeker Registration')

@section('content')

    <div class="login-container">
        <div class="login-card">
            <div class="login-form-side">
                <div class="login-header">
                    <h2>REGISTER</h2>
                    <p>Create An Account To Start Your Job Search</p>
                </div>
                <form method="POST" action="{{ route('user.register') }}">
                    @csrf
                    <div class="form-group">
                        <label for="name" class="form-label">Full Name</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name"
                            name="name" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" id="email"
                            name="email" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control @error('password') is-invalid @enderror" id="password"
                            name="password" required>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="password_confirmation" class="form-label">Confirm Password</label>
                        <input type="password" class="form-control" id="password_confirmation" name="password_confirmation"
                            required>
                    </div>
                    <button type="submit" class="btn login-button w-100">Register</button>
                </form>

                <div class="register-link">
                    <p>Already Have An Account? <a href="{{ route('user.login') }}">Login Here</a></p>
                </div>
            </div>

            <div class="login-info-side">
                <div>
                    <div class="logo-text">PulseBoard</div>
                    <p class="info-text">
                        Sign up today to discover your dream job! Our platform connects you with leading companies,
                        offers
                        personalized job recommendations, and provides the tools you need to build a successful career.
                        Your future starts here!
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