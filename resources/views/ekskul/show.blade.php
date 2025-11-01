@extends('layouts.app')

@section('title', $ekskul->nama)

@section('content')
<div class="container mx-auto px-4 py-12">
    <div class="max-w-4xl mx-auto">
        <!-- Back Button -->
        <a href="{{ route('home') }}" class="inline-flex items-center text-primary hover:text-blue-700 mb-6">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Kembali
        </a>

        <!-- Ekskul Detail Card -->
        <div class="bg-white rounded-lg shadow-xl overflow-hidden">
            @if($ekskul->gambar)
            <img src="{{ asset('storage/' . $ekskul->gambar) }}" alt="{{ $ekskul->nama }}" class="w-full h-96 object-cover">
            @else
            <div class="w-full h-96 bg-gradient-to-br from-blue-400 to-purple-500 flex items-center justify-center">
                <span class="text-white text-9xl font-bold">{{ substr($ekskul->nama, 0, 1) }}</span>
            </div>
            @endif

            <div class="p-8">
                <div class="mb-4">
                    <span class="bg-primary text-white px-4 py-1 rounded-full text-sm font-semibold">
                        {{ $ekskul->kategori }}
                    </span>
                </div>

                <h1 class="text-4xl font-bold text-gray-800 mb-6">{{ $ekskul->nama }}</h1>

                <div class="prose max-w-none mb-8">
                    <p class="text-gray-700 text-lg leading-relaxed">{{ $ekskul->deskripsi }}</p>
                </div>

                <div class="grid md:grid-cols-3 gap-6 mb-8">
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-gray-800 mb-2 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                            Pembina
                        </h3>
                        <p class="text-gray-600">{{ $ekskul->pembina }}</p>
                    </div>

                    <div class="bg-purple-50 p-6 rounded-lg">
                        <h3 class="font-bold text-gray-800 mb-2 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            Jadwal
                        </h3>
                        <p class="text-gray-600">{{ $ekskul->jadwal }}</p>
                    </div>

                    <div class="bg-green-50 p-6 rounded-lg">
                        <h3 class="font-bold text-gray-800 mb-2 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            Tempat
                        </h3>
                        <p class="text-gray-600">{{ $ekskul->tempat }}</p>
                    </div>
                </div>

                <div class="bg-gradient-to-r from-blue-500 to-purple-600 text-white p-6 rounded-lg text-center">
                    <h3 class="text-xl font-bold mb-2">Tertarik Bergabung?</h3>
                    <p class="mb-4">Hubungi pembina atau datang langsung sesuai jadwal yang tertera</p>
                    <a href="{{ route('register') }}" class="bg-white text-primary px-6 py-2 rounded-lg font-bold hover:bg-gray-100 transition inline-block">
                        Daftar Sekarang
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection