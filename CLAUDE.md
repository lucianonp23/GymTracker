# GymTracker

## Purpose
A personal gym companion app to organize workouts, log lifted weights, and track
physical progress over time. Focused on two goals: **muscle development** and
**cardiovascular improvement**. The app should be simple enough to use mid-workout,
at the gym, on a phone.

## Core Requirements
- **Training splits**: let the user define their own split (ABC, ABCDE, push/pull/legs,
  full body, etc.) and assign exercises to each day.
- **Exercise library**: a catalog of exercises organized by muscle region
  (chest, back, legs, biceps, triceps, shoulders, abs, cardio, ...). Each exercise
  should carry a name, target muscle group, and optionally equipment, instructions,
  and a demonstration image/video.
- **Personal workout list**: the user can add exercises from the library into their
  own routine and follow it while training.
- **Progress tracking**: log every set — weight, reps, and date — per exercise.
  Keep a full history of lifted weights.
- **Progress charts**: a dedicated area with graphical display of progress over time
  (weight/volume per exercise, personal records, body metrics).
- **iOS integration**: full, native-feeling experience on iPhone/iOS.

## Further Implementations (roadmap)
- **AI personal trainer**: integrate a chatbot with training expertise so the user
  has a virtual personal trainer available in-app (suggest routines, correct form,
  answer questions, adjust loads).

## Suggested Additional Features
These are proposals to consider — confirm with the user before building anything beyond
the core requirements above.
- **Rest timer** between sets, with notifications.
- **Workout session mode**: start a session, check off sets as you go, see last
  session's numbers for each exercise to beat them.
- **Personal records (PRs)** detection and history per exercise.
- **Body metrics**: bodyweight, measurements, and progress photos over time.
- **Cardio tracking**: duration, distance, calories, heart rate (tie into the
  cardiovascular goal).
- **Templates & sharing**: reusable routine templates.
- **Apple Health / HealthKit sync** for workouts, heart rate, and weight.
- **Offline support**: gym Wi-Fi is unreliable; log workouts offline and sync later.

## Tech Stack
- **Backend**: Laravel (REST/JSON API).
- **Frontend**: Vue.js (SPA / PWA).
- **iOS**: deliver to iPhone. Start as a responsive PWA installable to the home
  screen; consider Capacitor/native wrapper or a native client later for deeper
  HealthKit and notification integration.

## Architecture Notes
- Backend exposes a JSON API; the Vue frontend consumes it. Keep them decoupled so
  an iOS client can reuse the same API.
- Suggested core entities: `User`, `MuscleGroup`, `Exercise`, `Routine` (the split),
  `RoutineDay` (A/B/C...), `RoutineExercise`, `WorkoutSession`, `WorkoutSet`
  (weight, reps, timestamp), and `BodyMetric`.

## Conventions
- Backend: follow Laravel conventions (Eloquent models, migrations, form requests,
  resource controllers, API resources). Run `php artisan test` for tests.
- Frontend: Vue 3 with Composition API and `<script setup>`. Keep components small
  and focused.
- Write tests for new backend endpoints and meaningful frontend logic.
- Keep mobile-first and touch-friendly UI: large tap targets, minimal typing,
  usable one-handed at the gym.

## Notes for the assistant
- Prioritize the **Core Requirements** before the roadmap or suggested features.
- When a suggested feature is picked up, confirm scope with the user first.
- This is a personal project; favor clear, maintainable code over premature scaling.
