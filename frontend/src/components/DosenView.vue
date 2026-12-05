<script setup lang="ts">
import { computed, onMounted, ref } from 'vue'

import { defaultDosen, normalizeDosenPhotos, type Dosen } from '../data/dosen'
import ActionIcon from './ActionIcon.vue'
import PhotoCropper from './PhotoCropper.vue'

const storageKey = 'siteman-dosen-v1'
const dosen = ref<Dosen[]>(defaultDosen.map((item) => ({ ...item })))

const showForm = ref(false)
const editingId = ref<number | null>(null)
const photoInput = ref<HTMLInputElement | null>(null)
const notice = ref('')
const form = ref<Dosen>(emptyDosen())
const cropperOpen = ref(false)
const cropSource = ref('')
const formTitle = computed(() => editingId.value === null ? 'Tambah Dosen' : 'Edit Profil Dosen')

function emptyDosen(): Dosen {
  return { id: 0, nama: '', nip: '', jabatan: '', keahlian: '', email: '', telepon: '', foto: '' }
}

function save() {
  if (editingId.value === null) dosen.value.push({ ...form.value, id: Date.now() })
  else dosen.value = dosen.value.map((item) => item.id === editingId.value ? { ...form.value, id: item.id } : item)
  localStorage.setItem(storageKey, JSON.stringify(dosen.value))
  showForm.value = false
  notice.value = editingId.value === null ? 'Profil dosen berhasil ditambahkan.' : 'Profil dosen berhasil diperbarui.'
  window.setTimeout(() => { notice.value = '' }, 2500)
}

function addLecturer() {
  editingId.value = null
  form.value = emptyDosen()
  showForm.value = true
}

function editLecturer(item: Dosen) {
  editingId.value = item.id
  form.value = { ...item }
  showForm.value = true
}

function selectPhoto() { photoInput.value?.click() }
function openTvPreview() { window.location.assign('/tv/dosen') }
function cancelCropper() {
  cropperOpen.value = false
  cropSource.value = ''
  if (photoInput.value) photoInput.value.value = ''
}

function applyPhotoCrop(image: string) { form.value.foto = image; cancelCropper() }

function readPhoto(event: Event) {
  const file = (event.target as HTMLInputElement).files?.[0]
  if (!file) return
  const input = event.target as HTMLInputElement
  if (file.size > 2 * 1024 * 1024) {
    notice.value = 'Ukuran foto maksimal 2MB.'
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
  reader.onerror = () => { notice.value = 'Foto tidak dapat dibaca. Coba pilih file gambar lain.' }
  reader.readAsDataURL(file)
}

onMounted(() => {
  try {
    const saved = localStorage.getItem(storageKey)
    if (saved) {
      const value = JSON.parse(saved) as Dosen[]
      if (Array.isArray(value)) {
        dosen.value = normalizeDosenPhotos(value).filter((item) => item.id !== 3)
        localStorage.setItem(storageKey, JSON.stringify(dosen.value))
      }
    }
  } catch { notice.value = 'Data dosen tersimpan tidak dapat dibaca.' }
})
</script>

<template>
  <main class="dosen-page">
    <header class="dosen-heading">
      <div><h1>Profil Dosen</h1><p>Daftar Dosen Teknik Multimedia dan Jaringan</p></div>
      <div class="dosen-heading-actions">
        <button class="visibility-button" aria-label="Buka tampilan TV profil dosen" title="Buka tampilan TV dosen" @click="openTvPreview"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2.5 12s3.3-5 9.5-5 9.5 5 9.5 5-3.3 5-9.5 5-9.5-5-9.5-5Z"/><circle cx="12" cy="12" r="2.3"/></svg></button>
        <button class="dosen-add-button" @click="addLecturer"><span>＋</span> Dosen</button>
      </div>
    </header>
    <p v-if="notice" class="dosen-notice" role="status">{{ notice }}</p>

    <section class="dosen-grid" aria-label="Daftar profil dosen">
      <article v-for="item in dosen" :key="item.id" class="dosen-card">
        <button class="dosen-edit" @click="editLecturer(item)"><ActionIcon type="edit" /> <span>Edit</span></button>
        <div class="dosen-card-top">
          <img :src="item.foto || '/tmj-logo.png'" :alt="`Foto ${item.nama}`" class="dosen-photo">
          <div class="dosen-name"><h2>{{ item.nama }}</h2><small>NIP. {{ item.nip || 'Belum diisi' }}</small></div>
        </div>
        <div class="dosen-facts">
          <div><span>Jabatan</span><strong>{{ item.jabatan || 'Belum diisi' }}</strong></div>
          <div><span>Keahlian</span><strong>{{ item.keahlian || 'Belum diisi' }}</strong></div>
        </div>
      </article>
      <article v-if="!dosen.length" class="dosen-empty">Belum ada profil dosen. Tekan “＋ Dosen” untuk menambahkan data.</article>
    </section>

    <aside class="dosen-more-info">
      <div><h2>Informasi Lebih Lanjut</h2><p>Informasi lengkap mengenai profil dosen dapat diakses melalui website TMJ.</p><span class="dosen-link-label">tmj.kampus.ac.id/dosen&nbsp; ↗</span></div>
      <div class="dosen-qr" aria-label="Area QR Code"><span>▦</span><small>SCAN DI SINI</small></div>
    </aside>

    <div v-if="showForm" class="dosen-modal-backdrop" @click.self="showForm = false">
      <section class="dosen-modal" role="dialog" aria-modal="true" :aria-labelledby="'dosen-modal-title'">
        <button class="dosen-modal-close" aria-label="Tutup" @click="showForm = false">×</button>
        <h2 id="dosen-modal-title">{{ formTitle }}</h2>
        <p class="dosen-modal-subtitle">{{ editingId === null ? 'Lengkapi informasi dosen untuk menambahkan profil baru.' : 'Perbarui informasi profil dosen yang sudah terdaftar.' }}</p>
        <form @submit.prevent="save">
          <label class="dosen-photo-field">Foto Profil
            <span class="dosen-photo-control"><img v-if="form.foto" :src="form.foto" alt="Pratinjau foto profil"><span v-else class="dosen-photo-placeholder">♟</span><button type="button" @click="selectPhoto">☁&nbsp; {{ form.foto ? 'Ganti Foto' : 'Upload Foto' }}</button><small>JPG, PNG maks 2MB</small></span>
            <input ref="photoInput" class="dosen-file-input" type="file" accept="image/png,image/jpeg" @change="readPhoto">
          </label>
          <div class="dosen-form-grid">
            <label>Nama Lengkap<input v-model="form.nama" placeholder="Dr. Ahmad Subagia, M.T." required></label>
            <label>NIP<input v-model="form.nip" placeholder="1980XXXXXXXXXXXXXX"></label>
            <label>Jabatan<select v-model="form.jabatan"><option value="" disabled>Pilih Jabatan</option><option>Lektor Kepala</option><option>Lektor</option><option>Asisten Ahli</option><option>Staf Pengajar</option></select></label>
            <label>Keahlian<input v-model="form.keahlian" placeholder="Contoh: Network Security, AI"></label>
            <label>Email<input v-model="form.email" type="email" placeholder="lecturer@tmj.ac.id"></label>
            <label>Nomor Telepon<input v-model="form.telepon" type="tel" placeholder="0812XXXXXXXX"></label>
          </div>
          <footer class="dosen-form-actions"><button type="button" class="dosen-cancel" @click="showForm = false">Batal</button><button type="submit" class="dosen-save">{{ editingId === null ? '＋ Simpan Dosen' : '＋ Simpan Perubahan' }}</button></footer>
        </form>
      </section>
    </div>

    <PhotoCropper v-if="cropperOpen" :source="cropSource" @cancel="cancelCropper" @crop="applyPhotoCrop" />
  </main>
</template>

