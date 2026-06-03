<script setup>
const nav = [
  { to: '/', icon: '🏠', label: 'Home' },
  { to: '/library', icon: '📚', label: 'Exercises' },
  { to: '/routines', icon: '🗓️', label: 'Routines' },
  { to: '/progress', icon: '📈', label: 'Progress' },
  { to: '/body', icon: '⚖️', label: 'Body' },
]
</script>

<template>
  <div class="app-shell">
    <router-view v-slot="{ Component }">
      <component :is="Component" />
    </router-view>
  </div>

  <nav class="bottom-nav">
    <router-link v-for="item in nav" :key="item.to" :to="item.to">
      <span class="ico">{{ item.icon }}</span>
      <span>{{ item.label }}</span>
    </router-link>
  </nav>
</template>
