<script setup lang="ts">
import { computed, onMounted, onUnmounted, ref, watch } from 'vue'
import { defaultDosen, normalizeDosenPhotos, type Dosen } from '../data/dosen'
import { defaultPortfolios, defaultServices, loadRukamuData, type Portfolio, type Service } from '../data/rukamu'
import { defaultProjects } from '../data/tugas-akhir'

type Schedule = { id: number; kelas: string; mata_kuliah: string; nama_dosen: string | null; hari: string; jam_mulai: string; jam_selesai: string; ruang: string }
type Article = { id: number; category: string; title: string; summary: string; date: string; image: string }
type Achievement = { id: number; event: string; division: string; title: string; team: string; category: string; level: string; award: string; date: string; year: string; description: string; image: string }
type Project = (typeof defaultProjects)[number]

const navItems = [
  { label: 'Beranda', id: 'beranda' }, { label: 'Jadwal Kuliah', id: 'jadwal' }, { label: 'Informasi', id: 'informasi' },
  { label: 'Rukamu', id: 'rukamu' }, { label: 'Profil Dosen', id: 'dosen' }, { label: 'Prestasi', id: 'prestasi' }, { label: 'Proyek TA', id: 'proyek-ta' },
]
const activeNav = ref('beranda')
const today = new Date()
const dayNames = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu']
const selectedDay = ref(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'].includes(dayNames[today.getDay()]) ? dayNames[today.getDay()] : 'Senin')
const selectedClass = ref('')
const schedules = ref<Schedule[]>([])
const articles = ref<Article[]>([])
const runningText = ref('Informasi terbaru Program Studi Teknik Multimedia dan Jaringan.')
const tickerSpeed = ref(5)
const lecturers = ref<Dosen[]>(defaultDosen.filter(item => item.id !== 3))
const portfolios = ref<Portfolio[]>(defaultPortfolios)
const services = ref<Service[]>(defaultServices)
const achievements = ref<Achievement[]>([])
const projects = ref<Project[]>(defaultProjects as unknown as Project[])
const lecturerCategory = ref('Semua Keahlian')
const achievementCategory = ref('Semua Kategori')
const achievementSearch = ref('')
const projectCategory = ref('Semua Keahlian')
const lecturerOffset = ref(0)
const lecturerAnimationKey = ref(0)
const lecturerSlideDirection = ref<'next' | 'previous'>('next')
const selectedAchievement = ref<Achievement | null>(null)
const selectedProject = ref<Project | null>(null)
let sectionObserver: IntersectionObserver | null = null
let informationRefreshTimer: number | null = null

const scheduleDays = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat']
const informationStorageKey = 'siteman-information-v1'
const sampleArticles: Article[] = [
  { id: 1, category: 'SEMINAR & EXPO', title: 'Transformasi Digital & AI dalam Industri Multimedia 4.0', summary: 'Program Studi TMJ sukses menggelar kuliah umum bersama praktisi industri game, jaringan, dan keamanan siber diikuti 300+ mahasiswa.', date: '15 Oktober 2026', image: 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?auto=format&fit=crop&w=900&q=85' },
  { id: 2, category: 'SEMINAR & EXPO', title: 'Transformasi Digital & AI dalam Industri Multimedia 4.0', summary: 'Mahasiswa bertemu praktisi dan berbagi wawasan perkembangan industri multimedia.', date: '15 Oktober 2026', image: 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?auto=format&fit=crop&w=900&q=85' },
  { id: 3, category: 'COMPETITION', title: 'Lomba IoT Nasional 2024 - Pendaftaran Dibuka', summary: 'Pendaftaran kompetisi inovasi teknologi untuk mahasiswa telah dibuka.', date: '25 Oktober 2026', image: 'https://images.unsplash.com/photo-1581092921461-eab62e97a780?auto=format&fit=crop&w=900&q=85' },
  { id: 4, category: 'ACADEMIC', title: 'Jadwal Ujian Tengah Semester Ganjil', summary: 'Informasi jadwal ujian tengah semester bagi mahasiswa TMJ.', date: '22 Oktober 2026', image: 'https://images.unsplash.com/photo-1558494949-ef010cbdcc31?auto=format&fit=crop&w=900&q=85' },
  { id: 5, category: 'EVENT', title: 'Seminar Hybrid: Future of Metaverse & VR', summary: 'Diskusi perkembangan teknologi realitas virtual dan metaverse.', date: '20 Oktober 2026', image: 'https://images.unsplash.com/photo-1521737711867-e3b97375f902?auto=format&fit=crop&w=900&q=85' },
]
const daySchedules = computed(() => schedules.value.filter(item => item.hari.toLocaleLowerCase('id-ID') === selectedDay.value.toLocaleLowerCase('id-ID')))
const dayClasses = computed(() => [...new Set(daySchedules.value.map(item => item.kelas).filter(Boolean))])
const filteredDaySchedules = computed(() => selectedClass.value ? daySchedules.value.filter(item => item.kelas === selectedClass.value) : daySchedules.value)
watch(dayClasses, classes => {
  if (!classes.includes(selectedClass.value)) selectedClass.value = classes[0] || ''
})
const featuredArticles = computed(() => articles.value.slice(0, 2))
const moreArticles = computed(() => articles.value.slice(2, 7))
const tickerMessages = computed(() => {
  const message = runningText.value.trim()
  return message ? [message] : []
})
const tickerDuration = computed(() => Math.max(8, 48 - tickerSpeed.value * 4))
const expertiseCategories = ['Semua Keahlian', 'Programming', 'Networking', 'Multimedia', 'UI/UX Design', 'Data Science', 'Internet of Things']
const filteredLecturers = computed(() => lecturers.value.filter(item => lecturerMatchesCategory(item, lecturerCategory.value)))
const visibleLecturers = computed(() => {
  const rows = filteredLecturers.value
  if (!rows.length) return []
  const start = lecturerOffset.value % rows.length
  return [...rows.slice(start), ...rows.slice(0, start)].slice(0, 4)
})
const filteredAchievements = computed(() => achievements.value.filter(item => {
  const query = achievementSearch.value.toLocaleLowerCase('id-ID')
  const text = `${item.event} ${item.title} ${item.team} ${item.division}`.toLocaleLowerCase('id-ID')
  return (!query || text.includes(query)) && (achievementCategory.value === 'Semua Kategori' || item.category === achievementCategory.value)
}))
const achievementCategories = computed(() => ['Semua Kategori', ...new Set(achievements.value.map(item => item.category).filter(Boolean))])
const filteredProjects = computed(() => projects.value.filter(item => projectMatchesCategory(item, projectCategory.value)))
const projectCategories = ['Semua Keahlian', 'Programming', 'Networking', 'Multimedia', 'UI/UX Design', 'Data Science', 'Internet of Things']
const projectImages = [
  'https://images.unsplash.com/photo-1558655146-9f40138edfeb?auto=format&fit=crop&w=900&q=85',
  'https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=900&q=85',
  'https://images.unsplash.com/photo-1550745165-9bc0b252726f?auto=format&fit=crop&w=900&q=85',
  'https://images.unsplash.com/photo-1558494949-ef010cbdcc31?auto=format&fit=crop&w=900&q=85',
  'https://images.unsplash.com/photo-1519389950473-47ba0277781c?auto=format&fit=crop&w=900&q=85',
  'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=900&q=85',
]
const publishedPortfolios = computed(() => portfolios.value.filter(item => item.status === 'AKTIF'))
const facultyCounts = computed(() => [
  { icon: '♜', count: lecturers.value.length, title: 'Total Dosen', sub: 'Dosen dan tenaga pengajar' },
  { icon: '✿', count: new Set(lecturers.value.flatMap(item => item.keahlian.split(',').map(value => value.trim()).filter(Boolean))).size, title: 'Bidang Keahlian', sub: 'Bidang keahlian dosen' },
  { icon: '◉', count: 5, title: 'Jumlah Publikasi', sub: 'Jumlah jurnal/karya ilmiah' },
])

function scrollTo(id: string) {
  activeNav.value = id
  document.getElementById(id)?.scrollIntoView({ behavior: 'smooth', block: 'start' })
}
function shiftLecturers(direction: 'next' | 'previous') {
  const count = filteredLecturers.value.length
  if (!count) return
  lecturerSlideDirection.value = direction
  lecturerOffset.value = (lecturerOffset.value + (direction === 'next' ? 1 : -1) + count) % count
  lecturerAnimationKey.value += 1
}
function selectLecturerCategory(category: string) {
  if (lecturerCategory.value === category) return
  lecturerCategory.value = category
  lecturerOffset.value = 0
  lecturerSlideDirection.value = 'next'
  lecturerAnimationKey.value += 1
}
function formatTime(value: string) { return value?.slice(0, 5) || '—' }
function imageOrFallback(value: string, fallback: string) { return value || fallback }
function lecturerMatchesCategory(person: Dosen, category: string) {
  if (category === 'Semua Keahlian') return true
  const skills = person.keahlian.toLocaleLowerCase('id-ID')
  const patterns: Record<string, RegExp> = {
    Programming: /program|software|web|mobile/i,
    Networking: /network|jaringan|security/i,
    Multimedia: /multimedia|audio|video|graphic|animation|image/i,
    'UI/UX Design': /ui.?ux|web design|desain|interface/i,
    'Data Science': /data|artificial intelligence|machine learning|neural/i,
    'Internet of Things': /iot|internet of things|embedded|sensor/i,
  }
  return patterns[category]?.test(skills) ?? false
}
function projectMatchesCategory(project: Project, category: string) {
  if (category === 'Semua Keahlian') return true
  const content = `${project.category} ${project.title} ${project.abstract}`.toLocaleLowerCase('id-ID')
  const patterns: Record<string, RegExp> = {
    Programming: /program|aplikasi|sistem informasi|web|android|mobile/i,
    Networking: /jaringan|network|server|cloud/i,
    Multimedia: /multimedia|film|animasi|video|grafis|audio/i,
    'UI/UX Design': /ui.?ux|antarmuka|desain|interaksi/i,
    'Data Science': /data|machine learning|deep learning|klasifikasi|prediksi/i,
    'Internet of Things': /iot|sensor|smart|internet of things/i,
  }
  return patterns[category]?.test(content) ?? false
}
function openAutoTv() { window.location.assign('/tv/auto') }
function loadSaved<T>(key: string, fallback: T): T {
  try { const raw = localStorage.getItem(key); return raw ? JSON.parse(raw) as T : fallback } catch { return fallback }
}
function syncInformationData() {
  const info = loadSaved<{ articles?: Article[]; runningText?: string; speed?: number } | null>(informationStorageKey, null)
  articles.value = info && Array.isArray(info.articles) ? info.articles : sampleArticles
  runningText.value = info && typeof info.runningText === 'string' ? info.runningText : 'Informasi terbaru Program Studi Teknik Multimedia dan Jaringan.'
  tickerSpeed.value = info && typeof info.speed === 'number' ? info.speed : 5
}
async function refreshInformationFromServer() {
  try {
    const response = await fetch('/api/information', { headers: { Accept: 'application/json' }, cache: 'no-store' })
    if (!response.ok) return
    const result = await response.json() as { data?: { articles?: Article[]; runningText?: string; speed?: number } | null }
    if (!result.data) return

    const next = {
      articles: Array.isArray(result.data.articles) ? result.data.articles : sampleArticles,
      runningText: typeof result.data.runningText === 'string' ? result.data.runningText : '',
      speed: typeof result.data.speed === 'number' ? result.data.speed : 5,
    }
    const current = { articles: articles.value, runningText: runningText.value, speed: tickerSpeed.value }
    if (JSON.stringify(current) === JSON.stringify(next)) return

    articles.value = next.articles
    runningText.value = next.runningText
    tickerSpeed.value = next.speed
    localStorage.setItem(informationStorageKey, JSON.stringify(next))
  } catch {
    // Continue showing the browser copy if the server cannot be reached.
  }
}
function handleInformationStorage(event: StorageEvent) {
  if (event.key === informationStorageKey || event.key === null) syncInformationData()
}
async function loadContent() {
  syncInformationData()
  try {
    const response = await fetch('/api/jadwal-kuliah')
    if (response.ok) { const result = await response.json() as { data?: Schedule[] }; schedules.value = result.data || [] }
  } catch { /* Public page stays usable while the campus API is unavailable. */ }
  lecturers.value = normalizeDosenPhotos(loadSaved('siteman-dosen-v1', defaultDosen)).filter(item => item.id !== 3)
  achievements.value = loadSaved('siteman-prestasi-v1', [
    { id: 1, event: 'GEMASTIK XVIII', division: 'Divisi XI Pengembangan Bisnis TIK', title: 'Pengembangan Bisnis TIK', team: 'Tim Anging Mamiri Kupasang', category: 'Kompetisi', level: 'Nasional', award: 'Juara 1', date: '', year: '2026', description: 'Juara 1 pada Divisi XI Pengembangan Bisnis TIK.', image: '' },
    { id: 2, event: 'PKM-VGK', division: '', title: 'Tangkasami', team: '', category: 'PKM', level: 'Nasional', award: '', date: '', year: '2026', description: 'Inovasi Pengelolaan Sampah Laut untuk Menjaga Keanekaragaman.', image: '' },
    { id: 3, event: 'PKM-KC', division: '', title: 'RiverEye', team: '', category: 'PKM', level: 'Nasional', award: '', date: '', year: '2026', description: 'Sistem Cerdas Berbasis AI untuk Cegah Banjir Akibat Sampah.', image: '' },
    { id: 4, event: 'OLIVIA XI', division: 'Car Review Competition', title: 'Car Review Competition', team: 'Full Tank Half Skill', category: 'Kompetisi', level: 'Nasional', award: 'Juara 1', date: '', year: '2026', description: 'Juara 1 pada kompetisi Car Review Competition.', image: '' },
  ] as Achievement[])
  const finalProjects = loadSaved<Project[]>('siteman-tugas-akhir-v1', defaultProjects as unknown as Project[])
  projects.value = finalProjects.filter(project => project.student && project.title)
    .sort((a, b) => Number(b.graduationYear || 0) - Number(a.graduationYear || 0))
    .slice(0, 10)
  const rukamu = loadRukamuData()
  portfolios.value = rukamu.portfolios
  services.value = rukamu.services.filter(item => item.active)
}
onMounted(() => {
  window.addEventListener('storage', handleInformationStorage)
  window.addEventListener('siteman-information-updated', syncInformationData)
  void loadContent()
  void refreshInformationFromServer()
  informationRefreshTimer = window.setInterval(() => { void refreshInformationFromServer() }, 5000)
  if ('IntersectionObserver' in window) {
    sectionObserver = new IntersectionObserver(entries => {
      const active = entries.filter(entry => entry.isIntersecting).sort((a, b) => b.intersectionRatio - a.intersectionRatio)[0]
      if (active?.target instanceof HTMLElement) activeNav.value = active.target.id
    }, { rootMargin: '-18% 0px -68% 0px', threshold: [0, .15, .35] })
    navItems.forEach(item => { const section = document.getElementById(item.id); if (section) sectionObserver?.observe(section) })
  }
})
onUnmounted(() => {
  sectionObserver?.disconnect()
  if (informationRefreshTimer !== null) window.clearInterval(informationRefreshTimer)
  window.removeEventListener('storage', handleInformationStorage)
  window.removeEventListener('siteman-information-updated', syncInformationData)
})
</script>

<template>
  <main class="public-site">
    <nav class="public-nav" aria-label="Navigasi website">
      <a class="public-logo" href="#beranda" aria-label="TMJ Beranda"><img src="/tmj-logo.png" alt="Logo TMJ"></a>
      <div class="public-nav-links">
        <a v-for="item in navItems" :key="item.id" :href="`#${item.id}`" :class="{ active: activeNav === item.id }" @click.prevent="scrollTo(item.id)">{{ item.label }}</a>
      </div>
      <button class="nav-eye" aria-label="Putar seluruh tampilan TV" title="Putar tampilan TV" @click="openAutoTv"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2.5 12s3.4-5 9.5-5 9.5 5 9.5 5-3.4 5-9.5 5-9.5-5-9.5-5Z"/><circle cx="12" cy="12" r="2.5"/></svg></button>
    </nav>

    <section id="beranda" class="hero-section public-section">
      <div class="hero-copy"><h1>SISTEM INFORMASI<br><span>TEKNIK MULTIMEDIA <i class="hero-ampersand">&amp;</i> JARINGAN</span></h1><p>Mencetak tenaga ahli profesional di bidang pengembangan multimedia kreatif dan infrastruktur jaringan yang tangguh. Bergabunglah dengan komunitas inovator kami.</p><div class="hero-stats"><strong>500+<small>Mahasiswa Aktif</small></strong><strong>95%<small>Lulusan Bekerja</small></strong></div></div>
      <div class="hero-art" aria-label="Ilustrasi laptop"><div class="hero-glow"></div><div class="laptop-screen"><div class="screen-content"><span>TMJ</span><i></i><i></i><i></i></div></div><div class="laptop-base"><div class="keyboard"></div><div class="trackpad"></div></div></div>
    </section>

    <section id="jadwal" class="schedule-section public-section blue-section">
      <div class="section-heading light-heading"><h2>JADWAL KULIAH</h2><div class="day-tabs"><button v-for="day in scheduleDays" :key="day" :class="{ active: selectedDay === day }" @click="selectedDay = day">{{ day }}</button></div></div>
      <div class="schedule-panel"><div class="class-chips"><button v-for="klass in dayClasses" :key="klass" :class="{ active: selectedClass === klass }" @click="selectedClass = klass">{{ klass }}</button></div><div class="public-schedule-list"><article v-for="item in filteredDaySchedules" :key="item.id" class="public-schedule-row"><span class="clock-icon">◷</span><div><small>WAKTU</small><strong>{{ formatTime(item.jam_mulai) }} – {{ formatTime(item.jam_selesai) }}</strong></div><div class="subject"><small>MATA KULIAH</small><strong>{{ item.mata_kuliah }}</strong></div><div class="lecturer-cell"><small>DOSEN</small><strong>{{ item.nama_dosen || 'Belum ditentukan' }}</strong></div><span class="room-pill" :title="item.ruang || 'Ruangan belum ditentukan'">{{ item.ruang || 'Ruangan belum ditentukan' }}</span></article><p v-if="!filteredDaySchedules.length" class="empty-state">Belum ada jadwal untuk kelas {{ selectedClass || 'ini' }} hari {{ selectedDay }}.</p></div></div>
    </section>

    <section id="informasi" class="information-section public-section">
      <h2 class="center-title">MEDIA INFORMASI</h2><div class="featured-news-grid"><article v-for="article in featuredArticles" :key="article.id" class="featured-news"><img :src="imageOrFallback(article.image, '/tmj-logo.png')" :alt="article.title"><div><small>{{ article.category }} · {{ article.date }}</small><h3>{{ article.title }}</h3><p>{{ article.summary }}</p><a href="#informasi">Baca Selengkapnya →</a></div></article><div v-if="!featuredArticles.length" class="empty-state">Informasi terbaru akan ditampilkan di sini.</div></div>
      <div class="news-grid"><article v-for="article in moreArticles" :key="article.id" class="news-card"><img :src="imageOrFallback(article.image, '/tmj-logo.png')" :alt="article.title"><small>{{ article.category }} · {{ article.date }}</small><h3>{{ article.title }}</h3><a href="#informasi">Baca Selengkapnya →</a></article></div>
      <div class="announcement-strip"><strong>PENGUMUMAN</strong><div class="announcement-window"><div class="announcement-track" :class="{ scrolling: tickerMessages.length > 0 }" :style="{ '--ticker-duration': `${tickerDuration}s` }"><span v-for="(message, index) in tickerMessages" :key="index">• {{ message }}</span></div></div></div>
    </section>

    <section id="rukamu" class="rukamu-section public-section blue-section"><div class="wave-top"></div><h2 class="center-title light-title">RUANG KREASI MULTIMEDIA</h2><span class="section-tag">LAYANAN</span><div class="service-grid"><article v-for="(service, index) in services.slice(0, 4)" :key="service.id"><span>{{ String(index + 1).padStart(2, '0') }}</span><h3>{{ service.name }}</h3><p>{{ service.description }}</p></article></div><div class="portfolio-heading"><span class="section-tag">PORTOFOLIO</span></div><div class="portfolio-grid"><article v-for="item in publishedPortfolios.slice(0, 6)" :key="item.id" class="portfolio-card"><img :src="item.image" :alt="item.title"><div><span class="portfolio-tag">{{ item.category }}</span><h3>{{ item.title }}</h3><p>{{ item.description }}</p><a href="#rukamu">Lihat Selengkapnya →</a></div></article></div></section>

    <section id="dosen" class="lecturer-section public-section"><h2 class="center-title">PROFIL DOSEN</h2><div class="filter-pills"><button v-for="category in expertiseCategories" :key="category" :class="{ active: lecturerCategory === category }" @click="selectLecturerCategory(category)">{{ category }}</button></div><div class="lecturer-carousel"><button class="carousel-arrow" aria-label="Dosen sebelumnya" @click="shiftLecturers('previous')">‹</button><div :key="lecturerAnimationKey" class="lecturer-grid" :class="`slide-from-${lecturerSlideDirection}`"><article v-for="person in visibleLecturers" :key="person.id" class="lecturer-card"><img :src="person.foto || '/tmj-logo.png'" :alt="person.nama"><h3>{{ person.nama }}</h3><small>NIP: {{ person.nip }}</small><span>{{ person.jabatan }}</span><p>{{ person.keahlian.split(',').slice(0, 2).join(' & ') || 'Tenaga pengajar TMJ' }}</p></article></div><button class="carousel-arrow" aria-label="Dosen selanjutnya" @click="shiftLecturers('next')">›</button></div><div class="faculty-stats"><article v-for="stat in facultyCounts" :key="stat.title"><span>{{ stat.icon }}</span><div><strong>{{ stat.count }}</strong><b>{{ stat.title }}</b><small>{{ stat.sub }}</small></div></article></div></section>

    <section id="prestasi" class="achievement-section public-section blue-section"><h2 class="center-title light-title">PRESTASI MAHASISWA</h2><div class="filter-pills achievement-pills"><button v-for="category in achievementCategories" :key="category" :class="{ active: achievementCategory === category }" @click="achievementCategory = category">{{ category }}</button></div><div class="achievement-panel"><div class="achievement-toolbar"><input v-model="achievementSearch" type="search" placeholder="Cari nama mahasiswa atau kompetisi..."><select aria-label="Tingkat prestasi"><option>Semua Level</option><option>Nasional</option><option>Internasional</option></select><select aria-label="Tahun prestasi"><option>Semua Tahun</option><option v-for="year in [...new Set(achievements.map(item => item.year).filter(Boolean))]" :key="year">{{ year }}</option></select></div><div class="achievement-table-wrap"><table class="achievement-table"><thead><tr><th>NO</th><th>NAMA KOMPETISI / KEGIATAN</th><th>NAMA MAHASISWA / TIM</th><th>KATEGORI</th><th>TINGKAT</th><th>TAHUN</th><th>PERINGKAT</th><th>DETAIL</th></tr></thead><tbody><tr v-for="(item, index) in filteredAchievements" :key="item.id"><td>{{ String(index + 1).padStart(2, '0') }}</td><td><strong>{{ item.event }}<small>{{ item.title }}</small></strong></td><td>{{ item.team || '—' }}</td><td>{{ item.category }}</td><td><span class="level-pill">{{ item.level || 'Nasional' }}</span></td><td>{{ item.year || '—' }}</td><td class="award-cell">{{ item.award || '—' }}</td><td><button class="detail-button" @click="selectedAchievement = item">Detail</button></td></tr><tr v-if="!filteredAchievements.length"><td colspan="8" class="empty-state">Belum ada data prestasi yang sesuai.</td></tr></tbody></table></div><small class="table-summary">Menampilkan {{ filteredAchievements.length }} dari {{ achievements.length }} prestasi</small></div><div class="achievement-charts"><article><h3>Grafik Perkembangan Prestasi</h3><div class="bar-chart"><span v-for="(value, index) in [8, 12, 15, Math.max(achievements.length, 1)]" :key="index" :style="{ height: `${Math.min(value * 6, 85)}%` }"><small>{{ 2023 + index }}</small></span></div></article><article><h3>Kategori Prestasi</h3><div class="donut-chart"><span>{{ achievements.length }}</span></div></article></div></section>

    <section id="proyek-ta" class="projects-section public-section"><h2 class="center-title">PROYEK TUGAS AKHIR</h2><div class="filter-pills"><button v-for="category in projectCategories" :key="category" :class="{ active: projectCategory === category }" @click="projectCategory = category">{{ category }}</button></div><article v-if="filteredProjects[0]" class="featured-project"><img src="https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=1400&q=85" alt="Ilustrasi proyek teknologi"><div><small>{{ filteredProjects[0].category || 'PROYEK UNGGULAN' }} · Tahun {{ filteredProjects[0].graduationYear || '2026' }}</small><h3>{{ filteredProjects[0].title }}</h3><p class="project-student">{{ filteredProjects[0].student }} · {{ filteredProjects[0].nim }}</p><p>{{ filteredProjects[0].abstract || 'Karya tugas akhir mahasiswa Program Studi Teknik Multimedia dan Jaringan.' }}</p><button @click="selectedProject = filteredProjects[0]">Lihat Detail Proyek →</button></div></article><div class="project-grid"><article v-for="(project, index) in filteredProjects.slice(1, 7)" :key="project.id" class="project-card"><img :src="projectImages[index % projectImages.length]" :alt="`Ilustrasi proyek ${project.title}`"><div><h3>{{ project.title }}</h3><small>Oleh: {{ project.student }}</small><p>{{ project.abstract || 'Proyek tugas akhir mahasiswa TMJ.' }}</p><button @click="selectedProject = project">Lihat Detail →</button></div></article></div></section>

    <footer class="public-footer"><div class="footer-main"><div><img src="/tmj-logo.png" alt="Logo TMJ"><strong>Sistem Informasi</strong><p>Teknik Multimedia dan Jaringan</p><p>Portal terintegrasi untuk pusat informasi akademik, jadwal perkuliahan, dan showcase karya mahasiswa.</p><div class="social-links">◎　▶　in</div></div><div><h3>TAUTAN CEPAT</h3><a v-for="item in [{ label: 'Beranda', id: 'beranda' }, { label: 'Jadwal Kuliah', id: 'jadwal' }, { label: 'Informasi Akademik', id: 'informasi' }, { label: 'Profil Dosen', id: 'dosen' }, { label: 'Prestasi Mahasiswa', id: 'prestasi' }, { label: 'Proyek Tugas Akhir', id: 'proyek-ta' }]" :key="item.id" :href="`#${item.id}`" @click.prevent="scrollTo(item.id)">{{ item.label }}</a></div><div><h3>HUBUNGI KAMI</h3><p>Jurusan Teknik Informatika dan Komputer, Politeknik Negeri Ujung Pandang (PNUP).<br>Jl. Perintis Kemerdekaan KM. 10, Makassar</p><a href="mailto:info@tmj.poliupg.ac.id">info@tmj.poliupg.ac.id</a><p>(0411) 585365</p></div><div><h3>Web Resmi Program Studi</h3><p>Akses informasi pendaftaran, kurikulum resmi, dan profil lulusan di website utama kami.</p><a class="official-link" href="https://tmj.poliupg.ac.id/" target="_blank" rel="noreferrer">Kunjungi Web Resmi ↗</a></div></div><div class="footer-bottom">© 2026 Teknik Multimedia dan Jaringan. Dikembangkan oleh Mahasiswa TMJ.<div>Kebijakan Privasi　 ·　 Syarat &amp; Ketentuan　 ·　 Sitemap</div></div></footer>

    <div v-if="selectedAchievement" class="public-modal-backdrop" @click.self="selectedAchievement = null"><article class="public-modal"><button @click="selectedAchievement = null">×</button><small>{{ selectedAchievement.event }}</small><h2>{{ selectedAchievement.title }}</h2><p>{{ selectedAchievement.division }}</p><strong>{{ selectedAchievement.award }} {{ selectedAchievement.team }}</strong><p>{{ selectedAchievement.description }}</p></article></div>
    <div v-if="selectedProject" class="public-modal-backdrop" @click.self="selectedProject = null"><article class="public-modal"><button @click="selectedProject = null">×</button><small>PROYEK TUGAS AKHIR · {{ selectedProject.graduationYear }}</small><h2>{{ selectedProject.title }}</h2><p>{{ selectedProject.student }} · {{ selectedProject.nim }}</p><p>Pembimbing: {{ selectedProject.supervisor1 }}<span v-if="selectedProject.supervisor2"> / {{ selectedProject.supervisor2 }}</span></p><p>{{ selectedProject.abstract || 'Informasi ringkas proyek belum tersedia.' }}</p></article></div>
  </main>
</template>

<style scoped>
.public-site { --blue:#307fe5; --navy:#142542; --muted:#74839b; --yellow:#ffdf59; --pale:#eff4fc; color:var(--navy); background:#f6f7f9; font-family:Inter,Arial,sans-serif; overflow:hidden; }
.public-section { scroll-margin-top:76px; padding:64px max(5.5vw,28px); }
.public-nav { position:sticky; z-index:20; top:18px; width:min(94%,1440px); height:58px; margin:18px auto 0; padding:0 24px; display:flex; align-items:center; justify-content:space-between; gap:18px; border-radius:99px; background:#e6e8eb; }
.public-logo { width:36px; height:36px; display:grid; place-items:center; flex:0 0 auto; }.public-logo img { width:30px; height:30px; object-fit:contain; }
.public-nav-links { display:flex; align-items:center; justify-content:center; gap:clamp(14px,2vw,34px); flex:1; }.public-nav-links a { color:#347fe9; font-size:13px; text-decoration:none; white-space:nowrap; }.public-nav-links a.active { font-weight:750; }
.nav-eye { width:44px; height:36px; display:grid; place-items:center; flex:0 0 auto; border:0; border-radius:99px; color:#9c6800; background:var(--yellow); cursor:pointer; }.nav-eye svg { width:15px; height:15px; fill:none; stroke:currentColor; stroke-width:1.8; stroke-linecap:round; stroke-linejoin:round; }
.hero-section { min-height:590px; display:grid; grid-template-columns:1.15fr .85fr; align-items:center; padding-top:60px; padding-bottom:70px; background:radial-gradient(ellipse 27% 48% at 76% 42%,rgba(48,127,229,.12),transparent 72%),radial-gradient(ellipse 20% 38% at 63% 68%,rgba(255,223,89,.26),transparent 75%); }
.hero-copy { max-width:740px; }.hero-copy h1 { margin:0 0 24px; color:#202b3e; font-family:'Integral CF',Inter,sans-serif; font-size:clamp(29px,4.1vw,58px); line-height:1.14; letter-spacing:-1.5px; }.hero-copy h1 span { color:var(--blue); }.hero-copy h1 .hero-ampersand { font-family:Inter,sans-serif; font-size:.72em; font-style:normal; font-weight:800; letter-spacing:-.04em; }.hero-copy>p { max-width:570px; color:#536276; font-size:15px; line-height:1.65; }.hero-stats { display:flex; gap:34px; margin-top:28px; }.hero-stats strong { font-size:24px; }.hero-stats small { display:block; margin-top:3px; color:#78869a; font-size:11px; font-weight:500; }
.hero-art { position:relative; width:min(100%,550px); height:370px; justify-self:center; display:grid; place-items:center; }.hero-glow { position:absolute; width:70%; height:68%; right:2%; top:10%; border-radius:50%; background:radial-gradient(circle,#dbe8f8 4%,transparent 72%); filter:blur(8px); }.laptop-screen { position:absolute; width:67%; height:64%; right:7%; top:4%; padding:12px; transform:rotate(6deg); border:9px solid #18191d; border-bottom-width:14px; border-radius:12px 12px 5px 5px; background:#f1f1f1; box-shadow:0 5px 8px #18223335; }.screen-content { height:100%; display:flex; flex-direction:column; align-items:center; justify-content:center; gap:9px; color:var(--blue); }.screen-content span { font:900 22px 'Integral CF',sans-serif; }.screen-content i { width:48%; height:5px; border-radius:4px; background:#d4dfef; }.laptop-base { position:absolute; z-index:1; width:94%; height:25%; right:0; bottom:12%; display:flex; justify-content:center; transform:skewX(-26deg) rotate(5deg); border-radius:9px 9px 18px 18px; background:linear-gradient(155deg,#8e9299,#50545e 55%,#737780); box-shadow:0 16px 20px #11182730; }.keyboard { width:61%; height:45%; margin-top:12px; border:1px solid #252932; border-radius:4px; background:repeating-linear-gradient(90deg,#292d35 0 7px,#858991 8px 9px),repeating-linear-gradient(0deg,transparent 0 6px,#c2c4c9 7px 8px); }.trackpad { position:absolute; bottom:10%; left:31%; width:23%; height:33%; border:1px solid #c3c4c7; border-radius:3px; }
.blue-section { position:relative; color:white; background:var(--blue); }.schedule-section::after { content:''; position:absolute; z-index:2; right:0; bottom:0; left:0; height:42px; pointer-events:none; background:radial-gradient(ellipse 56px 38px at 56px 100%,var(--yellow) 97%,transparent 100%) 0 0/112px 42px repeat-x; }.section-heading { display:flex; align-items:center; justify-content:space-between; gap:24px; margin-bottom:28px; }.section-heading h2,.center-title { margin:0; font-family:'Integral CF',Inter,sans-serif; font-size:clamp(26px,3.1vw,42px); line-height:1.2; }.light-heading h2,.light-title { color:white; }.day-tabs { display:flex; gap:10px; }.day-tabs button { min-width:78px; padding:10px 16px; border:1px solid #dfe6f1; border-radius:11px; color:#233451; background:#fff; cursor:pointer; }.day-tabs button.active { border-color:var(--yellow); color:#754d00; background:var(--yellow); font-weight:700; }
.schedule-panel { min-height:430px; padding:24px; border-radius:18px 18px 0 0; color:var(--navy); background:white; }.class-chips { display:flex; gap:8px; overflow-x:auto; padding:0 0 18px; border-bottom:1px solid #edf0f4; }.class-chips button { flex:0 0 auto; min-width:37px; padding:7px 11px; border:0; border-radius:99px; color:#73829a; background:#eff3f8; font-size:12px; cursor:pointer; }.class-chips button.active { color:white; background:var(--blue); }.public-schedule-list { display:grid; gap:10px; padding-top:18px; }.public-schedule-row { min-height:76px; display:grid; grid-template-columns:42px 110px minmax(0,1.15fr) minmax(0,1fr) 175px; align-items:center; gap:18px; padding:12px 16px; border:1px solid #edf0f4; border-radius:13px; }.public-schedule-row>div { min-width:0; }.public-schedule-row small { display:block; margin-bottom:5px; color:#8b98aa; font-size:9px; letter-spacing:.6px; }.public-schedule-row strong { display:block; font-size:13px; line-height:1.35; }.lecturer-cell strong { overflow-wrap:anywhere; }.clock-icon { width:32px; height:32px; display:grid; place-items:center; border-radius:8px; color:var(--blue); background:#eff5ff; font-size:21px; }.room-pill,.portfolio-tag,.section-tag { justify-self:end; padding:7px 12px; border-radius:99px; color:#765900; background:#fff3b8; font-size:10px; font-weight:700; white-space:nowrap; }.room-pill { max-width:100%; overflow:hidden; text-overflow:ellipsis; }.empty-state { padding:30px; color:#7a879b; text-align:center; }
.information-section { background:radial-gradient(ellipse 29% 32% at 88% 15%,#fff4ba,transparent 75%),radial-gradient(ellipse 35% 42% at 14% 100%,#fff4c3,transparent 70%),#f7f7f8; }.center-title { margin-bottom:28px; color:var(--blue); text-align:center; }.featured-news-grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:18px; }.featured-news { min-height:245px; display:grid; grid-template-columns:43% 57%; overflow:hidden; border:1px solid #e5eaf0; border-radius:14px; background:white; }.featured-news img { width:100%; height:100%; min-height:245px; object-fit:cover; }.featured-news>div { padding:24px; }.featured-news small,.news-card small { color:#8290a3; font-size:10px; }.featured-news h3 { margin:12px 0; font-size:21px; line-height:1.2; }.featured-news p,.news-card p { color:#78869a; font-size:12px; line-height:1.5; }.featured-news a,.news-card a { color:#1766e8; font-size:11px; font-weight:700; text-decoration:none; }.news-grid { display:grid; grid-template-columns:repeat(5,minmax(0,1fr)); gap:12px; margin-top:18px; }.news-card { overflow:hidden; padding-bottom:15px; border:1px solid #e6ebf1; border-radius:12px; background:#fff; }.news-card img { width:100%; height:112px; object-fit:cover; }.news-card small,.news-card h3,.news-card a { display:block; margin:10px 12px 0; }.news-card h3 { min-height:40px; font-size:13px; line-height:1.35; }.announcement-strip { height:39px; display:flex; align-items:center; overflow:hidden; margin-top:18px; border-radius:8px; background:white; color:var(--navy); }.announcement-strip>strong { height:100%; display:grid; place-items:center; padding:0 15px; color:#896000; background:var(--yellow); font-size:10px; white-space:nowrap; }.announcement-track { display:flex; min-width:max-content; gap:70px; padding-left:22px; animation:announce-scroll 24s linear infinite; font-size:10px; }.announcement-track span { white-space:nowrap; }@keyframes announce-scroll { to { transform:translateX(-42%); } }
.rukamu-section { padding-top:66px; }.wave-top { position:absolute; top:0; left:0; right:0; height:52px; background:radial-gradient(38px 30px at 38px 0,var(--yellow) 98%,transparent 100%) 0 0/112px 52px repeat-x; }.rukamu-section>.center-title { position:relative; margin:14px 0 30px; }.section-tag { justify-self:start; display:inline-block; padding:6px 12px; color:white; background:#6ba5ef; font-size:9px; }.service-grid { display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); gap:18px; margin-top:18px; }.service-grid article { min-height:210px; padding:25px 23px; border-radius:10px; color:#263750; background:white; }.service-grid article>span { display:grid; width:30px; height:30px; place-items:center; border-radius:8px; color:#2676e7; background:var(--yellow); font-size:12px; font-weight:800; }.service-grid h3 { margin:20px 0 9px; font-size:16px; }.service-grid p { color:#728097; font-size:12px; line-height:1.55; }.portfolio-heading { margin:34px 0 15px; text-align:right; }.portfolio-grid { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:18px; }.portfolio-card { overflow:hidden; border-radius:10px; color:#18345a; background:white; box-shadow:0 8px 18px #173b7020; }.portfolio-card img { width:100%; height:205px; object-fit:cover; }.portfolio-card>div { min-height:155px; padding:16px; }.portfolio-tag { justify-self:start; display:inline-block; padding:5px 8px; color:white; background:#297ce1; font-size:9px; }.portfolio-card h3 { margin:11px 0 6px; font-size:17px; }.portfolio-card p { min-height:34px; color:#718198; font-size:11px; line-height:1.45; }.portfolio-card a { color:#1163e5; font-size:10px; font-weight:700; text-decoration:none; }
.lecturer-section { background:radial-gradient(ellipse 30% 40% at 94% 0,#fff2ad,transparent 74%),#f0f5fa; }.filter-pills { display:flex; flex-wrap:wrap; justify-content:center; gap:9px; margin:0 auto 28px; }.filter-pills button { padding:9px 18px; border:1px solid #dae2ed; border-radius:99px; color:#64758f; background:white; font-size:11px; cursor:pointer; }.filter-pills button.active { border-color:var(--blue); color:white; background:var(--blue); box-shadow:0 3px 7px #2878dd40; }.lecturer-carousel { display:grid; grid-template-columns:44px 1fr 44px; align-items:center; gap:12px; }.carousel-arrow { width:42px; height:42px; border:0; border-radius:50%; color:var(--blue); background:white; box-shadow:0 3px 10px #14254219; font-size:24px; cursor:pointer; }.lecturer-grid { display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); gap:18px; }.lecturer-card { min-height:345px; display:flex; flex-direction:column; align-items:center; padding:30px 20px 24px; border-radius:28px; background:white; box-shadow:0 12px 24px #18365b0b; text-align:center; }.lecturer-card img { width:102px; height:102px; border:4px solid #edf3fa; border-radius:50%; object-fit:cover; object-position:center 24%; }.lecturer-card h3 { margin:18px 0 5px; font-size:15px; line-height:1.35; }.lecturer-card>small { color:#8a98ac; font-size:10px; }.lecturer-card>span { margin-top:16px; padding:8px 15px; border-radius:99px; color:#1768e8; background:#eff5ff; font-size:10px; }.lecturer-card p { margin:auto 0 0; padding-top:18px; color:#7b8aa0; font-size:11px; line-height:1.5; }.faculty-stats { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:16px; margin-top:38px; }.faculty-stats article { min-height:100px; display:flex; align-items:center; gap:16px; padding:20px; border-radius:14px; background:white; }.faculty-stats article>span { width:40px; height:40px; display:grid; place-items:center; border-radius:10px; color:var(--blue); background:#eaf2ff; font-size:20px; }.faculty-stats strong { display:block; font-size:24px; }.faculty-stats b,.faculty-stats small { display:block; }.faculty-stats b { font-size:11px; }.faculty-stats small { margin-top:4px; color:#8997a9; font-size:9px; }
.achievement-section { padding-top:66px; }.achievement-pills button.active { border-color:var(--yellow); color:#896000; background:var(--yellow); }.achievement-panel { overflow:hidden; border-radius:12px; color:var(--navy); background:white; }.achievement-toolbar { display:flex; gap:10px; padding:20px 22px; }.achievement-toolbar input { flex:1; min-width:120px; }.achievement-toolbar input,.achievement-toolbar select { height:38px; padding:0 13px; border:1px solid #e1e7ef; border-radius:8px; color:#56657b; background:#fff; font:inherit; font-size:11px; }.achievement-toolbar select { min-width:115px; }.achievement-table-wrap { overflow-x:auto; }.achievement-table { width:100%; border-collapse:collapse; font-size:11px; }.achievement-table th { height:40px; padding:8px; color:#6e7e94; background:#f7f9fb; font-size:9px; }.achievement-table td { height:50px; padding:9px 12px; border-top:1px solid #eef1f4; text-align:center; white-space:nowrap; }.achievement-table td:nth-child(2),.achievement-table td:nth-child(3) { text-align:left; }.achievement-table td strong { display:block; font-size:11px; }.achievement-table td strong small { display:block; margin-top:3px; color:#8391a4; font-weight:400; }.level-pill { padding:5px 9px; border-radius:99px; color:#246fe2; background:#e6f0ff; font-size:9px; }.award-cell { color:#138244; font-weight:700; }.detail-button { padding:6px 13px; border:0; border-radius:6px; color:white; background:var(--blue); font-size:10px; cursor:pointer; }.table-summary { display:block; padding:15px 22px; color:#8290a3; font-size:10px; }.achievement-charts { display:grid; grid-template-columns:1fr 1fr; gap:18px; margin-top:20px; }.achievement-charts article { min-height:270px; padding:22px; border-radius:12px; color:var(--navy); background:white; }.achievement-charts h3 { margin:0; font-size:13px; }.bar-chart { height:190px; display:flex; align-items:flex-end; justify-content:space-around; margin-top:20px; border-bottom:1px solid #e8edf4; background:repeating-linear-gradient(to bottom,transparent 0 45px,#eff2f5 46px 47px); }.bar-chart span { position:relative; width:12%; border-radius:4px 4px 0 0; background:#307fe5; }.bar-chart small { position:absolute; bottom:-18px; left:50%; transform:translateX(-50%); color:#77859a; font-size:9px; }.donut-chart { width:160px; height:160px; display:grid; place-items:center; margin:28px auto 0; border-radius:50%; background:conic-gradient(#31c89a 0 35%,#657990 35% 48%,#984bff 48% 60%,#ff9e13 60% 76%,#307fe5 76%); }.donut-chart span { width:82px; height:82px; display:grid; place-items:center; border-radius:50%; color:#182944; background:white; font-size:18px; font-weight:700; }
.projects-section { background:radial-gradient(ellipse 35% 33% at 90% 10%,#fff4c0,transparent 75%),#f0f5fa; }.featured-project { display:grid; grid-template-columns:1.1fr .9fr; overflow:hidden; margin-bottom:18px; border-radius:16px; background:white; box-shadow:0 10px 25px #1c38520e; }.featured-project>img { width:100%; height:100%; min-height:365px; object-fit:cover; }.featured-project>div { padding:34px; }.featured-project small { color:#7590b2; font-size:10px; }.featured-project h3 { margin:14px 0; font-size:clamp(23px,2.8vw,36px); line-height:1.2; }.featured-project p { color:#738198; font-size:13px; line-height:1.55; }.featured-project .project-student { color:#1d2f49; font-size:12px; font-weight:700; }.featured-project button,.project-card button { padding:10px 15px; border:0; border-radius:8px; color:white; background:var(--blue); font-size:11px; cursor:pointer; }.project-grid { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:15px; }.project-card { overflow:hidden; border-radius:12px; background:white; box-shadow:0 5px 18px #1c38520a; }.project-card img { width:100%; height:150px; object-fit:cover; }.project-card>div { padding:16px; }.project-card h3 { margin:0 0 7px; font-size:14px; line-height:1.35; }.project-card small,.project-card p { color:#78869b; font-size:10px; line-height:1.45; }.project-card p { min-height:36px; }
.public-footer { color:white; background:var(--blue); }.footer-main { display:grid; grid-template-columns:1.2fr 1fr 1.2fr 1.1fr; gap:38px; padding:55px max(5.5vw,28px); }.footer-main img { width:38px; height:32px; float:left; margin-right:10px; filter:brightness(0) invert(1); }.footer-main strong { display:block; font-size:15px; }.footer-main p,.footer-main a { color:#e0ecff; font-size:11px; line-height:1.7; }.footer-main h3 { margin:0 0 16px; font-size:12px; letter-spacing:.5px; }.footer-main>div:nth-child(2) a { display:block; margin-bottom:8px; text-decoration:none; }.social-links { margin-top:15px; }.official-link { display:inline-block; margin-top:8px; padding:10px 16px; border-radius:5px; color:#715100!important; background:var(--yellow); font-weight:700; text-decoration:none; }.footer-bottom { margin:0 4%; padding:20px 0; border-top:1px solid #ffffff45; color:#d9e8ff; font-size:10px; text-align:center; }.footer-bottom div { margin-top:10px; font-size:9px; }
.public-modal-backdrop { position:fixed; z-index:50; inset:0; display:grid; place-items:center; padding:20px; background:#10233b99; }.public-modal { position:relative; width:min(560px,100%); padding:34px; border-radius:16px; background:white; box-shadow:0 20px 60px #0d1b2b55; }.public-modal>button { position:absolute; top:12px; right:15px; border:0; color:#677890; background:transparent; font-size:26px; cursor:pointer; }.public-modal small { color:#788ba4; font-size:11px; }.public-modal h2 { margin:10px 0; font-size:24px; }.public-modal p { color:#677890; line-height:1.55; }
.public-section { padding-block:clamp(34px,7vh,72px); padding-inline:max(4vw,24px); }
.center-title.light-title { color:#fff; }
.hero-section { min-height:clamp(390px,calc(100vh - 95px),820px); padding-top:40px; padding-bottom:45px; }
.schedule-panel { min-height:clamp(290px,53vh,500px); }
.lecturer-card { min-height:clamp(280px,45vh,360px); padding:26px 20px 22px; }
.lecturer-card h3 { display:-webkit-box; max-width:100%; overflow:hidden; -webkit-line-clamp:2; -webkit-box-orient:vertical; }
.schedule-section::after { display:none; }
.information-section { position:relative; isolation:isolate; padding-bottom:clamp(75px,9vh,110px); background:radial-gradient(ellipse 52% 46% at 100% 14%,rgba(255,218,62,.48),rgba(255,232,145,.25) 43%,transparent 79%),radial-gradient(ellipse 52% 46% at 7% 100%,rgba(255,220,65,.43),rgba(255,234,153,.24) 48%,transparent 80%),#f7f7f8; }
.information-section::before,.information-section::after { content:''; position:absolute; z-index:0; right:0; left:0; height:90px; pointer-events:none; background:linear-gradient(var(--yellow),var(--yellow)) bottom/100% 68px no-repeat,radial-gradient(ellipse 64px 22px at 64px 22px,var(--yellow) 98%,transparent 100%) 0 0/128px 90px repeat-x; }
.information-section::before { top:-72px; background-color:#f7f7f8; }
.information-section::after { bottom:0; background-color:var(--blue); transform:scaleY(-1); }
.information-section>* { position:relative; z-index:1; }
.hero-section { background:radial-gradient(ellipse 48% 50% at 94% 12%,rgba(255,220,62,.34),transparent 78%),radial-gradient(ellipse 38% 45% at 6% 92%,rgba(255,224,76,.25),transparent 82%),#f7f7f8; }
.lecturer-section,.projects-section { background:radial-gradient(ellipse 52% 46% at 100% 14%,rgba(255,218,62,.36),rgba(255,232,145,.2) 43%,transparent 79%),radial-gradient(ellipse 48% 46% at 7% 100%,rgba(255,220,65,.31),rgba(255,234,153,.2) 48%,transparent 80%),#f7f7f8; }
.featured-news { height:auto; min-height:0; aspect-ratio:2.1 / 1; }
.featured-news img { min-height:0; }
.wave-top { display:none; }
.schedule-panel,.featured-news,.news-card,.service-grid article,.portfolio-card,.lecturer-card,.faculty-stats article,.achievement-panel,.achievement-charts article,.featured-project,.project-card,.public-modal,.announcement-strip { background:#fff; }
.announcement-strip>strong { flex:0 0 auto; }
.announcement-window { min-width:0; flex:1; overflow:hidden; }
.announcement-track { display:flex; width:max-content; min-width:max-content; align-items:center; gap:70px; padding-left:22px; }
.announcement-track.scrolling { position:relative; left:100%; animation:announce-scroll var(--ticker-duration,28s) linear infinite; }
@keyframes announce-scroll { from { left:100%; transform:translateX(0); } to { left:0; transform:translateX(-100%); } }
@media (max-width:900px) { .public-nav { width:96%; padding:0 15px; }.public-nav-links { gap:11px; }.public-nav-links a { font-size:10px; }.public-section { padding-right:28px; padding-left:28px; }.hero-section { min-height:480px; }.public-schedule-row { grid-template-columns:35px 95px minmax(150px,1fr) minmax(160px,1fr); gap:10px; }.room-pill { grid-column:4; justify-self:start; }.lecturer-grid { gap:10px; }.lecturer-card { min-height:320px; padding:22px 12px; }.lecturer-card h3 { font-size:12px; }.news-grid { grid-template-columns:repeat(3,minmax(0,1fr)); }.achievement-table { min-width:900px; } }
@media (max-width:900px) { .hero-section { min-height:clamp(390px,calc(100vh - 95px),480px); } }
@media (max-width:640px) { .public-nav { top:5px; height:auto; min-height:54px; margin-top:5px; padding:8px 12px; }.public-nav-links { justify-content:flex-start; gap:14px; overflow-x:auto; }.public-nav-links a { font-size:10px; }.public-logo { width:28px; }.public-logo img { width:26px; }.nav-eye { width:34px; height:32px; }.public-section { scroll-margin-top:65px; padding:48px 18px; }.hero-section { min-height:560px; grid-template-columns:1fr; align-content:center; gap:12px; padding-top:45px; }.hero-copy h1 { font-size:32px; }.hero-copy>p { font-size:13px; }.hero-art { height:250px; }.section-heading { align-items:flex-start; flex-direction:column; }.day-tabs { width:100%; overflow-x:auto; }.day-tabs button { min-width:68px; padding:9px; }.schedule-panel { min-height:300px; padding:13px; }.class-chips { overflow-x:auto; }.public-schedule-row { grid-template-columns:32px 1fr; gap:10px; }.public-schedule-row .subject,.public-schedule-row>div:nth-child(4),.room-pill { grid-column:2; }.public-schedule-row .room-pill { justify-self:start; }.featured-news-grid { grid-template-columns:1fr; }.featured-news { min-height:180px; grid-template-columns:38% 62%; }.featured-news img { min-height:180px; }.featured-news>div { padding:14px; }.featured-news h3 { font-size:15px; }.featured-news p { display:-webkit-box; overflow:hidden; -webkit-line-clamp:3; -webkit-box-orient:vertical; }.news-grid { grid-template-columns:repeat(2,minmax(0,1fr)); }.news-card img { height:95px; }.service-grid { grid-template-columns:repeat(2,minmax(0,1fr)); gap:10px; }.service-grid article { min-height:180px; padding:16px; }.portfolio-grid { grid-template-columns:1fr; }.portfolio-card img { height:180px; }.lecturer-carousel { grid-template-columns:30px 1fr 30px; gap:5px; }.carousel-arrow { width:30px; height:30px; }.lecturer-grid { grid-template-columns:repeat(2,minmax(0,1fr)); }.lecturer-card { min-height:270px; padding:18px 9px; border-radius:18px; }.lecturer-card img { width:75px; height:75px; }.lecturer-card p { font-size:9px; }.faculty-stats { grid-template-columns:1fr; gap:10px; margin-top:22px; }.faculty-stats article { min-height:76px; }.achievement-toolbar { flex-wrap:wrap; padding:12px; }.achievement-toolbar input { flex-basis:100%; }.achievement-charts { grid-template-columns:1fr; }.achievement-charts article { min-height:230px; }.featured-project { grid-template-columns:1fr; }.featured-project>img { min-height:210px; max-height:250px; }.featured-project>div { padding:20px; }.featured-project h3 { font-size:24px; }.project-grid { grid-template-columns:1fr; }.project-card img { height:180px; }.footer-main { grid-template-columns:1fr 1fr; gap:22px; padding:36px 22px; }.footer-main p,.footer-main a { font-size:10px; } }
@media (max-width:640px) { .information-section { padding-top:78px; padding-bottom:90px; }.information-section::before { top:-48px; height:78px; background:linear-gradient(var(--yellow),var(--yellow)) bottom/100% 58px no-repeat,radial-gradient(ellipse 52px 20px at 52px 20px,var(--yellow) 98%,transparent 100%) 0 0/104px 78px repeat-x; background-color:#f7f7f8; }.wave-top { height:48px; background:linear-gradient(var(--yellow),var(--yellow)) bottom/100% 24px no-repeat,radial-gradient(ellipse 34px 25px at 34px 24px,var(--yellow) 98%,transparent 100%) 0 0/68px 48px repeat-x; } }
.achievement-table { width:100%; min-width:100%; table-layout:fixed; }
.achievement-table th,.achievement-table td { white-space:normal; overflow-wrap:anywhere; }
.achievement-table th:nth-child(1),.achievement-table td:nth-child(1) { width:5%; }
.achievement-table th:nth-child(2),.achievement-table td:nth-child(2) { width:25%; }
.achievement-table th:nth-child(3),.achievement-table td:nth-child(3) { width:17%; }
.achievement-table th:nth-child(4),.achievement-table td:nth-child(4) { width:11%; }
.achievement-table th:nth-child(5),.achievement-table td:nth-child(5) { width:10%; }
.achievement-table th:nth-child(6),.achievement-table td:nth-child(6) { width:8%; }
.achievement-table th:nth-child(7),.achievement-table td:nth-child(7) { width:12%; }
.achievement-table th:nth-child(8),.achievement-table td:nth-child(8) { width:12%; }
.achievement-table td:last-child { padding-right:6px; padding-left:6px; }
.achievement-table .detail-button { white-space:nowrap; }
@media (max-width:900px) { .achievement-table { min-width:900px; } }
.day-tabs { gap:8px; }
.day-tabs button { min-width:70px; height:32px; padding:0 14px; border-radius:7px; font-size:11px; }
@media (max-width:640px) { .day-tabs button { min-width:68px; height:32px; padding:0 12px; border-radius:7px; font-size:10px; } }
.information-section { padding-top:clamp(80px,8vh,96px); }
@media (max-width:640px) { .information-section { padding-top:88px; } }
.lecturer-grid.slide-from-next { animation:lecturer-slide-in-from-right .38s cubic-bezier(.2,.75,.3,1) both; }
.lecturer-grid.slide-from-previous { animation:lecturer-slide-in-from-left .38s cubic-bezier(.2,.75,.3,1) both; }
@keyframes lecturer-slide-in-from-right { from { opacity:.25; transform:translateX(28px); } to { opacity:1; transform:translateX(0); } }
@keyframes lecturer-slide-in-from-left { from { opacity:.25; transform:translateX(-28px); } to { opacity:1; transform:translateX(0); } }
@media (prefers-reduced-motion:reduce) { .lecturer-grid.slide-from-next,.lecturer-grid.slide-from-previous { animation-duration:.01ms; } }
.information-section::before,.information-section::after { display:none; }
.information-section { padding-top:clamp(34px,7vh,72px); }
.schedule-section::after { display:block; height:82px; background:linear-gradient(var(--yellow),var(--yellow)) bottom/100% 57px no-repeat,radial-gradient(ellipse 66px 34px at 60px 34px,var(--yellow) 99%,transparent 100%) 0 0/120px 82px repeat-x; }
.schedule-section { margin-top:-36px; padding-top:clamp(28px,3.5vh,40px); padding-bottom:clamp(2px,calc(7vh - 32px),40px); }
.schedule-panel { padding-bottom:110px; }
.rukamu-section { padding-top:clamp(115px,12vh,140px); }
.rukamu-section .wave-top { position:absolute; z-index:0; top:0; right:0; left:0; display:block; height:90px; pointer-events:none; background:linear-gradient(var(--yellow),var(--yellow)) bottom/100% 65px no-repeat,radial-gradient(ellipse 66px 34px at 60px 34px,var(--yellow) 99%,transparent 100%) 0 0/120px 90px repeat-x,radial-gradient(ellipse 52% 46% at 100% 14%,rgba(255,218,62,.48),rgba(255,232,145,.25) 43%,transparent 79%),radial-gradient(ellipse 52% 46% at 7% 100%,rgba(255,220,65,.43),rgba(255,234,153,.24) 48%,transparent 80%),#f7f7f8; }
.rukamu-section>*:not(.wave-top) { position:relative; z-index:1; }
@media (max-width:640px) {
  .information-section { padding-top:48px; }
  .schedule-section { margin-top:-24px; padding-top:24px; padding-bottom:16px; }
  .schedule-panel { padding-bottom:81px; }
  .schedule-section::after { height:72px; background:linear-gradient(var(--yellow),var(--yellow)) bottom/100% 47px no-repeat,radial-gradient(ellipse 54px 29px at 48px 29px,var(--yellow) 99%,transparent 100%) 0 0/96px 72px repeat-x; }
  .rukamu-section { padding-top:108px; }
  .rukamu-section .wave-top { height:80px; background:linear-gradient(var(--yellow),var(--yellow)) bottom/100% 55px no-repeat,radial-gradient(ellipse 54px 29px at 48px 29px,var(--yellow) 99%,transparent 100%) 0 0/96px 80px repeat-x,radial-gradient(ellipse 52% 46% at 100% 14%,rgba(255,218,62,.48),rgba(255,232,145,.25) 43%,transparent 79%),radial-gradient(ellipse 52% 46% at 7% 100%,rgba(255,220,65,.43),rgba(255,234,153,.24) 48%,transparent 80%),#f7f7f8; }
}
.schedule-section .section-heading { margin-bottom:36px; }
.schedule-section .section-heading h2 { letter-spacing:.025em; }
.schedule-section .day-tabs { gap:12px; }
.schedule-section .day-tabs button { min-width:76px; min-height:36px; padding:0 16px; border-radius:9px; }
.schedule-panel { padding-top:28px; }
.schedule-section .class-chips { gap:10px; padding-bottom:20px; }
.schedule-section .class-chips button { padding:9px 12px; }
.schedule-section .public-schedule-list { gap:14px; padding-top:22px; }
.schedule-section .public-schedule-row { min-height:84px; }
@media (max-width:640px) {
  .schedule-section .section-heading { margin-bottom:28px; }
  .schedule-section .day-tabs { gap:8px; }
  .schedule-section .day-tabs button { min-width:68px; min-height:34px; padding:0 12px; }
  .schedule-panel { padding-top:18px; }
  .schedule-section .class-chips { gap:8px; padding-bottom:16px; }
  .schedule-section .class-chips button { padding:8px 10px; }
  .schedule-section .public-schedule-list { gap:10px; padding-top:16px; }
  .schedule-section .public-schedule-row { min-height:78px; }
}
.information-section { padding-top:clamp(34px,5vh,56px); padding-bottom:clamp(36px,5vh,56px); }
.information-section .center-title { margin-bottom:22px; }
.information-section .featured-news { aspect-ratio:2.55 / 1; }
.information-section .news-grid { gap:10px; margin-top:14px; }
@media (max-width:640px) {
  .information-section { padding:36px 18px 48px; }
  .information-section .featured-news { min-height:180px; aspect-ratio:auto; }
}
.filter-pills button { transition:background-color .22s ease,color .22s ease,border-color .22s ease,box-shadow .22s ease,transform .22s ease; }
.filter-pills button:active { transform:scale(.97); }
.public-schedule-row,.featured-news,.news-card,.service-grid article,.portfolio-card,.lecturer-card,.faculty-stats article,.achievement-charts article,.featured-project,.project-card { transition:transform .24s ease,box-shadow .24s ease,border-color .24s ease; }
.featured-news img,.news-card img,.portfolio-card img,.featured-project>img,.project-card img { transition:transform .32s ease; }
.day-tabs button,.class-chips button,.filter-pills button,.carousel-arrow,.detail-button,.featured-project button,.project-card button,.nav-eye { transition:transform .2s ease,background-color .2s ease,color .2s ease,border-color .2s ease,box-shadow .2s ease; }
.featured-news a,.news-card a,.portfolio-card a { display:inline-block; transition:transform .2s ease,color .2s ease; }
.achievement-table tbody tr { transition:background-color .2s ease; }
.achievement-table tbody tr:hover { background:#f5f9ff; }
@media (hover:hover) {
  .public-schedule-row:hover,.featured-news:hover,.news-card:hover,.service-grid article:hover,.portfolio-card:hover,.lecturer-card:hover,.faculty-stats article:hover,.achievement-charts article:hover,.featured-project:hover,.project-card:hover { transform:translateY(-4px); box-shadow:0 14px 28px #18365b18; }
  .featured-news:hover img,.news-card:hover img,.portfolio-card:hover img,.featured-project:hover>img,.project-card:hover img { transform:scale(1.035); }
  .day-tabs button:hover,.class-chips button:hover,.filter-pills button:hover,.carousel-arrow:hover,.detail-button:hover,.featured-project button:hover,.project-card button:hover,.nav-eye:hover { transform:translateY(-2px); box-shadow:0 6px 14px #18365b20; }
  .featured-news a:hover,.news-card a:hover,.portfolio-card a:hover { transform:translateX(3px); }
}
.day-tabs button:active,.class-chips button:active,.filter-pills button:active,.carousel-arrow:active,.detail-button:active,.featured-project button:active,.project-card button:active,.nav-eye:active { transform:scale(.97); }
@media (prefers-reduced-motion:reduce) {
  .public-schedule-row,.featured-news,.news-card,.service-grid article,.portfolio-card,.lecturer-card,.faculty-stats article,.achievement-charts article,.featured-project,.project-card,.featured-news img,.news-card img,.portfolio-card img,.featured-project>img,.project-card img,.day-tabs button,.class-chips button,.filter-pills button,.carousel-arrow,.detail-button,.featured-project button,.project-card button,.nav-eye,.featured-news a,.news-card a,.portfolio-card a { transition-duration:.01ms; }
}
.featured-project button { margin-top:14px; padding:11px 18px; }
</style>
