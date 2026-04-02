@php
    $hrefFor = function (string $url) {
        if ($url === '#') {
            return '#';
        }

        return str_starts_with($url, '/') ? url($url) : $url;
    };

    $socialIcons = [
        'twitter' => 'fa-brands fa-twitter',
        'facebook' => 'fa-brands fa-facebook-f',
        'youtube' => 'fa-brands fa-youtube',
        'linkedin' => 'fa-brands fa-linkedin-in',
    ];

    $bottomLinks = [
        ['label' => 'Home', 'url' => '/'],
        ['label' => 'About AUMF', 'url' => '/about'],
        ['label' => 'Cohorts', 'url' => '/cohorts'],
        ['label' => 'News', 'url' => '/news'],
        ['label' => 'Events', 'url' => '/events'],
        ['label' => 'Projects', 'url' => '/projects'],
        ['label' => 'AUMF TV', 'url' => '/aumf-tv'],
        ['label' => 'Sign In', 'url' => '/login'],
    ];

    $workspaceRoute = auth()->check() ? route(auth()->user()->workspaceRoute()) : route('login');
@endphp

<footer class="main-footer">
    <div class="footer-top-band">
        <div class="footer-top-brand">
            <img src="{{ asset('images/flagships/au.png') }}" alt="African Union logo">
            <div>
                <strong>AU Media Fellowship</strong>
                <span>Public repository, cohort archive, publishing, mentorship, and workspaces.</span>
            </div>
        </div>
        <div class="footer-top-actions">
            <a class="footer-pill-link" href="{{ url('/news') }}">Latest News</a>
            <a class="footer-pill-link" href="{{ url('/events') }}">Upcoming Events</a>
            <a class="footer-pill-link" href="{{ url('/directory') }}">Fellows Directory</a>
        </div>
    </div>

    <div class="footer-content">
        @foreach($footerLinks as $section => $links)
            <div class="footer-column">
                <h4>{{ $section }}</h4>
                <ul class="footer-menu">
                    @foreach($links as $link)
                        @php
                            $icon = $socialIcons[strtolower($link->label)] ?? null;
                        @endphp
                        <li>
                            <a href="{{ $hrefFor($link->url) }}" @if($link->open_in_new_tab) target="_blank" rel="noopener" @endif>
                                @if($icon)
                                    <span class="footer-link-icon"><i class="{{ $icon }}"></i></span>
                                    <span>{{ $link->label }}</span>
                                @else
                                    {{ $link->label }}
                                @endif
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endforeach
    </div>

    <div class="footer-app-banner">
        <div class="footer-app-copy">
            <h4>AU Media Fellowship Platform</h4>
            <p>Maintain a public-facing fellowship presence while giving cohorts and fellows a proper internal workspace for reports, planning, calendars, and approved publishing.</p>
        </div>
        <div class="footer-store-links">
            <a class="footer-store-btn ios" href="{{ url('/directory') }}">
                <span class="footer-store-icon"><i class="fa-solid fa-users-viewfinder"></i></span>
                <span class="footer-store-copy"><small>Explore</small><strong>Public Directory</strong></span>
            </a>
            <a class="footer-store-btn android" href="{{ $workspaceRoute }}">
                <span class="footer-store-icon"><i class="fa-solid fa-table-columns"></i></span>
                <span class="footer-store-copy"><small>Access</small><strong>Portal Workspace</strong></span>
            </a>
        </div>
    </div>

    <div class="footer-bottom">
        <div class="footer-links">
            @foreach($bottomLinks as $link)
                <a href="{{ url($link['url']) }}">{{ $link['label'] }}</a>
            @endforeach
        </div>
        <div class="copyright">
            Copyright &copy; AU Media Fellowship
        </div>
    </div>
</footer>
