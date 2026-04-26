@extends('layouts.app')

@section('title', 'About Us - Capstone Project')

@section('content')

<section class="user-about-page">

    <section class="user-about-hero-card">
        <div class="user-about-intro">
            <h2>Your Guide Around PLV</h2>
            <p>
                Getting around PLV doesn't have to be confusing. Our system helps students, faculty, and visitors find their way quickly and effortlessly. Whether it's your first day or you're just in a hurry, we make campus navigation simple, intuitive, and stress-free.
            </p>
        </div>
    </section>

    <section class="user-about-mission-vision">

        <div class="user-about-mission-vision-card">
            <div class="user-about-card-icon">
                <i class="fas fa-bullseye"></i>
            </div>
            <div class="user-about-card-content">
                <h2>Our Mission</h2>
                <p>
                    To provide a cutting-edge digital wayfinding solution that eliminates confusion and enhances the campus experience through technology.
                </p>
            </div>
        </div>

        <div class="user-about-mission-vision-card">
            <div class="user-about-card-icon">
                <i class="fas fa-eye"></i>
            </div>
            <div class="user-about-card-content">
                <h2>Our Vision</h2>
                <p>
                    To become the standard for smart campus navigation, integrating augmented reality and real-time data for universities worldwide.
                </p>
            </div>
        </div>

        <div class="user-about-mission-vision-card">
            <div class="user-about-card-icon">
                <i class="fas fa-heart"></i>
            </div>
            <div class="user-about-card-content">
                <h2>Our Values</h2>
                <p>
                    Innovation, accessibility, user-centric design, and security. We build tools that respect privacy while delivering real value.
                </p>
            </div>
        </div>

    </section>

    <section class="user-about-team-section user-about-dark-section">

        <div class="user-about-section-header user-about-section-header-centered">
            <h2>Meet Our Team</h2>
            <p>The developers behind the PLV Campus Navigation system.</p>
        </div>

        <div class="user-about-team-grid">

            <div class="user-about-team-card user-about-team-card-dark">
                <div class="user-about-member-image-container">
                    <img src="{{ asset('uploads/ATEZADO.jpg') }}" alt="Lance Zedrick F. Atezado">
                </div>
                <div class="user-about-member-info">
                    <h3>Lance Zedrick F. Atezado</h3>
                    <p class="user-about-member-role">Project Manager</p>
                    <p class="user-about-member-description">Leads project planning and overall system coordination.</p>

                    <div class="user-about-member-social">
                        <a href="https://www.facebook.com/lanceatezado" class="user-about-social-icon" target="_blank">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="https://github.com/ATEZADO" class="user-about-social-icon" target="_blank">
                            <i class="fab fa-github"></i>
                        </a>
                        <a href="https://mail.google.com/mail/?view=cm&to=misterlahnce@gmail.com" class="user-about-social-icon" target="_blank">
                            <i class="fas fa-envelope"></i>
                        </a>
                    </div>
                </div>
            </div>

            <div class="user-about-team-card user-about-team-card-dark">
                <div class="user-about-member-image-container">
                    <img src="{{ asset('uploads/JOSE.jpg') }}" alt="Kristine Joy B. Jose">
                </div>
                <div class="user-about-member-info">
                    <h3>Kristine Joy B. Jose</h3>
                    <p class="user-about-member-role">Lead Developer</p>
                    <p class="user-about-member-description">Oversees the development process and ensures code quality.</p>

                    <div class="user-about-member-social">
                        <a href="https://www.facebook.com/jskrstn?mibextid=ZbWKwL" class="user-about-social-icon" target="_blank">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="https://github.com/tin-yy" class="user-about-social-icon" target="_blank">
                            <i class="fab fa-github"></i>
                        </a>
                        <a href="https://mail.google.com/mail/?view=cm&to=kristin.jose24@gmail.com" class="user-about-social-icon" target="_blank">
                            <i class="fas fa-envelope"></i>
                        </a>
                    </div>
                </div>
            </div>

            <div class="user-about-team-card user-about-team-card-dark">
                <div class="user-about-member-image-container">
                    <img src="{{ asset('uploads/CRUZ.jpg') }}" alt="John Joseph A. Cruz">
                </div>
                <div class="user-about-member-info">
                    <h3>John Joseph A. Cruz</h3>
                    <p class="user-about-member-role">UI/UX Designer</p>
                    <p class="user-about-member-description">Creates intuitive and visually appealing user interfaces.</p>

                    <div class="user-about-member-social">
                        <a href="https://www.facebook.com/jj.cruz.39501789" class="user-about-social-icon" target="_blank">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="https://github.com/ayche-two-oh" class="user-about-social-icon" target="_blank">
                            <i class="fab fa-github"></i>
                        </a>
                        <a href="https://mail.google.com/mail/?view=cm&to=cruz.jj252@gmail.com" class="user-about-social-icon" target="_blank">
                            <i class="fas fa-envelope"></i>
                        </a>
                    </div>
                </div>
            </div>

        </div>

    </section>

    <section class="user-about-features">

        <div class="user-about-section-header user-about-section-header-centered user-about-section-header-light">
            <h2>Key Features</h2>
            <p>Everything you need to navigate the campus.</p>
        </div>

        <div class="user-about-features-container">

            <div class="user-about-feature-item">
                <div class="user-about-feature-icon">
                    <i class="fas fa-map"></i>
                </div>
                <div class="user-about-feature-content">
                    <h3>Interactive Maps</h3>
                    <p>Detailed, zoomable campus maps with building outlines and pathways.</p>
                </div>
            </div>

            <div class="user-about-feature-item">
                <div class="user-about-feature-icon">
                    <i class="fas fa-mobile-alt"></i>
                </div>
                <div class="user-about-feature-content">
                    <h3>AR Navigation</h3>
                    <p>Real-time augmented reality overlays guiding you step-by-step.</p>
                </div>
            </div>

            <div class="user-about-feature-item">
                <div class="user-about-feature-icon">
                    <i class="fas fa-calendar-alt"></i>
                </div>
                <div class="user-about-feature-content">
                    <h3>Visit Scheduling</h3>
                    <p>Streamlined process for booking campus visits and meetings.</p>
                </div>
            </div>

        </div>

    </section>

</section>

@endsection