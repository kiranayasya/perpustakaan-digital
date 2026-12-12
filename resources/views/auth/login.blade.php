@extends('layouts.auth')

@section('title', 'Login')

@section('content')
    <h2 class="fw-bold mb-1" style="letter-spacing: -0.02em;">Selamat datang kembali</h2>
    <p class="text-muted mb-4">Masuk untuk mengelola data buku.</p>

    <form method="POST" action="{{ url('login') }}" data-validate>
        @csrf

        <div class="mb-3">
            <label for="email" class="form-label">Email <span class="req">*</span></label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                <input id="email" type="email" name="email" value="{{ old('email') }}"
                       class="form-control @error('email') is-invalid @enderror"
                       placeholder="nama@email.com" autocomplete="username"
                       maxlength="255" required autofocus data-label="Email">
            </div>
            <div class="field-error" data-feedback-for="email">{{ $errors->first('email') }}</div>
        </div>

        <div class="mb-4">
            <label for="password" class="form-label">Password <span class="req">*</span></label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                <input id="password" type="password" name="password"
                       class="form-control @error('password') is-invalid @enderror"
                       placeholder="Masukkan password" autocomplete="current-password"
                       required data-label="Password">
                <button type="button" class="btn btn-eye" data-toggle-pw="password" aria-label="Lihat password">
                    <i class="bi bi-eye"></i>
                </button>
            </div>
            <div class="field-error" data-feedback-for="password">{{ $errors->first('password') }}</div>
        </div>

        <button type="submit" class="btn btn-primary w-100 py-2" data-loading="Memproses...">
            <i class="bi bi-box-arrow-in-right"></i> Login
        </button>
    </form>

    <p class="text-center text-muted small mt-4 mb-0">
        Belum punya akun? <a href="{{ url('register') }}" class="fw-semibold text-decoration-none">Daftar di sini</a>
    </p>

    
@endsection