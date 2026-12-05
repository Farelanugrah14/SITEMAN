<script setup lang="ts">
import { computed, onMounted, ref } from 'vue'
import ActionIcon from './ActionIcon.vue'
import { defaultProjects } from '../data/tugas-akhir'

type FinalProject = {
  id: number
  title: string
  student: string
  nim: string
  entryYear: string
  graduationYear: string
  examDate: string
  supervisor1: string
  supervisor2: string
  category: string
  abstract: string
  documentName: string
  documentData: string
}

const storageKey = 'siteman-tugas-akhir-v1'
const seedMarker = 'siteman-tugas-akhir-sheet-import-v1'
const projects = ref<FinalProject[]>([])
const search = ref('')
const categoryFilter = ref('')
const yearFilter = ref('')
const currentPage = ref(1)
const pageSize = 10
const form = ref<FinalProject>(emptyProject())
const showForm = ref(false)
const deleteTarget = ref<FinalProject | null>(null)
const editingId = ref<number | null>(null)
const notice = ref('')
const fileInput = ref<HTMLInputElement | null>(null)
const categories = computed(() => [...new Set(projects.value.map((item) => item.category).filter(Boolean))].sort())
const years = computed(() => [...new Set(projects.value.map((item) => item.graduationYear).filter(Boolean))].sort())
const filteredProjects = computed(() => projects.value.filter((item) => {
  const query = search.value.trim().toLocaleLowerCase('id-ID')
  const matchesSearch = !query || `${item.title} ${item.student} ${item.nim} ${item.supervisor1} ${item.supervisor2}`.toLocaleLowerCase('id-ID').includes(query)
  return matchesSearch && (!categoryFilter.value || item.category === categoryFilter.value) && (!yearFilter.value || item.graduationYear === yearFilter.value)
}))
const pageCount = computed(() => Math.max(1, Math.ceil(filteredProjects.value.length / pageSize)))
const visibleProjects = computed(() => filteredProjects.value.slice((currentPage.value - 1) * pageSize, currentPage.value * pageSize))

function emptyProject(): FinalProject {
  return { id: 0, title: '', student: '', nim: '', entryYear: '', graduationYear: '', examDate: '', supervisor1: '', supervisor2: '', category: '', abstract: '', documentName: '', documentData: '' }
}

function openCreate() {
  editingId.value = null
  form.value = emptyProject()
  showForm.value = true
}

function openEdit(item: FinalProject) {
  editingId.value = item.id
  form.value = { ...item }
  showForm.value = true
}

function save() {
  const project = { ...form.value, id: editingId.value ?? Date.now() }
  if (editingId.value === null) projects.value.unshift(project)
  else projects.value = projects.value.map((item) => item.id === editingId.value ? project : item)
  persist()
  currentPage.value = 1
  showForm.value = false
  inform(editingId.value === null ? 'Tugas akhir berhasil ditambahkan.' : 'Tugas akhir berhasil diperbarui.')
}

function persist() { localStorage.setItem(storageKey, JSON.stringify(projects.value)) }

function removeProject() {
  if (!deleteTarget.value) return
  projects.value = projects.value.filter((item) => item.id !== deleteTarget.value?.id)
  persist()
  deleteTarget.value = null
  currentPage.value = Math.min(currentPage.value, pageCount.value)
  inform('Tugas akhir berhasil dihapus.')
}

function selectDocument() { fileInput.value?.click() }

function readDocument(event: Event) {
  const input = event.target as HTMLInputElement
  const file = input.files?.[0]
  if (!file) return
  if (file.size > 1.5 * 1024 * 1024) {
    inform('Ukuran dokumen maksimal 1,5 MB untuk penyimpanan lokal.')
    input.value = ''
    return
  }
  const reader = new FileReader()
  reader.onload = () => {
    if (typeof reader.result === 'string') {
      form.value.documentName = file.name
      form.value.documentData = reader.result
    }
  }
  reader.readAsDataURL(file)
}

function downloadDocument(item: FinalProject) {
  if (!item.documentData) return
  const link = document.createElement('a')
  link.href = item.documentData
  link.download = item.documentName || 'dokumen-tugas-akhir'
  link.click()
}

function inform(message: string) {
  notice.value = message
  window.setTimeout(() => { notice.value = '' }, 2600)
}

onMounted(() => {
  try {
    const saved = localStorage.getItem(storageKey)
    if (saved) {
      const parsed = JSON.parse(saved) as FinalProject[]
      if (Array.isArray(parsed)) {
        const savedProjects = parsed.map((rawItem) => {
          const item = rawItem as FinalProject & { academicYear?: string; supervisor?: string }
          return {
            ...emptyProject(),
            ...item,
            nim: item.nim || '',
            entryYear: item.entryYear || '',
            graduationYear: item.graduationYear || (item.academicYear?.split('/')[0] ?? ''),
            supervisor1: item.supervisor1 || item.supervisor || '',
            supervisor2: item.supervisor2 || '',
            category: item.category || '',
            abstract: item.abstract || '',
            documentName: item.documentName || '',
            documentData: item.documentData || '',
          }
        })
        if (localStorage.getItem(seedMarker) !== 'done') {
          const savedIds = new Set(savedProjects.map((item) => item.id))
          projects.value = [...defaultProjects.filter((item) => !savedIds.has(item.id)).map((item) => ({ ...item })), ...savedProjects]
          localStorage.setItem(seedMarker, 'done')
          persist()
        } else projects.value = savedProjects
      }
    } else {
      projects.value = defaultProjects.map((item) => ({ ...item }))
      localStorage.setItem(seedMarker, 'done')
      persist()
    }
  } catch { inform('Data proyek tugas akhir tersimpan tidak dapat dibaca.') }
})
</script>

<template>
  <main class="ta-page">
    <header class="ta-heading">
      <div><h1>Proyek Tugas Akhir</h1><p>Daftar tugas akhir mahasiswa Teknik Multimedia dan Jaringan.</p></div>
      <a class="visibility-button" href="/tv/tugas-akhir" aria-label="Buka tampilan TV Tugas Akhir" title="Buka tampilan TV Tugas Akhir"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2.5 12s3.3-5 9.5-5 9.5 5 9.5 5-3.3 5-9.5 5-9.5-5-9.5-5Z"/><circle cx="12" cy="12" r="2.3"/></svg></a>
    </header>
    <p v-if="notice" class="ta-notice" role="status">{{ notice }}</p>

    <div class="ta-toolbar">
      <label class="ta-search"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.3"/><path d="m16 16 4.5 4.5"/></svg><input v-model="search" placeholder="Cari judul tugas akhir..." @input="currentPage = 1"></label>
      <div class="ta-filters"><select v-model="categoryFilter" aria-label="Filter kategori" @change="currentPage = 1"><option value="">Semua Kategori</option><option v-for="item in categories" :key="item">{{ item }}</option></select><select v-model="yearFilter" aria-label="Filter tahun lulus" @change="currentPage = 1"><option value="">Tahun Lulus</option><option v-for="item in years" :key="item">{{ item }}</option></select><button @click="search = ''; categoryFilter = ''; yearFilter = ''; currentPage = 1">Reset Filter</button></div>
      <button class="ta-add-button" @click="openCreate"><span>＋</span> Project</button>
    </div>

    <section class="ta-grid" aria-label="Daftar proyek tugas akhir">
      <article v-for="(item, index) in visibleProjects" :key="item.id" class="ta-card">
        <div class="ta-card-cover" :class="`tone-${index % 4}`"><span>{{ item.category === 'Artificial Intelligence' ? '◉' : item.category.toLowerCase().includes('web') ? '⌘' : item.category.toLowerCase().includes('network') ? '⌁' : '▱' }}</span></div>
        <div class="ta-card-body">
          <span class="ta-category">{{ item.category || 'Kategori belum diisi' }}</span><h2>{{ item.title }}</h2>
          <p class="ta-student">{{ item.student }} <span v-if="item.nim">· {{ item.nim }}</span></p>
          <div class="ta-card-meta"><span>♟ &nbsp;{{ [item.supervisor1, item.supervisor2].filter(Boolean).join(' / ') || 'Pembimbing belum tercatat' }}</span><span>▣ &nbsp;Angkatan {{ item.entryYear || '—' }} · Lulus {{ item.graduationYear || '—' }}</span><span v-if="item.examDate">Ujian: {{ new Date(`${item.examDate}T00:00:00`).toLocaleDateString('id-ID') }}</span></div>
          <div class="ta-card-actions record-action-row"><button class="record-action-edit" aria-label="Edit tugas akhir" @click="openEdit(item)"><ActionIcon type="edit" /> <span>Edit</span></button><button class="record-action-delete" aria-label="Hapus tugas akhir" @click="deleteTarget = item"><ActionIcon type="delete" /> <span>Hapus</span></button><button v-if="item.documentData" class="ta-document-button" @click="downloadDocument(item)">⇩ Dokumen</button></div>
        </div>
      </article>
      <div v-if="!visibleProjects.length" class="ta-empty">{{ search || categoryFilter || yearFilter ? 'Tidak ada tugas akhir yang cocok dengan filter.' : 'Belum ada data tugas akhir. Tambahkan proyek tugas akhir.' }}</div>
    </section>

    <footer class="ta-pagination"><span>Menampilkan {{ filteredProjects.length ? (currentPage - 1) * pageSize + 1 : 0 }}–{{ Math.min(currentPage * pageSize, filteredProjects.length) }} dari {{ filteredProjects.length }} proyek</span><div v-if="pageCount > 1"><button :disabled="currentPage === 1" @click="currentPage--">Sebelumnya</button><button v-for="page in pageCount" :key="page" :class="{ active: page === currentPage }" @click="currentPage = page">{{ page }}</button><button :disabled="currentPage === pageCount" @click="currentPage++">Selanjutnya</button></div></footer>

    <div v-if="showForm" class="ta-modal-backdrop" @click.self="showForm = false">
      <section class="ta-modal" role="dialog" aria-modal="true" :aria-label="editingId === null ? 'Tambah Tugas Akhir' : 'Edit Tugas Akhir'">
        <button class="ta-modal-close" aria-label="Tutup" @click="showForm = false">×</button>
        <h2>{{ editingId === null ? 'Tambah Tugas Akhir' : 'Edit Tugas Akhir' }}</h2><p>Lengkapi detail karya tugas akhir mahasiswa.</p>
        <form @submit.prevent="save">
          <label>Judul Tugas Akhir<input v-model="form.title" required placeholder="Contoh: Implementasi Deep Learning untuk Deteksi Penyakit..."></label>
          <div class="ta-form-row"><label>Nama Mahasiswa<input v-model="form.student" required placeholder="Masukkan nama lengkap"></label><label>NIM<input v-model="form.nim" placeholder="Nomor induk mahasiswa"></label></div>
          <div class="ta-form-row"><label>Dosen Pembimbing 1<input v-model="form.supervisor1" placeholder="Nama dosen pembimbing"></label><label>Dosen Pembimbing 2<input v-model="form.supervisor2" placeholder="Nama dosen pembimbing"></label></div>
          <div class="ta-form-row"><label>Tahun Masuk<input v-model="form.entryYear" inputmode="numeric" placeholder="Tahun angkatan"></label><label>Tahun Lulus<input v-model="form.graduationYear" inputmode="numeric" placeholder="Tahun ujian/lulus"></label></div>
          <div class="ta-form-row"><label>Waktu Ujian<input v-model="form.examDate" type="date"></label><label>Kategori TA<input v-model="form.category" placeholder="Kategori penelitian (opsional)"></label></div>
          <label>Deskripsi atau Abstrak<textarea v-model="form.abstract" rows="3" placeholder="Tuliskan ringkasan singkat mengenai penelitian ini..."></textarea></label>
          <label>Upload Dokumen TA</label><input ref="fileInput" class="ta-file-input" type="file" accept=".pdf,.doc,.docx" @change="readDocument">
          <button type="button" class="ta-upload-area" @click="selectDocument"><span>☁</span><strong>{{ form.documentName || 'Klik untuk upload atau drag & drop' }}</strong><small>PDF, DOC, DOCX · maksimal 1,5 MB</small></button>
          <div class="ta-modal-actions"><button type="button" @click="showForm = false">Batal</button><button type="submit">＋ {{ editingId === null ? 'Simpan Tugas Akhir' : 'Simpan Perubahan' }}</button></div>
        </form>
      </section>
    </div>

    <div v-if="deleteTarget" class="ta-modal-backdrop" @click.self="deleteTarget = null"><section class="ta-delete-modal" role="dialog" aria-modal="true"><div><h2>Hapus Tugas Akhir?</h2><p>“{{ deleteTarget.title }}” akan dihapus dari daftar.</p></div><footer><button @click="deleteTarget = null">Batal</button><button @click="removeProject">Hapus</button></footer></section></div>
  </main>
</template>
