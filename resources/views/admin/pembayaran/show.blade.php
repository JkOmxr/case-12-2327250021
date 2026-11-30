@extends('layouts.admin')
@section('title', 'Pembayaran '.$pembayaran->pembelian->kode_pembelian)

@section('content')
@php $p = $pembayaran->pembelian; $selisih = $pembayaran->jumlah_bayar - $p->total_harga; @endphp
<a href="{{ route('admin.pembayaran.index') }}" class="small fw-semibold"><i class="bi bi-arrow-left"></i> Daftar pembayaran</a>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-2 mb-4">
    <h1 class="mb-0">Pembayaran {{ $p->kode_pembelian }}</h1>
    <x-status :warna="$pembayaran->statusWarna()" :label="$pembayaran->statusLabel()" class="fs-6" />
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="panel">
            <h2 class="panel-judul">Bukti transfer</h2>
            <a href="{{ route('admin.pembayaran.bukti', $pembayaran) }}" target="_blank">
                <img src="{{ route('admin.pembayaran.bukti', $pembayaran) }}" alt="Bukti transfer {{ $p->kode_pembelian }}" class="gambar-bukti">
            </a>
        </div>
    </div>
    <div class="col-lg-6">
        @if ($selisih !== 0)
            <div class="alert alert-danger"><i class="bi bi-exclamation-triangle-fill"></i>
                Jumlah transfer {{ $selisih < 0 ? 'kurang' : 'lebih' }} {{ rupiah(abs($selisih)) }} dari total tagihan.</div>
        @endif
        <div class="panel mb-4">
            <h2 class="panel-judul">Data konfirmasi</h2>
            <dl class="dl-rapi">
                <dt>Pembeli</dt><dd>{{ $p->user->name }}</dd>
                <dt>Konser</dt><dd><a href="{{ route('admin.pembelian.show', $p) }}">{{ $p->konser->nama_konser }}</a>, {{ $p->jumlah_tiket }} tiket</dd>
                <dt>Total tagihan</dt><dd>{{ rupiah($p->total_harga) }}</dd>
                <dt>Jumlah transfer</dt><dd class="{{ $selisih !== 0 ? 'text-danger' : 'text-success' }}">{{ rupiah($pembayaran->jumlah_bayar) }}</dd>
                <dt>Nama pengirim</dt><dd>{{ $pembayaran->nama_pengirim }}</dd>
                <dt>Bank pengirim</dt><dd>{{ $pembayaran->bank_pengirim }}</dd>
                <dt>Tanggal transfer</dt><dd>{{ $pembayaran->tanggal_transfer->translatedFormat('d F Y') }}</dd>
                <dt>Dikirim</dt><dd>{{ $pembayaran->created_at->translatedFormat('d F Y, H:i') }}</dd>
                @if ($pembayaran->catatan_admin)<dt>Catatan</dt><dd>{{ $pembayaran->catatan_admin }}</dd>@endif
            </dl>
        </div>

        @if ($pembayaran->status === 'menunggu')
            <div class="panel mb-4">
                <h2 class="panel-judul">Keputusan verifikasi</h2>
                @include('partials.form-verifikasi', ['action' => route('admin.pembayaran.verifikasi', $pembayaran), 'objek' => 'pembayaran '.$p->kode_pembelian])
            </div>
        @endif

        @if ($p->pembayarans->count() > 1)
            <div class="panel">
                <h2 class="panel-judul">Riwayat pembayaran pembelian ini</h2>
                @foreach ($p->pembayarans as $b)
                    <div class="d-flex justify-content-between py-2 border-top small">
                        <span>{{ $b->created_at->translatedFormat('d M Y, H:i') }}, {{ rupiah($b->jumlah_bayar) }}</span>
                        <x-status :warna="$b->statusWarna()" :label="$b->statusLabel()" />
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
