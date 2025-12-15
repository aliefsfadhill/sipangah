<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\KegiatanGaleri;
use App\Models\FotoGaleri;
use Illuminate\Support\Facades\Storage;

class GaleriController extends Controller
{
    // 📸 Tampilkan semua kegiatan galeri
    public function index()
    {
        $galeri = KegiatanGaleri::latest()->get();
        return view('admin.galeri.index', compact('galeri'));
    }

    // ➕ Form tambah kegiatan baru
    public function create()
    {
        return view('admin.galeri.create');
    }

    // 💾 Simpan kegiatan baru + Foto Dokumentasi (Multiple)
    public function store(Request $request)
    {
        // 1. Validasi
        $request->validate([
            'judul_kegiatan'    => 'required|string|max:255',
            'deskripsi_singkat' => 'required|string',
            'tanggal_kegiatan'  => 'required|date',
            'thumbnail'         => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            // Validasi untuk array foto dokumentasi
            'url_foto.*'        => 'image|mimes:jpeg,png,jpg|max:2048'
        ]);

        // 2. Simpan Data Utama Kegiatan
        $data = $request->only(['judul_kegiatan', 'deskripsi_singkat', 'tanggal_kegiatan']);

        // Upload Thumbnail (Kalau ada)
        if ($request->hasFile('thumbnail')) {
            $path = $request->file('thumbnail')->store('uploads/galeri/thumbnail', 'public');
            $data['thumbnail_url'] = $path;
        }

        // Create Kegiatan (Simpan ke DB)
        $kegiatan = KegiatanGaleri::create($data);

        // 3. Simpan Foto Dokumentasi (Looping)
        if ($request->hasFile('url_foto')) {
            foreach ($request->file('url_foto') as $file) {
                // Upload file ke folder
                $pathFoto = $file->store('uploads/galeri/foto', 'public');

                // Simpan ke tabel t_foto_galeri
                FotoGaleri::create([
                    'id_kegiatan' => $kegiatan->id_kegiatan, // Ambil ID dari kegiatan yang baru dibuat
                    'url_foto'    => $pathFoto,
                    'deskripsi_foto' => null
                ]);
            }
        }

        return redirect()->route('admin.galeri.index')->with('success', 'Kegiatan galeri dan foto dokumentasi berhasil ditambahkan.');
    }

    // ✏️ Edit kegiatan (Fungsi yang tadi hilang)
    public function edit($id)
    {
        $kegiatan = KegiatanGaleri::with('fotoGaleri')->findOrFail($id);
        return view('admin.galeri.edit', compact('kegiatan'));
    }

    // 🔄 Update kegiatan
    public function update(Request $request, $id)
    {
        // 1. Validasi
        $request->validate([
            'judul_kegiatan'    => 'required|string|max:255',
            'deskripsi_singkat' => 'required|string',
            'tanggal_kegiatan'  => 'required|date',
            'thumbnail'         => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'url_foto.*'        => 'image|mimes:jpeg,png,jpg|max:2048' // Validasi foto baru
        ]);

        $kegiatan = KegiatanGaleri::findOrFail($id);
        $data = $request->only(['judul_kegiatan', 'deskripsi_singkat', 'tanggal_kegiatan']);

        // 2. Update Thumbnail (jika ada ganti)
        if ($request->hasFile('thumbnail')) {
            if ($kegiatan->thumbnail_url && Storage::disk('public')->exists($kegiatan->thumbnail_url)) {
                Storage::disk('public')->delete($kegiatan->thumbnail_url);
            }
            $path = $request->file('thumbnail')->store('uploads/galeri/thumbnail', 'public');
            $data['thumbnail_url'] = $path;
        }

        // Simpan Data Utama
        $kegiatan->update($data);

        // 3. Proses Tambah Foto Dokumentasi Baru (Looping)
        if ($request->hasFile('url_foto')) {
            foreach ($request->file('url_foto') as $file) {
                $pathFoto = $file->store('uploads/galeri/foto', 'public');
                FotoGaleri::create([
                    'id_kegiatan' => $id,
                    'url_foto'    => $pathFoto,
                    'deskripsi_foto' => null
                ]);
            }
        }

        return redirect()->route('admin.galeri.index')->with('success', 'Data kegiatan dan foto berhasil diperbarui.');
    }

    // 🗑️ Hapus kegiatan
    public function destroy($id)
    {
        $kegiatan = KegiatanGaleri::findOrFail($id);

        // Hapus thumbnail jika ada
        if ($kegiatan->thumbnail_url && Storage::disk('public')->exists($kegiatan->thumbnail_url)) {
            Storage::disk('public')->delete($kegiatan->thumbnail_url);
        }

        // Hapus seluruh foto dokumentasi terkait
        foreach ($kegiatan->fotoGaleri as $foto) {
            if (Storage::disk('public')->exists($foto->url_foto)) {
                Storage::disk('public')->delete($foto->url_foto);
            }
            $foto->delete();
        }

        $kegiatan->delete();

        return redirect()->route('admin.galeri.index')->with('success', 'Kegiatan galeri berhasil dihapus.');
    }

    // 📤 Upload foto dokumentasi tambahan (Di halaman Edit) - Support Multiple
    public function uploadFoto(Request $request, $id)
    {
        $request->validate([
            'url_foto'   => 'required',
            'url_foto.*' => 'image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('url_foto')) {
            foreach ($request->file('url_foto') as $file) {
                $path = $file->store('uploads/galeri/foto', 'public');

                FotoGaleri::create([
                    'id_kegiatan' => $id,
                    'url_foto'    => $path,
                    'deskripsi_foto' => $request->deskripsi_foto ?? null
                ]);
            }
        }

        return back()->with('success', 'Foto-foto berhasil ditambahkan.');
    }

    // ❌ Hapus satu foto dokumentasi
    public function destroyFoto($id)
    {
        $foto = FotoGaleri::findOrFail($id);

        if ($foto->url_foto && Storage::disk('public')->exists($foto->url_foto)) {
            Storage::disk('public')->delete($foto->url_foto);
        }

        $foto->delete();

        return back()->with('success', 'Foto berhasil dihapus.');
    }
}