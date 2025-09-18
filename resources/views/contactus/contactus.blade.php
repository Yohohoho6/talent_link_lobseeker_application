@extends('layouts.seeker')

@section('title', 'Contact Us')

@section('content')
    <div class="contact-hero-section">
        <div class="contact-hero-overlay"></div>
        <div class="container contact-hero-content">
            <h1 class="contact-hero-title">Contact Informations</h1>
            <p class="contact-hero-subtitle">
                We're here to help you with your job search and answer any questions about our platform.
            </p>
        </div>
    </div>

    <div class="container contact-page-content">
        <div class="row">
            <div class="col-md-5">
                <div class="contact-info-card">
                    <div class="contact-info-item">
                        <i class="fa fa-phone contact-info-icon"></i>
                        <div>
                            <h6 class="contact-info-label">Phone Number</h6>
                            <span class="contact-info-text">+959-999-123</span>
                        </div>
                    </div>
                    <div class="contact-info-item">
                        <i class="fa fa-envelope contact-info-icon"></i>
                        <div>
                            <h6 class="contact-info-label">Email Address</h6>
                            <span class="contact-info-text">hr@talentlink.com</span>
                        </div>
                    </div>
                    <div class="contact-info-item">
                        <i class="fa fa-fax contact-info-icon"></i>
                        <div>
                            <h6 class="contact-info-label">Fax Address</h6>
                            <span class="contact-info-text">+0123 4567 9876</span>
                        </div>
                    </div>
                    <div class="contact-info-item">
                        <i class="fa fa-map-marker contact-info-icon"></i>
                        <div>
                            <h6 class="contact-info-label">Location</h6>
                            <span class="contact-info-text">No.165, Pyay Road, Yangon</span>
                        </div>
                    </div>
                    <div class="contact-info-item">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d22455.735496696976!2d96.1398621593622!3d16.828434973933106!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x30c1eb3590712cc1%3A0xd1674b74cc622b2f!2sJunction%20Square!5e0!3m2!1smy!2smm!4v1754405084764!5m2!1smy!2smm"
                            width="100%" height="280px" style="border:0; border-radius: 10px;" allowfullscreen=""
                            loading="lazy" referrerpolicy="no-referrer-when-downgrade">
                        </iframe>
                    </div>
                </div>
            </div>
            <div class="col-md-7">
                <div class="contact-form-card" id="contact-form">
                    <h5 class="form-card-title">Send Messege</h5>
                    <p class="form-card-subtitle">
                        Have questions or need assistance? We're here to help! Reach out to our support team and we'll respond promptly.
                    </p>
                    <form method="POST" action="{{ route('contact.send') }}">
                        @csrf
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="name" class="form-label-custom">Your name</label>
                                <input type="text" value="{{ auth()->user()->name }}" class="form-control-custom"
                                    id="name" name="name" required>
                            </div>
                            <div class="col-md-6">
                                <label for="email" class="form-label-custom">Email address</label>
                                <input type="email" value="{{ auth()->user()->email }}" class="form-control-custom"
                                    id="email" name="email" required readonly>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="phone" class="form-label-custom">Phone number</label>
                                <input type="text" value="{{ auth()->user()->phone }}" class="form-control-custom"
                                    id="phone" name="phone" required readonly>
                            </div>
                            <div class="col-md-6">
                                <label for="subject" class="form-label-custom">Subject</label>
                                <input type="text" class="form-control-custom" id="subject" name="subject" required autofocus>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="message" class="form-label-custom">Messege</label>
                            <textarea class="form-control-custom" id="message" name="message" rows="5" required></textarea>
                        </div>
                        <button type="submit" class="btn-send-message">Send Messege</button>
                    </form>
                </div>
            </div>
        </div>
    </div>


@endsection
