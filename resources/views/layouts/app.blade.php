<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard | PSSCM UPSI Attendance')</title>
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @yield('styles')
</head>
<body class="dashboard-page">

    <!-- Topbar -->
    <div class="topbar">
        <div class="topbar-left">
            <button class="burger-menu-btn" id="burgerBtn" aria-label="Toggle Navigation">
                <i class="fas fa-bars"></i>
            </button>
            <div class="topbar-logo-section">
                <img src="{{ asset('Image/Logo.png') }}" alt="Logo PSSCM UPSI">
                <span>PSSCM UPSI Attendance System</span>
            </div>
        </div>
    </div>

    <!-- Sidebar Navigation -->
    <div class="sidebar-nav" id="sidebarMenu">
        <div class="sidebar-user-info">
            <span class="user-icon">👤</span>
            <h3>{{ auth()->user()->username ?? 'Guest User' }}</h3>
            <span class="badge">
                @if(auth()->check() && auth()->user()->isAdmin())
                    Administrator
                @else
                    Student
                @endif
            </span>
        </div>
        
        <nav class="nav-links">
            @if(auth()->check() && auth()->user()->isAdmin())
                <!-- Admin Navigation Links -->
                <a href="{{ url('/admin/dashboard') }}" class="nav-item {{ Request::is('admin/dashboard') ? 'active' : '' }}">
                    <span class="nav-icon">📊</span> Dashboard
                </a>
                <a href="{{ url('/admin/intakes') }}" class="nav-item {{ Request::is('admin/intakes*') ? 'active' : '' }}">
                    <span class="nav-icon">📅</span> Manage Intake
                </a>
                <a href="{{ url('/admin/batches') }}" class="nav-item {{ Request::is('admin/batches*') ? 'active' : '' }}">
                    <span class="nav-icon">👥</span> Manage Batch
                </a>
                <a href="{{ url('/admin/students') }}" class="nav-item {{ Request::is('admin/students*') ? 'active' : '' }}">
                    <span class="nav-icon">🎓</span> Manage Student
                </a>
                <a href="{{ url('/admin/classes') }}" class="nav-item {{ Request::is('admin/classes*') ? 'active' : '' }}">
                    <span class="nav-icon">🏫</span> Manage Class
                </a>
                <a href="{{ route('admin.attendance.report') }}" class="nav-item {{ Request::is('admin/attendance/report*') ? 'active' : '' }}">
                    <span class="nav-icon">📊</span> Attendance Report
                </a>
                <a href="{{ url('/admin/reasons') }}" class="nav-item {{ Request::is('admin/reasons*') ? 'active' : '' }}">
                    <span class="nav-icon">📝</span> Reason Requests
                </a>
            @else
                <!-- Student Navigation Links -->
                <a href="{{ url('/student/dashboard') }}" class="nav-item {{ Request::is('student/dashboard') ? 'active' : '' }}">
                    <span class="nav-icon">📊</span> Dashboard
                </a>
            @endif
            
            <a href="{{ url('/change-profile') }}" class="nav-item {{ Request::is('change-profile') ? 'active' : '' }}">
                <span class="nav-icon">🔐</span> Change Profile
            </a>
            
            <a href="{{ url('/logout') }}" class="nav-item logout-nav">
                <span class="nav-icon">🚪</span> Logout
            </a>
        </nav>
    </div>

    <!-- Sidebar Overlay -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- Main Content Container -->
    @yield('content')

    <!-- Loading Overlay (Used when forms are submitted) -->
    <div id="loadingOverlay" class="loading-overlay">
        <div class="loading-box">
            <div class="loading-spinner"></div>
            <h3>Loading...</h3>
            <p>Please wait while the page is processing.</p>
        </div>
    </div>

    <!-- Scripts -->
    <script>
        // Sidebar drawer toggle functionality using legacy active state classes
        const burgerBtn = document.getElementById('burgerBtn');
        const sidebarMenu = document.getElementById('sidebarMenu');
        const sidebarOverlay = document.getElementById('sidebarOverlay');
        
        if (burgerBtn && sidebarMenu && sidebarOverlay) {
            burgerBtn.addEventListener('click', () => {
                sidebarMenu.classList.toggle('active');
                sidebarOverlay.classList.toggle('active');
            });
            
            sidebarOverlay.addEventListener('click', () => {
                sidebarMenu.classList.remove('active');
                sidebarOverlay.classList.remove('active');
            });
        }

        // Preserve scroll position on reloads or redirects
        window.addEventListener('beforeunload', function() {
            localStorage.setItem('dashboard_scroll_pos', window.scrollY);
        });
        
        window.addEventListener('load', function() {
            const scrollPos = localStorage.getItem('dashboard_scroll_pos');
            if (scrollPos) {
                window.scrollTo(0, parseInt(scrollPos));
                localStorage.removeItem('dashboard_scroll_pos');
            }
        });

        // Global loading overlay handler for form submissions matching loading-form class
        document.querySelectorAll('.loading-form').forEach(function(form) {
            form.addEventListener('submit', function() {
                if (form.checkValidity()) {
                    const loadingOverlay = document.getElementById('loadingOverlay');
                    if (loadingOverlay) {
                        loadingOverlay.classList.add('show');
                    }
                }
            });
        });
    </script>
    @yield('scripts')
</body>
</html>
