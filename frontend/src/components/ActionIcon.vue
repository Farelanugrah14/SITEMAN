<script setup lang="ts">
defineProps<{ type: 'edit' | 'delete' }>()
</script>

<template>
  <svg v-if="type === 'edit'" class="action-icon" viewBox="0 0 24 24" aria-hidden="true">
    <path d="M12 20h9" />
    <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z" />
  </svg>
  <svg v-else class="action-icon" viewBox="0 0 24 24" aria-hidden="true">
    <path d="M4 7h16M10 11v6m4-6v6M5.5 7l1 14h11l1-14M9 7V4h6v3" />
  </svg>
</template>

<style scoped>
.action-icon { display: inline-block; width: 13px; height: 13px; flex: 0 0 auto; fill: none; stroke: currentColor; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; vertical-align: middle; }
</style>
