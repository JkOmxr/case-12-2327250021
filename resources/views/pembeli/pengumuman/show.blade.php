@extends('layouts.app')
@section('title', $pengumuman->judul)

@section('content')
<div class="container py-4" style="max-width: 860px">
    <a href="{{ route('pembeli.pengumuman.index') }}" class="small fw-semibold"><i class="bi bi-arrow-left"></i> Semua pengumuman</a>

    <article class="mt-3">
        <div class="small text-abu">{{ $pengumuman->created_at->translatedFormat('l, d F Y, H:i') }} WIB</div>
        <h1 class="display-6 fw-bold my-2">{{ $pengumuman->judul }}</h1>
        @if ($pengumuman->gambarUrl())
            <img src="{{ $pengumuman->gambarUrl() }}" alt="Gambar {{ $pengumuman->judul }}" class="img-fluid rounded-3 border my-3 w-100">
        @endif
        <div class="teks-baca fs-6">{!! nl2br(e($pengumuman->isi)) !!}</div>
    </article>

    @if ($lainnya->isNotEmpty())
        <hr class="my-5">
        <h2 class="h5 mb-3">Pengumuman lainnya</h2>
        <ul class="list-unstyled">
            @foreach ($lainnya as $p)
                <li class="mb-2"><a href="{{ route('pembeli.pengumuman.show', $p) }}">{{ $p->judul }}</a>
                    <span class="small text-abu">({{ $p->created_at->translatedFormat('d M Y') }})</span></li>
            @endforeach
        </ul>
    @endif
</div>
@endsection
