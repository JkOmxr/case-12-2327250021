@extends('layouts.app')
@section('title', 'Tiket konser di Palembang')

@section('content')
    {{-- Hero: video lampu panggung + konser terdekat --}}
    <section class="hero">
        <video class="hero__video" autoplay muted loop playsinline poster="{{ asset('images/hero-poster.jpg') }}" aria-hidden="true">
            <source src="{{ asset('videos/hero.mp4') }}" type="video/mp4">
        </video>
        <div class="container py-5">
            @if ($sorotan)
                <div class="row align-items-center g-5">
                    <div class="col-lg-7">
                        <div class="hero__kecil">Konser terdekat, {{ $sorotan->waktu_mulai->translatedFormat('l, d F Y') }}</div>
                        <h1 class="hero__judul">{{ $sorotan->nama_konser }}</h1>
                        <p class="hero__artis mb-1">{{ $sorotan->artis }}</p>
                        <p class="mb-4 text-white-50">{{ $sorotan->lokasi }}, {{ $sorotan->kota }}. Mulai {{ $sorotan->waktu_mulai->format('H:i') }} WIB.</p>
                        <div class="d-flex flex-wrap gap-2">
                            <a href="{{ route('konser.show', $sorotan) }}" class="btn btn-emas btn-lg px-4">Beli tiket {{ rupiah($sorotan->harga) }}</a>
                            <a href="#konser" class="btn btn-outline-light btn-lg px-4">Lihat semua konser</a>
                        </div>
                    </div>
                    <div class="col-lg-5 d-none d-lg-flex justify-content-center">
                        <img src="{{ $sorotan->posterUrl() }}" alt="Poster {{ $sorotan->nama_konser }}" class="hero__poster">
                    </div>
                </div>
            @else
                <h1 class="hero__judul">Belum ada konser terjadwal</h1>
                <p class="text-white-50">Jadwal konser berikutnya akan diumumkan di sini.</p>
            @endif
        </div>
    </section>

    {{-- Daftar konser --}}
    <section class="container py-5" id="konser">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
            <div>
                <h2 class="mb-1">Konser yang akan datang</h2>
                <p class="text-abu mb-0">Pilih konser, daftar akun, lalu beli tiket. Maksimal {{ \App\Models\Pembelian::MAKS_TIKET }} tiket per transaksi.</p>
            </div>
            @guest
                <a href="{{ route('register') }}" class="btn btn-primary">Daftar untuk membeli</a>
            @endguest
        </div>

        <div class="row g-4">
            @forelse ($konsers as $konser)
                <div class="col-xl-6">
                    <x-tiket-konser :konser="$konser" class="h-100" />
                </div>
            @empty
                <div class="col-12"><x-kosong ikon="music-note-list" judul="Belum ada konser">Konser baru akan tampil di sini.</x-kosong></div>
            @endforelse
        </div>
    </section>

    {{-- Cara membeli: urutan proses yang nyata --}}
    <section class="container pb-4">
        <div class="panel">
            <h2 class="h4 mb-4">Cara membeli tiket</h2>
            <ol class="langkah">
                <li>Daftar akun dengan foto kartu identitas</li>
                <li>Admin memverifikasi akun</li>
                <li>Pilih konser dan jumlah tiket</li>
                <li>Transfer lalu unggah bukti</li>
                <li>E-tiket terbit setelah diverifikasi</li>
            </ol>
        </div>
    </section>
@endsection
