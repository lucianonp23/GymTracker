<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import api from '../api'
import Modal from '../components/Modal.vue'

const route = useRoute()
const router = useRouter()
const session = ref(null)
const loading = ref(true)

// per-exercise input drafts: { [exerciseId]: { weight, reps, duration, distance } }
const drafts = ref({})

// Rest timer
const restLeft = ref(0)
let restInterval = null
const restRunning = computed(() => restLeft.value > 0)

// Add ad-hoc exercise
const exModal = ref(false)
const library = ref([])
const groups = ref([])
const exSearch = ref('')
const exGroupFilter = ref(null)
const extraExercises = ref([]) // ids added beyond the plan

const plannedExercises = computed(() => {
  const planned = session.value?.routine_day?.exercises?.map((re) => re.exercise) ?? []
  const all = [...planned, ...extraExercises.value]
  // de-dupe by id, keep order
  const seen = new Set()
  return all.filter((e) => e && !seen.has(e.id) && seen.add(e.id))
})

const filteredLibrary = computed(() =>
  library.value.filter((e) => {
    const okG = !exGroupFilter.value || e.muscle_group_id === exGroupFilter.value
    const okS = !exSearch.value || e.name.toLowerCase().includes(exSearch.value.toLowerCase())
    return okG && okS
  }),
)

function setsFor(exId) {
  return (session.value?.sets ?? []).filter((s) => s.exercise_id === exId)
}

function targetFor(exId) {
  const re = session.value?.routine_day?.exercises?.find((x) => x.exercise_id === exId)
  return re ? `${re.target_sets ?? '-'}×${re.target_reps ?? '-'}` : null
}

async function load() {
  loading.value = true
  const { data } = await api.get(`/sessions/${route.params.id}`)
  session.value = data
  for (const ex of (data.routine_day?.exercises ?? [])) {
    drafts.value[ex.exercise_id] ??= blankDraft()
  }
  loading.value = false
}

function blankDraft() {
  return { weight: null, reps: null, duration: null, distance: null }
}

async function logSet(ex) {
  const d = drafts.value[ex.id] ?? blankDraft()
  const payload = ex.is_cardio
    ? { exercise_id: ex.id, duration_seconds: (d.duration ?? 0) * 60, distance: d.distance }
    : { exercise_id: ex.id, weight: d.weight, reps: d.reps }
  const { data } = await api.post(`/sessions/${session.value.id}/sets`, payload)
  session.value.sets.push(data)
  if (!ex.is_cardio) startRest(90)
}

async function deleteSet(set) {
  await api.delete(`/sets/${set.id}`)
  session.value.sets = session.value.sets.filter((s) => s.id !== set.id)
}

function startRest(seconds) {
  stopRest()
  restLeft.value = seconds
  restInterval = setInterval(() => {
    restLeft.value--
    if (restLeft.value <= 0) stopRest()
  }, 1000)
}
function stopRest() {
  if (restInterval) clearInterval(restInterval)
  restInterval = null
}
function fmtTimer(s) {
  const m = Math.floor(s / 60)
  return `${m}:${String(s % 60).padStart(2, '0')}`
}

async function openAddExercise() {
  if (!library.value.length) {
    const [e, g] = await Promise.all([api.get('/exercises'), api.get('/muscle-groups')])
    library.value = e.data
    groups.value = g.data
  }
  exModal.value = true
}
function pickExercise(ex) {
  if (!extraExercises.value.find((e) => e.id === ex.id)) {
    extraExercises.value.push(ex)
    drafts.value[ex.id] ??= blankDraft()
  }
  exModal.value = false
}

async function finish() {
  if (!confirm('Finish this workout?')) return
  await api.post(`/sessions/${session.value.id}/finish`)
  router.push('/')
}

onMounted(load)
onUnmounted(stopRest)
</script>

<template>
  <header class="page-header">
    <button class="btn-ghost" @click="router.back()">‹</button>
    <div v-if="session">
      <h1>{{ session.name ?? 'Workout' }}</h1>
      <p>{{ setsFor && session.sets.length }} sets logged</p>
    </div>
  </header>

  <div v-if="loading" class="empty">Loading…</div>

  <template v-else>
    <div v-if="restRunning" class="card row between" style="border-color: var(--primary)">
      <span>⏱ Rest</span>
      <strong style="font-size:1.4rem">{{ fmtTimer(restLeft) }}</strong>
      <button class="btn-sm" @click="stopRest">Skip</button>
    </div>

    <div class="stack" style="margin-top:12px">
      <div v-for="ex in plannedExercises" :key="ex.id" class="card">
        <div class="row between">
          <h3>{{ ex.name }}</h3>
          <span v-if="targetFor(ex.id)" class="badge muted-badge">{{ targetFor(ex.id) }}</span>
        </div>
        <p>{{ ex.muscle_group?.icon }} {{ ex.muscle_group?.name }}</p>

        <div v-for="s in setsFor(ex.id)" :key="s.id" class="list-item">
          <span class="badge muted-badge">{{ s.set_number }}</span>
          <span class="spacer" v-if="!ex.is_cardio">{{ s.weight }} kg × {{ s.reps }}</span>
          <span class="spacer" v-else>{{ Math.round(s.duration_seconds / 60) }} min · {{ s.distance ?? 0 }} km</span>
          <button class="btn-ghost" @click="deleteSet(s)">✕</button>
        </div>

        <div class="row" style="margin-top:10px; gap:8px">
          <template v-if="!ex.is_cardio">
            <input v-model.number="drafts[ex.id].weight" type="number" inputmode="decimal" placeholder="kg" />
            <input v-model.number="drafts[ex.id].reps" type="number" inputmode="numeric" placeholder="reps" />
          </template>
          <template v-else>
            <input v-model.number="drafts[ex.id].duration" type="number" inputmode="numeric" placeholder="min" />
            <input v-model.number="drafts[ex.id].distance" type="number" inputmode="decimal" placeholder="km" />
          </template>
          <button class="btn-primary" style="min-width:64px" @click="logSet(ex)">✓</button>
        </div>
      </div>
    </div>

    <button class="btn-block" style="margin-top:14px" @click="openAddExercise">＋ Add exercise</button>
    <button class="btn-primary btn-block" style="margin-top:10px" @click="finish">🏁 Finish workout</button>
  </template>

  <Modal v-if="exModal" title="Add exercise" @close="exModal = false">
    <input v-model="exSearch" placeholder="🔍 Search…" style="margin-bottom:10px" />
    <div class="scroll-x" style="margin-bottom:10px">
      <span class="pill" :class="{ active: !exGroupFilter }" @click="exGroupFilter = null">All</span>
      <span
        v-for="g in groups" :key="g.id" class="pill"
        :class="{ active: exGroupFilter === g.id }" @click="exGroupFilter = g.id"
      >{{ g.icon }}</span>
    </div>
    <div class="stack" style="max-height:45vh; overflow-y:auto">
      <div v-for="ex in filteredLibrary" :key="ex.id" class="card tap row between" @click="pickExercise(ex)">
        <span>{{ ex.name }}</span>
        <span class="muted">＋</span>
      </div>
    </div>
  </Modal>
</template>
