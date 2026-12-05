<script setup lang="ts">
import { computed, onMounted, onUnmounted, ref } from 'vue'
import TvCountdownGroup from './TvCountdownGroup.vue'

const emit = defineEmits<{ (event: 'cycle-complete'): void }>()

type Achievement = {
  id: number
  event: string
  division: string
  title: string
  team: string
  category: string
  level: string
  award: string
  date: string
  year: string
  description: string
  image: string
}

const key = 'siteman-prestasi-v1'
const achievements = ref<Achievement[]>([])
const page = ref(0)
const now = ref(new Date())
const tickerItems = ref(['Informasi terbaru Teknik Multimedia dan Jaringan.'])
const tickerSpeed = ref(5)
const perPage = 4
const pageCount = computed(() => Math.max(1, Math.ceil(achievements.value.length / perPage)))
const visibleAchievements = computed(() => achievements.value.slice(page.value * perPage, (page.value + 1) * perPage))
const clockText = computed(() => new Intl.DateTimeFormat('en-GB', { hour: '2-digit', minute: '2-digit', second: '2-digit', hourCycle: 'h23', timeZone: 'Asia/Makassar' }).format(now.value))
const dateText = computed(() => new Intl.DateTimeFormat('en-GB', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric', timeZone: 'Asia/Makassar' }).format(now.value).toLocaleUpperCase('en-GB'))
const tickerDuration = computed(() => `${Math.round(75 - (tickerSpeed.value - 1) * 6.5)}s`)
let clockTimer: number | undefined
let carouselTimer: number | undefined

function loadSavedData() {
  try {
    const saved = localStorage.getItem(key)
    if (saved) {
      const parsed = JSON.parse(saved) as Achievement[]
      if (Array.isArray(parsed)) achievements.value = parsed
    }
    const info = localStorage.getItem('siteman-information-v1')
    if (info) {
      const parsed = JSON.parse(info) as { runningText?: string; speed?: number }
      if (parsed.runningText?.trim()) tickerItems.value = [parsed.runningText]
      if (typeof parsed.speed === 'number') tickerSpeed.value = parsed.speed
    }
    page.value = Math.min(page.value, pageCount.value - 1)
  } catch { /* keep the current TV content */ }
}

function formattedDate(item: Achievement) {
  if (item.date) return new Date(`${item.date}T00:00:00`).toLocaleDateString('id-ID', { day: '2-digit', month: 'long', year: 'numeric' })
  return item.year || item.event
}

function iconFor(item: Achievement) {
  if (item.category === 'PKM') return '♻'
  if (item.event.toLocaleLowerCase('id-ID').includes('olivia')) return '🏁'
  return '🏆'
}

onMounted(() => {
  loadSavedData()
  clockTimer = window.setInterval(() => { now.value = new Date() }, 1000)
  carouselTimer = window.setInterval(() => {
    const nextPage = (page.value + 1) % pageCount.value
    page.value = nextPage
    if (nextPage === 0) emit('cycle-complete')
  }, 10000)
  window.addEventListener('storage', loadSavedData)
})

onUnmounted(() => {
  if (clockTimer) window.clearInterval(clockTimer)
  if (carouselTimer) window.clearInterval(carouselTimer)
  window.removeEventListener('storage', loadSavedData)
})
</script>

<template>
  <main class="tv-screen tv-prestasi-screen">
    <header class="tv-header">
      <div class="tv-brand"><img src="/tmj-logo.png" alt="Logo TMJ"><div><h1>Teknik Multimedia dan Jaringan</h1><p>Politeknik Negeri Ujung Pandang</p></div></div>
      <div class="tv-clock"><strong>{{ clockText }}</strong><span>{{ dateText }}</span></div>
    </header>

    <section class="tv-prestasi-board">
      <header class="tv-prestasi-heading">
        <h2>PRESTASI MAHASISWA</h2>
        <div class="tv-prestasi-dots" aria-label="Halaman prestasi">
          <button v-for="index in pageCount" :key="index" :class="{ active: page === index - 1 }" :aria-label="`Halaman ${index}`" @click="page = index - 1"></button>
        </div>
      </header>
      <section class="tv-prestasi-grid" aria-label="Daftar prestasi mahasiswa">
        <article v-for="(item, index) in visibleAchievements" :key="item.id" class="tv-prestasi-card">
          <div class="tv-prestasi-image" :class="`tone-${(page * perPage + index) % 4}`">
            <img v-if="item.image" :src="item.image" :alt="`Dokumentasi ${item.event}`">
            <span v-else class="tv-prestasi-icon">{{ iconFor(item) }}</span>
            <span class="tv-prestasi-level">{{ item.level || item.category }}</span>
          </div>
          <div class="tv-prestasi-content">
            <time>{{ formattedDate(item) }}</time>
            <h3>{{ item.title || item.event }}</h3>
            <strong v-if="item.division" class="tv-prestasi-division">{{ item.division }}</strong>
            <span v-if="item.award || item.team" class="tv-prestasi-award">{{ [item.award, item.team].filter(Boolean).join(' · ') }}</span>
            <p>{{ item.description }}</p>
          </div>
        </article>
        <div v-if="!achievements.length" class="tv-prestasi-empty">Belum ada prestasi yang ditambahkan.</div>
      </section>
    </section>

    <footer class="tv-footer tv-prestasi-footer">
      <div class="tv-announcement"><strong class="tv-ticker-label">PENGUMUMAN</strong><div class="tv-ticker"><div class="tv-ticker-track" :style="{ animationDuration: tickerDuration }"><span v-for="(item, index) in tickerItems" :key="`${index}-${item}`">• {{ item }}</span></div></div></div>
      <TvCountdownGroup />
    </footer>
  </main>
</template>
