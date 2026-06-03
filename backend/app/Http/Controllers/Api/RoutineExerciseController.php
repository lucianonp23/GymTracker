<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\RoutineDay;
use App\Models\RoutineExercise;
use Illuminate\Http\Request;

class RoutineExerciseController extends Controller
{
    public function store(Request $request, RoutineDay $day)
    {
        $data = $request->validate([
            'exercise_id' => 'required|exists:exercises,id',
            'order' => 'nullable|integer',
            'target_sets' => 'nullable|integer|min:1',
            'target_reps' => 'nullable|string|max:20',
            'notes' => 'nullable|string|max:255',
        ]);

        $data['order'] = $data['order'] ?? $day->exercises()->count();

        $item = $day->exercises()->create($data);

        return $item->load('exercise.muscleGroup');
    }

    public function update(Request $request, RoutineExercise $routineExercise)
    {
        $data = $request->validate([
            'order' => 'nullable|integer',
            'target_sets' => 'nullable|integer|min:1',
            'target_reps' => 'nullable|string|max:20',
            'notes' => 'nullable|string|max:255',
        ]);

        $routineExercise->update($data);

        return $routineExercise->load('exercise.muscleGroup');
    }

    public function destroy(RoutineExercise $routineExercise)
    {
        $routineExercise->delete();

        return response()->noContent();
    }
}
