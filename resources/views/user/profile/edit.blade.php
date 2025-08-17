@extends('layouts.seeker')

@section('title', 'Edit Profile')

@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow-sm border-0">
                    <div class="card-body p-4">
                        <div class="text-center mb-4">
                            <!-- Profile Picture Upload -->
                            <div class="position-relative d-inline-block mb-3">
                                <img id="profile-preview"
                                    src="{{ $user->profile ? asset('storage/profiles/' . $user->profile) : 'https://ui-avatars.com/api/?name=' . urlencode($user->name) . '&color=FFFFFF&background=3498db' }}"
                                    class="rounded-circle border border-4 border-light shadow-sm" width="120"
                                    height="120" style="object-fit: cover;">
                                <label for="profile-upload"
                                    class="btn btn-primary rounded-circle position-absolute bottom-0 end-0 p-2"
                                    style="width: 40px; height: 40px;">
                                    <i class="fas fa-camera m-0"></i>
                                    <input type="file" id="profile-upload" name="profile" class="d-none">
                                </label>
                            </div>
                            <h4 class="mb-0">{{ $user->name }}</h4>
                            <p class="text-muted mb-3">Member since {{ $user->created_at->format('M Y') }}</p>
                        </div>

                        <form method="POST" action="{{ route('user.profile.update') }}" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <!-- Add hidden field for profile removal -->
                            <input type="hidden" name="remove_profile" id="remove-profile" value="0">

                            <div class="row g-3">
                                <!-- Name Field -->
                                <div class="col-md-6">
                                    <label for="name" class="form-label">Full Name</label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror"
                                        id="name" name="name" value="{{ old('name', $user->name) }}" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Date of Birth Field -->
                                <div class="col-md-6">
                                    <label for="date_of_birth" class="form-label">Date of Birth</label>
                                    <input type="date" class="form-control @error('date_of_birth') is-invalid @enderror"
                                        id="date_of_birth" name="date_of_birth"
                                        value="{{ old('date_of_birth', $user->date_of_birth) }}">
                                    @error('date_of_birth')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Phone Field -->
                                <div class="col-12">
                                    <label for="phone" class="form-label">Phone Number</label>
                                    <input type="tel" class="form-control @error('phone') is-invalid @enderror"
                                        id="phone" name="phone" value="{{ old('phone', $user->phone) }}">
                                    @error('phone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Submit Button -->
                                <div class="col-12 mt-4">
                                    <button type="submit" class="btn btn-primary px-4 py-2">
                                        <i class="fas fa-save me-2"></i> Update Profile
                                    </button>
                                    <a href="{{ route('user.dashboard') }}"
                                        class="btn btn-outline-secondary px-4 py-2 ms-2">
                                        Cancel
                                    </a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

    </div>
    

    @push('scripts')
        <script>
            // Profile picture preview
            document.getElementById('profile-upload').addEventListener('change', function(e) {
                if (this.files && this.files[0]) {
                    const reader = new FileReader();
                    reader.onload = function(event) {
                        document.getElementById('profile-preview').src = event.target.result;
                        document.getElementById('remove-profile').value =
                            '0'; // Ensure we don't remove when uploading new
                    };
                    reader.readAsDataURL(this.files[0]);
                }
            });

            // Optional: Add profile picture removal button if needed
            @if ($user->profile)
                function removeProfileImage() {
                    document.getElementById('profile-preview').src = 'https://ui-avatars.com/api/?name=' +
                        encodeURIComponent('{{ $user->name }}') + '&color=FFFFFF&background=3498db';
                    document.getElementById('remove-profile').value = '1';
                    document.getElementById('profile-upload').value = '';
                }
            @endif
        </script>
    @endpush
@endsection
