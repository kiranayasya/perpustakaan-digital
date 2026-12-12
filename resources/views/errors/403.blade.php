@extends('layouts.app')

@section('title', 'Akses Ditolak')

@section('content')
    <div class="error-page">
        <div class="error-code">403</div>
        <h2 class="fw-bold mt-3">Akses Ditolak</h2>
        <p class="text-muted mb-4">
            {{ $exception->getMessage() ?: 'Kamu nggak punya izin untuk membuka halaman ini.' }}
        </p>
        <a href="{{ url('/buku') }}" class="btn btn-primary">
            <i class="bi bi-arrow-left"></i> Kembali ke Data Buku
        </a>
    </div>
@endsection