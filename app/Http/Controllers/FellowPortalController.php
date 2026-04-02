<?php

namespace App\Http\Controllers;

use App\Models\Cohort;
use App\Models\CohortMessage;
use App\Models\FellowCalendarEvent;
use App\Models\FellowProfile;
use App\Models\FellowReport;
use App\Models\FellowWorkPlan;
use App\Models\PortfolioItem;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class FellowPortalController extends Controller
{
    public function dashboard(Request $request)
    {
        return $this->renderWorkspace($request, 'dashboard');
    }

    public function profile(Request $request)
    {
        return $this->renderWorkspace($request, 'profile');
    }

    public function reports(Request $request)
    {
        return $this->renderWorkspace($request, 'reports');
    }

    public function projects(Request $request)
    {
        return $this->renderWorkspace($request, 'projects');
    }

    public function workPlans(Request $request)
    {
        return $this->renderWorkspace($request, 'work-plans');
    }

    public function calendar(Request $request)
    {
        return $this->renderWorkspace($request, 'calendar');
    }

    public function community(Request $request)
    {
        return $this->renderWorkspace($request, 'community');
    }

    public function updateProfile(Request $request)
    {
        abort_unless($this->tablesReady(['fellow_profiles']), 500, 'Run migrations for the fellows module first.');

        $data = $request->validate([
            'cohort_id' => ['nullable', 'exists:cohorts,id'],
            'public_name' => ['required', 'string', 'max:255'],
            'headline' => ['nullable', 'string', 'max:255'],
            'country' => ['nullable', 'string', 'max:120'],
            'city' => ['nullable', 'string', 'max:120'],
            'organization' => ['nullable', 'string', 'max:255'],
            'role_title' => ['nullable', 'string', 'max:255'],
            'bio' => ['nullable', 'string'],
            'expertise' => ['nullable', 'string'],
            'featured_links' => ['nullable', 'string', 'max:4000'],
            'linkedin_url' => ['nullable', 'url', 'max:500'],
            'x_url' => ['nullable', 'url', 'max:500'],
            'website_url' => ['nullable', 'url', 'max:500'],
            'is_public' => ['nullable', 'boolean'],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096'],
        ]);

        $profile = $this->currentProfile($request->user()->id, create: true);
        $profile->fill($data);
        $profile->user_id = $request->user()->id;
        $profile->expertise = collect(explode(',', (string) ($data['expertise'] ?? '')))
            ->map(fn (string $item) => trim($item))
            ->filter()
            ->values()
            ->all();
        $profile->featured_links = $this->parseFeaturedLinks($data['featured_links'] ?? null);
        $profile->is_public = $request->boolean('is_public');

        if ($request->hasFile('avatar')) {
            if ($profile->avatar_path && Storage::disk('public')->exists($profile->avatar_path)) {
                Storage::disk('public')->delete($profile->avatar_path);
            }

            $profile->avatar_path = $request->file('avatar')->store('fellows/avatars', 'public');
        }

        $profile->save();

        return back()->with('status', 'Profile updated.');
    }

    public function storeReport(Request $request)
    {
        abort_unless($this->tablesReady(['fellow_reports']), 500, 'Run migrations for the fellows module first.');

        $data = $request->validate([
            'report_month' => ['required', 'date_format:Y-m'],
            'title' => ['required', 'string', 'max:255'],
            'summary' => ['nullable', 'string'],
            'achievements' => ['nullable', 'string'],
            'blockers' => ['nullable', 'string'],
            'next_steps' => ['nullable', 'string'],
        ]);

        $profile = $this->currentProfile($request->user()->id);

        FellowReport::updateOrCreate(
            [
                'user_id' => $request->user()->id,
                'report_month' => $data['report_month'] . '-01',
            ],
            [
                'cohort_id' => $profile?->cohort_id,
                'title' => $data['title'],
                'summary' => $data['summary'] ?? null,
                'achievements' => $data['achievements'] ?? null,
                'blockers' => $data['blockers'] ?? null,
                'next_steps' => $data['next_steps'] ?? null,
                'status' => 'submitted',
                'submitted_at' => now(),
            ]
        );

        return back()->with('status', 'Monthly report submitted.');
    }

    public function storeWorkPlan(Request $request)
    {
        abort_unless($this->tablesReady(['fellow_work_plans']), 500, 'Run migrations for the fellows module first.');

        $data = $request->validate([
            'period_label' => ['required', 'string', 'max:255'],
            'focus_area' => ['nullable', 'string', 'max:255'],
            'goals' => ['nullable', 'string'],
            'deliverables' => ['nullable', 'string'],
            'support_needed' => ['nullable', 'string'],
            'status' => ['required', 'in:draft,active,completed'],
        ]);

        $profile = $this->currentProfile($request->user()->id);

        FellowWorkPlan::create([
            'user_id' => $request->user()->id,
            'cohort_id' => $profile?->cohort_id,
            'period_label' => $data['period_label'],
            'focus_area' => $data['focus_area'] ?? null,
            'goals' => $data['goals'] ?? null,
            'deliverables' => $data['deliverables'] ?? null,
            'support_needed' => $data['support_needed'] ?? null,
            'status' => $data['status'],
        ]);

        return back()->with('status', 'Work plan saved.');
    }

    public function storeCalendarEvent(Request $request)
    {
        abort_unless($this->tablesReady(['fellow_calendar_events']), 500, 'Run migrations for the fellows module first.');

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:activity,deadline,meeting,publish'],
            'visibility' => ['required', 'in:private,cohort'],
            'description' => ['nullable', 'string'],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
            'external_url' => ['nullable', 'url', 'max:500'],
        ]);

        $profile = $this->currentProfile($request->user()->id);

        FellowCalendarEvent::create([
            'user_id' => $request->user()->id,
            'cohort_id' => $profile?->cohort_id,
            'title' => $data['title'],
            'type' => $data['type'],
            'visibility' => $data['visibility'],
            'description' => $data['description'] ?? null,
            'starts_at' => $data['starts_at'],
            'ends_at' => $data['ends_at'] ?? null,
            'external_url' => $data['external_url'] ?? null,
        ]);

        return back()->with('status', 'Calendar event added.');
    }

    public function storeMessage(Request $request)
    {
        abort_unless($this->tablesReady(['cohort_messages']), 500, 'Run migrations for the fellows module first.');

        $data = $request->validate([
            'body' => ['required', 'string', 'max:2000'],
        ]);

        $profile = $this->currentProfile($request->user()->id);
        abort_if(! $profile?->cohort_id, 422, 'Join a cohort before posting messages.');

        CohortMessage::create([
            'cohort_id' => $profile->cohort_id,
            'user_id' => $request->user()->id,
            'body' => $data['body'],
        ]);

        return back()->with('status', 'Message posted to your cohort space.');
    }

    public function storePortfolioItem(Request $request)
    {
        abort_unless($this->tablesReady(['portfolio_items', 'fellow_profiles']), 500, 'Run migrations for the fellows module first.');

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:article,project,video,gallery,report'],
            'summary' => ['nullable', 'string'],
            'body' => ['nullable', 'string'],
            'external_url' => ['nullable', 'url', 'max:500'],
            'is_public' => ['nullable', 'boolean'],
            'asset' => ['nullable', 'file', 'max:51200', 'mimes:jpg,jpeg,png,webp,gif,mp4,pdf,doc,docx,ppt,pptx,xls,xlsx,zip'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096'],
        ]);

        $profile = $this->currentProfile($request->user()->id, create: true);

        $item = new PortfolioItem([
            'user_id' => $request->user()->id,
            'fellow_profile_id' => $profile->id,
            'cohort_id' => $profile->cohort_id,
            'title' => $data['title'],
            'type' => $data['type'],
            'summary' => $data['summary'] ?? null,
            'body' => $data['body'] ?? null,
            'external_url' => $data['external_url'] ?? null,
            'is_public' => $request->boolean('is_public', true),
            'status' => 'pending',
        ]);

        if ($request->hasFile('asset')) {
            $file = $request->file('asset');
            $item->asset_path = $file->store('portfolio/assets', 'public');
            $item->asset_mime = $file->getMimeType();
            $item->asset_size = $file->getSize();
        }

        if ($request->hasFile('thumbnail')) {
            $item->thumbnail_path = $request->file('thumbnail')->store('portfolio/thumbnails', 'public');
        }

        $item->save();

        return back()->with('status', 'Portfolio item submitted for admin approval.');
    }

    protected function renderWorkspace(Request $request, string $section)
    {
        $user = $request->user();
        $profile = $this->currentProfile($user->id);
        $setupIncomplete = ! $this->tablesReady([
            'cohorts',
            'fellow_profiles',
            'fellow_reports',
            'fellow_work_plans',
            'fellow_calendar_events',
            'cohort_messages',
            'portfolio_items',
        ]);

        $cohorts = $this->tablesReady(['cohorts'])
            ? Cohort::query()->orderByDesc('year')->orderBy('name')->get()
            : collect();

        $reports = $this->tablesReady(['fellow_reports'])
            ? FellowReport::query()->where('user_id', $user->id)->latest('report_month')->latest()->take(10)->get()
            : collect();

        $workPlans = $this->tablesReady(['fellow_work_plans'])
            ? FellowWorkPlan::query()->where('user_id', $user->id)->latest()->take(10)->get()
            : collect();

        $calendarEvents = $this->calendarForDashboard($user->id, $profile?->cohort_id);
        $messages = $this->cohortMessages($profile?->cohort_id);

        $portfolioItems = $this->tablesReady(['portfolio_items'])
            ? PortfolioItem::query()->where('user_id', $user->id)->latest()->take(10)->get()
            : collect();
        $cohortRosterCount = $this->tablesReady(['fellow_profiles']) && $profile?->cohort_id
            ? FellowProfile::query()->where('cohort_id', $profile->cohort_id)->count()
            : 0;

        $stats = [
            'submitted_reports' => $reports->where('status', 'submitted')->count(),
            'active_work_plans' => $workPlans->where('status', 'active')->count(),
            'upcoming_events' => $calendarEvents->filter(fn ($event) => $event->starts_at >= now())->count(),
            'pending_portfolio' => $portfolioItems->where('status', 'pending')->count(),
        ];
        $profileProgress = $this->profileProgress($profile);
        $submissionBreakdown = [
            'approved' => $portfolioItems->where('status', 'approved')->count(),
            'pending' => $portfolioItems->where('status', 'pending')->count(),
            'rejected' => $portfolioItems->where('status', 'rejected')->count(),
        ];
        $workspacePulse = [
            'cohort_name' => $profile?->cohort?->name,
            'cohort_members' => $cohortRosterCount,
            'cohort_messages' => $messages->count(),
            'shared_events' => $calendarEvents->where('visibility', 'cohort')->count(),
            'private_events' => $calendarEvents->where('visibility', 'private')->count(),
            'latest_report' => $reports->first()?->report_month?->format('F Y'),
            'next_deadline' => $calendarEvents
                ->filter(fn ($event) => $event->starts_at >= now() && $event->type === 'deadline')
                ->sortBy('starts_at')
                ->first(),
        ];
        $recentActivity = collect()
            ->merge($reports->take(4)->map(fn (FellowReport $report) => [
                'title' => $report->title,
                'type' => 'Report',
                'status' => $report->status,
                'meta' => optional($report->report_month)->format('F Y'),
                'sort_ts' => optional($report->submitted_at ?: $report->updated_at)->timestamp ?? 0,
            ]))
            ->merge($portfolioItems->take(4)->map(fn (PortfolioItem $item) => [
                'title' => $item->title,
                'type' => 'Project',
                'status' => $item->status,
                'meta' => ucfirst($item->type),
                'sort_ts' => optional($item->updated_at ?: $item->created_at)->timestamp ?? 0,
            ]))
            ->merge($messages->take(4)->map(fn (CohortMessage $message) => [
                'title' => str($message->body)->limit(78)->toString(),
                'type' => 'Message',
                'status' => 'cohort',
                'meta' => $message->user?->name ?? 'Cohort Space',
                'sort_ts' => optional($message->created_at)->timestamp ?? 0,
            ]))
            ->merge($calendarEvents->take(4)->map(fn (FellowCalendarEvent $event) => [
                'title' => $event->title,
                'type' => 'Calendar',
                'status' => $event->visibility,
                'meta' => $event->starts_at?->format('M d, Y H:i'),
                'sort_ts' => optional($event->updated_at ?: $event->starts_at)->timestamp ?? 0,
            ]))
            ->sortByDesc('sort_ts')
            ->take(8)
            ->values();

        $pageMeta = match ($section) {
            'profile' => ['title' => 'My Profile', 'description' => 'Manage your public fellow profile, cohort assignment, links, and visibility settings.'],
            'reports' => ['title' => 'Monthly Reports', 'description' => 'Submit and review your structured month-by-month fellowship reporting.'],
            'projects' => ['title' => 'Projects', 'description' => 'Submit stories, galleries, videos, and project work for admin review and public publishing.'],
            'work-plans' => ['title' => 'Work Plans', 'description' => 'Track focus areas, goals, deliverables, and support needs across your fellowship cycle.'],
            'calendar' => ['title' => 'Calendar', 'description' => 'Manage deadlines, meetings, activities, and shared cohort scheduling.'],
            'community' => ['title' => 'Cohort Space', 'description' => 'Share quick updates, collaboration notes, and internal cohort communication.'],
            default => ['title' => 'Dashboard', 'description' => 'A 360-degree view of your fellowship activity, submissions, and upcoming work.'],
        };

        return view('pages.portal-dashboard', [
            'portalSection' => $section,
            'portalPageTitle' => $pageMeta['title'],
            'portalPageDescription' => $pageMeta['description'],
            'profile' => $profile,
            'cohorts' => $cohorts,
            'reports' => $reports,
            'workPlans' => $workPlans,
            'calendarEvents' => $calendarEvents,
            'messages' => $messages,
            'portfolioItems' => $portfolioItems,
            'stats' => $stats,
            'profileProgress' => $profileProgress,
            'submissionBreakdown' => $submissionBreakdown,
            'workspacePulse' => $workspacePulse,
            'recentActivity' => $recentActivity,
            'setupIncomplete' => $setupIncomplete,
        ]);
    }

    protected function currentProfile(int $userId, bool $create = false): ?FellowProfile
    {
        if (! $this->tablesReady(['fellow_profiles'])) {
            return null;
        }

        $query = FellowProfile::query()
            ->with('cohort')
            ->where('user_id', $userId);

        if ($create) {
            return $query->firstOrCreate(
                ['user_id' => $userId],
                ['public_name' => auth()->user()?->name, 'is_public' => false]
            );
        }

        return $query->first();
    }

    protected function calendarForDashboard(int $userId, ?int $cohortId): Collection
    {
        if (! $this->tablesReady(['fellow_calendar_events'])) {
            return collect();
        }

        return FellowCalendarEvent::query()
            ->where(function ($query) use ($userId, $cohortId) {
                $query->where('user_id', $userId);

                if ($cohortId) {
                    $query->orWhere(function ($cohortQuery) use ($cohortId) {
                        $cohortQuery->where('cohort_id', $cohortId)
                            ->where('visibility', 'cohort');
                    });
                }
            })
            ->orderBy('starts_at')
            ->take(10)
            ->get();
    }

    protected function cohortMessages(?int $cohortId): Collection
    {
        if (! $cohortId || ! $this->tablesReady(['cohort_messages'])) {
            return collect();
        }

        return CohortMessage::query()
            ->with('user')
            ->where('cohort_id', $cohortId)
            ->latest()
            ->take(12)
            ->get()
            ->reverse()
            ->values();
    }

    protected function tablesReady(array $tables): bool
    {
        foreach ($tables as $table) {
            if (! Schema::hasTable($table)) {
                return false;
            }
        }

        return true;
    }

    protected function profileProgress(?FellowProfile $profile): array
    {
        $items = [
            ['label' => 'Public name added', 'done' => filled($profile?->public_name)],
            ['label' => 'Cohort selected', 'done' => filled($profile?->cohort_id)],
            ['label' => 'Professional headline added', 'done' => filled($profile?->headline)],
            ['label' => 'Bio completed', 'done' => filled($profile?->bio)],
            ['label' => 'Expertise listed', 'done' => collect($profile?->expertise ?? [])->filter()->isNotEmpty()],
            ['label' => 'At least one public link added', 'done' => filled($profile?->website_url) || filled($profile?->linkedin_url) || filled($profile?->x_url)],
        ];

        $completed = collect($items)->where('done', true)->count();
        $total = count($items);

        return [
            'items' => $items,
            'completed' => $completed,
            'total' => $total,
            'percentage' => $total > 0 ? (int) round(($completed / $total) * 100) : 0,
        ];
    }

    protected function parseFeaturedLinks(?string $raw): array
    {
        return collect(preg_split('/\r\n|\r|\n/', (string) $raw))
            ->map(fn (string $line) => trim($line))
            ->filter()
            ->map(function (string $line, int $index) {
                [$label, $url] = array_pad(array_map('trim', explode('|', $line, 2)), 2, null);

                if ($url === null) {
                    $url = $label;
                    $label = null;
                }

                if (! $url || ! filter_var($url, FILTER_VALIDATE_URL)) {
                    return null;
                }

                $derivedLabel = $label ?: ucfirst((string) parse_url($url, PHP_URL_HOST) ?: ('Link ' . ($index + 1)));

                return [
                    'label' => $derivedLabel,
                    'url' => $url,
                ];
            })
            ->filter()
            ->take(8)
            ->values()
            ->all();
    }
}
