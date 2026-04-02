<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Cohort extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'year',
        'status',
        'theme',
        'location',
        'overview',
        'hero_image_url',
        'starts_at',
        'ends_at',
        'is_public',
    ];

    protected function casts(): array
    {
        return [
            'starts_at' => 'date',
            'ends_at' => 'date',
            'is_public' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Cohort $cohort) {
            if (blank($cohort->slug)) {
                $cohort->slug = Str::slug($cohort->name);
            }
        });
    }

    public function fellowProfiles(): HasMany
    {
        return $this->hasMany(FellowProfile::class);
    }

    public function reports(): HasMany
    {
        return $this->hasMany(FellowReport::class);
    }

    public function workPlans(): HasMany
    {
        return $this->hasMany(FellowWorkPlan::class);
    }

    public function calendarEvents(): HasMany
    {
        return $this->hasMany(FellowCalendarEvent::class);
    }

    public function messages(): HasMany
    {
        return $this->hasMany(CohortMessage::class);
    }

    public function portfolioItems(): HasMany
    {
        return $this->hasMany(PortfolioItem::class);
    }
}
