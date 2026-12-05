<script setup lang="ts">
import { computed, onMounted, onUnmounted, ref } from 'vue'

const accreditationDate = Date.parse('2027-05-09T00:00:00+08:00')
const now = ref(Date.now())
let countdownTimer: number | undefined

const countdownText = computed(() => {
  const totalSeconds = Math.max(0, Math.floor((accreditationDate - now.value) / 1000))
  const days = Math.floor(totalSeconds / 86_400)
  const hours = Math.floor((totalSeconds % 86_400) / 3_600)
  const minutes = Math.floor((totalSeconds % 3_600) / 60)
  const seconds = totalSeconds % 60
  const pad = (value: number, length = 2) => String(value).padStart(length, '0')

  return `${pad(days, 3)}:${pad(hours)}:${pad(minutes)}:${pad(seconds)}`
})

onMounted(() => {
  countdownTimer = window.setInterval(() => { now.value = Date.now() }, 1000)
})

onUnmounted(() => {
  if (countdownTimer !== undefined) window.clearInterval(countdownTimer)
})
</script>

<template>
  <div class="tv-countdown-group" aria-label="Menjelang Akreditasi TMJ">
    <strong class="tv-countdown-label">Menjelang Akreditasi TMJ</strong>
    <time class="tv-countdown" :aria-label="`${countdownText} menuju akreditasi TMJ`">{{ countdownText }}</time>
  </div>
</template>
