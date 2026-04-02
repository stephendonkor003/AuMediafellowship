@php
    $languageLabels = [
        'en' => 'English',
        'fr' => 'Français',
        'ar' => 'العربية',
        'sw' => 'Kiswahili',
        'pt' => 'Português',
        'es' => 'Español',
    ];
    $supportedLocales = config('app.supported_locales', ['en', 'fr', 'pt', 'ar']);
    $langs = collect($supportedLocales)->mapWithKeys(function ($code) use ($languageLabels) {
        return [$code => $languageLabels[$code] ?? strtoupper($code)];
    });
    $current = app()->getLocale();
@endphp

<div class="top-bar">
    <div class="news-ticker">
        <span class="news-badge">NEWS</span>
        <div class="ticker-wrapper">
            <div class="ticker-content">
                <a href="{{ route('news') }}">AU Media Fellowship &mdash; uniting fellows, cohorts, stories and public media outputs across Africa.</a>
            </div>
        </div>
    </div>
    <div class="top-bar-actions">
        <div class="language-selector">
            @foreach($langs as $code => $label)
                @if(!$loop->first)<span>|</span>@endif
                @if($code === $current)
                    <span class="lang-active">{{ $label }}</span>
                @else
                    <a href="{{ route('locale.switch', $code) }}" class="lang-link">{{ $label }}</a>
                @endif
            @endforeach
        </div>
    </div>
</div>
