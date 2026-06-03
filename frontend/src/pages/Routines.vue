<script setup>
import { ref, onMounted } from 'vue'
import api from '../api'
import Modal from '../components/Modal.vue'

const routines = ref([])
const loading = ref(true)
const showModal = ref(false)
const form = ref({ name: '', description: '', is_active: true })
const saving = ref(false)

async function load() {
  loading.value = true
  routines.value = (await api.get('/routines')).data
  loading.value = false
}

async function save() {
  if (!form.value.name) return
  saving.value = true
  try {
    await api.post('/routines', form.value)
    showModal.value = false
    form.value = { name: '', description: '', is_active: true }
    await load()
  } finally {
    saving.value = false
  }
}

async function setActive(routine) {
  await api.put(`/routines/${routine.id}`, { is_active: true })
  await load()
}

onMounted(load)
</script>

<template>
  <header class="page-header">
    <div>
      <h1>Routines</h1>
      <p>Your training splits (ABC, PPL, full body…)</p>
    </div>
  </header>

  <div v-if="loading" class="empty">Loading…</div>
  <div v-else-if="!routines.length" class="empty">
    No routines yet. Tap ＋ to create your first split.
  </div>

  <div v-else class="stack">
    <div v-for="r in routines" :key="r.id" class="card">
      <div class="row between">
        <router-link :to="`/routines/${r.id}`" class="spacer">
          <h3>{{ r.name }} <span v-if="r.is_active" class="badge">active</span></h3>
          <p>{{ r.description }}</p>
          <p>{{ r.days_count }} days</p>
        </router-link>
        <router-link :to="`/routines/${r.id}`" class="btn-ghost">✏️</router-link>
      </div>
      <button v-if="!r.is_active" class="btn-sm btn-block" style="margin-top:10px" @click="setActive(r)">
        Set as active
      </button>
    </div>
  </div>

  <button class="fab" @click="showModal = true">＋</button>

  <Modal v-if="showModal" title="New routine" @close="showModal = false">
    <div class="field">
      <label>Name</label>
      <input v-model="form.name" placeholder="e.g. Push / Pull / Legs" />
    </div>
    <div class="field">
      <label>Description (optional)</label>
      <input v-model="form.description" placeholder="6-day hypertrophy split" />
    </div>
    <label class="row" style="gap:10px; margin-bottom:16px">
      <input type="checkbox" v-model="form.is_active" style="width:auto; min-height:auto" />
      <span>Set as active routine</span>
    </label>
    <button class="btn-primary btn-block" :disabled="saving" @click="save">Create routine</button>
  </Modal>
</template>
