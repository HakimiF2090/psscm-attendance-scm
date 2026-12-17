<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'PSSCM UPSI PORTAL')</title>
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
    @yield('styles')
</head>
<body class="{{ request()->is('/') ? 'homepage' : '' }}">

    <!-- Loader -->
    <div class="homepage-loader" id="loader">
        <img src="{{ asset('Image/Logo.png') }}" alt="Loading..." class="loader-logo">
    </div>

    @if(request()->is('/'))
        <!-- Header -->
        <header>
            <div class="logo-section">
                <img src="{{ asset('Image/Logo.png') }}" alt="PSSCM UPSI Logo">
                <span class="logo-text">PSSCM UPSI PORTAL</span>
            </div>

            <nav>
                <ul class="nav-actions">
                    <li>
                        <a href="{{ url('/about') }}" class="nav-icon-btn" title="About">
                            <i class="fas fa-circle-info"></i>
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('/credit') }}" class="nav-icon-btn" title="Credit">
                            <i class="fas fa-award"></i>
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('/login') }}" class="login-icon-btn" title="Login">
                            <i class="fas fa-right-to-bracket"></i>
                        </a>
                    </li>
                </ul>
            </nav>
        </header>
    @endif

    <!-- Main Content -->
    @yield('content')

    @if(request()->is('/'))
        <!-- Footer -->
        <footer>
            <div class="footer-col">
                <h3>Support</h3>
                <ul>
                    <li><a href="#">FAQs</a></li>
                    <li><a href="#">Report Problem</a></li>
                    <li><a href="#">Help Centre</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h3>Follow Us</h3>
                <ul class="social-links">
                    <li>
                        <i class="fab fa-facebook"></i>
                        <a href="https://www.facebook.com/psscm.upsi" target="_blank" rel="noopener">PCCSM UPSI</a>
                    </li>
                    <li>
                        <i class="fab fa-instagram"></i>
                        <a href="https://www.instagram.com/kelaslatihanupsi" target="_blank" rel="noopener">kelaslatihanupsi</a>
                    </li>
                    <li>
                        <i class="fab fa-tiktok"></i>
                        <a href="https://www.tiktok.com/@psscm.upsi?_r=1&_t=ZS-96tfZSAOkNU" target="_blank" rel="noopener">psscm.upsi</a>
                    </li>
                </ul>
            </div>

            <div class="footer-col">
                <h3>Contact</h3>
                <div class="contact-info">
                    <i class="fas fa-phone-alt"></i>
                    <span>Saudari Umi - 019 706 0371</span>
                </div>
            </div>
        </footer>
    @endif

    <!-- Global Loader Script -->
    <script>
        window.addEventListener('load', function () {
            const loader = document.getElementById('loader');
            setTimeout(function () {
                if (loader) {
                    loader.classList.add('hide');
                }
            }, 500);
        });
    </script>
    @yield('scripts')
</body>
</html>
