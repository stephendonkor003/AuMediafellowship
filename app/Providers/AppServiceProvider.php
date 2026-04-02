<?php

namespace App\Providers;

use App\Models\User;
use App\Models\Setting;
use App\Models\NavigationLink;
use App\Models\FooterLink;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::before(function (User $user) {
            return $user->is_admin ? true : null;
        });

        Gate::define('manage-users', function (User $user) {
            return $user->canDo('manage-users');
        });

        Gate::define('view-all-departments', function (User $user) {
            return $user->canDo('view-all-departments');
        });

        if (Schema::hasTable('navigation_links') && Schema::hasTable('footer_links')) {
            $this->ensureFellowshipCmsDefaults();
        }

        // Share navigation / footer links with all public views (guard against missing tables during fresh installs)
        if (Schema::hasTable('navigation_links')) {
            $hasParentLinks = Schema::hasColumn('navigation_links', 'parent_id');

            view()->composer('partials.navigation', function ($view) use ($hasParentLinks) {
                $query = NavigationLink::query()
                    ->where('is_active', true)
                    ->where('locale', app()->getLocale())
                    ->where('location', 'header')
                    ->orderBy('position');

                if ($hasParentLinks) {
                    $query
                        ->whereNull('parent_id')
                        ->with(['children' => function ($childQuery) {
                            $childQuery
                                ->where('is_active', true)
                                ->where('locale', app()->getLocale())
                                ->where('location', 'header')
                                ->orderBy('position');
                        }]);
                }

                $view->with('navLinks', $query->get());
            });
        } else {
            view()->composer('partials.navigation', fn ($view) => $view->with('navLinks', collect()));
        }

        if (Schema::hasTable('footer_links')) {
            view()->composer('partials.footer', function ($view) {
                $footerLinks = FooterLink::query()
                    ->where('is_active', true)
                    ->where('locale', app()->getLocale())
                    ->orderBy('section')
                    ->orderBy('position')
                    ->get()
                    ->groupBy('section');

                $view->with('footerLinks', $footerLinks);
            });
        } else {
            view()->composer('partials.footer', fn ($view) => $view->with('footerLinks', collect()));
        }

        // Apply persisted settings to runtime config (app name, timezone, mail, security) only when the table exists
        $settings = collect();
        if (Schema::hasTable('settings')) {
            $settings = Setting::query()->pluck('value', 'key');

            $appName = env('APP_NAME') ?: ($settings['platform_name'] ?? null);
            if ($appName) {
                config(['app.name' => $appName]);
            }

            if ($settings->has('timezone')) {
                $tz = $settings['timezone'];
                config(['app.timezone' => $tz]);
                @date_default_timezone_set($tz);
            }

            $fromEmail = env('MAIL_FROM_ADDRESS') ?: ($settings['contact_email'] ?? null);
            if ($fromEmail) {
                config(['mail.from.address' => $fromEmail]);
            }

            $sessionTimeout = (int) ($settings['session_timeout'] ?? 300);
            config(['session.timeout' => max(60, $sessionTimeout)]);
            config([
                'auth.login_max_attempts' => (int) (env('LOGIN_MAX_ATTEMPTS') ?: ($settings['max_login_attempts'] ?? 5)),
                'auth.lockout_minutes' => (int) (env('LOGIN_LOCKOUT_MINUTES') ?: ($settings['lockout_minutes'] ?? 15)),
            ]);

            config([
                'mail.mailers.smtp.host' => env('MAIL_HOST') ?: ($settings['smtp_host'] ?? config('mail.mailers.smtp.host')),
                'mail.mailers.smtp.port' => env('MAIL_PORT') ?: ($settings['smtp_port'] ?? config('mail.mailers.smtp.port')),
                'mail.mailers.smtp.username' => env('MAIL_USERNAME') ?: ($settings['smtp_username'] ?? config('mail.mailers.smtp.username')),
                'mail.mailers.smtp.password' => env('MAIL_PASSWORD') ?: ($settings['smtp_password'] ?? config('mail.mailers.smtp.password')),
                'mail.mailers.smtp.encryption' => env('MAIL_ENCRYPTION') ?: (isset($settings['smtp_encryption']) && $settings['smtp_encryption'] !== 'None'
                    ? strtolower($settings['smtp_encryption'])
                    : null),
            ]);
        }
    }

    protected function ensureFellowshipCmsDefaults(): void
    {
        $locale = config('app.locale', 'en');
        $seedState = Schema::hasTable('settings')
            ? (array) Setting::getValue('fellowship_cms_seeded', [])
            : [];
        $seedVersion = (int) ($seedState['version'] ?? 0);
        $shouldRefresh = $seedVersion < 4;

        foreach ($this->cmsNavigationDefaults($locale) as $definition) {
            $link = NavigationLink::query()->firstOrNew(
                [
                    'url' => $definition['url'],
                    'location' => $definition['location'],
                    'locale' => $definition['locale'],
                    'parent_id' => null,
                ]
            );

            if (! $link->exists || $shouldRefresh) {
                $link->fill(collect($definition)->except('page_meta')->toArray());
            }

            if ((! $link->exists || $shouldRefresh || empty($link->page_meta)) && ! empty($definition['page_meta'])) {
                $link->page_meta = $definition['page_meta'];
            }

            $link->save();
        }

        foreach ($this->cmsFooterDefaults($locale) as $definition) {
            $link = FooterLink::query()->firstOrNew(
                [
                    'url' => $definition['url'],
                    'section' => $definition['section'],
                    'locale' => $definition['locale'],
                ]
            );

            if (! $link->exists || $shouldRefresh) {
                $link->fill(collect($definition)->except('page_meta')->toArray());
            }

            if ((! $link->exists || $shouldRefresh || empty($link->page_meta)) && ! empty($definition['page_meta'])) {
                $link->page_meta = $definition['page_meta'];
            }

            $link->save();
        }

        if ($shouldRefresh) {
            NavigationLink::query()
                ->where('location', 'header')
                ->where('locale', $locale)
                ->whereNull('parent_id')
                ->whereNotIn('url', collect($this->cmsNavigationDefaults($locale))->pluck('url'))
                ->update(['is_active' => false]);
        }

        if ($shouldRefresh && Schema::hasTable('settings')) {
            Setting::setValue('fellowship_cms_seeded', [
                'seeded' => true,
                'version' => 4,
                'at' => now()->toIso8601String(),
            ]);
        }
    }

    protected function cmsNavigationDefaults(string $locale): array
    {
        return [
            $this->cmsNav('Home', '/', 0, $locale, $this->cmsHomeMeta()),
            $this->cmsNav('About AUMF', '/about', 1, $locale, $this->cmsPageMeta('/about')),
            $this->cmsNav('Cohorts', '/cohorts', 2, $locale, $this->cmsPageMeta('/cohorts')),
            $this->cmsNav('News', '/news', 3, $locale, $this->cmsPageMeta('/news')),
            $this->cmsNav('Events', '/events', 4, $locale, $this->cmsPageMeta('/events')),
            $this->cmsNav('Projects', '/projects', 5, $locale, $this->cmsPageMeta('/projects')),
            $this->cmsNav('AUMF TV', '/aumf-tv', 6, $locale, $this->cmsPageMeta('/aumf-tv')),
        ];
    }

    protected function cmsFooterDefaults(string $locale): array
    {
        return [
            $this->cmsFooter('About the Fellowship', '/about', 'About', 0, $locale, $this->cmsPageMeta('/about')),
            $this->cmsFooter('Cohort Archive', '/cohorts', 'About', 1, $locale, $this->cmsPageMeta('/cohorts')),
            $this->cmsFooter('Public Fellows Directory', '/directory', 'About', 2, $locale, $this->cmsPageMeta('/directory')),
            $this->cmsFooter('Knowledge Base', '/knowledge-base', 'Resources', 0, $locale, $this->cmsPageMeta('/knowledge-base')),
            $this->cmsFooter('News', '/news', 'Resources', 1, $locale, $this->cmsPageMeta('/news')),
            $this->cmsFooter('Events', '/events', 'Resources', 2, $locale, $this->cmsPageMeta('/events')),
            $this->cmsFooter('Projects', '/projects', 'Resources', 3, $locale, $this->cmsPageMeta('/projects')),
            $this->cmsFooter('AUMF TV', '/aumf-tv', 'Resources', 4, $locale, $this->cmsPageMeta('/aumf-tv')),
            $this->cmsFooter('Fellows Portal', '/login', 'Workspace', 0, $locale, []),
            $this->cmsFooter('Reports & Work Plans', '/login', 'Workspace', 1, $locale, []),
            $this->cmsFooter('Calendar & Collaboration', '/login', 'Workspace', 2, $locale, []),
            $this->cmsFooter('Mentor Workspace', '/login', 'Workspace', 3, $locale, []),
            $this->cmsFooter('Twitter', 'https://twitter.com/_AfricanUnion', 'Social', 0, $locale, [], true),
            $this->cmsFooter('Facebook', 'https://www.facebook.com/AfricanUnionCommission', 'Social', 1, $locale, [], true),
            $this->cmsFooter('YouTube', 'https://www.youtube.com/AUCommission', 'Social', 2, $locale, [], true),
            $this->cmsFooter('LinkedIn', 'https://www.linkedin.com/company/african-union/', 'Social', 3, $locale, [], true),
        ];
    }

    protected function cmsPageMeta(string $path): array
    {
        return match ($path) {
            '/about' => $this->cmsStandardMeta('About AUMF', 'The African Union Media Fellowship platform for cohorts, stories, fellows, and programme delivery.', 'About AUMF', [
                $this->cmsSection('overview', 'What AUMF Is', 'AUMF is the African Union Media Fellowship platform for public visibility, cohort management, fellow profiles, and approved publishing.', 'images/flagships/au4.jpg'),
                $this->cmsSection('public-side', 'Public Platform', 'The public website brings together cohorts, news, events, fellow discovery, and approved media outputs in one searchable space.', 'images/flagships/au6.jpg'),
                $this->cmsSection('workspace', 'Fellows Workspace', 'The fellows portal supports profiles, monthly reports, projects, work plans, calendars, and collaboration inside one secure workspace.', 'images/flagships/au5.jpg'),
            ]),
            '/cohorts' => $this->cmsStandardMeta('AUMF Cohorts', 'Keep every AUMF cohort visible, organised, and easy to update from the CMS.', 'AUMF Cohorts', [
                $this->cmsSection('archive-purpose', 'Cohort Archive', 'Each cohort can carry its own dates, theme, fellows, public record, and approved work.', 'images/flagships/au5.jpg'),
                $this->cmsSection('admin-control', 'Editable From The CMS', 'Admins can update cohort content and structure without touching the templates.', 'images/flagships/au1.jpg'),
            ]),
            '/directory' => $this->cmsStandardMeta('Fellows Directory', 'A searchable public repository of fellows and their approved work.', 'Fellows Directory', [
                $this->cmsSection('directory-purpose', 'A Searchable Repository', 'Profiles, expertise, cohorts, and approved work stay connected.', 'images/flagships/au6.jpg'),
                $this->cmsSection('profile-control', 'Profile Control', 'Fellows can keep profiles current through the secure portal.', 'images/flagships/au7.jpg'),
            ]),
            '/news' => $this->cmsStandardMeta('AUMF News', 'Publish fellowship news, public updates, announcements, and approved stories.', 'AUMF News', [
                $this->cmsSection('newsroom', 'Editorial Publishing', 'Keep the fellowship public-facing with timely stories, announcements, interviews, and approved media outputs.', 'images/flagships/au5.jpg'),
                $this->cmsSection('news-visibility', 'Public Visibility', 'The news page gives AUMF an active editorial voice instead of a static programme site.', 'images/flagships/au4.jpg'),
            ]),
            '/events' => $this->cmsStandardMeta('AUMF Events', 'Publish showcases, calls, deadlines, webinars, and public fellowship events.', 'AUMF Events', [
                $this->cmsSection('event-stream', 'Event Publishing', 'Use this page for upcoming and recent events tied to the fellowship, its cohorts, and its public programme calendar.', 'images/flagships/au4.jpg'),
                $this->cmsSection('event-use', 'Managed From The CMS', 'Admins can keep the events page current through the same newsroom workflow used for public updates.', 'images/flagships/au5.jpg'),
            ]),
            '/aumf-tv' => $this->cmsStandardMeta('AUMF TV', 'A video-first and library-style media hub for fellowship videos, sessions, and digital reading.', 'AUMF TV', [
                $this->cmsSection('video-hub', 'Video Hub', 'AUMF TV can surface approved fellowship videos, interviews, sessions, explainers, and multimedia outputs in a streaming-style layout.', 'images/flagships/au7.jpg'),
                $this->cmsSection('reading-room', 'Reading Room', 'The same page can expose digital books, handbooks, and PDF resources in a browser-based reading experience.', 'images/flagships/au3.jpg'),
                $this->cmsSection('admin-control', 'Controlled From Existing Modules', 'Admins can manage the page through CMS structure, knowledge documents, and approved portfolio videos without touching templates.', 'images/flagships/au5.jpg'),
            ]),
            '/knowledge-base' => $this->cmsStandardMeta('Knowledge Base', 'Store and publish guides, templates, and reference documents.', 'Knowledge Base', [
                $this->cmsSection('library', 'Resource Library', 'Organise public guidance, templates, and programme documents by category.', 'images/flagships/au3.jpg'),
                $this->cmsSection('governance', 'Document Governance', 'Only published material is surfaced publicly while draft content stays internal.', 'images/flagships/au1.jpg'),
            ]),
            '/performance' => $this->cmsStandardMeta('Performance', 'Use the CMS for reporting context and public performance notes.', 'Performance', [
                $this->cmsSection('performance-overview', 'Performance Context', 'Publish reporting narratives without hardcoding the page.', 'images/flagships/au1.jpg'),
                $this->cmsSection('reporting', 'Reporting Approach', 'Keep the public narrative aligned with current programme delivery.', 'images/flagships/au5.jpg'),
            ]),
            '/continental-frameworks' => $this->cmsStandardMeta('Continental Frameworks', 'Use this page for contextual frameworks and policy references.', 'Continental Frameworks', [
                $this->cmsSection('context', 'Reference Context', 'Connect the fellowship to wider AU policy and communications priorities.', 'images/flagships/au4.jpg'),
                $this->cmsSection('practice', 'Link Frameworks To Practice', 'Explain how fellowship work supports wider institutional priorities.', 'images/flagships/au6.jpg'),
            ]),
            '/projects', '/flagship-projects' => [
                'page_type' => 'information',
                'hero_title' => 'AUMF Projects',
                'hero_subtitle' => 'Feature fellowship projects, collaborative outputs, and standout media work.',
                'components' => [[
                    'type' => 'flagship_page',
                    'title' => 'AUMF Projects',
                    'subtitle' => 'Use this page to feature current fellowship projects and standout work.',
                    'hero_image' => asset('images/flagships/au6.jpg'),
                    'items' => [
                        ['title' => 'Fellow Media Projects', 'subtitle' => 'Approved public work', 'text' => 'Highlight major fellow-led articles, documentaries, editorial packages, and multimedia outputs here.', 'image_url' => asset('images/flagships/au7.jpg'), 'link' => url('/news'), 'tags' => ['Media']],
                        ['title' => 'Cohort Collaboration', 'subtitle' => 'Cross-cohort initiatives', 'text' => 'Showcase collaborative assignments, campaigns, or shared reporting streams across the fellowship.', 'image_url' => asset('images/flagships/au4.jpg'), 'link' => url('/cohorts'), 'tags' => ['Cohorts']],
                    ],
                ]],
            ],
            default => [],
        };
    }

    protected function cmsHomeMeta(): array
    {
        return [
            'page_type' => 'home',
            'hero_title' => 'AU Media Fellowship Platform',
            'hero_subtitle' => 'The public website and secure fellows workspace for cohorts, stories, events, projects, and publishing.',
            'press_title' => 'Latest Bulletin',
            'aspirations_title' => 'Platform Modules',
            'flagship_title' => 'Featured Public Work',
            'components' => [
                ['type' => 'hero_slider', 'slides' => [
                    ['title' => 'Welcome To AUMF', 'subtitle' => 'The African Union Media Fellowship public platform and fellows workspace.', 'image_url' => asset('images/flagships/au1.jpg'), 'link_label' => 'About AUMF', 'link_url' => url('/about')],
                    ['title' => 'AUMF Cohorts', 'subtitle' => 'Explore previous and current fellowship cohorts.', 'image_url' => asset('images/flagships/au6.jpg'), 'link_label' => 'View Cohorts', 'link_url' => url('/cohorts')],
                    ['title' => 'Fellows Portal', 'subtitle' => 'Profiles, reports, projects, calendars, and collaboration in one portal.', 'image_url' => asset('images/flagships/au4.jpg'), 'link_label' => 'Open Portal', 'link_url' => url('/login')],
                    ['title' => 'AUMF News', 'subtitle' => 'Stories, public updates, fellowship announcements, and editorial outputs.', 'image_url' => asset('images/flagships/au7.jpg'), 'link_label' => 'Read News', 'link_url' => url('/news')],
                    ['title' => 'AUMF Events', 'subtitle' => 'Showcases, calls, deadlines, webinars, and public fellowship events.', 'image_url' => asset('images/flagships/au5.jpg'), 'link_label' => 'View Events', 'link_url' => url('/events')],
                    ['title' => 'AUMF Projects', 'subtitle' => 'Feature collaborative outputs and standout fellowship work.', 'image_url' => asset('images/flagships/au3.jpg'), 'link_label' => 'Open Projects', 'link_url' => url('/projects')],
                ]],
                ['type' => 'press', 'items' => [
                    ['title' => 'The AUMF platform now supports cohorts, fellows profiles, public publishing, events, and a complete fellows workspace in one experience.', 'date' => now()->format('Y-m-d'), 'link' => url('/news')],
                ]],
                ['type' => 'aspirations', 'cards' => [
                    ['title' => 'Fellows Directory', 'label' => 'Discovery', 'image_url' => asset('images/flagships/Aspiration1.png'), 'back_title' => 'Search fellows and cohorts', 'text' => 'Find fellows by cohort, expertise, country, and approved public work.', 'link' => url('/directory')],
                    ['title' => 'Cohort Archive', 'label' => 'Institutional Memory', 'image_url' => asset('images/flagships/Aspiration2.png'), 'back_title' => 'Track every cohort', 'text' => 'Keep previous and current fellowship cohorts visible through one archive.', 'link' => url('/cohorts')],
                    ['title' => 'Monthly Reports', 'label' => 'Accountability', 'image_url' => asset('images/flagships/Aspiration3.png'), 'back_title' => 'Structured reporting', 'text' => 'Fellows can submit month-by-month progress updates through the workspace.', 'link' => url('/portal/reports')],
                    ['title' => 'Projects', 'label' => 'Publishing', 'image_url' => asset('images/flagships/Aspiration4.png'), 'back_title' => 'Showcase work', 'text' => 'Fellows can submit projects and media outputs for admin approval and public visibility.', 'link' => url('/portal/projects')],
                    ['title' => 'Calendar', 'label' => 'Coordination', 'image_url' => asset('images/flagships/Aspiration5.png'), 'back_title' => 'Deadlines and meetings', 'text' => 'Track deadlines, meetings, and public programme activity in one place.', 'link' => url('/portal/calendar')],
                    ['title' => 'Community', 'label' => 'Collaboration', 'image_url' => asset('images/flagships/Aspiration6.png'), 'back_title' => 'Cohort collaboration', 'text' => 'Use the fellows portal to connect, share updates, and collaborate with your cohort.', 'link' => url('/portal/community')],
                ]],
                ['type' => 'flagships', 'items' => [
                    ['title' => 'FELLOWS DIRECTORY', 'subtitle' => 'Searchable profiles and alumni archive', 'text' => 'A structured public repository for fellows, cohorts, and approved outputs.', 'image_url' => asset('images/flagships/au6.jpg'), 'link' => url('/directory')],
                    ['title' => 'AUMF EVENTS', 'subtitle' => 'Public programme calendar', 'text' => 'Use events to keep showcases, deadlines, and public fellowship moments visible.', 'image_url' => asset('images/flagships/au4.jpg'), 'link' => url('/events')],
                    ['title' => 'AUMF PROJECTS', 'subtitle' => 'Public-facing fellowship work', 'text' => 'Feature collaborative outputs, standout reporting, and approved project work.', 'image_url' => asset('images/flagships/au5.jpg'), 'link' => url('/projects')],
                ]],
            ],
        ];
    }

    protected function cmsStandardMeta(string $title, string $subtitle, string $label, array $sections): array
    {
        return [
            'page_type' => 'information',
            'hero_title' => $title,
            'hero_subtitle' => $subtitle,
            'components' => [[
                'type' => 'about_page',
                'title' => $title,
                'hero' => ['label' => $label, 'title' => $title, 'subtitle' => $subtitle, 'images' => $this->cmsHeroImages()],
                'sections' => $sections,
            ]],
        ];
    }

    protected function cmsSection(string $id, string $title, string $text, string $image): array
    {
        return [
            'id' => $id,
            'title' => $title,
            'intro' => $text,
            'paragraphs' => [$text],
            'image_url' => asset($image),
        ];
    }

    protected function cmsNav(string $label, string $url, int $position, string $locale, array $pageMeta): array
    {
        return [
            'label' => $label,
            'url' => $url,
            'location' => 'header',
            'locale' => $locale,
            'position' => $position,
            'open_in_new_tab' => false,
            'is_active' => true,
            'page_meta' => $pageMeta,
        ];
    }

    protected function cmsFooter(string $label, string $url, string $section, int $position, string $locale, array $pageMeta, bool $newTab = false): array
    {
        return [
            'label' => $label,
            'url' => $url,
            'section' => $section,
            'locale' => $locale,
            'position' => $position,
            'open_in_new_tab' => $newTab,
            'is_active' => true,
            'page_meta' => $pageMeta,
        ];
    }

    protected function cmsHeroImages(): array
    {
        return [
            asset('images/flagships/au1.jpg'),
            asset('images/flagships/au4.jpg'),
            asset('images/flagships/au5.jpg'),
        ];
    }
}
