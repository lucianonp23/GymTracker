<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\WorkoutSession;
use App\Models\WorkoutSet;
use Illuminate\Http\Request;

class WorkoutSetController extends Controller
{
    public function store(Request $request, WorkoutSession $session)
    {
        $data = $request->validate([
            'exercise_id' => 'required|exists:exercises,id',
            'set_number' => 'nullable|integer|min:1',
            'weight' => 'nullable|numeric|min:0',
            'reps' => 'nullable|integer|min:0',
            'duration_seconds' => 'nullable|integer|min:0',
            'distance' => 'nullable|numeric|min:0',
            'is_warmup' => 'boolean',
        ]);

        // Auto-increment the set number per exercise within this session.
        if (empty($data['set_number'])) {
            $data['set_number'] = $session->sets()
                ->where('exercise_id', $data['exercise_id'])
                ->count() + 1;
        }

        $data['completed_at'] = now();

        $set = $session->sets()->create($data);

        return $set->load('exercise.muscleGroup');
    }

    public function update(Request $request, WorkoutSet $set)
    {
        $data = $request->validate([
            'set_number' => 'nullable|integer|min:1',
            'weight' => 'nullable|numeric|min:0',
            'reps' => 'nullable|integer|min:0',
            'duration_seconds' => 'nullable|integer|min:0',
            'distance' => 'nullable|numeric|min:0',
            'is_warmup' => 'boolean',
        ]);

        $set->update($data);

        return $set->load('exercise.muscleGroup');
    }

    public function destroy(WorkoutSet $set)
    {
        $set->delete();

        return response()->noContent();
    }
}
