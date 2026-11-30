@extends('layouts.app')
@section('title', 'Tiket saya')

@section('content')
<div class="container">
    <div class="kepala-halaman d-flex flex-wrap justify-content-between align-items-end gap-3">
        <div>
            <h1>Tiket saya</h1>
            <p>Status setiap pembelian, dari verifikasi sampai e-tiket terbit.</p>
        </div>
        <a href="{{ route('beranda') }}#konser" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Beli tiket lain</a>
    </div>

    <ul class="nav filter-tab gap-1 mb-3 flex-wrap">
        <li class="nav-item"><a class="nav-link {{ ! $status ? 'active' : '' }}" href="{{ route('pembeli.pembelian.index') }}">Semua</a></li>
        @foreach (\App\Models\Pembelian::STATUS as $kunci => $s)
            <li class="nav-item"><a class="nav-link {{ $status === $kunci ? 'active' : '' }}" href="{{ route('pembeli.pembelian.index', ['status' => $kunci]) }}">{{ $s['label'] }}</a></li>
        @endforeach
    </ul>

    <div class="panel p-0 overflow-hidden">
        <div class="table-responsive">
            <table class="table tabel-tm table-hover">
                <thead>
                    <tr><th class="ps-4">Kode</th><th>Konser</th><th>Jumlah</th><th>Total</th><th>Status</th><th class="pe-4"></th></tr>
                </thead>
                <tbody>
                    @forelse ($pembelian as $p)
                        <tr>
                            <td class="ps-4 fw-semibold">{{ $p->kode_pembelian }}<div class="small text-abu fw-normal">{{ $p->created_at->translatedFormat('d M Y, H:i') }}</div></td>
                            <td>{{ $p->konser->nama_konser }}<div class="small text-abu">{{ $p->konser->waktu_mulai->translatedFormat('d M Y') }}</div></td>
                            <td>{{ $p->jumlah_tiket }}</td>
                            <td>{{ rupiah($p->total_harga) }}</td>
                            <td><x-status :warna="$p->statusWarna()" :label="$p->statusLabel()" /></td>
                            <td class="pe-4 text-end">
                                @if ($p->bisaBayar())
                                    <a href="{{ route('pembeli.pembelian.show', $p) }}" class="btn btn-sm btn-primary">Bayar</a>
                                @elseif ($p->sudahLunas())
                                    <a href="{{ route('pembeli.pembelian.tiket', $p) }}" class="btn btn-sm btn-emas">E-tiket</a>
                                @else
                                    <a href="{{ route('pembeli.pembelian.show', $p) }}" class="btn btn-sm btn-outline-secondary">Detail</a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6"><x-kosong ikon="ticket-perforated" judul="Belum ada pembelian di sini">Pembelian yang kamu buat akan tampil di daftar ini.</x-kosong></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">{{ $pembelian->links() }}</div>
</div>
@endsection
