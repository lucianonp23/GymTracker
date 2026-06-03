<?php

use App\Http\Controllers\Api\BodyMetricController;
use App\Http\Controllers\Api\ExerciseController;
use App\Http\Controllers\Api\MuscleGroupController;
use App\Http\Controllers\Api\ProgressController;
use App\Http\Controllers\Api\RoutineController;
use App\Http\Controllers\Api\RoutineDayController;
use App\Http\Controllers\Api\RoutineExerciseController;
use App\Http\Controllers\Api\WorkoutSessionController;
use App\Http\Controllers\Api\WorkoutSetController;
use Illuminate\Support\Facades\Route;

// Exercise library
Route::get('muscle-groups', [MuscleGroupController::class, 'index']);
Route::apiResource('exercises', ExerciseController::class);

// Routines (splits) and their days/exercises
Route::apiResource('routines', RoutineController::class);
Route::post('routines/{routine}/days', [RoutineDayController::class, 'store']);
Route::match(['put', 'patch'], 'days/{day}', [RoutineDayController::class, 'update']);
Route::delete('days/{day}', [RoutineDayController::class, 'destroy']);
Route::post('days/{day}/exercises', [RoutineExerciseController::class, 'store']);
Route::match(['put', 'patch'], 'routine-exercises/{routineExercise}', [RoutineExerciseController::class, 'update']);
Route::delete('routine-exercises/{routineExercise}', [RoutineExerciseController::class, 'destroy']);

// Workout sessions + sets
Route::apiResource('sessions', WorkoutSessionController::class)->parameters(['sessions' => 'session']);
Route::post('sessions/{session}/finish', [WorkoutSessionController::class, 'finish']);
Route::post('sessions/{session}/sets', [WorkoutSetController::class, 'store']);
Route::match(['put', 'patch'], 'sets/{set}', [WorkoutSetController::class, 'update']);
Route::delete('sets/{set}', [WorkoutSetController::class, 'destroy']);

// Body metrics
Route::apiResource('body-metrics', BodyMetricController::class)->parameters(['body-metrics' => 'bodyMetric'])->except(['show']);

// Progress / charts
Route::get('progress/dashboard', [ProgressController::class, 'dashboard']);
Route::get('progress/exercise/{exercise}', [ProgressController::class, 'exercise']);
