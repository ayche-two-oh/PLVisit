<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Security Panel')</title>
    <link rel="icon" href="{{ asset('uploads/PLVFav.png') }}" type="image/png">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    @yield('head')
    
    <style>
        /* Base hidden state for the new topbar on desktop */
        .security-guard-topbar { display: none; align-items: center; gap: 15px; padding: 15px 20px; background: #fff; border-bottom: 1px solid #e2e8f0; margin-bottom: 20px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); }
        .security-guard-topbar .mobile-menu-btn { background: none; border: none; font-size: 1.5rem; cursor: pointer; color: #1e293b; padding: 0; }
        .security-guard-topbar h2 { margin: 0; font-size: 1.25rem; color: #1e293b; font-weight: bold; }
        .security-guard-layout-sidebar.active { transform: translateX(0) !important; }
    </style>
</head>

<body class="security-guard-layout-body">
    <div class="security-guard-layout-shell">
        <aside class="security-guard-layout-sidebar">
            <div class="security-guard-layout-sidebar-user">
                 <img src="https://ui-avatars.com/api/?name=Security+Guard&background=1e293b&color=ffffff" alt="Security Avatar" class="security-guard-layout-user-avatar">
                <p class="security-guard-layout-user-name">{{ Auth::user()->name ?? 'Security User' }}</p>
                <p class="security-guard-layout-user-role">Security Personnel</p>
            </div>

            <hr class="security-guard-layout-sidebar-separator">

            <nav class="security-guard-layout-sidebar-nav">
                <a href="{{ route('security.guard') }}"
                   class="security-guard-layout-sidebar-link {{ request()->routeIs('security.guard') ? 'is-active' : '' }}">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('security.guard.scanner') }}"
                   class="security-guard-layout-sidebar-link {{ request()->routeIs('security.guard.scanner') ? 'is-active' : '' }}">
                    <i class="fas fa-qrcode"></i>
                    <span>Scanner</span>
                </a>
            </nav>

            <div class="security-guard-layout-sidebar-footer">
                <form action="/logout" method="POST">
                    @csrf
                    <button type="submit" class="security-guard-layout-logout-btn">
                        <i class="fas fa-sign-out-alt"></i>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </aside>

        <main class="security-guard-layout-main">
            <div class="security-guard-topbar">
                <button class="mobile-menu-btn" id="mobileMenuBtn">
                    <i class="fas fa-bars"></i>
                </button>
                <h2>Security Panel</h2>
            </div>

            @yield('content')
        </main>
    </div>

    {{-- ✅ Scripts --}}
    @yield('scripts')

    {{-- ✅ GLOBAL SWAL (must be inside body, before closing) --}}
    @include('partials.global-swal')

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const menuBtn = document.getElementById('mobileMenuBtn');
            const sidebar = document.querySelector('.security-guard-layout-sidebar');

            if(menuBtn) {
                menuBtn.addEventListener('click', function(e) {
                    e.stopPropagation();
                    sidebar.classList.toggle('active');
                });
            }

            // Closes sidebar when clicking outside of it on mobile
            document.addEventListener('click', function(e) {
                if (window.innerWidth <= 900 && sidebar.classList.contains('active')) {
                    if (!sidebar.contains(e.target) && e.target !== menuBtn) {
                        sidebar.classList.remove('active');
                    }
                }
            });
        });
    </script>
</body>
</html>