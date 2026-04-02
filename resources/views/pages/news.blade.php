@extends('layouts.public')

@section('title', ($pageData['hero']['title'] ?? 'News & Events') . ' - AU Media Fellowship')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/about.css') }}">
    <link rel="stylesheet" href="{{ asset('css/news.css') }}">
@endpush

@section('content')
    @php
        $isEventsPage = request()->routeIs('events');
        $searchPlaceholder = $isEventsPage ? 'Search events...' : 'Search news...';
        $featuredHeading = $isEventsPage ? 'Featured Event' : 'Featured Story';
        $emptyState = $isEventsPage ? 'No events published yet.' : 'No news published yet.';
    @endphp

    @include('partials.cms-page-shell', ['pageData' => $pageData, 'link' => $link])

    <!-- News & Events Content -->
    <section class="news-events-content">
        <div class="content-wrapper">

            <!-- Filter and Search Section -->
            <div class="filter-section">
                <div class="filter-left">
                    <div class="category-filters">
                        <button class="filter-btn active" data-category="all">
                            <i class="fa-solid fa-globe"></i> {{ $isEventsPage ? 'All Events' : 'All News' }}
                        </button>
                        @if($isEventsPage)
                            <button class="filter-btn" data-category="event">
                                <i class="fa-solid fa-calendar"></i> Events
                            </button>
                        @else
                            <button class="filter-btn" data-category="article">
                                <i class="fa-solid fa-newspaper"></i> Articles
                            </button>
                            <button class="filter-btn" data-category="press">
                                <i class="fa-solid fa-bullhorn"></i> Press Releases
                            </button>
                        @endif
                    </div>
                </div>
                <div class="filter-right">
                    <div class="search-box">
                        <input type="text" id="searchInput" placeholder="{{ $searchPlaceholder }}">
                        <button class="search-btn">
                            <i class="fa-solid fa-search"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Featured News Section -->
            @if($featuredCard)
            <div class="featured-news-section">
                <h2 class="section-title">{{ $featuredHeading }}</h2>
                <div class="featured-news-card">
                    <div class="featured-image">
                        <img src="{{ $featuredCard['image'] }}" alt="Featured News">
                        <span class="featured-badge">FEATURED</span>
                    </div>
                    <div class="featured-content">
                        <div class="featured-meta">
                            <span class="category-tag news-tag">{{ $featuredCard['category'] }}</span>
                            <span class="date-tag"><i class="fa-solid fa-calendar"></i> {{ $featuredCard['date'] }}</span>
                        </div>
                        <h3>{{ $featuredCard['title'] }}</h3>
                        <p>{{ $featuredCard['summary'] }}</p>
                        <a class="read-full-btn" href="{{ $featuredCard['url'] }}">
                            <i class="fa-solid fa-arrow-right"></i> Read Full Story
                        </a>
                    </div>
                </div>
            </div>
            @endif

            <!-- Main Content Grid -->
            <div class="news-events-grid">
                @forelse($cards as $card)
                    <article class="news-event-card" data-category="{{ $card['type'] }}">
                        <div class="card-image">
                            <img src="{{ $card['image'] }}" alt="{{ $card['title'] }}">
                            <span class="category-badge {{ $card['type'] === 'event' ? 'event-badge' : ($card['type']==='press' ? 'press-badge' : 'news-badge') }}">{{ ucfirst($card['type']) }}</span>
                        </div>
                        <div class="card-content">
                            <div class="card-meta">
                                <span class="date"><i class="fa-solid fa-calendar"></i> {{ $card['date'] }}</span>
                                @if($card['location'])<span class="location"><i class="fa-solid fa-location-dot"></i> {{ $card['location'] }}</span>@endif
                            </div>
                            <h4>{{ $card['title'] }}</h4>
                            <p>{{ $card['summary'] }}</p>
                            <div class="card-tags">
                                <span class="tag">{{ $card['category'] }}</span>
                            </div>
                            <a href="{{ $card['url'] }}" class="card-link">Read More <i class="fa-solid fa-arrow-right"></i></a>
                        </div>
                    </article>
                @empty
                    <p style="text-align:center;color:#94a3b8;width:100%;">{{ $emptyState }}</p>
                @endforelse
            </div>

            <div class="newsletter-section">
                <div class="newsletter-content">
                    <div class="newsletter-icon">
                        <i class="fa-solid fa-globe-africa"></i>
                    </div>
                    <div class="newsletter-text">
                        <h3>Explore Official AU Channels</h3>
                        <p>Continue to the African Union newsroom and events pages for broader institutional releases, notices, and event updates.</p>
                    </div>
                    <div class="newsletter-actions">
                        <a class="subscribe-btn" href="https://au.int/en/pressreleases" target="_blank" rel="noopener">
                            <i class="fa-solid fa-bullhorn"></i> Press Releases
                        </a>
                        <a class="subscribe-btn secondary" href="https://au.int/en/newsevents" target="_blank" rel="noopener">
                            <i class="fa-solid fa-calendar-days"></i> Events
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </section>

@endsection

@push('scripts')
    <script src="{{ asset('js/news.js') }}"></script>
@endpush
