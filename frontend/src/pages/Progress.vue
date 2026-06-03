<script setup>
import { ref, computed, onMounted, watch } from 'vue'
import api from '../api'
import LineChart from '../components/LineChart.vue'

const exercises = ref([])
const selectedId = ref(null)
const data = ref(null)
const loading = ref(false)
const metric = ref('max_weight') // max_weight | volume | estimated_1rm

const metricLabels = {
  max_weight: 'Max weight (kg)',
  volume: 'Volume (kg)',
  estimated_1rm: 'Est. 1RM (kg)',
}

const chartLabels = computed(() =>
  (data.value?.points ?? []).map((p) =>
    new Date(p.date).toLocaleDateString(undefined, { day: '2-digit', month: 'short' }),
  ),
)

const chartDatasets = computed(() => [{
  label: metricLabels[metric.value],
  data: (data.value?.points ?? []).map((p) => p[metric.value]),
  borderColor: '#818cf8',
  backgroundColor: 'rgba(99,102,241,.2)',
  fill: true,
  tension: 0.3,
  pointRadius: 4,
}])

async function loadExercise() {
  if (!selectedId.value) return
  loading.value = true
  try {
    data.value = (await api.get(`/progress/exercise/${selectedId.value}`)).data
  } finally {
    loading.value = false
  }
}

watch(selectedId, loadExercise)

onMounted(async () => {
  exercises.value = (await api.get('/exercises')).data
  if (exercises.value.length) {
    selectedId.value = exercises.value[0].id
  }
})
</script>

<template>
  <header class="page-header">
    <div>
      <h1>Progress</h1>
      <p>Track your strength over time</p>
    </div>
  </header>

  <div class="field">
    <label>Exercise</label>
    <select v-model="selectedId">
      <option v-for="e in exercises" :key="e.id" :value="e.id">{{ e.name }}</option>
    </select>
  </div>

  <div class="scroll-x" style="margin-bottom:12px">
    <span
      v-for="(label, key) in metricLabels" :key="key"
      class="pill" :class="{ active: metric === key }" @click="metric = key"
    >{{ label }}</span>
  </div>

  <div v-if="loading" class="empty">Loading…</div>

  <template v-else-if="data">
    <div class="grid cols-2" style="margin-bottom:12px">
      <div class="card stat">
        <span class="value">{{ data.personal_record }} kg</span>
        <span class="label">Personal record</span>
      </div>
      <div class="card stat">
        <span class="value">{{ data.points.length }}</span>
        <span class="label">Sessions logged</span>
      </div>
    </div>

    <div v-if="data.points.length" class="card">
      <LineChart :labels="chartLabels" :datasets="chartDatasets" />
    </div>
    <div v-else class="empty">No data yet — log this exercise in a workout.</div>
  </template>
</template>
