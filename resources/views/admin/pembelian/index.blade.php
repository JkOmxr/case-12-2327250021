@extends('layouts.admin')
@section('title', 'Verifikasi pembelian tiket')

@section('content')
<h1 class="mb-1">Pembelian tiket</h1>
<p class="text-abu mb-4">Pembelian baru perlu diterima sebelum pembeli bisa membayar.</p>

@include('partials.filter-status', [
    'route' => 'admin.pembelian.index',
    'daftar' => ['menunggu_verifikasi' => 'Menunggu verifikasi', 'menunggu_pembayaran' => 'Menunggu pembayaran', 'verifikasi_pembayaran' => 'Verifikasi pembayaran', 'lunas' => 'Lunas', 'ditolak' => 'Ditolak', 'semua' => 'Semua'],
    'placeholder' => 'Cari kode / nama',
])

<div class="panel p-0 overflow-hidden">
    <div class="table-responsive">
        <table class="table tabel-tm table-hover">
            <thead><tr><th class="ps-4">Kode</th><th>Pembeli</th><th>Konser</th><th>Jumlah</th><th>Total</th><th>Status</th><th class="pe-4"></th></tr></thead>
            <tbody>
                @forelse ($pembelian as $p)
                    <tr>
                        <td class="ps-4 fw-semibold">{{ $p->kode_pembelian }}<div class="small text-abu fw-normal">{{ $p->created_at->translatedFormat('d M Y, H:i') }}</div></td>
                        <td>{{ $p->user->name }}</td>
                        <td>{{ $p->konser->nama_konser }}</td>
                        <td>{{ $p->jumlah_tiket }}</td>
                        <td>{{ rupiah($p->total_harga) }}</td>
                        <td><x-status :warna="$p->statusWarna()" :label="$p->statusLabel()" /></td>
                        <td class="pe-4 text-end">
                            <a href="{{ route('admin.pembelian.show', $p) }}" class="btn btn-sm {{ $p->status === 'menunggu_verifikasi' ? 'btn-primary' : 'btn-outline-secondary' }}">
                                {{ $p->status === 'menunggu_verifikasi' ? 'Verifikasi' : 'Detail' }}
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7"><x-kosong ikon="cart-check" judul="Tidak ada pembelian di daftar ini" /></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $pembelian->links() }}</div>
@endsection
