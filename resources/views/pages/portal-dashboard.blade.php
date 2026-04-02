@extends('layouts.portal')

@section('title', $portalPageTitle ?? 'Fellows Portal')

@section('content')
    <section class="portal-header">
        <div>
            <span class="portal-chip"><i class="fa-solid fa-satellite-dish"></i> AU Media Fellowship Workspace</span>
            <h1>{{ $portalPageTitle ?? 'Fellows Portal' }}</h1>
            <p>{{ $portalPageDescription ?? 'Manage your fellowship activity in one workspace.' }}</p>
        </div>
        <div class="portal-header-actions">
            @if($profile?->cohort)
                <span class="portal-chip"><i class="fa-solid fa-layer-group"></i> {{ $profile->cohort->name }}</span>
            @endif
            <a href="{{ route('directory') }}" class="portal-btn secondary">Public Directory</a>
        </div>
    </section>

    @if(session('status'))
        <div class="portal-alert">{{ session('status') }}</div>
    @endif

    @if($errors->any())
        <div class="portal-alert">{{ $errors->first() }}</div>
    @endif

    @if($setupIncomplete)
        <div class="portal-alert">
            The fellows module tables are not fully available yet. Run the new migrations before relying on live portal data.
        </div>
    @endif

    <section class="portal-kpis">
        <article class="portal-kpi"><strong>{{ $stats['submitted_reports'] }}</strong><span>Submitted reports</span></article>
        <article class="portal-kpi"><strong>{{ $stats['active_work_plans'] }}</strong><span>Active plans</span></article>
        <article class="portal-kpi"><strong>{{ $stats['upcoming_events'] }}</strong><span>Upcoming events</span></article>
        <article class="portal-kpi"><strong>{{ $stats['pending_portfolio'] }}</strong><span>Pending approvals</span></article>
    </section>

    <section class="portal-snapshot-grid">
        <article class="portal-summary-card">
            <span class="portal-card-kicker">Profile readiness</span>
            <h2>{{ $profileProgress['percentage'] }}% complete</h2>
            <p>Your public fellow profile powers the directory, your cohort identity, and your publishing presence.</p>
            <div class="portal-progress" aria-hidden="true">
                <span style="width: {{ $profileProgress['percentage'] }}%"></span>
            </div>
        </article>

        <article class="portal-summary-card">
            <span class="portal-card-kicker">Cohort status</span>
            <h2>{{ $workspacePulse['cohort_name'] ?: 'No cohort yet' }}</h2>
            <p>
                @if($workspacePulse['cohort_name'])
                    {{ $workspacePulse['cohort_members'] }} fellows in this cohort and {{ $workspacePulse['cohort_messages'] }} internal messages available in your shared space.
                @else
                    Select your cohort in the profile section to unlock shared visibility, cohort messaging, and shared calendar items.
                @endif
            </p>
        </article>

        <article class="portal-summary-card">
            <span class="portal-card-kicker">Publishing pipeline</span>
            <h2>{{ $submissionBreakdown['pending'] }} pending review</h2>
            <p>{{ $submissionBreakdown['approved'] }} approved and {{ $submissionBreakdown['rejected'] }} rejected submissions currently tracked in your workspace.</p>
        </article>
    </section>

    @if(($portalSection ?? 'dashboard') === 'dashboard')
        <section class="portal-grid">
            <article class="portal-panel">
                <h2>Workspace Overview</h2>
                <p class="section-copy">Your fellows portal combines identity, reporting, publishing, planning, and cohort coordination in one workspace.</p>
                <div class="portal-mini-grid">
                    <div class="portal-stat-tile">
                        <strong>{{ $profileProgress['completed'] }}/{{ $profileProgress['total'] }}</strong>
                        <span>Checklist done</span>
                    </div>
                    <div class="portal-stat-tile">
                        <strong>{{ $workspacePulse['shared_events'] }}</strong>
                        <span>Shared cohort events</span>
                    </div>
                    <div class="portal-stat-tile">
                        <strong>{{ $workspacePulse['private_events'] }}</strong>
                        <span>Private events</span>
                    </div>
                    <div class="portal-stat-tile">
                        <strong>{{ $workspacePulse['latest_report'] ?: 'None' }}</strong>
                        <span>Latest report</span>
                    </div>
                </div>
            </article>

            <article class="portal-panel">
                <h2>Quick Actions</h2>
                <p class="section-copy">Use the core tools below to keep your fellowship record current.</p>
                <div class="portal-button-row">
                    <a href="{{ route('portal.profile') }}" class="portal-btn primary">Update Profile</a>
                    <a href="{{ route('portal.reports') }}" class="portal-btn secondary">Open Reports</a>
                    <a href="{{ route('portal.projects') }}" class="portal-btn secondary">Open Projects</a>
                    <a href="{{ route('portal.calendar') }}" class="portal-btn secondary">Open Calendar</a>
                    <a href="{{ route('portal.community') }}" class="portal-btn secondary">Open Cohort Space</a>
                </div>
            </article>

            <article class="portal-panel">
                <h2>Recent Activity</h2>
                <p class="section-copy">A combined view of the latest changes across reports, projects, calendar, and cohort space.</p>
                <div class="portal-list">
                    @forelse($recentActivity as $activity)
                        <article class="portal-list-item">
                            <div class="portal-button-row">
                                <strong>{{ $activity['title'] }}</strong>
                                <span class="portal-status {{ $activity['status'] }}">{{ ucfirst($activity['status']) }}</span>
                            </div>
                            <div class="portal-meta">{{ $activity['type'] }} · {{ $activity['meta'] }}</div>
                        </article>
                    @empty
                        <article class="portal-list-item">No activity recorded yet.</article>
                    @endforelse
                </div>
            </article>

            <article class="portal-panel">
                <h2>Readiness Checklist</h2>
                <p class="section-copy">Complete the essentials to make your public profile and internal workspace fully usable.</p>
                <div class="portal-checklist">
                    @foreach($profileProgress['items'] as $item)
                        <div class="portal-check-item {{ $item['done'] ? 'done' : '' }}">
                            <i class="fa-solid {{ $item['done'] ? 'fa-circle-check' : 'fa-circle' }}"></i>
                            <span>{{ $item['label'] }}</span>
                        </div>
                    @endforeach
                </div>
            </article>

            <article class="portal-panel">
                <h2>Upcoming Calendar</h2>
                <p class="section-copy">The next items on your schedule and shared cohort timeline.</p>
                <div class="portal-list">
                    @forelse($calendarEvents->take(4) as $event)
                        <article class="portal-list-item">
                            <div class="portal-button-row">
                                <strong>{{ $event->title }}</strong>
                                <span class="portal-status {{ $event->visibility }}">{{ ucfirst($event->visibility) }}</span>
                            </div>
                            <div class="portal-meta">{{ $event->starts_at?->format('M d, Y H:i') }} · {{ ucfirst($event->type) }}</div>
                        </article>
                    @empty
                        <article class="portal-list-item">No calendar items yet.</article>
                    @endforelse
                </div>
                @if($workspacePulse['next_deadline'])
                    <div class="portal-helper">
                        Next deadline: <strong>{{ $workspacePulse['next_deadline']->title }}</strong> on {{ $workspacePulse['next_deadline']->starts_at?->format('M d, Y H:i') }}.
                    </div>
                @endif
            </article>

            <article class="portal-panel">
                <h2>Publishing Pipeline</h2>
                <p class="section-copy">Track the approval flow for your public-facing work.</p>
                <div class="portal-mini-grid">
                    <div class="portal-stat-tile">
                        <strong>{{ $submissionBreakdown['pending'] }}</strong>
                        <span>Pending</span>
                    </div>
                    <div class="portal-stat-tile">
                        <strong>{{ $submissionBreakdown['approved'] }}</strong>
                        <span>Approved</span>
                    </div>
                    <div class="portal-stat-tile">
                        <strong>{{ $submissionBreakdown['rejected'] }}</strong>
                        <span>Rejected</span>
                    </div>
                </div>
                <div class="portal-list">
                    @forelse($portfolioItems->take(4) as $item)
                        <article class="portal-list-item">
                            <div class="portal-button-row">
                                <strong>{{ $item->title }}</strong>
                                <span class="portal-status {{ $item->status }}">{{ ucfirst($item->status) }}</span>
                            </div>
                            <div class="portal-meta">{{ ucfirst($item->type) }} · {{ $item->created_at?->format('M d, Y') }}</div>
                        </article>
                    @empty
                        <article class="portal-list-item">No project submissions yet.</article>
                    @endforelse
                </div>
            </article>

            <article class="portal-panel span-12">
                <h2>Cohort Space</h2>
                <p class="section-copy">Latest internal notes from your cohort.</p>
                <div class="portal-message-list">
                    @forelse($messages->take(6) as $message)
                        <article class="portal-message">
                            <strong>{{ $message->user?->name ?? 'Fellow' }}</strong>
                            <div class="portal-meta">{{ $message->created_at?->diffForHumans() }}</div>
                            <p>{{ $message->body }}</p>
                        </article>
                    @empty
                        <article class="portal-message">No messages yet. Once a cohort is selected, this becomes your internal collaboration space.</article>
                    @endforelse
                </div>
            </article>
        </section>
    @endif

    @if(($portalSection ?? '') === 'profile')
        @php
            $featuredLinksValue = old(
                'featured_links',
                collect($profile?->featured_links ?? [])
                    ->map(fn ($link) => trim(($link['label'] ?? 'Link') . ' | ' . ($link['url'] ?? '')))
                    ->implode("\n")
            );
        @endphp

        <section class="portal-grid">
            <article class="portal-panel">
                <h2>Profile Readiness</h2>
                <p class="section-copy">This checklist reflects how complete your public fellow profile currently is.</p>
                <div class="portal-progress" aria-hidden="true">
                    <span style="width: {{ $profileProgress['percentage'] }}%"></span>
                </div>
                <div class="portal-checklist">
                    @foreach($profileProgress['items'] as $item)
                        <div class="portal-check-item {{ $item['done'] ? 'done' : '' }}">
                            <i class="fa-solid {{ $item['done'] ? 'fa-circle-check' : 'fa-circle' }}"></i>
                            <span>{{ $item['label'] }}</span>
                        </div>
                    @endforeach
                </div>
            </article>

            <article class="portal-panel">
                <h2>Directory Visibility</h2>
                <p class="section-copy">Your profile can appear publicly in the fellows directory once marked public and attached to the correct cohort.</p>
                <div class="portal-list">
                    <article class="portal-list-item">
                        <strong>Current public status</strong>
                        <div class="portal-meta">{{ ($profile?->is_public ?? false) ? 'Visible in the public directory' : 'Hidden from the public directory' }}</div>
                    </article>
                    <article class="portal-list-item">
                        <strong>Current cohort</strong>
                        <div class="portal-meta">{{ $workspacePulse['cohort_name'] ?: 'No cohort selected yet' }}</div>
                    </article>
                    <article class="portal-list-item">
                        <strong>Featured links</strong>
                        <div class="portal-meta">{{ collect($profile?->featured_links ?? [])->count() }} saved</div>
                    </article>
                </div>
            </article>

            <article class="portal-panel span-12">
                <h2>Profile & Public Visibility</h2>
                <p class="section-copy">Control how you appear in the public fellows directory and link yourself to the correct cohort.</p>
                <form method="POST" action="{{ route('portal.profile.update') }}" enctype="multipart/form-data" class="portal-form-grid">
                    @csrf
                    @method('PUT')
                    <div class="portal-form-grid two">
                        <label class="portal-label">
                            Public name
                            <input type="text" name="public_name" value="{{ old('public_name', $profile?->public_name ?? auth()->user()->name) }}" required>
                        </label>
                        <label class="portal-label">
                            Cohort
                            <select name="cohort_id">
                                <option value="">Select cohort</option>
                                @foreach($cohorts as $cohort)
                                    <option value="{{ $cohort->id }}" @selected((string) old('cohort_id', $profile?->cohort_id) === (string) $cohort->id)>{{ $cohort->name }}</option>
                                @endforeach
                            </select>
                        </label>
                    </div>
                    <div class="portal-form-grid two">
                        <label class="portal-label">Headline<input type="text" name="headline" value="{{ old('headline', $profile?->headline) }}"></label>
                        <label class="portal-label">Role title<input type="text" name="role_title" value="{{ old('role_title', $profile?->role_title) }}"></label>
                    </div>
                    <div class="portal-form-grid two">
                        <label class="portal-label">Country<input type="text" name="country" value="{{ old('country', $profile?->country) }}"></label>
                        <label class="portal-label">City<input type="text" name="city" value="{{ old('city', $profile?->city) }}"></label>
                    </div>
                    <label class="portal-label">Organization<input type="text" name="organization" value="{{ old('organization', $profile?->organization) }}"></label>
                    <label class="portal-label">Bio<textarea name="bio">{{ old('bio', $profile?->bio) }}</textarea></label>
                    <label class="portal-label">Expertise<input type="text" name="expertise" value="{{ old('expertise', collect($profile?->expertise ?? [])->implode(', ')) }}" placeholder="Feature writing, video, data journalism"></label>
                    <label class="portal-label">
                        Featured links
                        <textarea name="featured_links" placeholder="Portfolio | https://example.com&#10;Published Story | https://example.com/story">{{ $featuredLinksValue }}</textarea>
                        <span class="portal-helper">Use one link per line in the format `Label | URL`.</span>
                    </label>
                    <div class="portal-form-grid two">
                        <label class="portal-label">LinkedIn URL<input type="url" name="linkedin_url" value="{{ old('linkedin_url', $profile?->linkedin_url) }}"></label>
                        <label class="portal-label">X URL<input type="url" name="x_url" value="{{ old('x_url', $profile?->x_url) }}"></label>
                    </div>
                    <div class="portal-form-grid two">
                        <label class="portal-label">Website URL<input type="url" name="website_url" value="{{ old('website_url', $profile?->website_url) }}"></label>
                        <label class="portal-label">Avatar<input type="file" name="avatar" accept="image/*"></label>
                    </div>
                    <label class="portal-label">
                        Make profile public
                        <select name="is_public">
                            <option value="1" @selected(old('is_public', (int) ($profile?->is_public ?? false)) == 1)>Yes</option>
                            <option value="0" @selected(old('is_public', (int) ($profile?->is_public ?? false)) == 0)>No</option>
                        </select>
                    </label>
                    <div class="portal-button-row">
                        <button class="portal-btn primary" type="submit"><i class="fa-solid fa-save"></i> Save profile</button>
                    </div>
                </form>
            </article>
        </section>
    @endif

    @if(($portalSection ?? '') === 'reports')
        <section class="portal-grid">
            <article class="portal-panel">
                <h2>Reporting Snapshot</h2>
                <p class="section-copy">Keep a clean history of your monthly reporting and progress updates.</p>
                <div class="portal-mini-grid">
                    <div class="portal-stat-tile">
                        <strong>{{ $stats['submitted_reports'] }}</strong>
                        <span>Submitted reports</span>
                    </div>
                    <div class="portal-stat-tile">
                        <strong>{{ $workspacePulse['latest_report'] ?: 'None' }}</strong>
                        <span>Latest report period</span>
                    </div>
                </div>
            </article>

            <article class="portal-panel">
                <h2>Reporting Guidance</h2>
                <p class="section-copy">Use this section for concise monthly summaries, outcomes, blockers, and your next-step planning.</p>
            </article>

            <article class="portal-panel span-12">
                <h2>Monthly Reports</h2>
                <p class="section-copy">Submit structured monthly updates that stay tied to your fellowship timeline.</p>
                <form method="POST" action="{{ route('portal.reports.store') }}" class="portal-form-grid">
                    @csrf
                    <div class="portal-form-grid two">
                        <label class="portal-label">Report month<input type="month" name="report_month" required></label>
                        <label class="portal-label">Title<input type="text" name="title" placeholder="March reporting update" required></label>
                    </div>
                    <label class="portal-label">Summary<textarea name="summary"></textarea></label>
                    <label class="portal-label">Achievements<textarea name="achievements"></textarea></label>
                    <label class="portal-label">Blockers<textarea name="blockers"></textarea></label>
                    <label class="portal-label">Next steps<textarea name="next_steps"></textarea></label>
                    <div class="portal-button-row"><button class="portal-btn primary" type="submit">Submit report</button></div>
                </form>
            </article>

            <article class="portal-panel span-12">
                <h2>Report History</h2>
                <div class="portal-list">
                    @forelse($reports as $report)
                        <article class="portal-list-item">
                            <div class="portal-button-row">
                                <strong>{{ $report->title }}</strong>
                                <span class="portal-status {{ $report->status }}">{{ ucfirst($report->status) }}</span>
                            </div>
                            <div class="portal-meta">{{ optional($report->report_month)->format('F Y') }}</div>
                        </article>
                    @empty
                        <article class="portal-list-item">No monthly reports submitted yet.</article>
                    @endforelse
                </div>
            </article>
        </section>
    @endif

    @if(($portalSection ?? '') === 'projects')
        <section class="portal-grid">
            <article class="portal-panel">
                <h2>Submission Pipeline</h2>
                <p class="section-copy">Every public-facing work item moves through admin review before publication.</p>
                <div class="portal-mini-grid">
                    <div class="portal-stat-tile">
                        <strong>{{ $submissionBreakdown['pending'] }}</strong>
                        <span>Pending approval</span>
                    </div>
                    <div class="portal-stat-tile">
                        <strong>{{ $submissionBreakdown['approved'] }}</strong>
                        <span>Approved</span>
                    </div>
                    <div class="portal-stat-tile">
                        <strong>{{ $submissionBreakdown['rejected'] }}</strong>
                        <span>Rejected</span>
                    </div>
                </div>
            </article>

            <article class="portal-panel">
                <h2>Publishing Notes</h2>
                <p class="section-copy">Attach a clear summary, editorial context, and any supporting asset so admins can review faster.</p>
            </article>

            <article class="portal-panel span-12">
                <h2>Projects & Publishing</h2>
                <p class="section-copy">Submit stories, galleries, videos, reports, and project notes for admin approval.</p>
                <form method="POST" action="{{ route('portal.portfolio.store') }}" enctype="multipart/form-data" class="portal-form-grid">
                    @csrf
                    <div class="portal-form-grid two">
                        <label class="portal-label">Title<input type="text" name="title" required></label>
                        <label class="portal-label">
                            Type
                            <select name="type">
                                <option value="article">Article</option>
                                <option value="project">Project</option>
                                <option value="video">Video</option>
                                <option value="gallery">Gallery</option>
                                <option value="report">Report</option>
                            </select>
                        </label>
                    </div>
                    <label class="portal-label">Summary<textarea name="summary"></textarea></label>
                    <label class="portal-label">Body or editorial note<textarea name="body"></textarea></label>
                    <div class="portal-form-grid two">
                        <label class="portal-label">External URL<input type="url" name="external_url"></label>
                        <label class="portal-label">
                            Public after approval
                            <select name="is_public">
                                <option value="1">Yes</option>
                                <option value="0">No</option>
                            </select>
                        </label>
                    </div>
                    <div class="portal-form-grid two">
                        <label class="portal-label">Attach asset<input type="file" name="asset"></label>
                        <label class="portal-label">Thumbnail<input type="file" name="thumbnail" accept="image/*"></label>
                    </div>
                    <div class="portal-button-row"><button class="portal-btn primary" type="submit">Submit for approval</button></div>
                </form>
            </article>

            <article class="portal-panel span-12">
                <h2>Submitted Projects</h2>
                <div class="portal-list">
                    @forelse($portfolioItems as $item)
                        <article class="portal-list-item">
                            <div class="portal-button-row">
                                <strong>{{ $item->title }}</strong>
                                <span class="portal-status {{ $item->status }}">{{ ucfirst($item->status) }}</span>
                            </div>
                            <div class="portal-meta">{{ ucfirst($item->type) }} · {{ $item->created_at?->format('M d, Y') }}</div>
                        </article>
                    @empty
                        <article class="portal-list-item">No project submissions yet.</article>
                    @endforelse
                </div>
            </article>
        </section>
    @endif

    @if(($portalSection ?? '') === 'work-plans')
        <section class="portal-grid">
            <article class="portal-panel span-12">
                <h2>Work Plans</h2>
                <p class="section-copy">Document focus areas, deliverables, and support needs for your fellowship cycle.</p>
                <form method="POST" action="{{ route('portal.work-plans.store') }}" class="portal-form-grid">
                    @csrf
                    <div class="portal-form-grid two">
                        <label class="portal-label">Period label<input type="text" name="period_label" placeholder="Q2 2026" required></label>
                        <label class="portal-label">Focus area<input type="text" name="focus_area"></label>
                    </div>
                    <label class="portal-label">Goals<textarea name="goals"></textarea></label>
                    <label class="portal-label">Deliverables<textarea name="deliverables"></textarea></label>
                    <label class="portal-label">Support needed<textarea name="support_needed"></textarea></label>
                    <label class="portal-label">
                        Status
                        <select name="status">
                            <option value="draft">Draft</option>
                            <option value="active">Active</option>
                            <option value="completed">Completed</option>
                        </select>
                    </label>
                    <div class="portal-button-row"><button class="portal-btn primary" type="submit">Save work plan</button></div>
                </form>
            </article>

            <article class="portal-panel span-12">
                <h2>Saved Work Plans</h2>
                <div class="portal-list">
                    @forelse($workPlans as $plan)
                        <article class="portal-list-item">
                            <div class="portal-button-row">
                                <strong>{{ $plan->period_label }}</strong>
                                <span class="portal-status {{ $plan->status }}">{{ ucfirst($plan->status) }}</span>
                            </div>
                            <div class="portal-meta">{{ $plan->focus_area ?: 'No focus area provided' }}</div>
                        </article>
                    @empty
                        <article class="portal-list-item">No work plans saved yet.</article>
                    @endforelse
                </div>
            </article>
        </section>
    @endif

    @if(($portalSection ?? '') === 'calendar')
        <section class="portal-grid">
            <article class="portal-panel span-12">
                <h2>Calendar & Deadlines</h2>
                <p class="section-copy">Track your own deadlines and optionally expose shared cohort events.</p>
                <form method="POST" action="{{ route('portal.calendar.store') }}" class="portal-form-grid">
                    @csrf
                    <div class="portal-form-grid two">
                        <label class="portal-label">Event title<input type="text" name="title" required></label>
                        <label class="portal-label">
                            Type
                            <select name="type">
                                <option value="activity">Activity</option>
                                <option value="deadline">Deadline</option>
                                <option value="meeting">Meeting</option>
                                <option value="publish">Publish</option>
                            </select>
                        </label>
                    </div>
                    <div class="portal-form-grid two">
                        <label class="portal-label">Starts at<input type="datetime-local" name="starts_at" required></label>
                        <label class="portal-label">Ends at<input type="datetime-local" name="ends_at"></label>
                    </div>
                    <div class="portal-form-grid two">
                        <label class="portal-label">
                            Visibility
                            <select name="visibility">
                                <option value="private">Private</option>
                                <option value="cohort">Share with cohort</option>
                            </select>
                        </label>
                        <label class="portal-label">External URL<input type="url" name="external_url"></label>
                    </div>
                    <label class="portal-label">Description<textarea name="description"></textarea></label>
                    <div class="portal-button-row"><button class="portal-btn primary" type="submit">Add event</button></div>
                </form>
            </article>

            <article class="portal-panel span-12">
                <h2>Calendar Items</h2>
                <div class="portal-list">
                    @forelse($calendarEvents as $event)
                        <article class="portal-list-item">
                            <div class="portal-button-row">
                                <strong>{{ $event->title }}</strong>
                                <span class="portal-status {{ $event->visibility }}">{{ ucfirst($event->visibility) }}</span>
                            </div>
                            <div class="portal-meta">{{ $event->starts_at?->format('M d, Y H:i') }} · {{ ucfirst($event->type) }}</div>
                        </article>
                    @empty
                        <article class="portal-list-item">No calendar items yet.</article>
                    @endforelse
                </div>
            </article>
        </section>
    @endif

    @if(($portalSection ?? '') === 'community')
        <section class="portal-grid">
            <article class="portal-panel span-12">
                <h2>Cohort Space</h2>
                <p class="section-copy">Use this internal board to share updates and quick notes with your cohort.</p>
                <form method="POST" action="{{ route('portal.messages.store') }}" class="portal-form-grid">
                    @csrf
                    <label class="portal-label">
                        Post a cohort message
                        <textarea name="body" placeholder="Share a lead, deadline, collaboration note, or update for your cohort."></textarea>
                    </label>
                    <div class="portal-button-row"><button class="portal-btn primary" type="submit">Post message</button></div>
                </form>
            </article>

            <article class="portal-panel span-12">
                <h2>Internal Messages</h2>
                <div class="portal-message-list">
                    @forelse($messages as $message)
                        <article class="portal-message">
                            <strong>{{ $message->user?->name ?? 'Fellow' }}</strong>
                            <div class="portal-meta">{{ $message->created_at?->diffForHumans() }}</div>
                            <p>{{ $message->body }}</p>
                        </article>
                    @empty
                        <article class="portal-message">No messages yet. Once a cohort is selected, this space becomes your internal chat wall.</article>
                    @endforelse
                </div>
            </article>
        </section>
    @endif
@endsection
