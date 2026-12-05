<script setup lang="ts">
import { computed, onMounted, ref } from 'vue'
import ActionIcon from './ActionIcon.vue'
import PhotoCropper from './PhotoCropper.vue'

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

const storageKey = 'siteman-prestasi-v1'
const examples: Achievement[] = [
  { id: 1, event: 'GEMASTIK XVIII', division: 'Divisi XI Pengembangan Bisnis TIK', title: 'Pengembangan Bisnis TIK', team: 'Tim Anging Mamiri Kupasang', category: 'Kompetisi', level: '', award: 'Juara 1', date: '', year: '', description: 'Juara 1 pada Divisi XI Pengembangan Bisnis TIK.', image: '' },
  { id: 2, event: 'PKM-VGK', division: '', title: 'Tangkasami', team: '', category: 'PKM', level: '', award: '', date: '', year: '', description: 'Inovasi Pengelolaan Sampah Laut untuk Menjaga Keanekaragaman.', image: '' },
  { id: 3, event: 'PKM-KC', division: '', title: 'RiverEye', team: '', category: 'PKM', level: '', award: '', date: '', year: '', description: 'Sistem Cerdas Berbasis AI untuk Cegah Banjir Akibat Sampah.', image: '' },
  { id: 4, event: 'OLIVIA XI', division: 'Car Review Competition', title: 'Car Review Competition', team: 'Full Tank Half Skill', category: 'Kompetisi', level: '', award: 'Juara 1', date: '', year: '', description: 'Juara 1 pada kompetisi Car Review Competition.', image: '' },
]

const achievements = ref<Achievement[]>(examples.map((item) => ({ ...item })))
const form = ref<Achievement>(emptyAchievement())
const photoInput = ref<HTMLInputElement | null>(null)
const cropperOpen = ref(false)
const cropSource = ref('')
const showForm = ref(false)
const deleteTarget = ref<Achievement | null>(null)
const editingId = ref<number | null>(null)
const notice = ref('')
const totalWinners = computed(() => achievements.value.filter((item) => item.award.toLocaleLowerCase('id-ID').includes('juara 1')).length)
const pkmCount = computed(() => achievements.value.filter((item) => item.category === 'PKM').length)
const competitionCount = computed(() => achievements.value.filter((item) => item.category === 'Kompetisi').length)
const modalTitle = computed(() => editingId.value === null ? 'Tambah Prestasi Mahasiswa' : 'Edit Prestasi Mahasiswa')

function emptyAchievement(): Achievement {
  return { id: 0, event: '', division: '', title: '', team: '', category: 'Kompetisi', level: '', award: '', date: '', year: '', description: '', image: '' }
}

function selectPhoto() { photoInput.value?.click() }

function cancelCropper() {
  cropperOpen.value = false
  cropSource.value = ''
  if (photoInput.value) photoInput.value.value = ''
}

function applyPhotoCrop(image: string) {
  form.value.image = image
  cancelCropper()
}

function readPhoto(event: Event) {
  const input = event.target as HTMLInputElement
  const file = input.files?.[0]
  if (!file) return
  if (file.size > 2 * 1024 * 1024) {
    announce('Ukuran gambar maksimal 2MB.')
    input.value = ''
    return
  }
  const reader = new FileReader()
  reader.onload = () => {
    if (typeof reader.result === 'string') {
      cropSource.value = reader.result
      cropperOpen.value = true
    }
  }
  reader.onerror = () => announce('Gambar tidak dapat dibaca. Coba pilih file lain.')
  reader.readAsDataURL(file)
}

function openCreate() {
  editingId.value = null
  form.value = emptyAchievement()
  showForm.value = true
}

function openEdit(item: Achievement) {
  editingId.value = item.id
  form.value = { ...item }
  showForm.value = true
}

function save() {
  const value = { ...form.value, id: editingId.value ?? Date.now() }
  if (editingId.value === null) achievements.value.unshift(value)
  else achievements.value = achievements.value.map((item) => item.id === editingId.value ? value : item)
  localStorage.setItem(storageKey, JSON.stringify(achievements.value))
  showForm.value = false
  announce(editingId.value === null ? 'Prestasi berhasil ditambahkan.' : 'Prestasi berhasil diperbarui.')
}

function removeAchievement() {
  if (!deleteTarget.value) return
  achievements.value = achievements.value.filter((item) => item.id !== deleteTarget.value?.id)
  localStorage.setItem(storageKey, JSON.stringify(achievements.value))
  deleteTarget.value = null
  announce('Prestasi berhasil dihapus.')
}

function announce(message: string) {
  notice.value = message
  window.setTimeout(() => { notice.value = '' }, 2500)
}

function openTvPreview() { window.location.assign('/tv/prestasi') }

onMounted(() => {
  try {
    const saved = localStorage.getItem(storageKey)
    if (saved) {
      const value = JSON.parse(saved) as Achievement[]
      if (Array.isArray(value)) achievements.value = value
    } else localStorage.setItem(storageKey, JSON.stringify(achievements.value))
  } catch { announce('Data prestasi tersimpan tidak dapat dibaca.') }
})
</script>

<template>
  <main class="prestasi-page">
    <header class="prestasi-heading">
      <div><h1>Prestasi Mahasiswa</h1><p>Daftar koleksi prestasi gemilang mahasiswa Teknik Multimedia dan Jaringan.</p></div>
      <button class="visibility-button" aria-label="Buka tampilan TV" title="Buka tampilan TV" @click="openTvPreview"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2.5 12s3.3-5 9.5-5 9.5 5 9.5 5-3.3 5-9.5 5-9.5-5-9.5-5Z"/><circle cx="12" cy="12" r="2.3"/></svg></button>
    </header>
    <p v-if="notice" class="prestasi-notice" role="status">{{ notice }}</p>

    <section class="prestasi-stats">
      <article><span class="prestasi-stat-icon blue">♙</span><div><small>Total Prestasi</small><strong>{{ achievements.length }}</strong></div></article>
      <article><span class="prestasi-stat-icon amber">🏅</span><div><small>Juara 1</small><strong>{{ totalWinners }}</strong></div></article>
      <article><span class="prestasi-stat-icon green">✦</span><div><small>Program Kreativitas Mahasiswa</small><strong>{{ pkmCount }}</strong></div></article>
      <article><span class="prestasi-stat-icon violet">★</span><div><small>Kompetisi</small><strong>{{ competitionCount }}</strong></div></article>
    </section>

    <div class="prestasi-toolbar"><span>Dokumentasi prestasi mahasiswa TMJ</span><button class="prestasi-add-button" @click="openCreate"><span>＋</span> Prestasi</button></div>
    <section class="prestasi-grid" aria-label="Daftar prestasi mahasiswa">
      <article v-for="(item, index) in achievements" :key="item.id" class="prestasi-card">
        <div class="prestasi-cover" :class="`tone-${index % 4}`"><img v-if="item.image" :src="item.image" :alt="`Dokumentasi ${item.event}`"><span v-else class="prestasi-cover-icon">{{ item.category === 'PKM' ? '♻' : item.event.toLocaleLowerCase().includes('olivia') ? '🏁' : '🏆' }}</span><span class="prestasi-cover-label">{{ item.category }}</span></div>
        <div class="prestasi-card-body">
          <div class="prestasi-card-meta"><span>{{ item.event }}</span><span v-if="item.year">{{ item.year }}</span></div>
          <h2>{{ item.title || item.event }}</h2>
          <p v-if="item.division" class="prestasi-division">{{ item.division }}</p>
          <p v-if="item.team" class="prestasi-team">{{ item.award ? `${item.award} · ` : '' }}{{ item.team }}</p>
          <p v-else-if="item.award" class="prestasi-team">{{ item.award }}</p>
          <p class="prestasi-description">{{ item.description || 'Deskripsi prestasi belum ditambahkan.' }}</p>
          <footer class="prestasi-card-actions record-action-row"><button class="record-action-edit" @click="openEdit(item)"><ActionIcon type="edit" /> <span>Edit</span></button><button class="record-action-delete" @click="deleteTarget = item"><ActionIcon type="delete" /> <span>Hapus</span></button></footer>
        </div>
      </article>
      <div v-if="!achievements.length" class="prestasi-empty">Belum ada data prestasi.</div>
    </section>

    <div v-if="showForm" class="prestasi-modal-backdrop" @click.self="showForm = false">
      <section class="prestasi-modal" role="dialog" aria-modal="true" :aria-label="modalTitle">
        <button class="prestasi-modal-close" aria-label="Tutup" @click="showForm = false">×</button>
        <div class="prestasi-modal-title"><span>♙</span><div><h2>{{ modalTitle }}</h2><p>Lengkapi informasi prestasi mahasiswa yang akan ditampilkan.</p></div></div>
        <form @submit.prevent="save">
          <input ref="photoInput" class="prestasi-photo-input" type="file" accept="image/png,image/jpeg,image/webp" @change="readPhoto">
          <button type="button" class="prestasi-photo-upload" @click="selectPhoto"><img v-if="form.image" :src="form.image" alt="Pratinjau dokumentasi"><span v-else>▧</span><span><strong>{{ form.image ? 'Gambar terpilih' : 'Gambar atau Dokumentasi' }}</strong><small>Klik untuk unggah, JPG/PNG/WebP maksimal 2MB</small></span><b>＋ Unggah Gambar</b></button>
          <label>Judul Prestasi<input v-model="form.event" required placeholder="Contoh: Gemastik XVIII"></label>
          <div class="prestasi-form-row"><label>Nama Karya / Divisi<input v-model="form.division" placeholder="Nama karya atau cabang lomba"></label><label>Kategori Prestasi<select v-model="form.category"><option>Kompetisi</option><option>PKM</option><option>Akademik</option><option>Non-akademik</option></select></label></div>
          <div class="prestasi-form-row"><label>Tingkat Prestasi<input v-model="form.level" placeholder="Contoh: Nasional"></label><label>Peringkat<input v-model="form.award" placeholder="Contoh: Juara 1"></label></div>
          <div class="prestasi-form-row"><label>Tanggal Prestasi<input v-model="form.date" type="date"></label><label>Tahun Prestasi<input v-model="form.year" inputmode="numeric" placeholder="Contoh: 2026"></label></div>
          <label>Nama Tim / Mahasiswa<input v-model="form.team" placeholder="Nama tim atau mahasiswa"></label>
          <label>Deskripsi Prestasi<textarea v-model="form.description" rows="3" placeholder="Tuliskan deskripsi prestasi..."></textarea></label>
          <div class="prestasi-modal-actions"><button type="button" @click="showForm = false">Batal</button><button type="submit">＋ {{ editingId === null ? 'Simpan Prestasi' : 'Simpan Perubahan' }}</button></div>
        </form>
      </section>
    </div>

    <div v-if="deleteTarget" class="prestasi-modal-backdrop" @click.self="deleteTarget = null">
      <section class="prestasi-delete-modal" role="dialog" aria-modal="true" aria-label="Hapus prestasi">
        <span><ActionIcon type="delete" /></span><div><h2>Hapus Prestasi?</h2><p>Prestasi “{{ deleteTarget.event }}” akan dihapus dari daftar.</p></div>
        <footer><button @click="deleteTarget = null">Batal</button><button @click="removeAchievement">Hapus</button></footer>
      </section>
    </div>
    <PhotoCropper v-if="cropperOpen" :source="cropSource" :aspect-ratio="16 / 9" title="Sesuaikan Gambar Prestasi" @cancel="cancelCropper" @crop="applyPhotoCrop" />
  </main>
</template>
