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
