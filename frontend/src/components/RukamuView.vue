<script setup lang="ts">
import { computed, onMounted, ref } from 'vue'
import ActionIcon from './ActionIcon.vue'
import { defaultPortfolios, defaultServices, loadRukamuData, rukamuStorageKey, type Portfolio, type Service } from '../data/rukamu'

const portfolios = ref<Portfolio[]>(defaultPortfolios.map((item) => ({ ...item })))
const services = ref<Service[]>(defaultServices.map((item) => ({ ...item })))
const totalPortfolio = computed(() => portfolios.value.length)
const publishedCount = computed(() => portfolios.value.filter(item => item.status === 'AKTIF').length)
const activeServices = computed(() => services.value.filter(item => item.active).length)
const modal = ref<'portfolio' | 'service' | null>(null)
const editingPortfolio = ref<number | null>(null)
const editingService = ref<number | null>(null)
const portfolioForm = ref({ category: 'BRANDING & IDENTITY', title: '', description: '', status: 'AKTIF' as 'AKTIF' | 'DRAFT', image: '', owner: 'Admin RUKAMU' })
const serviceForm = ref({ name: '', description: '', active: true })
const message = ref('')

function openTvPreview() {
  window.history.pushState({}, '', '/tv/rukamu')
  window.dispatchEvent(new PopStateEvent('popstate'))
}

onMounted(() => {
  const data = loadRukamuData()
  portfolios.value = data.portfolios
  services.value = data.services
})
function persist(text: string) {
  localStorage.setItem(rukamuStorageKey, JSON.stringify({ portfolios: portfolios.value, services: services.value }))
  message.value = text
  window.setTimeout(() => { message.value = '' }, 2400)
}
function createPortfolio() {
  editingPortfolio.value = null
  portfolioForm.value = { category: 'BRANDING & IDENTITY', title: '', description: '', status: 'AKTIF', image: '', owner: 'Admin RUKAMU' }
  modal.value = 'portfolio'
}
function editPortfolio(item: Portfolio) {
  editingPortfolio.value = item.id
  portfolioForm.value = { category: item.category, title: item.title, description: item.description, status: item.status, image: item.image, owner: item.owner }
  modal.value = 'portfolio'
}
function savePortfolio() {
  const item = { ...portfolioForm.value, image: portfolioForm.value.image || 'https://images.unsplash.com/photo-1497366754035-f200968a6e72?auto=format&fit=crop&w=900&q=80' }
  if (editingPortfolio.value === null) portfolios.value.unshift({ id: Date.now(), ...item })
  else portfolios.value = portfolios.value.map(row => row.id === editingPortfolio.value ? { id: row.id, ...item } : row)
  modal.value = null
  persist('Portfolio tersimpan.')
}
function deletePortfolio(id: number) { portfolios.value = portfolios.value.filter(item => item.id !== id); persist('Portfolio dihapus.') }
function createService() { editingService.value = null; serviceForm.value = { name: '', description: '', active: true }; modal.value = 'service' }
function editService(item: Service) { editingService.value = item.id; serviceForm.value = { name: item.name, description: item.description, active: item.active }; modal.value = 'service' }
function saveService() {
  if (editingService.value === null) services.value.push({ id: Date.now(), ...serviceForm.value })
  else services.value = services.value.map(row => row.id === editingService.value ? { id: row.id, ...serviceForm.value } : row)
  modal.value = null
  persist('Layanan tersimpan.')
}
function deleteService(id: number) { services.value = services.value.filter(item => item.id !== id); persist('Layanan dihapus.') }
</script>

<template>
  <main class="rukamu-page">
    <header class="rukamu-heading"><div><h1>Portfolio RUKAMU</h1><p>Informasi mengenai profil, sejarah, visi, dan misi program studi.</p></div><button class="visibility-button" aria-label="Buka tampilan TV RUKAMU" title="Buka tampilan TV RUKAMU" @click="openTvPreview"><svg viewBox="0 0 24 24"><path d="M2.5 12s3.3-5 9.5-5 9.5 5 9.5 5-3.3 5-9.5 5-9.5-5-9.5-5Z"/><circle cx="12" cy="12" r="2.3"/></svg></button></header>
    <p v-if="message" class="rukamu-message" role="status">{{ message }}</p>
    <section class="rukamu-stats"><article><span class="rukamu-stat-icon blue">▰</span><div><small>Total Portfolio</small><strong>{{ totalPortfolio }}</strong></div></article><article><span class="rukamu-stat-icon green">☁</span><div><small>Published</small><strong>{{ publishedCount }}</strong></div></article><article><span class="rukamu-stat-icon orange">⚙</span><div><small>Total Services</small><strong>{{ services.length }}</strong></div></article></section>
    <section class="rukamu-section-heading"><div><h2>Manajemen Portfolio</h2><p>Kelola karya dan dokumentasi kegiatan Ruang Kreasi Multimedia.</p></div><button class="rukamu-primary" @click="createPortfolio">＋ Tambah Portfolio</button></section>
    <section class="rukamu-cards"><article v-for="item in portfolios" :key="item.id" class="rukamu-card"><div class="rukamu-cover"><img :src="item.image" :alt="item.title" @error="($event.target as HTMLImageElement).classList.add('image-unavailable')"><span :class="item.status.toLowerCase()">{{ item.status }}</span></div><div class="rukamu-card-body"><small class="rukamu-category">{{ item.category }}</small><h3>{{ item.title }}</h3><p>{{ item.description }}</p><footer class="rukamu-owner"><span><i>{{ item.owner.slice(0, 1) }}</i>{{ item.owner }}</span></footer><div class="rukamu-card-actions record-action-row"><button class="record-action-edit" aria-label="Edit portfolio" title="Edit portfolio" @click="editPortfolio(item)"><ActionIcon type="edit" /> <span>Edit</span></button><button class="record-action-delete" aria-label="Hapus portfolio" title="Hapus portfolio" @click="deletePortfolio(item.id)"><ActionIcon type="delete" /> <span>Hapus</span></button></div></div></article></section>
    <section class="rukamu-section-heading service-heading"><div><h2>Manajemen Layanan</h2></div><button class="rukamu-outline" @click="createService">＋ Tambah Layanan</button></section>
    <div class="service-table-wrap"><table class="service-table"><thead><tr><th>No</th><th>Nama Layanan</th><th>Deskripsi</th><th>Status</th><th>Aksi</th></tr></thead><tbody><tr v-for="(item, index) in services" :key="item.id"><td>{{ String(index + 1).padStart(2, '0') }}</td><td><strong>{{ item.name }}</strong></td><td>{{ item.description }}</td><td><span class="service-status" :class="{ inactive: !item.active }">{{ item.active ? 'Aktif' : 'Non-aktif' }}</span></td><td class="service-actions"><button aria-label="Edit layanan" title="Edit layanan" @click="editService(item)"><ActionIcon type="edit" /></button><button aria-label="Hapus layanan" title="Hapus layanan" @click="deleteService(item.id)"><ActionIcon type="delete" /></button></td></tr><tr v-if="!services.length"><td colspan="5" class="service-empty">Belum ada layanan.</td></tr></tbody></table></div>
    <footer class="rukamu-pagination"><span>Menampilkan 1-{{ portfolios.length }} dari {{ portfolios.length }} portfolio</span></footer>
    <div v-if="modal" class="rukamu-modal-backdrop" @click.self="modal = null"><section class="rukamu-modal" role="dialog" aria-modal="true"><button class="rukamu-close" @click="modal = null">×</button><h2>{{ modal === 'portfolio' ? (editingPortfolio === null ? 'Tambah Portfolio' : 'Edit Portfolio') : (editingService === null ? 'Tambah Layanan' : 'Edit Layanan') }}</h2><form v-if="modal === 'portfolio'" @submit.prevent="savePortfolio"><label>Kategori<input v-model="portfolioForm.category" required></label><label>Nama karya<input v-model="portfolioForm.title" required></label><label>Deskripsi<textarea v-model="portfolioForm.description" required rows="3"></textarea></label><label>URL gambar<input v-model="portfolioForm.image" type="url"></label><label>Pemilik<input v-model="portfolioForm.owner" required></label><label>Status<select v-model="portfolioForm.status"><option>AKTIF</option><option>DRAFT</option></select></label><button class="rukamu-primary" type="submit">Simpan Portfolio</button></form><form v-else @submit.prevent="saveService"><label>Nama layanan<input v-model="serviceForm.name" required></label><label>Deskripsi<textarea v-model="serviceForm.description" required rows="3"></textarea></label><label class="service-checkbox"><input v-model="serviceForm.active" type="checkbox"> Layanan aktif</label><button class="rukamu-primary" type="submit">Simpan Layanan</button></form></section></div>
  </main>
</template>
