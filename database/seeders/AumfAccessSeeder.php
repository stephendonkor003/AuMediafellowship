<?php

namespace Database\Seeders;

use App\Models\Cohort;
use App\Models\Department;
use App\Models\FellowProfile;
use App\Models\FellowReport;
use App\Models\FellowWorkPlan;
use App\Models\MentorAssignment;
use App\Models\PortfolioItem;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AumfAccessSeeder extends Seeder
{
    public function run(): void
    {
        $department = Department::query()->where('slug', 'communications')->first() ?? Department::query()->first();
        $cohort = Cohort::firstOrCreate(
            ['slug' => 'cohort-2026'],
            [
                'name' => 'Cohort 2026',
                'year' => 2026,
                'status' => 'active',
                'theme' => 'Public-interest journalism and AU storytelling',
                'location' => 'Pan-African hybrid programme',
                'overview' => 'Demo cohort for fellows, mentors, and platform supervision testing.',
                'is_public' => true,
            ]
        );

        $fellowRole = Role::query()->where('slug', 'fellow')->first();
        $mentorRole = Role::query()->where('slug', 'mentor')->first();

        $fellow = User::updateOrCreate(
            ['email' => 'fellow@aumediafellowship.africa'],
            [
                'name' => 'Demo Fellow',
                'password' => Hash::make('AumfDemo!2026'),
                'department_id' => $department?->id,
                'is_admin' => false,
                'email_verified_at' => now(),
                'two_factor_enabled' => true,
            ]
        );

        if ($fellowRole) {
            $fellow->roles()->syncWithoutDetaching([$fellowRole->id]);
        }

        $mentor = User::updateOrCreate(
            ['email' => 'mentor@aumediafellowship.africa'],
            [
                'name' => 'Demo Mentor',
                'password' => Hash::make('AumfDemo!2026'),
                'department_id' => $department?->id,
                'is_admin' => false,
                'email_verified_at' => now(),
                'two_factor_enabled' => true,
            ]
        );

        if ($mentorRole) {
            $mentor->roles()->syncWithoutDetaching([$mentorRole->id]);
        }

        $profile = FellowProfile::updateOrCreate(
            ['user_id' => $fellow->id],
            [
                'cohort_id' => $cohort->id,
                'public_name' => 'Demo Fellow',
                'headline' => 'Multimedia reporter and fellowship demo account',
                'country' => 'Kenya',
                'city' => 'Nairobi',
                'organization' => 'AU Media Fellowship',
                'role_title' => 'Fellow',
                'bio' => 'Demo fellow account for testing portal access, public directory visibility, mentor assignment, and publishing.',
                'expertise' => ['Video', 'Feature Writing', 'Digital Storytelling'],
                'featured_links' => [
                    ['label' => 'Portfolio', 'url' => 'https://example.com/demo-fellow'],
                ],
                'is_public' => true,
            ]
        );

        FellowReport::updateOrCreate(
            [
                'user_id' => $fellow->id,
                'report_month' => now()->startOfMonth()->toDateString(),
            ],
            [
                'cohort_id' => $cohort->id,
                'title' => 'Monthly Fellowship Update',
                'summary' => 'Demo monthly report for login and mentor review testing.',
                'achievements' => 'Completed one multimedia assignment and profile setup.',
                'blockers' => 'Awaiting field travel approval.',
                'next_steps' => 'Prepare next story package and mentor check-in.',
                'status' => 'submitted',
                'submitted_at' => now(),
            ]
        );

        FellowWorkPlan::updateOrCreate(
            [
                'user_id' => $fellow->id,
                'period_label' => 'Q2 2026',
            ],
            [
                'cohort_id' => $cohort->id,
                'focus_area' => 'Regional storytelling',
                'goals' => 'Produce two explainers and one mentor-reviewed video piece.',
                'deliverables' => 'One article, one gallery, one short video.',
                'support_needed' => 'Editorial review and travel coordination.',
                'status' => 'active',
            ]
        );

        PortfolioItem::updateOrCreate(
            [
                'user_id' => $fellow->id,
                'title' => 'Demo Fellowship Video Briefing',
            ],
            [
                'fellow_profile_id' => $profile->id,
                'cohort_id' => $cohort->id,
                'title' => 'Demo Fellowship Video Briefing',
                'type' => 'video',
                'status' => 'approved',
                'is_public' => true,
                'summary' => 'Demo approved video item for AUMF TV and public publishing tests.',
                'body' => 'This is a seeded public video entry for AUMF TV and mentor supervision workflows.',
                'external_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                'published_at' => now(),
            ]
        );

        MentorAssignment::updateOrCreate(
            [
                'mentor_user_id' => $mentor->id,
                'fellow_user_id' => $fellow->id,
            ],
            [
                'assigned_by' => User::query()->where('is_admin', true)->value('id'),
                'is_active' => true,
                'notes' => 'Seeded mentor-fellow pairing for workspace testing.',
            ]
        );
    }
}
