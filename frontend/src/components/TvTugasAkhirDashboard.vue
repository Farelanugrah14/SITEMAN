<script setup lang="ts">
import { computed, onMounted, onUnmounted, ref } from 'vue'
import { defaultProjects } from '../data/tugas-akhir'
import TvCountdownGroup from './TvCountdownGroup.vue'

const emit = defineEmits<{ (event: 'cycle-complete'): void }>()
const props = defineProps<{ slideLimit?: number }>()

type Project = Pick<typeof defaultProjects[number], 'id' | 'title' | 'student' | 'nim' | 'entryYear' | 'graduationYear'>

const storageKey = 'siteman-tugas-akhir-v1'
const projects = ref<Project[]>(defaultProjects.map((item) => ({ ...item })))
const currentIndex = ref(0)
const now = ref(new Date())
const tickerText = ref('Informasi terbaru Teknik Multimedia dan Jaringan.')
const tickerSpeed = ref(5)
const featuredProjects = computed(() => {
  const sorted = [...projects.value].sort((a, b) =>
    Number(b.graduationYear || b.entryYear || 0) - Number(a.graduationYear || a.entryYear || 0),
  )
  return props.slideLimit ? sorted.slice(0, props.slideLimit) : sorted
})
const currentProject = computed(() => featuredProjects.value[currentIndex.value])
const pageCount = computed(() => Math.max(1, featuredProjects.value.length))
const clockText = computed(() => new Intl.DateTimeFormat('en-GB', {
  hour: '2-digit', minute: '2-digit', second: '2-digit', hourCycle: 'h23', timeZone: 'Asia/Makassar',
}).format(now.value))
const dateText = computed(() => new Intl.DateTimeFormat('en-GB', {
  weekday: 'long', day: 'numeric', month: 'long', year: 'numeric', timeZone: 'Asia/Makassar',
}).format(now.value).toLocaleUpperCase('en-GB'))
const tickerDuration = computed(() => `${Math.round(75 - (tickerSpeed.value - 1) * 6.5)}s`)
let clockTimer: number | undefined
let carouselTimer: number | undefined

function loadSavedData() {
  try {
    const savedProjects = localStorage.getItem(storageKey)
    if (savedProjects) {
      const parsed = JSON.parse(savedProjects) as Project[]
      if (Array.isArray(parsed)) projects.value = parsed
    }
    const savedInformation = localStorage.getItem('siteman-information-v1')
    if (savedInformation) {
      const parsed = JSON.parse(savedInformation) as { runningText?: string; speed?: number }
      if (parsed.runningText?.trim()) tickerText.value = parsed.runningText
      if (typeof parsed.speed === 'number') tickerSpeed.value = parsed.speed
    }
    currentIndex.value = Math.min(currentIndex.value, Math.max(0, pageCount.value - 1))
  } catch { /* keep the bundled project list */ }
}

onMounted(() => {
  loadSavedData()
  clockTimer = window.setInterval(() => { now.value = new Date() }, 1000)
  carouselTimer = window.setInterval(() => {
    const nextIndex = (currentIndex.value + 1) % Math.max(1, pageCount.value)
    currentIndex.value = nextIndex
    if (nextIndex === 0) emit('cycle-complete')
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
  <main class="tv-screen tv-ta-screen">
    <header class="tv-header">
      <div class="tv-brand"><img src="/tmj-logo.png" alt="Logo TMJ"><div><h1>Teknik Multimedia dan Jaringan</h1><p>Politeknik Negeri Ujung Pandang</p></div></div>
      <div class="tv-clock"><strong>{{ clockText }}</strong><span>{{ dateText }}</span></div>
    </header>

    <section class="tv-ta-board">
      <header class="tv-ta-heading">
        <h2>PROYEK TUGAS AKHIR</h2>
        <div class="tv-ta-dots" aria-hidden="true">
          <span v-for="index in pageCount" :key="index" :class="{ active: currentIndex === index - 1 }"></span>
        </div>
      </header>

      <section v-if="currentProject" class="tv-ta-featured" aria-label="Proyek tugas akhir pilihan">
        <div class="tv-ta-media" aria-label="Area video proyek tugas akhir">
          <div class="tv-ta-play" aria-hidden="true">▶</div>
          <p>Video proyek tugas akhir<br><span>akan ditampilkan di sini</span></p>
        </div>
        <div class="tv-ta-details">
          <h3>{{ currentProject.title }}</h3>
          <div class="tv-ta-accent"></div>
          <div class="tv-ta-person"><span class="tv-ta-icon" aria-hidden="true">♟</span><div><small>MAHASISWA</small><strong>{{ currentProject.student }}</strong></div></div>
          <div class="tv-ta-person"><span class="tv-ta-icon tv-ta-id-icon" aria-hidden="true">▤</span><div><small>NIM</small><strong>{{ currentProject.nim || '—' }}</strong></div></div>
        </div>
      </section>
      <div v-else class="tv-ta-empty">Belum ada data tugas akhir.</div>
    </section>

    <footer class="tv-footer tv-ta-footer">
      <div class="tv-announcement"><strong class="tv-ticker-label">PENGUMUMAN</strong><div class="tv-ticker"><div class="tv-ticker-track" :style="{ animationDuration: tickerDuration }"><span>• {{ tickerText }}</span></div></div></div>
      <TvCountdownGroup />
    </footer>
  </main>
</template>
