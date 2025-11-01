@extends('layouts.homeapp')

@section('title', 'Sistem Monitoring Ekskul SMPN 5 Cepu')

@section('content')
    <!-- Hero Section -->
    

    <section id="galeri" class="py-20 px-4 bg-gradient-to-br from-gray-50 to-gray-100">
        <div class="container mx-auto">
            <div class="text-center mb-16 scale-in">
                <h2 class="text-4xl md:text-5xl font-bold text-gray-800 mb-4">
                    Galeri <span class="gradient-text">Kegiatan</span>
                </h2>
                <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                    Dokumentasi momen-momen terbaik dari berbagai kegiatan ekstrakurikuler
                </p>
            </div>

            <!-- Category Filter -->
            <div class="flex flex-wrap justify-center gap-3 mb-12">
                <button onclick="filterGallery('all')" class="gallery-filter active px-6 py-2 rounded-full font-semibold transition hover:shadow-lg">
                    Semua
                </button>
                <button onclick="filterGallery('olahraga')" class="gallery-filter px-6 py-2 rounded-full font-semibold transition hover:shadow-lg">
                    Olahraga
                </button>
                <button onclick="filterGallery('seni')" class="gallery-filter px-6 py-2 rounded-full font-semibold transition hover:shadow-lg">
                    Seni & Budaya
                </button>
                <button onclick="filterGallery('keagamaan')" class="gallery-filter px-6 py-2 rounded-full font-semibold transition hover:shadow-lg">
                    Keagamaan
                </button>
                <button onclick="filterGallery('prestasi')" class="gallery-filter px-6 py-2 rounded-full font-semibold transition hover:shadow-lg">
                    Prestasi
                </button>
            </div>

            <!-- Gallery Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6" id="galleryGrid">
                <!-- Gallery Item 1 - Pramuka -->
                <div class="gallery-item olahraga" data-category="olahraga">
                    <div class="relative overflow-hidden rounded-2xl shadow-lg group cursor-pointer card-hover">
                        <div class="aspect-square bg-gradient-to-br from-green-400 to-green-600 flex items-center justify-center">
                            <div class="text-center text-white p-6">
                                <svg class="w-20 h-20 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                                </svg>
                                <h3 class="text-xl font-bold">Pramuka</h3>
                                <p class="text-sm opacity-90 mt-2">Kemah Bakti 2024</p>
                            </div>
                        </div>
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/40 to-transparent opacity-0 group-hover:opacity-100 transition-all duration-300 flex items-end p-6">
                            <div class="text-white">
                                <h4 class="font-bold text-lg mb-2">Kemah Bakti Pramuka</h4>
                                <p class="text-sm mb-3">Kegiatan perkemahan tahunan di Candi Cetho</p>
                                <div class="flex items-center space-x-4 text-xs">
                                    <span>📅 15 Okt 2024</span>
                                    <span>❤️ 45 Likes</span>
                                </div>
                            </div>
                        </div>
                        <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-sm px-3 py-1 rounded-full text-xs font-semibold text-green-600">
                            Kepramukaan
                        </div>
                    </div>
                </div>

                <!-- Gallery Item 2 - Marching Band -->
                <div class="gallery-item seni" data-category="seni">
                    <div class="relative overflow-hidden rounded-2xl shadow-lg group cursor-pointer card-hover">
                        <div class="aspect-square bg-gradient-to-br from-purple-400 to-purple-600 flex items-center justify-center">
                            <div class="text-center text-white p-6">
                                <svg class="w-20 h-20 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3"/>
                                </svg>
                                <h3 class="text-xl font-bold">Marching Band</h3>
                                <p class="text-sm opacity-90 mt-2">Kompetisi Regional</p>
                            </div>
                        </div>
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/40 to-transparent opacity-0 group-hover:opacity-100 transition-all duration-300 flex items-end p-6">
                            <div class="text-white">
                                <h4 class="font-bold text-lg mb-2">Juara 2 Regional</h4>
                                <p class="text-sm mb-3">Kompetisi Marching Band se-Jawa Tengah</p>
                                <div class="flex items-center space-x-4 text-xs">
                                    <span>📅 20 Okt 2024</span>
                                    <span>❤️ 89 Likes</span>
                                </div>
                            </div>
                        </div>
                        <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-sm px-3 py-1 rounded-full text-xs font-semibold text-purple-600">
                            Seni Musik
                        </div>
                    </div>
                </div>

                <!-- Gallery Item 3 - Futsal -->
                <div class="gallery-item olahraga prestasi" data-category="olahraga prestasi">
                    <div class="relative overflow-hidden rounded-2xl shadow-lg group cursor-pointer card-hover">
                        <div class="aspect-square bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center">
                            <div class="text-center text-white p-6">
                                <svg class="w-20 h-20 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                                </svg>
                                <h3 class="text-xl font-bold">Futsal</h3>
                                <p class="text-sm opacity-90 mt-2">Turnamen Antar SMP</p>
                            </div>
                        </div>
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/40 to-transparent opacity-0 group-hover:opacity-100 transition-all duration-300 flex items-end p-6">
                            <div class="text-white">
                                <h4 class="font-bold text-lg mb-2">🏆 Juara 1 Kota Blora</h4>
                                <p class="text-sm mb-3">Turnamen Futsal Pelajar se-Kabupaten Blora</p>
                                <div class="flex items-center space-x-4 text-xs">
                                    <span>📅 5 Nov 2024</span>
                                    <span>❤️ 156 Likes</span>
                                </div>
                            </div>
                        </div>
                        <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-sm px-3 py-1 rounded-full text-xs font-semibold text-blue-600">
                            Olahraga
                        </div>
                    </div>
                </div>

                <!-- Gallery Item 4 - BTA -->
                <div class="gallery-item keagamaan" data-category="keagamaan">
                    <div class="relative overflow-hidden rounded-2xl shadow-lg group cursor-pointer card-hover">
                        <div class="aspect-square bg-gradient-to-br from-teal-400 to-teal-600 flex items-center justify-center">
                            <div class="text-center text-white p-6">
                                <svg class="w-20 h-20 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                </svg>
                                <h3 class="text-xl font-bold">BTA</h3>
                                <p class="text-sm opacity-90 mt-2">Wisuda Tahfidz</p>
                            </div>
                        </div>
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/40 to-transparent opacity-0 group-hover:opacity-100 transition-all duration-300 flex items-end p-6">
                            <div class="text-white">
                                <h4 class="font-bold text-lg mb-2">Wisuda Tahfidz 3 Juz</h4>
                                <p class="text-sm mb-3">25 siswa lulus hafalan 3 juz Al-Qur'an</p>
                                <div class="flex items-center space-x-4 text-xs">
                                    <span>📅 1 Nov 2024</span>
                                    <span>❤️ 67 Likes</span>
                                </div>
                            </div>
                        </div>
                        <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-sm px-3 py-1 rounded-full text-xs font-semibold text-teal-600">
                            Keagamaan
                        </div>
                    </div>
                </div>

                <!-- Gallery Item 5 - Karawitan -->
                <div class="gallery-item seni" data-category="seni">
                    <div class="relative overflow-hidden rounded-2xl shadow-lg group cursor-pointer card-hover">
                        <div class="aspect-square bg-gradient-to-br from-orange-400 to-orange-600 flex items-center justify-center">
                            <div class="text-center text-white p-6">
                                <svg class="w-20 h-20 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <h3 class="text-xl font-bold">Karawitan</h3>
                                <p class="text-sm opacity-90 mt-2">Pentas Seni</p>
                            </div>
                        </div>
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/40 to-transparent opacity-0 group-hover:opacity-100 transition-all duration-300 flex items-end p-6">
                            <div class="text-white">
                                <h4 class="font-bold text-lg mb-2">Pentas Seni Budaya</h4>
                                <p class="text-sm mb-3">Kolaborasi dengan sanggar seni daerah</p>
                                <div class="flex items-center space-x-4 text-xs">
                                    <span>📅 18 Okt 2024</span>
                                    <span>❤️ 52 Likes</span>
                                </div>
                            </div>
                        </div>
                        <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-sm px-3 py-1 rounded-full text-xs font-semibold text-orange-600">
                            Seni Budaya
                        </div>
                    </div>
                </div>

                <!-- Gallery Item 6 - Taekwondo -->
                <div class="gallery-item olahraga prestasi" data-category="olahraga prestasi">
                    <div class="relative overflow-hidden rounded-2xl shadow-lg group cursor-pointer card-hover">
                        <div class="aspect-square bg-gradient-to-br from-red-400 to-red-600 flex items-center justify-center">
                            <div class="text-center text-white p-6">
                                <svg class="w-20 h-20 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                </svg>
                                <h3 class="text-xl font-bold">Taekwondo</h3>
                                <p class="text-sm opacity-90 mt-2">Kejuaraan Provinsi</p>
                            </div>
                        </div>
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/40 to-transparent opacity-0 group-hover:opacity-100 transition-all duration-300 flex items-end p-6">
                            <div class="text-white">
                                <h4 class="font-bold text-lg mb-2">🥇 3 Medali Emas</h4>
                                <p class="text-sm mb-3">Kejuaraan Taekwondo Pelajar Jateng</p>
                                <div class="flex items-center space-x-4 text-xs">
                                    <span>📅 12 Okt 2024</span>
                                    <span>❤️ 124 Likes</span>
                                </div>
                            </div>
                        </div>
                        <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-sm px-3 py-1 rounded-full text-xs font-semibold text-red-600">
                            Beladiri
                        </div>
                    </div>
                </div>

                <!-- Gallery Item 7 - Seni Tari -->
                <div class="gallery-item seni" data-category="seni">
                    <div class="relative overflow-hidden rounded-2xl shadow-lg group cursor-pointer card-hover">
                        <div class="aspect-square bg-gradient-to-br from-pink-400 to-pink-600 flex items-center justify-center">
                            <div class="text-center text-white p-6">
                                <svg class="w-20 h-20 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <h3 class="text-xl font-bold">Seni Tari</h3>
                                <p class="text-sm opacity-90 mt-2">Festival Tari Nusantara</p>
                            </div>
                        </div>
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/40 to-transparent opacity-0 group-hover:opacity-100 transition-all duration-300 flex items-end p-6">
                            <div class="text-white">
                                <h4 class="font-bold text-lg mb-2">Festival Tari Tradisional</h4>
                                <p class="text-sm mb-3">Tari Gambyong & Tari Topeng</p>
                                <div class="flex items-center space-x-4 text-xs">
                                    <span>📅 25 Okt 2024</span>
                                    <span>❤️ 78 Likes</span>
                                </div>
                            </div>
                        </div>
                        <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-sm px-3 py-1 rounded-full text-xs font-semibold text-pink-600">
                            Seni Tari
                        </div>
                    </div>
                </div>

                <!-- Gallery Item 8 - Voli -->
                <div class="gallery-item olahraga" data-category="olahraga">
                    <div class="relative overflow-hidden rounded-2xl shadow-lg group cursor-pointer card-hover">
                        <div class="aspect-square bg-gradient-to-br from-indigo-400 to-indigo-600 flex items-center justify-center">
                            <div class="text-center text-white p-6">
                                <svg class="w-20 h-20 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <h3 class="text-xl font-bold">Bola Voli</h3>
                                <p class="text-sm opacity-90 mt-2">Latihan Rutin</p>
                            </div>
                        </div>
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/40 to-transparent opacity-0 group-hover:opacity-100 transition-all duration-300 flex items-end p-6">
                            <div class="text-white">
                                <h4 class="font-bold text-lg mb-2">Latihan Intensif</h4>
                                <p class="text-sm mb-3">Persiapan Kejuaraan POPDA 2025</p>
                                <div class="flex items-center space-x-4 text-xs">
                                    <span>📅 28 Okt 2024</span>
                                    <span>❤️ 41 Likes</span>
                                </div>
                            </div>
                        </div>
                        <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-sm px-3 py-1 rounded-full text-xs font-semibold text-indigo-600">
                            Olahraga
                        </div>
                    </div>
                </div>
            </div>

            <!-- Load More Button -->
            <div class="text-center mt-12">
                <button class="bg-gradient-to-r from-blue-600 to-purple-600 text-white px-8 py-3 rounded-full font-bold hover:shadow-2xl transform hover:scale-105 transition">
                    Lihat Lebih Banyak
                </button>
            </div>
        </div>
    </section>


    <!-- Features Section -->
    <section id="fitur" class="py-20 px-4 bg-white">
        <div class="container mx-auto">
            <div class="text-center mb-16 scale-in">
                <h2 class="text-4xl md:text-5xl font-bold text-gray-800 mb-4">
                    Fitur <span class="gradient-text">Unggulan</span>
                </h2>
                <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                    Solusi lengkap untuk mengelola ekstrakurikuler dengan mudah dan efisien
                </p>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div class="card-hover bg-gradient-to-br from-blue-50 to-blue-100 p-8 rounded-2xl shadow-lg">
                    <div class="bg-gradient-to-br from-blue-500 to-blue-600 w-16 h-16 rounded-2xl flex items-center justify-center mb-6 shadow-lg">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-3">Jadwal Latihan</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Kelola jadwal latihan dan kegiatan ekstrakurikuler dengan mudah. Notifikasi otomatis untuk semua anggota.
                    </p>
                </div>

                <!-- Feature 2 -->
                <div class="card-hover bg-gradient-to-br from-purple-50 to-purple-100 p-8 rounded-2xl shadow-lg">
                    <div class="bg-gradient-to-br from-purple-500 to-purple-600 w-16 h-16 rounded-2xl flex items-center justify-center mb-6 shadow-lg">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-3">Absensi Digital</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Sistem absensi digital dengan QR Code. Rekap kehadiran otomatis dan laporan real-time untuk pembina.
                    </p>
                </div>

                <!-- Feature 3 -->
                <div class="card-hover bg-gradient-to-br from-pink-50 to-pink-100 p-8 rounded-2xl shadow-lg">
                    <div class="bg-gradient-to-br from-pink-500 to-pink-600 w-16 h-16 rounded-2xl flex items-center justify-center mb-6 shadow-lg">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-3">Laporan Kegiatan</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Buat dan kelola laporan kegiatan ekstrakurikuler. Upload dokumentasi langsung dari aplikasi.
                    </p>
                </div>

                <!-- Feature 4 -->
                <div class="card-hover bg-gradient-to-br from-green-50 to-green-100 p-8 rounded-2xl shadow-lg">
                    <div class="bg-gradient-to-br from-green-500 to-green-600 w-16 h-16 rounded-2xl flex items-center justify-center mb-6 shadow-lg">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-3">Galeri Dokumentasi</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Simpan semua foto dan video kegiatan dalam galeri terorganisir. Akses kapan saja, di mana saja.
                    </p>
                </div>

                <!-- Feature 5 -->
                <div class="card-hover bg-gradient-to-br from-yellow-50 to-yellow-100 p-8 rounded-2xl shadow-lg">
                    <div class="bg-gradient-to-br from-yellow-500 to-yellow-600 w-16 h-16 rounded-2xl flex items-center justify-center mb-6 shadow-lg">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-3">Statistik Lengkap</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Dashboard analytics dengan grafik keaktifan anggota, tingkat kehadiran, dan performa ekstrakurikuler.
                    </p>
                </div>

                <!-- Feature 6 -->
                <div class="card-hover bg-gradient-to-br from-indigo-50 to-indigo-100 p-8 rounded-2xl shadow-lg">
                    <div class="bg-gradient-to-br from-indigo-500 to-indigo-600 w-16 h-16 rounded-2xl flex items-center justify-center mb-6 shadow-lg">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-3">Multi-Role Access</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Akses berbeda untuk Admin, Pembina, dan Siswa. Setiap role memiliki fitur sesuai kebutuhan.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-20 px-4 bg-gradient-to-r from-blue-600 via-purple-600 to-pink-600">
        <div class="container mx-auto text-center text-white">
            <h2 class="text-4xl md:text-5xl font-bold mb-6">
                Siap Memulai Transformasi Digital?
            </h2>
            <p class="text-xl mb-10 max-w-2xl mx-auto opacity-90">
                Bergabunglah dengan sistem monitoring ekstrakurikuler terpadu SMP Negeri 5 Cepu
            </p>
            <div class="flex flex-wrap justify-center gap-4">
                <a href="/register" class="bg-white text-purple-600 px-10 py-4 rounded-full font-bold text-lg hover:shadow-2xl transform hover:scale-105 transition">
                    Daftar Gratis Sekarang
                </a>
                <a href="#tentang" class="border-2 border-white text-white px-10 py-4 rounded-full font-bold text-lg hover:bg-white hover:text-purple-600 transition">
                    Pelajari Lebih Lanjut
                </a>
            </div>
        </div>
    </section>




   <script>
        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.getElementById('navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('navbar-scrolled');
            } else {
                navbar.classList.remove('navbar-scrolled');
            }
        });

        // Mobile menu toggle
        document.getElementById('mobileMenuBtn').addEventListener('click', function() {
            const menu = document.getElementById('mobileMenu');
            menu.classList.toggle('hidden');
        });

        // Smooth scroll
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    // Close mobile menu if open
                    document.getElementById('mobileMenu').classList.add('hidden');
                }
            });
        });

        // Intersection Observer for animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        // Observe all cards
        document.querySelectorAll('.card-hover').forEach(card => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(30px)';
            card.style.transition = 'all 0.6s ease-out';
            observer.observe(card);
        });

        // Gallery Filter Function
        function filterGallery(category) {
            const items = document.querySelectorAll('.gallery-item');
            const filters = document.querySelectorAll('.gallery-filter');
            
            // Update active filter button
            filters.forEach(filter => filter.classList.remove('active'));
            event.target.classList.add('active');
            
            // Filter items
            items.forEach(item => {
                if (category === 'all') {
                    item.style.display = 'block';
                    item.style.animation = 'fadeInUp 0.6s ease-out forwards';
                } else {
                    const categories = item.dataset.category.split(' ');
                    if (categories.includes(category)) {
                        item.style.display = 'block';
                        item.style.animation = 'fadeInUp 0.6s ease-out forwards';
                    } else {
                        item.style.display = 'none';
                    }
                }
            });
        }
    </script>
@endsection