<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MuscleGroup;

class MuscleGroupController extends Controller
{
    public function index()
    {
        return MuscleGroup::withCount('exercises')->orderBy('name')->get();
    }
}
