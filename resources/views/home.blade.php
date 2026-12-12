@extends('layouts.app')

@section('title', 'Beranda')

@section('content')

    {{-- Hero --}}
    <section class="hero">
        <span class="hero-eyebrow"><i class="bi bi-stars"></i> {{ $nama_sistem }}</span>
        <h1>Kelola koleksi perpustakaan dengan rapi</h1>
        <p>
            Pantau ketersediaan buku, simpan data lengkap beserta cover,
            dan atur hak akses pengguna dalam satu sistem terpadu.
        </p>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('buku.index') }}" class="btn btn-light">
                <i class="bi bi-journal-bookmark"></i> Lihat Koleksi
            </a>
            @guest
                <a href="{{ route('login') }}" class="btn btn-outline-light">
                    <i class="bi bi-box-arrow-in-right"></i> Login
                </a>
            @endguest
        </div>
        <i class="bi bi-book-half hero-art"></i>
    </section>

    {{-- Statistik --}}
    <div class="stat-wrap">
        <div class="row g-3">
            <div class="col-md-4">
                <div class="card stat-card">
                    <div class="stat-icon violet"><i class="bi bi-journal-text"></i></div>
                    <div class="stat-value">{{ $totalJudul }}</div>
                    <div class="stat-label">Judul buku terdata</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card stat-card">
                    <div class="stat-icon green"><i class="bi bi-stack"></i></div>
                    <div class="stat-value">{{ $totalStok }}</div>
                    <div class="stat-label">Eksemplar tersedia</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card stat-card">
                    <div class="stat-icon amber"><i class="bi bi-people"></i></div>
                    <div class="stat-value">{{ $totalPenulis }}</div>
                    <div class="stat-label">Penulis terdaftar</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Buku terbaru --}}
    <section class="mt-5">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="section-title"><i class="bi bi-clock-history text-brand me-2"></i>Baru Ditambahkan</h2>
            <a href="{{ route('buku.index') }}" class="small fw-semibold text-decoration-none">
                Lihat semua koleksi <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        @if ($bukuTerbaru->count())
            <div class="row row-cols-2 row-cols-md-4 g-3">
                @foreach ($bukuTerbaru as $buku)
                    <div class="col">
                        <a href="{{ route('buku.show', $buku->id) }}" class="card book-card">
                            <div class="book-cover">
                                @if ($buku->cover)
                                    <img src="{{ asset('storage/' . $buku->cover) }}" alt="Cover {{ $buku->judul }}">
                                @else
                                    <i class="bi bi-book"></i>
                                @endif
                            </div>
                            <div class="book-body">
                                <h3 class="book-title">{{ $buku->judul }}</h3>
                                <p class="book-author">{{ $buku->penulis }}</p>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        @else
            <div class="card">
                <div class="empty-state">
                    <i class="bi bi-journal-x"></i>
                    Belum ada buku dalam koleksi.
                </div>
            </div>
        @endif
    </section>

    {{-- Peran dan hak akses --}}
    <section class="mt-5">
        <h2 class="section-title mb-1"><i class="bi bi-shield-lock text-brand me-2"></i>Peran dan Hak Akses</h2>
        <p class="text-muted small mb-3">Setiap pengguna hanya melihat fitur yang sesuai dengan perannya.</p>

        <div class="row g-3">
            <div class="col-md-4">
                <div class="card role-card">
                    <div class="stat-icon violet mb-3"><i class="bi bi-person-gear"></i></div>
                    <h3 class="h6 fw-bold">Admin</h3>
                    <p class="text-muted small mb-0">
                        Mengelola seluruh data buku: menambah, melihat, mengubah, dan menghapus, serta mengunduh cover.
                    </p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card role-card">
                    <div class="stat-icon amber mb-3"><i class="bi bi-person-workspace"></i></div>
                    <h3 class="h6 fw-bold">Petugas</h3>
                    <p class="text-muted small mb-0">
                        Memperbarui data dan stok buku, tanpa akses untuk menambah atau menghapus koleksi.
                    </p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card role-card">
                    <div class="stat-icon green mb-3"><i class="bi bi-person-check"></i></div>
                    <h3 class="h6 fw-bold">Anggota</h3>
                    <p class="text-muted small mb-0">
                        Menelusuri koleksi, melihat detail buku, dan mengunduh cover.
                    </p>
                </div>
            </div>
        </div>
    </section>

@endsection