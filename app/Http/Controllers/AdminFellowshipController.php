<?php

namespace App\Http\Controllers;

use App\Models\Cohort;
use App\Models\FellowProfile;
use App\Models\FellowReport;
use App\Models\MentorAssignment;
use App\Models\PortfolioItem;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class AdminFellowshipController extends Controller
{
    public function index()
    {
        $setupIncomplete = ! $this->tablesReady(['cohorts', 'fellow_profiles', 'portfolio_items', 'fellow_reports', 'mentor_assignments']);

        $stats = [
            'cohorts' => $this->tablesReady(['cohorts']) ? Cohort::count() : 0,
            'fellows' => $this->tablesReady(['fellow_profiles']) ? FellowProfile::count() : 0,
            'pending_portfolio' => $this->tablesReady(['portfolio_items']) ? PortfolioItem::where('status', 'pending')->count() : 0,
            'reports' => $this->tablesReady(['fellow_reports']) ? FellowReport::whereMonth('report_month', now()->month)->whereYear('report_month', now()->year)->count() : 0,
            'mentor_assignments' => $this->tablesReady(['mentor_assignments']) ? MentorAssignment::where('is_active', true)->count() : 0,
        ];

        $cohorts = $this->tablesReady(['cohorts'])
            ? Cohort::query()
                ->withCount(['fellowProfiles', 'portfolioItems'])
                ->orderByDesc('year')
                ->orderBy('name')
                ->get()
            : collect();

        $fellows = $this->tablesReady(['fellow_profiles'])
            ? FellowProfile::query()->with(['user', 'cohort'])->latest()->take(8)->get()
            : collect();

        $approvalQueue = $this->tablesReady(['portfolio_items'])
            ? PortfolioItem::query()->with(['user', 'fellowProfile', 'cohort'])->where('status', 'pending')->latest()->take(12)->get()
            : collect();

        $latestReports = $this->tablesReady(['fellow_reports'])
            ? FellowReport::query()->with(['user', 'cohort'])->latest('report_month')->take(8)->get()
            : collect();

        $mentors = $this->tablesReady(['roles'])
            ? User::query()
                ->with(['roles', 'mentorAssignments'])
                ->whereHas('roles', fn ($query) => $query->where('slug', 'mentor'))
                ->orderBy('name')
                ->get()
            : collect();

        $assignableFellows = $this->tablesReady(['fellow_profiles'])
            ? User::query()
                ->with('fellowProfile.cohort')
                ->whereHas('fellowProfile')
                ->orderBy('name')
                ->get()
            : collect();

        $mentorAssignments = $this->tablesReady(['mentor_assignments'])
            ? MentorAssignment::query()
                ->with(['mentor.roles', 'fellow.fellowProfile.cohort', 'assignedBy'])
                ->latest()
                ->take(20)
                ->get()
            : collect();

        return view('admin.fellowship', compact('setupIncomplete', 'stats', 'cohorts', 'fellows', 'approvalQueue', 'latestReports', 'mentors', 'assignableFellows', 'mentorAssignments'));
    }

    public function storeCohort(Request $request)
    {
        abort_unless($this->tablesReady(['cohorts']), 500, 'Run migrations for the fellows module first.');

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'year' => ['nullable', 'integer', 'min:2020', 'max:2100'],
            'status' => ['required', 'in:upcoming,active,alumni'],
            'theme' => ['nullable', 'string', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
            'overview' => ['nullable', 'string'],
            'hero_image_url' => ['nullable', 'url', 'max:500'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
            'is_public' => ['nullable', 'boolean'],
        ]);

        Cohort::create([
            ...$data,
            'slug' => Str::slug($data['name']),
            'is_public' => $request->boolean('is_public', true),
        ]);

        return back()->with('status', 'Cohort created.');
    }

    public function updateCohort(Request $request, Cohort $cohort)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'year' => ['nullable', 'integer', 'min:2020', 'max:2100'],
            'status' => ['required', 'in:upcoming,active,alumni'],
            'theme' => ['nullable', 'string', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
            'overview' => ['nullable', 'string'],
            'hero_image_url' => ['nullable', 'url', 'max:500'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
            'is_public' => ['nullable', 'boolean'],
        ]);

        $cohort->update([
            ...$data,
            'slug' => Str::slug($data['name']),
            'is_public' => $request->boolean('is_public', true),
        ]);

        return back()->with('status', 'Cohort updated.');
    }

    public function approvePortfolio(Request $request, PortfolioItem $item)
    {
        $item->update([
            'status' => 'approved',
            'approved_by' => $request->user()->id,
            'published_at' => $item->published_at ?: now(),
        ]);

        return back()->with('status', 'Portfolio item approved.');
    }

    public function rejectPortfolio(PortfolioItem $item)
    {
        $item->update([
            'status' => 'rejected',
            'approved_by' => null,
        ]);

        return back()->with('status', 'Portfolio item rejected.');
    }

    public function storeMentorAssignment(Request $request)
    {
        abort_unless($this->tablesReady(['mentor_assignments', 'roles', 'fellow_profiles']), 500, 'Run mentor migrations first.');

        $data = $request->validate([
            'mentor_user_id' => ['required', 'exists:users,id'],
            'fellow_user_id' => ['required', 'exists:users,id', 'different:mentor_user_id'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $mentor = User::query()->with('roles')->findOrFail($data['mentor_user_id']);
        abort_unless($mentor->isMentor(), 422, 'Selected user is not a mentor.');

        MentorAssignment::updateOrCreate(
            [
                'mentor_user_id' => $data['mentor_user_id'],
                'fellow_user_id' => $data['fellow_user_id'],
            ],
            [
                'assigned_by' => $request->user()->id,
                'is_active' => true,
                'notes' => $data['notes'] ?? null,
            ]
        );

        return back()->with('status', 'Mentor assignment saved.');
    }

    public function destroyMentorAssignment(MentorAssignment $assignment)
    {
        $assignment->delete();

        return back()->with('status', 'Mentor assignment removed.');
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
