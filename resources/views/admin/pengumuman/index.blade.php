@extends('layouts.admin')
@section('title', 'Pengumuman')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h1 class="mb-1">Pengumuman</h1>
        <p class="text-abu mb-0">Pengumuman tampil di dashboard dan halaman pengumuman pembeli.</p>
    </div>
    <a href="{{ route('admin.pengumuman.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah pengumuman</a>
</div>

<div class="panel p-0 overflow-hidden">
    <div class="table-responsive">
        <table class="table tabel-tm table-hover">
            <thead><tr><th class="ps-4">Gambar</th><th>Judul</th><th>Dibuat oleh</th><th>Tanggal</th><th class="pe-4 text-end">Aksi</th></tr></thead>
            <tbody>
                @forelse ($pengumuman as $p)
                    <tr>
                        <td class="ps-4">
                            @if ($p->gambarUrl())<img src="{{ $p->gambarUrl() }}" alt="" class="thumb" style="width: 96px; height: 48px">@else<span class="text-abu small">Tanpa gambar</span>@endif
                        </td>
                        <td class="fw-semibold">{{ $p->judul }}<div class="small text-abu fw-normal">{{ \Illuminate\Support\Str::limit($p->isi, 80) }}</div></td>
                        <td class="small">{{ $p->admin->name }}</td>
                        <td class="small">{{ $p->created_at->translatedFormat('d M Y, H:i') }}</td>
                        <td class="pe-4 text-end text-nowrap">
                            <a href="{{ route('admin.pengumuman.edit', $p) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i> Ubah</a>
                            <form method="POST" action="{{ route('admin.pengumuman.destroy', $p) }}" class="d-inline" data-konfirmasi="Hapus pengumuman &quot;{{ $p->judul }}&quot;?" data-bahaya="1">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" data-label="Ya, hapus"><i class="bi bi-trash"></i> Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5"><x-kosong ikon="megaphone" judul="Belum ada pengumuman"><a href="{{ route('admin.pengumuman.create') }}">Tulis pengumuman pertama</a></x-kosong></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $pengumuman->links() }}</div>
@endsection
