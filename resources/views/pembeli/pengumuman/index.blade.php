@extends('layouts.app')
@section('title', 'Pengumuman')

@section('content')
<div class="container" style="max-width: 960px">
    <div class="kepala-halaman">
        <h1>Pengumuman</h1>
        <p>Informasi terbaru dari penyelenggara: jadwal, penukaran tiket, dan aturan konser.</p>
    </div>

    <div class="d-grid gap-3">
        @forelse ($pengumuman as $p)
            <a href="{{ route('pembeli.pengumuman.show', $p) }}" class="pengumuman-item">
                <img src="{{ $p->gambarUrl() ?? asset('images/hero-poster.jpg') }}" alt="" loading="lazy">
                <div class="pengumuman-item__isi">
                    <div class="small text-abu mb-1">{{ $p->created_at->translatedFormat('l, d F Y') }}</div>
                    <h2 class="h5 mb-2">{{ $p->judul }}</h2>
                    <p class="mb-0 text-abu">{{ \Illuminate\Support\Str::limit($p->isi, 150) }}</p>
                </div>
            </a>
        @empty
            <div class="panel"><x-kosong ikon="megaphone" judul="Belum ada pengumuman">Pengumuman dari admin akan tampil di sini.</x-kosong></div>
        @endforelse
    </div>

    <div class="mt-4">{{ $pengumuman->links() }}</div>
</div>
@endsection
