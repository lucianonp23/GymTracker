<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Exercise;
use Illuminate\Http\Request;

class ExerciseController extends Controller
{
    public function index(Request $request)
    {
        return Exercise::with('muscleGroup')
            ->when($request->muscle_group_id, fn ($q, $id) => $q->where('muscle_group_id', $id))
            ->when($request->search, fn ($q, $s) => $q->where('name', 'like', "%{$s}%"))
            ->orderBy('name')
            ->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'muscle_group_id' => 'required|exists:muscle_groups,id',
            'name' => 'required|string|max:255',
            'equipment' => 'nullable|string|max:255',
            'instructions' => 'nullable|string',
            'image_url' => 'nullable|string|max:2048',
            'is_cardio' => 'boolean',
        ]);

        return Exercise::create($data)->load('muscleGroup');
    }

    public function show(Exercise $exercise)
    {
        return $exercise->load('muscleGroup');
    }

    public function update(Request $request, Exercise $exercise)
    {
        $data = $request->validate([
            'muscle_group_id' => 'sometimes|exists:muscle_groups,id',
            'name' => 'sometimes|string|max:255',
            'equipment' => 'nullable|string|max:255',
            'instructions' => 'nullable|string',
            'image_url' => 'nullable|string|max:2048',
            'is_cardio' => 'boolean',
        ]);

        $exercise->update($data);

        return $exercise->load('muscleGroup');
    }

    public function destroy(Exercise $exercise)
    {
        $exercise->delete();

        return response()->noContent();
    }
}
