@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')
<h1 class="mb-1">Dashboard</h1>
<p class="text-abu mb-4">Antrean verifikasi dan penjualan tiket hari ini, {{ now()->translatedFormat('l, d F Y') }}.</p>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <a href="{{ route('admin.akun.index') }}" class="stat {{ $statistik['akun_menunggu'] ? 'stat--perlu' : '' }}">
            <div class="stat__label">Pendaftaran akun menunggu</div>
            <div class="angka-besar">{{ $statistik['akun_menunggu'] }}</div>
        </a>
    </div>
    <div class="col-md-4">
        <a href="{{ route('admin.pembelian.index') }}" class="stat {{ $statistik['pembelian_menunggu'] ? 'stat--perlu' : '' }}">
            <div class="stat__label">Pembelian menunggu</div>
            <div class="angka-besar">{{ $statistik['pembelian_menunggu'] }}</div>
        </a>
    </div>
    <div class="col-md-4">
        <a href="{{ route('admin.pembayaran.index') }}" class="stat {{ $statistik['pembayaran_menunggu'] ? 'stat--perlu' : '' }}">
            <div class="stat__label">Pembayaran menunggu</div>
            <div class="angka-besar">{{ $statistik['pembayaran_menunggu'] }}</div>
        </a>
    </div>
    <div class="col-md-4"><div class="stat"><div class="stat__label">Pendapatan (lunas)</div><div class="angka-besar">{{ rupiah($statistik['pendapatan']) }}</div></div></div>
    <div class="col-md-4"><div class="stat"><div class="stat__label">Tiket terjual (lunas)</div><div class="angka-besar">{{ $statistik['tiket_terjual'] }}</div></div></div>
    <div class="col-md-4"><div class="stat"><div class="stat__label">Pembeli terverifikasi</div><div class="angka-besar">{{ $statistik['total_pembeli'] }}</div></div></div>
</div>

<div class="row g-4">
    <div class="col-xl-7">
        <div class="panel h-100">
            <h2 class="panel-judul">Tiket per konser</h2>
            <canvas id="grafik-tiket" height="260" aria-label="Grafik tiket per konser" role="img"></canvas>
        </div>
    </div>
    <div class="col-xl-5">
        <div class="panel h-100">
            <h2 class="panel-judul">Pembelian terbaru</h2>
            @forelse ($pembelianTerbaru as $p)
                <a href="{{ route('admin.pembelian.show', $p) }}" class="d-block py-2 border-top text-decoration-none text-body">
                    <div class="d-flex justify-content-between gap-2">
                        <span class="fw-semibold small">{{ $p->user->name }}</span>
                        <span class="small text-abu">{{ $p->created_at->translatedFormat('d M, H:i') }}</span>
                    </div>
                    <div class="small text-abu mb-1">{{ $p->konser->nama_konser }}, {{ $p->jumlah_tiket }} tiket</div>
                    <x-status :warna="$p->statusWarna()" :label="$p->statusLabel()" />
                </a>
            @empty
                <x-kosong ikon="cart" judul="Belum ada pembelian" />
            @endforelse
        </div>
    </div>
</div>
@endsection

@push('scripts')
    <script src="{{ asset('vendor/chartjs/chart.umd.min.js') }}"></script>
    <script>
        const data = @json($grafik);
        new Chart(document.getElementById('grafik-tiket'), {
            type: 'bar',
            data: {
                labels: data.label,
                datasets: [
                    { label: 'Lunas', data: data.lunas, backgroundColor: '#9e1f3f', borderRadius: 6 },
                    { label: 'Dalam proses', data: data.proses, backgroundColor: '#e0a93b', borderRadius: 6 },
                ],
            },
            options: {
                responsive: true,
                scales: { x: { stacked: true, ticks: { autoSkip: false, maxRotation: 30 } }, y: { stacked: true, beginAtZero: true, ticks: { precision: 0 } } },
                plugins: { legend: { position: 'bottom' } },
            },
        });
    </script>
@endpush
