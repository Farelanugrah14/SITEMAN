<?php

namespace Database\Seeders;

use App\Models\JadwalKuliah;
use Illuminate\Database\Seeder;

class JadwalGanjil20262027Seeder extends Seeder
{
    public function run(): void
    {
        $slots = [
            1 => ['07:30:00', '08:20:00'], 2 => ['08:20:00', '09:10:00'],
            3 => ['09:10:00', '10:00:00'], 4 => ['10:20:00', '11:10:00'],
            5 => ['11:10:00', '12:00:00'], 6 => ['13:00:00', '13:50:00'],
            7 => ['13:50:00', '14:40:00'], 8 => ['14:40:00', '15:30:00'],
            9 => ['16:00:00', '16:50:00'], 10 => ['16:50:00', '17:40:00'],
            11 => ['17:40:00', '18:30:00'], 12 => ['19:00:00', '19:50:00'],
            13 => ['19:50:00', '20:40:00'], 14 => ['20:40:00', '21:30:00'],
            15 => ['21:30:00', '22:20:00'],
        ];

        $lecturers = [
            'AK-AZ' => 'Dr. A. Zulkarnain', 'JAC' => 'Achmad Afandy', 'JFM' => 'Fadel Muslaini',
            'JFT' => 'Fadli Tamrin', 'JFY' => 'Faula Yuniarta Seli', 'JIS' => 'Prof. Irfan Syamsuddin',
            'LB-AR' => 'Dr. Annahl Riadi', 'LB-MA' => 'Muhammad Alwali', 'MAA' => 'Asriyadi',
            'MAF' => 'Andi Asyraf Furqan', 'MAH' => 'Andi Hamdianah', 'MAJ' => 'Ainun Jariyah',
            'MAS' => 'Nur Ichzan AS', 'MAV' => 'Alvian Bastian', 'MAZ' => 'Achmad Zulfajri Syaharuddin',
            'MHR' => 'Harun Musa', 'MIA' => 'Nur Ilham Asnawi', 'MIM' => 'Irvan Muzakkir',
            'MIR' => 'Muh. Irsan S', 'MKA' => 'M. Rudini Kurniawan Amiruddin',
            'MMP' => 'Mardawia Mabe Parenreng', 'MNH' => 'Dr. Nurhayati',
            'MNI' => 'Nurul Khaerani Hamzidah', 'MNJ' => 'Nurhikmayana Janna',
            'MRI' => 'Muhammad Rijal', 'MSW' => 'Andi Syarwani', 'MSY' => 'Syahrir',
            'MSS' => 'Sri Suci Indasari', 'M-SR' => 'Syahril Syam',
            'KoPS-TMJ' => 'Koordinator Program Studi TMJ',
        ];

        // Each row: day, course, first slot, last slot, room code, lecturer codes.
        $schedules = [
            '1A-TMJ4' => [
                ['Senin','Algoritma dan Pemrograman',1,1,'K2-EL2.202','MAA/MIM'], ['Senin','Praktikum Algoritma dan Pemrograman',2,5,'K2-EL2.202','MAA/MIM'],
                ['Senin','Fisika',11,12,'K2-EL2.108','MAS'], ['Selasa','Pendidikan Agama',2,3,'K2-EL Ruang Teater','MIA'],
                ['Selasa','Workshop Multimedia',6,10,'K2-EL2.208','MSY/MHR/LB-MA'], ['Rabu','Pengenalan Teknologi Informasi',2,2,'K2-EL3.210','MNH/MIM'],
                ['Rabu','Praktikum Pengenalan Teknologi Informasi',3,5,'K2-EL3.210','MNH/MIM'], ['Rabu','Grafika Komputer',6,7,'K2-EL2.202','MAV/MKA'],
                ['Rabu','Praktikum Grafika Komputer',8,10,'K2-EL2.202','MAV/MKA'], ['Jumat','Arsitektur Komputer dan Sistem Operasi',6,7,'K2-EL3.209','MMP/MAF'],
                ['Jumat','Praktikum Arsitektur Komputer dan Sistem Operasi',8,10,'K2-EL3.209','MMP/MAF/LB-MA'], ['Jumat','Matematika Dasar',13,14,'K2-EL3.309','MAS'],
            ],
            '1B-TMJ4' => [
                ['Senin','Workshop Multimedia',1,4,'K2-EL2.208','MAJ/MNI/MHR'], ['Senin','Fisika',13,14,'K2-EL2.108','MAS'],
                ['Selasa','Algoritma dan Pemrograman',1,1,'K2-EL2.202','MSS/MSW'], ['Selasa','Praktikum Algoritma dan Pemrograman',2,5,'K2-EL2.202','MSS/MSW/MHR'],
                ['Rabu','Grafika Komputer',1,1,'K2-EL2.208','MAF/MRI'], ['Rabu','Praktikum Grafika Komputer',2,5,'K2-EL2.208','MAF/MRI'],
                ['Rabu','Pengenalan Teknologi Informasi',6,6,'K2-JTE-EL3.207','MIM/MAH'], ['Rabu','Praktikum Pengenalan Teknologi Informasi',7,8,'K2-JTE-EL3.207','MIM/MAH/MHR'],
                ['Jumat','Arsitektur Komputer dan Sistem Operasi',6,6,'K2-JTE-EL3.207','MAJ/MSW'], ['Jumat','Praktikum Arsitektur Komputer dan Sistem Operasi',7,10,'K2-JTE-EL3.207','MAJ/MSW/MHR'],
                ['Jumat','Matematika Dasar',11,12,'K2-EL3.309','MAS'],
            ],
            '1C-TMJ4' => [
                ['Senin','Arsitektur Komputer dan Sistem Operasi',1,1,'K2-EL2.108','MAF/MSW'], ['Senin','Praktikum Arsitektur Komputer dan Sistem Operasi',2,5,'K2-EL2.108','MAF/MSW'],
                ['Senin','Grafika Komputer',6,6,'K2-EL2.202','MKA/MRI'], ['Senin','Praktikum Grafika Komputer',7,10,'K2-EL2.202','MKA/MRI'],
                ['Selasa','Pendidikan Agama',2,3,'K2-EL Ruang Teater','MIA'], ['Selasa','Matematika Dasar',6,7,'K2-EL3.309','MAS'],
                ['Rabu','Workshop Multimedia',6,10,'K2-EL2.208','MNI/MAZ/MRI'], ['Rabu','Fisika',13,14,'K2-EL3.309','MAS'],
                ['Kamis','Algoritma dan Pemrograman',1,1,'K2-EL2.208','MIR/MAF'], ['Kamis','Praktikum Algoritma dan Pemrograman',2,5,'K2-EL2.208','MIR/MAF/MRI'],
                ['Kamis','Pengenalan Teknologi Informasi',8,8,'K2-EL3.210','MAH/MSS'], ['Kamis','Praktikum Pengenalan Teknologi Informasi',9,10,'K2-EL3.210','MAH/MSS/LB-AR'],
            ],
            '1D-TMJ4' => [
                ['Selasa','Pendidikan Agama',2,3,'K2-EL Ruang Teater','MIA'], ['Selasa','Algoritma dan Pemrograman',6,6,'K2-EL2.201','MAZ/MKA'],
                ['Selasa','Praktikum Algoritma dan Pemrograman',7,10,'K2-EL2.201','MAZ/MKA/MRI'], ['Rabu','Arsitektur Komputer dan Sistem Operasi',6,6,'K2-EL2.201','MAJ/MSS'],
                ['Rabu','Praktikum Arsitektur Komputer dan Sistem Operasi',7,10,'K2-EL2.201','MAJ/MSS/LB-AR'], ['Rabu','Fisika',11,12,'K2-EL3.309','MAS'],
                ['Kamis','Matematika Dasar',8,9,'K2-EL3.308','MAS'], ['Kamis','Pengenalan Teknologi Informasi',11,11,'K2-EL3.308','MSS/MAH'],
                ['Kamis','Praktikum Pengenalan Teknologi Informasi',12,13,'K2-EL3.308','MSS/MAH'], ['Jumat','Grafika Komputer',1,1,'K2-EL2.202','MAV'],
                ['Jumat','Praktikum Grafika Komputer',2,5,'K2-EL2.202','MAV'], ['Jumat','Workshop Multimedia',6,10,'K2-EL2.208','MSY/MKA/MRI'],
            ],
            '2A-TMJ4' => [
                ['Senin','Pemrograman Web',1,1,'K2-EL2.201','MAV/MAZ'], ['Senin','Praktikum Pemrograman Web',2,5,'K2-EL2.201','MAV/MAZ'], ['Senin','Komunikasi Data Multimedia',6,7,'K2-EL3.309','MAJ'],
                ['Selasa','Metode Numerik',1,1,'K2-EL3.209','MAS'], ['Selasa','Praktikum Metode Numerik',2,5,'K2-EL3.209','MAS/LB-MA'], ['Selasa','Pendidikan Kewarganegaraan',6,7,'K2-EL3.309','JFY'], ['Selasa','Bahasa Inggris Teknik',8,9,'K2-EL3.309','JFM'],
                ['Rabu','Aljabar Linier',2,3,'K2-EL3.309','MAS'], ['Rabu','Pendidikan Bahasa Indonesia',6,7,'K2-EL3.309','JAC'],
                ['Kamis','Pemrograman Mobile',1,1,'K2-EL2.108','MAA'], ['Kamis','Praktikum Pemrograman Mobile',2,5,'K2-EL2.108','MAA/LB-MA'],
                ['Jumat','Administrasi Jaringan',1,1,'K2-EL2.108','MNJ'], ['Jumat','Praktikum Administrasi Jaringan',2,5,'K2-EL2.108','MNJ/LB-AR'],
            ],
            '2B-TMJ4' => [
                ['Senin','Pendidikan Kewarganegaraan',1,2,'K2-EL Ruang Teater','JFY'], ['Senin','Pemrograman Mobile',6,6,'K2-EL2.201','MIR/MIM'], ['Senin','Praktikum Pemrograman Mobile',7,10,'K2-EL2.201','MIR/MIM/MHR'],
                ['Selasa','Bahasa Inggris Teknik',4,5,'K2-EL Ruang Teater','JFM'], ['Selasa','Komunikasi Data Multimedia',6,7,'K2-EL3.308','MMP'],
                ['Rabu','Administrasi Jaringan',6,6,'K2-EL2.108','MAF/MNJ'], ['Rabu','Praktikum Administrasi Jaringan',7,10,'K2-EL2.108','MAF/MNJ'],
                ['Kamis','Pendidikan Bahasa Indonesia',1,2,'K2-EL Ruang Teater','JAC'], ['Kamis','Metode Numerik',3,3,'K2-EL3.210','MAS'], ['Kamis','Praktikum Metode Numerik',4,7,'K2-EL3.210','MAS'],
                ['Kamis','Pemrograman Web',8,8,'K2-EL2.202','MAZ/MIM'], ['Kamis','Praktikum Pemrograman Web',9,12,'K2-EL2.202','MAZ/MIM'], ['Jumat','Aljabar Linier',6,7,'K2-EL3.309','MAS'],
            ],
            '2C-TMJ4' => [
                ['Senin','Pendidikan Kewarganegaraan',1,2,'K2-EL Ruang Teater','JFY'], ['Selasa','Bahasa Inggris Teknik',4,5,'K2-EL Ruang Teater','JFM'], ['Selasa','Metode Numerik',9,9,'K2-JTE-EL3.207','MAS'],
                ['Selasa','Praktikum Metode Numerik',10,13,'K2-JTE-EL3.207','MAS/LB-MA'], ['Selasa','Aljabar Linier',14,15,'K2-EL3.309','MAS'],
                ['Rabu','Administrasi Jaringan',1,1,'K2-EL2.108','MNJ'], ['Rabu','Praktikum Administrasi Jaringan',2,5,'K2-EL2.108','MNJ/LB-AR'], ['Rabu','Pendidikan Bahasa Indonesia',8,9,'K2-EL3.309','JAC'],
                ['Kamis','Komunikasi Data Multimedia',1,2,'K2-EL3.308','MNJ'], ['Kamis','Pemrograman Mobile',6,6,'K2-EL2.208','MAA/MIR'], ['Kamis','Praktikum Pemrograman Mobile',7,10,'K2-EL2.208','MAA/MIR/MHR'],
                ['Jumat','Pemrograman Web',6,6,'K2-EL2.202','MIR/MIM'], ['Jumat','Praktikum Pemrograman Web',7,10,'K2-EL2.202','MIR/MIM'],
            ],
            '2D-TMJ4' => [
                ['Senin','Pendidikan Kewarganegaraan',1,2,'K2-EL Ruang Teater','JFY'], ['Senin','Administrasi Jaringan',6,6,'K2-EL2.208','MAF'], ['Senin','Praktikum Administrasi Jaringan',7,10,'K2-EL2.208','MAF/LB-AR'],
                ['Selasa','Komunikasi Data Multimedia',2,3,'K2-EL3.309','MNJ'], ['Selasa','Bahasa Inggris Teknik',4,5,'K2-EL Ruang Teater','JFM'], ['Selasa','Pemrograman Mobile',6,6,'K2-EL2.108','MIR'],
                ['Rabu','Aljabar Linier',4,5,'K2-EL3.309','MAS'], ['Rabu','Metode Numerik',6,6,'K2-EL3.210','MAS'], ['Rabu','Praktikum Metode Numerik',7,10,'K2-EL3.210','MAS/LB-MA'],
                ['Kamis','Pendidikan Bahasa Indonesia',1,2,'K2-EL Ruang Teater','JAC'], ['Kamis','Rekayasa Jaringan Komputer Dasar',6,6,'K1-CNAP-AD305','JFT'],
                ['Jumat','Pemrograman Web',1,1,'K2-EL2.208','MIM/MSS'], ['Jumat','Praktikum Pemrograman Web',2,5,'K2-EL2.208','MIM/MSS/MRI'],
            ],
            '3A-TMJ4' => [
                ['Senin','Metode Numerik',1,5,'K2-EL3.309','MAS'], ['Senin','Kecerdasan Buatan',11,15,'K2-EL2.201','MSY/MNH/MKA/MSS'],
                ['Selasa','Internet of Things',1,5,'K2-EL2.201','MNH/MAA/MIR'], ['Selasa','Pengolahan Citra dan Video',6,10,'K2-EL2.202','MNI/MAJ/MSS/MSW'],
                ['Rabu','Pendidikan Pancasila',7,8,'K2-EL Ruang Teater','JFY'], ['Kamis','Produksi dan Pemrosesan Audio',1,5,'K2-EL2.201','MAJ'],
                ['Kamis','Keamanan Informasi',6,10,'K2-EL2.108','MAV'], ['Jumat','Proyek Multimedia dan Game',1,5,'K2-EL3.209','MAZ/MNI'],
            ],
            '3B-TMJ4' => [
                ['Senin','Proyek Multimedia dan Game',11,14,'K2-EL2.208','MNI/MHR'], ['Selasa','Keamanan Informasi',1,5,'K2-EL2.108','JIS/MAV'], ['Selasa','Internet of Things',11,15,'K2-EL2.201','MAA/MNJ/MRI'],
                ['Rabu','Produksi dan Pemrosesan Audio',1,5,'K2-EL2.202','MAJ/LB-MA'], ['Rabu','Pendidikan Pancasila',7,8,'K2-EL Ruang Teater','JFY'],
                ['Kamis','Pengolahan Citra dan Video',1,5,'K2-EL2.202','MNI/MKA/MAH'], ['Kamis','Kecerdasan Buatan',6,10,'K2-EL2.201','MNI/MAJ/MSW'], ['Jumat','Metode Numerik',1,5,'K2-EL3.309','MAS'],
            ],
            '3C-TMJ4' => [
                ['Senin','Keamanan Informasi',6,10,'K2-EL2.108','MAV'], ['Selasa','Pengolahan Citra dan Video',1,5,'K2-EL2.208','MMP/MNI/MAJ'], ['Selasa','Produksi dan Pemrosesan Audio',11,15,'K2-EL2.202','MAJ/MHR'],
                ['Rabu','Internet of Things',1,5,'K2-EL2.201','MMP/MAH/MSS'], ['Rabu','Pendidikan Pancasila',7,8,'K2-EL Ruang Teater','JFY'], ['Kamis','Metode Numerik',10,14,'K2-EL3.309','MAS'],
                ['Jumat','Proyek Multimedia dan Game',1,5,'K2-EL3.308','MSY'], ['Jumat','Kecerdasan Buatan',6,10,'K2-EL2.201','MAA/MNI/MAH'],
            ],
            '3D-TMJ4-KKSR' => [
                ['Senin','Pendidikan Pancasila',8,9,'K2-EL3.309','AK-AZ'], ['Jumat','Internet of Things',1,5,'K2-EL2.201','MAA/MMP/MIR'], ['Jumat','Keamanan Informasi',6,10,'K2-EL2.108','M-SR'],
                ['Sabtu','Produksi dan Pemrosesan Audio',1,5,'K2-EL2.208','MAJ/MSY'], ['Sabtu','Metode Numerik',6,10,'K2-EL2.208','MNI/MAS'], ['Sabtu','Pengolahan Citra dan Video',11,15,'K2-EL2.208','MNI/MAJ/MSW'],
                ['Minggu','Kecerdasan Buatan',1,5,'K2-EL2.208','MSY/MAA/MKA'], ['Minggu','Proyek Multimedia dan Game',6,10,'K2-EL2.202','MSY/MNI/MAZ'],
            ],
            '4A-TMJ4' => [
                ['Senin','Proyek Desain Arsitektur Jaringan',1,4,'K2-EL3.307','MNJ'], ['Senin','Kapita Selekta',6,10,'K2-EL3.307','MAH'], ['Selasa','Etika Profesi',6,7,'K2-EL3.307','MNH/MIA'],
                ['Selasa','Kesehatan dan Keselamatan Kerja (K3)',9,10,'K2-EL3.307','MAA'], ['Rabu','Proposal Proyek Akhir',1,2,'Tidak tercantum','KoPS-TMJ'], ['Rabu','Magang',3,10,'Tidak tercantum','KoPS-TMJ'],
                ['Jumat','Manajemen Proyek Perangkat Lunak',11,12,'K2-EL3.307','MAA/MAH'],
            ],
            '4B-TMJ4' => [
                ['Senin','Proposal Proyek Akhir',1,2,'Tidak tercantum','KoPS-TMJ'], ['Senin','Magang',3,11,'Tidak tercantum','KoPS-TMJ'], ['Selasa','Manajemen Proyek Perangkat Lunak',6,7,'K2-EL3.306','MAA/MAH'],
                ['Selasa','Kapita Selekta',9,12,'K2-EL3.306','MAH'], ['Rabu','Kesehatan dan Keselamatan Kerja (K3)',2,3,'K2-EL3.307','MAA/MAZ'], ['Rabu','Etika Profesi',6,7,'K2-EL3.307','MNH/MIA'],
                ['Jumat','Proyek Desain Arsitektur Jaringan',6,10,'K2-EL3.307','MNJ'],
            ],
            '4C-TMJ4-KKSR' => [
                ['Senin','Manajemen Proyek Perangkat Lunak',6,7,'K2-EL3.306','MAA'], ['Selasa','Proyek Desain Arsitektur Jaringan',6,10,'K2-EL3.101','MNJ/M-SR'], ['Rabu','Etika Profesi',4,5,'K2-EL3.306','MAZ'],
                ['Rabu','Kesehatan dan Keselamatan Kerja (K3)',6,7,'K2-EL3.306','MAA'], ['Kamis','Proposal Proyek Akhir',1,3,'Tidak tercantum','KoPS-TMJ'], ['Kamis','Magang',4,11,'Tidak tercantum','KoPS-TMJ'],
                ['Jumat','Kapita Selekta',11,15,'K2-EL3.306','MNI'],
            ],
        ];

        foreach ($schedules as $class => $rows) {
            foreach ($rows as [$day, $course, $firstSlot, $lastSlot, $room, $teacherCodes]) {
                $teacherNames = array_map(
                    fn (string $code): string => $lecturers[$code] ?? $code,
                    explode('/', $teacherCodes),
                );

                JadwalKuliah::updateOrCreate(
                    ['kelas' => $class, 'hari' => $day, 'mata_kuliah' => $course, 'jam_mulai' => $slots[$firstSlot][0]],
                    ['nama_dosen' => implode(' / ', $teacherNames), 'jam_selesai' => $slots[$lastSlot][1], 'ruang' => $room],
                );
            }
        }

        $this->command?->info('Jadwal semester ganjil TMJ 2026/2027 berhasil diimpor untuk '.count($schedules).' kelas.');
    }
}
