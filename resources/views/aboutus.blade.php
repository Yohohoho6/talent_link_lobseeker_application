@extends('layouts.seeker')

@section('title', 'About Us')

@section('content')

<div class="about-us-container">
    <div class="about-us-hero">
        <h1 class="about-us-title">About us</h1>
        <p class="about-us-subtitle">
            Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut elit tellus, luctus nec ullamcorper mattis, pulvinar dapibus leo.
        </p>
    </div>

    <div class="container py-5">
        <div class="about-image-grid">
            <img src="https://placehold.co/400x300/f0f2f5/8a8a8a?text=Image+1" alt="Team member 1">
            <img src="https://placehold.co/400x300/f0f2f5/8a8a8a?text=Image+2" alt="Team member 2">
            <img src="https://placehold.co/400x300/f0f2f5/8a8a8a?text=Image+3" alt="Team member 3">
            <img src="https://placehold.co/400x300/f0f2f5/8a8a8a?text=Image+4" alt="Team member 4">
        </div>
    </div>

    <div class="container py-5">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h2 class="about-section-heading">We make sure your idea & creation delivered properly</h2>
            </div>
            <div class="col-md-6">
                <p class="about-section-text">
                    Pellentesque mollis urna vel semper egestas. Duis ac dictum lacus. Suspendisse non nunc ex malesuada. Quisque ut eleifend urna. Etiam nec porttitor est. Sed ullamcorper erat. Fusce euismod ipsum eget nunc pulvinar feugiat.
                </p>
                <p class="about-section-text">
                    Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat
                </p>
            </div>
        </div>
    </div>

    <div class="container py-5">
        <div class="row align-items-center flex-md-row-reverse">
            <div class="col-md-6">
                <div class="position-relative text-center">
                    <img src="https://placehold.co/600x400/f0f2f5/8a8a8a?text=Founder+Image" alt="Founder" class="img-fluid rounded-lg">
                    <div class="founder-quote-box">
                        "Making an Impact, together"
                        <div class="founder-name">Society Founder</div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <h2 class="about-section-heading">We empower small business owners</h2>
                <p class="about-section-text">
                    Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat
                </p>
                <p class="about-section-text">
                    "Eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation"
                </p>
            </div>
        </div>
    </div>
    
    <div class="container py-5 text-center">
        <h2 class="about-section-heading">We help business to grow faster and bigger</h2>
        <p class="about-section-text">
            Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.
        </p>

        <div class="row mt-5">
            <div class="col-md-4">
                <div class="feature-box">
                    <i class="fas fa-users"></i>
                    <h5 class="feature-title">Professional Team</h5>
                    <p class="feature-text">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut elit tellus, luctus nec ullamcorper.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-box">
                    <i class="fas fa-bullseye"></i>
                    <h5 class="feature-title">Target Oriented</h5>
                    <p class="feature-text">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut elit tellus, luctus nec ullamcorper.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-box">
                    <i class="fas fa-shield-alt"></i>
                    <h5 class="feature-title">Success Guarantee</h5>
                    <p class="feature-text">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut elit tellus, luctus nec ullamcorper.</p>
                </div>
            </div>
        </div>
    </div>

</div>

@endsection
