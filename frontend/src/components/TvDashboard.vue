<script setup lang="ts">
import { computed, onMounted, onUnmounted, ref, watch } from 'vue'
import TvCountdownGroup from './TvCountdownGroup.vue'

const emit = defineEmits<{ (event: 'cycle-complete'): void }>()

type Schedule = { id: number; kelas: string; mata_kuliah: string; nama_dosen: string | null; hari: string; jam_mulai: string; jam_selesai: string; ruang: string }
const schedules = ref<Schedule[]>([])
const now = ref(new Date())
const page = ref(0)
const viewportHeight = ref(window.innerHeight)
const loading = ref(true)
const error = ref('')
const tickerItems = ref(['Selamat datang di Sistem Informasi Teknik Multimedia dan Jaringan.', 'Pantau informasi akademik dan kegiatan terbaru program studi.'])
const tickerSpeed = ref(5)
const todayName = computed(() => new Intl.DateTimeFormat('id-ID', { weekday: 'long', timeZone: 'Asia/Makassar' }).format(now.value).toLocaleLowerCase('id-ID'))
const currentPeriod = computed(() => {
  const hour = getMakassarTime().hour
  if (hour >= 7 && hour < 12) return 'morning'
  if (hour >= 12 && hour < 22) return 'afternoon'
  return 'all'
})
const todaySchedules = computed(() => schedules.value
  .filter((item) => item.hari.toLocaleLowerCase('id-ID') === todayName.value)
  .sort((a, b) => a.jam_mulai.localeCompare(b.jam_mulai)))
const schedulesForCurrentPeriod = computed(() => {
  const periodStart = currentPeriod.value === 'morning' ? 7 * 60 : currentPeriod.value === 'afternoon' ? 12 * 60 : null
  const periodEnd = currentPeriod.value === 'morning' ? 12 * 60 : currentPeriod.value === 'afternoon' ? 22 * 60 : null
  if (periodStart === null || periodEnd === null) return todaySchedules.value
  return todaySchedules.value.filter((item) => {
    const [startHour, startMinute] = item.jam_mulai.split(':').map(Number)
    const start = startHour * 60 + startMinute
    return start >= periodStart && start < periodEnd
  })
})
const maxRowsPerPage = computed(() => Math.max(5, Math.min(12, Math.floor((viewportHeight.value - 330) / 54))))
const pageCount = computed(() => Math.max(1, Math.ceil(schedulesForCurrentPeriod.value.length / maxRowsPerPage.value)))
const visibleSchedules = computed(() => {
  const total = schedulesForCurrentPeriod.value.length
  if (!total) return []
  const baseRows = Math.floor(total / pageCount.value)
  const extraRows = total % pageCount.value
  const start = page.value * baseRows + Math.min(page.value, extraRows)
  const count = baseRows + (page.value < extraRows ? 1 : 0)
  return schedulesForCurrentPeriod.value.slice(start, start + count)
})
const clockText = computed(() => new Intl.DateTimeFormat('en-GB', { hour: '2-digit', minute: '2-digit', second: '2-digit', hourCycle: 'h23', timeZone: 'Asia/Makassar' }).format(now.value))
const dateText = computed(() => new Intl.DateTimeFormat('en-GB', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric', timeZone: 'Asia/Makassar' }).format(now.value).toLocaleUpperCase('en-GB'))
const tickerDuration = computed(() => `${Math.round(75 - (tickerSpeed.value - 1) * 6.5)}s`)
watch(currentPeriod, () => { page.value = 0 })
let clockTimer: number | undefined
let carouselTimer: number | undefined

async function loadSchedules() {
  try {
    const response = await fetch('/api/jadwal-kuliah')
    if (!response.ok) throw new Error('Jadwal tidak dapat dimuat')
    const result: { data: Schedule[] } = await response.json()
    schedules.value = result.data
  } catch {
    error.value = 'Jadwal belum dapat dimuat. Pastikan server Laravel aktif.'
  } finally { loading.value = false }
}
function refreshTicker() {
  try {
    const raw = localStorage.getItem('siteman-information-v1')
    if (!raw) return
    const state = JSON.parse(raw) as { articles?: { title?: string }[]; runningText?: string }
    if (typeof state.speed === 'number') tickerSpeed.value = state.speed
    if (typeof state.runningText === 'string' && state.runningText.trim()) tickerItems.value = [state.runningText]
  } catch { /* keep generic TV messages */ }
}
function formatRoom(value: string) { return value || 'Ruang belum ditentukan' }
function formatClass(value: string) { return value.toUpperCase().replace(/-TMJ4?/g, '').replace(/-KKSR/g, '').replace(/^/, 'TMJ ') }
function updateViewportHeight() {
  viewportHeight.value = window.innerHeight
  page.value = Math.min(page.value, pageCount.value - 1)
}
function getMakassarTime() {
  const parts = new Intl.DateTimeFormat('en-GB', { hour: '2-digit', minute: '2-digit', second: '2-digit', hourCycle: 'h23', timeZone: 'Asia/Makassar' }).formatToParts(now.value)
  return {
    hour: Number(parts.find((part) => part.type === 'hour')?.value || 0),
    minute: Number(parts.find((part) => part.type === 'minute')?.value || 0),
    second: Number(parts.find((part) => part.type === 'second')?.value || 0),
  }
}
onMounted(() => {
  refreshTicker()
  void loadSchedules()
  clockTimer = window.setInterval(() => { now.value = new Date() }, 1000)
  carouselTimer = window.setInterval(() => {
    if (loading.value) return
    const nextPage = (page.value + 1) % pageCount.value
    page.value = nextPage
    if (nextPage === 0) emit('cycle-complete')
  }, 10000)
  window.addEventListener('storage', refreshTicker)
  window.addEventListener('resize', updateViewportHeight)
})
onUnmounted(() => {
  if (clockTimer) window.clearInterval(clockTimer)
  if (carouselTimer) window.clearInterval(carouselTimer)
  window.removeEventListener('storage', refreshTicker)
  window.removeEventListener('resize', updateViewportHeight)
})
</script>

<template>
  <main class="tv-screen">
    <header class="tv-header">
      <div class="tv-brand"><img src="/tmj-logo.png" alt="Logo TMJ"><div><h1>Teknik Multimedia dan Jaringan</h1><p>Politeknik Negeri Ujung Pandang</p></div></div>
      <div class="tv-clock"><strong>{{ clockText }}</strong><span>{{ dateText }}</span></div>
    </header>
    <section class="tv-board">
      <div class="tv-board-heading">
        <div class="tv-title"><h1>JADWAL KULIAH HARI INI</h1></div>
        <div class="tv-schedule-dots" aria-label="Halaman jadwal kuliah">
          <span v-for="index in pageCount" :key="index" :class="{ active: page === index - 1 }"></span>
        </div>
      </div>
      <p v-if="loading" class="tv-message">Memuat jadwal…</p>
      <p v-else-if="error" class="tv-message">{{ error }}</p>
      <p v-else-if="!schedulesForCurrentPeriod.length" class="tv-message">Tidak ada jadwal kuliah pada blok waktu ini.</p>
      <template v-else>
        <div class="tv-table-wrap"><table class="tv-table"><thead><tr><th>WAKTU</th><th>KELAS</th><th>MATA KULIAH</th><th>DOSEN PENGAMPU</th><th>RUANGAN</th></tr></thead>
          <tbody><tr v-for="item in visibleSchedules" :key="item.id"><td class="tv-time">{{ item.jam_mulai.slice(0, 5) }} - {{ item.jam_selesai.slice(0, 5) }}</td><td><span class="tv-class-badge">{{ formatClass(item.kelas) }}</span></td><td class="tv-course"><strong>{{ item.mata_kuliah }}</strong></td><td>{{ item.nama_dosen || 'Dosen belum ditentukan' }}</td><td><span class="tv-room">{{ formatRoom(item.ruang) }}</span></td></tr></tbody>
        </table></div>
      </template>
    </section>
    <footer class="tv-footer">
      <div class="tv-announcement"><strong class="tv-ticker-label">PENGUMUMAN</strong>
        <div class="tv-ticker"><div class="tv-ticker-track" :style="{ animationDuration: tickerDuration }"><span v-for="(item, index) in tickerItems" :key="`${index}-${item}`">• {{ item }}</span></div></div>
      </div>
      <TvCountdownGroup />
    </footer>
  </main>
</template>
