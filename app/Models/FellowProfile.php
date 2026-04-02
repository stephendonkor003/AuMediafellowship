<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class FellowProfile extends Model
{
    protected $fillable = [
        'user_id',
        'cohort_id',
        'public_name',
        'slug',
        'headline',
        'country',
        'city',
        'organization',
        'role_title',
        'bio',
        'expertise',
        'featured_links',
        'avatar_path',
        'linkedin_url',
        'x_url',
        'website_url',
        'is_public',
    ];

    protected function casts(): array
    {
        return [
            'expertise' => 'array',
            'featured_links' => 'array',
            'is_public' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (FellowProfile $profile) {
            if (blank($profile->slug)) {
                $name = $profile->public_name ?: $profile->user?->name ?: 'fellow-profile';
                $profile->slug = Str::slug($name);
            }
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function cohort(): BelongsTo
    {
        return $this->belongsTo(Cohort::class);
    }

    public function portfolioItems(): HasMany
    {
        return $this->hasMany(PortfolioItem::class);
    }
}
