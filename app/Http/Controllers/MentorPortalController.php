<?php

namespace App\Http\Controllers;

use App\Models\FellowCalendarEvent;
use App\Models\FellowProfile;
use App\Models\FellowReport;
use App\Models\FellowWorkPlan;
use App\Models\MentorAssignment;
use App\Models\MentorNote;
use App\Models\PortfolioItem;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;

class MentorPortalController extends Controller
{
    public function dashboard(Request $request)
    {
        return $this->renderWorkspace($request, 'dashboard');
    }

    public function fellows(Request $request)
    {
        return $this->renderWorkspace($request, 'fellows');
    }

    public function reports(Request $request)
    {
        return $this->renderWorkspace($request, 'reports');
    }

    public function projects(Request $request)
    {
        return $this->renderWorkspace($request, 'projects');
    }

    public function notes(Request $request)
    {
        return $this->renderWorkspace($request, 'notes');
    }

    public function storeNote(Request $request)
    {
        abort_unless($this->tablesReady(['mentor_assignments', 'mentor_notes']), 500, 'Run mentor migrations first.');

        $data = $request->validate([
            'mentor_assignment_id' => ['required', 'exists:mentor_assignments,id'],
            'subject' => ['nullable', 'string', 'max:255'],
            'body' => ['required', 'string', 'max:4000'],
            'related_type' => ['nullable', 'in:report,project,work-plan,calendar'],
            'related_id' => ['nullable', 'integer'],
        ]);

        $assignment = MentorAssignment::query()
            ->where('mentor_user_id', $request->user()->id)
            ->findOrFail($data['mentor_assignment_id']);

        MentorNote::create([
            'mentor_assignment_id' => $assignment->id,
            'mentor_user_id' => $request->user()->id,
            'fellow_user_id' => $assignment->fellow_user_id,
            'subject' => $data['subject'] ?? null,
            'body' => $data['body'],
            'related_type' => $data['related_type'] ?? null,
            'related_id' => $data['related_id'] ?? null,
        ]);

        return back()->with('status', 'Mentor note saved.');
    }

    protected function renderWorkspace(Request $request, string $section)
    {
        $user = $request->user();
        $setupIncomplete = ! $this->tablesReady([
            'mentor_assignments',
            'mentor_notes',
            'fellow_profiles',
            'fellow_reports',
            'fellow_work_plans',
            'fellow_calendar_events',
            'portfolio_items',
        ]);

        $assignments = $this->tablesReady(['mentor_assignments'])
            ? MentorAssignment::query()
                ->with(['fellow.fellowProfile.cohort'])
                ->where('mentor_user_id', $user->id)
                ->where('is_active', true)
                ->latest()
                ->get()
            : collect();

        $fellowIds = $assignments->pluck('fellow_user_id')->filter()->values();

        $profiles = $this->tablesReady(['fellow_profiles'])
            ? FellowProfile::query()
                ->with(['cohort', 'user'])
                ->whereIn('user_id', $fellowIds)
                ->get()
                ->keyBy('user_id')
            : collect();

        $reports = $this->tablesReady(['fellow_reports'])
            ? FellowReport::query()->with(['user', 'cohort'])->whereIn('user_id', $fellowIds)->latest('report_month')->take(18)->get()
            : collect();

        $workPlans = $this->tablesReady(['fellow_work_plans'])
            ? FellowWorkPlan::query()->with(['user', 'cohort'])->whereIn('user_id', $fellowIds)->latest()->take(18)->get()
            : collect();

        $calendarEvents = $this->tablesReady(['fellow_calendar_events'])
            ? FellowCalendarEvent::query()->with(['user', 'cohort'])->whereIn('user_id', $fellowIds)->orderBy('starts_at')->take(18)->get()
            : collect();

        $projects = $this->tablesReady(['portfolio_items'])
            ? PortfolioItem::query()->with(['user', 'fellowProfile', 'cohort'])->whereIn('user_id', $fellowIds)->latest()->take(18)->get()
            : collect();

        $notes = $this->tablesReady(['mentor_notes'])
            ? MentorNote::query()->with(['assignment.fellow.fellowProfile', 'fellow'])->where('mentor_user_id', $user->id)->latest()->take(18)->get()
            : collect();

        $assignedFellows = $assignments->map(function (MentorAssignment $assignment) use ($profiles, $reports, $projects, $workPlans, $calendarEvents) {
            $fellow = $assignment->fellow;
            $profile = $profiles->get($assignment->fellow_user_id);

            return [
                'assignment' => $assignment,
                'user' => $fellow,
                'profile' => $profile,
                'name' => $profile?->public_name ?: $fellow?->name,
                'cohort' => $profile?->cohort?->name,
                'headline' => $profile?->headline,
                'country' => $profile?->country,
                'avatar' => $profile?->avatar_path ? asset('storage/' . ltrim($profile->avatar_path, '/')) : asset('images/flagships/placeholder.svg'),
                'reports' => $reports->where('user_id', $assignment->fellow_user_id)->count(),
                'projects' => $projects->where('user_id', $assignment->fellow_user_id)->count(),
                'plans' => $workPlans->where('user_id', $assignment->fellow_user_id)->count(),
                'upcoming_events' => $calendarEvents->where('user_id', $assignment->fellow_user_id)->filter(fn ($event) => $event->starts_at >= now())->count(),
            ];
        })->values();

        $stats = [
            'assigned_fellows' => $assignedFellows->count(),
            'submitted_reports' => $reports->where('status', 'submitted')->count(),
            'pending_projects' => $projects->where('status', 'pending')->count(),
            'mentor_notes' => $notes->count(),
        ];

        $pageMeta = match ($section) {
            'fellows' => ['title' => 'Assigned Fellows', 'description' => 'Review all fellows assigned to you and their current activity snapshot.'],
            'reports' => ['title' => 'Fellow Reports', 'description' => 'Monitor monthly reporting and progress across your assigned fellows.'],
            'projects' => ['title' => 'Fellow Projects', 'description' => 'Review publishing outputs and project submissions from your assigned fellows.'],
            'notes' => ['title' => 'Mentor Notes', 'description' => 'Record supervision notes, guidance, and follow-up points for each fellow.'],
            default => ['title' => 'Mentor Dashboard', 'description' => 'Your 360-degree supervision workspace for assigned fellows.'],
        };

        return view('pages.mentor-dashboard', [
            'mentorSection' => $section,
            'mentorPageTitle' => $pageMeta['title'],
            'mentorPageDescription' => $pageMeta['description'],
            'assignments' => $assignments,
            'assignedFellows' => $assignedFellows,
            'reports' => $reports,
            'projects' => $projects,
            'workPlans' => $workPlans,
            'calendarEvents' => $calendarEvents,
            'notes' => $notes,
            'stats' => $stats,
            'setupIncomplete' => $setupIncomplete,
        ]);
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
}
