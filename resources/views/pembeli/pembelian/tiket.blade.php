@extends('layouts.app')
@section('title', 'E-tiket '.$pembelian->kode_pembelian)

@section('content')
<div class="container py-4" style="max-width: 1000px">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4 no-print">
        <a href="{{ route('pembeli.pembelian.show', $pembelian) }}" class="small fw-semibold"><i class="bi bi-arrow-left"></i> Detail pembelian</a>
        <button type="button" class="btn btn-primary" onclick="window.print()"><i class="bi bi-printer"></i> Cetak / simpan PDF</button>
    </div>

    <div class="etiket">
        <div class="etiket__utama">
            <img src="{{ $pembelian->konser->posterUrl() }}" alt="Poster {{ $pembelian->konser->nama_konser }}">
            <div class="etiket__info">
                <div class="small text-abu">E-tiket TiketMusi</div>
                <h2>{{ $pembelian->konser->nama_konser }}</h2>
                <p class="fw-semibold mb-4">{{ $pembelian->konser->artis }}</p>
                <dl class="dl-rapi">
                    <dt>Tanggal</dt><dd>{{ $pembelian->konser->waktu_mulai->translatedFormat('l, d F Y') }}</dd>
                    <dt>Jam</dt><dd>{{ $pembelian->konser->waktu_mulai->format('H:i') }} WIB</dd>
                    <dt>Lokasi</dt><dd>{{ $pembelian->konser->lokasi }}, {{ $pembelian->konser->kota }}</dd>
                    <dt>Atas nama</dt><dd>{{ $pembelian->user->name }}</dd>
                    <dt>Jumlah</dt><dd>{{ $pembelian->jumlah_tiket }} orang</dd>
                </dl>
            </div>
        </div>
        <div class="etiket__stub">
            <div id="qrcode" aria-label="QR code {{ $pembelian->kode_pembelian }}"></div>
            <div class="etiket__kode">{{ $pembelian->kode_pembelian }}</div>
            <x-status warna="success" label="Lunas" class="mt-2" />
        </div>
    </div>

    <p class="small text-abu mt-3">Tukarkan e-tiket ini dengan gelang masuk di booth penukaran. Bawa kartu identitas asli atas nama {{ $pembelian->user->name }}.</p>
</div>
@endsection

@push('scripts')
    <script src="{{ asset('vendor/qrcodejs/qrcode.min.js') }}"></script>
    <script>
        new QRCode(document.getElementById('qrcode'), {
            text: @json($pembelian->kode_pembelian),
            width: 170, height: 170, colorDark: '#1f1b3d', colorLight: '#fffaf0',
        });
    </script>
@endpush
