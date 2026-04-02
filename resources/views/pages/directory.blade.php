@extends('layouts.public')

@section('title', ($pageData['hero']['title'] ?? 'Fellows Directory') . ' - AU Media Fellowship')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/about.css') }}">
@endpush

@section('content')
    @include('partials.cms-page-shell', ['pageData' => $pageData, 'link' => $link])

    <section class="content-section">
        <div class="section-header">
            <h2>Search The Public Directory</h2>
        </div>

        {{-- Search & Filter Panel --}}
        <div class="dir-search-panel">
            <form method="GET" action="{{ route('directory') }}" class="dir-search-form">
                <input
                    type="text"
                    name="q"
                    value="{{ $filters['q'] }}"
                    placeholder="Search by name, expertise, country…"
                    autocomplete="off"
                >
                <select name="cohort">
                    <option value="">All cohorts</option>
                    @foreach($cohorts as $cohort)
                        <option value="{{ $cohort['slug'] }}" @selected($filters['cohort'] === $cohort['slug'])>
                            {{ $cohort['name'] }}
                        </option>
                    @endforeach
                </select>
                <button type="submit" class="dir-search-btn">
                    <i class="fa-solid fa-magnifying-glass"></i> Search
                </button>
            </form>
        </div>

        {{-- Results count --}}
        @if($profiles->count())
            <p style="font-size:13px;color:#888;margin-bottom:18px;">
                Showing <strong style="color:#333;">{{ $profiles->count() }}</strong> fellow{{ $profiles->count() !== 1 ? 's' : '' }}
                @if($filters['q'] || $filters['cohort'])
                    — <a href="{{ route('directory') }}" style="color:#832a38;font-weight:600;">Clear filters</a>
                @endif
            </p>
        @endif

        {{-- Directory Cards Grid --}}
        <div class="dir-grid">
            @forelse($profiles as $profile)
                <article class="dir-card">
                    <div class="dir-card-img">
                        <img src="{{ $profile['avatar'] }}" alt="{{ $profile['public_name'] }}" loading="lazy">
                        <div class="dir-card-overlay">
                            <a href="{{ route('directory.show', $profile['slug']) }}" class="dir-overlay-btn">
                                View Profile <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>

                    <div class="dir-card-body">
                        <div class="dir-card-tags">
                            @if($profile['cohort_name'])
                                <span class="dir-tag dir-tag--cohort">{{ $profile['cohort_name'] }}</span>
                            @endif
                            @foreach(array_slice($profile['expertise'] ?? [], 0, 2) as $tag)
                                <span class="dir-tag">{{ $tag }}</span>
                            @endforeach
                        </div>

                        <h3 class="dir-card-name">{{ $profile['public_name'] }}</h3>
                        <p class="dir-card-headline">{{ $profile['headline'] }}</p>

                        <div class="dir-card-footer">
                            <div class="dir-card-meta">
                                @if($profile['country'])
                                    <span class="dir-meta-item">
                                        <i class="fa-solid fa-location-dot"></i> {{ $profile['country'] }}
                                    </span>
                                @endif
                                <span class="dir-meta-item">
                                    <i class="fa-regular fa-file-lines"></i> {{ $profile['works_count'] }} work{{ $profile['works_count'] !== 1 ? 's' : '' }}
                                </span>
                            </div>
                            <a href="{{ route('directory.show', $profile['slug']) }}" class="dir-profile-link" title="View {{ $profile['public_name'] }}">
                                <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </article>
            @empty
                <div class="dir-empty">
                    <h3>No fellows matched your search</h3>
                    <p>Try adjusting the search term or cohort filter.</p>
                    <a href="{{ route('directory') }}" class="dir-search-btn" style="display:inline-flex;margin-top:14px;">
                        <i class="fa-solid fa-rotate-left"></i> Clear & Browse All
                    </a>
                </div>
            @endforelse
        </div>

    </section>
@endsection
