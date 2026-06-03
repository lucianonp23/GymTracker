<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BodyMetric extends Model
{
    protected $fillable = ['recorded_at', 'weight', 'body_fat', 'measurements', 'notes'];

    protected $casts = [
        'recorded_at' => 'date',
        'weight' => 'decimal:2',
        'body_fat' => 'decimal:2',
        'measurements' => 'array',
    ];
}
