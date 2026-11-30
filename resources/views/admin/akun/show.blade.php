@extends('layouts.admin')
@section('title', 'Pendaftaran '.$user->name)

@section('content')
<a href="{{ route('admin.akun.index') }}" class="small fw-semibold"><i class="bi bi-arrow-left"></i> Daftar pendaftaran</a>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-2 mb-4">
    <h1 class="mb-0">{{ $user->name }}</h1>
    <x-status :warna="$user->statusAkunWarna()" :label="$user->statusAkunLabel()" class="fs-6" />
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="panel">
            <h2 class="panel-judul">Kartu identitas</h2>
            @if ($user->foto_identitas)
                <a href="{{ route('admin.akun.identitas', $user) }}" target="_blank">
                    <img src="{{ route('admin.akun.identitas', $user) }}" alt="Kartu identitas {{ $user->name }}" class="gambar-bukti">
                </a>
                <div class="small text-abu mt-2">Klik gambar untuk membuka ukuran penuh. Cocokkan nama di kartu dengan nama pendaftar.</div>
            @else
                <x-kosong ikon="person-vcard" judul="Pendaftar tidak mengunggah kartu identitas" />
            @endif
        </div>
    </div>
    <div class="col-lg-5">
        <div class="panel mb-4">
            <h2 class="panel-judul">Data pendaftar</h2>
            <dl class="dl-rapi">
                <dt>Nama</dt><dd>{{ $user->name }}</dd>
                <dt>Email</dt><dd>{{ $user->email }}</dd>
                <dt>No. HP</dt><dd>{{ $user->no_hp }}</dd>
                <dt>Tanggal daftar</dt><dd>{{ $user->created_at->translatedFormat('d F Y, H:i') }}</dd>
                <dt>Jumlah pembelian</dt><dd>{{ $user->pembelians_count }}</dd>
                @if ($user->diverifikasi_pada)
                    <dt>Diverifikasi</dt><dd>{{ $user->diverifikasi_pada->translatedFormat('d F Y, H:i') }}</dd>
                @endif
                @if ($user->catatan_verifikasi)
                    <dt>Catatan</dt><dd>{{ $user->catatan_verifikasi }}</dd>
                @endif
            </dl>
        </div>

        @if ($user->status_akun === 'menunggu')
            <div class="panel">
                <h2 class="panel-judul">Keputusan verifikasi</h2>
                @include('partials.form-verifikasi', ['action' => route('admin.akun.verifikasi', $user), 'objek' => 'pendaftaran '.$user->name])
            </div>
        @endif
    </div>
</div>
@endsection
