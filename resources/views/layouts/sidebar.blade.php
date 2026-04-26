<aside class="user-sidebar">
    <a href="{{ route('home') }}" class="user-sidebar-brand" style="text-decoration: none;">
        <img src="{{ asset('uploads/logo.png') }}" 
             alt="PLV Logo" 
             class="user-sidebar-logo"
             style="object-fit: contain;">

        <span class="user-brand-name">PLV Ar Navigator</span>
    </a>

    <div class="user-sidebar-section">
        <p class="user-sidebar-section-title">NAVIGATION</p>
        <ul class="user-nav-menu">
            <li><a href="{{ url('/home') }}" class="{{ request()->is('home') ? 'active' : '' }}"><i class="fas fa-home"></i><span>Home</span></a></li>
            <li><a href="{{ url('/about') }}" class="{{ request()->is('about') ? 'active' : '' }}"><i class="fas fa-info-circle"></i><span>About</span></a></li>
            <li><a href="{{ url('/visitation') }}" class="{{ request()->is('visitation') ? 'active' : '' }}"><i class="fas fa-clipboard-list"></i><span>Visitation Form</span></a></li>
            <li>
                <a href="{{ url('/emergency-routes') }}" 
                class="{{ request()->is('emergency-routes') ? 'active' : '' }}">
                    <i class="fas fa-route"></i>
                    <span>Emergency Routes</span>
                </a>
            </li>
            <li><a href="{{ url('/ar') }}" class="{{ request()->is('ar') ? 'active' : '' }}"><i class="fas fa-cube"></i><span>AR Section</span></a></li>
        </ul>
    </div>

    <div class="user-sidebar-section">
        <p class="user-sidebar-section-title">ACCOUNT</p>
        <ul class="user-nav-menu">
            <li><a href="{{ route('profile.show') }}" class="{{ request()->routeIs('profile.show') ? 'active' : '' }}"><i class="far fa-user"></i><span>Profile</span></a></li>
            <li><a href="{{ route('notifications') }}" class="{{ request()->routeIs('notifications') ? 'active' : '' }}"><i class="far fa-bell"></i><span>Notifications</span></a></li>
            <li><a href="{{ route('security') }}" class="{{ request()->routeIs('security') ? 'active' : '' }}"><i class="fas fa-shield-alt"></i><span>Security Settings</span></a></li>
        </ul>
    </div>

    <div class="user-sidebar-footer">
        <div class="user-nav-guide-card">
            <p>Need help navigating?</p>
            <a href="{{ route('guide') }}" class="user-btn-guide">View Guide</a>
        </div>
        
        <form action="{{ route('logout') }}" method="POST" class="user-logout-form">
            @csrf
            <button type="submit" class="user-btn-logout"><i class="fas fa-sign-out-alt"></i><span>Logout</span></button>
        </form>
    </div>
</aside>