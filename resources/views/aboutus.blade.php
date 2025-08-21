@extends('layouts.seeker')

@section('title', 'About Us')

@section('content')

    <div class="about-us-container">
        <div class="about-us-hero"
            style="background-image: url('/images/background/aboutusbg.png'); background-size: cover; background-position: center;">

        </div>

        <div class="container py-5">
            <div class="about-image-grid">
                <img src="/images/background/aboutus1.png" alt="Team member 1">
                <img src="/images/background/aboutus2.png" alt="Team member 2">
                <img src="/images/background/aboutus3.png" alt="Team member 3">
                <img src="/images/background/aboutus4.png" alt="Team member 4">
            </div>
        </div>

        <div class="container py-5">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h2 class="about-section-heading">We make sure your idea & creation delivered properly</h2>
                </div>
                <div class="col-md-6">
                    <p class="about-section-text">
                        At our platform, we believe every idea and creation deserves the right spotlight. Whether you’re a
                        job seeker showcasing your talent or an employer looking to bring visions to life, we make sure your
                        efforts are presented clearly and professionally.
                    </p>
                    <p class="about-section-text">
                        From concept to delivery, we take care of the details so your work reaches the right audience. With our reliable tools and support, you can focus on what you do best—creating, innovating, and growing—while we ensure your ideas are delivered properly.
                    </p>
                </div>
            </div>
        </div>

        <div class="container py-5">
            <div class="row align-items-center flex-md-row-reverse">
                <div class="col-md-6">
                    <div class="position-relative text-center">
                        <img src="/images/background/talentlinkFolder.png" alt="Founder"
                            class="img-fluid rounded-lg">
                        <div class="founder-quote-box">
                            "Making an Impact, together"
                            <div class="founder-name">Society Founder</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <h2 class="about-section-heading">We empower small business owners</h2>
                    <p class="about-section-text">
                        We give small business owners the tools and support they need to grow with confidence. Our platform helps turn challenges into opportunities, making success more achievable every day.
                    </p>
                    <p class="about-section-text">
                        
                    </p>
                </div>
            </div>
        </div>

        <div class="container py-5 text-center">
            <h2 class="about-section-heading">We help business to grow faster and bigger</h2>
            <p class="about-section-text">
                Our platform is designed to accelerate your business growth with reliable strategies and smart solutions. 
            </p>

            <div class="row mt-5">
                <div class="col-md-4">
                    <div class="feature-box">
                        <i class="fas fa-users"></i>
                        <h5 class="feature-title">Professional Team</h5>
                        <p class="feature-text">Our expert team is dedicated to delivering the best solutions for your growth.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-box">
                        <i class="fas fa-bullseye"></i>
                        <h5 class="feature-title">Target Oriented</h5>
                        <p class="feature-text">We focus on clear goals to achieve measurable results for your business.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-box">
                        <i class="fas fa-shield-alt"></i>
                        <h5 class="feature-title">Success Guarantee</h5>
                        <p class="feature-text">With our proven approach, we ensure your success is always within reach.</p>
                    </div>
                </div>
            </div>
        </div>

    </div>

@endsection
