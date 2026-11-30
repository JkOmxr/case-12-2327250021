@extends('layouts.admin')
@section('title', 'Verifikasi pembayaran')

@section('content')
<h1 class="mb-1">Pembayaran</h1>
<p class="text-abu mb-4">Cocokkan bukti transfer dengan total tagihan sebelum menerima.</p>

@include('partials.filter-status', [
    'route' => 'admin.pembayaran.index',
    'daftar' => ['menunggu' => 'Menunggu', 'diterima' => 'Diterima', 'ditolak' => 'Ditolak', 'semua' => 'Semua'],
    'placeholder' => 'Cari kode / nama',
])

<div class="panel p-0 overflow-hidden">
    <div class="table-responsive">
        <table class="table tabel-tm table-hover">
            <thead><tr><th class="ps-4">Kode pembelian</th><th>Pembeli</th><th>Tagihan</th><th>Ditransfer</th><th>Bank</th><th>Status</th><th class="pe-4"></th></tr></thead>
            <tbody>
                @forelse ($pembayaran as $b)
                    @php $selisih = $b->jumlah_bayar !== $b->pembelian->total_harga; @endphp
                    <tr>
                        <td class="ps-4 fw-semibold">{{ $b->pembelian->kode_pembelian }}<div class="small text-abu fw-normal">{{ $b->created_at->translatedFormat('d M Y, H:i') }}</div></td>
                        <td>{{ $b->pembelian->user->name }}</td>
                        <td>{{ rupiah($b->pembelian->total_harga) }}</td>
                        <td class="{{ $selisih ? 'text-danger fw-semibold' : '' }}">{{ rupiah($b->jumlah_bayar) }} @if ($selisih)<i class="bi bi-exclamation-triangle" title="Tidak sama dengan tagihan"></i>@endif</td>
                        <td>{{ $b->bank_pengirim }}</td>
                        <td><x-status :warna="$b->statusWarna()" :label="$b->statusLabel()" /></td>
                        <td class="pe-4 text-end">
                            <a href="{{ route('admin.pembayaran.show', $b) }}" class="btn btn-sm {{ $b->status === 'menunggu' ? 'btn-primary' : 'btn-outline-secondary' }}">
                                {{ $b->status === 'menunggu' ? 'Verifikasi' : 'Detail' }}
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7"><x-kosong ikon="receipt" judul="Tidak ada pembayaran di daftar ini" /></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $pembayaran->links() }}</div>
@endsection
