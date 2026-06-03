<?php

namespace Database\Seeders;

use App\Models\Exercise;
use App\Models\MuscleGroup;
use Illuminate\Database\Seeder;

class ExerciseLibrarySeeder extends Seeder
{
    public function run(): void
    {
        $groups = [
            'chest'     => ['name' => 'Chest',     'icon' => '🫀'],
            'back'      => ['name' => 'Back',      'icon' => '🔙'],
            'legs'      => ['name' => 'Legs',      'icon' => '🦵'],
            'shoulders' => ['name' => 'Shoulders', 'icon' => '🤷'],
            'biceps'    => ['name' => 'Biceps',    'icon' => '💪'],
            'triceps'   => ['name' => 'Triceps',   'icon' => '🦾'],
            'abs'       => ['name' => 'Abs / Core', 'icon' => '🧱'],
            'cardio'    => ['name' => 'Cardio',    'icon' => '🏃'],
        ];

        $exercises = [
            'chest' => [
                ['Barbell Bench Press', 'Barbell'],
                ['Incline Dumbbell Press', 'Dumbbell'],
                ['Chest Fly (Machine)', 'Machine'],
                ['Cable Crossover', 'Cable'],
                ['Push-up', 'Bodyweight'],
            ],
            'back' => [
                ['Deadlift', 'Barbell'],
                ['Pull-up', 'Bodyweight'],
                ['Lat Pulldown', 'Cable'],
                ['Seated Cable Row', 'Cable'],
                ['Bent-over Barbell Row', 'Barbell'],
            ],
            'legs' => [
                ['Back Squat', 'Barbell'],
                ['Leg Press', 'Machine'],
                ['Romanian Deadlift', 'Barbell'],
                ['Leg Extension', 'Machine'],
                ['Leg Curl', 'Machine'],
                ['Standing Calf Raise', 'Machine'],
            ],
            'shoulders' => [
                ['Overhead Press', 'Barbell'],
                ['Dumbbell Lateral Raise', 'Dumbbell'],
                ['Face Pull', 'Cable'],
                ['Rear Delt Fly', 'Dumbbell'],
            ],
            'biceps' => [
                ['Barbell Curl', 'Barbell'],
                ['Dumbbell Hammer Curl', 'Dumbbell'],
                ['Preacher Curl', 'Machine'],
                ['Cable Curl', 'Cable'],
            ],
            'triceps' => [
                ['Triceps Pushdown', 'Cable'],
                ['Overhead Triceps Extension', 'Dumbbell'],
                ['Close-grip Bench Press', 'Barbell'],
                ['Dips', 'Bodyweight'],
            ],
            'abs' => [
                ['Plank', 'Bodyweight'],
                ['Hanging Leg Raise', 'Bodyweight'],
                ['Cable Crunch', 'Cable'],
                ['Russian Twist', 'Bodyweight'],
            ],
            'cardio' => [
                ['Treadmill Run', 'Machine', true],
                ['Stationary Bike', 'Machine', true],
                ['Rowing Machine', 'Machine', true],
                ['Elliptical', 'Machine', true],
                ['Jump Rope', 'Bodyweight', true],
            ],
        ];

        foreach ($groups as $slug => $data) {
            $group = MuscleGroup::firstOrCreate(
                ['slug' => $slug],
                ['name' => $data['name'], 'icon' => $data['icon']],
            );

            foreach ($exercises[$slug] as $ex) {
                Exercise::firstOrCreate(
                    ['name' => $ex[0], 'muscle_group_id' => $group->id],
                    [
                        'equipment' => $ex[1] ?? null,
                        'is_cardio' => $ex[2] ?? false,
                    ],
                );
            }
        }
    }
}
