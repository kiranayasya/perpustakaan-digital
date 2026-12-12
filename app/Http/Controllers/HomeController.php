<?php

namespace App\Http\Controllers;

use App\Models\Buku;

class HomeController extends Controller
{
    public function index()
    {
        $nama_lengkap = "Kirana Yasya Rayya Raharja";
        $nama_sistem = "Sistem Manajemen Buku Perpustakaan";

        $totalJudul = Buku::count();
        $totalStok = Buku::sum('stok');
        $totalPenulis = Buku::distinct()->count('penulis');
        $bukuTerbaru = Buku::orderByDesc('id')->take(4)->get();

        return view('home', compact(
            'nama_lengkap',
            'nama_sistem',
            'totalJudul',
            'totalStok',
            'totalPenulis',
            'bukuTerbaru'
        ));
    }
}