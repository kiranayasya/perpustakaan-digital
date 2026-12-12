@extends('layouts.auth')

@section('title', 'Register')

@section('content')
    <h2 class="fw-bold mb-1" style="letter-spacing: -0.02em;">Buat akun baru</h2>
    <p class="text-muted mb-4">Isi data di bawah untuk mendaftar.</p>

    <form method="POST" action="{{ url('register') }}" data-validate>
        @csrf

        {{-- Ringkasan error --}}
        <div class="alert alert-danger {{ $errors->any() ? '' : 'd-none' }}" data-summary role="alert">
            <i class="bi bi-exclamation-triangle-fill"></i>
            <span data-summary-text>@if ($errors->any())Ada {{ $errors->count() }} isian yang perlu diperbaiki.@endif</span>
        </div>

        <div class="mb-3">
            <label for="name" class="form-label">Nama <span class="req">*</span></label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-person"></i></span>
                <input id="name" type="text" name="name" value="{{ old('name') }}"
                       class="form-control @error('name') is-invalid @enderror"
                       placeholder="Nama lengkap" autocomplete="name"
                       minlength="3" maxlength="100" required autofocus
                       data-label="Nama"
                       data-pattern="^[\p{L}\s.'\-]+$"
                       data-msg-pattern="Nama hanya boleh berisi huruf, spasi, titik, apostrof, dan tanda hubung.">
            </div>
            <div class="field-error" data-feedback-for="name">{{ $errors->first('name') }}</div>
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email <span class="req">*</span></label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                <input id="email" type="email" name="email" value="{{ old('email') }}"
                       class="form-control @error('email') is-invalid @enderror"
                       placeholder="nama@email.com" autocomplete="email"
                       maxlength="255" required data-label="Email">
            </div>
            <div class="field-error" data-feedback-for="email">{{ $errors->first('email') }}</div>
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Password <span class="req">*</span></label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                <input id="password" type="password" name="password"
                       class="form-control @error('password') is-invalid @enderror"
                       placeholder="Minimal 8 karakter" autocomplete="new-password"
                       minlength="8" maxlength="64" required
                       data-label="Password"
                       data-pattern="^(?=.*[A-Za-z])(?=.*\d).+$"
                       data-msg-pattern="Password harus mengandung huruf dan angka.">
                <button type="button" class="btn btn-eye" data-toggle-pw="password" aria-label="Lihat password">
                    <i class="bi bi-eye"></i>
                </button>
            </div>
            <div class="field-error" data-feedback-for="password">{{ $errors->first('password') }}</div>
            <div class="strength" data-strength-for="password">
                <div class="strength-bar"><span></span><span></span><span></span><span></span></div>
                <div class="strength-label"></div>
            </div>
            <div class="form-text">Minimal 8 karakter, kombinasi huruf dan angka.</div>
        </div>

        <div class="mb-4">
            <label for="password_confirmation" class="form-label">Konfirmasi Password <span class="req">*</span></label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-shield-lock"></i></span>
                <input id="password_confirmation" type="password" name="password_confirmation"
                       class="form-control" placeholder="Ulangi password" autocomplete="new-password"
                       required data-label="Konfirmasi password" data-match="password">
                <button type="button" class="btn btn-eye" data-toggle-pw="password_confirmation" aria-label="Lihat password">
                    <i class="bi bi-eye"></i>
                </button>
            </div>
            <div class="field-error" data-feedback-for="password_confirmation"></div>
        </div>

        <button type="submit" class="btn btn-primary w-100 py-2" data-loading="Mendaftar...">
            <i class="bi bi-person-plus"></i> Daftar
        </button>
    </form>

    <p class="text-center text-muted small mt-4 mb-0">
        Sudah punya akun? <a href="{{ url('login') }}" class="fw-semibold text-decoration-none">Login di sini</a>
    </p>
@endsection