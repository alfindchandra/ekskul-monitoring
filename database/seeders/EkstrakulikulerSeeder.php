<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Ekstrakurikuler;
use App\Models\User;

class EkstrakulikulerSeeder extends Seeder
{
    /**
     * Jalankan seeder untuk tabel ekstrakurikulers.
     */
    public function run(): void
    {
       

        $data = [
            [
                'nama' => 'Pramuka',
                'kategori' => 'Kepramukaan',
                'pembina_id' => 2,
                'deskripsi' => 'Ekstrakurikuler Pramuka membentuk karakter siswa yang mandiri, disiplin, dan bertanggung jawab melalui kegiatan kepramukaan.',
                'jadwal' => 'Jumat, 14:00 - 16:00',
                
                'tempat' => 'Lapangan Sekolah',
            ],
            [
                'nama' => 'Marching Band',
                'pembina_id' => 3,
                'kategori' => 'Seni Musik',
                'deskripsi' => 'Mengembangkan bakat musik dan kerjasama tim melalui formasi marching band yang kompak dan harmonis.',
                'jadwal' => 'Rabu & Sabtu, 15:00 - 17:00',
                'tempat' => 'Lapangan Sekolah',
            ],
            
            [
                'nama' => 'Karawitan',
                'kategori' => 'Seni Budaya',
                'pembina_id' => 4,
                'deskripsi' => 'Mempelajari dan memainkan alat musik gamelan Jawa serta melestarikan budaya karawitan.',
                'jadwal' => 'Selasa & Jumat, 14:00 - 16:00',
                'tempat' => 'Ruang Karawitan',
            ],
            
            [
                'nama' => 'Seni Tari',
                'kategori' => 'Seni Budaya',
                'pembina_id' => 5,
                'deskripsi' => 'Mengembangkan bakat seni tari tradisional dan modern dengan gerakan yang indah dan bermakna.',
                'jadwal' => 'Selasa & Jumat, 14:00 - 16:00',
                'tempat' => 'Aula Sekolah',
            ],
            [
                'nama' => 'Futsal',
                'pembina_id' => 6,
                'kategori' => 'Olahraga',
                'deskripsi' => 'Melatih keterampilan bermain futsal, kerjasama tim, dan sportivitas dalam pertandingan.',
                'jadwal' => 'Senin & Rabu, 15:30 - 17:30',
                'tempat' => 'Lapangan Futsal',
            ],
            [
                'nama' => 'Bola Voli',
                'pembina_id' => 7,
                'kategori' => 'Olahraga',
                'deskripsi' => 'Mengasah kemampuan bermain bola voli dengan teknik yang benar dan semangat sportivitas.',
                'jadwal' => 'Selasa & Kamis, 15:30 - 17:30',
                'tempat' => 'Lapangan Voli',
            ],
        ];

        foreach ($data as $item) {
            Ekstrakurikuler::create([
                'nama' => $item['nama'],
                'deskripsi' => $item['deskripsi'],
                'pembina_id' => $item['pembina_id'],
                'kategori' => $item['kategori'],
                'jadwal' => $item['jadwal'],
                'tempat' => $item['tempat'],
                'is_active' => true,
            ]);
        }

        $this->command->info('✅ Seeder Ekstrakurikuler berhasil dijalankan dengan total ' . count($data) . ' data.');
    }
}
