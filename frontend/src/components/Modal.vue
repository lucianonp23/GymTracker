<script setup>
defineProps({ title: String })
const emit = defineEmits(['close'])
</script>

<template>
  <div class="modal-backdrop" @click.self="emit('close')">
    <div class="modal">
      <div class="row between" style="margin-bottom: 12px">
        <h3>{{ title }}</h3>
        <button class="btn-ghost" @click="emit('close')">✕</button>
      </div>
      <slot />
    </div>
  </div>
</template>
