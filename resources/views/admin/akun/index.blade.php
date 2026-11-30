@extends('layouts.admin')
@section('title', 'Verifikasi pendaftaran akun')

@section('content')
<h1 class="mb-1">Pendaftaran akun</h1>
<p class="text-abu mb-4">Periksa kartu identitas pendaftar, lalu terima atau tolak.</p>

@include('partials.filter-status', [
    'route' => 'admin.akun.index',
    'daftar' => ['menunggu' => 'Menunggu', 'diterima' => 'Diterima', 'ditolak' => 'Ditolak', 'semua' => 'Semua'],
    'placeholder' => 'Cari nama / email',
])

<div class="panel p-0 overflow-hidden">
    <div class="table-responsive">
        <table class="table tabel-tm table-hover">
            <thead><tr><th class="ps-4">Nama</th><th>Email</th><th>No. HP</th><th>Daftar</th><th>Status</th><th class="pe-4"></th></tr></thead>
            <tbody>
                @forelse ($akun as $u)
                    <tr>
                        <td class="ps-4 fw-semibold">{{ $u->name }}</td>
                        <td>{{ $u->email }}</td>
                        <td>{{ $u->no_hp }}</td>
                        <td class="small">{{ $u->created_at->translatedFormat('d M Y, H:i') }}</td>
                        <td><x-status :warna="$u->statusAkunWarna()" :label="$u->statusAkunLabel()" /></td>
                        <td class="pe-4 text-end">
                            <a href="{{ route('admin.akun.show', $u) }}" class="btn btn-sm {{ $u->status_akun === 'menunggu' ? 'btn-primary' : 'btn-outline-secondary' }}">
                                {{ $u->status_akun === 'menunggu' ? 'Verifikasi' : 'Detail' }}
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6"><x-kosong ikon="person-check" judul="Tidak ada pendaftaran di daftar ini">Pendaftar baru akan muncul di tab Menunggu.</x-kosong></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $akun->links() }}</div>
@endsection
