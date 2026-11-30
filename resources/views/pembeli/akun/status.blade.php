@extends('layouts.app')
@section('title', 'Status pendaftaran akun')

@section('content')
<div class="container" style="max-width: 860px">
    <div class="kepala-halaman">
        <h1>Status pendaftaran akun</h1>
        <p>Akun pembeli harus diterima admin sebelum bisa membeli tiket.</p>
    </div>

    <div class="panel mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <div class="small text-abu">Status saat ini</div>
                <x-status :warna="$user->statusAkunWarna()" :label="$user->statusAkunLabel()" class="fs-6 mt-1" />
            </div>
            @if ($user->akunDiterima())
                <a href="{{ route('beranda') }}#konser" class="btn btn-primary">Beli tiket sekarang</a>
            @endif
        </div>

        @if ($user->status_akun === 'menunggu')
            <div class="alert alert-warning mb-4">Admin sedang memeriksa data dan kartu identitas kamu. Halaman ini akan berubah setelah pendaftaran diterima atau ditolak.</div>
        @elseif ($user->status_akun === 'ditolak')
            <div class="alert alert-danger mb-4">
                <div class="fw-bold">Alasan penolakan</div>
                {{ $user->catatan_verifikasi ?: 'Tidak ada catatan dari admin.' }}
            </div>
        @else
            <div class="alert alert-success mb-4">Akun kamu sudah diterima pada {{ $user->diverifikasi_pada?->translatedFormat('d F Y, H:i') }} WIB. Selamat membeli tiket!</div>
        @endif

        <div class="row g-4">
            <div class="col-md-7">
                <dl class="dl-rapi">
                    <dt>Nama</dt><dd>{{ $user->name }}</dd>
                    <dt>Email</dt><dd>{{ $user->email }}</dd>
                    <dt>Nomor HP</dt><dd>{{ $user->no_hp }}</dd>
                    <dt>Tanggal daftar</dt><dd>{{ $user->created_at->translatedFormat('d F Y, H:i') }}</dd>
                </dl>
            </div>
            <div class="col-md-5">
                <div class="small text-abu mb-1">Kartu identitas yang diunggah</div>
                @if ($user->foto_identitas)
                    <a href="{{ route('pembeli.akun.identitas') }}" target="_blank">
                        <img src="{{ route('pembeli.akun.identitas') }}" alt="Kartu identitas" class="img-fluid rounded border">
                    </a>
                @else
                    <span class="text-abu">Belum ada</span>
                @endif
            </div>
        </div>
    </div>

    {{-- Ajukan ulang jika ditolak --}}
    @if ($user->status_akun === 'ditolak')
        <div class="panel">
            <h2 class="panel-judul">Perbaiki data dan ajukan ulang</h2>
            <form method="POST" action="{{ route('pembeli.akun.ajukan-ulang') }}" enctype="multipart/form-data" novalidate>
                @csrf @method('PUT')
                <div class="row g-3">
                    <div class="col-md-7">
                        <label for="name" class="form-label">Nama lengkap sesuai identitas</label>
                        <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" class="form-control @error('name') is-invalid @enderror" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-5">
                        <label for="no_hp" class="form-label">Nomor HP</label>
                        <input type="tel" id="no_hp" name="no_hp" value="{{ old('no_hp', $user->no_hp) }}" class="form-control @error('no_hp') is-invalid @enderror" required>
                        @error('no_hp')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label for="foto_identitas" class="form-label">Foto kartu identitas baru</label>
                        <input type="file" id="foto_identitas" name="foto_identitas" accept="image/jpeg,image/png,image/webp" data-pratinjau="#pratinjau-identitas" class="form-control @error('foto_identitas') is-invalid @enderror" required>
                        @error('foto_identitas')<div class="invalid-feedback">{{ $message }}</div>@else<div class="form-text">Pastikan foto jelas dan nama terbaca. Maksimal 2 MB.</div>@enderror
                        <img id="pratinjau-identitas" class="d-none mt-2 rounded border" style="max-height: 160px" alt="Pratinjau">
                    </div>
                </div>
                <button type="submit" class="btn btn-primary mt-4">Ajukan ulang pendaftaran</button>
            </form>
        </div>
    @endif
</div>
@endsection
