<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\RoutineDay;
use App\Models\WorkoutSession;
use Illuminate\Http\Request;

class WorkoutSessionController extends Controller
{
    public function index(Request $request)
    {
        return WorkoutSession::with('routineDay.routine')
            ->withCount('sets')
            ->orderByDesc('started_at')
            ->limit($request->integer('limit', 50))
            ->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'routine_day_id' => 'nullable|exists:routine_days,id',
            'name' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);

        // Auto-name from the routine day if none provided.
        if (empty($data['name']) && ! empty($data['routine_day_id'])) {
            $day = RoutineDay::find($data['routine_day_id']);
            $data['name'] = $day ? "{$day->label} · {$day->name}" : null;
        }

        $data['started_at'] = now();

        $session = WorkoutSession::create($data);

        return $session->load('sets.exercise.muscleGroup', 'routineDay');
    }

    public function show(WorkoutSession $session)
    {
        return $session->load('sets.exercise.muscleGroup', 'routineDay.routine');
    }

    public function update(Request $request, WorkoutSession $session)
    {
        $data = $request->validate([
            'name' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
            'finished_at' => 'nullable|date',
        ]);

        $session->update($data);

        return $session->load('sets.exercise.muscleGroup', 'routineDay');
    }

    public function finish(WorkoutSession $session)
    {
        $session->update(['finished_at' => now()]);

        return $session->load('sets.exercise.muscleGroup', 'routineDay');
    }

    public function destroy(WorkoutSession $session)
    {
        $session->delete();

        return response()->noContent();
    }
}
