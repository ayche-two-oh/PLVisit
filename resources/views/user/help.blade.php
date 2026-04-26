@extends('layouts.app')

@section('title', 'Help & Support - PLV Campus Navigation')

@section('content')

<div class="user-help-page">
    <!-- Page Header -->
    <div class="user-help-header">
        <h1 class="user-help-title">Help & Support</h1>
        <p class="user-help-subtitle">Find answers and get assistance with PLV Campus Navigation</p>
    </div>

    <!-- Getting Started Section -->
    <section class="user-help-section">
        <h2 class="user-help-section-title">Getting Started</h2>
        <div class="user-help-cards-grid">
            <!-- Schedule a Visit Card -->
            <div class="user-help-card">
                <div class="user-help-card-icon">
                    <i class="fas fa-calendar-alt"></i>
                </div>
                <h3 class="user-help-card-title">Schedule a Visit</h3>
                <p class="user-help-card-description">
                    Go in "Visitation Form" from the sidebar. Fill in your details, select a building and floor, pick a date and time, upload a valid ID, then submit. You'll receive a QR code pass once approved.
                </p>
            </div>

            <!-- Use AR Navigation Card -->
            <div class="user-help-card">
                <div class="user-help-card-icon">
                    <i class="fas fa-cube"></i>
                </div>
                <h3 class="user-help-card-title">Use AR Navigation</h3>
                <p class="user-help-card-description">
                    Download the PLV AR Navigator app from the App Store or Google Play. Open the app on campus, grant on-camera and location permissions, then follow AR arrows to your destination.
                </p>
            </div>

            <!-- Your QR Pass Card -->
            <div class="user-help-card">
                <div class="user-help-card-icon">
                    <i class="fas fa-qrcode"></i>
                </div>
                <h3 class="user-help-card-title">Your QR Pass</h3>
                <p class="user-help-card-description">
                    After your visitation request is approved, a QR code will appear in your Notifications. Save it or screenshot it. Present it to the security guard at the campus entrance for scanning.
                </p>
            </div>

            <!-- Account Security Card -->
            <div class="user-help-card">
                <div class="user-help-card-icon">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h3 class="user-help-card-title">Account Security</h3>
                <p class="user-help-card-description">
                    Go to Security Settings to change your password, enable two-factor authentication, review active sessions, and check your login history.
                </p>
            </div>
        </div>
    </section>

    <!-- Still Need Help Section -->
    <section class="user-help-section user-help-still-need-help">
        <h2 class="user-help-section-title">Still Need Help?</h2>
        <div class="user-help-contact-grid">
            <!-- Email Us Card -->
            <div class="user-help-contact-card">
                <div class="user-help-contact-icon">
                    <i class="fas fa-envelope"></i>
                </div>
                <h3 class="user-help-contact-title">Email Us</h3>
                <p class="user-help-contact-description">For general inquiries and technical issues</p>
                <a href="mailto:support@plv.edu" class="user-help-contact-link">
                    support@plv.edu <i class="fas fa-external-link-alt"></i>
                </a>
            </div>

            <!-- Call Us Card -->
            <div class="user-help-contact-card">
                <div class="user-help-contact-icon">
                    <i class="fas fa-phone"></i>
                </div>
                <h3 class="user-help-contact-title">Call Us</h3>
                <p class="user-help-contact-description">Mon-Fri, 8:00 AM - 5:00 PM</p>
                <a href="tel:+6329131450" class="user-help-contact-link">
                    (02) 8131-4502 <i class="fas fa-external-link-alt"></i>
                </a>
            </div>

            <!-- Visit the Office Card -->
            <div class="user-help-contact-card">
                <div class="user-help-contact-icon">
                    <i class="fas fa-map-marker-alt"></i>
                </div>
                <h3 class="user-help-contact-title">Visit the Office</h3>
                <p class="user-help-contact-description">Admin Building, Room 102</p>
                <p class="user-help-office-hours">8 AM - 5 PM Weekdays</p>
            </div>
        </div>
    </section>
</div>

@endsection