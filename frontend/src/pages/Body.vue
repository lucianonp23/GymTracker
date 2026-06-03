<script setup>
import { ref, computed, onMounted } from 'vue'
import api from '../api'
import Modal from '../components/Modal.vue'
import LineChart from '../components/LineChart.vue'

const metrics = ref([])
const loading = ref(true)
const showModal = ref(false)
const saving = ref(false)
const form = ref(blankForm())

function blankForm() {
  return { recorded_at: new Date().toISOString().slice(0, 10), weight: null, body_fat: null, notes: '' }
}

const sorted = computed(() => [...metrics.value].sort((a, b) => new Date(b.recorded_at) - new Date(a.recorded_at)))

const chartLabels = computed(() =>
  metrics.value.map((m) => new Date(m.recorded_at).toLocaleDateString(undefined, { day: '2-digit', month: 'short' })),
)
const chartDatasets = computed(() => [{
  label: 'Bodyweight (kg)',
  data: metrics.value.map((m) => m.weight),
  borderColor: '#22c55e',
  backgroundColor: 'rgba(34,197,94,.2)',
  fill: true,
  tension: 0.3,
  pointRadius: 4,
}])

async function load() {
  loading.value = true
  metrics.value = (await api.get('/body-metrics')).data
  loading.value = false
}

async function save() {
  if (!form.value.recorded_at) return
  saving.value = true
  try {
    await api.post('/body-metrics', form.value)
    showModal.value = false
    form.value = blankForm()
    await load()
  } finally {
    saving.value = false
  }
}

async function remove(m) {
  if (!confirm('Delete this entry?')) return
  await api.delete(`/body-metrics/${m.id}`)
  await load()
}

onMounted(load)
</script>

<template>
  <header class="page-header">
    <div>
      <h1>Body metrics</h1>
      <p>Weight & body composition over time</p>
    </div>
  </header>

  <div v-if="loading" class="empty">Loading…</div>

  <template v-else>
    <div v-if="metrics.length" class="card" style="margin-bottom:12px">
      <LineChart :labels="chartLabels" :datasets="chartDatasets" />
    </div>

    <div v-if="!sorted.length" class="empty">No entries yet. Tap ＋ to log your weight.</div>
    <div v-else class="stack">
      <div v-for="m in sorted" :key="m.id" class="card row between">
        <div>
          <h3>{{ m.weight }} kg <span v-if="m.body_fat" class="muted">· {{ m.body_fat }}% bf</span></h3>
          <p>{{ new Date(m.recorded_at).toLocaleDateString() }} <span v-if="m.notes">· {{ m.notes }}</span></p>
        </div>
        <button class="btn-ghost" @click="remove(m)">🗑</button>
      </div>
    </div>
  </template>

  <button class="fab" @click="showModal = true">＋</button>

  <Modal v-if="showModal" title="Log body metric" @close="showModal = false">
    <div class="field">
      <label>Date</label>
      <input v-model="form.recorded_at" type="date" />
    </div>
    <div class="row" style="gap:10px">
      <div class="field spacer">
        <label>Weight (kg)</label>
        <input v-model.number="form.weight" type="number" inputmode="decimal" />
      </div>
      <div class="field spacer">
        <label>Body fat (%)</label>
        <input v-model.number="form.body_fat" type="number" inputmode="decimal" />
      </div>
    </div>
    <div class="field">
      <label>Notes (optional)</label>
      <input v-model="form.notes" />
    </div>
    <button class="btn-primary btn-block" :disabled="saving" @click="save">Save entry</button>
  </Modal>
</template>
