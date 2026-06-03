# GymTracker 💪

Personal gym companion: build your training split, follow it at the gym, log every
set, and watch your strength and bodyweight progress over time. Built mobile-first
as an installable PWA, with a decoupled Laravel JSON API so a native iOS client can
reuse it later.

## Stack
- **Backend** — Laravel 13 REST/JSON API (`backend/`), SQLite database.
- **Frontend** — Vue 3 (`<script setup>`) + Vite, vue-router, Chart.js, installable
  PWA (`frontend/`).

## Features implemented
- **Exercise library** organized by muscle group (chest, back, legs, shoulders,
  biceps, triceps, abs/core, cardio) — searchable, filterable, add/remove your own.
- **Routines / splits** — create any split (ABC, PPL, full body…), add training days
  (A/B/C…), assign exercises with target sets/reps. One routine is "active".
- **Workout session mode** — start a day, log sets (weight × reps, or duration/distance
  for cardio), built-in rest timer, add ad-hoc exercises, finish the session.
- **Progress charts** — per-exercise max weight / volume / estimated 1RM over time,
  with personal records.
- **Body metrics** — log bodyweight & body fat over time with a trend chart.
- **Dashboard** — weekly/total stats, quick-start the active routine's days, top PRs,
  recent workouts.

## Getting started

### Backend
```bash
cd backend
composer install            # first time only
php artisan migrate --seed  # creates SQLite db + seeds library & a sample ABC split
php artisan serve           # http://127.0.0.1:8000
```

### Frontend
```bash
cd frontend
npm install                 # first time only
npm run dev                 # http://localhost:5173  (proxies /api -> :8000)
```

Open http://localhost:5173. On iPhone Safari, use **Share → Add to Home Screen** to
install it as an app.

### Production build
```bash
cd frontend && npm run build   # outputs to frontend/dist
```
Set `VITE_API_BASE` to your deployed API URL when building for production.

## Data model
`MuscleGroup` → `Exercise` · `Routine` → `RoutineDay` → `RoutineExercise` ·
`WorkoutSession` → `WorkoutSet` · `BodyMetric`.

## Notes
- The app is currently **single-user** (no auth) since it's a personal tool. The API
  is structured so authentication (Laravel Sanctum) and a `User` relation can be added
  later without reworking the schema.
- Roadmap (see `CLAUDE.md`): AI personal trainer chatbot, Apple Health/HealthKit sync,
  offline-first sync, templates & sharing.
