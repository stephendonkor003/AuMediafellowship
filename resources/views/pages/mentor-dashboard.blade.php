@extends('layouts.mentor')

@section('title', $mentorPageTitle ?? 'Mentor Portal')

@section('content')
    <section class="portal-header">
        <div>
            <span class="portal-chip"><i class="fa-solid fa-user-tie"></i> Mentor Workspace</span>
            <h1>{{ $mentorPageTitle ?? 'Mentor Portal' }}</h1>
            <p>{{ $mentorPageDescription ?? 'Supervise assigned fellows from one workspace.' }}</p>
        </div>
    </section>

    @if(session('status'))
        <div class="portal-alert">{{ session('status') }}</div>
    @endif

    @if($errors->any())
        <div class="portal-alert">{{ $errors->first() }}</div>
    @endif

    @if($setupIncomplete)
        <div class="portal-alert">Mentor module tables are not fully available yet. Run the latest migrations before using this workspace.</div>
    @endif

    <section class="portal-kpis">
        <article class="portal-kpi"><strong>{{ $stats['assigned_fellows'] }}</strong><span>Assigned fellows</span></article>
        <article class="portal-kpi"><strong>{{ $stats['submitted_reports'] }}</strong><span>Submitted reports</span></article>
        <article class="portal-kpi"><strong>{{ $stats['pending_projects'] }}</strong><span>Pending projects</span></article>
        <article class="portal-kpi"><strong>{{ $stats['mentor_notes'] }}</strong><span>Mentor notes</span></article>
    </section>

    @if(($mentorSection ?? 'dashboard') === 'dashboard')
        <section class="portal-grid">
            <article class="portal-panel">
                <h2>Supervision Snapshot</h2>
                <p class="section-copy">Review fellow activity across reporting, publishing, and scheduling from one mentor dashboard.</p>
                <div class="portal-mini-grid">
                    <div class="portal-stat-tile"><strong>{{ $stats['assigned_fellows'] }}</strong><span>Assigned fellows</span></div>
                    <div class="portal-stat-tile"><strong>{{ $stats['submitted_reports'] }}</strong><span>Recent reports</span></div>
                    <div class="portal-stat-tile"><strong>{{ $stats['pending_projects'] }}</strong><span>Pending projects</span></div>
                    <div class="portal-stat-tile"><strong>{{ $calendarEvents->filter(fn ($event) => $event->starts_at >= now())->count() }}</strong><span>Upcoming events</span></div>
                </div>
            </article>

            <article class="portal-panel">
                <h2>Quick Actions</h2>
                <p class="section-copy">Move between fellow supervision areas quickly.</p>
                <div class="portal-button-row">
                    <a href="{{ route('mentor.fellows') }}" class="portal-btn primary">View Fellows</a>
                    <a href="{{ route('mentor.reports') }}" class="portal-btn secondary">Open Reports</a>
                    <a href="{{ route('mentor.projects') }}" class="portal-btn secondary">Open Projects</a>
                    <a href="{{ route('mentor.notes') }}" class="portal-btn secondary">Write Note</a>
                </div>
            </article>

            <article class="portal-panel span-12">
                <h2>Assigned Fellows</h2>
                <div class="portal-list">
                    @forelse($assignedFellows->take(6) as $fellow)
                        <article class="portal-list-item">
                            <div class="portal-button-row">
                                <strong>{{ $fellow['name'] }}</strong>
                                <span class="portal-status active">{{ $fellow['cohort'] ?: 'No cohort' }}</span>
                            </div>
                            <div class="portal-meta">{{ $fellow['headline'] ?: 'No headline set' }}</div>
                        </article>
                    @empty
                        <article class="portal-list-item">No fellows assigned yet.</article>
                    @endforelse
                </div>
            </article>
        </section>
    @endif

    @if(($mentorSection ?? '') === 'fellows')
        <section class="portal-grid">
            @forelse($assignedFellows as $fellow)
                <article class="portal-panel">
                    <div class="portal-button-row">
                        <strong>{{ $fellow['name'] }}</strong>
                        <span class="portal-status active">{{ $fellow['cohort'] ?: 'No cohort' }}</span>
                    </div>
                    <p class="section-copy">{{ $fellow['headline'] ?: 'No public headline set.' }}</p>
                    <div class="portal-mini-grid">
                        <div class="portal-stat-tile"><strong>{{ $fellow['reports'] }}</strong><span>Reports</span></div>
                        <div class="portal-stat-tile"><strong>{{ $fellow['projects'] }}</strong><span>Projects</span></div>
                        <div class="portal-stat-tile"><strong>{{ $fellow['plans'] }}</strong><span>Work plans</span></div>
                        <div class="portal-stat-tile"><strong>{{ $fellow['upcoming_events'] }}</strong><span>Upcoming events</span></div>
                    </div>
                </article>
            @empty
                <article class="portal-panel span-12">No fellows assigned yet.</article>
            @endforelse
        </section>
    @endif

    @if(($mentorSection ?? '') === 'reports')
        <section class="portal-grid">
            <article class="portal-panel span-12">
                <h2>Assigned Fellow Reports</h2>
                <div class="portal-list">
                    @forelse($reports as $report)
                        <article class="portal-list-item">
                            <div class="portal-button-row">
                                <strong>{{ $report->title }}</strong>
                                <span class="portal-status {{ $report->status }}">{{ ucfirst($report->status) }}</span>
                            </div>
                            <div class="portal-meta">{{ $report->user?->name ?? 'Fellow' }} · {{ optional($report->report_month)->format('F Y') }}</div>
                        </article>
                    @empty
                        <article class="portal-list-item">No reports available yet.</article>
                    @endforelse
                </div>
            </article>
        </section>
    @endif

    @if(($mentorSection ?? '') === 'projects')
        <section class="portal-grid">
            <article class="portal-panel span-12">
                <h2>Assigned Fellow Projects</h2>
                <div class="portal-list">
                    @forelse($projects as $item)
                        <article class="portal-list-item">
                            <div class="portal-button-row">
                                <strong>{{ $item->title }}</strong>
                                <span class="portal-status {{ $item->status }}">{{ ucfirst($item->status) }}</span>
                            </div>
                            <div class="portal-meta">{{ $item->user?->name ?? 'Fellow' }} · {{ ucfirst($item->type) }}</div>
                        </article>
                    @empty
                        <article class="portal-list-item">No projects available yet.</article>
                    @endforelse
                </div>
            </article>
        </section>
    @endif

    @if(($mentorSection ?? '') === 'notes')
        <section class="portal-grid">
            <article class="portal-panel span-12">
                <h2>Add Mentor Note</h2>
                <form method="POST" action="{{ route('mentor.notes.store') }}" class="portal-form-grid">
                    @csrf
                    <div class="portal-form-grid two">
                        <label class="portal-label">
                            Assigned fellow
                            <select name="mentor_assignment_id" required>
                                <option value="">Select fellow</option>
                                @foreach($assignedFellows as $fellow)
                                    <option value="{{ $fellow['assignment']->id }}">{{ $fellow['name'] }}{{ $fellow['cohort'] ? ' · ' . $fellow['cohort'] : '' }}</option>
                                @endforeach
                            </select>
                        </label>
                        <label class="portal-label">
                            Related item type
                            <select name="related_type">
                                <option value="">General note</option>
                                <option value="report">Report</option>
                                <option value="project">Project</option>
                                <option value="work-plan">Work Plan</option>
                                <option value="calendar">Calendar</option>
                            </select>
                        </label>
                    </div>
                    <label class="portal-label">Subject<input type="text" name="subject"></label>
                    <label class="portal-label">Related item ID<input type="number" name="related_id"></label>
                    <label class="portal-label">Note<textarea name="body" required></textarea></label>
                    <div class="portal-button-row">
                        <button class="portal-btn primary" type="submit">Save note</button>
                    </div>
                </form>
            </article>

            <article class="portal-panel span-12">
                <h2>Mentor Notes</h2>
                <div class="portal-message-list">
                    @forelse($notes as $note)
                        <article class="portal-message">
                            <strong>{{ $note->fellow?->fellowProfile?->public_name ?: $note->fellow?->name ?: 'Fellow' }}</strong>
                            <div class="portal-meta">{{ $note->created_at?->diffForHumans() }} · {{ $note->subject ?: 'General note' }}</div>
                            <p>{{ $note->body }}</p>
                        </article>
                    @empty
                        <article class="portal-message">No mentor notes saved yet.</article>
                    @endforelse
                </div>
            </article>
        </section>
    @endif
@endsection
