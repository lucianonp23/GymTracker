<script setup>
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import api from '../api'

const router = useRouter()
const stats = ref(null)
const activeRoutine = ref(null)
const loading = ref(true)
const starting = ref(false)

async function load() {
  loading.value = true
  const [dash, routines] = await Promise.all([
    api.get('/progress/dashboard'),
    api.get('/routines'),
  ])
  stats.value = dash.data
  const active = routines.data.find((r) => r.is_active) ?? routines.data[0]
  if (active) {
    activeRoutine.value = (await api.get(`/routines/${active.id}`)).data
  }
  loading.value = false
}

async function startWorkout(day) {
  starting.value = true
  try {
    const { data } = await api.post('/sessions', { routine_day_id: day.id })
    router.push(`/session/${data.id}`)
  } finally {
    starting.value = false
  }
}

function fmtDate(d) {
  return new Date(d).toLocaleDateString(undefined, { day: '2-digit', month: 'short' })
}

onMounted(load)
</script>

<template>
  <header class="page-header">
    <div>
      <h1>GymTracker 💪</h1>
      <p>Let's beat last session.</p>
    </div>
  </header>

  <div v-if="loading" class="empty">Loading…</div>

  <template v-else>
    <div class="grid cols-3">
      <div class="card stat">
        <span class="value">{{ stats.sessions_this_week }}</span>
        <span class="label">This week</span>
      </div>
      <div class="card stat">
        <span class="value">{{ stats.total_sessions }}</span>
        <span class="label">Workouts</span>
      </div>
      <div class="card stat">
        <span class="value">{{ Math.round(stats.total_volume / 1000) }}t</span>
        <span class="label">Volume</span>
      </div>
    </div>

    <template v-if="activeRoutine">
      <h2>{{ activeRoutine.name }} — start a day</h2>
      <div class="scroll-x">
        <div
          v-for="day in activeRoutine.days"
          :key="day.id"
          class="card tap"
          style="min-width: 180px"
          @click="startWorkout(day)"
        >
          <div class="row between">
            <span class="badge">{{ day.label }}</span>
            <span class="muted" style="font-size:.8rem">{{ day.exercises.length }} ex.</span>
          </div>
          <h3 style="margin-top:8px">{{ day.name }}</h3>
          <button class="btn-primary btn-block btn-sm" style="margin-top:10px" :disabled="starting">
            ▶ Start
          </button>
        </div>
      </div>
    </template>
    <div v-else class="card center">
      <p>No routine yet.</p>
      <router-link to="/routines" class="btn btn-primary" style="margin-top:8px">Create a routine</router-link>
    </div>

    <h2>Top personal records</h2>
    <div v-if="stats.top_records.length" class="card">
      <div v-for="(r, i) in stats.top_records" :key="i" class="list-item">
        <span class="badge muted-badge">#{{ i + 1 }}</span>
        <span class="spacer">{{ r.exercise }}</span>
        <strong>{{ r.weight }} kg × {{ r.reps }}</strong>
      </div>
    </div>
    <div v-else class="empty">Log some sets to see your PRs.</div>

    <h2>Recent workouts</h2>
    <div v-if="stats.recent_sessions.length" class="stack">
      <router-link
        v-for="s in stats.recent_sessions"
        :key="s.id"
        :to="`/session/${s.id}`"
        class="card tap row between"
      >
        <div>
          <h3>{{ s.name ?? 'Workout' }}</h3>
          <p>{{ fmtDate(s.started_at) }} · {{ s.sets_count }} sets</p>
        </div>
        <span class="muted">›</span>
      </router-link>
    </div>
    <div v-else class="empty">No workouts logged yet.</div>
  </template>
</template>
