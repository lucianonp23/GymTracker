<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Routine;
use Illuminate\Http\Request;

class RoutineController extends Controller
{
    public function index()
    {
        return Routine::withCount('days')->orderByDesc('is_active')->orderBy('name')->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:255',
            'is_active' => 'boolean',
        ]);

        $routine = Routine::create($data);

        if ($routine->is_active) {
            $this->deactivateOthers($routine->id);
        }

        return $routine->load('days.exercises.exercise.muscleGroup');
    }

    public function show(Routine $routine)
    {
        return $routine->load('days.exercises.exercise.muscleGroup');
    }

    public function update(Request $request, Routine $routine)
    {
        $data = $request->validate([
            'name' => 'sometimes|string|max:255',
            'description' => 'nullable|string|max:255',
            'is_active' => 'boolean',
        ]);

        $routine->update($data);

        if ($routine->is_active) {
            $this->deactivateOthers($routine->id);
        }

        return $routine->load('days.exercises.exercise.muscleGroup');
    }

    public function destroy(Routine $routine)
    {
        $routine->delete();

        return response()->noContent();
    }

    private function deactivateOthers(int $keepId): void
    {
        Routine::where('id', '!=', $keepId)->update(['is_active' => false]);
    }
}
