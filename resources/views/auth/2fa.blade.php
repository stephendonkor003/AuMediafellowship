<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Two-Factor Verification - AU Media Fellowship</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>
<body>
@php($loginRoute = $loginRoute ?? 'login')
<div class="login-wrapper">
    <div class="login-branding">
        <div class="branding-overlay"></div>
        <div class="branding-content">
            <div class="brand-kicker">Security Check</div>
            <div class="brand-logo">
                <img src="{{ asset('images/flagships/au.png') }}" alt="African Union logo">
            </div>
            <h1>Security Check</h1>
            <div class="brand-divider"></div>
            <p>We emailed you a 6-digit code.</p>
        </div>
    </div>
    <div class="login-form-panel">
        <div class="login-form-container">
            <div class="login-header">
                <div class="login-mode">Verification</div>
                <h2>Enter Verification Code</h2>
                <p>Check your inbox and enter the 6-digit code to continue.</p>
            </div>

            @if(session('status'))
                <div class="login-alert success">
                    <i class="fa-solid fa-circle-check"></i>
                    <span>{{ session('status') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div class="login-alert error">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <form method="POST" action="{{ route('login.2fa.verify') }}" class="login-form">
                @csrf
                <div class="form-group">
                    <label for="code">6-digit code</label>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-hashtag"></i>
                        <input type="text" id="code" name="code" pattern="[0-9]{6}" maxlength="6" inputmode="numeric" required autofocus>
                    </div>
                </div>
                <button type="submit" class="login-btn">
                    <span class="btn-text">Verify & Continue</span>
                    <i class="fa-solid fa-arrow-right btn-arrow"></i>
                </button>
            </form>

            <div class="login-footer">
                <a href="{{ route($loginRoute) }}"><i class="fa-solid fa-arrow-left"></i> Back to login</a>
            </div>
        </div>
    </div>
</div>
</body>
</html>
