<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FellowReport extends Model
{
    protected $fillable = [
        'user_id',
        'cohort_id',
        'report_month',
        'title',
        'summary',
        'achievements',
        'blockers',
        'next_steps',
        'status',
        'submitted_at',
    ];

    protected function casts(): array
    {
        return [
            'report_month' => 'date',
            'submitted_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function cohort(): BelongsTo
    {
        return $this->belongsTo(Cohort::class);
    }
}
