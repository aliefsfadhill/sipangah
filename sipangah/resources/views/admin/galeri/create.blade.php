@extends('layouts.admin')

@section('content')
<div class="p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Tambah Kegiatan Galeri</h1>
        <a href="{{ route('admin.galeri.index') }}" class="text-gray-600 hover:text-gray-800">
            &larr; Kembali
        </a>
    </div>

    @if ($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <strong class="font-bold">Terjadi Kesalahan!</strong>
            <ul class="mt-1 list-disc list-inside text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.galeri.store') }}" method="POST" enctype="multipart/form-data" class="bg-white p-6 rounded shadow-sm">
        @csrf

        <div class="mb-4">
            <label class="block font-medium mb-1 text-gray-700">Judul Kegiatan</label>
            <input type="text"
                   name="judul_kegiatan"
                   value="{{ old('judul_kegiatan') }}"
                   class="w-full border p-2 rounded @error('judul_kegiatan') border-red-500 @enderror"
                   required>
            @error('judul_kegiatan')
                <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block font-medium mb-1 text-gray-700">Deskripsi Singkat</label>
            <textarea name="deskripsi_singkat"
                      rows="3"
                      class="w-full border p-2 rounded @error('deskripsi_singkat') border-red-500 @enderror"
                      required>{{ old('deskripsi_singkat') }}</textarea>
            @error('deskripsi_singkat')
                <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block font-medium mb-1 text-gray-700">Tanggal Kegiatan</label>
            <input type="date"
                   name="tanggal_kegiatan"
                   value="{{ old('tanggal_kegiatan') }}"
                   class="w-full border p-2 rounded @error('tanggal_kegiatan') border-red-500 @enderror"
                   required>
            @error('tanggal_kegiatan')
                <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
            @enderror
        </div>

        <hr class="my-6 border-gray-200">

        <div class="mb-4">
            <label class="block font-medium mb-1 text-gray-700">1. Thumbnail Utama (Cover)</label>
            <input type="file"
                   name="thumbnail"
                   class="w-full border p-2 rounded bg-gray-50 @error('thumbnail') border-red-500 @enderror">
            <p class="text-xs text-gray-500 mt-1">Gambar ini akan tampil di halaman depan sebagai cover.</p>
            @error('thumbnail')
                <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-6">
            <label class="block font-medium mb-1 text-gray-700">2. Foto Dokumentasi (Bisa Lebih Dari 1)</label>
            <input type="file"
                   name="url_foto[]" 
                   multiple
                   class="w-full border p-2 rounded bg-blue-50 border-blue-200">
            <p class="text-xs text-gray-500 mt-1">
                Tekan tombol <strong>Ctrl</strong> (di Windows) atau <strong>Command</strong> (di Mac) saat memilih file untuk mengupload lebih dari satu foto sekaligus.
            </p>
            @error('url_foto')
                <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700 transition w-full md:w-auto font-semibold">
            Simpan Kegiatan & Foto
        </button>
    </form>
</div>
@endsection