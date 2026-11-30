@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<div class="container">
    <div class="kepala-halaman">
        <h1>Halo, {{ $user->name }}</h1>
        <p>Semua pembelian tiket dan pengumuman terbaru ada di sini.</p>
    </div>

    {{-- Status pendaftaran akun --}}
    @if (! $user->akunDiterima())
        <div class="alert {{ $user->status_akun === 'ditolak' ? 'alert-danger' : 'alert-warning' }} d-flex flex-wrap gap-3 align-items-center justify-content-between">
            <div>
                <div class="fw-bold">
                    {{ $user->status_akun === 'ditolak' ? 'Pendaftaran akun ditolak' : 'Akun sedang diverifikasi admin' }}
                </div>
                <div class="small">
                    {{ $user->status_akun === 'ditolak'
                        ? 'Perbaiki data sesuai catatan admin lalu ajukan ulang.'
                        : 'Kamu bisa membeli tiket setelah admin menerima pendaftaranmu.' }}
                </div>
            </div>
            <a href="{{ route('pembeli.akun.status') }}" class="btn btn-sm btn-dark">Lihat status akun</a>
        </div>
    @endif

    <div class="row g-3 mb-4">
        <div class="col-sm-4"><div class="stat"><div class="stat__label">Pembelian dalam proses</div><div class="angka-besar">{{ $ringkasan['aktif'] }}</div></div></div>
        <div class="col-sm-4">
            <a href="{{ route('pembeli.pembelian.index', ['status' => 'menunggu_pembayaran']) }}" class="stat {{ $ringkasan['perlu_bayar'] ? 'stat--perlu' : '' }}">
                <div class="stat__label">Menunggu pembayaran</div><div class="angka-besar">{{ $ringkasan['perlu_bayar'] }}</div>
            </a>
        </div>
        <div class="col-sm-4"><div class="stat"><div class="stat__label">Tiket lunas</div><div class="angka-besar">{{ $ringkasan['tiket'] }}</div></div></div>
    </div>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="panel">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="panel-judul mb-0">Pembelian terbaru</h2>
                    @if ($user->akunDiterima())<a href="{{ route('pembeli.pembelian.index') }}" class="small fw-semibold">Lihat semua</a>@endif
                </div>
                @forelse ($pembelianTerbaru as $p)
                    <a href="{{ route('pembeli.pembelian.show', $p) }}" class="d-flex justify-content-between align-items-center gap-3 py-3 border-top text-decoration-none text-body">
                        <div class="min-w-0">
                            <div class="fw-semibold text-truncate">{{ $p->konser->nama_konser }}</div>
                            <div class="small text-abu">{{ $p->kode_pembelian }}, {{ $p->jumlah_tiket }} tiket, {{ rupiah($p->total_harga) }}</div>
                        </div>
                        <x-status :warna="$p->statusWarna()" :label="$p->statusLabel()" />
                    </a>
                @empty
                    <x-kosong ikon="ticket-perforated" judul="Belum ada pembelian">Pilih konser di bawah untuk membeli tiket pertamamu.</x-kosong>
                @endforelse
            </div>

            <h2 class="h4 mt-4 mb-3">Tiket yang bisa dibeli</h2>
            <div class="d-grid gap-3">
                @foreach ($konserTersedia as $konser)
                    <x-tiket-konser :konser="$konser" />
                @endforeach
            </div>
        </div>

        <div class="col-lg-5">
            <div class="panel">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="panel-judul mb-0">Pengumuman</h2>
                    <a href="{{ route('pembeli.pengumuman.index') }}" class="small fw-semibold">Semua pengumuman</a>
                </div>
                @forelse ($pengumuman as $p)
                    <a href="{{ route('pembeli.pengumuman.show', $p) }}" class="d-block py-3 border-top text-decoration-none text-body">
                        <div class="fw-semibold">{{ $p->judul }}</div>
                        <div class="small text-abu">{{ $p->created_at->translatedFormat('d F Y') }}</div>
                    </a>
                @empty
                    <x-kosong ikon="megaphone" judul="Belum ada pengumuman" />
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
