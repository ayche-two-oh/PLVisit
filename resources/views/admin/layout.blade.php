<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard')</title>

    <link rel="icon" href="{{ asset('uploads/PLVFav.png') }}" type="image/png">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <style>
        .admin-topbar {
            display: none;
            align-items: center;
            gap: 15px;
            padding: 15px 20px;
            background: #fff;
            border-bottom: 1px solid #e2e8f0;
            margin-bottom: 20px;
            border-radius: 8px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }

        .admin-topbar .mobile-menu-btn {
            background: none;
            border: none;
            font-size: 1.5rem;
            cursor: pointer;
            color: #1e293b;
            padding: 0;
        }

        .admin-topbar h2 {
            margin: 0;
            font-size: 1.25rem;
            color: #1e293b;
            font-weight: bold;
        }

        .admin-sidebar.active {
            transform: translateX(0) !important;
        }
    </style>
</head>
<body class="admin-body">
    <div class="admin-layout">
        <aside class="admin-sidebar">
            <div class="admin-sidebar-user">
                <img src="https://ui-avatars.com/api/?name=Admin+User&background=0f172a&color=ffffff" alt="Admin Avatar" class="admin-user-avatar">
                <p class="admin-user-name">{{ Auth::user()->name ?? 'Admin User' }}</p>
                <p class="admin-user-role">Administrator</p>
            </div>

            <hr class="admin-sidebar-separator">

            <nav class="admin-sidebar-nav">
                <a href="{{ route('admin.dashboard') }}"
                   class="admin-sidebar-link {{ request()->routeIs('admin.dashboard') || request()->routeIs('admin.visitation') ? 'is-active' : '' }}">
                    <i class="fas fa-pen-to-square"></i>
                    <span>Manage Visitation Requests</span>
                </a>

                <a href="{{ route('admin.announcement') }}"
                   class="admin-sidebar-link {{ request()->routeIs('admin.announcement') || request()->routeIs('post.edit') || request()->routeIs('post.update') ? 'is-active' : '' }}">
                    <i class="fas fa-bullhorn"></i>
                    <span>Manage Announcement</span>
                </a>

                @if(Auth::check() && Auth::user()->is_core_admin)
                    <a href="{{ route('admin.superadmin') }}"
                       class="admin-sidebar-link {{ request()->routeIs('admin.superadmin') ? 'is-active' : '' }}">
                        <i class="fas fa-user-cog"></i>
                        <span>Manage Admin Users</span>
                    </a>

                    <a href="{{ route('superadmin.emergency') }}"
                       class="admin-sidebar-link {{ request()->routeIs('superadmin.emergency') || request()->routeIs('superadmin.emergency.*') ? 'is-active' : '' }}">
                        <i class="fas fa-route"></i>
                        <span>Manage Emergency Routes</span>
                    </a>
                @endif

                <a href="{{ route('admin.visitation.settings') }}"
                   class="admin-sidebar-link {{ request()->routeIs('admin.visitation.settings') ? 'is-active' : '' }}">
                    <i class="fas fa-sliders-h"></i>
                    <span>Visitation Settings</span>
                </a>
            </nav>

            <div class="admin-sidebar-footer">
                <form action="/logout" method="POST">
                    @csrf
                    <button type="submit" class="admin-logout-btn">
                        <i class="fas fa-sign-out-alt"></i>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </aside>

        <main class="admin-main">
            <div class="admin-topbar">
                <button class="mobile-menu-btn" id="adminMobileMenuBtn">
                    <i class="fas fa-bars"></i>
                </button>
                <h2>@yield('title', 'Admin Dashboard')</h2>
            </div>

            @yield('content')
        </main>
    </div>

    @include('partials.global-swal')
    @yield('scripts')

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const menuBtn = document.getElementById('adminMobileMenuBtn');
            const sidebar = document.querySelector('.admin-sidebar');

            if (menuBtn && sidebar) {
                menuBtn.addEventListener('click', function (e) {
                    e.stopPropagation();
                    sidebar.classList.toggle('active');
                });

                document.addEventListener('click', function (e) {
                    if (window.innerWidth <= 900 && sidebar.classList.contains('active')) {
                        if (!sidebar.contains(e.target) && e.target !== menuBtn) {
                            sidebar.classList.remove('active');
                        }
                    }
                });
            }
        });
    </script>
</body>
</html>