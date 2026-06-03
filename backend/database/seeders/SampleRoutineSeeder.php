<?php

namespace Database\Seeders;

use App\Models\Exercise;
use App\Models\Routine;
use Illuminate\Database\Seeder;

class SampleRoutineSeeder extends Seeder
{
    public function run(): void
    {
        if (Routine::count() > 0) {
            return;
        }

        $routine = Routine::create([
            'name' => 'ABC Split',
            'description' => 'Classic 3-day split: Push / Pull / Legs',
            'is_active' => true,
        ]);

        $plan = [
            ['A', 'Chest, Shoulders & Triceps', [
                'Barbell Bench Press', 'Incline Dumbbell Press', 'Overhead Press',
                'Dumbbell Lateral Raise', 'Triceps Pushdown',
            ]],
            ['B', 'Back & Biceps', [
                'Lat Pulldown', 'Seated Cable Row', 'Bent-over Barbell Row',
                'Barbell Curl', 'Dumbbell Hammer Curl',
            ]],
            ['C', 'Legs & Core', [
                'Back Squat', 'Leg Press', 'Romanian Deadlift',
                'Leg Curl', 'Plank',
            ]],
        ];

        foreach ($plan as $i => [$label, $name, $exerciseNames]) {
            $day = $routine->days()->create([
                'label' => $label,
                'name' => $name,
                'order' => $i,
            ]);

            foreach ($exerciseNames as $j => $exName) {
                $exercise = Exercise::where('name', $exName)->first();
                if ($exercise) {
                    $day->exercises()->create([
                        'exercise_id' => $exercise->id,
                        'order' => $j,
                        'target_sets' => 4,
                        'target_reps' => '8-12',
                    ]);
                }
            }
        }
    }
}
