<script setup>
import { ref, computed, onMounted } from 'vue'
import api from '../api'
import Modal from '../components/Modal.vue'

const groups = ref([])
const exercises = ref([])
const selectedGroup = ref(null)
const search = ref('')
const loading = ref(true)

const showModal = ref(false)
const form = ref({ name: '', muscle_group_id: null, equipment: '', instructions: '', is_cardio: false })
const saving = ref(false)

const filtered = computed(() => {
  return exercises.value.filter((e) => {
    const okGroup = !selectedGroup.value || e.muscle_group_id === selectedGroup.value
    const okSearch = !search.value || e.name.toLowerCase().includes(search.value.toLowerCase())
    return okGroup && okSearch
  })
})

async function load() {
  loading.value = true
  const [g, e] = await Promise.all([api.get('/muscle-groups'), api.get('/exercises')])
  groups.value = g.data
  exercises.value = e.data
  loading.value = false
}

function openCreate() {
  form.value = {
    name: '', muscle_group_id: selectedGroup.value ?? groups.value[0]?.id,
    equipment: '', instructions: '', is_cardio: false,
  }
  showModal.value = true
}

async function save() {
  if (!form.value.name || !form.value.muscle_group_id) return
  saving.value = true
  try {
    const { data } = await api.post('/exercises', form.value)
    exercises.value.push(data)
    showModal.value = false
  } finally {
    saving.value = false
  }
}

async function remove(ex) {
  if (!confirm(`Delete "${ex.name}"?`)) return
  await api.delete(`/exercises/${ex.id}`)
  exercises.value = exercises.value.filter((e) => e.id !== ex.id)
}

onMounted(load)
</script>

<template>
  <header class="page-header">
    <div>
      <h1>Exercise library</h1>
      <p>{{ exercises.length }} exercises by muscle group</p>
    </div>
  </header>

  <input v-model="search" placeholder="🔍 Search exercises…" />

  <div class="scroll-x" style="margin: 12px 0">
    <span class="pill" :class="{ active: !selectedGroup }" @click="selectedGroup = null">All</span>
    <span
      v-for="g in groups"
      :key="g.id"
      class="pill"
      :class="{ active: selectedGroup === g.id }"
      @click="selectedGroup = g.id"
    >
      {{ g.icon }} {{ g.name }}
    </span>
  </div>

  <div v-if="loading" class="empty">Loading…</div>
  <div v-else-if="!filtered.length" class="empty">No exercises found.</div>

  <div v-else class="stack">
    <div v-for="ex in filtered" :key="ex.id" class="card row between">
      <div>
        <h3>{{ ex.name }}</h3>
        <p>
          {{ ex.muscle_group?.icon }} {{ ex.muscle_group?.name }}
          <span v-if="ex.equipment"> · {{ ex.equipment }}</span>
          <span v-if="ex.is_cardio"> · cardio</span>
        </p>
      </div>
      <button class="btn-ghost" @click="remove(ex)">🗑</button>
    </div>
  </div>

  <button class="fab" @click="openCreate">＋</button>

  <Modal v-if="showModal" title="New exercise" @close="showModal = false">
    <div class="field">
      <label>Name</label>
      <input v-model="form.name" placeholder="e.g. Incline Bench Press" />
    </div>
    <div class="field">
      <label>Muscle group</label>
      <select v-model="form.muscle_group_id">
        <option v-for="g in groups" :key="g.id" :value="g.id">{{ g.name }}</option>
      </select>
    </div>
    <div class="field">
      <label>Equipment</label>
      <input v-model="form.equipment" placeholder="Barbell, Dumbbell, Machine…" />
    </div>
    <div class="field">
      <label>Instructions (optional)</label>
      <textarea v-model="form.instructions" rows="3"></textarea>
    </div>
    <label class="row" style="gap:10px; margin-bottom:16px">
      <input type="checkbox" v-model="form.is_cardio" style="width:auto; min-height:auto" />
      <span>This is a cardio exercise</span>
    </label>
    <button class="btn-primary btn-block" :disabled="saving" @click="save">Save exercise</button>
  </Modal>
</template>
