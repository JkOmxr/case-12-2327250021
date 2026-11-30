@extends('layouts.admin')
@php $ubah = $pengumuman->exists; @endphp
@section('title', $ubah ? 'Ubah pengumuman' : 'Tambah pengumuman')

@section('content')
<a href="{{ route('admin.pengumuman.index') }}" class="small fw-semibold"><i class="bi bi-arrow-left"></i> Daftar pengumuman</a>
<h1 class="mt-2 mb-4">{{ $ubah ? 'Ubah pengumuman' : 'Tambah pengumuman' }}</h1>

<div class="panel" style="max-width: 820px">
    <form method="POST" action="{{ $ubah ? route('admin.pengumuman.update', $pengumuman) : route('admin.pengumuman.store') }}" enctype="multipart/form-data" novalidate>
        @csrf
        @if ($ubah) @method('PUT') @endif

        <div class="mb-3">
            <label for="judul" class="form-label">Judul</label>
            <input type="text" id="judul" name="judul" value="{{ old('judul', $pengumuman->judul) }}" class="form-control @error('judul') is-invalid @enderror" required>
            @error('judul')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label for="isi" class="form-label">Isi pengumuman</label>
            <textarea id="isi" name="isi" rows="8" class="form-control @error('isi') is-invalid @enderror" required>{{ old('isi', $pengumuman->isi) }}</textarea>
            @error('isi')<div class="invalid-feedback">{{ $message }}</div>@else<div class="form-text">Pisahkan paragraf dengan baris kosong.</div>@enderror
        </div>
        <div class="mb-4">
            <label for="gambar" class="form-label">Gambar (opsional)</label>
            <input type="file" id="gambar" name="gambar" accept="image/jpeg,image/png,image/webp" data-pratinjau="#pratinjau-gambar" class="form-control @error('gambar') is-invalid @enderror">
            @error('gambar')<div class="invalid-feedback">{{ $message }}</div>@else<div class="form-text">JPG, PNG, atau WEBP, maksimal 2 MB. Ukuran ideal 1200 x 500 piksel.</div>@enderror
            <img id="pratinjau-gambar" src="{{ $pengumuman->gambarUrl() }}" class="{{ $pengumuman->gambarUrl() ? '' : 'd-none' }} mt-2 rounded border" style="max-height: 180px" alt="Pratinjau gambar">
            @if ($pengumuman->gambar)
                <div class="form-check mt-2">
                    <input class="form-check-input" type="checkbox" name="hapus_gambar" value="1" id="hapus_gambar">
                    <label class="form-check-label" for="hapus_gambar">Hapus gambar saat ini</label>
                </div>
            @endif
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">{{ $ubah ? 'Simpan perubahan' : 'Terbitkan pengumuman' }}</button>
            <a href="{{ route('admin.pengumuman.index') }}" class="btn btn-light">Batal</a>
        </div>
    </form>
</div>
@endsection
