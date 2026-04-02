<?php

namespace App\Http\Controllers;

use App\Models\Cohort;
use App\Models\FellowProfile;
use App\Models\NavigationLink;
use App\Models\NewsItem;
use App\Models\PortfolioItem;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class FellowshipController extends Controller
{
    public function home()
    {
        $pageMeta = NavigationLink::query()
            ->where('location', 'header')
            ->where('url', '/')
            ->value('page_meta') ?? [];
        $components = collect($pageMeta['components'] ?? []);
        $allCohorts = $this->publicCohorts()->values();
        $cohorts = $allCohorts->take(3)->values();
        $fellows = $this->publicProfiles()->take(20)->values();
        $works = $this->approvedPortfolioItems()->take(3)->values();
        $news = $this->latestNews()->take(3)->values();

        $stats = [
            'cohorts' => $this->publicCohorts()->count(),
            'fellows' => $this->publicProfiles()->count(),
            'works' => $this->approvedPortfolioItems()->count(),
            'news' => $this->latestNews()->count(),
        ];

        $programmePillars = [
            [
                'title' => 'Fellows Directory',
                'text' => 'A searchable public repository of fellows, cohorts, profiles, and approved stories, projects, and media work.',
                'icon' => 'fa-users-viewfinder',
            ],
            [
                'title' => 'Editorial Publishing',
                'text' => 'Articles, galleries, videos, and field reports can be submitted by fellows and published after admin review.',
                'icon' => 'fa-photo-film',
            ],
            [
                'title' => 'Cohort Workspace',
                'text' => 'Each cohort has its own portal for work plans, calendars, reporting, collaboration, and internal updates.',
                'icon' => 'fa-table-columns',
            ],
        ];

        $heroCards = collect($components->firstWhere('type', 'hero_slider')['slides'] ?? [])->map(function (array $slide) {
            return [
                'title' => $slide['title'] ?? '',
                'subtitle' => $slide['subtitle'] ?? '',
                'image_url' => $slide['image_url'] ?? asset('images/flagships/placeholder.svg'),
                'cta_label' => $slide['link_label'] ?? ($slide['cta_label'] ?? null),
                'cta_url' => $slide['link_url'] ?? ($slide['cta_url'] ?? null),
            ];
        })->values();

        $pressItem = collect($components->firstWhere('type', 'press')['items'] ?? [])->first()
            ?? $news->first()
            ?? [
                'title' => 'AU Media Fellowship platform now supports public stories, cohort archives, and fellow workspaces in one experience.',
                'url' => route('news'),
            ];

        $experienceTitle = $pageMeta['aspirations_title'] ?? 'Fellowship Experience';
        $experienceCards = collect($components->firstWhere('type', 'aspirations')['cards'] ?? [])->map(function (array $card) {
            return [
                'title' => $card['title'] ?? '',
                'label' => $card['label'] ?? '',
                'front' => $card['image_url'] ?? asset('images/flagships/placeholder.svg'),
                'back_title' => $card['back_title'] ?? ($card['title'] ?? ''),
                'back_text' => $card['text'] ?? '',
                'link' => $card['link'] ?? '#',
            ];
        })->values();

        $featuredTitle = $pageMeta['flagship_title'] ?? 'Platform Highlights';
        $featuredCards = $works->map(function (array $work) {
            return [
                'image' => $work['thumbnail'] ?? asset('images/flagships/placeholder.svg'),
                'title' => strtoupper($work['title']),
                'subtitle' => $work['cohort_name'] ?? 'Approved Output',
                'text' => $work['summary'] ?? 'Approved fellowship work available in the public repository.',
                'link' => route('works.show', $work['slug']),
            ];
        })->values();

        if ($featuredCards->isEmpty()) {
            $featuredCards = collect($components->firstWhere('type', 'flagships')['items'] ?? [])->map(function (array $item) {
                return [
                    'image' => $item['image_url'] ?? asset('images/flagships/placeholder.svg'),
                    'title' => strtoupper($item['title'] ?? ''),
                    'subtitle' => $item['subtitle'] ?? '',
                    'text' => $item['text'] ?? '',
                    'link' => $item['link'] ?? '#',
                ];
            })->values();
        }

        return view('pages.home', compact(
            'cohorts',
            'allCohorts',
            'fellows',
            'works',
            'news',
            'stats',
            'programmePillars',
            'heroCards',
            'pressItem',
            'experienceTitle',
            'experienceCards',
            'featuredTitle',
            'featuredCards'
        ));
    }

    public function about()
    {
        $link = NavigationLink::query()
            ->where('location', 'header')
            ->where('url', '/about')
            ->first() ?? new NavigationLink([
                'label' => 'About',
                'page_meta' => [],
            ]);

        $pageData = app(PublicController::class)->buildNavigationPageData($link);

        return view('pages.about', compact('link', 'pageData'));
    }

    public function cohorts(Request $request)
    {
        $status = strtolower((string) $request->input('status'));
        $cohorts = $this->publicCohorts();

        if (in_array($status, ['upcoming', 'active', 'alumni'], true)) {
            $cohorts = $cohorts->where('status', $status)->values();
        }

        $link = NavigationLink::query()
            ->where('location', 'header')
            ->where('url', '/cohorts')
            ->first() ?? new NavigationLink([
                'label' => 'Cohorts',
                'page_meta' => [],
            ]);
        $pageData = app(PublicController::class)->buildNavigationPageData($link);

        return view('pages.cohorts', [
            'cohorts' => $cohorts,
            'selectedStatus' => $status,
            'link' => $link,
            'pageData' => $pageData,
        ]);
    }

    public function directory(Request $request)
    {
        $query = strtolower(trim((string) $request->input('q', '')));
        $cohort = trim((string) $request->input('cohort', ''));

        $profiles = $this->publicProfiles();

        if ($query !== '') {
            $profiles = $profiles->filter(function (array $profile) use ($query) {
                $haystack = strtolower(implode(' ', array_filter([
                    $profile['public_name'] ?? '',
                    $profile['headline'] ?? '',
                    $profile['country'] ?? '',
                    $profile['organization'] ?? '',
                    implode(' ', $profile['expertise'] ?? []),
                ])));

                return str_contains($haystack, $query);
            })->values();
        }

        if ($cohort !== '') {
            $profiles = $profiles->filter(fn (array $profile) => ($profile['cohort_slug'] ?? '') === $cohort)->values();
        }

        $link = NavigationLink::query()
            ->where('location', 'header')
            ->where('url', '/directory')
            ->first() ?? new NavigationLink([
                'label' => 'Directory',
                'page_meta' => [],
            ]);
        $pageData = app(PublicController::class)->buildNavigationPageData($link);

        return view('pages.directory', [
            'profiles' => $profiles,
            'cohorts' => $this->publicCohorts(),
            'filters' => [
                'q' => $query,
                'cohort' => $cohort,
            ],
            'link' => $link,
            'pageData' => $pageData,
        ]);
    }

    public function fellowProfile(string $slug)
    {
        $profile = $this->publicProfiles()->firstWhere('slug', $slug);

        abort_unless($profile, 404);

        $relatedProfiles = $this->publicProfiles()
            ->where('slug', '!=', $slug)
            ->where('cohort_slug', $profile['cohort_slug'] ?? null)
            ->take(3)
            ->values();

        return view('pages.fellow-profile', compact('profile', 'relatedProfiles'));
    }

    public function portfolioShow(string $slug)
    {
        $work = $this->approvedPortfolioItems()->firstWhere('slug', $slug);

        abort_unless($work, 404);

        $relatedWorks = $this->approvedPortfolioItems()
            ->where('slug', '!=', $slug)
            ->where('cohort_slug', $work['cohort_slug'] ?? null)
            ->take(3)
            ->values();

        return view('pages.portfolio-show', compact('work', 'relatedWorks'));
    }

    protected function publicCohorts(): Collection
    {
        if (! Schema::hasTable('cohorts')) {
            return collect($this->fallbackCohorts());
        }

        $cohorts = Cohort::query()
            ->where('is_public', true)
            ->withCount([
                'fellowProfiles as public_fellows_count' => fn ($query) => $query->where('is_public', true),
                'portfolioItems as approved_works_count' => fn ($query) => $query->where('status', 'approved')->where('is_public', true),
            ])
            ->orderByDesc('year')
            ->orderBy('name')
            ->get()
            ->map(function (Cohort $cohort) {
                return [
                    'name' => $cohort->name,
                    'slug' => $cohort->slug,
                    'year' => $cohort->year,
                    'status' => $cohort->status,
                    'theme' => $cohort->theme,
                    'location' => $cohort->location,
                    'overview' => $cohort->overview,
                    'hero_image' => $cohort->hero_image_url ?: asset('images/flagships/au4.jpg'),
                    'starts_at' => optional($cohort->starts_at)->format('M Y'),
                    'ends_at' => optional($cohort->ends_at)->format('M Y'),
                    'public_fellows_count' => $cohort->public_fellows_count ?? 0,
                    'approved_works_count' => $cohort->approved_works_count ?? 0,
                ];
            });

        return $cohorts->isNotEmpty() ? $cohorts->values() : collect($this->fallbackCohorts());
    }

    protected function publicProfiles(): Collection
    {
        if (! Schema::hasTable('fellow_profiles')) {
            return collect($this->fallbackProfiles());
        }

        $profiles = FellowProfile::query()
            ->with([
                'cohort',
                'user',
                'portfolioItems' => fn ($query) => $query->visiblePublicly()->latest(),
            ])
            ->where('is_public', true)
            ->get()
            ->map(function (FellowProfile $profile) {
                $works = $profile->portfolioItems->map(function (PortfolioItem $item) use ($profile) {
                    return $this->mapWork($item, $profile);
                })->values();

                return [
                    'public_name' => $profile->public_name ?: $profile->user?->name,
                    'slug' => $profile->slug,
                    'headline' => $profile->headline,
                    'country' => $profile->country,
                    'city' => $profile->city,
                    'organization' => $profile->organization,
                    'role_title' => $profile->role_title,
                    'bio' => $profile->bio,
                    'expertise' => collect($profile->expertise ?? [])->filter()->values()->all(),
                    'featured_links' => collect($profile->featured_links ?? [])->filter(fn ($link) => filled($link['url'] ?? null))->values()->all(),
                    'avatar' => $profile->avatar_path ? asset('storage/' . ltrim($profile->avatar_path, '/')) : asset('images/flagships/placeholder.svg'),
                    'linkedin_url' => $profile->linkedin_url,
                    'x_url' => $profile->x_url,
                    'website_url' => $profile->website_url,
                    'cohort_name' => $profile->cohort?->name,
                    'cohort_slug' => $profile->cohort?->slug,
                    'works' => $works->all(),
                    'works_count' => $works->count(),
                ];
            });

        return $profiles->isNotEmpty() ? $profiles->values() : collect($this->fallbackProfiles());
    }

    protected function approvedPortfolioItems(): Collection
    {
        if (! Schema::hasTable('portfolio_items')) {
            return collect($this->fallbackWorks());
        }

        $items = PortfolioItem::query()
            ->with(['fellowProfile', 'cohort', 'user'])
            ->visiblePublicly()
            ->latest('published_at')
            ->latest()
            ->get()
            ->map(fn (PortfolioItem $item) => $this->mapWork($item, $item->fellowProfile));

        return $items->isNotEmpty() ? $items->values() : collect($this->fallbackWorks());
    }

    protected function latestNews(): Collection
    {
        if (! Schema::hasTable('news_items')) {
            return collect([
                [
                    'title' => 'AU Media Fellowship editorial calendar opens for new story submissions',
                    'summary' => 'The platform centralises event notices, stories, deadlines, and approved media outputs from current fellows.',
                    'date' => now()->format('M d, Y'),
                    'url' => route('news'),
                    'image' => asset('images/flagships/au5.jpg'),
                ],
            ]);
        }

        return NewsItem::query()
            ->visiblePublicly()
            ->latest('published_at')
            ->take(6)
            ->get()
            ->map(function (NewsItem $item) {
                return [
                    'title' => $item->localizedTitle(app()->getLocale()),
                    'summary' => Str::limit(strip_tags($item->localizedSummary(app()->getLocale()) ?: $item->localizedBody(app()->getLocale())), 140),
                    'date' => optional($item->published_at)->format('M d, Y'),
                    'url' => route('news.detail', $item->slug ?: $item->id),
                    'image' => $item->banner_path ? asset('storage/' . ltrim($item->banner_path, '/')) : asset('images/flagships/placeholder.svg'),
                ];
            })
            ->values();
    }

    protected function mapWork(PortfolioItem $item, ?FellowProfile $profile): array
    {
        return [
            'title' => $item->title,
            'slug' => $item->slug,
            'type' => $item->type,
            'summary' => $item->summary,
            'body' => $item->body,
            'author_name' => $profile?->public_name ?: $item->user?->name,
            'author_slug' => $profile?->slug,
            'cohort_name' => $item->cohort?->name ?: $profile?->cohort?->name,
            'cohort_slug' => $item->cohort?->slug ?: $profile?->cohort?->slug,
            'external_url' => $item->external_url,
            'asset_url' => $item->assetUrl(),
            'thumbnail' => $item->thumbnailUrl() ?: asset('images/flagships/au1.jpg'),
            'published_at' => optional($item->published_at ?: $item->created_at)->format('M d, Y'),
        ];
    }

    protected function fallbackCohorts(): array
    {
        return [
            [
                'name' => 'Cohort 2026',
                'slug' => 'cohort-2026',
                'year' => 2026,
                'status' => 'active',
                'theme' => 'Narratives for integration, innovation, and inclusive growth',
                'location' => 'Pan-African hybrid programme',
                'overview' => 'The current cohort is producing stories, multimedia explainers, and collaborative media outputs aligned with African Union priorities.',
                'hero_image' => asset('images/flagships/au1.jpg'),
                'starts_at' => 'Jan 2026',
                'ends_at' => 'Dec 2026',
                'public_fellows_count' => 18,
                'approved_works_count' => 24,
            ],
            [
                'name' => 'Cohort 2025',
                'slug' => 'cohort-2025',
                'year' => 2025,
                'status' => 'alumni',
                'theme' => 'Public-interest journalism and civic storytelling',
                'location' => 'Addis Ababa and regional placements',
                'overview' => 'The 2025 fellows contributed investigative stories, data-led explainers, and regional event coverage.',
                'hero_image' => asset('images/flagships/au4.jpg'),
                'starts_at' => 'Feb 2025',
                'ends_at' => 'Nov 2025',
                'public_fellows_count' => 16,
                'approved_works_count' => 31,
            ],
            [
                'name' => 'Cohort 2024',
                'slug' => 'cohort-2024',
                'year' => 2024,
                'status' => 'alumni',
                'theme' => 'Continental visibility for AU programmes and citizen voices',
                'location' => 'Continental remote cohort',
                'overview' => 'The first archive cohort established the fellowship’s digital publishing and alumni discovery model.',
                'hero_image' => asset('images/flagships/au5.jpg'),
                'starts_at' => 'Mar 2024',
                'ends_at' => 'Dec 2024',
                'public_fellows_count' => 14,
                'approved_works_count' => 27,
            ],
        ];
    }

    protected function fallbackProfiles(): array
    {
        return [
            [
                'public_name' => 'Amina B. Jalloh',
                'slug' => 'amina-b-jalloh',
                'headline' => 'Multimedia journalist covering governance, youth, and civic engagement',
                'country' => 'Sierra Leone',
                'city' => 'Freetown',
                'organization' => 'Independent Media Lab',
                'role_title' => 'Fellow',
                'bio' => 'Amina focuses on visual explainers and human-centred stories that connect AU policy priorities to community realities.',
                'expertise' => ['Multimedia', 'Feature writing', 'Community reporting'],
                'featured_links' => [
                    ['label' => 'Portfolio', 'url' => 'https://example.com/amina-portfolio'],
                    ['label' => 'Story Archive', 'url' => 'https://example.com/amina-stories'],
                ],
                'avatar' => asset('images/flagships/au6.jpg'),
                'linkedin_url' => '#',
                'x_url' => '#',
                'website_url' => '#',
                'cohort_name' => 'Cohort 2026',
                'cohort_slug' => 'cohort-2026',
                'works_count' => 2,
                'works' => [
                    [
                        'title' => 'How young media makers are reframing regional integration stories',
                        'slug' => 'young-media-makers-regional-integration',
                        'type' => 'article',
                        'summary' => 'A field story on how youth-led storytelling is making continental policy more accessible.',
                        'body' => 'This article follows community-centred reporting approaches used by fellows across the continent.',
                        'author_name' => 'Amina B. Jalloh',
                        'author_slug' => 'amina-b-jalloh',
                        'cohort_name' => 'Cohort 2026',
                        'cohort_slug' => 'cohort-2026',
                        'external_url' => null,
                        'asset_url' => null,
                        'thumbnail' => asset('images/flagships/au6.jpg'),
                        'published_at' => 'Mar 14, 2026',
                    ],
                    [
                        'title' => 'Gallery: Fellows document local innovation ecosystems',
                        'slug' => 'fellows-document-local-innovation-ecosystems',
                        'type' => 'gallery',
                        'summary' => 'A visual field gallery from fellowship assignments across innovation hubs and maker spaces.',
                        'body' => 'A collection of approved images from fellowship field visits and interviews.',
                        'author_name' => 'Amina B. Jalloh',
                        'author_slug' => 'amina-b-jalloh',
                        'cohort_name' => 'Cohort 2026',
                        'cohort_slug' => 'cohort-2026',
                        'external_url' => null,
                        'asset_url' => null,
                        'thumbnail' => asset('images/flagships/au5.jpg'),
                        'published_at' => 'Feb 22, 2026',
                    ],
                ],
            ],
            [
                'public_name' => 'Kwame Ofori',
                'slug' => 'kwame-ofori',
                'headline' => 'Broadcast producer and digital storyteller',
                'country' => 'Ghana',
                'city' => 'Accra',
                'organization' => 'Civic Sound Studio',
                'role_title' => 'Alumni Fellow',
                'bio' => 'Kwame builds audio-first explainers and short-form video formats for policy literacy and civic access.',
                'expertise' => ['Audio storytelling', 'Video production', 'Podcasting'],
                'featured_links' => [
                    ['label' => 'Podcast Work', 'url' => 'https://example.com/kwame-podcast'],
                ],
                'avatar' => asset('images/flagships/au7.jpg'),
                'linkedin_url' => '#',
                'x_url' => '#',
                'website_url' => '#',
                'cohort_name' => 'Cohort 2025',
                'cohort_slug' => 'cohort-2025',
                'works_count' => 1,
                'works' => [
                    [
                        'title' => 'Video explainer: What AU fellowship archives should preserve',
                        'slug' => 'video-explainer-au-fellowship-archives',
                        'type' => 'video',
                        'summary' => 'A short video on why long-term public archives matter for alumni networks and institutional memory.',
                        'body' => 'This approved video explores preservation, discoverability, and public value.',
                        'author_name' => 'Kwame Ofori',
                        'author_slug' => 'kwame-ofori',
                        'cohort_name' => 'Cohort 2025',
                        'cohort_slug' => 'cohort-2025',
                        'external_url' => null,
                        'asset_url' => null,
                        'thumbnail' => asset('images/flagships/au7.jpg'),
                        'published_at' => 'Dec 12, 2025',
                    ],
                ],
            ],
            [
                'public_name' => 'Nadine Moussavou',
                'slug' => 'nadine-moussavou',
                'headline' => 'Reporter working at the intersection of culture, policy, and gender',
                'country' => 'Gabon',
                'city' => 'Libreville',
                'organization' => 'Studio Afrique',
                'role_title' => 'Alumni Fellow',
                'bio' => 'Nadine’s work focuses on narrative inclusion and the visibility of women shaping public discourse.',
                'expertise' => ['Feature reporting', 'Editorial strategy', 'Gender storytelling'],
                'featured_links' => [
                    ['label' => 'Published Work', 'url' => 'https://example.com/nadine-work'],
                ],
                'avatar' => asset('images/flagships/au3.jpg'),
                'linkedin_url' => '#',
                'x_url' => '#',
                'website_url' => '#',
                'cohort_name' => 'Cohort 2024',
                'cohort_slug' => 'cohort-2024',
                'works_count' => 1,
                'works' => [
                    [
                        'title' => 'Project note: Building an alumni-ready fellowship newsroom',
                        'slug' => 'building-an-alumni-ready-fellowship-newsroom',
                        'type' => 'project',
                        'summary' => 'A project concept for connecting cohort archives, editorial approvals, and public discovery.',
                        'body' => 'A concept paper on platform design, moderation, and long-term visibility for fellows.',
                        'author_name' => 'Nadine Moussavou',
                        'author_slug' => 'nadine-moussavou',
                        'cohort_name' => 'Cohort 2024',
                        'cohort_slug' => 'cohort-2024',
                        'external_url' => null,
                        'asset_url' => null,
                        'thumbnail' => asset('images/flagships/au3.jpg'),
                        'published_at' => 'Sep 08, 2024',
                    ],
                ],
            ],
        ];
    }

    protected function fallbackWorks(): array
    {
        return collect($this->fallbackProfiles())
            ->flatMap(fn (array $profile) => $profile['works'])
            ->values()
            ->all();
    }
}
