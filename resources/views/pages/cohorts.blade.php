@extends('layouts.public')

@section('title', ($pageData['hero']['title'] ?? 'Cohort Archive') . ' - AU Media Fellowship')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/about.css') }}">
@endpush

@section('content')
    @include('partials.cms-page-shell', ['pageData' => $pageData, 'link' => $link])

    <section class="content-section">
        <div class="section-header">
            <h2>Live Cohort Archive</h2>
        </div>
        <div class="fellowship-grid">
            @forelse($cohorts as $cohort)
                <article class="fellowship-card">
                    <img src="{{ $cohort['hero_image'] }}" alt="{{ $cohort['name'] }}">
                    <div class="fellowship-tag-row">
                        <span class="fellowship-tag">{{ ucfirst($cohort['status']) }}</span>
                        <span class="fellowship-tag">{{ $cohort['year'] }}</span>
                    </div>
                    <h3>{{ $cohort['name'] }}</h3>
                    <p>{{ $cohort['overview'] }}</p>
                    <div class="fellowship-meta-row">
                        <span>{{ $cohort['public_fellows_count'] }} fellows</span>
                        <span>{{ $cohort['approved_works_count'] }} works</span>
                    </div>
                </article>
            @empty
                <article class="fellowship-card">
                    <h3>No cohorts available yet</h3>
                    <p>Create them from the admin fellowship workspace.</p>
                </article>
            @endforelse
        </div>
    </section>
@endsection
