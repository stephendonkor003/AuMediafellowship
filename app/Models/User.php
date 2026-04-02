<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Collection;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'is_admin',
        'department_id',
        'password_changed_at',
        'force_password_reset',
        'two_factor_enabled',
        'two_factor_secret',
        'two_factor_recovery_codes',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_admin' => 'boolean',
            'force_password_reset' => 'boolean',
            'two_factor_enabled' => 'boolean',
            'password_changed_at' => 'datetime',
        ];
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class)->withTimestamps();
    }

    public function fellowProfile(): HasOne
    {
        return $this->hasOne(FellowProfile::class);
    }

    public function fellowReports(): HasMany
    {
        return $this->hasMany(FellowReport::class);
    }

    public function fellowWorkPlans(): HasMany
    {
        return $this->hasMany(FellowWorkPlan::class);
    }

    public function fellowCalendarEvents(): HasMany
    {
        return $this->hasMany(FellowCalendarEvent::class);
    }

    public function cohortMessages(): HasMany
    {
        return $this->hasMany(CohortMessage::class);
    }

    public function portfolioItems(): HasMany
    {
        return $this->hasMany(PortfolioItem::class);
    }

    public function mentorAssignments(): HasMany
    {
        return $this->hasMany(MentorAssignment::class, 'mentor_user_id');
    }

    public function fellowAssignments(): HasMany
    {
        return $this->hasMany(MentorAssignment::class, 'fellow_user_id');
    }

    public function mentorNotesWritten(): HasMany
    {
        return $this->hasMany(MentorNote::class, 'mentor_user_id');
    }

    public function mentorNotesReceived(): HasMany
    {
        return $this->hasMany(MentorNote::class, 'fellow_user_id');
    }

    public function permissions(): Collection
    {
        return $this->roles()
            ->with('permissions')
            ->get()
            ->flatMap->permissions
            ->unique('id');
    }

    public function hasRole(string $slug): bool
    {
        return $this->roles->contains('slug', $slug);
    }

    public function isMentor(): bool
    {
        return $this->hasRole('mentor');
    }

    public function isFellow(): bool
    {
        return ! $this->is_admin && ! $this->isMentor();
    }

    public function workspaceRoute(): string
    {
        if ($this->is_admin) {
            return 'admin.dashboard';
        }

        return $this->isMentor() ? 'mentor.dashboard' : 'portal.dashboard';
    }

    public function canDo(string $permissionSlug): bool
    {
        if ($this->is_admin) {
            return true;
        }

        return $this->permissions()->contains('slug', $permissionSlug);
    }
}
