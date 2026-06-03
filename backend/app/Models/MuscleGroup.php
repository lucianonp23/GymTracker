<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MuscleGroup extends Model
{
    protected $fillable = ['name', 'slug', 'icon'];

    public function exercises(): HasMany
    {
        return $this->hasMany(Exercise::class);
    }
}
