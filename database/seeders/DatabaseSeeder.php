<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Carbon;

class DatabaseSeeder extends Seeder
{
    /**
     * Jalankan seeder untuk tabel users.
     */
    public function run(): void
    {
        $now = Carbon::now();

        // Admin utama
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@sekolah.sch.id',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'email_verified_at' => $now,
            'no_telp' => '081111111111',
            'alamat' => 'Jl. Raya Pendidikan No. 1, Cepu',
        ]);

        // Daftar pembina (disesuaikan dengan ekstrakurikuler)
        $pembinas = [
            ['name' => 'Budi Santoso', 'email' => 'budi.santoso@sekolah.sch.id', 'no_telp' => '081234500001', 'alamat' => 'Jl. Diponegoro No. 1, Cepu'], // Pramuka
            ['name' => 'Nur Aisyah', 'email' => 'nur.aisyah@sekolah.sch.id', 'no_telp' => '081234500002', 'alamat' => 'Jl. Merpati No. 2, Cepu'], // BTQ
            ['name' => 'Andi Prasetyo', 'email' => 'andi.prasetyo@sekolah.sch.id', 'no_telp' => '081234500003', 'alamat' => 'Jl. Garuda No. 3, Cepu'], // Marching Band
            ['name' => 'Siti Rahmawati', 'email' => 'siti.rahmawati@sekolah.sch.id', 'no_telp' => '081234500004', 'alamat' => 'Jl. Melati No. 4, Cepu'], // Barongan
            ['name' => 'Rizal Hidayat', 'email' => 'rizal.hidayat@sekolah.sch.id', 'no_telp' => '081234500005', 'alamat' => 'Jl. Mawar No. 5, Cepu'], // Karawitan
            ['name' => 'Dewi Kartika', 'email' => 'dewi.kartika@sekolah.sch.id', 'no_telp' => '081234500006', 'alamat' => 'Jl. Kenanga No. 6, Cepu'], // Hadrah Kontemporer
            ['name' => 'Agus Setiawan', 'email' => 'agus.setiawan@sekolah.sch.id', 'no_telp' => '081234500007', 'alamat' => 'Jl. Cendana No. 7, Cepu'], // Band & Keroncong
            ['name' => 'Rina Amelia', 'email' => 'rina.amelia@sekolah.sch.id', 'no_telp' => '081234500008', 'alamat' => 'Jl. Anggrek No. 8, Cepu'], // Seni Tari
            ['name' => 'Dedi Kurniawan', 'email' => 'dedi.kurniawan@sekolah.sch.id', 'no_telp' => '081234500009', 'alamat' => 'Jl. Flamboyan No. 9, Cepu'], // Futsal
           ];

        foreach ($pembinas as $pembina) {
            User::create([
                'name' => $pembina['name'],
                'email' => $pembina['email'],
                'password' => Hash::make('password'),
                'role' => 'pembina',
                'nip' => fake()->numerify('1975##########'),
                'no_telp' => $pembina['no_telp'],
                'email_verified_at' => $now,
                'alamat' => $pembina['alamat'],
            ]);
        }

        $this->command->info('✅ Seeder User (Admin + 14 Pembina) berhasil dijalankan.');
    }
}
