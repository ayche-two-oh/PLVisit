<div id="sidebar-overlay" class="sidebar-overlay"></div>

<header class="user-top-bar">
    <div class="user-top-bar-left" style="display: flex; align-items: center; gap: 15px;">
        <button id="mobile-menu-btn" class="mobile-menu-btn">
            <i class="fas fa-bars"></i>
        </button>
        
        <h2>Glad You're Here, {{ Auth::user()->name ?? 'Guest' }}!</h2>
    </div>
    
    <div class="user-top-bar-right">
        <div class="user-top-bar-icons">
            <a href="{{ route('notifications') }}" class="user-icon-btn user-notification-btn" title="Notifications">
                <i class="far fa-bell"></i>

                @if(($unreadNotificationCount ?? 0) > 0)
                    <span class="user-notification-badge">
                        {{ $unreadNotificationCount > 99 ? '99+' : $unreadNotificationCount }}
                    </span>
                @endif
            </a>

            <a href="{{ url('/security') }}" class="user-icon-btn" title="Security Settings">
                <i class="fas fa-shield-alt"></i>
            </a>
        </div>

        <a href="{{ url('/profile') }}" class="user-profile-card">
            <img 
                src="{{ Auth::user()->avatar ? asset('storage/avatar/' . Auth::user()->avatar) : asset('uploads/default-avatar.png') }}" 
                alt="Profile Image" 
                class="user-profile-img"
            >
            <div class="user-profile-meta">
                <span class="user-profile-name">{{ Auth::user()->name ?? 'Regular User' }}</span>
                <span class="user-profile-email">{{ Auth::user()->email ?? 'user@example.com' }}</span>
            </div>
        </a>
    </div>
</header>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const menuBtn = document.getElementById('mobile-menu-btn');
        const overlay = document.getElementById('sidebar-overlay');
        
        // This targets whichever sidebar is currently on the page
        const sidebar = document.querySelector('.user-sidebar') || 
                        document.querySelector('.admin-sidebar') || 
                        document.querySelector('.security-guard-layout-sidebar');

        if (menuBtn && sidebar && overlay) {
            // Open sidebar when hamburger is clicked
            menuBtn.addEventListener('click', function(e) {
                e.preventDefault(); // Prevents page jumping
                sidebar.classList.add('show');
                overlay.classList.add('show');
            });

            // Close sidebar when clicking the dark overlay
            overlay.addEventListener('click', function() {
                sidebar.classList.remove('show');
                overlay.classList.remove('show');
            });
        } else {
            console.error("Hamburger Menu Error: Missing elements.");
        }
    });
</script>