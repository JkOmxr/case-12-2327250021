@extends('layouts.admin')
@section('title', 'Konser')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h1 class="mb-1">Konser</h1>
        <p class="text-abu mb-0">Data konser, harga, kuota, poster, dan video teaser.</p>
    </div>
    <a href="{{ route('admin.konser.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah konser</a>
</div>

<div class="panel p-0 overflow-hidden">
    <div class="table-responsive">
        <table class="table tabel-tm table-hover">
            <thead><tr><th class="ps-4">Poster</th><th>Konser</th><th>Jadwal</th><th>Harga</th><th>Terpesan / kuota</th><th>Penjualan</th><th class="pe-4 text-end">Aksi</th></tr></thead>
            <tbody>
                @forelse ($konser as $k)
                    <tr>
                        <td class="ps-4"><img src="{{ $k->posterUrl() }}" alt="" class="thumb"></td>
                        <td class="fw-semibold">{{ $k->nama_konser }}<div class="small text-abu fw-normal">{{ $k->artis }}</div></td>
                        <td class="small">{{ $k->waktu_mulai->translatedFormat('d M Y, H:i') }}<div class="text-abu">{{ $k->lokasi }}</div></td>
                        <td>{{ rupiah($k->harga) }}</td>
                        <td>
                            {{ $k->tiketTerpakai() }} / {{ $k->kuota }}
                            <div class="progress mt-1" style="height: 6px" role="progressbar" aria-label="Persentase tiket terpesan" aria-valuenow="{{ $k->kuota ? round($k->tiketTerpakai() / $k->kuota * 100) : 0 }}" aria-valuemin="0" aria-valuemax="100">
                                <div class="progress-bar" style="width: {{ $k->kuota ? round($k->tiketTerpakai() / $k->kuota * 100) : 0 }}%; background: var(--tm-songket)"></div>
                            </div>
                        </td>
                        <td><x-status :warna="$k->status_penjualan === 'dibuka' ? 'success' : 'secondary'" :label="ucfirst($k->status_penjualan)" /></td>
                        <td class="pe-4 text-end text-nowrap">
                            <a href="{{ route('admin.konser.edit', $k) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i> Ubah</a>
                            <form method="POST" action="{{ route('admin.konser.destroy', $k) }}" class="d-inline" data-konfirmasi="Hapus konser &quot;{{ $k->nama_konser }}&quot;?" data-bahaya="1">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" data-label="Ya, hapus"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7"><x-kosong ikon="music-note-beamed" judul="Belum ada konser"><a href="{{ route('admin.konser.create') }}">Tambah konser pertama</a></x-kosong></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $konser->links() }}</div>
@endsection
