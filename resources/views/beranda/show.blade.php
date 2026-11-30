@extends('layouts.app')
@section('title', $konser->nama_konser)

@section('content')
<div class="container py-4">
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb small mb-0">
            <li class="breadcrumb-item"><a href="{{ route('beranda') }}#konser">Konser</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $konser->nama_konser }}</li>
        </ol>
    </nav>

    <div class="row g-4">
        <div class="col-lg-4">
            <img src="{{ $konser->posterUrl() }}" alt="Poster {{ $konser->nama_konser }}" class="img-fluid rounded-3 border w-100">
        </div>

        <div class="col-lg-8">
            <h1 class="display-6 fw-bold mb-1">{{ $konser->nama_konser }}</h1>
            <p class="fs-5 fw-semibold mb-4">{{ $konser->artis }}</p>

            <div class="row g-3 mb-4">
                <div class="col-sm-7">
                    <div class="panel h-100">
                        <dl class="dl-rapi">
                            <dt>Tanggal</dt><dd>{{ $konser->waktu_mulai->translatedFormat('l, d F Y') }}</dd>
                            <dt>Jam</dt><dd>{{ $konser->waktu_mulai->format('H:i') }} WIB</dd>
                            <dt>Lokasi</dt><dd>{{ $konser->lokasi }}, {{ $konser->kota }}</dd>
                            <dt>Sisa tiket</dt><dd>{{ $konser->sisaKuota() }} dari {{ $konser->kuota }}</dd>
                        </dl>
                    </div>
                </div>
                <div class="col-sm-5">
                    <div class="panel panel--gelap h-100 d-flex flex-column justify-content-between">
                        <div>
                            <div class="small text-white-50">Harga per tiket</div>
                            <div class="angka-besar mb-3">{{ rupiah($konser->harga) }}</div>
                        </div>
                        @if (! $konser->bisaDibeli())
                            <button class="btn btn-secondary w-100" disabled>
                                {{ $konser->status_penjualan === 'ditutup' ? 'Penjualan ditutup' : 'Tiket habis' }}
                            </button>
                        @elseif (auth()->guest())
                            <a href="{{ route('login') }}" class="btn btn-emas w-100">Masuk untuk membeli</a>
                            <a href="{{ route('register') }}" class="small text-white-50 mt-2 text-center">Belum punya akun? Daftar</a>
                        @elseif (auth()->user()->isAdmin())
                            <a href="{{ route('admin.konser.edit', $konser) }}" class="btn btn-emas w-100">Ubah data konser</a>
                        @elseif (! auth()->user()->akunDiterima())
                            <a href="{{ route('pembeli.akun.status') }}" class="btn btn-outline-light w-100">Akun belum diverifikasi</a>
                        @else
                            <a href="{{ route('pembeli.pembelian.create', $konser) }}" class="btn btn-emas w-100">Beli tiket</a>
                        @endif
                    </div>
                </div>
            </div>

            <h2 class="h4">Tentang konser</h2>
            <p class="teks-baca">{{ $konser->deskripsi }}</p>

            <h2 class="h4 mt-4">Video</h2>
            <div class="video-bingkai mb-2">
                @if ($konser->youtubeEmbedUrl())
                    <iframe src="{{ $konser->youtubeEmbedUrl() }}" title="Video {{ $konser->nama_konser }}" allow="accelerometer; encrypted-media; gyroscope; picture-in-picture" allowfullscreen loading="lazy"></iframe>
                @else
                    <video controls preload="metadata" poster="{{ asset('images/hero-poster.jpg') }}">
                        <source src="{{ asset('videos/hero.mp4') }}" type="video/mp4">
                        Browser kamu tidak mendukung video.
                    </video>
                @endif
            </div>
            @unless ($konser->youtubeEmbedUrl())
                <p class="small text-abu">Cuplikan suasana panggung. Teaser resmi akan ditambahkan oleh penyelenggara.</p>
            @endunless
        </div>
    </div>
</div>
@endsection
