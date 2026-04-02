@php
    $iosStoreUrl = config('app.mobile_app.ios_store_url');
    $androidStoreUrl = config('app.mobile_app.android_store_url');
    $languageLabels = [
        'en' => 'EN',
        'fr' => 'FR',
        'ar' => 'AR',
        'sw' => 'SW',
        'pt' => 'PT',
        'es' => 'ES',
    ];
    $supportedLocales = config('app.supported_locales', ['en', 'fr', 'pt', 'ar']);
    $headerLocales = collect($supportedLocales)->mapWithKeys(function ($code) use ($languageLabels) {
        return [$code => $languageLabels[$code] ?? strtoupper($code)];
    });
    $currentLocale = app()->getLocale();
@endphp

@php
    $workspaceRoute = auth()->check() ? route(auth()->user()->workspaceRoute()) : route('login');
@endphp

<header class="main-header">
    <div class="logo-container">
        <img src="{{ asset('images/flagships/au.png') }}" alt="African Union Logo" class="au-logo">
        <div class="social-icons">
            <a href="https://twitter.com/_AfricanUnion" target="_blank" rel="noopener"><i class="fa-brands fa-twitter"></i></a>
            <a href="https://www.facebook.com/AfricanUnionCommission" target="_blank" rel="noopener"><i class="fa-brands fa-facebook-f"></i></a>
            <a href="https://www.youtube.com/AUCommission" target="_blank" rel="noopener"><i class="fa-brands fa-youtube"></i></a>
            <a href="https://www.instagram.com/africanunion_official" target="_blank" rel="noopener"><i class="fa-brands fa-instagram"></i></a>
            <a href="https://www.linkedin.com/company/african-union/" target="_blank" rel="noopener"><i class="fa-brands fa-linkedin-in"></i></a>
        </div>
    </div>

    <div class="agenda-logo-container">
        <div class="app-download-promo">
            <span>Official African Union fellowship platform for fellows, cohorts, events, and public media outputs</span>
            <div class="app-store-badges">
                <a href="{{ route('directory') }}">
                    <i class="fa-solid fa-users-viewfinder"></i> Directory
                </a>
                <a href="{{ $workspaceRoute }}">
                    <i class="fa-solid fa-table-columns"></i> Portal
                </a>
            </div>
        </div>
        <div class="agenda-logo fellowship-wordmark">
            <div>
                <small>African Union</small>
                <span>Media Fellowship</span>
            </div>
        </div>
    </div>

    <div class="mobile-language-switcher">
        <i class="fa-solid fa-globe"></i>
        <select onchange="window.location='{{ url('/locale') }}/'+this.value" aria-label="Language selector">
            @foreach($headerLocales as $code => $label)
                <option value="{{ $code }}" @selected($code === $currentLocale)>{{ $label }}</option>
            @endforeach
        </select>
    </div>

    <button class="mobile-menu-toggle" id="mobileMenuToggle">
        <i class="fa-solid fa-bars"></i>
    </button>
</header>
