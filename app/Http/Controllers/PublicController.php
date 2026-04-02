<?php

namespace App\Http\Controllers;

use App\Models\FooterLink;
use App\Models\KnowledgeCategory;
use App\Models\KnowledgeDocument;
use App\Models\NavigationLink;
use App\Models\NewsItem;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class PublicController extends Controller
{
    public function home()
    {
        return app(FellowshipController::class)->home();
    }

    public function aspirationDetail(string $slug)
    {
        $pageMeta = NavigationLink::where('url', '/')->value('page_meta') ?? [];
        $components = collect($pageMeta['components'] ?? []);
        $defaultAspirations = [
            ['title' => 'Fellows Directory', 'label' => 'Public Repository', 'front' => asset('images/flagships/Aspiration1.png'), 'back_title' => 'Search fellows and cohorts', 'back_text' => 'Browse public fellow profiles, cohorts, expertise areas, and approved work from one searchable AU Media Fellowship repository.'],
            ['title' => 'Cohort Archive', 'label' => 'Institutional Memory', 'front' => asset('images/flagships/Aspiration2.png'), 'back_title' => 'Track every fellowship cycle', 'back_text' => 'Keep previous and current fellowship cohorts visible with themes, dates, fellows, and approved outputs connected to each intake.'],
            ['title' => 'Monthly Reports', 'label' => 'Accountability', 'front' => asset('images/flagships/Aspiration3.png'), 'back_title' => 'Structured reporting', 'back_text' => 'Fellows can submit month-by-month reporting updates and keep a reliable history of progress, blockers, and next steps.'],
            ['title' => 'Projects', 'label' => 'Publishing', 'front' => asset('images/flagships/Aspiration4.png'), 'back_title' => 'Publish through approval', 'back_text' => 'Articles, galleries, videos, reports, and project outputs can be submitted through the fellows portal and released publicly after admin approval.'],
            ['title' => 'Calendar', 'label' => 'Coordination', 'front' => asset('images/flagships/Aspiration5.png'), 'back_title' => 'Deadlines and meetings', 'back_text' => 'Use personal and cohort event scheduling to manage meetings, deadlines, showcases, and publishing milestones in one workspace.'],
            ['title' => 'Community', 'label' => 'Collaboration', 'front' => asset('images/flagships/Aspiration6.png'), 'back_title' => 'Cohort collaboration', 'back_text' => 'Each cohort has an internal collaboration space for messages, shared updates, and fellowship coordination.'],
        ];

        $aspirations = $components->firstWhere('type', 'aspirations')['cards'] ?? $pageMeta['aspirations_items'] ?? $defaultAspirations;
        $aspirations = collect($aspirations)->map(function ($item) {
            $slug = Str::slug($item['title'] ?? $item['label'] ?? 'aspiration');
            return array_merge($item, [
                'slug' => $slug,
                'image' => $item['front'] ?? $item['image_url'] ?? '',
                'body' => $item['back_text'] ?? $item['text'] ?? '',
                'back_title' => $item['back_title'] ?? ($item['title'] ?? ''),
                'link' => route('aspiration.show', $slug),
            ]);
        });

        $aspiration = $aspirations->firstWhere('slug', $slug);
        if (!$aspiration) {
            abort(404);
        }

        $others = $aspirations->reject(fn($a) => $a['slug'] === $slug)->values();

        return view('pages.aspiration-detail', [
            'aspiration' => $aspiration,
            'otherAspirations' => $others,
        ]);
    }

    public function about()
    {
        return app(FellowshipController::class)->about();

        $pageMeta = \App\Models\NavigationLink::where('url', '/about')->value('page_meta') ?? [];
        $components = collect($pageMeta['components'] ?? []);
        $aboutComponent = $components->firstWhere('type', 'about_page');
        $aboutData = [
            'hero' => [
                'label' => 'The Africa We Want',
                'title' => 'About Agenda 2063',
                'subtitle' => "Africa's Blueprint for Transformation into the Global Powerhouse of the Future",
                'images' => [
                    '' . asset('images/flagships/au1.jpg') . '',
                    '' . asset('images/flagships/au5.jpg') . '',
                    '' . asset('images/flagships/au4.jpg') . '',
                    '' . asset('images/flagships/Aspiration1.png') . '',
                ],
            ],
            'sections' => [
                [
                    'id' => 'overview',
                    'title' => 'About the Africa We Want',
                    'intro' => "AGENDA 2063 is Africa's blueprint and master plan for transforming Africa into the global powerhouse of the future.",
                    'paragraphs' => [
                        'The genesis of Agenda 2063 was the realisation by African leaders that there was a need to refocus and reprioritise Africa\'s agenda from the struggle against apartheid and the attainment of political independence for the continent which had been the focus of The Organisation of African Unity (OAU), the precursor of the African Union; and instead to prioritise inclusive social and economic development, continental and regional integration, democratic governance and peace and security amongst other issues aimed at repositioning Africa to becoming a dominant player in the global arena.',
                        'As an affirmation of their commitment to support Africa\'s new path for attaining inclusive and sustainable economic growth and development African heads of state and government signed the 50th Anniversary Solemn Declaration during the Golden Jubilee celebrations of the formation of the OAU /AU in May 2013. The declaration marked the re-dedication of Africa towards the attainment of the Pan African Vision of An integrated, prosperous and peaceful Africa, driven by its own citizens, representing a dynamic force in the international arena and Agenda 2063 is the concrete manifestation of how the continent intends to achieve this vision within a 50 year period from 2013 to 2063.',
                    ],
                ],
                [
                    'id' => 'goals',
                    'title' => 'Goals & Priority Areas of Agenda 2063',
                    'intro' => "Agenda 2063 has identified 20 goals and priority areas that will guide Africa's transformation over the next 50 years.",
                    'paragraphs' => [
                        'The goals encompass economic prosperity, infrastructure development, education and skills development, health and nutrition, agricultural transformation, modern and livable habitats, environmentally sustainable climate-resilient economies, united Africa through federal or confederate governance, world-class infrastructure, quality education and skills revolution, healthy and well-nourished citizens, transformed economies and job creation, modern agriculture for increased production and productivity, blue/ocean economy, and African cultural renaissance.',
                        'Each goal is supported by specific targets and indicators that allow for monitoring and evaluation of progress. The goals are interconnected and mutually reinforcing, ensuring a holistic approach to Africa\'s development. Implementation is coordinated at continental, regional, and national levels to ensure alignment and maximize impact.',
                    ],
                ],
                [
                    'id' => 'implementation',
                    'title' => 'The First Ten-Year Implementation Plan',
                    'intro' => 'The First Ten-Year Implementation Plan (2014-2023) set the foundation for achieving Agenda 2063\'s vision.',
                    'paragraphs' => [
                        'The plan emphasized structural economic transformation and inclusive growth, science, technology and innovation, people-centered development, environmental sustainability, peace and security, and finance and partnerships. It established clear milestones, targets, and indicators to track progress and ensure accountability.',
                        'During this period, significant progress was made in establishing the African Continental Free Trade Area, advancing infrastructure projects, improving governance systems, and strengthening regional integration. The lessons learned from the first ten-year plan are now informing the second implementation phase (2024-2033), which aims to accelerate progress and address remaining challenges.',
                    ],
                ],
                [
                    'id' => 'flagship',
                    'title' => 'Flagship Projects of Agenda 2063',
                    'intro' => 'Transformative initiatives designed to accelerate Africa\'s economic growth and development.',
                    'paragraphs' => [
                        'Key flagship projects include the Integrated High-Speed Train Network, the African Continental Free Trade Area (AfCFTA), the African Commodities Strategy, the Single African Air Transport Market (SAATM), the African Passport and free movement of people, the Pan-African E-Network, and the Pan-African Virtual and E-University.',
                        'These projects are at various stages of implementation, with some already showing tangible results. The AfCFTA, for instance, has been operationalized and is facilitating increased intra-African trade.',
                    ],
                ],
                [
                    'id' => 'national',
                    'title' => 'National & RECs Development Priorities',
                    'intro' => 'Strong coordination between continental, regional, and national levels is essential.',
                    'paragraphs' => [
                        'Each member state has aligned its national development plans with Agenda 2063 priorities. RECs serve as building blocks for continental integration, facilitating regional cooperation on trade, infrastructure, peace and security, and other priority areas.',
                        'Regular monitoring and reporting mechanisms track progress; best practices are shared to foster learning and innovation.',
                    ],
                ],
                [
                    'id' => 'frameworks',
                    'title' => 'Continental Frameworks',
                    'intro' => 'Agenda 2063 is supported by continental frameworks and policies that guide thematic areas.',
                    'paragraphs' => [
                        'Key frameworks include the African Governance Architecture (AGA), the African Peace and Security Architecture (APSA), the Programme for Infrastructure Development in Africa (PIDA), the Comprehensive Africa Agriculture Development Programme (CAADP), and the Science, Technology and Innovation Strategy for Africa (STISA-2024).',
                        'These frameworks provide a common language for addressing priorities and mobilizing resources.',
                    ],
                ],
                [
                    'id' => 'outcomes',
                    'title' => 'Key Transformational Outcomes of Agenda 2063',
                    'intro' => 'Specific transformational outcomes that will change Africa\'s trajectory.',
                    'paragraphs' => [
                        'Outcomes include a prosperous Africa with high standards of living, an integrated continent with seamless movement, a peaceful and secure Africa, a democratic Africa with respect for human rights, an Africa with a strong cultural identity, an influential global player, and people-driven development unleashing women and youth.',
                    ],
                ],
            ],
            'sidebar' => [
                ['id' => 'overview', 'label' => 'Overview'],
                ['id' => 'goals', 'label' => 'Goals & Priority Areas of Agenda 2063'],
                ['id' => 'implementation', 'label' => 'The First-Ten Year Implementation Plan'],
                ['id' => 'flagship', 'label' => 'Flagship Projects of Agenda 2063'],
                ['id' => 'national', 'label' => 'National & RECs Development Priorities'],
                ['id' => 'frameworks', 'label' => 'Continental Frameworks'],
                ['id' => 'outcomes', 'label' => 'Key Transformational Outcomes of Agenda 2063'],
            ],
            'moonshots' => [
                ['number' => '01', 'icon' => 'fa-graduation-cap', 'title' => 'Education Revolution', 'text' => '100% of African children will complete primary and secondary education with quality learning outcomes', 'progress' => 45],
                ['number' => '02', 'icon' => 'fa-heart-pulse', 'title' => 'Universal Healthcare', 'text' => 'All Africans will have access to quality and affordable healthcare services', 'progress' => 38],
                ['number' => '03', 'icon' => 'fa-bolt', 'title' => 'Energy Access', 'text' => 'Universal access to clean, reliable, and affordable energy for all African households', 'progress' => 52],
                ['number' => '04', 'icon' => 'fa-wifi', 'title' => 'Digital Connectivity', 'text' => '100% broadband connectivity across Africa with affordable internet access for all', 'progress' => 41],
                ['number' => '05', 'icon' => 'fa-utensils', 'title' => 'Food Security', 'text' => 'End hunger and ensure food security through sustainable agriculture and nutrition', 'progress' => 35],
                ['number' => '06', 'icon' => 'fa-industry', 'title' => 'Industrialization', 'text' => 'Transform Africa into a manufacturing hub with value-added production across all sectors', 'progress' => 29],
                ['number' => '07', 'icon' => 'fa-leaf', 'title' => 'Climate Resilience', 'text' => 'Build climate-resilient economies and communities with sustainable environmental practices', 'progress' => 44],
                ['number' => '08', 'icon' => 'fa-users', 'title' => 'Youth Empowerment', 'text' => 'Empower African youth with skills, opportunities, and leadership for the future', 'progress' => 48],
                ['number' => '09', 'icon' => 'fa-venus-mars', 'title' => 'Gender Equality', 'text' => "Achieve full gender equality and women's empowerment in all spheres of life", 'progress' => 56],
            ],
            'timeline' => [
                ['period' => '2013', 'title' => 'Agenda 2063 Adopted', 'text' => "African Union Heads of State and Government adopted Agenda 2063 as Africa's development blueprint", 'active' => false],
                ['period' => '2014-2023', 'title' => 'First Ten-Year Plan', 'text' => 'Implementation of the first 10-year plan with focus on flagship projects and priority areas', 'active' => false],
                ['period' => '2024-2033', 'title' => 'Second Ten-Year Plan', 'text' => 'Accelerating implementation with enhanced focus on industrialization and integration', 'active' => true],
                ['period' => '2034-2043', 'title' => 'Third Ten-Year Plan', 'text' => 'Consolidating gains and scaling up successful initiatives across the continent', 'active' => false],
                ['period' => '2044-2053', 'title' => 'Fourth Ten-Year Plan', 'text' => 'Advancing towards full realization of Agenda 2063 aspirations and goals', 'active' => false],
                ['period' => '2054-2063', 'title' => 'Final Ten-Year Plan', 'text' => 'Achieving the vision of a prosperous, integrated, and peaceful Africa', 'active' => false],
            ],
        ];

        $source = $aboutComponent ?? ($pageMeta['about'] ?? null);
        if (!empty($source) && is_array($source)) {
            $aboutData = array_replace_recursive($aboutData, $source);
        }

        $timelineItems = $components->firstWhere('type', 'timeline')['items'] ?? $aboutData['timeline'];

        return view('pages.about', compact('aboutData', 'pageMeta', 'timelineItems'));
    }

    public function performance()
    {
        $link = NavigationLink::query()
            ->where('location', 'header')
            ->where('url', '/performance')
            ->first() ?? new NavigationLink([
                'label' => 'Performance',
                'page_meta' => [],
            ]);

        $pageData = $this->buildNavigationPageData($link);

        return view('pages.navigation-page', compact('link', 'pageData'));
    }

    public function news()
    {
        $locale = app()->getLocale();
        $items = NewsItem::with('category')
            ->visiblePublicly()
            ->where('type', '!=', 'event')
            ->orderByDesc('published_at')
            ->orderByDesc('created_at')
            ->get();

        $featured = $items->firstWhere('featured', true) ?? $items->first();
        $featuredCard = $featured ? $this->mapNewsCard($featured, $locale) : null;
        $cards = $items
            ->reject(fn ($item) => $featured && $item->id === $featured->id)
            ->map(fn (NewsItem $item) => $this->mapNewsCard($item, $locale))
            ->values();

        $heroImages = collect([$featuredCard['image'] ?? null])
            ->merge($cards->pluck('image'))
            ->filter()
            ->unique()
            ->take(3)
            ->values()
            ->all();

        if ($heroImages === []) {
            $heroImages = [asset('images/flagships/placeholder.svg')];
        }

        $link = NavigationLink::query()
            ->where('location', 'header')
            ->where('url', '/news')
            ->first() ?? new NavigationLink([
                'label' => 'News',
                'page_meta' => [],
            ]);
        $pageData = $this->buildNavigationPageData($link);

        return view('pages.news', compact('featuredCard', 'cards', 'heroImages', 'link', 'pageData'));
    }

    public function events()
    {
        $locale = app()->getLocale();
        $items = NewsItem::with('category')
            ->visiblePublicly()
            ->where('type', 'event')
            ->orderByDesc('starts_at')
            ->orderByDesc('published_at')
            ->orderByDesc('created_at')
            ->get();

        $featured = $items->firstWhere('featured', true) ?? $items->first();
        $featuredCard = $featured ? $this->mapNewsCard($featured, $locale) : null;
        $cards = $items
            ->reject(fn ($item) => $featured && $item->id === $featured->id)
            ->map(fn (NewsItem $item) => $this->mapNewsCard($item, $locale))
            ->values();

        $heroImages = collect([$featuredCard['image'] ?? null])
            ->merge($cards->pluck('image'))
            ->filter()
            ->unique()
            ->take(3)
            ->values()
            ->all();

        if ($heroImages === []) {
            $heroImages = [asset('images/flagships/placeholder.svg')];
        }

        $link = NavigationLink::query()
            ->where('location', 'header')
            ->where('url', '/events')
            ->first() ?? new NavigationLink([
                'label' => 'Events',
                'page_meta' => [],
            ]);
        $pageData = $this->buildNavigationPageData($link);

        return view('pages.news', compact('featuredCard', 'cards', 'heroImages', 'link', 'pageData'));
    }

    public function newsDetail($slug = null)
    {
        if (empty($slug)) {
            return redirect()->route('news');
        }

        $locale = app()->getLocale();
        $item = NewsItem::with(['attachments','category'])
            ->where(function($q) use ($slug) {
                $q->where('slug', $slug);
                if (is_numeric($slug)) {
                    $q->orWhere('id', (int)$slug);
                }
            })
            ->visiblePublicly()
            ->first();

        if (!$item) {
            abort(404);
        }

        $image = $this->newsImageUrl($item->banner_path);
        $data = [
            'title' => $item->localizedTitle($locale),
            'category' => $item->category?->name ?? $item->category ?? ucfirst($item->type),
            'type' => $item->type,
            'date' => optional($item->published_at)->format('M d, Y'),
            'location' => $item->location,
            'image' => $image,
            'body' => $item->localizedBody($locale) ?? $item->localizedSummary($locale),
            'attachments' => $item->attachments->map(function($att){
                return [
                    'label' => $att->label ?: 'Download',
                    'url' => $att->file_url ?: ($att->file_path ? Storage::url($att->file_path) : null),
                ];
            })->filter(fn($a)=>!empty($a['url']))->values(),
        ];

        $relatedItems = NewsItem::with('category')
            ->visiblePublicly()
            ->whereKeyNot($item->id)
            ->when(
                $item->category_id,
                fn ($query) => $query->where('category_id', $item->category_id),
                fn ($query) => $query->where('type', $item->type)
            )
            ->orderByDesc('published_at')
            ->limit(6)
            ->get();

        if ($relatedItems->count() < 6) {
            $relatedItems = $relatedItems->concat(
                NewsItem::with('category')
                    ->visiblePublicly()
                    ->whereKeyNot($item->id)
                    ->whereNotIn('id', $relatedItems->pluck('id'))
                    ->orderByDesc('published_at')
                    ->limit(6 - $relatedItems->count())
                    ->get()
            );
        }

        $relatedNews = $relatedItems
            ->map(fn (NewsItem $related) => $this->mapNewsCard($related, $locale))
            ->values();

        return view('pages.news-detail', compact('data', 'relatedNews'));
    }

    public function knowledgeBase()
    {
        $link = NavigationLink::query()
            ->where('location', 'header')
            ->where('url', '/knowledge-base')
            ->first() ?? new NavigationLink([
                'label' => 'Knowledge Base',
                'page_meta' => [],
            ]);

        $pageData = $this->buildNavigationPageData($link);
        $categories = KnowledgeCategory::query()
            ->with(['documents' => fn ($query) => $query->where('status', 'published')->latest()])
            ->get()
            ->filter(fn ($category) => $category->documents->isNotEmpty())
            ->values();
        $latestDocuments = KnowledgeDocument::query()
            ->with('category')
            ->where('status', 'published')
            ->latest()
            ->take(6)
            ->get();

        return view('pages.knowledge-base', compact('link', 'pageData', 'categories', 'latestDocuments'));
    }

    public function projects()
    {
        return $this->renderProjectsPage();
    }

    public function flagshipProjects()
    {
        return $this->renderProjectsPage();
    }

    protected function renderProjectsPage()
    {
        $placeholderImages = [
            asset('images/flagships/placeholder.svg'),
            asset('images/flagships/placeholder.svg'),
            asset('images/flagships/placeholder.svg'),
        ];
        $pageMeta = \App\Models\NavigationLink::where('url', '/projects')->value('page_meta') ?? [];
        $components = collect($pageMeta['components'] ?? []);
        $flagshipComp = $components->firstWhere('type', 'flagship_page');

        $defaultFlagships = [
            ['title'=>'FELLOW MEDIA PROJECTS', 'subtitle'=>'Approved stories, multimedia pieces, and public outputs', 'image_url'=>'' . asset('images/flagships/au6.jpg') . '', 'text'=>'Feature major fellow-led media work, editorial packages, and approved public reporting here.', 'link'=>url('/projects')],
            ['title'=>'COHORT COLLABORATION', 'subtitle'=>"Cross-cohort initiatives and public campaigns", 'image_url'=>'' . asset('images/flagships/au7.jpg') . '', 'text'=>'Showcase collaborative reporting, shared campaigns, and team-based storytelling outputs.', 'link'=>url('/cohorts')],
            ['title'=>'PROGRAMME SHOWCASE', 'subtitle'=>'Priority work across the fellowship', 'image_url'=>'' . asset('images/flagships/au.jpeg') . '', 'text'=>"Use this section to present current AUMF priorities, public initiatives, and standout work.", 'link'=>url('/news')],
        ];

        $items = $flagshipComp['items'] ?? $pageMeta['flagship_items'] ?? $defaultFlagships;

        // Fallback to FlagshipProject model if component/items missing
        if (empty($items)) {
            $models = \App\Models\FlagshipProject::select('title','summary')->limit(9)->get();
            if ($models->count()) {
                $items = $models->map(function($m, $i) use ($placeholderImages) {
                    return [
                        'title' => $m->title,
                        'subtitle' => '',
                        'text' => $m->summary,
                        'link' => '#',
                        'image_url' => $placeholderImages[$i % count($placeholderImages)],
                    ];
                })->toArray();
            }
        }

        // Ensure every item has an image
        foreach ($items as $k => $item) {
            if (empty($item['image_url'])) {
                $items[$k]['image_url'] = $placeholderImages[$k % count($placeholderImages)];
            }
            // ensure public/relative URLs resolve
            if (isset($items[$k]['image_url']) && str_starts_with($items[$k]['image_url'], 'storage/')) {
                $items[$k]['image_url'] = asset($items[$k]['image_url']);
            }
        }

        $heroImages = [];
        if (!empty($flagshipComp['hero_image'])) {
            $heroImages[] = str_starts_with($flagshipComp['hero_image'], 'storage/') ? asset($flagshipComp['hero_image']) : $flagshipComp['hero_image'];
        }
        foreach ($items as $it) {
            if (!empty($it['image_url'])) {
                $heroImages[] = $it['image_url'];
            }
        }
        if (empty($heroImages)) {
            $heroImages[] = '' . asset('images/flagships/au6.jpg') . '';
        }

        $flagshipData = [
            'hero' => [
                'label' => 'AUMF Projects',
                'title' => $flagshipComp['title'] ?? 'AUMF Projects',
                'subtitle' => $flagshipComp['subtitle'] ?? 'Feature fellowship projects, collaborative outputs, and standout public work.',
                'images' => $heroImages,
            ],
            'sidebar' => [],
            'sections' => collect($items)->map(function ($item, $i) {
                $slug = \Illuminate\Support\Str::slug($item['title'] ?? 'flagship-'.$i);
                $paragraphs = $item['paragraphs'] ?? [$item['text'] ?? ''];
                if (is_string($paragraphs)) {
                    $paragraphs = [$paragraphs];
                }
                $paragraphs = collect($paragraphs)->filter(fn($p)=>trim((string)$p)!=='')->values()->all();
                if (empty($paragraphs) && !empty($item['text'])) {
                    $paragraphs = [$item['text']];
                }
                $tags = $item['tags'] ?? [];
                if (is_string($tags)) {
                    $tags = collect(explode(',', $tags))->map(fn($t)=>trim($t))->filter()->values()->all();
                }
                return [
                    'id' => $slug,
                    'title' => $item['title'] ?? '',
                    'intro' => $item['subtitle'] ?? '',
                    'paragraphs' => $paragraphs,
                    'image_url' => $item['image_url'] ?? '',
                    'link' => $item['link'] ?? '#',
                    'tags' => $tags,
                ];
            })->values()->all(),
        ];
        $flagshipData['sidebar'] = collect($flagshipData['sections'])->map(fn($s)=>['id'=>$s['id'],'label'=>$s['title']])->values()->all();

        return view('pages.flagship-projects', compact('flagshipData', 'pageMeta'));
    }

    public function continentalFrameworks()
    {
        $link = NavigationLink::query()
            ->where('location', 'header')
            ->where('url', '/continental-frameworks')
            ->first() ?? new NavigationLink([
                'label' => 'Continental Frameworks',
                'page_meta' => [],
            ]);

        $pageData = $this->buildNavigationPageData($link);

        return view('pages.navigation-page', compact('link', 'pageData'));
    }

    public function navigationPage(Request $request)
    {
        $path = $this->normalizeInternalPath('/' . ltrim($request->path(), '/'));
        $link = $this->resolveDynamicPageLink($path);

        if (! $link) {
            abort(404);
        }

        $pageData = $this->buildNavigationPageData($link);

        return view('pages.navigation-page', compact('link', 'pageData'));
    }

    protected function resolveDynamicPageLink(string $path): NavigationLink|FooterLink|null
    {
        return $this->resolveDynamicNavigationLink($path) ?? $this->resolveDynamicFooterLink($path);
    }

    protected function resolveDynamicNavigationLink(string $path): ?NavigationLink
    {
        $locale = app()->getLocale();
        $defaultLocale = config('app.locale', 'en');
        $candidates = array_values(array_unique([
            $path,
            $path === '/' ? '/' : rtrim($path, '/'),
            $path === '/' ? '/' : rtrim($path, '/') . '/',
        ]));

        return NavigationLink::query()
            ->with('parent')
            ->where('is_active', true)
            ->where('location', 'header')
            ->whereIn('url', $candidates)
            ->where('url', '!=', '#')
            ->where(function ($query) use ($locale, $defaultLocale) {
                $query->where('locale', $locale);

                if ($defaultLocale !== $locale) {
                    $query->orWhere('locale', $defaultLocale);
                }
            })
            ->orderByRaw('CASE WHEN locale = ? THEN 0 ELSE 1 END', [$locale])
            ->orderByRaw('CASE WHEN parent_id IS NULL THEN 0 ELSE 1 END')
            ->orderBy('position')
            ->first();
    }

    protected function resolveDynamicFooterLink(string $path): ?FooterLink
    {
        $locale = app()->getLocale();
        $defaultLocale = config('app.locale', 'en');
        $candidates = array_values(array_unique([
            $path,
            $path === '/' ? '/' : rtrim($path, '/'),
            $path === '/' ? '/' : rtrim($path, '/') . '/',
        ]));

        return FooterLink::query()
            ->where('is_active', true)
            ->whereIn('url', $candidates)
            ->where('url', '!=', '#')
            ->where(function ($query) use ($locale, $defaultLocale) {
                $query->where('locale', $locale);

                if ($defaultLocale !== $locale) {
                    $query->orWhere('locale', $defaultLocale);
                }
            })
            ->orderByRaw('CASE WHEN locale = ? THEN 0 ELSE 1 END', [$locale])
            ->orderBy('position')
            ->first();
    }

    public function buildNavigationPageData(NavigationLink|FooterLink $link): array
    {
        $pageMeta = $link->page_meta ?? [];
        $pageType = (string) ($pageMeta['page_type'] ?? ($link instanceof NavigationLink && $link->parent ? 'programme' : 'information'));
        $components = collect($pageMeta['components'] ?? []);
        $aboutComponent = $components->firstWhere('type', 'about_page');
        $timelineComponent = $components->firstWhere('type', 'timeline');
        $richTextComponents = $components->where('type', 'richtext')->values();
        $parentLabel = $link instanceof NavigationLink ? $link->parent?->label : null;

        $defaultImages = [
            asset('images/flagships/au1.jpg'),
            asset('images/flagships/au4.jpg'),
            asset('images/flagships/au5.jpg'),
        ];

        $heroImages = collect($aboutComponent['hero']['images'] ?? [])
            ->filter(fn ($image) => filled($image))
            ->values();

        if ($heroImages->isEmpty()) {
            $heroImages = collect($aboutComponent['sections'] ?? [])
                ->pluck('image_url')
                ->filter(fn ($image) => filled($image))
                ->values();
        }

        if ($heroImages->isEmpty()) {
            $heroImages = collect($defaultImages);
        }

        $usedIds = [];
        $contentBlocks = [];
        $bodyHtml = (string) ($pageMeta['body_html'] ?? '');

        if (trim(strip_tags($bodyHtml)) !== '') {
            $contentBlocks[] = [
                'type' => 'html',
                'id' => $this->uniqueBlockId('overview', $usedIds),
                'label' => 'Overview',
                'heading' => $pageMeta['body_heading'] ?? ($pageType === 'programme' ? 'Programme Overview' : $link->label),
                'body' => $bodyHtml,
            ];
        }

        foreach ($richTextComponents as $index => $component) {
            $heading = trim((string) ($component['heading'] ?? ''));
            $body = (string) ($component['body'] ?? '');

            if (trim(strip_tags($body)) === '') {
                continue;
            }

            $contentBlocks[] = [
                'type' => 'html',
                'id' => $this->uniqueBlockId($heading !== '' ? Str::slug($heading) : 'details-' . ($index + 1), $usedIds),
                'label' => $heading !== '' ? $heading : 'Details ' . ($index + 1),
                'heading' => $heading !== '' ? $heading : 'Details',
                'body' => $body,
            ];
        }

        foreach (collect($aboutComponent['sections'] ?? [])->values() as $index => $section) {
            $section = is_array($section) ? $section : [];
            $title = trim((string) ($section['title'] ?? 'Section ' . ($index + 1)));
            $sectionId = $this->uniqueBlockId($section['id'] ?? Str::slug($title), $usedIds);
            $paragraphs = collect($section['paragraphs'] ?? [])
                ->map(fn ($paragraph) => trim((string) $paragraph))
                ->filter()
                ->values()
                ->all();

            $contentBlocks[] = [
                'type' => 'section',
                'id' => $sectionId,
                'label' => $title,
                'section' => [
                    'id' => $sectionId,
                    'title' => $title,
                    'intro' => $section['intro'] ?? '',
                    'paragraphs' => $paragraphs,
                    'image_url' => $section['image_url'] ?? '',
                    'tags' => $section['tags'] ?? [],
                ],
            ];
        }

        if ($contentBlocks === []) {
            $contentBlocks[] = [
                'type' => 'html',
                'id' => $this->uniqueBlockId('overview', $usedIds),
                'label' => 'Overview',
                'heading' => $link->label,
                'body' => '<p>This page content will appear here once it has been updated from the admin CMS.</p>',
            ];
        }

        $timelineItems = collect($timelineComponent['items'] ?? ($aboutComponent['timeline'] ?? []))
            ->map(function ($item) {
                return [
                    'period' => $item['period'] ?? '',
                    'title' => $item['title'] ?? '',
                    'text' => $item['text'] ?? '',
                    'active' => ! empty($item['active']),
                ];
            })
            ->filter(fn ($item) => filled($item['period']) || filled($item['title']) || filled($item['text']))
            ->values()
            ->all();

        $ctaUrl = trim((string) ($pageMeta['cta_url'] ?? ''));
        $ctaHost = null;

        if (preg_match('/^https?:\/\//i', $ctaUrl)) {
            $ctaHost = preg_replace('/^www\./i', '', (string) parse_url($ctaUrl, PHP_URL_HOST));
        }

        $infoItems = collect($pageMeta['info_items'] ?? [])
            ->map(function ($item) {
                return [
                    'label' => trim((string) ($item['label'] ?? '')),
                    'value' => trim((string) ($item['value'] ?? '')),
                ];
            })
            ->filter(fn ($item) => $item['label'] !== '' && $item['value'] !== '')
            ->values()
            ->all();

        if ($infoItems === []) {
            if ($pageType === 'programme') {
                $infoItems = array_values(array_filter([
                    $parentLabel ? ['label' => 'Category', 'value' => $parentLabel] : null,
                    ['label' => 'Page Title', 'value' => $link->label],
                    ['label' => 'Hosted On', 'value' => 'AU Media Fellowship'],
                ]));
            } elseif ($link instanceof FooterLink) {
                $infoItems = [
                    ['label' => 'Footer Section', 'value' => ucfirst($link->section)],
                    ['label' => 'Page Title', 'value' => $link->label],
                    ['label' => 'Hosted On', 'value' => 'AU Media Fellowship'],
                ];
            }
        }

        $ctaEnabled = $ctaUrl !== '' && ($pageMeta['cta_label'] ?? '') !== '';
        $ctaTitle = $pageMeta['cta_title']
            ?? ($pageType === 'programme'
                ? 'Apply to ' . $link->label
                : ($pageType === 'contact'
                    ? 'Contact the AU Media Fellowship Team'
                    : 'Continue'));
        $ctaDescription = $pageMeta['cta_description']
            ?? ($pageType === 'programme'
                ? 'Review the official programme guidance on this page before continuing to the application step.'
                : ($pageType === 'contact'
                    ? 'Use the official action below to continue through the preferred contact or engagement channel.'
                    : 'Use the action below to continue to the next official step.'));
        $ctaNote = $pageMeta['cta_note']
            ?? ($pageType === 'programme'
                ? 'If the application is hosted on another platform, a short redirect notice will appear before you leave this site.'
                : ($ctaEnabled ? 'If the action opens on another platform, a short redirect notice will appear before you leave this site.' : ''));

        return [
            'page_type' => $pageType,
            'hero' => [
                'label' => $aboutComponent['hero']['label'] ?? ($pageMeta['hero_label'] ?? ($parentLabel ?? 'AU Media Fellowship')),
                'title' => ($pageMeta['hero_title'] ?? '') ?: ($aboutComponent['hero']['title'] ?? $link->label),
                'subtitle' => ($pageMeta['hero_subtitle'] ?? '') ?: ($aboutComponent['hero']['subtitle'] ?? 'Official AU Media Fellowship information page.'),
                'images' => $heroImages->all(),
            ],
            'sidebar' => collect($contentBlocks)->map(function ($block) {
                return [
                    'id' => $block['id'],
                    'label' => $block['label'],
                ];
            })->all(),
            'blocks' => $contentBlocks,
            'timeline' => [
                'title' => $timelineComponent['title'] ?? ($pageType === 'programme' ? 'Programme Journey' : 'Key Milestones'),
                'subtitle' => $timelineComponent['subtitle'] ?? ($pageType === 'programme' ? 'Key stages from call announcement to programme delivery' : 'Key reference points for this page'),
                'items' => $timelineItems,
            ],
            'cta' => [
                'enabled' => $ctaEnabled,
                'eyebrow' => $pageMeta['cta_eyebrow'] ?? ($pageType === 'programme' ? 'Applications' : 'Quick Action'),
                'title' => $ctaTitle,
                'description' => $ctaDescription,
                'label' => $pageMeta['cta_label'] ?? '',
                'url' => $ctaUrl,
                'host' => $ctaHost,
                'note' => $ctaNote,
                'show_placeholder' => $pageType === 'programme' && ! $ctaEnabled,
                'placeholder' => 'The application URL has not been configured yet.',
            ],
            'info_card' => [
                'eyebrow' => $pageMeta['info_card_eyebrow'] ?? ($pageType === 'programme' ? 'Programme Details' : 'Page Details'),
                'items' => $infoItems,
            ],
        ];
    }

    protected function mapNewsCard(NewsItem $item, string $locale): array
    {
        return [
            'title' => $item->localizedTitle($locale),
            'slug' => $item->slug,
            'summary' => Str::limit(strip_tags($item->localizedSummary($locale) ?: $item->localizedBody($locale)), 320),
            'type' => $item->type,
            'category' => $item->category?->name ?? $item->category ?? ucfirst($item->type),
            'date' => optional($item->published_at)->format('M d, Y'),
            'image' => $this->newsImageUrl($item->banner_path),
            'url' => route('news.detail', $item->slug ?: $item->id),
            'location' => $item->location,
            'starts_at' => optional($item->starts_at)->format('M d, Y'),
            'ends_at' => optional($item->ends_at)->format('M d, Y'),
        ];
    }

    protected function newsImageUrl(?string $bannerPath): string
    {
        if ($bannerPath && Storage::disk('public')->exists($bannerPath)) {
            return Storage::url($bannerPath);
        }

        return asset('images/flagships/placeholder.svg');
    }

    protected function uniqueBlockId(?string $candidate, array &$usedIds): string
    {
        $base = Str::slug((string) $candidate);
        $base = $base !== '' ? $base : 'section';
        $id = $base;
        $suffix = 2;

        while (in_array($id, $usedIds, true)) {
            $id = $base . '-' . $suffix;
            $suffix++;
        }

        $usedIds[] = $id;

        return $id;
    }

    protected function normalizeInternalPath(string $path): string
    {
        $normalized = '/' . ltrim($path, '/');

        if ($normalized !== '/') {
            $normalized = rtrim($normalized, '/');
        }

        return $normalized === '' ? '/' : $normalized;
    }
}
