@props(['konser'])
@php $bisa = $konser->bisaDibeli(); @endphp
<a href="{{ route('konser.show', $konser) }}" {{ $attributes->merge(['class' => 'tiket'.($bisa ? '' : ' tiket--redup')]) }}>
    <div class="tiket__poster">
        <img src="{{ $konser->posterUrl() }}" alt="Poster {{ $konser->nama_konser }}" loading="lazy">
    </div>
    <div class="tiket__isi">
        <h3>{{ $konser->nama_konser }}</h3>
        <div class="fw-semibold mb-2">{{ $konser->artis }}</div>
        <div class="text-abu small mb-3"><i class="bi bi-geo-alt"></i> {{ $konser->lokasi }}, {{ $konser->kota }}</div>
        <div class="d-flex flex-wrap align-items-center gap-2">
            <span class="tiket__harga">{{ rupiah($konser->harga) }}</span>
            @if ($konser->status_penjualan === 'ditutup')
                <x-status warna="secondary" label="Penjualan ditutup" />
            @elseif ($konser->sisaKuota() === 0)
                <x-status warna="danger" label="Habis terjual" />
            @elseif ($konser->sisaKuota() <= 20)
                <x-status warna="warning" label="Sisa {{ $konser->sisaKuota() }} tiket" />
            @else
                <x-status warna="success" label="Tersedia" />
            @endif
        </div>
    </div>
    <div class="tiket__stub">
        <div class="tiket__tgl">{{ $konser->waktu_mulai->format('d') }}</div>
        <div class="tiket__bln">{{ $konser->waktu_mulai->translatedFormat('M Y') }}</div>
        <div class="tiket__jam">{{ $konser->waktu_mulai->format('H:i') }} WIB</div>
    </div>
</a>
