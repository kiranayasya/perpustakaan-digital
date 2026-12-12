@extends('layouts.app')

@section('title', 'Data Buku')

@section('content')
    <div class="page-header">
        <div>
            <div class="crumb"><a href="/home">Beranda</a> / Data Buku</div>
            <h1 class="page-title">Koleksi Buku</h1>
            <p class="page-sub">Kelola dan telusuri buku yang tersedia di perpustakaan.</p>
        </div>

        {{-- Tambah: hanya ADMIN --}}
        @if (auth()->user()->role == 'admin')
            <a href="{{ route('buku.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg"></i> Tambah Buku
            </a>
        @endif
    </div>

    <div class="card">
        {{-- Pencarian (diproses di server) --}}
        <form method="GET" action="{{ route('buku.index') }}" class="toolbar">
            <div class="toolbar-search">
                <div class="search-box">
                    <i class="bi bi-search"></i>
                    <input type="search" name="q" value="{{ $q }}" class="form-control"
                           placeholder="Cari judul, penulis, atau kode...">
                </div>
                <button type="submit" class="btn btn-soft">Cari</button>
                @if ($q !== '')
                    <a href="{{ route('buku.index') }}" class="btn btn-line">
                        <i class="bi bi-x-lg"></i> Reset
                    </a>
                @endif
            </div>
            <span class="toolbar-count">
                <i class="bi bi-collection me-1"></i>{{ $bukus->total() }} judul
            </span>
        </form>

        <div class="table-responsive">
            <table class="table table-modern table-stack align-middle">
                <thead>
                    <tr>
                        <th>Buku</th>
                        <th>Penulis</th>
                        <th>Tahun</th>
                        <th>Stok</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($bukus as $buku)
                        @php
                            $stokClass = $buku->stok == 0 ? 'stok-out' : ($buku->stok <= 3 ? 'stok-low' : 'stok-ok');
                        @endphp
                        <tr>
                            <td class="cell-book">
                                <div class="d-flex align-items-center gap-3">
                                    @if ($buku->cover)
                                        <img src="{{ asset('storage/' . $buku->cover) }}"
                                             alt="Cover {{ $buku->judul }}" class="cover-thumb">
                                    @else
                                        <div class="cover-empty"><i class="bi bi-book"></i></div>
                                    @endif
                                    <div class="min-w-0">
                                        <div class="book-name">{{ $buku->judul }}</div>
                                        <div class="book-code">{{ $buku->kode_buku }}</div>
                                    </div>
                                </div>
                            </td>
                            <td data-label="Penulis">{{ $buku->penulis }}</td>
                            <td data-label="Tahun">{{ $buku->tahun_terbit }}</td>
                            <td data-label="Stok">
                                <span class="stok-badge {{ $stokClass }}">{{ $buku->stok }} buku</span>
                            </td>
                            <td class="cell-actions">
                                {{-- Detail: semua role --}}
                                <a href="{{ route('buku.show', $buku->id) }}" class="btn-icon view" title="Detail">
                                    <i class="bi bi-eye"></i>
                                </a>

                                {{-- Edit: ADMIN dan PETUGAS --}}
                                @if (in_array(auth()->user()->role, ['admin', 'petugas']))
                                    <a href="{{ route('buku.edit', $buku->id) }}" class="btn-icon edit" title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                @endif

                                {{-- Hapus: hanya ADMIN --}}
                                @if (auth()->user()->role == 'admin')
                                    <form action="{{ route('buku.destroy', $buku->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-icon delete" title="Hapus"
                                                onclick="return confirm('Yakin ingin menghapus buku ini?')">
                                            <i class="bi bi-trash3"></i>
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="cell-empty">
                                <div class="empty-state">
                                    <i class="bi bi-journal-x"></i>
                                    @if ($q !== '')
                                        Buku dengan kata kunci "{{ $q }}" nggak ketemu.
                                    @else
                                        Belum ada data buku.
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if ($bukus->hasPages())
            <div class="pager-bar">
                <span class="pager-info">
                    Menampilkan {{ $bukus->firstItem() }} sampai {{ $bukus->lastItem() }} dari {{ $bukus->total() }} buku
                </span>
                {{ $bukus->links('vendor.pagination.perpus') }}
            </div>
        @endif
    </div>
@endsection