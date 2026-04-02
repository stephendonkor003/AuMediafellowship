<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PortfolioItem extends Model
{
    protected $fillable = [
        'user_id',
        'fellow_profile_id',
        'cohort_id',
        'approved_by',
        'title',
        'slug',
        'type',
        'status',
        'is_public',
        'summary',
        'body',
        'external_url',
        'asset_path',
        'asset_mime',
        'asset_size',
        'thumbnail_path',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'is_public' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (PortfolioItem $item) {
            if (blank($item->slug)) {
                $item->slug = Str::slug($item->title . '-' . now()->timestamp);
            }
        });
    }

    public function scopeVisiblePublicly(Builder $query): Builder
    {
        return $query->where('status', 'approved')
            ->where('is_public', true);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function fellowProfile(): BelongsTo
    {
        return $this->belongsTo(FellowProfile::class);
    }

    public function cohort(): BelongsTo
    {
        return $this->belongsTo(Cohort::class);
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function assetUrl(): ?string
    {
        return $this->asset_path ? Storage::url($this->asset_path) : null;
    }

    public function thumbnailUrl(): ?string
    {
        return $this->thumbnail_path ? Storage::url($this->thumbnail_path) : null;
    }
}
