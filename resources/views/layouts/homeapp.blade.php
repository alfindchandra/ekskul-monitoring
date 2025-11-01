<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monitoring Ekskul - SMP Negeri 5 Cepu</title>
    @vite('resources/css/app.css', 'resources/js/app.js')
</head>
<body class="bg-gradient-to-br from-blue-50 via-purple-50 to-pink-50">
    <!-- Navbar -->
    <nav id="navbar" class="fixed w-full z-50 transition-all duration-300">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <!-- Logo & Brand -->
                <div class="flex items-center space-x-3 slide-in">
                    <img src="/images/logo.png" alt="Logo" class="w-10 h-10">
                    <div>
                        <h1 class="text-xl font-extrabold text-gray-800">SMPN 5 Cepu</h1>
                    </div>
                </div>

                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="#home" class="text-gray-700 hover:text-blue-600 font-semibold transition">Beranda</a>
                    <a href="#fitur" class="text-gray-700 hover:text-blue-600 font-semibold transition">Fitur</a>
                    <a href="#ekskul" class="text-gray-700 hover:text-blue-600 font-semibold transition">Ekskul</a>
                    <a href="#statistik" class="text-gray-700 hover:text-blue-600 font-semibold transition">Statistik</a>
                    <a href="#tentang" class="text-gray-700 hover:text-blue-600 font-semibold transition">Tentang</a>
                </div>

                <!-- CTA Buttons -->
                <div class="hidden md:flex items-center space-x-4">
                    <a href="/login" class="text-blue-600 font-semibold hover:text-blue-700 transition">Login</a>
                    <a href="/register" class="bg-gradient-to-r from-blue-600 to-purple-600 text-white px-6 py-2.5 rounded-full font-semibold hover:shadow-lg transform hover:scale-105 transition">
                        Daftar Sekarang
                    </a>
                </div>

                <!-- Mobile Menu Button -->
                <button id="mobileMenuBtn" class="md:hidden text-gray-700 focus:outline-none">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>

            <!-- Mobile Menu -->
            <div id="mobileMenu" class="hidden md:hidden pb-4 bg-slate-200 w-full">
                <div class="flex flex-col space-y-5">
                    <a href="#home" class="text-gray-700 hover:text-blue-600 font-semibold">Beranda</a>
                    <a href="#fitur" class="text-gray-700 hover:text-blue-600 font-semibold">Fitur</a>
                    <a href="#ekskul" class="text-gray-700 hover:text-blue-600 font-semibold">Ekskul</a>
                    <a href="#statistik" class="text-gray-700 hover:text-blue-600 font-semibold">Statistik</a>
                    <a href="#tentang" class="text-gray-700 hover:text-blue-600 font-semibold">Tentang</a>
                    <div class="flex flex-col space-y-2 pt-3 border-t">
                        <a href="/login" class="text-center text-blue-600 font-semibold">Login</a>
                        <a href="/register" class="text-center bg-gradient-to-r from-blue-600 to-purple-600 text-white px-6 py-2.5 rounded-full font-semibold">
                            Daftar Sekarang
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>
    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-12 px-4">
        <div class="container mx-auto">
            <div class="grid md:grid-cols-4 gap-8">
                <div>
                    <h3 class="text-xl font-bold mb-4">SMPN 5 Cepu</h3>
                    <p class="text-gray-400">Sistem Monitoring Ekstrakurikuler Terpadu</p>
                </div>
                <div>
                    <h4 class="font-bold mb-4">Menu</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="#home" class="hover:text-white transition">Beranda</a></li>
                        <li><a href="#fitur" class="hover:text-white transition">Fitur</a></li>
                        <li><a href="#ekskul" class="hover:text-white transition">Ekskul</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold mb-4">Kontak</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li>📍 Jl. Pendidikan No. 5, Cepu</li>
                        <li>📞 (0296) 421234</li>
                        <li>✉️ info@smpn5cepu.sch.id</li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold mb-4">Ikuti Kami</h4>
                    <div class="flex space-x-4">
                        <a href="#" class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center hover:bg-blue-700 transition">
                            <span class="text-xl">f</span>
                        </a>
                        <a href="#" class="w-10 h-10 bg-pink-600 rounded-full flex items-center justify-center hover:bg-pink-700 transition">
                            <span class="text-xl">📷</span>
                        </a>
                        <a href="#" class="w-10 h-10 bg-red-600 rounded-full flex items-center justify-center hover:bg-red-700 transition">
                            <span class="text-xl">▶</span>
                        </a>
                    </div>
                </div>
            </div>
            <div class="border-t border-gray-800 mt-8 pt-8 text-center text-gray-400">
                <p>&copy; 2024 SMP Negeri 5 Cepu. Developed with ❤️ using Laravel 11 & Tailwind CSS</p>
            </div>
        </div>
    </footer>


</body>
</html>