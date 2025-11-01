@extends('layouts.app')

@section('title', 'Tambah Ekstrakulikuler')

@section('content')
<div class="container mx-auto px-4 py-12">
    <div class="max-w-3xl mx-auto">
        <h1 class="text-3xl font-bold text-gray-800 mb-8">Tambah Ekstrakulikuler</h1>

        @if($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
            <ul>
                @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form action="{{ route('admin.ekstrakulikuler.store') }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-lg shadow-lg p-8">
            @csrf

            <div class="space-y-6">
                <div>
                    <label for="nama" class="block text-sm font-medium text-gray-700 mb-2">Nama Ekstrakulikuler</label>
                    <input 
                        type="text" 
                        name="nama" 
                        id="nama" 
                        value="{{ old('nama') }}"
                        required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent"
                    >
                </div>

                <div>
                    <label for="kategori" class="block text-sm font-medium text-gray-700 mb-2">Kategori</label>
                    <select 
                        name="kategori" 
                        id="kategori" 
                        required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent"
                    >
                        <option value="">Pilih Kategori</option>
                        <option value="Kepramukaan">Kepramukaan</option>
                        <option value="Keagamaan">Keagamaan</option>
                        <option value="Seni Musik">Seni Musik</option>
                        <option value="Seni Musik Islami">Seni Musik Islami</option>
                        <option value="Seni Budaya">Seni Budaya</option>
                        <option value="Olahraga">Olahraga</option>
                        <option value="Olahraga Beladiri">Olahraga Beladiri</option>
                        <option value="Olahraga Air">Olahraga Air</option>
                        <option value="Lingkungan">Lingkungan</option>
                    </select>
                </div>

                <div>
                    <label for="deskripsi" class="block text-sm font-medium text-gray-700 mb-2">Deskripsi</label>
                    <textarea 
                        name="deskripsi" 
                        id="deskripsi" 
                        rows="4" 
                        required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent"
                    >{{ old('deskripsi') }}</textarea>
                </div>

                <div>
                    <label for="pembina" class="block text-sm font-medium text-gray-700 mb-2">Pembina</label>
                    <input 
                        type="text" 
                        name="pembina" 
                        id="pembina" 
                        value="{{ old('pembina') }}"
                        required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent"
                    >
                </div>

                <div>
                    <label for="jadwal" class="block text-sm font-medium text-gray-700 mb-2">Jadwal</label>
                    <input 
                        type="text" 
                        name="jadwal" 
                        id="jadwal" 
                        value="{{ old('jadwal') }}"
                        placeholder="Contoh: Senin & Rabu, 15:00 - 17:00"
                        required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent"
                    >
                </div>

                <div>
                    <label for="tempat" class="block text-sm font-medium text-gray-700 mb-2">Tempat</label>
                    <input 
                        type="text" 
                        name="tempat" 
                        id="tempat" 
                        value="{{ old('tempat') }}"
                        required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent"
                    >
                </div>

                <div>
                    <label for="gambar" class="block text-sm font-medium text-gray-700 mb-2">Gambar (Opsional)</label>
                    <input 
                        type="file" 
                        name="gambar" 
                        id="gambar" 
                        accept="image/*"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent"
                    >
                    <p class="text-sm text-gray-500 mt-1">Format: JPG, PNG, GIF. Max: 2MB</p>
                </div>
            </div>

            <div class="flex space-x-4 mt-8">
                <button type="submit" class="btn-primary flex-1">
                    Simpan
                </button>
                <a href="{{ route('dashboard') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded transition duration-300 flex-1 text-center">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection