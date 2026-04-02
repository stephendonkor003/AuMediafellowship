@extends('layouts.public')

@section('title', $profile['public_name'] . ' - Fellow Profile')

@section('content')
    <section class="content-section">
        <div class="fellowship-profile-layout">
            <article class="fellowship-profile-card">
                <img src="{{ $profile['avatar'] }}" alt="{{ $profile['public_name'] }}">
                <div class="fellowship-tag-row">
                    @if($profile['cohort_name'])<span class="fellowship-tag">{{ $profile['cohort_name'] }}</span>@endif
                    @foreach($profile['expertise'] as $tag)
                        <span class="fellowship-tag">{{ $tag }}</span>
                    @endforeach
                </div>
                <h2>{{ $profile['public_name'] }}</h2>
                <p><strong>{{ $profile['headline'] }}</strong></p>
                <p>{{ $profile['bio'] }}</p>
                <div class="fellowship-meta-row">
                    @if($profile['country'])<span>{{ $profile['country'] }}{{ $profile['city'] ? ', '.$profile['city'] : '' }}</span>@endif
                    @if($profile['organization'])<span>{{ $profile['organization'] }}</span>@endif
                </div>
                <div class="fellowship-action-row" style="margin-top:16px;">
                    @if(!empty($profile['website_url']) && $profile['website_url'] !== '#')
                        <a href="{{ $profile['website_url'] }}" class="fellowship-link" target="_blank" rel="noopener">Website</a>
                    @endif
                    @if(!empty($profile['linkedin_url']) && $profile['linkedin_url'] !== '#')
                        <a href="{{ $profile['linkedin_url'] }}" class="fellowship-link" target="_blank" rel="noopener">LinkedIn</a>
                    @endif
                    @if(!empty($profile['x_url']) && $profile['x_url'] !== '#')
                        <a href="{{ $profile['x_url'] }}" class="fellowship-link" target="_blank" rel="noopener">X</a>
                    @endif
                </div>

                @if(!empty($profile['featured_links']))
                    <div class="fellowship-action-row" style="margin-top:12px;">
                        @foreach($profile['featured_links'] as $link)
                            <a href="{{ $link['url'] }}" class="fellowship-link" target="_blank" rel="noopener">{{ $link['label'] }}</a>
                        @endforeach
                    </div>
                @endif
            </article>

            <aside class="fellowship-panel">
                <h2>Approved Works</h2>
                <div class="fellowship-grid" style="grid-template-columns:1fr;">
                    @forelse($profile['works'] as $work)
                        <article class="fellowship-card" style="padding:18px;">
                            <div class="fellowship-tag-row">
                                <span class="fellowship-tag">{{ ucfirst($work['type']) }}</span>
                                <span>{{ $work['published_at'] }}</span>
                            </div>
                            <h3>{{ $work['title'] }}</h3>
                            <p>{{ $work['summary'] }}</p>
                            <a href="{{ route('works.show', $work['slug']) }}" class="fellowship-link">Open work <i class="fa-solid fa-arrow-right"></i></a>
                        </article>
                    @empty
                        <article class="fellowship-card" style="padding:18px;">
                            <p>No approved public works attached to this profile yet.</p>
                        </article>
                    @endforelse
                </div>
            </aside>
        </div>
    </section>

    @if($relatedProfiles->isNotEmpty())
        <section class="content-section">
            <div class="section-header">
                <h2>Other Fellows From This Cohort</h2>
            </div>
            <div class="fellowship-grid">
                @foreach($relatedProfiles as $related)
                    <article class="fellowship-card">
                        <img src="{{ $related['avatar'] }}" alt="{{ $related['public_name'] }}">
                        <h3>{{ $related['public_name'] }}</h3>
                        <p>{{ $related['headline'] }}</p>
                        <a href="{{ route('directory.show', $related['slug']) }}" class="fellowship-link">View profile <i class="fa-solid fa-arrow-right"></i></a>
                    </article>
                @endforeach
            </div>
        </section>
    @endif
@endsection
