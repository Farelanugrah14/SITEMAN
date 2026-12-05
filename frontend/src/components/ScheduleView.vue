<script setup lang="ts">
import { computed, onMounted, onUnmounted, ref, watch } from 'vue'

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

const days = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu']
const selectedDay = ref('Senin')
const schedules = ref<JadwalKuliah[]>([])
const loading = ref(false)
const error = ref('')
const currentPage = ref(1)
const pageSize = ref(calculatePageSize())
const selectedSchedule = ref<JadwalKuliah | null>(null)

const daySchedules = computed(() => schedules.value.filter((item) => item.hari.toLocaleLowerCase('id-ID') === selectedDay.value.toLocaleLowerCase('id-ID')))
const totalRooms = computed(() => new Set(daySchedules.value.map((item) => item.ruang).filter(Boolean)).size)
const totalPages = computed(() => Math.max(1, Math.ceil(daySchedules.value.length / pageSize.value)))
const visibleSchedules = computed(() => daySchedules.value.slice((currentPage.value - 1) * pageSize.value, currentPage.value * pageSize.value))
const summary = computed(() => {
  if (loading.value) return 'Memuat jadwal kuliah…'
  if (error.value) return 'Jadwal belum dapat dimuat'
  if (!daySchedules.value.length) return `Belum ada jadwal untuk hari ${selectedDay.value}.`
  return `Menampilkan ${(currentPage.value - 1) * pageSize.value + 1}–${Math.min(currentPage.value * pageSize.value, daySchedules.value.length)} dari ${daySchedules.value.length} jadwal`
})

function calculatePageSize() {
  const rowHeight = window.innerWidth >= 1500 ? 68 : 57
  return Math.max(5, Math.floor((window.innerHeight - 290) / rowHeight))
}

function updatePageSize() {
  pageSize.value = calculatePageSize()
  currentPage.value = Math.min(currentPage.value, totalPages.value)
}

async function loadSchedules() {
  loading.value = true
  error.value = ''
  try {
    const response = await fetch('/api/jadwal-kuliah')
    if (!response.ok) throw new Error('Gagal memuat jadwal')
    const result: { data: JadwalKuliah[] } = await response.json()
    schedules.value = result.data
  } catch {
    error.value = 'Tidak dapat terhubung ke server jadwal.'
  } finally {
    loading.value = false
  }
}

function formatTime(value: string) {
  return value.slice(0, 5)
}

function openTvPreview() {
  window.location.assign('/tv')
}

watch(selectedDay, () => { currentPage.value = 1 })
onMounted(() => {
  window.addEventListener('resize', updatePageSize)
  void loadSchedules()
})

onUnmounted(() => window.removeEventListener('resize', updatePageSize))
</script>

<template>
  <main class="schedule-page">
    <header class="schedule-page-heading">
      <div>
        <label class="day-picker-label" for="schedule-day">Jadwal Kuliah -</label>
        <select id="schedule-day" v-model="selectedDay" class="day-picker">
          <option v-for="day in days" :key="day" :value="day">{{ day }}</option>
        </select>
        <p>Daftar agenda perkuliahan aktif untuk hari {{ selectedDay.toLocaleLowerCase('id-ID') }}.</p>
      </div>
      <button class="visibility-button" aria-label="Buka tampilan TV jadwal kuliah" title="Buka tampilan TV" @click="openTvPreview"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2.5 12s3.3-5 9.5-5 9.5 5 9.5 5-3.3 5-9.5 5-9.5-5-9.5-5Z"/><circle cx="12" cy="12" r="2.3"/></svg></button>
    </header>

    <section class="schedule-stats" aria-label="Ringkasan jadwal">
      <article class="schedule-stat-card"><div><span>Total Sesi</span><strong>{{ loading ? '…' : `${daySchedules.length} Perkuliahan` }}</strong></div><div class="stat-icon blue-icon"><svg viewBox="0 0 24 24"><path d="M4 5.5c2.7-.8 5.4-.4 8 1.2v13c-2.6-1.6-5.3-2-8-1.2v-13Zm16 0c-2.7-.8-5.4-.4-8 1.2v13c2.6-1.6 5.3-2 8-1.2v-13Z"/></svg></div></article>
      <article class="schedule-stat-card"><div><span>Ruangan Terpakai</span><strong>{{ loading ? '…' : `${totalRooms} Lab` }}</strong></div><div class="stat-icon green-icon"><svg viewBox="0 0 24 24"><path d="M5 20V7l7-4 7 4v13M9 20v-6h6v6M8 9h.01M12 9h.01M16 9h.01"/></svg></div></article>
    </section>

    <article class="schedule-table-card">
      <div class="schedule-table-scroll">
        <table class="schedule-full-table">
          <thead><tr><th>KELAS</th><th>MATA KULIAH</th><th>JAM</th><th>RUANGAN</th><th>DOSEN<br>PENGAMPU</th><th>AKSI</th></tr></thead>
          <tbody>
            <tr v-if="loading"><td colspan="6" class="schedule-table-message">Memuat jadwal kuliah…</td></tr>
            <tr v-else-if="error"><td colspan="6" class="schedule-table-message error-message">{{ error }}</td></tr>
            <tr v-else-if="!daySchedules.length"><td colspan="6" class="schedule-table-message">Belum ada jadwal untuk hari {{ selectedDay.toLocaleLowerCase('id-ID') }}.</td></tr>
            <tr v-for="schedule in visibleSchedules" :key="schedule.id">
              <td><span class="class-pill" :class="schedule.kelas.toUpperCase().includes('B') ? 'blue' : 'purple'">{{ schedule.kelas }}</span></td>
              <td><strong>{{ schedule.mata_kuliah }}</strong><small>{{ schedule.mata_kuliah === 'Administrasi Jaringan' ? 'Networking Basics II' : schedule.mata_kuliah === 'Pemrograman Web' ? 'Frontend Engineering' : '' }}</small></td>
              <td class="schedule-time">{{ formatTime(schedule.jam_mulai) }} - {{ formatTime(schedule.jam_selesai) }}</td>
              <td>{{ schedule.ruang || 'Belum ditentukan' }}</td>
              <td>{{ schedule.nama_dosen || 'Belum ditentukan' }}</td>
              <td class="schedule-action"><button :aria-label="`Lihat detail ${schedule.mata_kuliah}`" @click="selectedSchedule = schedule">⋮</button></td>
            </tr>
          </tbody>
        </table>
      </div>
      <footer class="schedule-table-footer"><span>{{ summary }}</span><div v-if="totalPages > 1" class="pagination"><button aria-label="Halaman sebelumnya" :disabled="currentPage === 1" @click="currentPage--">‹</button><button v-for="page in totalPages" :key="page" :class="{ 'page-active': currentPage === page }" @click="currentPage = page">{{ page }}</button><button aria-label="Halaman selanjutnya" :disabled="currentPage === totalPages" @click="currentPage++">›</button></div></footer>
    </article>

    <div v-if="selectedSchedule" class="schedule-modal-backdrop" @click.self="selectedSchedule = null">
      <section class="schedule-modal" role="dialog" aria-modal="true" aria-labelledby="schedule-modal-title">
        <button class="schedule-modal-close" aria-label="Tutup" @click="selectedSchedule = null">×</button>
        <span class="schedule-modal-eyebrow">{{ selectedSchedule.kelas }} · {{ selectedSchedule.hari }}</span>
        <h2 id="schedule-modal-title">{{ selectedSchedule.mata_kuliah }}</h2>
        <dl><div><dt>Waktu</dt><dd>{{ formatTime(selectedSchedule.jam_mulai) }} - {{ formatTime(selectedSchedule.jam_selesai) }}</dd></div><div><dt>Ruangan</dt><dd>{{ selectedSchedule.ruang || 'Belum ditentukan' }}</dd></div><div><dt>Dosen pengampu</dt><dd>{{ selectedSchedule.nama_dosen || 'Belum ditentukan' }}</dd></div></dl>
      </section>
    </div>
  </main>
</template>
