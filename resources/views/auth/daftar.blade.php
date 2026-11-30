@extends('layouts.app')
@section('title', 'Daftar akun')

@section('content')
<div class="auth-wrap">
    <div class="auth-visual">
        <div>
            <h2 class="display-6 fw-bold">Daftar sekali, beli tiket kapan saja.</h2>
            <p class="text-white-50 mb-0">Admin memeriksa kartu identitas kamu agar setiap tiket sampai ke pemilik yang benar.</p>
        </div>
    </div>
    <div class="auth-form">
        <div>
            <h1 class="h2 mb-1">Daftar akun pembeli</h1>
            <p class="text-abu mb-4">Akun aktif setelah diverifikasi admin, biasanya dalam 1x24 jam.</p>

            <form method="POST" action="{{ route('register.store') }}" enctype="multipart/form-data" novalidate>
                @csrf
                <div class="mb-3">
                    <label for="name" class="form-label">Nama lengkap sesuai identitas</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" autocomplete="name" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-sm-7">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" autocomplete="email" required>
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-sm-5">
                        <label for="no_hp" class="form-label">Nomor HP</label>
                        <input type="tel" id="no_hp" name="no_hp" value="{{ old('no_hp') }}" placeholder="08xxxxxxxxxx" class="form-control @error('no_hp') is-invalid @enderror" autocomplete="tel" required>
                        @error('no_hp')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-sm-6">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" autocomplete="new-password" required>
                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@else<div class="form-text">Minimal 8 karakter.</div>@enderror
                    </div>
                    <div class="col-sm-6">
                        <label for="password_confirmation" class="form-label">Ulangi password</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" autocomplete="new-password" required>
                    </div>
                </div>
                <div class="mb-4">
                    <label for="foto_identitas" class="form-label">Foto kartu identitas (KTP / kartu pelajar)</label>
                    <input type="file" id="foto_identitas" name="foto_identitas" accept="image/jpeg,image/png,image/webp" data-pratinjau="#pratinjau-identitas" class="form-control @error('foto_identitas') is-invalid @enderror" required>
                    @error('foto_identitas')<div class="invalid-feedback">{{ $message }}</div>@else<div class="form-text">JPG, PNG, atau WEBP, maksimal 2 MB. Hanya admin yang bisa melihat foto ini.</div>@enderror
                    <img id="pratinjau-identitas" class="d-none mt-2 rounded border" style="max-height: 160px" alt="Pratinjau kartu identitas">
                </div>
                <button type="submit" class="btn btn-primary btn-lg w-100">Daftar akun</button>
            </form>

            <p class="mt-4 mb-0 text-center">Sudah punya akun? <a href="{{ route('login') }}" class="fw-semibold">Masuk</a></p>
        </div>
    </div>
</div>
@endsection
