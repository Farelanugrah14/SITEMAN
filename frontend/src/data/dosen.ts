export type Dosen = {
  id: number
  nama: string
  nip: string
  jabatan: string
  keahlian: string
  email: string
  telepon: string
  foto: string
}

export const defaultDosen: Dosen[] = [
  { id: 1, nama: 'Dr. Ir. Nurhayati, S.Si., M.T., IPM.', nip: '197205032000122001', jabatan: 'Lektor Kepala', keahlian: 'Engineering Vocational Education, Information Technology', email: 'nurhayati_tmj@poliupg.ac.id', telepon: '', foto: '/dosen/dosen-01.jpg' },
  { id: 2, nama: 'Asriyadi, S.ST., M.Eng.', nip: '197708142003121002', jabatan: 'Lektor', keahlian: 'Mobile Programming, Internet of Things, Embedded System', email: 'asriyadi@poliupg.ac.id', telepon: '', foto: '/dosen/dosen-02.jpg' },
  { id: 4, nama: 'Muh. Ahyar, S.ST., M.T.', nip: '198410272008121003', jabatan: 'Lektor Kepala', keahlian: 'Network Information and Multimedia, Web Design Development', email: 'ahyar@poliupg.ac.id', telepon: '', foto: '/dosen/dosen-04.jpg' },
  { id: 5, nama: 'Syahrir, S.T., M.T.', nip: '198512192015041003', jabatan: 'Lektor', keahlian: 'Animation, Digital Image Processing, Computer Vision, Artificial Intelligence, Graphic Design Development, Game App Development, Multimedia App Development', email: 'syahrir@poliupg.ac.id', telepon: '', foto: '/dosen/dosen-05.jpg' },
  { id: 6, nama: 'Mardawia Mabe Parenreng, S.ST., M.T.', nip: '198610172015042002', jabatan: 'Lektor', keahlian: 'Digital Image Processing, Internet of Things, Computer Network', email: 'mmparenreng@poliupg.ac.id', telepon: '', foto: '/dosen/dosen-06.jpg' },
  { id: 7, nama: 'Alvian Bastian, S.ST., M.Sc.', nip: '198709052019031006', jabatan: 'Lektor', keahlian: 'Information Technology, Information Security, Software Development, Web Design Development', email: 'alvianbastian@poliupg.ac.id', telepon: '', foto: '/dosen/dosen-07.jpg' },
  { id: 8, nama: 'Nurul Khaerani Hamzidah, S.T., M.T.', nip: '198908142019032020', jabatan: 'Lektor', keahlian: 'Digital Image Processing, Computer Vision, Multimedia Graphic Design, Game App Development, Multimedia App Development', email: 'nkhamzidah@poliupg.ac.id', telepon: '', foto: '/dosen/dosen-08.png' },
  { id: 9, nama: 'Ainun Jariyah, S.T., M.T.', nip: '198909072022032007', jabatan: 'Asisten Ahli', keahlian: 'Multimedia Engineering Technology, Audio Processing Technology', email: 'ainunjariyah@poliupg.ac.id', telepon: '', foto: '/dosen/dosen-09.jpg' },
  { id: 10, nama: 'Muh. Irsan S, S.Kom., M.T.', nip: '199106172022031005', jabatan: 'Asisten Ahli', keahlian: 'Web Design Development, Information Technology', email: 'muhirsan@poliupg.ac.id', telepon: '', foto: '/dosen/dosen-10.jpg' },
  { id: 11, nama: 'Andi Hamdianah, S.Kom., M.Kom.', nip: '199210202023212050', jabatan: 'Asisten Ahli', keahlian: 'Artificial Intelligence, Information Technology, Neural Network', email: 'hamdianah@poliupg.ac.id', telepon: '', foto: '/dosen/dosen-11.jpg' },
  { id: 12, nama: 'Irvan Muzakkir, S.Kom., M.Kom.', nip: '198603112024211017', jabatan: 'Asisten Ahli', keahlian: 'Web Design Development, Digital Image Processing, Artificial Intelligence', email: 'irvanmuzakkir@poliupg.ac.id', telepon: '', foto: '/dosen/dosen-12.jpg' },
  { id: 13, nama: 'Andi Syarwani, S.ST., M.T.', nip: '199108032024062002', jabatan: 'Asisten Ahli', keahlian: 'Digital Image Processing, Computer Vision, Artificial Intelligence', email: 'andisyarwani@poliupg.ac.id', telepon: '', foto: '/dosen/dosen-13.jpg' },
  { id: 14, nama: 'Nurhikmayana Janna, S.T., M.Kom.', nip: '199407182024062001', jabatan: 'Asisten Ahli', keahlian: 'Information System', email: 'nurhikmayanajanna@poliupg.ac.id', telepon: '', foto: '/dosen/dosen-14.jpg' },
  { id: 15, nama: 'M. Rudini Kurniawan Amiruddin, S.ST., M.T.', nip: '199505252024061001', jabatan: 'Asisten Ahli', keahlian: 'Artificial Intelligence, Machine Learning, Image Processing, Computer Vision', email: 'm.rudinikurniawan@poliupg.ac.id', telepon: '', foto: '/dosen/dosen-15.png' },
  { id: 16, nama: 'Achmad Zulfajri Syaharuddin, S.ST., M.T.', nip: '199611022024061003', jabatan: 'Asisten Ahli', keahlian: 'Animation, Web Development, Image Processing, Mobile App Development', email: 'achmadzulfajri@poliupg.ac.id', telepon: '', foto: '/dosen/dosen-16.jpg' },
  { id: 17, nama: 'Andi Asyraf Furqan, S.Kom., M.Kom.', nip: '199611122024061002', jabatan: 'Asisten Ahli', keahlian: 'Information System', email: 'andiasyraffurqan@poliupg.ac.id', telepon: '', foto: '/dosen/dosen-17.jpg' },
  { id: 18, nama: 'Sri Suci Indasari, S.Kom., M.Kom.', nip: '199711052024062001', jabatan: 'Asisten Ahli', keahlian: 'Information System, Big Data', email: 'srisuci@poliupg.ac.id', telepon: '', foto: '/dosen/dosen-18.jpg' },
  { id: 19, nama: 'Harun Musa, S.Kom., M.Kom.', nip: '199007172025061003', jabatan: 'Staf Pengajar', keahlian: '', email: 'harummusa@poliupg.ac.id', telepon: '', foto: '/dosen/dosen-19.png' },
  { id: 20, nama: 'Nur Ilham Asnawi, S.Pd., M.Pd.', nip: '199607212025061008', jabatan: 'Staf Pengajar', keahlian: '', email: 'nurilham.asnawi@poliupg.ac.id', telepon: '', foto: '/dosen/dosen-20.png' },
  { id: 21, nama: 'Muhammad Rijal, S.Kom., M.Kom.', nip: '199805032025061005', jabatan: 'Staf Pengajar', keahlian: '', email: 'muhammad.rijal@poliupg.ac.id', telepon: '', foto: '/dosen/dosen-21.png' },
]

const originalPhotoPaths: Record<string, string> = Object.fromEntries(
  [1, 2, 3, 4, 5, 6, 7, 9, 10, 11, 12, 13, 14, 16, 17, 18].map((id) => [
    `/dosen/dosen-${String(id).padStart(2, '0')}.png`,
    `/dosen/dosen-${String(id).padStart(2, '0')}.jpg`,
  ]),
)

export function normalizeDosenPhotos(list: Dosen[]): Dosen[] {
  return list.map((item) => ({ ...item, foto: originalPhotoPaths[item.foto] ?? item.foto }))
}

