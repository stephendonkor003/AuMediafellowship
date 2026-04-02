@php
    $loginAudience = $loginAudience ?? 'fellow';
    $isAdminLogin = $loginAudience === 'admin';
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $loginHeading ?? 'Sign In' }} - AU Media Fellowship</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>
<body class="login-page login-page--{{ $loginAudience }}">
    <div class="login-wrapper">
        <div class="login-branding">
            <div class="branding-overlay"></div>
            <div class="branding-content">
                <div class="brand-kicker">{{ $brandingEyebrow ?? 'Workspace Access' }}</div>
                <div class="brand-logo">
                    <img src="{{ asset('images/flagships/au.png') }}" alt="African Union logo">
                </div>
                <h1>AU Media Fellowship</h1>
                <div class="brand-divider"></div>
                <p>{{ $brandingSummary ?? 'Fellows portal, public directory, cohort archive, and moderated publishing.' }}</p>
            </div>

            <div class="branding-footer">
                <p>African Union Commission</p>
            </div>
        </div>

        <div class="login-form-panel">
            <div class="login-form-container">
                <div class="login-header">
                    <div class="login-mode">{{ $isAdminLogin ? 'Administrator access' : 'Fellows access' }}</div>
                    <h2>{{ $loginHeading ?? 'Sign in' }}</h2>
                    <p>{{ $loginSubtitle ?? 'Use your account to continue.' }}</p>
                </div>

                @if(session('status'))
                    <div class="login-alert success">
                        <i class="fa-solid fa-circle-check"></i>
                        <span>{{ session('status') }}</span>
                    </div>
                @endif

                @if(session('error'))
                    <div class="login-alert error">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                @if($errors->any())
                    <div class="login-alert error">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif

                <form method="POST" action="{{ route($loginActionRoute ?? 'login.submit') }}" class="login-form" id="loginForm">
                    @csrf
                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <div class="input-wrapper">
                            <i class="fa-solid fa-envelope"></i>
                            <input type="email" id="email" name="email" placeholder="{{ $emailPlaceholder ?? 'fellow@aumediafellowship.africa' }}" value="{{ old('email') }}" required autofocus>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="password">Password</label>
                        <div class="input-wrapper">
                            <i class="fa-solid fa-key"></i>
                            <input type="password" id="password" name="password" placeholder="Enter your password" required>
                            <button type="button" class="toggle-password" id="togglePassword" aria-label="Toggle password visibility"><i class="fa-solid fa-eye"></i></button>
                        </div>
                    </div>

                    <div class="form-options">
                        <label class="remember-me">
                            <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
                            <span>Remember me</span>
                        </label>
                    </div>

                    <button type="submit" class="login-btn" id="loginBtn">
                        <span class="btn-text">Continue</span>
                        <span class="btn-loader" style="display: none;"><i class="fa-solid fa-spinner fa-spin"></i></span>
                        <i class="fa-solid fa-arrow-right btn-arrow"></i>
                    </button>
                </form>

                <div class="login-assist">
                    <div class="login-switch">
                        <span>{{ $alternateLoginPrompt ?? 'Need another sign-in page?' }}</span>
                        <a href="{{ route($alternateLoginRoute ?? 'login') }}">{{ $alternateLoginLabel ?? 'Switch access' }}</a>
                    </div>
                </div>

                <div class="login-footer">
                    <a href="{{ route('home') }}"><i class="fa-solid fa-arrow-left"></i> Back to public platform</a>
                </div>
            </div>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const toggleBtn = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');

        if (toggleBtn && passwordInput) {
            toggleBtn.addEventListener('click', function() {
                const type = passwordInput.type === 'password' ? 'text' : 'password';
                passwordInput.type = type;
                this.querySelector('i').classList.toggle('fa-eye');
                this.querySelector('i').classList.toggle('fa-eye-slash');
            });
        }

        const form = document.getElementById('loginForm');
        const btn = document.getElementById('loginBtn');

        if (form && btn) {
            form.addEventListener('submit', function() {
                btn.querySelector('.btn-text').style.display = 'none';
                btn.querySelector('.btn-arrow').style.display = 'none';
                btn.querySelector('.btn-loader').style.display = 'inline-flex';
                btn.disabled = true;
            });
        }
    });
    </script>
</body>
</html>
