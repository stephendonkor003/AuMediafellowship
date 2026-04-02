<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MentorNote extends Model
{
    protected $fillable = [
        'mentor_assignment_id',
        'mentor_user_id',
        'fellow_user_id',
        'subject',
        'body',
        'related_type',
        'related_id',
    ];

    public function assignment(): BelongsTo
    {
        return $this->belongsTo(MentorAssignment::class, 'mentor_assignment_id');
    }

    public function mentor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'mentor_user_id');
    }

    public function fellow(): BelongsTo
    {
        return $this->belongsTo(User::class, 'fellow_user_id');
    }
}
