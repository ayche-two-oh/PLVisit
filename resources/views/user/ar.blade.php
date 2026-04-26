@extends('layouts.app')

@section('title', 'AR Navigation - PLV Website')

@section('content')
    <div class="user-ar-page-container">
        <header class="user-ar-hero">
            <h1 class="user-ar-main-title">Experience Campus in AR</h1>
            <p class="user-ar-description">
                Download our mobile app to unlock real-time augmented reality wayfinding. See directional 
                arrows, building labels, and points of interest overlaid directly on your camera view.
            </p>
        </header>

        <section class="user-ar-download-card">
            <div class="user-ar-device-icon">
                <i class="fas fa-mobile-alt"></i>
            </div>
            <h2 class="user-ar-card-title">Download the PLV AR App</h2>
            <p class="user-ar-card-subtitle">Available for free on iOS and Android. Requires camera and location access.</p>
            
           <a href="https://drive.google.com/drive/u/0/folders/1I27VBVxTZrCeNlg2SVlkairLi-ftTJ6l?fbclid=IwY2xjawQ9j29leHRuA2FlbQIxMABicmlkETFWYk9HMFZaODhtSko5M0xKc3J0YwZhcHBfaWQQMjIyMDM5MTc4ODIwMDg5MgABHl46YXxFbhyjeVieUUgXqO6sVsWQz8Z7dWBNtHtcshwdB2k2glcm_gp1-YMK_aem_X7VnTr_FxIVKQNTs08l05A"
                    class="user-ar-btn-download"
                    target="_blank"
                    rel="noopener noreferrer">
                <i class="fas fa-download"></i> Download Now
            </a>
        </section>

        <section class="user-ar-how-it-works">
            <h2 class="user-ar-section-title">How It Works</h2>
            
            <div class="user-ar-steps-container">
                <div class="user-ar-step-line"></div>
                
                <div class="user-ar-step-item">
                    <div class="user-ar-step-icon-wrapper">
                        <i class="fas fa-download"></i>
                    </div>
                    <h3>1. Download App</h3>
                    <p>Install the app and grant camera & location permissions.</p>
                </div>

                <div class="user-ar-step-item">
                    <div class="user-ar-step-icon-wrapper">
                        <i class="fas fa-compass"></i>
                    </div>
                    <h3>2. Calibrate</h3>
                    <p>Scan your surroundings to let the app determine your exact location.</p>
                </div>

                <div class="user-ar-step-item">
                    <div class="user-ar-step-icon-wrapper">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <h3>3. Navigate</h3>
                    <p>Select a destination and follow the AR path on your screen.</p>
                </div>
            </div>
        </section>
    </div>
@endsection