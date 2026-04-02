<?php

namespace App\Http\Controllers;

use App\Models\KnowledgeDocument;
use App\Models\NavigationLink;
use App\Models\PortfolioItem;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class AumfTvController extends Controller
{
    public function index()
    {
        $link = NavigationLink::query()
            ->where('location', 'header')
            ->where('url', '/aumf-tv')
            ->first() ?? new NavigationLink([
                'label' => 'AUMF TV',
                'page_meta' => [],
            ]);

        $pageData = app(PublicController::class)->buildNavigationPageData($link);

        $videos = $this->videoItems();
        $books = $this->bookItems();

        return view('pages.aumf-tv', compact('link', 'pageData', 'videos', 'books'));
    }

    protected function videoItems(): array
    {
        if (Schema::hasTable('portfolio_items')) {
            $items = PortfolioItem::query()
                ->with(['fellowProfile', 'cohort', 'user'])
                ->visiblePublicly()
                ->where('type', 'video')
                ->latest('published_at')
                ->take(18)
                ->get()
                ->map(function (PortfolioItem $item) {
                    $videoUrl = $item->assetUrl() ?: $item->external_url;

                    return [
                        'title' => $item->title,
                        'summary' => $item->summary ?: 'Approved fellowship video.',
                        'thumbnail' => $item->thumbnailUrl() ?: asset('images/flagships/au7.jpg'),
                        'video_url' => $videoUrl,
                        'embed_url' => $this->videoEmbedUrl($videoUrl),
                        'cohort' => $item->cohort?->name ?: $item->fellowProfile?->cohort?->name,
                        'author' => $item->fellowProfile?->public_name ?: $item->user?->name,
                        'published_at' => optional($item->published_at ?: $item->created_at)->format('M d, Y'),
                        'sort_date' => optional($item->published_at ?: $item->created_at)->timestamp ?? 0,
                    ];
                })
                ->filter(fn (array $item) => filled($item['video_url']))
                ->values()
                ->all();

            if ($items !== []) {
                return $items;
            }
        }

        return [
            [
                'title' => 'AUMF Studio Session',
                'summary' => 'Fallback demo stream for the video hub until approved fellowship videos are added.',
                'thumbnail' => asset('images/flagships/au6.jpg'),
                'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                'embed_url' => 'https://www.youtube.com/embed/dQw4w9WgXcQ',
                'cohort' => 'Demo',
                'author' => 'AU Media Fellowship',
                'published_at' => now()->format('M d, Y'),
                'sort_date' => now()->timestamp,
            ],
        ];
    }

    protected function bookItems(): array
    {
        if (Schema::hasTable('knowledge_documents')) {
            $documents = KnowledgeDocument::query()
                ->with('category')
                ->where('status', 'published')
                ->latest()
                ->take(18)
                ->get()
                ->map(function (KnowledgeDocument $document) {
                    $fileUrl = $document->file_path ? asset('storage/' . ltrim($document->file_path, '/')) : $document->source_url;
                    $isPdf = Str::contains(strtolower((string) ($document->mime ?: $document->type ?: $fileUrl)), 'pdf');

                    return [
                        'title' => $document->title,
                        'summary' => $document->summary ?: 'Published reading material from the AU Media Fellowship platform.',
                        'category' => $document->category?->name ?: 'Reading Room',
                        'file_url' => $fileUrl,
                        'viewer_url' => $isPdf ? $fileUrl . '#toolbar=0&page=1' : $fileUrl,
                        'is_pdf' => $isPdf,
                        'published_at' => optional($document->created_at)->format('M d, Y'),
                        'sort_date' => optional($document->created_at)->timestamp ?? 0,
                    ];
                })
                ->filter(fn (array $item) => filled($item['file_url']))
                ->values()
                ->all();

            if ($documents !== []) {
                return $documents;
            }
        }

        return [
            [
                'title' => 'AUMF Handbook',
                'summary' => 'Fallback reading-room placeholder until published documents are added.',
                'category' => 'Reading Room',
                'file_url' => asset('images/flagships/placeholder.svg'),
                'viewer_url' => asset('images/flagships/placeholder.svg'),
                'is_pdf' => false,
                'published_at' => now()->format('M d, Y'),
                'sort_date' => now()->timestamp,
            ],
        ];
    }

    protected function videoEmbedUrl(?string $url): ?string
    {
        if (! $url) {
            return null;
        }

        if (Str::contains($url, ['youtube.com/watch?v=', 'youtu.be/'])) {
            preg_match('/(?:v=|youtu\.be\/)([^&?#]+)/', $url, $matches);

            return isset($matches[1]) ? 'https://www.youtube.com/embed/' . $matches[1] : $url;
        }

        return $url;
    }
}
