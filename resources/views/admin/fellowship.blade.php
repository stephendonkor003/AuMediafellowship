@extends('layouts.admin')

@section('title', 'AU Media Fellowship')
@section('page-title', 'AU Media Fellowship')

@section('content')
    <div class="page-header-banner">
        <div class="page-header-text">
            <h1><i class="fa-solid fa-users-viewfinder"></i> Fellowship Workspace</h1>
            <p>Manage cohorts, watch fellow activity, and approve public portfolio submissions.</p>
        </div>
    </div>

    @if(session('status'))
        <div class="alert success">
            <div class="alert-icon"><i class="fa-solid fa-check-circle"></i></div>
            <div class="alert-body">{{ session('status') }}</div>
        </div>
    @endif

    @if($setupIncomplete)
        <div class="alert error">
            <div class="alert-icon"><i class="fa-solid fa-circle-exclamation"></i></div>
            <div class="alert-body">The fellowship module tables are not fully migrated yet. Run the new migrations before using this workspace in production.</div>
        </div>
    @endif

    <div class="stats-grid">
        <div class="stat-card"><div class="stat-details"><span class="stat-number">{{ $stats['cohorts'] }}</span><span class="stat-label">Cohorts</span></div></div>
        <div class="stat-card"><div class="stat-details"><span class="stat-number">{{ $stats['fellows'] }}</span><span class="stat-label">Fellows</span></div></div>
        <div class="stat-card"><div class="stat-details"><span class="stat-number">{{ $stats['pending_portfolio'] }}</span><span class="stat-label">Pending Portfolio</span></div></div>
        <div class="stat-card"><div class="stat-details"><span class="stat-number">{{ $stats['reports'] }}</span><span class="stat-label">Reports This Month</span></div></div>
        <div class="stat-card"><div class="stat-details"><span class="stat-number">{{ $stats['mentor_assignments'] }}</span><span class="stat-label">Mentor Assignments</span></div></div>
    </div>

    <div class="dashboard-grid">
        <div class="dash-card">
            <div class="card-header"><h3><i class="fa-solid fa-layer-group"></i> Create Cohort</h3></div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.fellowship.cohorts.store') }}" style="display:grid; gap:10px;">
                    @csrf
                    <input class="settings-input" type="text" name="name" placeholder="Cohort 2026" required>
                    <div style="display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:10px;">
                        <input class="settings-input" type="number" name="year" placeholder="2026">
                        <select class="settings-select" name="status">
                            <option value="upcoming">Upcoming</option>
                            <option value="active">Active</option>
                            <option value="alumni">Alumni</option>
                        </select>
                    </div>
                    <input class="settings-input" type="text" name="theme" placeholder="Theme">
                    <input class="settings-input" type="text" name="location" placeholder="Location">
                    <input class="settings-input" type="url" name="hero_image_url" placeholder="Hero image URL">
                    <textarea class="settings-textarea" name="overview" rows="4" placeholder="Overview"></textarea>
                    <label><input type="checkbox" name="is_public" value="1" checked> Public cohort</label>
                    <button class="btn-primary-admin" type="submit">Create cohort</button>
                </form>
            </div>
        </div>

        <div class="dash-card">
            <div class="card-header"><h3><i class="fa-solid fa-layer-group"></i> Cohort List</h3></div>
            <div class="card-body list-body">
                @forelse($cohorts as $cohort)
                    <div class="list-row" style="display:block;">
                        <strong>{{ $cohort->name }}</strong>
                        <div class="muted small">{{ $cohort->year }} · {{ ucfirst($cohort->status) }} · {{ $cohort->fellow_profiles_count }} fellows · {{ $cohort->portfolio_items_count }} works</div>
                    </div>
                @empty
                    <p class="muted">No cohorts created yet.</p>
                @endforelse
            </div>
        </div>

        <div class="dash-card">
            <div class="card-header"><h3><i class="fa-solid fa-id-card"></i> Latest Fellows</h3></div>
            <div class="card-body list-body">
                @forelse($fellows as $fellow)
                    <div class="list-row">
                        <div>
                            <strong>{{ $fellow->public_name ?: $fellow->user?->name }}</strong>
                            <div class="muted small">{{ $fellow->cohort?->name ?? 'No cohort' }} · {{ $fellow->country ?? 'No country' }}</div>
                        </div>
                    </div>
                @empty
                    <p class="muted">No fellow profiles yet.</p>
                @endforelse
            </div>
        </div>

        <div class="dash-card">
            <div class="card-header"><h3><i class="fa-solid fa-file-lines"></i> Latest Reports</h3></div>
            <div class="card-body list-body">
                @forelse($latestReports as $report)
                    <div class="list-row">
                        <div>
                            <strong>{{ $report->title }}</strong>
                            <div class="muted small">{{ $report->user?->name ?? 'Fellow' }} · {{ optional($report->report_month)->format('F Y') }}</div>
                        </div>
                        <span class="status-badge {{ $report->status }}">{{ ucfirst($report->status) }}</span>
                    </div>
                @empty
                    <p class="muted">No reports yet.</p>
                @endforelse
            </div>
        </div>
    </div>

    <div class="dashboard-grid" style="margin-top:16px;">
        <div class="dash-card">
            <div class="card-header"><h3><i class="fa-solid fa-user-tie"></i> Assign Mentor</h3></div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.fellowship.mentor-assignments.store') }}" style="display:grid; gap:10px;">
                    @csrf
                    <select class="settings-select" name="mentor_user_id" required>
                        <option value="">Select mentor</option>
                        @foreach($mentors as $mentor)
                            <option value="{{ $mentor->id }}">{{ $mentor->name }} · {{ $mentor->email }}</option>
                        @endforeach
                    </select>
                    <select class="settings-select" name="fellow_user_id" required>
                        <option value="">Select fellow</option>
                        @foreach($assignableFellows as $fellowUser)
                            <option value="{{ $fellowUser->id }}">{{ $fellowUser->fellowProfile?->public_name ?: $fellowUser->name }}{{ $fellowUser->fellowProfile?->cohort ? ' · ' . $fellowUser->fellowProfile->cohort->name : '' }}</option>
                        @endforeach
                    </select>
                    <textarea class="settings-textarea" name="notes" rows="3" placeholder="Assignment notes"></textarea>
                    <button class="btn-primary-admin" type="submit">Save assignment</button>
                </form>
            </div>
        </div>

        <div class="dash-card">
            <div class="card-header"><h3><i class="fa-solid fa-user-tie"></i> Mentors</h3></div>
            <div class="card-body list-body">
                @forelse($mentors as $mentor)
                    <div class="list-row">
                        <div>
                            <strong>{{ $mentor->name }}</strong>
                            <div class="muted small">{{ $mentor->email }} · {{ $mentor->mentorAssignments->where('is_active', true)->count() }} active fellows</div>
                        </div>
                    </div>
                @empty
                    <p class="muted">No mentors created yet.</p>
                @endforelse
            </div>
        </div>
    </div>

    <div class="dash-card" style="margin-top:16px;">
        <div class="card-header"><h3><i class="fa-solid fa-photo-film"></i> Portfolio Approval Queue</h3></div>
        <div class="card-body">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Type</th>
                        <th>Fellow</th>
                        <th>Cohort</th>
                        <th>Submitted</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($approvalQueue as $item)
                        <tr>
                            <td>{{ $item->title }}</td>
                            <td>{{ ucfirst($item->type) }}</td>
                            <td>{{ $item->fellowProfile?->public_name ?: $item->user?->name }}</td>
                            <td>{{ $item->cohort?->name ?? 'No cohort' }}</td>
                            <td>{{ $item->created_at?->format('M d, Y') }}</td>
                            <td>
                                <div class="table-actions">
                                    <form method="POST" action="{{ route('admin.fellowship.portfolio.approve', $item) }}">
                                        @csrf
                                        <button class="action-icon-btn" title="Approve"><i class="fa-solid fa-check"></i></button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.fellowship.portfolio.reject', $item) }}">
                                        @csrf
                                        <button class="action-icon-btn danger" title="Reject"><i class="fa-solid fa-ban"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="muted">No pending portfolio items.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="dash-card" style="margin-top:16px;">
        <div class="card-header"><h3><i class="fa-solid fa-link"></i> Mentor Assignment Matrix</h3></div>
        <div class="card-body">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Mentor</th>
                        <th>Fellow</th>
                        <th>Cohort</th>
                        <th>Notes</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($mentorAssignments as $assignment)
                        <tr>
                            <td>{{ $assignment->mentor?->name }}</td>
                            <td>{{ $assignment->fellow?->fellowProfile?->public_name ?: $assignment->fellow?->name }}</td>
                            <td>{{ $assignment->fellow?->fellowProfile?->cohort?->name ?? 'No cohort' }}</td>
                            <td>{{ \Illuminate\Support\Str::limit($assignment->notes, 90) ?: '—' }}</td>
                            <td>
                                <form method="POST" action="{{ route('admin.fellowship.mentor-assignments.destroy', $assignment) }}" onsubmit="return confirm('Remove this assignment?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="action-icon-btn danger" title="Remove"><i class="fa-solid fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="muted">No mentor assignments yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
