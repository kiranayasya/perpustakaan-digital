@extends('layouts.app')

@section('title', 'Tidak Ditemukan')

@section('content')
    <div class="error-page">
        <div class="error-code">404</div>
        <h2 class="fw-bold mt-3">Halaman Tidak Ditemukan</h2>
        <p class="text-muted mb-4">Halaman atau data yang kamu cari nggak ada atau sudah dihapus.</p>
        <a href="{{ url('/home') }}" class="btn btn-primary">
            <i class="bi bi-house-door"></i> Ke Beranda
        </a>
    </div>
@endsection