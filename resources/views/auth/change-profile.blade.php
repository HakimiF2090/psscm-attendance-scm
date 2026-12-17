@extends('layouts.public')

@section('title', 'Change Profile | PSSCM UPSI Attendance')

@section('content')
<!-- Legacy topbar specifically for profile change page -->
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
    <div class="form-card profile-card">
        <h2>Change Profile</h2>
        <div class="subtitle">
            Update your account details and password securely.
        </div>

        <!-- Notification Alerts -->
        @if ($user->must_change_password || session('notice'))
            <div class="notice">
                {{ session('notice') ?? 'You are using a temporary password. Please change your password before continuing.' }}
            </div>
        @endif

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

        <form method="POST" action="{{ url('/change-profile') }}" class="loading-form" id="profileForm">
            @csrf

            <label for="username">Username</label>
            <input 
                type="text" 
                name="username" 
                id="username"
                value="{{ old('username', $user->username) }}" 
                placeholder="Enter username"
                required
            >

            <label for="email">Email</label>
            <input 
                type="email" 
                name="email" 
                id="email"
                value="{{ old('email', $user->email) }}" 
                placeholder="Enter email"
                required
            >

            <label for="newPassword">New Password</label>
            <div class="password-field">
                <input 
                    type="password" 
                    name="new_password" 
                    id="newPassword"
                    placeholder="Enter new password"
                    autocomplete="new-password"
                    {{ $user->must_change_password ? 'required' : '' }}
                >

                <button 
                    type="button" 
                    class="password-toggle" 
                    data-target="newPassword"
                >
                    Show
                </button>
            </div>

            <!-- Password Requirements Dashboard -->
            <div class="password-rules compact-rules collapsed" id="passwordRulesBox">
                <button type="button" class="rules-toggle" id="rulesToggle">
                    Show password rules
                </button>

                <div class="rules-content">
                    <div class="rule-grid">
                        <div class="rule-item" id="ruleLength">
                            <span></span> 8+ chars
                        </div>

                        <div class="rule-item" id="ruleUpper">
                            <span></span> Uppercase
                        </div>

                        <div class="rule-item" id="ruleLower">
                            <span></span> Lowercase
                        </div>

                        <div class="rule-item" id="ruleNumber">
                            <span></span> Number
                        </div>

                        <div class="rule-item" id="ruleSymbol">
                            <span></span> Symbol
                        </div>
                    </div>
                </div>
            </div>

            <label for="confirmPassword">Confirm New Password</label>
            <div class="password-field">
                <input 
                    type="password" 
                    name="confirm_password" 
                    id="confirmPassword"
                    placeholder="Confirm new password"
                    autocomplete="new-password"
                    {{ $user->must_change_password ? 'required' : '' }}
                >

                <button 
                    type="button" 
                    class="password-toggle" 
                    data-target="confirmPassword"
                >
                    Show
                </button>
            </div>

            <div class="rule-item password-match compact-match" id="ruleMatch">
                <span></span> Password match
            </div>

            <div class="btn-group">
                <button type="submit" class="btn-primary">
                    Update Profile
                </button>

                @if (!$user->must_change_password)
                    <a href="{{ $user->isAdmin() ? route('admin.dashboard') : route('student.dashboard') }}" class="btn-dark">
                        Back to Dashboard
                    </a>
                @endif
            </div>
        </form>
    </div>
</div>

<!-- Global Form Processing Overlay -->
<div id="loadingOverlay" class="loading-overlay">
    <div class="loading-box">
        <div class="loading-spinner"></div>
        <h3>Saving...</h3>
        <p>Please wait while your profile is being updated.</p>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const newPassword = document.getElementById('newPassword');
    const confirmPassword = document.getElementById('confirmPassword');
    const profileForm = document.getElementById('profileForm');

    const rulesToggle = document.getElementById('rulesToggle');
    const passwordRulesBox = document.getElementById('passwordRulesBox');

    function showPasswordRules() {
        if (passwordRulesBox && rulesToggle) {
            passwordRulesBox.classList.remove('collapsed');
            rulesToggle.textContent = 'Hide password rules';
        }
    }

    function hidePasswordRules() {
        if (passwordRulesBox && rulesToggle) {
            passwordRulesBox.classList.add('collapsed');
            rulesToggle.textContent = 'Show password rules';
        }
    }

    if (rulesToggle) {
        rulesToggle.addEventListener('click', function() {
            if (passwordRulesBox.classList.contains('collapsed')) {
                showPasswordRules();
            } else {
                hidePasswordRules();
            }
        });
    }

    function setRule(elementId, isValid) {
        const item = document.getElementById(elementId);
        if (!item) return;

        if (isValid) {
            item.classList.add('valid');
            item.classList.remove('invalid');
        } else {
            item.classList.add('invalid');
            item.classList.remove('valid');
        }
    }

    function resetRules() {
        const rules = [
            'ruleLength',
            'ruleUpper',
            'ruleLower',
            'ruleNumber',
            'ruleSymbol',
            'ruleMatch'
        ];

        rules.forEach(function(ruleId) {
            const item = document.getElementById(ruleId);
            if (item) {
                item.classList.remove('valid', 'invalid');
            }
        });
    }

    function checkPasswordRules() {
        const password = newPassword.value;
        const confirm = confirmPassword.value;

        if (password === '' && confirm === '') {
            resetRules();
            return true;
        }

        const hasLength = password.length >= 8;
        const hasUpper = /[A-Z]/.test(password);
        const hasLower = /[a-z]/.test(password);
        const hasNumber = /[0-9]/.test(password);
        const hasSymbol = /[^A-Za-z0-9]/.test(password);

        setRule('ruleLength', hasLength);
        setRule('ruleUpper', hasUpper);
        setRule('ruleLower', hasLower);
        setRule('ruleNumber', hasNumber);
        setRule('ruleSymbol', hasSymbol);

        if (password !== '' || confirm !== '') {
            setRule('ruleMatch', password !== '' && password === confirm);
        }

        return hasLength && hasUpper && hasLower && hasNumber && hasSymbol;
    }

    newPassword.addEventListener('input', checkPasswordRules);
    confirmPassword.addEventListener('input', checkPasswordRules);

    document.querySelectorAll('.password-toggle').forEach(function(button) {
        button.addEventListener('click', function() {
            const targetId = this.getAttribute('data-target');
            const input = document.getElementById(targetId);

            if (input.type === 'password') {
                input.type = 'text';
                this.textContent = 'Hide';
            } else {
                input.type = 'password';
                this.textContent = 'Show';
            }
        });
    });

    profileForm.addEventListener('submit', function(event) {
        const password = newPassword.value;
        const confirm = confirmPassword.value;

        if (password !== '' || confirm !== '') {
            if (password === '') {
                event.preventDefault();
                alert('Please enter your new password.');
                return;
            }

            if (!checkPasswordRules()) {
                event.preventDefault();
                showPasswordRules();
                alert('Password must follow all password requirements.');
                return;
            }

            if (password !== confirm) {
                event.preventDefault();
                alert('New password and confirm password do not match.');
                return;
            }
        }

        if (profileForm.checkValidity()) {
            const loadingOverlay = document.getElementById('loadingOverlay');
            if (loadingOverlay) {
                loadingOverlay.classList.add('show');
            }
        }
    });
</script>
@endsection
