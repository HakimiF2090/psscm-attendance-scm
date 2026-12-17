@extends('layouts.public')

@section('title', 'Login | PSSCM UPSI Attendance')

@section('content')
<!-- Legacy topbar for login page -->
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

<div class="center-container">
    <div class="form-card">
        <h2>Login</h2>
        <p class="subtitle">Please enter your username/email and password to continue.</p>

        <!-- Session Status Messages -->
        @if (session('error'))
            <div class="error">
                {{ session('error') }}
            </div>
        @endif

        @if (session('success'))
            <div class="success">
                {{ session('success') }}
            </div>
        @endif

        <form method="POST" action="{{ url('/login') }}" id="loginForm">
            @csrf
            
            <label for="username">Username or Email</label>
            <input 
                type="text" 
                id="username" 
                name="username" 
                placeholder="Enter username or email"
                value="{{ old('username') }}"
                required
                autocomplete="username"
            >

            <label for="password">Password</label>
            <div class="password-field">
                <input 
                    type="password" 
                    id="password" 
                    name="password" 
                    placeholder="Enter password"
                    required
                    autocomplete="current-password"
                >

                <button 
                    type="button" 
                    class="password-toggle" 
                    id="togglePassword"
                >
                    Show
                </button>
            </div>

            <button type="submit" class="btn-primary">
                Login
            </button>

            <div class="login-links">
                <a href="{{ route('password.request') }}">Forgot Password?</a>
                <span>|</span>
                <a href="{{ url('/') }}">Back to Homepage</a>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Legacy password visibility toggling script
    const passwordInput = document.getElementById('password');
    const togglePassword = document.getElementById('togglePassword');

    if (passwordInput && togglePassword) {
        togglePassword.addEventListener('click', function () {
            const isPassword = passwordInput.type === 'password';

            passwordInput.type = isPassword ? 'text' : 'password';
            togglePassword.textContent = isPassword ? 'Hide' : 'Show';
        });
    }
</script>
@endsection
