<script setup lang="ts">
import { computed, onMounted, onUnmounted, ref } from 'vue'
import { defaultPortfolios, defaultServices, loadRukamuData, type Portfolio, type Service } from '../data/rukamu'
import TvCountdownGroup from './TvCountdownGroup.vue'

const emit = defineEmits<{ (event: 'cycle-complete'): void }>()

const portfolios = ref<Portfolio[]>(defaultPortfolios.map((item) => ({ ...item })))
const services = ref<Service[]>(defaultServices.map((item) => ({ ...item })))
const currentIndex = ref(0)
const now = ref(new Date())
const tickerText = ref('Informasi terbaru Teknik Multimedia dan Jaringan.')
const tickerSpeed = ref(5)
const imageUnavailable = ref(false)
const slideDurationMs = 10000
const publishedPortfolios = computed(() => portfolios.value.filter((item) => item.status === 'AKTIF'))
const featured = computed(() => publishedPortfolios.value[currentIndex.value])
const visiblePortfolios = computed(() => publishedPortfolios.value)
const visibleServices = computed(() => services.value.slice(0, 4))
const serviceColumns = computed(() => `repeat(${Math.max(1, visibleServices.value.length)}, minmax(0, 1fr))`)
const clockText = computed(() => new Intl.DateTimeFormat('en-GB', {
  hour: '2-digit', minute: '2-digit', second: '2-digit', hourCycle: 'h23', timeZone: 'Asia/Makassar',
}).format(now.value))
const dateText = computed(() => new Intl.DateTimeFormat('en-GB', {
  weekday: 'long', day: 'numeric', month: 'long', year: 'numeric', timeZone: 'Asia/Makassar',
}).format(now.value).toLocaleUpperCase('en-GB'))
const tickerDuration = computed(() => `${Math.round(75 - (tickerSpeed.value - 1) * 6.5)}s`)
let clockTimer: number | undefined
let carouselTimer: number | undefined

function loadData() {
  try {
    const data = loadRukamuData()
    portfolios.value = data.portfolios
    services.value = data.services
    const savedInformation = localStorage.getItem('siteman-information-v1')
    if (savedInformation) {
      const parsed = JSON.parse(savedInformation) as { runningText?: string; speed?: number }
      if (parsed.runningText?.trim()) tickerText.value = parsed.runningText
      if (typeof parsed.speed === 'number') tickerSpeed.value = parsed.speed
    }
    currentIndex.value = Math.min(currentIndex.value, Math.max(0, publishedPortfolios.value.length - 1))
    imageUnavailable.value = false
  } catch { /* keep the bundled RUKAMU sample */ }
}

function choosePortfolio(id: number) {
  const index = publishedPortfolios.value.findIndex((item) => item.id === id)
  if (index >= 0) {
    currentIndex.value = index
    imageUnavailable.value = false
  }
}

function serviceIcon(name: string) {
  const lower = name.toLocaleLowerCase('id-ID')
  if (lower.includes('design') || lower.includes('desain') || lower.includes('ui/ux')) return '◉'
  if (lower.includes('animasi') || lower.includes('3d') || lower.includes('game') || lower.includes('motion')) return '◆'
  if (lower.includes('audio') || lower.includes('video') || lower.includes('produksi')) return '▶'
  if (lower.includes('cetak') || lower.includes('print')) return '▦'
  return '✦'
}

onMounted(() => {
  loadData()
  clockTimer = window.setInterval(() => { now.value = new Date() }, 1000)
  carouselTimer = window.setInterval(() => {
    const slideCount = publishedPortfolios.value.length
    if (slideCount > 1) {
      const nextIndex = (currentIndex.value + 1) % slideCount
      currentIndex.value = nextIndex
      imageUnavailable.value = false
      if (nextIndex === 0) emit('cycle-complete')
    } else {
      emit('cycle-complete')
    }
  }, slideDurationMs)
  window.addEventListener('storage', loadData)
})

onUnmounted(() => {
  if (clockTimer) window.clearInterval(clockTimer)
  if (carouselTimer) window.clearInterval(carouselTimer)
  window.removeEventListener('storage', loadData)
})
</script>

<template>
  <main class="tv-screen tv-rukamu-screen">
    <header class="tv-header">
      <div class="tv-brand"><img src="/tmj-logo.png" alt="Logo TMJ"><div><h1>Teknik Multimedia dan Jaringan</h1><p>Politeknik Negeri Ujung Pandang</p></div></div>
      <div class="tv-clock"><strong>{{ clockText }}</strong><span>{{ dateText }}</span></div>
    </header>

    <section class="tv-rukamu-board">
      <header class="tv-rukamu-heading">
        <h2>RUANG KREASI MULTIMEDIA</h2>
        <div class="tv-rukamu-dots" aria-hidden="true"><span v-for="(item, index) in visiblePortfolios" :key="item.id" :class="{ active: currentIndex === index }"></span></div>
      </header>

      <section v-if="featured" class="tv-rukamu-showcase">
        <article :key="featured.id" class="tv-rukamu-feature">
          <div class="tv-rukamu-image" :class="{ unavailable: imageUnavailable }">
            <img v-if="featured.image && !imageUnavailable" :key="featured.id" :src="featured.image" :alt="featured.title" @error="imageUnavailable = true">
            <div v-else class="tv-rukamu-image-fallback" aria-hidden="true"><span>✦</span><span>◈</span><span>●</span></div>
          </div>
          <div class="tv-rukamu-highlight">
            <span class="tv-rukamu-category">{{ featured.category || 'KARYA RUKAMU' }}</span>
            <h3>{{ featured.title }}</h3>
            <p>{{ featured.description }}</p>
            <div class="tv-rukamu-progress"><span :key="currentIndex" :style="{ animationDuration: `${slideDurationMs}ms` }"></span></div>
          </div>
        </article>

        <aside class="tv-rukamu-list" aria-label="Portfolio aktif lainnya">
          <button v-for="item in visiblePortfolios" :key="item.id" :class="{ selected: item.id === featured.id }" @click="choosePortfolio(item.id)">
            <strong>{{ item.title }}</strong><span>{{ item.category }}</span>
          </button>
        </aside>
      </section>
      <div v-else class="tv-rukamu-empty">Belum ada portfolio aktif yang ditampilkan.</div>

      <section class="tv-rukamu-services" aria-label="Layanan RUKAMU" :style="{ gridTemplateColumns: serviceColumns }">
        <article v-for="item in visibleServices" :key="item.id" class="tv-rukamu-service">
          <span>{{ serviceIcon(item.name) }}</span><strong>{{ item.name }}</strong>
        </article>
      </section>
    </section>

    <footer class="tv-footer tv-rukamu-footer">
      <div class="tv-announcement"><strong class="tv-ticker-label">PENGUMUMAN</strong><div class="tv-ticker"><div class="tv-ticker-track" :style="{ animationDuration: tickerDuration }"><span>• {{ tickerText }}</span></div></div></div>
      <TvCountdownGroup />
    </footer>
  </main>
</template>
