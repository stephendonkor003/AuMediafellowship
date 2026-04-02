@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
    @php
        $controlLinks = [
            ['icon' => 'fa-solid fa-file-pen', 'title' => 'Pages CMS', 'text' => 'Edit the public AUMF pages and section copy.', 'route' => route('admin.public.pages')],
            ['icon' => 'fa-solid fa-sitemap', 'title' => 'Navigation & Footer', 'text' => 'Control menus, footer links, and visible page structure.', 'route' => route('admin.public.nav')],
            ['icon' => 'fa-solid fa-users-viewfinder', 'title' => 'Fellowship Workspace', 'text' => 'Manage cohorts, fellows, mentors, reports, and approvals.', 'route' => route('admin.fellowship')],
            ['icon' => 'fa-solid fa-newspaper', 'title' => 'News & Events', 'text' => 'Publish newsroom updates and programme events.', 'route' => route('admin.news')],
            ['icon' => 'fa-solid fa-book-open-reader', 'title' => 'Knowledge & AUMF TV', 'text' => 'Upload reading material and fuel the TV/library experience.', 'route' => route('admin.knowledge-base')],
            ['icon' => 'fa-solid fa-diagram-project', 'title' => 'Projects', 'text' => 'Maintain public projects and programme showcases.', 'route' => route('admin.flagship-projects')],
            ['icon' => 'fa-solid fa-users-gear', 'title' => 'Users & Roles', 'text' => 'Control admin, mentor, and fellow access across the platform.', 'route' => route('admin.users')],
            ['icon' => 'fa-solid fa-shield-halved', 'title' => 'Settings & Security', 'text' => 'Manage branding, 2FA, email, and platform configuration.', 'route' => route('admin.settings')],
        ];
    @endphp

    <div class="page-header-banner">
        <div class="page-header-text">
            <h1><i class="fa-solid fa-gauge-high"></i> Platform Pulse</h1>
            <p>360° view of fellows activity, public content, and platform usage.</p>
        </div>
        <div class="page-header-actions">
            <span class="muted small">{{ now()->format('l, F j, Y') }}</span>
        </div>
    </div>

    <div class="control-center-card">
        <div class="card-header">
            <h3><i class="fa-solid fa-sliders"></i> Control Center</h3>
        </div>
        <div class="control-center-grid">
            @foreach($controlLinks as $item)
                <a href="{{ $item['route'] }}" class="control-link-tile">
                    <span class="control-link-icon"><i class="{{ $item['icon'] }}"></i></span>
                    <strong>{{ $item['title'] }}</strong>
                    <span>{{ $item['text'] }}</span>
                </a>
            @endforeach
        </div>
    </div>

    <!-- KPI Cards -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon blue"><i class="fa-solid fa-eye"></i></div>
            <div class="stat-details"><span class="stat-number">{{ number_format($counts['visits']) }}</span><span class="stat-label">Visits</span></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon green"><i class="fa-solid fa-download"></i></div>
            <div class="stat-details"><span class="stat-number">{{ number_format($counts['downloads']) }}</span><span class="stat-label">Downloads</span></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon gold"><i class="fa-solid fa-clock"></i></div>
            <div class="stat-details">
                <span class="stat-number">{{ $counts['avg_time'] }}s</span>
                <span class="stat-label">Avg. Time on Page (seconds)</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon maroon"><i class="fa-solid fa-clipboard-question"></i></div>
            <div class="stat-details"><span class="stat-number">{{ number_format($counts['quiz']) }}</span><span class="stat-label">Quiz Submits</span></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon purple"><i class="fa-solid fa-envelope-open-text"></i></div>
            <div class="stat-details"><span class="stat-number">{{ number_format($counts['subscriptions']) }}</span><span class="stat-label">Subscriptions</span></div>
        </div>
    </div>

    <div class="dashboard-grid">
        <!-- Content Snapshot -->
        <div class="dash-card">
            <div class="card-header"><h3><i class="fa-solid fa-database"></i> Content Snapshot</h3></div>
            <div class="card-body">
                <div class="snapshot-row">
                    <span>News & Events</span><strong>{{ $counts['news'] }}</strong>
                </div>
                <div class="snapshot-row">
                    <span>Portfolio / Publications</span><strong>{{ $counts['publications'] }}</strong>
                </div>
                <div class="snapshot-row">
                    <span>Knowledge Documents</span><strong>{{ $counts['knowledge'] }}</strong>
                </div>
                <div class="snapshot-row">
                    <span>Country Reports</span><strong>{{ $counts['country_reports'] }}</strong>
                </div>
                <div class="snapshot-row">
                    <span>Regional Reports</span><strong>{{ $counts['regional_reports'] }}</strong>
                </div>
            </div>
        </div>

        <!-- Top Pages -->
        <div class="dash-card">
            <div class="card-header"><h3><i class="fa-solid fa-fire"></i> Top Pages</h3></div>
            <div class="card-body">
                <div class="top-pages-list">
                    @forelse($topPages as $idx => $p)
                        <div class="page-item">
                            <span class="page-rank">{{ $idx+1 }}</span>
                            <div class="page-info">
                                <span class="page-name">{{ $p->path }}</span>
                            </div>
                            <span class="page-views">{{ $p->hits }}</span>
                        </div>
                    @empty
                        <p class="muted">No pageviews yet.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Top Countries -->
        <div class="dash-card">
            <div class="card-header"><h3><i class="fa-solid fa-globe-africa"></i> Top Countries</h3></div>
            <div class="card-body">
                <table class="admin-table compact">
                    <thead><tr><th>Country</th><th>Hits</th></tr></thead>
                    <tbody>
                        @forelse($topCountries as $c)
                            <tr><td>{{ $c->country ?? 'N/A' }}</td><td>{{ $c->hits }}</td></tr>
                        @empty
                            <tr><td colspan="2" class="muted">No data yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Latest News -->
        <div class="dash-card">
            <div class="card-header"><h3><i class="fa-solid fa-newspaper"></i> Latest News</h3></div>
            <div class="card-body list-body">
                @forelse($latestNews as $news)
                    <div class="list-row">
                        <div>
                            <strong>{{ $news->title }}</strong>
                            <div class="muted small">{{ ucfirst($news->type) }} • {{ $news->created_at?->format('M d, Y') }}</div>
                        </div>
                        <a class="btn-outline-admin" href="{{ route('admin.news.edit', $news) }}">Edit</a>
                    </div>
                @empty
                    <p class="muted">No news yet.</p>
                @endforelse
            </div>
        </div>

        <!-- Latest Publications -->
        <div class="dash-card">
            <div class="card-header"><h3><i class="fa-solid fa-book"></i> Latest Publications</h3></div>
            <div class="card-body list-body">
                @forelse($latestPubs as $pub)
                    <div class="list-row">
                        <div>
                            <strong>{{ $pub->title }}</strong>
                            <div class="muted small">{{ $pub->year }} • {{ ucfirst($pub->type) }}</div>
                        </div>
                        <a class="btn-outline-admin" href="{{ route('admin.publications') }}">Manage</a>
                    </div>
                @empty
                    <p class="muted">No publications yet.</p>
                @endforelse
            </div>
        </div>

        <!-- Recent Downloads -->
        <div class="dash-card">
            <div class="card-header"><h3><i class="fa-solid fa-download"></i> Recent Downloads</h3></div>
            <div class="card-body list-body">
                @forelse($recentDownloads as $d)
                    <div class="list-row">
                        <div>
                            <strong>{{ $d->path ?? data_get($d->meta,'file') ?? '—' }}</strong>
                            <div class="muted small">{{ $d->country ?? 'N/A' }} • {{ $d->created_at?->diffForHumans() }}</div>
                        </div>
                    </div>
                @empty
                    <p class="muted">No downloads yet.</p>
                @endforelse
            </div>
        </div>

        <!-- Integrations -->
        <div class="dash-card">
            <div class="card-header"><h3><i class="fa-solid fa-plug"></i> Data Sources</h3></div>
            <div class="card-body list-body">
                @forelse($sources as $src)
                    <div class="list-row">
                        <div>
                            <strong>{{ $src->name }}</strong>
                            <div class="muted small">{{ strtoupper($src->type) }} • {{ $src->sync_frequency }}</div>
                        </div>
                        <span class="tag status {{ $src->status }}">{{ ucfirst($src->status) }}</span>
                    </div>
                @empty
                    <p class="muted">No external sources configured.</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection

@push('styles')
<style>
.muted.small { font-size:12px; color:#6b7280; }
.control-center-card { background:#fff; border:1px solid #e5e7eb; border-radius:18px; padding:16px; box-shadow:0 14px 32px rgba(15,23,42,0.06); margin-bottom:14px; }
.control-center-grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(210px,1fr)); gap:12px; }
.control-link-tile { display:grid; gap:10px; padding:16px; border-radius:16px; text-decoration:none; background:linear-gradient(180deg,#fff,#f8fafc); border:1px solid #e5e7eb; color:#0f172a; box-shadow:0 8px 20px rgba(15,23,42,0.04); transition:transform .2s ease, box-shadow .2s ease, border-color .2s ease; }
.control-link-tile:hover { transform:translateY(-3px); border-color:rgba(130,43,57,.25); box-shadow:0 14px 28px rgba(15,23,42,0.08); }
.control-link-tile strong { font-size:15px; }
.control-link-tile span:last-child { color:#64748b; line-height:1.55; font-size:13px; }
.control-link-icon { width:46px; height:46px; border-radius:14px; display:inline-flex; align-items:center; justify-content:center; background:linear-gradient(135deg,#822b39,#b85b67); color:#fff; box-shadow:0 10px 20px rgba(130,43,57,0.2); }
.stats-grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(170px,1fr)); gap:10px; margin-bottom:14px; }
.stat-card { background:#fff; border:1px solid #e5e7eb; border-radius:12px; padding:12px; display:flex; align-items:center; gap:10px; box-shadow:0 10px 24px rgba(15,23,42,0.06); }
.stat-icon { width:42px; height:42px; border-radius:10px; display:flex; align-items:center; justify-content:center; color:#fff; }
.stat-icon.blue { background:#2563eb; }
.stat-icon.green { background:#16a34a; }
.stat-icon.gold { background:#d97706; }
.stat-icon.maroon { background:#7f1d1d; }
.stat-icon.purple { background:#7c3aed; }
.stat-number { font-size:22px; font-weight:800; }
.stat-label { color:#6b7280; font-size:12px; }
.dashboard-grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(280px,1fr)); gap:12px; }
.dash-card { background:#fff; border:1px solid #e5e7eb; border-radius:12px; box-shadow:0 10px 24px rgba(0,0,0,0.05); padding:12px; display:flex; flex-direction:column; }
.card-header { display:flex; justify-content:space-between; align-items:center; margin-bottom:8px; }
.top-pages-list .page-item { display:flex; align-items:center; gap:10px; border-bottom:1px solid #e5e7eb; padding:8px 0; }
.page-rank { width:22px; height:22px; border-radius:50%; background:#f3f4f6; display:flex; align-items:center; justify-content:center; font-weight:700; }
.page-views { margin-left:auto; font-weight:700; }
.list-body .list-row { display:flex; justify-content:space-between; align-items:flex-start; border-bottom:1px solid #e5e7eb; padding:8px 0; gap:8px; }
.snapshot-row { display:flex; justify-content:space-between; padding:6px 0; border-bottom:1px solid #f1f5f9; }
.tag.status.active { color:#15803d; }
.tag.status.inactive { color:#6b7280; }
.tag.status.error { color:#b91c1c; }
</style>
@endpush
