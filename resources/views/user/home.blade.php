@extends('layouts.app')

@section('title', 'Home - PLV Website')

@section('content')

    @if (session('message'))
        <div class="user-home-status-message">
            <i class="fas fa-check-circle"></i> {{ session('message') }}
        </div>
    @endif

    {{-- Welcome Card --}}
    <div class="user-home-welcome-card">
        <p class="user-home-date-text">{{ now()->format('l, F d') }}</p>
        <h1 class="user-home-welcome-title">Welcome to Pamantasan ng Lungsod ng Valenzuela</h1>
        <p class="user-home-welcome-subtitle">
            Navigate the PLV campus with ease. 
            Schedule your visits, explore with AR, and stay updated with the latest campus announcements.
        </p>
    </div>

    {{-- Feature Cards Grid --}}
    <div class="user-home-feature-grid">
        
        {{-- Visitation System --}}
        <div class="user-home-card">
            <div class="user-home-card-header">
                <div class="user-home-icon-box user-home-circle user-home-blue-circle">
                    <i class="far fa-calendar-alt"></i>
                </div>
                <h3>Visitation System</h3>
            </div>
            <div class="user-home-card-body">
                <p>
                    Planning to visit a specific department or facility? Schedule your visit in advance, select your destination, and receive a digital QR pass for seamless entry.
                </p>
                <a href="{{ url('/visitation') }}" class="user-home-btn user-home-btn-blue">
                    Schedule a Visit <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>

        {{-- AR Wayfinding --}}
        <div class="user-home-card">
            <div class="user-home-card-header">
                <div class="user-home-icon-box user-home-circle user-home-white-circle">
                    <i class="fas fa-mobile-alt"></i>
                </div>
                <h3>AR Wayfinding</h3>
            </div>
            <div class="user-home-card-body">
                <p>
                    Never get lost again. Use your smartphone's camera to see real-time directions and easily navigate to your destination.
                </p>
                <a href="{{ url('/ar') }}" class="user-home-btn user-home-btn-green">
                    Launch AR Navigation <i class="fas fa-map-marker-alt"></i>
                </a>
            </div>
        </div>

    </div>

    {{-- Announcements Block --}}
    <div class="user-home-announcements-section">
        <div class="user-home-section-header">
            <i class="far fa-bell"></i>
            <h3>Campus Announcements</h3>
        </div>

        <div class="user-home-announcements-list">
            @forelse ($posts as $post)
                <div class="user-home-announcement-item">
                    <div class="user-home-item-text">
                        <h4>{{ $post->title }}</h4>
                        <p>{{ $post->body }}</p>
                    </div>
                    <span class="user-home-item-date">{{ $post->created_at->format('M d, Y') }}</span>
                </div>
            @empty
                {{-- Mock items just to look like the image if your database is empty --}}
                <div class="user-home-announcement-item">
                    <div class="user-home-item-text">
                        <h4>No Announcement</h4>
                    </div>
                </div>
            @endforelse
        </div>

        @if ($posts->hasPages())
            <div class="user-home-pagination-wrapper">
                {{ $posts->links() }}
            </div>
        @endif
    </div>

@endsection