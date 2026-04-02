@extends('layouts.public')

@section('title', 'AU Media Fellowship')

@section('content')
    @php
        $heroSlides = collect($heroCards ?? [])->chunk(3);
        $placeholder = asset('images/flagships/au1.jpg');
        $press = $pressItem ?? ($news[0] ?? ['title' => 'AU Media Fellowship platform updates.', 'url' => route('news')]);
    @endphp

    <section class="hero" id="heroSection">
        <div class="hero-wrapper">
            @forelse($heroSlides as $slideIndex => $chunk)
                <div class="hero-slide {{ $slideIndex === 0 ? 'active' : '' }}" data-slide="{{ $slideIndex }}">
                    @foreach($chunk as $cardIndex => $slide)
                        <div class="hero-card {{ $cardIndex === 0 ? 'active' : '' }}" data-index="{{ ($slideIndex * 3) + $cardIndex }}">
                            <div class="hero-bg" style="background-image: url('{{ $slide['image_url'] ?: $placeholder }}');"></div>
                            <div class="hero-content">
                                <h3>{{ $slide['title'] }}</h3>
                                @if($slide['subtitle'])
                                    <p>{{ $slide['subtitle'] }}</p>
                                @endif
                                @if($slide['cta_label'])
                                    <a class="hero-cta" href="{{ $slide['cta_url'] ?? '#' }}">
                                        {{ $slide['cta_label'] }}
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @empty
                <div class="hero-slide active" data-slide="0">
                    <div class="hero-card active" data-index="0">
                        <div class="hero-bg" style="background-image: url('{{ asset('images/flagships/au1.jpg') }}');"></div>
                        <div class="hero-content">
                            <h3>AU Media Fellowship</h3>
                            <p>Public visibility, cohort archives, and fellows workspace.</p>
                            <a class="hero-cta" href="{{ route('about') }}">Explore</a>
                        </div>
                    </div>
                </div>
            @endforelse
        </div>

        <div class="hero-indicators">
            @forelse($heroSlides as $slideIndex => $chunk)
                <div class="hero-indicator {{ $slideIndex === 0 ? 'active' : '' }}" data-slide="{{ $slideIndex }}"></div>
            @empty
                <div class="hero-indicator active" data-slide="0"></div>
            @endforelse
        </div>
    </section>

    <div class="press-release-bar">
        <span class="press-label">PRESS RELEASE:</span>
        <div class="press-content-wrapper">
            <a href="{{ $press['url'] ?? '#' }}" class="press-link">{{ $press['title'] ?? '' }}</a>
        </div>
    </div>

    <section class="content-section aspirations-section" id="experience">
        <div class="section-header">
            <h2>{{ $experienceTitle ?? 'Fellowship Experience' }}</h2>
            <a href="{{ route('about') }}" class="read-more">Read More</a>
        </div>
        <div class="aspirations-grid">
            @foreach($experienceCards as $card)
                <div class="aspiration-card">
                    <div class="aspiration-card-inner">
                        <div class="aspiration-card-front">
                            <div class="card-bg" style="background-image: url('{{ $card['front'] }}');"></div>
                            <div class="card-content">
                                <h3>{{ $card['title'] }}</h3>
                                <p><i class="fa-solid fa-compass"></i> {{ $card['label'] }}</p>
                            </div>
                        </div>
                        <div class="aspiration-card-back">
                            <h3>{{ $card['back_title'] }}</h3>
                            <p>{{ $card['back_text'] }}</p>
                            <a href="{{ $card['link'] }}" class="view-aspiration-btn">Open <i class="fa-solid fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Fellow Scroll Section --}}
    <section class="content-section fellow-scroll-section">
        <div class="section-header">
            <h2>Featured Fellows &amp; Cohorts</h2>
            <a href="{{ route('directory') }}" class="see-all">View All</a>
        </div>

        {{-- Cohort Tabs --}}
        <div class="cohort-tab-bar" id="cohortTabBar">
            <button class="cohort-tab active" data-cohort="all">All Fellows</button>
            @foreach($allCohorts->take(9) as $cohort)
                <button class="cohort-tab" data-cohort="{{ $cohort['slug'] }}">{{ $cohort['name'] }}</button>
            @endforeach
        </div>

        {{-- Scrolling Track --}}
        <div class="fellow-scroll-outer" id="fellowScrollOuter">
            <div class="fellow-scroll-track" id="fellowScrollTrack">
                @foreach($fellows as $fellow)
                    <article class="fellow-sc-card" data-cohort="{{ $fellow['cohort_slug'] ?? '' }}">
                        <div class="fellow-sc-img">
                            <img src="{{ $fellow['avatar'] }}" alt="{{ $fellow['public_name'] }}" loading="lazy">
                        </div>
                        <div class="fellow-sc-body">
                            @if($fellow['cohort_name'])
                                <span class="fellow-sc-cohort">{{ $fellow['cohort_name'] }}</span>
                            @endif
                            <h3 class="fellow-sc-name">{{ $fellow['public_name'] }}</h3>
                            <p class="fellow-sc-headline">{{ Str::limit($fellow['headline'] ?? '', 72) }}</p>
                            <div class="fellow-sc-meta">
                                @if($fellow['country'])<span><i class="fa-solid fa-location-dot"></i> {{ $fellow['country'] }}</span>@endif
                                <span><i class="fa-regular fa-file-lines"></i> {{ $fellow['works_count'] }} works</span>
                            </div>
                            <a href="{{ route('directory.show', $fellow['slug']) }}" class="fellow-sc-link">
                                View Profile <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>

        <div class="fellow-scroll-dots" id="fellowScrollDots"></div>
    </section>

    <section class="content-section">
        <div class="section-header">
            <h2>Platform Snapshot</h2>
        </div>
        <div class="fellowship-grid">
            <article class="fellowship-stat">
                <h3>{{ $stats['cohorts'] ?? 0 }}</h3>
                <p>Public cohorts</p>
            </article>
            <article class="fellowship-stat">
                <h3>{{ $stats['fellows'] ?? 0 }}</h3>
                <p>Visible fellows</p>
            </article>
            <article class="fellowship-stat">
                <h3>{{ $stats['works'] ?? 0 }}</h3>
                <p>Approved works</p>
            </article>
            <article class="fellowship-stat">
                <h3>{{ $stats['news'] ?? 0 }}</h3>
                <p>Published updates</p>
            </article>
        </div>
    </section>

    <section class="content-section">
        <div class="section-header">
            <h2>Core Platform Capabilities</h2>
        </div>
        <div class="fellowship-feature-grid">
            @foreach($programmePillars as $pillar)
                <article class="fellowship-panel">
                    <h2>{{ $pillar['title'] }}</h2>
                    <p>{{ $pillar['text'] }}</p>
                </article>
            @endforeach
        </div>
    </section>

    @if(collect($featuredCards)->isNotEmpty())
        <section class="content-section featured-work-section">
            <div class="section-header">
                <h2>{{ $featuredTitle ?? 'Featured Public Work' }}</h2>
                <div class="featured-work-controls">
                    <button class="featured-work-btn" id="featuredWorkPrev" type="button" aria-label="Previous work">
                        <i class="fa-solid fa-arrow-left"></i>
                    </button>
                    <button class="featured-work-btn" id="featuredWorkNext" type="button" aria-label="Next work">
                        <i class="fa-solid fa-arrow-right"></i>
                    </button>
                </div>
            </div>
            <div class="featured-work-carousel">
                <div class="featured-work-viewport" id="featuredWorkViewport">
                    <div class="featured-work-track" id="featuredWorkTrack">
                        @foreach($featuredCards as $card)
                            <article class="featured-work-card">
                                <a href="{{ $card['link'] }}" class="featured-work-media">
                                    <img src="{{ $card['image'] }}" alt="{{ $card['title'] }}">
                                    @if(!empty($card['subtitle']))
                                        <span class="featured-work-badge">{{ $card['subtitle'] }}</span>
                                    @endif
                                    <span class="featured-work-overlay">
                                        <i class="fa-solid fa-circle-play"></i>
                                        View work
                                    </span>
                                </a>
                                <div class="featured-work-copy">
                                    <h3>{{ $card['title'] }}</h3>
                                    <p>{{ $card['text'] }}</p>
                                    <a href="{{ $card['link'] }}" class="featured-work-link">
                                        Open story <i class="fa-solid fa-arrow-right"></i>
                                    </a>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
                <div class="featured-work-dots" id="featuredWorkDots"></div>
            </div>
        </section>
    @endif
@endsection

@push('scripts')
<script>
(function () {
    const track    = document.getElementById('fellowScrollTrack');
    const outer    = document.getElementById('fellowScrollOuter');
    const tabBar   = document.getElementById('cohortTabBar');
    const dotsEl   = document.getElementById('fellowScrollDots');
    if (!track || !outer) return;

    const CARD_GAP   = 24;
    const INTERVAL   = 4000;
    let allCards     = Array.from(track.querySelectorAll('.fellow-sc-card'));
    let visibleCards = [...allCards];
    let currentIndex = 0;
    let timer        = null;
    let paused       = false;

    function cardWidth() {
        const c = visibleCards[0];
        return c ? c.offsetWidth + CARD_GAP : 300;
    }

    function visibleCount() {
        return Math.max(1, Math.floor(outer.offsetWidth / cardWidth()));
    }

    function buildDots() {
        dotsEl.innerHTML = '';
        const pages = Math.ceil(visibleCards.length / visibleCount());
        for (let i = 0; i < pages; i++) {
            const dot = document.createElement('button');
            dot.className = 'fsd-dot' + (i === 0 ? ' active' : '');
            dot.setAttribute('aria-label', 'Page ' + (i + 1));
            dot.addEventListener('click', () => goTo(i));
            dotsEl.appendChild(dot);
        }
    }

    function updateDots() {
        const page = Math.floor(currentIndex / visibleCount());
        dotsEl.querySelectorAll('.fsd-dot').forEach((d, i) => d.classList.toggle('active', i === page));
    }

    function goTo(page) {
        currentIndex = page * visibleCount();
        const maxIndex = Math.max(0, visibleCards.length - visibleCount());
        if (currentIndex > maxIndex) currentIndex = 0;
        applyTransform();
        updateDots();
    }

    function applyTransform() {
        const offset = currentIndex * cardWidth();
        track.style.transform = 'translateX(-' + offset + 'px)';
    }

    function advance() {
        const vc = visibleCount();
        currentIndex += vc;
        if (currentIndex >= visibleCards.length) currentIndex = 0;
        applyTransform();
        updateDots();
    }

    function startTimer() {
        clearInterval(timer);
        timer = setInterval(() => { if (!paused) advance(); }, INTERVAL);
    }

    function filterByCohort(cohortSlug) {
        allCards.forEach(c => {
            const match = cohortSlug === 'all' || c.dataset.cohort === cohortSlug;
            c.style.display = match ? '' : 'none';
        });
        visibleCards = allCards.filter(c => c.style.display !== 'none');
        currentIndex = 0;
        track.style.transition = 'none';
        applyTransform();
        requestAnimationFrame(() => { track.style.transition = ''; });
        buildDots();
        updateDots();
    }

    // Tab clicks
    tabBar.querySelectorAll('.cohort-tab').forEach(btn => {
        btn.addEventListener('click', () => {
            tabBar.querySelectorAll('.cohort-tab').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            filterByCohort(btn.dataset.cohort);
        });
    });

    outer.addEventListener('mouseenter', () => { paused = true; });
    outer.addEventListener('mouseleave', () => { paused = false; });

    buildDots();
    startTimer();
})();

(function () {
    const viewport = document.getElementById('featuredWorkViewport');
    const track = document.getElementById('featuredWorkTrack');
    const dots = document.getElementById('featuredWorkDots');
    const prev = document.getElementById('featuredWorkPrev');
    const next = document.getElementById('featuredWorkNext');
    if (!viewport || !track || !dots) return;

    const GAP = 24;
    const INTERVAL = 4500;
    const cards = Array.from(track.querySelectorAll('.featured-work-card'));
    let currentIndex = 0;
    let timer = null;
    let paused = false;

    function visibleCount() {
        if (window.innerWidth <= 767) return 1;
        if (window.innerWidth <= 1100) return 2;
        return 3;
    }

    function maxIndex() {
        return Math.max(0, cards.length - visibleCount());
    }

    function cardWidth() {
        const card = cards[0];
        return card ? card.offsetWidth + GAP : viewport.offsetWidth;
    }

    function updateDots() {
        dots.querySelectorAll('.featured-work-dot').forEach((dot, index) => {
            dot.classList.toggle('active', index === currentIndex);
        });
    }

    function buildDots() {
        dots.innerHTML = '';
        const count = Math.max(1, maxIndex() + 1);
        for (let index = 0; index < count; index++) {
            const dot = document.createElement('button');
            dot.type = 'button';
            dot.className = 'featured-work-dot' + (index === currentIndex ? ' active' : '');
            dot.setAttribute('aria-label', 'Featured work ' + (index + 1));
            dot.addEventListener('click', () => {
                currentIndex = index;
                applyTransform();
            });
            dots.appendChild(dot);
        }
    }

    function applyTransform() {
        currentIndex = Math.min(currentIndex, maxIndex());
        track.style.transform = 'translateX(-' + (currentIndex * cardWidth()) + 'px)';
        updateDots();
    }

    function step(direction) {
        if (direction === 'next') {
            currentIndex = currentIndex >= maxIndex() ? 0 : currentIndex + 1;
        } else {
            currentIndex = currentIndex <= 0 ? maxIndex() : currentIndex - 1;
        }
        applyTransform();
    }

    function startTimer() {
        clearInterval(timer);
        if (cards.length <= visibleCount()) return;
        timer = setInterval(() => {
            if (!paused) step('next');
        }, INTERVAL);
    }

    prev?.addEventListener('click', () => step('prev'));
    next?.addEventListener('click', () => step('next'));
    viewport.addEventListener('mouseenter', () => { paused = true; });
    viewport.addEventListener('mouseleave', () => { paused = false; });
    window.addEventListener('resize', () => {
        buildDots();
        applyTransform();
        startTimer();
    });

    buildDots();
    applyTransform();
    startTimer();
})();
</script>
@endpush
