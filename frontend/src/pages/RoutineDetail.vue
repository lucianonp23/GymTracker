<script setup>
import { ref, computed, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import api from '../api'
import Modal from '../components/Modal.vue'

const route = useRoute()
const router = useRouter()
const routine = ref(null)
const exercises = ref([])
const groups = ref([])
const loading = ref(true)

const dayModal = ref(false)
const dayForm = ref({ label: '', name: '' })

const exModal = ref(false)
const exTargetDay = ref(null)
const exPick = ref({ exercise_id: null, target_sets: 4, target_reps: '8-12' })
const exSearch = ref('')
const exGroupFilter = ref(null)

const filteredLibrary = computed(() =>
  exercises.value.filter((e) => {
    const okG = !exGroupFilter.value || e.muscle_group_id === exGroupFilter.value
    const okS = !exSearch.value || e.name.toLowerCase().includes(exSearch.value.toLowerCase())
    return okG && okS
  }),
)

async function load() {
  loading.value = true
  const [r, e, g] = await Promise.all([
    api.get(`/routines/${route.params.id}`),
    api.get('/exercises'),
    api.get('/muscle-groups'),
  ])
  routine.value = r.data
  exercises.value = e.data
  groups.value = g.data
  loading.value = false
}

function openAddDay() {
  const nextLabel = String.fromCharCode(65 + (routine.value.days.length % 26))
  dayForm.value = { label: nextLabel, name: '' }
  dayModal.value = true
}

async function saveDay() {
  if (!dayForm.value.name) return
  await api.post(`/routines/${routine.value.id}/days`, dayForm.value)
  dayModal.value = false
  await load()
}

async function removeDay(day) {
  if (!confirm(`Delete day ${day.label}?`)) return
  await api.delete(`/days/${day.id}`)
  await load()
}

function openAddExercise(day) {
  exTargetDay.value = day
  exPick.value = { exercise_id: null, target_sets: 4, target_reps: '8-12' }
  exSearch.value = ''
  exModal.value = true
}

async function addExercise(ex) {
  await api.post(`/days/${exTargetDay.value.id}/exercises`, {
    exercise_id: ex.id,
    target_sets: exPick.value.target_sets,
    target_reps: exPick.value.target_reps,
  })
  exModal.value = false
  await load()
}

async function removeExercise(re) {
  await api.delete(`/routine-exercises/${re.id}`)
  await load()
}

async function startWorkout(day) {
  const { data } = await api.post('/sessions', { routine_day_id: day.id })
  router.push(`/session/${data.id}`)
}

onMounted(load)
</script>

<template>
  <header class="page-header">
    <button class="btn-ghost" @click="router.back()">‹</button>
    <div v-if="routine">
      <h1>{{ routine.name }}</h1>
      <p>{{ routine.description }}</p>
    </div>
  </header>

  <div v-if="loading" class="empty">Loading…</div>

  <div v-else class="stack">
    <div v-for="day in routine.days" :key="day.id" class="card">
      <div class="row between">
        <h3><span class="badge">{{ day.label }}</span> {{ day.name }}</h3>
        <button class="btn-ghost" @click="removeDay(day)">🗑</button>
      </div>

      <div class="divider"></div>

      <div v-if="!day.exercises.length" class="muted" style="padding:8px 0">No exercises yet.</div>
      <div v-for="re in day.exercises" :key="re.id" class="list-item">
        <div class="spacer">
          <strong>{{ re.exercise.name }}</strong>
          <p>{{ re.target_sets }}×{{ re.target_reps }} · {{ re.exercise.muscle_group?.name }}</p>
        </div>
        <button class="btn-ghost" @click="removeExercise(re)">✕</button>
      </div>

      <div class="row" style="margin-top:12px; gap:8px">
        <button class="btn-sm spacer" @click="openAddExercise(day)">＋ Exercise</button>
        <button class="btn-primary btn-sm spacer" @click="startWorkout(day)">▶ Start</button>
      </div>
    </div>

    <button class="btn-block" @click="openAddDay">＋ Add training day</button>
  </div>

  <!-- Add day modal -->
  <Modal v-if="dayModal" title="New training day" @close="dayModal = false">
    <div class="field">
      <label>Label</label>
      <input v-model="dayForm.label" placeholder="A" maxlength="3" />
    </div>
    <div class="field">
      <label>Name</label>
      <input v-model="dayForm.name" placeholder="Chest & Triceps" />
    </div>
    <button class="btn-primary btn-block" @click="saveDay">Add day</button>
  </Modal>

  <!-- Add exercise modal -->
  <Modal v-if="exModal" :title="`Add to ${exTargetDay?.label}`" @close="exModal = false">
    <div class="row" style="gap:8px; margin-bottom:10px">
      <input v-model.number="exPick.target_sets" type="number" placeholder="Sets" />
      <input v-model="exPick.target_reps" placeholder="Reps (8-12)" />
    </div>
    <input v-model="exSearch" placeholder="🔍 Search…" style="margin-bottom:10px" />
    <div class="scroll-x" style="margin-bottom:10px">
      <span class="pill" :class="{ active: !exGroupFilter }" @click="exGroupFilter = null">All</span>
      <span
        v-for="g in groups" :key="g.id" class="pill"
        :class="{ active: exGroupFilter === g.id }" @click="exGroupFilter = g.id"
      >{{ g.icon }}</span>
    </div>
    <div class="stack" style="max-height:40vh; overflow-y:auto">
      <div v-for="ex in filteredLibrary" :key="ex.id" class="card tap row between" @click="addExercise(ex)">
        <span>{{ ex.name }}</span>
        <span class="muted">＋</span>
      </div>
    </div>
  </Modal>
</template>
