<?php

namespace App\Http\Controllers;

use App\Http\Requests\BukuRequest;
use App\Models\Buku;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    // Bab 9 - Menampilkan daftar buku (dengan pencarian dan pagination)
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q'));

        $bukus = Buku::query()
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($w) use ($q) {
                    $w->where('judul', 'like', "%{$q}%")
                    ->orWhere('penulis', 'like', "%{$q}%")
                    ->orWhere('kode_buku', 'like', "%{$q}%");
                });
            })
        ->orderBy('id')
        ->paginate(5)
        ->onEachSide(1)      // nomor di kiri-kanan halaman aktif dibatasi 1, biar muat di HP
        ->withQueryString();

        return view('buku.index', compact('bukus', 'q'));
    }

    // Bab 10 - Menampilkan form tambah buku
    public function create()
    {
        return view('buku.create');
    }

    // Bab 10, 14, 16 - Menyimpan buku baru (validasi lewat BukuRequest)
    public function store(BukuRequest $request)
    {
        $data = collect($request->validated())->except('cover')->toArray();

        if ($request->hasFile('cover')) {
            $data['cover'] = $request->file('cover')->store('covers', 'public');
        }

        Buku::create($data);

        return redirect('/buku')->with('success', 'Data buku berhasil ditambahkan!');
    }

    // Bab 11 - Menampilkan form edit
    public function edit(Buku $buku)
    {
        return view('buku.edit', compact('buku'));
    }

    // Bab 11, 14, 17 - Menyimpan perubahan (validasi lewat BukuRequest)
    public function update(BukuRequest $request, Buku $buku)
    {
        $data = collect($request->validated())->except('cover')->toArray();

        // Kalau ada cover baru: hapus cover lama, lalu simpan yang baru
        if ($request->hasFile('cover')) {
            if ($buku->cover) {
                Storage::disk('public')->delete($buku->cover);
            }
            $data['cover'] = $request->file('cover')->store('covers', 'public');
        }

        $buku->update($data);

        return redirect('/buku')->with('success', 'Data buku berhasil diperbarui!');
    }

    // Bab 12 dan 17 - Menghapus buku beserta file cover-nya
    public function destroy(Buku $buku)
    {
        if ($buku->cover) {
            Storage::disk('public')->delete($buku->cover);
        }

        $buku->delete();

        return redirect('/buku')->with('success', 'Data buku berhasil dihapus!');
    }

    // Bab 13 - Menampilkan detail satu buku
    public function show(Buku $buku)
    {
        return view('buku.show', compact('buku'));
    }

    // Bab 17 - Download cover buku
    public function download(Buku $buku)
    {
        if ($buku->cover && Storage::disk('public')->exists($buku->cover)) {
            $ext = pathinfo($buku->cover, PATHINFO_EXTENSION);

            return Storage::disk('public')->download(
                $buku->cover,
                'cover-' . $buku->kode_buku . '.' . $ext
            );
        }

        return redirect('/buku')->with('error', 'File tidak ditemukan atau belum diunggah.');
    }
}