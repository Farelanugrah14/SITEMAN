export type Portfolio = {
  id: number
  category: string
  title: string
  description: string
  status: 'AKTIF' | 'DRAFT'
  image: string
  owner: string
}

export type Service = { id: number; name: string; description: string; active: boolean }

export const rukamuStorageKey = 'siteman-rukamu-v1'
const contentVersionKey = 'siteman-rukamu-content-version'
const contentVersion = '2'

export const defaultPortfolios: Portfolio[] = [
  { id: 1, category: 'UI/UX', title: 'Short Film', description: 'Proyek kolaborasi antar mahasiswa multimedia untuk kompetisi film nasional.', status: 'AKTIF', image: 'https://images.unsplash.com/photo-1492619375914-88005aa9e8fb?auto=format&fit=crop&w=1200&q=85', owner: 'Creative Team' },
  { id: 2, category: 'Game Dev', title: 'Ancient Quest RPG', description: 'Petualangan RPG 3D dengan aset visual dinamis.', status: 'AKTIF', image: 'https://images.unsplash.com/photo-1542751371-adc38448a05e?auto=format&fit=crop&w=1200&q=85', owner: 'Game Development Team' },
  { id: 3, category: 'Audio Visual', title: 'Visionary Campus Tour', description: 'Video profil kampus dengan drone dan motion graphics.', status: 'AKTIF', image: 'https://images.unsplash.com/photo-1562774053-701939374585?auto=format&fit=crop&w=1200&q=85', owner: 'Audio Visual Team' },
  { id: 4, category: 'AR', title: 'AR Historical Marker', description: 'Monumen sejarah hidup lewat realitas tertambah.', status: 'AKTIF', image: 'https://images.unsplash.com/photo-1535223289827-42f1e9919769?auto=format&fit=crop&w=1200&q=85', owner: 'Augmented Reality Team' },
  { id: 5, category: 'IoT', title: 'Smart Agri-Sensing', description: 'Monitoring kelembapan tanah berbasis IoT.', status: 'AKTIF', image: 'https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=1200&q=85', owner: 'IoT Team' },
  { id: 6, category: 'Networking', title: 'Cloud Node Optimizer', description: 'Distribusi beban jaringan di server cloud.', status: 'AKTIF', image: 'https://images.unsplash.com/photo-1451187580459-43490279c0fa?auto=format&fit=crop&w=1200&q=85', owner: 'Networking Team' },
]

export const defaultServices: Service[] = [
  { id: 1, name: 'Desain & UI/UX', description: 'Layanan desain antarmuka, identitas visual, dan media digital.', active: true },
  { id: 2, name: 'Animasi 3D & Game', description: 'Produksi aset animasi 3D, game, dan konten interaktif.', active: true },
  { id: 3, name: 'Produksi Audio Visual', description: 'Produksi film, video, audio, dan dokumentasi.', active: true },
  { id: 4, name: 'Percetakan', description: 'Pembuatan poster, brosur, dan media cetak.', active: true },
]

export function loadRukamuData() {
  const freshData = {
    portfolios: defaultPortfolios.map((item) => ({ ...item })),
    services: defaultServices.map((item) => ({ ...item })),
  }

  try {
    const saved = localStorage.getItem(rukamuStorageKey)
    if (!saved) {
      localStorage.setItem(contentVersionKey, contentVersion)
      return freshData
    }

    const parsed = JSON.parse(saved) as { portfolios?: Portfolio[]; services?: Service[] }
    const savedPortfolios = Array.isArray(parsed.portfolios) ? parsed.portfolios : []
    const savedServices = Array.isArray(parsed.services) ? parsed.services : []

    if (localStorage.getItem(contentVersionKey) === contentVersion) {
      return {
        portfolios: savedPortfolios,
        services: savedServices,
      }
    }

    const oldSampleTitles: Record<number, string> = {
      1: 'Rebranding UniAdmin 2024',
      2: 'Short Film "Digital Echo"',
      3: 'Portrait Series: Faces of Tech',
    }
    const oldSampleServices = new Set(['Graphic Design', 'UI/UX Design', 'Video Production', 'Motion Graphics'])
    const migratedPortfolios = defaultPortfolios.map((item) => {
      const previous = savedPortfolios.find((savedItem) => savedItem.id === item.id)
      return previous && previous.title !== oldSampleTitles[item.id] ? previous : { ...item }
    })
    const migratedServices = defaultServices.map((item) => {
      const previous = savedServices.find((savedItem) => savedItem.id === item.id)
      return previous && !oldSampleServices.has(previous.name) ? previous : { ...item }
    })
    const knownPortfolioIds = new Set(defaultPortfolios.map((item) => item.id))
    const knownServiceIds = new Set(defaultServices.map((item) => item.id))

    const result = {
      portfolios: [...migratedPortfolios, ...savedPortfolios.filter((item) => !knownPortfolioIds.has(item.id))],
      services: [...migratedServices, ...savedServices.filter((item) => !knownServiceIds.has(item.id))],
    }
    localStorage.setItem(rukamuStorageKey, JSON.stringify(result))
    localStorage.setItem(contentVersionKey, contentVersion)
    return result
  } catch {
    return freshData
  }
}
