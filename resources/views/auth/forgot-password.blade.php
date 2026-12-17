@extends('layouts.public')

@section('title', 'Forgot Password')

@section('content')
<div class="topbar">
    <div class="topbar-left">
        <button class="burger-menu-btn" id="burgerBtn" aria-label="Toggle Navigation" type="button">
            ☰
        </button>
        <div class="topbar-logo-section">
            <img src="{{ asset('Image/Logo.png') }}" alt="Logo PSSCM UPSI">
            <span>PSSCM UPSI Attendance System</span>
        </div>
    </div>
</div>

<div class="center-container">
    <div class="form-card">
        <h2>Forgot Password</h2>
        <p class="subtitle">
            Enter your registered email to receive a temporary password.
        </p>

        @if(session('error'))
            <div class="error">
                {{ session('error') }}
            </div>
        @endif

        @if(session('success'))
            <div class="success">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="error">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        @if(session('temp_password_for_testing'))
            <div class="note">
                <strong>Temporary Password:</strong><br>
                {{ session('temp_password_for_testing') }}
                <br><br>
                <span>This temporary password is valid for 30 minutes.</span>
            </div>
        @endif

        <form method="POST" action="{{ route('password.temp') }}">
            @csrf

            <label for="username_or_email">Registered Email</label>
            <input
                type="email"
                id="username_or_email"
                name="username_or_email"
                value="{{ old('username_or_email') }}"
                placeholder="Enter your registered email"
                required
                autocomplete="email"
            >

            <button type="submit" class="btn-primary">
                Send Temporary Password
            </button>
        </form>

        <a href="{{ route('login') }}" class="back-link">
            Back to Login
        </a>
    </div>
</div>
@endsection
