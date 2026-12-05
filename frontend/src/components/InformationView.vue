<script setup lang="ts">
import { computed, onMounted, ref, watch } from 'vue'
import ActionIcon from './ActionIcon.vue'

type Article = {
  id: number
  category: string
  title: string
  summary: string
  date: string
  image: string
}

const storageKey = 'siteman-information-v1'
const defaultArticles: Article[] = [
  { id: 1, category: 'AKADEMIK', title: 'Perubahan Jadwal UTS Semester Ganjil 2023/2024', summary: 'Sehubungan dengan adanya agenda nasional, maka jadwal ujian tengah semester akan disesuaikan kembali sesuai instruksi akademik.', date: '12 Oktober 2023', image: 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=900&q=80' },
  { id: 2, category: 'EVENT', title: 'Workshop Multimedia: UI/UX Design for Mobile Apps', summary: 'Ikuti pelatihan intensif merancang antarmuka aplikasi mobile menggunakan tools terkini bersama pakar industri multimedia.', date: '15 Oktober 2023', image: 'https://images.unsplash.com/photo-1521737711867-e3b97375f902?auto=format&fit=crop&w=900&q=80' },
  { id: 3, category: 'KEMAHASISWAAN', title: 'Beasiswa Prestasi Semester Ganjil Telah Dibuka', summary: 'Kesempatan bagi mahasiswa aktif yang memiliki prestasi akademik maupun non-akademik untuk mengajukan dana bantuan pendidikan.', date: '18 Oktober 2023', image: 'https://images.unsplash.com/photo-1523050854058-8df90110c9f1?auto=format&fit=crop&w=900&q=80' },
  { id: 4, category: 'AKADEMIK', title: 'Maintenance Server SIAKAD Selama Akhir Pekan', summary: 'Layanan sistem informasi akademik akan mengalami gangguan sementara dikarenakan adanya pemeliharaan rutin pada pusat data.', date: '20 Oktober 2023', image: 'https://images.unsplash.com/photo-1558494949-ef010cbdcc31?auto=format&fit=crop&w=900&q=80' },
  { id: 5, category: 'EVENT', title: 'Lomba Inovasi Teknologi Tepat Guna Tingkat Nasional', summary: 'Daftarkan tim terbaik untuk berkompetisi dalam menciptakan solusi teknologi bagi permasalahan masyarakat di pedesaan.', date: '22 Oktober 2023', image: 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?auto=format&fit=crop&w=900&q=80' },
  { id: 6, category: 'KEMAHASISWAAN', title: 'Pembukaan Pendaftaran UKM Olahraga dan Seni', summary: 'Wadah bagi mahasiswa untuk menyalurkan bakat di bidang non-akademik kembali membuka pendaftaran anggota baru.', date: '25 Oktober 2023', image: 'https://images.unsplash.com/photo-1531415074968-036ba1b575da?auto=format&fit=crop&w=900&q=80' },
]

const articles = ref<Article[]>(defaultArticles)
const runningText = ref('Selamat datang di Sistem Informasi Teknik Multimedia dan Jaringan.')
const speed = ref(5)
const notice = ref('')
const showEditor = ref(false)
const editingId = ref<number | null>(null)
const form = ref({ category: 'AKADEMIK', title: '', summary: '', date: '', image: '' })
const categories = ['AKADEMIK', 'EVENT', 'KEMAHASISWAAN']
const modalHeading = computed(() => editingId.value === null ? 'Tambah Berita' : 'Edit Berita')

watch([runningText, speed], persistLocalInformation)

function persistLocalInformation() {
  localStorage.setItem(storageKey, JSON.stringify({ articles: articles.value, runningText: runningText.value, speed: speed.value }))
  window.dispatchEvent(new Event('siteman-information-updated'))
}

function getCsrfToken() {
  const cookie = document.cookie.split('; ').find((item) => item.startsWith('XSRF-TOKEN='))
  return cookie ? decodeURIComponent(cookie.slice('XSRF-TOKEN='.length)) : ''
}

async function uploadInformation() {
  const response = await fetch('/api/information', {
    method: 'PUT',
    credentials: 'include',
    headers: {
      Accept: 'application/json',
      'Content-Type': 'application/json',
      'X-XSRF-TOKEN': getCsrfToken(),
    },
    body: JSON.stringify({ articles: articles.value, runningText: runningText.value, speed: speed.value }),
  })
  if (!response.ok) throw new Error(`Permintaan gagal (${response.status})`)
}

onMounted(async () => {
  try {
    const saved = localStorage.getItem(storageKey)
    if (saved) {
      const state = JSON.parse(saved) as { articles?: Article[]; runningText?: string; speed?: number }
      if (Array.isArray(state.articles)) articles.value = state.articles
      if (typeof state.runningText === 'string') runningText.value = state.runningText
      if (typeof state.speed === 'number') speed.value = state.speed
    }
  } catch {
    notice.value = 'Data tersimpan tidak dapat dibaca.'
  }

  try {
    const response = await fetch('/api/information', { headers: { Accept: 'application/json' }, credentials: 'include', cache: 'no-store' })
    if (!response.ok) return
    const result = await response.json() as { data?: { articles?: Article[]; runningText?: string; speed?: number } | null }
    if (!result.data) {
      await uploadInformation()
      return
    }
    if (Array.isArray(result.data.articles)) articles.value = result.data.articles
    if (typeof result.data.runningText === 'string') runningText.value = result.data.runningText
    if (typeof result.data.speed === 'number') speed.value = result.data.speed
    persistLocalInformation()
  } catch {
    // Keep the saved browser copy available if the API is temporarily offline.
  }
})

async function saveState(message = 'Perubahan berhasil disimpan.') {
  persistLocalInformation()
  try {
    await uploadInformation()
    notice.value = message
  } catch {
    notice.value = 'Tersimpan di browser, tetapi server belum menerima perubahan.'
  }
  window.setTimeout(() => { notice.value = '' }, 2600)
}

function openCreate() {
  editingId.value = null
  form.value = { category: 'AKADEMIK', title: '', summary: '', date: new Date().toLocaleDateString('id-ID', { day: '2-digit', month: 'long', year: 'numeric' }), image: '' }
  showEditor.value = true
}

function openEdit(article: Article) {
  editingId.value = article.id
  form.value = { category: article.category, title: article.title, summary: article.summary, date: article.date, image: article.image }
  showEditor.value = true
}

function saveArticle() {
  const data = { ...form.value, image: form.value.image.trim() || 'https://images.unsplash.com/photo-1497366754035-f200968a6e72?auto=format&fit=crop&w=900&q=80' }
  if (editingId.value === null) {
    articles.value.unshift({ id: Date.now(), ...data })
  } else {
    const index = articles.value.findIndex((article) => article.id === editingId.value)
    if (index >= 0) articles.value[index] = { id: editingId.value, ...data }
  }
  showEditor.value = false
  saveState(editingId.value === null ? 'Berita berhasil ditambahkan.' : 'Berita berhasil diperbarui.')
}

function deleteArticle(id: number) {
  articles.value = articles.value.filter((article) => article.id !== id)
  saveState('Berita berhasil dihapus.')
}

function updateDisplay() {
  saveState('Running Text TV berhasil diperbarui.')
}

function openTvPreview() {
  window.location.assign('/tv')
}
</script>

<template>
  <main class="information-page">
    <header class="information-heading">
      <div><h1>Manajemen Informasi</h1><p>Pengelolaan berita dan pengumuman operasional Teknik Multimedia dan Jaringan.</p></div>
      <button class="visibility-button" aria-label="Buka tampilan TV informasi" title="Buka tampilan TV" @click="openTvPreview"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2.5 12s3.3-5 9.5-5 9.5 5 9.5 5-3.3 5-9.5 5-9.5-5-9.5-5Z"/><circle cx="12" cy="12" r="2.3"/></svg></button>
    </header>

    <div class="information-toolbar">
      <span v-if="notice" class="information-notice" role="status">{{ notice }}</span>
      <button class="add-article-button" @click="openCreate"><span aria-hidden="true">＋</span> Berita</button>
    </div>

    <section class="article-grid" aria-label="Daftar berita">
      <article v-for="article in articles" :key="article.id" class="article-card">
        <div class="article-image-wrap">
          <img :src="article.image" :alt="article.title" loading="lazy" @error="($event.target as HTMLImageElement).classList.add('image-unavailable')">
        </div>
        <div class="article-content">
          <div class="article-meta"><span class="article-category" :class="article.category.toLowerCase()">{{ article.category }}</span><time>{{ article.date }}</time></div>
          <h2>{{ article.title }}</h2>
          <p>{{ article.summary }}</p>
          <div class="article-actions record-action-row">
            <button class="record-action-edit" :aria-label="`Edit ${article.title}`" title="Edit berita" @click="openEdit(article)"><ActionIcon type="edit" /> <span>Edit</span></button>
            <button class="record-action-delete" :aria-label="`Hapus ${article.title}`" title="Hapus berita" @click="deleteArticle(article.id)"><ActionIcon type="delete" /> <span>Hapus</span></button>
          </div>
        </div>
      </article>
      <p v-if="articles.length === 0" class="empty-articles">Belum ada berita. Tekan tombol “＋ Berita” untuk menambahkan.</p>
    </section>

    <section class="running-text-panel" aria-labelledby="running-text-title">
      <div class="running-text-heading">
        <div class="running-text-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="13" rx="2"/><path d="M8 21h8m-4-3v3M7 9h10M7 12h7"/></svg></div>
        <div><h2 id="running-text-title">Running Text TV</h2><p>Atur konten teks berjalan dan kecepatan tayang pada layar TV</p></div>
      </div>
      <label class="running-message-label" for="running-message">Konten Teks</label>
      <textarea id="running-message" v-model="runningText" rows="2" placeholder="Tulis pengumuman yang akan tampil di TV…"></textarea>
      <div class="running-text-controls">
        <div class="speed-control"><label for="running-speed">Kecepatan Gerak</label><output>{{ speed }}</output><div class="speed-slider"><span>1</span><input id="running-speed" v-model.number="speed" type="range" min="1" max="10"><span>10</span></div></div>
        <button class="update-display-button" @click="updateDisplay"><span aria-hidden="true">☁</span> Perbarui Tampilan</button>
      </div>
    </section>

    <div v-if="showEditor" class="article-modal-backdrop" @click.self="showEditor = false">
      <section class="article-modal" role="dialog" aria-modal="true" aria-labelledby="article-modal-title">
        <button class="article-modal-close" aria-label="Tutup" @click="showEditor = false">×</button>
        <h2 id="article-modal-title">{{ modalHeading }}</h2>
        <form @submit.prevent="saveArticle">
          <label>Kategori<select v-model="form.category"><option v-for="category in categories" :key="category">{{ category }}</option></select></label>
          <label>Judul<input v-model="form.title" required maxlength="140" placeholder="Judul berita"></label>
          <label>Ringkasan<textarea v-model="form.summary" required rows="3" maxlength="300" placeholder="Ringkasan singkat berita"></textarea></label>
          <div class="article-form-row"><label>Tanggal<input v-model="form.date" required placeholder="Contoh: 26 Oktober 2026"></label><label>URL gambar<input v-model="form.image" type="url" placeholder="https://…"></label></div>
          <button class="add-article-button article-save-button" type="submit">Simpan Berita</button>
        </form>
      </section>
    </div>
  </main>
</template>
