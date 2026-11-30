@extends('layouts.app')
@section('title', 'Masuk')

@section('content')
<div class="auth-wrap">
    <div class="auth-visual">
        <div>
            <h2 class="display-6 fw-bold">Satu akun untuk semua konser di Palembang.</h2>
            <p class="text-white-50 mb-0">Pantau status pembelian, unggah bukti bayar, dan simpan e-tiket di sini.</p>
        </div>
    </div>
    <div class="auth-form">
        <div>
            <h1 class="h2 mb-1">Masuk</h1>
            <p class="text-abu mb-4">Admin dan pembeli masuk lewat halaman yang sama.</p>

            <form method="POST" action="{{ route('login.store') }}" novalidate>
                @csrf
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control form-control-lg @error('email') is-invalid @enderror" autocomplete="email" required autofocus>
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" id="password" name="password" class="form-control form-control-lg @error('password') is-invalid @enderror" autocomplete="current-password" required>
                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-check mb-4">
                    <input class="form-check-input" type="checkbox" name="ingat" id="ingat" value="1">
                    <label class="form-check-label" for="ingat">Ingat saya</label>
                </div>
                <button type="submit" class="btn btn-primary btn-lg w-100">Masuk</button>
            </form>

            <p class="mt-4 mb-0 text-center">Belum punya akun? <a href="{{ route('register') }}" class="fw-semibold">Daftar sekarang</a></p>
        </div>
    </div>
</div>
@endsection
