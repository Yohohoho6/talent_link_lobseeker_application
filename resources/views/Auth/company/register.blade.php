@extends('layouts.app')

@section('title', 'Company Registration')

@section('content')
    <div class="login-container">
        <div class="login-card" style="max-width: 800px;">
            <div class="login-form-side" style="width: 100%;">
                <div class="login-header">
                    <h2>COMPANY REGISTRATION</h2>
                    <p>Create your company account to start posting jobs</p>
                </div>
                
                <form method="POST" action="{{ route('company.register') }}" enctype="multipart/form-data">
                    @csrf

                    <!-- Logo Field -->
                    <div class="form-group text-center">
                        <div class="mb-2">
                            <img id="logoPreview" src="{{ asset('images/companylogo/talentLinklogo.png') }}" 
                                 alt="Company Logo" class="rounded-circle" 
                                 style="width: 200px; height: 200px; object-fit: cover;">
                        </div>
                        <label for="logo" class="form-label">Company Logo</label>
                        <input type="file" class="form-control @error('logo') is-invalid @enderror" 
                               id="logo" name="logo" onchange="previewLogo(event)">
                        @error('logo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Max 20MB (Recommended: 300x300 pixels)</small>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name" class="form-label">Company Name</label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                       id="name" name="name" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                       id="email" name="email" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                       id="password" name="password" required>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="password_confirmation" class="form-label">Confirm Password</label>
                                <input type="password" class="form-control" 
                                       id="password_confirmation" name="password_confirmation" required>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="website" class="form-label">Website (Optional)</label>
                        <input type="url" class="form-control @error('website') is-invalid @enderror" 
                               id="website" name="website">
                        @error('website')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="address" class="form-label">Address</label>
                        <textarea class="form-control @error('address') is-invalid @enderror" 
                                  id="address" name="address" rows="2"></textarea>
                        @error('address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" 
                                  id="description" name="description" rows="3"></textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn login-button w-100">Register</button>
                </form>

                <div class="register-link">
                    <p>Already have an account? <a href="{{ route('company.login') }}">Login here</a></p>
                </div>
            </div>
        </div>
    </div>

    <script>
        function previewLogo(event) {
            const input = event.target;
            const preview = document.getElementById('logoPreview');

            if (input.files && input.files[0]) {
                const reader = new FileReader();

                reader.onload  = function(e) {
                    preview.src = e.target.result;
                }

                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
@endsection