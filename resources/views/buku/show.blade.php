@extends('layouts.app')

@section('title', 'Detail Buku')

@section('content')
    @php
        $stokClass = $buku->stok == 0 ? 'stok-out' : ($buku->stok <= 3 ? 'stok-low' : 'stok-ok');
        $stokLabel = $buku->stok == 0 ? 'Stok habis' : ($buku->stok <= 3 ? 'Stok menipis' : 'Tersedia');
    @endphp

    <div class="page-header">
        <div>
            <div class="crumb"><a href="/buku">Data Buku</a> / Detail</div>
            <h1 class="page-title">Detail Buku</h1>
        </div>
    </div>

    <div class="row g-4">

        {{-- Card cover + tombol download --}}
        <div class="col-md-5 col-lg-4">
            <div class="card h-100">
                <div class="card-body p-3 p-md-4 cover-panel">
                    <h2 class="h6 fw-bold mb-3">
                        <i class="bi bi-image text-brand me-2"></i>Cover Buku
                    </h2>

                    <div class="detail-cover">
                        @if ($buku->cover)
                            <img src="{{ asset('storage/' . $buku->cover) }}" alt="Cover {{ $buku->judul }}">
                        @else
                            <i class="bi bi-book"></i>
                        @endif
                    </div>

                    @if ($buku->cover)
                        <a href="{{ route('buku.download', $buku->id) }}" class="btn btn-primary w-100 mt-3">
                            <i class="bi bi-download"></i> Download Cover
                        </a>
                    @endif
                </div>
            </div>
        </div>

        {{-- Card informasi --}}
        <div class="col-md-7 col-lg-8">
            <div class="card h-100">
                <div class="card-body p-4">
                    <div class="d-flex flex-wrap gap-2 mb-3">
                        <span class="role-badge">{{ $buku->kode_buku }}</span>
                        <span class="stok-badge {{ $stokClass }}">{{ $stokLabel }}</span>
                    </div>

                    <h2 class="fw-bold mb-1" style="letter-spacing: -0.02em;">{{ $buku->judul }}</h2>
                    <p class="text-muted mb-3">oleh {{ $buku->penulis }}</p>

                    <div class="info-item">
                        <div class="info-icon"><i class="bi bi-upc"></i></div>
                        <div>
                            <div class="info-label">Kode Buku</div>
                            <div class="info-value">{{ $buku->kode_buku }}</div>
                        </div>
                    </div>

                    <div class="info-item">
                        <div class="info-icon"><i class="bi bi-person"></i></div>
                        <div>
                            <div class="info-label">Penulis</div>
                            <div class="info-value">{{ $buku->penulis }}</div>
                        </div>
                    </div>

                    <div class="info-item">
                        <div class="info-icon"><i class="bi bi-calendar3"></i></div>
                        <div>
                            <div class="info-label">Tahun Terbit</div>
                            <div class="info-value">{{ $buku->tahun_terbit }}</div>
                        </div>
                    </div>

                    <div class="info-item">
                        <div class="info-icon"><i class="bi bi-stack"></i></div>
                        <div>
                            <div class="info-label">Stok</div>
                            <div class="info-value">{{ $buku->stok }} buku</div>
                        </div>
                    </div>

                    <div class="info-item">
                        <div class="info-icon"><i class="bi bi-clock-history"></i></div>
                        <div>
                            <div class="info-label">Ditambahkan</div>
                            <div class="info-value">
                                {{ $buku->created_at?->format('d M Y, H:i') ?? 'Belum tersedia' }}
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Tombol di dalam card --}}
                <div class="card-actions">
                    <a href="{{ route('buku.index') }}" class="btn btn-cancel">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>

                    {{-- Edit: ADMIN dan PETUGAS --}}
                    @if (in_array(auth()->user()->role, ['admin', 'petugas']))
                        <a href="{{ route('buku.edit', $buku->id) }}" class="btn btn-soft">
                            <i class="bi bi-pencil-square"></i> Edit Data
                        </a>
                    @endif

                    {{-- Hapus: hanya ADMIN --}}
                    @if (auth()->user()->role == 'admin')
                        <form action="{{ route('buku.destroy', $buku->id) }}" method="POST" class="ms-auto">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger"
                                    onclick="return confirm('Yakin ingin menghapus buku ini?')">
                                <i class="bi bi-trash3"></i> Hapus
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>

    </div>
@endsection