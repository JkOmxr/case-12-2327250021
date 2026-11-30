@extends('layouts.admin')
@section('title', 'Pembelian '.$pembelian->kode_pembelian)

@section('content')
<a href="{{ route('admin.pembelian.index') }}" class="small fw-semibold"><i class="bi bi-arrow-left"></i> Daftar pembelian</a>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-2 mb-4">
    <h1 class="mb-0">{{ $pembelian->kode_pembelian }}</h1>
    <x-status :warna="$pembelian->statusWarna()" :label="$pembelian->statusLabel()" class="fs-6" />
</div>

<div class="panel mb-4">@include('partials.langkah-pembelian')</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="panel mb-4">
            <h2 class="panel-judul">Rincian pembelian</h2>
            <dl class="dl-rapi">
                <dt>Pembeli</dt><dd><a href="{{ route('admin.akun.show', $pembelian->user) }}">{{ $pembelian->user->name }}</a> ({{ $pembelian->user->email }})</dd>
                <dt>Konser</dt><dd>{{ $pembelian->konser->nama_konser }}</dd>
                <dt>Jadwal</dt><dd>{{ $pembelian->konser->waktu_mulai->translatedFormat('d F Y, H:i') }} WIB</dd>
                <dt>Jumlah tiket</dt><dd>{{ $pembelian->jumlah_tiket }} x {{ rupiah($pembelian->harga_satuan) }}</dd>
                <dt>Total</dt><dd class="fs-5">{{ rupiah($pembelian->total_harga) }}</dd>
                <dt>Dibuat</dt><dd>{{ $pembelian->created_at->translatedFormat('d F Y, H:i') }}</dd>
                @if ($pembelian->catatan_admin)<dt>Catatan</dt><dd>{{ $pembelian->catatan_admin }}</dd>@endif
            </dl>
        </div>

        @if ($pembelian->pembayarans->isNotEmpty())
            <div class="panel">
                <h2 class="panel-judul">Pembayaran</h2>
                @foreach ($pembelian->pembayarans as $bayar)
                    <a href="{{ route('admin.pembayaran.show', $bayar) }}" class="d-flex justify-content-between py-2 border-top text-decoration-none text-body">
                        <span>{{ rupiah($bayar->jumlah_bayar) }} dari {{ $bayar->bank_pengirim }}, {{ $bayar->created_at->translatedFormat('d M Y') }}</span>
                        <x-status :warna="$bayar->statusWarna()" :label="$bayar->statusLabel()" />
                    </a>
                @endforeach
            </div>
        @endif
    </div>

    <div class="col-lg-5">
        <div class="panel mb-4">
            <h2 class="panel-judul">Bahan pertimbangan</h2>
            <dl class="dl-rapi">
                <dt>Status akun</dt><dd><x-status :warna="$pembelian->user->statusAkunWarna()" :label="$pembelian->user->statusAkunLabel()" /></dd>
                <dt>Sisa kuota</dt><dd>{{ $pembelian->konser->sisaKuota() }} dari {{ $pembelian->konser->kuota }}</dd>
                <dt>Tiket lain konser ini</dt><dd>{{ $pembelianLain }} tiket oleh pembeli yang sama</dd>
            </dl>
        </div>

        @if ($pembelian->status === 'menunggu_verifikasi')
            <div class="panel">
                <h2 class="panel-judul">Keputusan verifikasi</h2>
                @include('partials.form-verifikasi', ['action' => route('admin.pembelian.verifikasi', $pembelian), 'objek' => 'pembelian '.$pembelian->kode_pembelian])
            </div>
        @endif
    </div>
</div>
@endsection
