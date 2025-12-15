@extends('layouts.admin')

@section('content')
<div class="p-6 pb-20"> {{-- Tambah padding bawah biar tombol gak mentok --}}
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Edit Kegiatan Galeri</h1>
        <a href="{{ route('admin.galeri.index') }}" class="text-gray-600 hover:text-gray-800">
            &larr; Kembali
        </a>
    </div>

    @if ($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <strong class="font-bold">Periksa Inputan!</strong>
            <ul class="mt-1 list-disc list-inside text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.galeri.update', $kegiatan->id_kegiatan) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="bg-white shadow p-6 rounded mb-6">
            <h2 class="text-lg font-semibold mb-4 text-blue-600 border-b pb-2">1. Informasi Kegiatan</h2>
            
            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-2">Judul Kegiatan</label>
                <input type="text" name="judul_kegiatan" value="{{ old('judul_kegiatan', $kegiatan->judul_kegiatan) }}" class="w-full p-2 border rounded" required>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-2">Deskripsi Singkat</label>
                <textarea name="deskripsi_singkat" rows="3" class="w-full p-2 border rounded" required>{{ old('deskripsi_singkat', $kegiatan->deskripsi_singkat) }}</textarea>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-2">Tanggal Kegiatan</label>
                <input type="date" name="tanggal_kegiatan" value="{{ old('tanggal_kegiatan', $kegiatan->tanggal_kegiatan->format('Y-m-d')) }}" class="w-full p-2 border rounded" required>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-2">Thumbnail (Cover)</label>
                <input type="file" name="thumbnail" class="w-full border p-2 rounded mb-2">
                @if($kegiatan->thumbnail_url)
                    <div class="bg-gray-50 p-2 rounded border inline-block">
                        <span class="text-xs text-gray-500 block">Thumbnail Saat Ini:</span>
                        <img src="{{ asset('storage/' . $kegiatan->thumbnail_url) }}" class="h-20 w-auto rounded mt-1">
                    </div>
                @endif
            </div>
        </div>

        <div class="bg-white shadow p-6 rounded mb-6">
            <h2 class="text-lg font-semibold mb-4 text-blue-600 border-b pb-2">2. Tambah Foto Dokumentasi Baru</h2>
            
            <div class="bg-blue-50 p-4 rounded border border-blue-200">
                <label class="block font-medium mb-2 text-gray-800">Upload Foto Tambahan</label>
                <input type="file" name="url_foto[]" multiple class="w-full border p-2 rounded bg-white">
                <p class="text-xs text-gray-500 mt-2">
                    <i class="fas fa-info-circle"></i> Tekan <strong>Ctrl</strong> (Windows) atau <strong>Command</strong> (Mac) untuk memilih banyak foto sekaligus.
                </p>
            </div>
        </div>

        <div class="flex justify-end mt-4">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-8 rounded shadow-lg transform hover:-translate-y-1 transition duration-200 flex items-center gap-2">
                <span>Simpan Semua Perubahan</span>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                </svg>
            </button>
        </div>

    </form> 
    <div class="mt-10 border-t pt-8">
        <h3 class="text-lg font-semibold text-gray-700 mb-4">Kelola Foto yang Sudah Ada</h3>
        
        @if($kegiatan->fotoGaleri->count() > 0)
            <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-4">
                @foreach($kegiatan->fotoGaleri as $foto)
                    <div class="relative group border rounded-lg overflow-hidden shadow-sm bg-white">
                        <img src="{{ asset('storage/' . $foto->url_foto) }}" class="w-full h-32 object-cover">
                        
                        <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-50 transition flex items-center justify-center opacity-0 group-hover:opacity-100">
                            <form action="{{ route('admin.galeri.foto.destroy', $foto->id_foto) }}" method="POST" onsubmit="return confirm('Yakin hapus foto ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-red-600 text-white p-2 rounded-full hover:bg-red-700 shadow-lg transform hover:scale-110 transition" title="Hapus Foto">
                                    🗑️
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-gray-400 italic text-sm">Belum ada foto dokumentasi tersimpan.</p>
        @endif
    </div>

</div>
@endsection