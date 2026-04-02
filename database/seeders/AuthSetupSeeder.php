<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AuthSetupSeeder extends Seeder
{
    public function run(): void
    {
        // Departments
        $departments = collect([
            ['name' => 'Planning & Monitoring'],
            ['name' => 'Communications'],
            ['name' => 'Data & Analytics'],
            ['name' => 'Knowledge Management'],
        ])->map(function ($dept) {
            return Department::firstOrCreate(
                ['slug' => Str::slug($dept['name'])],
                ['name' => $dept['name'], 'description' => $dept['name']]
            );
        })->keyBy('slug');

        // Roles
        $roles = collect([
            ['name' => 'Super Admin', 'slug' => 'super-admin'],
            ['name' => 'Department Admin', 'slug' => 'department-admin'],
            ['name' => 'Editor', 'slug' => 'editor'],
            ['name' => 'Viewer', 'slug' => 'viewer'],
            ['name' => 'Mentor', 'slug' => 'mentor'],
            ['name' => 'Fellow', 'slug' => 'fellow'],
        ])->map(function ($role) {
            return Role::firstOrCreate(
                ['slug' => $role['slug']],
                ['name' => $role['name'], 'description' => $role['name']]
            );
        })->keyBy('slug');

        // Permissions
        $permissions = collect([
            ['name' => 'Manage Users', 'slug' => 'manage-users'],
            ['name' => 'Manage Content', 'slug' => 'manage-content'],
            ['name' => 'View Reports', 'slug' => 'view-reports'],
            ['name' => 'View All Departments', 'slug' => 'view-all-departments'],
        ])->map(function ($perm) {
            return Permission::firstOrCreate(
                ['slug' => $perm['slug']],
                ['name' => $perm['name'], 'description' => $perm['name']]
            );
        })->keyBy('slug');

        // Attach permissions to roles
        $roles['super-admin']->permissions()->sync($permissions->pluck('id'));
        $roles['department-admin']->permissions()->sync([
            $permissions['manage-users']->id,
            $permissions['manage-content']->id,
            $permissions['view-reports']->id,
        ]);
        $roles['editor']->permissions()->sync([
            $permissions['manage-content']->id,
            $permissions['view-reports']->id,
        ]);
        $roles['viewer']->permissions()->sync([
            $permissions['view-reports']->id,
        ]);
        $roles['mentor']->permissions()->sync([
            $permissions['view-reports']->id,
        ]);
        $roles['fellow']->permissions()->sync([]);

        // Ensure admin users are in a department and have the super-admin role
        User::query()
            ->where('is_admin', true)
            ->get()
            ->each(function (User $admin) use ($departments, $roles) {
                $admin->department_id = $admin->department_id ?: ($departments['planning-monitoring']->id ?? $departments->first()->id);
                $admin->is_admin = true;
                $admin->save();

                $admin->roles()->syncWithoutDetaching([$roles['super-admin']->id]);
            });
    }
}
