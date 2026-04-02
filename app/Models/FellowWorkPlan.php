<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FellowWorkPlan extends Model
{
    protected $fillable = [
        'user_id',
        'cohort_id',
        'period_label',
        'focus_area',
        'goals',
        'deliverables',
        'support_needed',
        'status',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function cohort(): BelongsTo
    {
        return $this->belongsTo(Cohort::class);
    }
}
