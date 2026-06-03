<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WorkoutSet extends Model
{
    protected $fillable = [
        'workout_session_id', 'exercise_id', 'set_number', 'weight', 'reps',
        'duration_seconds', 'distance', 'is_warmup', 'completed_at',
    ];

    protected $casts = [
        'weight' => 'decimal:2',
        'distance' => 'decimal:2',
        'is_warmup' => 'boolean',
        'completed_at' => 'datetime',
    ];

    public function session(): BelongsTo
    {
        return $this->belongsTo(WorkoutSession::class, 'workout_session_id');
    }

    public function exercise(): BelongsTo
    {
        return $this->belongsTo(Exercise::class);
    }
}
