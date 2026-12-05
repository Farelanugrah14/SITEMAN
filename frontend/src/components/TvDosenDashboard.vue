<script setup lang="ts">
import { computed, onMounted, onUnmounted, ref } from 'vue'
import { defaultDosen, normalizeDosenPhotos, type Dosen } from '../data/dosen'
import TvCountdownGroup from './TvCountdownGroup.vue'

const emit = defineEmits<{ (event: 'cycle-complete'): void }>()

const profiles = ref<Dosen[]>(defaultDosen.map((item) => ({ ...item })))
const currentPage = ref(0)
const now = ref(new Date())
const tickerText = ref('Informasi terbaru Teknik Multimedia dan Jaringan.')
const tickerSpeed = ref(5)
const profilesPerPage = 12
const pageCount = computed(() => Math.max(1, Math.ceil(profiles.value.length / profilesPerPage)))
const visibleProfiles = computed(() => profiles.value.slice(currentPage.value * profilesPerPage, (currentPage.value + 1) * profilesPerPage))
const profileGridRows = computed(() => `repeat(${Math.max(1, Math.ceil(visibleProfiles.value.length / 4))}, minmax(0, 1fr))`)
const clockText = computed(() => new Intl.DateTimeFormat('en-GB', { hour: '2-digit', minute: '2-digit', second: '2-digit', hourCycle: 'h23', timeZone: 'Asia/Makassar' }).format(now.value))
const dateText = computed(() => new Intl.DateTimeFormat('en-GB', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric', timeZone: 'Asia/Makassar' }).format(now.value).toLocaleUpperCase('en-GB'))
const tickerDuration = computed(() => `${Math.round(75 - (tickerSpeed.value - 1) * 6.5)}s`)
function initials(name: string) { return name.split(/\s+/).slice(0, 2).map((part) => part[0] || '').join('').toUpperCase() }
let clockTimer: number | undefined
let carouselTimer: number | undefined

function refreshSavedData() {
  try {
    const storedProfiles = localStorage.getItem('siteman-dosen-v1')
    if (storedProfiles) {
      const parsed = JSON.parse(storedProfiles) as Dosen[]
      if (Array.isArray(parsed)) {
        profiles.value = normalizeDosenPhotos(parsed).filter((item) => item.id !== 3)
        localStorage.setItem('siteman-dosen-v1', JSON.stringify(profiles.value))
      }
    }
    const info = localStorage.getItem('siteman-information-v1')
    if (info) {
      const state = JSON.parse(info) as { runningText?: string; speed?: number }
      if (state.runningText?.trim()) tickerText.value = state.runningText
      if (typeof state.speed === 'number') tickerSpeed.value = state.speed
    }
    currentPage.value = Math.min(currentPage.value, pageCount.value - 1)
  } catch { /* retain the bundled faculty data */ }
}

onMounted(() => {
  refreshSavedData()
  clockTimer = window.setInterval(() => { now.value = new Date() }, 1000)
  carouselTimer = window.setInterval(() => {
    const nextPage = (currentPage.value + 1) % pageCount.value
    currentPage.value = nextPage
    if (nextPage === 0) emit('cycle-complete')
  }, 10000)
  window.addEventListener('storage', refreshSavedData)
})

onUnmounted(() => {
  if (clockTimer) window.clearInterval(clockTimer)
  if (carouselTimer) window.clearInterval(carouselTimer)
  window.removeEventListener('storage', refreshSavedData)
})
</script>

<template>
  <main class="tv-screen tv-dosen-screen">
    <header class="tv-header">
      <div class="tv-brand"><img src="/tmj-logo.png" alt="Logo TMJ"><div><h1>Teknik Multimedia dan Jaringan</h1><p>Politeknik Negeri Ujung Pandang</p></div></div>
      <div class="tv-clock"><strong>{{ clockText }}</strong><span>{{ dateText }}</span></div>
    </header>

    <section class="tv-dosen-board">
      <div class="tv-dosen-main">
        <header class="tv-dosen-heading">
          <h2>PROFIL DOSEN</h2>
          <div class="tv-dosen-dots" aria-label="Halaman profil dosen">
            <button v-for="page in pageCount" :key="page" :class="{ active: currentPage === page - 1 }" :aria-label="`Halaman ${page}`" @click="currentPage = page - 1"></button>
          </div>
        </header>
        <div class="tv-dosen-grid" :style="{ gridTemplateRows: profileGridRows }">
          <article v-for="item in visibleProfiles" :key="item.id" class="tv-dosen-card">
            <img v-if="item.foto" :src="item.foto" :alt="`Foto ${item.nama}`" class="tv-dosen-photo">
            <div v-else class="tv-dosen-initials">{{ initials(item.nama) }}</div>
            <div class="tv-dosen-caption">
              <h3>{{ item.nama }}</h3>
              <span class="tv-dosen-role">{{ item.jabatan || 'Dosen' }}</span>
            </div>
          </article>
        </div>
      </div>

      <aside class="tv-dosen-qr-panel">
        <div class="tv-dosen-qr-code">QR</div>
        <h2>INFORMASI<br>LEBIH LANJUT</h2>
        <p>Pindai untuk melihat profil lengkap dosen</p>
        <span>PINDAI QR</span>
      </aside>
    </section>

    <footer class="tv-footer tv-dosen-footer">
      <div class="tv-announcement"><strong class="tv-ticker-label">PENGUMUMAN</strong><div class="tv-ticker"><div class="tv-ticker-track" :style="{ animationDuration: tickerDuration }"><span>• {{ tickerText }}</span></div></div></div>
      <TvCountdownGroup />
    </footer>
  </main>
</template>
