<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Exercise;
use App\Models\WorkoutSession;
use App\Models\WorkoutSet;
use Illuminate\Support\Facades\DB;

class ProgressController extends Controller
{
    /**
     * Progress over time for a single exercise: best set and total volume per day.
     */
    public function exercise(Exercise $exercise)
    {
        $sets = WorkoutSet::where('exercise_id', $exercise->id)
            ->whereNotNull('weight')
            ->where('is_warmup', false)
            ->get()
            ->groupBy(fn ($set) => $set->completed_at?->toDateString() ?? $set->created_at->toDateString());

        $points = $sets->map(function ($daySets, $date) {
            $maxWeight = $daySets->max('weight');
            $volume = $daySets->sum(fn ($s) => (float) $s->weight * (int) $s->reps);
            $estimated1rm = $daySets->max(fn ($s) => round((float) $s->weight * (1 + (int) $s->reps / 30), 1));

            return [
                'date' => $date,
                'max_weight' => (float) $maxWeight,
                'volume' => round($volume, 1),
                'estimated_1rm' => $estimated1rm,
            ];
        })->values()->sortBy('date')->values();

        return [
            'exercise' => $exercise->load('muscleGroup'),
            'points' => $points,
            'personal_record' => $points->max('max_weight') ?? 0,
        ];
    }

    /**
     * High-level dashboard stats.
     */
    public function dashboard()
    {
        $totalSessions = WorkoutSession::count();
        $totalSets = WorkoutSet::count();
        $totalVolume = WorkoutSet::whereNotNull('weight')->whereNotNull('reps')
            ->sum(DB::raw('weight * reps'));

        $thisWeek = WorkoutSession::where('started_at', '>=', now()->startOfWeek())->count();

        $recent = WorkoutSession::with('routineDay')
            ->withCount('sets')
            ->orderByDesc('started_at')
            ->limit(5)
            ->get();

        // Personal records per exercise (heaviest non-warmup set).
        $records = WorkoutSet::with('exercise')
            ->whereNotNull('weight')
            ->where('is_warmup', false)
            ->get()
            ->groupBy('exercise_id')
            ->map(function ($sets) {
                $best = $sets->sortByDesc('weight')->first();

                return [
                    'exercise' => $best->exercise?->name,
                    'weight' => (float) $best->weight,
                    'reps' => $best->reps,
                ];
            })
            ->sortByDesc('weight')
            ->take(5)
            ->values();

        return [
            'total_sessions' => $totalSessions,
            'total_sets' => $totalSets,
            'total_volume' => round((float) $totalVolume, 1),
            'sessions_this_week' => $thisWeek,
            'recent_sessions' => $recent,
            'top_records' => $records,
        ];
    }
}
