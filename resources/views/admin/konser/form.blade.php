@extends('layouts.admin')
@php $ubah = $konser->exists; @endphp
@section('title', $ubah ? 'Ubah konser' : 'Tambah konser')

@section('content')
<a href="{{ route('admin.konser.index') }}" class="small fw-semibold"><i class="bi bi-arrow-left"></i> Daftar konser</a>
<h1 class="mt-2 mb-4">{{ $ubah ? 'Ubah '.$konser->nama_konser : 'Tambah konser' }}</h1>

<form method="POST" action="{{ $ubah ? route('admin.konser.update', $konser) : route('admin.konser.store') }}" enctype="multipart/form-data" novalidate>
    @csrf
    @if ($ubah) @method('PUT') @endif
    <div class="row g-4">
        <div class="col-xl-8">
            <div class="panel">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="nama_konser" class="form-label">Nama konser</label>
                        <input type="text" id="nama_konser" name="nama_konser" value="{{ old('nama_konser', $konser->nama_konser) }}" class="form-control @error('nama_konser') is-invalid @enderror" required>
                        @error('nama_konser')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label for="artis" class="form-label">Artis / penampil</label>
                        <input type="text" id="artis" name="artis" value="{{ old('artis', $konser->artis) }}" class="form-control @error('artis') is-invalid @enderror" required>
                        @error('artis')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label for="deskripsi" class="form-label">Deskripsi</label>
                        <textarea id="deskripsi" name="deskripsi" rows="4" class="form-control @error('deskripsi') is-invalid @enderror" required>{{ old('deskripsi', $konser->deskripsi) }}</textarea>
                        @error('deskripsi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label for="lokasi" class="form-label">Lokasi / venue</label>
                        <input type="text" id="lokasi" name="lokasi" value="{{ old('lokasi', $konser->lokasi) }}" class="form-control @error('lokasi') is-invalid @enderror" required>
                        @error('lokasi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label for="kota" class="form-label">Kota</label>
                        <input type="text" id="kota" name="kota" value="{{ old('kota', $konser->kota) }}" class="form-control @error('kota') is-invalid @enderror" required>
                        @error('kota')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label for="waktu_mulai" class="form-label">Waktu mulai</label>
                        <input type="datetime-local" id="waktu_mulai" name="waktu_mulai" value="{{ old('waktu_mulai', $konser->waktu_mulai?->format('Y-m-d\TH:i')) }}" class="form-control @error('waktu_mulai') is-invalid @enderror" required>
                        @error('waktu_mulai')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label for="harga" class="form-label">Harga tiket (Rp)</label>
                        <input type="number" id="harga" name="harga" min="0" value="{{ old('harga', $konser->harga) }}" class="form-control @error('harga') is-invalid @enderror" required>
                        @error('harga')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label for="kuota" class="form-label">Kuota tiket</label>
                        <input type="number" id="kuota" name="kuota" min="1" value="{{ old('kuota', $konser->kuota) }}" class="form-control @error('kuota') is-invalid @enderror" required>
                        @error('kuota')<div class="invalid-feedback">{{ $message }}</div>@else @if ($ubah)<div class="form-text">Sudah terpesan: {{ $konser->tiketTerpakai() }}</div>@endif @enderror
                    </div>
                    <div class="col-md-8">
                        <label for="video_url" class="form-label">Link video YouTube (opsional)</label>
                        <input type="url" id="video_url" name="video_url" value="{{ old('video_url', $konser->video_url) }}" placeholder="https://www.youtube.com/watch?v=..." class="form-control @error('video_url') is-invalid @enderror">
                        @error('video_url')<div class="invalid-feedback">{{ $message }}</div>@else<div class="form-text">Ditampilkan sebagai video di halaman detail konser.</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label for="status_penjualan" class="form-label">Penjualan tiket</label>
                        <select id="status_penjualan" name="status_penjualan" class="form-select @error('status_penjualan') is-invalid @enderror">
                            <option value="dibuka" @selected(old('status_penjualan', $konser->status_penjualan) === 'dibuka')>Dibuka</option>
                            <option value="ditutup" @selected(old('status_penjualan', $konser->status_penjualan) === 'ditutup')>Ditutup</option>
                        </select>
                        @error('status_penjualan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-4">
            <div class="panel">
                <label for="poster" class="form-label">Poster</label>
                <img id="pratinjau-poster" src="{{ $konser->posterUrl() }}" alt="Pratinjau poster" class="img-fluid rounded border mb-2 w-100">
                <input type="file" id="poster" name="poster" accept="image/jpeg,image/png,image/webp" data-pratinjau="#pratinjau-poster" class="form-control @error('poster') is-invalid @enderror">
                @error('poster')<div class="invalid-feedback">{{ $message }}</div>@else<div class="form-text">Rasio 3:4 (mis. 900 x 1200), maksimal 2 MB.</div>@enderror
            </div>
        </div>
    </div>
    <div class="d-flex gap-2 mt-4">
        <button type="submit" class="btn btn-primary">{{ $ubah ? 'Simpan perubahan' : 'Simpan konser' }}</button>
        <a href="{{ route('admin.konser.index') }}" class="btn btn-light">Batal</a>
    </div>
</form>
@endsection
