@extends('layouts.public')

@section('title', $work['title'])

@section('content')
    <section class="content-section">
        <div class="fellowship-profile-layout">
            <article class="fellowship-profile-card">
                <img src="{{ $work['thumbnail'] }}" alt="{{ $work['title'] }}">
                <div class="fellowship-tag-row">
                    <span class="fellowship-tag">{{ ucfirst($work['type']) }}</span>
                    @if($work['cohort_name'])<span class="fellowship-tag">{{ $work['cohort_name'] }}</span>@endif
                </div>
                <h2>{{ $work['title'] }}</h2>
                <p>{{ $work['summary'] }}</p>
                @if($work['body'])
                    <p>{{ $work['body'] }}</p>
                @endif
                <div class="fellowship-meta-row">
                    @if($work['author_name'])<span>{{ $work['author_name'] }}</span>@endif
                    <span>{{ $work['published_at'] }}</span>
                </div>
                <div class="fellowship-action-row" style="margin-top:16px;">
                    @if($work['author_slug'])
                        <a href="{{ route('directory.show', $work['author_slug']) }}" class="fellowship-link">View fellow profile</a>
                    @endif
                    @if($work['external_url'])
                        <a href="{{ $work['external_url'] }}" class="fellowship-link" target="_blank" rel="noopener">Open external work</a>
                    @elseif($work['asset_url'])
                        <a href="{{ $work['asset_url'] }}" class="fellowship-link" target="_blank" rel="noopener">Open attached asset</a>
                    @endif
                </div>
            </article>

            <aside class="fellowship-panel">
                <h2>Publishing Context</h2>
                <p>This item was submitted through the fellows portal and approved by an administrator before becoming publicly visible.</p>
                <ul>
                    <li>Type: {{ ucfirst($work['type']) }}</li>
                    @if($work['author_name'])<li>Author: {{ $work['author_name'] }}</li>@endif
                    @if($work['cohort_name'])<li>Cohort: {{ $work['cohort_name'] }}</li>@endif
                </ul>
            </aside>
        </div>
    </section>

    @if($relatedWorks->isNotEmpty())
        <section class="content-section">
            <div class="section-header">
                <h2>Related Outputs</h2>
            </div>
            <div class="fellowship-grid">
                @foreach($relatedWorks as $related)
                    <article class="fellowship-card">
                        <img src="{{ $related['thumbnail'] }}" alt="{{ $related['title'] }}">
                        <span class="fellowship-tag">{{ ucfirst($related['type']) }}</span>
                        <h3>{{ $related['title'] }}</h3>
                        <p>{{ $related['summary'] }}</p>
                        <a href="{{ route('works.show', $related['slug']) }}" class="fellowship-link">Open work <i class="fa-solid fa-arrow-right"></i></a>
                    </article>
                @endforeach
            </div>
        </section>
    @endif
@endsection
