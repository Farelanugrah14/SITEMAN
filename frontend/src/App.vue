<script setup lang="ts">
import { computed, onMounted, onUnmounted, ref, watch } from 'vue'
import LoginView from './components/LoginView.vue'
import ScheduleView from './components/ScheduleView.vue'
import InformationView from './components/InformationView.vue'
import RukamuView from './components/RukamuView.vue'
import DosenView from './components/DosenView.vue'
import PrestasiView from './components/PrestasiView.vue'
import TugasAkhirView from './components/TugasAkhirView.vue'
import TvDashboard from './components/TvDashboard.vue'
import TvDosenDashboard from './components/TvDosenDashboard.vue'
import TvPrestasiDashboard from './components/TvPrestasiDashboard.vue'
import TvTugasAkhirDashboard from './components/TvTugasAkhirDashboard.vue'
import TvRukamuDashboard from './components/TvRukamuDashboard.vue'
import TvAutoDashboard from './components/TvAutoDashboard.vue'
import PublicWebsite from './components/PublicWebsite.vue'

const menuItems = [
  { label: 'Beranda', icon: 'home' },
  { label: 'Jadwal Kuliah', icon: 'calendar' },
  { label: 'Informasi', icon: 'megaphone' },
  { label: 'Ruang Kreasi Multimedia', icon: 'info' },
  { label: 'Profil Dosen', icon: 'user' },
  { label: 'Prestasi', icon: 'medal' },
  { label: 'Proyek TA', icon: 'folder' },
]

const activeMenu = ref('Beranda')
const isPublicPage = ref(window.location.pathname === '/')
const isAdminRoute = ref(window.location.pathname === '/admin')
const isLoginPage = ref(window.location.pathname === '/login')
const isTvPage = ref(window.location.pathname === '/tv')
const isTvAutoPage = ref(window.location.pathname === '/tv/auto')
const isTvDosenPage = ref(window.location.pathname === '/tv/dosen')
const isTvPrestasiPage = ref(window.location.pathname === '/tv/prestasi')
const isTvTugasAkhirPage = ref(window.location.pathname === '/tv/tugas-akhir')
const isTvRukamuPage = ref(window.location.pathname === '/tv/rukamu')
const signedInUser = ref<{ name: string; username: string } | null>(null)
type Announcement = { id: number; category: string; title: string; summary: string; date: string }
const announcementStorageKey = 'siteman-information-v1'
const exampleAnnouncements: Announcement[] = [
  { id: 1, category: 'AKADEMIK', title: 'Perubahan Jadwal UTS Semester Ganjil', summary: 'Jadwal ujian tengah semester akan disesuaikan dengan agenda akademik terbaru.', date: '12 Oktober 2023' },
  { id: 2, category: 'EVENT', title: 'Workshop Multimedia: UI/UX Design', summary: 'Ikuti workshop perancangan antarmuka aplikasi mobile bersama praktisi industri.', date: '15 Oktober 2023' },
  { id: 3, category: 'KEMAHASISWAAN', title: 'Beasiswa Prestasi Telah Dibuka', summary: 'Mahasiswa berprestasi dapat mengajukan bantuan pendidikan melalui program beasiswa.', date: '18 Oktober 2023' },
]
const announcements = ref<Announcement[]>(exampleAnnouncements)
const latestAnnouncements = computed(() => announcements.value.slice(0, 2))
const todayDate = ref(new Date())
const currentMonth = ref(new Date(todayDate.value.getFullYear(), todayDate.value.getMonth(), 1))
const selectedDay = ref(todayDate.value.getDate())
const monthTitle = computed(() => currentMonth.value.toLocaleDateString('id-ID', { month: 'long' }))
const yearTitle = computed(() => currentMonth.value.getFullYear())
const todayDayInCurrentMonth = computed(() =>
  todayDate.value.getFullYear() === yearTitle.value && todayDate.value.getMonth() === currentMonth.value.getMonth()
    ? todayDate.value.getDate()
    : 0,
)
const calendarCells = computed(() => {
  const firstWeekday = new Date(yearTitle.value, currentMonth.value.getMonth(), 1).getDay()
  const daysInMonth = new Date(yearTitle.value, currentMonth.value.getMonth() + 1, 0).getDate()
  return [...Array(firstWeekday).fill(null), ...Array.from({ length: daysInMonth }, (_, index) => index + 1)]
})

function shiftMonth(amount: number) {
  currentMonth.value = new Date(yearTitle.value, currentMonth.value.getMonth() + amount, 1)
  selectedDay.value = 0
}

function loadAnnouncements() {
  try {
    const saved = localStorage.getItem(announcementStorageKey)
    if (!saved) {
      announcements.value = exampleAnnouncements
      return
    }
    const parsed = JSON.parse(saved) as { articles?: Announcement[] }
    announcements.value = Array.isArray(parsed.articles) ? parsed.articles : []
  } catch {
    announcements.value = exampleAnnouncements
  }
}

watch(activeMenu, (menu) => { if (menu === 'Beranda') loadAnnouncements() })

type JadwalKuliah = {
  id: number
  kelas: string
  mata_kuliah: string
  nama_dosen: string | null
  hari: string
  jam_mulai: string
  jam_selesai: string
  ruang: string
}

const allSchedules = ref<JadwalKuliah[]>([])
const loadingSchedules = ref(true)
const scheduleError = ref('')
const currentPage = ref(1)
const pageSize = ref(calculateHomePageSize())
const todayName = computed(() =>
  new Intl.DateTimeFormat('id-ID', { weekday: 'long' })
    .format(todayDate.value)
    .toLocaleLowerCase('id-ID'),
)

const todaySchedules = computed(() =>
  allSchedules.value.filter((schedule) => schedule.hari.toLocaleLowerCase('id-ID') === todayName.value),
)
const totalClassCount = computed(() => new Set(allSchedules.value.map((schedule) => schedule.kelas)).size)
const todayScheduleCount = computed(() => todaySchedules.value.length)
const totalPages = computed(() => Math.max(1, Math.ceil(todaySchedules.value.length / pageSize.value)))
const visibleSchedules = computed(() => {
  const start = (currentPage.value - 1) * pageSize.value
  return todaySchedules.value.slice(start, start + pageSize.value)
})
const scheduleSummary = computed(() => {
  if (loadingSchedules.value) return 'Memuat jadwal…'
  if (scheduleError.value) return 'Jadwal belum dapat dimuat'
  if (todaySchedules.value.length === 0) return 'Belum ada jadwal untuk hari ini'
  const first = (currentPage.value - 1) * pageSize.value + 1
  const last = Math.min(currentPage.value * pageSize.value, todaySchedules.value.length)
  return `Menampilkan ${first}–${last} dari ${todaySchedules.value.length} jadwal hari ini`
})

async function loadSchedules() {
  loadingSchedules.value = true
  scheduleError.value = ''

  try {
    const response = await fetch('/api/jadwal-kuliah')
    if (!response.ok) throw new Error(`Permintaan gagal (${response.status})`)
    const result: { data: JadwalKuliah[] } = await response.json()
    allSchedules.value = result.data
    currentPage.value = 1
  } catch {
    scheduleError.value = 'Tidak dapat terhubung ke server jadwal.'
  } finally {
    loadingSchedules.value = false
  }
}

function formatTime(value: string) {
  return value.slice(0, 5)
}

function calculateHomePageSize() {
  const rowHeight = window.innerWidth >= 1500 ? 72 : 61
  return Math.max(5, Math.floor((window.innerHeight - 340) / rowHeight) - 1)
}

function updateHomePageSize() {
  pageSize.value = calculateHomePageSize()
  currentPage.value = Math.min(currentPage.value, totalPages.value)
}

function refreshToday() {
  const previousDate = todayDate.value
  const nextDate = new Date()
  const wasViewingCurrentMonth = currentMonth.value.getFullYear() === previousDate.getFullYear()
    && currentMonth.value.getMonth() === previousDate.getMonth()

  todayDate.value = nextDate

  if (wasViewingCurrentMonth && (previousDate.getMonth() !== nextDate.getMonth() || previousDate.getFullYear() !== nextDate.getFullYear())) {
    currentMonth.value = new Date(nextDate.getFullYear(), nextDate.getMonth(), 1)
  }

  if (selectedDay.value === previousDate.getDate()) selectedDay.value = nextDate.getDate()
}

function syncPageFromAddress() {
  isPublicPage.value = window.location.pathname === '/'
  isAdminRoute.value = window.location.pathname === '/admin'
  isLoginPage.value = window.location.pathname === '/login'
  isTvPage.value = window.location.pathname === '/tv'
  isTvAutoPage.value = window.location.pathname === '/tv/auto'
  isTvDosenPage.value = window.location.pathname === '/tv/dosen'
  isTvPrestasiPage.value = window.location.pathname === '/tv/prestasi'
  isTvTugasAkhirPage.value = window.location.pathname === '/tv/tugas-akhir'
  isTvRukamuPage.value = window.location.pathname === '/tv/rukamu'
}

function openTvPreview(path: '/tv' | '/tv/auto' | '/tv/dosen' | '/tv/prestasi' | '/tv/tugas-akhir' | '/tv/rukamu') {
  window.location.assign(path)
}

function openLogin() {
  window.history.pushState({}, '', '/login')
  syncPageFromAddress()
}

function finishLogin() {
  window.history.pushState({}, '', '/admin')
  syncPageFromAddress()
  void loadSignedInUser()
}

async function loadSignedInUser() {
  try {
    const response = await fetch('/api/user', { credentials: 'include', headers: { Accept: 'application/json' } })
    if (response.ok) signedInUser.value = await response.json()
  } catch {
    signedInUser.value = null
  }
}

async function signOut() {
  if (!signedInUser.value) {
    openLogin()
    return
  }

  try {
    await fetch('/sanctum/csrf-cookie', { credentials: 'include' })
    await fetch('/logout', {
      method: 'POST',
      credentials: 'include',
      headers: { Accept: 'application/json', 'X-XSRF-TOKEN': decodeURIComponent(document.cookie.split('; ').find((item) => item.startsWith('XSRF-TOKEN='))?.slice('XSRF-TOKEN='.length) || '') },
    })
  } finally {
    signedInUser.value = null
    window.history.pushState({}, '', '/login')
    syncPageFromAddress()
  }
}

onMounted(() => {
  window.addEventListener('popstate', syncPageFromAddress)
  window.addEventListener('resize', updateHomePageSize)
  window.addEventListener('storage', loadAnnouncements)
  loadAnnouncements()
  void loadSchedules()
  void loadSignedInUser()
})

let dateRefreshTimer: number | undefined
onMounted(() => {
  dateRefreshTimer = window.setInterval(refreshToday, 60_000)
})

onUnmounted(() => {
  window.removeEventListener('popstate', syncPageFromAddress)
  window.removeEventListener('resize', updateHomePageSize)
  window.removeEventListener('storage', loadAnnouncements)
  if (dateRefreshTimer !== undefined) window.clearInterval(dateRefreshTimer)
})
</script>

<template>
  <PublicWebsite v-if="isPublicPage" />
  <TvAutoDashboard v-else-if="isTvAutoPage" />
  <TvRukamuDashboard v-else-if="isTvRukamuPage" />
  <TvTugasAkhirDashboard v-else-if="isTvTugasAkhirPage" />
  <TvPrestasiDashboard v-else-if="isTvPrestasiPage" />
  <TvDosenDashboard v-else-if="isTvDosenPage" />
  <TvDashboard v-else-if="isTvPage" />
  <LoginView v-else-if="isLoginPage || (isAdminRoute && !signedInUser)" @authenticated="finishLogin" />
  <div v-else class="dashboard-shell">
    <aside class="sidebar">
      <div class="brand">
        <div class="brand-mark"><img src="/tmj-logo.png" alt="Logo resmi Teknik Multimedia dan Jaringan"></div>
        <div><strong>Sistem Informasi</strong><span>Teknik Multimedia dan Jaringan</span></div>
      </div>

      <nav class="navigation" aria-label="Navigasi utama">
        <button v-for="item in menuItems" :key="item.label" class="nav-item" :class="{ active: activeMenu === item.label }" @click="activeMenu = item.label">
          <span class="nav-icon" aria-hidden="true">
            <svg v-if="item.icon === 'home'" viewBox="0 0 24 24"><path d="m3 10.8 9-7.7 9 7.7v9.1a1 1 0 0 1-1 1h-5.5v-6h-5v6H4a1 1 0 0 1-1-1z" fill="currentColor" /></svg>
            <svg v-else-if="item.icon === 'calendar'" viewBox="0 0 24 24"><rect x="4" y="5.5" width="16" height="15" rx="2" fill="none" stroke="currentColor" stroke-width="2" /><path d="M8 3.5v4M16 3.5v4M4.5 9.5h15" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" /></svg>
            <svg v-else-if="item.icon === 'megaphone'" viewBox="0 0 24 24"><path d="M3 10v4a2 2 0 0 0 2 2h2l2.2 4.2a1.6 1.6 0 0 0 2.9-1.4L10.7 16H12l8 4V4l-8 4H5a2 2 0 0 0-2 2Zm17-2.8v9.6" fill="currentColor" /></svg>
            <svg v-else-if="item.icon === 'info'" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9.5" fill="currentColor" /><path d="M12 10.5v6M12 7.2h.01" fill="none" stroke="#2f7de1" stroke-width="2.5" stroke-linecap="round" /></svg>
            <svg v-else-if="item.icon === 'user'" viewBox="0 0 24 24"><circle cx="12" cy="7.5" r="4" fill="currentColor" /><path d="M4.5 20a7.5 7.5 0 0 1 15 0v.5h-15z" fill="currentColor" /></svg>
            <svg v-else-if="item.icon === 'medal'" viewBox="0 0 24 24"><path d="m7 3 5 6 5-6h3l-4 8.5a6.5 6.5 0 1 1-8 0L4 3zm5 16.5a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z" fill="currentColor" /></svg>
            <svg v-else viewBox="0 0 24 24"><path d="M3 5.5h7l2 2H21v12H3z" fill="currentColor" /></svg>
          </span><span>{{ item.label }}</span>
        </button>
      </nav>

      <button class="logout" @click="signOut"><span class="logout-icon">⇥</span>{{ signedInUser ? 'Keluar' : 'Masuk' }}</button>
    </aside>

    <ScheduleView v-if="activeMenu === 'Jadwal Kuliah'" class="main-content" />
    <InformationView v-else-if="activeMenu === 'Informasi'" class="main-content" />
    <RukamuView v-else-if="activeMenu === 'Ruang Kreasi Multimedia'" class="main-content" />
    <DosenView v-else-if="activeMenu === 'Profil Dosen'" class="main-content" />
    <PrestasiView v-else-if="activeMenu === 'Prestasi'" class="main-content" />
    <TugasAkhirView v-else-if="activeMenu === 'Proyek TA'" class="main-content" />
    <main v-else class="main-content">
      <header class="page-heading">
        <div><h1>Beranda Utama</h1><p>Pusat informasi untuk memantau jadwal kuliah dan aktivitas akademik</p></div>
        <button class="visibility-button" aria-label="Putar seluruh tampilan TV" title="Putar seluruh tampilan TV" @click="openTvPreview('/tv/auto')"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2.5 12s3.3-5 9.5-5 9.5 5 9.5 5-3.3 5-9.5 5-9.5-5-9.5-5Z"/><circle cx="12" cy="12" r="2.3"/></svg></button>
      </header>

      <section class="stats" aria-label="Ringkasan akademik">
        <article class="stat-card"><div><span>Total Kelas</span><strong>{{ totalClassCount }}</strong></div><div class="stat-icon blue-icon"><svg viewBox="0 0 24 24"><path d="M4 5.5c2.7-.8 5.4-.4 8 1.2v13c-2.6-1.6-5.3-2-8-1.2v-13Zm16 0c-2.7-.8-5.4-.4-8 1.2v13c2.6-1.6 5.3-2 8-1.2v-13Z"/></svg></div></article>
        <article class="stat-card"><div><span>Jadwal Hari Ini</span><strong>{{ todayScheduleCount }}</strong></div><div class="stat-icon amber-icon"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="8"/><path d="M12 7.5V12l3 2"/></svg></div></article>
        <article class="stat-card"><div><span>Pengumuman Baru</span><strong>{{ announcements.length }}</strong></div><div class="stat-icon violet-icon"><svg viewBox="0 0 24 24"><path d="M18 9a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9ZM10 21h4"/></svg></div></article>
      </section>

      <section class="content-grid">
        <article class="schedule-card">
          <div class="table-scroll"><table>
            <thead><tr><th>KELAS</th><th>MATA KULIAH</th><th>JAM</th></tr></thead>
            <tbody>
              <tr v-if="loadingSchedules"><td class="table-message" colspan="3">Memuat jadwal kuliah…</td></tr>
              <tr v-else-if="scheduleError"><td class="table-message error-message" colspan="3">{{ scheduleError }}</td></tr>
              <tr v-else-if="todaySchedules.length === 0"><td class="table-message" colspan="3">Belum ada jadwal kuliah untuk hari ini.</td></tr>
              <tr v-for="schedule in visibleSchedules" :key="schedule.id">
                <td><span class="class-pill" :class="schedule.kelas.toUpperCase().includes('B') ? 'blue' : 'purple'">{{ schedule.kelas }}</span></td>
                <td><strong>{{ schedule.mata_kuliah }}</strong><small>{{ schedule.nama_dosen || 'Dosen belum ditambahkan' }} · {{ schedule.ruang }}</small></td>
                <td class="time-cell">{{ formatTime(schedule.jam_mulai) }} - {{ formatTime(schedule.jam_selesai) }}</td>
              </tr>
            </tbody>
          </table></div>
          <footer class="table-footer"><span>{{ scheduleSummary }}</span><div v-if="totalPages > 1" class="pagination"><button aria-label="Halaman sebelumnya" :disabled="currentPage === 1" @click="currentPage--">‹</button><button v-for="page in totalPages" :key="page" :class="{ 'page-active': currentPage === page }" @click="currentPage = page">{{ page }}</button><button aria-label="Halaman selanjutnya" :disabled="currentPage === totalPages" @click="currentPage++">›</button></div></footer>
        </article>

        <div class="home-side-column">
          <article class="calendar-card" aria-label="Kalender akademik">
            <div class="calendar-heading"><button aria-label="Bulan sebelumnya" @click="shiftMonth(-1)">‹</button><div><strong>{{ monthTitle }}</strong><span>⌄</span><strong>{{ yearTitle }}</strong><span>⌄</span></div><button aria-label="Bulan berikutnya" @click="shiftMonth(1)">›</button></div>
            <div class="calendar-grid calendar-weekdays"><span v-for="day in ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab']" :key="day">{{ day }}</span></div>
            <div class="calendar-grid calendar-days"><button v-for="(day, index) in calendarCells" :key="`${index}-${day}`" :class="{ selected: day === selectedDay, today: day === todayDayInCurrentMonth && day !== selectedDay }" :disabled="!day" @click="day && (selectedDay = day)">{{ day }}</button></div>
          </article>

          <article class="home-announcements-card">
            <header class="home-announcements-heading"><div><h2>Pengumuman Terbaru</h2><p>Informasi akademik dan kegiatan TMJ</p></div><button aria-label="Lihat semua pengumuman" @click="activeMenu = 'Informasi'">Lihat Semua <span>→</span></button></header>
            <div v-if="latestAnnouncements.length" class="home-announcement-list">
              <article v-for="item in latestAnnouncements" :key="item.id" class="home-announcement-item">
                <div class="home-announcement-meta"><span class="home-announcement-category" :class="item.category.toLowerCase()">{{ item.category }}</span><time>{{ item.date }}</time></div>
                <h3>{{ item.title }}</h3>
                <p>{{ item.summary }}</p>
              </article>
            </div>
            <div v-else class="home-announcement-empty">Belum ada pengumuman. Tambahkan informasi baru melalui menu Informasi.</div>
          </article>
        </div>
      </section>
    </main>
  </div>
</template>
