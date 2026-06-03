<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Routine;
use App\Models\RoutineDay;
use Illuminate\Http\Request;

class RoutineDayController extends Controller
{
    public function store(Request $request, Routine $routine)
    {
        $data = $request->validate([
            'label' => 'required|string|max:10',
            'name' => 'required|string|max:255',
            'order' => 'nullable|integer',
        ]);

        $data['order'] = $data['order'] ?? $routine->days()->count();

        $day = $routine->days()->create($data);

        return $day->load('exercises.exercise.muscleGroup');
    }

    public function update(Request $request, RoutineDay $day)
    {
        $data = $request->validate([
            'label' => 'sometimes|string|max:10',
            'name' => 'sometimes|string|max:255',
            'order' => 'nullable|integer',
        ]);

        $day->update($data);

        return $day->load('exercises.exercise.muscleGroup');
    }

    public function destroy(RoutineDay $day)
    {
        $day->delete();

        return response()->noContent();
    }
}
