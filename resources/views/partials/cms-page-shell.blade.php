@php
    $cmsLink = $link ?? null;
    $cmsPage = $pageData ?? [];
@endphp

<x-about.hero :images="$cmsPage['hero']['images'] ?? []"
              :label="$cmsPage['hero']['label'] ?? null"
              :title="$cmsPage['hero']['title'] ?? ($cmsLink->label ?? null)"
              :subtitle="$cmsPage['hero']['subtitle'] ?? null" />

<section class="about-content programme-page">
    <div class="content-wrapper">
        <div class="about-main-layout programme-main-layout">
            <x-about.sidebar :items="$cmsPage['sidebar'] ?? []" />

            <div class="about-main-content">
                @foreach(($cmsPage['blocks'] ?? []) as $block)
                    @if(($block['type'] ?? '') === 'section')
                        <x-about.section :section="$block['section']" :active="$loop->first" />
                    @else
                        <article id="{{ $block['id'] }}"
                                 class="content-block programme-html-block {{ $loop->first ? 'active' : '' }}"
                                 data-section="{{ $block['id'] }}">
                            @if(!empty($block['heading']))
                                <h2>{{ $block['heading'] }}</h2>
                            @endif
                            <div class="programme-html-copy">
                                {!! $block['body'] !!}
                            </div>
                        </article>
                    @endif
                @endforeach
            </div>

            <aside class="programme-sidebar">
                @if(!empty($cmsPage['cta']['enabled']) || !empty($cmsPage['cta']['show_placeholder']))
                    <div class="programme-apply-card">
                        <span class="programme-card-eyebrow">{{ $cmsPage['cta']['eyebrow'] ?? 'Quick Action' }}</span>
                        <h3>{{ $cmsPage['cta']['title'] ?? ($cmsLink->label ?? 'Continue') }}</h3>
                        <p>
                            {{ $cmsPage['cta']['description'] ?? '' }}
                            @if(!empty($cmsPage['cta']['host']))
                                The next step continues on <strong>{{ $cmsPage['cta']['host'] }}</strong>.
                            @endif
                        </p>

                        @if(!empty($cmsPage['cta']['enabled']))
                            <a href="{{ $cmsPage['cta']['url'] }}" class="programme-apply-btn">
                                <span>{{ $cmsPage['cta']['label'] }}</span>
                                <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
                            </a>
                        @elseif(!empty($cmsPage['cta']['show_placeholder']))
                            <div class="programme-apply-pending">
                                {{ $cmsPage['cta']['placeholder'] ?? 'The action URL has not been configured yet.' }}
                            </div>
                        @endif

                        @if(!empty($cmsPage['cta']['note']))
                            <p class="programme-apply-note">{{ $cmsPage['cta']['note'] }}</p>
                        @endif
                    </div>
                @endif

                @if(!empty($cmsPage['info_card']['items']))
                    <div class="programme-meta-card">
                        <span class="programme-card-eyebrow">{{ $cmsPage['info_card']['eyebrow'] ?? 'Page Details' }}</span>
                        <ul class="programme-meta-list">
                            @foreach($cmsPage['info_card']['items'] as $item)
                                <li>
                                    <strong>{{ $item['label'] }}</strong>
                                    <span>{{ $item['value'] }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </aside>
        </div>

        @if(!empty($cmsPage['timeline']['items']))
            <x-about.timeline :items="$cmsPage['timeline']['items']"
                              :title="$cmsPage['timeline']['title'] ?? 'Key Milestones'"
                              :subtitle="$cmsPage['timeline']['subtitle'] ?? ''" />
        @endif
    </div>
</section>
